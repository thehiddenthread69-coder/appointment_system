<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_user_login();
$pageTitle = 'Book Appointment';
$root = get_root_prefix();
$uid = $_SESSION['user_id'];

// Fetch active categories dynamically from DB (fallback if table doesn't exist)
$categories = [];
$catRes = @$conn->query("SELECT name FROM categories WHERE status = 'Active' ORDER BY name ASC");
if ($catRes && $catRes->num_rows > 0) {
    while ($row = $catRes->fetch_assoc()) {
        $categories[] = $row['name'];
    }
} else {
    $categories = ['Consultation', 'Checkup', 'Support', 'Interview', 'Meeting', 'Other'];
}

$errors = [];
$old = ['title' => '', 'description' => '', 'category' => '', 'appointment_date' => '', 'appointment_time' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $appointment_date = trim($_POST['appointment_date'] ?? '');
    $appointment_time = trim($_POST['appointment_time'] ?? '');
    $old = compact('title', 'description', 'category', 'appointment_date', 'appointment_time');

    if ($title === '') $errors[] = "Title is required.";
    if (!in_array($category, $categories)) $errors[] = "Please choose a valid category.";
    if ($appointment_date === '' || strtotime($appointment_date) < strtotime(date('Y-m-d'))) {
        $errors[] = "Please choose a valid date (today or later).";
    }
    if ($appointment_time === '') $errors[] = "Please choose a time.";

    // Conflict Check: Check if an active appointment already exists at the exact date and time
    if (empty($errors)) {
        $checkStmt = $conn->prepare("SELECT id FROM appointments WHERE appointment_date = ? AND appointment_time = ? AND status IN ('Pending', 'Approved')");
        $checkStmt->bind_param("ss", $appointment_date, $appointment_time);
        $checkStmt->execute();
        $checkRes = $checkStmt->get_result();
        if ($checkRes->num_rows > 0) {
            $errors[] = "This time slot ($appointment_date at $appointment_time) is already booked or reserved. Please choose another date or time.";
        }
    }

    // Document Attachment Upload Handler
    $docPath = null;
    if (empty($errors) && isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
        $allowedExts = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
        $fileName = $_FILES['document']['name'];
        $fileSize = $_FILES['document']['size'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExts)) {
            $errors[] = "Invalid document file type. Allowed: PDF, DOC, DOCX, JPG, PNG.";
        } elseif ($fileSize > 5 * 1024 * 1024) { // 5MB limit
            $errors[] = "Document size exceeds maximum limit of 5MB.";
        } else {
            $uploadDir = __DIR__ . '/../assets/uploads/documents/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newFileName = 'DOC_' . time() . '_' . uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['document']['tmp_name'], $uploadDir . $newFileName)) {
                $docPath = $newFileName;
            } else {
                $errors[] = "Failed to upload document. Please try again.";
            }
        }
    }

    if (empty($errors)) {
        $code = generate_appointment_code($conn);
        // Check if document_path column exists or handle gracefully
        $stmt = $conn->prepare("INSERT INTO appointments (appointment_code, user_id, title, description, category, appointment_date, appointment_time, status, document_path) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending', ?)");
        $stmt->bind_param("sissssss", $code, $uid, $title, $description, $category, $appointment_date, $appointment_time, $docPath);
        if ($stmt->execute()) {
            // Email notification placeholder — send confirmation email here in production.
            set_flash('success', "Appointment booked! Your appointment ID is $code.");
            redirect('my_appointments.php');
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-wrapper">
  <?php require_once __DIR__ . '/../includes/sidebar_user.php'; ?>
  <div class="dashboard-content">
    <h3 class="fw-bold mb-1">Book New Appointment</h3>
    <p class="text-muted mb-4">Fill in the details below to request an appointment.</p>

    <div class="table-surface" style="max-width: 700px;">
      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0"><?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?></ul>
        </div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="mb-3">
          <label for="title">Appointment Title</label>
          <input type="text" class="form-control" id="title" name="title" required
                 value="<?php echo htmlspecialchars($old['title']); ?>" placeholder="e.g. Dental Checkup">
          <div class="invalid-feedback">Please enter a title.</div>
        </div>
        <div class="mb-3">
          <label for="category">Category</label>
          <select class="form-select" id="category" name="category" required>
            <option value="" disabled <?php echo $old['category'] === '' ? 'selected' : ''; ?>>Select a category</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?php echo $cat; ?>" <?php echo $old['category'] === $cat ? 'selected' : ''; ?>><?php echo $cat; ?></option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback">Please choose a category.</div>
        </div>
        <div class="row g-3">
          <div class="col-md-6">
            <label for="appointment_date">Date</label>
            <input type="date" class="form-control" id="appointment_date" name="appointment_date" required
                   min="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($old['appointment_date']); ?>">
            <div class="invalid-feedback">Please choose a valid date.</div>
          </div>
          <div class="col-md-6">
            <label for="appointment_time">Time</label>
            <input type="time" class="form-control" id="appointment_time" name="appointment_time" required
                   value="<?php echo htmlspecialchars($old['appointment_time']); ?>">
            <div class="invalid-feedback">Please choose a time.</div>
          </div>
        </div>
        <div class="mb-3 mt-3">
          <label for="description">Description</label>
          <textarea class="form-control" id="description" name="description" rows="4"
                    placeholder="Any extra details for the admin..."><?php echo htmlspecialchars($old['description']); ?></textarea>
        </div>
        <div class="mb-3">
          <label for="document" class="form-label">Attach Document / ID Proof (Optional)</label>
          <input type="file" class="form-control" id="document" name="document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
          <div class="form-text">Upload relevant files (e.g. prescription, ID proof, report). Max 5MB (PDF, JPG, PNG, DOC).</div>
        </div>
        <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-check me-1"></i> Submit Appointment</button>
      </form>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
