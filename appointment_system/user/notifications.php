<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_user_login();
$pageTitle = 'Notifications';
$root = get_root_prefix();
$uid = $_SESSION['user_id'];

// Handle Mark All as Read
if (isset($_POST['action']) && $_POST['action'] === 'mark_read') {
    $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    set_flash('success', 'All notifications marked as read.');
    redirect('notifications.php');
}

// Handle Clear Notifications
if (isset($_POST['action']) && $_POST['action'] === 'clear_all') {
    $stmt = $conn->prepare("DELETE FROM notifications WHERE user_id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    set_flash('success', 'Notifications cleared.');
    redirect('notifications.php');
}

// Fetch notifications
$stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $uid);
$stmt->execute();
$notifications = $stmt->get_result();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-wrapper">
  <?php require_once __DIR__ . '/../includes/sidebar_user.php'; ?>
  <div class="dashboard-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="fw-bold mb-1">Notifications</h3>
        <p class="text-muted mb-0">Stay updated on your appointment status changes.</p>
      </div>
      <?php if ($notifications->num_rows > 0): ?>
        <div class="d-flex gap-2">
          <form method="POST">
            <input type="hidden" name="action" value="mark_read">
            <button type="submit" class="btn btn-outline-primary btn-sm">
              <i class="fa-solid fa-check-double me-1"></i> Mark All Read
            </button>
          </form>
          <form method="POST" onsubmit="return confirm('Clear all notifications?');">
            <input type="hidden" name="action" value="clear_all">
            <button type="submit" class="btn btn-outline-danger btn-sm">
              <i class="fa-solid fa-trash me-1"></i> Clear All
            </button>
          </form>
        </div>
      <?php endif; ?>
    </div>

    <div class="table-surface" style="max-width: 800px;">
      <?php if ($notifications->num_rows === 0): ?>
        <div class="text-center text-muted py-5">
          <i class="fa-regular fa-bell-slash fa-3x mb-3 text-secondary"></i>
          <p class="mb-0">No notifications yet.</p>
        </div>
      <?php else: ?>
        <div class="list-group list-group-flush">
          <?php while ($n = $notifications->fetch_assoc()): ?>
            <div class="list-group-item px-0 py-3 d-flex align-items-start gap-3 border-bottom border-secondary-subtle bg-transparent">
              <div class="mt-1">
                <?php if ($n['is_read'] == 0): ?>
                  <span class="badge rounded-pill bg-primary" title="Unread"><i class="fa-solid fa-bell"></i></span>
                <?php else: ?>
                  <span class="badge rounded-pill bg-secondary" title="Read"><i class="fa-regular fa-bell"></i></span>
                <?php endif; ?>
              </div>
              <div class="flex-grow-1">
                <div class="<?php echo $n['is_read'] == 0 ? 'fw-bold' : 'text-body'; ?>">
                  <?php echo htmlspecialchars($n['message']); ?>
                </div>
                <div class="small text-muted mt-1">
                  <i class="fa-regular fa-clock me-1"></i><?php echo date('d M Y, h:i A', strtotime($n['created_at'])); ?>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>