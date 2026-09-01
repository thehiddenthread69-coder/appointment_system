<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_admin_login();
$pageTitle = 'User Reviews';
$root = get_root_prefix();

// Ensure reviews table exists
$conn->query("CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL UNIQUE,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    review_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reviews_appointment
        FOREIGN KEY (appointment_id) REFERENCES appointments(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_reviews_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB");

// Fetch reviews
$query = "SELECT r.*, a.appointment_code, a.title as appointment_title, u.full_name, u.email
          FROM reviews r
          JOIN appointments a ON r.appointment_id = a.id
          JOIN users u ON r.user_id = u.id
          ORDER BY r.created_at DESC";
$reviews = $conn->query($query);

// Calculate Average Rating
$avgQuery = $conn->query("SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews");
$avgData = $avgQuery ? $avgQuery->fetch_assoc() : ['avg_rating' => 0, 'total_reviews' => 0];

require_once __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-wrapper">
  <?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
  <div class="dashboard-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="fw-bold mb-1">User Reviews & Feedback</h3>
        <p class="text-muted mb-0">Ratings and reviews submitted by users for completed appointments.</p>
      </div>
      <div class="card-surface py-2 px-3 d-flex align-items-center gap-3">
        <div class="fs-2 text-warning fw-bold"><i class="fa-solid fa-star me-1"></i><?php echo number_format($avgData['avg_rating'] ?: 0, 1); ?></div>
        <div>
          <div class="fw-bold">Average Rating</div>
          <small class="text-muted"><?php echo $avgData['total_reviews']; ?> Total Reviews</small>
        </div>
      </div>
    </div>

    <div class="table-surface">
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>User</th>
              <th>Appointment</th>
              <th>Rating</th>
              <th>Feedback</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$reviews || $reviews->num_rows === 0): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">No reviews submitted yet.</td></tr>
            <?php else: while ($r = $reviews->fetch_assoc()): ?>
              <tr>
                <td>#<?php echo $r['id']; ?></td>
                <td>
                  <div class="fw-semibold"><?php echo htmlspecialchars($r['full_name']); ?></div>
                  <div class="small text-muted"><?php echo htmlspecialchars($r['email']); ?></div>
                </td>
                <td>
                  <div class="fw-semibold"><?php echo htmlspecialchars($r['appointment_code']); ?></div>
                  <div class="small text-muted"><?php echo htmlspecialchars($r['appointment_title']); ?></div>
                </td>
                <td>
                  <div class="text-warning">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                      <i class="fa-<?php echo $i <= $r['rating'] ? 'solid' : 'regular'; ?> fa-star"></i>
                    <?php endfor; ?>
                  </div>
                </td>
                <td style="max-width: 300px; white-space: normal;">
                  <?php echo $r['review_text'] ? nl2br(htmlspecialchars($r['review_text'])) : '<span class="text-muted">—</span>'; ?>
                </td>
                <td class="small text-muted"><?php echo date('d M Y, h:i A', strtotime($r['created_at'])); ?></td>
              </tr>
            <?php endwhile; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>