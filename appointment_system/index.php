<?php
require_once __DIR__ . '/config/session.php';
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero text-center">
  <div class="container">
    <h1 class="mb-3">Book, Track &amp; Manage Appointments — Effortlessly</h1>
    <p class="mb-4 col-lg-8 mx-auto">A clean, reliable appointment tracking system. Schedule
    appointments in seconds, follow their status in real time, and let admins manage
    everything from one dashboard.</p>
    <?php if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])): ?>
      <a href="register.php" class="btn btn-light btn-lg px-4 me-2">Get Started</a>
      <a href="login.php" class="btn btn-outline-light btn-lg px-4">Login</a>
    <?php else: ?>
      <a href="<?php echo isset($_SESSION['user_id']) ? 'user/dashboard.php' : 'admin/admin_dashboard.php'; ?>" class="btn btn-light btn-lg px-4">Go to Dashboard</a>
    <?php endif; ?>
  </div>
</section>

<section class="container py-5">
  <h2 class="section-title text-center">Why ApptTrack?</h2>
  <p class="section-sub text-center">Everything you need to manage appointments, in one place.</p>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="feature-card text-center">
        <i class="fa-solid fa-calendar-plus"></i>
        <h5>Easy Booking</h5>
        <p class="text-muted small mb-0">Create a new appointment in under a minute, with automatic ID generation.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-card text-center">
        <i class="fa-solid fa-location-crosshairs"></i>
        <h5>Real-Time Tracking</h5>
        <p class="text-muted small mb-0">Track the exact status of every appointment — Pending, Approved, Completed, or Rejected.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-card text-center">
        <i class="fa-solid fa-user-shield"></i>
        <h5>Admin Control</h5>
        <p class="text-muted small mb-0">Admins can approve, reject, complete, and leave remarks on any appointment.</p>
      </div>
    </div>
  </div>
</section>

<section class="container pb-5">
  <div class="row g-4 align-items-center">
    <div class="col-lg-6">
      <h2 class="section-title">Built for Students, Clinics &amp; Service Businesses</h2>
      <p class="text-muted">Whether it's a college mini-project or a real front desk, ApptTrack
      gives users a self-service dashboard and gives admins full oversight — statistics,
      search, filters, and status management, all in a responsive interface with a
      dark mode toggle.</p>
      <ul class="list-unstyled text-muted">
        <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i>Secure registration &amp; login</li>
        <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i>Appointment history &amp; cancellation</li>
        <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i>Search appointments by ID</li>
        <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i>Admin statistics dashboard</li>
      </ul>
    </div>
    <div class="col-lg-6">
      <div class="card-surface">
        <div class="row g-3">
          <div class="col-6">
            <div class="stat-card"><div class="icon-box bg-pending"><i class="fa-solid fa-clock"></i></div>
              <div><h3>12</h3><p>Pending</p></div></div>
          </div>
          <div class="col-6">
            <div class="stat-card"><div class="icon-box bg-approved"><i class="fa-solid fa-thumbs-up"></i></div>
              <div><h3>28</h3><p>Approved</p></div></div>
          </div>
          <div class="col-6">
            <div class="stat-card"><div class="icon-box bg-completed"><i class="fa-solid fa-circle-check"></i></div>
              <div><h3>54</h3><p>Completed</p></div></div>
          </div>
          <div class="col-6">
            <div class="stat-card"><div class="icon-box bg-rejected"><i class="fa-solid fa-circle-xmark"></i></div>
              <div><h3>4</h3><p>Rejected</p></div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
