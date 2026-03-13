<?php
$page_title = 'About Us - CodeMateRwa';
require_once 'includes/header.php';
require_once 'config/database.php';

// Get stats from database with proper error handling
try {
    $result = $pdo->query("SELECT COUNT(*) as count FROM portfolio_projects WHERE status = 'completed'");
    $projects_count = $result ? $result->fetchColumn() : 150;
    
    $result = $pdo->query("SELECT COUNT(DISTINCT client_name) as count FROM testimonials WHERE status = 'approved'");
    $clients_count = $result ? $result->fetchColumn() : 50;
    
    $result = $pdo->query("SELECT COUNT(*) as count FROM team_members WHERE is_active = 1");
    $team_count = $result ? $result->fetchColumn() : 15;
} catch (Exception $e) {
    error_log("About page database error: " . $e->getMessage());
    $projects_count = 150;
    $clients_count = 50;
    $team_count = 15;
}
?>

<link href="assets/css/about-styles.css" rel="stylesheet">

<main class="about-page">
    <!-- Tech Space Banner -->
    <section class="tech-banner">
        <div class="container">
            <div class="banner-content">
                <div class="banner-text">
                    <div class="banner-badge">
                        <i class="fas fa-rocket"></i>
                        <span>About CodeMateRwa</span>
                    </div>
                    <h1>Transforming Rwanda's <span class="highlight">Digital Future</span></h1>
                    <p>Rwanda's premier technology company pioneering innovative digital solutions</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern Story Section -->
    <section class="modern-story-section">
        <div class="container">
            <div class="story-header">
                <div class="section-badge">
                    <i class="fas fa-book-open"></i>
                    <span>Our Story</span>
                </div>
                <h2>Building Rwanda's <span class="highlight-text">Digital Future</span></h2>
            </div>
            
            <div class="story-content-grid">
                <div class="story-text">
                    <div class="story-card">
                        <div class="story-intro">
                            <p>Founded in 2019 with a vision to bridge the digital divide in Rwanda, CodeMateRwa has evolved from a passionate startup to Rwanda's premier technology company, serving over 200+ clients across East Africa.</p>
                        </div>
                        
                        <div class="story-details">
                            <p>Our journey began with a simple belief: technology should be accessible, affordable, and transformative for everyone. Starting as a small team of 3 developers in Kigali, we've grown to a diverse team of 25+ professionals.</p>
                            
                            <p>Today, we're proud to be at the forefront of Rwanda's digital transformation, having delivered 150+ successful projects ranging from government healthcare systems to fintech solutions.</p>
                        </div>
                    </div>
                </div>
                
                <div class="story-visuals">
                    <div class="visual-grid">
                        <div class="main-visual">
                            <div class="image-card">
                                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&h=400&fit=crop&crop=faces" alt="Team Collaboration" loading="lazy">
                                <div class="image-overlay">
                                    <div class="overlay-content">
                                        <h4>Our Team</h4>
                                        <p>Passionate professionals</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced CTA Section -->
    <section class="enhanced-cta-section">
        <div class="container">
            <div class="enhanced-cta-content">
                <div class="cta-main">
                    <div class="cta-badge">
                        <i class="fas fa-rocket"></i>
                        <span>Let's Get Started</span>
                    </div>
                    <h2>Ready to Transform Your <span class="highlight-word">Business?</span></h2>
                    <p>Join hundreds of satisfied clients who trust CodeMateRwa for their digital transformation journey.</p>
                </div>
            </div>
            
            <div class="enhanced-cta-actions">
                <a href="contact.php" class="enhanced-btn-primary">
                    <i class="fas fa-rocket"></i>
                    <span>Start Your Project</span>
                </a>
                <a href="services.php" class="enhanced-btn-secondary">
                    <i class="fas fa-grid-3x3"></i>
                    <span>View Our Services</span>
                </a>
            </div>
            
            <div class="trust-indicators">
                <div class="trust-item">
                    <div class="trust-number"><?= $projects_count ?>+</div>
                    <div class="trust-label">Projects Delivered</div>
                </div>
                <div class="trust-item">
                    <div class="trust-number"><?= $clients_count ?>+</div>
                    <div class="trust-label">Satisfied Clients</div>
                </div>
                <div class="trust-item">
                    <div class="trust-number"><?= $team_count ?>+</div>
                    <div class="trust-label">Expert Team Members</div>
                </div>
                <div class="trust-item">
                    <div class="trust-number">98%</div>
                    <div class="trust-label">Success Rate</div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>