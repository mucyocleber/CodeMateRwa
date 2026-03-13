<?php
session_start();
$page_title = 'Events - CodeMateRwa';
require_once 'config/database.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 6;
$offset = ($page - 1) * $per_page;

// Search and filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

try {
    // Build query with filters
    $where_conditions = ["status IN ('published', 'registration_open', 'registration_closed', 'ongoing', 'completed')"];
    $params = [];
    
    if ($search) {
        $where_conditions[] = "(title LIKE ? OR description LIKE ? OR tags LIKE ?)";
        $search_term = "%{$search}%";
        $params = array_merge($params, [$search_term, $search_term, $search_term]);
    }
    
    if ($category) {
        $where_conditions[] = "category = ?";
        $params[] = $category;
    }
    
    $where_clause = implode(' AND ', $where_conditions);
    
    // Get total count for pagination
    $count_sql = "SELECT COUNT(*) FROM events WHERE {$where_clause}";
    $count_stmt = $pdo->prepare($count_sql);
    $count_stmt->execute($params);
    $total_events = $count_stmt->fetchColumn();
    $total_pages = ceil($total_events / $per_page);
    
    // Get events
    $sql = "SELECT id, title, slug, description, short_description, featured_image, event_date, event_type, category, 
                   format, city, venue_name, max_participants, current_participants, is_free, price, currency, status, views
            FROM events 
            WHERE {$where_clause} 
            ORDER BY event_date ASC, created_at DESC 
            LIMIT {$per_page} OFFSET {$offset}";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $events = $stmt->fetchAll();
    
    // Get categories for filter
    $cat_stmt = $pdo->query("SELECT DISTINCT category FROM events WHERE status IN ('published', 'registration_open', 'registration_closed', 'ongoing', 'completed') AND category IS NOT NULL ORDER BY category");
    $categories = $cat_stmt->fetchAll(PDO::FETCH_COLUMN);
    
} catch (Exception $e) {
    $events = [];
    $categories = [];
    $total_events = 0;
    $total_pages = 0;
}

require_once 'includes/header.php';
?>

<main class="blog-main">
    <!-- Hero Section -->
    <section class="blog-hero">
        <div class="hero-bg">
            <div class="bg-slide active" data-bg="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1200&q=80"></div>
            <div class="bg-slide" data-bg="https://images.unsplash.com/photo-1511578314322-379afb476865?w=1200&q=80"></div>
            <div class="bg-slide" data-bg="https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=1200&q=80"></div>
        </div>
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1>Tech Events & Workshops</h1>
                <p>Join our community events, workshops, and meetups. Connect with fellow developers and expand your skills.</p>
                
                <!-- Search & Filter -->
                <div class="blog-filters">
                    <form method="GET" class="search-form">
                        <div class="search-group">
                            <input type="text" name="search" placeholder="Search events..." value="<?= htmlspecialchars($search) ?>">
                            <button type="submit"><i class="fas fa-search"></i></button>
                        </div>
                        
                        <select name="category" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>>
                                    <?= ucfirst(htmlspecialchars($cat)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        
                        <?php if ($search || $category): ?>
                            <a href="events.php" class="clear-filters">Clear</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Grid -->
    <section class="articles-section">
        <div class="container">
            <?php if (!empty($events)): ?>
                <div class="articles-grid">
                    <?php foreach ($events as $event): ?>
                        <article class="article-card">
                            <div class="article-image">
                                <?php if (!empty($event['featured_image'])): ?>
                                    <img src="uploads/events/<?= htmlspecialchars($event['featured_image']) ?>" alt="<?= htmlspecialchars($event['title']) ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="article-placeholder">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="article-category">
                                    <span class="category-badge <?= strtolower($event['category']) ?>">
                                        <?= ucfirst(htmlspecialchars($event['category'])) ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="article-content">
                                <div class="article-meta">
                                    <span class="publish-date">
                                        <i class="fas fa-calendar"></i>
                                        <?= date('M d, Y', strtotime($event['event_date'])) ?>
                                    </span>
                                    <span class="time-ago">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <?= $event['format'] === 'virtual' ? 'Online' : ($event['city'] ?: 'Kigali') ?>
                                    </span>
                                </div>
                                
                                <h3 class="article-title">
                                    <a href="event.php?slug=<?= urlencode($event['slug']) ?>">
                                        <?= htmlspecialchars($event['title']) ?>
                                    </a>
                                </h3>
                                
                                <p class="article-excerpt">
                                    <?= htmlspecialchars(substr($event['short_description'] ?: $event['description'], 0, 100)) ?>...
                                </p>
                                
                                <div class="article-tags">
                                    <span class="tag"><?= ucfirst($event['event_type']) ?></span>
                                    <span class="tag"><?= $event['is_free'] ? 'Free' : number_format($event['price']) . ' ' . $event['currency'] ?></span>
                                </div>
                                
                                <div class="article-footer">
                                    <a href="event.php?slug=<?= urlencode($event['slug']) ?>" class="read-more">
                                        Learn More <i class="fas fa-arrow-right"></i>
                                    </a>
                                    <div class="article-stats">
                                        <span class="stat">
                                            <i class="fas fa-users"></i>
                                            <?= $event['current_participants'] ?>/<?= $event['max_participants'] ?>
                                        </span>
                                        <span class="stat">
                                            <i class="fas fa-eye"></i>
                                            <?= $event['views'] ?: 0 ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination-wrapper">
                        <div class="pagination-info">
                            <span>Showing <?= ($page - 1) * $per_page + 1 ?>-<?= min($page * $per_page, $total_events) ?> of <?= $total_events ?> events</span>
                        </div>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?= $page - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $category ? '&category=' . urlencode($category) : '' ?>" class="page-btn prev">
                                    <i class="fas fa-chevron-left"></i>
                                    <span>Previous</span>
                                </a>
                            <?php endif; ?>
                            
                            <div class="page-numbers">
                                <?php 
                                $start = max(1, $page - 2);
                                $end = min($total_pages, $page + 2);
                                
                                if ($start > 1): ?>
                                    <a href="?page=1<?= $search ? '&search=' . urlencode($search) : '' ?><?= $category ? '&category=' . urlencode($category) : '' ?>" class="page-number">1</a>
                                    <?php if ($start > 2): ?>
                                        <span class="page-dots">...</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                                
                                <?php for ($i = $start; $i <= $end; $i++): ?>
                                    <a href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $category ? '&category=' . urlencode($category) : '' ?>" 
                                       class="page-number <?= $i === $page ? 'active' : '' ?>">
                                        <?= $i ?>
                                    </a>
                                <?php endfor; ?>
                                
                                <?php if ($end < $total_pages): ?>
                                    <?php if ($end < $total_pages - 1): ?>
                                        <span class="page-dots">...</span>
                                    <?php endif; ?>
                                    <a href="?page=<?= $total_pages ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $category ? '&category=' . urlencode($category) : '' ?>" class="page-number"><?= $total_pages ?></a>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?= $page + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $category ? '&category=' . urlencode($category) : '' ?>" class="page-btn next">
                                    <span>Next</span>
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
            <?php else: ?>
                <div class="no-articles">
                    <i class="fas fa-calendar-times"></i>
                    <h3>No Events Found</h3>
                    <p>No events match your search criteria. Try adjusting your filters or check back later.</p>
                    <a href="events.php" class="btn-primary">View All Events</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Newsletter CTA -->
    <section class="newsletter-cta">
        <div class="container">
            <div class="cta-content">
                <div class="cta-text">
                    <h2>Stay Updated</h2>
                    <p>Subscribe to get notified about upcoming events and workshops in your area.</p>
                </div>
                <div class="cta-form">
                    <form class="newsletter-form" id="newsletterForm">
                        <input type="email" placeholder="Enter your email" required>
                        <button type="submit">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
/* Blog Main Styles */
.blog-main {
    min-height: 100vh;
}

/* Hero Section */
.blog-hero {
    position: relative;
    height: 70vh;
    min-height: 500px;
    display: flex;
    align-items: center;
    color: white;
    text-align: center;
    overflow: hidden;
}

.hero-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
}

.bg-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    opacity: 0;
    transition: opacity 2s ease-in-out;
}

.bg-slide.active {
    opacity: 1;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.8) 0%, rgba(139, 92, 246, 0.6) 100%);
    z-index: 2;
}

body.dark .hero-overlay {
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(30, 41, 59, 0.8) 100%);
}

.hero-content {
    position: relative;
    z-index: 3;
    max-width: 800px;
    margin: 0 auto;
}

body.dark .hero-content {
    color: #f1f5f9;
}

.hero-content h1 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 16px;
    background: linear-gradient(135deg, #ffffff 0%, #60a5fa 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-content p {
    font-size: 18px;
    color: #cbd5e1;
    margin-bottom: 40px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

/* Blog Filters */
.blog-filters {
    max-width: 600px;
    margin: 0 auto;
}

.search-form {
    display: flex;
    gap: 16px;
    align-items: center;
    flex-wrap: wrap;
    justify-content: center;
}

.search-group {
    position: relative;
    flex: 1;
    min-width: 250px;
}

.search-group input {
    width: 100%;
    padding: 12px 50px 12px 16px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 50px;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    font-size: 16px;
}

.search-group input::placeholder {
    color: rgba(255, 255, 255, 0.8);
}

body.dark .search-group input {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.2);
}

.search-group button {
    position: absolute;
    right: 4px;
    top: 50%;
    transform: translateY(-50%);
    width: 40px;
    height: 40px;
    border: none;
    background: #3b82f6;
    color: white;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-group button:hover {
    background: #2563eb;
    transform: translateY(-50%) scale(1.05);
}

.search-form select {
    padding: 12px 16px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 25px;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    font-size: 14px;
    min-width: 150px;
}

body.dark .search-form select {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.2);
}

.clear-filters {
    color: #60a5fa;
    text-decoration: none;
    font-weight: 600;
    padding: 12px 20px;
    border: 1px solid #60a5fa;
    border-radius: 25px;
    transition: all 0.3s ease;
}

.clear-filters:hover {
    background: #60a5fa;
    color: #0f172a;
}

/* Articles Section */
.articles-section {
    padding: 80px 0;
    background: #f8fafc;
}

body.dark .articles-section {
    background: #0f172a;
}

.articles-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 24px;
    margin-bottom: 40px;
    width: 100%;
    box-sizing: border-box;
}

.article-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    position: relative;
    border: 1px solid #e2e8f0;
    height: fit-content;
}

.article-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    border-color: #3b82f6;
}

body.dark .article-card {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.3);
}

body.dark .article-card:hover {
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
    border-color: #60a5fa;
}

.article-image {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.article-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.article-card:hover .article-image img {
    transform: scale(1.05);
}

.article-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 48px;
}

.article-category {
    position: absolute;
    top: 16px;
    left: 16px;
}

.category-badge {
    background: rgba(59, 130, 246, 0.9);
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    backdrop-filter: blur(10px);
}

.category-badge.technology { background: rgba(59, 130, 246, 0.9); }
.category-badge.business { background: rgba(16, 185, 129, 0.9); }
.category-badge.design { background: rgba(245, 158, 11, 0.9); }
.category-badge.marketing { background: rgba(139, 92, 246, 0.9); }
.category-badge.career { background: rgba(239, 68, 68, 0.9); }
.category-badge.education { background: rgba(236, 72, 153, 0.9); }

.article-content {
    padding: 24px;
}

.article-meta {
    display: flex;
    gap: 16px;
    margin-bottom: 12px;
    font-size: 12px;
    color: #64748b;
    flex-wrap: wrap;
}

body.dark .article-meta {
    color: #94a3b8;
}

.publish-date, .time-ago {
    display: flex;
    align-items: center;
    gap: 4px;
}

.article-title {
    margin-bottom: 12px;
}

.article-title a {
    color: #1a202c;
    text-decoration: none;
    font-size: 20px;
    font-weight: 700;
    line-height: 1.3;
    transition: color 0.3s ease;
}

.article-title a:hover {
    color: #3b82f6;
}

body.dark .article-title a {
    color: #f1f5f9;
}

.article-excerpt {
    color: #64748b;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 16px;
}

body.dark .article-excerpt {
    color: #94a3b8;
}

.article-tags {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.tag {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 4px 12px;
    border-radius: 16px;
    font-size: 12px;
    font-weight: 500;
}

body.dark .tag {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
}

.article-footer {
    padding-top: 16px;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

body.dark .article-footer {
    border-color: #334155;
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
    color: #1d4ed8;
}

.read-more i {
    transition: transform 0.3s ease;
}

.read-more:hover i {
    transform: translateX(4px);
}

.article-stats {
    display: flex;
    gap: 12px;
    font-size: 12px;
    color: #64748b;
}

body.dark .article-stats {
    color: #94a3b8;
}

.stat {
    display: flex;
    align-items: center;
    gap: 4px;
}

/* Pagination */
.pagination-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 40px;
    padding: 20px 0;
    border-top: 1px solid #e2e8f0;
}

body.dark .pagination-wrapper {
    border-color: #334155;
}

.pagination-info {
    color: #64748b;
    font-size: 14px;
}

body.dark .pagination-info {
    color: #94a3b8;
}

.pagination {
    display: flex;
    align-items: center;
    gap: 8px;
}

.page-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    text-decoration: none;
    color: #64748b;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
}

.page-btn:hover {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

body.dark .page-btn {
    background: #1e293b;
    border-color: #334155;
    color: #94a3b8;
}

body.dark .page-btn:hover {
    background: #60a5fa;
    color: #0f172a;
    border-color: #60a5fa;
}

.page-numbers {
    display: flex;
    gap: 4px;
    align-items: center;
}

.page-number {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    text-decoration: none;
    color: #64748b;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
}

.page-number:hover {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

.page-number.active {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

body.dark .page-number {
    border-color: #334155;
    color: #94a3b8;
}

body.dark .page-number:hover,
body.dark .page-number.active {
    background: #60a5fa;
    color: #0f172a;
    border-color: #60a5fa;
}

.page-dots {
    color: #64748b;
    padding: 0 8px;
    font-weight: 600;
}

body.dark .page-dots {
    color: #94a3b8;
}

/* No Articles */
.no-articles {
    text-align: center;
    padding: 80px 20px;
    color: #64748b;
}

.no-articles i {
    font-size: 64px;
    margin-bottom: 24px;
    opacity: 0.5;
}

.no-articles h3 {
    font-size: 24px;
    color: #374151;
    margin-bottom: 12px;
}

body.dark .no-articles h3 {
    color: #f1f5f9;
}

.no-articles p {
    margin-bottom: 24px;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
}

.btn-primary {
    display: inline-block;
    background: #3b82f6;
    color: white;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background: #2563eb;
    transform: translateY(-2px);
}

/* Newsletter CTA */
.newsletter-cta {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    color: white;
    padding: 60px 0;
}

.cta-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
    max-width: 800px;
    margin: 0 auto;
}

.cta-text h2 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 12px;
}

.cta-text p {
    font-size: 16px;
    opacity: 0.9;
}

.newsletter-form {
    display: flex;
    gap: 12px;
    min-width: 350px;
}

.newsletter-form input {
    flex: 1;
    padding: 14px 16px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
}

.newsletter-form button {
    padding: 14px 24px;
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 8px;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.newsletter-form button:hover {
    background: rgba(255, 255, 255, 0.3);
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .blog-hero {
        padding: 60px 0;
    }
    
    .hero-content {
        padding: 0 16px;
        max-width: 100%;
    }
    
    .hero-content h1 {
        font-size: 28px;
        margin-bottom: 12px;
    }
    
    .hero-content p {
        font-size: 16px;
        margin-bottom: 30px;
    }
    
    .search-form {
        flex-direction: column;
        gap: 12px;
    }
    
    .search-group {
        min-width: auto;
    }
    
    .search-form select {
        width: 100%;
        min-width: auto;
    }
    
    .articles-section {
        padding: 40px 0;
    }
    
    .articles-grid {
        grid-template-columns: 1fr;
        gap: 16px;
        padding: 0;
        margin: 0 16px;
    }
    
    .article-card {
        margin: 0;
        width: 100%;
        box-sizing: border-box;
    }
    
    .article-image {
        height: 180px;
    }
    
    .article-content {
        padding: 16px;
    }
    
    .article-title a {
        font-size: 16px;
        line-height: 1.4;
    }
    
    .article-excerpt {
        font-size: 13px;
        line-height: 1.5;
    }
    
    .article-meta {
        font-size: 11px;
        gap: 12px;
    }
    
    .article-stats {
        gap: 8px;
        font-size: 11px;
    }
    
    .pagination-wrapper {
        flex-direction: column;
        gap: 16px;
        text-align: center;
        padding: 0 16px;
    }
    
    .pagination {
        justify-content: center;
        flex-wrap: wrap;
        gap: 4px;
    }
    
    .page-btn {
        padding: 8px 12px;
        font-size: 12px;
    }
    
    .page-btn span {
        display: none;
    }
    
    .page-number {
        width: 32px;
        height: 32px;
        font-size: 12px;
    }
    
    .newsletter-cta {
        padding: 40px 16px;
    }
    
    .cta-content {
        flex-direction: column;
        text-align: center;
        gap: 24px;
    }
    
    .cta-text h2 {
        font-size: 24px;
    }
    
    .newsletter-form {
        width: 100%;
        max-width: 100%;
        min-width: auto;
    }
}
</style>

<script>
// Newsletter form handler
document.getElementById('newsletterForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = this;
    const email = form.querySelector('input[type="email"]').value;
    const button = form.querySelector('button');
    const originalText = button.textContent;
    
    button.textContent = 'Subscribing...';
    button.disabled = true;
    
    try {
        const response = await fetch('subscribe_newsletter.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `email=${encodeURIComponent(email)}`
        });
        
        const result = await response.json();
        
        if (result.success) {
            form.reset();
            button.textContent = 'Subscribed!';
            setTimeout(() => {
                button.textContent = originalText;
                button.disabled = false;
            }, 3000);
        } else {
            throw new Error(result.message);
        }
    } catch (error) {
        button.textContent = 'Error';
        setTimeout(() => {
            button.textContent = originalText;
            button.disabled = false;
        }, 3000);
    }
});

// Hero slider
let currentSlide = 0;
let slideInterval;
const slides = document.querySelectorAll('.bg-slide');

function setBackground() {
    slides.forEach((slide, index) => {
        const bgUrl = slide.getAttribute('data-bg');
        slide.style.backgroundImage = `url(${bgUrl})`;
    });
}

function nextSlide() {
    if (slides.length === 0) return;
    slides[currentSlide].classList.remove('active');
    currentSlide = (currentSlide + 1) % slides.length;
    slides[currentSlide].classList.add('active');
}

function startSlider() {
    if (slideInterval) clearInterval(slideInterval);
    slideInterval = setInterval(nextSlide, 4000);
}

document.addEventListener('DOMContentLoaded', function() {
    setBackground();
    startSlider();
    
    // Animate hero content
    const heroContent = document.querySelector('.hero-content');
    if (heroContent) {
        heroContent.style.opacity = '0';
        heroContent.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            heroContent.style.transition = 'all 0.8s ease';
            heroContent.style.opacity = '1';
            heroContent.style.transform = 'translateY(0)';
        }, 100);
    }
});

// Smooth scroll animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.article-card').forEach((card, index) => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = `all 0.6s ease ${index * 0.1}s`;
    observer.observe(card);
});
</script>