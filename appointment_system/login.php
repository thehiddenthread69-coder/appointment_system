<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Login';

if (isset($_SESSION['user_id'])) redirect('user/dashboard.php');

$errors = [];
$old_email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $old_email = $email;

    if ($email === '' || $password === '') {
        $errors[] = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, email, password, profile_pic FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_pic'] = $user['profile_pic'];
                redirect('user/dashboard.php');
            } else {
                $errors[] = "Invalid email or password.";
            }
        } else {
            $errors[] = "Invalid email or password.";
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="auth-wrapper">
  <div class="auth-card">
    <div class="text-center mb-4">
      <i class="fa-solid fa-right-to-bracket fa-2x text-primary mb-2"></i>
      <h4 class="fw-bold">Welcome Back</h4>
      <p class="text-muted small">Log in to manage your appointments.</p>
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
        <label for="email">Email Address</label>
        <input type="email" class="form-control" id="email" name="email" required
               value="<?php echo htmlspecialchars($old_email); ?>">
        <div class="invalid-feedback">Please enter your email.</div>
      </div>
      <div class="mb-3">
        <label for="password">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
        <div class="invalid-feedback">Please enter your password.</div>
      </div>
      <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
    </form>
    <p class="text-center small text-muted mt-3 mb-1">
      Don't have an account? <a href="register.php">Sign up</a>
    </p>
    <p class="text-center small">
      <a href="admin/admin_login.php" class="text-muted"><i class="fa-solid fa-user-shield"></i> Admin Login</a>
    </p>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
