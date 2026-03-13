<!-- Professional Government-Style Team Section -->
<section class="team-section-revolutionary" id="team">
    <div class="team-cosmic-background">
        <div class="cosmic-particles">
            <div class="particle p1"></div>
            <div class="particle p2"></div>
            <div class="particle p3"></div>
            <div class="particle p4"></div>
            <div class="particle p5"></div>
            <div class="particle p6"></div>
        </div>
        <div class="neural-connections">
            <svg class="connection-svg" viewBox="0 0 1200 800">
                <path class="connection-line" d="M200,200 Q400,100 600,200 T1000,200" />
                <path class="connection-line" d="M150,400 Q350,300 550,400 T950,400" />
                <path class="connection-line" d="M250,600 Q450,500 650,600 T1050,600" />
            </svg>
        </div>
    </div>
    
    <div class="container">
        <!-- Revolutionary Header -->
        <div class="team-header-revolutionary animate-on-scroll">
            <div class="section-badge-revolutionary">
                <div class="badge-hologram">
                    <div class="hologram-ring ring-1"></div>
                    <div class="hologram-ring ring-2"></div>
                    <div class="hologram-core">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <span class="badge-text">Our Expert Team</span>
            </div>
            
            <h2 class="section-title-revolutionary">
                <span class="title-matrix">Meet Our</span>
                <span class="title-glitch" data-text="Expert Team">Expert Team</span>
            </h2>
            
            <p class="section-description-revolutionary">
                Passionate innovators and tech visionaries driving Rwanda's digital transformation through cutting-edge solutions and unparalleled expertise.
            </p>
        </div>

        <!-- Hexagonal Team Grid -->
        <div class="hexagonal-team-grid">
            <div class="hex-grid-container">
                <?php if (!empty($team_members)): ?>
                    <?php foreach ($team_members as $index => $member): ?>
                        <div class="hex-member-wrapper animate-on-scroll" data-delay="<?= $index * 150 ?>">
                            <div class="hexagon-card" data-member="<?= $index ?>">
                                <div class="hex-shape">
                                    <div class="hex-inner">
                                        <div class="hex-content">
                                            <!-- Member Avatar -->
                                            <div class="member-avatar-hex">
                                                <?php if (!empty($member['avatar'])): ?>
                                                    <img src="uploads/team/<?= htmlspecialchars($member['avatar']) ?>" alt="<?= htmlspecialchars($member['full_name']) ?>" loading="lazy">
                                                <?php else: ?>
                                                    <div class="avatar-placeholder-hex">
                                                        <span><?= strtoupper(substr($member['full_name'], 0, 2)) ?></span>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="avatar-glow"></div>
                                            </div>
                                            
                                            <!-- Member Info Overlay -->
                                            <div class="member-info-overlay">
                                                <div class="info-content">
                                                    <h3 class="member-name"><?= htmlspecialchars($member['full_name']) ?></h3>
                                                    <p class="member-role"><?= htmlspecialchars($member['position']) ?></p>
                                                    
                                                    <?php if (!empty($member['skills'])): ?>
                                                        <div class="member-skills-hex">
                                                            <?php 
                                                            $skills = explode(',', $member['skills']);
                                                            foreach (array_slice($skills, 0, 3) as $skill): ?>
                                                                <span class="skill-chip"><?= htmlspecialchars(trim($skill)) ?></span>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    
                                                    <div class="member-social-hex">
                                                        <?php if (!empty($member['github_url'])): ?>
                                                            <a href="<?= htmlspecialchars($member['github_url']) ?>" target="_blank" class="social-link-hex github">
                                                                <i class="fab fa-github"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                        <?php if (!empty($member['linkedin_url'])): ?>
                                                            <a href="<?= htmlspecialchars($member['linkedin_url']) ?>" target="_blank" class="social-link-hex linkedin">
                                                                <i class="fab fa-linkedin-in"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                        <a href="#" class="social-link-hex email">
                                                            <i class="fas fa-envelope"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Hex Border Animation -->
                                            <div class="hex-border-animation"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Member Details Card -->
                                <div class="member-details-card">
                                    <div class="details-content">
                                        <div class="details-header">
                                            <h4><?= htmlspecialchars($member['full_name']) ?></h4>
                                            <span class="details-role"><?= htmlspecialchars($member['position']) ?></span>
                                        </div>
                                        <p class="member-bio"><?= htmlspecialchars($member['bio'] ?? 'Passionate developer dedicated to creating innovative solutions.') ?></p>
                                        
                                        <?php if (!empty($member['skills'])): ?>
                                            <div class="all-skills">
                                                <?php 
                                                $skills = explode(',', $member['skills']);
                                                foreach ($skills as $skill): ?>
                                                    <span class="skill-tag-detailed"><?= htmlspecialchars(trim($skill)) ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback Team Members -->
                    <?php 
                    $fallback_team = [
                        [
                            'full_name' => 'Jean Claude Niyonsenga',
                            'position' => 'Founder & CEO',
                            'bio' => 'Visionary leader with 8+ years in software development and tech entrepreneurship.',
                            'skills' => 'Leadership,Strategy,Full-Stack Development,AI/ML'
                        ],
                        [
                            'full_name' => 'Marie Grace Uwimana',
                            'position' => 'CTO & Co-Founder',
                            'bio' => 'Technical architect specializing in scalable systems and emerging technologies.',
                            'skills' => 'System Architecture,DevOps,Cloud Computing,Blockchain'
                        ],
                        [
                            'full_name' => 'Patrick Mugabo',
                            'position' => 'Lead Frontend Developer',
                            'bio' => 'UI/UX expert creating beautiful and intuitive user experiences.',
                            'skills' => 'React,Vue.js,UI/UX Design,Mobile Development'
                        ],
                        [
                            'full_name' => 'Sarah Mukamana',
                            'position' => 'Senior Backend Developer',
                            'bio' => 'Backend specialist focused on robust APIs and database optimization.',
                            'skills' => 'Node.js,Python,Database Design,API Development'
                        ],
                        [
                            'full_name' => 'David Nkurunziza',
                            'position' => 'DevOps Engineer',
                            'bio' => 'Infrastructure expert ensuring seamless deployment and scalability.',
                            'skills' => 'AWS,Docker,Kubernetes,CI/CD'
                        ],
                        [
                            'full_name' => 'Alice Nyirahabimana',
                            'position' => 'Product Manager',
                            'bio' => 'Strategic thinker bridging technology and business requirements.',
                            'skills' => 'Product Strategy,Agile,Market Research,Analytics'
                        ]
                    ];
                    
                    foreach ($fallback_team as $index => $member): ?>
                        <div class="hex-member-wrapper animate-on-scroll" data-delay="<?= $index * 150 ?>">
                            <div class="hexagon-card" data-member="<?= $index ?>">
                                <div class="hex-shape">
                                    <div class="hex-inner">
                                        <div class="hex-content">
                                            <div class="member-avatar-hex">
                                                <div class="avatar-placeholder-hex">
                                                    <span><?= strtoupper(substr($member['full_name'], 0, 2)) ?></span>
                                                </div>
                                                <div class="avatar-glow"></div>
                                            </div>
                                            
                                            <div class="member-info-overlay">
                                                <div class="info-content">
                                                    <h3 class="member-name"><?= htmlspecialchars($member['full_name']) ?></h3>
                                                    <p class="member-role"><?= htmlspecialchars($member['position']) ?></p>
                                                    
                                                    <div class="member-skills-hex">
                                                        <?php 
                                                        $skills = explode(',', $member['skills']);
                                                        foreach (array_slice($skills, 0, 3) as $skill): ?>
                                                            <span class="skill-chip"><?= htmlspecialchars(trim($skill)) ?></span>
                                                        <?php endforeach; ?>
                                                    </div>
                                                    
                                                    <div class="member-social-hex">
                                                        <a href="#" class="social-link-hex github">
                                                            <i class="fab fa-github"></i>
                                                        </a>
                                                        <a href="#" class="social-link-hex linkedin">
                                                            <i class="fab fa-linkedin-in"></i>
                                                        </a>
                                                        <a href="#" class="social-link-hex email">
                                                            <i class="fas fa-envelope"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="hex-border-animation"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="member-details-card">
                                    <div class="details-content">
                                        <div class="details-header">
                                            <h4><?= htmlspecialchars($member['full_name']) ?></h4>
                                            <span class="details-role"><?= htmlspecialchars($member['position']) ?></span>
                                        </div>
                                        <p class="member-bio"><?= htmlspecialchars($member['bio']) ?></p>
                                        
                                        <div class="all-skills">
                                            <?php 
                                            $skills = explode(',', $member['skills']);
                                            foreach ($skills as $skill): ?>
                                                <span class="skill-tag-detailed"><?= htmlspecialchars(trim($skill)) ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Team CTA Section -->
        <div class="team-cta-revolutionary animate-on-scroll" data-delay="800">
            <div class="cta-holographic-card">
                <div class="holographic-border"></div>
                <div class="cta-content-revolutionary">
                    <div class="cta-icon-revolutionary">
                        <div class="icon-orbit">
                            <div class="orbit-ring"></div>
                            <i class="fas fa-rocket"></i>
                        </div>
                    </div>
                    
                    <h3>Join Our Revolutionary Team</h3>
                    <p>Ready to shape the future of technology in Rwanda? We're always looking for passionate innovators to join our mission.</p>
                    
                    <div class="team-stats-revolutionary">
                        <div class="stat-revolutionary">
                            <span class="stat-number-revolutionary">50+</span>
                            <span class="stat-label-revolutionary">Projects Delivered</span>
                        </div>
                        <div class="stat-revolutionary">
                            <span class="stat-number-revolutionary">15+</span>
                            <span class="stat-label-revolutionary">Team Members</span>
                        </div>
                        <div class="stat-revolutionary">
                            <span class="stat-number-revolutionary">5+</span>
                            <span class="stat-label-revolutionary">Years Experience</span>
                        </div>
                    </div>
                    
                    <div class="cta-buttons-revolutionary">
                        <a href="careers.php" class="btn-revolutionary primary">
                            <span class="btn-text">Join Our Team</span>
                            <div class="btn-glow"></div>
                        </a>
                        <a href="team.php" class="btn-revolutionary secondary">
                            <span class="btn-text">Meet Full Team</span>
                            <div class="btn-glow"></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Revolutionary Team Section */
.team-section-revolutionary {
    position: relative;
    padding: 120px 0;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    overflow: hidden;
}

body.dark .team-section-revolutionary {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
}

/* Cosmic Background */
.team-cosmic-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 1;
}

.cosmic-particles {
    position: absolute;
    width: 100%;
    height: 100%;
}

.particle {
    position: absolute;
    width: 4px;
    height: 4px;
    background: #3b82f6;
    border-radius: 50%;
    animation: floatParticles 8s ease-in-out infinite;
    box-shadow: 0 0 10px #3b82f6;
}

.p1 { top: 20%; left: 10%; animation-delay: 0s; }
.p2 { top: 40%; right: 15%; animation-delay: 1s; }
.p3 { bottom: 30%; left: 20%; animation-delay: 2s; }
.p4 { top: 60%; right: 25%; animation-delay: 3s; }
.p5 { bottom: 20%; right: 10%; animation-delay: 4s; }
.p6 { top: 80%; left: 30%; animation-delay: 5s; }

@keyframes floatParticles {
    0%, 100% { transform: translateY(0px) scale(1); opacity: 0.7; }
    50% { transform: translateY(-20px) scale(1.2); opacity: 1; }
}

/* Neural Connections */
.neural-connections {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0.1;
}

.connection-svg {
    width: 100%;
    height: 100%;
}

.connection-line {
    fill: none;
    stroke: #3b82f6;
    stroke-width: 2;
    stroke-dasharray: 10, 5;
    animation: flowConnection 4s linear infinite;
}

@keyframes flowConnection {
    0% { stroke-dashoffset: 0; }
    100% { stroke-dashoffset: 30; }
}

.team-section-revolutionary .container {
    position: relative;
    z-index: 2;
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 24px;
}

/* Revolutionary Header */
.team-header-revolutionary {
    text-align: center;
    margin-bottom: 80px;
}

.section-badge-revolutionary {
    display: inline-flex;
    align-items: center;
    gap: 16px;
    background: rgba(59, 130, 246, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(59, 130, 246, 0.2);
    border-radius: 50px;
    padding: 16px 32px;
    margin-bottom: 32px;
    position: relative;
    overflow: hidden;
}

body.dark .section-badge-revolutionary {
    background: rgba(59, 130, 246, 0.2);
    border-color: rgba(59, 130, 246, 0.3);
}

.badge-hologram {
    position: relative;
    width: 40px;
    height: 40px;
}

.hologram-ring {
    position: absolute;
    border: 2px solid #3b82f6;
    border-radius: 50%;
    animation: rotateRing 3s linear infinite;
}

.ring-1 {
    width: 40px;
    height: 40px;
    top: 0;
    left: 0;
}

.ring-2 {
    width: 30px;
    height: 30px;
    top: 5px;
    left: 5px;
    animation-direction: reverse;
    animation-duration: 2s;
}

.hologram-core {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #3b82f6;
    font-size: 16px;
    z-index: 2;
}

@keyframes rotateRing {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.badge-text {
    color: #3b82f6;
    font-weight: 700;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

body.dark .badge-text {
    color: #60a5fa;
}

.section-title-revolutionary {
    font-size: 56px;
    font-weight: 900;
    line-height: 1.1;
    margin-bottom: 24px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.title-matrix {
    color: #1a202c;
    position: relative;
}

body.dark .title-matrix {
    color: #f1f5f9;
}

.title-glitch {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    position: relative;
    animation: glitchEffect 3s ease-in-out infinite;
}

@keyframes glitchEffect {
    0%, 100% { transform: translateX(0); }
    20% { transform: translateX(-2px); }
    40% { transform: translateX(2px); }
    60% { transform: translateX(-1px); }
    80% { transform: translateX(1px); }
}

.section-description-revolutionary {
    font-size: 18px;
    color: #64748b;
    line-height: 1.7;
    max-width: 700px;
    margin: 0 auto;
}

body.dark .section-description-revolutionary {
    color: #94a3b8;
}

/* Hexagonal Team Grid */
.hexagonal-team-grid {
    margin-bottom: 80px;
}

.hex-grid-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 40px;
    justify-items: center;
}

.hex-member-wrapper {
    position: relative;
    width: 280px;
    height: 320px;
}

.hexagon-card {
    position: relative;
    width: 100%;
    height: 100%;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.hex-shape {
    position: relative;
    width: 200px;
    height: 200px;
    margin: 0 auto;
    transform: rotate(30deg);
    transition: all 0.4s ease;
}

.hex-inner {
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 2px solid rgba(59, 130, 246, 0.2);
    clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
    position: relative;
    overflow: hidden;
    transition: all 0.4s ease;
}

body.dark .hex-inner {
    background: rgba(30, 41, 59, 0.95);
    border-color: rgba(59, 130, 246, 0.3);
}

.hex-content {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    transform: rotate(-30deg);
}

/* Member Avatar */
.member-avatar-hex {
    position: relative;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid #3b82f6;
    transition: all 0.4s ease;
}

.member-avatar-hex img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-placeholder-hex {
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

.avatar-glow {
    position: absolute;
    top: -10px;
    left: -10px;
    right: -10px;
    bottom: -10px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 50%;
    opacity: 0;
    filter: blur(10px);
    transition: opacity 0.4s ease;
    z-index: -1;
}

/* Member Info Overlay */
.member-info-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.9);
    backdrop-filter: blur(10px);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.4s ease;
    transform: rotate(-30deg);
}

.info-content {
    text-align: center;
    color: white;
    padding: 20px;
}

.member-name {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 8px;
    color: white;
}

.member-role {
    font-size: 14px;
    color: #60a5fa;
    margin-bottom: 16px;
    font-weight: 500;
}

.member-skills-hex {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    justify-content: center;
    margin-bottom: 16px;
}

.skill-chip {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: 500;
    border: 1px solid rgba(59, 130, 246, 0.3);
}

.member-social-hex {
    display: flex;
    gap: 12px;
    justify-content: center;
}

.social-link-hex {
    width: 32px;
    height: 32px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.social-link-hex:hover {
    background: #3b82f6;
    border-color: #3b82f6;
    transform: scale(1.1);
}

.social-link-hex.github:hover { background: #333; }
.social-link-hex.linkedin:hover { background: #0077b5; }
.social-link-hex.email:hover { background: #ea4335; }

/* Hex Border Animation */
.hex-border-animation {
    position: absolute;
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    background: linear-gradient(45deg, #3b82f6, #8b5cf6, #3b82f6);
    clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
    opacity: 0;
    transition: opacity 0.4s ease;
    animation: rotateBorder 3s linear infinite;
}

@keyframes rotateBorder {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Member Details Card */
.member-details-card {
    position: absolute;
    top: 220px;
    left: 0;
    right: 0;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(59, 130, 246, 0.2);
    border-radius: 16px;
    padding: 20px;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.4s ease;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

body.dark .member-details-card {
    background: rgba(30, 41, 59, 0.95);
    border-color: rgba(59, 130, 246, 0.3);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.details-header {
    text-align: center;
    margin-bottom: 12px;
}

.details-header h4 {
    font-size: 16px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 4px;
}

body.dark .details-header h4 {
    color: #f1f5f9;
}

.details-role {
    font-size: 12px;
    color: #3b82f6;
    font-weight: 600;
}

body.dark .details-role {
    color: #60a5fa;
}

.member-bio {
    font-size: 13px;
    color: #64748b;
    line-height: 1.5;
    margin-bottom: 12px;
    text-align: center;
}

body.dark .member-bio {
    color: #94a3b8;
}

.all-skills {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    justify-content: center;
}

.skill-tag-detailed {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: 500;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

body.dark .skill-tag-detailed {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
    border-color: rgba(59, 130, 246, 0.3);
}

/* Hover Effects */
.hexagon-card:hover .hex-shape {
    transform: rotate(30deg) scale(1.05);
}

.hexagon-card:hover .hex-inner {
    border-color: #3b82f6;
    box-shadow: 0 0 30px rgba(59, 130, 246, 0.3);
}

.hexagon-card:hover .member-info-overlay {
    opacity: 1;
}

.hexagon-card:hover .member-details-card {
    opacity: 1;
    transform: translateY(0);
}

.hexagon-card:hover .avatar-glow {
    opacity: 0.6;
}

.hexagon-card:hover .hex-border-animation {
    opacity: 1;
}

/* Team CTA Revolutionary */
.team-cta-revolutionary {
    text-align: center;
}

.cta-holographic-card {
    position: relative;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 24px;
    padding: 60px 40px;
    max-width: 800px;
    margin: 0 auto;
    overflow: hidden;
}

body.dark .cta-holographic-card {
    background: rgba(30, 41, 59, 0.95);
}

.holographic-border {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, #3b82f6, #8b5cf6, #3b82f6, #8b5cf6);
    background-size: 400% 400%;
    animation: holographicFlow 4s ease-in-out infinite;
    border-radius: 24px;
    padding: 2px;
    z-index: -1;
}

@keyframes holographicFlow {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

.cta-content-revolutionary {
    position: relative;
    z-index: 2;
}

.cta-icon-revolutionary {
    margin-bottom: 24px;
}

.icon-orbit {
    position: relative;
    width: 80px;
    height: 80px;
    margin: 0 auto;
}

.orbit-ring {
    position: absolute;
    top: 0;
    left: 0;
    width: 80px;
    height: 80px;
    border: 2px solid #3b82f6;
    border-radius: 50%;
    border-top-color: transparent;
    animation: orbitRotate 2s linear infinite;
}

.icon-orbit i {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 32px;
    color: #3b82f6;
}

body.dark .icon-orbit i {
    color: #60a5fa;
}

@keyframes orbitRotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.cta-content-revolutionary h3 {
    font-size: 32px;
    font-weight: 800;
    color: #1a202c;
    margin-bottom: 16px;
}

body.dark .cta-content-revolutionary h3 {
    color: #f1f5f9;
}

.cta-content-revolutionary p {
    font-size: 18px;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 32px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

body.dark .cta-content-revolutionary p {
    color: #94a3b8;
}

.team-stats-revolutionary {
    display: flex;
    justify-content: center;
    gap: 40px;
    margin-bottom: 32px;
}

.stat-revolutionary {
    text-align: center;
}

.stat-number-revolutionary {
    display: block;
    font-size: 28px;
    font-weight: 800;
    color: #3b82f6;
    line-height: 1;
    margin-bottom: 4px;
}

body.dark .stat-number-revolutionary {
    color: #60a5fa;
}

.stat-label-revolutionary {
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

body.dark .stat-label-revolutionary {
    color: #94a3b8;
}

.cta-buttons-revolutionary {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
}

.btn-revolutionary {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 16px 32px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.4s ease;
    overflow: hidden;
    min-width: 180px;
}

.btn-revolutionary.primary {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

.btn-revolutionary.secondary {
    background: transparent;
    color: #3b82f6;
    border: 2px solid #3b82f6;
}

body.dark .btn-revolutionary.secondary {
    color: #60a5fa;
    border-color: #60a5fa;
}

.btn-glow {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.btn-revolutionary:hover .btn-glow {
    left: 100%;
}

.btn-revolutionary:hover {
    transform: translateY(-3px);
}

.btn-revolutionary.primary:hover {
    box-shadow: 0 15px 35px rgba(59, 130, 246, 0.4);
}

.btn-revolutionary.secondary:hover {
    background: #3b82f6;
    color: white;
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

body.dark .btn-revolutionary.secondary:hover {
    background: #60a5fa;
    color: #0f172a;
}

/* Responsive Design */
@media (max-width: 768px) {
    .team-section-revolutionary {
        padding: 80px 0;
    }
    
    .section-title-revolutionary {
        font-size: 36px;
    }
    
    .hex-grid-container {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
    }
    
    .hex-member-wrapper {
        width: 250px;
        height: 290px;
    }
    
    .hex-shape {
        width: 180px;
        height: 180px;
    }
    
    .member-avatar-hex {
        width: 70px;
        height: 70px;
    }
    
    .team-stats-revolutionary {
        gap: 24px;
        flex-wrap: wrap;
    }
    
    .cta-buttons-revolutionary {
        flex-direction: column;
        align-items: center;
    }
    
    .btn-revolutionary {
        width: 100%;
        max-width: 280px;
    }
}

@media (max-width: 480px) {
    .section-title-revolutionary {
        font-size: 28px;
    }
    
    .hex-grid-container {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    .cta-holographic-card {
        padding: 40px 24px;
        margin: 0 16px;
    }
    
    .team-stats-revolutionary {
        flex-direction: column;
        gap: 16px;
    }
}
</style>

<script>
// Revolutionary Team Section Interactions
document.addEventListener('DOMContentLoaded', function() {
    initTeamRevolutionary();
});

function initTeamRevolutionary() {
    // Animate team members on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = entry.target.dataset.delay || 0;
                setTimeout(() => {
                    entry.target.classList.add('animate');
                }, delay);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    document.querySelectorAll('.team-section-revolutionary .animate-on-scroll').forEach(el => {
        observer.observe(el);
    });
    
    // Enhanced hexagon interactions
    const hexCards = document.querySelectorAll('.hexagon-card');
    
    hexCards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            // Add magnetic effect
            card.style.transform = 'scale(1.02)';
            
            // Activate particle animation
            const particles = document.querySelectorAll('.particle');
            particles.forEach(particle => {
                particle.style.animationPlayState = 'running';
            });
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
        
        // Add click effect
        card.addEventListener('click', (e) => {
            e.preventDefault();
            
            // Create ripple effect
            const ripple = document.createElement('div');
            ripple.style.cssText = `
                position: absolute;
                border-radius: 50%;
                background: rgba(59, 130, 246, 0.3);
                transform: scale(0);
                animation: rippleEffect 0.6s linear;
                pointer-events: none;
                z-index: 10;
            `;
            
            const rect = card.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
            
            card.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
    
    // Parallax effect for cosmic background
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const teamSection = document.querySelector('.team-section-revolutionary');
        
        if (!teamSection) return;
        
        const sectionTop = teamSection.offsetTop;
        const sectionHeight = teamSection.offsetHeight;
        const windowHeight = window.innerHeight;
        
        if (scrolled + windowHeight > sectionTop && scrolled < sectionTop + sectionHeight) {
            const progress = (scrolled - sectionTop + windowHeight) / (sectionHeight + windowHeight);
            
            // Move particles
            const particles = document.querySelectorAll('.particle');
            particles.forEach((particle, index) => {
                const speed = 0.5 + (index * 0.1);
                const yPos = progress * 50 * speed;
                particle.style.transform = `translateY(${yPos}px)`;
            });
            
            // Animate neural connections
            const connections = document.querySelectorAll('.connection-line');
            connections.forEach((line, index) => {
                const offset = progress * 100 * (index + 1);
                line.style.strokeDashoffset = offset;
            });
        }
    });
}

// Add ripple animation keyframes
const style = document.createElement('style');
style.textContent = `
    @keyframes rippleEffect {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
</script>