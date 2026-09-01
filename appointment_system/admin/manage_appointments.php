<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_admin_login();
$pageTitle = 'Manage Appointments';
$root = get_root_prefix();

// ---- Handle status update / remarks (POST) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_id'])) {
    $id = (int) $_POST['appointment_id'];
    $newStatus = $_POST['status'] ?? '';
    $remarks = trim($_POST['remarks'] ?? '');

    if (in_array($newStatus, ['Pending', 'Approved', 'Rejected', 'Completed'])) {
        $stmt = $conn->prepare("UPDATE appointments SET status = ?, remarks = ? WHERE id = ?");
        $stmt->bind_param("ssi", $newStatus, $remarks, $id);
        if ($stmt->execute()) {
            // Fetch appointment details to notify user
            $aptStmt = $conn->prepare("SELECT appointment_code, user_id FROM appointments WHERE id = ?");
            $aptStmt->bind_param("i", $id);
            $aptStmt->execute();
            $aptData = $aptStmt->get_result()->fetch_assoc();
            if ($aptData) {
                $nMsg = "Your appointment (" . $aptData['appointment_code'] . ") status has been updated to: " . $newStatus;
                if (!empty($remarks)) {
                    $nMsg .= ". Remark: " . $remarks;
                }
                $notifStmt = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
                $notifStmt->bind_param("is", $aptData['user_id'], $nMsg);
                $notifStmt->execute();
            }
        }
        set_flash('success', 'Appointment updated successfully.');
    }
    redirect('manage_appointments.php' . (isset($_GET['page']) ? '?page=' . (int)$_GET['page'] : ''));
}

// ---- Search / Filter / Sort / Pagination ----
$search = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? '';
$sort = $_GET['sort'] ?? 'date_desc';
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 8;
$offset = ($page - 1) * $perPage;

$where = "WHERE 1=1";
$params = [];
$types = "";

if ($search !== '') {
    $where .= " AND (a.title LIKE ? OR a.appointment_code LIKE ? OR u.full_name LIKE ? OR u.email LIKE ?)";
    $like = "%$search%";
    $params = array_merge($params, [$like, $like, $like, $like]);
    $types .= "ssss";
}
if (in_array($statusFilter, ['Pending', 'Approved', 'Completed', 'Rejected'])) {
    $where .= " AND a.status = ?";
    $params[] = $statusFilter;
    $types .= "s";
}

$orderMap = [
    'date_desc' => 'a.appointment_date DESC, a.appointment_time DESC',
    'date_asc'  => 'a.appointment_date ASC, a.appointment_time ASC',
];
$orderBy = $orderMap[$sort] ?? $orderMap['date_desc'];

$countQuery = "SELECT COUNT(*) as cnt FROM appointments a JOIN users u ON a.user_id = u.id $where";
$countStmt = $conn->prepare($countQuery);
if ($types !== '') $countStmt->bind_param($types, ...$params);
$countStmt->execute();
$totalRows = $countStmt->get_result()->fetch_assoc()['cnt'];
$totalPages = max(1, ceil($totalRows / $perPage));

$query = "SELECT a.*, u.full_name, u.email FROM appointments a JOIN users u ON a.user_id = u.id $where ORDER BY $orderBy LIMIT ? OFFSET ?";
$typesFull = $types . "ii";
$paramsFull = array_merge($params, [$perPage, $offset]);
$stmt = $conn->prepare($query);
$stmt->bind_param($typesFull, ...$paramsFull);
$stmt->execute();
$appointments = $stmt->get_result();

require_once __DIR__ . '/../includes/header.php';

function qs2($overrides = []) {
    $current = $_GET;
    foreach ($overrides as $k => $v) { $current[$k] = $v; }
    return htmlspecialchars('?' . http_build_query($current));
}
?>
<div class="dashboard-wrapper">
  <?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
  <div class="dashboard-content">
    <h3 class="fw-bold mb-1">Manage Appointments</h3>
    <p class="text-muted mb-4">Approve, reject, complete, and leave remarks on appointments.</p>

    <div class="table-surface">
      <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
          <input type="text" class="form-control" name="search" placeholder="Search by ID, title, or user"
                 value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-3">
          <select class="form-select" name="status">
            <option value="">All Statuses</option>
            <?php foreach (['Pending','Approved','Completed','Rejected'] as $s): ?>
              <option value="<?php echo $s; ?>" <?php echo $statusFilter === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <select class="form-select" name="sort">
            <option value="date_desc" <?php echo $sort === 'date_desc' ? 'selected' : ''; ?>>Date: Newest First</option>
            <option value="date_asc" <?php echo $sort === 'date_asc' ? 'selected' : ''; ?>>Date: Oldest First</option>
          </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
          <button class="btn btn-primary w-100" type="submit"><i class="fa-solid fa-filter"></i> Apply</button>
          <a class="btn btn-outline-success" title="Export to CSV" href="export_appointments.php<?php echo htmlspecialchars('?' . http_build_query($_GET)); ?>"><i class="fa-solid fa-file-csv"></i></a>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr><th>ID</th><th>User</th><th>Title</th><th>Category</th><th>Date/Time</th><th>Status</th><th>Remarks</th><th>Action</th></tr>
          </thead>
          <tbody>
            <?php if ($appointments->num_rows === 0): ?>
              <tr><td colspan="9" class="text-center text-muted py-4">No appointments found.</td></tr>
            <?php else: while ($a = $appointments->fetch_assoc()): ?>
              <tr>
                <td class="fw-semibold"><?php echo htmlspecialchars($a['appointment_code']); ?></td>
                <td>
                  <div><?php echo htmlspecialchars($a['full_name']); ?></div>
                  <div class="small text-muted"><?php echo htmlspecialchars($a['email']); ?></div>
                </td>
                <td><?php echo htmlspecialchars($a['title']); ?></td>
                <td><?php echo htmlspecialchars($a['category']); ?></td>
                <td><?php echo date('d M Y', strtotime($a['appointment_date'])); ?><br><span class="small text-muted"><?php echo date('h:i A', strtotime($a['appointment_time'])); ?></span></td>
                <td><span class="badge-status badge-<?php echo strtolower($a['status']); ?>"><?php echo $a['status']; ?></span></td>
                <td class="small text-muted" style="max-width:140px;"><?php echo $a['remarks'] ? htmlspecialchars($a['remarks']) : '—'; ?></td>
                <td>
                  <?php if (!empty($a['document_path'])): ?>
                    <a href="<?php echo $root; ?>assets/uploads/documents/<?php echo htmlspecialchars($a['document_path']); ?>" target="_blank" class="btn btn-sm btn-outline-info" title="View Document">
                      <i class="fa-solid fa-paperclip"></i>
                    </a>
                  <?php else: ?>
                    <span class="text-muted small">—</span>
                  <?php endif; ?>
                </td>
                <td>
                  <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-<?php echo $a['id']; ?>">
                    <i class="fa-solid fa-pen"></i>
                  </button>
                </td>
              </tr>

              <!-- Update modal -->
              <div class="modal fade" id="modal-<?php echo $a['id']; ?>" tabindex="-1">
                <div class="modal-dialog">
                  <div class="modal-content" style="background:var(--surface); color:var(--text);">
                    <form method="POST">
                      <input type="hidden" name="appointment_id" value="<?php echo $a['id']; ?>">
                      <div class="modal-header">
                        <h6 class="modal-title">Update Appointment — <?php echo htmlspecialchars($a['appointment_code']); ?></h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <div class="mb-3">
                          <label>Status</label>
                          <select class="form-select" name="status" required>
                            <?php foreach (['Pending','Approved','Rejected','Completed'] as $s): ?>
                              <option value="<?php echo $s; ?>" <?php echo $a['status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                            <?php endforeach; ?>
                          </select>
                        </div>
                        <div class="mb-2">
                          <label>Remarks</label>
                          <textarea class="form-control" name="remarks" rows="3" placeholder="Add a note for the user..."><?php echo htmlspecialchars($a['remarks']); ?></textarea>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            <?php endwhile; endif; ?>
          </tbody>
        </table>
      </div>

      <?php if ($totalPages > 1): ?>
        <nav class="mt-3">
          <ul class="pagination justify-content-center mb-0">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
              <li class="page-item <?php echo $p === $page ? 'active' : ''; ?>">
                <a class="page-link" href="<?php echo qs2(['page' => $p]); ?>"><?php echo $p; ?></a>
              </li>
            <?php endfor; ?>
          </ul>
        </nav>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
