<?php
$current = basename($_SERVER['PHP_SELF']);
$navItems = [
    'dashboard.php'         => ['icon' => 'fa-gauge',          'label' => 'Dashboard'],
    'book_appointment.php'  => ['icon' => 'fa-calendar-plus',  'label' => 'Book Appointment'],
    'calendar.php'          => ['icon' => 'fa-calendar-days',  'label' => 'Calendar View'],
    'my_appointments.php'   => ['icon' => 'fa-list-check',     'label' => 'My Appointments'],
    'appointment_status.php'=> ['icon' => 'fa-magnifying-glass','label' => 'Track by ID'],
    'notifications.php'     => ['icon' => 'fa-bell',           'label' => 'Notifications'],
    'edit_profile.php'      => ['icon' => 'fa-user-pen',       'label' => 'Edit Profile'],
];
?>
<div class="dashboard-sidebar">
  <div class="text-center py-4 border-bottom border-secondary-subtle">
    <img src="<?php echo $root . 'assets/uploads/profile_pics/' . htmlspecialchars($_SESSION['user_pic'] ?? 'default.png'); ?>"
         class="rounded-circle sidebar-avatar mb-2" alt="Profile picture">
    <div class="fw-semibold"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></div>
    <div class="small text-muted">User Account</div>
  </div>
  <ul class="nav flex-column py-3">
    <?php foreach ($navItems as $file => $item): ?>
      <li class="nav-item">
        <a class="nav-link <?php echo ($current === $file) ? 'active' : ''; ?>" href="<?php echo $file; ?>">
          <i class="fa-solid <?php echo $item['icon']; ?>"></i> <?php echo $item['label']; ?>
        </a>
      </li>
    <?php endforeach; ?>
    <li class="nav-item mt-3">
      <a class="nav-link text-danger" href="<?php echo $root; ?>logout.php">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
      </a>
    </li>
  </ul>
</div>
