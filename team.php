<?php
$page_title = 'Our Team - CodeMateRwa';
require_once 'includes/header.php';
require_once 'config/database.php';

// Fetch team members from database
try {
    $stmt = $pdo->query("SELECT 
        full_name, 
        position, 
        bio, 
        avatar, 
        skills, 
        github_url, 
        linkedin_url, 
        twitter_url, 
        portfolio_url,
        sort_order 
        FROM team_members 
        WHERE is_active = 1 
        ORDER BY sort_order ASC, id ASC");
    $team_members = $stmt->fetchAll();
    
    // Get team statistics
    $stmt = $pdo->query("SELECT COUNT(*) as total_members FROM team_members WHERE is_active = 1");
    $total_members = $stmt->fetch()['total_members'] ?? 0;
    
    $stmt = $pdo->query("SELECT COUNT(DISTINCT client_name) as total_projects FROM testimonials WHERE status = 'approved'");
    $total_projects = $stmt->fetch()['total_projects'] ?? 0;
    
} catch (Exception $e) {
    $team_members = [];
    $total_members = 0;
    $total_projects = 0;
}
?>

<main class="team-page">
    <!-- Team Hero Section -->
    <section class="team-hero">
        <div class="hero-background">
            <div class="galaxy-space"></div>
            <div class="space-overlay"></div>
        </div>
        <div class="container">
            <div class="hero-content animate-on-scroll">
                <div class="hero-badge">
                    <i class="fas fa-users"></i>
                    <span>Meet Our Team</span>
                </div>
                <h1>The Minds Behind <span class="highlight">CodeMateRwa</span></h1>
                <p>Our diverse team of passionate professionals is dedicated to transforming Rwanda's digital landscape through innovation, collaboration, and excellence.</p>
                
                <div class="team-stats">
                    <div class="stat-item">
                        <div class="stat-number"><?= $total_members ?>+</div>
                        <div class="stat-label">Team Members</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">5+</div>
                        <div class="stat-label">Years Experience</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Client Satisfaction</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Members Grid -->
    <section class="team-members-section">
        <div class="container">
            <div class="section-header animate-on-scroll">
                <div class="section-badge">
                    <i class="fas fa-star"></i>
                    <span>Our Experts</span>
                </div>
                <h2>Meet the <span class="highlight-text">Innovators</span></h2>
                <p>Each team member brings unique expertise and passion to drive our mission forward</p>
            </div>
            
            <div class="team-grid">
                <?php if (!empty($team_members)): ?>
                    <?php foreach ($team_members as $index => $member): ?>
                        <div class="team-card animate-on-scroll" data-delay="<?= $index * 100 ?>">
                            <div class="card-background"></div>
                            <div class="member-avatar">
                                <?php if (!empty($member['avatar'])): ?>
                                    <img src="uploads/team/<?= htmlspecialchars($member['avatar']) ?>" alt="<?= htmlspecialchars($member['full_name']) ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="avatar-placeholder">
                                        <span><?= htmlspecialchars(substr($member['full_name'], 0, 2)) ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="avatar-overlay">
                                    <div class="social-links">
                                        <?php if (!empty($member['github_url'])): ?>
                                            <a href="<?= htmlspecialchars($member['github_url']) ?>" target="_blank" class="social-link github">
                                                <i class="fab fa-github"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (!empty($member['linkedin_url'])): ?>
                                            <a href="<?= htmlspecialchars($member['linkedin_url']) ?>" target="_blank" class="social-link linkedin">
                                                <i class="fab fa-linkedin"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (!empty($member['twitter_url'])): ?>
                                            <a href="<?= htmlspecialchars($member['twitter_url']) ?>" target="_blank" class="social-link twitter">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (!empty($member['portfolio_url'])): ?>
                                            <a href="<?= htmlspecialchars($member['portfolio_url']) ?>" target="_blank" class="social-link portfolio">
                                                <i class="fas fa-globe"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="member-info">
                                <h3><?= htmlspecialchars($member['full_name']) ?></h3>
                                <p class="member-position"><?= htmlspecialchars($member['position']) ?></p>
                                <p class="member-bio"><?= htmlspecialchars($member['bio'] ?? 'Passionate professional dedicated to excellence and innovation.') ?></p>
                                
                                <?php if (!empty($member['skills'])): ?>
                                    <div class="member-skills">
                                        <?php 
                                        $skills = is_string($member['skills']) ? explode(',', $member['skills']) : (is_array($member['skills']) ? $member['skills'] : []);
                                        foreach (array_slice($skills, 0, 4) as $skill): 
                                        ?>
                                            <span class="skill-tag"><?= htmlspecialchars(trim($skill)) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback team members -->
                    <div class="team-card animate-on-scroll">
                        <div class="card-background"></div>
                        <div class="member-avatar">
                            <div class="avatar-placeholder">
                                <span>JC</span>
                            </div>
                        </div>
                        <div class="member-info">
                            <h3>Jean Claude Niyonzima</h3>
                            <p class="member-position">Founder & CEO</p>
                            <p class="member-bio">Visionary leader with 8+ years in software development and tech entrepreneurship.</p>
                            <div class="member-skills">
                                <span class="skill-tag">Leadership</span>
                                <span class="skill-tag">Full-stack</span>
                                <span class="skill-tag">Strategy</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="team-card animate-on-scroll" data-delay="100">
                        <div class="card-background"></div>
                        <div class="member-avatar">
                            <div class="avatar-placeholder">
                                <span>MU</span>
                            </div>
                        </div>
                        <div class="member-info">
                            <h3>Marie Uwimana</h3>
                            <p class="member-position">Chief Technology Officer</p>
                            <p class="member-bio">Tech innovator specializing in scalable architectures and emerging technologies.</p>
                            <div class="member-skills">
                                <span class="skill-tag">Architecture</span>
                                <span class="skill-tag">Cloud</span>
                                <span class="skill-tag">AI/ML</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="team-card animate-on-scroll" data-delay="200">
                        <div class="card-background"></div>
                        <div class="member-avatar">
                            <div class="avatar-placeholder">
                                <span>PH</span>
                            </div>
                        </div>
                        <div class="member-info">
                            <h3>Patrick Habimana</h3>
                            <p class="member-position">Community Manager</p>
                            <p class="member-bio">Community builder focused on creating inclusive spaces for tech growth.</p>
                            <div class="member-skills">
                                <span class="skill-tag">Community</span>
                                <span class="skill-tag">Events</span>
                                <span class="skill-tag">Content</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="team-card animate-on-scroll" data-delay="300">
                        <div class="card-background"></div>
                        <div class="member-avatar">
                            <div class="avatar-placeholder">
                                <span>SM</span>
                            </div>
                        </div>
                        <div class="member-info">
                            <h3>Sarah Mukamana</h3>
                            <p class="member-position">Lead UI/UX Designer</p>
                            <p class="member-bio">Creative designer with expertise in user-centered design and digital products.</p>
                            <div class="member-skills">
                                <span class="skill-tag">UI/UX</span>
                                <span class="skill-tag">Research</span>
                                <span class="skill-tag">Prototyping</span>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Join Team CTA -->
    <section class="join-team-section">
        <div class="cta-background">
            <div class="gradient-overlay"></div>
        </div>
        <div class="container">
            <div class="join-team-content animate-on-scroll">
                <div class="cta-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h2>Join Our <span class="highlight">Amazing Team</span></h2>
                <p>We're always looking for talented, passionate individuals who want to make a difference in Rwanda's tech ecosystem. Join us in building the future of technology in Africa.</p>
                
                <div class="cta-features">
                    <div class="feature-item">
                        <i class="fas fa-chart-line"></i>
                        <span>Career Growth</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-users"></i>
                        <span>Collaborative Culture</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-lightbulb"></i>
                        <span>Innovation Focus</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-globe-africa"></i>
                        <span>Impact in Africa</span>
                    </div>
                </div>
                
                <div class="cta-actions">
                    <a href="careers.php" class="btn-primary-modern">
                        <i class="fas fa-briefcase"></i>
                        <span>View Open Positions</span>
                    </a>
                    <a href="contact.php" class="btn-secondary-modern">
                        <i class="fas fa-envelope"></i>
                        <span>Get In Touch</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.team-page {
    background: #ffffff;
    color: #1a202c;
}

body.dark .team-page {
    background: #0f172a;
    color: #f1f5f9;
}

/* Team Hero Section */
.team-hero {
    position: relative;
    padding: 120px 0 80px;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    overflow: hidden;
}

body.dark .team-hero {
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

.galaxy-space {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(ellipse at center, #1e3a8a 0%, #1e1b4b 50%, #0f0f23 100%);
    animation: galaxyPulse 8s ease-in-out infinite;
}

.galaxy-space::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        radial-gradient(2px 2px at 20px 30px, #fff, transparent),
        radial-gradient(2px 2px at 40px 70px, rgba(255,255,255,0.8), transparent),
        radial-gradient(1px 1px at 90px 40px, #fff, transparent),
        radial-gradient(1px 1px at 130px 80px, rgba(255,255,255,0.6), transparent),
        radial-gradient(2px 2px at 160px 30px, #fff, transparent);
    background-repeat: repeat;
    background-size: 200px 100px;
    animation: starsMove 20s linear infinite;
}

.galaxy-space::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, transparent 30%, rgba(59, 130, 246, 0.1) 50%, transparent 70%);
    animation: cosmicWave 6s ease-in-out infinite;
}

body.dark .galaxy-space {
    background: radial-gradient(ellipse at center, #0f172a 0%, #1e293b 50%, #020617 100%);
}

body.dark .galaxy-space::before {
    background-image: 
        radial-gradient(2px 2px at 20px 30px, #60a5fa, transparent),
        radial-gradient(2px 2px at 40px 70px, rgba(96,165,250,0.8), transparent),
        radial-gradient(1px 1px at 90px 40px, #60a5fa, transparent),
        radial-gradient(1px 1px at 130px 80px, rgba(96,165,250,0.6), transparent),
        radial-gradient(2px 2px at 160px 30px, #60a5fa, transparent);
}

.space-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.3) 0%, rgba(139, 92, 246, 0.3) 100%);
    z-index: 1;
}

body.dark .space-overlay {
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.7) 0%, rgba(30, 41, 59, 0.7) 100%);
}

@keyframes galaxyPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

@keyframes starsMove {
    0% { transform: translateX(0); }
    100% { transform: translateX(-200px); }
}

@keyframes cosmicWave {
    0%, 100% { opacity: 0.3; transform: translateX(-100%); }
    50% { opacity: 0.6; transform: translateX(100%); }
}

.floating-elements {
    position: absolute;
    width: 100%;
    height: 100%;
}

.element {
    position: absolute;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
    animation: float 8s ease-in-out infinite;
}

.element-1 {
    width: 200px;
    height: 200px;
    top: 20%;
    right: 10%;
    animation-delay: 0s;
}

.element-2 {
    width: 150px;
    height: 150px;
    bottom: 20%;
    left: 15%;
    animation-delay: 3s;
}

.element-3 {
    width: 100px;
    height: 100px;
    top: 50%;
    left: 50%;
    animation-delay: 6s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    33% { transform: translateY(-20px) rotate(120deg); }
    66% { transform: translateY(10px) rotate(240deg); }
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

.team-stats {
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

/* Team Members Section */
.team-members-section {
    padding: 120px 0;
    background: white;
}

body.dark .team-members-section {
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

.team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
}

.team-card {
    position: relative;
    background: white;
    border-radius: 24px;
    padding: 30px;
    text-align: center;
    transition: all 0.4s ease;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
    opacity: 0;
    transform: translateY(30px);
    overflow: hidden;
}

.team-card.animate {
    opacity: 1;
    transform: translateY(0);
}

body.dark .team-card {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

.team-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
    border-color: #3b82f6;
}

body.dark .team-card:hover {
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    border-color: #60a5fa;
}

.card-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #3b82f6, #8b5cf6, #10b981);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.team-card:hover .card-background {
    opacity: 1;
}

.member-avatar {
    position: relative;
    width: 120px;
    height: 120px;
    margin: 0 auto 24px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid #e2e8f0;
    transition: all 0.3s ease;
}

body.dark .member-avatar {
    border-color: #334155;
}

.team-card:hover .member-avatar {
    border-color: #3b82f6;
    transform: scale(1.05);
}

.member-avatar img {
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
    font-size: 32px;
    font-weight: 700;
}

.avatar-overlay {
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

.member-avatar:hover .avatar-overlay {
    opacity: 1;
}

.social-links {
    display: flex;
    gap: 12px;
}

.social-link {
    width: 36px;
    height: 36px;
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

.social-link:hover {
    background: #3b82f6;
    transform: scale(1.1);
}

.member-info h3 {
    font-size: 24px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 8px;
}

body.dark .member-info h3 {
    color: #f1f5f9;
}

.member-position {
    color: #3b82f6;
    font-weight: 600;
    font-size: 16px;
    margin-bottom: 16px;
}

body.dark .member-position {
    color: #60a5fa;
}

.member-bio {
    color: #64748b;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 20px;
}

body.dark .member-bio {
    color: #94a3b8;
}

.member-skills {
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

/* Join Team Section */
.join-team-section {
    position: relative;
    padding: 120px 0;
    background: white;
    color: #1a202c;
    overflow: hidden;
}

body.dark .join-team-section {
    background: #0f172a;
    color: #f1f5f9;
}

.cta-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.gradient-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="%23e2e8f0" stroke-width="0.5" opacity="0.3"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
}

body.dark .gradient-overlay {
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="%23334155" stroke-width="0.5" opacity="0.3"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
}

.join-team-content {
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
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

.join-team-content h2 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 20px;
    line-height: 1.2;
    color: #1a202c;
}

body.dark .join-team-content h2 {
    color: #f1f5f9;
}

.join-team-content p {
    font-size: 18px;
    color: #64748b;
    line-height: 1.7;
    margin-bottom: 40px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

body.dark .join-team-content p {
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
    color: #fbbf24;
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
    .team-hero {
        padding: 80px 0 60px;
    }
    
    .hero-content h1 {
        font-size: 36px;
    }
    
    .team-stats {
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    
    .section-header h2 {
        font-size: 36px;
    }
    
    .team-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    .join-team-content h2 {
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
    .team-stats {
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }
    
    .cta-features {
        grid-template-columns: 1fr;
    }
    
    .team-grid {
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
    
    document.querySelectorAll('.animate-on-scroll, .team-card').forEach(el => {
        observer.observe(el);
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>