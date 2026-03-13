<?php
$page_title = 'Whitepapers - CodeMateRwa';
require_once 'includes/header.php';
require_once 'config/database.php';

// Get whitepapers from database
try {
    $stmt = $pdo->query("SELECT * FROM whitepapers WHERE status = 'published' ORDER BY created_at DESC");
    $whitepapers = $stmt->fetchAll();
} catch (Exception $e) {
    $whitepapers = [];
}
?>

<div class="container">
    <main class="whitepaper-page">
        <!-- Hero Section -->
        <section class="whitepaper-hero">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-file-alt"></i>
                    <span>Knowledge Hub</span>
                </div>
                <h1>Technical <span class="highlight">Whitepapers</span></h1>
                <p>In-depth technical insights, research, and best practices from Rwanda's leading tech innovators.</p>
            </div>
        </section>

        <!-- Whitepapers Grid -->
        <section class="whitepapers-section">
            <div class="whitepapers-grid">
                <?php if (!empty($whitepapers)): ?>
                    <?php foreach ($whitepapers as $paper): ?>
                        <div class="whitepaper-card">
                            <div class="card-header">
                                <div class="paper-category"><?= htmlspecialchars($paper['category']) ?></div>
                                <div class="paper-date"><?= date('M d, Y', strtotime($paper['created_at'])) ?></div>
                            </div>
                            <h3><?= htmlspecialchars($paper['title']) ?></h3>
                            <p><?= htmlspecialchars($paper['description']) ?></p>
                            <div class="paper-meta">
                                <span class="pages"><?= $paper['pages'] ?> pages</span>
                                <span class="downloads"><?= $paper['downloads'] ?> downloads</span>
                            </div>
                            <a href="<?= htmlspecialchars($paper['file_url']) ?>" class="download-btn" target="_blank">
                                <i class="fas fa-download"></i>
                                <span>Download PDF</span>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback Content -->
                    <div class="whitepaper-card">
                        <div class="card-header">
                            <div class="paper-category">Technology</div>
                            <div class="paper-date">Dec 15, 2023</div>
                        </div>
                        <h3>Digital Transformation in Rwanda</h3>
                        <p>A comprehensive guide to implementing digital solutions for businesses in Rwanda's growing tech ecosystem.</p>
                        <div class="paper-meta">
                            <span class="pages">24 pages</span>
                            <span class="downloads">1,250 downloads</span>
                        </div>
                        <a href="#" class="download-btn">
                            <i class="fas fa-download"></i>
                            <span>Download PDF</span>
                        </a>
                    </div>

                    <div class="whitepaper-card">
                        <div class="card-header">
                            <div class="paper-category">Development</div>
                            <div class="paper-date">Nov 28, 2023</div>
                        </div>
                        <h3>Modern Web Development Best Practices</h3>
                        <p>Essential practices and frameworks for building scalable, secure, and performant web applications.</p>
                        <div class="paper-meta">
                            <span class="pages">32 pages</span>
                            <span class="downloads">890 downloads</span>
                        </div>
                        <a href="#" class="download-btn">
                            <i class="fas fa-download"></i>
                            <span>Download PDF</span>
                        </a>
                    </div>

                    <div class="whitepaper-card">
                        <div class="card-header">
                            <div class="paper-category">Security</div>
                            <div class="paper-date">Oct 10, 2023</div>
                        </div>
                        <h3>Cybersecurity for African Businesses</h3>
                        <p>Protecting your business from cyber threats with practical security measures and implementation strategies.</p>
                        <div class="paper-meta">
                            <span class="pages">18 pages</span>
                            <span class="downloads">675 downloads</span>
                        </div>
                        <a href="#" class="download-btn">
                            <i class="fas fa-download"></i>
                            <span>Download PDF</span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="whitepaper-cta">
            <div class="cta-content">
                <h2>Need Custom Research?</h2>
                <p>Our team can create custom whitepapers and technical documentation for your specific needs.</p>
                <a href="contact.php" class="cta-btn">
                    <i class="fas fa-envelope"></i>
                    <span>Contact Us</span>
                </a>
            </div>
        </section>
    </main>
</div>

<style>
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.whitepaper-page {
    background: #ffffff;
    color: #1a202c;
    min-height: 100vh;
}

body.dark .whitepaper-page {
    background: #0f172a;
    color: #f1f5f9;
}

/* Hero Section */
.whitepaper-hero {
    padding: 100px 0 80px;
    text-align: center;
    background: #3b82f6;
    color: white;
}

body.dark .whitepaper-hero {
    background: #1e293b;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.2);
    padding: 12px 24px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 24px;
}

.hero-content h1 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 24px;
    line-height: 1.1;
}

.highlight {
    color: #60a5fa;
}

.hero-content p {
    font-size: 18px;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
}

/* Whitepapers Section */
.whitepapers-section {
    padding: 80px 0;
    background: #f8fafc;
}

body.dark .whitepapers-section {
    background: #0f172a;
}

.whitepapers-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
}

.whitepaper-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border: 1px solid #e2e8f0;
}

body.dark .whitepaper-card {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.whitepaper-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.15);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.paper-category {
    background: #3b82f6;
    color: white;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.paper-date {
    color: #64748b;
    font-size: 12px;
}

body.dark .paper-date {
    color: #94a3b8;
}

.whitepaper-card h3 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 12px;
    color: #1a202c;
}

body.dark .whitepaper-card h3 {
    color: #f1f5f9;
}

.whitepaper-card p {
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 16px;
}

body.dark .whitepaper-card p {
    color: #94a3b8;
}

.paper-meta {
    display: flex;
    gap: 16px;
    margin-bottom: 20px;
    font-size: 12px;
    color: #64748b;
}

body.dark .paper-meta {
    color: #94a3b8;
}

.download-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 12px 24px;
    background: #3b82f6;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.download-btn:hover {
    background: #2563eb;
    transform: translateY(-2px);
    color: white;
}

/* CTA Section */
.whitepaper-cta {
    padding: 80px 0;
    background: white;
    text-align: center;
}

body.dark .whitepaper-cta {
    background: #1e293b;
}

.cta-content h2 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 16px;
    color: #1a202c;
}

body.dark .cta-content h2 {
    color: #f1f5f9;
}

.cta-content p {
    font-size: 18px;
    color: #64748b;
    margin-bottom: 32px;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

body.dark .cta-content p {
    color: #94a3b8;
}

.cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 32px;
    background: #3b82f6;
    color: white;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.cta-btn:hover {
    background: #2563eb;
    transform: translateY(-2px);
    color: white;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .whitepaper-hero {
        padding: 60px 0 40px;
    }
    
    .hero-content h1 {
        font-size: 32px;
    }
    
    .whitepapers-section {
        padding: 60px 0;
    }
    
    .whitepapers-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .whitepaper-card {
        padding: 20px;
    }
    
    .whitepaper-cta {
        padding: 60px 0;
    }
    
    .cta-content h2 {
        font-size: 24px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 15px;
    }
    
    .hero-content h1 {
        font-size: 28px;
    }
    
    .hero-content p {
        font-size: 16px;
    }
    
    .whitepaper-card {
        padding: 16px;
    }
    
    .card-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>