<?php
require_once 'includes/auth_check.php';
require_once '../config/database.php';

$page_title = 'Dashboard';
$db = new Database();

$db->query('SELECT username, full_name, role FROM admin_users WHERE id = :id');
$db->bind(':id', $_SESSION['admin_id']);
$currentAdmin = $db->single();

$db->query('SELECT COUNT(*) as total FROM users WHERE status = "active"');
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

// Additional professional stats
$db->query('SELECT COUNT(*) as total FROM internship_applications');
$total_internships = $db->single()['total'] ?? 0;

$db->query('SELECT COUNT(*) as total FROM contacts WHERE status = "new"');
$unread_messages = $db->single()['total'] ?? 0;

$db->query('SELECT COUNT(*) as total FROM newsletter_subscribers WHERE status = "active"');
$newsletter_subscribers = $db->single()['total'] ?? 0;

$db->query('SELECT COUNT(*) as total FROM partners WHERE status = "pending"');
$pending_partners = $db->single()['total'] ?? 0;

$db->query('SELECT COUNT(*) as total FROM event_registrations');
$total_registrations = $db->single()['total'] ?? 0;

$db->query('SELECT COUNT(*) as total FROM testimonials WHERE status = "approved"');
$total_testimonials = $db->single()['total'] ?? 0;

$db->query('SELECT SUM(views) as total FROM articles');
$total_views = $db->single()['total'] ?? 0;

// System health metrics - Windows compatible
$server_load = function_exists('sys_getloadavg') ? sys_getloadavg()[0] : 0.0;
$disk_usage = disk_free_space('.') ? round((1 - disk_free_space('.') / disk_total_space('.')) * 100, 1) : 0;
$memory_usage = memory_get_usage(true) / 1024 / 1024; // MB

// Get unread notifications count (temporarily disabled)
$unread_notifications = 0;

// Get recent activities
$recent_activities = [];
try {
    $db->query('(SELECT "user" as type, full_name as title, created_at FROM users ORDER BY created_at DESC LIMIT 2)
    UNION ALL
    (SELECT "article" as type, title, created_at FROM articles ORDER BY created_at DESC LIMIT 2)
    UNION ALL
    (SELECT "event" as type, title, created_at FROM events ORDER BY created_at DESC LIMIT 2)
    ORDER BY created_at DESC LIMIT 5');
    $recent_activities = $db->resultSet();
} catch (Exception $e) {
    // Fallback to individual queries if UNION fails
    $activities = [];
    try {
        $db->query('SELECT "user" as type, full_name as title, created_at FROM users ORDER BY created_at DESC LIMIT 2');
        $activities = array_merge($activities, $db->resultSet());
    } catch (Exception $e) {}
    
    try {
        $db->query('SELECT "article" as type, title, created_at FROM articles ORDER BY created_at DESC LIMIT 2');
        $activities = array_merge($activities, $db->resultSet());
    } catch (Exception $e) {}
    
    try {
        $db->query('SELECT "event" as type, title, created_at FROM events ORDER BY created_at DESC LIMIT 2');
        $activities = array_merge($activities, $db->resultSet());
    } catch (Exception $e) {}
    
    // Sort by created_at and limit
    usort($activities, function($a, $b) {
        return strtotime($b['created_at']) - strtotime($a['created_at']);
    });
    $recent_activities = array_slice($activities, 0, 5);
}

include 'includes/header.php';
include 'includes/sidebar.php';

// Check for access denied message
$access_denied = isset($_GET['error']) && $_GET['error'] === 'access_denied';
?>

<?php if ($access_denied): ?>
<div style="position: fixed; top: 20px; right: 20px; z-index: 9999; background: #fee2e2; border: 1px solid #fecaca; color: #dc2626; padding: 1rem; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <div style="display: flex; align-items: center; gap: 0.5rem;">
        <span>🚫</span>
        <span>Access denied. You don't have permission to access that resource.</span>
        <button onclick="this.parentElement.parentElement.remove()" style="background: none; border: none; color: #dc2626; cursor: pointer; margin-left: 1rem;">×</button>
    </div>
</div>
<?php endif; ?>

<style>
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}
@media (max-width: 768px) {
    .main-content { padding: 0.5rem; }
    .content-area { padding: 0; }
    .main-grid { grid-template-columns: 1fr !important; }
    .bottom-grid { grid-template-columns: 1fr !important; }
    .wheel-container { max-width: 350px !important; height: 350px !important; }
    #recent-activities { max-height: 240px !important; }
}
@media (max-width: 480px) {
    .wheel-container { max-width: 320px !important; height: 320px !important; }
    #recent-activities { max-height: 200px !important; }
    #recent-activities > div { padding: 0.75rem !important; margin-bottom: 0.5rem !important; }
    #recent-activities .activity-icon { width: 32px !important; height: 32px !important; }
    #recent-activities .activity-text { font-size: 0.8rem !important; }
}
</style>
<div class="main-content">
    <div class="top-header">
        <div class="header-left">
            <div class="header-logo">
                <img src="logo/logo.png" alt="CodeMateRwa" onerror="this.style.display='none'; this.parentElement.innerHTML='CM';">
            </div>
            <div class="header-text">
                <h1><?php echo $page_title ?? 'Dashboard'; ?></h1>
                <div class="header-subtitle">Admin Portal</div>
            </div>
        </div>
        <div class="header-right">
            <div class="notification-wrapper" style="position: relative; margin-right: 1rem;">
                <button class="quick-btn" title="Notifications" onclick="toggleNotifications()" id="notificationBtn" style="position: relative;">
                    🔔
                    <span class="notification-badge" id="notificationBadge" style="<?php echo ($unread_notifications ?? 0) > 0 ? 'display: flex;' : 'display: none;'; ?>"><?php echo $unread_notifications ?? 0; ?></span>
                </button>
                <div class="notification-dropdown" id="notificationDropdown">
                    <div class="notification-header">
                        <span>Notifications</span>
                        <button onclick="markAllRead()" style="background: none; border: none; color: #3b82f6; cursor: pointer; font-size: 12px;">Mark all read</button>
                    </div>
                    <div class="notification-list" id="notificationList">
                        <!-- Notifications loaded via AJAX -->
                    </div>
                </div>
            </div>
            <div class="user-dropdown">
                <button class="user-trigger" onclick="toggleDropdown()">
                    <div style="width: 32px; height: 32px; background: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 14px;">
                        <?php echo strtoupper(substr($currentAdmin['username'] ?? 'AD', 0, 2)); ?>
                    </div>
                    <div style="display: flex; flex-direction: column; margin-left: 0.5rem;">
                        <div style="font-size: 14px; font-weight: 500; color: #1e293b;"><?php echo htmlspecialchars($currentAdmin['full_name'] ?? $currentAdmin['username'] ?? 'Admin'); ?></div>
                        <div style="font-size: 12px; color: #64748b;"><?php echo ucfirst($currentAdmin['role'] ?? 'Admin'); ?></div>
                    </div>
                </button>
                <div class="dropdown-menu" id="userDropdown">
                    <a href="profile.php" class="dropdown-item">
                        <span>👤</span>
                        <span>My Profile</span>
                    </a>
                    <a href="settings.php" class="dropdown-item">
                        <span>⚙️</span>
                        <span>Settings</span>
                    </a>
                    <a href="logout.php" class="dropdown-item logout">
                        <span>🚪</span>
                        <span>Sign Out</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="content-area">
            <!-- Stats Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
            <div style="background: white; border-radius: 12px; padding: 1rem; display: flex; align-items: center; gap: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; background: #3b82f6;">👥</div>
                <div style="flex: 1; min-width: 0;">
                    <div id="stat-users" style="font-size: 1.5rem; font-weight: 700; color: #1e293b;"><?php echo $total_users; ?></div>
                    <div style="font-size: 0.8rem; color: #64748b;">Users</div>
                </div>
            </div>
            <div style="background: white; border-radius: 12px; padding: 1rem; display: flex; align-items: center; gap: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; background: #10b981;">📰</div>
                <div style="flex: 1; min-width: 0;">
                    <div id="stat-articles" style="font-size: 1.5rem; font-weight: 700; color: #1e293b;"><?php echo $total_articles; ?></div>
                    <div style="font-size: 0.8rem; color: #64748b;">Articles</div>
                </div>
            </div>
            <div style="background: white; border-radius: 12px; padding: 1rem; display: flex; align-items: center; gap: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; background: #f59e0b;">📅</div>
                <div style="flex: 1; min-width: 0;">
                    <div id="stat-events" style="font-size: 1.5rem; font-weight: 700; color: #1e293b;"><?php echo $total_events; ?></div>
                    <div style="font-size: 0.8rem; color: #64748b;">Events</div>
                </div>
            </div>
            <div style="background: white; border-radius: 12px; padding: 1rem; display: flex; align-items: center; gap: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; background: #ef4444;">🚀</div>
                <div style="flex: 1; min-width: 0;">
                    <div id="stat-projects" style="font-size: 1.5rem; font-weight: 700; color: #1e293b;"><?php echo $total_projects; ?></div>
                    <div style="font-size: 0.8rem; color: #64748b;">Projects</div>
                </div>
            </div>
            <div style="background: white; border-radius: 12px; padding: 1rem; display: flex; align-items: center; gap: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; background: #8b5cf6;">🎓</div>
                <div style="flex: 1; min-width: 0;">
                    <div id="stat-internships" style="font-size: 1.5rem; font-weight: 700; color: #1e293b;"><?php echo $total_internships; ?></div>
                    <div style="font-size: 0.8rem; color: #64748b;">Internships</div>
                </div>
            </div>
            <div style="background: white; border-radius: 12px; padding: 1rem; display: flex; align-items: center; gap: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; background: #8b5cf6;">📧</div>
                <div style="flex: 1; min-width: 0;">
                    <div id="stat-messages" style="font-size: 1.5rem; font-weight: 700; color: #1e293b;"><?php echo $unread_messages; ?></div>
                    <div style="font-size: 0.8rem; color: #64748b;">Messages</div>
                </div>
            </div>
            <div style="background: white; border-radius: 12px; padding: 1rem; display: flex; align-items: center; gap: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; background: #06b6d4;">🎫</div>
                <div style="flex: 1; min-width: 0;">
                    <div id="stat-registrations" style="font-size: 1.5rem; font-weight: 700; color: #1e293b;"><?php echo $total_registrations; ?></div>
                    <div style="font-size: 0.8rem; color: #64748b;">Registrations</div>
                </div>
            </div>
            <div style="background: white; border-radius: 12px; padding: 1rem; display: flex; align-items: center; gap: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; background: #f97316;">⭐</div>
                <div style="flex: 1; min-width: 0;">
                    <div id="stat-testimonials" style="font-size: 1.5rem; font-weight: 700; color: #1e293b;"><?php echo $total_testimonials; ?></div>
                    <div style="font-size: 0.8rem; color: #64748b;">Testimonials</div>
                </div>
            </div>
        </div>
        
        <!-- Main Grid -->
        <div class="main-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-bottom: 2rem;">
            <!-- Wheel Section -->
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    <h3 style="font-size: 1.2rem; font-weight: 600; color: #1e293b;">Analytics Overview</h3>
                </div>
                <div style="position: relative; width: 100%; max-width: 450px; height: 450px; margin: 0 auto;" class="wheel-container">
                    <svg viewBox="0 0 450 450" style="width: 100%; height: 100%;">
                        <defs>
                            <linearGradient id="g1"><stop offset="0%" stop-color="#3b82f6"/><stop offset="100%" stop-color="#1d4ed8"/></linearGradient>
                            <linearGradient id="g2"><stop offset="0%" stop-color="#10b981"/><stop offset="100%" stop-color="#059669"/></linearGradient>
                            <linearGradient id="g3"><stop offset="0%" stop-color="#f59e0b"/><stop offset="100%" stop-color="#d97706"/></linearGradient>
                            <linearGradient id="g4"><stop offset="0%" stop-color="#ef4444"/><stop offset="100%" stop-color="#dc2626"/></linearGradient>
                        </defs>
                        <path d="M 225 75 A 150 150 0 0 1 375 225 L 285 225 A 60 60 0 0 0 225 165 Z" fill="url(#g1)" style="transition: all 0.3s ease;"/>
                        <path d="M 375 225 A 150 150 0 0 1 225 375 L 225 285 A 60 60 0 0 0 285 225 Z" fill="url(#g2)" style="transition: all 0.3s ease;"/>
                        <path d="M 225 375 A 150 150 0 0 1 75 225 L 165 225 A 60 60 0 0 0 225 285 Z" fill="url(#g3)" style="transition: all 0.3s ease;"/>
                        <path d="M 75 225 A 150 150 0 0 1 225 75 L 225 165 A 60 60 0 0 0 165 225 Z" fill="url(#g4)" style="transition: all 0.3s ease;"/>
                        
                        <!-- Users Section -->
                        <g transform="translate(300, 150)">
                            <circle cx="0" cy="0" r="18" fill="white" opacity="0.2"/>
                            <path d="M-7,-4 C-7,-7 -4,-10 0,-10 C4,-10 7,-7 7,-4 C7,0 4,4 0,4 C-4,4 -7,0 -7,-4 Z M-10,7 C-10,4 -7,0 0,0 C7,0 10,4 10,7 L10,11 L-10,11 Z" fill="white" stroke="none"/>
                            <text x="0" y="25" text-anchor="middle" fill="white" font-size="12" font-weight="600" id="wheel-users"><?php echo $total_users; ?></text>
                            <text x="0" y="35" text-anchor="middle" fill="white" font-size="9">Users</text>
                        </g>
                        
                        <!-- Articles Section -->
                        <g transform="translate(300, 300)">
                            <circle cx="0" cy="0" r="18" fill="white" opacity="0.2"/>
                            <path d="M-10,-8 L10,-8 L10,10 L-10,10 Z M-7,-5 L7,-5 M-7,-1 L7,-1 M-7,3 L7,3 M-7,7 L5,7" fill="none" stroke="white" stroke-width="2"/>
                            <text x="0" y="25" text-anchor="middle" fill="white" font-size="12" font-weight="600" id="wheel-articles"><?php echo $total_articles; ?></text>
                            <text x="0" y="35" text-anchor="middle" fill="white" font-size="9">Articles</text>
                        </g>
                        
                        <!-- Events Section -->
                        <g transform="translate(150, 300)">
                            <circle cx="0" cy="0" r="18" fill="white" opacity="0.2"/>
                            <path d="M-10,-8 L10,-8 L10,10 L-10,10 Z M-7,-10 L-7,-6 M7,-10 L7,-6 M-7,-3 L7,-3" fill="none" stroke="white" stroke-width="2"/>
                            <circle cx="-4" cy="1" r="1.5" fill="white"/>
                            <circle cx="0" cy="1" r="1.5" fill="white"/>
                            <circle cx="4" cy="1" r="1.5" fill="white"/>
                            <text x="0" y="25" text-anchor="middle" fill="white" font-size="12" font-weight="600" id="wheel-events"><?php echo $total_events; ?></text>
                            <text x="0" y="35" text-anchor="middle" fill="white" font-size="9">Events</text>
                        </g>
                        
                        <!-- Projects Section -->
                        <g transform="translate(150, 150)">
                            <circle cx="0" cy="0" r="18" fill="white" opacity="0.2"/>
                            <path d="M0,-10 L4,-6 L10,-6 L6,-2 L8,4 L0,1 L-8,4 L-6,-2 L-10,-6 L-4,-6 Z" fill="white" stroke="none"/>
                            <text x="0" y="25" text-anchor="middle" fill="white" font-size="12" font-weight="600" id="wheel-projects"><?php echo $total_projects; ?></text>
                            <text x="0" y="35" text-anchor="middle" fill="white" font-size="9">Projects</text>
                        </g>
                    </svg>
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100px; height: 100px; background: white; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; box-shadow: 0 4px 16px rgba(0,0,0,0.1);">
                        <div id="stat-total" style="font-size: 1.5rem; font-weight: 700; color: #1e293b;"><?php echo $total_users + $total_articles + $total_events + $total_projects; ?></div>
                        <div style="font-size: 0.8rem; color: #64748b;">Total</div>
                    </div>
                </div>
            </div>
            
            <!-- Actions Panel -->
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    <h3 style="font-size: 1.2rem; font-weight: 600; color: #1e293b;">Quick Actions</h3>
                </div>
                <div style="display: grid; gap: 0.75rem;">
                    <a href="articles/add.php" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #f8fafc; border-radius: 8px; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='#eff6ff'; this.style.transform='translateX(4px)'" onmouseout="this.style.background='#f8fafc'; this.style.transform='translateX(0)'">
                        <div style="width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.9rem; background: #3b82f6;">📝</div>
                        <div style="font-size: 0.9rem; font-weight: 600; color: #1e293b;">New Article</div>
                    </a>
                    <a href="events/add.php" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #f8fafc; border-radius: 8px; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='#eff6ff'; this.style.transform='translateX(4px)'" onmouseout="this.style.background='#f8fafc'; this.style.transform='translateX(0)'">
                        <div style="width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.9rem; background: #10b981;">🎆</div>
                        <div style="font-size: 0.9rem; font-weight: 600; color: #1e293b;">Add Event</div>
                    </a>
                    <a href="internships/" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #f8fafc; border-radius: 8px; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='#eff6ff'; this.style.transform='translateX(4px)'" onmouseout="this.style.background='#f8fafc'; this.style.transform='translateX(0)'">
                        <div style="width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.9rem; background: #8b5cf6;">🎓</div>
                        <div style="font-size: 0.9rem; font-weight: 600; color: #1e293b;">Internships</div>
                    </a>
                    <a href="contacts/" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #f8fafc; border-radius: 8px; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='#eff6ff'; this.style.transform='translateX(4px)'" onmouseout="this.style.background='#f8fafc'; this.style.transform='translateX(0)'">
                        <div style="width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.9rem; background: #8b5cf6;">📧</div>
                        <div style="flex: 1;">
                            <div style="font-size: 0.9rem; font-weight: 600; color: #1e293b;">Messages</div>
                            <div id="messages-badge" style="font-size: 0.7rem; color: #ef4444; <?php echo $unread_messages > 0 ? '' : 'display: none;'; ?>"><?php echo $unread_messages; ?> unread</div>
                        </div>
                    </a>
                    <a href="users/" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #f8fafc; border-radius: 8px; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='#eff6ff'; this.style.transform='translateX(4px)'" onmouseout="this.style.background='#f8fafc'; this.style.transform='translateX(0)'">
                        <div style="width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.9rem; background: #ef4444;">👥</div>
                        <div style="font-size: 0.9rem; font-weight: 600; color: #1e293b;">Manage Users</div>
                    </a>
                    <a href="security/" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #f8fafc; border-radius: 8px; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='#eff6ff'; this.style.transform='translateX(4px)'" onmouseout="this.style.background='#f8fafc'; this.style.transform='translateX(0)'">
                        <div style="width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.9rem; background: #7c3aed;">🔒</div>
                        <div style="font-size: 0.9rem; font-weight: 600; color: #1e293b;">Security</div>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Bottom Grid -->
        <div class="bottom-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div style="background: white; border-radius: 16px; padding: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08); border: 1px solid #f1f5f9;">
                <div style="display: flex; align-items: center; justify-content: between; margin-bottom: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <span style="color: white; font-size: 1.2rem;">⚡</span>
                        </div>
                        <div>
                            <h3 style="font-size: 1.1rem; font-weight: 700; color: #1e293b; margin: 0;">Recent Activity</h3>
                            <p style="font-size: 0.8rem; color: #64748b; margin: 0;">Latest system updates</p>
                        </div>
                    </div>
                    <div style="width: 8px; height: 8px; background: #10b981; border-radius: 50%; animation: pulse 2s infinite;"></div>
                </div>
                
                <div id="recent-activities" style="max-height: 280px; overflow-y: auto; scrollbar-width: thin;">
                <?php if (!empty($recent_activities)): ?>
                    <?php foreach ($recent_activities as $i => $activity): ?>
                        <div style="position: relative; padding: 1rem; margin-bottom: 0.75rem; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-radius: 12px; border-left: 4px solid <?php echo $activity['type'] == 'user' ? '#3b82f6' : ($activity['type'] == 'article' ? '#10b981' : '#f59e0b'); ?>; transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                            <div style="display: flex; align-items: flex-start; gap: 1rem;">
                                <div style="width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; background: <?php echo $activity['type'] == 'user' ? '#dbeafe' : ($activity['type'] == 'article' ? '#d1fae5' : '#fef3c7'); ?>;">
                                    <span style="font-size: 1.1rem;">
                                        <?php echo $activity['type'] == 'user' ? '👤' : ($activity['type'] == 'article' ? '📝' : '🎯'); ?>
                                    </span>
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                                        <span style="font-size: 0.75rem; font-weight: 600; color: <?php echo $activity['type'] == 'user' ? '#3b82f6' : ($activity['type'] == 'article' ? '#10b981' : '#f59e0b'); ?>; text-transform: uppercase; letter-spacing: 0.5px;">
                                            <?php echo $activity['type'] == 'user' ? 'New User' : ($activity['type'] == 'article' ? 'Article' : 'Event'); ?>
                                        </span>
                                        <div style="width: 4px; height: 4px; background: #cbd5e1; border-radius: 50%;"></div>
                                        <span style="font-size: 0.75rem; color: #64748b;">
                                            <?php 
                                            $time_diff = time() - strtotime($activity['created_at']);
                                            if ($time_diff < 3600) {
                                                echo floor($time_diff / 60) . 'm ago';
                                            } elseif ($time_diff < 86400) {
                                                echo floor($time_diff / 3600) . 'h ago';
                                            } else {
                                                echo floor($time_diff / 86400) . 'd ago';
                                            }
                                            ?>
                                        </span>
                                    </div>
                                    <p style="font-size: 0.9rem; font-weight: 500; color: #334155; margin: 0; line-height: 1.4; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <?php echo htmlspecialchars(substr($activity['title'], 0, 40)) . (strlen($activity['title']) > 40 ? '...' : ''); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align: center; padding: 3rem 1rem; color: #64748b;">
                        <div style="width: 64px; height: 64px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                            <span style="font-size: 1.5rem;">📊</span>
                        </div>
                        <p style="font-size: 0.9rem; margin: 0;">No recent activity</p>
                        <p style="font-size: 0.8rem; margin: 0.25rem 0 0; color: #94a3b8;">Activity will appear here as it happens</p>
                    </div>
                <?php endif; ?>
                </div>
            </div>
            
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 style="font-size: 1.2rem; font-weight: 600; color: #1e293b;">System Health</h3>
                    <div style="display: flex; gap: 0.5rem;">
                        <button onclick="updateDashboard()" id="refresh-btn" style="background: #3b82f6; color: white; border: none; padding: 0.25rem 0.5rem; border-radius: 4px; cursor: pointer; font-size: 0.8rem;">🔄</button>
                        <button onclick="toggleRealTime()" id="toggle-realtime" style="background: #10b981; color: white; border: none; padding: 0.25rem 0.5rem; border-radius: 4px; cursor: pointer; font-size: 0.8rem;">⏸️</button>
                        <button onclick="sendTestNotification()" style="background: #f59e0b; color: white; border: none; padding: 0.25rem 0.5rem; border-radius: 4px; cursor: pointer; font-size: 0.8rem;">🔔</button>
                    </div>
                </div>
                <div style="text-align: center; margin-bottom: 1rem;">
                    <span id="last-update" style="font-size: 0.7rem; color: #64748b;">Last updated: <?php echo date('H:i:s'); ?></span>
                    <span style="margin: 0 0.5rem; color: #64748b;">•</span>
                    <span id="realtime-status" style="font-size: 0.7rem; color: #10b981;">Live</span>
                </div>
                <div style="display: grid; gap: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: #f8fafc; border-radius: 6px;">
                        <span style="font-size: 0.9rem; color: #64748b;">Server Load</span>
                        <span id="server-load" style="font-size: 0.9rem; font-weight: 600; color: <?php echo $server_load > 1 ? '#ef4444' : '#10b981'; ?>;"><?php echo number_format($server_load, 2); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: #f8fafc; border-radius: 6px;">
                        <span style="font-size: 0.9rem; color: #64748b;">Disk Usage</span>
                        <span id="disk-usage" style="font-size: 0.9rem; font-weight: 600; color: <?php echo $disk_usage > 80 ? '#ef4444' : '#10b981'; ?>;"><?php echo $disk_usage; ?>%</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: #f8fafc; border-radius: 6px;">
                        <span style="font-size: 0.9rem; color: #64748b;">Memory</span>
                        <span id="memory-usage" style="font-size: 0.9rem; font-weight: 600; color: #10b981;"><?php echo number_format($memory_usage, 1); ?> MB</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: #f8fafc; border-radius: 6px;">
                        <span style="font-size: 0.9rem; color: #64748b;">Subscribers</span>
                        <span id="subscribers-count" style="font-size: 0.9rem; font-weight: 600; color: #3b82f6;"><?php echo $newsletter_subscribers; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>










<script>
// Push Notification Setup
if ('serviceWorker' in navigator && 'PushManager' in window) {
    navigator.serviceWorker.register('/admin/sw.js')
        .then(function(registration) {
            console.log('Service Worker registered');
            return registration.pushManager.getSubscription();
        })
        .then(function(subscription) {
            if (!subscription) {
                return subscribeToPush();
            }
            console.log('Already subscribed to push notifications');
        })
        .catch(function(error) {
            console.error('Service Worker registration failed:', error);
        });
}

function subscribeToPush() {
    return navigator.serviceWorker.ready
        .then(function(registration) {
            return registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array('BEl62iUYgUivxIkv69yViEuiBIa40HI0DLLuxazjqAKHSr3txbueJHHieurqDOh_gEsHQVJyr5_7VMMVwG4WkOM')
            });
        })
        .then(function(subscription) {
            return fetch('/admin/api/push_subscribe.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    subscription: subscription.toJSON()
                })
            });
        })
        .then(function(response) {
            if (response.ok) {
                console.log('Push subscription saved');
            }
        })
        .catch(function(error) {
            console.error('Push subscription failed:', error);
        });
}

function urlBase64ToUint8Array(base64String) {
    const padding = '='.repeat((4 - base64String.length % 4) % 4);
    const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
    const rawData = window.atob(base64);
    const outputArray = new Uint8Array(rawData.length);
    for (let i = 0; i < rawData.length; ++i) {
        outputArray[i] = rawData.charCodeAt(i);
    }
    return outputArray;
}

function sendTestNotification() {
    fetch('/admin/api/send_test_notification.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Test notification sent! Check your notifications.');
        } else {
            alert('Failed to send notification: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error sending notification');
    });
}

let updateInterval;
let isUpdating = false;

function updateDashboard() {
    if (isUpdating) return;
    isUpdating = true;
    
    fetch('api/dashboard_stats.php')
        .then(response => response.json())
        .then(data => {
            // Update stats
            document.getElementById('stat-users').textContent = data.stats.users;
            document.getElementById('stat-articles').textContent = data.stats.articles;
            document.getElementById('stat-events').textContent = data.stats.events;
            document.getElementById('stat-projects').textContent = data.stats.projects;
            document.getElementById('stat-messages').textContent = data.stats.messages;
            document.getElementById('stat-views').textContent = data.stats.views.toLocaleString();
            document.getElementById('stat-total').textContent = data.stats.total;
            
            // Update wheel numbers
            document.getElementById('wheel-users').textContent = data.stats.users;
            document.getElementById('wheel-articles').textContent = data.stats.articles;
            document.getElementById('wheel-events').textContent = data.stats.events;
            document.getElementById('wheel-projects').textContent = data.stats.projects;
            
            // Update system health
            const serverLoad = document.getElementById('server-load');
            serverLoad.textContent = data.system.server_load;
            serverLoad.style.color = data.system.server_load > 1 ? '#ef4444' : '#10b981';
            
            const diskUsage = document.getElementById('disk-usage');
            diskUsage.textContent = data.system.disk_usage + '%';
            diskUsage.style.color = data.system.disk_usage > 80 ? '#ef4444' : '#10b981';
            
            document.getElementById('memory-usage').textContent = data.system.memory_usage + ' MB';
            document.getElementById('subscribers-count').textContent = data.system.subscribers;
            
            // Update recent activities
            const activitiesContainer = document.getElementById('recent-activities');
            if (data.activities.length > 0) {
                activitiesContainer.innerHTML = data.activities.map(activity => {
                    const icon = activity.type === 'user' ? '👤' : 
                               activity.type === 'article' ? '📝' : '🎯';
                    const typeLabel = activity.type === 'user' ? 'New User' : 
                                    activity.type === 'article' ? 'Article' : 'Event';
                    const borderColor = activity.type === 'user' ? '#3b82f6' : 
                                      activity.type === 'article' ? '#10b981' : '#f59e0b';
                    const bgColor = activity.type === 'user' ? '#dbeafe' : 
                                  activity.type === 'article' ? '#d1fae5' : '#fef3c7';
                    const textColor = activity.type === 'user' ? '#3b82f6' : 
                                    activity.type === 'article' ? '#10b981' : '#f59e0b';
                    const title = activity.title.length > 40 ? activity.title.substring(0, 40) + '...' : activity.title;
                    
                    const timeDiff = Math.floor((Date.now() / 1000) - new Date(activity.created_at).getTime() / 1000);
                    let timeAgo;
                    if (timeDiff < 3600) {
                        timeAgo = Math.floor(timeDiff / 60) + 'm ago';
                    } else if (timeDiff < 86400) {
                        timeAgo = Math.floor(timeDiff / 3600) + 'h ago';
                    } else {
                        timeAgo = Math.floor(timeDiff / 86400) + 'd ago';
                    }
                    
                    return `
                        <div style="position: relative; padding: 1rem; margin-bottom: 0.75rem; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-radius: 12px; border-left: 4px solid ${borderColor}; transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                            <div style="display: flex; align-items: flex-start; gap: 1rem;">
                                <div style="width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; background: ${bgColor};">
                                    <span style="font-size: 1.1rem;">${icon}</span>
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                                        <span style="font-size: 0.75rem; font-weight: 600; color: ${textColor}; text-transform: uppercase; letter-spacing: 0.5px;">${typeLabel}</span>
                                        <div style="width: 4px; height: 4px; background: #cbd5e1; border-radius: 50%;"></div>
                                        <span style="font-size: 0.75rem; color: #64748b;">${timeAgo}</span>
                                    </div>
                                    <p style="font-size: 0.9rem; font-weight: 500; color: #334155; margin: 0; line-height: 1.4; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${title}</p>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            } else {
                activitiesContainer.innerHTML = `
                    <div style="text-align: center; padding: 3rem 1rem; color: #64748b;">
                        <div style="width: 64px; height: 64px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                            <span style="font-size: 1.5rem;">📊</span>
                        </div>
                        <p style="font-size: 0.9rem; margin: 0;">No recent activity</p>
                        <p style="font-size: 0.8rem; margin: 0.25rem 0 0; color: #94a3b8;">Activity will appear here as it happens</p>
                    </div>
                `;
            }
            
            // Update messages badge
            const messagesBadge = document.getElementById('messages-badge');
            if (data.stats.messages > 0) {
                messagesBadge.textContent = data.stats.messages + ' unread';
                messagesBadge.style.display = 'block';
            } else {
                messagesBadge.style.display = 'none';
            }
            
            // Update last refresh time
            document.getElementById('last-update').textContent = 'Last updated: ' + new Date().toLocaleTimeString();
            
            isUpdating = false;
        })
        .catch(error => {
            console.error('Dashboard update failed:', error);
            isUpdating = false;
        });
}

// Start real-time updates
function startRealTime() {
    updateInterval = setInterval(updateDashboard, 30000); // Update every 30 seconds
    document.getElementById('realtime-status').textContent = 'Live';
    document.getElementById('realtime-status').style.color = '#10b981';
}

// Stop real-time updates
function stopRealTime() {
    if (updateInterval) {
        clearInterval(updateInterval);
        updateInterval = null;
    }
    document.getElementById('realtime-status').textContent = 'Paused';
    document.getElementById('realtime-status').style.color = '#ef4444';
}

// Toggle real-time updates
function toggleRealTime() {
    if (updateInterval) {
        stopRealTime();
    } else {
        startRealTime();
    }
}

// Start on page load
document.addEventListener('DOMContentLoaded', function() {
    startRealTime();
    
    // Manual refresh button
    document.getElementById('refresh-btn').addEventListener('click', updateDashboard);
    
    // Toggle button
    document.getElementById('toggle-realtime').addEventListener('click', toggleRealTime);
});

// Pause updates when page is not visible
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        stopRealTime();
    } else {
        startRealTime();
    }
});
</script>

<?php include 'includes/footer.php'; ?>