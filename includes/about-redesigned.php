<!-- Modern About Section -->
<section class="about-section" id="about">
    <div class="container">
        <!-- Section Header -->
        <div class="section-header animate-on-scroll">
            <div class="section-badge">
                <div class="badge-icon">
                    <i class="fas fa-building"></i>
                </div>
                <span>About CodeMateRwa</span>
            </div>
            <h2 class="section-title">
                <span class="title-line">Empowering Rwanda's</span>
                <span class="title-highlight">Tech Innovation</span>
            </h2>
            <p class="section-description">
                We are a leading technology company in Rwanda, dedicated to transforming businesses through innovative digital solutions and fostering the next generation of tech talent.
            </p>
        </div>

        <!-- Mission & Vision Cards -->
        <div class="mission-vision-grid animate-on-scroll">
            <div class="mission-card">
                <div class="card-icon-wrapper">
                    <div class="card-icon mission">
                        <i class="fas fa-rocket"></i>
                    </div>
                </div>
                <div class="card-content">
                    <h3>Our Mission</h3>
                    <p>To empower businesses and individuals in Rwanda with cutting-edge technology solutions that drive growth, innovation, and digital transformation across all sectors.</p>
                    <div class="mission-highlights">
                        <div class="highlight-item">
                            <i class="fas fa-check"></i>
                            <span>World-class software solutions</span>
                        </div>
                        <div class="highlight-item">
                            <i class="fas fa-check"></i>
                            <span>Local tech talent development</span>
                        </div>
                        <div class="highlight-item">
                            <i class="fas fa-check"></i>
                            <span>Digital transformation leadership</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="vision-card">
                <div class="card-icon-wrapper">
                    <div class="card-icon vision">
                        <i class="fas fa-eye"></i>
                    </div>
                </div>
                <div class="card-content">
                    <h3>Our Vision</h3>
                    <p>To be Rwanda's premier technology partner, recognized globally for excellence in innovation, quality, and transformative impact on the digital economy.</p>
                    <div class="vision-metrics">
                        <div class="metric">
                            <span class="metric-number">2030</span>
                            <span class="metric-label">Tech Hub Leader</span>
                        </div>
                        <div class="metric">
                            <span class="metric-number">1000+</span>
                            <span class="metric-label">Projects Goal</span>
                        </div>
                        <div class="metric">
                            <span class="metric-number">50+</span>
                            <span class="metric-label">Expert Team</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Core Values -->
        <div class="values-section animate-on-scroll">
            <h3 class="values-title">Our Core Values</h3>
            <div class="values-grid">
                <div class="value-item">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4>Innovation</h4>
                    <p>Constantly pushing boundaries with creative solutions and emerging technologies.</p>
                </div>
                <div class="value-item">
                    <div class="value-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h4>Excellence</h4>
                    <p>Delivering superior quality in every project with attention to detail and best practices.</p>
                </div>
                <div class="value-item">
                    <div class="value-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h4>Integrity</h4>
                    <p>Building trust through transparency, honesty, and ethical business practices.</p>
                </div>
                <div class="value-item">
                    <div class="value-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Collaboration</h4>
                    <p>Working together with clients and partners to achieve shared success.</p>
                </div>
            </div>
        </div>

        <!-- Dynamic Stats -->
        <div class="stats-section animate-on-scroll">
            <div class="stats-header">
                <h3>Our Impact in Numbers</h3>
                <p>Measurable results that demonstrate our commitment to excellence</p>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-count="<?= $user_count > 0 ? $user_count : 150 ?>">0</div>
                        <div class="stat-label">Happy Clients</div>
                        <div class="stat-description">Satisfied customers across various industries</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-count="<?= $project_count > 0 ? $project_count : 200 ?>">0</div>
                        <div class="stat-label">Projects Completed</div>
                        <div class="stat-description">Successful deliveries across web, mobile & cloud</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-count="<?= $partner_count > 0 ? $partner_count : 25 ?>">0</div>
                        <div class="stat-label">Active Partners</div>
                        <div class="stat-description">Strategic partnerships driving innovation</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-count="<?= $success_rate ?>">0</div>
                        <div class="stat-suffix">%</div>
                        <div class="stat-label">Success Rate</div>
                        <div class="stat-description">On-time delivery and client satisfaction</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Why Choose Us -->
        <div class="why-choose-us animate-on-scroll">
            <h3 class="section-subtitle">Why Choose CodeMateRwa?</h3>
            <div class="reasons-grid">
                <div class="reason-card">
                    <div class="reason-number">01</div>
                    <h4>Local Expertise</h4>
                    <p>Deep understanding of the Rwandan market with global technology standards and best practices.</p>
                </div>
                <div class="reason-card">
                    <div class="reason-number">02</div>
                    <h4>Full-Stack Solutions</h4>
                    <p>End-to-end development services from concept to deployment, maintenance, and scaling.</p>
                </div>
                <div class="reason-card">
                    <div class="reason-number">03</div>
                    <h4>Agile Methodology</h4>
                    <p>Flexible development approach ensuring rapid delivery and continuous client collaboration.</p>
                </div>
                <div class="reason-card">
                    <div class="reason-number">04</div>
                    <h4>24/7 Support</h4>
                    <p>Round-the-clock technical support and maintenance to keep your systems running smoothly.</p>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="about-cta animate-on-scroll">
            <div class="cta-content">
                <h3>Ready to Transform Your Business?</h3>
                <p>Join hundreds of satisfied clients who have transformed their businesses with our innovative technology solutions. Let's discuss your project today.</p>
                <div class="cta-buttons">
                    <a href="contact.php" class="btn-primary-large">
                        <i class="fas fa-rocket"></i>
                        <span>Start Your Project</span>
                    </a>
                    <a href="services.php" class="btn-secondary-large">
                        <i class="fas fa-eye"></i>
                        <span>View Our Services</span>
                    </a>
                </div>
                <div class="cta-contact-info">
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>+250 791 291 980</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>codematerwa@gmail.com</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Kigali, Rwanda</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<link rel="stylesheet" href="assets/css/about-organized.css">

<script>
// Counter Animation
function animateCounters() {
    const counters = document.querySelectorAll('.stat-number[data-count]');
    
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-count'));
        const duration = 2000;
        const increment = target / (duration / 16);
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            counter.textContent = Math.floor(current);
        }, 16);
    });
}

// Trigger animation when stats section is visible
const statsSection = document.querySelector('.stats-section');
if (statsSection) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounters();
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    observer.observe(statsSection);
}
</script>