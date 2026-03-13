<!-- Modern Professional Services Section -->
<section class="services-section-modern" id="services">
    <div class="services-background">
        <div class="floating-elements">
            <div class="element element-1"></div>
            <div class="element element-2"></div>
            <div class="element element-3"></div>
        </div>
    </div>
    
    <div class="container">
        <!-- Section Header -->
        <div class="services-header-modern animate-on-scroll">
            <div class="section-badge-modern">
                <div class="badge-icon-modern">
                    <i class="fas fa-cogs"></i>
                </div>
                <span>Our Services</span>
            </div>
            <h2 class="section-title-modern">
                <span class="title-primary">Professional Tech</span>
                <span class="title-accent">Solutions</span>
            </h2>
            <p class="section-description-modern">
                We deliver cutting-edge technology services designed to transform your business and accelerate your digital growth. From concept to deployment, we provide comprehensive solutions tailored to your unique needs.
            </p>
        </div>

        <!-- Services Grid -->
        <div class="services-grid-modern">
            <?php if (!empty($featured_services)): ?>
                <?php foreach ($featured_services as $index => $service): ?>
                    <div class="service-card-modern animate-on-scroll" data-delay="<?= $index * 100 ?>">
                        <div class="service-header-modern">
                            <?php if (!empty($service['image'])): ?>
                                <div class="service-image-modern">
                                    <img src="uploads/services/<?= htmlspecialchars($service['image']) ?>" alt="<?= htmlspecialchars($service['name']) ?>">
                                    <div class="image-overlay-modern">
                                        <i class="fas fa-arrow-right"></i>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="service-icon-modern">
                                    <i class="fas fa-code"></i>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($service['is_featured']): ?>
                                <div class="featured-badge-modern">
                                    <i class="fas fa-star"></i>
                                    <span>Featured</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="service-content-modern">
                            <div class="service-meta-modern">
                                <span class="service-type-modern"><?= ucfirst($service['service_type']) ?></span>
                                <span class="complexity-badge-modern <?= $service['complexity_level'] ?>">
                                    <?= ucfirst($service['complexity_level']) ?>
                                </span>
                            </div>
                            
                            <h3 class="service-title-modern"><?= htmlspecialchars($service['name']) ?></h3>
                            <p class="service-description-modern">
                                <?= htmlspecialchars($service['short_description'] ?? substr($service['description'], 0, 120) . '...') ?>
                            </p>
                            
                            <?php if (!empty($service['features'])): ?>
                                <div class="service-features-modern">
                                    <?php 
                                    $features = explode(',', $service['features']);
                                    foreach (array_slice($features, 0, 3) as $feature): ?>
                                        <div class="feature-item-modern">
                                            <i class="fas fa-check"></i>
                                            <span><?= htmlspecialchars(trim($feature)) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($service['technologies'])): ?>
                                <div class="service-technologies-modern">
                                    <?php 
                                    $techs = explode(',', $service['technologies']);
                                    foreach (array_slice($techs, 0, 4) as $tech): ?>
                                        <span class="tech-tag-modern"><?= htmlspecialchars(trim($tech)) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="service-footer-modern">
                            <?php if (!empty($service['delivery_time'])): ?>
                                <div class="delivery-info-modern">
                                    <i class="fas fa-clock"></i>
                                    <span><?= htmlspecialchars($service['delivery_time']) ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <a href="service-details.php?slug=<?= urlencode($service['slug']) ?>" class="service-btn-modern">
                                <span>Learn More</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Fallback Services -->
                <div class="service-card-modern animate-on-scroll">
                    <div class="service-header-modern">
                        <div class="service-icon-modern web-dev">
                            <i class="fas fa-code"></i>
                        </div>
                    </div>
                    <div class="service-content-modern">
                        <div class="service-meta-modern">
                            <span class="service-type-modern">Development</span>
                            <span class="complexity-badge-modern standard">Standard</span>
                        </div>
                        <h3 class="service-title-modern">Web Development</h3>
                        <p class="service-description-modern">Custom websites and web applications built with modern technologies and best practices.</p>
                        <div class="service-features-modern">
                            <div class="feature-item-modern">
                                <i class="fas fa-check"></i>
                                <span>Responsive Design</span>
                            </div>
                            <div class="feature-item-modern">
                                <i class="fas fa-check"></i>
                                <span>SEO Optimized</span>
                            </div>
                            <div class="feature-item-modern">
                                <i class="fas fa-check"></i>
                                <span>Fast Performance</span>
                            </div>
                        </div>
                        <div class="service-technologies-modern">
                            <span class="tech-tag-modern">React</span>
                            <span class="tech-tag-modern">Node.js</span>
                            <span class="tech-tag-modern">PHP</span>
                            <span class="tech-tag-modern">MySQL</span>
                        </div>
                    </div>
                    <div class="service-footer-modern">
                        <div class="delivery-info-modern">
                            <i class="fas fa-clock"></i>
                            <span>2-4 weeks</span>
                        </div>
                        <a href="services.php" class="service-btn-modern">
                            <span>Learn More</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="service-card-modern animate-on-scroll" data-delay="100">
                    <div class="service-header-modern">
                        <div class="service-icon-modern mobile-dev">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                    </div>
                    <div class="service-content-modern">
                        <div class="service-meta-modern">
                            <span class="service-type-modern">Development</span>
                            <span class="complexity-badge-modern advanced">Advanced</span>
                        </div>
                        <h3 class="service-title-modern">Mobile Development</h3>
                        <p class="service-description-modern">Native and cross-platform mobile applications for iOS and Android devices.</p>
                        <div class="service-features-modern">
                            <div class="feature-item-modern">
                                <i class="fas fa-check"></i>
                                <span>Cross-Platform</span>
                            </div>
                            <div class="feature-item-modern">
                                <i class="fas fa-check"></i>
                                <span>Native Performance</span>
                            </div>
                            <div class="feature-item-modern">
                                <i class="fas fa-check"></i>
                                <span>App Store Ready</span>
                            </div>
                        </div>
                        <div class="service-technologies-modern">
                            <span class="tech-tag-modern">Flutter</span>
                            <span class="tech-tag-modern">React Native</span>
                            <span class="tech-tag-modern">Swift</span>
                            <span class="tech-tag-modern">Kotlin</span>
                        </div>
                    </div>
                    <div class="service-footer-modern">
                        <div class="delivery-info-modern">
                            <i class="fas fa-clock"></i>
                            <span>4-8 weeks</span>
                        </div>
                        <a href="services.php" class="service-btn-modern">
                            <span>Learn More</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="service-card-modern animate-on-scroll" data-delay="200">
                    <div class="service-header-modern">
                        <div class="service-icon-modern training">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                    </div>
                    <div class="service-content-modern">
                        <div class="service-meta-modern">
                            <span class="service-type-modern">Training</span>
                            <span class="complexity-badge-modern basic">Basic</span>
                        </div>
                        <h3 class="service-title-modern">Tech Training</h3>
                        <p class="service-description-modern">Comprehensive training programs and workshops for developers and tech enthusiasts.</p>
                        <div class="service-features-modern">
                            <div class="feature-item-modern">
                                <i class="fas fa-check"></i>
                                <span>Hands-on Learning</span>
                            </div>
                            <div class="feature-item-modern">
                                <i class="fas fa-check"></i>
                                <span>Expert Instructors</span>
                            </div>
                            <div class="feature-item-modern">
                                <i class="fas fa-check"></i>
                                <span>Certification</span>
                            </div>
                        </div>
                        <div class="service-technologies-modern">
                            <span class="tech-tag-modern">JavaScript</span>
                            <span class="tech-tag-modern">Python</span>
                            <span class="tech-tag-modern">Git</span>
                            <span class="tech-tag-modern">AWS</span>
                        </div>
                    </div>
                    <div class="service-footer-modern">
                        <div class="delivery-info-modern">
                            <i class="fas fa-clock"></i>
                            <span>1-3 months</span>
                        </div>
                        <a href="services.php" class="service-btn-modern">
                            <span>Learn More</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Services CTA -->
        <div class="services-cta-modern animate-on-scroll" data-delay="400">
            <div class="cta-card-modern">
                <div class="cta-icon-modern">
                    <i class="fas fa-rocket"></i>
                </div>
                <div class="cta-content-modern">
                    <h3>Ready to Transform Your Business?</h3>
                    <p>Let's collaborate to bring your vision to life with our cutting-edge technology solutions. Get started with a free consultation today.</p>
                    <div class="cta-buttons-modern">
                        <a href="contact.php" class="btn-primary-modern">
                            <i class="fas fa-comments"></i>
                            <span>Get Free Consultation</span>
                        </a>
                        <a href="services.php" class="btn-secondary-modern">
                            <i class="fas fa-th-large"></i>
                            <span>View All Services</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Modern Services Section */
.services-section-modern {
    position: relative;
    padding: 120px 0;
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    overflow: hidden;
}

body.dark .services-section-modern {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
}

.services-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 1;
}

.floating-elements {
    position: relative;
    width: 100%;
    height: 100%;
}

.element {
    position: absolute;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, rgba(139, 92, 246, 0.05) 100%);
    animation: floatElements 12s ease-in-out infinite;
}

.element-1 {
    width: 200px;
    height: 200px;
    top: 10%;
    right: 15%;
    animation-delay: 0s;
}

.element-2 {
    width: 150px;
    height: 150px;
    bottom: 20%;
    left: 10%;
    animation-delay: 4s;
}

.element-3 {
    width: 100px;
    height: 100px;
    top: 60%;
    right: 30%;
    animation-delay: 8s;
}

@keyframes floatElements {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
        opacity: 0.3;
    }
    50% {
        transform: translateY(-20px) rotate(180deg);
        opacity: 0.6;
    }
}

.services-section-modern .container {
    position: relative;
    z-index: 2;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

.services-header-modern {
    text-align: center;
    margin-bottom: 80px;
}

.services-header-modern .section-badge-modern {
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

body.dark .services-header-modern .section-badge-modern {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
    border-color: rgba(59, 130, 246, 0.3);
}

.services-header-modern .badge-icon-modern {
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

.services-header-modern .section-title-modern {
    font-size: 48px;
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 24px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.services-header-modern .title-primary {
    color: #1a202c;
}

body.dark .services-header-modern .title-primary {
    color: #f1f5f9;
}

.services-header-modern .title-accent {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.services-header-modern .section-description-modern {
    font-size: 18px;
    color: #64748b;
    line-height: 1.7;
    max-width: 700px;
    margin: 0 auto;
}

body.dark .services-header-modern .section-description-modern {
    color: #94a3b8;
}

.services-grid-modern {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 80px;
}

.service-card-modern {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(226, 232, 240, 0.5);
    border-radius: 24px;
    padding: 0;
    transition: all 0.4s ease;
    overflow: hidden;
    position: relative;
    display: flex;
    flex-direction: column;
    height: 100%;
}

body.dark .service-card-modern {
    background: rgba(30, 41, 59, 0.9);
    border-color: rgba(51, 65, 85, 0.5);
}

.service-card-modern:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 60px rgba(59, 130, 246, 0.15);
    border-color: rgba(59, 130, 246, 0.3);
}

body.dark .service-card-modern:hover {
    box-shadow: 0 25px 60px rgba(59, 130, 246, 0.25);
}

.service-header-modern {
    position: relative;
    height: 120px;
    overflow: hidden;
}

.service-image-modern {
    width: 100%;
    height: 100%;
    position: relative;
}

.service-image-modern img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.service-card-modern:hover .service-image-modern img {
    transform: scale(1.1);
}

.image-overlay-modern {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(59, 130, 246, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    color: white;
    font-size: 24px;
}

.service-card-modern:hover .image-overlay-modern {
    opacity: 1;
}

.service-icon-modern {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    color: white;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
}

.service-icon-modern.web-dev {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
}

.service-icon-modern.mobile-dev {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.service-icon-modern.training {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
}

.featured-badge-modern {
    position: absolute;
    top: 16px;
    right: 16px;
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
}

.service-content-modern {
    padding: 20px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.service-meta-modern {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.service-type-modern {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

body.dark .service-type-modern {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
}

.complexity-badge-modern {
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.complexity-badge-modern.basic {
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
}

.complexity-badge-modern.standard {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
}

.complexity-badge-modern.advanced {
    background: rgba(245, 158, 11, 0.1);
    color: #f59e0b;
}

.complexity-badge-modern.enterprise {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
}

.service-title-modern {
    font-size: 24px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 12px;
    line-height: 1.3;
}

body.dark .service-title-modern {
    color: #f1f5f9;
}

.service-description-modern {
    color: #64748b;
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 16px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

body.dark .service-description-modern {
    color: #94a3b8;
}

.service-features-modern {
    margin-bottom: 20px;
}

.feature-item-modern {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
    font-size: 14px;
    color: #374151;
}

body.dark .feature-item-modern {
    color: #d1d5db;
}

.feature-item-modern i {
    color: #10b981;
    font-size: 12px;
}

.service-technologies-modern {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.tech-tag-modern {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

body.dark .tech-tag-modern {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
    border-color: rgba(59, 130, 246, 0.3);
}

.service-footer-modern {
    padding: 16px 20px;
    border-top: 1px solid rgba(226, 232, 240, 0.5);
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
    gap: 16px;
}

body.dark .service-footer-modern {
    border-color: rgba(51, 65, 85, 0.5);
}

.delivery-info-modern {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
    color: #64748b;
    font-weight: 500;
}

body.dark .delivery-info-modern {
    color: #94a3b8;
}

.delivery-info-modern i {
    color: #3b82f6;
    font-size: 12px;
}

body.dark .delivery-info-modern i {
    color: #60a5fa;
}

.service-btn-modern {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
}

.service-btn-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
    color: white;
}

.service-btn-modern i {
    transition: transform 0.3s ease;
}

.service-btn-modern:hover i {
    transform: translateX(4px);
}

.services-cta-modern {
    text-align: center;
}

.services-cta-modern .cta-card-modern {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(226, 232, 240, 0.5);
    border-radius: 24px;
    padding: 50px 40px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
}

body.dark .services-cta-modern .cta-card-modern {
    background: rgba(30, 41, 59, 0.9);
    border-color: rgba(51, 65, 85, 0.5);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
}

.services-cta-modern .cta-icon-modern {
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

.services-cta-modern .cta-content-modern h3 {
    font-size: 32px;
    font-weight: 800;
    color: #1a202c;
    margin-bottom: 16px;
    line-height: 1.2;
}

body.dark .services-cta-modern .cta-content-modern h3 {
    color: #f1f5f9;
}

.services-cta-modern .cta-content-modern p {
    color: #64748b;
    font-size: 18px;
    line-height: 1.6;
    margin-bottom: 32px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

body.dark .services-cta-modern .cta-content-modern p {
    color: #94a3b8;
}

.services-cta-modern .cta-buttons-modern {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
}

.services-cta-modern .btn-primary-modern,
.services-cta-modern .btn-secondary-modern {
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

.services-cta-modern .btn-primary-modern {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

.services-cta-modern .btn-primary-modern:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(59, 130, 246, 0.4);
    color: white;
}

.services-cta-modern .btn-secondary-modern {
    background: transparent;
    color: #3b82f6;
    border: 2px solid #3b82f6;
}

.services-cta-modern .btn-secondary-modern:hover {
    background: #3b82f6;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

body.dark .services-cta-modern .btn-secondary-modern {
    color: #60a5fa;
    border-color: #60a5fa;
}

body.dark .services-cta-modern .btn-secondary-modern:hover {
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
    .services-section-modern {
        padding: 80px 0;
    }
    
    .services-section-modern .container {
        padding: 0 16px;
    }
    
    .services-header-modern .section-title-modern {
        font-size: 32px;
    }
    
    .services-header-modern .section-description-modern {
        font-size: 16px;
    }
    
    .services-grid-modern {
        grid-template-columns: 1fr;
        gap: 24px;
        margin-bottom: 60px;
    }
    
    .service-content-modern {
        padding: 24px;
    }
    
    .service-footer-modern {
        padding: 20px 24px;
        flex-direction: column;
        gap: 20px;
        align-items: stretch;
    }
    
    .service-btn-modern {
        justify-content: center;
    }
    
    .services-cta-modern .cta-card-modern {
        padding: 40px 30px;
    }
    
    .services-cta-modern .cta-content-modern h3 {
        font-size: 24px;
    }
    
    .services-cta-modern .cta-buttons-modern {
        flex-direction: column;
        align-items: center;
    }
    
    .services-cta-modern .btn-primary-modern,
    .services-cta-modern .btn-secondary-modern {
        width: 100%;
        max-width: 280px;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .services-section-modern {
        padding: 60px 0;
    }
    
    .services-header-modern .section-title-modern {
        font-size: 28px;
    }
    
    .service-content-modern {
        padding: 20px;
    }
    
    .service-footer-modern {
        padding: 20px;
        gap: 18px;
    }
    
    .services-cta-modern .cta-card-modern {
        padding: 30px 20px;
    }
    
    .services-cta-modern .cta-content-modern h3 {
        font-size: 20px;
    }
    
    .services-cta-modern .cta-content-modern p {
        font-size: 16px;
    }
}
</style>

<script>
function initServicesAnimations() {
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
    
    document.querySelectorAll('.services-section-modern .animate-on-scroll').forEach(el => {
        observer.observe(el);
    });
}

document.addEventListener('DOMContentLoaded', function() {
    initServicesAnimations();
});
</script>