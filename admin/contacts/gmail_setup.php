<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gmail_email = trim($_POST['gmail_email']);
    $gmail_password = trim($_POST['gmail_password']);
    
    if (empty($gmail_email) || empty($gmail_password)) {
        $error = 'Please fill in both email and password.';
    } else {
        // Save credentials to a config file
        $config_content = "<?php\n";
        $config_content .= "// Gmail configuration for CodeMateRwa\n";
        $config_content .= "define('GMAIL_EMAIL', '" . addslashes($gmail_email) . "');\n";
        $config_content .= "define('GMAIL_PASSWORD', '" . addslashes($gmail_password) . "');\n";
        $config_content .= "?>";
        
        file_put_contents('../../config/gmail_config.php', $config_content);
        $message = 'Gmail credentials saved successfully! You can now send real emails.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gmail Setup - CodeMateRwa Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="lg:ml-64 p-4 lg:p-8">
        <div class="mb-6 lg:mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="mb-4 lg:mb-0">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">Gmail Setup</h1>
                    <p class="text-gray-600">Configure Gmail SMTP for sending real emails</p>
                </div>
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                    <a href="index.php" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200 text-center">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Contacts
                    </a>
                </div>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Instructions -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
            <h3 class="text-lg font-semibold text-blue-900 mb-3">Setup Instructions</h3>
            <div class="text-blue-800 space-y-2">
                <p><strong>Step 1:</strong> Go to your Gmail account settings</p>
                <p><strong>Step 2:</strong> Enable 2-Factor Authentication</p>
                <p><strong>Step 3:</strong> Generate an "App Password" for this application</p>
                <p><strong>Step 4:</strong> Use your Gmail email and the App Password below</p>
                <p class="text-sm mt-3"><strong>Note:</strong> Never use your regular Gmail password. Always use App Password for security.</p>
            </div>
        </div>

        <!-- Gmail Configuration Form -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Gmail SMTP Configuration</h2>
            
            <form method="POST" class="space-y-6">
                <div>
                    <label for="gmail_email" class="block text-sm font-medium text-gray-700 mb-2">
                        Gmail Email Address
                    </label>
                    <input type="email" id="gmail_email" name="gmail_email" required
                           value="codematerwa@gmail.com"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label for="gmail_password" class="block text-sm font-medium text-gray-700 mb-2">
                        Gmail App Password
                    </label>
                    <input type="password" id="gmail_password" name="gmail_password" required
                           placeholder="Enter your Gmail App Password (16 characters)"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-sm text-gray-500 mt-1">This should be a 16-character app password, not your regular Gmail password.</p>
                </div>
                
                <div class="flex items-center p-4 bg-yellow-50 rounded-md">
                    <i class="fas fa-shield-alt text-yellow-600 mr-3"></i>
                    <div class="text-sm text-yellow-800">
                        <p><strong>Security Note:</strong> Your credentials are stored locally and used only for sending emails through Gmail's SMTP server.</p>
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition duration-200">
                    <i class="fas fa-save mr-2"></i>Save Gmail Configuration
                </button>
            </form>
        </div>

        <!-- Test Email Section -->
        <div class="bg-white rounded-lg shadow p-6 mt-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Test Email</h2>
            <p class="text-gray-600 mb-4">After saving your Gmail configuration, you can test email sending by replying to any contact.</p>
            
            <div class="flex space-x-3">
                <a href="index.php" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition duration-200">
                    <i class="fas fa-envelope mr-2"></i>Go to Contacts
                </a>
                <a href="email_logs.php" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition duration-200">
                    <i class="fas fa-list mr-2"></i>View Email Logs
                </a>
            </div>
        </div>
    </div>
</body>
</html>