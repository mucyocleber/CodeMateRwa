<?php
require_once 'includes/about-data.php';

$mission = AboutData::getMissionData();
$vision = AboutData::getVisionData();
$values = AboutData::getCoreValues();
$services = AboutData::getServicesOverview();
$statCards = AboutData::getStatCards();
?>

<section class="about-section" id="about">
    <div class="container">
        <!-- Header -->
        <div class="about-header">
            <div class="section-badge">
                <i class="fas fa-rocket"></i>
                <span>About CodeMateRwa</span>
            </div>
            <h2 class="section-title">
                <span class="title-highlight">Transforming Rwanda's</span>
                <span class="title-line">Digital Landscape</span>
            </h2>
            <p class="about-intro">We are Rwanda's premier technology partner, dedicated to empowering businesses, training developers, and building innovative solutions that drive digital transformation across East Africa.</p>
        </div>
        
        <!-- Mission & Vision -->
        <div class="mission-vision-grid">
            <div class="mission-card">
                <div class="card-header">
                    <div class="card-icon mission"><i class="fas fa-bullseye"></i></div>
                    <h3><?= htmlspecialchars($mission['title']) ?></h3>
                </div>
                <p><?= htmlspecialchars($mission['description']) ?></p>
                <div class="mission-points">
                    <?php foreach ($mission['points'] as $point): ?>
                        <div class="point">
                            <i class="fas fa-check-circle"></i>
                            <span><?= htmlspecialchars($point) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="vision-card">
                <div class="card-header">
                    <div class="card-icon vision"><i class="fas fa-eye"></i></div>
                    <h3><?= htmlspecialchars($vision['title']) ?></h3>
                </div>
                <p><?= htmlspecialchars($vision['description']) ?></p>
                <div class="vision-goals">
                    <?php foreach ($vision['goals'] as $goal): ?>
                        <div class="goal">
                            <span class="goal-number"><?= htmlspecialchars($goal[0]) ?></span>
                            <span class="goal-text"><?= htmlspecialchars($goal[1]) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Values -->
        <div class="values-section">
            <h3 class="values-title">Our Core Values</h3>
            <div class="values-grid">
                <?php foreach ($values as $value): ?>
                    <div class="value-item">
                        <div class="value-icon"><i class="<?= $value['icon'] ?>"></i></div>
                        <h4><?= htmlspecialchars($value['name']) ?></h4>
                        <p><?= htmlspecialchars($value['description']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Services Overview -->
        <div class="services-overview">
            <h3 class="overview-title">What We Do</h3>
            <div class="services-grid">
                <?php foreach ($services as $service): ?>
                    <div class="service-item">
                        <div class="service-icon"><i class="<?= $service['icon'] ?>"></i></div>
                        <h4><?= htmlspecialchars($service['name']) ?></h4>
                        <p><?= htmlspecialchars($service['description']) ?></p>
                        <div class="service-features">
                            <?php foreach ($service['features'] as $feature): ?>
                                <span class="feature-tag"><?= htmlspecialchars($feature) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Stats -->
        <div class="dynamic-stats">
            <div class="stats-header">
                <h3>Our Impact in Numbers</h3>
                <p>Real results demonstrating our commitment to Rwanda's digital growth</p>
            </div>
            <div class="stats-grid">
                <?php 
                $statValues = [
                    $pageData['stats']['project_count'] ?: 75,
                    $pageData['stats']['user_count'] ?: 250, 
                    $pageData['stats']['partner_count'] ?: 40,
                    50
                ];
                ?>
                <?php foreach ($statCards as $index => $stat): ?>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="<?= $stat['icon'] ?>"></i></div>
                        <div class="stat-content">
                            <div class="stat-number" data-count="<?= $statValues[$index] ?>">0</div>
                            <div class="stat-label"><?= htmlspecialchars($stat['label']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- CTA -->
        <div class="about-cta">
            <div class="cta-content">
                <h3>Ready to Transform Your Business?</h3>
                <p>Join hundreds of satisfied clients who have transformed their operations with our innovative solutions. Let's discuss how we can help you achieve your digital goals.</p>
                <div class="cta-buttons">
                    <a href="contact.php" class="btn-primary">
                        <i class="fas fa-rocket"></i>
                        <span>Start Your Project</span>
                    </a>
                    <a href="about.php" class="btn-secondary">
                        <i class="fas fa-info-circle"></i>
                        <span>Learn More About Us</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<link rel="stylesheet" href="assets/css/about-section.css">