<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_user_login();
$pageTitle = 'Edit Profile';
$root = get_root_prefix();
$uid = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT full_name, email, phone, profile_pic FROM users WHERE id = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $new_password = $_POST['new_password'] ?? '';

    if ($full_name === '') $errors[] = "Full name is required.";
    if (!preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) $errors[] = "A valid phone number is required.";
    if ($new_password !== '' && (strlen($new_password) < 8 || !preg_match('/[A-Za-z]/', $new_password) || !preg_match('/[0-9]/', $new_password))) {
        $errors[] = "New password must be at least 8 characters with letters and numbers.";
    }

    $picFilename = $user['profile_pic'];
    if (!empty($_FILES['profile_pic']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $errors[] = "Profile picture must be a JPG, PNG, or GIF file.";
        } elseif ($_FILES['profile_pic']['size'] > 2 * 1024 * 1024) {
            $errors[] = "Profile picture must be under 2MB.";
        } else {
            $picFilename = 'user_' . $uid . '_' . time() . '.' . $ext;
            $destination = __DIR__ . '/../assets/uploads/profile_pics/' . $picFilename;
            if (!move_uploaded_file($_FILES['profile_pic']['tmp_name'], $destination)) {
                $errors[] = "Failed to upload profile picture.";
            }
        }
    }

    if (empty($errors)) {
        if ($new_password !== '') {
            $hashed = password_hash($new_password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, profile_pic = ?, password = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $full_name, $phone, $picFilename, $hashed, $uid);
        } else {
            $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, profile_pic = ? WHERE id = ?");
            $stmt->bind_param("sssi", $full_name, $phone, $picFilename, $uid);
        }
        if ($stmt->execute()) {
            $_SESSION['user_name'] = $full_name;
            $_SESSION['user_pic'] = $picFilename;
            $success = true;
            $user['full_name'] = $full_name;
            $user['phone'] = $phone;
            $user['profile_pic'] = $picFilename;
        } else {
            $errors[] = "Update failed. Please try again.";
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-wrapper">
  <?php require_once __DIR__ . '/../includes/sidebar_user.php'; ?>
  <div class="dashboard-content">
    <h3 class="fw-bold mb-1">Edit Profile</h3>
    <p class="text-muted mb-4">Update your personal information and profile picture.</p>

    <div class="table-surface" style="max-width: 650px;">
      <?php if ($success): ?>
        <div class="alert alert-success">Profile updated successfully!</div>
      <?php endif; ?>
      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0"><?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?></ul>
        </div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="text-center mb-4">
          <img id="picPreview" src="<?php echo $root . 'assets/uploads/profile_pics/' . htmlspecialchars($user['profile_pic']); ?>"
               class="rounded-circle sidebar-avatar mb-2" style="width:96px;height:96px;" alt="Profile picture">
          <div>
            <label for="profile_pic" class="btn btn-outline-secondary btn-sm mt-2">
              <i class="fa-solid fa-camera"></i> Change Picture
            </label>
            <input type="file" id="profile_pic" name="profile_pic" accept=".jpg,.jpeg,.png,.gif" class="d-none">
          </div>
        </div>

        <div class="mb-3">
          <label>Email (cannot be changed)</label>
          <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
        </div>
        <div class="mb-3">
          <label for="full_name">Full Name</label>
          <input type="text" class="form-control" id="full_name" name="full_name" required
                 value="<?php echo htmlspecialchars($user['full_name']); ?>">
        </div>
        <div class="mb-3">
          <label for="phone">Phone Number</label>
          <input type="text" class="form-control" id="phone" name="phone" required
                 value="<?php echo htmlspecialchars($user['phone']); ?>">
        </div>
        <div class="mb-3">
          <label for="new_password">New Password <span class="text-muted small">(leave blank to keep current)</span></label>
          <input type="password" class="form-control" id="new_password" name="new_password" minlength="8">
        </div>
        <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-floppy-disk me-1"></i> Save Changes</button>
      </form>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
