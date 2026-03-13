<?php
$page_title = 'Consulting Services - CodeMateRwa';
require_once 'includes/header.php';
require_once 'config/database.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $company = trim($_POST['company']);
    $phone = trim($_POST['phone']);
    $service_type = $_POST['service_type'] ?? 'strategy';
    $budget = $_POST['budget'] ?? 'not_specified';
    $timeline = $_POST['timeline'] ?? 'flexible';
    $project_details = trim($_POST['project_details']);
    
    if (empty($name) || empty($email) || empty($company) || empty($project_details)) {
        $error = 'required_fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'invalid_email';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO consulting_requests (name, email, company, phone, service_type, budget, timeline, project_details, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
            $stmt->execute([$name, $email, $company, $phone, $service_type, $budget, $timeline, $project_details]);
            $message = 'success';
            $_POST = [];
        } catch (PDOException $e) {
            $error = 'database_error';
        }
    }
}
?>

<div class="container">
    <main class="consulting-page">
        <!-- Hero Section -->
        <section class="consulting-hero">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-lightbulb"></i>
                    <span>Expert Guidance</span>
                </div>
                <h1>Technology <span class="highlight">Consulting</span></h1>
                <p>Strategic technology consulting to accelerate your digital transformation and business growth.</p>
            </div>
        </section>

        <!-- Services Grid -->
        <section class="consulting-services">
            <div class="services-header">
                <h2>Our Consulting <span class="highlight-text">Services</span></h2>
                <p>Comprehensive technology consulting tailored to your business needs</p>
            </div>
            
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Digital Strategy</h3>
                    <p>Develop comprehensive digital transformation strategies aligned with your business objectives.</p>
                    <ul>
                        <li>Technology roadmap planning</li>
                        <li>Digital transformation assessment</li>
                        <li>ROI analysis and optimization</li>
                    </ul>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h3>System Architecture</h3>
                    <p>Design scalable and robust system architectures for your applications and infrastructure.</p>
                    <ul>
                        <li>Cloud architecture design</li>
                        <li>Microservices planning</li>
                        <li>Performance optimization</li>
                    </ul>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Security Consulting</h3>
                    <p>Comprehensive security assessments and implementation of best practices.</p>
                    <ul>
                        <li>Security audits</li>
                        <li>Compliance consulting</li>
                        <li>Risk assessment</li>
                    </ul>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Team Training</h3>
                    <p>Upskill your team with modern technologies and development practices.</p>
                    <ul>
                        <li>Technical workshops</li>
                        <li>Best practices training</li>
                        <li>Mentorship programs</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Process Section -->
        <section class="consulting-process">
            <div class="process-header">
                <h2>Our Consulting <span class="highlight-text">Process</span></h2>
                <p>A structured approach to deliver maximum value</p>
            </div>
            
            <div class="process-steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h4>Discovery</h4>
                    <p>Understanding your business goals, challenges, and current technology landscape.</p>
                </div>
                
                <div class="step">
                    <div class="step-number">2</div>
                    <h4>Analysis</h4>
                    <p>Comprehensive assessment and identification of opportunities for improvement.</p>
                </div>
                
                <div class="step">
                    <div class="step-number">3</div>
                    <h4>Strategy</h4>
                    <p>Developing tailored recommendations and strategic roadmap for implementation.</p>
                </div>
                
                <div class="step">
                    <div class="step-number">4</div>
                    <h4>Implementation</h4>
                    <p>Supporting execution with hands-on guidance and continuous monitoring.</p>
                </div>
            </div>
        </section>

        <!-- Consultation Form -->
        <section class="consultation-form-section" id="consultation-form">
            <div class="form-wrapper">
                <div class="form-header">
                    <h2>Request a <span class="highlight-text">Consultation</span></h2>
                    <p>Get expert advice tailored to your specific needs</p>
                </div>
                
                <form method="POST" class="consultation-form">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name">Full Name <span class="required">*</span></label>
                            <input type="text" id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="Your full name">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="your@email.com">
                        </div>
                        
                        <div class="form-group">
                            <label for="company">Company Name <span class="required">*</span></label>
                            <input type="text" id="company" name="company" required value="<?= htmlspecialchars($_POST['company'] ?? '') ?>" placeholder="Your company">
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" placeholder="+250 xxx xxx xxx">
                        </div>
                        
                        <div class="form-group">
                            <label for="service_type">Service Type</label>
                            <select id="service_type" name="service_type">
                                <option value="strategy" <?= ($_POST['service_type'] ?? 'strategy') === 'strategy' ? 'selected' : '' ?>>Digital Strategy</option>
                                <option value="architecture" <?= ($_POST['service_type'] ?? '') === 'architecture' ? 'selected' : '' ?>>System Architecture</option>
                                <option value="security" <?= ($_POST['service_type'] ?? '') === 'security' ? 'selected' : '' ?>>Security Consulting</option>
                                <option value="training" <?= ($_POST['service_type'] ?? '') === 'training' ? 'selected' : '' ?>>Team Training</option>
                                <option value="general" <?= ($_POST['service_type'] ?? '') === 'general' ? 'selected' : '' ?>>General Consulting</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="budget">Budget Range</label>
                            <select id="budget" name="budget">
                                <option value="not_specified" <?= ($_POST['budget'] ?? 'not_specified') === 'not_specified' ? 'selected' : '' ?>>Not Specified</option>
                                <option value="under_5k" <?= ($_POST['budget'] ?? '') === 'under_5k' ? 'selected' : '' ?>>Under $5,000</option>
                                <option value="5k_15k" <?= ($_POST['budget'] ?? '') === '5k_15k' ? 'selected' : '' ?>>$5,000 - $15,000</option>
                                <option value="15k_50k" <?= ($_POST['budget'] ?? '') === '15k_50k' ? 'selected' : '' ?>>$15,000 - $50,000</option>
                                <option value="over_50k" <?= ($_POST['budget'] ?? '') === 'over_50k' ? 'selected' : '' ?>>Over $50,000</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="timeline">Timeline</label>
                            <select id="timeline" name="timeline">
                                <option value="flexible" <?= ($_POST['timeline'] ?? 'flexible') === 'flexible' ? 'selected' : '' ?>>Flexible</option>
                                <option value="asap" <?= ($_POST['timeline'] ?? '') === 'asap' ? 'selected' : '' ?>>ASAP</option>
                                <option value="1_month" <?= ($_POST['timeline'] ?? '') === '1_month' ? 'selected' : '' ?>>Within 1 Month</option>
                                <option value="3_months" <?= ($_POST['timeline'] ?? '') === '3_months' ? 'selected' : '' ?>>Within 3 Months</option>
                                <option value="6_months" <?= ($_POST['timeline'] ?? '') === '6_months' ? 'selected' : '' ?>>Within 6 Months</option>
                            </select>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="project_details">Project Details <span class="required">*</span></label>
                            <textarea id="project_details" name="project_details" rows="6" required placeholder="Please describe your project, current challenges, and what you hope to achieve through consulting..."><?= htmlspecialchars($_POST['project_details'] ?? '') ?></textarea>
                        </div>
                    </div>
                    
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-calendar-check"></i>
                        <span>Request Consultation</span>
                    </button>
                </form>
            </div>
        </section>

        <!-- Why Choose Us -->
        <section class="why-choose-us">
            <div class="why-header">
                <h2>Why Choose <span class="highlight-text">CodeMateRwa</span></h2>
                <p>Trusted by businesses across Rwanda and beyond</p>
            </div>
            
            <div class="benefits-grid">
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h4>Proven Expertise</h4>
                    <p>Years of experience delivering successful technology solutions</p>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h4>Local Knowledge</h4>
                    <p>Deep understanding of the Rwandan market and business environment</p>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h4>Collaborative Approach</h4>
                    <p>Working closely with your team to ensure successful outcomes</p>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4>Timely Delivery</h4>
                    <p>Committed to delivering results within agreed timelines</p>
                </div>
            </div>
        </section>
    </main>
</div>

<!-- Success/Error Popup -->
<div id="messagePopup" class="popup-overlay">
    <div class="popup-content">
        <div class="popup-icon">
            <i id="popupIcon" class="fas"></i>
        </div>
        <h3 id="popupTitle"></h3>
        <p id="popupMessage"></p>
        <button id="closePopup" class="popup-btn">Got it!</button>
    </div>
</div>

<style>
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.consulting-page {
    background: #ffffff;
    color: #1a202c;
    min-height: 100vh;
}

body.dark .consulting-page {
    background: #0f172a;
    color: #f1f5f9;
}

/* Hero Section */
.consulting-hero {
    padding: 100px 0 60px;
    text-align: center;
    background: #3b82f6;
    color: white;
}

body.dark .consulting-hero {
    background: #1e293b;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.2);
    padding: 12px 24px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 24px;
}

.hero-content h1 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 24px;
    line-height: 1.1;
}

.highlight {
    color: #60a5fa;
}

.highlight-text {
    color: #3b82f6;
}

.hero-content p {
    font-size: 18px;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
}

/* Services Section */
.consulting-services {
    padding: 80px 0;
    background: #f8fafc;
}

body.dark .consulting-services {
    background: #0f172a;
}

.services-header {
    text-align: center;
    margin-bottom: 60px;
}

.services-header h2 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 12px;
    color: #1a202c;
}

body.dark .services-header h2 {
    color: #f1f5f9;
}

.services-header p {
    color: #64748b;
    font-size: 16px;
}

body.dark .services-header p {
    color: #94a3b8;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
}

.service-card {
    background: white;
    padding: 32px 24px;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border: 1px solid #e2e8f0;
}

body.dark .service-card {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.15);
}

.service-icon {
    width: 60px;
    height: 60px;
    background: #3b82f6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    color: white;
    font-size: 24px;
}

.service-card h3 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 12px;
    color: #1a202c;
}

body.dark .service-card h3 {
    color: #f1f5f9;
}

.service-card p {
    color: #64748b;
    margin-bottom: 16px;
    line-height: 1.6;
}

body.dark .service-card p {
    color: #94a3b8;
}

.service-card ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.service-card li {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 8px;
    padding-left: 20px;
    position: relative;
}

body.dark .service-card li {
    color: #94a3b8;
}

.service-card li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: #10b981;
    font-weight: bold;
}

/* Process Section */
.consulting-process {
    padding: 80px 0;
    background: white;
}

body.dark .consulting-process {
    background: #1e293b;
}

.process-header {
    text-align: center;
    margin-bottom: 60px;
}

.process-header h2 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 12px;
    color: #1a202c;
}

body.dark .process-header h2 {
    color: #f1f5f9;
}

.process-header p {
    color: #64748b;
    font-size: 16px;
}

body.dark .process-header p {
    color: #94a3b8;
}

.process-steps {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 24px;
}

.step {
    text-align: center;
    padding: 24px;
}

.step-number {
    width: 60px;
    height: 60px;
    background: #3b82f6;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: 700;
    margin: 0 auto 20px;
}

.step h4 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 12px;
    color: #1a202c;
}

body.dark .step h4 {
    color: #f1f5f9;
}

.step p {
    color: #64748b;
    line-height: 1.6;
}

body.dark .step p {
    color: #94a3b8;
}

/* Form Section */
.consultation-form-section {
    padding: 80px 0;
    background: #f8fafc;
}

body.dark .consultation-form-section {
    background: #0f172a;
}

.form-wrapper {
    max-width: 800px;
    margin: 0 auto;
    background: white;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

body.dark .form-wrapper {
    background: #1e293b;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.form-header {
    text-align: center;
    margin-bottom: 40px;
}

.form-header h2 {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 12px;
    color: #1a202c;
}

body.dark .form-header h2 {
    color: #f1f5f9;
}

.form-header p {
    color: #64748b;
    font-size: 16px;
}

body.dark .form-header p {
    color: #94a3b8;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 24px;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
    font-size: 14px;
}

body.dark .form-group label {
    color: #d1d5db;
}

.required {
    color: #ef4444;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 16px;
    transition: all 0.3s ease;
    background: white;
    color: #1f2937;
    box-sizing: border-box;
}

body.dark .form-group input,
body.dark .form-group select,
body.dark .form-group textarea {
    background: #0f172a;
    border-color: #374151;
    color: #f9fafb;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.submit-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 16px 32px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.submit-btn:hover {
    background: #2563eb;
    transform: translateY(-2px);
}

/* Why Choose Us */
.why-choose-us {
    padding: 80px 0;
    background: white;
}

body.dark .why-choose-us {
    background: #1e293b;
}

.why-header {
    text-align: center;
    margin-bottom: 60px;
}

.why-header h2 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 12px;
    color: #1a202c;
}

body.dark .why-header h2 {
    color: #f1f5f9;
}

.why-header p {
    color: #64748b;
    font-size: 16px;
}

body.dark .why-header p {
    color: #94a3b8;
}

.benefits-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 24px;
}

.benefit-item {
    text-align: center;
    padding: 24px;
}

.benefit-icon {
    width: 60px;
    height: 60px;
    background: #3b82f6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: white;
    font-size: 24px;
}

.benefit-item h4 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 12px;
    color: #1a202c;
}

body.dark .benefit-item h4 {
    color: #f1f5f9;
}

.benefit-item p {
    color: #64748b;
    line-height: 1.6;
}

body.dark .benefit-item p {
    color: #94a3b8;
}

/* Popup Styles */
.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 99999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    padding: 20px;
    box-sizing: border-box;
}

.popup-overlay.show {
    opacity: 1;
    visibility: visible;
}

.popup-content {
    background: white;
    border-radius: 16px;
    padding: 32px;
    text-align: center;
    max-width: 400px;
    width: 100%;
}

body.dark .popup-content {
    background: #1e293b;
    color: #f1f5f9;
}

.popup-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 24px;
    color: white;
}

.popup-icon.success {
    background: #10b981;
}

.popup-icon.error {
    background: #ef4444;
}

.popup-content h3 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 12px;
}

.popup-content p {
    color: #64748b;
    margin-bottom: 24px;
    line-height: 1.6;
}

body.dark .popup-content p {
    color: #94a3b8;
}

.popup-btn {
    background: #3b82f6;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.popup-btn:hover {
    background: #2563eb;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .consulting-hero {
        padding: 60px 0 40px;
    }
    
    .hero-content h1 {
        font-size: 32px;
    }
    
    .services-grid,
    .process-steps,
    .benefits-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .consulting-services,
    .consulting-process,
    .consultation-form-section,
    .why-choose-us {
        padding: 60px 0;
    }
    
    .services-header h2,
    .process-header h2,
    .form-header h2,
    .why-header h2 {
        font-size: 24px;
    }
    
    .form-wrapper {
        padding: 30px 20px;
        margin: 0 10px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 15px;
    }
    
    .hero-content h1 {
        font-size: 28px;
    }
    
    .service-card,
    .step,
    .benefit-item {
        padding: 20px;
    }
    
    .popup-content {
        padding: 24px 20px;
        margin: 10px;
    }
}
</style>

<script>
// Popup functionality
const popup = document.getElementById('messagePopup');
const popupIcon = document.getElementById('popupIcon');
const popupTitle = document.getElementById('popupTitle');
const popupMessage = document.getElementById('popupMessage');
const closePopup = document.getElementById('closePopup');

const messages = {
    success: {
        icon: 'fa-check-circle',
        iconClass: 'success',
        title: 'Request Submitted!',
        message: 'Your consultation request has been received. We\'ll contact you within 24 hours to schedule your consultation.'
    },
    required_fields: {
        icon: 'fa-exclamation-triangle',
        iconClass: 'error',
        title: 'Missing Information',
        message: 'Please fill in all required fields to submit your consultation request.'
    },
    invalid_email: {
        icon: 'fa-envelope-open-text',
        iconClass: 'error',
        title: 'Invalid Email',
        message: 'Please enter a valid email address.'
    },
    database_error: {
        icon: 'fa-server',
        iconClass: 'error',
        title: 'Technical Issue',
        message: 'Unable to submit request. Please try again or contact us directly.'
    }
};

function showPopup(type) {
    const config = messages[type];
    if (!config) return;
    
    popupIcon.className = `fas ${config.icon}`;
    popupIcon.parentElement.className = `popup-icon ${config.iconClass}`;
    popupTitle.textContent = config.title;
    popupMessage.textContent = config.message;
    
    popup.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function hidePopup() {
    popup.classList.remove('show');
    document.body.style.overflow = '';
}

closePopup.addEventListener('click', hidePopup);
popup.addEventListener('click', (e) => {
    if (e.target === popup) hidePopup();
});

// Show popup based on PHP response
<?php if ($message === 'success'): ?>
showPopup('success');
<?php elseif ($error): ?>
showPopup('<?= $error ?>');
<?php endif; ?>
</script>

<?php require_once 'includes/footer.php'; ?>