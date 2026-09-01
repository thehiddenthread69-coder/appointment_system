<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_admin_login();
$pageTitle = 'Admin Calendar View';
$root = get_root_prefix();

// Fetch all appointments for admin calendar
$res = $conn->query("SELECT a.appointment_code, a.title, a.category, a.appointment_date, a.appointment_time, a.status, u.full_name
                    FROM appointments a JOIN users u ON a.user_id = u.id");

$events = [];
$statusColors = [
    'Pending'   => '#ffc107',
    'Approved'  => '#0d6efd',
    'Completed' => '#198754',
    'Rejected'  => '#dc3545'
];

while ($a = $res->fetch_assoc()) {
    $events[] = [
        'title' => $a['appointment_code'] . ' (' . $a['full_name'] . '): ' . $a['title'],
        'start' => $a['appointment_date'] . 'T' . $a['appointment_time'],
        'backgroundColor' => $statusColors[$a['status']] ?? '#6c757d',
        'borderColor' => $statusColors[$a['status']] ?? '#6c757d',
    ];
}

require_once __DIR__ . '/../includes/header.php';
?>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<div class="dashboard-wrapper">
  <?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
  <div class="dashboard-content">
    <h3 class="fw-bold mb-1">Master Calendar</h3>
    <p class="text-muted mb-4">Visual schedule of all system-wide user appointments.</p>

    <div class="table-surface">
      <div id="calendar"></div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        events: <?php echo json_encode($events); ?>
    });
    calendar.render();
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>