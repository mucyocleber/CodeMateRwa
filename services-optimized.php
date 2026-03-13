<?php
session_start();
require_once 'config/database.php';

// Get all active services with error handling
try {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE status = 'active' ORDER BY sort_order ASC, created_at DESC");
    $stmt->execute();
    $services = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Services query error: " . $e->getMessage());
    $services = [];
}

$page_title = 'Our Services - CodeMateRwa';
require_once 'includes/header-optimized.php';
?>

<link href="assets/css/services-styles.css" rel="stylesheet">

<!-- Modern Services Section -->
<section class="services-section" id="services">
    <div class="services-background">
        <div class="floating-elements">
            <div class="element element-1"></div>
            <div class="element element-2"></div>
            <div class="element element-3"></div>
        </div>
    </div>
    
    <div class="container">
        <div class="services-header">
            <div class="section-badge">
                <div class="badge-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <span>Our Services</span>
            </div>
            <h2 class="section-title">
                <span class="title-line">Professional Tech</span>
                <span class="title-highlight">Solutions</span>
            </h2>
            <p class="section-description">
                We deliver cutting-edge technology services designed to transform your business and accelerate your digital growth.
            </p>
        </div>
        
        <div class="services-grid">
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $index => $service): ?>
                    <div class="modern-service-card">
                        <div class="service-card-inner">
                            <?php if (!empty($service['image'])): ?>
                                <div class="service-image">
                                    <img src="uploads/services/<?= htmlspecialchars($service['image']) ?>" alt="<?= htmlspecialchars($service['name']) ?>" loading="lazy">
                                </div>
                            <?php else: ?>
                                <div class="service-image placeholder-gradient">
                                    <div class="placeholder-icon">
                                        <i class="fas fa-cog"></i>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="service-content">
                                <div class="service-header">
                                    <h3 class="service-title"><?= htmlspecialchars($service['name']) ?></h3>
                                    <p class="service-description"><?= htmlspecialchars($service['short_description'] ?? substr($service['description'], 0, 100) . '...') ?></p>
                                </div>
                                
                                <div class="service-footer">
                                    <a href="service-details.php?slug=<?= urlencode($service['slug']) ?>" class="modern-service-btn">
                                        <span>Learn More</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-services">
                    <p>No services available at the moment. Please check back later.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>