<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_user_login();

$uid = $_SESSION['user_id'];
$aptId = (int)($_GET['id'] ?? 0);

if ($aptId <= 0) {
    die("Invalid appointment ID.");
}

// Fetch appointment to ensure it belongs to user and is Completed
$stmt = $conn->prepare("SELECT * FROM appointments WHERE id = ? AND user_id = ? AND status = 'Completed'");
$stmt->bind_param("ii", $aptId, $uid);
$stmt->execute();
$apt = $stmt->get_result()->fetch_assoc();

if (!$apt) {
    set_flash('danger', 'Only completed appointments can be reviewed.');
    redirect('my_appointments.php');
}

// Check if already reviewed
$revStmt = $conn->prepare("SELECT * FROM reviews WHERE appointment_id = ?");
$revStmt->bind_param("i", $aptId);
$revStmt->execute();
$existingReview = $revStmt->get_result()->fetch_assoc();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = (int)($_POST['rating'] ?? 0);
    $review_text = trim($_POST['review_text'] ?? '');

    if ($rating < 1 || $rating > 5) {
        $errors[] = "Please select a star rating between 1 and 5.";
    }

    if (empty($errors)) {
        if ($existingReview) {
            $uStmt = $conn->prepare("UPDATE reviews SET rating = ?, review_text = ? WHERE appointment_id = ? AND user_id = ?");
            $uStmt->bind_param("isii", $rating, $review_text, $aptId, $uid);
            $uStmt->execute();
            set_flash('success', 'Your review has been updated!');
        } else {
            $iStmt = $conn->prepare("INSERT INTO reviews (appointment_id, user_id, rating, review_text) VALUES (?, ?, ?, ?)");
            $iStmt->bind_param("iiis", $aptId, $uid, $rating, $review_text);
            $iStmt->execute();
            set_flash('success', 'Thank you for your feedback!');
        }
        redirect('my_appointments.php');
    }
}

$pageTitle = 'Leave Review';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-wrapper">
  <?php require_once __DIR__ . '/../includes/sidebar_user.php'; ?>
  <div class="dashboard-content">
    <h3 class="fw-bold mb-1">Appointment Feedback</h3>
    <p class="text-muted mb-4">Rate your experience for appointment <strong><?php echo htmlspecialchars($apt['appointment_code']); ?></strong>.</p>

    <div class="table-surface" style="max-width: 600px;">
      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0"><?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?></ul>
        </div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-4">
          <label class="form-label fw-bold">Star Rating</label>
          <div class="d-flex gap-3 fs-3">
            <?php $currRating = $existingReview['rating'] ?? 5; ?>
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <div class="form-check form-check-inline m-0">
                <input class="form-check-input d-none" type="radio" name="rating" id="star<?php echo $i; ?>" value="<?php echo $i; ?>" <?php echo $currRating == $i ? 'checked' : ''; ?>>
                <label class="form-check-label text-warning style-star" for="star<?php echo $i; ?>" style="cursor:pointer;" onclick="setRating(<?php echo $i; ?>)">
                  <i class="fa-<?php echo $i <= $currRating ? 'solid' : 'regular'; ?> fa-star" id="icon-star-<?php echo $i; ?>"></i>
                </label>
              </div>
            <?php endfor; ?>
          </div>
        </div>

        <div class="mb-4">
          <label for="review_text" class="form-label fw-bold">Review / Feedback Comments</label>
          <textarea class="form-control" name="review_text" id="review_text" rows="4" placeholder="How was the service? Any suggestions?"><?php echo htmlspecialchars($existingReview['review_text'] ?? ''); ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-paper-plane me-1"></i> Submit Review</button>
        <a href="my_appointments.php" class="btn btn-outline-secondary ms-2">Cancel</a>
      </form>
    </div>
  </div>
</div>

<script>
function setRating(val) {
  for (let i = 1; i <= 5; i++) {
    const icon = document.getElementById('icon-star-' + i);
    if (i <= val) {
      icon.className = 'fa-solid fa-star';
    } else {
      icon.className = 'fa-regular fa-star';
    }
  }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>