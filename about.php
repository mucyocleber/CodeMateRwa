<?php
$page_title = 'About Us - CodeMateRwa';
require_once 'includes/header.php';
require_once 'config/database.php';

// Get stats from database
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM portfolio_projects WHERE status = 'completed'");
    $projects_count = $stmt->fetch()['count'] ?? 150;
    
    $stmt = $pdo->query("SELECT COUNT(DISTINCT client_name) as count FROM testimonials WHERE status = 'approved'");
    $clients_count = $stmt->fetch()['count'] ?? 50;
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM team_members WHERE is_active = 1");
    $team_count = $stmt->fetch()['count'] ?? 15;
} catch (Exception $e) {
    $projects_count = 150;
    $clients_count = 50;
    $team_count = 15;
}
?>

<main class="about-page">
    <!-- Tech Space Banner -->
    <section class="tech-banner">
        <div class="space-background">
            <div class="stars" id="stars"></div>
            <div class="planets">
                <div class="planet planet-1"></div>
                <div class="planet planet-2"></div>
                <div class="planet planet-3"></div>
            </div>
            <div class="tech-elements">
                <div class="circuit-line line-1"></div>
                <div class="circuit-line line-2"></div>
                <div class="floating-code">{ }</div>
                <div class="floating-code code-2">&lt;/&gt;</div>
                <div class="floating-code code-3">AI</div>
            </div>
        </div>
        <div class="container">
            <div class="banner-content animate-on-scroll" data-delay="0">
                <div class="banner-text">
                    <div class="banner-badge animate-on-scroll" data-delay="200">
                        <i class="fas fa-rocket"></i>
                        <span>About CodeMateRwa</span>
                    </div>
                    <h1 class="animate-on-scroll" data-delay="400">Transforming Rwanda's <span class="highlight">Digital Future</span></h1>
                    <p class="animate-on-scroll" data-delay="600">Rwanda's premier technology company pioneering innovative digital solutions</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern Story Section -->
    <section class="modern-story-section">
        <div class="story-background">
            <div class="floating-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
            </div>
        </div>
        <div class="container">
            <div class="story-header animate-on-scroll" data-delay="0">
                <div class="section-badge animate-on-scroll" data-delay="100">
                    <i class="fas fa-book-open"></i>
                    <span>Our Story</span>
                </div>
                <h2 class="animate-on-scroll" data-delay="200">Building Rwanda's <span class="highlight-text">Digital Future</span></h2>
            </div>
            
            <div class="story-content-grid">
                <div class="story-text animate-on-scroll" data-delay="300">
                    <div class="story-card glass-effect">
                        <div class="story-intro">
                            <p>Founded in 2019 with a vision to bridge the digital divide in Rwanda, CodeMateRwa has evolved from a passionate startup to Rwanda's premier technology company, serving over 200+ clients across East Africa.</p>
                        </div>
                        
                        <div class="story-details">
                            <p>Our journey began with a simple belief: technology should be accessible, affordable, and transformative for everyone. Starting as a small team of 3 developers in Kigali, we've grown to a diverse team of 25+ professionals including developers, designers, project managers, and community builders.</p>
                            
                            <p>Today, we're proud to be at the forefront of Rwanda's digital transformation, having delivered 150+ successful projects ranging from government healthcare systems to fintech solutions, e-learning platforms, and mobile applications that serve millions of users across the region.</p>
                            
                            <p>Our commitment extends beyond just building software - we're actively shaping Rwanda's tech ecosystem through community events, training programs, mentorship initiatives, and strategic partnerships with leading organizations like Rwanda Development Board, University of Rwanda, and Kigali Innovation City.</p>
                        </div>
                        
                        <div class="story-metrics">
                            <div class="metric animate-on-scroll" data-delay="500">
                                <div class="metric-icon">
                                    <i class="fas fa-rocket"></i>
                                </div>
                                <div class="metric-content">
                                    <h4>Innovation First</h4>
                                    <p>Cutting-edge solutions</p>
                                </div>
                            </div>
                            <div class="metric animate-on-scroll" data-delay="600">
                                <div class="metric-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="metric-content">
                                    <h4>Local Impact</h4>
                                    <p>Empowering communities</p>
                                </div>
                            </div>
                            <div class="metric animate-on-scroll" data-delay="700">
                                <div class="metric-icon">
                                    <i class="fas fa-leaf"></i>
                                </div>
                                <div class="metric-content">
                                    <h4>Sustainable Tech</h4>
                                    <p>Future-focused solutions</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="story-visuals animate-on-scroll" data-delay="400">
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
                        
                        <div class="secondary-visuals">
                            <div class="small-visual animate-on-scroll" data-delay="600">
                                <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?w=300&h=200&fit=crop" alt="Innovation" loading="lazy">
                                <div class="visual-label">
                                    <span>Innovation Hub</span>
                                </div>
                            </div>
                            <div class="small-visual animate-on-scroll" data-delay="700">
                                <img src="https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=300&h=200&fit=crop" alt="Technology" loading="lazy">
                                <div class="visual-label">
                                    <span>Tech Excellence</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Galaxy Mission & Vision -->
    <section class="galaxy-mission-vision">
        <div class="galaxy-background">
            <div class="galaxy-stars" id="galaxyStars"></div>
            <div class="galaxy-planets">
                <div class="galaxy-planet planet-mission"></div>
                <div class="galaxy-planet planet-vision"></div>
                <div class="galaxy-planet planet-small-1"></div>
                <div class="galaxy-planet planet-small-2"></div>
            </div>
            <div class="nebula-clouds">
                <div class="nebula nebula-1"></div>
                <div class="nebula nebula-2"></div>
                <div class="nebula nebula-3"></div>
            </div>
        </div>
        
        <div class="container">
            <div class="galaxy-header animate-on-scroll" data-delay="0">
                <div class="galaxy-badge">
                    <i class="fas fa-rocket"></i>
                    <span>Mission & Vision</span>
                </div>
                <h2>Guiding Our <span class="cosmic-text">Cosmic Journey</span></h2>
            </div>
            
            <div class="cosmic-grid">
                <div class="cosmic-card mission-card animate-on-scroll" data-delay="200">
                    <div class="cosmic-glow mission-glow"></div>
                    <div class="card-header">
                        <div class="cosmic-icon mission-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3>Our Mission</h3>
                    </div>
                    <div class="card-content">
                        <p>To democratize technology access across Rwanda and East Africa by delivering world-class digital solutions that empower businesses, transform communities, and drive sustainable economic growth while fostering the next generation of African tech innovators.</p>
                        <div class="mission-features">
                            <div class="feature-item">
                                <i class="fas fa-star"></i>
                                <span>Innovation</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-globe-africa"></i>
                                <span>Local Impact</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-seedling"></i>
                                <span>Sustainability</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="cosmic-card vision-card animate-on-scroll" data-delay="400">
                    <div class="cosmic-glow vision-glow"></div>
                    <div class="card-header">
                        <div class="cosmic-icon vision-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3>Our Vision</h3>
                    </div>
                    <div class="card-content">
                        <p>To establish Rwanda as the Silicon Valley of Africa by 2030, where cutting-edge technology solutions are born, world-class talent is nurtured, and digital innovation drives inclusive economic prosperity across the continent while maintaining our commitment to environmental sustainability and social impact.</p>
                        <div class="vision-features">
                            <div class="feature-item">
                                <i class="fas fa-rocket"></i>
                                <span>Tech Hub</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-chart-line"></i>
                                <span>Growth</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-users"></i>
                                <span>Humanity</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern Values Section -->
    <section class="modern-values-section">
        <div class="values-background">
            <div class="gradient-orbs">
                <div class="orb orb-1"></div>
                <div class="orb orb-2"></div>
                <div class="orb orb-3"></div>
            </div>
        </div>
        
        <div class="container">
            <div class="values-header animate-on-scroll" data-delay="0">
                <div class="modern-badge">
                    <i class="fas fa-gem"></i>
                    <span>Our Values</span>
                </div>
                <h2>What Drives Us <span class="gradient-text">Forward</span></h2>
                <p>Our core values guide every decision we make and every solution we create, shaping our journey toward excellence</p>
            </div>
            
            <div class="modern-values-grid">
                <div class="modern-value-card innovation-card animate-on-scroll" data-delay="100">
                    <div class="card-glow innovation-glow"></div>
                    <div class="value-header">
                        <div class="modern-value-icon innovation-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4>Innovation</h4>
                    </div>
                    <p>Pioneering breakthrough technologies including AI-powered healthcare systems, blockchain-based financial solutions, and IoT applications that solve complex challenges across agriculture, education, and urban development sectors</p>
                    <div class="value-accent innovation-accent"></div>
                </div>
                
                <div class="modern-value-card integrity-card animate-on-scroll" data-delay="200">
                    <div class="card-glow integrity-glow"></div>
                    <div class="value-header">
                        <div class="modern-value-icon integrity-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h4>Integrity</h4>
                    </div>
                    <p>Maintaining the highest ethical standards in data privacy, security, and business practices while fostering transparent relationships with clients, partners, and the broader tech community through open-source contributions and knowledge sharing</p>
                    <div class="value-accent integrity-accent"></div>
                </div>
                
                <div class="modern-value-card excellence-card animate-on-scroll" data-delay="300">
                    <div class="card-glow excellence-glow"></div>
                    <div class="value-header">
                        <div class="modern-value-icon excellence-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h4>Excellence</h4>
                    </div>
                    <p>Achieving 98% client satisfaction rate through rigorous quality assurance, continuous improvement processes, and our commitment to delivering solutions that not only meet but exceed international standards and best practices</p>
                    <div class="value-accent excellence-accent"></div>
                </div>
                
                <div class="modern-value-card collaboration-card animate-on-scroll" data-delay="400">
                    <div class="card-glow collaboration-glow"></div>
                    <div class="value-header">
                        <div class="modern-value-icon collaboration-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Collaboration</h4>
                    </div>
                    <p>Building strategic partnerships with government institutions, universities, international organizations, and tech companies to create a collaborative ecosystem that accelerates Rwanda's digital transformation and regional tech leadership</p>
                    <div class="value-accent collaboration-accent"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced CTA Section -->
    <section class="enhanced-cta-section">
        <div class="cta-background">
            <div class="bg-image"></div>
            <div class="bg-overlay"></div>
            <div class="floating-particles">
                <div class="particle particle-1"></div>
                <div class="particle particle-2"></div>
                <div class="particle particle-3"></div>
                <div class="particle particle-4"></div>
                <div class="particle particle-5"></div>
            </div>
        </div>
        
        <div class="container">
            <div class="enhanced-cta-content">
                <div class="cta-main animate-on-scroll" data-delay="0">
                    <div class="cta-badge animate-on-scroll" data-delay="100">
                        <i class="fas fa-rocket"></i>
                        <span>Let's Get Started</span>
                    </div>
                    <h2 class="animate-on-scroll" data-delay="200">Ready to Transform Your <span class="highlight-word">Business?</span></h2>
                    <p class="animate-on-scroll" data-delay="300">Join hundreds of satisfied clients who trust CodeMateRwa for their digital transformation journey. Let's build something amazing together and take your business to the next level.</p>
                    
                    <div class="cta-features animate-on-scroll" data-delay="400">
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Free Consultation</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-clock"></i>
                            <span>24/7 Support</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>100% Satisfaction</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-award"></i>
                            <span>Expert Team</span>
                        </div>
                    </div>
                </div>
                
                <div class="cta-sidebar animate-on-scroll" data-delay="500">
                    <div class="contact-card">
                        <div class="contact-header">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-info">
                                <h4>Call Us Now</h4>
                                <p>+250 791 291 980</p>
                            </div>
                        </div>
                        
                        <div class="contact-header">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-info">
                                <h4>Email Us</h4>
                                <p>codematerwa@gmail.com</p>
                            </div>
                        </div>
                        
                        <div class="contact-header">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-info">
                                <h4>Visit Us</h4>
                                <p>Kigali Innovation City, Rwanda</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="enhanced-cta-actions animate-on-scroll" data-delay="600">
                <a href="contact.php" class="enhanced-btn-primary">
                    <i class="fas fa-rocket"></i>
                    <span>Start Your Project</span>
                    <div class="btn-glow"></div>
                </a>
                <a href="services.php" class="enhanced-btn-secondary">
                    <i class="fas fa-grid-3x3"></i>
                    <span>View Our Services</span>
                </a>
                <a href="tel:+250791291980" class="enhanced-btn-call">
                    <i class="fas fa-phone"></i>
                    <span>Call Now</span>
                </a>
            </div>
            
            <div class="trust-indicators animate-on-scroll" data-delay="700">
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

<style>
.about-page {
    background: #ffffff;
    color: #1a202c;
}

body.dark .about-page {
    background: #0f172a;
    color: #f1f5f9;
}

/* Tech Space Banner */
.tech-banner {
    position: relative;
    padding: 50px 0;
    background: radial-gradient(ellipse at center, #1a1a2e 0%, #16213e 50%, #0f0f23 100%);
    color: white;
    overflow: hidden;
}

body.dark .tech-banner {
    background: radial-gradient(ellipse at center, #000011 0%, #0a0a1a 50%, #000000 100%);
}

.space-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
}

.stars {
    position: absolute;
    width: 100%;
    height: 100%;
}

.star {
    position: absolute;
    width: 2px;
    height: 2px;
    background: white;
    border-radius: 50%;
    animation: twinkle 3s infinite;
}

.planets {
    position: absolute;
    width: 100%;
    height: 100%;
}

.planet {
    position: absolute;
    border-radius: 50%;
    opacity: 0.6;
}

.planet-1 {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    top: 20%;
    right: 10%;
    animation: float 6s ease-in-out infinite;
}

.planet-2 {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #f093fb, #f5576c);
    top: 60%;
    left: 5%;
    animation: float 8s ease-in-out infinite reverse;
}

.planet-3 {
    width: 30px;
    height: 30px;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    top: 40%;
    right: 30%;
    animation: float 10s ease-in-out infinite;
}

.tech-elements {
    position: absolute;
    width: 100%;
    height: 100%;
}

.circuit-line {
    position: absolute;
    background: linear-gradient(90deg, transparent, #00f2fe, transparent);
    height: 1px;
    animation: circuit-flow 4s linear infinite;
}

.line-1 {
    top: 30%;
    width: 200px;
    left: 20%;
}

.line-2 {
    top: 70%;
    width: 150px;
    right: 15%;
    animation-delay: 2s;
}

.floating-code {
    position: absolute;
    color: #00f2fe;
    font-family: 'Courier New', monospace;
    font-weight: bold;
    animation: code-float 5s ease-in-out infinite;
    opacity: 0.7;
}

.floating-code {
    top: 25%;
    left: 15%;
    font-size: 18px;
}

.code-2 {
    top: 65%;
    right: 20%;
    font-size: 16px;
    animation-delay: 1s;
}

.code-3 {
    top: 45%;
    left: 70%;
    font-size: 14px;
    animation-delay: 3s;
}

@keyframes twinkle {
    0%, 100% { opacity: 0.3; transform: scale(1); }
    50% { opacity: 1; transform: scale(1.2); }
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

@keyframes circuit-flow {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(300%); }
}

@keyframes code-float {
    0%, 100% { transform: translateY(0px); opacity: 0.7; }
    50% { transform: translateY(-10px); opacity: 1; }
}

.banner-content {
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
}

.banner-text {
    width: 100%;
}

.banner-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(0, 242, 254, 0.2);
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 16px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(0, 242, 254, 0.3);
}

.banner-text h1 {
    font-size: 36px;
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 16px;
}

.highlight {
    background: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.banner-text p {
    font-size: 18px;
    opacity: 0.9;
    line-height: 1.6;
    margin: 0 auto;
    max-width: 600px;
}

/* Modern Story Section */
.modern-story-section {
    position: relative;
    padding: 120px 0;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    overflow: hidden;
}

body.dark .modern-story-section {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
}

.story-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
}

.floating-shapes {
    position: absolute;
    width: 100%;
    height: 100%;
}

.shape {
    position: absolute;
    border-radius: 50%;
    opacity: 0.1;
    animation: float-shape 8s ease-in-out infinite;
}

.shape-1 {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    top: 20%;
    left: 10%;
    animation-delay: 0s;
}

.shape-2 {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #10b981, #059669);
    top: 60%;
    right: 15%;
    animation-delay: 2s;
}

.shape-3 {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    bottom: 30%;
    left: 70%;
    animation-delay: 4s;
}

@keyframes float-shape {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-30px) rotate(180deg); }
}

.story-header {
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
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 24px;
    border: 1px solid rgba(59, 130, 246, 0.2);
    backdrop-filter: blur(10px);
}

body.dark .section-badge {
    background: rgba(59, 130, 246, 0.2);
    border-color: rgba(59, 130, 246, 0.3);
}

.story-header h2 {
    font-size: 48px;
    font-weight: 800;
    color: #1a202c;
    line-height: 1.2;
}

body.dark .story-header h2 {
    color: #f1f5f9;
}

.highlight-text {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.story-content-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: start;
}

.story-card {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 24px;
    padding: 40px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

body.dark .story-card {
    background: rgba(30, 41, 59, 0.9);
    border-color: rgba(51, 65, 85, 0.3);
}

.story-intro p {
    font-size: 20px;
    font-weight: 600;
    color: #1a202c;
    line-height: 1.6;
    margin-bottom: 24px;
}

body.dark .story-intro p {
    color: #f1f5f9;
}

.story-details p {
    font-size: 16px;
    color: #64748b;
    line-height: 1.7;
    margin-bottom: 32px;
}

body.dark .story-details p {
    color: #94a3b8;
}

.story-metrics {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.metric {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px;
    background: rgba(59, 130, 246, 0.05);
    border-radius: 16px;
    border: 1px solid rgba(59, 130, 246, 0.1);
    transition: all 0.3s ease;
}

body.dark .metric {
    background: rgba(59, 130, 246, 0.1);
    border-color: rgba(59, 130, 246, 0.2);
}

.metric:hover {
    transform: translateX(8px);
    background: rgba(59, 130, 246, 0.1);
}

.metric-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
}

.metric-content h4 {
    font-size: 16px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 4px;
}

body.dark .metric-content h4 {
    color: #f1f5f9;
}

.metric-content p {
    font-size: 14px;
    color: #64748b;
    margin: 0;
}

body.dark .metric-content p {
    color: #94a3b8;
}

.visual-grid {
    display: grid;
    grid-template-rows: 1fr auto;
    gap: 20px;
    height: 100%;
}

.main-visual {
    position: relative;
}

.image-card {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    transition: transform 0.3s ease;
}

.image-card:hover {
    transform: translateY(-8px);
}

.image-card img {
    width: 100%;
    height: 350px;
    object-fit: cover;
}

.image-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
    padding: 30px 24px 24px;
    color: white;
}

.overlay-content h4 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 6px;
}

.overlay-content p {
    font-size: 14px;
    opacity: 0.9;
    margin: 0;
}

.secondary-visuals {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.small-visual {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.small-visual:hover {
    transform: scale(1.05);
}

.small-visual img {
    width: 100%;
    height: 120px;
    object-fit: cover;
}

.visual-label {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(0, 0, 0, 0.7);
    padding: 8px 12px;
    color: white;
}

.visual-label span {
    font-size: 12px;
    font-weight: 600;
}

/* Galaxy Mission & Vision */
.galaxy-mission-vision {
    position: relative;
    padding: 120px 0;
    background: radial-gradient(ellipse at center, #0a0e27 0%, #16213e 30%, #0f0f23 70%, #000000 100%);
    color: white;
    overflow: hidden;
}

body.dark .galaxy-mission-vision {
    background: radial-gradient(ellipse at center, #000000 0%, #0a0a1a 30%, #000011 70%, #000000 100%);
}

.galaxy-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
}

.galaxy-stars {
    position: absolute;
    width: 100%;
    height: 100%;
}

.galaxy-star {
    position: absolute;
    background: white;
    border-radius: 50%;
    animation: galaxy-twinkle 4s infinite;
}

@keyframes galaxy-twinkle {
    0%, 100% { opacity: 0.3; transform: scale(1); }
    50% { opacity: 1; transform: scale(1.5); }
}

.galaxy-planets {
    position: absolute;
    width: 100%;
    height: 100%;
}

.galaxy-planet {
    position: absolute;
    border-radius: 50%;
    opacity: 0.7;
}

.planet-mission {
    width: 120px;
    height: 120px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    top: 15%;
    left: 5%;
    animation: planet-orbit 20s linear infinite;
    box-shadow: 0 0 50px rgba(59, 130, 246, 0.3);
}

.planet-vision {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    top: 60%;
    right: 8%;
    animation: planet-orbit 25s linear infinite reverse;
    box-shadow: 0 0 40px rgba(139, 92, 246, 0.3);
}

.planet-small-1 {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #10b981, #059669);
    top: 30%;
    right: 20%;
    animation: planet-orbit 15s linear infinite;
}

.planet-small-2 {
    width: 30px;
    height: 30px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    bottom: 20%;
    left: 15%;
    animation: planet-orbit 18s linear infinite reverse;
}

@keyframes planet-orbit {
    0% { transform: rotate(0deg) translateX(20px) rotate(0deg); }
    100% { transform: rotate(360deg) translateX(20px) rotate(-360deg); }
}

.nebula-clouds {
    position: absolute;
    width: 100%;
    height: 100%;
}

.nebula {
    position: absolute;
    border-radius: 50%;
    filter: blur(40px);
    opacity: 0.2;
    animation: nebula-drift 30s ease-in-out infinite;
}

.nebula-1 {
    width: 200px;
    height: 200px;
    background: radial-gradient(circle, #3b82f6, transparent);
    top: 20%;
    left: 30%;
}

.nebula-2 {
    width: 150px;
    height: 150px;
    background: radial-gradient(circle, #8b5cf6, transparent);
    bottom: 30%;
    right: 25%;
    animation-delay: 10s;
}

.nebula-3 {
    width: 100px;
    height: 100px;
    background: radial-gradient(circle, #10b981, transparent);
    top: 50%;
    left: 60%;
    animation-delay: 20s;
}

@keyframes nebula-drift {
    0%, 100% { transform: translate(0, 0) scale(1); }
    33% { transform: translate(30px, -20px) scale(1.1); }
    66% { transform: translate(-20px, 30px) scale(0.9); }
}

.galaxy-header {
    text-align: center;
    margin-bottom: 80px;
}

.galaxy-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
    padding: 12px 24px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 24px;
    border: 1px solid rgba(59, 130, 246, 0.3);
    backdrop-filter: blur(10px);
    box-shadow: 0 0 20px rgba(59, 130, 246, 0.2);
}

.galaxy-header h2 {
    font-size: 48px;
    font-weight: 800;
    color: white;
    line-height: 1.2;
}

.cosmic-text {
    background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #34d399 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: cosmic-glow 3s ease-in-out infinite;
}

@keyframes cosmic-glow {
    0%, 100% { filter: brightness(1); }
    50% { filter: brightness(1.2); }
}

.cosmic-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    max-width: 1200px;
    margin: 0 auto;
}

.cosmic-card {
    position: relative;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 24px;
    padding: 40px;
    transition: all 0.4s ease;
    overflow: hidden;
}

.cosmic-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, transparent, rgba(255, 255, 255, 0.1), transparent);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.cosmic-card:hover::before {
    opacity: 1;
}

.cosmic-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
}

.cosmic-glow {
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    opacity: 0;
    transition: opacity 0.4s ease;
    pointer-events: none;
}

.mission-glow {
    background: radial-gradient(circle, rgba(59, 130, 246, 0.3), transparent 70%);
}

.vision-glow {
    background: radial-gradient(circle, rgba(139, 92, 246, 0.3), transparent 70%);
}

.cosmic-card:hover .cosmic-glow {
    opacity: 1;
}

.card-header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 24px;
}

.cosmic-icon {
    width: 70px;
    height: 70px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 28px;
    position: relative;
    overflow: hidden;
}

.mission-icon {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    box-shadow: 0 0 30px rgba(59, 130, 246, 0.4);
}

.vision-icon {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    box-shadow: 0 0 30px rgba(139, 92, 246, 0.4);
}

.card-header h3 {
    font-size: 28px;
    font-weight: 700;
    color: white;
    margin: 0;
}

.card-content p {
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.7;
    font-size: 16px;
    margin-bottom: 32px;
}

.mission-features,
.vision-features {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.1);
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.feature-item i {
    color: #60a5fa;
    font-size: 12px;
}

/* Modern Values Section */
.modern-values-section {
    position: relative;
    padding: 120px 0;
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    overflow: hidden;
}

body.dark .modern-values-section {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
}

.values-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
}

.gradient-orbs {
    position: absolute;
    width: 100%;
    height: 100%;
}

.orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(60px);
    opacity: 0.3;
    animation: orb-float 20s ease-in-out infinite;
}

.orb-1 {
    width: 300px;
    height: 300px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    top: 10%;
    left: 10%;
}

.orb-2 {
    width: 200px;
    height: 200px;
    background: linear-gradient(135deg, #10b981, #059669);
    top: 60%;
    right: 15%;
    animation-delay: 7s;
}

.orb-3 {
    width: 150px;
    height: 150px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    bottom: 20%;
    left: 60%;
    animation-delay: 14s;
}

@keyframes orb-float {
    0%, 100% { transform: translate(0, 0) scale(1); }
    33% { transform: translate(50px, -30px) scale(1.1); }
    66% { transform: translate(-30px, 50px) scale(0.9); }
}

.values-header {
    text-align: center;
    margin-bottom: 80px;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
}

.modern-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 12px 24px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 24px;
    border: 1px solid rgba(59, 130, 246, 0.2);
    backdrop-filter: blur(10px);
}

body.dark .modern-badge {
    background: rgba(59, 130, 246, 0.2);
    border-color: rgba(59, 130, 246, 0.3);
}

.values-header h2 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 20px;
    color: #1a202c;
    line-height: 1.2;
}

body.dark .values-header h2 {
    color: #f1f5f9;
}

.gradient-text {
    background: linear-gradient(135deg, #3b82f6 0%, #10b981 50%, #f59e0b 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.values-header p {
    color: #64748b;
    font-size: 18px;
    line-height: 1.7;
}

body.dark .values-header p {
    color: #94a3b8;
}

.modern-values-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 30px;
    max-width: 1000px;
    margin: 0 auto;
}

.modern-value-card {
    position: relative;
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 24px;
    padding: 40px 30px;
    text-align: center;
    transition: all 0.4s ease;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

body.dark .modern-value-card {
    background: rgba(30, 41, 59, 0.8);
    border-color: rgba(51, 65, 85, 0.3);
}

.modern-value-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
}

.card-glow {
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    opacity: 0;
    transition: opacity 0.4s ease;
    pointer-events: none;
}

.innovation-glow {
    background: radial-gradient(circle, rgba(59, 130, 246, 0.2), transparent 70%);
}

.integrity-glow {
    background: radial-gradient(circle, rgba(16, 185, 129, 0.2), transparent 70%);
}

.excellence-glow {
    background: radial-gradient(circle, rgba(245, 158, 11, 0.2), transparent 70%);
}

.collaboration-glow {
    background: radial-gradient(circle, rgba(139, 92, 246, 0.2), transparent 70%);
}

.modern-value-card:hover .card-glow {
    opacity: 1;
}

.value-header {
    margin-bottom: 20px;
}

.modern-value-icon {
    width: 80px;
    height: 80px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: white;
    font-size: 32px;
    position: relative;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.innovation-icon {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
}

.integrity-icon {
    background: linear-gradient(135deg, #10b981, #059669);
}

.excellence-icon {
    background: linear-gradient(135deg, #f59e0b, #d97706);
}

.collaboration-icon {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
}

.value-header h4 {
    font-size: 24px;
    font-weight: 700;
    color: #1a202c;
    margin: 0;
}

body.dark .value-header h4 {
    color: #f1f5f9;
}

.modern-value-card p {
    color: #64748b;
    line-height: 1.7;
    font-size: 16px;
    margin-bottom: 20px;
}

body.dark .modern-value-card p {
    color: #94a3b8;
}

.value-accent {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 4px;
    border-radius: 0 0 24px 24px;
}

.innovation-accent {
    background: linear-gradient(90deg, #3b82f6, #1d4ed8);
}

.integrity-accent {
    background: linear-gradient(90deg, #10b981, #059669);
}

.excellence-accent {
    background: linear-gradient(90deg, #f59e0b, #d97706);
}

.collaboration-accent {
    background: linear-gradient(90deg, #8b5cf6, #7c3aed);
}

/* Enhanced CTA Section */
.enhanced-cta-section {
    position: relative;
    padding: 120px 0;
    color: white;
    overflow: hidden;
}

.cta-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.bg-image {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=1920&h=1080&fit=crop');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
}

.bg-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.9) 0%, rgba(139, 92, 246, 0.8) 50%, rgba(16, 185, 129, 0.9) 100%);
}

.floating-particles {
    position: absolute;
    width: 100%;
    height: 100%;
    pointer-events: none;
}

.particle {
    position: absolute;
    width: 6px;
    height: 6px;
    background: rgba(255, 255, 255, 0.6);
    border-radius: 50%;
    animation: particle-float 8s ease-in-out infinite;
}

.particle-1 {
    top: 20%;
    left: 10%;
    animation-delay: 0s;
}

.particle-2 {
    top: 60%;
    right: 15%;
    animation-delay: 2s;
}

.particle-3 {
    bottom: 30%;
    left: 20%;
    animation-delay: 4s;
}

.particle-4 {
    top: 40%;
    right: 30%;
    animation-delay: 6s;
}

.particle-5 {
    bottom: 20%;
    right: 10%;
    animation-delay: 1s;
}

@keyframes particle-float {
    0%, 100% { transform: translateY(0px) scale(1); opacity: 0.6; }
    50% { transform: translateY(-30px) scale(1.2); opacity: 1; }
}

.enhanced-cta-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 60px;
    align-items: start;
    margin-bottom: 60px;
    position: relative;
    z-index: 2;
}

.cta-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 10px 20px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 24px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.cta-main h2 {
    font-size: 52px;
    font-weight: 800;
    margin-bottom: 24px;
    line-height: 1.1;
}

.highlight-word {
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.cta-main p {
    font-size: 20px;
    opacity: 0.95;
    margin-bottom: 32px;
    line-height: 1.7;
    max-width: 600px;
}

.cta-features {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
    margin-bottom: 40px;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(255, 255, 255, 0.1);
    padding: 12px 16px;
    border-radius: 12px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    font-weight: 500;
}

.feature-item i {
    color: #fbbf24;
    font-size: 16px;
}

.contact-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.contact-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 24px;
}

.contact-header:last-child {
    margin-bottom: 0;
}

.contact-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
}

.contact-info h4 {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 4px;
    color: white;
}

.contact-info p {
    font-size: 14px;
    opacity: 0.9;
    margin: 0;
    color: rgba(255, 255, 255, 0.9);
}

.enhanced-cta-actions {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 60px;
    position: relative;
    z-index: 2;
}

.enhanced-btn-primary,
.enhanced-btn-secondary,
.enhanced-btn-call {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 18px 32px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.enhanced-btn-primary {
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    color: white;
    box-shadow: 0 10px 30px rgba(251, 191, 36, 0.3);
}

.enhanced-btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(251, 191, 36, 0.4);
}

.btn-glow {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.6s ease;
}

.enhanced-btn-primary:hover .btn-glow {
    left: 100%;
}

.enhanced-btn-secondary {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border: 2px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
}

.enhanced-btn-secondary:hover {
    background: rgba(255, 255, 255, 0.2);
    border-color: rgba(255, 255, 255, 0.5);
    transform: translateY(-3px);
}

.enhanced-btn-call {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
}

.enhanced-btn-call:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(16, 185, 129, 0.4);
}

.trust-indicators {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    text-align: center;
    position: relative;
    z-index: 2;
}

.trust-item {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    padding: 24px 16px;
    transition: transform 0.3s ease;
}

.trust-item:hover {
    transform: translateY(-5px);
}

.trust-number {
    font-size: 32px;
    font-weight: 800;
    color: #fbbf24;
    margin-bottom: 8px;
}

.trust-label {
    font-size: 14px;
    opacity: 0.9;
    font-weight: 500;
}

/* Scroll Animations */
.animate-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.animate-on-scroll.animated {
    opacity: 1;
    transform: translateY(0);
}

.animate-on-scroll.slide-left {
    transform: translateX(-30px);
}

.animate-on-scroll.slide-right {
    transform: translateX(30px);
}

.animate-on-scroll.slide-left.animated,
.animate-on-scroll.slide-right.animated {
    transform: translateX(0);
}

.animate-on-scroll.fade-in {
    transform: none;
}

.animate-on-scroll.scale-up {
    transform: scale(0.9);
}

.animate-on-scroll.scale-up.animated {
    transform: scale(1);
}

/* Responsive */
@media (max-width: 768px) {
    .tech-banner {
        padding: 30px 0;
    }
    
    .banner-text h1 {
        font-size: 28px;
    }
    
    .banner-text p {
        font-size: 16px;
    }
    
    .planet-1, .planet-2, .planet-3 {
        display: none;
    }
    
    .story-content-grid,
    .cosmic-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .galaxy-header h2 {
        font-size: 36px;
    }
    
    .card-header {
        flex-direction: column;
        text-align: center;
        gap: 16px;
    }
    
    .mission-features,
    .vision-features {
        justify-content: center;
    }
    
    .story-header h2 {
        font-size: 36px;
    }
    
    .secondary-visuals {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    
    .modern-values-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .values-header h2 {
        font-size: 36px;
    }
    
    .modern-value-card {
        padding: 30px 20px;
    }
    
    .modern-value-icon {
        width: 60px;
        height: 60px;
        font-size: 24px;
    }
    
    .value-header h4 {
        font-size: 20px;
    }
    
    .modern-value-card p {
        font-size: 14px;
    }
    
    .enhanced-cta-content {
        grid-template-columns: 1fr;
        gap: 40px;
        text-align: center;
    }
    
    .cta-main h2 {
        font-size: 36px;
    }
    
    .cta-features {
        grid-template-columns: 1fr;
    }
    
    .enhanced-cta-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .enhanced-btn-primary,
    .enhanced-btn-secondary,
    .enhanced-btn-call {
        width: 100%;
        max-width: 280px;
        justify-content: center;
    }
    
    .trust-indicators {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .bg-image {
        background-attachment: scroll;
    }
}

@media (max-width: 480px) {
    .tech-banner {
        padding: 25px 0;
    }
    
    .banner-text h1 {
        font-size: 24px;
    }
    
    .banner-text p {
        font-size: 15px;
    }
    
    .floating-code, .circuit-line {
        display: none;
    }
    
    .galaxy-planets .galaxy-planet {
        display: none;
    }
    
    .nebula-clouds {
        display: none;
    }
    
    .section-header h2,
    .story-content h2,
    .cta-text h2 {
        font-size: 24px;
    }
}
</style>



<script>
// Generate stars and tech elements
document.addEventListener('DOMContentLoaded', function() {
    const starsContainer = document.getElementById('stars');
    const starCount = 80;
    
    // Generate stars
    for (let i = 0; i < starCount; i++) {
        const star = document.createElement('div');
        star.className = 'star';
        star.style.left = Math.random() * 100 + '%';
        star.style.top = Math.random() * 100 + '%';
        star.style.animationDelay = Math.random() * 3 + 's';
        star.style.animationDuration = (Math.random() * 2 + 2) + 's';
        
        const size = Math.random() * 2 + 1;
        star.style.width = size + 'px';
        star.style.height = size + 'px';
        
        starsContainer.appendChild(star);
    }
    
    // Generate galaxy stars
    const galaxyStarsContainer = document.getElementById('galaxyStars');
    if (galaxyStarsContainer) {
        const galaxyStarCount = 150;
        
        for (let i = 0; i < galaxyStarCount; i++) {
            const star = document.createElement('div');
            star.className = 'galaxy-star';
            star.style.left = Math.random() * 100 + '%';
            star.style.top = Math.random() * 100 + '%';
            star.style.animationDelay = Math.random() * 4 + 's';
            star.style.animationDuration = (Math.random() * 3 + 3) + 's';
            
            const size = Math.random() * 3 + 1;
            star.style.width = size + 'px';
            star.style.height = size + 'px';
            
            galaxyStarsContainer.appendChild(star);
        }
    }
    
    // Scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = entry.target.dataset.delay || 0;
                setTimeout(() => {
                    entry.target.classList.add('animated');
                }, delay);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe all elements with animate-on-scroll class
    document.querySelectorAll('.animate-on-scroll').forEach(el => {
        observer.observe(el);
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>