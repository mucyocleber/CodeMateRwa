<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

// Get pending email responses
$stmt = $pdo->query("SELECT c.*, au.full_name as admin_name 
                     FROM contacts c 
                     LEFT JOIN admin_users au ON c.assigned_to = au.id 
                     WHERE c.status = 'replied' AND c.response_message IS NOT NULL 
                     ORDER BY c.response_sent_at DESC 
                     LIMIT 50");
$pending_emails = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Queue - CodeMateRwa Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="lg:ml-64 p-4 lg:p-8">
        <div class="mb-6 lg:mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="mb-4 lg:mb-0">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">Email Queue</h1>
                    <p class="text-gray-600">Manage email responses and templates</p>
                </div>
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                    <a href="index.php" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200 text-center">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Contacts
                    </a>
                </div>
            </div>
        </div>

        <!-- Email Configuration Notice -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Email Server Configuration</h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <p>To send emails automatically, configure SMTP settings in your server. Until then, responses are saved and can be copied for manual sending.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Email Responses -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Recent Email Responses</h2>
            </div>
            
            <div class="divide-y divide-gray-200">
                <?php foreach ($pending_emails as $email): ?>
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-2">
                                <h3 class="text-sm font-medium text-gray-900"><?= htmlspecialchars($email['name']) ?></h3>
                                <span class="text-sm text-gray-500"><?= htmlspecialchars($email['email']) ?></span>
                                <span class="text-xs text-gray-400"><?= date('M j, Y g:i A', strtotime($email['response_sent_at'])) ?></span>
                            </div>
                            
                            <p class="text-sm text-gray-600 mb-3">
                                <strong>Subject:</strong> Re: <?= htmlspecialchars($email['subject']) ?>
                            </p>
                            
                            <div class="bg-gray-50 rounded-md p-3">
                                <p class="text-sm text-gray-700 whitespace-pre-wrap"><?= htmlspecialchars($email['response_message']) ?></p>
                            </div>
                        </div>
                        
                        <div class="ml-4 flex-shrink-0">
                            <button onclick="copyEmail(<?= $email['id'] ?>)" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                                <i class="fas fa-copy mr-1"></i>Copy
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if (empty($pending_emails)): ?>
                <div class="p-6 text-center text-gray-500">
                    <i class="fas fa-inbox text-3xl mb-3"></i>
                    <p>No email responses found.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function copyEmail(contactId) {
            // Find the email content for this contact
            const emailDiv = document.querySelector(`[data-contact-id="${contactId}"]`);
            if (emailDiv) {
                const emailContent = emailDiv.textContent;
                navigator.clipboard.writeText(emailContent).then(() => {
                    alert('Email content copied to clipboard!');
                });
            }
        }
    </script>
</body>
</html>