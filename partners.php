<?php
$page_title = 'Our Partners - CodeMateRwa';
require_once 'includes/header.php';
require_once 'config/database.php';

// Fetch partners from database
try {
    $stmt = $pdo->query("SELECT 
        name, 
        description, 
        logo, 
        website_url, 
        partnership_level, 
        partnership_type,
        location,
        established_year,
        is_featured
        FROM partners 
        WHERE status = 'active' 
        ORDER BY 
            CASE partnership_level 
                WHEN 'strategic' THEN 1 
                WHEN 'platinum' THEN 2 
                WHEN 'gold' THEN 3 
                WHEN 'silver' THEN 4 
                WHEN 'bronze' THEN 5 
                ELSE 6 
            END, 
            is_featured DESC, 
            name ASC");
    $partners = $stmt->fetchAll();
    
    // Get partnership statistics
    $stmt = $pdo->query("SELECT 
        COUNT(*) as total_partners,
        COUNT(CASE WHEN partnership_level IN ('strategic', 'platinum') THEN 1 END) as premium_partners,
        COUNT(CASE WHEN partnership_type = 'technology' THEN 1 END) as tech_partners
        FROM partners WHERE status = 'active'");
    $stats = $stmt->fetch();
    
} catch (Exception $e) {
    $partners = [];
    $stats = ['total_partners' => 0, 'premium_partners' => 0, 'tech_partners' => 0];
}
?>

<main class="partners-page">
    <!-- Partners Hero Section -->
    <section class="partners-hero">
        <div class="hero-background">
            <div class="partnership-network"></div>
            <div class="network-overlay"></div>
        </div>
        <div class="container">
            <div class="hero-content animate-on-scroll">
                <div class="hero-badge">
                    <i class="fas fa-handshake"></i>
                    <span>Strategic Partnerships</span>
                </div>
                <h1>Building the Future <span class="highlight">Together</span></h1>
                <p>We collaborate with leading organizations, innovative startups, and visionary institutions to drive Rwanda's digital transformation and create lasting impact across Africa.</p>
                
                <div class="partnership-stats">
                    <div class="stat-item">
                        <div class="stat-number"><?= $stats['total_partners'] ?>+</div>
                        <div class="stat-label">Active Partners</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?= $stats['premium_partners'] ?>+</div>
                        <div class="stat-label">Strategic Partners</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?= $stats['tech_partners'] ?>+</div>
                        <div class="stat-label">Tech Partners</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partnership Types -->
    <section class="partnership-types-section">
        <div class="container">
            <div class="section-header animate-on-scroll">
                <div class="section-badge">
                    <i class="fas fa-network-wired"></i>
                    <span>Partnership Categories</span>
                </div>
                <h2>Diverse <span class="highlight-text">Collaboration</span> Models</h2>
                <p>We work with various types of partners to create comprehensive solutions and drive innovation</p>
            </div>
            
            <div class="partnership-types-grid">
                <div class="type-card animate-on-scroll" data-delay="0">
                    <div class="type-icon technology">
                        <i class="fas fa-microchip"></i>
                    </div>
                    <h3>Technology Partners</h3>
                    <p>Leading tech companies providing cutting-edge tools, platforms, and infrastructure solutions.</p>
                    <div class="type-features">
                        <span>Cloud Solutions</span>
                        <span>Development Tools</span>
                        <span>AI/ML Platforms</span>
                    </div>
                </div>
                
                <div class="type-card animate-on-scroll" data-delay="100">
                    <div class="type-icon academic">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Academic Partners</h3>
                    <p>Universities and research institutions fostering talent development and innovation.</p>
                    <div class="type-features">
                        <span>Research Projects</span>
                        <span>Talent Pipeline</span>
                        <span>Innovation Labs</span>
                    </div>
                </div>
                
                <div class="type-card animate-on-scroll" data-delay="200">
                    <div class="type-icon business">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3>Business Partners</h3>
                    <p>Strategic business alliances expanding our market reach and service capabilities.</p>
                    <div class="type-features">
                        <span>Market Access</span>
                        <span>Joint Ventures</span>
                        <span>Resource Sharing</span>
                    </div>
                </div>
                
                <div class="type-card animate-on-scroll" data-delay="300">
                    <div class="type-icon government">
                        <i class="fas fa-landmark"></i>
                    </div>
                    <h3>Government Partners</h3>
                    <p>Public sector collaborations supporting national digital transformation initiatives.</p>
                    <div class="type-features">
                        <span>Policy Support</span>
                        <span>Public Projects</span>
                        <span>Digital Gov</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partners Grid -->
    <section class="partners-grid-section">
        <div class="container">
            <div class="section-header animate-on-scroll">
                <div class="section-badge">
                    <i class="fas fa-users"></i>
                    <span>Our Network</span>
                </div>
                <h2>Meet Our <span class="highlight-text">Partners</span></h2>
                <p>Trusted organizations that share our vision for technological excellence and innovation</p>
            </div>
            
            <div class="partners-grid">
                <?php if (!empty($partners)): ?>
                    <?php foreach ($partners as $index => $partner): ?>
                        <div class="partner-card animate-on-scroll" data-delay="<?= $index * 50 ?>">
                            <div class="partner-level-badge <?= strtolower($partner['partnership_level']) ?>">
                                <?= ucfirst($partner['partnership_level']) ?>
                            </div>
                            
                            <div class="partner-logo">
                                <?php if (!empty($partner['logo'])): ?>
                                    <img src="uploads/partners/<?= htmlspecialchars($partner['logo']) ?>" alt="<?= htmlspecialchars($partner['name']) ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="logo-placeholder">
                                        <span><?= htmlspecialchars(substr($partner['name'], 0, 2)) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="partner-info">
                                <h3><?= htmlspecialchars($partner['name']) ?></h3>
                                <p class="partner-type"><?= ucfirst(str_replace('_', ' ', $partner['partnership_type'])) ?> Partner</p>
                                <p class="partner-description"><?= htmlspecialchars($partner['description'] ?? 'Trusted partner in our mission to drive technological innovation.') ?></p>
                                
                                <div class="partner-meta">
                                    <?php if (!empty($partner['location'])): ?>
                                        <span class="meta-item">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <?= htmlspecialchars($partner['location']) ?>
                                        </span>
                                    <?php endif; ?>
                                    <?php if (!empty($partner['established_year'])): ?>
                                        <span class="meta-item">
                                            <i class="fas fa-calendar"></i>
                                            Est. <?= htmlspecialchars($partner['established_year']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if (!empty($partner['website_url'])): ?>
                                    <a href="<?= htmlspecialchars($partner['website_url']) ?>" target="_blank" class="partner-link">
                                        <i class="fas fa-external-link-alt"></i>
                                        <span>Visit Website</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback partners -->
                    <div class="partner-card animate-on-scroll">
                        <div class="partner-level-badge strategic">Strategic</div>
                        <div class="partner-logo">
                            <div class="logo-placeholder">
                                <span>RD</span>
                            </div>
                        </div>
                        <div class="partner-info">
                            <h3>Rwanda Development Board</h3>
                            <p class="partner-type">Government Partner</p>
                            <p class="partner-description">Supporting Rwanda's digital transformation and economic development initiatives.</p>
                            <div class="partner-meta">
                                <span class="meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Kigali, Rwanda
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="partner-card animate-on-scroll" data-delay="50">
                        <div class="partner-level-badge platinum">Platinum</div>
                        <div class="partner-logo">
                            <div class="logo-placeholder">
                                <span>UR</span>
                            </div>
                        </div>
                        <div class="partner-info">
                            <h3>University of Rwanda</h3>
                            <p class="partner-type">Academic Partner</p>
                            <p class="partner-description">Collaborating on research, innovation, and talent development programs.</p>
                            <div class="partner-meta">
                                <span class="meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Kigali, Rwanda
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="partner-card animate-on-scroll" data-delay="100">
                        <div class="partner-level-badge gold">Gold</div>
                        <div class="partner-logo">
                            <div class="logo-placeholder">
                                <span>KL</span>
                            </div>
                        </div>
                        <div class="partner-info">
                            <h3>Kigali Innovation City</h3>
                            <p class="partner-type">Business Partner</p>
                            <p class="partner-description">Innovation hub fostering tech startups and digital transformation.</p>
                            <div class="partner-meta">
                                <span class="meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Kigali, Rwanda
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Partnership Benefits -->
    <section class="partnership-benefits-section">
        <div class="container">
            <div class="benefits-content animate-on-scroll">
                <div class="benefits-text">
                    <div class="section-badge">
                        <i class="fas fa-star"></i>
                        <span>Partnership Benefits</span>
                    </div>
                    <h2>Why Partner <span class="highlight">With Us?</span></h2>
                    <p>Join our ecosystem of innovation and unlock new opportunities for growth, collaboration, and impact in Rwanda's thriving tech landscape.</p>
                    
                    <div class="benefits-list">
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-rocket"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>Accelerated Growth</h4>
                                <p>Access new markets and scale your solutions across Rwanda and East Africa.</p>
                            </div>
                        </div>
                        
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>Innovation Collaboration</h4>
                                <p>Co-create cutting-edge solutions and drive technological advancement.</p>
                            </div>
                        </div>
                        
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>Talent Access</h4>
                                <p>Connect with Rwanda's top tech talent and skilled professionals.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="benefits-visual">
                    <div class="partnership-network-visual">
                        <div class="network-node central">
                            <i class="fas fa-code"></i>
                        </div>
                        <div class="network-node node-1">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="network-node node-2">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="network-node node-3">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div class="network-node node-4">
                            <i class="fas fa-handshake"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partnership CTA -->
    <section class="partnership-cta-section">
        <div class="container">
            <div class="cta-content animate-on-scroll">
                <div class="cta-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h2>Ready to <span class="highlight">Partner</span> With Us?</h2>
                <p>Join our network of innovative partners and help shape the future of technology in Rwanda. Let's build something amazing together.</p>
                
                <div class="cta-actions">
                    <a href="contact.php" class="btn-primary-modern">
                        <i class="fas fa-envelope"></i>
                        <span>Start Partnership</span>
                    </a>
                    <a href="about.php" class="btn-secondary-modern">
                        <i class="fas fa-info-circle"></i>
                        <span>Learn More</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.partners-page {
    background: #ffffff;
    color: #1a202c;
}

body.dark .partners-page {
    background: #0f172a;
    color: #f1f5f9;
}

/* Partners Hero Section */
.partners-hero {
    position: relative;
    padding: 120px 0 80px;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    overflow: hidden;
}

body.dark .partners-hero {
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

.partnership-network {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 20% 30%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(139, 92, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(16, 185, 129, 0.1) 0%, transparent 50%);
    animation: networkPulse 6s ease-in-out infinite;
}

.network-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.2) 0%, rgba(139, 92, 246, 0.2) 100%);
    z-index: 1;
}

body.dark .network-overlay {
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.6) 0%, rgba(30, 41, 59, 0.6) 100%);
}

@keyframes networkPulse {
    0%, 100% { transform: scale(1); opacity: 0.5; }
    50% { transform: scale(1.1); opacity: 0.8; }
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

.partnership-stats {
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

/* Partnership Types Section */
.partnership-types-section {
    padding: 120px 0;
    background: white;
}

body.dark .partnership-types-section {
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

.partnership-types-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

.type-card {
    background: white;
    border-radius: 24px;
    padding: 40px 30px;
    text-align: center;
    transition: all 0.4s ease;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
    opacity: 0;
    transform: translateY(30px);
}

.type-card.animate {
    opacity: 1;
    transform: translateY(0);
}

body.dark .type-card {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

.type-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
}

body.dark .type-card:hover {
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
}

.type-icon {
    width: 80px;
    height: 80px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
    font-size: 32px;
    color: white;
}

.type-icon.technology {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
}

.type-icon.academic {
    background: linear-gradient(135deg, #10b981 0%, #047857 100%);
}

.type-icon.business {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
}

.type-icon.government {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
}

.type-card h3 {
    font-size: 24px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 16px;
}

body.dark .type-card h3 {
    color: #f1f5f9;
}

.type-card p {
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 24px;
}

body.dark .type-card p {
    color: #94a3b8;
}

.type-features {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    justify-content: center;
}

.type-features span {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

body.dark .type-features span {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
    border-color: rgba(59, 130, 246, 0.3);
}

/* Partners Grid Section */
.partners-grid-section {
    padding: 120px 0;
    background: #f8fafc;
}

body.dark .partners-grid-section {
    background: #1e293b;
}

.partners-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
}

.partner-card {
    position: relative;
    background: white;
    border-radius: 24px;
    padding: 30px;
    transition: all 0.4s ease;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
    opacity: 0;
    transform: translateY(30px);
    overflow: hidden;
}

.partner-card.animate {
    opacity: 1;
    transform: translateY(0);
}

body.dark .partner-card {
    background: #0f172a;
    border-color: #334155;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

.partner-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
}

body.dark .partner-card:hover {
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
}

.partner-level-badge {
    position: absolute;
    top: 20px;
    right: 20px;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.partner-level-badge.strategic {
    background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
    color: white;
}

.partner-level-badge.platinum {
    background: linear-gradient(135deg, #6b7280 0%, #374151 100%);
    color: white;
}

.partner-level-badge.gold {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
}

.partner-level-badge.silver {
    background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
    color: white;
}

.partner-level-badge.bronze {
    background: linear-gradient(135deg, #cd7c2f 0%, #a16207 100%);
    color: white;
}

.partner-logo {
    width: 80px;
    height: 80px;
    margin: 0 auto 24px;
    border-radius: 16px;
    overflow: hidden;
    border: 2px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
}

body.dark .partner-logo {
    border-color: #334155;
}

.partner-logo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.logo-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    font-weight: 700;
}

.partner-info {
    text-align: center;
}

.partner-info h3 {
    font-size: 20px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 8px;
}

body.dark .partner-info h3 {
    color: #f1f5f9;
}

.partner-type {
    color: #3b82f6;
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

body.dark .partner-type {
    color: #60a5fa;
}

.partner-description {
    color: #64748b;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 20px;
}

body.dark .partner-description {
    color: #94a3b8;
}

.partner-meta {
    display: flex;
    gap: 16px;
    justify-content: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #64748b;
    font-size: 12px;
}

body.dark .meta-item {
    color: #94a3b8;
}

.partner-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #3b82f6;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
}

.partner-link:hover {
    color: #2563eb;
    transform: translateX(4px);
}

body.dark .partner-link {
    color: #60a5fa;
}

body.dark .partner-link:hover {
    color: #93c5fd;
}

/* Partnership Benefits Section */
.partnership-benefits-section {
    padding: 120px 0;
    background: white;
}

body.dark .partnership-benefits-section {
    background: #0f172a;
}

.benefits-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: center;
}

.benefits-text h2 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 20px;
    color: #1a202c;
}

body.dark .benefits-text h2 {
    color: #f1f5f9;
}

.benefits-text p {
    font-size: 18px;
    color: #64748b;
    line-height: 1.7;
    margin-bottom: 40px;
}

body.dark .benefits-text p {
    color: #94a3b8;
}

.benefits-list {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.benefit-item {
    display: flex;
    gap: 20px;
    align-items: flex-start;
}

.benefit-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    flex-shrink: 0;
}

.benefit-content h4 {
    font-size: 18px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 8px;
}

body.dark .benefit-content h4 {
    color: #f1f5f9;
}

.benefit-content p {
    color: #64748b;
    line-height: 1.6;
    margin: 0;
}

body.dark .benefit-content p {
    color: #94a3b8;
}

.benefits-visual {
    display: flex;
    justify-content: center;
    align-items: center;
}

.partnership-network-visual {
    position: relative;
    width: 300px;
    height: 300px;
}

.network-node {
    position: absolute;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    box-shadow: 0 8px 32px rgba(59, 130, 246, 0.3);
    animation: nodeFloat 3s ease-in-out infinite;
}

.network-node.central {
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 80px;
    height: 80px;
    font-size: 32px;
    animation-delay: 0s;
}

.network-node.node-1 {
    top: 20%;
    left: 50%;
    transform: translate(-50%, -50%);
    animation-delay: 0.5s;
}

.network-node.node-2 {
    top: 50%;
    right: 20%;
    transform: translate(50%, -50%);
    animation-delay: 1s;
}

.network-node.node-3 {
    bottom: 20%;
    left: 50%;
    transform: translate(-50%, 50%);
    animation-delay: 1.5s;
}

.network-node.node-4 {
    top: 50%;
    left: 20%;
    transform: translate(-50%, -50%);
    animation-delay: 2s;
}

@keyframes nodeFloat {
    0%, 100% { transform: translate(-50%, -50%) translateY(0px); }
    50% { transform: translate(-50%, -50%) translateY(-10px); }
}

/* Partnership CTA Section */
.partnership-cta-section {
    padding: 120px 0;
    background: #f8fafc;
}

body.dark .partnership-cta-section {
    background: #1e293b;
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
    .partners-hero {
        padding: 80px 0 60px;
    }
    
    .hero-content h1 {
        font-size: 36px;
    }
    
    .partnership-stats {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .section-header h2 {
        font-size: 36px;
    }
    
    .partnership-types-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    .partners-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    .benefits-content {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .benefits-text h2 {
        font-size: 36px;
    }
    
    .cta-content h2 {
        font-size: 36px;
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
    .partnership-stats {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .partners-grid {
        padding: 0 16px;
    }
    
    .partnership-network-visual {
        width: 250px;
        height: 250px;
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
    
    document.querySelectorAll('.animate-on-scroll, .type-card, .partner-card').forEach(el => {
        observer.observe(el);
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>