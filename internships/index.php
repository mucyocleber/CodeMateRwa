<?php
$page_title = "Internships";
include '../includes/header.php';
?>

<style>
/* Modern Internships Page Styling */
.internships-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 120px 0 80px;
    position: relative;
    overflow: hidden;
}

.internships-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
}

.hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: white;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
    background: linear-gradient(45deg, #ffffff, #e0e7ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: 1.25rem;
    margin-bottom: 2rem;
    opacity: 0.9;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 3rem;
    margin-top: 3rem;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    display: block;
}

.stat-label {
    font-size: 0.9rem;
    opacity: 0.8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}

.programs-section {
    padding: 80px 0;
    background: #ffffff;
}

.section-header {
    text-align: center;
    margin-bottom: 4rem;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1rem;
}

.section-description {
    font-size: 1.1rem;
    color: #64748b;
    max-width: 600px;
    margin: 0 auto;
}

.programs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.program-card {
    background: white;
    border-radius: 20px;
    padding: 2.5rem;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    border: 1px solid #f1f5f9;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.program-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #3b82f6, #8b5cf6);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.program-card:hover::before {
    transform: scaleX(1);
}

.program-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 60px rgba(59, 130, 246, 0.15);
}

.program-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
    color: white;
    font-size: 1.5rem;
}

.program-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1rem;
}

.program-description {
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.program-features {
    list-style: none;
    margin-bottom: 2rem;
}

.program-features li {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
    color: #475569;
    font-size: 0.9rem;
}

.program-features li::before {
    content: '✓';
    color: #10b981;
    font-weight: bold;
}

.apply-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    color: white;
    padding: 12px 24px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.apply-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
    text-decoration: none;
    color: white;
}

.requirements-section {
    padding: 80px 0;
    background: #f8fafc;
}

.requirements-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.requirement-card {
    background: white;
    padding: 2rem;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.requirement-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
    color: #3b82f6;
    font-size: 1.2rem;
}

.requirement-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 0.5rem;
}

.requirement-text {
    color: #64748b;
    line-height: 1.5;
}

/* Dark Theme Support */
body.dark .programs-section {
    background: #0f172a;
}

body.dark .section-title {
    color: #f1f5f9;
}

body.dark .section-description {
    color: #94a3b8;
}

body.dark .program-card {
    background: #1e293b;
    border-color: #334155;
}

body.dark .program-title {
    color: #f1f5f9;
}

body.dark .program-description {
    color: #94a3b8;
}

body.dark .program-features li {
    color: #cbd5e1;
}

body.dark .requirements-section {
    background: #1e293b;
}

body.dark .requirement-card {
    background: #334155;
}

body.dark .requirement-icon {
    background: linear-gradient(135deg, #334155, #475569);
    color: #60a5fa;
}

body.dark .requirement-title {
    color: #f1f5f9;
}

body.dark .requirement-text {
    color: #94a3b8;
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-stats {
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .programs-grid {
        grid-template-columns: 1fr;
    }
    
    .program-card {
        padding: 2rem;
    }
}
</style>

<main>
    <!-- Hero Section -->
    <section class="internships-hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Internship Program</h1>
                <p class="hero-subtitle">Launch your tech career with hands-on experience, expert mentorship, and real-world projects at CodeMateRwa</p>
                
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">Successful Interns</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">3</span>
                        <span class="stat-label">Program Tracks</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">6</span>
                        <span class="stat-label">Months Duration</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="programs-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Choose Your Path</h2>
                <p class="section-description">Select from our specialized internship tracks designed to give you industry-relevant skills and experience</p>
            </div>
            
            <div class="programs-grid">
                <div class="program-card">
                    <div class="program-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3 class="program-title">Software Development</h3>
                    <p class="program-description">Master full-stack development with modern technologies including React, Node.js, and cloud platforms.</p>
                    <ul class="program-features">
                        <li>Frontend & Backend Development</li>
                        <li>Database Design & Management</li>
                        <li>API Development & Integration</li>
                        <li>Version Control with Git</li>
                        <li>Agile Development Practices</li>
                    </ul>
                    <a href="apply.php" class="apply-btn">
                        <span>Apply Now</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="program-card">
                    <div class="program-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3 class="program-title">Digital Marketing</h3>
                    <p class="program-description">Learn comprehensive digital marketing strategies, analytics, and campaign management for modern businesses.</p>
                    <ul class="program-features">
                        <li>Social Media Marketing</li>
                        <li>SEO & Content Strategy</li>
                        <li>Google Ads & Analytics</li>
                        <li>Email Marketing Campaigns</li>
                        <li>Brand Development</li>
                    </ul>
                    <a href="apply.php" class="apply-btn">
                        <span>Apply Now</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="program-card">
                    <div class="program-icon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h3 class="program-title">UI/UX Design</h3>
                    <p class="program-description">Create exceptional user experiences through design thinking, prototyping, and user research methodologies.</p>
                    <ul class="program-features">
                        <li>User Research & Testing</li>
                        <li>Wireframing & Prototyping</li>
                        <li>Design Systems & Guidelines</li>
                        <li>Figma & Adobe Creative Suite</li>
                        <li>Responsive Design Principles</li>
                    </ul>
                    <a href="apply.php" class="apply-btn">
                        <span>Apply Now</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Requirements Section -->
    <section class="requirements-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">What We're Looking For</h2>
                <p class="section-description">Join our community of passionate learners and future tech leaders</p>
            </div>
            
            <div class="requirements-grid">
                <div class="requirement-card">
                    <div class="requirement-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3 class="requirement-title">Education</h3>
                    <p class="requirement-text">Currently enrolled in university or recent graduate in relevant field</p>
                </div>
                
                <div class="requirement-card">
                    <div class="requirement-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="requirement-title">Passion</h3>
                    <p class="requirement-text">Strong enthusiasm for technology and continuous learning</p>
                </div>
                
                <div class="requirement-card">
                    <div class="requirement-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="requirement-title">Collaboration</h3>
                    <p class="requirement-text">Excellent communication skills and ability to work in teams</p>
                </div>
                
                <div class="requirement-card">
                    <div class="requirement-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="requirement-title">Commitment</h3>
                    <p class="requirement-text">Available for 6-month full-time internship program</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>