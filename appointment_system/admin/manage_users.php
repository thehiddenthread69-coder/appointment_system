<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_admin_login();
$pageTitle = 'Manage Users';
$root = get_root_prefix();

$search = trim($_GET['search'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 8;
$offset = ($page - 1) * $perPage;

$where = "WHERE 1=1";
$params = [];
$types = "";
if ($search !== '') {
    $where .= " AND (full_name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $like = "%$search%";
    $params = [$like, $like, $like];
    $types = "sss";
}

$countStmt = $conn->prepare("SELECT COUNT(*) as cnt FROM users $where");
if ($types !== '') $countStmt->bind_param($types, ...$params);
$countStmt->execute();
$totalRows = $countStmt->get_result()->fetch_assoc()['cnt'];
$totalPages = max(1, ceil($totalRows / $perPage));

$query = "SELECT u.*,
          (SELECT COUNT(*) FROM appointments a WHERE a.user_id = u.id) as appt_count
          FROM users u $where ORDER BY u.created_at DESC LIMIT ? OFFSET ?";
$typesFull = $types . "ii";
$paramsFull = array_merge($params, [$perPage, $offset]);
$stmt = $conn->prepare($query);
$stmt->bind_param($typesFull, ...$paramsFull);
$stmt->execute();
$users = $stmt->get_result();

require_once __DIR__ . '/../includes/header.php';

function qs3($overrides = []) {
    $current = $_GET;
    foreach ($overrides as $k => $v) { $current[$k] = $v; }
    return htmlspecialchars('?' . http_build_query($current));
}
?>
<div class="dashboard-wrapper">
  <?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
  <div class="dashboard-content">
    <h3 class="fw-bold mb-1">Manage Users</h3>
    <p class="text-muted mb-4">View all registered users and their appointment activity.</p>

    <div class="table-surface">
      <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
          <input type="text" class="form-control" name="search" placeholder="Search by name, email, or phone"
                 value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-2">
          <button class="btn btn-primary w-100" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead><tr><th></th><th>Name</th><th>Email</th><th>Phone</th><th>Appointments</th><th>Joined</th></tr></thead>
          <tbody>
            <?php if ($users->num_rows === 0): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">No users found.</td></tr>
            <?php else: while ($u = $users->fetch_assoc()): ?>
              <tr>
                <td><img src="<?php echo $root . 'assets/uploads/profile_pics/' . htmlspecialchars($u['profile_pic']); ?>"
                         class="rounded-circle" style="width:36px;height:36px;object-fit:cover;" alt=""></td>
                <td class="fw-semibold"><?php echo htmlspecialchars($u['full_name']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td><?php echo htmlspecialchars($u['phone']); ?></td>
                <td><span class="badge bg-secondary"><?php echo $u['appt_count']; ?></span></td>
                <td class="small text-muted"><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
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
                <a class="page-link" href="<?php echo qs3(['page' => $p]); ?>"><?php echo $p; ?></a>
              </li>
            <?php endfor; ?>
          </ul>
        </nav>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
