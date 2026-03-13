<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

// Permission check temporarily disabled

$db = new Database();

// Get filters from URL
$status_filter = $_GET['status'] ?? '';
$admin_filter = $_GET['admin_id'] ?? '';
$date_filter = $_GET['date'] ?? '';

// Build query
$where_conditions = [];
$params = [];

if ($status_filter) {
    $where_conditions[] = 'login_status = :status';
    $params[':status'] = $status_filter;
}

if ($admin_filter) {
    $where_conditions[] = 'admin_id = :admin_id';
    $params[':admin_id'] = $admin_filter;
}

if ($date_filter) {
    $where_conditions[] = 'DATE(created_at) = :date';
    $params[':date'] = $date_filter;
}

$where_clause = $where_conditions ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Get logs
$db->query("
    SELECT l.*, a.username, a.full_name 
    FROM admin_login_logs l 
    LEFT JOIN admin_users a ON l.admin_id = a.id 
    $where_clause 
    ORDER BY l.created_at DESC
");

foreach ($params as $key => $value) {
    $db->bind($key, $value);
}
$logs = $db->resultSet();

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="admin_login_logs_' . date('Y-m-d') . '.csv"');

// Output CSV
$output = fopen('php://output', 'w');
fputcsv($output, ['Date/Time', 'Admin User', 'Username', 'Status', 'IP Address', 'Failure Reason', 'User Agent']);

foreach ($logs as $log) {
    fputcsv($output, [
        $log['created_at'],
        $log['full_name'] ?? 'Unknown',
        $log['username'] ?? 'unknown',
        $log['login_status'],
        $log['ip_address'],
        $log['failure_reason'] ?? '',
        $log['user_agent']
    ]);
}

fclose($output);
?>