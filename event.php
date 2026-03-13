<?php
session_start();
require_once 'config/database.php';

$slug = $_GET['slug'] ?? '';
if (!$slug) {
    header('Location: events.php');
    exit;
}

try {
    // Get event
    $stmt = $pdo->prepare("SELECT * FROM events WHERE slug = ? AND status IN ('published', 'registration_open', 'registration_closed', 'ongoing', 'completed')");
    $stmt->execute([$slug]);
    $event = $stmt->fetch();
    
    if (!$event) {
        header('Location: events.php');
        exit;
    }
    
    // Update views
    $pdo->prepare("UPDATE events SET views = views + 1 WHERE id = ?")->execute([$event['id']]);
    
    // Get related events
    $related_stmt = $pdo->prepare("SELECT id, title, slug, short_description, featured_image, event_date, category, event_type, format, city, current_participants, max_participants FROM events WHERE category = ? AND id != ? AND status IN ('published', 'registration_open') ORDER BY event_date ASC LIMIT 4");
    $related_stmt->execute([$event['category'], $event['id']]);
    $related_events = $related_stmt->fetchAll();
    
    $page_title = $event['title'] . ' - CodeMateRwa';
    
} catch (Exception $e) {
    header('Location: events.php');
    exit;
}

// Add Open Graph meta tags for social sharing
$og_title = htmlspecialchars($event['title']);
$og_description = htmlspecialchars($event['short_description'] ?: substr(strip_tags($event['description']), 0, 160));
$og_image = $event['featured_image'] ? 'http://' . $_SERVER['HTTP_HOST'] . '/uploads/events/' . $event['featured_image'] : 'http://' . $_SERVER['HTTP_HOST'] . '/assets/images/default-event.jpg';
$og_url = 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_name = 'CodeMateRwa';

require_once 'includes/header.php';
?>

<!-- Open Graph / Facebook -->
<meta property="og:type" content="event">
<meta property="og:url" content="<?= $og_url ?>">
<meta property="og:title" content="<?= $og_title ?>">
<meta property="og:description" content="<?= $og_description ?>">
<meta property="og:image" content="<?= $og_image ?>">
<meta property="og:site_name" content="<?= $site_name ?>">
<meta property="event:start_time" content="<?= date('c', strtotime($event['event_date'])) ?>">
<meta property="event:location" content="<?= $event['format'] === 'virtual' ? 'Online' : ($event['venue_name'] . ', ' . $event['city']) ?>">

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="<?= $og_url ?>">
<meta property="twitter:title" content="<?= $og_title ?>">
<meta property="twitter:description" content="<?= $og_description ?>">
<meta property="twitter:image" content="<?= $og_image ?>">
<meta property="twitter:site" content="@CodeMateRwa">

<!-- LinkedIn -->
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<?php
?>

<main class="event-main">
    <!-- Hero Section -->
    <section class="event-hero">
        <div class="hero-background">
            <?php if ($event['featured_image']): ?>
                <img src="uploads/events/<?= htmlspecialchars($event['featured_image']) ?>" alt="<?= htmlspecialchars($event['title']) ?>">
            <?php endif; ?>
            <div class="hero-overlay"></div>
        </div>
        
        <div class="container">
            <div class="hero-wrapper">
                <nav class="breadcrumb">
                    <a href="index.php">Home</a>
                    <span>/</span>
                    <a href="events.php">Events</a>
                    <span>/</span>
                    <span><?= ucfirst($event['category']) ?></span>
                </nav>
                
                <div class="event-info">
                    <div class="event-badges">
                        <span class="badge-type"><?= ucfirst($event['event_type']) ?></span>
                        <span class="badge-status"><?= ucfirst(str_replace('_', ' ', $event['status'])) ?></span>
                    </div>
                    
                    <h1 class="event-title"><?= htmlspecialchars($event['title']) ?></h1>
                    
                    <div class="event-details">
                        <div class="detail-item">
                            <i class="fas fa-calendar"></i>
                            <span><?= date('M j, Y', strtotime($event['event_date'])) ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span><?= date('g:i A', strtotime($event['event_date'])) ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= $event['format'] === 'virtual' ? 'Online Event' : ($event['venue_name'] ?: 'TBA') ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users"></i>
                            <span><?= $event['current_participants'] ?>/<?= $event['max_participants'] ?> Registered</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-tag"></i>
                            <span><?= $event['is_free'] ? 'Free' : number_format($event['price']) . ' ' . $event['currency'] ?></span>
                        </div>
                    </div>
                    
                    <?php if (in_array($event['status'], ['published', 'registration_open'])): ?>
                        <button onclick="openRegistrationModal()" class="register-btn">
                            <i class="fas fa-rocket"></i>
                            <span>Register Now - <?= $event['is_free'] ? 'FREE' : 'Limited Time' ?>!</span>
                        </button>
                    <?php elseif ($event['status'] === 'registration_closed'): ?>
                        <button class="register-btn disabled" disabled>
                            <i class="fas fa-times-circle"></i>
                            <span>Registration Closed</span>
                        </button>
                    <?php elseif ($event['status'] === 'completed'): ?>
                        <button class="register-btn disabled" disabled>
                            <i class="fas fa-check-circle"></i>
                            <span>Event Completed</span>
                        </button>
                    <?php else: ?>
                        <button onclick="openRegistrationModal()" class="register-btn">
                            <i class="fas fa-rocket"></i>
                            <span>Register Now - <?= $event['is_free'] ? 'FREE' : 'Limited Time' ?>!</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Event Content -->
    <section class="content-section">
        <div class="container">
            <div class="content-layout">
                <!-- Main Content -->
                <article class="main-content">
                    <div class="content-body">
                        <h2>About This Event</h2>
                        <?= nl2br(htmlspecialchars($event['description'])) ?>
                        
                        <?php if ($event['requirements']): ?>
                            <h3>Requirements</h3>
                            <?= nl2br(htmlspecialchars($event['requirements'])) ?>
                        <?php endif; ?>
                        
                        <?php if ($event['what_to_bring']): ?>
                            <h3>What to Bring</h3>
                            <?= nl2br(htmlspecialchars($event['what_to_bring'])) ?>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Event Details -->
                    <div class="event-details">
                        <h3>Event Details</h3>
                        <div class="details-grid">
                            <div class="detail-item">
                                <i class="fas fa-clock"></i>
                                <div>
                                    <strong>Duration</strong>
                                    <span><?= $event['end_date'] ? date('g:i A', strtotime($event['event_date'])) . ' - ' . date('g:i A', strtotime($event['end_date'])) : 'TBA' ?></span>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-layer-group"></i>
                                <div>
                                    <strong>Category</strong>
                                    <span><?= ucfirst($event['category']) ?></span>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-signal"></i>
                                <div>
                                    <strong>Level</strong>
                                    <span><?= ucfirst(str_replace('_', ' ', $event['difficulty_level'])) ?></span>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-desktop"></i>
                                <div>
                                    <strong>Format</strong>
                                    <span><?= ucfirst(str_replace('_', ' ', $event['format'])) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
                
                <!-- Sidebar -->
                <aside class="content-sidebar">
                    <!-- Quick Info -->
                    <div class="sidebar-widget info-widget">
                        <h3><i class="fas fa-info-circle"></i> Quick Info</h3>
                        <div class="info-list">
                            <div class="info-item">
                                <span class="label">Date & Time</span>
                                <span class="value"><?= date('M j, Y \a\t g:i A', strtotime($event['event_date'])) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="label">Location</span>
                                <span class="value"><?= $event['format'] === 'virtual' ? 'Online' : ($event['venue_name'] ?: 'TBA') ?></span>
                            </div>
                            <div class="info-item">
                                <span class="label">Organizer</span>
                                <span class="value">CodeMate Team</span>
                            </div>
                            <div class="info-item">
                                <span class="label">Contact</span>
                                <span class="value">events@codematerwa.com</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Registration CTA -->
                    <?php if ($event['status'] === 'registration_open'): ?>
                        <div class="sidebar-widget cta-widget">
                            <div class="cta-content">
                                <div class="cta-badge">🎯 Limited Spots</div>
                                <h3>Secure Your Spot!</h3>
                                <p>Join <?= $event['current_participants'] ?> others already registered</p>
                                <div class="price-info">
                                    <span class="price"><?= $event['is_free'] ? 'FREE' : number_format($event['price']) . ' ' . $event['currency'] ?></span>
                                    <?php if (!$event['is_free']): ?>
                                        <span class="price-note">Early bird pricing</span>
                                    <?php else: ?>
                                        <span class="price-note">No cost to attend</span>
                                    <?php endif; ?>
                                </div>
                                <button onclick="openRegistrationModal()" class="cta-btn pulse">
                                    <i class="fas fa-rocket"></i>
                                    Register Now - It's <?= $event['is_free'] ? 'Free' : 'Worth It' ?>!
                                </button>
                                <div class="urgency-info">
                                    <div class="spots-left">
                                        <i class="fas fa-fire"></i>
                                        Only <?= $event['max_participants'] - $event['current_participants'] ?> spots left!
                                    </div>
                                    <div class="deadline">
                                        <i class="fas fa-clock"></i>
                                        Deadline: <?= date('M j', strtotime($event['registration_end'])) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Share Widget -->
                    <div class="sidebar-widget">
                        <h3><i class="fas fa-share-alt"></i> Share Event</h3>
                        <div class="share-list">
                            <button onclick="shareToWhatsApp()" class="share-item whatsapp">
                                <i class="fab fa-whatsapp"></i>
                                <span>Share on WhatsApp</span>
                            </button>
                            <button onclick="shareToTwitter()" class="share-item twitter">
                                <i class="fab fa-twitter"></i>
                                <span>Share on Twitter</span>
                            </button>
                            <button onclick="shareToFacebook()" class="share-item facebook">
                                <i class="fab fa-facebook-f"></i>
                                <span>Share on Facebook</span>
                            </button>
                            <button onclick="shareToLinkedIn()" class="share-item linkedin">
                                <i class="fab fa-linkedin-in"></i>
                                <span>Share on LinkedIn</span>
                            </button>
                            <button onclick="shareToInstagram()" class="share-item instagram">
                                <i class="fab fa-instagram"></i>
                                <span>Share on Instagram</span>
                            </button>
                            <button onclick="copyEventLink()" class="share-item copy">
                                <i class="fas fa-link"></i>
                                <span>Copy Event Link</span>
                            </button>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>



    <!-- Related Events -->
    <?php if (!empty($related_events)): ?>
        <section class="related-section">
            <div class="container">
                <div class="section-header">
                    <h2>Related Events</h2>
                    <p>More events you might be interested in</p>
                </div>
                
                <div class="related-grid">
                    <?php foreach ($related_events as $related): ?>
                        <article class="related-card">
                            <div class="card-image">
                                <?php if ($related['featured_image']): ?>
                                    <img src="uploads/events/<?= htmlspecialchars($related['featured_image']) ?>" alt="<?= htmlspecialchars($related['title']) ?>">
                                <?php else: ?>
                                    <div class="image-placeholder">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="card-overlay">
                                    <a href="event.php?slug=<?= urlencode($related['slug']) ?>" class="view-btn">
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-content">
                                <div class="card-meta">
                                    <span class="event-type"><?= ucfirst($related['event_type']) ?></span>
                                    <span class="event-date"><?= date('M j', strtotime($related['event_date'])) ?></span>
                                </div>
                                <h3><a href="event.php?slug=<?= urlencode($related['slug']) ?>"><?= htmlspecialchars($related['title']) ?></a></h3>
                                <p><?= htmlspecialchars(substr($related['short_description'], 0, 100)) ?>...</p>
                                <div class="card-stats">
                                    <span><i class="fas fa-map-marker-alt"></i> <?= $related['format'] === 'virtual' ? 'Online' : ($related['city'] ?: 'Kigali') ?></span>
                                    <span><i class="fas fa-users"></i> <?= $related['current_participants'] ?>/<?= $related['max_participants'] ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<!-- Registration Modal -->
<div id="registrationModal" class="registration-modal">
    <div class="modal-backdrop" onclick="closeRegistrationModal()"></div>
    <div class="modal-container">
        <div class="modal-header">
            <h3>🎉 Register for <?= htmlspecialchars($event['title']) ?></h3>
            <button onclick="closeRegistrationModal()" class="modal-close">&times;</button>
        </div>
        <form id="registrationForm" class="registration-form">
            <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone">
                </div>
                <div class="form-group">
                    <label>Experience Level</label>
                    <select name="experience_level">
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Company</label>
                    <input type="text" name="company">
                </div>
                <div class="form-group">
                    <label>Job Title</label>
                    <input type="text" name="job_title">
                </div>
            </div>
            
            <div class="form-group">
                <label>Special Requirements</label>
                <textarea name="special_requirements" rows="2" placeholder="Any accessibility needs..."></textarea>
            </div>
            
            <div class="modal-actions">
                <button type="button" onclick="closeRegistrationModal()" class="btn-cancel">Cancel</button>
                <button type="submit" class="btn-register">
                    <i class="fas fa-rocket"></i>
                    Complete Registration
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Share Preview Modal -->
<div id="sharePreviewModal" class="share-preview-modal">
    <div class="modal-backdrop" onclick="closeSharePreview()"></div>
    <div class="preview-container">
        <div class="preview-header">
            <h3>Share Preview</h3>
            <button onclick="closeSharePreview()" class="close-modal">&times;</button>
        </div>
        <div class="preview-card" id="previewCard">
            <div class="platform-header" id="platformHeader">
                <i class="platform-icon" id="platformIcon"></i>
                <span class="platform-name" id="platformName">Share Preview</span>
            </div>
            <div class="preview-image">
                <?php if ($event['featured_image']): ?>
                    <img src="uploads/events/<?= htmlspecialchars($event['featured_image']) ?>" alt="Event">
                <?php else: ?>
                    <div class="preview-placeholder">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                <?php endif; ?>
            </div>
            <div class="preview-content">
                <div class="preview-site">CodeMateRwa • <?= $_SERVER['HTTP_HOST'] ?></div>
                <h4><?= htmlspecialchars($event['title']) ?></h4>
                <p><?= htmlspecialchars($event['short_description'] ?: substr($event['description'], 0, 100)) ?>...</p>
                <div class="preview-meta">
                    <span><?= date('M j, Y', strtotime($event['event_date'])) ?></span>
                    <span><?= $event['format'] === 'virtual' ? 'Online' : $event['city'] ?></span>
                    <span><?= $event['is_free'] ? 'Free' : number_format($event['price']) . ' ' . $event['currency'] ?></span>
                </div>
            </div>
        </div>
        <div class="preview-actions">
            <button id="shareNowBtn" class="share-now-btn">Share Now</button>
            <button onclick="copyShareLink()" class="copy-link-btn">Copy Link</button>
        </div>
    </div>
</div>

<style>
/* Event Detail Page Styling */
.event-main {
    min-height: 100vh;
    background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
}

body.dark .event-main {
    background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
}

/* New Hero Section */
.event-hero {
    position: relative;
    min-height: 60vh;
    display: flex;
    align-items: center;
    color: white;
    overflow: hidden;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.hero-background img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
}

.hero-wrapper {
    position: relative;
    z-index: 10;
    padding: 60px 0;
}

.breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 24px;
    font-size: 14px;
    opacity: 0.9;
}

.breadcrumb a {
    color: white;
    text-decoration: none;
}

.breadcrumb a:hover {
    text-decoration: underline;
}

.event-badges {
    display: flex;
    gap: 12px;
    margin-bottom: 16px;
}

.badge-type, .badge-status {
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-type {
    background: rgba(59, 130, 246, 0.9);
}

.badge-status {
    background: rgba(16, 185, 129, 0.9);
}

.event-title {
    font-size: 42px;
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 32px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.event-details {
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
    margin-bottom: 32px;
    padding: 24px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
}

.detail-item i {
    width: 16px;
    opacity: 0.8;
}

.register-btn {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 16px 32px;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 20px rgba(16, 185, 129, 0.3);
}

.register-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(16, 185, 129, 0.4);
}

.register-btn.disabled {
    background: rgba(107, 114, 128, 0.8);
    cursor: not-allowed;
    box-shadow: none;
}

.register-btn.disabled:hover {
    transform: none;
}

body.dark .event-details {
    background: rgba(0, 0, 0, 0.3);
    border-color: rgba(255, 255, 255, 0.1);
}

@media (max-width: 768px) {
    .event-hero {
        min-height: 50vh;
    }
    
    .hero-wrapper {
        padding: 40px 0;
    }
    
    .event-title {
        font-size: 28px;
    }
    
    .event-details {
        flex-direction: column;
        gap: 16px;
        padding: 20px;
    }
    
    .register-btn {
        width: 100%;
        justify-content: center;
    }
}

/* Content Section */
.content-section {
    padding: 80px 0;
}

.content-layout {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 60px;
    align-items: start;
}

.main-content {
    background: white;
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

body.dark .main-content {
    background: #1e293b;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
    border-color: rgba(255, 255, 255, 0.1);
}

.content-body {
    padding: 60px;
    font-size: 18px;
    line-height: 1.8;
    color: #374151;
}

body.dark .content-body {
    color: #e2e8f0;
}

.content-body h2, .content-body h3 {
    color: #1f2937;
    margin: 32px 0 16px 0;
    font-weight: 700;
}

body.dark .content-body h2,
body.dark .content-body h3 {
    color: #f1f5f9;
}

.event-details {
    padding: 40px 60px;
    border-top: 1px solid #f1f5f9;
    background: #fafbfc;
}

body.dark .event-details {
    border-color: #334155;
    background: #0f172a;
}

.details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 24px;
    margin-top: 24px;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 12px;
}

.detail-item i {
    color: #10b981;
    font-size: 18px;
    width: 20px;
}

.detail-item strong {
    display: block;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 2px;
}

body.dark .detail-item strong {
    color: #f1f5f9;
}

.detail-item span {
    font-size: 14px;
    color: #6b7280;
}

body.dark .detail-item span {
    color: #9ca3af;
}

/* Sidebar */
.content-sidebar {
    position: sticky;
    top: 100px;
    display: flex;
    flex-direction: column;
    gap: 32px;
}

.sidebar-widget {
    background: white;
    border-radius: 20px;
    padding: 32px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

body.dark .sidebar-widget {
    background: #1e293b;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    border-color: rgba(255, 255, 255, 0.1);
}

.sidebar-widget h3 {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 24px;
    font-size: 20px;
    font-weight: 700;
    color: #1f2937;
}

body.dark .sidebar-widget h3 {
    color: #f9fafb;
}

.info-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
}

.info-item .label {
    font-weight: 600;
    color: #6b7280;
    font-size: 14px;
    min-width: 80px;
}

.info-item .value {
    text-align: right;
    color: #1f2937;
    font-weight: 500;
    flex: 1;
}

body.dark .info-item .label {
    color: #9ca3af;
}

body.dark .info-item .value {
    color: #f1f5f9;
}

/* Enhanced CTA Widget */
.cta-widget {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: white;
    position: relative;
    overflow: hidden;
}

.cta-widget::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
    animation: shine 3s infinite;
}

@keyframes shine {
    0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
    100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
}

.cta-badge {
    background: rgba(255,255,255,0.2);
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
    margin-bottom: 12px;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.cta-content h3 {
    color: white !important;
    margin-bottom: 8px;
    font-size: 22px;
}

.cta-content p {
    opacity: 0.9;
    margin-bottom: 20px;
    font-size: 14px;
}

.price-info {
    text-align: center;
    margin-bottom: 20px;
}

.price {
    display: block;
    font-size: 28px;
    font-weight: 800;
    margin-bottom: 4px;
    text-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.price-note {
    font-size: 12px;
    opacity: 0.8;
}

.cta-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 16px;
    background: white;
    color: #10b981;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 16px;
    position: relative;
    overflow: hidden;
}

.cta-btn.pulse {
    animation: ctaPulse 2s infinite;
}

@keyframes ctaPulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(255,255,255,0.4); }
    50% { box-shadow: 0 0 0 10px rgba(255,255,255,0); }
}

.cta-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
}

.urgency-info {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.spots-left, .deadline {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 12px;
    opacity: 0.9;
}

.spots-left i {
    color: #fbbf24;
}

.deadline i {
    color: #f87171;
}

/* Hero CTA Button */
.hero-cta {
    position: relative;
    overflow: hidden;
    font-size: 18px !important;
    padding: 18px 32px !important;
}

.btn-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    animation: btnShine 3s infinite;
}

@keyframes btnShine {
    0% { left: -100%; }
    100% { left: 100%; }
}

/* Registration Modal */
.registration-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.registration-modal.active {
    display: flex;
}

.modal-backdrop {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(5px);
}

.modal-container {
    position: relative;
    background: white;
    border-radius: 20px;
    max-width: 600px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
    animation: modalSlideUp 0.3s ease;
}

body.dark .modal-container {
    background: #1e293b;
}

@keyframes modalSlideUp {
    from {
        opacity: 0;
        transform: translateY(30px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.modal-header {
    padding: 24px 24px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    font-size: 20px;
    font-weight: 700;
    color: #1f2937;
}

body.dark .modal-header h3 {
    color: #f1f5f9;
}

.modal-close {
    background: none;
    border: none;
    font-size: 24px;
    color: #6b7280;
    cursor: pointer;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.modal-close:hover {
    background: #f3f4f6;
    color: #374151;
}

body.dark .modal-close:hover {
    background: #374151;
    color: #f1f5f9;
}

.registration-form {
    padding: 24px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 16px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-group label {
    font-weight: 600;
    color: #374151;
    font-size: 14px;
}

body.dark .form-group label {
    color: #f3f4f6;
}

.form-group input,
.form-group select,
.form-group textarea {
    padding: 12px 16px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.2s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

body.dark .form-group input,
body.dark .form-group select,
body.dark .form-group textarea {
    background: #374151;
    border-color: #4b5563;
    color: #f9fafb;
}

.modal-actions {
    display: flex;
    gap: 12px;
    margin-top: 24px;
}

.btn-cancel,
.btn-register {
    flex: 1;
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-cancel {
    background: #f3f4f6;
    color: #374151;
}

.btn-cancel:hover {
    background: #e5e7eb;
}

.btn-register {
    background: #10b981;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-register:hover {
    background: #059669;
}

body.dark .btn-cancel {
    background: #374151;
    color: #f1f5f9;
}

body.dark .btn-cancel:hover {
    background: #4b5563;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .modal-container {
        margin: 10px;
        max-width: none;
    }
    
    .modal-actions {
        flex-direction: column;
    }
}

/* Share Widget */
.share-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.share-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    width: 100%;
    box-sizing: border-box;
}

.share-item.whatsapp {
    background: #25d366;
    color: white;
}

.share-item.twitter {
    background: #1da1f2;
    color: white;
}

.share-item.linkedin {
    background: #0077b5;
    color: white;
}

.share-item.facebook {
    background: #1877f2;
    color: white;
}

.share-item.telegram {
    background: #0088cc;
    color: white;
}

.share-item.instagram {
    background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
    color: white;
}

.share-item.copy {
    background: #6b7280;
    color: white;
}

.share-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.share-item i {
    font-size: 18px;
    width: 20px;
    text-align: center;
}

.share-item span {
    flex: 1;
}



/* Related Section */
.related-section {
    padding: 80px 0;
    background: white;
}

body.dark .related-section {
    background: #1e293b;
}

.section-header {
    text-align: center;
    margin-bottom: 60px;
}

.section-header h2 {
    font-size: 40px;
    font-weight: 800;
    margin-bottom: 16px;
    color: #1f2937;
}

body.dark .section-header h2 {
    color: #f9fafb;
}

.section-header p {
    font-size: 18px;
    color: #6b7280;
}

body.dark .section-header p {
    color: #9ca3af;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 32px;
}

.related-card {
    background: #f8fafc;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.related-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
}

body.dark .related-card {
    background: #0f172a;
    border-color: rgba(255, 255, 255, 0.1);
}

.card-image {
    position: relative;
    height: 180px;
    overflow: hidden;
}

.card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.related-card:hover .card-image img {
    transform: scale(1.1);
}

.image-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 32px;
}

.card-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.related-card:hover .card-overlay {
    opacity: 1;
}

.view-btn {
    width: 50px;
    height: 50px;
    background: white;
    color: #3b82f6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    font-size: 18px;
    transition: all 0.3s ease;
}

.view-btn:hover {
    transform: scale(1.1);
}

.card-content {
    padding: 24px;
}

.card-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
    font-size: 12px;
}

.card-meta .event-type {
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    color: white;
    padding: 4px 12px;
    border-radius: 12px;
    font-weight: 600;
}

.card-meta .event-date {
    color: #9ca3af;
    font-weight: 500;
}

.card-content h3 {
    margin-bottom: 12px;
    font-size: 18px;
    font-weight: 700;
}

.card-content h3 a {
    color: #1f2937;
    text-decoration: none;
}

.card-content h3 a:hover {
    color: #3b82f6;
}

body.dark .card-content h3 a {
    color: #f9fafb;
}

.card-content p {
    color: #6b7280;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 16px;
}

body.dark .card-content p {
    color: #9ca3af;
}

.card-stats {
    display: flex;
    gap: 16px;
    font-size: 12px;
    color: #9ca3af;
}

.card-stats span {
    display: flex;
    align-items: center;
    gap: 4px;
}

/* Share Preview Modal */
.share-preview-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.share-preview-modal.active {
    display: flex;
}

.modal-backdrop {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(4px);
}

.preview-container {
    position: relative;
    background: white;
    border-radius: 16px;
    max-width: 450px;
    width: 100%;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
    overflow: hidden;
    animation: modalSlideIn 0.3s ease;
}

body.dark .preview-container {
    background: #1e293b;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: scale(0.9) translateY(20px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.preview-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #e5e7eb;
}

body.dark .preview-header {
    border-color: #374151;
}

.preview-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    color: #1f2937;
}

body.dark .preview-header h3 {
    color: #f1f5f9;
}

.close-modal {
    background: none;
    border: none;
    font-size: 20px;
    color: #6b7280;
    cursor: pointer;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.close-modal:hover {
    background: #f3f4f6;
    color: #374151;
}

body.dark .close-modal:hover {
    background: #374151;
    color: #f1f5f9;
}

.preview-card {
    margin: 20px;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    overflow: hidden;
    background: #f8fafc;
    transition: all 0.3s ease;
}

body.dark .preview-card {
    border-color: #374151;
    background: #0f172a;
}

.platform-header {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 16px;
    background: #f3f4f6;
    border-bottom: 1px solid #e5e7eb;
    font-size: 13px;
    font-weight: 600;
}

body.dark .platform-header {
    background: #374151;
    border-color: #4b5563;
}

.platform-icon {
    font-size: 16px;
}

/* Platform-specific colors */
.preview-card.whatsapp .platform-header {
    background: #25d366;
    color: white;
}

.preview-card.twitter .platform-header {
    background: #1da1f2;
    color: white;
}

.preview-card.facebook .platform-header {
    background: #1877f2;
    color: white;
}

.preview-card.linkedin .platform-header {
    background: #0077b5;
    color: white;
}

.preview-card.whatsapp {
    border-color: #25d366;
}

.preview-card.twitter {
    border-color: #1da1f2;
}

.preview-card.facebook {
    border-color: #1877f2;
}

.preview-card.linkedin {
    border-color: #0077b5;
}

.preview-card.instagram .platform-header {
    background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
    color: white;
}

.preview-card.instagram {
    border-color: #e6683c;
}

.preview-image {
    height: 120px;
    overflow: hidden;
}

.preview-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.preview-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 32px;
}

.preview-content {
    padding: 16px;
}

.preview-site {
    font-size: 12px;
    color: #3b82f6;
    font-weight: 500;
    margin-bottom: 8px;
}

.preview-content h4 {
    font-size: 16px;
    font-weight: 600;
    color: #1f2937;
    margin: 0 0 8px 0;
    line-height: 1.3;
}

body.dark .preview-content h4 {
    color: #f1f5f9;
}

.preview-content p {
    font-size: 13px;
    color: #6b7280;
    line-height: 1.4;
    margin: 0 0 12px 0;
}

body.dark .preview-content p {
    color: #9ca3af;
}

.preview-meta {
    display: flex;
    gap: 12px;
    font-size: 11px;
    color: #9ca3af;
    flex-wrap: wrap;
}

.preview-actions {
    display: flex;
    gap: 12px;
    padding: 20px;
    border-top: 1px solid #e5e7eb;
}

body.dark .preview-actions {
    border-color: #374151;
}

.share-now-btn,
.copy-link-btn {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.2s;
}

.share-now-btn {
    background: #3b82f6;
    color: white;
    transition: all 0.2s;
}

.share-now-btn:hover {
    background: #2563eb;
}

.share-now-btn.whatsapp {
    background: #25d366;
}

.share-now-btn.whatsapp:hover {
    background: #20b858;
}

.share-now-btn.twitter {
    background: #1da1f2;
}

.share-now-btn.twitter:hover {
    background: #1a91da;
}

.share-now-btn.facebook {
    background: #1877f2;
}

.share-now-btn.facebook:hover {
    background: #166fe5;
}

.share-now-btn.linkedin {
    background: #0077b5;
}

.share-now-btn.linkedin:hover {
    background: #006699;
}

.share-now-btn.instagram {
    background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
}

.share-now-btn.instagram:hover {
    background: linear-gradient(45deg, #e08429 0%, #d55e32 25%, #cb2339 50%, #bb1f5c 75%, #ab147e 100%);
}

.copy-link-btn {
    background: #f3f4f6;
    color: #374151;
}

.copy-link-btn:hover {
    background: #e5e7eb;
}

body.dark .copy-link-btn {
    background: #374151;
    color: #f1f5f9;
}

body.dark .copy-link-btn:hover {
    background: #4b5563;
}

@media (max-width: 480px) {
    .preview-container {
        margin: 10px;
        max-width: none;
    }
    
    .preview-actions {
        flex-direction: column;
    }
}

/* Mobile Responsive */
@media (max-width: 1024px) {
    .content-layout {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .content-sidebar {
        position: static;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
    }
}

/* Mobile Modal Adjustments */
@media (max-width: 768px) {
    .modal-content {
        width: 95%;
        max-height: 85vh;
        margin: 10px;
        border-radius: 16px;
    }
    
    .card-image {
        height: 120px;
    }
    
    .modal-header {
        padding: 16px 20px;
    }
    
    .share-card {
        margin: 16px;
    }
    
    .modal-actions {
        padding: 16px 20px;
        flex-direction: column;
    }
    
    .share-action-btn, .copy-btn {
        width: 100%;
    }
    
    .hero-banner {
        min-height: 60vh;
    }
    
    .event-header h1 {
        font-size: 32px;
    }
    
    .event-meta {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .hero-actions {
        flex-direction: column;
    }
    
    .content-body {
        padding: 40px 24px;
        font-size: 16px;
    }
    
    .event-details {
        padding: 32px 24px;
    }
    
    .details-grid {
        grid-template-columns: 1fr;
    }
    
    .sidebar-widget {
        padding: 24px;
    }
    
    .related-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
function shareEvent() {
    shareNative();
}

function shareNative() {
    if (navigator.share) {
        navigator.share({
            title: '<?= htmlspecialchars($event['title']) ?>',
            text: '<?= htmlspecialchars($event['short_description'] ?: substr($event['description'], 0, 100)) ?>',
            url: window.location.href
        });
    } else {
        copyEventLink();
    }
}



let currentSharePlatform = '';

function shareToWhatsApp() {
    currentSharePlatform = 'whatsapp';
    showSharePreview();
}

function shareToTwitter() {
    currentSharePlatform = 'twitter';
    showSharePreview();
}

function shareToFacebook() {
    currentSharePlatform = 'facebook';
    showSharePreview();
}

function shareToLinkedIn() {
    currentSharePlatform = 'linkedin';
    showSharePreview();
}

function shareToInstagram() {
    currentSharePlatform = 'instagram';
    showSharePreview();
}

function showSharePreview() {
    const modal = document.getElementById('sharePreviewModal');
    const shareBtn = document.getElementById('shareNowBtn');
    const previewCard = document.getElementById('previewCard');
    const platformIcon = document.getElementById('platformIcon');
    const platformName = document.getElementById('platformName');
    
    // Platform configurations
    const platforms = {
        whatsapp: { name: 'WhatsApp', icon: 'fab fa-whatsapp' },
        twitter: { name: 'Twitter', icon: 'fab fa-twitter' },
        facebook: { name: 'Facebook', icon: 'fab fa-facebook-f' },
        linkedin: { name: 'LinkedIn', icon: 'fab fa-linkedin-in' },
        instagram: { name: 'Instagram', icon: 'fab fa-instagram' }
    };
    
    const platform = platforms[currentSharePlatform];
    
    // Reset classes
    previewCard.className = 'preview-card';
    shareBtn.className = 'share-now-btn';
    
    // Apply platform styling
    previewCard.classList.add(currentSharePlatform);
    shareBtn.classList.add(currentSharePlatform);
    
    // Update content
    platformIcon.className = platform.icon + ' platform-icon';
    platformName.textContent = platform.name;
    shareBtn.textContent = `Share on ${platform.name}`;
    
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeSharePreview() {
    const modal = document.getElementById('sharePreviewModal');
    modal.classList.remove('active');
    document.body.style.overflow = '';
}

function copyShareLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        showNotification('Link copied to clipboard!', 'success');
        closeSharePreview();
    });
}

function copyEventLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        showNotification('Event link copied to clipboard!', 'success');
    });
}

document.getElementById('shareNowBtn')?.addEventListener('click', function() {
    const eventTitle = '<?= addslashes($event['title']) ?>';
    const eventUrl = window.location.href;
    const eventDate = '<?= date('M j, Y', strtotime($event['event_date'])) ?>';
    const eventLocation = '<?= $event['format'] === 'virtual' ? 'Online' : $event['city'] ?>';
    
    const shareUrls = {
        whatsapp: `https://wa.me/?text=${encodeURIComponent(`🎉 ${eventTitle}\n\n📅 ${eventDate}\n📍 ${eventLocation}\n\nRegister: ${eventUrl}`)}`,
        twitter: `https://twitter.com/intent/tweet?text=${encodeURIComponent(`🎉 Join us at ${eventTitle}!\n\n📅 ${eventDate}\n📍 ${eventLocation}\n\n#CodeMateRwa #Event`)}&url=${encodeURIComponent(eventUrl)}`,
        facebook: `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(eventUrl)}`,
        linkedin: `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(eventUrl)}`,
        instagram: null // Instagram doesn't support direct URL sharing
    };
    
    if (currentSharePlatform === 'instagram') {
        copyShareLink();
        showNotification('Link copied! Open Instagram and paste in your story or post.', 'success');
        return;
    }
    
    if (shareUrls[currentSharePlatform]) {
        window.open(shareUrls[currentSharePlatform], '_blank', 'width=600,height=400');
        closeSharePreview();
    }
});

function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    const bgColor = type === 'success' ? '#10b981' : '#ef4444';
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${bgColor};
        color: white;
        padding: 16px 24px;
        border-radius: 12px;
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        animation: slideIn 0.3s ease;
    `;
    
    notification.innerHTML = `
        <i class="fas ${icon}"></i>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" style="background: none; border: none; color: white; font-size: 16px; cursor: pointer; margin-left: 8px;">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    document.body.appendChild(notification);
}

// Registration Modal Functions
function openRegistrationModal() {
    const modal = document.getElementById('registrationModal');
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeRegistrationModal() {
    const modal = document.getElementById('registrationModal');
    modal.classList.remove('active');
    document.body.style.overflow = '';
}

// Registration Form Handler
document.getElementById('registrationForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const submitBtn = form.querySelector('.btn-register');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Registering...';
    submitBtn.disabled = true;
    
    const formData = new FormData(form);
    
    fetch('process-registration.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeRegistrationModal();
            showNotification('Registration successful! Check your email for confirmation.', 'success');
            // Update participant count on page
            setTimeout(() => {
                location.reload();
            }, 2000);
        } else {
            showNotification(data.message || 'Registration failed. Please try again.', 'error');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    })
    .catch(error => {
        showNotification('An error occurred. Please try again.', 'error');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeRegistrationModal();
    }
});

// Add animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);
</script>

<?php require_once 'includes/footer.php'; ?>