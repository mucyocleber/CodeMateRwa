<!-- Professional Government-Style Team Section -->
<section class="team-section-professional" id="team">
    <div class="container">
        <!-- Professional Header -->
        <div class="team-header-professional animate-on-scroll">
            <div class="section-badge-professional">
                <i class="fas fa-users"></i>
                <span>Our Expert Team</span>
            </div>
            <h2 class="section-title-professional">Meet Our Expert Team</h2>
            <p class="section-description-professional">
                Dedicated professionals committed to delivering excellence and driving innovation in Rwanda's technology sector.
            </p>
        </div>

        <!-- Team Grid -->
        <div class="team-grid-professional">
            <?php if (!empty($team_members)): ?>
                <?php foreach ($team_members as $index => $member): ?>
                    <div class="team-card-professional animate-on-scroll" data-delay="<?= $index * 100 ?>">
                        <div class="member-photo" onclick="viewImage('<?= !empty($member['avatar']) ? 'uploads/team/' . htmlspecialchars($member['avatar']) : '' ?>', '<?= htmlspecialchars($member['full_name']) ?>')">
                            <?php if (!empty($member['avatar'])): ?>
                                <img src="uploads/team/<?= htmlspecialchars($member['avatar']) ?>" alt="<?= htmlspecialchars($member['full_name']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="photo-placeholder">
                                    <span><?= strtoupper(substr($member['full_name'], 0, 2)) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="member-info">
                            <h3 class="member-name"><?= htmlspecialchars($member['full_name']) ?></h3>
                            <p class="member-position"><?= htmlspecialchars($member['position']) ?></p>
                            <p class="member-bio"><?= htmlspecialchars(substr($member['bio'] ?? 'Dedicated professional with expertise in technology solutions.', 0, 120)) ?>...</p>
                            
                            <?php if (!empty($member['skills'])): ?>
                                <div class="member-skills">
                                    <?php 
                                    $skills = explode(',', $member['skills']);
                                    foreach (array_slice($skills, 0, 4) as $skill): ?>
                                        <span class="skill-badge"><?= htmlspecialchars(trim($skill)) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="member-contact">
                                <?php if (!empty($member['linkedin_url'])): ?>
                                    <a href="<?= htmlspecialchars($member['linkedin_url']) ?>" target="_blank" class="contact-link linkedin">
                                        <i class="fab fa-linkedin-in"></i>
                                        <span>LinkedIn</span>
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($member['github_url'])): ?>
                                    <a href="<?= htmlspecialchars($member['github_url']) ?>" target="_blank" class="contact-link github">
                                        <i class="fab fa-github"></i>
                                        <span>GitHub</span>
                                    </a>
                                <?php endif; ?>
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
                        'bio' => 'Visionary leader with 8+ years in software development and tech entrepreneurship, driving Rwanda\'s digital transformation.',
                        'skills' => 'Leadership,Strategy,Full-Stack Development,Business Development'
                    ],
                    [
                        'full_name' => 'Marie Grace Uwimana',
                        'position' => 'Chief Technology Officer',
                        'bio' => 'Technical architect specializing in scalable systems and emerging technologies with focus on enterprise solutions.',
                        'skills' => 'System Architecture,DevOps,Cloud Computing,Team Management'
                    ],
                    [
                        'full_name' => 'Patrick Mugabo',
                        'position' => 'Lead Frontend Developer',
                        'bio' => 'UI/UX expert creating beautiful and intuitive user experiences with modern web technologies and design principles.',
                        'skills' => 'React,Vue.js,UI/UX Design,Mobile Development'
                    ],
                    [
                        'full_name' => 'Sarah Mukamana',
                        'position' => 'Senior Backend Developer',
                        'bio' => 'Backend specialist focused on robust APIs, database optimization, and server-side architecture solutions.',
                        'skills' => 'Node.js,Python,Database Design,API Development'
                    ],
                    [
                        'full_name' => 'David Nkurunziza',
                        'position' => 'DevOps Engineer',
                        'bio' => 'Infrastructure expert ensuring seamless deployment, scalability, and system reliability across all platforms.',
                        'skills' => 'AWS,Docker,Kubernetes,CI/CD'
                    ],
                    [
                        'full_name' => 'Alice Nyirahabimana',
                        'position' => 'Product Manager',
                        'bio' => 'Strategic thinker bridging technology and business requirements to deliver exceptional user-centered products.',
                        'skills' => 'Product Strategy,Agile,Market Research,Analytics'
                    ]
                ];
                
                foreach ($fallback_team as $index => $member): ?>
                    <div class="team-card-professional animate-on-scroll" data-delay="<?= $index * 100 ?>">
                        <div class="member-photo" onclick="viewImage('', '<?= htmlspecialchars($member['full_name']) ?>')">
                            <div class="photo-placeholder">
                                <span><?= strtoupper(substr($member['full_name'], 0, 2)) ?></span>
                            </div>
                        </div>
                        
                        <div class="member-info">
                            <h3 class="member-name"><?= htmlspecialchars($member['full_name']) ?></h3>
                            <p class="member-position"><?= htmlspecialchars($member['position']) ?></p>
                            <p class="member-bio"><?= htmlspecialchars(substr($member['bio'], 0, 120)) ?>...</p>
                            
                            <div class="member-skills">
                                <?php 
                                $skills = explode(',', $member['skills']);
                                foreach (array_slice($skills, 0, 4) as $skill): ?>
                                    <span class="skill-badge"><?= htmlspecialchars(trim($skill)) ?></span>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="member-contact">
                                <a href="#" class="contact-link linkedin">
                                    <i class="fab fa-linkedin-in"></i>
                                    <span>LinkedIn</span>
                                </a>
                                <a href="#" class="contact-link github">
                                    <i class="fab fa-github"></i>
                                    <span>GitHub</span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Team CTA -->
        <div class="team-cta-professional animate-on-scroll" data-delay="600">
            <div class="cta-content">
                <h3>Join Our Professional Team</h3>
                <p>We're always looking for talented professionals to join our mission of driving Rwanda's digital transformation.</p>
                <div class="cta-buttons">
                    <a href="careers.php" class="btn-primary-professional">
                        <i class="fas fa-briefcase"></i>
                        View Careers
                    </a>
                    <a href="team.php" class="btn-secondary-professional">
                        <i class="fas fa-users"></i>
                        Meet Full Team
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Image Modal -->
<div id="imageModal" class="image-modal" onclick="closeImageModal()">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <img id="modalImage" src="" alt="">
        <div class="modal-caption" id="modalCaption"></div>
    </div>
</div>

<style>
/* Professional Team Section */
.team-section-professional {
    padding: 100px 0;
    background: #f8fafc;
    position: relative;
}

body.dark .team-section-professional {
    background: #0f172a;
}

.team-section-professional .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

/* Professional Header */
.team-header-professional {
    text-align: center;
    margin-bottom: 60px;
}

.section-badge-professional {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #3b82f6;
    color: white;
    padding: 8px 20px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 24px;
}

.section-title-professional {
    font-size: 36px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 16px;
    line-height: 1.2;
}

body.dark .section-title-professional {
    color: #f1f5f9;
}

.section-description-professional {
    font-size: 18px;
    color: #64748b;
    line-height: 1.6;
    max-width: 600px;
    margin: 0 auto;
}

body.dark .section-description-professional {
    color: #94a3b8;
}

/* Team Grid */
.team-grid-professional {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 32px;
    margin-bottom: 60px;
}

.team-card-professional {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 32px 24px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    position: relative;
    overflow: hidden;
}

body.dark .team-card-professional {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.team-card-professional:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
    border-color: #3b82f6;
}

body.dark .team-card-professional:hover {
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    border-color: #60a5fa;
}

/* Member Photo */
.member-photo {
    width: 200px;
    height: 200px;
    border-radius: 12px;
    overflow: hidden;
    margin: 0 auto 24px;
    border: 2px solid #e2e8f0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    cursor: pointer;
    transition: all 0.3s ease;
}

.member-photo:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

body.dark .member-photo {
    border-color: #334155;
}

.member-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.photo-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 48px;
    font-weight: 600;
}

/* Member Info */
.member-info {
    text-align: center;
}

.member-name {
    font-size: 20px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 8px;
    line-height: 1.3;
}

body.dark .member-name {
    color: #f1f5f9;
}

.member-position {
    font-size: 16px;
    color: #3b82f6;
    font-weight: 600;
    margin-bottom: 12px;
}

body.dark .member-position {
    color: #60a5fa;
}

.member-bio {
    font-size: 14px;
    color: #64748b;
    line-height: 1.5;
    margin-bottom: 16px;
}

body.dark .member-bio {
    color: #94a3b8;
}

/* Member Skills */
.member-skills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    justify-content: center;
    margin-bottom: 20px;
}

.skill-badge {
    background: #f1f5f9;
    color: #475569;
    padding: 4px 12px;
    border-radius: 16px;
    font-size: 12px;
    font-weight: 500;
    border: 1px solid #e2e8f0;
}

body.dark .skill-badge {
    background: #334155;
    color: #cbd5e1;
    border-color: #475569;
}

/* Member Contact */
.member-contact {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
}

.contact-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    color: #64748b;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    min-width: 100px;
    justify-content: center;
}

body.dark .contact-link {
    background: #334155;
    border-color: #475569;
    color: #94a3b8;
}

.contact-link.linkedin:hover {
    background: #0077b5;
    border-color: #0077b5;
    color: white;
    transform: translateY(-2px);
}

.contact-link.github:hover {
    background: #333;
    border-color: #333;
    color: white;
    transform: translateY(-2px);
}

.contact-link span {
    font-size: 13px;
}

/* Team CTA */
.team-cta-professional {
    text-align: center;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 40px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

body.dark .team-cta-professional {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.cta-content h3 {
    font-size: 24px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 12px;
}

body.dark .cta-content h3 {
    color: #f1f5f9;
}

.cta-content p {
    font-size: 16px;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 24px;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

body.dark .cta-content p {
    color: #94a3b8;
}

.cta-buttons {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
}

.btn-primary-professional,
.btn-secondary-professional {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    min-width: 140px;
    justify-content: center;
}

.btn-primary-professional {
    background: #3b82f6;
    color: white;
    border: 1px solid #3b82f6;
}

.btn-primary-professional:hover {
    background: #1d4ed8;
    border-color: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.btn-secondary-professional {
    background: transparent;
    color: #3b82f6;
    border: 1px solid #3b82f6;
}

.btn-secondary-professional:hover {
    background: #3b82f6;
    color: white;
    transform: translateY(-2px);
}

body.dark .btn-secondary-professional {
    color: #60a5fa;
    border-color: #60a5fa;
}

body.dark .btn-secondary-professional:hover {
    background: #60a5fa;
    color: #0f172a;
}

/* Animations */
.animate-on-scroll {
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.6s ease;
}

.animate-on-scroll.animate {
    opacity: 1;
    transform: translateY(0);
}

/* Image Modal */
.image-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.9);
    backdrop-filter: blur(5px);
}

.modal-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    padding: 20px;
    width: 90%;
    max-width: 500px;
    text-align: center;
}

.close-modal {
    position: absolute;
    top: -10px;
    right: 10px;
    color: white;
    font-size: 30px;
    font-weight: bold;
    cursor: pointer;
    z-index: 10000;
    background: rgba(0, 0, 0, 0.5);
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.close-modal:hover {
    opacity: 0.7;
}

#modalImage {
    width: 100%;
    height: auto;
    max-height: 70vh;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
    object-fit: contain;
}

.modal-caption {
    color: white;
    font-size: 18px;
    font-weight: 600;
    margin-top: 16px;
    text-align: center;
}

/* Responsive Design */
@media (max-width: 768px) {
    .team-section-professional {
        padding: 60px 0;
    }
    
    .team-section-professional .container {
        padding: 0 16px;
    }
    
    .section-title-professional {
        font-size: 28px;
    }
    
    .team-grid-professional {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    .team-card-professional {
        padding: 20px;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .btn-primary-professional,
    .btn-secondary-professional {
        width: 100%;
        max-width: 200px;
    }
}

@media (max-width: 480px) {
    .section-title-professional {
        font-size: 24px;
    }
    
    .team-cta-professional {
        padding: 30px 20px;
    }
    
    .member-skills {
        gap: 6px;
    }
    
    .skill-badge {
        font-size: 11px;
        padding: 3px 8px;
    }
    
    .member-photo {
        width: 180px;
        height: 180px;
    }
    
    .modal-content {
        width: 95%;
        max-width: 350px;
        padding: 15px;
    }
    
    .close-modal {
        top: -15px;
        right: 5px;
        font-size: 24px;
        width: 35px;
        height: 35px;
    }
    
    #modalImage {
        max-height: 60vh;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize team animations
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
    
    document.querySelectorAll('.team-section-professional .animate-on-scroll').forEach(el => {
        observer.observe(el);
    });
});

// Image Modal Functions
function viewImage(imageSrc, memberName) {
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    const caption = document.getElementById('modalCaption');
    
    if (imageSrc && imageSrc.trim() !== '') {
        modal.style.display = 'block';
        modalImg.src = imageSrc;
        caption.textContent = memberName;
        document.body.style.overflow = 'hidden';
    }
}

function closeImageModal() {
    const modal = document.getElementById('imageModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeImageModal();
    }
});
</script>