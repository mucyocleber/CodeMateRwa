<?php
require_once 'includes/auth_check.php';
require_once '../config/database.php';

$page_title = 'Mobile Dashboard';
$db = new Database();

// Get statistics
$db->query('SELECT COUNT(*) as total FROM admin_users WHERE status = "active"');
$total_admins = $db->single()['total'] ?? 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - CodeMateRwa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        
        .container { padding: 1rem; max-width: 100%; }
        
        /* Header */
        .header { background: rgba(255,255,255,0.95); backdrop-filter: blur(20px); border-radius: 16px; padding: 1.5rem; margin-bottom: 1.5rem; text-align: center; }
        .header h1 { font-size: 1.8rem; font-weight: 800; color: #1e293b; margin-bottom: 0.5rem; }
        .header p { color: #64748b; font-size: 0.9rem; }
        
        /* Quick Stats */
        .quick-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem; margin-bottom: 1.5rem; }
        .stat-card { background: rgba(255,255,255,0.9); backdrop-filter: blur(20px); border-radius: 12px; padding: 1rem; text-align: center; }
        .stat-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; margin: 0 auto 0.5rem; }
        .stat-number { font-size: 1.5rem; font-weight: 800; color: #1e293b; }
        .stat-label { font-size: 0.8rem; color: #64748b; }
        
        /* Wheel Section */
        .wheel-section { background: rgba(255,255,255,0.9); backdrop-filter: blur(20px); border-radius: 16px; padding: 1.5rem; margin-bottom: 1.5rem; }
        .section-header { text-align: center; margin-bottom: 1rem; }
        .section-header h3 { font-size: 1.1rem; font-weight: 700; color: #1e293b; }
        .wheel-chart { position: relative; width: 100%; max-width: 280px; height: 280px; margin: 0 auto; }
        .wheel-chart svg { width: 100%; height: 100%; }
        
        .segment { transition: all 0.3s ease; cursor: pointer; filter: drop-shadow(0 2px 8px rgba(0,0,0,0.15)); }
        .segment:hover { filter: drop-shadow(0 4px 12px rgba(0,0,0,0.25)); transform: scale(1.02); }
        .segment-icon { font-size: 20px; pointer-events: none; }
        .segment-label { font-size: 10px; font-weight: 700; pointer-events: none; text-shadow: 0 1px 4px rgba(0,0,0,0.5); }
        .segment-number { font-size: 14px; font-weight: 900; pointer-events: none; text-shadow: 0 1px 4px rgba(0,0,0,0.5); }
        
        .wheel-center { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 80px; height: 80px; background: rgba(255,255,255,0.98); border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; box-shadow: 0 4px 16px rgba(0,0,0,0.1); }
        .center-total { font-size: 14px; font-weight: 800; color: #1e293b; }
        .center-label { font-size: 0.7rem; color: #64748b; }
        
        /* Actions Grid */
        .actions-section { background: rgba(255,255,255,0.9); backdrop-filter: blur(20px); border-radius: 16px; padding: 1.5rem; margin-bottom: 1.5rem; }
        .actions-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
        .action-card { display: flex; flex-direction: column; align-items: center; gap: 0.5rem; padding: 1rem; background: #f8fafc; border-radius: 12px; text-decoration: none; transition: all 0.2s; }
        .action-card:hover { background: #eff6ff; transform: translateY(-2px); }
        .action-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.9rem; }
        .action-title { font-size: 0.8rem; font-weight: 600; color: #1e293b; text-align: center; }
        
        /* Activity Feed */
        .activity-section { background: rgba(255,255,255,0.9); backdrop-filter: blur(20px); border-radius: 16px; padding: 1.5rem; }
        .activity-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #f8fafc; border-radius: 8px; margin-bottom: 0.5rem; }
        .activity-icon { font-size: 1rem; color: #10b981; }
        .activity-text { font-size: 0.85rem; color: #334155; font-weight: 500; }
        .activity-time { font-size: 0.75rem; color: #64748b; margin-left: auto; }
        
        /* Bottom Navigation */
        .bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; background: rgba(255,255,255,0.95); backdrop-filter: blur(20px); padding: 0.75rem; display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem; }
        .nav-item { display: flex; flex-direction: column; align-items: center; gap: 0.25rem; padding: 0.5rem; border-radius: 8px; text-decoration: none; color: #64748b; transition: all 0.2s; }
        .nav-item.active, .nav-item:hover { background: rgba(102,126,234,0.1); color: #667eea; }
        .nav-icon { font-size: 1.1rem; }
        .nav-text { font-size: 0.7rem; font-weight: 500; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?>!</p>
        </div>
        
        <div class="quick-stats">
            <div class="stat-card">
                <div class="stat-icon" style="background: #3b82f6;"><i class="fas fa-users"></i></div>
                <div class="stat-number"><?php echo $total_admins; ?></div>
                <div class="stat-label">Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #10b981;"><i class="fas fa-newspaper"></i></div>
                <div class="stat-number">45</div>
                <div class="stat-label">Articles</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #f59e0b;"><i class="fas fa-calendar"></i></div>
                <div class="stat-number">12</div>
                <div class="stat-label">Events</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #ef4444;"><i class="fas fa-rocket"></i></div>
                <div class="stat-number">28</div>
                <div class="stat-label">Projects</div>
            </div>
        </div>
        
        <div class="wheel-section">
            <div class="section-header">
                <h3>Analytics Overview</h3>
            </div>
            <div class="wheel-chart">
                <svg viewBox="0 0 300 300">
                    <defs>
                        <linearGradient id="g1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#3b82f6;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#1d4ed8;stop-opacity:1" />
                        </linearGradient>
                        <linearGradient id="g2" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#10b981;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#059669;stop-opacity:1" />
                        </linearGradient>
                        <linearGradient id="g3" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#f59e0b;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#d97706;stop-opacity:1" />
                        </linearGradient>
                        <linearGradient id="g4" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#ef4444;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#dc2626;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    
                    <path d="M 150 25 A 125 125 0 0 1 275 150 L 200 150 A 50 50 0 0 0 150 100 Z" fill="url(#g1)" class="segment" data-type="users"/>
                    <path d="M 275 150 A 125 125 0 0 1 150 275 L 150 200 A 50 50 0 0 0 200 150 Z" fill="url(#g2)" class="segment" data-type="articles"/>
                    <path d="M 150 275 A 125 125 0 0 1 25 150 L 100 150 A 50 50 0 0 0 150 200 Z" fill="url(#g3)" class="segment" data-type="events"/>
                    <path d="M 25 150 A 125 125 0 0 1 150 25 L 150 100 A 50 50 0 0 0 100 150 Z" fill="url(#g4)" class="segment" data-type="projects"/>
                    
                    <text x="212" y="88" text-anchor="middle" class="segment-icon" fill="white">👥</text>
                    <text x="212" y="100" text-anchor="middle" class="segment-label" fill="white">Users</text>
                    <text x="212" y="110" text-anchor="middle" class="segment-number" fill="white"><?php echo $total_admins; ?></text>
                    
                    <text x="212" y="212" text-anchor="middle" class="segment-icon" fill="white">📰</text>
                    <text x="212" y="224" text-anchor="middle" class="segment-label" fill="white">Articles</text>
                    <text x="212" y="234" text-anchor="middle" class="segment-number" fill="white">45</text>
                    
                    <text x="88" y="212" text-anchor="middle" class="segment-icon" fill="white">📅</text>
                    <text x="88" y="224" text-anchor="middle" class="segment-label" fill="white">Events</text>
                    <text x="88" y="234" text-anchor="middle" class="segment-number" fill="white">12</text>
                    
                    <text x="88" y="88" text-anchor="middle" class="segment-icon" fill="white">🚀</text>
                    <text x="88" y="100" text-anchor="middle" class="segment-label" fill="white">Projects</text>
                    <text x="88" y="110" text-anchor="middle" class="segment-number" fill="white">28</text>
                </svg>
                
                <div class="wheel-center">
                    <div class="center-total"><?php echo $total_admins + 45 + 12 + 28; ?></div>
                    <div class="center-label">Total</div>
                </div>
            </div>
        </div>
        
        <div class="actions-section">
            <div class="section-header">
                <h3>Quick Actions</h3>
            </div>
            <div class="actions-grid">
                <a href="articles/create.php" class="action-card">
                    <div class="action-icon" style="background: #3b82f6;"><i class="fas fa-plus"></i></div>
                    <div class="action-title">New Article</div>
                </a>
                <a href="events/create.php" class="action-card">
                    <div class="action-icon" style="background: #10b981;"><i class="fas fa-calendar-plus"></i></div>
                    <div class="action-title">Add Event</div>
                </a>
                <a href="projects/create.php" class="action-card">
                    <div class="action-icon" style="background: #f59e0b;"><i class="fas fa-rocket"></i></div>
                    <div class="action-title">New Project</div>
                </a>
                <a href="users/" class="action-card">
                    <div class="action-icon" style="background: #ef4444;"><i class="fas fa-users"></i></div>
                    <div class="action-title">Manage Users</div>
                </a>
            </div>
        </div>
        
        <div class="activity-section">
            <div class="section-header">
                <h3>Recent Activity</h3>
            </div>
            <div class="activity-item">
                <span class="activity-icon">⬆️</span>
                <span class="activity-text">New user registered</span>
                <span class="activity-time">1h ago</span>
            </div>
            <div class="activity-item">
                <span class="activity-icon">⬆️</span>
                <span class="activity-text">Article published</span>
                <span class="activity-time">2h ago</span>
            </div>
            <div class="activity-item">
                <span class="activity-icon">⬆️</span>
                <span class="activity-text">Event created</span>
                <span class="activity-time">3h ago</span>
            </div>
        </div>
    </div>
    
    <div class="bottom-nav">
        <a href="dashboard.php" class="nav-item active">
            <div class="nav-icon"><i class="fas fa-home"></i></div>
            <div class="nav-text">Dashboard</div>
        </a>
        <a href="articles/" class="nav-item">
            <div class="nav-icon"><i class="fas fa-newspaper"></i></div>
            <div class="nav-text">Articles</div>
        </a>
        <a href="events/" class="nav-item">
            <div class="nav-icon"><i class="fas fa-calendar"></i></div>
            <div class="nav-text">Events</div>
        </a>
        <a href="settings/" class="nav-item">
            <div class="nav-icon"><i class="fas fa-cog"></i></div>
            <div class="nav-text">Settings</div>
        </a>
    </div>
    
    <script>
        document.querySelectorAll('.segment').forEach(segment => {
            segment.addEventListener('click', function() {
                const type = this.dataset.type;
                window.location.href = type + '/';
            });
        });
        
        window.addEventListener('load', function() {
            document.querySelectorAll('.stat-number').forEach(stat => {
                const finalValue = stat.textContent;
                stat.textContent = '0';
                animateValue(stat, 0, parseInt(finalValue), 1500);
            });
        });
        
        function animateValue(element, start, end, duration) {
            const startTime = performance.now();
            function update(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const current = start + (end - start) * progress;
                element.textContent = Math.floor(current);
                if (progress < 1) requestAnimationFrame(update);
            }
            requestAnimationFrame(update);
        }
    </script>
</body>
</html>