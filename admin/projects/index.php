<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Projects Management';
$db = new Database();

// Get projects with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$db->query('SELECT COUNT(*) as total FROM portfolio_projects');
$total_projects = $db->single()['total'];
$total_pages = ceil($total_projects / $limit);

$db->query('SELECT * FROM portfolio_projects ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
$db->bind(':limit', $limit);
$db->bind(':offset', $offset);
$projects = $db->resultSet();

// Get unread notifications count
$db->query('SELECT COUNT(*) as total FROM admin_notifications WHERE (admin_id = :admin_id OR admin_id IS NULL) AND is_read = 0');
$db->bind(':admin_id', $_SESSION['admin_id']);
$unread_notifications = $db->single()['total'] ?? 0;

include '../includes/header.php';
include '../includes/sidebar.php';

// Check for messages
$message = '';
$message_type = '';
if (isset($_GET['deleted']) && $_GET['deleted'] == '1') {
    $message = 'Project deleted successfully!';
    $message_type = 'success';
} elseif (isset($_GET['error']) && $_GET['error'] == '1') {
    $message = 'Error deleting project. Please try again.';
    $message_type = 'error';
}
?>

<div class="main-content">
    <div class="top-header">
        <div class="header-left">
            <div class="header-logo">
                <img src="../logo/logo.png" alt="CodeMateRwa" onerror="this.style.display='none'; this.parentElement.innerHTML='CM';">
            </div>
            <div class="header-text">
                <h1><?php echo $page_title; ?></h1>
                <div class="header-subtitle">Admin Portal</div>
            </div>
        </div>
        <div class="header-right">
            <div class="notification-wrapper" style="position: relative; margin-right: 1rem;">
                <button class="quick-btn" title="Notifications" onclick="toggleNotifications()" id="notificationBtn" style="position: relative;">
                    🔔
                    <span class="notification-badge" id="notificationBadge" style="<?php echo $unread_notifications > 0 ? 'display: flex;' : 'display: none;'; ?>"><?php echo $unread_notifications; ?></span>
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
                        <?php echo strtoupper(substr($_SESSION['admin_username'] ?? 'AD', 0, 2)); ?>
                    </div>
                    <div style="display: flex; flex-direction: column; margin-left: 0.5rem;">
                        <div style="font-size: 14px; font-weight: 500; color: #1e293b;"><?php echo htmlspecialchars($_SESSION['admin_full_name'] ?? $_SESSION['admin_username'] ?? 'Admin'); ?></div>
                        <div style="font-size: 12px; color: #64748b;"><?php echo ucfirst($_SESSION['admin_role'] ?? 'Admin'); ?></div>
                    </div>
                </button>
                <div class="dropdown-menu" id="userDropdown">
                    <a href="../profile.php" class="dropdown-item">
                        <span>👤</span>
                        <span>My Profile</span>
                    </a>
                    <a href="../settings.php" class="dropdown-item">
                        <span>⚙️</span>
                        <span>Settings</span>
                    </a>
                    <a href="../logout.php" class="dropdown-item logout">
                        <span>🚪</span>
                        <span>Sign Out</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="content-area">
        <div class="page-header">
            <div class="header-content">
                <div class="header-icon">💼</div>
                <div class="header-info">
                    <h2>Projects Portfolio</h2>
                    <p>Manage and showcase your professional projects</p>
                    <div class="stats-row">
                        <span class="stat-item">📊 <?php echo $total_projects; ?> Total Projects</span>
                        <span class="stat-item">✅ <?php echo count(array_filter($projects, fn($p) => $p['status'] === 'completed')); ?> Completed</span>
                        <span class="stat-item">⚡ <?php echo count(array_filter($projects, fn($p) => $p['status'] === 'ongoing')); ?> Active</span>
                    </div>
                </div>
            </div>
            <div class="header-actions">
                <button class="filter-btn" onclick="toggleFilters()">
                    <span>🔍</span>
                    Filters
                </button>
                <a href="add.php" class="add-btn primary">
                    <span>✨</span>
                    New Project
                </a>
            </div>
        </div>
        
        <div class="filters-panel" id="filtersPanel">
            <div class="filter-group">
                <label>Project Type</label>
                <select id="typeFilter" onchange="applyFilters()">
                    <option value="">All Types</option>
                    <option value="web_app">🌐 Web App</option>
                    <option value="mobile_app">📱 Mobile App</option>
                    <option value="desktop_app">💻 Desktop App</option>
                    <option value="api">🔌 API Service</option>
                    <option value="saas">☁️ SaaS Platform</option>
                    <option value="ecommerce">🛒 E-commerce</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Status</label>
                <select id="statusFilter" onchange="applyFilters()">
                    <option value="">All Status</option>
                    <option value="completed">✅ Completed</option>
                    <option value="ongoing">⚡ In Progress</option>
                    <option value="testing">🧪 Testing</option>
                    <option value="planning">📋 Planning</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Search</label>
                <input type="text" id="searchFilter" placeholder="Search projects..." oninput="applyFilters()">
            </div>
            <button class="clear-filters" onclick="clearFilters()">Clear All</button>
        </div>

        <div class="projects-grid">
            <?php foreach ($projects as $project): ?>
            <div class="project-card modern" data-id="<?php echo $project['id']; ?>" data-type="<?php echo $project['project_type']; ?>" data-status="<?php echo $project['status']; ?>">
                <div class="card-header">
                    <div class="status-badge status-<?php echo $project['status']; ?>">
                        <?php 
                        $statusIcons = [
                            'completed' => '✅',
                            'ongoing' => '⚡',
                            'testing' => '🧪',
                            'planning' => '📋',
                            'deployment' => '🚀',
                            'maintenance' => '🔧',
                            'archived' => '📁',
                            'cancelled' => '❌'
                        ];
                        echo $statusIcons[$project['status']] ?? '📋';
                        ?>
                        <?php echo ucfirst($project['status']); ?>
                    </div>
                    
                    <?php if ($project['featured_image']): ?>
                        <div class="project-image" onclick="openMediaViewer(<?php echo $project['id']; ?>)">
                            <img src="../../uploads/portfolio/<?php echo $project['featured_image']; ?>" alt="<?php echo htmlspecialchars($project['title']); ?>">
                            <div class="image-overlay">
                                <div class="overlay-content">
                                    <span class="view-icon">🔍</span>
                                    <span class="view-text">View Gallery</span>
                                    <?php 
                                    $gallery = json_decode($project['gallery_images'] ?? '[]', true);
                                    if (!empty($gallery)): 
                                    ?>
                                    <span class="image-count">+<?php echo count($gallery); ?> images</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="project-image placeholder">
                            <div class="placeholder-content">
                                <div class="placeholder-icon">🎨</div>
                                <span class="placeholder-text">Add Project Image</span>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-actions">
                        <button class="action-btn edit" onclick="window.location.href='edit.php?id=<?php echo $project['id']; ?>'" title="Edit Project">
                            <span>✏️</span>
                        </button>
                        <button class="action-btn delete" onclick="deleteProject(<?php echo $project['id']; ?>)" title="Delete Project">
                            <span>🗑️</span>
                        </button>
                        <button class="action-btn view" onclick="viewProject(<?php echo $project['id']; ?>)" title="View Details">
                            <span>👁️</span>
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="project-header">
                        <div class="title-section">
                            <h3 class="project-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                            <div class="project-type">
                                <?php 
                                $typeIcons = [
                                    'web_app' => '🌐',
                                    'mobile_app' => '📱',
                                    'desktop_app' => '💻',
                                    'api' => '🔌',
                                    'saas' => '☁️',
                                    'ecommerce' => '🛒',
                                    'ui_design' => '🎨',
                                    'consulting' => '💼'
                                ];
                                echo $typeIcons[$project['project_type']] ?? '💼';
                                ?>
                                <?php echo str_replace('_', ' ', ucwords($project['project_type'], '_')); ?>
                            </div>
                        </div>
                        <div class="client-info">
                            <span class="client-label">Client:</span>
                            <span class="client-name"><?php echo htmlspecialchars($project['client_name'] ?? 'CodeMateRwa'); ?></span>
                        </div>
                    </div>
                    
                    <div class="project-description">
                        <?php echo htmlspecialchars(substr($project['short_description'] ?? $project['description'], 0, 140)); ?><?php echo strlen($project['short_description'] ?? $project['description']) > 140 ? '...' : ''; ?>
                    </div>
                    
                    <div class="project-tech">
                        <div class="tech-label">🛠️ Technologies:</div>
                        <div class="tech-tags">
                            <?php 
                            $techs = array_map('trim', explode(',', $project['technologies']));
                            foreach (array_slice($techs, 0, 4) as $tech): 
                            ?>
                            <span class="tech-tag"><?php echo $tech; ?></span>
                            <?php endforeach; ?>
                            <?php if (count($techs) > 4): ?>
                            <span class="tech-more">+<?php echo count($techs) - 4; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="project-meta">
                        <div class="meta-item">
                            <label>Type:</label>
                            <select class="inline-select type-select" data-id="<?php echo $project['id']; ?>" data-field="project_type">
                                <option value="web_app" <?php echo $project['project_type'] == 'web_app' ? 'selected' : ''; ?>>🌐 Web App</option>
                                <option value="mobile_app" <?php echo $project['project_type'] == 'mobile_app' ? 'selected' : ''; ?>>📱 Mobile App</option>
                                <option value="desktop_app" <?php echo $project['project_type'] == 'desktop_app' ? 'selected' : ''; ?>>💻 Desktop App</option>
                                <option value="api" <?php echo $project['project_type'] == 'api' ? 'selected' : ''; ?>>🔌 API Service</option>
                                <option value="microservice" <?php echo $project['project_type'] == 'microservice' ? 'selected' : ''; ?>>⚡ Microservice</option>
                                <option value="saas" <?php echo $project['project_type'] == 'saas' ? 'selected' : ''; ?>>☁️ SaaS Platform</option>
                                <option value="ecommerce" <?php echo $project['project_type'] == 'ecommerce' ? 'selected' : ''; ?>>🛒 E-commerce</option>
                                <option value="ui_design" <?php echo $project['project_type'] == 'ui_design' ? 'selected' : ''; ?>>🎨 UI/UX Design</option>
                                <option value="branding" <?php echo $project['project_type'] == 'branding' ? 'selected' : ''; ?>>🏷️ Branding</option>
                                <option value="prototype" <?php echo $project['project_type'] == 'prototype' ? 'selected' : ''; ?>>🔧 Prototype</option>
                                <option value="wireframe" <?php echo $project['project_type'] == 'wireframe' ? 'selected' : ''; ?>>📐 Wireframe</option>
                                <option value="consulting" <?php echo $project['project_type'] == 'consulting' ? 'selected' : ''; ?>>💼 Consulting</option>
                                <option value="training" <?php echo $project['project_type'] == 'training' ? 'selected' : ''; ?>>📚 Training</option>
                                <option value="maintenance" <?php echo $project['project_type'] == 'maintenance' ? 'selected' : ''; ?>>🔧 Maintenance</option>
                                <option value="integration" <?php echo $project['project_type'] == 'integration' ? 'selected' : ''; ?>>🔗 Integration</option>
                                <option value="ai_ml" <?php echo $project['project_type'] == 'ai_ml' ? 'selected' : ''; ?>>🤖 AI/ML</option>
                                <option value="blockchain" <?php echo $project['project_type'] == 'blockchain' ? 'selected' : ''; ?>>⛓️ Blockchain</option>
                                <option value="iot" <?php echo $project['project_type'] == 'iot' ? 'selected' : ''; ?>>📡 IoT</option>
                                <option value="ar_vr" <?php echo $project['project_type'] == 'ar_vr' ? 'selected' : ''; ?>>🥽 AR/VR</option>
                            </select>
                        </div>
                        
                        <div class="meta-item">
                            <label>Status:</label>
                            <select class="inline-select status-select" data-id="<?php echo $project['id']; ?>" data-field="status">
                                <option value="planning" <?php echo $project['status'] == 'planning' ? 'selected' : ''; ?>>📋 Planning</option>
                                <option value="ongoing" <?php echo $project['status'] == 'ongoing' ? 'selected' : ''; ?>>⚡ In Progress</option>
                                <option value="testing" <?php echo $project['status'] == 'testing' ? 'selected' : ''; ?>>🧪 Testing</option>
                                <option value="deployment" <?php echo $project['status'] == 'deployment' ? 'selected' : ''; ?>>🚀 Deployment</option>
                                <option value="completed" <?php echo $project['status'] == 'completed' ? 'selected' : ''; ?>>✅ Completed</option>
                                <option value="maintenance" <?php echo $project['status'] == 'maintenance' ? 'selected' : ''; ?>>🔧 Maintenance</option>
                                <option value="archived" <?php echo $project['status'] == 'archived' ? 'selected' : ''; ?>>📁 Archived</option>
                                <option value="cancelled" <?php echo $project['status'] == 'cancelled' ? 'selected' : ''; ?>>❌ Cancelled</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="project-progress">
                        <div class="progress-header">
                            <span class="progress-label">Progress</span>
                            <span class="progress-percentage"><?php 
                                $percentage = $project['status'] == 'completed' ? 100 : 
                                    ($project['status'] == 'ongoing' ? 75 : 
                                    ($project['status'] == 'testing' ? 85 : 
                                    ($project['status'] == 'deployment' ? 95 : 
                                    ($project['status'] == 'maintenance' ? 90 : 
                                    ($project['status'] == 'planning' ? 15 : 
                                    ($project['status'] == 'cancelled' ? 0 : 25))))));
                                echo $percentage;
                            ?>%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill status-<?php echo $project['status']; ?>" style="width: <?php echo $percentage; ?>%"></div>
                        </div>
                    </div>
                    
                    <div class="project-links">
                        <?php if ($project['live_url']): ?>
                        <a href="<?php echo $project['live_url']; ?>" target="_blank" class="project-link live">
                            <span class="link-icon">🚀</span>
                            <span class="link-text">Live Demo</span>
                        </a>
                        <?php endif; ?>
                        <?php if ($project['github_url']): ?>
                        <a href="<?php echo $project['github_url']; ?>" target="_blank" class="project-link github">
                            <span class="link-icon">💻</span>
                            <span class="link-text">Source Code</span>
                        </a>
                        <?php endif; ?>
                        <?php if ($project['case_study_url']): ?>
                        <a href="<?php echo $project['case_study_url']; ?>" target="_blank" class="project-link case-study">
                            <span class="link-icon">📄</span>
                            <span class="link-text">Case Study</span>
                        </a>
                        <?php endif; ?>
                    </div>
                    
                    <div class="project-footer">
                        <div class="footer-left">
                            <span class="project-date">
                                <span class="date-icon">📅</span>
                                <?php echo date('M j, Y', strtotime($project['created_at'])); ?>
                            </span>
                            <?php if ($project['project_duration']): ?>
                            <span class="project-duration">
                                <span class="duration-icon">⏱️</span>
                                <?php echo $project['project_duration']; ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        <div class="footer-right">
                            <?php if ($project['is_featured']): ?>
                            <span class="featured-badge">⭐ Featured</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>" class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Confirmation Popup -->
<div id="confirmPopup" class="popup-overlay">
    <div class="popup-container">
        <div class="popup-header">
            <div class="popup-icon warning">⚠️</div>
            <h3 class="popup-title">Confirm Delete</h3>
        </div>
        <div class="popup-body">
            <p class="popup-message">Are you sure you want to delete this project? This action cannot be undone.</p>
        </div>
        <div class="popup-actions">
            <button class="btn-cancel" onclick="closeConfirmPopup()">Cancel</button>
            <button class="btn-confirm" onclick="confirmDelete()" id="confirmDeleteBtn">
                <span class="btn-text">Delete</span>
                <span class="btn-loader" style="display: none;">Deleting...</span>
            </button>
        </div>
    </div>
</div>

<!-- Media Viewer Popup -->
<div id="mediaViewer" class="popup-overlay">
    <div class="media-container">
        <div class="media-header">
            <h3 id="mediaTitle">Project Media</h3>
            <button class="close-btn" onclick="closeMediaViewer()">×</button>
        </div>
        <div class="media-content">
            <div class="main-media">
                <img id="mainImage" src="" alt="" style="display: none;">
                <video id="mainVideo" controls style="display: none;"></video>
            </div>
            <div class="media-thumbnails" id="mediaThumbnails"></div>
        </div>
    </div>
</div>

<!-- Success/Error Popup -->
<div id="messagePopup" class="popup-overlay">
    <div class="popup-container">
        <div class="popup-header">
            <div class="popup-icon" id="popupIcon"></div>
            <h3 class="popup-title" id="popupTitle"></h3>
        </div>
        <div class="popup-body">
            <p class="popup-message" id="popupMessage"></p>
        </div>
        <div class="popup-actions">
            <button class="btn-primary" onclick="closeMessagePopup()">OK</button>
        </div>
    </div>
</div>

<style>
.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.6);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    opacity: 0;
    transition: opacity 0.3s ease;
    backdrop-filter: blur(4px);
}

.popup-overlay.show {
    opacity: 1;
}

.popup-container {
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    max-width: 450px;
    width: 90%;
    transform: scale(0.9) translateY(20px);
    transition: transform 0.3s ease;
    overflow: hidden;
}

.popup-overlay.show .popup-container {
    transform: scale(1) translateY(0);
}

.media-container {
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    max-width: 90vw;
    max-height: 90vh;
    width: 800px;
    transform: scale(0.9);
    transition: transform 0.3s ease;
    overflow: hidden;
}

.popup-overlay.show .media-container {
    transform: scale(1);
}

.media-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 1px solid #e2e8f0;
    background: #f8fafc;
}

.media-header h3 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
    color: #1e293b;
}

.close-btn {
    background: #f1f5f9;
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 1.25rem;
    color: #64748b;
    display: flex;
    align-items: center;
    justify-content: center;
}

.media-content {
    padding: 1.5rem;
}

.main-media {
    text-align: center;
    margin-bottom: 1rem;
}

.main-media img,
.main-media video {
    max-width: 100%;
    max-height: 400px;
    border-radius: 12px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
}

.media-thumbnails {
    display: flex;
    gap: 0.5rem;
    overflow-x: auto;
    padding: 0.5rem 0;
}

.thumbnail {
    width: 80px;
    height: 60px;
    border-radius: 8px;
    object-fit: cover;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.2s ease;
    flex-shrink: 0;
}

.thumbnail:hover,
.thumbnail.active {
    border-color: #3b82f6;
    transform: scale(1.05);
}

.popup-header {
    text-align: center;
    padding: 2rem 2rem 1rem;
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
}

.popup-icon {
    font-size: 3.5rem;
    margin-bottom: 1rem;
    display: block;
}

.popup-icon.warning {
    color: #f59e0b;
}

.popup-icon.success {
    color: #10b981;
}

.popup-icon.error {
    color: #ef4444;
}

.popup-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

.popup-body {
    padding: 1rem 2rem;
}

.popup-message {
    font-size: 1rem;
    color: #64748b;
    line-height: 1.6;
    text-align: center;
    margin: 0;
}

.popup-actions {
    padding: 1rem 2rem 2rem;
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.btn-cancel {
    background: #f8fafc;
    color: #64748b;
    border: 2px solid #e2e8f0;
    padding: 0.875rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.875rem;
}

.btn-cancel:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
    color: #475569;
}

.btn-confirm {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    border: none;
    padding: 0.875rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.875rem;
    position: relative;
}

.btn-confirm:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(239, 68, 68, 0.3);
}

.btn-confirm:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.btn-primary {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    border: none;
    padding: 0.875rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.875rem;
    min-width: 120px;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(59, 130, 246, 0.3);
}

@media (max-width: 768px) {
    .popup-container {
        max-width: 95%;
        margin: 1rem;
    }
    
    .popup-actions {
        flex-direction: column;
    }
    
    .btn-cancel,
    .btn-confirm,
    .btn-primary {
        width: 100%;
        justify-content: center;
    }
}
</style>

<script>
let deleteProjectId = null;

function deleteProject(id) {
    deleteProjectId = id;
    const popup = document.getElementById('confirmPopup');
    popup.style.display = 'flex';
    setTimeout(() => popup.classList.add('show'), 10);
}

function closeConfirmPopup() {
    const popup = document.getElementById('confirmPopup');
    popup.classList.remove('show');
    setTimeout(() => {
        popup.style.display = 'none';
        deleteProjectId = null;
    }, 300);
}

async function confirmDelete() {
    if (!deleteProjectId) return;
    
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    const btnText = confirmBtn.querySelector('.btn-text');
    const btnLoader = confirmBtn.querySelector('.btn-loader');
    
    // Show loading state
    confirmBtn.disabled = true;
    btnText.style.display = 'none';
    btnLoader.style.display = 'inline';
    
    try {
        const response = await fetch('api/delete_project.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: deleteProjectId })
        });
        
        const result = await response.json();
        
        closeConfirmPopup();
        
        if (result.success) {
            showMessagePopup('success', 'Project Deleted', result.message);
            // Remove project row from table
            setTimeout(() => {
                location.reload();
            }, 2000);
        } else {
            showMessagePopup('error', 'Delete Failed', result.message);
        }
    } catch (error) {
        closeConfirmPopup();
        showMessagePopup('error', 'Network Error', 'Failed to delete project. Please try again.');
    }
    
    // Reset button state
    confirmBtn.disabled = false;
    btnText.style.display = 'inline';
    btnLoader.style.display = 'none';
}



function closeMessagePopup() {
    const popup = document.getElementById('messagePopup');
    popup.classList.remove('show');
    setTimeout(() => popup.style.display = 'none', 300);
}

// Close popups when clicking outside
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('popup-overlay')) {
        if (e.target.id === 'confirmPopup') {
            closeConfirmPopup();
        } else if (e.target.id === 'messagePopup') {
            closeMessagePopup();
        }
    }
});

// Inline editing functionality
document.querySelectorAll('.inline-select').forEach(select => {
    select.addEventListener('change', async function() {
        const projectId = this.dataset.id;
        const field = this.dataset.field;
        const value = this.value;
        const originalValue = this.querySelector('option[selected]')?.value || this.options[0].value;
        
        // Show loading state
        this.style.opacity = '0.5';
        this.disabled = true;
        
        try {
            const response = await fetch('api/update_field.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    id: projectId,
                    field: field,
                    value: value
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                // Update UI
                this.querySelector('option[selected]')?.removeAttribute('selected');
                this.querySelector(`option[value="${value}"]`).setAttribute('selected', 'selected');
                
                // Update progress bar if status changed
                if (field === 'status') {
                    const card = this.closest('.project-card');
                    const progressFill = card.querySelector('.progress-fill');
                    const progressText = card.querySelector('.progress-text');
                    
                    let percentage = '25';
                    if (value === 'completed') percentage = '100';
                    else if (value === 'ongoing') percentage = '75';
                    else if (value === 'testing') percentage = '85';
                    else if (value === 'deployment') percentage = '95';
                    else if (value === 'maintenance') percentage = '90';
                    else if (value === 'planning') percentage = '15';
                    else if (value === 'cancelled') percentage = '0';
                    
                    progressFill.style.width = percentage + '%';
                    progressText.textContent = percentage + '% Complete';
                }
                
                showMessagePopup('success', 'Updated', `${field.replace('_', ' ')} updated successfully!`);
            } else {
                // Revert to original value
                this.value = originalValue;
                showMessagePopup('error', 'Update Failed', result.message);
            }
        } catch (error) {
            // Revert to original value
            this.value = originalValue;
            showMessagePopup('error', 'Network Error', 'Failed to update. Please try again.');
        }
        
        // Reset loading state
        this.style.opacity = '1';
        this.disabled = false;
    });
});

// Media viewer functionality
function openMediaViewer(projectId) {
    fetch(`api/get_project_media.php?id=${projectId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const viewer = document.getElementById('mediaViewer');
                const title = document.getElementById('mediaTitle');
                const mainImage = document.getElementById('mainImage');
                const mainVideo = document.getElementById('mainVideo');
                const thumbnails = document.getElementById('mediaThumbnails');
                
                title.textContent = data.title + ' - Media Gallery';
                
                // Clear thumbnails
                thumbnails.innerHTML = '';
                
                // Add featured image
                if (data.featured_image) {
                    const img = document.createElement('img');
                    img.className = 'thumbnail active';
                    img.src = '../../uploads/portfolio/' + data.featured_image;
                    img.onclick = () => showMainMedia(img.src, 'image');
                    thumbnails.appendChild(img);
                    
                    // Show as main image initially
                    showMainMedia(img.src, 'image');
                }
                
                // Add gallery images
                if (data.gallery_images) {
                    data.gallery_images.forEach(image => {
                        const img = document.createElement('img');
                        img.className = 'thumbnail';
                        img.src = '../../uploads/portfolio/' + image;
                        img.onclick = () => showMainMedia(img.src, 'image');
                        thumbnails.appendChild(img);
                    });
                }
                
                viewer.style.display = 'flex';
                setTimeout(() => viewer.classList.add('show'), 10);
            }
        })
        .catch(error => {
            showMessagePopup('error', 'Error', 'Failed to load media');
        });
}

function showMainMedia(src, type) {
    const mainImage = document.getElementById('mainImage');
    const mainVideo = document.getElementById('mainVideo');
    
    // Update active thumbnail
    document.querySelectorAll('.thumbnail').forEach(thumb => {
        thumb.classList.remove('active');
        if (thumb.src === src) {
            thumb.classList.add('active');
        }
    });
    
    if (type === 'image') {
        mainImage.src = src;
        mainImage.style.display = 'block';
        mainVideo.style.display = 'none';
    } else {
        mainVideo.src = src;
        mainVideo.style.display = 'block';
        mainImage.style.display = 'none';
    }
}

function closeMediaViewer() {
    const viewer = document.getElementById('mediaViewer');
    viewer.classList.remove('show');
    setTimeout(() => viewer.style.display = 'none', 300);
}

// Show initial messages if any
<?php if ($message): ?>
showMessagePopup('<?php echo $message_type; ?>', '<?php echo $message_type == 'success' ? 'Success' : 'Error'; ?>', '<?php echo $message; ?>');
<?php endif; ?>

// Modern filter functionality
function toggleFilters() {
    const panel = document.getElementById('filtersPanel');
    panel.classList.toggle('active');
}

function applyFilters() {
    const typeFilter = document.getElementById('typeFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;
    const searchFilter = document.getElementById('searchFilter').value.toLowerCase();
    const cards = document.querySelectorAll('.project-card');
    
    cards.forEach(card => {
        const type = card.dataset.type;
        const status = card.dataset.status;
        const title = card.querySelector('.project-title').textContent.toLowerCase();
        const description = card.querySelector('.project-description').textContent.toLowerCase();
        
        const typeMatch = !typeFilter || type === typeFilter;
        const statusMatch = !statusFilter || status === statusFilter;
        const searchMatch = !searchFilter || title.includes(searchFilter) || description.includes(searchFilter);
        
        if (typeMatch && statusMatch && searchMatch) {
            card.style.display = 'block';
            card.style.animation = 'fadeIn 0.3s ease';
        } else {
            card.style.display = 'none';
        }
    });
}

function clearFilters() {
    document.getElementById('typeFilter').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('searchFilter').value = '';
    applyFilters();
}

function viewProject(id) {
    window.open(`../../portfolio.php?project=${id}`, '_blank');
}

// Add fade in animation
const style2 = document.createElement('style');
style2.textContent = `
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
`;
document.head.appendChild(style2);

// Enhanced card interactions
document.querySelectorAll('.project-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-8px) scale(1.02)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
    });
});

// Enhanced message popup function
function showMessagePopup(type, title, message) {
    console.log('Popup called:', type, title, message);
    const popup = document.getElementById('messagePopup');
    const icon = document.getElementById('popupIcon');
    const titleEl = document.getElementById('popupTitle');
    const messageEl = document.getElementById('popupMessage');
    
    if (!popup || !icon || !titleEl || !messageEl) {
        console.error('Popup elements not found');
        return;
    }
    
    // Set content based on type
    if (type === 'success') {
        icon.textContent = '✅';
        icon.className = 'popup-icon success';
    } else if (type === 'error') {
        icon.textContent = '❌';
        icon.className = 'popup-icon error';
    }
    
    titleEl.textContent = title;
    messageEl.textContent = message;
    
    popup.style.display = 'flex';
    setTimeout(() => popup.classList.add('show'), 10);
    
    // Auto close success messages
    if (type === 'success') {
        setTimeout(closeMessagePopup, 2000);
    }
}
</script>

<style>
.page-header {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(0,0,0,0.04);
}

.header-content {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.header-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    box-shadow: 0 8px 24px rgba(59, 130, 246, 0.3);
}

.header-info h2 {
    font-size: 2rem;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 0.5rem;
    background: linear-gradient(135deg, #1e293b, #3b82f6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.header-info p {
    color: #64748b;
    font-size: 1rem;
    margin-bottom: 1rem;
    font-weight: 500;
}

.stats-row {
    display: flex;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.stat-item {
    background: white;
    padding: 0.5rem 1rem;
    border-radius: 12px;
    font-size: 0.875rem;
    font-weight: 600;
    color: #374151;
    border: 1px solid #e5e7eb;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}

.header-actions {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.filter-btn {
    background: white;
    color: #374151;
    border: 2px solid #e5e7eb;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    font-size: 0.875rem;
}

.filter-btn:hover {
    border-color: #3b82f6;
    color: #3b82f6;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(59, 130, 246, 0.15);
}

.add-btn {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    font-size: 0.875rem;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(16, 185, 129, 0.3);
}

.add-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
}

.filters-panel {
    background: white;
    border-radius: 16px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    border: 1px solid #e5e7eb;
    box-shadow: 0 4px 16px rgba(0,0,0,0.04);
    display: none;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    align-items: end;
}

.filters-panel.active {
    display: grid;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.filter-group label {
    font-size: 0.875rem;
    font-weight: 600;
    color: #374151;
}

.filter-group select,
.filter-group input {
    padding: 0.75rem;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 0.875rem;
    transition: all 0.2s ease;
}

.filter-group select:focus,
.filter-group input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.clear-filters {
    background: #f3f4f6;
    color: #6b7280;
    border: 2px solid #e5e7eb;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: 0.875rem;
}

.clear-filters:hover {
    background: #ef4444;
    color: white;
    border-color: #ef4444;
}

.projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 2rem;
    margin-top: 1rem;
}

.project-card.modern {
    background: white;
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.08);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid #e5e7eb;
    position: relative;
}

.project-card.modern:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    border-color: #3b82f6;
}

.project-card.modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #3b82f6, #10b981, #f59e0b);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.project-card.modern:hover::before {
    opacity: 1;
}

.status-badge {
    position: absolute;
    top: 1rem;
    left: 1rem;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    z-index: 10;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
}

.status-badge.status-completed {
    color: #059669;
    background: rgba(16, 185, 129, 0.1);
    border-color: rgba(16, 185, 129, 0.2);
}

.status-badge.status-ongoing {
    color: #d97706;
    background: rgba(245, 158, 11, 0.1);
    border-color: rgba(245, 158, 11, 0.2);
}

.status-badge.status-testing {
    color: #7c3aed;
    background: rgba(124, 58, 237, 0.1);
    border-color: rgba(124, 58, 237, 0.2);
}

.status-badge.status-planning {
    color: #3b82f6;
    background: rgba(59, 130, 246, 0.1);
    border-color: rgba(59, 130, 246, 0.2);
}

.card-header {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.project-image {
    width: 100%;
    height: 100%;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.project-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.project-image:hover img {
    transform: scale(1.05);
}

.project-image.placeholder {
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #64748b;
}

.placeholder-icon {
    font-size: 3rem;
    margin-bottom: 0.5rem;
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    color: white;
}

.project-image:hover .image-overlay {
    opacity: 1;
}

.view-icon {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.image-count {
    font-size: 0.875rem;
    font-weight: 500;
}

.card-actions {
    position: absolute;
    top: 1rem;
    right: 1rem;
    display: flex;
    gap: 0.5rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.project-card:hover .card-actions {
    opacity: 1;
}

.action-btn {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    transition: all 0.2s ease;
    backdrop-filter: blur(10px);
}

.action-btn.edit {
    background: rgba(245, 158, 11, 0.9);
    color: white;
}

.action-btn.delete {
    background: rgba(239, 68, 68, 0.9);
    color: white;
}

.action-btn:hover {
    transform: scale(1.1);
}

.card-body {
    padding: 2rem;
}

.project-header {
    margin-bottom: 1.5rem;
}

.title-section {
    margin-bottom: 1rem;
}

.project-title {
    font-size: 1.375rem;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 0.5rem;
    line-height: 1.3;
    background: linear-gradient(135deg, #1e293b, #3b82f6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.project-type {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: linear-gradient(135deg, #eff6ff, #dbeafe);
    color: #1d4ed8;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    border: 1px solid #bfdbfe;
}

.client-info {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: #f8fafc;
    padding: 0.75rem 1rem;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
}

.client-label {
    font-size: 0.75rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.client-name {
    font-size: 0.875rem;
    font-weight: 600;
    color: #1e293b;
}

.project-description {
    color: #64748b;
    font-size: 0.9375rem;
    line-height: 1.6;
    margin-bottom: 1.5rem;
    background: #f8fafc;
    padding: 1rem;
    border-radius: 12px;
    border-left: 4px solid #3b82f6;
    font-weight: 500;
}

.project-tech {
    margin-bottom: 1.5rem;
}

.tech-label {
    font-size: 0.875rem;
    font-weight: 700;
    color: #374151;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.tech-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.tech-tag {
    background: linear-gradient(135deg, #eff6ff, #dbeafe);
    color: #1d4ed8;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    border: 1px solid #bfdbfe;
    transition: all 0.2s ease;
}

.tech-tag:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
}

.tech-more {
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    color: #64748b;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    border: 1px solid #d1d5db;
    cursor: pointer;
    transition: all 0.2s ease;
}

.tech-more:hover {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

.project-meta {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

.meta-item {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.meta-item label {
    font-size: 0.75rem;
    font-weight: 600;
    color: #374151;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.inline-select {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 0.5rem;
    font-size: 0.875rem;
    font-weight: 500;
    color: #1e293b;
    cursor: pointer;
    transition: all 0.2s ease;
}

.inline-select:hover {
    border-color: #3b82f6;
    background: white;
}

.inline-select:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.project-progress {
    margin-bottom: 1.5rem;
    background: #f8fafc;
    padding: 1rem;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
}

.progress-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
}

.progress-label {
    font-size: 0.875rem;
    font-weight: 700;
    color: #374151;
}

.progress-percentage {
    font-size: 1rem;
    font-weight: 800;
    color: #1e293b;
}

.progress-bar {
    width: 100%;
    height: 8px;
    background: #e5e7eb;
    border-radius: 4px;
    overflow: hidden;
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
}

.progress-fill {
    height: 100%;
    border-radius: 4px;
    transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.progress-fill::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    animation: shimmer 2s infinite;
}

.progress-fill.status-completed {
    background: linear-gradient(90deg, #10b981, #059669);
}

.progress-fill.status-ongoing {
    background: linear-gradient(90deg, #f59e0b, #d97706);
}

.progress-fill.status-testing {
    background: linear-gradient(90deg, #8b5cf6, #7c3aed);
}

.progress-fill.status-planning {
    background: linear-gradient(90deg, #3b82f6, #1d4ed8);
}

@keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.project-links {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
}

.project-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem 1.25rem;
    border-radius: 12px;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.project-link.live {
    background: linear-gradient(135deg, #ecfdf5, #d1fae5);
    color: #065f46;
    border-color: #a7f3d0;
}

.project-link.live:hover {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
}

.project-link.github {
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    color: #374151;
    border-color: #d1d5db;
}

.project-link.github:hover {
    background: linear-gradient(135deg, #374151, #1f2937);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(55, 65, 81, 0.3);
}

.project-link.case-study {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    color: #92400e;
    border-color: #fbbf24;
}

.project-link.case-study:hover {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(245, 158, 11, 0.3);
}

.link-icon {
    font-size: 1rem;
}

.link-text {
    font-weight: 700;
}

.project-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1.5rem;
    border-top: 2px solid #f1f5f9;
}

.footer-left {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.project-date,
.project-duration {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8125rem;
    font-weight: 600;
    color: #64748b;
}

.date-icon,
.duration-icon {
    font-size: 0.875rem;
}

.project-duration {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    color: #92400e;
    padding: 0.5rem 0.75rem;
    border-radius: 8px;
    border: 1px solid #fbbf24;
}

.footer-right {
    display: flex;
    align-items: center;
}

.featured-badge {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    color: #92400e;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    border: 1px solid #fbbf24;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.pagination {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    margin-top: 2rem;
}

.page-link {
    padding: 0.5rem 1rem;
    border-radius: 6px;
    text-decoration: none;
    background: #f1f5f9;
    color: #64748b;
    transition: all 0.2s;
}

.page-link:hover, .page-link.active {
    background: #3b82f6;
    color: white;
}

.update-indicator {
    position: absolute;
    top: 1rem;
    left: 1rem;
    background: #10b981;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    z-index: 10;
    animation: slideIn 0.3s ease;
}

.update-indicator.error {
    background: #ef4444;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 768px) {
    .page-header {
        padding: 1.5rem;
    }
    
    .header-content {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .header-actions {
        flex-direction: column;
        width: 100%;
    }
    
    .filter-btn,
    .add-btn {
        width: 100%;
        justify-content: center;
    }
    
    .stats-row {
        justify-content: center;
    }
    
    .filters-panel {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .projects-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .project-meta {
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }
    
    .content-area {
        padding: 1rem !important;
    }
    
    .main-content {
        padding-bottom: 100px !important;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .project-title {
        font-size: 1.25rem;
    }
}
</style>

<?php include '../includes/footer.php'; ?>