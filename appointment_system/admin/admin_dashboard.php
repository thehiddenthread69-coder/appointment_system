<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_admin_login();
$pageTitle = 'Admin Dashboard';
$root = get_root_prefix();

// ---- Stats ----
$stats = ['Pending' => 0, 'Approved' => 0, 'Completed' => 0, 'Rejected' => 0];
$r = $conn->query("SELECT status, COUNT(*) as cnt FROM appointments GROUP BY status");
while ($row = $r->fetch_assoc()) { $stats[$row['status']] = (int) $row['cnt']; }
$totalAppointments = array_sum($stats);
$totalUsers = $conn->query("SELECT COUNT(*) as cnt FROM users")->fetch_assoc()['cnt'];

// ---- Recent appointments across all users ----
$recent = $conn->query("SELECT a.appointment_code, a.title, a.category, a.appointment_date, a.status, u.full_name
                         FROM appointments a JOIN users u ON a.user_id = u.id
                         ORDER BY a.created_at DESC LIMIT 8");

require_once __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-wrapper">
  <?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
  <div class="dashboard-content">
    <h3 class="fw-bold mb-1">Admin Dashboard</h3>
    <p class="text-muted mb-4">System-wide overview of users and appointments.</p>

    <div class="row g-3 mb-4">
      <div class="col-6 col-lg-3">
        <div class="stat-card"><div class="icon-box bg-total"><i class="fa-solid fa-users"></i></div>
          <div><h3><?php echo $totalUsers; ?></h3><p>Total Users</p></div></div>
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

    <div class="row g-3 mb-4">
      <div class="col-lg-4">
        <div class="stat-card"><div class="icon-box bg-rejected"><i class="fa-solid fa-circle-xmark"></i></div>
          <div><h3><?php echo $stats['Rejected']; ?></h3><p>Rejected</p></div></div>
      </div>
      <div class="col-lg-4">
        <div class="stat-card"><div class="icon-box bg-total"><i class="fa-solid fa-layer-group"></i></div>
          <div><h3><?php echo $totalAppointments; ?></h3><p>Total Appointments</p></div></div>
      </div>
      <div class="col-lg-4">
        <div class="stat-card"><div class="icon-box" style="background:#0fa968;"><i class="fa-solid fa-chart-line"></i></div>
          <div><h3><?php echo $totalAppointments > 0 ? round(($stats['Completed'] / $totalAppointments) * 100) : 0; ?>%</h3><p>Completion Rate</p></div></div>
      </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="fw-bold mb-0">Recent Appointments</h5>
      <a href="manage_appointments.php" class="btn btn-primary btn-sm">View All</a>
    </div>

    <div class="table-surface table-responsive">
      <table class="table align-middle">
        <thead><tr><th>ID</th><th>User</th><th>Title</th><th>Category</th><th>Date</th><th>Status</th></tr></thead>
        <tbody>
          <?php if ($recent->num_rows === 0): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">No appointments yet.</td></tr>
          <?php else: while ($a = $recent->fetch_assoc()): ?>
            <tr>
              <td class="fw-semibold"><?php echo htmlspecialchars($a['appointment_code']); ?></td>
              <td><?php echo htmlspecialchars($a['full_name']); ?></td>
              <td><?php echo htmlspecialchars($a['title']); ?></td>
              <td><?php echo htmlspecialchars($a['category']); ?></td>
              <td><?php echo date('d M Y', strtotime($a['appointment_date'])); ?></td>
              <td><span class="badge-status badge-<?php echo strtolower($a['status']); ?>"><?php echo $a['status']; ?></span></td>
            </tr>
          <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
