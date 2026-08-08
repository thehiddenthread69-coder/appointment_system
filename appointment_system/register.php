<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Register';

if (isset($_SESSION['user_id'])) redirect('user/dashboard.php');

$errors = [];
$old = ['full_name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $old = compact('full_name', 'email', 'phone');

    // ---- Server-side validation ----
    if ($full_name === '') $errors[] = "Full name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email address is required.";
    if (!preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) $errors[] = "A valid phone number is required.";

    // Password validation: min 8 chars, at least 1 letter and 1 number
    if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must be at least 8 characters and include both letters and numbers.";
    }
    if ($password !== $confirm_password) $errors[] = "Passwords do not match.";

    if (empty($errors)) {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $errors[] = "An account with this email already exists.";
        }
    }

    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $email, $phone, $hashed);
        if ($stmt->execute()) {
            set_flash('success', 'Account created successfully! Please log in.');
            redirect('login.php');
        } else {
            $errors[] = "Registration failed. Please try again.";
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="auth-wrapper">
  <div class="auth-card">
    <div class="text-center mb-4">
      <i class="fa-solid fa-user-plus fa-2x text-primary mb-2"></i>
      <h4 class="fw-bold">Create Your Account</h4>
      <p class="text-muted small">Sign up to start booking appointments.</p>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST" class="needs-validation" novalidate>
      <div class="mb-3">
        <label for="full_name">Full Name</label>
        <input type="text" class="form-control" id="full_name" name="full_name" required
               value="<?php echo htmlspecialchars($old['full_name']); ?>">
        <div class="invalid-feedback">Please enter your full name.</div>
      </div>
      <div class="mb-3">
        <label for="email">Email Address</label>
        <input type="email" class="form-control" id="email" name="email" required
               value="<?php echo htmlspecialchars($old['email']); ?>">
        <div class="invalid-feedback">Please enter a valid email.</div>
      </div>
      <div class="mb-3">
        <label for="phone">Phone Number</label>
        <input type="text" class="form-control" id="phone" name="phone" required
               value="<?php echo htmlspecialchars($old['phone']); ?>">
        <div class="invalid-feedback">Please enter a valid phone number.</div>
      </div>
      <div class="mb-3">
        <label for="password">Password</label>
        <input type="password" class="form-control" id="password" name="password" required minlength="8">
        <div class="form-text">At least 8 characters, with letters and numbers.</div>
      </div>
      <div class="mb-3">
        <label for="confirm_password">Confirm Password</label>
        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
        <div class="invalid-feedback">Passwords must match.</div>
      </div>
      <button type="submit" class="btn btn-primary w-100 py-2">Create Account</button>
    </form>
    <p class="text-center small text-muted mt-3 mb-0">
      Already have an account? <a href="login.php">Log in</a>
    </p>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
