<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_admin_login();
$pageTitle = 'Contact Messages';
$root = get_root_prefix();

// Handle Delete Message
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $deleteId);
    if ($stmt->execute()) {
        set_flash('success', 'Message deleted successfully.');
    } else {
        set_flash('danger', 'Failed to delete message.');
    }
    redirect('manage_messages.php');
}

// Search & Pagination
$search = trim($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$where = "WHERE 1=1";
$params = [];
$types = "";

if ($search !== '') {
    $where .= " AND (name LIKE ? OR email LIKE ? OR subject LIKE ? OR message LIKE ?)";
    $like = "%$search%";
    $params = [$like, $like, $like, $like];
    $types = "ssss";
}

$countQuery = "SELECT COUNT(*) as cnt FROM contact_messages $where";
$countStmt = $conn->prepare($countQuery);
if ($types !== '') $countStmt->bind_param($types, ...$params);
$countStmt->execute();
$totalRows = $countStmt->get_result()->fetch_assoc()['cnt'];
$totalPages = max(1, ceil($totalRows / $perPage));

$query = "SELECT * FROM contact_messages $where ORDER BY created_at DESC LIMIT ? OFFSET ?";
$typesFull = $types . "ii";
$paramsFull = array_merge($params, [$perPage, $offset]);
$stmt = $conn->prepare($query);
$stmt->bind_param($typesFull, ...$paramsFull);
$stmt->execute();
$messages = $stmt->get_result();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-wrapper">
  <?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
  <div class="dashboard-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="fw-bold mb-1">Contact Messages</h3>
        <p class="text-muted mb-0">Inquiries and messages submitted by visitors via the Contact Us form.</p>
      </div>
    </div>

    <div class="table-surface">
      <form method="GET" class="row g-2 mb-4">
        <div class="col-md-9">
          <input type="text" class="form-control" name="search" placeholder="Search by name, email, subject, or content..."
                 value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-3">
          <button class="btn btn-primary w-100" type="submit"><i class="fa-solid fa-magnifying-glass me-1"></i> Search</button>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>Sender</th>
              <th>Subject</th>
              <th>Message</th>
              <th>Received At</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($messages->num_rows === 0): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">No contact messages found.</td></tr>
            <?php else: while ($msg = $messages->fetch_assoc()): ?>
              <tr>
                <td>#<?php echo $msg['id']; ?></td>
                <td>
                  <div class="fw-semibold"><?php echo htmlspecialchars($msg['name']); ?></div>
                  <div class="small text-muted"><a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>"><?php echo htmlspecialchars($msg['email']); ?></a></div>
                </td>
                <td class="fw-semibold"><?php echo htmlspecialchars($msg['subject'] ?: '(No Subject)'); ?></td>
                <td style="max-width: 300px; white-space: normal;">
                  <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                </td>
                <td class="small text-muted"><?php echo date('d M Y, h:i A', strtotime($msg['created_at'])); ?></td>
                <td>
                  <a href="manage_messages.php?delete=<?php echo $msg['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this message?');">
                    <i class="fa-solid fa-trash"></i> Delete
                  </a>
                </td>
              </tr>
            <?php endwhile; endif; ?>
          </tbody>
        </table>
      </div>

      <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
          <ul class="pagination justify-content-center mb-0">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
              <li class="page-item <?php echo $p === $page ? 'active' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $p; ?>&search=<?php echo urlencode($search); ?>"><?php echo $p; ?></a>
              </li>
            <?php endfor; ?>
          </ul>
        </nav>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>