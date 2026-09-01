<?php
$current = basename($_SERVER['PHP_SELF']);
$navItems = [
    'admin_dashboard.php'    => ['icon' => 'fa-gauge',       'label' => 'Dashboard'],
    'manage_appointments.php'=> ['icon' => 'fa-list-check',  'label' => 'Appointments'],
    'calendar.php'           => ['icon' => 'fa-calendar-days', 'label' => 'Calendar View'],
    'manage_categories.php'  => ['icon' => 'fa-tags',        'label' => 'Categories'],
    'manage_messages.php'    => ['icon' => 'fa-envelope',    'label' => 'Messages'],
    'manage_reviews.php'     => ['icon' => 'fa-star',        'label' => 'User Reviews'],
    'manage_users.php'       => ['icon' => 'fa-users',       'label' => 'Users'],
];
?>
<div class="dashboard-sidebar">
  <div class="text-center py-4 border-bottom border-secondary-subtle">
    <i class="fa-solid fa-user-shield fa-3x mb-2 text-primary"></i>
    <div class="fw-semibold"><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></div>
    <div class="small text-muted">Administrator</div>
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
      <a class="nav-link text-danger" href="<?php echo $root; ?>admin/admin_logout.php">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
      </a>
    </li>
  </ul>
</div>
