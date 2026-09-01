<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_admin_login();

$search = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? '';
$sort = $_GET['sort'] ?? 'date_desc';

$where = "WHERE 1=1";
$params = [];
$types = "";

if ($search !== '') {
    $where .= " AND (a.title LIKE ? OR a.appointment_code LIKE ? OR u.full_name LIKE ? OR u.email LIKE ?)";
    $like = "%$search%";
    $params = array_merge($params, [$like, $like, $like, $like]);
    $types .= "ssss";
}
if (in_array($statusFilter, ['Pending', 'Approved', 'Completed', 'Rejected'])) {
    $where .= " AND a.status = ?";
    $params[] = $statusFilter;
    $types .= "s";
}

$orderMap = [
    'date_desc' => 'a.appointment_date DESC, a.appointment_time DESC',
    'date_asc'  => 'a.appointment_date ASC, a.appointment_time ASC',
];
$orderBy = $orderMap[$sort] ?? $orderMap['date_desc'];

$query = "SELECT a.appointment_code, u.full_name, u.email, u.phone, a.title, a.category, a.appointment_date, a.appointment_time, a.status, a.remarks, a.created_at
          FROM appointments a JOIN users u ON a.user_id = u.id $where ORDER BY $orderBy";

$stmt = $conn->prepare($query);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$filename = "appointments_export_" . date('Y-m-d_H-i-s') . ".csv";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

$output = fopen('php://output', 'w');

// Header row
fputcsv($output, ['Appointment ID', 'User Name', 'User Email', 'User Phone', 'Title', 'Category', 'Date', 'Time', 'Status', 'Remarks', 'Created At']);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['appointment_code'],
        $row['full_name'],
        $row['email'],
        $row['phone'],
        $row['title'],
        $row['category'],
        $row['appointment_date'],
        $row['appointment_time'],
        $row['status'],
        $row['remarks'],
        $row['created_at']
    ]);
}

fclose($output);
exit();
