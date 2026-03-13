<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

header('Content-Type: application/json');

$db = new Database();

try {
    // Get stats
    $db->query('SELECT COUNT(*) as total FROM users WHERE status = "verified"');
    $total_users = $db->single()['total'] ?? 0;

    $db->query('SELECT COUNT(*) as total FROM articles');
    $total_articles = $db->single()['total'] ?? 0;

    $db->query('SELECT COUNT(*) as total FROM events');
    $total_events = $db->single()['total'] ?? 0;

    // Try multiple project table names
    $total_projects = 0;
    try {
        $db->query('SELECT COUNT(*) as total FROM portfolio_projects');
        $total_projects = $db->single()['total'] ?? 0;
    } catch (Exception $e) {
        try {
            $db->query('SELECT COUNT(*) as total FROM projects');
            $total_projects = $db->single()['total'] ?? 0;
        } catch (Exception $e2) {
            try {
                $db->query('SELECT COUNT(*) as total FROM community_projects');
                $total_projects = $db->single()['total'] ?? 0;
            } catch (Exception $e3) {
                $total_projects = 0;
            }
        }
    }

    $db->query('SELECT COUNT(*) as total FROM contacts WHERE status = "new"');
    $unread_messages = $db->single()['total'] ?? 0;

    $db->query('SELECT SUM(views) as total FROM articles');
    $total_views = $db->single()['total'] ?? 0;

    $db->query('SELECT COUNT(*) as total FROM newsletter_subscribers WHERE status = "active"');
    $newsletter_subscribers = $db->single()['total'] ?? 0;

    $db->query('SELECT COUNT(*) as total FROM event_registrations');
    $total_registrations = $db->single()['total'] ?? 0;

    // System health
    $server_load = sys_getloadavg()[0] ?? 0;
    $disk_usage = disk_free_space('.') ? round((1 - disk_free_space('.') / disk_total_space('.')) * 100, 1) : 0;
    $memory_usage = round(memory_get_usage(true) / 1024 / 1024, 1);

    // Recent activities
    $db->query('(SELECT "user" as type, full_name as title, created_at FROM users ORDER BY created_at DESC LIMIT 2)
    UNION ALL
    (SELECT "article" as type, title, created_at FROM articles ORDER BY created_at DESC LIMIT 2)
    UNION ALL
    (SELECT "event" as type, title, created_at FROM events ORDER BY created_at DESC LIMIT 2)
    ORDER BY created_at DESC LIMIT 5');
    $recent_activities = $db->resultSet();

    echo json_encode([
        'success' => true,
        'stats' => [
            'users' => $total_users,
            'articles' => $total_articles,
            'events' => $total_events,
            'projects' => $total_projects,
            'messages' => $unread_messages,
            'views' => $total_views,
            'registrations' => $total_registrations,
            'total' => $total_users + $total_articles + $total_events + $total_projects
        ],
        'system' => [
            'server_load' => number_format($server_load, 2),
            'disk_usage' => $disk_usage,
            'memory_usage' => $memory_usage,
            'subscribers' => $newsletter_subscribers
        ],
        'activities' => $recent_activities
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching dashboard data: ' . $e->getMessage()
    ]);
}
?>