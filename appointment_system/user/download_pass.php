<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_user_login();

$uid = $_SESSION['user_id'];
$aptId = (int)($_GET['id'] ?? 0);

if ($aptId <= 0) {
    die("Invalid appointment ID.");
}

$stmt = $conn->prepare("SELECT a.*, u.full_name, u.email, u.phone
                        FROM appointments a
                        JOIN users u ON a.user_id = u.id
                        WHERE a.id = ? AND a.user_id = ?");
$stmt->bind_param("ii", $aptId, $uid);
$stmt->execute();
$apt = $stmt->get_result()->fetch_assoc();

if (!$apt) {
    die("Appointment not found or unauthorized access.");
}

// Generate simple QR Code URL via free public API
$qrData = urlencode("APPOINTMENT PASS\nCode: " . $apt['appointment_code'] . "\nUser: " . $apt['full_name'] . "\nDate: " . $apt['appointment_date'] . "\nStatus: " . $apt['status']);
$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . $qrData;

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Booking Pass — <?php echo htmlspecialchars($apt['appointment_code']); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
  body { background: #f4f6fb; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 40px 15px; }
  .pass-card {
    max-width: 650px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    border: 1px solid #e0e6ed;
    overflow: hidden;
  }
  .pass-header {
    background: linear-gradient(135deg, #3c56d6 0%, #4f6ef7 100%);
    color: white;
    padding: 25px 30px;
  }
  .pass-body { padding: 30px; }
  .badge-status {
    display: inline-block;
    padding: 6px 16px;
    font-size: 0.85rem;
    font-weight: 700;
    border-radius: 20px;
    text-transform: uppercase;
  }
  .status-Pending { background: #fff3cd; color: #856404; }
  .status-Approved { background: #cce5ff; color: #004085; }
  .status-Completed { background: #d4edda; color: #155724; }
  .status-Rejected { background: #f8d7da; color: #721c24; }
  @media print {
    body { background: white; padding: 0; }
    .no-print { display: none !important; }
    .pass-card { box-shadow: none; border: 1px solid #ddd; }
  }
</style>
</head>
<body>

<div class="pass-card">
  <div class="pass-header d-flex justify-content-between align-items-center">
    <div>
      <h4 class="fw-bold mb-0"><i class="fa-solid fa-calendar-check me-2"></i>ApptTrack Pass</h4>
      <small class="opacity-75">Official Appointment Slip</small>
    </div>
    <span class="badge-status status-<?php echo $apt['status']; ?>"><?php echo $apt['status']; ?></span>
  </div>

  <div class="pass-body">
    <div class="row align-items-center mb-4 pb-3 border-bottom">
      <div class="col-8">
        <div class="text-muted small text-uppercase fw-semibold">Appointment ID</div>
        <h3 class="fw-bold text-primary mb-0"><?php echo htmlspecialchars($apt['appointment_code']); ?></h3>
      </div>
      <div class="col-4 text-end">
        <img src="<?php echo $qrUrl; ?>" alt="Verification QR Code" width="90" class="img-thumbnail rounded">
      </div>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-6">
        <div class="text-muted small">Applicant Name</div>
        <div class="fw-bold"><?php echo htmlspecialchars($apt['full_name']); ?></div>
      </div>
      <div class="col-6">
        <div class="text-muted small">Email Address</div>
        <div class="fw-semibold"><?php echo htmlspecialchars($apt['email']); ?></div>
      </div>
      <div class="col-6">
        <div class="text-muted small">Category</div>
        <div class="fw-semibold"><?php echo htmlspecialchars($apt['category']); ?></div>
      </div>
      <div class="col-6">
        <div class="text-muted small">Scheduled Date & Time</div>
        <div class="fw-bold text-dark">
          <i class="fa-regular fa-calendar me-1"></i><?php echo date('d M Y', strtotime($apt['appointment_date'])); ?><br>
          <i class="fa-regular fa-clock me-1"></i><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?>
        </div>
      </div>
    </div>

    <div class="p-3 bg-light rounded mb-4">
      <div class="text-muted small fw-semibold">Title / Subject</div>
      <div class="fw-bold"><?php echo htmlspecialchars($apt['title']); ?></div>
      <?php if (!empty($apt['description'])): ?>
        <hr class="my-2">
        <div class="text-muted small"><?php echo nl2br(htmlspecialchars($apt['description'])); ?></div>
      <?php endif; ?>
    </div>

    <?php if (!empty($apt['remarks'])): ?>
      <div class="alert alert-info py-2 px-3 small">
        <strong>Admin Remark:</strong> <?php echo htmlspecialchars($apt['remarks']); ?>
      </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center pt-3 border-top no-print">
      <button onclick="window.print();" class="btn btn-primary px-4"><i class="fa-solid fa-print me-2"></i> Print / Save as PDF</button>
      <button onclick="window.close();" class="btn btn-outline-secondary">Close</button>
    </div>
  </div>
</div>

</body>
</html>