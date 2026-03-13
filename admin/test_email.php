<?php
session_start();
require_once '../config/database.php';
require_once '../config/gmail_sender.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $test_email = trim($_POST['test_email']);
    $test_subject = 'Test Email from CodeMateRwa';
    $test_message = 'This is a test email to verify that the Gmail integration is working correctly. If you receive this email, the system is configured properly.';
    
    if (empty($test_email)) {
        $error = 'Please enter an email address.';
    } else {
        $result = GmailSender::sendEmail($test_email, $test_subject, $test_message);
        
        if ($result) {
            $message = 'Test email sent successfully to ' . htmlspecialchars($test_email);
        } else {
            $error = 'Failed to send test email. Please check Gmail configuration.';
        }
    }
}

// Get recent email logs
$logs = GmailSender::getEmailLog();
$recent_logs = array_slice($logs, 0, 10);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Email - CodeMateRwa Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="lg:ml-64 p-4 lg:p-8">
        <div class="mb-6">
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">Test Email System</h1>
            <p class="text-gray-600">Test Gmail integration and view email logs</p>
        </div>

        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-check-circle mr-2"></i><?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Test Email Form -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Send Test Email</h2>
                
                <form method="POST" class="space-y-4">
                    <div>
                        <label for="test_email" class="block text-sm font-medium text-gray-700 mb-2">Test Email Address</label>
                        <input type="email" id="test_email" name="test_email" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Enter email to test">
                    </div>
                    
                    <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                        <i class="fas fa-paper-plane mr-2"></i>Send Test Email
                    </button>
                </form>
                
                <div class="mt-6 p-4 bg-blue-50 rounded-md">
                    <h3 class="font-semibold text-blue-900 mb-2">Gmail Setup Instructions</h3>
                    <ol class="text-blue-700 text-sm space-y-1">
                        <li>1. Go to <a href="gmail_setup.php" class="underline">Gmail Setup</a></li>
                        <li>2. Enter codematerwa@gmail.com credentials</li>
                        <li>3. Use App Password (not regular password)</li>
                        <li>4. Test email sending here</li>
                    </ol>
                </div>
            </div>

            <!-- Email Logs -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Email Logs</h2>
                
                <?php if (empty($recent_logs)): ?>
                    <p class="text-gray-500 text-center py-8">No email logs found</p>
                <?php else: ?>
                    <div class="space-y-3 max-h-96 overflow-y-auto">
                        <?php foreach ($recent_logs as $log): ?>
                            <div class="border border-gray-200 rounded-md p-3">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-medium text-gray-900"><?= htmlspecialchars($log->to) ?></span>
                                    <span class="text-xs text-gray-500"><?= htmlspecialchars($log->timestamp) ?></span>
                                </div>
                                <div class="text-sm text-gray-700 mb-1"><?= htmlspecialchars($log->subject) ?></div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs px-2 py-1 rounded-full <?= 
                                        strpos($log->method, 'sent') === 0 ? 'bg-green-100 text-green-800' : 
                                        (strpos($log->method, 'failed') === 0 ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') 
                                    ?>">
                                        <?= htmlspecialchars($log->method) ?>
                                    </span>
                                    <?php if (!empty($log->extra_info)): ?>
                                        <span class="text-xs text-gray-500" title="<?= htmlspecialchars($log->extra_info) ?>">
                                            <i class="fas fa-info-circle"></i>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <div class="mt-4 text-center">
                    <a href="gmail_setup.php" class="text-blue-600 hover:text-blue-800 text-sm">
                        <i class="fas fa-cog mr-1"></i>Configure Gmail Settings
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>