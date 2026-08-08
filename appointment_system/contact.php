<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Contact Us';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = "Name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email is required.";
    if ($message === '') $errors[] = "Message cannot be empty.";

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        if ($stmt->execute()) {
            // Email notification placeholder — integrate PHPMailer / SMTP here in production.
            // mail($email, "We received your message", "Thanks for contacting ApptTrack...");
            set_flash('success', 'Thanks for reaching out! We will get back to you shortly.');
            redirect('contact.php');
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="container py-5">
  <h2 class="section-title text-center">Contact Us</h2>
  <p class="section-sub text-center col-lg-7 mx-auto">Questions, feedback, or issues booking an
  appointment? Send us a message.</p>

  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="card-surface">
        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?>
            </ul>
          </div>
        <?php endif; ?>
        <form method="POST" class="needs-validation" novalidate>
          <div class="row g-3">
            <div class="col-md-6">
              <label for="name">Full Name</label>
              <input type="text" class="form-control" id="name" name="name" required
                     value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
              <div class="invalid-feedback">Please enter your name.</div>
            </div>
            <div class="col-md-6">
              <label for="email">Email</label>
              <input type="email" class="form-control" id="email" name="email" required
                     value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
              <div class="invalid-feedback">Please enter a valid email.</div>
            </div>
            <div class="col-12">
              <label for="subject">Subject</label>
              <input type="text" class="form-control" id="subject" name="subject"
                     value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
            </div>
            <div class="col-12">
              <label for="message">Message</label>
              <textarea class="form-control" id="message" name="message" rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
              <div class="invalid-feedback">Please enter a message.</div>
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-paper-plane me-1"></i> Send Message</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
