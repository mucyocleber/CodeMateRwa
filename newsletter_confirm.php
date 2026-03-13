<?php
require_once 'config/database.php';

$message = '';
$error = '';
$token = $_GET['token'] ?? '';

if ($token) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM newsletter_subscribers WHERE confirmation_token = ? AND status = 'pending'");
        $stmt->execute([$token]);
        $subscriber = $stmt->fetch();
        
        if ($subscriber) {
            // Confirm subscription
            $stmt = $pdo->prepare("UPDATE newsletter_subscribers 
                                   SET status = 'active', confirmed_at = NOW(), confirmation_token = NULL 
                                   WHERE id = ?");
            $stmt->execute([$subscriber['id']]);
            
            $message = 'Your subscription has been confirmed! Welcome to CodeMateRwa newsletter.';
        } else {
            $error = 'Invalid or expired confirmation link.';
        }
    } catch (PDOException $e) {
        $error = 'An error occurred. Please try again later.';
    }
} else {
    $error = 'No confirmation token provided.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletter Confirmation - CodeMateRwa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 text-center">
            <div>
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    Newsletter Confirmation
                </h2>
            </div>

            <?php if ($message): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    <i class="fas fa-check-circle text-2xl mb-2"></i>
                    <p><?= htmlspecialchars($message) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <i class="fas fa-exclamation-circle text-2xl mb-2"></i>
                    <p><?= htmlspecialchars($error) ?></p>
                </div>
            <?php endif; ?>

            <div class="space-y-4">
                <a href="index.php" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                    <i class="fas fa-home mr-2"></i>Go to Website
                </a>
                
                <?php if ($error): ?>
                <div>
                    <a href="newsletter_subscribe.php" class="text-blue-600 hover:text-blue-500">
                        <i class="fas fa-envelope mr-1"></i>Subscribe Again
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>