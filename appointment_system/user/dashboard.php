<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_user_login();
$pageTitle = 'Dashboard';
$root = get_root_prefix();

$uid = $_SESSION['user_id'];

// Stats
$stats = ['Pending' => 0, 'Approved' => 0, 'Completed' => 0, 'Rejected' => 0];
$res = $conn->prepare("SELECT status, COUNT(*) as cnt FROM appointments WHERE user_id = ? GROUP BY status");
$res->bind_param("i", $uid);
$res->execute();
$r = $res->get_result();
while ($row = $r->fetch_assoc()) { $stats[$row['status']] = (int)$row['cnt']; }
$total = array_sum($stats);

// Recent appointments
$recent = $conn->prepare("SELECT id, appointment_code, title, category, appointment_date, appointment_time, status FROM appointments WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$recent->bind_param("i", $uid);
$recent->execute();
$recentResults = $recent->get_result();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-wrapper">
  <?php require_once __DIR__ . '/../includes/sidebar_user.php'; ?>
  <div class="dashboard-content">
    <h3 class="fw-bold mb-1">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> 👋</h3>
    <p class="text-muted mb-4">Here's an overview of your appointments.</p>

    <div class="row g-3 mb-4">
      <div class="col-6 col-lg-3">
        <div class="stat-card"><div class="icon-box bg-total"><i class="fa-solid fa-layer-group"></i></div>
          <div><h3><?php echo $total; ?></h3><p>Total</p></div></div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card"><div class="icon-box bg-pending"><i class="fa-solid fa-clock"></i></div>
          <div><h3><?php echo $stats['Pending']; ?></h3><p>Pending</p></div></div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card"><div class="icon-box bg-approved"><i class="fa-solid fa-thumbs-up"></i></div>
          <div><h3><?php echo $stats['Approved']; ?></h3><p>Approved</p></div></div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card"><div class="icon-box bg-completed"><i class="fa-solid fa-circle-check"></i></div>
          <div><h3><?php echo $stats['Completed']; ?></h3><p>Completed</p></div></div>
      </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="fw-bold mb-0">Recent Appointments</h5>
      <a href="book_appointment.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Book New</a>
    </div>

    <div class="table-surface table-responsive">
      <table class="table align-middle">
        <thead><tr><th>ID</th><th>Title</th><th>Category</th><th>Date</th><th>Time</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <?php if ($recentResults->num_rows === 0): ?>
            <tr><td colspan="7" class="text-center text-muted py-4">No appointments yet. <a href="book_appointment.php">Book your first one</a>.</td></tr>
          <?php else: while ($a = $recentResults->fetch_assoc()): ?>
            <tr>
              <td><span class="fw-semibold"><?php echo htmlspecialchars($a['appointment_code']); ?></span></td>
              <td><?php echo htmlspecialchars($a['title']); ?></td>
              <td><?php echo htmlspecialchars($a['category']); ?></td>
              <td><?php echo date('d M Y', strtotime($a['appointment_date'])); ?></td>
              <td><?php echo date('h:i A', strtotime($a['appointment_time'])); ?></td>
              <td><span class="badge-status badge-<?php echo strtolower($a['status']); ?>"><?php echo $a['status']; ?></span></td>
              <td>
                <div class="d-flex gap-1">
                  <a href="download_pass.php?id=<?php echo $a['id']; ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="Download Pass">
                    <i class="fa-solid fa-file-pdf"></i> Pass
                  </a>
                  <?php if ($a['status'] === 'Completed'): ?>
                    <a href="rate_appointment.php?id=<?php echo $a['id']; ?>" class="btn btn-sm btn-outline-warning">
                      <i class="fa-solid fa-star me-1"></i> Review
                    </a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
