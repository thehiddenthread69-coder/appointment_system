<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_user_login();
$pageTitle = 'Track Appointment';
$root = get_root_prefix();
$uid = $_SESSION['user_id'];

$appointment = null;
$notFound = false;

if (isset($_GET['code']) && trim($_GET['code']) !== '') {
    $code = trim($_GET['code']);
    $stmt = $conn->prepare("SELECT * FROM appointments WHERE appointment_code = ? AND user_id = ?");
    $stmt->bind_param("si", $code, $uid);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $appointment = $result->fetch_assoc();
    } else {
        $notFound = true;
    }
}

require_once __DIR__ . '/../includes/header.php';

$steps = ['Pending', 'Approved', 'Completed'];
?>
<div class="dashboard-wrapper">
  <?php require_once __DIR__ . '/../includes/sidebar_user.php'; ?>
  <div class="dashboard-content">
    <h3 class="fw-bold mb-1">Track by Appointment ID</h3>
    <p class="text-muted mb-4">Enter your appointment code (e.g. APT-2026-0001) to check its status.</p>

    <div class="table-surface mb-4" style="max-width: 600px;">
      <form method="GET" class="d-flex gap-2">
        <input type="text" class="form-control" name="code" placeholder="Enter Appointment ID"
               value="<?php echo htmlspecialchars($_GET['code'] ?? ''); ?>" required>
        <button class="btn btn-primary px-4" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
      </form>
    </div>

    <?php if ($notFound): ?>
      <div class="alert alert-warning" style="max-width:600px;">No appointment found with that ID under your account.</div>
    <?php elseif ($appointment): ?>
      <div class="table-surface" style="max-width: 700px;">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($appointment['title']); ?></h5>
            <span class="text-muted small"><?php echo htmlspecialchars($appointment['appointment_code']); ?></span>
          </div>
          <span class="badge-status badge-<?php echo strtolower($appointment['status']); ?> fs-6">
            <?php echo $appointment['status']; ?>
          </span>
        </div>

        <?php if ($appointment['status'] !== 'Rejected'): ?>
          <div class="d-flex justify-content-between mb-4 mt-4 position-relative">
            <?php $currentIdx = array_search($appointment['status'], $steps); ?>
            <?php foreach ($steps as $i => $step): ?>
              <div class="text-center flex-fill">
                <div class="mx-auto mb-1 rounded-circle d-flex align-items-center justify-content-center"
                     style="width:36px;height:36px;background:<?php echo $i <= $currentIdx ? 'var(--primary)' : 'var(--border)'; ?>;color:#fff;">
                  <i class="fa-solid <?php echo $i < $currentIdx ? 'fa-check' : ($i === $currentIdx ? 'fa-hourglass-half' : 'fa-circle'); ?>"></i>
                </div>
                <div class="small <?php echo $i <= $currentIdx ? 'fw-semibold' : 'text-muted'; ?>"><?php echo $step; ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <hr>
        <div class="row small">
          <div class="col-6 mb-2"><span class="text-muted">Category:</span> <?php echo htmlspecialchars($appointment['category']); ?></div>
          <div class="col-6 mb-2"><span class="text-muted">Date:</span> <?php echo date('d M Y', strtotime($appointment['appointment_date'])); ?></div>
          <div class="col-6 mb-2"><span class="text-muted">Time:</span> <?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></div>
          <div class="col-6 mb-2"><span class="text-muted">Booked On:</span> <?php echo date('d M Y', strtotime($appointment['created_at'])); ?></div>
          <div class="col-12 mb-2"><span class="text-muted">Description:</span> <?php echo $appointment['description'] ? htmlspecialchars($appointment['description']) : '—'; ?></div>
          <div class="col-12 mb-3"><span class="text-muted">Admin Remarks:</span> <?php echo $appointment['remarks'] ? htmlspecialchars($appointment['remarks']) : '—'; ?></div>
        </div>
        <div class="mt-3 pt-3 border-top">
          <a href="download_pass.php?id=<?php echo $appointment['id']; ?>" target="_blank" class="btn btn-primary">
            <i class="fa-solid fa-file-pdf me-1"></i> Print / Download PDF Pass with QR Code
          </a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
