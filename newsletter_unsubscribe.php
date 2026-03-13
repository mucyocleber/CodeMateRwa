<?php
require_once 'config/database.php';

$message = '';
$error = '';
$token = $_GET['token'] ?? '';
$subscriber = null;

if ($token) {
    $stmt = $pdo->prepare("SELECT * FROM newsletter_subscribers WHERE unsubscribe_token = ?");
    $stmt->execute([$token]);
    $subscriber = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $subscriber) {
    $reason = $_POST['reason'] ?? '';
    $feedback = trim($_POST['feedback']);
    
    try {
        $stmt = $pdo->prepare("UPDATE newsletter_subscribers 
                               SET status = 'unsubscribed', unsubscribed_at = NOW(), 
                                   unsubscribe_reason = ?, unsubscribe_feedback = ?
                               WHERE id = ?");
        $stmt->execute([$reason, $feedback, $subscriber['id']]);
        
        $message = 'You have been successfully unsubscribed from our newsletter.';
        $subscriber = null; // Hide form
        
    } catch (PDOException $e) {
        $error = 'An error occurred. Please try again later.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unsubscribe - CodeMateRwa Newsletter</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    Unsubscribe from Newsletter
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    We're sorry to see you go
                </p>
            </div>

            <?php if ($message): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded text-center">
                    <i class="fas fa-check-circle text-2xl mb-2"></i>
                    <p><?= htmlspecialchars($message) ?></p>
                    <div class="mt-4">
                        <a href="index.php" class="text-blue-600 hover:text-blue-500">
                            <i class="fas fa-home mr-1"></i>Back to Website
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($subscriber && !$message): ?>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-blue-800">
                        <strong>Email:</strong> <?= htmlspecialchars($subscriber['email']) ?>
                    </p>
                    <?php if ($subscriber['full_name']): ?>
                        <p class="text-sm text-blue-800">
                            <strong>Name:</strong> <?= htmlspecialchars($subscriber['full_name']) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <form method="POST" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Why are you unsubscribing? (Optional)
                        </label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="radio" name="reason" value="too_frequent" class="mr-2">
                                Emails are too frequent
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="reason" value="not_relevant" class="mr-2">
                                Content is not relevant to me
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="reason" value="never_signed_up" class="mr-2">
                                I never signed up for this
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="reason" value="temporary" class="mr-2">
                                Temporary unsubscribe
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="reason" value="other" class="mr-2">
                                Other reason
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="feedback" class="block text-sm font-medium text-gray-700 mb-2">
                            Additional feedback (Optional)
                        </label>
                        <textarea id="feedback" name="feedback" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Help us improve our newsletter..."></textarea>
                    </div>

                    <div class="flex space-x-3">
                        <button type="submit" class="flex-1 bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700">
                            <i class="fas fa-unlink mr-2"></i>Unsubscribe
                        </button>
                        <a href="index.php" class="flex-1 bg-gray-300 text-gray-700 py-2 px-4 rounded-md hover:bg-gray-400 text-center">
                            Cancel
                        </a>
                    </div>
                </form>
            <?php elseif (!$subscriber && !$message): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-center">
                    <i class="fas fa-exclamation-circle text-2xl mb-2"></i>
                    <p>Invalid unsubscribe link.</p>
                    <div class="mt-4">
                        <a href="index.php" class="text-blue-600 hover:text-blue-500">
                            <i class="fas fa-home mr-1"></i>Back to Website
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>