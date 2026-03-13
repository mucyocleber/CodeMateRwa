<?php
require_once 'config/database.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $company = trim($_POST['company']);
    $interests = $_POST['interests'] ?? [];
    $content_types = $_POST['content_types'] ?? ['newsletters'];
    
    if (empty($email)) {
        $error = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            // Generate confirmation token
            $confirmation_token = bin2hex(random_bytes(32));
            $unsubscribe_token = bin2hex(random_bytes(32));
            
            // Get user's IP and user agent
            $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
            $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
            $referrer_url = $_SERVER['HTTP_REFERER'] ?? '';
            
            $stmt = $pdo->prepare("INSERT INTO newsletter_subscribers 
                (email, first_name, last_name, company, interests, content_types,
                 confirmation_token, unsubscribe_token, ip_address, user_agent, referrer_url,
                 subscription_source, consent_given, consent_date, consent_ip, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'website', 1, NOW(), ?, NOW())");
            
            $stmt->execute([
                $email, $first_name, $last_name, $company,
                json_encode($interests), json_encode($content_types),
                $confirmation_token, $unsubscribe_token, 
                $ip_address, $user_agent, $referrer_url, $ip_address
            ]);
            
            // Send confirmation email
            require_once 'config/gmail_sender.php';
            $confirm_link = "http://" . $_SERVER['HTTP_HOST'] . "/codematerwa/newsletter_confirm.php?token=" . $confirmation_token;
            
            $email_subject = "Confirm your CodeMateRwa newsletter subscription";
            $email_message = "Hi " . ($first_name ?: 'there') . ",\n\n";
            $email_message .= "Thank you for subscribing to the CodeMateRwa newsletter!\n\n";
            $email_message .= "Please click the link below to confirm your subscription:\n";
            $email_message .= $confirm_link . "\n\n";
            $email_message .= "If you didn't subscribe to our newsletter, you can safely ignore this email.\n\n";
            $email_message .= "Best regards,\nCodeMateRwa Team";
            
            GmailSender::sendEmail($email, $email_subject, $email_message);
            
            $message = 'Thank you for subscribing! Please check your email to confirm your subscription.';
            
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'This email is already subscribed to our newsletter.';
            } else {
                $error = 'An error occurred. Please try again later.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscribe to Newsletter - CodeMateRwa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    Subscribe to Our Newsletter
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Stay updated with the latest tech insights from CodeMateRwa
                </p>
            </div>

            <?php if ($message): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    <i class="fas fa-check-circle mr-2"></i><?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="mt-8 space-y-6">
                <div class="space-y-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email Address *</label>
                        <input type="email" id="email" name="email" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700">First Name</label>
                            <input type="text" id="first_name" name="first_name"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name</label>
                            <input type="text" id="last_name" name="last_name"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    
                    <div>
                        <label for="company" class="block text-sm font-medium text-gray-700">Company (Optional)</label>
                        <input type="text" id="company" name="company"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Interests</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="interests[]" value="web_development" class="mr-2">
                                Web Development
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="interests[]" value="mobile_apps" class="mr-2">
                                Mobile Apps
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="interests[]" value="ai_ml" class="mr-2">
                                AI & Machine Learning
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="interests[]" value="blockchain" class="mr-2">
                                Blockchain
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="interests[]" value="cybersecurity" class="mr-2">
                                Cybersecurity
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Content Preferences</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="content_types[]" value="newsletters" class="mr-2" checked>
                                Weekly Newsletter
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="content_types[]" value="product_updates" class="mr-2">
                                Product Updates
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="content_types[]" value="events" class="mr-2">
                                Event Notifications
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="content_types[]" value="tech_tips" class="mr-2">
                                Tech Tips & Tutorials
                            </label>
                        </div>
                    </div>
                </div>

                <div class="text-xs text-gray-500">
                    By subscribing, you agree to receive emails from CodeMateRwa. You can unsubscribe at any time.
                </div>

                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-envelope mr-2"></i>Subscribe to Newsletter
                </button>
            </form>

            <div class="text-center">
                <a href="index.php" class="text-blue-600 hover:text-blue-500">
                    <i class="fas fa-arrow-left mr-1"></i>Back to Website
                </a>
            </div>
        </div>
    </div>
</body>
</html>