<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';
require_once '../includes/AdminAuth.php';

$page_title = 'Security Dashboard';
$db = new Database();
$auth = new AdminAuth();

// Permission check temporarily disabled

// Get security stats
$db->query('SELECT COUNT(*) as total FROM admin_login_logs WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)');
$total_logins_24h = $db->single()['total'];

$db->query('SELECT COUNT(*) as total FROM admin_login_logs WHERE login_status = "failed" AND created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)');
$failed_logins_24h = $db->single()['total'];

$db->query('SELECT COUNT(*) as total FROM admin_users WHERE status = "locked"');
$locked_accounts = $db->single()['total'];

$db->query('SELECT COUNT(*) as total FROM admin_users WHERE last_login >= DATE_SUB(NOW(), INTERVAL 7 DAY)');
$active_admins = $db->single()['total'];

// Recent failed logins
$db->query('
    SELECT l.*, a.username, a.full_name 
    FROM admin_login_logs l 
    LEFT JOIN admin_users a ON l.admin_id = a.id 
    WHERE l.login_status IN ("failed", "blocked") 
    ORDER BY l.created_at DESC 
    LIMIT 10
');
$recent_failures = $db->resultSet();

// Top IPs with failed attempts
$db->query('
    SELECT ip_address, COUNT(*) as attempts 
    FROM admin_login_logs 
    WHERE login_status = "failed" AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
    GROUP BY ip_address 
    ORDER BY attempts DESC 
    LIMIT 5
');
$suspicious_ips = $db->resultSet();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="main-content">
    <div class="content-area">
        <!-- Header -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Security Dashboard</h1>
                    <p class="text-slate-600">Monitor system security and admin activities</p>
                </div>
                <div class="flex gap-3">
                    <a href="login-logs.php" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
                        📊 View All Logs
                    </a>
                    <a href="../dashboard.php" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors text-sm">
                        ← Back
                    </a>
                </div>
            </div>
        </div>

        <!-- Security Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <span class="text-2xl">🔐</span>
                    </div>
                    <div class="ml-4">
                        <div class="text-2xl font-bold text-slate-900"><?php echo $total_logins_24h; ?></div>
                        <div class="text-sm text-slate-600">Total Logins (24h)</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <span class="text-2xl">❌</span>
                    </div>
                    <div class="ml-4">
                        <div class="text-2xl font-bold text-red-600"><?php echo $failed_logins_24h; ?></div>
                        <div class="text-sm text-slate-600">Failed Logins (24h)</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <span class="text-2xl">🔒</span>
                    </div>
                    <div class="ml-4">
                        <div class="text-2xl font-bold text-orange-600"><?php echo $locked_accounts; ?></div>
                        <div class="text-sm text-slate-600">Locked Accounts</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <span class="text-2xl">👥</span>
                    </div>
                    <div class="ml-4">
                        <div class="text-2xl font-bold text-green-600"><?php echo $active_admins; ?></div>
                        <div class="text-sm text-slate-600">Active Admins (7d)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Failed Logins -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
                <div class="p-6 border-b border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-900">Recent Failed Logins</h3>
                    <p class="text-sm text-slate-600">Latest security incidents</p>
                </div>
                <div class="p-6">
                    <?php if (empty($recent_failures)): ?>
                        <div class="text-center py-8 text-slate-500">
                            <div class="text-4xl mb-2">✅</div>
                            <p>No recent failed login attempts</p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($recent_failures as $failure): ?>
                            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                        <span class="text-red-600 text-sm">⚠️</span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-slate-900">
                                            <?php echo $failure['username'] ? htmlspecialchars($failure['username']) : 'Unknown User'; ?>
                                        </div>
                                        <div class="text-xs text-slate-600">
                                            <?php echo htmlspecialchars($failure['ip_address']); ?> • 
                                            <?php echo date('M j, H:i', strtotime($failure['created_at'])); ?>
                                        </div>
                                    </div>
                                </div>
                                <span class="text-xs px-2 py-1 bg-red-100 text-red-800 rounded-full">
                                    <?php echo ucfirst($failure['login_status']); ?>
                                </span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Suspicious IPs -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
                <div class="p-6 border-b border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-900">Suspicious IP Addresses</h3>
                    <p class="text-sm text-slate-600">IPs with multiple failed attempts (7 days)</p>
                </div>
                <div class="p-6">
                    <?php if (empty($suspicious_ips)): ?>
                        <div class="text-center py-8 text-slate-500">
                            <div class="text-4xl mb-2">🛡️</div>
                            <p>No suspicious activity detected</p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($suspicious_ips as $ip): ?>
                            <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                                        <span class="text-orange-600 text-sm">🌐</span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-slate-900">
                                            <?php echo htmlspecialchars($ip['ip_address']); ?>
                                        </div>
                                        <div class="text-xs text-slate-600">
                                            <?php echo $ip['attempts']; ?> failed attempts
                                        </div>
                                    </div>
                                </div>
                                <button onclick="blockIP('<?php echo htmlspecialchars($ip['ip_address']); ?>')" 
                                        class="text-xs px-3 py-1 bg-red-600 text-white rounded-full hover:bg-red-700">
                                    Block
                                </button>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-6 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Security Management</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="permissions.php" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <span class="text-blue-600">🔑</span>
                    </div>
                    <div>
                        <div class="font-medium text-slate-900">Manage Permissions</div>
                        <div class="text-sm text-slate-600">System permissions</div>
                    </div>
                </a>

                <a href="role-permissions.php" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                        <span class="text-green-600">👥</span>
                    </div>
                    <div>
                        <div class="font-medium text-slate-900">Role Permissions</div>
                        <div class="text-sm text-slate-600">Assign permissions to roles</div>
                    </div>
                </a>

                <a href="../admin-users/" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                        <span class="text-purple-600">⚙️</span>
                    </div>
                    <div>
                        <div class="font-medium text-slate-900">Admin Users</div>
                        <div class="text-sm text-slate-600">Manage admin accounts</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.main-content { background-color: #f8fafc; min-height: 100vh; padding: 0.75rem; }
.content-area { max-width: 1200px; margin: 0 auto; }
</style>

<script>
function blockIP(ip) {
    if (confirm(`Block IP address ${ip}? This will prevent all access from this IP.`)) {
        // In a real implementation, you would make an AJAX call to block the IP
        alert('IP blocking functionality would be implemented here');
    }
}

// Auto-refresh every 30 seconds
setInterval(() => {
    window.location.reload();
}, 30000);
</script>

<?php include '../includes/footer.php'; ?>