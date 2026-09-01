<?php
// Expects $pageTitle to be set by the including page.
if (!isset($pageTitle)) { $pageTitle = 'Appointment Tracking System'; }
$root = get_root_prefix();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($pageTitle); ?> | ATS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="<?php echo $root; ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-main">
  <div class="container-fluid px-4">
    <a class="navbar-brand fw-bold" href="<?php echo $root; ?>index.php">
      <i class="fa-solid fa-calendar-check"></i> ApptTrack
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?php echo $root; ?>index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $root; ?>about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $root; ?>faq.php">FAQ</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $root; ?>contact.php">Contact</a></li>

        <?php if (isset($_SESSION['user_id'])):
          // Fetch unread notification count
          $unreadCnt = 0;
          if (isset($conn)) {
              $uStmt = $conn->prepare("SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0");
              $uStmt->bind_param("i", $_SESSION['user_id']);
              $uStmt->execute();
              $unreadCnt = $uStmt->get_result()->fetch_assoc()['cnt'] ?? 0;
          }
        ?>
          <li class="nav-item">
            <a class="nav-link position-relative" href="<?php echo $root; ?>user/notifications.php">
              <i class="fa-solid fa-bell"></i> Notifications
              <?php if ($unreadCnt > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                  <?php echo $unreadCnt; ?>
                </span>
              <?php endif; ?>
            </a>
          </li>
          <li class="nav-item"><a class="nav-link" href="<?php echo $root; ?>user/dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo $root; ?>logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        <?php elseif (isset($_SESSION['admin_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo $root; ?>admin/admin_dashboard.php"><i class="fa-solid fa-user-shield"></i> Admin Panel</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo $root; ?>admin/admin_logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo $root; ?>login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-primary btn-sm px-3" href="<?php echo $root; ?>register.php">Sign Up</a></li>
        <?php endif; ?>
        <li class="nav-item ms-lg-2">
          <button id="darkModeToggle" class="btn btn-outline-secondary btn-sm" title="Toggle dark mode">
            <i class="fa-solid fa-moon"></i>
          </button>
        </li>
      </ul>
    </div>
  </div>
</nav>
<main>
<?php
$flash = function_exists('get_flash') ? get_flash() : null;
if ($flash):
?>
<div class="container-fluid px-4 pt-3">
  <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
    <?php echo htmlspecialchars($flash['message']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
</div>
<?php endif; ?>
