<?php
require_once __DIR__ . '/config/session.php';
$pageTitle = 'FAQ';
require_once __DIR__ . '/includes/header.php';

$faqs = [
    ["How do I book an appointment?", "Register for an account, log in, and use the \"Book Appointment\" option on your dashboard. Fill in the title, category, date, time, and description, then submit."],
    ["How do I track my appointment status?", "Go to \"My Appointments\" on your dashboard to see all your bookings, or use \"Track by ID\" to look up a specific appointment using its appointment code."],
    ["Can I cancel an appointment?", "Yes. Appointments that are still Pending or Approved can be cancelled from the \"My Appointments\" page. Completed appointments cannot be cancelled."],
    ["What do the different statuses mean?", "Pending: awaiting admin review. Approved: confirmed by the admin. Completed: the appointment has taken place. Rejected: the admin was unable to approve the request (check remarks for details)."],
    ["Who approves appointments?", "Appointments are reviewed and approved, rejected, or marked completed by an administrator from the Admin Dashboard."],
    ["Is my data secure?", "Passwords are hashed before storage, and all forms include both client-side and server-side validation to protect your data."],
];
?>
<section class="container py-5">
  <h2 class="section-title text-center">Frequently Asked Questions</h2>
  <p class="section-sub text-center col-lg-7 mx-auto">Everything you need to know about booking and tracking appointments.</p>

  <div class="col-lg-8 mx-auto">
    <div class="accordion" id="faqAccordion">
      <?php foreach ($faqs as $i => $faq): ?>
        <div class="accordion-item mb-2 rounded">
          <h2 class="accordion-header">
            <button class="accordion-button <?php echo $i === 0 ? '' : 'collapsed'; ?>" type="button"
                    data-bs-toggle="collapse" data-bs-target="#faq<?php echo $i; ?>">
              <?php echo htmlspecialchars($faq[0]); ?>
            </button>
          </h2>
          <div id="faq<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $i === 0 ? 'show' : ''; ?>"
               data-bs-parent="#faqAccordion">
            <div class="accordion-body text-muted">
              <?php echo htmlspecialchars($faq[1]); ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
