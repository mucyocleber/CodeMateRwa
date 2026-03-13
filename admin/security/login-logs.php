<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';
require_once '../includes/AdminAuth.php';

$page_title = 'Login Logs';
$db = new Database();
$auth = new AdminAuth();

// Permission check temporarily disabled

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Filters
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

// Get total count
$db->query("SELECT COUNT(*) as total FROM admin_login_logs $where_clause");
foreach ($params as $key => $value) {
    $db->bind($key, $value);
}
$total_logs = $db->single()['total'];
$total_pages = ceil($total_logs / $limit);

// Get logs with admin info
$db->query("
    SELECT l.*, a.username, a.full_name 
    FROM admin_login_logs l 
    LEFT JOIN admin_users a ON l.admin_id = a.id 
    $where_clause 
    ORDER BY l.created_at DESC 
    LIMIT :limit OFFSET :offset
");

foreach ($params as $key => $value) {
    $db->bind($key, $value);
}
$db->bind(':limit', $limit);
$db->bind(':offset', $offset);
$logs = $db->resultSet();

// Get admin users for filter
$db->query('SELECT id, username, full_name FROM admin_users ORDER BY username');
$admin_users = $db->resultSet();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="main-content">
    <div class="content-area">
        <!-- Header -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Login Logs</h1>
                    <p class="text-slate-600">Monitor admin login activities and security events</p>
                </div>
                <div class="flex gap-3">
                    <button onclick="exportLogs()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm">
                        📊 Export
                    </button>
                    <a href="../dashboard.php" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors text-sm">
                        ← Back
                    </a>
                </div>
            </div>
            
            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <?php
                $db->query('SELECT login_status, COUNT(*) as count FROM admin_login_logs WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR) GROUP BY login_status');
                $stats = $db->resultSet();
                $stat_counts = ['success' => 0, 'failed' => 0, 'blocked' => 0];
                foreach ($stats as $stat) {
                    $stat_counts[$stat['login_status']] = $stat['count'];
                }
                ?>
                <div class="bg-green-50 p-4 rounded-lg">
                    <div class="text-2xl font-bold text-green-600"><?php echo $stat_counts['success']; ?></div>
                    <div class="text-sm text-green-700">Successful (24h)</div>
                </div>
                <div class="bg-red-50 p-4 rounded-lg">
                    <div class="text-2xl font-bold text-red-600"><?php echo $stat_counts['failed']; ?></div>
                    <div class="text-sm text-red-700">Failed (24h)</div>
                </div>
                <div class="bg-orange-50 p-4 rounded-lg">
                    <div class="text-2xl font-bold text-orange-600"><?php echo $stat_counts['blocked']; ?></div>
                    <div class="text-sm text-orange-700">Blocked (24h)</div>
                </div>
                <div class="bg-blue-50 p-4 rounded-lg">
                    <div class="text-2xl font-bold text-blue-600"><?php echo $total_logs; ?></div>
                    <div class="text-sm text-blue-700">Total Logs</div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6 shadow-sm">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                        <option value="">All Status</option>
                        <option value="success" <?php echo $status_filter === 'success' ? 'selected' : ''; ?>>Success</option>
                        <option value="failed" <?php echo $status_filter === 'failed' ? 'selected' : ''; ?>>Failed</option>
                        <option value="blocked" <?php echo $status_filter === 'blocked' ? 'selected' : ''; ?>>Blocked</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Admin User</label>
                    <select name="admin_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                        <option value="">All Users</option>
                        <?php foreach ($admin_users as $admin): ?>
                        <option value="<?php echo $admin['id']; ?>" <?php echo $admin_filter == $admin['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($admin['full_name'] . ' (' . $admin['username'] . ')'); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Date</label>
                    <input type="date" name="date" value="<?php echo htmlspecialchars($date_filter); ?>" 
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        Filter
                    </button>
                    <a href="login-logs.php" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors">
                        Clear
                    </a>
                </div>
            </form>
        </div>

        <!-- Logs Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Time</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Admin</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">IP Address</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Reason</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <?php foreach ($logs as $log): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">
                                <?php echo date('M j, Y H:i:s', strtotime($log['created_at'])); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if ($log['admin_id']): ?>
                                    <div class="text-sm font-medium text-slate-900"><?php echo htmlspecialchars($log['full_name'] ?? 'Unknown'); ?></div>
                                    <div class="text-sm text-slate-500">@<?php echo htmlspecialchars($log['username'] ?? 'unknown'); ?></div>
                                <?php else: ?>
                                    <span class="text-sm text-slate-400">Unknown User</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    <?php 
                                    echo $log['login_status'] === 'success' ? 'bg-green-100 text-green-800' : 
                                        ($log['login_status'] === 'failed' ? 'bg-red-100 text-red-800' : 'bg-orange-100 text-orange-800');
                                    ?>">
                                    <?php echo ucfirst($log['login_status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">
                                <?php echo htmlspecialchars($log['ip_address']); ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500">
                                <?php echo htmlspecialchars($log['failure_reason'] ?? '-'); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="flex justify-center mt-6">
            <nav class="flex space-x-2">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&status=<?php echo $status_filter; ?>&admin_id=<?php echo $admin_filter; ?>&date=<?php echo $date_filter; ?>" 
                       class="px-3 py-2 text-sm font-medium rounded-md <?php echo $i == $page ? 'bg-blue-600 text-white' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50'; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.main-content { background-color: #f8fafc; min-height: 100vh; padding: 0.75rem; }
.content-area { max-width: 1200px; margin: 0 auto; }
</style>

<script>
function exportLogs() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', '1');
    window.location.href = 'export-logs.php?' + params.toString();
}
</script>

<?php include '../includes/footer.php'; ?>