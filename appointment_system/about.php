<?php
require_once __DIR__ . '/config/session.php';
$pageTitle = 'About Us';
require_once __DIR__ . '/includes/header.php';
?>
<section class="container py-5">
  <h2 class="section-title text-center">About ApptTrack</h2>
  <p class="section-sub text-center col-lg-8 mx-auto">A college mini-project built to demonstrate
  a full-stack, real-world appointment management workflow.</p>

  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card-surface h-100">
        <h5><i class="fa-solid fa-bullseye text-primary me-2"></i>Our Purpose</h5>
        <p class="text-muted mb-0">ApptTrack was created to simplify how appointments are booked
        and tracked between users and administrators. Instead of phone calls and spreadsheets,
        users can book directly online and follow their appointment status in real time, while
        admins get a single dashboard to manage every request.</p>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card-surface h-100">
        <h5><i class="fa-solid fa-layer-group text-primary me-2"></i>How It's Built</h5>
        <p class="text-muted mb-0">The system uses PHP and MySQL on the backend with a
        Bootstrap-powered, responsive frontend. It follows a simple relational schema —
        users, admins, and appointments — with clear status tracking (Pending, Approved,
        Rejected, Completed) and role-based dashboards.</p>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="feature-card text-center">
        <i class="fa-solid fa-shield-halved"></i>
        <h6>Secure by Design</h6>
        <p class="text-muted small mb-0">Passwords are hashed, sessions are validated, and every
        form is checked both client- and server-side.</p>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="feature-card text-center">
        <i class="fa-solid fa-mobile-screen"></i>
        <h6>Responsive UI</h6>
        <p class="text-muted small mb-0">Every page adapts cleanly from desktop to mobile, with
        an optional dark mode for comfortable viewing.</p>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="feature-card text-center">
        <i class="fa-solid fa-graduation-cap"></i>
        <h6>Built for Learning</h6>
        <p class="text-muted small mb-0">A practical demonstration of authentication, CRUD
        operations, role-based access, and dashboard design.</p>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
