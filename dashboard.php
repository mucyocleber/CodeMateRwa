<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$page_title = 'Dashboard - CodeMateRwa';
require_once 'includes/header.php';
require_once 'config/database.php';

// Get user data
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get user stats
$stats = [
    'projects' => 0,
    'connections' => 0,
    'events' => 0,
    'profile_completion' => $user['profile_completion'] ?? 0
];
?>

<div class="dashboard-container">
    <!-- Sidebar -->
    <aside class="dashboard-sidebar">
        <div class="sidebar-header">
            <div class="user-avatar">
                <img src="<?= $user['avatar'] ?? 'assets/images/default-avatar.png' ?>" alt="Avatar">
                <div class="status-indicator online"></div>
            </div>
            <div class="user-info">
                <h3><?= htmlspecialchars($user['full_name']) ?></h3>
                <p><?= htmlspecialchars($user['bio'] ?? 'CodeMate Member') ?></p>
            </div>
        </div>
        
        <nav class="sidebar-nav">
            <a href="#overview" class="nav-item active" data-section="overview">
                <i class="fas fa-home"></i>
                <span>Overview</span>
            </a>
            <a href="#projects" class="nav-item" data-section="projects">
                <i class="fas fa-code"></i>
                <span>My Projects</span>
            </a>
            <a href="#community" class="nav-item" data-section="community">
                <i class="fas fa-users"></i>
                <span>Community</span>
            </a>
            <a href="#events" class="nav-item" data-section="events">
                <i class="fas fa-calendar"></i>
                <span>Events</span>
            </a>
            <a href="#learning" class="nav-item" data-section="learning">
                <i class="fas fa-graduation-cap"></i>
                <span>Learning</span>
            </a>
            <a href="#settings" class="nav-item" data-section="settings">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <a href="auth/logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Sign Out</span>
            </a>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="dashboard-main">
        <!-- Overview Section -->
        <section id="overview" class="dashboard-section active">
            <div class="section-header">
                <h1>Welcome back, <?= explode(' ', $user['full_name'])[0] ?>! 👋</h1>
                <p>Here's what's happening in your CodeMateRwa journey</p>
            </div>
            
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon projects">
                        <i class="fas fa-code"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?= $stats['projects'] ?></h3>
                        <p>Projects</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon connections">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?= $stats['connections'] ?></h3>
                        <p>Connections</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon events">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?= $stats['events'] ?></h3>
                        <p>Events Joined</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon completion">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?= $stats['profile_completion'] ?>%</h3>
                        <p>Profile Complete</p>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="actions-grid">
                    <div class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <h3>Create Project</h3>
                        <p>Start a new project and showcase your skills</p>
                        <button class="action-btn">Create Now</button>
                    </div>
                    <div class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>Find Events</h3>
                        <p>Discover upcoming tech events and workshops</p>
                        <button class="action-btn">Browse Events</button>
                    </div>
                    <div class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3>Connect</h3>
                        <p>Network with other developers and partners</p>
                        <button class="action-btn">Start Connecting</button>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="recent-activity">
                <h2>Recent Activity</h2>
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="activity-content">
                            <p><strong>Welcome to CodeMateRwa!</strong></p>
                            <span>Complete your profile to get started</span>
                        </div>
                        <div class="activity-time">Just now</div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Projects Section -->
        <section id="projects" class="dashboard-section">
            <div class="section-header">
                <h1>My Projects</h1>
                <button class="btn-primary">New Project</button>
            </div>
            <div class="empty-state">
                <i class="fas fa-code"></i>
                <h3>No projects yet</h3>
                <p>Create your first project to showcase your skills</p>
                <button class="btn-primary">Create Project</button>
            </div>
        </section>
        
        <!-- Community Section -->
        <section id="community" class="dashboard-section">
            <div class="section-header">
                <h1>Community</h1>
                <button class="btn-primary">Join Discussions</button>
            </div>
            <div class="community-grid">
                <div class="community-card">
                    <h3>🚀 Developers Hub</h3>
                    <p>Connect with fellow developers and share knowledge</p>
                    <div class="community-stats">
                        <span>1.2k members</span>
                        <span>Active</span>
                    </div>
                </div>
                <div class="community-card">
                    <h3>💡 Innovation Lab</h3>
                    <p>Collaborate on innovative projects and ideas</p>
                    <div class="community-stats">
                        <span>856 members</span>
                        <span>Very Active</span>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Events Section -->
        <section id="events" class="dashboard-section">
            <div class="section-header">
                <h1>Upcoming Events</h1>
                <button class="btn-primary">Browse All</button>
            </div>
            <div class="events-list">
                <div class="event-card">
                    <div class="event-date">
                        <span class="day">25</span>
                        <span class="month">Jan</span>
                    </div>
                    <div class="event-content">
                        <h3>React Workshop</h3>
                        <p>Learn modern React development techniques</p>
                        <div class="event-meta">
                            <span><i class="fas fa-clock"></i> 2:00 PM</span>
                            <span><i class="fas fa-map-marker-alt"></i> Online</span>
                        </div>
                    </div>
                    <button class="event-btn">Join</button>
                </div>
            </div>
        </section>
        
        <!-- Learning Section -->
        <section id="learning" class="dashboard-section">
            <div class="section-header">
                <h1>Learning Path</h1>
                <button class="btn-primary">Explore Courses</button>
            </div>
            <div class="learning-grid">
                <div class="course-card">
                    <div class="course-progress">
                        <div class="progress-circle" data-progress="0">
                            <span>0%</span>
                        </div>
                    </div>
                    <h3>JavaScript Fundamentals</h3>
                    <p>Master the basics of JavaScript programming</p>
                    <button class="course-btn">Start Learning</button>
                </div>
            </div>
        </section>
        
        <!-- Settings Section -->
        <section id="settings" class="dashboard-section">
            <div class="section-header">
                <h1>Account Settings</h1>
            </div>
            <div class="settings-grid">
                <div class="setting-card">
                    <i class="fas fa-user"></i>
                    <h3>Profile Settings</h3>
                    <p>Update your personal information</p>
                    <a href="profile.php" class="setting-link">Manage</a>
                </div>
                <div class="setting-card">
                    <i class="fas fa-bell"></i>
                    <h3>Notifications</h3>
                    <p>Control your notification preferences</p>
                    <button class="setting-link">Configure</button>
                </div>
                <div class="setting-card">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Privacy & Security</h3>
                    <p>Manage your privacy and security settings</p>
                    <button class="setting-link">Review</button>
                </div>
            </div>
        </section>
    </main>
</div>

<style>
.dashboard-container {
    display: flex;
    min-height: 100vh;
    background: #f8fafc;
}

body.dark .dashboard-container {
    background: #0f172a;
}

/* Sidebar */
.dashboard-sidebar {
    width: 280px;
    background: white;
    border-right: 1px solid #e2e8f0;
    display: flex;
    flex-direction: column;
    position: fixed;
    height: 100vh;
    top: 0;
    left: 0;
    z-index: 1000;
}

body.dark .dashboard-sidebar {
    background: #1e293b;
    border-color: #334155;
}

.sidebar-header {
    padding: 32px 24px;
    border-bottom: 1px solid #e2e8f0;
    text-align: center;
}

body.dark .sidebar-header {
    border-color: #334155;
}

.user-avatar {
    position: relative;
    display: inline-block;
    margin-bottom: 16px;
}

.user-avatar img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
}

.status-indicator {
    position: absolute;
    bottom: 4px;
    right: 4px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 3px solid white;
}

.status-indicator.online {
    background: #10b981;
}

.user-info h3 {
    font-size: 18px;
    font-weight: 600;
    color: #1a202c;
    margin: 0 0 4px 0;
}

body.dark .user-info h3 {
    color: #f1f5f9;
}

.user-info p {
    color: #64748b;
    font-size: 14px;
    margin: 0;
}

body.dark .user-info p {
    color: #94a3b8;
}

.sidebar-nav {
    flex: 1;
    padding: 24px 0;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 24px;
    color: #64748b;
    text-decoration: none;
    transition: all 0.2s ease;
    border-right: 3px solid transparent;
}

body.dark .nav-item {
    color: #94a3b8;
}

.nav-item:hover {
    background: #f1f5f9;
    color: #3b82f6;
}

body.dark .nav-item:hover {
    background: #334155;
    color: #60a5fa;
}

.nav-item.active {
    background: #eff6ff;
    color: #3b82f6;
    border-right-color: #3b82f6;
}

body.dark .nav-item.active {
    background: #1e40af;
    color: white;
}

.nav-item i {
    width: 20px;
    text-align: center;
}

.sidebar-footer {
    padding: 24px;
    border-top: 1px solid #e2e8f0;
}

body.dark .sidebar-footer {
    border-color: #334155;
}

.logout-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    color: #ef4444;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.2s ease;
}

.logout-btn:hover {
    background: #fef2f2;
}

body.dark .logout-btn:hover {
    background: #7f1d1d;
}

/* Main Content */
.dashboard-main {
    flex: 1;
    margin-left: 280px;
    padding: 32px;
}

.dashboard-section {
    display: none;
}

.dashboard-section.active {
    display: block;
}

.section-header {
    margin-bottom: 32px;
    display: flex;
    justify-content: between;
    align-items: center;
}

.section-header h1 {
    font-size: 32px;
    font-weight: 800;
    color: #1a202c;
    margin: 0;
}

body.dark .section-header h1 {
    color: #f1f5f9;
}

.section-header p {
    color: #64748b;
    margin: 8px 0 0 0;
}

body.dark .section-header p {
    color: #94a3b8;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 24px;
    margin-bottom: 40px;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    border: 1px solid #e2e8f0;
}

body.dark .stat-card {
    background: #1e293b;
    border-color: #334155;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: white;
}

.stat-icon.projects {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
}

.stat-icon.connections {
    background: linear-gradient(135deg, #10b981 0%, #047857 100%);
}

.stat-icon.events {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
}

.stat-icon.completion {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
}

.stat-content h3 {
    font-size: 28px;
    font-weight: 700;
    color: #1a202c;
    margin: 0;
}

body.dark .stat-content h3 {
    color: #f1f5f9;
}

.stat-content p {
    color: #64748b;
    margin: 4px 0 0 0;
}

body.dark .stat-content p {
    color: #94a3b8;
}

/* Quick Actions */
.quick-actions {
    margin-bottom: 40px;
}

.quick-actions h2 {
    font-size: 24px;
    font-weight: 700;
    color: #1a202c;
    margin: 0 0 24px 0;
}

body.dark .quick-actions h2 {
    color: #f1f5f9;
}

.actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 24px;
}

.action-card {
    background: white;
    border-radius: 16px;
    padding: 32px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}

body.dark .action-card {
    background: #1e293b;
    border-color: #334155;
}

.action-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
}

.action-icon {
    width: 80px;
    height: 80px;
    border-radius: 20px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 32px;
    color: white;
}

.action-card h3 {
    font-size: 20px;
    font-weight: 600;
    color: #1a202c;
    margin: 0 0 12px 0;
}

body.dark .action-card h3 {
    color: #f1f5f9;
}

.action-card p {
    color: #64748b;
    margin: 0 0 24px 0;
}

body.dark .action-card p {
    color: #94a3b8;
}

.action-btn {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(59, 130, 246, 0.3);
}

/* Responsive */
@media (max-width: 768px) {
    .dashboard-sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .dashboard-main {
        margin-left: 0;
        padding: 20px;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .actions-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Navigation functionality
document.addEventListener('DOMContentLoaded', function() {
    const navItems = document.querySelectorAll('.nav-item');
    const sections = document.querySelectorAll('.dashboard-section');
    
    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all nav items and sections
            navItems.forEach(nav => nav.classList.remove('active'));
            sections.forEach(section => section.classList.remove('active'));
            
            // Add active class to clicked nav item
            this.classList.add('active');
            
            // Show corresponding section
            const sectionId = this.getAttribute('data-section');
            document.getElementById(sectionId).classList.add('active');
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>