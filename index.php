<?php
session_start();
$page_title = 'CodeMateRwa - Empowering Rwanda\'s Tech Innovators';
require_once 'config/database.php';

// Simple check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);

// Get basic stats
try {
    // Get client count from testimonials table (approved testimonials = happy clients)
    $stmt = $pdo->query("SELECT COUNT(DISTINCT client_name) as count FROM testimonials WHERE status = 'approved'");
    $user_count = $stmt->fetch()['count'] ?? 0;
    
    // If no testimonials, fallback to users table
    if ($user_count == 0) {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE status = 'verified'");
        $user_count = $stmt->fetch()['count'] ?? 0;
    }
    
    // Get completed projects count - try multiple table names
    $project_count = 0;
    $tables_to_check = ['portfolio_projects', 'projects', 'client_projects'];
    
    foreach ($tables_to_check as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM {$table}");
            $project_count = $stmt->fetch()['count'] ?? 0;
            if ($project_count > 0) break;
        } catch (Exception $e) {
            continue;
        }
    }
    
    // Get active partners count - try multiple table names
    $partner_count = 0;
    $partner_tables = ['partners', 'business_partners', 'collaborators', 'clients'];
    
    foreach ($partner_tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM {$table} WHERE status = 'active'");
            $partner_count = $stmt->fetch()['count'] ?? 0;
            if ($partner_count > 0) break;
        } catch (Exception $e) {
            continue;
        }
    }
    
    // If no partners table found, use distinct client companies from testimonials
    if ($partner_count == 0) {
        try {
            $stmt = $pdo->query("SELECT COUNT(DISTINCT client_company) as count FROM testimonials WHERE status = 'approved' AND client_company IS NOT NULL AND client_company != ''");
            $partner_count = $stmt->fetch()['count'] ?? 0;
        } catch (Exception $e) {
            $partner_count = 0;
        }
    }
    
    // Calculate success rate based on completed vs total projects
    $success_rate = 98; // Default fallback
    foreach ($tables_to_check as $table) {
        try {
            $stmt = $pdo->query("SELECT 
                COUNT(*) as total_projects,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_projects
                FROM {$table}");
            $project_stats = $stmt->fetch();
            if ($project_stats['total_projects'] > 0) {
                $success_rate = round(($project_stats['completed_projects'] / $project_stats['total_projects']) * 100);
                break;
            }
        } catch (Exception $e) {
            continue;
        }
    }
    
    // Get featured services with proper fields including image
    $stmt = $pdo->query("SELECT id, name, service_type, slug, description, short_description, icon, image, features, technologies, delivery_time, complexity_level, target_audience, is_featured, status FROM services WHERE status = 'active' ORDER BY is_featured DESC, sort_order ASC LIMIT 6");
    $featured_services = $stmt->fetchAll();
    
    // Get featured portfolio projects with fallback for different table names
    $featured_projects = [];
    $project_tables = ['portfolio_projects', 'projects', 'client_projects'];
    
    foreach ($project_tables as $table) {
        try {
            $stmt = $pdo->query("SELECT id, title, slug, short_description, client_name, project_type, technologies, featured_image, live_url, github_url, is_featured, created_at, status FROM {$table} ORDER BY is_featured DESC, created_at DESC LIMIT 12");
            $featured_projects = $stmt->fetchAll();
            if (!empty($featured_projects)) break;
        } catch (Exception $e) {
            // Try without created_at field for older schemas
            try {
                $stmt = $pdo->query("SELECT id, title, slug, short_description, client_name, project_type, technologies, featured_image, live_url, github_url, is_featured, status FROM {$table} ORDER BY is_featured DESC, id DESC LIMIT 12");
                $featured_projects = $stmt->fetchAll();
                if (!empty($featured_projects)) break;
            } catch (Exception $e2) {
                continue;
            }
        }
    }
    
    // Get testimonials with enhanced query
    $testimonials = [];
    $testimonial_tables = ['testimonials', 'client_testimonials', 'reviews', 'feedback'];
    
    foreach ($testimonial_tables as $table) {
        try {
            $stmt = $pdo->query("SELECT id, client_name, client_position, client_company, client_avatar, avatar, profile_image, image, testimonial, rating, created_at, is_featured FROM {$table} WHERE status = 'approved' ORDER BY is_featured DESC, created_at DESC LIMIT 8");
            $testimonials = $stmt->fetchAll();
            if (!empty($testimonials)) break;
        } catch (Exception $e) {
            try {
                $stmt = $pdo->query("SELECT id, client_name, client_position, client_company, client_avatar, avatar, testimonial, rating FROM {$table} ORDER BY id DESC LIMIT 8");
                $testimonials = $stmt->fetchAll();
                if (!empty($testimonials)) break;
            } catch (Exception $e2) {
                try {
                    $stmt = $pdo->query("SELECT id, client_name, client_position, client_company, testimonial, rating FROM {$table} ORDER BY id DESC LIMIT 8");
                    $testimonials = $stmt->fetchAll();
                    if (!empty($testimonials)) break;
                } catch (Exception $e3) {
                    continue;
                }
            }
        }
    }
    
    // Get team members
    $stmt = $pdo->query("SELECT full_name, position, bio, avatar, skills, github_url, linkedin_url FROM team_members WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 4");
    $team_members = $stmt->fetchAll();
    
    // Get recent articles and events
    $recent_posts = [];
    $articles = [];
    $events = [];
    
    try {
        // Try to get articles from multiple possible table names
        $article_tables = ['articles', 'blog_posts', 'news', 'posts'];
        foreach ($article_tables as $table) {
            try {
                $stmt = $pdo->query("SELECT id, title, slug, excerpt, content, featured_image, published_at, reading_time, category, tags, 'article' as content_type FROM {$table} WHERE status = 'published' ORDER BY published_at DESC LIMIT 3");
                $articles = $stmt->fetchAll();
                if (!empty($articles)) break;
            } catch (Exception $e) {
                continue;
            }
        }
        
        // Try to get events with fallback for missing columns
        try {
            $stmt = $pdo->query("SELECT id, title, slug, description as excerpt, featured_image, event_date as published_at, event_type as category, format, venue_name, city, 'event' as content_type FROM events WHERE status = 'published' AND event_date >= NOW() ORDER BY event_date ASC LIMIT 3");
            $events = $stmt->fetchAll();
        } catch (Exception $e) {
            $events = [];
        }
        
        // Combine and sort by date
        $recent_posts = array_merge($articles, $events);
        if (!empty($recent_posts)) {
            usort($recent_posts, function($a, $b) {
                return strtotime($b['published_at']) - strtotime($a['published_at']);
            });
            $recent_posts = array_slice($recent_posts, 0, 6);
        }
    } catch (Exception $e) {
        $recent_posts = [];
        // Log error for debugging
        error_log("Error fetching recent posts: " . $e->getMessage());
    }
    
    // Get FAQs
    $stmt = $pdo->query("SELECT question, answer FROM faqs WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 6");
    $faqs = $stmt->fetchAll();
    
    // Get partners with complete information
    $stmt = $pdo->query("SELECT 
        organization_name, 
        partnership_type, 
        industry,
        description, 
        short_description,
        logo, 
        banner_image,
        website, 
        linkedin_url,
        partnership_level,
        collaboration_areas,
        services_offered,
        founded_year,
        employee_count,
        headquarters
        FROM partners 
        WHERE status = 'active' AND visibility IN ('public', 'featured') 
        ORDER BY is_featured DESC, partnership_level DESC, created_at DESC 
        LIMIT 12");
    $partners = $stmt->fetchAll();
    
    // Get company stats
    $stmt = $pdo->query("SELECT stat_name, stat_value, stat_label, icon, color FROM company_stats WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 4");
    $company_stats = $stmt->fetchAll();
} catch (Exception $e) {
    $user_count = 0;
    $project_count = 0;
    $partner_count = 0;
    $success_rate = 98;
    $featured_services = [];
    $featured_projects = [];
    $testimonials = [];
    $team_members = [];
    $recent_posts = [];
    $faqs = [];
    $partners = [];
    $company_stats = [];
}
?>
<?php require_once 'includes/header.php'; ?>



<?php require_once 'includes/hero.php'; ?>

<!-- Premium Cookie Consent -->
<div class="cookie-consent" id="cookieConsent" style="display: none;">
    <div class="cookie-glass">
        <div class="cookie-content">
            <div class="cookie-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <div class="cookie-info">
                <h3>Privacy & Cookies</h3>
                <p>We use essential cookies to make our site work. We'd also like to set analytics cookies to help us improve our website.</p>
            </div>
        </div>
        <div class="cookie-controls">
            <button class="cookie-decline" onclick="declineCookies()">
                <i class="fas fa-times"></i>
                Decline
            </button>
            <button class="cookie-accept" onclick="acceptCookies()">
                <i class="fas fa-check"></i>
                Accept All
            </button>
        </div>
    </div>
</div>

<style>
.cookie-consent {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 10000;
    max-width: 400px;
    animation: slideInUp 0.5s ease;
}

.cookie-glass {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.cookie-content {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 20px;
}

.cookie-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    flex-shrink: 0;
}

.cookie-info h3 {
    margin: 0 0 8px 0;
    font-size: 18px;
    font-weight: 700;
    color: #1e293b;
}

.cookie-info p {
    margin: 0;
    font-size: 14px;
    color: #64748b;
    line-height: 1.5;
}

.cookie-controls {
    display: flex;
    gap: 12px;
}

.cookie-decline, .cookie-accept {
    flex: 1;
    padding: 12px 20px;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.cookie-decline {
    background: #f1f5f9;
    color: #64748b;
    border: 1px solid #e2e8f0;
}

.cookie-decline:hover {
    background: #e2e8f0;
    color: #475569;
}

.cookie-accept {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
}

.cookie-accept:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(100px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

body.dark .cookie-glass {
    background: rgba(30, 41, 59, 0.95);
    border-color: rgba(71, 85, 105, 0.3);
}

body.dark .cookie-info h3 {
    color: #f1f5f9;
}

body.dark .cookie-info p {
    color: #94a3b8;
}

body.dark .cookie-decline {
    background: #334155;
    color: #94a3b8;
    border-color: #475569;
}

body.dark .cookie-decline:hover {
    background: #475569;
    color: #f1f5f9;
}

@media (max-width: 768px) {
    .cookie-consent {
        bottom: 10px;
        right: 10px;
        left: 10px;
        max-width: none;
    }
    
    .cookie-glass {
        padding: 20px;
    }
    
    .cookie-content {
        flex-direction: column;
        text-align: center;
    }
    
    .cookie-controls {
        flex-direction: column;
    }
}
</style>

<script>
function showCookieConsent() {
    if (!localStorage.getItem('cookieConsent')) {
        document.getElementById('cookieConsent').style.display = 'block';
    }
}

function acceptCookies() {
    localStorage.setItem('cookieConsent', 'accepted');
    document.getElementById('cookieConsent').style.display = 'none';
}

function declineCookies() {
    localStorage.setItem('cookieConsent', 'declined');
    document.getElementById('cookieConsent').style.display = 'none';
}

// Show cookie consent after preloader
setTimeout(showCookieConsent, 3000);
</script>

<!-- About Section -->
<section class="about-section" id="about">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <div class="section-badge">
                <div class="badge-icon">
                    <i class="fas fa-building"></i>
                </div>
                <span>About CodeMateRwa</span>
            </div>
            <h2 class="section-title">
                Empowering Rwanda's <span class="title-highlight">Tech Innovation</span>
            </h2>
            <p class="section-description">
                Leading technology company in Rwanda, transforming businesses through innovative digital solutions and fostering the next generation of tech talent.
            </p>
        </div>

        <div class="about-content animate-on-scroll">
            <div class="about-main">
                <div class="about-text">
                    <h3>Who We Are</h3>
                    <p>CodeMateRwa is Rwanda's premier technology partner, specializing in custom software development, web applications, and digital transformation solutions. We combine local expertise with global standards to deliver exceptional results.</p>
                    <div class="about-features">
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Expert Development Team</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Modern Technology Stack</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>24/7 Support & Maintenance</span>
                        </div>
                    </div>
                </div>
                <div class="about-stats">
                    <div class="stat-card">
                        <div class="stat-number" data-count="<?= $user_count > 0 ? $user_count : 150 ?>">0</div>
                        <div class="stat-label">Happy Clients</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" data-count="<?= $project_count > 0 ? $project_count : 200 ?>">0</div>
                        <div class="stat-label">Projects Delivered</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" data-count="<?= $success_rate ?>">0</div>
                        <div class="stat-suffix">%</div>
                        <div class="stat-label">Success Rate</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="about-values animate-on-scroll">
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4>Innovation</h4>
                    <p>Cutting-edge solutions using the latest technologies and best practices.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h4>Quality</h4>
                    <p>Delivering excellence in every project with rigorous testing and optimization.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Partnership</h4>
                    <p>Building long-term relationships through trust, transparency, and collaboration.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.about-section {
    padding: 80px 0;
    background: #ffffff;
}

body.dark .about-section {
    background: #0f172a;
}

.about-section .title-highlight {
    color: #3b82f6;
    background: none;
    -webkit-background-clip: unset;
    -webkit-text-fill-color: unset;
    background-clip: unset;
}

body.dark .about-section .title-highlight {
    color: #60a5fa;
}

.about-content {
    margin-bottom: 60px;
    background: transparent;
}

.about-main {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 60px;
    align-items: start;
    background: transparent;
}

.about-text {
    background: transparent;
}

.about-text h3 {
    font-size: 24px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 16px;
}

body.dark .about-section .about-text h3 {
    color: #f1f5f9 !important;
}

.about-text p {
    font-size: 16px;
    color: #64748b;
    line-height: 1.7;
    margin-bottom: 24px;
}

body.dark .about-section .about-text p {
    color: #94a3b8 !important;
}

.about-features {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 15px;
    color: #374151;
    font-weight: 500;
}

body.dark .feature-item {
    color: #d1d5db;
}

.feature-item i {
    color: #3b82f6;
    font-size: 16px;
    flex-shrink: 0;
}

body.dark .feature-item i {
    color: #60a5fa;
}

.about-stats {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.stat-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 24px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

body.dark .stat-card {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.1);
    border-color: #3b82f6;
}

.stat-number {
    font-size: 32px;
    font-weight: 800;
    color: #3b82f6;
    line-height: 1;
    margin-bottom: 4px;
    display: inline-block;
}

body.dark .stat-number {
    color: #60a5fa;
}

.stat-suffix {
    font-size: 20px;
    font-weight: 700;
    color: #3b82f6;
    display: inline-block;
}

body.dark .stat-suffix {
    color: #60a5fa;
}

.stat-label {
    font-size: 14px;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

body.dark .stat-label {
    color: #94a3b8;
}

.about-values {
    margin-bottom: 40px;
}

.values-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.value-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 30px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

body.dark .value-card {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.value-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.1);
    border-color: #3b82f6;
}

.value-icon {
    width: 50px;
    height: 50px;
    background: #3b82f6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
    color: white;
    font-size: 20px;
}

.value-card h4 {
    font-size: 18px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 12px;
}

body.dark .value-card h4 {
    color: #f1f5f9;
}

.value-card p {
    color: #64748b;
    font-size: 14px;
    line-height: 1.6;
    margin: 0;
}

body.dark .value-card p {
    color: #94a3b8;
}

@media (max-width: 768px) {
    .about-section {
        padding: 60px 0;
    }
    
    .about-main {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .about-stats {
        flex-direction: row;
        justify-content: space-between;
    }
    
    .stat-card {
        padding: 20px 16px;
        flex: 1;
    }
    
    .stat-number {
        font-size: 24px;
    }
    
    .values-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .value-card {
        padding: 24px 20px;
    }
}

@media (max-width: 480px) {
    .about-section {
        padding: 40px 0;
    }
    
    .about-stats {
        flex-direction: column;
        gap: 16px;
    }
    
    .stat-card {
        padding: 16px;
    }
    
    .stat-number {
        font-size: 20px;
    }
    
    .value-icon {
        width: 40px;
        height: 40px;
        font-size: 18px;
    }
}
</style>

<script>
// Counter Animation
function animateCounters() {
    const counters = document.querySelectorAll('.stat-number[data-count]');
    
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-count'));
        const duration = 2000;
        const increment = target / (duration / 16);
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            counter.textContent = Math.floor(current);
        }, 16);
    });
}

// Trigger animation when stats section is visible
const aboutStatsSection = document.querySelector('.about-stats');
if (aboutStatsSection) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounters();
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    observer.observe(aboutStatsSection);
}
</script>

<?php require_once 'includes/services-redesigned.php'; ?>

<?php require_once 'includes/projects-redesigned.php'; ?>

<!-- Recent Blog & News Section -->
<section class="recent-blog-section" id="recent-blog">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <div class="section-badge">
                <div class="badge-icon">
                    <i class="fas fa-newspaper"></i>
                </div>
                <span>Latest Updates</span>
            </div>
            <h2 class="section-title">
                <span class="title-line">Recent News &</span>
                <span class="title-highlight">Events</span>
            </h2>
            <p class="section-description">
                Stay informed with our latest insights, upcoming events, and industry news from Rwanda's tech community.
            </p>
        </div>
        
        <div class="blog-grid">
            <?php if (!empty($recent_posts)): ?>
                <?php foreach (array_slice($recent_posts, 0, 3) as $index => $post): 
                    $is_event = ($post['content_type'] ?? '') === 'event';
                    $excerpt = $post['excerpt'] ?? substr($post['description'] ?? $post['content'] ?? '', 0, 120);
                    $location = $is_event ? (isset($post['venue_name']) && $post['venue_name'] ? $post['venue_name'] . ', ' . ($post['city'] ?? 'Kigali') : ($post['city'] ?? 'Kigali')) : '';
                ?>
                    <article class="blog-card animate-on-scroll" data-delay="<?= $index * 150 ?>">
                        <div class="blog-image">
                            <?php if (!empty($post['featured_image'])): ?>
                                <img src="uploads/<?= $is_event ? 'events' : 'articles' ?>/<?= htmlspecialchars($post['featured_image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="blog-placeholder">
                                    <i class="fas <?= $is_event ? 'fa-calendar-alt' : 'fa-newspaper' ?>"></i>
                                </div>
                            <?php endif; ?>
                            <div class="blog-category">
                                <span class="category-badge <?= $is_event ? 'event' : 'article' ?>">
                                    <i class="fas <?= $is_event ? 'fa-calendar' : 'fa-newspaper' ?>"></i>
                                    <?= $is_event ? ucfirst(str_replace('_', ' ', $post['category'])) : ucfirst($post['category'] ?? 'Article') ?>
                                </span>
                            </div>
                            <?php if ($is_event && !empty($post['format'])): ?>
                                <div class="event-format">
                                    <span class="format-badge <?= $post['format'] ?>">
                                        <i class="fas <?= $post['format'] === 'virtual' ? 'fa-video' : ($post['format'] === 'hybrid' ? 'fa-globe' : 'fa-map-marker-alt') ?>"></i>
                                        <?= ucfirst($post['format']) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span class="blog-date">
                                    <i class="fas fa-clock"></i>
                                    <?= date('M d, Y', strtotime($post['published_at'])) ?>
                                </span>
                                <?php if (!empty($post['reading_time']) && !$is_event): ?>
                                    <span class="reading-time">
                                        <i class="fas fa-book-open"></i>
                                        <?= $post['reading_time'] ?> min
                                    </span>
                                <?php elseif ($is_event): ?>
                                    <span class="event-time">
                                        <i class="fas fa-calendar-check"></i>
                                        <?= date('g:i A', strtotime($post['published_at'])) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <h3 class="blog-title">
                                <a href="<?= $is_event ? 'events.php' : 'blog.php' ?>?slug=<?= urlencode($post['slug'] ?? $post['id']) ?>">
                                    <?= htmlspecialchars($post['title']) ?>
                                </a>
                            </h3>
                            
                            <p class="blog-excerpt">
                                <?= htmlspecialchars(substr($excerpt, 0, 120)) ?><?= strlen($excerpt) > 120 ? '...' : '' ?>
                            </p>
                            
                            <div class="blog-footer">
                                <a href="<?= $is_event ? 'events.php' : 'blog.php' ?>?slug=<?= urlencode($post['slug'] ?? $post['id']) ?>" class="read-more">
                                    <span><?= $is_event ? 'View Event' : 'Read More' ?></span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                                <?php if ($is_event && $location): ?>
                                    <div class="blog-author">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span><?= htmlspecialchars($location) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Show message when no database content is available -->
                <div class="no-content-message" style="text-align: center; padding: 40px; color: #64748b; grid-column: 1 / -1;">
                    <i class="fas fa-info-circle" style="font-size: 48px; margin-bottom: 16px; opacity: 0.5;"></i>
                    <h3 style="margin-bottom: 8px; color: #374151;">No Recent Content Available</h3>
                    <p style="margin: 0;">Articles and events will appear here once they are published in the database.</p>
                </div>
                
                <!-- Fallback content for demo purposes -->
                <article class="blog-card animate-on-scroll">
                    <div class="blog-image">
                        <div class="blog-placeholder">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <div class="blog-category">
                            <span class="category-badge article">
                                <i class="fas fa-newspaper"></i>
                                Technology
                            </span>
                        </div>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span class="blog-date">
                                <i class="fas fa-clock"></i>
                                <?= date('M d, Y') ?>
                            </span>
                            <span class="reading-time">
                                <i class="fas fa-book-open"></i>
                                5 min
                            </span>
                        </div>
                        <h3 class="blog-title">
                            <a href="blog.php">Rwanda's Digital Transformation Journey</a>
                        </h3>
                        <p class="blog-excerpt">
                            Exploring how Rwanda is becoming a leading digital hub in East Africa through innovative technology solutions and strategic partnerships...
                        </p>
                        <div class="blog-footer">
                            <a href="blog.php" class="read-more">
                                <span>Read More</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                            <div class="blog-author">
                                <i class="fas fa-user"></i>
                                <span>CodeMateRwa Team</span>
                            </div>
                        </div>
                    </div>
                </article>
                
                <article class="blog-card animate-on-scroll" data-delay="150">
                    <div class="blog-image">
                        <div class="blog-placeholder">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="blog-category">
                            <span class="category-badge event">
                                <i class="fas fa-calendar"></i>
                                Workshop
                            </span>
                        </div>
                        <div class="event-format">
                            <span class="format-badge hybrid">
                                <i class="fas fa-globe"></i>
                                Hybrid
                            </span>
                        </div>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span class="blog-date">
                                <i class="fas fa-clock"></i>
                                <?= date('M d, Y', strtotime('+7 days')) ?>
                            </span>
                            <span class="event-time">
                                <i class="fas fa-calendar-check"></i>
                                2:00 PM
                            </span>
                        </div>
                        <h3 class="blog-title">
                            <a href="events.php">Full-Stack Development Bootcamp</a>
                        </h3>
                        <p class="blog-excerpt">
                            Join our intensive 3-day bootcamp covering modern web development technologies including React, Node.js, and MongoDB...
                        </p>
                        <div class="blog-footer">
                            <a href="events.php" class="read-more">
                                <span>View Event</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                            <div class="blog-author">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Kigali Innovation Hub</span>
                            </div>
                        </div>
                    </div>
                </article>
                
                <article class="blog-card animate-on-scroll" data-delay="300">
                    <div class="blog-image">
                        <div class="blog-placeholder">
                            <i class="fas fa-code"></i>
                        </div>
                        <div class="blog-category">
                            <span class="category-badge article">
                                <i class="fas fa-newspaper"></i>
                                Tutorial
                            </span>
                        </div>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span class="blog-date">
                                <i class="fas fa-clock"></i>
                                <?= date('M d, Y', strtotime('-2 days')) ?>
                            </span>
                            <span class="reading-time">
                                <i class="fas fa-book-open"></i>
                                8 min
                            </span>
                        </div>
                        <h3 class="blog-title">
                            <a href="blog.php">Building Scalable APIs with Node.js</a>
                        </h3>
                        <p class="blog-excerpt">
                            Learn best practices for creating robust and scalable REST APIs using Node.js, Express, and modern development patterns...
                        </p>
                        <div class="blog-footer">
                            <a href="blog.php" class="read-more">
                                <span>Read Tutorial</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                            <div class="blog-author">
                                <i class="fas fa-user"></i>
                                <span>Jean Claude</span>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endif; ?>
        </div>
        
        <div class="blog-cta animate-on-scroll" data-delay="400">
            <div class="cta-buttons-group">
                <a href="blog.php" class="btn-primary-modern">
                    <i class="fas fa-newspaper"></i>
                    <span>View All Articles</span>
                </a>
                <a href="events.php" class="btn-secondary-modern">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Upcoming Events</span>
                </a>
            </div>
        </div>
    </div>
</section>



<?php // require_once 'includes/team-professional.php'; ?>



<!-- FAQ Section -->
<?php if (!empty($faqs)): ?>
<section class="faq-section" id="faq">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <div class="section-badge">
                <div class="badge-icon">
                    <i class="fas fa-question-circle"></i>
                </div>
                <span>FAQ</span>
            </div>
            <h2 class="section-title">
                <span class="title-line">Frequently Asked</span>
                <span class="title-highlight">Questions</span>
            </h2>
        </div>
        
        <div class="faq-container animate-on-scroll">
            <?php foreach ($faqs as $index => $faq): ?>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(<?= $index ?>)">
                        <h3><?= htmlspecialchars($faq['question']) ?></h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" id="faq-<?= $index ?>">
                        <p><?= htmlspecialchars($faq['answer']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>



<!-- Contact CTA Section -->
<section class="contact-cta-section">
    <div class="container">
        <div class="contact-cta-content animate-on-scroll">
            <div class="cta-text">
                <h2>Ready to Start Your Project?</h2>
                <p>Let's discuss your ideas and bring them to life. Get in touch with our team for a free consultation.</p>
                <div class="contact-features">
                    <div class="feature">
                        <i class="fas fa-clock"></i>
                        <span>24/7 Support</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-shield-alt"></i>
                        <span>Secure & Reliable</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-rocket"></i>
                        <span>Fast Delivery</span>
                    </div>
                </div>
            </div>
            <div class="cta-actions">
                <a href="contact.php" class="btn-primary-large">
                    <i class="fas fa-phone"></i>
                    <span>Get Free Consultation</span>
                </a>
                <a href="mailto:codematerwa@gmail.com" class="btn-secondary-large">
                    <i class="fas fa-envelope"></i>
                    <span>Send Email</span>
                </a>
                <div class="contact-info-quick">
                    <div class="quick-contact">
                        <i class="fas fa-phone"></i>
                        <span>+250 791 291 980</span>
                    </div>
                    <div class="quick-contact">
                        <i class="fab fa-whatsapp"></i>
                        <span>+250 781 697 097</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<style>
    color: #60a5fa;

.stat-label {
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
}

body.dark .stat-label {
    color: #94a3b8;
}

.growth-indicator {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.indicator-bar {
    width: 100%;
    height: 6px;
    background: rgba(59, 130, 246, 0.1);
    border-radius: 3px;
    overflow: hidden;
}

.progress {
    height: 100%;
    background: linear-gradient(90deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 3px;
    width: 0;
    transition: width 2s ease;
}

.indicator-text {
    font-size: 12px;
    color: #3b82f6;
    font-weight: 600;
}

body.dark .indicator-text {
    color: #60a5fa;
}

/* Stats Section */
.about-stats {
    margin-bottom: 80px;
    opacity: 1;
    transform: translateY(0);
    transition: all 0.8s ease;
}

.about-stats.animate {
    opacity: 1;
    transform: translateY(0);
}

.stats-container {
    padding: 40px 30px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 40px;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 20px;
    opacity: 1;
    transform: translateY(0);
    transition: all 0.6s ease;
}

.stat-item.animate {
    opacity: 1;
    transform: translateY(0);
}

.stat-item .stat-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
    flex-shrink: 0;
}

.stat-content {
    flex: 1;
}

.stat-item .stat-number {
    font-size: 32px;
    font-weight: 800;
    color: #1a202c;
    line-height: 1;
    margin-bottom: 4px;
    display: block;
}

body.dark .stat-item .stat-number {
    color: #f1f5f9;
}

.stat-item .stat-label {
    font-size: 14px;
    color: #64748b;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

body.dark .stat-item .stat-label {
    color: #94a3b8;
}

/* Call to Action */
.about-cta {
    opacity: 1;
    transform: translateY(0);
    transition: all 0.8s ease;
}

.about-cta.animate {
    opacity: 1;
    transform: translateY(0);
}

.cta-container {
    padding: 40px 30px;
    text-align: center;
}

.cta-content {
    margin-bottom: 32px;
}

.cta-content h3 {
    font-size: 28px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 16px;
}

body.dark .cta-content h3,
body.dark .about-cta .cta-content h3,
body.dark .glass-card .cta-content h3 {
    color: #f1f5f9 !important;
}

.cta-content p {
    font-size: 16px;
    color: #64748b;
    line-height: 1.6;
    max-width: 500px;
    margin: 0 auto;
}

body.dark .cta-content p,
body.dark .about-cta .cta-content p,
body.dark .glass-card .cta-content p {
    color: #cbd5e1 !important;
}

.cta-actions {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.btn-primary,
.btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 32px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(59, 130, 246, 0.4);
    background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
    color: white;
}

.btn-secondary {
    background: transparent;
    color: #3b82f6;
    border: 2px solid #3b82f6;
    backdrop-filter: blur(10px);
}

.btn-secondary:hover {
    background: #3b82f6;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

body.dark .btn-secondary {
    color: #60a5fa;
    border-color: #60a5fa;
}

body.dark .btn-secondary:hover {
    background: #60a5fa;
    color: #0f172a;
}

/* Service Card Content */
.service-content {
    padding: 16px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.service-header {
    margin-bottom: 20px;
}

.service-meta-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
}

.service-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
    position: relative;
}

.service-icon::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 12px;
    background: inherit;
    opacity: 0.9;
}

.modern-service-card:hover .service-icon {
    transform: scale(1.05);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
}

.service-icon i {
    color: white;
    font-size: 20px;
    position: relative;
    z-index: 1;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
}

.service-badges {
    display: flex;
    gap: 8px;
    align-items: center;
}

.complexity-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.featured-badge {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
    box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
}

.service-title {
    font-size: 20px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 12px;
    line-height: 1.3;
}

body.dark .service-title {
    color: #f1f5f9;
}

.service-description {
    font-size: 14px;
    color: #64748b;
    line-height: 1.5;
    margin-bottom: 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

body.dark .service-description {
    color: #94a3b8;
}

.service-body {
    flex-grow: 1;
    margin-bottom: 20px;
}

.service-features {
    margin-bottom: 16px;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #475569;
    margin-bottom: 8px;
    line-height: 1.4;
}

body.dark .feature-item {
    color: #cbd5e1;
}

.feature-item i {
    font-size: 12px;
    flex-shrink: 0;
}

.service-technologies {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.tech-badge {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 500;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

body.dark .tech-badge {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
    border-color: rgba(59, 130, 246, 0.3);
}

.service-footer {
    margin-top: auto;
    padding-top: 16px;
    border-top: 1px solid rgba(226, 232, 240, 0.5);
}

body.dark .service-footer {
    border-color: rgba(51, 65, 85, 0.5);
}

.service-info {
    display: flex;
    justify-content: center;
    margin-bottom: 16px;
}

.delivery-info {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
}

body.dark .delivery-info {
    color: #94a3b8;
}

.delivery-info i {
    font-size: 11px;
}

.modern-service-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    color: white;
    padding: 12px 24px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.25);
}

.modern-service-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.35);
}

.modern-service-btn i {
    transition: transform 0.3s ease;
    font-size: 12px;
}

.modern-service-btn:hover i {
    transform: translateX(4px);
}

/* Responsive Design */
@media (max-width: 768px) {
    .about-content {
        flex-direction: column;
        gap: 20px;
    }
    
    .story-card {
        padding: 20px;
    }
}

@media (max-width: 768px) {
    .about-section,
    .services-section {
        padding: 80px 0;
    }
    
    .container {
        padding: 0 16px;
    }
    
    .section-title {
        font-size: 36px;
    }
    
    .section-description {
        font-size: 16px;
    }
    
    .about-header,
    .services-header {
        margin-bottom: 60px;
    }
    
    .about-grid {
        gap: 30px;
        margin-bottom: 60px;
    }
    
    .services-carousel {
        animation: autoScrollMobile 30s linear infinite;
    }
    
    .service-card-square {
        flex: 0 0 300px;
        width: 300px;
        height: 350px;
        padding: 24px;
    }
    
    .service-image {
        height: 120px;
    }
    
    @keyframes autoScrollMobile {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    
    .story-card,
    .stats-container,
    .cta-container,
    .cta-glass-card {
        padding: 30px 24px;
    }
    
    .highlight-card {
        padding: 20px;
    }
    
    .highlight-image {
        height: 150px;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }
    
    .stat-item {
        flex-direction: column;
        text-align: center;
        gap: 12px;
    }
    
    .stat-item .stat-icon {
        width: 50px;
        height: 50px;
        font-size: 20px;
    }
    
    .stat-item .stat-number {
        font-size: 28px;
    }
    
    .cta-actions,
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .btn-primary,
    .btn-secondary,
    .btn-primary-modern,
    .btn-secondary-modern {
        width: 100%;
        max-width: 280px;
        justify-content: center;
    }
    
    .cta-stats {
        gap: 24px;
    }
    
    .cta-content h3 {
        font-size: 28px;
    }
    
    .shape,
    .element {
        display: none;
    }
}

@media (max-width: 480px) {
    .section-title {
        font-size: 28px;
    }
    
    .services-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    .mission-points {
        gap: 12px;
    }
    
    .point {
        font-size: 14px;
    }
    
    .cta-stats {
        flex-direction: column;
        gap: 16px;
    }
    
    .service-content {
        padding: 20px;
    }
    
    .service-meta-top {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
}

/* Service Image Styles */
.service-image {
    height: 140px;
    position: relative;
    overflow: hidden;
}

.service-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.modern-service-card:hover .service-image img {
    transform: scale(1.05);
}

.image-gradient-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    opacity: 0.8;
}

.service-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.modern-service-card:hover .service-overlay {
    opacity: 1;
}

.overlay-content {
    text-align: center;
    color: white;
}

.overlay-icon {
    width: 50px;
    height: 50px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 8px;
    font-size: 20px;
    backdrop-filter: blur(10px);
}

.overlay-text {
    font-size: 14px;
    font-weight: 600;
}

.placeholder-gradient {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 200px;
}

.placeholder-icon {
    font-size: 48px;
    color: rgba(255, 255, 255, 0.8);
}



/* Ensure animations work properly */
.animate-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.animate-on-scroll.animate {
    opacity: 1;
    transform: translateY(0);
}

/* Service Card Animations */
.modern-service-card {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.modern-service-card.animate {
    opacity: 1;
    transform: translateY(0);
}

/* Animation Keyframes */
@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes scaleIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Progress Bar Animation */
.progress[data-progress="85"] {
    animation: progressFill 2s ease-out 1s forwards;
}

@keyframes progressFill {
    from {
        width: 0;
    }
    to {
        width: 85%;
    }
}

/* Counter Animation */
@keyframes countUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}



.stats-section {
    padding: 4rem 0;
    background: white;
}

body.dark .stats-section {
    background: #0f172a;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
    text-align: center;
}

.stat-item {
    padding: 2rem;
}

.stat-number {
    font-size: 3rem;
    font-weight: 700;
    color: #667eea;
    margin-bottom: 0.5rem;
}

body.dark .stat-number {
    color: #60a5fa;
}

.stat-label {
    font-size: 1.1rem;
    color: #6b7280;
}

body.dark .stat-label {
    color: #94a3b8;
}

/* Modern Services Section */
.services-section {
    position: relative;
    padding: 120px 0;
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    overflow: hidden;
}

body.dark .services-section {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
}

.services-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 1;
}

.floating-elements {
    position: relative;
    width: 100%;
    height: 100%;
}

.element {
    position: absolute;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.08) 0%, rgba(139, 92, 246, 0.08) 100%);
    animation: floatElements 8s ease-in-out infinite;
}

.element-1 {
    width: 300px;
    height: 300px;
    top: 15%;
    right: 10%;
    animation-delay: 0s;
}

.element-2 {
    width: 200px;
    height: 200px;
    bottom: 20%;
    left: 15%;
    animation-delay: 3s;
}

.element-3 {
    width: 150px;
    height: 150px;
    top: 50%;
    left: 50%;
    animation-delay: 6s;
}

@keyframes floatElements {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
    }
    33% {
        transform: translateY(-30px) rotate(120deg);
    }
    66% {
        transform: translateY(15px) rotate(240deg);
    }
}

.services-header {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 80px;
    position: relative;
    z-index: 2;
}

.services-header .section-title {
    font-size: 48px;
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 24px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.services-header .title-line {
    color: #1a202c;
}

body.dark .services-header .title-line {
    color: #f1f5f9;
}

.services-header .title-highlight {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.services-header .section-description {
    font-size: 18px;
    color: #64748b;
    line-height: 1.7;
    max-width: 600px;
    margin: 0 auto;
}

body.dark .services-header .section-description {
    color: #94a3b8;
}

/* Modern Services Slider */
.services-slider-wrapper {
    margin: 60px 0;
    overflow: hidden;
}

.services-slider {
    position: relative;
    background: 
        linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.8)),
        url('https://images.unsplash.com/photo-1614730321146-b6fa6a46bcb4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80') center/cover;
    border-radius: 16px;
    padding: 20px 0;
    overflow: hidden;
    backdrop-filter: blur(1px);
}

body.dark .services-slider {
    background: 
        linear-gradient(rgba(15, 23, 42, 0.85), rgba(30, 41, 59, 0.8)),
        url('https://images.unsplash.com/photo-1446776653964-20c1d3a81b06?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80') center/cover;
}

.slider-track {
    display: flex;
    gap: 24px;
    animation: slideMove 40s linear infinite;
    width: max-content;
    padding: 0 24px;
}

.slider-track:hover {
    animation-play-state: paused;
}

@keyframes slideMove {
    0% { transform: translateX(0); }
    100% { transform: translateX(-33.333%); }
}

.service-slide {
    flex: 0 0 280px;
    background: white;
    border-radius: 16px;
    padding: 24px;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid #e2e8f0;
    position: relative;
}

body.dark .service-slide {
    background: #1e293b;
    border-color: #334155;
}

.service-slide:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.15);
    border-color: #3b82f6;
}

body.dark .service-slide:hover {
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.25);
    border-color: #60a5fa;
}

.slide-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: white;
    font-size: 24px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.slide-image {
    width: 100%;
    height: 120px;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 20px;
    position: relative;
}

.slide-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.service-slide:hover .slide-image img {
    transform: scale(1.05);
}

.service-slide h3 {
    font-size: 18px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 12px;
}

body.dark .service-slide h3 {
    color: #f1f5f9;
}

.service-slide p {
    color: #64748b;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 20px;
    min-height: 60px;
}

body.dark .service-slide p {
    color: #94a3b8;
}

.slide-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.service-level {
    padding: 4px 12px;
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

body.dark .service-level {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
}

.slide-btn {
    width: 36px;
    height: 36px;
    background: #3b82f6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
}

.slide-btn:hover {
    background: #1d4ed8;
    transform: scale(1.1);
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .slider-track {
        animation: slideMobileFast 30s linear infinite;
        gap: 16px;
        padding: 0 16px;
    }
    
    @keyframes slideMobileFast {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    
    .service-slide {
        flex: 0 0 260px;
        padding: 20px;
    }
    
    .slide-icon {
        width: 50px;
        height: 50px;
        font-size: 20px;
        margin-bottom: 16px;
    }
    
    .service-slide h3 {
        font-size: 16px;
    }
    
    .service-slide p {
        font-size: 13px;
        min-height: 50px;
        margin-bottom: 16px;
    }
}

@media (max-width: 480px) {
    .service-slide {
        flex: 0 0 240px;
        padding: 16px;
    }
    
    .slider-track {
        gap: 12px;
    }
}



.service-visual {
    position: relative;
    text-align: center;
    margin-bottom: 24px;
}

.service-img {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border-radius: 16px;
    margin-bottom: 16px;
}

.service-icon-modern {
    width: 80px;
    height: 80px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    font-size: 32px;
    color: white;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    position: relative;
    overflow: hidden;
}

.service-icon-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s;
}

.revolutionary-service-card:hover .service-icon-modern::before {
    left: 100%;
}

.service-info {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.service-badge {
    display: inline-block;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    color: white;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 16px;
    align-self: flex-start;
}

.service-name {
    font-size: 24px;
    font-weight: 800;
    color: #1a202c;
    margin-bottom: 12px;
    line-height: 1.2;
}

body.dark .service-name {
    color: #f1f5f9;
}

.service-desc {
    color: #64748b;
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 20px;
}

body.dark .service-desc {
    color: #94a3b8;
}

.service-highlights {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 24px;
}

.highlight-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: #059669;
    font-weight: 500;
}

.highlight-item i {
    font-size: 12px;
    color: #10b981;
}

.service-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
    padding-top: 20px;
    border-top: 1px solid rgba(226, 232, 240, 0.5);
}

body.dark .service-footer {
    border-color: rgba(51, 65, 85, 0.5);
}

.delivery-info {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
    color: #64748b;
    font-weight: 500;
}

body.dark .delivery-info {
    color: #94a3b8;
}

.delivery-info i {
    color: #3b82f6;
}

.service-cta {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 50px;
    text-decoration: none;
    color: white;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.service-cta:hover {
    transform: translateX(4px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
}

.service-cta i {
    transition: transform 0.3s ease;
}

.service-cta:hover i {
    transform: translateX(4px);
}

@media (max-width: 768px) {
    .modern-services-grid {
        grid-template-columns: 1fr;
        gap: 24px;
        padding: 0 16px;
    }
    
    .revolutionary-service-card {
        padding: 24px;
        min-height: 350px;
    }
    
    .service-icon-modern {
        width: 60px;
        height: 60px;
        font-size: 24px;
    }
    
    .service-name {
        font-size: 20px;
    }
    
    .service-desc {
        font-size: 14px;
    }
    
    .service-footer {
        flex-direction: column;
        gap: 16px;
        align-items: stretch;
    }
    
    .service-cta {
        justify-content: center;
    }
}

.service-card-square .service-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 16px;
    font-size: 24px;
    color: white;
}

.service-image {
    position: relative;
    width: 100%;
    height: 160px;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 20px;
}

.service-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.service-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.service-card-square:hover .service-overlay {
    opacity: 1;
}

.service-overlay .service-icon {
    margin-bottom: 0;
}

.service-content {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.service-image-half .service-icon {
    width: 80px;
    height: 80px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    color: white;
}

.service-features {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.feature-tag {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: #10b981;
    font-weight: 500;
}

.feature-tag i {
    font-size: 10px;
}

.service-meta {
    display: flex;
    justify-content: space-between;
    margin-top: auto;
    padding-top: 16px;
    border-top: 1px solid #f1f5f9;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
}

.meta-item i {
    font-size: 11px;
    color: #3b82f6;
}

.modern-service-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 8px;
    text-decoration: none;
    color: white;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    margin-top: auto;
}

.modern-service-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.service-card-square .service-title {
    font-size: 18px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 8px;
    line-height: 1.3;
}

body.dark .service-card-square .service-title {
    color: #f1f5f9;
}

.service-card-square .service-description {
    font-size: 14px;
    color: #64748b;
    line-height: 1.5;
    margin-bottom: 16px;
    flex-grow: 1;
}

body.dark .service-card-square .service-description {
    color: #94a3b8;
}

.service-card-square .modern-service-btn {
    padding: 12px 20px;
    border-radius: 8px;
    text-decoration: none;
    color: white;
    font-weight: 600;
    font-size: 14px;
    text-align: center;
    transition: all 0.3s ease;
}

.service-card-square .modern-service-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.carousel-dots {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 30px;
}

.carousel-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(59, 130, 246, 0.3);
    cursor: pointer;
    transition: all 0.3s ease;
}

.carousel-dot.active {
    background: #3b82f6;
    transform: scale(1.2);
}

/* Modern Service Cards */
.modern-service-card {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
}

.modern-service-card.animate {
    opacity: 1;
    transform: translateY(0);
}

.service-card-inner {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
    position: relative;
    height: 100%;
    display: flex;
    flex-direction: column;
}

body.dark .service-card-inner {
    background: rgba(15, 23, 42, 0.9);
    border-color: rgba(51, 65, 85, 0.3);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

.modern-service-card:hover .service-card-inner {
    transform: translateY(-5px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
    border-color: rgba(59, 130, 246, 0.3);
}

body.dark .modern-service-card:hover .service-card-inner {
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
}



/* Services CTA Section */
.services-cta {
    position: relative;
    z-index: 2;
}

.cta-glass-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 24px;
    padding: 50px 40px;
    text-align: center;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
    position: relative;
    overflow: hidden;
}

body.dark .cta-glass-card {
    background: rgba(15, 23, 42, 0.9);
    border-color: rgba(51, 65, 85, 0.3);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
}

.cta-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
    color: white;
    font-size: 24px;
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
}

.cta-content h3 {
    font-size: 32px;
    font-weight: 800;
    color: #1a202c;
    margin-bottom: 16px;
    line-height: 1.2;
}

body.dark .cta-content h3 {
    color: #f1f5f9;
}

.cta-content p {
    color: #64748b;
    font-size: 18px;
    line-height: 1.6;
    margin-bottom: 32px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

body.dark .cta-content p {
    color: #94a3b8;
}

.cta-stats {
    display: flex;
    justify-content: center;
    gap: 40px;
    margin-bottom: 32px;
}

.cta-stat {
    text-align: center;
}

.cta-stat .stat-number {
    font-size: 24px;
    font-weight: 700;
    color: #3b82f6;
    display: block;
    line-height: 1;
    margin-bottom: 4px;
}

body.dark .cta-stat .stat-number {
    color: #60a5fa;
}

.cta-stat .stat-label {
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

body.dark .cta-stat .stat-label {
    color: #94a3b8;
}

.cta-buttons {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
}

.btn-primary-modern,
.btn-secondary-modern {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 32px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-primary-modern {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

.btn-primary-modern:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(59, 130, 246, 0.4);
}

.btn-secondary-modern {
    background: transparent;
    color: #3b82f6;
    border: 2px solid #3b82f6;
    backdrop-filter: blur(10px);
}

.btn-secondary-modern:hover {
    background: #3b82f6;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

body.dark .btn-secondary-modern {
    color: #60a5fa;
    border-color: #60a5fa;
}

body.dark .btn-secondary-modern:hover {
    background: #60a5fa;
    color: #0f172a;
}



.cookie-consent {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 10000;
    opacity: 0;
    visibility: hidden;
    transform: translateY(20px) scale(0.95);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.cookie-consent.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0) scale(1);
}

.cookie-glass {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 24px;
    max-width: 380px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.1);
    position: relative;
    overflow: hidden;
}

.cookie-glass::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.5), transparent);
}

.cookie-icon {
    text-align: center;
    margin-bottom: 16px;
}

.cookie-animation {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    animation: pulse 2s infinite;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.cookie-animation i {
    color: white;
    font-size: 20px;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.cookie-info {
    text-align: center;
    margin-bottom: 20px;
}

.cookie-info h3 {
    font-size: 18px;
    font-weight: 700;
    color: #1a202c;
    margin: 0 0 8px 0;
    letter-spacing: -0.5px;
}

.cookie-info p {
    font-size: 14px;
    color: #64748b;
    line-height: 1.5;
    margin: 0;
}

.cookie-controls {
    display: flex;
    gap: 12px;
}

.cookie-decline,
.cookie-accept {
    flex: 1;
    padding: 12px 16px;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    position: relative;
    overflow: hidden;
}

.cookie-decline {
    background: rgba(248, 250, 252, 0.8);
    color: #64748b;
    border: 1px solid rgba(226, 232, 240, 0.8);
}

.cookie-decline:hover {
    background: rgba(241, 245, 249, 0.9);
    color: #475569;
    transform: translateY(-1px);
}

.cookie-accept {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.cookie-accept:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

.cookie-accept::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.cookie-accept:hover::before {
    left: 100%;
}

@media (max-width: 768px) {
    .cookie-consent {
        bottom: 16px;
        right: 16px;
        left: 16px;
    }
    
    .cookie-glass {
        max-width: none;
        padding: 20px;
    }
    
    .cookie-controls {
        flex-direction: column;
    }
}


/* Modern Projects Section */
.projects-section {
    position: relative;
    padding: 120px 0;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    overflow: hidden;
}

body.dark .projects-section {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
}

.projects-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 1;
}

.floating-shapes {
    position: relative;
    width: 100%;
    height: 100%;
}

.shape {
    position: absolute;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, rgba(139, 92, 246, 0.05) 100%);
    animation: floatShapes 12s ease-in-out infinite;
}

.shape-1 {
    width: 200px;
    height: 200px;
    top: 10%;
    right: 15%;
    animation-delay: 0s;
}

.shape-2 {
    width: 150px;
    height: 150px;
    bottom: 15%;
    left: 10%;
    animation-delay: 4s;
}

.shape-3 {
    width: 100px;
    height: 100px;
    top: 60%;
    right: 30%;
    animation-delay: 8s;
}

@keyframes floatShapes {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
        opacity: 0.3;
    }
    33% {
        transform: translateY(-20px) rotate(120deg);
        opacity: 0.6;
    }
    66% {
        transform: translateY(10px) rotate(240deg);
        opacity: 0.4;
    }
}

.projects-header {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 60px;
    position: relative;
    z-index: 2;
}

/* Project Filters */
.project-filters {
    display: flex;
    justify-content: center;
    gap: 16px;
    margin-bottom: 50px;
    position: relative;
    z-index: 2;
    flex-wrap: wrap;
}

.filter-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: rgba(255, 255, 255, 0.8);
    border: 1px solid rgba(59, 130, 246, 0.2);
    border-radius: 50px;
    color: #64748b;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    min-height: 44px;
    touch-action: manipulation;
}

.filter-btn:hover,
.filter-btn.active {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

body.dark .filter-btn {
    background: rgba(30, 41, 59, 0.8);
    border-color: rgba(51, 65, 85, 0.5);
    color: #94a3b8;
}

body.dark .filter-btn:hover,
body.dark .filter-btn.active {
    background: #60a5fa;
    color: #0f172a;
    border-color: #60a5fa;
}

/* Projects Grid */
.projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 24px;
    margin-bottom: 60px;
    position: relative;
    z-index: 2;
}

@media (min-width: 768px) {
    .projects-grid {
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
    }
}

@media (min-width: 1200px) {
    .projects-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

.project-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 24px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
    opacity: 0;
    transform: translateY(30px);
    position: relative;
}

.project-card.animate {
    opacity: 1;
    transform: translateY(0);
}

.project-card:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
    border-color: rgba(59, 130, 246, 0.3);
}

body.dark .project-card {
    background: rgba(30, 41, 59, 0.9);
    border-color: rgba(51, 65, 85, 0.3);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

body.dark .project-card:hover {
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
    border-color: rgba(96, 165, 250, 0.4);
}

/* Project Image */
.project-image {
    position: relative;
    height: 160px;
    overflow: hidden;
}

.project-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.project-card:hover .project-image img {
    transform: scale(1.1);
}

.project-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.placeholder-icon {
    color: white;
    font-size: 48px;
    z-index: 2;
    position: relative;
}

.placeholder-pattern {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="2" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
    opacity: 0.3;
}

/* Project Overlay */
.project-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(0, 0, 0, 0.8) 0%, rgba(59, 130, 246, 0.8) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.4s ease;
    backdrop-filter: blur(10px);
}

.project-card:hover .project-overlay {
    opacity: 1;
}

.overlay-content {
    text-align: center;
    transform: translateY(20px);
    transition: transform 0.4s ease;
}

.project-card:hover .overlay-content {
    transform: translateY(0);
}

.project-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    justify-content: center;
}

.action-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    backdrop-filter: blur(20px);
}

.action-btn.primary {
    background: rgba(255, 255, 255, 0.9);
    color: #1a202c;
}

.action-btn.secondary {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.action-btn.info {
    background: rgba(59, 130, 246, 0.9);
    color: white;
}

.action-btn:hover {
    transform: translateY(-2px) scale(1.05);
}

/* Project Status */
.project-status {
    position: absolute;
    top: 16px;
    right: 16px;
    z-index: 3;
}

.status-badge {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    backdrop-filter: blur(10px);
}

.status-badge.completed {
    background: rgba(16, 185, 129, 0.9);
    color: white;
}

.status-badge.in-progress {
    background: rgba(245, 158, 11, 0.9);
    color: white;
}

.status-badge.pending {
    background: rgba(107, 114, 128, 0.9);
    color: white;
}

/* Project Content */
.project-content {
    padding: 16px;
}

.project-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 16px;
}

.project-meta {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.project-category {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    align-self: flex-start;
}

body.dark .project-category {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
}

.project-client {
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
}

body.dark .project-client {
    color: #94a3b8;
}

.project-rating {
    display: flex;
    align-items: center;
}

.stars {
    display: flex;
    gap: 2px;
}

.stars i {
    color: #fbbf24;
    font-size: 14px;
}

.project-title {
    font-size: 20px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 12px;
    line-height: 1.3;
}

body.dark .project-title {
    color: #f1f5f9;
}

.project-description {
    color: #64748b;
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 12px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

body.dark .project-description {
    color: #94a3b8;
}

/* Project Technologies */
.project-technologies {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.tech-badge {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 4px 12px;
    border-radius: 16px;
    font-size: 12px;
    font-weight: 500;
    border: 1px solid rgba(59, 130, 246, 0.2);
    transition: all 0.3s ease;
}

.tech-badge:hover {
    background: #3b82f6;
    color: white;
    transform: translateY(-1px);
}

.tech-badge.more {
    background: rgba(107, 114, 128, 0.1);
    color: #6b7280;
    border-color: rgba(107, 114, 128, 0.2);
}

body.dark .tech-badge {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
    border-color: rgba(59, 130, 246, 0.3);
}

body.dark .tech-badge:hover {
    background: #60a5fa;
    color: #0f172a;
}

/* Project Footer */
.project-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 16px;
    border-top: 1px solid rgba(226, 232, 240, 0.5);
}

body.dark .project-footer {
    border-color: rgba(51, 65, 85, 0.5);
}

.project-stats {
    display: flex;
    gap: 16px;
}

.stat {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
}

body.dark .stat {
    color: #94a3b8;
}

.stat i {
    color: #3b82f6;
    font-size: 11px;
}

body.dark .stat i {
    color: #60a5fa;
}

.learn-more-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: transparent;
    border: 1px solid #3b82f6;
    border-radius: 20px;
    color: #3b82f6;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    min-height: 36px;
    touch-action: manipulation;
}

.learn-more-btn:hover {
    background: #3b82f6;
    color: white;
    transform: translateX(4px);
}

.learn-more-btn i {
    transition: transform 0.3s ease;
}

.learn-more-btn:hover i {
    transform: translateX(2px);
}

body.dark .learn-more-btn {
    border-color: #60a5fa;
    color: #60a5fa;
}

body.dark .learn-more-btn:hover {
    background: #60a5fa;
    color: #0f172a;
}

/* Projects CTA */
.projects-cta {
    position: relative;
    z-index: 2;
}

.projects-cta .cta-content {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 24px;
    padding: 40px;
    text-align: center;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
}

body.dark .projects-cta .cta-content {
    background: rgba(30, 41, 59, 0.9);
    border-color: rgba(51, 65, 85, 0.3);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
}

.projects-cta .cta-text h3 {
    font-size: 28px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 12px;
}

body.dark .projects-cta .cta-text h3 {
    color: #f1f5f9;
}

.projects-cta .cta-text p {
    color: #64748b;
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 24px;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

body.dark .projects-cta .cta-text p {
    color: #94a3b8;
}

.projects-cta .cta-actions {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
}

/* Responsive Design */
@media (max-width: 768px) {
    .projects-section {
        padding: 60px 0;
    }
    
    .container {
        padding: 0 16px;
    }
    
    .projects-grid {
        grid-template-columns: 1fr;
        gap: 24px;
        margin: 0 16px 40px;
    }
    
    .project-filters {
        margin: 0 16px 40px;
        gap: 12px;
    }
    
    .filter-btn {
        padding: 10px 16px;
        font-size: 13px;
    }
    
    .project-card {
        margin: 0;
    }
    
    .project-image {
        height: 180px;
    }
    
    .project-content {
        padding: 20px;
    }
    
    .project-header {
        flex-direction: column;
        gap: 12px;
        align-items: flex-start;
    }
    
    .project-footer {
        flex-direction: column;
        gap: 16px;
        align-items: stretch;
    }
    
    .project-stats {
        justify-content: center;
    }
    
    .learn-more-btn {
        justify-content: center;
    }
    
    .projects-cta .cta-content {
        padding: 30px 20px;
        margin: 0 16px;
    }
    
    .projects-cta .cta-text h3 {
        font-size: 24px;
    }
    
    .projects-cta .cta-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .btn-primary-modern,
    .btn-secondary-modern {
        width: 100%;
        max-width: 280px;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .project-filters {
        flex-direction: column;
        align-items: center;
    }
    
    .filter-btn {
        width: 200px;
        justify-content: center;
    }
    
    .project-actions {
        flex-direction: column;
        gap: 8px;
    }
    
    .action-btn {
        width: 100%;
        justify-content: center;
    }
}

/* Modern Testimonials Section with Sliding Animation */
.testimonials-section {
    position: relative;
    padding: 120px 0;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    color: white;
    overflow: hidden;
}

.testimonials-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 1;
}

.floating-quotes {
    position: relative;
    width: 100%;
    height: 100%;
}

.quote-shape {
    position: absolute;
    width: 100px;
    height: 100px;
    background: rgba(59, 130, 246, 0.05);
    border-radius: 50%;
    animation: floatQuotes 15s ease-in-out infinite;
}

.quote-shape::before {
    content: '"';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 48px;
    color: rgba(59, 130, 246, 0.1);
    font-family: serif;
}

.quote-1 {
    top: 20%;
    right: 10%;
    animation-delay: 0s;
}

.quote-2 {
    bottom: 30%;
    left: 15%;
    animation-delay: 5s;
}

.quote-3 {
    top: 60%;
    right: 25%;
    animation-delay: 10s;
}

@keyframes floatQuotes {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
        opacity: 0.3;
    }
    33% {
        transform: translateY(-30px) rotate(120deg);
        opacity: 0.6;
    }
    66% {
        transform: translateY(15px) rotate(240deg);
        opacity: 0.4;
    }
}

.testimonials-section .container {
    position: relative;
    z-index: 2;
}

.testimonials-section .section-header {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 60px;
}

.testimonials-section .section-title {
    font-size: 48px;
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 24px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.testimonials-section .title-line {
    color: #f1f5f9;
}

.testimonials-section .title-highlight {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.testimonials-section .section-description {
    font-size: 18px;
    color: #94a3b8;
    line-height: 1.7;
    max-width: 600px;
    margin: 0 auto;
}

/* Testimonials Slider */
.testimonials-slider-wrapper {
    margin: 60px 0;
    overflow: hidden;
    position: relative;
}

.testimonials-slider {
    position: relative;
    background: rgba(255, 255, 255, 0.02);
    border-radius: 20px;
    padding: 20px 0;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.05);
}

.testimonials-track {
    display: flex;
    gap: 24px;
    animation: slideTestimonials 45s linear infinite;
    width: max-content;
    padding: 0 24px;
}

.testimonials-track:hover {
    animation-play-state: paused;
}

@keyframes slideTestimonials {
    0% { transform: translateX(0); }
    100% { transform: translateX(-33.333%); }
}

.testimonial-slide {
    flex: 0 0 380px;
    height: auto;
}

.testimonial-card-modern {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 24px;
    padding: 32px;
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.testimonial-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #3b82f6, #8b5cf6, #3b82f6);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.testimonial-card-modern:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
    border-color: rgba(59, 130, 246, 0.3);
}

.testimonial-card-modern:hover::before {
    opacity: 1;
}

.testimonial-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.quote-icon-modern {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

.rating-stars {
    display: flex;
    gap: 4px;
}

.rating-stars i {
    color: #64748b;
    font-size: 16px;
    transition: all 0.3s ease;
}

.rating-stars i.active {
    color: #fbbf24;
    text-shadow: 0 0 8px rgba(251, 191, 36, 0.5);
}

.testimonial-content-modern {
    flex-grow: 1;
    margin-bottom: 24px;
}

.testimonial-text {
    font-size: 16px;
    line-height: 1.7;
    color: #e2e8f0;
    font-style: italic;
    margin: 0;
    position: relative;
}

.testimonial-text::before {
    content: '"';
    position: absolute;
    left: -16px;
    top: -8px;
    font-size: 48px;
    color: rgba(59, 130, 246, 0.3);
    font-family: serif;
    line-height: 1;
}

.testimonial-author-modern {
    display: flex;
    align-items: center;
    gap: 16px;
    padding-top: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.author-avatar {
    position: relative;
}

.author-avatar img {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid rgba(59, 130, 246, 0.3);
}

.avatar-placeholder-modern {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
    font-weight: 700;
    border: 2px solid rgba(255, 255, 255, 0.2);
}

.author-details {
    flex-grow: 1;
}

.author-name {
    font-size: 16px;
    font-weight: 700;
    color: white;
    margin: 0 0 4px 0;
    line-height: 1.2;
}

.author-position {
    font-size: 14px;
    color: #94a3b8;
    margin: 0;
    line-height: 1.3;
}

.company-name {
    color: #60a5fa;
    font-weight: 500;
}

.testimonial-badge {
    display: flex;
    align-items: center;
    gap: 6px;
    background: rgba(16, 185, 129, 0.2);
    color: #10b981;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    border: 1px solid rgba(16, 185, 129, 0.3);
}

.testimonial-badge i {
    font-size: 10px;
}

/* Testimonials Navigation */
.testimonials-nav {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 24px;
    margin-bottom: 60px;
}

.nav-btn {
    width: 48px;
    height: 48px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(10px);
}

.nav-btn:hover {
    background: #3b82f6;
    border-color: #3b82f6;
    transform: scale(1.1);
}

.nav-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.testimonials-dots {
    display: flex;
    gap: 8px;
}

.dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    cursor: pointer;
    transition: all 0.3s ease;
}

.dot.active {
    background: #3b82f6;
    transform: scale(1.2);
}

/* Testimonials CTA */
.testimonials-cta {
    position: relative;
    z-index: 2;
}

.testimonials-cta .cta-glass-card {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 24px;
    padding: 50px 40px;
    text-align: center;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    position: relative;
    overflow: hidden;
}

.testimonials-cta .cta-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
    color: white;
    font-size: 24px;
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
}

.testimonials-cta .cta-content h3 {
    font-size: 32px;
    font-weight: 800;
    color: white;
    margin-bottom: 16px;
    line-height: 1.2;
}

.testimonials-cta .cta-content p {
    color: #94a3b8;
    font-size: 18px;
    line-height: 1.6;
    margin-bottom: 32px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.testimonials-cta .cta-stats {
    display: flex;
    justify-content: center;
    gap: 40px;
    margin-bottom: 32px;
}

.testimonials-cta .cta-stat {
    text-align: center;
}

.testimonials-cta .cta-stat .stat-number {
    font-size: 24px;
    font-weight: 700;
    color: #3b82f6;
    display: block;
    line-height: 1;
    margin-bottom: 4px;
}

.testimonials-cta .cta-stat .stat-label {
    font-size: 12px;
    color: #94a3b8;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.testimonials-cta .cta-buttons {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
}

/* Recent Blog Section */
.recent-blog-section {
    padding: 120px 0;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    position: relative;
    overflow: hidden;
}

body.dark .recent-blog-section {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
}

.recent-blog-section .section-header {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 60px;
}

.blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 60px;
}

.blog-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    opacity: 0;
    transform: translateY(30px);
}

.blog-card.animate {
    opacity: 1;
    transform: translateY(0);
}

.blog-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
}

body.dark .blog-card {
    background: #1e293b;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

.blog-image {
    position: relative;
    height: 140px;
    overflow: hidden;
}

.blog-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.blog-card:hover .blog-image img {
    transform: scale(1.05);
}

.blog-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 48px;
}

.blog-category {
    position: absolute;
    top: 16px;
    left: 16px;
}

.category-badge {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    backdrop-filter: blur(10px);
}

.category-badge.article {
    background: rgba(59, 130, 246, 0.9);
    color: white;
}

.category-badge.event {
    background: rgba(245, 158, 11, 0.9);
    color: white;
}

.category-badge.news {
    background: rgba(239, 68, 68, 0.9);
    color: white;
}

/* Event Format Badge */
.event-format {
    position: absolute;
    top: 16px;
    right: 16px;
}

.format-badge {
    display: flex;
    align-items: center;
    gap: 4px;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: 600;
    backdrop-filter: blur(10px);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.format-badge.in_person {
    background: rgba(16, 185, 129, 0.9);
    color: white;
}

.format-badge.virtual {
    background: rgba(139, 92, 246, 0.9);
    color: white;
}

.format-badge.hybrid {
    background: rgba(59, 130, 246, 0.9);
    color: white;
}

/* Event Time Styling */
.event-time {
    display: flex;
    align-items: center;
    gap: 4px;
    color: #f59e0b;
    font-weight: 600;
}

body.dark .event-time {
    color: #fbbf24;
}

.blog-content {
    padding: 16px;
}

.blog-meta {
    display: flex;
    gap: 16px;
    margin-bottom: 12px;
    font-size: 12px;
    color: #64748b;
}

body.dark .blog-meta {
    color: #94a3b8;
}

.blog-date,
.reading-time {
    display: flex;
    align-items: center;
    gap: 4px;
}

.blog-title {
    margin-bottom: 12px;
}

.blog-title a {
    color: #1a202c;
    text-decoration: none;
    font-size: 18px;
    font-weight: 700;
    line-height: 1.3;
    transition: color 0.3s ease;
}

.blog-title a:hover {
    color: #3b82f6;
}

body.dark .blog-title a {
    color: #f1f5f9;
}

.blog-excerpt {
    color: #64748b;
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 16px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

body.dark .blog-excerpt {
    color: #94a3b8;
}

.blog-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 16px;
    border-top: 1px solid #e2e8f0;
}

body.dark .blog-footer {
    border-color: #334155;
}

.read-more {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #3b82f6;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
}

.read-more:hover {
    gap: 12px;
    color: #1d4ed8;
}

.read-more i {
    transition: transform 0.3s ease;
}

.read-more:hover i {
    transform: translateX(4px);
}

.blog-author {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
}

body.dark .blog-author {
    color: #94a3b8;
}

.blog-cta {
    text-align: center;
}

/* Mobile Responsive */
/* CTA Buttons Group */
.cta-buttons-group {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
}

.blog-cta {
    text-align: center;
    margin-top: 40px;
}

.blog-cta .btn-primary-modern,
.blog-cta .btn-secondary-modern {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 32px;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    min-width: 180px;
    justify-content: center;
}

.blog-cta .btn-primary-modern {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

.blog-cta .btn-primary-modern:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(59, 130, 246, 0.4);
    color: white;
}

.blog-cta .btn-secondary-modern {
    background: transparent;
    color: #3b82f6;
    border: 2px solid #3b82f6;
}

.blog-cta .btn-secondary-modern:hover {
    background: #3b82f6;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

body.dark .blog-cta .btn-secondary-modern {
    color: #60a5fa;
    border-color: #60a5fa;
}

body.dark .blog-cta .btn-secondary-modern:hover {
    background: #60a5fa;
    color: #0f172a;
}

@media (max-width: 768px) {
    .recent-blog-section {
        padding: 60px 0;
    }
    
    .blog-grid {
        grid-template-columns: 1fr;
        gap: 20px;
        margin-bottom: 40px;
        padding: 0 16px;
    }
    
    .blog-card {
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    
    .blog-image {
        height: 160px;
    }
    
    .blog-content {
        padding: 16px;
    }
    
    .blog-meta {
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 8px;
    }
    
    .blog-title {
        margin-bottom: 8px;
    }
    
    .blog-title a {
        font-size: 16px;
        line-height: 1.4;
    }
    
    .blog-excerpt {
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 16px;
    }
    
    .blog-footer {
        flex-direction: column;
        gap: 12px;
        align-items: flex-start;
        padding-top: 12px;
    }
    
    .read-more {
        font-size: 13px;
        padding: 8px 0;
    }
    
    .blog-author {
        font-size: 11px;
    }
    
    .category-badge {
        font-size: 10px;
        padding: 4px 8px;
    }
    
    .format-badge {
        font-size: 9px;
        padding: 3px 6px;
    }
    
    .event-format {
        top: 12px;
        right: 12px;
    }
    
    .blog-category {
        top: 12px;
        left: 12px;
    }
    
    .cta-buttons-group {
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }
    
    .blog-cta .btn-primary-modern,
    .blog-cta .btn-secondary-modern {
        width: 100%;
        max-width: 280px;
        padding: 14px 24px;
        font-size: 15px;
    }
}

@media (max-width: 480px) {
    .recent-blog-section {
        padding: 40px 0;
    }
    
    .section-title {
        font-size: 28px !important;
    }
    
    .section-description {
        font-size: 16px;
        padding: 0 8px;
    }
    
    .blog-grid {
        padding: 0 8px;
        gap: 16px;
    }
    
    .blog-image {
        height: 140px;
    }
    
    .blog-content {
        padding: 12px;
    }
    
    .blog-title a {
        font-size: 15px;
    }
    
    .blog-excerpt {
        font-size: 12px;
    }
    
    .blog-meta {
        font-size: 11px;
    }
    
    .blog-cta {
        padding: 0 16px;
    }
    
    .testimonials-section {
        padding: 80px 0;
    }
    
    .testimonials-section .section-title {
        font-size: 32px;
    }
    
    .testimonials-track {
        animation: slideTestimonialsMobile 35s linear infinite;
        gap: 16px;
        padding: 0 16px;
    }
    
    @keyframes slideTestimonialsMobile {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    
    .testimonial-slide {
        flex: 0 0 320px;
    }
    
    .testimonial-card-modern {
        padding: 24px;
    }
    
    .quote-icon-modern {
        width: 40px;
        height: 40px;
        font-size: 16px;
    }
    
    .testimonial-text {
        font-size: 15px;
    }
    
    .author-avatar img,
    .avatar-placeholder-modern {
        width: 48px;
        height: 48px;
    }
    
    .avatar-placeholder-modern {
        font-size: 16px;
    }
    
    .testimonials-nav {
        gap: 16px;
        margin-bottom: 40px;
    }
    
    .nav-btn {
        width: 40px;
        height: 40px;
    }
    
    .testimonials-cta .cta-glass-card {
        padding: 40px 24px;
        margin: 0 16px;
    }
    
    .testimonials-cta .cta-content h3 {
        font-size: 24px;
    }
    
    .testimonials-cta .cta-stats {
        gap: 24px;
        flex-wrap: wrap;
    }
    
    .testimonials-cta .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .btn-primary-modern,
    .btn-secondary-modern {
        width: 100%;
        max-width: 280px;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .recent-blog-section {
        padding: 60px 0;
    }
    
    .blog-image {
        height: 160px;
    }
    
    .blog-content {
        padding: 16px;
    }
    
    .testimonials-section .section-title {
        font-size: 28px;
    }
    
    .testimonial-slide {
        flex: 0 0 280px;
    }
    
    .testimonial-card-modern {
        padding: 20px;
    }
    
    .testimonials-cta .cta-stats {
        flex-direction: column;
        gap: 16px;
    }
    
    .quote-shape {
        display: none;
    }
}

/* Additional Mobile Optimizations for Blog Section */
@media (max-width: 320px) {
    .blog-grid {
        padding: 0 4px;
    }
    
    .blog-card {
        border-radius: 12px;
    }
    
    .blog-content {
        padding: 10px;
    }
    
    .blog-title a {
        font-size: 14px;
    }
    
    .blog-excerpt {
        font-size: 11px;
    }
    
    .category-badge {
        font-size: 9px;
        padding: 3px 6px;
    }
    
    .format-badge {
        font-size: 8px;
        padding: 2px 4px;
    }
}

/* Team Section */
.team-section {
    padding: 120px 0;
    background: white;
}

body.dark .team-section {
    background: #0f172a;
}

.team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    margin-bottom: 60px;
}

.team-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    opacity: 0;
    transform: translateY(30px);
}

.team-card.animate {
    opacity: 1;
    transform: translateY(0);
}

.team-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
}

body.dark .team-card {
    background: #1e293b;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

.team-image {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.team-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.team-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 48px;
}

.team-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.team-card:hover .team-overlay {
    opacity: 1;
}

.team-social {
    display: flex;
    gap: 12px;
}

.team-social a {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.team-social a:hover {
    background: #3b82f6;
    transform: scale(1.1);
}

.team-content {
    padding: 24px;
    text-align: center;
}

.team-content h3 {
    font-size: 20px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 8px;
}

body.dark .team-content h3 {
    color: #f1f5f9;
}

.team-position {
    color: #3b82f6;
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 12px;
}

.team-bio {
    color: #64748b;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 16px;
}

body.dark .team-bio {
    color: #94a3b8;
}

.team-skills {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    justify-content: center;
}

.skill-tag {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

body.dark .skill-tag {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
    border-color: rgba(59, 130, 246, 0.3);
}

.team-cta {
    text-align: center;
}

/* Blog Section */
.blog-section {
    padding: 120px 0;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

body.dark .blog-section {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
}

.blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 60px;
}

.blog-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    opacity: 0;
    transform: translateY(30px);
}

.blog-card.animate {
    opacity: 1;
    transform: translateY(0);
}

.blog-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
}

body.dark .blog-card {
    background: #1e293b;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

.blog-image {
    height: 200px;
    overflow: hidden;
}

.blog-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.blog-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 48px;
}

.blog-card:hover .blog-image img {
    transform: scale(1.05);
}

.blog-content {
    padding: 24px;
}

.blog-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
    font-size: 12px;
    color: #64748b;
}

body.dark .blog-meta {
    color: #94a3b8;
}

.blog-content h3 {
    margin-bottom: 12px;
}

.blog-content h3 a {
    color: #1a202c;
    text-decoration: none;
    font-size: 18px;
    font-weight: 700;
    transition: color 0.3s ease;
}

.blog-content h3 a:hover {
    color: #3b82f6;
}

body.dark .blog-content h3 a {
    color: #f1f5f9;
}

.blog-content p {
    color: #64748b;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 16px;
}

body.dark .blog-content p {
    color: #94a3b8;
}

.read-more {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.read-more:hover {
    gap: 12px;
}

.blog-cta {
    text-align: center;
}

/* FAQ Section */
.faq-section {
    padding: 120px 0;
    background: white;
}

body.dark .faq-section {
    background: #0f172a;
}

.faq-container {
    max-width: 800px;
    margin: 0 auto;
}

.faq-item {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    margin-bottom: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
}

body.dark .faq-item {
    border-color: #334155;
}

.faq-question {
    padding: 20px 24px;
    background: #f8fafc;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.3s ease;
}

body.dark .faq-question {
    background: #1e293b;
}

.faq-question:hover {
    background: #f1f5f9;
}

body.dark .faq-question:hover {
    background: #334155;
}

.faq-question h3 {
    font-size: 16px;
    font-weight: 600;
    color: #1a202c;
    margin: 0;
}

body.dark .faq-question h3 {
    color: #f1f5f9;
}

.faq-question i {
    color: #3b82f6;
    transition: transform 0.3s ease;
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
}

.faq-answer.active {
    max-height: 200px;
}

.faq-answer p {
    padding: 20px 24px;
    margin: 0;
    color: #64748b;
    line-height: 1.6;
}

body.dark .faq-answer p {
    color: #94a3b8;
}

/* Responsive Design */
@media (max-width: 768px) {
    .portfolio-grid,
    .testimonials-grid,
    .team-grid,
    .blog-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    .portfolio-section,
    .testimonials-section,
    .team-section,
    .blog-section,
    .faq-section {
        padding: 80px 0;
    }
    
    .team-image {
        height: 200px;
    }
    
    .testimonial-card,
    .portfolio-card,
    .team-card,
    .blog-card {
        margin: 0 16px;
    }
}

/* Partners Section */
.partners-section {
    padding: 120px 0;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    position: relative;
    overflow: hidden;
}

body.dark .partners-section {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
}

.partners-carousel-wrapper {
    margin: 60px 0;
    overflow: hidden;
    position: relative;
}

.partners-carousel {
    position: relative;
    background: rgba(255, 255, 255, 0.8);
    border-radius: 20px;
    padding: 20px 0;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

body.dark .partners-carousel {
    background: rgba(30, 41, 59, 0.8);
    border-color: rgba(51, 65, 85, 0.3);
}

.partners-track {
    display: flex;
    gap: 24px;
    animation: slidePartners 40s linear infinite;
    width: max-content;
    padding: 0 24px;
}

.partners-track:hover {
    animation-play-state: paused;
}

@keyframes slidePartners {
    0% { transform: translateX(0); }
    100% { transform: translateX(-33.333%); }
}

.partner-slide {
    flex: 0 0 320px;
}

.partner-card-modern {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    border: 1px solid #e2e8f0;
}

body.dark .partner-card-modern {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.partner-card-modern:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(59, 130, 246, 0.15);
    border-color: #3b82f6;
}

.partner-logo {
    text-align: center;
    margin-bottom: 20px;
}

.partner-logo img {
    max-width: 140px;
    max-height: 70px;
    object-fit: contain;
    filter: grayscale(100%);
    transition: filter 0.3s ease;
}

.partner-card-modern:hover .partner-logo img {
    filter: grayscale(0%);
}

.partner-placeholder {
    width: 140px;
    height: 70px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    color: white;
    font-size: 28px;
    font-weight: 700;
}

.partner-details {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.partner-details h4 {
    font-size: 18px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 8px;
    text-align: center;
}

body.dark .partner-details h4 {
    color: #f1f5f9;
}

.partner-details p {
    color: #64748b;
    font-size: 14px;
    line-height: 1.5;
    text-align: center;
    margin-bottom: 16px;
    flex-grow: 1;
}

body.dark .partner-details p {
    color: #94a3b8;
}

.partner-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 16px;
    border-top: 1px solid #e2e8f0;
}

body.dark .partner-meta {
    border-color: #334155;
}

.partner-links {
    display: flex;
    gap: 8px;
}

.partner-info-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 8px;
    margin-bottom: 16px;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
}

.info-label {
    color: #64748b;
    font-weight: 500;
}

body.dark .info-label {
    color: #94a3b8;
}

.info-value {
    color: #1a202c;
    font-weight: 600;
}

body.dark .info-value {
    color: #f1f5f9;
}

.partnership-type {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.partnership-type.bronze {
    background: rgba(205, 127, 50, 0.1);
    color: #cd7f32;
}

.partnership-type.silver {
    background: rgba(192, 192, 192, 0.1);
    color: #c0c0c0;
}

.partnership-type.gold {
    background: rgba(255, 215, 0, 0.1);
    color: #ffd700;
}

.partnership-type.platinum {
    background: rgba(229, 228, 226, 0.1);
    color: #e5e4e2;
}

.partnership-type.strategic {
    background: rgba(139, 69, 19, 0.1);
    color: #8b4513;
}

body.dark .partnership-type.bronze {
    background: rgba(205, 127, 50, 0.2);
    color: #deb887;
}

body.dark .partnership-type.silver {
    background: rgba(192, 192, 192, 0.2);
    color: #d3d3d3;
}

body.dark .partnership-type.gold {
    background: rgba(255, 215, 0, 0.2);
    color: #ffed4e;
}

body.dark .partnership-type.platinum {
    background: rgba(229, 228, 226, 0.2);
    color: #f5f5f5;
}

body.dark .partnership-type.strategic {
    background: rgba(139, 69, 19, 0.2);
    color: #daa520;
}

.partner-link {
    width: 28px;
    height: 28px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 12px;
}

.partner-link:hover {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
    transform: scale(1.1);
}

body.dark .partner-link {
    background: #334155;
    border-color: #475569;
    color: #94a3b8;
}

body.dark .partner-link:hover {
    background: #60a5fa;
    color: #0f172a;
    border-color: #60a5fa;
}

.partners-stats {
    display: flex;
    justify-content: center;
    gap: 60px;
    margin: 60px 0;
    padding: 40px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 20px;
    backdrop-filter: blur(10px);
}

body.dark .partners-stats {
    background: rgba(30, 41, 59, 0.9);
}

.partners-stats .stat-item {
    text-align: center;
}

.partners-stats .stat-number {
    display: block;
    font-size: 32px;
    font-weight: 800;
    color: #3b82f6;
    line-height: 1;
    margin-bottom: 8px;
}

body.dark .partners-stats .stat-number {
    color: #60a5fa;
}

.partners-stats .stat-label {
    font-size: 14px;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

body.dark .partners-stats .stat-label {
    color: #94a3b8;
}

.partners-cta {
    text-align: center;
}

@media (max-width: 768px) {
    .partners-track {
        animation: slidePartnersMobile 30s linear infinite;
        gap: 16px;
        padding: 0 16px;
    }
    
    @keyframes slidePartnersMobile {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    
    .partner-slide {
        flex: 0 0 280px;
    }
    
    .partner-card-modern {
        padding: 20px;
    }
    
    .partners-stats {
        gap: 30px;
        padding: 30px 20px;
        flex-wrap: wrap;
    }
    
    .partners-stats .stat-number {
        font-size: 24px;
    }
}

@media (max-width: 480px) {
    .partner-slide {
        flex: 0 0 260px;
    }
    
    .partners-stats {
        gap: 20px;
    }
}

/* Contact CTA Section */
.contact-cta-section {
    padding: 100px 0;
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    color: white;
    position: relative;
    overflow: hidden;
}

.contact-cta-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="%23ffffff" stroke-width="0.5" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
    opacity: 0.3;
}

.contact-cta-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
    position: relative;
    z-index: 2;
}

.cta-text h2 {
    font-size: 42px;
    font-weight: 800;
    margin-bottom: 20px;
    line-height: 1.2;
}

.cta-text p {
    font-size: 18px;
    color: #cbd5e1;
    line-height: 1.6;
    margin-bottom: 30px;
}

.contact-features {
    display: flex;
    gap: 30px;
    margin-bottom: 20px;
}

.contact-features .feature {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: #94a3b8;
}

.contact-features .feature i {
    color: #3b82f6;
    font-size: 16px;
}

.cta-actions {
    display: flex;
    flex-direction: column;
    gap: 20px;
    align-items: center;
}

.btn-primary-large,
.btn-secondary-large {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 20px 40px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 18px;
    transition: all 0.3s ease;
    min-width: 280px;
    justify-content: center;
}

.btn-primary-large {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
}

.btn-primary-large:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(59, 130, 246, 0.4);
}

.btn-secondary-large {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border: 2px solid rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
}

.btn-secondary-large:hover {
    background: rgba(255, 255, 255, 0.2);
    border-color: rgba(255, 255, 255, 0.3);
    transform: translateY(-2px);
}

.contact-info-quick {
    display: flex;
    gap: 30px;
    margin-top: 20px;
}

.quick-contact {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: #94a3b8;
}

.quick-contact i {
    color: #3b82f6;
    font-size: 16px;
}

@media (max-width: 768px) {
    .contact-cta-content {
        grid-template-columns: 1fr;
        gap: 40px;
        text-align: center;
    }
    
    .cta-text h2 {
        font-size: 32px;
    }
    
    .contact-features {
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .contact-info-quick {
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .btn-primary-large,
    .btn-secondary-large {
        width: 100%;
        max-width: 320px;
    }
}

/* Newsletter Section */
.newsletter-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    color: white;
}

.newsletter-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
    max-width: 1000px;
    margin: 0 auto;
}

.newsletter-text h2 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 12px;
}

.newsletter-text p {
    font-size: 16px;
    opacity: 0.9;
    margin: 0;
}

.newsletter-form {
    display: flex;
    gap: 12px;
    min-width: 400px;
}

.newsletter-form input {
    flex: 1;
    padding: 16px 20px;
    border: none;
    border-radius: 50px;
    font-size: 16px;
    outline: none;
}

.newsletter-form button {
    padding: 16px 24px;
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 50px;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    backdrop-filter: blur(10px);
}

.newsletter-form button:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .newsletter-content {
        flex-direction: column;
        text-align: center;
        gap: 30px;
    }
    
    .newsletter-form {
        min-width: auto;
        width: 100%;
        max-width: 400px;
    }
    
    .newsletter-text h2 {
        font-size: 28px;
    }
    
    /* Mobile Projects Optimization */
    .projects-section {
        padding: 32px 0 !important;
    }
    
    .project-filters {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        gap: 8px;
        padding-bottom: 4px;
    }
    
    .project-filters::-webkit-scrollbar {
        display: none;
    }
    
    .filter-btn {
        flex-shrink: 0;
        min-width: 100px;
        padding: 10px 16px;
        font-size: 13px;
        border-radius: 25px;
    }
    
    .projects-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .project-card {
        border-radius: 20px;
    }
    
    .project-image {
        height: 180px;
    }
    
    .project-content {
        padding: 20px;
    }
    
    .project-title {
        font-size: 18px;
        line-height: 1.3;
    }
    
    .project-description {
        font-size: 14px;
        line-height: 1.5;
    }
    
    .tech-badge {
        font-size: 11px;
        padding: 4px 10px;
    }
    
    .learn-more-btn {
        min-height: 44px;
        padding: 12px 20px;
        border-radius: 22px;
    }
    
    .action-btn {
        min-height: 44px;
        padding: 12px 16px;
        border-radius: 22px;
    }
}

@media (max-width: 480px) {
    .projects-section {
        padding: 24px 0 !important;
    }
    
    .container {
        padding: 0 8px !important;
    }
    
    .section-title {
        font-size: 24px !important;
    }
    
    .filter-btn {
        min-width: 90px;
        padding: 8px 12px;
        font-size: 12px;
        min-height: 40px;
    }
    
    .project-image {
        height: 160px;
    }
    
    .project-content {
        padding: 16px;
    }
    
    .project-title {
        font-size: 16px !important;
    }
    
    .project-description {
        font-size: 13px !important;
    }
}

</style>

<script>
// Premium Cookie Consent
function showCookieConsent() {
    if (!localStorage.getItem('cookieConsent')) {
        setTimeout(() => {
            const consent = document.getElementById('cookieConsent');
            if (consent) {
                consent.classList.add('show');
            }
        }, 1000);
    }
}

// Force show for testing (remove this line in production)
// localStorage.removeItem('cookieConsent');

function acceptCookies() {
    localStorage.setItem('cookieConsent', 'accepted');
    hideCookieConsent();
}

function declineCookies() {
    localStorage.setItem('cookieConsent', 'declined');
    hideCookieConsent();
}

function hideCookieConsent() {
    const consent = document.getElementById('cookieConsent');
    consent.style.transform = 'translateY(20px) scale(0.95)';
    consent.style.opacity = '0';
    setTimeout(() => {
        consent.classList.remove('show');
    }, 400);
}



// Initialize page effects
window.addEventListener('load', function() {
    initAboutEffects();
    initServicesCarousel();
    initPartnersCarousel();
    initProjectsEffects();
    initTestimonialsEffects();
    initBlogEffects();
    showCookieConsent();
});

// Enhanced scroll animations with modern effects
function initScrollAnimations() {
    // Main scroll observer for fade-in animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = entry.target.dataset.delay || 0;
                setTimeout(() => {
                    entry.target.classList.add('animate');
                    
                    // Trigger counter animation for stats
                    if (entry.target.classList.contains('stat-card')) {
                        animateCounter(entry.target);
                    }
                    
                    // Animate all stat cards in dynamic stats
                    if (entry.target.classList.contains('dynamic-stats')) {
                        const statCards = entry.target.querySelectorAll('.stat-card');
                        statCards.forEach((card, index) => {
                            setTimeout(() => animateCounter(card), index * 200);
                        });
                    }
                    
                    // Trigger progress bar animation
                    if (entry.target.querySelector('.progress')) {
                        animateProgressBar(entry.target.querySelector('.progress'));
                    }
                }, delay);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    // Observe all animated elements
    document.querySelectorAll('.animate-on-scroll, .modern-service-card').forEach(item => {
        observer.observe(item);
    });
    
    // Parallax effect for floating shapes
    initParallaxEffect();
    
    // Smooth reveal for services showcase
    initServicesReveal();
}

// Enhanced counter animation for dynamic statistics
function animateCounter(statCard) {
    const numberElement = statCard.querySelector('.stat-number');
    if (!numberElement || numberElement.dataset.animated) return;
    
    const targetValue = parseInt(numberElement.dataset.count) || 0;
    const isPercentage = targetValue > 90 && targetValue <= 100;
    const suffix = isPercentage ? '%' : '+';
    
    let currentValue = 0;
    const increment = targetValue / 60;
    const duration = 2500;
    const stepTime = duration / 60;
    
    numberElement.dataset.animated = 'true';
    
    const timer = setInterval(() => {
        currentValue += increment;
        if (currentValue >= targetValue) {
            currentValue = targetValue;
            clearInterval(timer);
        }
        
        const displayValue = Math.floor(currentValue);
        numberElement.textContent = displayValue + (displayValue === targetValue ? suffix : '');
    }, stepTime);
    
    // Add pulse effect to icon
    const icon = statCard.querySelector('.stat-icon');
    if (icon) {
        icon.style.animation = 'pulse 2s ease-in-out';
    }
}

// Progress bar animation
function animateProgressBar(progressElement) {
    const targetWidth = progressElement.dataset.progress + '%';
    progressElement.style.width = '0%';
    
    setTimeout(() => {
        progressElement.style.width = targetWidth;
    }, 500);
}

// Parallax effect for floating shapes
function initParallaxEffect() {
    const shapes = document.querySelectorAll('.shape');
    
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const aboutSection = document.querySelector('.about-section');
        
        if (!aboutSection) return;
        
        const sectionTop = aboutSection.offsetTop;
        const sectionHeight = aboutSection.offsetHeight;
        const windowHeight = window.innerHeight;
        
        // Check if about section is in viewport
        if (scrolled + windowHeight > sectionTop && scrolled < sectionTop + sectionHeight) {
            const progress = (scrolled - sectionTop + windowHeight) / (sectionHeight + windowHeight);
            
            shapes.forEach((shape, index) => {
                const speed = 0.5 + (index * 0.2); // Different speeds for each shape
                const yPos = progress * 100 * speed;
                const rotation = progress * 360 * (index % 2 === 0 ? 1 : -1);
                
                shape.style.transform = `translateY(${yPos}px) rotate(${rotation}deg)`;
            });
        }
    });
}

// Services showcase reveal animation
function initServicesReveal() {
    const showcaseObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const highlights = entry.target.querySelectorAll('.service-highlight');
                
                highlights.forEach((highlight, index) => {
                    setTimeout(() => {
                        highlight.classList.add('animate');
                        
                        // Add hover effect enhancement
                        highlight.addEventListener('mouseenter', () => {
                            highlight.style.transform = 'translateY(-8px) scale(1.02)';
                        });
                        
                        highlight.addEventListener('mouseleave', () => {
                            highlight.style.transform = 'translateY(0) scale(1)';
                        });
                    }, index * 200);
                });
                
                showcaseObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.3
    });
    
    const servicesShowcase = document.querySelector('.services-showcase');
    if (servicesShowcase) {
        showcaseObserver.observe(servicesShowcase);
    }
}

// Glass card hover effects
function initGlassCardEffects() {
    const glassCards = document.querySelectorAll('.glass-card');
    
    glassCards.forEach(card => {
        card.addEventListener('mouseenter', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            card.style.setProperty('--mouse-x', x + 'px');
            card.style.setProperty('--mouse-y', y + 'px');
            
            // Add subtle glow effect
            card.style.boxShadow = `
                0 20px 40px rgba(0, 0, 0, 0.15),
                ${x/5}px ${y/5}px 20px rgba(59, 130, 246, 0.1)
            `;
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.boxShadow = '';
        });
        
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = (y - centerY) / 10;
            const rotateY = (centerX - x) / 10;
            
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(0)`;
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });
}

// Smooth scroll to about section
function scrollToAbout() {
    const aboutSection = document.getElementById('about');
    if (aboutSection) {
        aboutSection.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}

// FAQ Toggle Function
function toggleFaq(index) {
    const answer = document.getElementById(`faq-${index}`);
    const question = answer.previousElementSibling;
    const icon = question.querySelector('i');
    
    if (answer.classList.contains('active')) {
        answer.classList.remove('active');
        icon.style.transform = 'rotate(0deg)';
    } else {
        // Close all other FAQs
        document.querySelectorAll('.faq-answer').forEach(item => {
            item.classList.remove('active');
        });
        document.querySelectorAll('.faq-question i').forEach(item => {
            item.style.transform = 'rotate(0deg)';
        });
        
        // Open clicked FAQ
        answer.classList.add('active');
        icon.style.transform = 'rotate(180deg)';
    }
}

// Newsletter form handler
document.getElementById('newsletterForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = this;
    const email = form.querySelector('input[type="email"]').value;
    const button = form.querySelector('button');
    const originalText = button.innerHTML;
    
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subscribing...';
    button.disabled = true;
    
    try {
        const response = await fetch('newsletter-subscribe.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `email=${encodeURIComponent(email)}`
        });
        
        const result = await response.json();
        
        if (result.success) {
            form.reset();
            button.innerHTML = '<i class="fas fa-check"></i> Subscribed!';
            setTimeout(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            }, 3000);
        } else {
            throw new Error(result.message);
        }
    } catch (error) {
        button.innerHTML = '<i class="fas fa-times"></i> Error';
        setTimeout(() => {
            button.innerHTML = originalText;
            button.disabled = false;
        }, 3000);
    }
});

// Services Carousel with Touch Support
function initServicesCarousel() {
    const slider = document.getElementById('servicesSlider');
    if (!slider) return;
    
    const track = slider.querySelector('.slider-track');
    if (!track) return;
    
    let isDown = false;
    let startX;
    let scrollLeft;
    
    slider.style.cursor = 'grab';
    
    // Touch/Mouse events
    slider.addEventListener('mousedown', dragStart);
    slider.addEventListener('touchstart', dragStart, { passive: true });
    slider.addEventListener('mouseup', dragEnd);
    slider.addEventListener('touchend', dragEnd);
    slider.addEventListener('mousemove', drag);
    slider.addEventListener('touchmove', drag, { passive: false });
    slider.addEventListener('mouseleave', dragEnd);
    
    function dragStart(e) {
        isDown = true;
        slider.style.cursor = 'grabbing';
        track.style.animationPlayState = 'paused';
        
        const clientX = e.type === 'mousedown' ? e.clientX : e.touches[0].clientX;
        startX = clientX;
        scrollLeft = slider.scrollLeft;
    }
    
    function dragEnd() {
        isDown = false;
        slider.style.cursor = 'grab';
        setTimeout(() => {
            track.style.animationPlayState = 'running';
        }, 1000);
    }
    
    function drag(e) {
        if (!isDown) return;
        e.preventDefault();
        
        const clientX = e.type === 'mousemove' ? e.clientX : e.touches[0].clientX;
        const walk = (clientX - startX) * 2;
        slider.scrollLeft = scrollLeft - walk;
    }
    
    // Wheel scrolling
    slider.addEventListener('wheel', (e) => {
        e.preventDefault();
        slider.scrollLeft += e.deltaY;
        track.style.animationPlayState = 'paused';
        clearTimeout(slider.wheelTimeout);
        slider.wheelTimeout = setTimeout(() => {
            track.style.animationPlayState = 'running';
        }, 1000);
    });
}

// Partners Carousel
function initPartnersCarousel() {
    const carousel = document.querySelector('.partners-carousel');
    if (!carousel) return;
    
    const track = carousel.querySelector('.partners-track');
    if (!track) return;
    
    let isDown = false;
    let startX;
    let scrollLeft;
    
    carousel.style.cursor = 'grab';
    
    carousel.addEventListener('mousedown', dragStart);
    carousel.addEventListener('touchstart', dragStart, { passive: true });
    carousel.addEventListener('mouseup', dragEnd);
    carousel.addEventListener('touchend', dragEnd);
    carousel.addEventListener('mousemove', drag);
    carousel.addEventListener('touchmove', drag, { passive: false });
    carousel.addEventListener('mouseleave', dragEnd);
    
    function dragStart(e) {
        isDown = true;
        carousel.style.cursor = 'grabbing';
        track.style.animationPlayState = 'paused';
        
        const clientX = e.type === 'mousedown' ? e.clientX : e.touches[0].clientX;
        startX = clientX;
        scrollLeft = carousel.scrollLeft;
    }
    
    function dragEnd() {
        isDown = false;
        carousel.style.cursor = 'grab';
        setTimeout(() => {
            track.style.animationPlayState = 'running';
        }, 1000);
    }
    
    function drag(e) {
        if (!isDown) return;
        e.preventDefault();
        
        const clientX = e.type === 'mousemove' ? e.clientX : e.touches[0].clientX;
        const walk = (clientX - startX) * 2;
        carousel.scrollLeft = scrollLeft - walk;
    }
    
    carousel.addEventListener('wheel', (e) => {
        e.preventDefault();
        carousel.scrollLeft += e.deltaY;
        track.style.animationPlayState = 'paused';
        clearTimeout(carousel.wheelTimeout);
        carousel.wheelTimeout = setTimeout(() => {
            track.style.animationPlayState = 'running';
        }, 1000);
    });
}

// Project Filtering System
function initProjectFilters() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.filter;
            
            // Update active button
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            // Filter projects with animation
            projectCards.forEach((card, index) => {
                const category = card.dataset.category;
                const shouldShow = filter === 'all' || category === filter;
                
                if (shouldShow) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0) scale(1)';
                    }, index * 100);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px) scale(0.95)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
}

// Project Details Modal (placeholder function)
function showProjectDetails(projectId) {
    // This would typically open a modal with project details
    console.log('Showing details for project:', projectId);
    
    // For now, show a simple alert
    alert(`Project details for ID: ${projectId}\n\nThis would open a detailed modal with:\n- Full project description\n- Technology stack\n- Screenshots/gallery\n- Client testimonial\n- Development timeline`);
}

// Enhanced project card interactions
function initProjectInteractions() {
    const projectCards = document.querySelectorAll('.project-card');
    
    projectCards.forEach(card => {
        // Add tilt effect on mouse move
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = (y - centerY) / 20;
            const rotateY = (centerX - x) / 20;
            
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(0)`;
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
        
        // Add click animation
        card.addEventListener('click', (e) => {
            if (!e.target.closest('.action-btn') && !e.target.closest('.learn-more-btn')) {
                card.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    card.style.transform = '';
                }, 150);
            }
        });
    });
}

// Animate project statistics on scroll
function initProjectStats() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const stars = entry.target.querySelectorAll('.stars i');
                stars.forEach((star, index) => {
                    setTimeout(() => {
                        star.style.animation = 'starGlow 0.5s ease forwards';
                    }, index * 100);
                });
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    document.querySelectorAll('.project-rating').forEach(rating => {
        observer.observe(rating);
    });
}

// Initialize all about section effects
function initAboutEffects() {
    initScrollAnimations();
    initGlassCardEffects();
    
    // Add scroll-triggered animations for better performance
    const aboutSection = document.querySelector('.about-section');
    if (aboutSection) {
        const aboutObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Start floating animation for shapes
                    document.querySelectorAll('.shape').forEach(shape => {
                        shape.style.animationPlayState = 'running';
                    });
                } else {
                    // Pause animations when not visible for performance
                    document.querySelectorAll('.shape').forEach(shape => {
                        shape.style.animationPlayState = 'paused';
                    });
                }
            });
        }, {
            threshold: 0.1
        });
        
        aboutObserver.observe(aboutSection);
    }
}

// Initialize projects section effects
function initProjectsEffects() {
    initProjectFilters();
    initProjectInteractions();
    initProjectStats();
    
    // Add floating shapes animation control
    const projectsSection = document.querySelector('.projects-section');
    if (projectsSection) {
        const projectsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    document.querySelectorAll('.projects-section .shape').forEach(shape => {
                        shape.style.animationPlayState = 'running';
                    });
                } else {
                    document.querySelectorAll('.projects-section .shape').forEach(shape => {
                        shape.style.animationPlayState = 'paused';
                    });
                }
            });
        }, { threshold: 0.1 });
        
        projectsObserver.observe(projectsSection);
    }
}

// Initialize testimonials section effects
function initTestimonialsEffects() {
    initTestimonialsSlider();
    
    // Add floating quotes animation control
    const testimonialsSection = document.querySelector('.testimonials-section');
    if (testimonialsSection) {
        const testimonialsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    document.querySelectorAll('.quote-shape').forEach(shape => {
                        shape.style.animationPlayState = 'running';
                    });
                } else {
                    document.querySelectorAll('.quote-shape').forEach(shape => {
                        shape.style.animationPlayState = 'paused';
                    });
                }
            });
        }, { threshold: 0.1 });
        
        testimonialsObserver.observe(testimonialsSection);
    }
}

// Testimonials Slider with Touch Support
function initTestimonialsSlider() {
    const slider = document.getElementById('testimonialsSlider');
    if (!slider) return;
    
    const track = slider.querySelector('.testimonials-track');
    if (!track) return;
    
    let isDown = false;
    let startX;
    let scrollLeft;
    
    slider.style.cursor = 'grab';
    
    // Touch/Mouse events
    slider.addEventListener('mousedown', dragStart);
    slider.addEventListener('touchstart', dragStart, { passive: true });
    slider.addEventListener('mouseup', dragEnd);
    slider.addEventListener('touchend', dragEnd);
    slider.addEventListener('mousemove', drag);
    slider.addEventListener('touchmove', drag, { passive: false });
    slider.addEventListener('mouseleave', dragEnd);
    
    function dragStart(e) {
        isDown = true;
        slider.style.cursor = 'grabbing';
        track.style.animationPlayState = 'paused';
        
        const clientX = e.type === 'mousedown' ? e.clientX : e.touches[0].clientX;
        startX = clientX;
        scrollLeft = slider.scrollLeft;
    }
    
    function dragEnd() {
        isDown = false;
        slider.style.cursor = 'grab';
        setTimeout(() => {
            track.style.animationPlayState = 'running';
        }, 1000);
    }
    
    function drag(e) {
        if (!isDown) return;
        e.preventDefault();
        
        const clientX = e.type === 'mousemove' ? e.clientX : e.touches[0].clientX;
        const walk = (clientX - startX) * 2;
        slider.scrollLeft = scrollLeft - walk;
    }
    
    // Wheel scrolling
    slider.addEventListener('wheel', (e) => {
        e.preventDefault();
        slider.scrollLeft += e.deltaY;
        track.style.animationPlayState = 'paused';
        clearTimeout(slider.wheelTimeout);
        slider.wheelTimeout = setTimeout(() => {
            track.style.animationPlayState = 'running';
        }, 1000);
    });
    
    // Initialize dots
    initTestimonialsDots();
}

// Testimonials navigation functions
function slideTestimonials(direction) {
    const slider = document.getElementById('testimonialsSlider');
    if (!slider) return;
    
    const slideWidth = 404; // 380px + 24px gap
    const currentScroll = slider.scrollLeft;
    
    if (direction === 'next') {
        slider.scrollTo({
            left: currentScroll + slideWidth,
            behavior: 'smooth'
        });
    } else {
        slider.scrollTo({
            left: currentScroll - slideWidth,
            behavior: 'smooth'
        });
    }
}

function initTestimonialsDots() {
    const dotsContainer = document.getElementById('testimonialsDots');
    const slides = document.querySelectorAll('.testimonial-slide');
    
    if (!dotsContainer || !slides.length) return;
    
    // Create dots (only for unique testimonials, not the duplicated ones)
    const uniqueSlides = Math.floor(slides.length / 3); // Since we triple the slides
    
    for (let i = 0; i < uniqueSlides; i++) {
        const dot = document.createElement('div');
        dot.className = 'dot';
        if (i === 0) dot.classList.add('active');
        
        dot.addEventListener('click', () => {
            const slider = document.getElementById('testimonialsSlider');
            const slideWidth = 404;
            slider.scrollTo({
                left: i * slideWidth,
                behavior: 'smooth'
            });
            
            // Update active dot
            document.querySelectorAll('.dot').forEach(d => d.classList.remove('active'));
            dot.classList.add('active');
        });
        
        dotsContainer.appendChild(dot);
    }
}

// Blog/News Section Functions
function initBlogFilters() {
    const categoryBtns = document.querySelectorAll('.category-btn');
    const contentCards = document.querySelectorAll('.content-card');
    
    categoryBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const category = btn.dataset.category;
            
            // Update active button
            categoryBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            // Filter content
            contentCards.forEach((card, index) => {
                const cardCategory = card.dataset.category;
                const shouldShow = category === 'all' || cardCategory === category;
                
                if (shouldShow) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, index * 100);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
}

function toggleLike(postId) {
    const likeBtn = event.target.closest('.like-btn');
    const icon = likeBtn.querySelector('i');
    const count = likeBtn.querySelector('span');
    
    if (icon.classList.contains('far')) {
        icon.classList.remove('far');
        icon.classList.add('fas');
        count.textContent = parseInt(count.textContent) + 1;
        likeBtn.style.color = '#ef4444';
    } else {
        icon.classList.remove('fas');
        icon.classList.add('far');
        count.textContent = parseInt(count.textContent) - 1;
        likeBtn.style.color = '';
    }
}

function shareContent(title, slug) {
    if (navigator.share) {
        navigator.share({
            title: title,
            url: window.location.origin + '/blog-post.php?slug=' + slug
        });
    } else {
        // Fallback for browsers without Web Share API
        const url = window.location.origin + '/blog-post.php?slug=' + slug;
        navigator.clipboard.writeText(url).then(() => {
            alert('Link copied to clipboard!');
        });
    }
}

function initBlogEffects() {
    initBlogFilters();
}
</script>

<?php require_once 'includes/footer.php'; ?>