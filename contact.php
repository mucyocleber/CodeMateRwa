<?php
$page_title = 'Contact Us - CodeMateRwa';
require_once 'includes/header.php';
require_once 'config/database.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $company = trim($_POST['company']);
    $subject = trim($_POST['subject']);
    $message_content = trim($_POST['message']);
    $contact_type = $_POST['contact_type'] ?? 'general';
    $priority = $_POST['priority'] ?? 'medium';
    
    if (empty($name) || empty($email) || empty($subject) || empty($message_content)) {
        $error = 'required_fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'invalid_email';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, company, subject, message, contact_type, priority, ip_address, user_agent, source) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'website')");
            
            $stmt->execute([
                $name, $email, $phone, $company, $subject, $message_content, $contact_type, $priority,
                $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? ''
            ]);
            
            $message = 'success';
            
            // Clear form
            $_POST = [];
            
        } catch (PDOException $e) {
            $error = 'database_error';
        }
    }
}
?>

<div class="container">
    <main class="contact-page">
        <!-- Contact Hero Section -->
        <section class="contact-hero">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-comments"></i>
                    <span>Let's Connect</span>
                </div>
                <h1>Ready to Start Your <span class="highlight">Digital Journey?</span></h1>
                <p>Transform your ideas into reality. Our team is here to help you build innovative solutions that drive growth and success.</p>
            </div>
        </section>

        <!-- Contact Form Section -->
        <section class="contact-form-section">
            <div class="contact-wrapper">
                <!-- Form Side -->
                <div class="form-container">
                    <div class="form-header">
                        <h2>Tell Us About Your <span class="highlight-text">Project</span></h2>
                        <p>Fill out the form below and we'll get back to you within 24 hours</p>
                    </div>



                    <form method="POST" class="contact-form">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name">Full Name <span class="required">*</span></label>
                                <div class="input-wrapper">
                                    <i class="fas fa-user"></i>
                                    <input type="text" id="name" name="name" required 
                                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                                           placeholder="Enter your full name">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email Address <span class="required">*</span></label>
                                <div class="input-wrapper">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" id="email" name="email" required 
                                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                           placeholder="your@email.com">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-phone"></i>
                                    <input type="tel" id="phone" name="phone" 
                                           value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                                           placeholder="+250 xxx xxx xxx">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="company">Company/Organization</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-building"></i>
                                    <input type="text" id="company" name="company" 
                                           value="<?= htmlspecialchars($_POST['company'] ?? '') ?>"
                                           placeholder="Your company name">
                                </div>
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="contact_type">What can we help you with?</label>
                                <div class="select-wrapper">
                                    <select id="contact_type" name="contact_type">
                                        <option value="general" <?= ($_POST['contact_type'] ?? '') === 'general' ? 'selected' : '' ?>>General Inquiry</option>
                                        <option value="service_inquiry" <?= ($_POST['contact_type'] ?? '') === 'service_inquiry' ? 'selected' : '' ?>>Service Inquiry</option>
                                        <option value="partnership" <?= ($_POST['contact_type'] ?? '') === 'partnership' ? 'selected' : '' ?>>Partnership</option>
                                        <option value="support" <?= ($_POST['contact_type'] ?? '') === 'support' ? 'selected' : '' ?>>Support</option>
                                        <option value="feedback" <?= ($_POST['contact_type'] ?? '') === 'feedback' ? 'selected' : '' ?>>Feedback</option>
                                        <option value="complaint" <?= ($_POST['contact_type'] ?? '') === 'complaint' ? 'selected' : '' ?>>Complaint</option>
                                        <option value="other" <?= ($_POST['contact_type'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                                    </select>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            

                            
                            <div class="form-group">
                                <label for="priority">Priority Level</label>
                                <div class="select-wrapper">
                                    <select id="priority" name="priority">
                                        <option value="medium" <?= ($_POST['priority'] ?? 'medium') === 'medium' ? 'selected' : '' ?>>Medium</option>
                                        <option value="low" <?= ($_POST['priority'] ?? '') === 'low' ? 'selected' : '' ?>>Low</option>
                                        <option value="high" <?= ($_POST['priority'] ?? '') === 'high' ? 'selected' : '' ?>>High</option>
                                        <option value="urgent" <?= ($_POST['priority'] ?? '') === 'urgent' ? 'selected' : '' ?>>Urgent</option>
                                    </select>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="subject">Subject <span class="required">*</span></label>
                                <div class="input-wrapper">
                                    <i class="fas fa-tag"></i>
                                    <input type="text" id="subject" name="subject" required 
                                           value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>"
                                           placeholder="Brief description of your project">
                                </div>
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="message">Tell us about your project <span class="required">*</span></label>
                                <div class="textarea-wrapper">
                                    <textarea id="message" name="message" rows="6" required 
                                              placeholder="Describe your project requirements, goals, and any specific features you need..."><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-submit" id="submitBtn">
                            <i class="fas fa-spinner fa-spin loading"></i>
                            <i class="fas fa-paper-plane"></i>
                            <span>Send Message</span>
                        </button>
                    </form>
                </div>

                <!-- Info Side -->
                <div class="info-container">
                    <div class="contact-info-card">
                        <div class="card-header">
                            <h3>Get in Touch</h3>
                            <p>We're here to help bring your ideas to life</p>
                        </div>
                        
                        <div class="contact-methods-list">
                            <div class="contact-method">
                                <div class="method-icon email">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="method-content">
                                    <h4>Email Us</h4>
                                    <p>codematerwa@gmail.com</p>
                                    <span class="response-time">Response within 2 hours</span>
                                </div>
                            </div>
                            
                            <div class="contact-method">
                                <div class="method-icon phone">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="method-content">
                                    <h4>Call Us</h4>
                                    <p>+250 791 291 980</p>
                                    <span class="response-time">Mon-Fri, 8AM-6PM EAT</span>
                                </div>
                            </div>
                            
                            <div class="contact-method">
                                <div class="method-icon location">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="method-content">
                                    <h4>Visit Us</h4>
                                    <p>Kigali Innovation City<br>Kigali, Rwanda</p>
                                    <span class="response-time">By appointment only</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="social-links">
                            <h4>Follow Us</h4>
                            <div class="social-icons">
                                <a href="https://linkedin.com/company/codematerwa" target="_blank" class="social-link linkedin">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="https://github.com/codematerwa" target="_blank" class="social-link github">
                                    <i class="fab fa-github"></i>
                                </a>
                                <a href="https://twitter.com/codematerwa" target="_blank" class="social-link twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://instagram.com/codematerwa" target="_blank" class="social-link instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="https://facebook.com/codematerwa" target="_blank" class="social-link facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://youtube.com/@codematerwa" target="_blank" class="social-link youtube">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="quick-stats">
                        <div class="stat-item">
                            <div class="stat-number">24h</div>
                            <div class="stat-label">Response Time</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">200+</div>
                            <div class="stat-label">Projects Delivered</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">98%</div>
                            <div class="stat-label">Client Satisfaction</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Map Section -->
        <section class="map-section">
            <div class="map-container">
                <div class="map-header">
                    <h2>Visit Our <span class="highlight-text">Office</span></h2>
                    <p>Located in the heart of Kigali's tech hub</p>
                </div>
                <div class="map-content">
                    <div class="map-wrapper">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3987.4!2d30.1167!3d-1.9444!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19dca6c8b0000000%3A0x0!2s26G9%2B6H9%2C%20Kabuga!5e0!3m2!1sen!2srw!4v1234567890123!5m2!1sen!2srw" 
                            width="100%" 
                            height="400" 
                            style="border:0;border-radius:16px;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <div class="location-info">
                        <div class="location-card">
                            <div class="location-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="location-details">
                                <h3>CodeMateRwa Office</h3>
                                <p>26G9+6H9, Kabuga<br>Gasabo District, Kigali<br>Rwanda</p>
                            </div>
                        </div>
                        <div class="location-features">
                            <div class="feature-item">
                                <i class="fas fa-wifi"></i>
                                <span>High-Speed Internet</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-coffee"></i>
                                <span>Coffee & Refreshments</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-car"></i>
                                <span>Parking Available</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-users"></i>
                                <span>Meeting Rooms</span>
                            </div>
                        </div>
                    </div>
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
    width: 100%;
    box-sizing: border-box;
}

@media (max-width: 768px) {
    .container {
        padding: 0 15px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 10px;
    }
}

.contact-page {
    background: #ffffff;
    color: #1a202c;
    min-height: 100vh;
}

body.dark .contact-page {
    background: #0f172a;
    color: #f1f5f9;
}

/* Contact Hero Section */
.contact-hero {
    padding: 100px 0 80px;
    text-align: center;
    background: #3b82f6;
    border-radius: 0;
    margin-bottom: 0;
    position: relative;
    overflow: hidden;
}

.contact-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
}

body.dark .contact-hero {
    background: #1e293b;
}

.hero-content {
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
    font-size: 56px;
    font-weight: 800;
    margin-bottom: 24px;
    line-height: 1.1;
    color: white;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

body.dark .hero-content h1 {
    color: white;
}

.highlight {
    color: #60a5fa;
}

.hero-content p {
    font-size: 20px;
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.7;
    max-width: 700px;
    margin: 0 auto;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

body.dark .hero-content p {
    color: rgba(255, 255, 255, 0.8);
}

/* Contact Form Section */
.contact-form-section {
    padding: 80px 0;
    background: #f8fafc;
}

body.dark .contact-form-section {
    background: #0f172a;
}

.contact-wrapper {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 60px;
    align-items: start;
}

.form-container {
    background: white;
    border-radius: 24px;
    padding: 40px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
    border: 1px solid #e2e8f0;
    width: 100%;
    box-sizing: border-box;
}

@media (max-width: 768px) {
    .form-container {
        padding: 30px 20px;
        border-radius: 16px;
    }
}

@media (max-width: 480px) {
    .form-container {
        padding: 20px 15px;
        border-radius: 12px;
    }
}

body.dark .form-container {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.form-header {
    text-align: center;
    margin-bottom: 40px;
}

.form-header h2 {
    font-size: 32px;
    font-weight: 800;
    margin-bottom: 12px;
    color: #1a202c;
}

body.dark .form-header h2 {
    color: #f1f5f9;
}

.highlight-text {
    color: #3b82f6;
}

.form-header p {
    color: #64748b;
    font-size: 16px;
}

body.dark .form-header p {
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
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 99999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    margin: 0;
    padding: 20px;
    box-sizing: border-box;
}

.popup-overlay.show {
    opacity: 1;
    visibility: visible;
}

.popup-content {
    background: white;
    border-radius: 24px;
    padding: 40px;
    text-align: center;
    max-width: 480px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
    transform: scale(0.8) translateY(20px);
    transition: all 0.3s ease;
    position: relative;
    margin: auto;
}

body.dark .popup-content {
    background: #1e293b;
    color: #f1f5f9;
}

.popup-overlay.show .popup-content {
    transform: scale(1) translateY(0);
}

.popup-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
    font-size: 36px;
    color: white;
}

.popup-icon.success {
    background: #10b981;
}

.popup-icon.error {
    background: #ef4444;
}

.popup-content h3 {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 16px;
    color: #1a202c;
}

body.dark .popup-content h3 {
    color: #f1f5f9;
}

.popup-content p {
    font-size: 16px;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 32px;
}

body.dark .popup-content p {
    color: #94a3b8;
}

.popup-btn {
    background: #3b82f6;
    color: white;
    border: none;
    padding: 14px 32px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    min-width: 120px;
}

.popup-btn:hover {
    background: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(59, 130, 246, 0.3);
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 32px;
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
}

@media (max-width: 480px) {
    .form-grid {
        gap: 16px;
        margin-bottom: 20px;
    }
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

.input-wrapper {
    position: relative;
}

.input-wrapper i {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    font-size: 16px;
}

.input-wrapper input {
    width: 100%;
    padding: 16px 16px 16px 48px;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 16px;
    transition: all 0.3s ease;
    background: white;
    color: #1f2937;
    box-sizing: border-box;
}

body.dark .input-wrapper input {
    background: #0f172a;
    border-color: #374151;
    color: #f9fafb;
}

.input-wrapper input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.select-wrapper {
    position: relative;
}

.select-wrapper select {
    width: 100%;
    padding: 16px 48px 16px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 16px;
    background: white;
    color: #1f2937;
    cursor: pointer;
    appearance: none;
    box-sizing: border-box;
}

body.dark .select-wrapper select {
    background: #0f172a;
    border-color: #374151;
    color: #f9fafb;
}

.select-wrapper i {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    pointer-events: none;
}

.textarea-wrapper textarea {
    width: 100%;
    padding: 16px;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 16px;
    resize: vertical;
    min-height: 120px;
    background: white;
    color: #1f2937;
    font-family: inherit;
    box-sizing: border-box;
}

body.dark .textarea-wrapper textarea {
    background: #0f172a;
    border-color: #374151;
    color: #f9fafb;
}

.textarea-wrapper textarea:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.btn-submit {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    width: 100%;
    padding: 16px 32px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-submit:hover {
    background: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(59, 130, 246, 0.3);
}

.btn-submit:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.btn-submit .loading {
    display: none;
}

.btn-submit.submitting .loading {
    display: inline-block;
}

.btn-submit.submitting span {
    display: none;
}

/* Info Container */
.info-container {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.contact-info-card {
    background: #f8fafc;
    border-radius: 20px;
    padding: 32px;
    border: 1px solid #e2e8f0;
    width: 100%;
    box-sizing: border-box;
}

@media (max-width: 768px) {
    .contact-info-card {
        padding: 24px 20px;
        border-radius: 16px;
    }
}

@media (max-width: 480px) {
    .contact-info-card {
        padding: 20px 15px;
        border-radius: 12px;
    }
}

body.dark .contact-info-card {
    background: #1e293b;
    border-color: #334155;
}

.card-header {
    text-align: center;
    margin-bottom: 32px;
}

.card-header h3 {
    font-size: 24px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 8px;
}

body.dark .card-header h3 {
    color: #f1f5f9;
}

.card-header p {
    color: #64748b;
}

body.dark .card-header p {
    color: #94a3b8;
}

.contact-methods-list {
    display: flex;
    flex-direction: column;
    gap: 24px;
    margin-bottom: 32px;
}

.contact-method {
    display: flex;
    gap: 16px;
    align-items: flex-start;
}

.method-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    flex-shrink: 0;
}

.method-icon.email {
    background: #3b82f6;
}

.method-icon.phone {
    background: #10b981;
}

.method-icon.location {
    background: #f59e0b;
}

.method-content h4 {
    font-size: 16px;
    font-weight: 600;
    color: #1a202c;
    margin-bottom: 4px;
}

body.dark .method-content h4 {
    color: #f1f5f9;
}

.method-content p {
    color: #374151;
    margin-bottom: 4px;
}

body.dark .method-content p {
    color: #d1d5db;
}

.response-time {
    font-size: 12px;
    color: #9ca3af;
}

.social-links {
    text-align: center;
}

.social-links h4 {
    font-size: 16px;
    font-weight: 600;
    color: #1a202c;
    margin-bottom: 16px;
}

body.dark .social-links h4 {
    color: #f1f5f9;
}

.social-icons {
    display: flex;
    justify-content: center;
    gap: 12px;
}

.social-link {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-link.linkedin {
    background: #0077b5;
}

.social-link.github {
    background: #333;
}

.social-link.twitter {
    background: #1da1f2;
}

.social-link.instagram {
    background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
}

.social-link.facebook {
    background: #1877f2;
}

.social-link.youtube {
    background: #ff0000;
}

.social-link:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

.quick-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}

.stat-item {
    text-align: center;
    background: white;
    padding: 20px 16px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
}

body.dark .stat-item {
    background: #0f172a;
    border-color: #334155;
}

.stat-number {
    font-size: 24px;
    font-weight: 800;
    color: #3b82f6;
    display: block;
    margin-bottom: 4px;
}

body.dark .stat-number {
    color: #60a5fa;
}

.stat-label {
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
}

body.dark .stat-label {
    color: #94a3b8;
}



/* Mobile specific fixes */
@media (max-width: 768px) {
    .contact-hero {
        padding: 40px 0 30px;
    }
    
    .hero-content h1 {
        font-size: 28px;
        line-height: 1.2;
    }
    
    .hero-content p {
        font-size: 16px;
        padding: 0 10px;
    }
    
    .contact-wrapper {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .contact-form-section {
        padding: 40px 0;
    }
    
    .quick-stats {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    
    .map-section {
        padding: 40px 0;
    }
    
    .map-header h2 {
        font-size: 24px;
    }
    
    .form-header h2 {
        font-size: 24px;
    }
    
    .social-icons {
        flex-wrap: wrap;
        gap: 8px;
    }
}

@media (max-width: 480px) {
    .hero-content h1 {
        font-size: 24px;
        line-height: 1.3;
    }
    
    .hero-content p {
        font-size: 14px;
        padding: 0 5px;
    }
    
    .contact-hero {
        padding: 30px 0 20px;
    }
    
    .contact-form-section {
        padding: 30px 0;
    }
    
    .contact-methods-list {
        gap: 12px;
    }
    
    .contact-method {
        padding: 12px;
        background: rgba(59, 130, 246, 0.05);
        border-radius: 12px;
        gap: 12px;
    }
    
    .method-icon {
        width: 40px;
        height: 40px;
        font-size: 16px;
    }
    
    .method-content h4 {
        font-size: 14px;
    }
    
    .method-content p {
        font-size: 13px;
    }
    
    .popup-content {
        padding: 20px 15px;
        margin: 10px;
        width: calc(100% - 20px);
        border-radius: 16px;
    }
    
    .popup-content h3 {
        font-size: 20px;
    }
    
    .popup-content p {
        font-size: 14px;
    }
    
    .popup-icon {
        width: 50px;
        height: 50px;
        font-size: 24px;
    }
    
    .map-header h2 {
        font-size: 20px;
    }
    
    .form-header h2 {
        font-size: 20px;
    }
    
    .form-header p {
        font-size: 14px;
    }
    
    .social-link {
        width: 36px;
        height: 36px;
        font-size: 14px;
    }
}

/* Map Section */
.map-section {
    padding: 80px 0;
    background: white;
}

body.dark .map-section {
    background: #0f172a;
}

.map-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.map-header {
    text-align: center;
    margin-bottom: 60px;
}

.map-header h2 {
    font-size: 42px;
    font-weight: 800;
    margin-bottom: 16px;
    color: #1a202c;
}

body.dark .map-header h2 {
    color: #f1f5f9;
}

.map-header p {
    font-size: 18px;
    color: #64748b;
}

body.dark .map-header p {
    color: #94a3b8;
}

.map-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 60px;
    align-items: start;
}

.map-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
}

body.dark .map-wrapper {
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.location-info {
    display: flex;
    flex-direction: column;
    gap: 32px;
}

.location-card {
    background: #f8fafc;
    border-radius: 20px;
    padding: 32px;
    border: 1px solid #e2e8f0;
    display: flex;
    gap: 20px;
    align-items: flex-start;
}

body.dark .location-card {
    background: #1e293b;
    border-color: #334155;
}

.location-icon {
    width: 60px;
    height: 60px;
    background: #3b82f6;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    flex-shrink: 0;
}

.location-details h3 {
    font-size: 24px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 12px;
}

body.dark .location-details h3 {
    color: #f1f5f9;
}

.location-details p {
    color: #64748b;
    line-height: 1.6;
    font-size: 16px;
}

body.dark .location-details p {
    color: #94a3b8;
}

.location-features {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    background: white;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}

body.dark .feature-item {
    background: #0f172a;
    border-color: #334155;
}

.feature-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
}

body.dark .feature-item:hover {
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
}

.feature-item i {
    color: #3b82f6;
    font-size: 18px;
    width: 20px;
    text-align: center;
}

.feature-item span {
    color: #374151;
    font-weight: 500;
    font-size: 14px;
}

body.dark .feature-item span {
    color: #d1d5db;
}

@media (max-width: 768px) {
    .map-content {
        grid-template-columns: 1fr;
        gap: 32px;
    }
    
    .location-features {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    
    .location-card {
        padding: 24px;
        margin: 0 8px;
    }
    
    .map-wrapper {
        margin: 0 8px;
    }
    
    .feature-item {
        padding: 12px;
    }
}

@media (max-width: 480px) {
    .map-container {
        padding: 0 12px;
    }
    
    .location-card {
        padding: 20px;
        margin: 0 4px;
        flex-direction: column;
        text-align: center;
        gap: 16px;
    }
    
    .map-wrapper {
        margin: 0 4px;
    }
    
    .location-icon {
        width: 50px;
        height: 50px;
        font-size: 20px;
    }
    
    .location-details h3 {
        font-size: 20px;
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
const submitBtn = document.getElementById('submitBtn');
const contactForm = document.querySelector('.contact-form');

// Get contact type message
function getContactTypeMessage(type) {
    const messages = {
        'general': 'We\'ll review your inquiry and connect you with the right team member.',
        'service_inquiry': 'Our specialists will analyze your requirements and provide a detailed proposal.',
        'partnership': 'Our partnership team will evaluate your proposal and discuss opportunities.',
        'support': 'Our support team will assist you with your issue promptly.',
        'feedback': 'We appreciate your feedback and will use it to improve our services.',
        'complaint': 'We take your concerns seriously and will address them immediately.',
        'other': 'We\'ll review your message and direct it to the appropriate department.'
    };
    return messages[type] || messages['general'];
}

// Message configurations
const messages = {
    success: {
        icon: 'fa-check-circle',
        iconClass: 'success',
        title: '🎉 Message Sent Successfully!',
        message: 'Thank you for contacting CodeMateRwa! We\'ve received your message and will respond within 24 hours. ' + getContactTypeMessage('<?= $_POST["contact_type"] ?? "general" ?>')
    },
    required_fields: {
        icon: 'fa-exclamation-triangle',
        iconClass: 'error',
        title: '⚠️ Missing Information',
        message: 'Please fill in all required fields (Name, Email, Subject, and Message) to send your inquiry. We need this information to provide you with the best assistance.'
    },
    invalid_email: {
        icon: 'fa-envelope-open-text',
        iconClass: 'error',
        title: '📧 Invalid Email Address',
        message: 'Please enter a valid email address so we can respond to your inquiry. Double-check for any typos in your email.'
    },
    database_error: {
        icon: 'fa-server',
        iconClass: 'error',
        title: '🔧 Technical Issue',
        message: 'We\'re experiencing a temporary technical issue. Please try again in a few moments, or contact us directly at codematerwa@gmail.com.'
    }
};

// Show popup function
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

// Close popup function
function hidePopup() {
    popup.classList.remove('show');
    document.body.style.overflow = '';
}

// Event listeners
closePopup.addEventListener('click', hidePopup);
popup.addEventListener('click', (e) => {
    if (e.target === popup) hidePopup();
});

// Form submission with loading state
contactForm.addEventListener('submit', function() {
    submitBtn.classList.add('submitting');
    submitBtn.disabled = true;
});

// Show popup based on PHP response
<?php if ($message === 'success'): ?>
showPopup('success');
<?php elseif ($error): ?>
showPopup('<?= $error ?>');
<?php endif; ?>

// Keyboard accessibility
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && popup.classList.contains('show')) {
        hidePopup();
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>