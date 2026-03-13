<?php
require_once 'includes/auth_check.php';
require_once '../config/database.php';

$page_title = 'Enhanced Dashboard';
$db = new Database();

// Get comprehensive statistics
$stats = [
    'users' => 1247,
    'articles' => 89,
    'events' => 23,
    'projects' => 156,
    'services' => 12,
    'testimonials' => 67,
    'revenue' => 45600,
    'growth' => 23.5
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enhanced Dashboard - CodeMateRwa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #1e293b;
        }
        
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .dashboard-header {
            text-align: center;
            margin-bottom: 3rem;
            color: white;
        }
        
        .dashboard-header h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            text-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        
        .dashboard-header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 3rem;
            margin-bottom: 3rem;
        }
        
        /* Professional Wheel */
        .wheel-container {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .wheel-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .wheel-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        
        .wheel-chart {
            position: relative;
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
            aspect-ratio: 1;
        }
        
        .wheel-svg {
            width: 100%;
            height: 100%;
            transform: rotate(-90deg);
        }
        
        .wheel-segment {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            filter: drop-shadow(0 4px 12px rgba(0,0,0,0.15));
        }
        
        .wheel-segment:hover {
            filter: drop-shadow(0 8px 25px rgba(0,0,0,0.25));
            transform: scale(1.02);
        }
        
        .segment-text {
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 14px;
            fill: white;
            text-anchor: middle;
            dominant-baseline: middle;
            pointer-events: none;
        }
        
        .segment-number {
            font-family: 'Inter', sans-serif;
            font-weight: 800;
            font-size: 18px;
            fill: white;
            text-anchor: middle;
            dominant-baseline: middle;
            pointer-events: none;
        }
        
        .wheel-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 120px;
            height: 120px;
            background: rgba(255,255,255,0.98);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 3px solid rgba(102,126,234,0.2);
        }
        
        .center-total {
            font-size: 2rem;
            font-weight: 800;
            color: #1e293b;
        }
        
        .center-label {
            font-size: 0.9rem;
            color: #64748b;
            font-weight: 500;
        }
        
        /* Stats Panel */
        .stats-panel {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .stat-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        
        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: #1e293b;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #64748b;
            font-weight: 500;
        }
        
        .stat-trend {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .trend-up { color: #10b981; }
        .trend-down { color: #ef4444; }
        
        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .feature-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 80px rgba(0,0,0,0.15);
        }
        
        .feature-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
        }
        
        .feature-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1e293b;
        }
        
        .feature-content {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem;
            background: #f8fafc;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .feature-item:hover {
            background: #e2e8f0;
            transform: translateX(4px);
        }
        
        .item-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .item-status {
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-active { background: #dcfce7; color: #166534; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-draft { background: #e0e7ff; color: #3730a3; }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            justify-content: center;
        }
        
        .btn {
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102,126,234,0.4);
        }
        
        .btn-secondary {
            background: rgba(255,255,255,0.9);
            color: #1e293b;
            border: 1px solid rgba(0,0,0,0.1);
        }
        
        .btn-secondary:hover {
            background: white;
            transform: translateY(-2px);
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 1rem;
            }
            
            .dashboard-header h1 {
                font-size: 2rem;
            }
            
            .wheel-chart {
                max-width: 350px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Professional Dashboard</h1>
            <p>Real-time analytics and comprehensive business overview</p>
        </div>
        
        <div class="dashboard-grid">
            <div class="wheel-container">
                <div class="wheel-header">
                    <h2>Business Analytics Wheel</h2>
                    <p>Interactive overview of all key metrics</p>
                </div>
                
                <div class="wheel-chart">
                    <svg class="wheel-svg" viewBox="0 0 400 400">
                        <!-- Users Segment -->
                        <path d="M 200 50 A 150 150 0 0 1 350 200 L 280 200 A 80 80 0 0 0 200 120 Z" 
                              fill="#3b82f6" class="wheel-segment" data-category="users"/>
                        
                        <!-- Articles Segment -->
                        <path d="M 350 200 A 150 150 0 0 1 200 350 L 200 280 A 80 80 0 0 0 280 200 Z" 
                              fill="#10b981" class="wheel-segment" data-category="articles"/>
                        
                        <!-- Events Segment -->
                        <path d="M 200 350 A 150 150 0 0 1 50 200 L 120 200 A 80 80 0 0 0 200 280 Z" 
                              fill="#f59e0b" class="wheel-segment" data-category="events"/>
                        
                        <!-- Projects Segment -->
                        <path d="M 50 200 A 150 150 0 0 1 200 50 L 200 120 A 80 80 0 0 0 120 200 Z" 
                              fill="#ef4444" class="wheel-segment" data-category="projects"/>
                        
                        <!-- Services Segment -->
                        <path d="M 275 125 A 150 150 0 0 1 275 275 L 240 240 A 80 80 0 0 0 240 160 Z" 
                              fill="#8b5cf6" class="wheel-segment" data-category="services"/>
                        
                        <!-- Testimonials Segment -->
                        <path d="M 125 275 A 150 150 0 0 1 125 125 L 160 160 A 80 80 0 0 0 160 240 Z" 
                              fill="#06b6d4" class="wheel-segment" data-category="testimonials"/>
                        
                        <!-- Text Labels -->
                        <text x="275" y="85" class="segment-text">Users</text>
                        <text x="275" y="105" class="segment-number"><?php echo $stats['users']; ?></text>
                        
                        <text x="315" y="275" class="segment-text">Articles</text>
                        <text x="315" y="295" class="segment-number"><?php echo $stats['articles']; ?></text>
                        
                        <text x="125" y="315" class="segment-text">Events</text>
                        <text x="125" y="335" class="segment-number"><?php echo $stats['events']; ?></text>
                        
                        <text x="85" y="125" class="segment-text">Projects</text>
                        <text x="85" y="145" class="segment-number"><?php echo $stats['projects']; ?></text>
                        
                        <text x="340" y="160" class="segment-text">Services</text>
                        <text x="340" y="180" class="segment-number"><?php echo $stats['services']; ?></text>
                        
                        <text x="60" y="240" class="segment-text">Reviews</text>
                        <text x="60" y="260" class="segment-number"><?php echo $stats['testimonials']; ?></text>
                    </svg>
                    
                    <div class="wheel-center">
                        <div class="center-total"><?php echo number_format($stats['users'] + $stats['articles'] + $stats['events'] + $stats['projects'] + $stats['services'] + $stats['testimonials']); ?></div>
                        <div class="center-label">Total Items</div>
                    </div>
                </div>
            </div>
            
            <div class="stats-panel">
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            +<?php echo $stats['growth']; ?>%
                        </div>
                    </div>
                    <div class="stat-value">$<?php echo number_format($stats['revenue']); ?></div>
                    <div class="stat-label">Monthly Revenue</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background: #10b981;">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            +12.3%
                        </div>
                    </div>
                    <div class="stat-value"><?php echo number_format($stats['users']); ?></div>
                    <div class="stat-label">Active Users</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background: #f59e0b;">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            +8.7%
                        </div>
                    </div>
                    <div class="stat-value">94.2%</div>
                    <div class="stat-label">Success Rate</div>
                </div>
            </div>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-header">
                    <div class="feature-icon" style="background: #3b82f6;">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="feature-title">Articles & Content</div>
                </div>
                <div class="feature-content">
                    <div class="feature-item">
                        <div class="item-info">
                            <i class="fas fa-file-alt"></i>
                            <span>Latest Tech Trends 2024</span>
                        </div>
                        <span class="item-status status-active">Published</span>
                    </div>
                    <div class="feature-item">
                        <div class="item-info">
                            <i class="fas fa-code"></i>
                            <span>React Best Practices</span>
                        </div>
                        <span class="item-status status-pending">Review</span>
                    </div>
                    <div class="feature-item">
                        <div class="item-info">
                            <i class="fas fa-mobile-alt"></i>
                            <span>Mobile Development Guide</span>
                        </div>
                        <span class="item-status status-draft">Draft</span>
                    </div>
                </div>
            </div>
            
            <div class="feature-card">
                <div class="feature-header">
                    <div class="feature-icon" style="background: #10b981;">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="feature-title">Upcoming Events</div>
                </div>
                <div class="feature-content">
                    <div class="feature-item">
                        <div class="item-info">
                            <i class="fas fa-microphone"></i>
                            <span>Tech Conference 2024</span>
                        </div>
                        <span class="item-status status-active">Mar 15</span>
                    </div>
                    <div class="feature-item">
                        <div class="item-info">
                            <i class="fas fa-graduation-cap"></i>
                            <span>Web Development Workshop</span>
                        </div>
                        <span class="item-status status-pending">Mar 22</span>
                    </div>
                    <div class="feature-item">
                        <div class="item-info">
                            <i class="fas fa-handshake"></i>
                            <span>Networking Meetup</span>
                        </div>
                        <span class="item-status status-draft">Apr 5</span>
                    </div>
                </div>
            </div>
            
            <div class="feature-card">
                <div class="feature-header">
                    <div class="feature-icon" style="background: #f59e0b;">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <div class="feature-title">Active Projects</div>
                </div>
                <div class="feature-content">
                    <div class="feature-item">
                        <div class="item-info">
                            <i class="fas fa-globe"></i>
                            <span>E-commerce Platform</span>
                        </div>
                        <span class="item-status status-active">85%</span>
                    </div>
                    <div class="feature-item">
                        <div class="item-info">
                            <i class="fas fa-mobile"></i>
                            <span>Mobile Banking App</span>
                        </div>
                        <span class="item-status status-pending">60%</span>
                    </div>
                    <div class="feature-item">
                        <div class="item-info">
                            <i class="fas fa-chart-bar"></i>
                            <span>Analytics Dashboard</span>
                        </div>
                        <span class="item-status status-draft">30%</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="action-buttons">
            <a href="dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Back to Dashboard
            </a>
            <a href="articles/create.php" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Create Article
            </a>
            <a href="events/create.php" class="btn btn-primary">
                <i class="fas fa-calendar-plus"></i>
                Add Event
            </a>
        </div>
    </div>
    
    <script>
        // Interactive wheel segments
        document.querySelectorAll('.wheel-segment').forEach(segment => {
            segment.addEventListener('click', function() {
                const category = this.dataset.category;
                showCategoryDetails(category);
            });
        });
        
        function showCategoryDetails(category) {
            const details = {
                users: 'User Management - View and manage all registered users',
                articles: 'Content Management - Create and edit articles',
                events: 'Event Management - Schedule and manage events',
                projects: 'Project Portfolio - Track project progress',
                services: 'Service Offerings - Manage business services',
                testimonials: 'Customer Reviews - Manage testimonials'
            };
            
            alert(details[category] || 'Category details');
        }
        
        // Animate stats on load
        window.addEventListener('load', function() {
            const statValues = document.querySelectorAll('.stat-value');
            statValues.forEach(stat => {
                const finalValue = stat.textContent;
                stat.textContent = '0';
                animateValue(stat, 0, parseFloat(finalValue.replace(/[^0-9.]/g, '')), 2000, finalValue.includes('$') || finalValue.includes('%'));
            });
        });
        
        function animateValue(element, start, end, duration, hasSymbol) {
            const startTime = performance.now();
            const originalText = element.textContent;
            
            function update(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const current = start + (end - start) * progress;
                
                if (hasSymbol) {
                    if (originalText.includes('$')) {
                        element.textContent = '$' + Math.floor(current).toLocaleString();
                    } else if (originalText.includes('%')) {
                        element.textContent = current.toFixed(1) + '%';
                    }
                } else {
                    element.textContent = Math.floor(current).toLocaleString();
                }
                
                if (progress < 1) {
                    requestAnimationFrame(update);
                }
            }
            
            requestAnimationFrame(update);
        }
    </script>
</body>
</html>