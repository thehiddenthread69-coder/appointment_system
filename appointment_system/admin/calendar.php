<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_admin_login();
$pageTitle = 'Master Calendar';
$root = get_root_prefix();

// Fetch all appointments for admin calendar
$res = $conn->query("SELECT a.appointment_code, a.title, a.category, a.appointment_date, a.appointment_time, a.status, a.description, a.remarks, u.full_name, u.email
                    FROM appointments a JOIN users u ON a.user_id = u.id");

$events = [];
$statusColors = [
    'Pending'   => '#f5a623',
    'Approved'  => '#4f6ef7',
    'Completed' => '#17c3b2',
    'Rejected'  => '#e5484d'
];

while ($a = $res->fetch_assoc()) {
    $events[] = [
        'id'        => $a['appointment_code'],
        'title'     => $a['appointment_code'] . ' (' . $a['full_name'] . '): ' . $a['title'],
        'start'     => $a['appointment_date'] . 'T' . $a['appointment_time'],
        'backgroundColor' => $statusColors[$a['status']] ?? '#6c757d',
        'borderColor'     => $statusColors[$a['status']] ?? '#6c757d',
        'extendedProps'   => [
            'user'        => $a['full_name'] . ' (' . $a['email'] . ')',
            'category'    => $a['category'],
            'time'        => date('h:i A', strtotime($a['appointment_time'])),
            'date'        => date('d M Y', strtotime($a['appointment_date'])),
            'status'      => $a['status'],
            'description' => $a['description'] ?: 'None',
            'remarks'     => $a['remarks'] ?: 'None'
        ]
    ];
}

require_once __DIR__ . '/../includes/header.php';
?>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<div class="dashboard-wrapper">
  <?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
  <div class="dashboard-content">
    <h3 class="fw-bold mb-1">Master Calendar</h3>
    <p class="text-muted mb-4">Click on any scheduled event to view user details and appointment info.</p>

    <div class="table-surface">
      <div id="calendar"></div>
    </div>
  </div>
</div>

<!-- Event Details Modal -->
<div class="modal fade" id="eventModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="background:var(--surface); color:var(--text);">
      <div class="modal-header">
        <h6 class="modal-title fw-bold" id="eventModalTitle">Appointment Details</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><strong>Applicant User:</strong> <span id="eventUser"></span></p>
        <p><strong>Date & Time:</strong> <span id="eventDate"></span> at <span id="eventTime"></span></p>
        <p><strong>Category:</strong> <span id="eventCat"></span></p>
        <p><strong>Status:</strong> <span id="eventStatus" class="badge"></span></p>
        <p><strong>Description:</strong> <span id="eventDesc"></span></p>
        <p><strong>Remarks:</strong> <span id="eventRemarks"></span></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var eventModal = new bootstrap.Modal(document.getElementById('eventModal'));

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        events: <?php echo json_encode($events); ?>,
        eventClick: function(info) {
            var props = info.event.extendedProps;
            document.getElementById('eventModalTitle').innerText = info.event.title;
            document.getElementById('eventUser').innerText = props.user;
            document.getElementById('eventDate').innerText = props.date;
            document.getElementById('eventTime').innerText = props.time;
            document.getElementById('eventCat').innerText = props.category;
            document.getElementById('eventStatus').innerText = props.status;
            document.getElementById('eventStatus').className = 'badge bg-' + (props.status === 'Approved' ? 'primary' : (props.status === 'Completed' ? 'success' : (props.status === 'Pending' ? 'warning' : 'danger')));
            document.getElementById('eventDesc').innerText = props.description;
            document.getElementById('eventRemarks').innerText = props.remarks;
            eventModal.show();
        }
    });
    calendar.render();
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>