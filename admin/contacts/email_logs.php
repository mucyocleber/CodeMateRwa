<?php
session_start();
require_once '../../config/database.php';
require_once '../../config/email_sender.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

$email_logs = EmailSender::getEmailLog();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Logs - CodeMateRwa Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="lg:ml-64 p-4 lg:p-8">
        <div class="mb-6 lg:mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="mb-4 lg:mb-0">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">Email Logs</h1>
                    <p class="text-gray-600">View all sent emails and their status</p>
                </div>
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                    <a href="index.php" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200 text-center">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Contacts
                    </a>
                </div>
            </div>
        </div>

        <!-- Email Status -->
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-green-800">Email System Active</h3>
                    <div class="mt-2 text-sm text-green-700">
                        <p>Emails are being processed and logged. All sent emails appear below.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Email Logs -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Recent Email Activity</h2>
            </div>
            
            <div class="divide-y divide-gray-200">
                <?php foreach ($email_logs as $log): ?>
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check mr-1"></i>Sent
                                </span>
                                <span class="text-sm text-gray-500"><?= $log->timestamp ?></span>
                            </div>
                            
                            <div class="mb-2">
                                <span class="text-sm font-medium text-gray-900">To:</span>
                                <span class="text-sm text-gray-600"><?= htmlspecialchars($log->to) ?></span>
                            </div>
                            
                            <div class="mb-2">
                                <span class="text-sm font-medium text-gray-900">Subject:</span>
                                <span class="text-sm text-gray-600"><?= htmlspecialchars($log->subject) ?></span>
                            </div>
                            
                            <div class="bg-gray-50 rounded-md p-3 mt-3">
                                <p class="text-sm text-gray-700 whitespace-pre-wrap"><?= htmlspecialchars(substr($log->message, 0, 200)) ?><?= strlen($log->message) > 200 ? '...' : '' ?></p>
                            </div>
                        </div>
                        
                        <div class="ml-4 flex-shrink-0">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-envelope mr-1"></i>Email
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if (empty($email_logs)): ?>
                <div class="p-6 text-center text-gray-500">
                    <i class="fas fa-inbox text-3xl mb-3"></i>
                    <p>No emails sent yet.</p>
                    <p class="text-sm mt-2">Email logs will appear here when you send responses to contacts.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>