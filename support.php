<?php
$page_title = 'Support - CodeMateRwa';
require_once 'includes/header.php';
require_once 'config/database.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $issue_type = $_POST['issue_type'] ?? 'general';
    $priority = $_POST['priority'] ?? 'medium';
    $description = trim($_POST['description']);
    
    if (empty($name) || empty($email) || empty($subject) || empty($description)) {
        $error = 'required_fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'invalid_email';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO support_tickets (name, email, subject, issue_type, priority, description, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'open', NOW())");
            $stmt->execute([$name, $email, $subject, $issue_type, $priority, $description]);
            $message = 'success';
            $_POST = [];
        } catch (PDOException $e) {
            $error = 'database_error';
        }
    }
}
?>

<div class="container">
    <main class="support-page">
        <!-- Hero Section -->
        <section class="support-hero">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-headset"></i>
                    <span>24/7 Support</span>
                </div>
                <h1>Get <span class="highlight">Help & Support</span></h1>
                <p>Our dedicated support team is here to help you resolve any issues and answer your questions.</p>
            </div>
        </section>

        <!-- Support Options -->
        <section class="support-options">
            <div class="options-grid">
                <div class="option-card">
                    <div class="option-icon">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <h3>Submit Ticket</h3>
                    <p>Create a support ticket for technical issues or detailed inquiries</p>
                    <a href="#support-form" class="option-btn">Create Ticket</a>
                </div>
                
                <div class="option-card">
                    <div class="option-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3>Live Chat</h3>
                    <p>Get instant help through our live chat support system</p>
                    <a href="#" class="option-btn" onclick="openLiveChat()">Start Chat</a>
                </div>
                
                <div class="option-card">
                    <div class="option-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3>Call Support</h3>
                    <p>Speak directly with our support team for urgent matters</p>
                    <a href="tel:+250791291980" class="option-btn">Call Now</a>
                </div>
                
                <div class="option-card">
                    <div class="option-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <h3>FAQ</h3>
                    <p>Find quick answers to commonly asked questions</p>
                    <a href="#faq-section" class="option-btn">View FAQ</a>
                </div>
            </div>
        </section>

        <!-- Support Form -->
        <section class="support-form-section" id="support-form">
            <div class="form-wrapper">
                <div class="form-header">
                    <h2>Submit Support <span class="highlight-text">Ticket</span></h2>
                    <p>Describe your issue and we'll get back to you within 2 hours</p>
                </div>
                
                <form method="POST" class="support-form">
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
                            <label for="issue_type">Issue Type</label>
                            <select id="issue_type" name="issue_type">
                                <option value="technical" <?= ($_POST['issue_type'] ?? '') === 'technical' ? 'selected' : '' ?>>Technical Issue</option>
                                <option value="billing" <?= ($_POST['issue_type'] ?? '') === 'billing' ? 'selected' : '' ?>>Billing Question</option>
                                <option value="account" <?= ($_POST['issue_type'] ?? '') === 'account' ? 'selected' : '' ?>>Account Issue</option>
                                <option value="feature" <?= ($_POST['issue_type'] ?? '') === 'feature' ? 'selected' : '' ?>>Feature Request</option>
                                <option value="general" <?= ($_POST['issue_type'] ?? 'general') === 'general' ? 'selected' : '' ?>>General Support</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="priority">Priority Level</label>
                            <select id="priority" name="priority">
                                <option value="low" <?= ($_POST['priority'] ?? '') === 'low' ? 'selected' : '' ?>>Low</option>
                                <option value="medium" <?= ($_POST['priority'] ?? 'medium') === 'medium' ? 'selected' : '' ?>>Medium</option>
                                <option value="high" <?= ($_POST['priority'] ?? '') === 'high' ? 'selected' : '' ?>>High</option>
                                <option value="urgent" <?= ($_POST['priority'] ?? '') === 'urgent' ? 'selected' : '' ?>>Urgent</option>
                            </select>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="subject">Subject <span class="required">*</span></label>
                            <input type="text" id="subject" name="subject" required value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>" placeholder="Brief description of your issue">
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="description">Issue Description <span class="required">*</span></label>
                            <textarea id="description" name="description" rows="6" required placeholder="Please provide detailed information about your issue, including steps to reproduce if applicable..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                        </div>
                    </div>
                    
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i>
                        <span>Submit Ticket</span>
                    </button>
                </form>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="faq-section" id="faq-section">
            <div class="faq-header">
                <h2>Frequently Asked <span class="highlight-text">Questions</span></h2>
                <p>Quick answers to common questions</p>
            </div>
            
            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(0)">
                        <h4>How long does it take to get support?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" id="faq-0">
                        <p>We respond to all support tickets within 2 hours during business hours (8AM-6PM EAT). Urgent issues are prioritized and handled immediately.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(1)">
                        <h4>What information should I include in my ticket?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" id="faq-1">
                        <p>Please include a clear description of the issue, steps to reproduce it, any error messages, and screenshots if applicable. The more details you provide, the faster we can help.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(2)">
                        <h4>Do you offer phone support?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" id="faq-2">
                        <p>Yes, we offer phone support for urgent issues and existing clients. Call us at +250 791 291 980 during business hours.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(3)">
                        <h4>Can I track my support ticket status?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" id="faq-3">
                        <p>Yes, you'll receive email updates on your ticket status. You can also contact us with your ticket reference number for updates.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Info -->
        <section class="support-contact">
            <div class="contact-grid">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <h4>Email Support</h4>
                    <p>codematerwa@gmail.com</p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <h4>Phone Support</h4>
                    <p>+250 791 291 980</p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <h4>Business Hours</h4>
                    <p>Mon-Fri: 8AM-6PM EAT</p>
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

.support-page {
    background: #ffffff;
    color: #1a202c;
    min-height: 100vh;
}

body.dark .support-page {
    background: #0f172a;
    color: #f1f5f9;
}

/* Hero Section */
.support-hero {
    padding: 100px 0 60px;
    text-align: center;
    background: #3b82f6;
    color: white;
}

body.dark .support-hero {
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

/* Support Options */
.support-options {
    padding: 80px 0;
    background: #f8fafc;
}

body.dark .support-options {
    background: #0f172a;
}

.options-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 24px;
}

.option-card {
    background: white;
    padding: 32px 24px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border: 1px solid #e2e8f0;
}

body.dark .option-card {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.option-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.15);
}

.option-icon {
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

.option-card h3 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 12px;
    color: #1a202c;
}

body.dark .option-card h3 {
    color: #f1f5f9;
}

.option-card p {
    color: #64748b;
    margin-bottom: 20px;
    line-height: 1.6;
}

body.dark .option-card p {
    color: #94a3b8;
}

.option-btn {
    display: inline-block;
    padding: 12px 24px;
    background: #3b82f6;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.option-btn:hover {
    background: #2563eb;
    transform: translateY(-2px);
    color: white;
}

/* Support Form */
.support-form-section {
    padding: 80px 0;
    background: white;
}

body.dark .support-form-section {
    background: #1e293b;
}

.form-wrapper {
    max-width: 800px;
    margin: 0 auto;
}

.form-header {
    text-align: center;
    margin-bottom: 40px;
}

.form-header h2 {
    font-size: 32px;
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

/* FAQ Section */
.faq-section {
    padding: 80px 0;
    background: #f8fafc;
}

body.dark .faq-section {
    background: #0f172a;
}

.faq-header {
    text-align: center;
    margin-bottom: 60px;
}

.faq-header h2 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 12px;
    color: #1a202c;
}

body.dark .faq-header h2 {
    color: #f1f5f9;
}

.faq-header p {
    color: #64748b;
    font-size: 16px;
}

body.dark .faq-header p {
    color: #94a3b8;
}

.faq-grid {
    max-width: 800px;
    margin: 0 auto;
}

.faq-item {
    background: white;
    border-radius: 12px;
    margin-bottom: 16px;
    overflow: hidden;
    border: 1px solid #e2e8f0;
}

body.dark .faq-item {
    background: #1e293b;
    border-color: #334155;
}

.faq-question {
    padding: 20px 24px;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.3s ease;
}

.faq-question:hover {
    background: #f8fafc;
}

body.dark .faq-question:hover {
    background: #334155;
}

.faq-question h4 {
    font-size: 16px;
    font-weight: 600;
    color: #1a202c;
    margin: 0;
}

body.dark .faq-question h4 {
    color: #f1f5f9;
}

.faq-question i {
    color: #3b82f6;
    transition: transform 0.3s ease;
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
}

.faq-answer.active {
    max-height: 200px;
}

.faq-answer p {
    padding: 0 24px 20px;
    margin: 0;
    color: #64748b;
    line-height: 1.6;
}

body.dark .faq-answer p {
    color: #94a3b8;
}

/* Support Contact */
.support-contact {
    padding: 60px 0;
    background: white;
}

body.dark .support-contact {
    background: #1e293b;
}

.contact-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 24px;
}

.contact-item {
    text-align: center;
    padding: 24px;
}

.contact-item i {
    font-size: 32px;
    color: #3b82f6;
    margin-bottom: 16px;
}

.contact-item h4 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 8px;
    color: #1a202c;
}

body.dark .contact-item h4 {
    color: #f1f5f9;
}

.contact-item p {
    color: #64748b;
    font-size: 16px;
}

body.dark .contact-item p {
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
    .support-hero {
        padding: 60px 0 40px;
    }
    
    .hero-content h1 {
        font-size: 32px;
    }
    
    .options-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .support-options,
    .support-form-section,
    .faq-section {
        padding: 60px 0;
    }
    
    .form-header h2,
    .faq-header h2 {
        font-size: 24px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 15px;
    }
    
    .hero-content h1 {
        font-size: 28px;
    }
    
    .option-card {
        padding: 24px 20px;
    }
    
    .popup-content {
        padding: 24px 20px;
        margin: 10px;
    }
}
</style>

<script>
// FAQ Toggle
function toggleFaq(index) {
    const answer = document.getElementById(`faq-${index}`);
    const question = answer.previousElementSibling;
    const icon = question.querySelector('i');
    
    if (answer.classList.contains('active')) {
        answer.classList.remove('active');
        icon.style.transform = 'rotate(0deg)';
    } else {
        // Close all other FAQs
        document.querySelectorAll('.faq-answer').forEach(item => {
            item.classList.remove('active');
        });
        document.querySelectorAll('.faq-question i').forEach(item => {
            item.style.transform = 'rotate(0deg)';
        });
        
        // Open clicked FAQ
        answer.classList.add('active');
        icon.style.transform = 'rotate(180deg)';
    }
}

// Live Chat Function
function openLiveChat() {
    alert('Live chat feature coming soon! Please use the support form or call us directly.');
}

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
        title: 'Ticket Submitted!',
        message: 'Your support ticket has been created successfully. We\'ll respond within 2 hours.'
    },
    required_fields: {
        icon: 'fa-exclamation-triangle',
        iconClass: 'error',
        title: 'Missing Information',
        message: 'Please fill in all required fields to submit your support ticket.'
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
        message: 'Unable to submit ticket. Please try again or contact us directly.'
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