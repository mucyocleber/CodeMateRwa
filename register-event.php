<?php
session_start();
require_once 'config/database.php';

$event_id = $_GET['id'] ?? null;
if (!$event_id) {
    header('Location: events.php');
    exit;
}

try {
    // Get event details
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ? AND status IN ('published', 'registration_open')");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();
    
    if (!$event) {
        header('Location: events.php');
        exit;
    }
    
    // Check registration deadline
    $now = new DateTime();
    $reg_end = new DateTime($event['registration_end']);
    $is_expired = $now > $reg_end;
    
    // Check capacity
    $is_full = $event['current_participants'] >= $event['max_participants'];
    
    $page_title = 'Register for ' . $event['title'] . ' - CodeMateRwa';
    
} catch (Exception $e) {
    header('Location: events.php');
    exit;
}

require_once 'includes/header.php';
?>

<main class="register-main">
    <div class="container">
        <div class="register-layout">
            <!-- Event Info -->
            <div class="event-summary">
                <div class="event-card">
                    <?php if ($event['featured_image']): ?>
                        <img src="uploads/events/<?= htmlspecialchars($event['featured_image']) ?>" alt="<?= htmlspecialchars($event['title']) ?>">
                    <?php endif; ?>
                    <div class="event-info">
                        <h2><?= htmlspecialchars($event['title']) ?></h2>
                        <div class="event-details">
                            <div class="detail">
                                <i class="fas fa-calendar"></i>
                                <span><?= date('M j, Y \a\t g:i A', strtotime($event['event_date'])) ?></span>
                            </div>
                            <div class="detail">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?= $event['format'] === 'virtual' ? 'Online Event' : ($event['venue_name'] ?: 'TBA') ?></span>
                            </div>
                            <div class="detail">
                                <i class="fas fa-users"></i>
                                <span><?= $event['current_participants'] ?>/<?= $event['max_participants'] ?> registered</span>
                            </div>
                            <div class="detail">
                                <i class="fas fa-tag"></i>
                                <span><?= $event['is_free'] ? 'Free' : number_format($event['price']) . ' ' . $event['currency'] ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Registration Form -->
            <div class="registration-form">
                <?php if ($is_expired): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h3>Registration Closed</h3>
                            <p>Registration deadline was <?= date('M j, Y \a\t g:i A', strtotime($event['registration_end'])) ?></p>
                        </div>
                    </div>
                <?php elseif ($is_full): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-users"></i>
                        <div>
                            <h3>Event Full</h3>
                            <p>This event has reached maximum capacity (<?= $event['max_participants'] ?> participants)</p>
                        </div>
                    </div>
                <?php else: ?>
                    <form id="registrationForm" method="POST" action="process-registration.php">
                        <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                        
                        <div class="form-header">
                            <h3>Event Registration</h3>
                            <p>Please fill out the form below to register for this event</p>
                        </div>
                        
                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="company">Company/Organization</label>
                                <input type="text" id="company" name="company">
                            </div>
                            <div class="form-group">
                                <label for="job_title">Job Title</label>
                                <input type="text" id="job_title" name="job_title">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="experience_level">Experience Level</label>
                            <select id="experience_level" name="experience_level">
                                <option value="beginner">Beginner</option>
                                <option value="intermediate">Intermediate</option>
                                <option value="advanced">Advanced</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="special_requirements">Special Requirements</label>
                            <textarea id="special_requirements" name="special_requirements" rows="3" placeholder="Any accessibility needs or special requirements..."></textarea>
                        </div>
                        
                        <?php if ($event['format'] === 'in_person'): ?>
                        <div class="form-group">
                            <label for="dietary_restrictions">Dietary Restrictions</label>
                            <textarea id="dietary_restrictions" name="dietary_restrictions" rows="2" placeholder="Any dietary restrictions or allergies..."></textarea>
                        </div>
                        <?php endif; ?>
                        
                        <div class="form-actions">
                            <button type="submit" class="submit-btn">
                                <i class="fas fa-ticket-alt"></i>
                                Register for Event
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<style>
.register-main {
    padding: 100px 0 80px;
    background: #f8fafc;
    min-height: 100vh;
}

body.dark .register-main {
    background: #0f172a;
}

.register-layout {
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    gap: 40px;
    max-width: 1200px;
    margin: 0 auto;
}

.event-summary {
    position: sticky;
    top: 120px;
    height: fit-content;
}

.event-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
}

body.dark .event-card {
    background: #1e293b;
}

.event-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.event-info {
    padding: 24px;
}

.event-info h2 {
    font-size: 24px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 20px;
}

body.dark .event-info h2 {
    color: #f1f5f9;
}

.event-details {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.detail {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
    color: #6b7280;
}

.detail i {
    color: #3b82f6;
    width: 16px;
}

body.dark .detail {
    color: #9ca3af;
}

.registration-form {
    background: white;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
}

body.dark .registration-form {
    background: #1e293b;
}

.form-header {
    margin-bottom: 32px;
    text-align: center;
}

.form-header h3 {
    font-size: 28px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 8px;
}

body.dark .form-header h3 {
    color: #f1f5f9;
}

.form-header p {
    color: #6b7280;
}

body.dark .form-header p {
    color: #9ca3af;
}

.form-group {
    margin-bottom: 20px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
    font-size: 14px;
}

body.dark .form-group label {
    color: #f3f4f6;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 16px;
    transition: all 0.2s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

body.dark .form-group input,
body.dark .form-group select,
body.dark .form-group textarea {
    background: #374151;
    border-color: #4b5563;
    color: #f9fafb;
}

.alert {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 24px;
}

.alert-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
}

.alert i {
    font-size: 24px;
    flex-shrink: 0;
}

.alert h3 {
    font-size: 18px;
    font-weight: 600;
    margin: 0 0 4px 0;
}

.alert p {
    margin: 0;
    font-size: 14px;
}

.form-actions {
    margin-top: 32px;
    text-align: center;
}

.submit-btn {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 16px 32px;
    background: #10b981;
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.submit-btn:hover {
    background: #059669;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .register-layout {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    .event-summary {
        position: static;
    }
    
    .registration-form {
        padding: 24px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.getElementById('registrationForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const submitBtn = form.querySelector('.submit-btn');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Registering...';
    submitBtn.disabled = true;
    
    const formData = new FormData(form);
    
    fetch('process-registration.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = 'registration-success.php?id=' + data.registration_id;
        } else {
            alert(data.message || 'Registration failed. Please try again.');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    })
    .catch(error => {
        alert('An error occurred. Please try again.');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>