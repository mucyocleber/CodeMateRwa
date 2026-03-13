<?php
// Dynamic footer data fetching
$footer_data = [
    'services' => [],
    'projects' => [],
    'events' => [],
    'articles' => [],
    'stats' => ['projects' => 0, 'clients' => 0, 'events' => 0, 'articles' => 0]
];

if(isset($conn) && $conn) {
    // Services
    $services_result = @mysqli_query($conn, "SELECT name, slug, icon FROM services WHERE status = 'active' ORDER BY created_at DESC LIMIT 3");
    if($services_result) {
        while($row = mysqli_fetch_assoc($services_result)) {
            $footer_data['services'][] = $row;
        }
    }
    
    // Projects
    $projects_result = @mysqli_query($conn, "SELECT title, slug FROM portfolio_projects WHERE status = 'completed' ORDER BY created_at DESC LIMIT 3");
    if($projects_result) {
        while($row = mysqli_fetch_assoc($projects_result)) {
            $footer_data['projects'][] = $row;
        }
    }
    
    // Recent Events
    $events_result = @mysqli_query($conn, "SELECT title, slug, event_date FROM events WHERE status = 'published' AND event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3");
    if($events_result) {
        while($row = mysqli_fetch_assoc($events_result)) {
            $footer_data['events'][] = $row;
        }
    }
    
    // Recent Articles
    $articles_result = @mysqli_query($conn, "SELECT title, slug FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC LIMIT 3");
    if($articles_result) {
        while($row = mysqli_fetch_assoc($articles_result)) {
            $footer_data['articles'][] = $row;
        }
    }
    
    // Stats
    $stats_queries = [
        'projects' => "SELECT COUNT(*) as count FROM portfolio_projects WHERE status = 'completed'",
        'clients' => "SELECT COUNT(DISTINCT client_name) as count FROM portfolio_projects WHERE client_name IS NOT NULL",
        'events' => "SELECT COUNT(*) as count FROM events WHERE status = 'completed'",
        'articles' => "SELECT COUNT(*) as count FROM blog_posts WHERE status = 'published'"
    ];
    
    foreach($stats_queries as $key => $query) {
        $result = @mysqli_query($conn, $query);
        if($result && $row = mysqli_fetch_assoc($result)) {
            $footer_data['stats'][$key] = (int)$row['count'];
        }
    }
}
?>

    <!-- Revolutionary Interactive Footer -->
    <footer class="quantum-footer" id="quantumFooter">
        <!-- Animated Particle Background -->
        <div class="particle-canvas" id="particleCanvas"></div>
        

        
        <!-- Main Footer Content -->
        <div class="container">
            <div class="footer-grid">
                <!-- Brand Section with Interactive Elements -->
                <div class="brand-section">
                    <div class="brand-header">
                        <div class="logo-pulse">
                            <img src="images/logo/logo.png" alt="CodeMateRwa" class="footer-logo">
                        </div>
                        <div class="brand-text">
                            <h2 class="brand-name">CodeMateRwa</h2>
                            <div class="typing-tagline" id="typingTagline"></div>
                        </div>
                    </div>
                    
                    <p class="brand-description">Transforming Rwanda's digital landscape through innovative technology solutions and community-driven development.</p>
                    
                    <!-- Interactive Social Links -->
                    <div class="social-constellation">
                        <a href="https://linkedin.com/company/codematerwa" target="_blank" class="social-orb linkedin" data-tooltip="Connect on LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                            <div class="orb-glow"></div>
                        </a>
                        <a href="https://github.com/codematerwa" target="_blank" class="social-orb github" data-tooltip="View our Code">
                            <i class="fab fa-github"></i>
                            <div class="orb-glow"></div>
                        </a>
                        <a href="https://twitter.com/codematerwa" target="_blank" class="social-orb twitter" data-tooltip="Follow Updates">
                            <i class="fab fa-twitter"></i>
                            <div class="orb-glow"></div>
                        </a>
                        <a href="https://instagram.com/codematerwa" target="_blank" class="social-orb instagram" data-tooltip="Behind the Scenes">
                            <i class="fab fa-instagram"></i>
                            <div class="orb-glow"></div>
                        </a>
                        <a href="https://youtube.com/@codematerwa" target="_blank" class="social-orb youtube" data-tooltip="Watch Tutorials">
                            <i class="fab fa-youtube"></i>
                            <div class="orb-glow"></div>
                        </a>
                    </div>
                </div>
                
                <!-- Dynamic Content Sections -->
                <div class="content-sections">
                    <!-- Services Tab -->
                    <div class="content-tab active" data-tab="services">
                        <h4><i class="fas fa-cogs"></i> Our Services</h4>
                        <div class="tab-content">
                            <?php if(!empty($footer_data['services'])): ?>
                                <?php foreach($footer_data['services'] as $service): ?>
                                    <a href="services.php#<?php echo htmlspecialchars($service['slug']); ?>" class="content-link">
                                        <span class="link-icon"><?php echo !empty($service['icon']) ? $service['icon'] : '⚡'; ?></span>
                                        <?php echo htmlspecialchars($service['name']); ?>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <a href="services.php#web-development" class="content-link"><span class="link-icon">🌐</span>Web Development</a>
                                <a href="services.php#mobile-development" class="content-link"><span class="link-icon">📱</span>Mobile Apps</a>
                                <a href="services.php#ui-ux-design" class="content-link"><span class="link-icon">🎨</span>UI/UX Design</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Projects Tab -->
                    <div class="content-tab" data-tab="projects">
                        <h4><i class="fas fa-rocket"></i> Latest Projects</h4>
                        <div class="tab-content">
                            <?php if(!empty($footer_data['projects'])): ?>
                                <?php foreach($footer_data['projects'] as $project): ?>
                                    <a href="projects.php#<?php echo htmlspecialchars($project['slug']); ?>" class="content-link">
                                        <span class="link-icon">🚀</span>
                                        <?php echo htmlspecialchars($project['title']); ?>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <a href="projects.php" class="content-link"><span class="link-icon">🛒</span>E-commerce Platform</a>
                                <a href="projects.php" class="content-link"><span class="link-icon">💳</span>Banking App</a>
                                <a href="projects.php" class="content-link"><span class="link-icon">🏫</span>School System</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Events Tab -->
                    <div class="content-tab" data-tab="events">
                        <h4><i class="fas fa-calendar-alt"></i> Upcoming Events</h4>
                        <div class="tab-content">
                            <?php if(!empty($footer_data['events'])): ?>
                                <?php foreach($footer_data['events'] as $event): ?>
                                    <a href="event.php?slug=<?php echo htmlspecialchars($event['slug']); ?>" class="content-link">
                                        <span class="link-icon">📅</span>
                                        <?php echo htmlspecialchars($event['title']); ?>
                                        <small><?php echo date('M j', strtotime($event['event_date'])); ?></small>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <a href="events.php" class="content-link"><span class="link-icon">🎯</span>Tech Meetup</a>
                                <a href="events.php" class="content-link"><span class="link-icon">💻</span>Coding Workshop</a>
                                <a href="events.php" class="content-link"><span class="link-icon">🚀</span>Startup Pitch</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Articles Tab -->
                    <div class="content-tab" data-tab="articles">
                        <h4><i class="fas fa-newspaper"></i> Recent Articles</h4>
                        <div class="tab-content">
                            <?php if(!empty($footer_data['articles'])): ?>
                                <?php foreach($footer_data['articles'] as $article): ?>
                                    <a href="article.php?slug=<?php echo htmlspecialchars($article['slug']); ?>" class="content-link">
                                        <span class="link-icon">📖</span>
                                        <?php echo htmlspecialchars($article['title']); ?>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <a href="blog.php" class="content-link"><span class="link-icon">💡</span>Tech Insights</a>
                                <a href="blog.php" class="content-link"><span class="link-icon">🔧</span>Development Tips</a>
                                <a href="blog.php" class="content-link"><span class="link-icon">🌟</span>Success Stories</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Sphere -->
                <div class="contact-sphere">
                    <div class="sphere-header">
                        <h4><i class="fas fa-satellite-dish"></i> Connect</h4>
                    </div>
                    <div class="contact-grid">
                        <a href="mailto:codematerwa@gmail.com" class="contact-orb email">
                            <i class="fas fa-envelope"></i>
                            <span>Email</span>
                        </a>
                        <a href="tel:+250791291980" class="contact-orb phone">
                            <i class="fas fa-phone"></i>
                            <span>Call</span>
                        </a>
                        <a href="https://wa.me/250781697097" target="_blank" class="contact-orb whatsapp">
                            <i class="fab fa-whatsapp"></i>
                            <span>WhatsApp</span>
                        </a>
                        <div class="contact-orb location">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Kigali, RW</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tab Navigation -->
            <div class="tab-navigation">
                <button class="tab-btn active" data-target="services">Services</button>
                <button class="tab-btn" data-target="projects">Projects</button>
                <button class="tab-btn" data-target="events">Events</button>
                <button class="tab-btn" data-target="articles">Articles</button>
            </div>
            
            <!-- Footer Bottom -->
            <div class="footer-quantum-bottom">
                <div class="quantum-line"></div>
                <div class="bottom-content">
                    <div class="copyright">
                        <span>&copy; <?php echo date('Y'); ?> CodeMateRwa</span>
                        <div class="pulse-dot"></div>
                        <span>Crafted with ❤️ in Rwanda</span>
                    </div>
                    <div class="legal-links">
                        <a href="privacy.php">Privacy</a>
                        <a href="terms.php">Terms</a>
                        <a href="sitemap.php">Sitemap</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <style>
    /* Revolutionary Quantum Footer */
    .quantum-footer {
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
        color: #ffffff;
        position: relative;
        overflow: hidden;
        margin-top: auto;
    }
    
    /* Particle Animation Background */
    .particle-canvas {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        background: radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 80% 20%, rgba(168, 85, 247, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 40% 80%, rgba(34, 197, 94, 0.1) 0%, transparent 50%);
        animation: particleFloat 20s ease-in-out infinite;
    }
    
    @keyframes particleFloat {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }
    

    
    /* Main Footer Grid */
    .footer-grid {
        display: grid;
        grid-template-columns: 1fr 2fr 300px;
        gap: 50px;
        padding: 60px 0 40px;
        align-items: start;
    }
    
    /* Brand Section */
    .brand-section {
        position: relative;
    }
    
    .brand-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .logo-pulse {
        position: relative;
        width: 50px;
        height: 50px;
    }
    
    .footer-logo {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 12px;
        animation: logoPulse 3s ease-in-out infinite;
    }
    
    @keyframes logoPulse {
        0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.4); }
        50% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(59, 130, 246, 0); }
    }
    
    .brand-name {
        font-size: 32px;
        font-weight: 900;
        background: linear-gradient(45deg, #3b82f6, #8b5cf6, #06b6d4);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin: 0;
        line-height: 1;
    }
    
    .typing-tagline {
        font-size: 14px;
        color: #94a3b8;
        height: 20px;
        border-right: 2px solid #3b82f6;
        animation: blink 1s infinite;
    }
    
    @keyframes blink {
        0%, 50% { border-color: #3b82f6; }
        51%, 100% { border-color: transparent; }
    }
    
    .brand-description {
        color: #cbd5e1;
        line-height: 1.6;
        margin: 20px 0 30px;
        font-size: 15px;
    }
    
    /* Social Constellation */
    .social-constellation {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }
    
    .social-orb {
        position: relative;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.4s ease;
        border: 2px solid rgba(255, 255, 255, 0.2);
        overflow: hidden;
    }
    
    .social-orb::before {
        content: attr(data-tooltip);
        position: absolute;
        top: -40px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0, 0, 0, 0.8);
        color: white;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 12px;
        white-space: nowrap;
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
    }
    
    .social-orb:hover::before {
        opacity: 1;
    }
    
    .orb-glow {
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        border-radius: 50%;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .social-orb:hover {
        transform: translateY(-3px) scale(1.1);
    }
    
    .social-orb:hover .orb-glow {
        opacity: 1;
        animation: orbGlow 2s ease-in-out infinite;
    }
    
    @keyframes orbGlow {
        0%, 100% { box-shadow: 0 0 20px currentColor; }
        50% { box-shadow: 0 0 40px currentColor, 0 0 60px currentColor; }
    }
    
    .social-orb.linkedin { background: #0077b5; color: #0077b5; }
    .social-orb.github { background: #333; color: #333; }
    .social-orb.twitter { background: #1da1f2; color: #1da1f2; }
    .social-orb.instagram { background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); color: #e6683c; }
    .social-orb.youtube { background: #ff0000; color: #ff0000; }
    
    .social-orb i {
        color: white;
        font-size: 20px;
        z-index: 2;
    }
    
    /* Content Sections with Tabs */
    .content-sections {
        position: relative;
    }
    
    .content-tab {
        display: none;
        animation: fadeInUp 0.5s ease;
    }
    
    .content-tab.active {
        display: block;
    }
    
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .content-tab h4 {
        font-size: 20px;
        font-weight: 700;
        color: #f1f5f9;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .content-tab h4 i {
        color: #3b82f6;
        font-size: 18px;
    }
    
    .tab-content {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .content-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        color: #cbd5e1;
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 14px;
    }
    
    .content-link:hover {
        background: rgba(59, 130, 246, 0.1);
        border-color: rgba(59, 130, 246, 0.3);
        color: #3b82f6;
        transform: translateX(5px);
    }
    
    .link-icon {
        font-size: 16px;
        width: 20px;
        text-align: center;
    }
    
    .content-link small {
        margin-left: auto;
        color: #94a3b8;
        font-size: 12px;
    }
    
    /* Tab Navigation */
    .tab-navigation {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin: 40px 0 30px;
        padding: 0 20px;
    }
    
    .tab-btn {
        padding: 10px 20px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 25px;
        color: #cbd5e1;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .tab-btn:hover,
    .tab-btn.active {
        background: #3b82f6;
        border-color: #3b82f6;
        color: white;
        transform: translateY(-2px);
    }
    
    /* Contact Sphere */
    .contact-sphere {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 30px;
        backdrop-filter: blur(10px);
    }
    
    .sphere-header h4 {
        font-size: 18px;
        font-weight: 700;
        color: #f1f5f9;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
        text-align: center;
        justify-content: center;
    }
    
    .sphere-header i {
        color: #3b82f6;
        animation: satellite 3s linear infinite;
    }
    
    @keyframes satellite {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
    
    .contact-orb {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 20px 15px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        text-decoration: none;
        color: #cbd5e1;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .contact-orb:hover {
        transform: translateY(-3px);
        background: rgba(59, 130, 246, 0.1);
        border-color: rgba(59, 130, 246, 0.3);
        color: #3b82f6;
    }
    
    .contact-orb i {
        font-size: 20px;
        color: #3b82f6;
    }
    
    .contact-orb span {
        font-size: 12px;
        font-weight: 500;
        text-align: center;
    }
    
    .contact-orb.whatsapp:hover {
        background: rgba(37, 211, 102, 0.1);
        border-color: rgba(37, 211, 102, 0.3);
        color: #25d366;
    }
    
    .contact-orb.whatsapp i {
        color: #25d366;
    }
    
    /* Footer Bottom */
    .footer-quantum-bottom {
        margin-top: 40px;
        position: relative;
    }
    
    .quantum-line {
        height: 1px;
        background: linear-gradient(90deg, transparent, #3b82f6, #8b5cf6, #06b6d4, transparent);
        margin-bottom: 30px;
        animation: quantumFlow 3s ease-in-out infinite;
    }
    
    @keyframes quantumFlow {
        0%, 100% { opacity: 0.5; }
        50% { opacity: 1; }
    }
    
    .bottom-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .copyright {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #94a3b8;
        font-size: 14px;
    }
    
    .pulse-dot {
        width: 8px;
        height: 8px;
        background: #3b82f6;
        border-radius: 50%;
        animation: pulse 2s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.2); opacity: 0.7; }
    }
    
    .legal-links {
        display: flex;
        gap: 20px;
    }
    
    .legal-links a {
        color: #cbd5e1;
        text-decoration: none;
        font-size: 14px;
        transition: color 0.3s ease;
    }
    
    .legal-links a:hover {
        color: #3b82f6;
    }
    
    /* Dark Mode */
    body.dark .quantum-footer {
        background: linear-gradient(135deg, #000000 0%, #0f0f23 50%, #1a1a2e 100%);
    }
    
    /* Mobile Responsive */
    @media (max-width: 1024px) {
        .footer-grid {
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        
        .contact-sphere {
            grid-column: 1 / -1;
            max-width: 400px;
            margin: 0 auto;
        }
        

    }
    
    @media (max-width: 768px) {
        .footer-grid {
            grid-template-columns: 1fr;
            gap: 30px;
            padding: 40px 0 30px;
        }
        

        
        .brand-header {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }
        
        .brand-name {
            font-size: 28px;
        }
        
        .social-constellation {
            justify-content: center;
        }
        
        .tab-navigation {
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .tab-btn {
            padding: 8px 16px;
            font-size: 13px;
        }
        
        .bottom-content {
            flex-direction: column;
            text-align: center;
        }
        
        .legal-links {
            justify-content: center;
        }
    }
    
    @media (max-width: 480px) {

        
        .footer-grid {
            padding: 30px 0 20px;
        }
        
        .contact-grid {
            grid-template-columns: 1fr;
        }
        
        .social-orb {
            width: 45px;
            height: 45px;
        }
        
        .social-orb i {
            font-size: 18px;
        }
        
        .legal-links {
            flex-direction: column;
            gap: 10px;
        }
    }
    </style>
    
    <script>
    // Quantum Footer Interactions
    document.addEventListener('DOMContentLoaded', function() {
        // Typing animation for tagline
        const taglines = [
            'Innovating Rwanda\'s Digital Future',
            'Building Tomorrow\'s Technology Today',
            'Empowering African Innovation',
            'Crafting Digital Excellence'
        ];
        
        let taglineIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        const typingElement = document.getElementById('typingTagline');
        
        function typeTagline() {
            const currentTagline = taglines[taglineIndex];
            
            if (isDeleting) {
                typingElement.textContent = currentTagline.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typingElement.textContent = currentTagline.substring(0, charIndex + 1);
                charIndex++;
            }
            
            if (!isDeleting && charIndex === currentTagline.length) {
                setTimeout(() => isDeleting = true, 2000);
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                taglineIndex = (taglineIndex + 1) % taglines.length;
            }
            
            const speed = isDeleting ? 50 : 100;
            setTimeout(typeTagline, speed);
        }
        
        typeTagline();
        

        
        // Tab switching functionality
        const tabBtns = document.querySelectorAll('.tab-btn');
        const contentTabs = document.querySelectorAll('.content-tab');
        
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.target;
                
                // Remove active classes
                tabBtns.forEach(b => b.classList.remove('active'));
                contentTabs.forEach(tab => tab.classList.remove('active'));
                
                // Add active classes
                btn.classList.add('active');
                document.querySelector(`[data-tab="${target}"]`).classList.add('active');
            });
        });
        
        // Particle animation
        function createParticle() {
            const particle = document.createElement('div');
            particle.style.cssText = `
                position: absolute;
                width: 2px;
                height: 2px;
                background: #3b82f6;
                border-radius: 50%;
                pointer-events: none;
                animation: particleMove 10s linear infinite;
                left: ${Math.random() * 100}%;
                top: ${Math.random() * 100}%;
                opacity: ${Math.random() * 0.5 + 0.2};
            `;
            
            document.querySelector('.particle-canvas').appendChild(particle);
            
            setTimeout(() => {
                particle.remove();
            }, 10000);
        }
        
        // Create particles periodically
        setInterval(createParticle, 2000);
        
        // Add particle movement animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes particleMove {
                0% { transform: translateY(0px) translateX(0px); opacity: 0; }
                10% { opacity: 1; }
                90% { opacity: 1; }
                100% { transform: translateY(-100vh) translateX(${Math.random() * 200 - 100}px); opacity: 0; }
            }
        `;
        document.head.appendChild(style);
    });
    </script>

    <script src="<?php echo isset($js_path) ? $js_path : 'assets/js/main.js'; ?>"></script>
</body>
</html>