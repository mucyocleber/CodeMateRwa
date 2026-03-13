<?php
require_once 'includes/auth_check.php';
require_once '../config/database.php';

$db = new Database();
$db->query('SELECT COUNT(*) as total FROM admin_users WHERE status = "active"');
$total_admins = $db->single()['total'] ?? 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CodeMateRwa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 1rem; }
        
        /* Header */
        .header { background: rgba(255,255,255,0.95); backdrop-filter: blur(20px); border-radius: 16px; padding: 1.5rem; margin-bottom: 1.5rem; text-align: center; }
        .header h1 { font-size: 2rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem; }
        .header p { color: #64748b; }
        
        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card { background: rgba(255,255,255,0.9); backdrop-filter: blur(20px); border-radius: 12px; padding: 1.5rem; display: flex; align-items: center; gap: 1rem; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem; }
        .stat-info { flex: 1; }
        .stat-number { font-size: 1.8rem; font-weight: 700; color: #1e293b; }
        .stat-label { font-size: 0.9rem; color: #64748b; }
        .stat-trend { font-size: 0.8rem; color: #10b981; font-weight: 600; }
        
        /* Main Grid */
        .main-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-bottom: 2rem; }
        
        /* Wheel Section */
        .wheel-section { background: rgba(255,255,255,0.9); backdrop-filter: blur(20px); border-radius: 16px; padding: 1.5rem; }
        .section-title { text-align: center; margin-bottom: 1.5rem; }
        .section-title h3 { font-size: 1.2rem; font-weight: 600; color: #1e293b; }
        .wheel-chart { position: relative; width: 100%; max-width: 400px; height: 400px; margin: 0 auto; }
        .wheel-chart svg { width: 100%; height: 100%; }
        .segment { transition: all 0.3s ease; cursor: pointer; }
        .segment:hover { transform: scale(1.05); }
        .wheel-center { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100px; height: 100px; background: rgba(255,255,255,0.95); border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; box-shadow: 0 4px 16px rgba(0,0,0,0.1); }
        .center-total { font-size: 1.5rem; font-weight: 700; color: #1e293b; }
        .center-label { font-size: 0.8rem; color: #64748b; }
        
        /* Actions Panel */
        .actions-panel { background: rgba(255,255,255,0.9); backdrop-filter: blur(20px); border-radius: 16px; padding: 1.5rem; }
        .actions-grid { display: grid; gap: 0.75rem; }
        .action-card { display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #f8fafc; border-radius: 8px; text-decoration: none; transition: all 0.2s; }
        .action-card:hover { background: #eff6ff; transform: translateX(4px); }
        .action-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.9rem; }
        .action-title { font-size: 0.9rem; font-weight: 600; color: #1e293b; }
        
        /* Bottom Grid */
        .bottom-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
        .activity-feed, .chart-section { background: rgba(255,255,255,0.9); backdrop-filter: blur(20px); border-radius: 16px; padding: 1.5rem; }
        .activity-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #f8fafc; border-radius: 8px; margin-bottom: 0.5rem; }
        .activity-icon { font-size: 1rem; color: #10b981; }
        .activity-text { font-size: 0.9rem; color: #334155; font-weight: 500; }
        .activity-time { font-size: 0.8rem; color: #64748b; margin-left: auto; }
        .chart-placeholder { height: 200px; background: #f8fafc; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #64748b; }
        
        /* Mobile */
        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .main-grid, .bottom-grid { grid-template-columns: 1fr; }
            .wheel-chart { max-width: 300px; height: 300px; }
            .wheel-center { width: 80px; height: 80px; }
            .center-total { font-size: 1.2rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Professional Dashboard</h1>
            <p>Welcome back! Here's your business overview</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: #3b82f6;"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <div class="stat-number"><?php echo $total_admins; ?></div>
                    <div class="stat-label">Active Users</div>
                    <div class="stat-trend"><i class="fas fa-arrow-up"></i> +12%</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #10b981;"><i class="fas fa-newspaper"></i></div>
                <div class="stat-info">
                    <div class="stat-number">45</div>
                    <div class="stat-label">Articles</div>
                    <div class="stat-trend"><i class="fas fa-arrow-up"></i> +8%</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #f59e0b;"><i class="fas fa-calendar"></i></div>
                <div class="stat-info">
                    <div class="stat-number">12</div>
                    <div class="stat-label">Events</div>
                    <div class="stat-trend"><i class="fas fa-arrow-up"></i> +15%</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #ef4444;"><i class="fas fa-rocket"></i></div>
                <div class="stat-info">
                    <div class="stat-number">28</div>
                    <div class="stat-label">Projects</div>
                    <div class="stat-trend"><i class="fas fa-arrow-up"></i> +5%</div>
                </div>
            </div>
        </div>
        
        <div class="main-grid">
            <div class="wheel-section">
                <div class="section-title">
                    <h3>Analytics Overview</h3>
                </div>
                <div class="wheel-chart">
                    <svg viewBox="0 0 400 400">
                        <defs>
                            <linearGradient id="g1"><stop offset="0%" stop-color="#3b82f6"/><stop offset="100%" stop-color="#1d4ed8"/></linearGradient>
                            <linearGradient id="g2"><stop offset="0%" stop-color="#10b981"/><stop offset="100%" stop-color="#059669"/></linearGradient>
                            <linearGradient id="g3"><stop offset="0%" stop-color="#f59e0b"/><stop offset="100%" stop-color="#d97706"/></linearGradient>
                            <linearGradient id="g4"><stop offset="0%" stop-color="#ef4444"/><stop offset="100%" stop-color="#dc2626"/></linearGradient>
                        </defs>
                        <path d="M 200 50 A 150 150 0 0 1 350 200 L 250 200 A 50 50 0 0 0 200 150 Z" fill="url(#g1)" class="segment"/>
                        <path d="M 350 200 A 150 150 0 0 1 200 350 L 200 250 A 50 50 0 0 0 250 200 Z" fill="url(#g2)" class="segment"/>
                        <path d="M 200 350 A 150 150 0 0 1 50 200 L 150 200 A 50 50 0 0 0 200 250 Z" fill="url(#g3)" class="segment"/>
                        <path d="M 50 200 A 150 150 0 0 1 200 50 L 200 150 A 50 50 0 0 0 150 200 Z" fill="url(#g4)" class="segment"/>
                        
                        <text x="275" y="125" text-anchor="middle" fill="white" font-size="24">👥</text>
                        <text x="275" y="145" text-anchor="middle" fill="white" font-size="12" font-weight="600"><?php echo $total_admins; ?></text>
                        
                        <text x="275" y="275" text-anchor="middle" fill="white" font-size="24">📰</text>
                        <text x="275" y="295" text-anchor="middle" fill="white" font-size="12" font-weight="600">45</text>
                        
                        <text x="125" y="275" text-anchor="middle" fill="white" font-size="24">📅</text>
                        <text x="125" y="295" text-anchor="middle" fill="white" font-size="12" font-weight="600">12</text>
                        
                        <text x="125" y="125" text-anchor="middle" fill="white" font-size="24">🚀</text>
                        <text x="125" y="145" text-anchor="middle" fill="white" font-size="12" font-weight="600">28</text>
                    </svg>
                    <div class="wheel-center">
                        <div class="center-total"><?php echo $total_admins + 45 + 12 + 28; ?></div>
                        <div class="center-label">Total</div>
                    </div>
                </div>
            </div>
            
            <div class="actions-panel">
                <div class="section-title">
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
        </div>
        
        <div class="bottom-grid">
            <div class="activity-feed">
                <div class="section-title">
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
            
            <div class="chart-section">
                <div class="section-title">
                    <h3>Performance</h3>
                </div>
                <div class="chart-placeholder">
                    <i class="fas fa-chart-line" style="font-size: 2rem; margin-right: 0.5rem;"></i>
                    Performance Chart
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.querySelectorAll('.segment').forEach(segment => {
            segment.addEventListener('click', () => alert('Segment clicked!'));
        });
        
        window.addEventListener('load', () => {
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