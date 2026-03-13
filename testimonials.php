<?php
$page_title = 'Client Testimonials - CodeMateRwa';
require_once 'includes/header.php';
require_once 'config/database.php';

// Fetch testimonials from database
try {
    $stmt = $pdo->query("SELECT 
        client_name, 
        client_position, 
        client_company, 
        client_avatar, 
        testimonial, 
        rating,
        is_featured,
        created_at
        FROM testimonials 
        WHERE status = 'approved' 
        ORDER BY is_featured DESC, created_at DESC");
    $testimonials = $stmt->fetchAll();
    
    // Get testimonial statistics
    $stmt = $pdo->query("SELECT 
        COUNT(*) as total_testimonials,
        AVG(rating) as average_rating,
        COUNT(CASE WHEN rating = 5 THEN 1 END) as five_star_count
        FROM testimonials WHERE status = 'approved'");
    $stats = $stmt->fetch();
    
} catch (Exception $e) {
    $testimonials = [];
    $stats = ['total_testimonials' => 0, 'average_rating' => 0, 'five_star_count' => 0];
}
?>

<main class="testimonials-page">
    <!-- Testimonials Hero Section -->
    <section class="testimonials-hero">
        <div class="hero-background">
            <div class="testimonial-bubbles"></div>
            <div class="hero-overlay"></div>
        </div>
        <div class="container">
            <div class="hero-content animate-on-scroll">
                <div class="hero-badge">
                    <i class="fas fa-quote-left"></i>
                    <span>Client Stories</span>
                </div>
                <h1>What Our <span class="highlight">Clients Say</span></h1>
                <p>Discover how CodeMateRwa has helped businesses across Rwanda and beyond achieve their digital transformation goals through innovative solutions and exceptional service.</p>
                
                <div class="testimonial-stats">
                    <div class="stat-item">
                        <div class="stat-number"><?= $stats['total_testimonials'] ?>+</div>
                        <div class="stat-label">Happy Clients</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?= number_format($stats['average_rating'], 1) ?>/5</div>
                        <div class="stat-label">Average Rating</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?= $stats['five_star_count'] ?>+</div>
                        <div class="stat-label">5-Star Reviews</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Testimonials -->
    <section class="featured-testimonials-section">
        <div class="container">
            <div class="section-header animate-on-scroll">
                <div class="section-badge">
                    <i class="fas fa-star"></i>
                    <span>Featured Reviews</span>
                </div>
                <h2>Success <span class="highlight-text">Stories</span></h2>
                <p>Real experiences from clients who have transformed their businesses with our solutions</p>
            </div>
            
            <div class="featured-testimonials-grid">
                <?php 
                $featured_testimonials = array_filter($testimonials, function($t) { return $t['is_featured']; });
                if (!empty($featured_testimonials)): 
                ?>
                    <?php foreach (array_slice($featured_testimonials, 0, 3) as $index => $testimonial): ?>
                        <div class="featured-testimonial-card animate-on-scroll" data-delay="<?= $index * 100 ?>">
                            <div class="testimonial-quote">
                                <i class="fas fa-quote-left"></i>
                            </div>
                            <div class="testimonial-content">
                                <p>"<?= htmlspecialchars($testimonial['testimonial']) ?>"</p>
                            </div>
                            <div class="testimonial-rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?= $i <= $testimonial['rating'] ? 'active' : '' ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <div class="testimonial-author">
                                <div class="author-avatar">
                                    <?php if (!empty($testimonial['client_avatar'])): ?>
                                        <img src="uploads/testimonials/<?= htmlspecialchars($testimonial['client_avatar']) ?>" alt="<?= htmlspecialchars($testimonial['client_name']) ?>" loading="lazy">
                                    <?php else: ?>
                                        <div class="avatar-placeholder">
                                            <span><?= htmlspecialchars(substr($testimonial['client_name'], 0, 2)) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="author-info">
                                    <h4><?= htmlspecialchars($testimonial['client_name']) ?></h4>
                                    <p><?= htmlspecialchars($testimonial['client_position']) ?><?= !empty($testimonial['client_company']) ? ', ' . htmlspecialchars($testimonial['client_company']) : '' ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback featured testimonials -->
                    <div class="featured-testimonial-card animate-on-scroll">
                        <div class="testimonial-quote">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <div class="testimonial-content">
                            <p>"CodeMateRwa transformed our business with their innovative web application. The team's expertise and dedication to quality exceeded our expectations. Our productivity increased by 300% after implementation."</p>
                        </div>
                        <div class="testimonial-rating">
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star active"></i>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <div class="avatar-placeholder">
                                    <span>JM</span>
                                </div>
                            </div>
                            <div class="author-info">
                                <h4>Jean Marie Uwimana</h4>
                                <p>CEO, Rwanda Tech Solutions</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="featured-testimonial-card animate-on-scroll" data-delay="100">
                        <div class="testimonial-quote">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <div class="testimonial-content">
                            <p>"The mobile app they developed for us has revolutionized how we serve our customers. Professional, reliable, and always available for support. Highly recommend their services!"</p>
                        </div>
                        <div class="testimonial-rating">
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star active"></i>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <div class="avatar-placeholder">
                                    <span>AM</span>
                                </div>
                            </div>
                            <div class="author-info">
                                <h4>Alice Mukamana</h4>
                                <p>Founder, Digital Rwanda</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="featured-testimonial-card animate-on-scroll" data-delay="200">
                        <div class="testimonial-quote">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <div class="testimonial-content">
                            <p>"Their digital marketing strategies helped us reach new markets and increase our online presence by 500%. The ROI has been incredible. True partners in our growth journey."</p>
                        </div>
                        <div class="testimonial-rating">
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star active"></i>
                            <i class="fas fa-star active"></i>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <div class="avatar-placeholder">
                                    <span>PK</span>
                                </div>
                            </div>
                            <div class="author-info">
                                <h4>Patrick Kayitare</h4>
                                <p>Marketing Director, Kigali Innovations</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- All Testimonials Grid -->
    <section class="all-testimonials-section">
        <div class="container">
            <div class="section-header animate-on-scroll">
                <div class="section-badge">
                    <i class="fas fa-comments"></i>
                    <span>All Reviews</span>
                </div>
                <h2>More Client <span class="highlight-text">Experiences</span></h2>
                <p>Browse through all the feedback from our valued clients</p>
            </div>
            
            <div class="testimonials-grid">
                <?php if (!empty($testimonials)): ?>
                    <?php foreach ($testimonials as $index => $testimonial): ?>
                        <div class="testimonial-card animate-on-scroll" data-delay="<?= ($index % 6) * 50 ?>">
                            <div class="card-header">
                                <div class="testimonial-rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?= $i <= $testimonial['rating'] ? 'active' : '' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <div class="testimonial-date">
                                    <?= date('M Y', strtotime($testimonial['created_at'])) ?>
                                </div>
                            </div>
                            
                            <div class="testimonial-text">
                                <p>"<?= htmlspecialchars($testimonial['testimonial']) ?>"</p>
                            </div>
                            
                            <div class="testimonial-footer">
                                <div class="client-avatar">
                                    <?php if (!empty($testimonial['client_avatar'])): ?>
                                        <img src="uploads/testimonials/<?= htmlspecialchars($testimonial['client_avatar']) ?>" alt="<?= htmlspecialchars($testimonial['client_name']) ?>" loading="lazy">
                                    <?php else: ?>
                                        <div class="avatar-placeholder">
                                            <span><?= htmlspecialchars(substr($testimonial['client_name'], 0, 2)) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="client-info">
                                    <h4><?= htmlspecialchars($testimonial['client_name']) ?></h4>
                                    <p><?= htmlspecialchars($testimonial['client_position']) ?><?= !empty($testimonial['client_company']) ? ', ' . htmlspecialchars($testimonial['client_company']) : '' ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback testimonials -->
                    <div class="testimonial-card animate-on-scroll">
                        <div class="card-header">
                            <div class="testimonial-rating">
                                <i class="fas fa-star active"></i>
                                <i class="fas fa-star active"></i>
                                <i class="fas fa-star active"></i>
                                <i class="fas fa-star active"></i>
                                <i class="fas fa-star active"></i>
                            </div>
                            <div class="testimonial-date">Dec 2024</div>
                        </div>
                        <div class="testimonial-text">
                            <p>"Exceptional service and outstanding results. The team delivered exactly what we needed on time and within budget."</p>
                        </div>
                        <div class="testimonial-footer">
                            <div class="client-avatar">
                                <div class="avatar-placeholder">
                                    <span>SM</span>
                                </div>
                            </div>
                            <div class="client-info">
                                <h4>Sarah Mutesi</h4>
                                <p>Operations Manager, Tech Hub Rwanda</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="testimonial-card animate-on-scroll" data-delay="50">
                        <div class="card-header">
                            <div class="testimonial-rating">
                                <i class="fas fa-star active"></i>
                                <i class="fas fa-star active"></i>
                                <i class="fas fa-star active"></i>
                                <i class="fas fa-star active"></i>
                                <i class="fas fa-star active"></i>
                            </div>
                            <div class="testimonial-date">Nov 2024</div>
                        </div>
                        <div class="testimonial-text">
                            <p>"Professional team with deep technical expertise. They understood our complex requirements and delivered a perfect solution."</p>
                        </div>
                        <div class="testimonial-footer">
                            <div class="client-avatar">
                                <div class="avatar-placeholder">
                                    <span>DK</span>
                                </div>
                            </div>
                            <div class="client-info">
                                <h4>David Kamanzi</h4>
                                <p>CTO, Innovation Labs</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="testimonial-card animate-on-scroll" data-delay="100">
                        <div class="card-header">
                            <div class="testimonial-rating">
                                <i class="fas fa-star active"></i>
                                <i class="fas fa-star active"></i>
                                <i class="fas fa-star active"></i>
                                <i class="fas fa-star active"></i>
                                <i class="fas fa-star active"></i>
                            </div>
                            <div class="testimonial-date">Oct 2024</div>
                        </div>
                        <div class="testimonial-text">
                            <p>"Amazing experience working with CodeMateRwa. They transformed our digital presence and helped us reach new customers."</p>
                        </div>
                        <div class="testimonial-footer">
                            <div class="client-avatar">
                                <div class="avatar-placeholder">
                                    <span>LN</span>
                                </div>
                            </div>
                            <div class="client-info">
                                <h4>Louise Nyirahabimana</h4>
                                <p>Founder, Rwanda Startups</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Testimonial CTA -->
    <section class="testimonial-cta-section">
        <div class="container">
            <div class="cta-content animate-on-scroll">
                <div class="cta-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h2>Ready to Join Our <span class="highlight">Success Stories?</span></h2>
                <p>Let us help you achieve your digital transformation goals. Join hundreds of satisfied clients who have transformed their businesses with CodeMateRwa.</p>
                
                <div class="cta-features">
                    <div class="feature-item">
                        <i class="fas fa-rocket"></i>
                        <span>Fast Delivery</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>Quality Guaranteed</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-headset"></i>
                        <span>24/7 Support</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-award"></i>
                        <span>Expert Team</span>
                    </div>
                </div>
                
                <div class="cta-actions">
                    <a href="contact.php" class="btn-primary-modern">
                        <i class="fas fa-envelope"></i>
                        <span>Start Your Project</span>
                    </a>
                    <a href="services.php" class="btn-secondary-modern">
                        <i class="fas fa-list"></i>
                        <span>View Services</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.testimonials-page {
    background: #ffffff;
    color: #1a202c;
}

body.dark .testimonials-page {
    background: #0f172a;
    color: #f1f5f9;
}

/* Testimonials Hero Section */
.testimonials-hero {
    position: relative;
    padding: 120px 0 80px;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    overflow: hidden;
}

body.dark .testimonials-hero {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
}

.testimonial-bubbles {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 25% 25%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(139, 92, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 50% 10%, rgba(16, 185, 129, 0.1) 0%, transparent 50%);
    animation: bubbleFloat 8s ease-in-out infinite;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.2) 0%, rgba(139, 92, 246, 0.2) 100%);
    z-index: 1;
}

body.dark .hero-overlay {
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.6) 0%, rgba(30, 41, 59, 0.6) 100%);
}

@keyframes bubbleFloat {
    0%, 100% { transform: translateY(0px) scale(1); }
    50% { transform: translateY(-20px) scale(1.05); }
}

.hero-content {
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 12px 24px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 24px;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

body.dark .hero-badge {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
    border-color: rgba(59, 130, 246, 0.3);
}

.hero-content h1 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 20px;
    line-height: 1.2;
    color: #1a202c;
}

body.dark .hero-content h1 {
    color: #f1f5f9;
}

.highlight {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-content p {
    font-size: 18px;
    color: #64748b;
    line-height: 1.7;
    margin-bottom: 40px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

body.dark .hero-content p {
    color: #94a3b8;
}

.testimonial-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    margin-top: 40px;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 32px;
    font-weight: 800;
    color: #3b82f6;
    display: block;
    margin-bottom: 8px;
}

body.dark .stat-number {
    color: #60a5fa;
}

.stat-label {
    font-size: 14px;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

body.dark .stat-label {
    color: #94a3b8;
}

/* Featured Testimonials Section */
.featured-testimonials-section {
    padding: 120px 0;
    background: white;
}

body.dark .featured-testimonials-section {
    background: #0f172a;
}

.section-header {
    text-align: center;
    margin-bottom: 80px;
}

.section-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 12px 24px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 24px;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

body.dark .section-badge {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
    border-color: rgba(59, 130, 246, 0.3);
}

.section-header h2 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 20px;
    color: #1a202c;
}

body.dark .section-header h2 {
    color: #f1f5f9;
}

.highlight-text {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.section-header p {
    font-size: 18px;
    color: #64748b;
    max-width: 600px;
    margin: 0 auto;
}

body.dark .section-header p {
    color: #94a3b8;
}

.featured-testimonials-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 40px;
}

.featured-testimonial-card {
    background: white;
    border-radius: 24px;
    padding: 40px;
    text-align: center;
    transition: all 0.4s ease;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
    opacity: 0;
    transform: translateY(30px);
    position: relative;
    overflow: hidden;
}

.featured-testimonial-card.animate {
    opacity: 1;
    transform: translateY(0);
}

body.dark .featured-testimonial-card {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

.featured-testimonial-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
}

body.dark .featured-testimonial-card:hover {
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
}

.testimonial-quote {
    font-size: 48px;
    color: #3b82f6;
    margin-bottom: 24px;
}

body.dark .testimonial-quote {
    color: #60a5fa;
}

.testimonial-content p {
    font-size: 18px;
    line-height: 1.7;
    color: #64748b;
    margin-bottom: 24px;
    font-style: italic;
}

body.dark .testimonial-content p {
    color: #94a3b8;
}

.testimonial-rating {
    display: flex;
    justify-content: center;
    gap: 4px;
    margin-bottom: 32px;
}

.testimonial-rating .fa-star {
    color: #e5e7eb;
    font-size: 18px;
}

.testimonial-rating .fa-star.active {
    color: #fbbf24;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 16px;
    justify-content: center;
}

.author-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid #e2e8f0;
}

body.dark .author-avatar {
    border-color: #334155;
}

.author-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    font-weight: 700;
}

.author-info {
    text-align: left;
}

.author-info h4 {
    font-size: 18px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 4px;
}

body.dark .author-info h4 {
    color: #f1f5f9;
}

.author-info p {
    color: #64748b;
    font-size: 14px;
    margin: 0;
}

body.dark .author-info p {
    color: #94a3b8;
}

/* All Testimonials Section */
.all-testimonials-section {
    padding: 120px 0;
    background: #f8fafc;
}

body.dark .all-testimonials-section {
    background: #1e293b;
}

.testimonials-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
}

.testimonial-card {
    background: white;
    border-radius: 20px;
    padding: 24px;
    transition: all 0.4s ease;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
    opacity: 0;
    transform: translateY(30px);
}

.testimonial-card.animate {
    opacity: 1;
    transform: translateY(0);
}

body.dark .testimonial-card {
    background: #0f172a;
    border-color: #334155;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.testimonial-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
}

body.dark .testimonial-card:hover {
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.4);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.testimonial-date {
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
}

body.dark .testimonial-date {
    color: #94a3b8;
}

.testimonial-text p {
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 20px;
    font-style: italic;
}

body.dark .testimonial-text p {
    color: #94a3b8;
}

.testimonial-footer {
    display: flex;
    align-items: center;
    gap: 12px;
}

.client-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid #e2e8f0;
    flex-shrink: 0;
}

body.dark .client-avatar {
    border-color: #334155;
}

.client-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.client-info h4 {
    font-size: 14px;
    font-weight: 600;
    color: #1a202c;
    margin-bottom: 2px;
}

body.dark .client-info h4 {
    color: #f1f5f9;
}

.client-info p {
    font-size: 12px;
    color: #64748b;
    margin: 0;
}

body.dark .client-info p {
    color: #94a3b8;
}

/* Testimonial CTA Section */
.testimonial-cta-section {
    padding: 120px 0;
    background: white;
}

body.dark .testimonial-cta-section {
    background: #0f172a;
}

.cta-content {
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
}

.cta-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 32px;
    color: white;
    font-size: 32px;
    box-shadow: 0 8px 32px rgba(59, 130, 246, 0.3);
}

body.dark .cta-icon {
    box-shadow: 0 8px 32px rgba(59, 130, 246, 0.2);
}

.cta-content h2 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 20px;
    color: #1a202c;
}

body.dark .cta-content h2 {
    color: #f1f5f9;
}

.cta-content p {
    font-size: 18px;
    color: #64748b;
    line-height: 1.7;
    margin-bottom: 40px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

body.dark .cta-content p {
    color: #94a3b8;
}

.cta-features {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    margin-bottom: 40px;
}

.feature-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    background: #f8fafc;
    padding: 24px 16px;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}

.feature-item:hover {
    background: #f1f5f9;
    border-color: #3b82f6;
    transform: translateY(-2px);
}

body.dark .feature-item {
    background: #1e293b;
    border-color: #334155;
}

body.dark .feature-item:hover {
    background: #334155;
    border-color: #60a5fa;
}

.feature-item i {
    font-size: 24px;
    color: #3b82f6;
}

body.dark .feature-item i {
    color: #60a5fa;
}

.feature-item span {
    font-size: 14px;
    font-weight: 600;
    color: #1a202c;
}

body.dark .feature-item span {
    color: #f1f5f9;
}

.cta-actions {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.btn-primary-modern,
.btn-secondary-modern {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 16px 32px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
}

.btn-primary-modern {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    color: white;
    border: 2px solid transparent;
    box-shadow: 0 4px 16px rgba(59, 130, 246, 0.3);
}

.btn-primary-modern:hover {
    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(59, 130, 246, 0.4);
    color: white;
}

.btn-secondary-modern {
    background: transparent;
    color: #3b82f6;
    border: 2px solid #3b82f6;
}

.btn-secondary-modern:hover {
    background: #3b82f6;
    color: white;
    transform: translateY(-2px);
}

body.dark .btn-secondary-modern {
    color: #60a5fa;
    border-color: #60a5fa;
}

body.dark .btn-secondary-modern:hover {
    background: #60a5fa;
    color: #0f172a;
}

/* Animations */
.animate-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.animate-on-scroll.animate {
    opacity: 1;
    transform: translateY(0);
}

/* Responsive */
@media (max-width: 768px) {
    .testimonials-hero {
        padding: 80px 0 60px;
    }
    
    .hero-content h1 {
        font-size: 36px;
    }
    
    .testimonial-stats {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .section-header h2 {
        font-size: 36px;
    }
    
    .featured-testimonials-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .testimonials-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    .cta-content h2 {
        font-size: 36px;
    }
    
    .cta-features {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .cta-actions {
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
    .testimonial-stats {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .cta-features {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .testimonials-grid {
        padding: 0 16px;
    }
}
</style>

<script>
// Scroll animations
document.addEventListener('DOMContentLoaded', function() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = entry.target.dataset.delay || 0;
                setTimeout(() => {
                    entry.target.classList.add('animate');
                }, delay);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.animate-on-scroll, .featured-testimonial-card, .testimonial-card').forEach(el => {
        observer.observe(el);
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>