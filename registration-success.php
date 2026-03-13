<?php
session_start();
require_once 'config/database.php';

$registration_id = $_GET['id'] ?? null;
if (!$registration_id) {
    header('Location: events.php');
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT er.*, e.title, e.event_date, e.venue_name, e.format, e.virtual_link 
        FROM event_registrations er 
        JOIN events e ON er.event_id = e.id 
        WHERE er.id = ?
    ");
    $stmt->execute([$registration_id]);
    $registration = $stmt->fetch();
    
    if (!$registration) {
        header('Location: events.php');
        exit;
    }
    
} catch (Exception $e) {
    header('Location: events.php');
    exit;
}

require_once 'includes/header.php';
?>

<main class="success-main">
    <div class="container">
        <div class="success-card">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Registration Successful!</h1>
            <p>You have successfully registered for <strong><?= htmlspecialchars($registration['title']) ?></strong></p>
            
            <div class="registration-details">
                <div class="detail">
                    <strong>Event:</strong> <?= htmlspecialchars($registration['title']) ?>
                </div>
                <div class="detail">
                    <strong>Date:</strong> <?= date('M j, Y \a\t g:i A', strtotime($registration['event_date'])) ?>
                </div>
                <div class="detail">
                    <strong>Location:</strong> <?= $registration['format'] === 'virtual' ? 'Online Event' : htmlspecialchars($registration['venue_name']) ?>
                </div>
                <div class="detail">
                    <strong>Registered Name:</strong> <?= htmlspecialchars($registration['full_name']) ?>
                </div>
                <div class="detail">
                    <strong>Email:</strong> <?= htmlspecialchars($registration['email']) ?>
                </div>
            </div>
            
            <div class="next-steps">
                <h3>What's Next?</h3>
                <ul>
                    <li>Check your email for confirmation details</li>
                    <li>Add the event to your calendar</li>
                    <?php if ($registration['format'] === 'virtual'): ?>
                    <li>You'll receive the meeting link before the event</li>
                    <?php else: ?>
                    <li>Arrive 15 minutes early at the venue</li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <div class="actions">
                <a href="events.php" class="btn-secondary">Browse More Events</a>
                <a href="event.php?slug=<?= urlencode($registration['title']) ?>" class="btn-primary">View Event Details</a>
            </div>
        </div>
    </div>
</main>

<style>
.success-main {
    padding: 100px 0;
    background: #f8fafc;
    min-height: 100vh;
    display: flex;
    align-items: center;
}

.success-card {
    max-width: 600px;
    margin: 0 auto;
    background: white;
    border-radius: 20px;
    padding: 60px 40px;
    text-align: center;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
}

.success-icon {
    width: 80px;
    height: 80px;
    background: #10b981;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
    color: white;
    font-size: 36px;
}

.success-card h1 {
    font-size: 32px;
    color: #1f2937;
    margin-bottom: 16px;
}

.registration-details {
    background: #f8fafc;
    border-radius: 12px;
    padding: 24px;
    margin: 32px 0;
    text-align: left;
}

.detail {
    margin-bottom: 12px;
    font-size: 14px;
    color: #6b7280;
}

.detail strong {
    color: #374151;
    display: inline-block;
    width: 120px;
}

.next-steps {
    margin: 32px 0;
    text-align: left;
}

.next-steps h3 {
    color: #1f2937;
    margin-bottom: 16px;
}

.next-steps ul {
    list-style: none;
    padding: 0;
}

.next-steps li {
    padding: 8px 0;
    color: #6b7280;
    position: relative;
    padding-left: 24px;
}

.next-steps li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: #10b981;
    font-weight: bold;
}

.actions {
    display: flex;
    gap: 16px;
    justify-content: center;
    margin-top: 32px;
}

.btn-primary, .btn-secondary {
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.2s;
}

.btn-primary {
    background: #3b82f6;
    color: white;
}

.btn-secondary {
    background: #f3f4f6;
    color: #374151;
}

@media (max-width: 768px) {
    .success-card {
        margin: 20px;
        padding: 40px 24px;
    }
    
    .actions {
        flex-direction: column;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>