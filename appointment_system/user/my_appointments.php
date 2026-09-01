<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_user_login();
$pageTitle = 'My Appointments';
$root = get_root_prefix();
$uid = $_SESSION['user_id'];

// ---- Handle cancel action ----
if (isset($_GET['cancel'])) {
    $id = (int) $_GET['cancel'];
    $stmt = $conn->prepare("UPDATE appointments SET status = 'Rejected', remarks = CONCAT(IFNULL(remarks,''), ' [Cancelled by user]') WHERE id = ? AND user_id = ? AND status IN ('Pending','Approved')");
    $stmt->bind_param("ii", $id, $uid);
    $stmt->execute();
    set_flash($stmt->affected_rows > 0 ? 'success' : 'warning',
        $stmt->affected_rows > 0 ? 'Appointment cancelled.' : 'This appointment could not be cancelled.');
    redirect('my_appointments.php');
}

// ---- Search / Filter / Sort / Pagination ----
$search = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? '';
$sort = $_GET['sort'] ?? 'date_desc';
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 5;
$offset = ($page - 1) * $perPage;

$where = "WHERE user_id = ?";
$params = [$uid];
$types = "i";

if ($search !== '') {
    $where .= " AND (title LIKE ? OR appointment_code LIKE ? OR category LIKE ?)";
    $like = "%$search%";
    $params = array_merge($params, [$like, $like, $like]);
    $types .= "sss";
}
if (in_array($statusFilter, ['Pending', 'Approved', 'Completed', 'Rejected'])) {
    $where .= " AND status = ?";
    $params[] = $statusFilter;
    $types .= "s";
}

$orderMap = [
    'date_desc' => 'appointment_date DESC, appointment_time DESC',
    'date_asc'  => 'appointment_date ASC, appointment_time ASC',
];
$orderBy = $orderMap[$sort] ?? $orderMap['date_desc'];

// Count total for pagination
$countStmt = $conn->prepare("SELECT COUNT(*) as cnt FROM appointments $where");
$countStmt->bind_param($types, ...$params);
$countStmt->execute();
$totalRows = $countStmt->get_result()->fetch_assoc()['cnt'];
$totalPages = max(1, ceil($totalRows / $perPage));

$query = "SELECT * FROM appointments $where ORDER BY $orderBy LIMIT ? OFFSET ?";
$typesFull = $types . "ii";
$paramsFull = array_merge($params, [$perPage, $offset]);
$stmt = $conn->prepare($query);
$stmt->bind_param($typesFull, ...$paramsFull);
$stmt->execute();
$appointments = $stmt->get_result();

require_once __DIR__ . '/../includes/header.php';

function qs($overrides = []) {
    $current = $_GET;
    foreach ($overrides as $k => $v) { $current[$k] = $v; }
    return htmlspecialchars('?' . http_build_query($current));
}
?>
<div class="dashboard-wrapper">
  <?php require_once __DIR__ . '/../includes/sidebar_user.php'; ?>
  <div class="dashboard-content">
    <h3 class="fw-bold mb-1">My Appointments</h3>
    <p class="text-muted mb-4">View, search, and manage all your appointments.</p>

    <div class="table-surface">
      <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
          <input type="text" class="form-control" name="search" placeholder="Search by title, ID, or category"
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
        <div class="col-md-2">
          <button class="btn btn-primary w-100" type="submit"><i class="fa-solid fa-filter"></i> Apply</button>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table align-middle" id="dataTable">
          <thead>
            <tr><th>ID</th><th>Title</th><th>Category</th><th>Date</th><th>Time</th><th>Status</th><th>Remarks</th><th>Action</th></tr>
          </thead>
          <tbody>
            <?php if ($appointments->num_rows === 0): ?>
              <tr><td colspan="8" class="text-center text-muted py-4">No appointments found.</td></tr>
            <?php else: while ($a = $appointments->fetch_assoc()): ?>
              <tr>
                <td class="fw-semibold"><?php echo htmlspecialchars($a['appointment_code']); ?></td>
                <td><?php echo htmlspecialchars($a['title']); ?></td>
                <td><?php echo htmlspecialchars($a['category']); ?></td>
                <td><?php echo date('d M Y', strtotime($a['appointment_date'])); ?></td>
                <td><?php echo date('h:i A', strtotime($a['appointment_time'])); ?></td>
                <td><span class="badge-status badge-<?php echo strtolower($a['status']); ?>"><?php echo $a['status']; ?></span></td>
                <td class="small text-muted"><?php echo $a['remarks'] ? htmlspecialchars($a['remarks']) : '—'; ?></td>
                <td class="d-flex gap-1">
                  <a href="download_pass.php?id=<?php echo $a['id']; ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="Download Booking Pass">
                    <i class="fa-solid fa-file-pdf"></i>
                  </a>
                  <?php if ($a['status'] === 'Completed'): ?>
                    <a href="rate_appointment.php?id=<?php echo $a['id']; ?>" class="btn btn-sm btn-outline-warning" title="Rate / Review">
                      <i class="fa-solid fa-star me-1"></i> Review
                    </a>
                  <?php endif; ?>
                  <?php if (in_array($a['status'], ['Pending', 'Approved'])): ?>
                    <a href="?cancel=<?php echo $a['id']; ?>" class="btn btn-sm btn-outline-danger"
                       data-confirm="Cancel this appointment?"><i class="fa-solid fa-xmark"></i></a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; endif; ?>
          </tbody>
        </table>
      </div>

      <?php if ($totalPages > 1): ?>
        <nav class="mt-3">
          <ul class="pagination justify-content-center mb-0">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
              <li class="page-item <?php echo $p === $page ? 'active' : ''; ?>">
                <a class="page-link" href="<?php echo qs(['page' => $p]); ?>"><?php echo $p; ?></a>
              </li>
            <?php endfor; ?>
          </ul>
        </nav>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
