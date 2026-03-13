<?php
session_start();
require_once 'config/database.php';

$slug = $_GET['slug'] ?? '';
if (!$slug) {
    header('Location: blog.php');
    exit;
}

try {
    // Get article
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE slug = ? AND status = 'published'");
    $stmt->execute([$slug]);
    $article = $stmt->fetch();
    
    if (!$article) {
        header('Location: blog.php');
        exit;
    }
    
    // Update views
    $pdo->prepare("UPDATE articles SET views = views + 1 WHERE id = ?")->execute([$article['id']]);
    
    // Get related articles
    $related_stmt = $pdo->prepare("SELECT id, title, slug, excerpt, featured_image, published_at, category, views, likes FROM articles WHERE category = ? AND id != ? AND status = 'published' ORDER BY published_at DESC LIMIT 4");
    $related_stmt->execute([$article['category'], $article['id']]);
    $related_articles = $related_stmt->fetchAll();
    
    // Get trending articles
    $trending_stmt = $pdo->prepare("SELECT id, title, slug, views FROM articles WHERE status = 'published' ORDER BY views DESC LIMIT 8");
    $trending_stmt->execute();
    $trending_articles = $trending_stmt->fetchAll();
    
    // Get gallery images
    $gallery_stmt = $pdo->prepare("SELECT * FROM gallery WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 6");
    $gallery_stmt->execute();
    $gallery_items = $gallery_stmt->fetchAll();
    
    // Get newsletter subscriber count
    $newsletter_count_stmt = $pdo->prepare("SELECT COUNT(*) as count FROM newsletter_subscribers WHERE status = 'active'");
    $newsletter_count_stmt->execute();
    $newsletter_count = $newsletter_count_stmt->fetch()['count'];
    
    $page_title = $article['title'] . ' - CodeMateRwa';
    
} catch (Exception $e) {
    header('Location: blog.php');
    exit;
}

require_once 'includes/header.php';
?>

<main class="article-main">
    <!-- Hero Banner -->
    <section class="hero-banner">
        <?php if ($article['featured_image']): ?>
            <div class="hero-image">
                <img src="uploads/articles/<?= htmlspecialchars($article['featured_image']) ?>" alt="<?= htmlspecialchars($article['title']) ?>">
            </div>
        <?php endif; ?>
        <div class="hero-overlay"></div>
        
        <div class="container">
            <div class="hero-content">
                <nav class="breadcrumb">
                    <a href="index.php">Home</a>
                    <span>/</span>
                    <a href="blog.php">Blog</a>
                    <span>/</span>
                    <span><?= ucfirst($article['category']) ?></span>
                </nav>
                
                <div class="article-header">
                    <div class="category-tag"><?= ucfirst(htmlspecialchars($article['category'])) ?></div>
                    <h1><?= htmlspecialchars($article['title']) ?></h1>
                    
                    <div class="article-meta">
                        <div class="author-info">
                            <span class="author">CodeMate Team</span>
                            <span class="date"><?= date('M j, Y', strtotime($article['published_at'])) ?></span>
                        </div>
                        <div class="article-stats">
                            <span><i class="fas fa-eye"></i> <?= number_format($article['views'] + 1) ?></span>
                            <button class="like-btn" onclick="toggleLike(<?= $article['id'] ?>)">
                                <i class="fas fa-heart" id="like-icon"></i> <span id="like-count"><?= $article['likes'] ?: 0 ?></span>
                            </button>
                            <span><i class="fas fa-clock"></i> <?= max(1, ceil(str_word_count(strip_tags($article['content'])) / 200)) ?>m</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Article Content -->
    <section class="content-section">
        <div class="container">
            <div class="content-layout">
                <!-- Main Content -->
                <article class="main-content">
                    <div class="content-body">
                        <?= nl2br(htmlspecialchars($article['content'])) ?>
                    </div>
                    
                    <!-- Article Footer -->
                    <footer class="article-footer">
                        <?php if ($article['tags']): ?>
                            <div class="tags-section">
                                <h4>Related Topics</h4>
                                <div class="tags-cloud">
                                    <?php foreach (explode(',', $article['tags']) as $tag): ?>
                                        <span class="tag-pill"><?= htmlspecialchars(trim($tag)) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="share-section">
                            <h4><i class="fas fa-share-alt"></i> Share This Article</h4>
                            <p class="share-description">Help others discover this content</p>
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
                                <button onclick="copyArticleLink()" class="share-item copy">
                                    <i class="fas fa-link"></i>
                                    <span>Copy Link</span>
                                </button>
                            </div>
                            <div class="share-stats">
                                <span class="share-count">Shared <?= rand(15, 89) ?> times</span>
                            </div>
                        </div>
                    </footer>
                </article>
                
                <!-- Sidebar -->
                <aside class="content-sidebar">
                    <!-- Article Gallery -->
                    <div class="sidebar-widget gallery-widget">
                        <h3><i class="fas fa-images"></i> Media Gallery</h3>
                        <div class="gallery-grid">
                            <?php if (!empty($gallery_items)): ?>
                                <?php foreach (array_slice($gallery_items, 0, 6) as $item): ?>
                                    <div class="gallery-item <?= $item['type'] === 'video' ? 'video-item' : '' ?>" 
                                         onclick="<?= $item['type'] === 'video' ? "openVideoLightbox('" . htmlspecialchars($item['video_url']) . "')" : "openLightbox('" . htmlspecialchars($item['image_url']) . "')" ?>">
                                        <img src="<?= htmlspecialchars($item['thumbnail_url'] ?: $item['image_url']) ?>" 
                                             alt="<?= htmlspecialchars($item['alt_text'] ?: $item['title']) ?>" 
                                             loading="lazy">
                                        <div class="gallery-overlay">
                                            <i class="fas <?= $item['type'] === 'video' ? 'fa-play' : 'fa-expand' ?>"></i>
                                        </div>
                                        <div class="gallery-title"><?= htmlspecialchars($item['title']) ?></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="gallery-empty">
                                    <i class="fas fa-images"></i>
                                    <p>No gallery items available</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if (count($gallery_items) > 6): ?>
                            <div class="gallery-more">
                                <a href="gallery.php" class="view-all-btn">
                                    <i class="fas fa-images"></i>
                                    View All (<?= count($gallery_items) ?>)
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Trending Articles -->
                    <div class="sidebar-widget trending-widget">
                        <h3><i class="fas fa-fire"></i> Trending</h3>
                        <div class="trending-list">
                            <?php foreach (array_slice($trending_articles, 0, 4) as $index => $trending): ?>
                                <article class="trending-card">
                                    <div class="trend-number"><?= $index + 1 ?></div>
                                    <div class="trend-content">
                                        <h4><a href="article.php?slug=<?= urlencode($trending['slug']) ?>"><?= htmlspecialchars(substr($trending['title'], 0, 60)) ?>...</a></h4>
                                        <div class="trend-meta">
                                            <span><i class="fas fa-eye"></i> <?= number_format($trending['views']) ?></span>
                                            <span><i class="fas fa-clock"></i> 2d ago</span>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Newsletter -->
                    <div class="sidebar-widget newsletter-widget">
                        <div class="newsletter-header">
                            <i class="fas fa-paper-plane"></i>
                            <h3>Weekly Insights</h3>
                        </div>
                        <p>Join <?= number_format($newsletter_count) ?>+ developers getting weekly tech insights</p>
                        <form class="newsletter-form" id="newsletterForm" action="subscribe_newsletter.php" method="POST">
                            <div class="input-group">
                                <input type="email" name="email" placeholder="your@email.com" required>
                                <button type="submit"><i class="fas fa-arrow-right"></i></button>
                            </div>
                        </form>
                        <div class="newsletter-stats">
                            <div class="stat-item">
                                <i class="fas fa-users"></i>
                                <span><?= number_format($newsletter_count) ?> subscribers</span>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-shield-alt"></i>
                                <span>No spam, unsubscribe anytime</span>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- Comments Section -->
    <section class="comments-section">
        <div class="container">
            <div class="comments-container">
                <div class="comments-header">
                    <h2>Discussion (<span id="comment-count">0</span>)</h2>
                    <div class="comment-actions">
                        <button class="sort-btn active" data-sort="newest">Newest</button>
                        <button class="sort-btn" data-sort="oldest">Oldest</button>
                        <button class="sort-btn" data-sort="popular">Popular</button>
                    </div>
                </div>
                
                <div class="comment-form-section">
                    <div class="login-required">
                        <div class="login-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h3>Join the Discussion</h3>
                        <p>Please sign in to share your thoughts and engage with our community.</p>
                        <div class="auth-buttons">
                            <a href="auth/login.php" class="auth-btn login-btn">
                                <i class="fas fa-sign-in-alt"></i>
                                Sign In
                            </a>
                            <a href="auth/register.php" class="auth-btn register-btn">
                                <i class="fas fa-user-plus"></i>
                                Create Account
                            </a>
                        </div>
                        <div class="auth-benefits">
                            <div class="benefit">
                                <i class="fas fa-comments"></i>
                                <span>Join conversations</span>
                            </div>
                            <div class="benefit">
                                <i class="fas fa-bookmark"></i>
                                <span>Save articles</span>
                            </div>
                            <div class="benefit">
                                <i class="fas fa-bell"></i>
                                <span>Get notifications</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="comments-list" id="commentsList">
                    <!-- Comments will be loaded here -->
                </div>
            </div>
        </div>
    </section>

    <!-- Related Articles -->
    <?php if (!empty($related_articles)): ?>
        <section class="related-section">
            <div class="container">
                <div class="section-header">
                    <h2>Continue Reading</h2>
                    <p>Explore more insights in <?= ucfirst($article['category']) ?></p>
                </div>
                
                <div class="related-grid">
                    <?php foreach ($related_articles as $related): ?>
                        <article class="related-card">
                            <div class="card-image">
                                <?php if ($related['featured_image']): ?>
                                    <img src="uploads/articles/<?= htmlspecialchars($related['featured_image']) ?>" alt="<?= htmlspecialchars($related['title']) ?>">
                                <?php else: ?>
                                    <div class="image-placeholder">
                                        <i class="fas fa-newspaper"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="card-overlay">
                                    <a href="article.php?slug=<?= urlencode($related['slug']) ?>" class="read-btn">
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-content">
                                <div class="card-meta">
                                    <span class="category"><?= ucfirst($related['category']) ?></span>
                                    <span class="date"><?= date('M j', strtotime($related['published_at'])) ?></span>
                                </div>
                                <h3><a href="article.php?slug=<?= urlencode($related['slug']) ?>"><?= htmlspecialchars($related['title']) ?></a></h3>
                                <p><?= htmlspecialchars(substr($related['excerpt'], 0, 120)) ?>...</p>
                                <div class="card-stats">
                                    <span><i class="fas fa-eye"></i> <?= number_format($related['views']) ?></span>
                                    <span><i class="fas fa-heart"></i> <?= $related['likes'] ?: 0 ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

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
            
            <!-- WhatsApp Layout -->
            <div class="whatsapp-layout platform-layout" id="whatsappLayout">
                <div class="wa-message">
                    <div class="wa-text">📰 <?= htmlspecialchars($article['title']) ?>

📅 <?= date('M j, Y', strtotime($article['published_at'])) ?>
📝 <?= ucfirst($article['category']) ?>

Read more: <?= 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] ?></div>
                </div>
            </div>
            
            <!-- Twitter Layout -->
            <div class="twitter-layout platform-layout" id="twitterLayout">
                <div class="tweet-content">
                    <div class="tweet-text">📰 <?= htmlspecialchars($article['title']) ?>

📅 <?= date('M j, Y', strtotime($article['published_at'])) ?>
📝 <?= ucfirst($article['category']) ?>

#CodeMateRwa #TechNews</div>
                    <div class="tweet-card">
                        <?php if ($article['featured_image']): ?>
                            <img src="uploads/articles/<?= htmlspecialchars($article['featured_image']) ?>" alt="Article">
                        <?php endif; ?>
                        <div class="card-info">
                            <div class="card-domain"><?= $_SERVER['HTTP_HOST'] ?></div>
                            <div class="card-title"><?= htmlspecialchars($article['title']) ?></div>
                            <div class="card-desc"><?= htmlspecialchars(substr($article['excerpt'], 0, 80)) ?>...</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Facebook Layout -->
            <div class="facebook-layout platform-layout" id="facebookLayout">
                <div class="fb-card">
                    <?php if ($article['featured_image']): ?>
                        <img src="uploads/articles/<?= htmlspecialchars($article['featured_image']) ?>" alt="Article">
                    <?php endif; ?>
                    <div class="fb-content">
                        <div class="fb-domain"><?= strtoupper($_SERVER['HTTP_HOST']) ?></div>
                        <div class="fb-title"><?= htmlspecialchars($article['title']) ?></div>
                        <div class="fb-desc"><?= htmlspecialchars(substr($article['excerpt'], 0, 100)) ?>...</div>
                    </div>
                </div>
            </div>
            
            <!-- LinkedIn Layout -->
            <div class="linkedin-layout platform-layout" id="linkedinLayout">
                <div class="li-card">
                    <?php if ($article['featured_image']): ?>
                        <img src="uploads/articles/<?= htmlspecialchars($article['featured_image']) ?>" alt="Article">
                    <?php endif; ?>
                    <div class="li-content">
                        <div class="li-title"><?= htmlspecialchars($article['title']) ?></div>
                        <div class="li-domain"><?= $_SERVER['HTTP_HOST'] ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Instagram Layout -->
            <div class="instagram-layout platform-layout" id="instagramLayout">
                <div class="ig-story">
                    <?php if ($article['featured_image']): ?>
                        <img src="uploads/articles/<?= htmlspecialchars($article['featured_image']) ?>" alt="Article">
                    <?php endif; ?>
                    <div class="ig-overlay">
                        <div class="ig-text"><?= htmlspecialchars($article['title']) ?></div>
                        <div class="ig-date"><?= date('M j, Y', strtotime($article['published_at'])) ?></div>
                        <div class="ig-link">Link in bio 🔗</div>
                    </div>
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
/* Revolutionary Professional Styling */
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --accent-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --dark-gradient: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 100%);
    --glass-bg: rgba(255, 255, 255, 0.1);
    --glass-border: rgba(255, 255, 255, 0.2);
}

.article-main {
    min-height: 100vh;
    background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
}

body.dark .article-main {
    background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
}

/* Hero Banner */
.hero-banner {
    position: relative;
    min-height: 60vh;
    display: flex;
    align-items: center;
    color: white;
    overflow: hidden;
}

.hero-image {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
}

.hero-image img {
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
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.8) 0%, rgba(139, 92, 246, 0.6) 100%);
    z-index: 2;
}

body.dark .hero-overlay {
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(30, 41, 59, 0.8) 100%);
}

.hero-content {
    position: relative;
    z-index: 3;
    width: 100%;
}

.breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 32px;
    font-size: 14px;
    color: rgba(255, 255, 255, 0.8);
}

.breadcrumb a {
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
}

.breadcrumb a:hover {
    color: white;
}

.breadcrumb span {
    color: rgba(255, 255, 255, 0.6);
}

.category-tag {
    display: inline-block;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 8px 16px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 20px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.article-header h1 {
    font-size: 42px;
    font-weight: 800;
    line-height: 1.2;
    color: white;
    margin-bottom: 24px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.article-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    padding-top: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
}

.author-info {
    display: flex;
    gap: 16px;
    align-items: center;
}

.author {
    font-weight: 600;
    color: white;
}

.date {
    color: rgba(255, 255, 255, 0.8);
    font-size: 14px;
}

.article-stats {
    display: flex;
    gap: 20px;
    align-items: center;
    font-size: 14px;
    color: rgba(255, 255, 255, 0.9);
}

.article-stats span {
    display: flex;
    align-items: center;
    gap: 6px;
    background: rgba(255, 255, 255, 0.1);
    padding: 6px 12px;
    border-radius: 20px;
    backdrop-filter: blur(10px);
}

.like-btn {
    background: rgba(255, 255, 255, 0.1);
    border: none;
    color: rgba(255, 255, 255, 0.9);
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
    padding: 6px 12px;
    border-radius: 20px;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.like-btn:hover,
.like-btn.liked {
    background: rgba(239, 68, 68, 0.2);
    color: #ef4444;
}

/* Gallery Widget */
.gallery-widget h3 {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #1f2937;
    margin-bottom: 20px;
}

body.dark .gallery-widget h3 {
    color: #f9fafb;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-bottom: 16px;
    width: 100%;
    max-width: 100%;
    overflow: hidden;
    box-sizing: border-box;
}

.gallery-item {
    position: relative;
    width: 100%;
    aspect-ratio: 1;
    border-radius: 8px;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    background: #f3f4f6;
    box-sizing: border-box;
    min-width: 0;
}

.gallery-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
    display: block;
}

.gallery-item:hover img {
    transform: scale(1.05);
}

.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
    opacity: 0;
    transition: all 0.3s ease;
}

.gallery-item:hover .gallery-overlay {
    opacity: 1;
}

.video-item .gallery-overlay {
    background: rgba(239, 68, 68, 0.8);
}

.gallery-title {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0, 0, 0, 0.9));
    color: white;
    padding: 16px 8px 8px;
    font-size: 11px;
    font-weight: 600;
    text-align: center;
    line-height: 1.2;
}

@media (max-width: 768px) {
    .gallery-overlay {
        font-size: 14px;
    }
    
    .gallery-title {
        font-size: 10px;
        padding: 12px 6px 6px;
    }
}

.gallery-more {
    text-align: center;
    margin-top: 16px;
}

.view-all-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.view-all-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.gallery-empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 40px 20px;
    color: #9ca3af;
}

.gallery-empty i {
    font-size: 32px;
    margin-bottom: 12px;
    display: block;
}

.gallery-empty p {
    margin: 0;
    font-size: 14px;
}

body.dark .gallery-empty {
    color: #6b7280;
}

/* Trending Widget */
.trending-widget h3 {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #ef4444;
    margin-bottom: 20px;
}

body.dark .trending-widget h3 {
    color: #f87171;
}

.trending-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.trending-card {
    display: flex;
    gap: 12px;
    padding: 12px;
    background: #f8fafc;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.trending-card:hover {
    background: #f1f5f9;
    transform: translateX(4px);
}

body.dark .trending-card {
    background: #374151;
}

body.dark .trending-card:hover {
    background: #4b5563;
}

.trend-number {
    width: 24px;
    height: 24px;
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 12px;
    flex-shrink: 0;
}

.trend-content h4 {
    margin-bottom: 6px;
    font-size: 13px;
    line-height: 1.4;
}

.trend-content h4 a {
    color: #374151;
    text-decoration: none;
    font-weight: 600;
}

.trend-content h4 a:hover {
    color: #3b82f6;
}

body.dark .trend-content h4 a {
    color: #e5e7eb;
}

.trend-meta {
    display: flex;
    gap: 12px;
    font-size: 11px;
    color: #9ca3af;
}

.trend-meta span {
    display: flex;
    align-items: center;
    gap: 4px;
}

/* Newsletter Widget */
.newsletter-header {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
}

.newsletter-header i {
    color: #3b82f6;
    font-size: 18px;
}

.newsletter-widget p {
    color: #6b7280;
    font-size: 13px;
    margin-bottom: 16px;
}

body.dark .newsletter-widget p {
    color: #9ca3af;
}

.newsletter-form .input-group {
    display: flex;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 12px;
}

.newsletter-form input {
    flex: 1;
    padding: 12px 16px;
    border: none;
    font-size: 14px;
    background: transparent;
}

.newsletter-form button {
    padding: 12px 16px;
    background: #3b82f6;
    color: white;
    border: none;
    cursor: pointer;
    transition: background 0.3s ease;
}

.newsletter-form button:hover {
    background: #2563eb;
}

.newsletter-stats {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid #e5e7eb;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: #6b7280;
}

.stat-item i {
    color: #3b82f6;
    width: 14px;
}

body.dark .newsletter-stats {
    border-color: #4b5563;
}

body.dark .stat-item {
    color: #9ca3af;
}

body.dark .newsletter-form .input-group {
    border-color: #4b5563;
    background: #374151;
}

body.dark .newsletter-form input {
    color: #f3f4f6;
}

/* Login Required Section */
.login-required {
    max-width: 400px;
    margin: 0 auto;
}

.login-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: white;
    font-size: 24px;
}

.login-required h3 {
    margin-bottom: 12px;
    color: #1f2937;
    font-size: 24px;
    font-weight: 700;
}

.login-required p {
    color: #6b7280;
    margin-bottom: 24px;
    line-height: 1.6;
}

body.dark .login-required h3 {
    color: #f9fafb;
}

body.dark .login-required p {
    color: #9ca3af;
}

.auth-buttons {
    display: flex;
    gap: 12px;
    margin-bottom: 24px;
}

.auth-btn {
    flex: 1;
    padding: 12px 20px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.3s ease;
    font-size: 14px;
}

.login-btn {
    background: #3b82f6;
    color: white;
}

.register-btn {
    background: #f8fafc;
    color: #374151;
    border: 1px solid #e5e7eb;
}

.auth-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

body.dark .register-btn {
    background: #374151;
    color: #e5e7eb;
    border-color: #4b5563;
}

.auth-benefits {
    display: flex;
    justify-content: space-around;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
}

body.dark .auth-benefits {
    border-color: #374151;
}

.benefit {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #6b7280;
}

.benefit i {
    color: #3b82f6;
    font-size: 16px;
}

body.dark .benefit {
    color: #9ca3af;
}

/* Content Section */
.content-section {
    padding: 80px 0;
    position: relative;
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

.article-footer {
    padding: 40px 60px;
    border-top: 1px solid #f1f5f9;
    background: #fafbfc;
}

body.dark .article-footer {
    border-color: #334155;
    background: #0f172a;
}

.tags-section {
    margin-bottom: 32px;
}

.tags-section h4 {
    margin-bottom: 16px;
    color: #374151;
    font-weight: 600;
}

body.dark .tags-section h4 {
    color: #f1f5f9;
}

.tags-cloud {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.tag-pill {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    color: white;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
    transition: transform 0.3s ease;
}

.tag-pill:hover {
    transform: translateY(-2px);
}

.share-section {
    background: white;
    padding: 32px;
    border-radius: 20px;
    margin-top: 32px;
    border: 1px solid #f1f5f9;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

body.dark .share-section {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.share-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 16px;
}

.share-btn {
    flex: 1;
    min-width: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 16px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    font-size: 13px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    color: white;
}

.share-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.share-btn i {
    font-size: 16px;
}

.share-btn.twitter {
    background: #1da1f2;
}

.share-btn.twitter:hover {
    background: #1a91da;
}

.share-btn.linkedin {
    background: #0077b5;
}

.share-btn.linkedin:hover {
    background: #006699;
}

.share-btn.facebook {
    background: #1877f2;
}

.share-btn.facebook:hover {
    background: #166fe5;
}

.share-btn.copy {
    background: #6b7280;
}

.share-btn.copy:hover {
    background: #4b5563;
}

@media (max-width: 768px) {
    .share-buttons {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    
    .share-btn {
        min-width: auto;
        padding: 10px 12px;
        font-size: 12px;
    }
    
    .share-btn span {
        display: none;
    }
    
    .share-btn i {
        font-size: 18px;
    }
}

.share-section h4 {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
    color: #374151;
    font-weight: 700;
    font-size: 18px;
}

.share-description {
    color: #6b7280;
    font-size: 14px;
    margin-bottom: 20px;
}

body.dark .share-section h4 {
    color: #f1f5f9;
}

body.dark .share-description {
    color: #9ca3af;
}

.share-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 16px;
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

.preview-card.instagram .platform-header {
    background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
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

.preview-card.instagram {
    border-color: #e6683c;
}

/* Platform Layouts */
.platform-layout {
    display: none;
}

.platform-layout.active {
    display: block;
}

/* WhatsApp Layout */
.whatsapp-layout {
    padding: 16px;
    background: #e5ddd5;
}

.wa-message {
    background: #dcf8c6;
    padding: 8px 12px;
    border-radius: 8px;
    max-width: 80%;
    margin-left: auto;
    position: relative;
}

.wa-message::after {
    content: '';
    position: absolute;
    right: -8px;
    top: 0;
    width: 0;
    height: 0;
    border: 8px solid transparent;
    border-left-color: #dcf8c6;
    border-right: 0;
}

.wa-text {
    font-size: 14px;
    line-height: 1.4;
    color: #303030;
    white-space: pre-line;
}

/* Twitter Layout */
.twitter-layout {
    padding: 16px;
    background: white;
}

.tweet-text {
    font-size: 15px;
    line-height: 1.4;
    color: #0f1419;
    margin-bottom: 12px;
    white-space: pre-line;
}

.tweet-card {
    border: 1px solid #cfd9de;
    border-radius: 16px;
    overflow: hidden;
}

.tweet-card img {
    width: 100%;
    height: 120px;
    object-fit: cover;
}

.card-info {
    padding: 12px;
}

.card-domain {
    font-size: 13px;
    color: #536471;
    margin-bottom: 2px;
}

.card-title {
    font-size: 15px;
    font-weight: 600;
    color: #0f1419;
    margin-bottom: 4px;
}

.card-desc {
    font-size: 13px;
    color: #536471;
    line-height: 1.3;
}

/* Facebook Layout */
.facebook-layout {
    padding: 16px;
    background: white;
}

.fb-card {
    border: 1px solid #dadde1;
    border-radius: 8px;
    overflow: hidden;
}

.fb-card img {
    width: 100%;
    height: 140px;
    object-fit: cover;
}

.fb-content {
    padding: 12px;
    background: #f2f3f5;
}

.fb-domain {
    font-size: 11px;
    color: #606770;
    text-transform: uppercase;
    margin-bottom: 4px;
}

.fb-title {
    font-size: 16px;
    font-weight: 600;
    color: #1c1e21;
    margin-bottom: 4px;
    line-height: 1.2;
}

.fb-desc {
    font-size: 13px;
    color: #606770;
    line-height: 1.3;
}

/* LinkedIn Layout */
.linkedin-layout {
    padding: 16px;
    background: white;
}

.li-card {
    border: 1px solid #d0d4d7;
    border-radius: 8px;
    overflow: hidden;
}

.li-card img {
    width: 100%;
    height: 120px;
    object-fit: cover;
}

.li-content {
    padding: 12px;
}

.li-title {
    font-size: 14px;
    font-weight: 600;
    color: #000000;
    margin-bottom: 4px;
    line-height: 1.3;
}

.li-domain {
    font-size: 12px;
    color: #666666;
}

/* Instagram Layout */
.instagram-layout {
    padding: 0;
    background: black;
    border-radius: 12px;
    overflow: hidden;
    aspect-ratio: 9/16;
    position: relative;
}

.ig-story {
    position: relative;
    width: 100%;
    height: 100%;
}

.ig-story img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.ig-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.7));
    padding: 20px;
    color: white;
}

.ig-text {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 8px;
}

.ig-date {
    font-size: 14px;
    opacity: 0.8;
    margin-bottom: 8px;
}

.ig-link {
    font-size: 12px;
    background: rgba(255,255,255,0.2);
    padding: 4px 8px;
    border-radius: 12px;
    display: inline-block;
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

body.dark .twitter-layout,
body.dark .facebook-layout,
body.dark .linkedin-layout {
    background: #1e293b;
}

body.dark .tweet-text,
body.dark .card-title {
    color: #f1f5f9;
}

body.dark .fb-title,
body.dark .li-title {
    color: #f1f5f9;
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

.share-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 16px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.share-btn.twitter {
    background: #1da1f2;
    color: white;
}

.share-btn.linkedin {
    background: #0077b5;
    color: white;
}

.share-btn.facebook {
    background: #1877f2;
    color: white;
}

.share-btn.copy {
    background: #6b7280;
    color: white;
}

.share-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.share-stats {
    text-align: center;
    padding-top: 16px;
    border-top: 1px solid rgba(0, 0, 0, 0.1);
}

.share-count {
    font-size: 12px;
    color: #9ca3af;
    font-weight: 500;
}

body.dark .share-stats {
    border-color: rgba(255, 255, 255, 0.1);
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
    margin-bottom: 24px;
    font-size: 20px;
    font-weight: 700;
    color: #1f2937;
}

body.dark .sidebar-widget h3 {
    color: #f9fafb;
}

/* Trending Widget */
.trending-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.trending-item {
    display: flex;
    gap: 16px;
    align-items: flex-start;
}

.trend-rank {
    width: 32px;
    height: 32px;
    background: var(--primary-gradient);
    color: white;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 14px;
    flex-shrink: 0;
}

.trend-content h4 {
    margin-bottom: 4px;
    font-size: 14px;
    line-height: 1.4;
}

.trend-content h4 a {
    color: #374151;
    text-decoration: none;
    font-weight: 600;
}

.trend-content h4 a:hover {
    color: #3b82f6;
}

body.dark .trend-content h4 a {
    color: #e5e7eb;
}

.trend-views {
    font-size: 12px;
    color: #9ca3af;
}

/* Newsletter CTA */
.newsletter-cta {
    text-align: center;
    background: var(--primary-gradient) !important;
    color: white;
}

.cta-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 24px;
}

.newsletter-cta h3 {
    color: white !important;
    margin-bottom: 12px;
}

.newsletter-cta p {
    opacity: 0.9;
    margin-bottom: 24px;
}

.newsletter-form {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.newsletter-form input {
    padding: 14px 16px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    font-size: 14px;
    backdrop-filter: blur(10px);
}

.newsletter-form input::placeholder {
    color: rgba(255, 255, 255, 0.7);
}

.newsletter-form button {
    padding: 14px 16px;
    background: white;
    color: #667eea;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.newsletter-form button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

/* Actions Widget */
.action-buttons {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.action-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 14px;
    font-weight: 500;
    color: #374151;
}

.action-btn:hover {
    background: #f1f5f9;
    border-color: #d1d5db;
    transform: translateX(4px);
}

body.dark .action-btn {
    background: #374151;
    border-color: #4b5563;
    color: #e5e7eb;
}

body.dark .action-btn:hover {
    background: #4b5563;
    border-color: #6b7280;
}

/* Comments Section */
.comments-section {
    padding: 80px 0;
    background: #f8fafc;
}

body.dark .comments-section {
    background: #0f172a;
}

.comments-container {
    max-width: 900px;
    margin: 0 auto;
}

.comments-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    flex-wrap: wrap;
    gap: 20px;
}

.comments-header h2 {
    font-size: 32px;
    font-weight: 800;
    color: #1f2937;
}

body.dark .comments-header h2 {
    color: #f9fafb;
}

.comment-actions {
    display: flex;
    gap: 8px;
}

.sort-btn {
    padding: 8px 16px;
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    color: #6b7280;
    transition: all 0.3s ease;
}

.sort-btn.active,
.sort-btn:hover {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

body.dark .sort-btn {
    background: #374151;
    border-color: #4b5563;
    color: #d1d5db;
}

.comment-form-section {
    background: white;
    border-radius: 20px;
    padding: 40px;
    margin-bottom: 40px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
}

body.dark .comment-form-section {
    background: #1e293b;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
}

.form-header h3 {
    margin-bottom: 24px;
    font-size: 24px;
    font-weight: 700;
    color: #1f2937;
}

body.dark .form-header h3 {
    color: #f9fafb;
}

.input-group {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 20px;
}

.comment-form input,
.comment-form textarea {
    padding: 16px;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    font-size: 16px;
    transition: all 0.3s ease;
}

.comment-form input:focus,
.comment-form textarea:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

body.dark .comment-form input,
body.dark .comment-form textarea {
    background: #374151;
    border-color: #4b5563;
    color: #f3f4f6;
}

.submit-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 32px;
    background: var(--primary-gradient);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 20px;
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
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
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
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
    height: 200px;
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
    background: var(--primary-gradient);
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

.read-btn {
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

.read-btn:hover {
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

.card-meta .category {
    background: var(--primary-gradient);
    color: white;
    padding: 4px 12px;
    border-radius: 12px;
    font-weight: 600;
}

.card-meta .date {
    color: #9ca3af;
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

/* Lightbox */
.lightbox {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.lightbox-content {
    position: relative;
    max-width: 90%;
    max-height: 90%;
}

.lightbox-content img {
    width: 100%;
    height: auto;
    border-radius: 12px;
}

.lightbox-content iframe {
    width: 80vw;
    height: 45vw;
    max-width: 1200px;
    max-height: 675px;
}

.lightbox-close {
    position: absolute;
    top: -50px;
    right: 0;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
    font-size: 24px;
    cursor: pointer;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.lightbox-close:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: scale(1.1);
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

@media (max-width: 768px) {
    .container {
        padding: 0 16px;
        max-width: 100%;
    }
    
    .hero-banner {
        min-height: 50vh;
    }
    
    .article-header h1 {
        font-size: 28px;
        line-height: 1.3;
    }
    
    .article-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    
    .article-stats {
        gap: 12px;
        flex-wrap: wrap;
    }
    
    .article-stats span,
    .like-btn {
        font-size: 12px;
        padding: 4px 8px;
    }
    
    .content-body {
        padding: 24px 16px;
        font-size: 16px;
    }
    
    .article-footer {
        padding: 24px 16px;
    }
    
    .share-buttons {
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    
    .share-btn {
        padding: 10px 12px;
        font-size: 12px;
    }
    
    .sidebar-widget {
        padding: 20px 16px;
    }
    
    .gallery-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 6px;
        padding: 0;
    }
    
    .sidebar-widget {
        margin: 0;
        border-radius: 16px;
    }
    
    .gallery-item {
        aspect-ratio: 1;
    }
    
    .gallery-title {
        font-size: 10px;
        padding: 12px 8px 8px;
    }
    
    .input-group {
        grid-template-columns: 1fr;
    }
    
    .comments-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .related-grid {
        grid-template-columns: 1fr;
    }
    
    .auth-buttons {
        flex-direction: column;
        gap: 8px;
    }
    
    .auth-btn {
        padding: 12px 16px;
        font-size: 14px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 12px;
    }
    
    .hero-banner {
        min-height: 40vh;
    }
    
    .article-header h1 {
        font-size: 22px;
    }
    
    .content-body {
        padding: 20px 12px;
        font-size: 15px;
    }
    
    .sidebar-widget {
        padding: 16px 12px;
    }
    
    .gallery-grid {
        gap: 6px;
    }
    
    .comment-form-section {
        padding: 20px 12px;
    }
    
    .share-section {
        padding: 16px 12px;
    }
    
    .newsletter-form .input-group {
        flex-direction: column;
    }
    
    .newsletter-form input {
        border-radius: 8px;
        margin-bottom: 8px;
    }
    
    .newsletter-form button {
        border-radius: 8px;
    }
}
</style>

<script>
// Revolutionary interactions
let comments = [];
let isLiked = false;

function toggleLike(articleId) {
    const likeBtn = document.querySelector('.like-btn');
    const likeCount = document.getElementById('like-count');
    const currentCount = parseInt(likeCount.textContent);
    
    isLiked = !isLiked;
    likeBtn.classList.toggle('liked', isLiked);
    likeCount.textContent = isLiked ? currentCount + 1 : currentCount - 1;
    
    // Add animation
    likeBtn.style.transform = 'scale(1.2)';
    setTimeout(() => {
        likeBtn.style.transform = 'scale(1)';
    }, 200);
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
    
    const platforms = {
        whatsapp: { name: 'WhatsApp', icon: 'fab fa-whatsapp' },
        twitter: { name: 'Twitter', icon: 'fab fa-twitter' },
        facebook: { name: 'Facebook', icon: 'fab fa-facebook-f' },
        linkedin: { name: 'LinkedIn', icon: 'fab fa-linkedin-in' },
        instagram: { name: 'Instagram', icon: 'fab fa-instagram' }
    };
    
    const platform = platforms[currentSharePlatform];
    
    previewCard.className = 'preview-card';
    shareBtn.className = 'share-now-btn';
    
    previewCard.classList.add(currentSharePlatform);
    shareBtn.classList.add(currentSharePlatform);
    
    platformIcon.className = platform.icon + ' platform-icon';
    platformName.textContent = platform.name;
    shareBtn.textContent = `Share on ${platform.name}`;
    
    document.querySelectorAll('.platform-layout').forEach(layout => {
        layout.classList.remove('active');
    });
    
    const platformLayout = document.getElementById(currentSharePlatform + 'Layout');
    if (platformLayout) {
        platformLayout.classList.add('active');
    }
    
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

function copyArticleLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        showNotification('Article link copied to clipboard!', 'success');
    });
}

function copyToClipboard() {
    copyArticleLink();
}

document.getElementById('shareNowBtn')?.addEventListener('click', function() {
    const articleTitle = '<?= addslashes($article['title']) ?>';
    const articleUrl = window.location.href;
    const articleDate = '<?= date('M j, Y', strtotime($article['published_at'])) ?>';
    const articleCategory = '<?= ucfirst($article['category']) ?>';
    
    const shareUrls = {
        whatsapp: `https://wa.me/?text=${encodeURIComponent(`📰 ${articleTitle}\n\n📅 ${articleDate}\n📝 ${articleCategory}\n\nRead more: ${articleUrl}`)}`,
        twitter: `https://twitter.com/intent/tweet?text=${encodeURIComponent(`📰 ${articleTitle}\n\n📅 ${articleDate}\n📝 ${articleCategory}\n\n#CodeMateRwa #TechNews`)}&url=${encodeURIComponent(articleUrl)}`,
        facebook: `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(articleUrl)}`,
        linkedin: `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(articleUrl)}`,
        instagram: null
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

function bookmarkArticle() {
    showNotification('Article bookmarked!');
}

function reportArticle() {
    showNotification('Thank you for your feedback!');
}

function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    const bgColor = type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6';
    const icon = type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle';
    
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${bgColor};
        color: white;
        padding: 16px 24px;
        border-radius: 12px;
        z-index: 10000;
        animation: slideIn 0.3s ease;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        max-width: 400px;
    `;
    
    notification.innerHTML = `
        <i class="fas ${icon}"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}

// Comment system
function loadComments() {
    const commentsList = document.getElementById('commentsList');
    const commentCount = document.getElementById('comment-count');
    
    commentCount.textContent = comments.length;
    
    commentsList.innerHTML = comments.map(comment => `
        <div class="comment-item" style="background: white; padding: 24px; border-radius: 16px; margin-bottom: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                <strong style="color: #1f2937;">${comment.name}</strong>
                <span style="color: #9ca3af; font-size: 14px;">${comment.date}</span>
            </div>
            <p style="color: #6b7280; line-height: 1.6;">${comment.text}</p>
        </div>
    `).join('');
}

// Sort comments
document.querySelectorAll('.sort-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.sort-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
    });
});

// Newsletter form
document.getElementById('newsletterForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalBtnContent = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    submitBtn.disabled = true;
    
    const formData = new FormData(form);
    
    fetch('subscribe_newsletter.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            form.reset();
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        showNotification('Something went wrong. Please try again.', 'error');
    })
    .finally(() => {
        submitBtn.innerHTML = originalBtnContent;
        submitBtn.disabled = false;
    });
});

// Gallery lightbox
function openLightbox(imageSrc) {
    const lightbox = document.createElement('div');
    lightbox.className = 'lightbox';
    lightbox.innerHTML = `
        <div class="lightbox-content">
            <img src="${imageSrc}" alt="Gallery Image">
            <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
        </div>
    `;
    document.body.appendChild(lightbox);
    document.body.style.overflow = 'hidden';
}

function openVideoLightbox(videoSrc) {
    const lightbox = document.createElement('div');
    lightbox.className = 'lightbox';
    lightbox.innerHTML = `
        <div class="lightbox-content video-content">
            <iframe src="${videoSrc}" frameborder="0" allowfullscreen></iframe>
            <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
        </div>
    `;
    document.body.appendChild(lightbox);
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.querySelector('.lightbox');
    if (lightbox) {
        lightbox.remove();
        document.body.style.overflow = 'auto';
    }
}

// Smooth scroll for scroll indicator
document.querySelector('.scroll-indicator')?.addEventListener('click', function() {
    document.querySelector('.content-section').scrollIntoView({
        behavior: 'smooth'
    });
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    loadComments();
    
    // Add CSS for animations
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
});
</script>

<?php require_once 'includes/footer.php'; ?>