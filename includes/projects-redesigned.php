<!-- Modern Professional Projects Section -->
<section class="projects-section-modern" id="projects">
    <div class="projects-background">
        <div class="floating-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
    </div>
    
    <div class="container">
        <!-- Section Header -->
        <div class="projects-header-modern animate-on-scroll">
            <div class="section-badge-modern">
                <div class="badge-icon-modern">
                    <i class="fas fa-folder-open"></i>
                </div>
                <span>Our Projects</span>
            </div>
            <h2 class="section-title-modern">
                <span class="title-primary">Featured</span>
                <span class="title-accent">Projects</span>
            </h2>
            <p class="section-description-modern">
                Explore our portfolio of innovative solutions that have transformed businesses and created lasting impact across Rwanda and beyond.
            </p>
        </div>

        <!-- Project Filter Tabs -->
        <div class="project-filters-modern animate-on-scroll" data-delay="200">
            <button class="filter-btn-modern active" data-filter="all">
                <i class="fas fa-th"></i>
                <span>All Projects</span>
            </button>
            <button class="filter-btn-modern" data-filter="web">
                <i class="fas fa-globe"></i>
                <span>Web Apps</span>
            </button>
            <button class="filter-btn-modern" data-filter="mobile">
                <i class="fas fa-mobile-alt"></i>
                <span>Mobile Apps</span>
            </button>
            <button class="filter-btn-modern" data-filter="ecommerce">
                <i class="fas fa-shopping-cart"></i>
                <span>E-commerce</span>
            </button>
        </div>

        <!-- Projects Grid -->
        <div class="projects-grid-modern">
            <?php if (!empty($featured_projects)): ?>
                <?php foreach ($featured_projects as $index => $project): ?>
                    <div class="project-card-modern animate-on-scroll" data-delay="<?= $index * 100 ?>" data-category="<?= strtolower($project['project_type']) ?>">
                        <div class="project-image-modern">
                            <?php if (!empty($project['featured_image'])): ?>
                                <img src="<?= file_exists('uploads/projects/' . $project['featured_image']) ? 'uploads/projects/' . htmlspecialchars($project['featured_image']) : (file_exists('uploads/portfolio/' . $project['featured_image']) ? 'uploads/portfolio/' . htmlspecialchars($project['featured_image']) : 'assets/images/project-placeholder.jpg') ?>" alt="<?= htmlspecialchars($project['title']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="project-placeholder-modern">
                                    <div class="placeholder-icon-modern">
                                        <i class="fas fa-code"></i>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="project-overlay-modern">
                                <div class="overlay-content-modern">
                                    <div class="project-actions-modern">
                                        <?php if (!empty($project['live_url'])): ?>
                                            <a href="<?= htmlspecialchars($project['live_url']) ?>" target="_blank" class="action-btn-modern primary">
                                                <i class="fas fa-external-link-alt"></i>
                                                <span>Live Demo</span>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (!empty($project['github_url'])): ?>
                                            <a href="<?= htmlspecialchars($project['github_url']) ?>" target="_blank" class="action-btn-modern secondary">
                                                <i class="fab fa-github"></i>
                                                <span>Source</span>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="project-status-modern">
                                <?php 
                                $status = $project['status'] ?? 'completed';
                                $status_class = $status === 'completed' ? 'completed' : ($status === 'in_progress' ? 'in-progress' : 'pending');
                                $status_icon = $status === 'completed' ? 'fa-check' : ($status === 'in_progress' ? 'fa-clock' : 'fa-hourglass-start');
                                $status_text = ucfirst(str_replace('_', ' ', $status));
                                ?>
                                <span class="status-badge-modern <?= $status_class ?>">
                                    <i class="fas <?= $status_icon ?>"></i>
                                    <?= $status_text ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="project-content-modern">
                            <div class="project-header-modern">
                                <div class="project-meta-modern">
                                    <span class="project-category-modern"><?= ucfirst(str_replace('_', ' ', $project['project_type'])) ?></span>
                                    <?php if (!empty($project['client_name'])): ?>
                                        <span class="project-client-modern"><?= htmlspecialchars($project['client_name']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="project-rating-modern">
                                    <div class="stars-modern">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <h3 class="project-title-modern"><?= htmlspecialchars($project['title']) ?></h3>
                            <p class="project-description-modern"><?= htmlspecialchars($project['short_description']) ?></p>
                            
                            <?php if (!empty($project['technologies'])): ?>
                                <div class="project-technologies-modern">
                                    <?php 
                                    $techs = explode(',', $project['technologies']);
                                    foreach (array_slice($techs, 0, 4) as $tech): ?>
                                        <span class="tech-badge-modern"><?= htmlspecialchars(trim($tech)) ?></span>
                                    <?php endforeach; ?>
                                    <?php if (count($techs) > 4): ?>
                                        <span class="tech-badge-modern more">+<?= count($techs) - 4 ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="project-footer-modern">
                                <div class="project-stats-modern">
                                    <div class="stat-modern">
                                        <i class="fas fa-calendar"></i>
                                        <span><?= date('M Y', strtotime($project['created_at'] ?? 'now')) ?></span>
                                    </div>
                                </div>
                                <button class="learn-more-btn-modern" onclick="showProjectDetails(<?= $project['id'] ?>)">
                                    <span>Learn More</span>
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Fallback Projects -->
                <div class="project-card-modern animate-on-scroll" data-category="web">
                    <div class="project-image-modern">
                        <div class="project-placeholder-modern">
                            <div class="placeholder-icon-modern">
                                <i class="fas fa-globe"></i>
                            </div>
                        </div>
                        <div class="project-overlay-modern">
                            <div class="overlay-content-modern">
                                <div class="project-actions-modern">
                                    <a href="#" class="action-btn-modern primary">
                                        <i class="fas fa-external-link-alt"></i>
                                        <span>Live Demo</span>
                                    </a>
                                    <a href="#" class="action-btn-modern secondary">
                                        <i class="fab fa-github"></i>
                                        <span>Source</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="project-status-modern">
                            <span class="status-badge-modern completed">
                                <i class="fas fa-check"></i>
                                Completed
                            </span>
                        </div>
                    </div>
                    <div class="project-content-modern">
                        <div class="project-header-modern">
                            <div class="project-meta-modern">
                                <span class="project-category-modern">Web Development</span>
                                <span class="project-client-modern">TechCorp Rwanda</span>
                            </div>
                            <div class="project-rating-modern">
                                <div class="stars-modern">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <h3 class="project-title-modern">E-commerce Platform</h3>
                        <p class="project-description-modern">Modern e-commerce solution with advanced payment integration and inventory management.</p>
                        <div class="project-technologies-modern">
                            <span class="tech-badge-modern">React</span>
                            <span class="tech-badge-modern">Node.js</span>
                            <span class="tech-badge-modern">MongoDB</span>
                            <span class="tech-badge-modern">Stripe</span>
                        </div>
                        <div class="project-footer-modern">
                            <div class="project-stats-modern">
                                <div class="stat-modern">
                                    <i class="fas fa-calendar"></i>
                                    <span>Dec 2023</span>
                                </div>
                            </div>
                            <button class="learn-more-btn-modern">
                                <span>Learn More</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="project-card-modern animate-on-scroll" data-delay="150" data-category="mobile">
                    <div class="project-image-modern">
                        <div class="project-placeholder-modern mobile">
                            <div class="placeholder-icon-modern">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                        </div>
                        <div class="project-overlay-modern">
                            <div class="overlay-content-modern">
                                <div class="project-actions-modern">
                                    <a href="#" class="action-btn-modern primary">
                                        <i class="fas fa-download"></i>
                                        <span>Download</span>
                                    </a>
                                    <a href="#" class="action-btn-modern secondary">
                                        <i class="fab fa-github"></i>
                                        <span>Source</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="project-status-modern">
                            <span class="status-badge-modern completed">
                                <i class="fas fa-check"></i>
                                Completed
                            </span>
                        </div>
                    </div>
                    <div class="project-content-modern">
                        <div class="project-header-modern">
                            <div class="project-meta-modern">
                                <span class="project-category-modern">Mobile App</span>
                                <span class="project-client-modern">FinTech Rwanda</span>
                            </div>
                            <div class="project-rating-modern">
                                <div class="stars-modern">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <h3 class="project-title-modern">Mobile Banking App</h3>
                        <p class="project-description-modern">Secure mobile banking application with biometric authentication and real-time transactions.</p>
                        <div class="project-technologies-modern">
                            <span class="tech-badge-modern">Flutter</span>
                            <span class="tech-badge-modern">Firebase</span>
                            <span class="tech-badge-modern">Dart</span>
                            <span class="tech-badge-modern">API</span>
                        </div>
                        <div class="project-footer-modern">
                            <div class="project-stats-modern">
                                <div class="stat-modern">
                                    <i class="fas fa-calendar"></i>
                                    <span>Nov 2023</span>
                                </div>
                            </div>
                            <button class="learn-more-btn-modern">
                                <span>Learn More</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="project-card-modern animate-on-scroll" data-delay="300" data-category="ecommerce">
                    <div class="project-image-modern">
                        <div class="project-placeholder-modern ecommerce">
                            <div class="placeholder-icon-modern">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                        </div>
                        <div class="project-overlay-modern">
                            <div class="overlay-content-modern">
                                <div class="project-actions-modern">
                                    <a href="#" class="action-btn-modern primary">
                                        <i class="fas fa-external-link-alt"></i>
                                        <span>Live Demo</span>
                                    </a>
                                    <a href="#" class="action-btn-modern secondary">
                                        <i class="fas fa-info-circle"></i>
                                        <span>Details</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="project-status-modern">
                            <span class="status-badge-modern in-progress">
                                <i class="fas fa-clock"></i>
                                In Progress
                            </span>
                        </div>
                    </div>
                    <div class="project-content-modern">
                        <div class="project-header-modern">
                            <div class="project-meta-modern">
                                <span class="project-category-modern">E-commerce</span>
                                <span class="project-client-modern">Local Business</span>
                            </div>
                            <div class="project-rating-modern">
                                <div class="stars-modern">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <h3 class="project-title-modern">Online Marketplace</h3>
                        <p class="project-description-modern">Multi-vendor marketplace platform connecting local businesses with customers across Rwanda.</p>
                        <div class="project-technologies-modern">
                            <span class="tech-badge-modern">Laravel</span>
                            <span class="tech-badge-modern">Vue.js</span>
                            <span class="tech-badge-modern">MySQL</span>
                            <span class="tech-badge-modern">+2</span>
                        </div>
                        <div class="project-footer-modern">
                            <div class="project-stats-modern">
                                <div class="stat-modern">
                                    <i class="fas fa-calendar"></i>
                                    <span>Jan 2024</span>
                                </div>
                            </div>
                            <button class="learn-more-btn-modern">
                                <span>Learn More</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Projects CTA -->
        <div class="projects-cta-modern animate-on-scroll" data-delay="400">
            <div class="cta-card-modern">
                <div class="cta-icon-modern">
                    <i class="fas fa-rocket"></i>
                </div>
                <div class="cta-content-modern">
                    <h3>Ready to Start Your Project?</h3>
                    <p>Let's collaborate to bring your vision to life with cutting-edge technology and innovative solutions.</p>
                    <div class="cta-buttons-modern">
                        <a href="portfolio.php" class="btn-primary-modern">
                            <i class="fas fa-folder-open"></i>
                            <span>View All Projects</span>
                        </a>
                        <a href="contact.php" class="btn-secondary-modern">
                            <i class="fas fa-rocket"></i>
                            <span>Start Your Project</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Modern Projects Section */
.projects-section-modern {
    position: relative;
    padding: 120px 0;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    overflow: hidden;
}

body.dark .projects-section-modern {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
}

.projects-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 1;
}

.floating-shapes {
    position: relative;
    width: 100%;
    height: 100%;
}

.shape {
    position: absolute;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, rgba(139, 92, 246, 0.05) 100%);
    animation: floatShapes 15s ease-in-out infinite;
}

.shape-1 {
    width: 200px;
    height: 200px;
    top: 10%;
    right: 15%;
    animation-delay: 0s;
}

.shape-2 {
    width: 150px;
    height: 150px;
    bottom: 15%;
    left: 10%;
    animation-delay: 5s;
}

.shape-3 {
    width: 100px;
    height: 100px;
    top: 60%;
    right: 30%;
    animation-delay: 10s;
}

@keyframes floatShapes {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
        opacity: 0.3;
    }
    50% {
        transform: translateY(-20px) rotate(180deg);
        opacity: 0.6;
    }
}

.projects-section-modern .container {
    position: relative;
    z-index: 2;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

.projects-header-modern {
    text-align: center;
    margin-bottom: 60px;
}

.projects-header-modern .section-badge-modern {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 12px 24px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 32px;
    border: 1px solid rgba(59, 130, 246, 0.2);
    backdrop-filter: blur(10px);
}

body.dark .projects-header-modern .section-badge-modern {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
    border-color: rgba(59, 130, 246, 0.3);
}

.projects-header-modern .badge-icon-modern {
    width: 24px;
    height: 24px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 12px;
}

.projects-header-modern .section-title-modern {
    font-size: 48px;
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 24px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.projects-header-modern .title-primary {
    color: #1a202c;
}

body.dark .projects-header-modern .title-primary {
    color: #f1f5f9;
}

.projects-header-modern .title-accent {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.projects-header-modern .section-description-modern {
    font-size: 18px;
    color: #64748b;
    line-height: 1.7;
    max-width: 700px;
    margin: 0 auto;
}

body.dark .projects-header-modern .section-description-modern {
    color: #94a3b8;
}

.project-filters-modern {
    display: flex;
    justify-content: center;
    gap: 16px;
    margin-bottom: 50px;
    flex-wrap: wrap;
}

.filter-btn-modern {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: rgba(255, 255, 255, 0.8);
    border: 1px solid rgba(59, 130, 246, 0.2);
    border-radius: 50px;
    color: #64748b;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.filter-btn-modern:hover,
.filter-btn-modern.active {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

body.dark .filter-btn-modern {
    background: rgba(30, 41, 59, 0.8);
    border-color: rgba(51, 65, 85, 0.5);
    color: #94a3b8;
}

body.dark .filter-btn-modern:hover,
body.dark .filter-btn-modern.active {
    background: #60a5fa;
    color: #0f172a;
    border-color: #60a5fa;
}

.projects-grid-modern {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 80px;
}

.project-card-modern {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(226, 232, 240, 0.5);
    border-radius: 24px;
    overflow: hidden;
    transition: all 0.4s ease;
    position: relative;
    display: flex;
    flex-direction: column;
    height: 100%;
}

body.dark .project-card-modern {
    background: rgba(30, 41, 59, 0.9);
    border-color: rgba(51, 65, 85, 0.5);
}

.project-card-modern:hover {
    transform: translateY(-12px);
    box-shadow: 0 25px 60px rgba(59, 130, 246, 0.15);
    border-color: rgba(59, 130, 246, 0.3);
}

body.dark .project-card-modern:hover {
    box-shadow: 0 25px 60px rgba(59, 130, 246, 0.25);
}

.project-image-modern {
    position: relative;
    height: 160px;
    overflow: hidden;
}

.project-image-modern img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.project-card-modern:hover .project-image-modern img {
    transform: scale(1.1);
}

.project-placeholder-modern {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.project-placeholder-modern.mobile {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.project-placeholder-modern.ecommerce {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
}

.placeholder-icon-modern {
    color: white;
    font-size: 48px;
    z-index: 2;
}

.project-overlay-modern {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(0, 0, 0, 0.8) 0%, rgba(59, 130, 246, 0.8) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.4s ease;
    backdrop-filter: blur(10px);
}

.project-card-modern:hover .project-overlay-modern {
    opacity: 1;
}

.overlay-content-modern {
    text-align: center;
    transform: translateY(20px);
    transition: transform 0.4s ease;
}

.project-card-modern:hover .overlay-content-modern {
    transform: translateY(0);
}

.project-actions-modern {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    justify-content: center;
}

.action-btn-modern {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    backdrop-filter: blur(20px);
}

.action-btn-modern.primary {
    background: rgba(255, 255, 255, 0.9);
    color: #1a202c;
}

.action-btn-modern.secondary {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.action-btn-modern:hover {
    transform: translateY(-2px) scale(1.05);
}

.project-status-modern {
    position: absolute;
    top: 16px;
    right: 16px;
    z-index: 3;
}

.status-badge-modern {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    backdrop-filter: blur(10px);
}

.status-badge-modern.completed {
    background: rgba(16, 185, 129, 0.9);
    color: white;
}

.status-badge-modern.in-progress {
    background: rgba(245, 158, 11, 0.9);
    color: white;
}

.project-content-modern {
    padding: 18px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.project-header-modern {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 16px;
}

.project-meta-modern {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.project-category-modern {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    align-self: flex-start;
}

body.dark .project-category-modern {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
}

.project-client-modern {
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
}

body.dark .project-client-modern {
    color: #94a3b8;
}

.project-rating-modern {
    display: flex;
    align-items: center;
}

.stars-modern {
    display: flex;
    gap: 2px;
}

.stars-modern i {
    color: #fbbf24;
    font-size: 14px;
}

.project-title-modern {
    font-size: 20px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 12px;
    line-height: 1.3;
}

body.dark .project-title-modern {
    color: #f1f5f9;
}

.project-description-modern {
    color: #64748b;
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 12px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

body.dark .project-description-modern {
    color: #94a3b8;
}

.project-technologies-modern {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.tech-badge-modern {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 4px 12px;
    border-radius: 16px;
    font-size: 12px;
    font-weight: 500;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

.tech-badge-modern.more {
    background: rgba(107, 114, 128, 0.1);
    color: #6b7280;
    border-color: rgba(107, 114, 128, 0.2);
}

body.dark .tech-badge-modern {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
    border-color: rgba(59, 130, 246, 0.3);
}

.project-footer-modern {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 16px;
    border-top: 1px solid rgba(226, 232, 240, 0.5);
    margin-top: auto;
    gap: 16px;
}

body.dark .project-footer-modern {
    border-color: rgba(51, 65, 85, 0.5);
}

.project-stats-modern {
    display: flex;
    gap: 16px;
}

.stat-modern {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
}

body.dark .stat-modern {
    color: #94a3b8;
}

.stat-modern i {
    color: #3b82f6;
    font-size: 11px;
}

body.dark .stat-modern i {
    color: #60a5fa;
}

.learn-more-btn-modern {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: transparent;
    border: 1px solid #3b82f6;
    border-radius: 20px;
    color: #3b82f6;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.learn-more-btn-modern:hover {
    background: #3b82f6;
    color: white;
    transform: translateX(4px);
}

.learn-more-btn-modern i {
    transition: transform 0.3s ease;
}

.learn-more-btn-modern:hover i {
    transform: translateX(2px);
}

body.dark .learn-more-btn-modern {
    border-color: #60a5fa;
    color: #60a5fa;
}

body.dark .learn-more-btn-modern:hover {
    background: #60a5fa;
    color: #0f172a;
}

.projects-cta-modern {
    text-align: center;
}

.projects-cta-modern .cta-card-modern {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(226, 232, 240, 0.5);
    border-radius: 24px;
    padding: 50px 40px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
}

body.dark .projects-cta-modern .cta-card-modern {
    background: rgba(30, 41, 59, 0.9);
    border-color: rgba(51, 65, 85, 0.5);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
}

.projects-cta-modern .cta-icon-modern {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
    color: white;
    font-size: 24px;
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
}

.projects-cta-modern .cta-content-modern h3 {
    font-size: 32px;
    font-weight: 800;
    color: #1a202c;
    margin-bottom: 16px;
    line-height: 1.2;
}

body.dark .projects-cta-modern .cta-content-modern h3 {
    color: #f1f5f9;
}

.projects-cta-modern .cta-content-modern p {
    color: #64748b;
    font-size: 18px;
    line-height: 1.6;
    margin-bottom: 32px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

body.dark .projects-cta-modern .cta-content-modern p {
    color: #94a3b8;
}

.projects-cta-modern .cta-buttons-modern {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
}

.projects-cta-modern .btn-primary-modern,
.projects-cta-modern .btn-secondary-modern {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 32px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
}

.projects-cta-modern .btn-primary-modern {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

.projects-cta-modern .btn-primary-modern:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(59, 130, 246, 0.4);
    color: white;
}

.projects-cta-modern .btn-secondary-modern {
    background: transparent;
    color: #3b82f6;
    border: 2px solid #3b82f6;
}

.projects-cta-modern .btn-secondary-modern:hover {
    background: #3b82f6;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

body.dark .projects-cta-modern .btn-secondary-modern {
    color: #60a5fa;
    border-color: #60a5fa;
}

body.dark .projects-cta-modern .btn-secondary-modern:hover {
    background: #60a5fa;
    color: #0f172a;
}

.animate-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.animate-on-scroll.animate {
    opacity: 1;
    transform: translateY(0);
}

@media (max-width: 768px) {
    .projects-section-modern {
        padding: 80px 0;
    }
    
    .projects-section-modern .container {
        padding: 0 16px;
    }
    
    .projects-header-modern .section-title-modern {
        font-size: 32px;
    }
    
    .projects-header-modern .section-description-modern {
        font-size: 16px;
    }
    
    .projects-grid-modern {
        grid-template-columns: 1fr;
        gap: 24px;
        margin-bottom: 60px;
    }
    
    .project-filters-modern {
        margin: 0 16px 40px;
        gap: 12px;
    }
    
    .filter-btn-modern {
        padding: 10px 16px;
        font-size: 13px;
    }
    
    .project-content-modern {
        padding: 20px;
    }
    
    .project-header-modern {
        flex-direction: column;
        gap: 12px;
        align-items: flex-start;
    }
    
    .project-footer-modern {
        flex-direction: column;
        gap: 16px;
        align-items: stretch;
    }
    
    .project-stats-modern {
        justify-content: center;
    }
    
    .learn-more-btn-modern {
        justify-content: center;
    }
    
    .projects-cta-modern .cta-card-modern {
        padding: 40px 30px;
    }
    
    .projects-cta-modern .cta-content-modern h3 {
        font-size: 24px;
    }
    
    .projects-cta-modern .cta-buttons-modern {
        flex-direction: column;
        align-items: center;
    }
    
    .projects-cta-modern .btn-primary-modern,
    .projects-cta-modern .btn-secondary-modern {
        width: 100%;
        max-width: 280px;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .projects-section-modern {
        padding: 60px 0;
    }
    
    .projects-header-modern .section-title-modern {
        font-size: 28px;
    }
    
    .project-filters-modern {
        flex-direction: column;
        align-items: center;
    }
    
    .filter-btn-modern {
        width: 200px;
        justify-content: center;
    }
    
    .project-actions-modern {
        flex-direction: column;
        gap: 8px;
    }
    
    .action-btn-modern {
        width: 100%;
        justify-content: center;
    }
    
    .projects-cta-modern .cta-card-modern {
        padding: 30px 20px;
    }
    
    .projects-cta-modern .cta-content-modern h3 {
        font-size: 20px;
    }
    
    .projects-cta-modern .cta-content-modern p {
        font-size: 16px;
    }
}
</style>

<script>
function initProjectsAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    document.querySelectorAll('.projects-section-modern .animate-on-scroll').forEach(el => {
        observer.observe(el);
    });
}

// Project filtering
function initProjectFilters() {
    const filterBtns = document.querySelectorAll('.filter-btn-modern');
    const projectCards = document.querySelectorAll('.project-card-modern');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.filter;
            
            // Update active button
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            // Filter projects
            projectCards.forEach(card => {
                const category = card.dataset.category;
                if (filter === 'all' || category === filter) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
}

function showProjectDetails(projectId) {
    // Placeholder function for project details modal
    console.log('Show project details for ID:', projectId);
}

document.addEventListener('DOMContentLoaded', function() {
    initProjectsAnimations();
    initProjectFilters();
});
</script>