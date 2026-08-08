<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
$pageTitle = 'Admin Login';
$root = get_root_prefix();

if (isset($_SESSION['admin_id'])) redirect('admin_dashboard.php');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = "Please enter both username and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password, full_name FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['full_name'];
                redirect('admin_dashboard.php');
            } else {
                $errors[] = "Invalid username or password.";
            }
        } else {
            $errors[] = "Invalid username or password.";
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="auth-wrapper">
  <div class="auth-card">
    <div class="text-center mb-4">
      <i class="fa-solid fa-user-shield fa-2x text-primary mb-2"></i>
      <h4 class="fw-bold">Admin Login</h4>
      <p class="text-muted small">Restricted access — administrators only.</p>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?></ul>
      </div>
    <?php endif; ?>

    <form method="POST" class="needs-validation" novalidate>
      <div class="mb-3">
        <label for="username">Username</label>
        <input type="text" class="form-control" id="username" name="username" required autofocus>
        <div class="invalid-feedback">Please enter the admin username.</div>
      </div>
      <div class="mb-3">
        <label for="password">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
        <div class="invalid-feedback">Please enter the password.</div>
      </div>
      <button type="submit" class="btn btn-primary w-100 py-2">Login as Admin</button>
    </form>
    <p class="text-center small mt-3">
      <a href="<?php echo $root; ?>login.php" class="text-muted"><i class="fa-solid fa-arrow-left"></i> Back to user login</a>
    </p>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
