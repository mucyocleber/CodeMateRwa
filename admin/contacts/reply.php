<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

$contact_id = $_GET['id'] ?? 0;
$message = '';
$error = '';

// Get contact details
$stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
$stmt->execute([$contact_id]);
$contact = $stmt->fetch();

if (!$contact) {
    header('Location: index.php');
    exit();
}

// Email templates
$templates = [
    'acknowledgment' => [
        'subject' => 'Thank you for contacting CodeMateRwa',
        'body' => "Dear {name},\n\nThank you for reaching out to CodeMateRwa. We have received your inquiry regarding \"{subject}\" and appreciate your interest in our services.\n\nOur team will review your message and get back to you within 24-48 hours during business days. If your inquiry is urgent, please don't hesitate to call us at +250 123 456 789.\n\nBest regards,\nCodeMateRwa Team\ninfo@codematerwa.com\nwww.codematerwa.com"
    ],
    'service_quote' => [
        'subject' => 'Service Quote - {subject}',
        'body' => "Dear {name},\n\nThank you for your interest in our services. Based on your requirements for \"{subject}\", we are pleased to provide you with the following information:\n\n[Please customize this section with specific details about the service and pricing]\n\nWe would be happy to discuss this further and answer any questions you may have. Please feel free to contact us to schedule a consultation.\n\nBest regards,\nCodeMateRwa Team\ninfo@codematerwa.com\n+250 123 456 789"
    ],
    'partnership' => [
        'subject' => 'Partnership Opportunity - CodeMateRwa',
        'body' => "Dear {name},\n\nThank you for your interest in partnering with CodeMateRwa. We are excited about the potential collaboration opportunities with {company}.\n\nWe have reviewed your partnership proposal and would like to schedule a meeting to discuss this further. Our partnerships team will be in touch within the next few days to arrange a suitable time.\n\nWe look forward to exploring how we can work together to achieve mutual success.\n\nBest regards,\nCodeMateRwa Partnerships Team\npartnerships@codematerwa.com\n+250 123 456 789"
    ],
    'support' => [
        'subject' => 'Support Request - {subject}',
        'body' => "Dear {name},\n\nThank you for contacting our support team regarding \"{subject}\". We understand the importance of resolving your issue promptly.\n\nOur technical support team is currently reviewing your request and will provide a solution within 24 hours. We will keep you updated on our progress.\n\nIf you need immediate assistance, please call our support hotline at +250 123 456 789.\n\nBest regards,\nCodeMateRwa Support Team\nsupport@codematerwa.com"
    ],
    'custom' => [
        'subject' => 'Re: {subject}',
        'body' => "Dear {name},\n\nThank you for your message. \n\n[Please write your custom response here]\n\nBest regards,\nCodeMateRwa Team\ninfo@codematerwa.com\n+250 123 456 789"
    ]
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $template_type = $_POST['template_type'];
    $email_subject = trim($_POST['email_subject']);
    $email_body = trim($_POST['email_body']);
    $send_copy = isset($_POST['send_copy']);
    
    if (empty($email_subject) || empty($email_body)) {
        $error = 'Please fill in both subject and message.';
    } else {
        // Use Gmail sender
        require_once '../../config/gmail_sender.php';
        
        $to = $contact['email'];
        
        // Send email using Gmail
        $email_sent = GmailSender::sendEmail($to, $email_subject, $email_body);
        
        // Always update database regardless of email success
        $stmt = $pdo->prepare("UPDATE contacts SET 
                               status = 'replied', 
                               response_message = ?, 
                               response_sent_at = CURRENT_TIMESTAMP,
                               updated_at = CURRENT_TIMESTAMP 
                               WHERE id = ?");
        $stmt->execute([$email_body, $contact_id]);
        
        if ($email_sent) {
            $message = 'Email sent successfully to ' . htmlspecialchars($to) . '!';
        } else {
            $error = 'Response saved but email could not be sent. Please check Gmail configuration or send manually.';
        }
        
        // Send copy to admin if requested
        if ($send_copy) {
            GmailSender::sendEmail(
                $_SESSION['admin_email'] ?? 'codematerwa@gmail.com',
                "Copy: $email_subject",
                $email_body
            );
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reply to Contact - CodeMateRwa Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="lg:ml-64 p-4 lg:p-8">
        <div class="mb-6 lg:mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="mb-4 lg:mb-0">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">Reply to Contact</h1>
                    <p class="text-gray-600">Send professional email response to <?= htmlspecialchars($contact['name']) ?></p>
                </div>
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                    <a href="view.php?id=<?= $contact['id'] ?>" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200 text-center">
                        <i class="fas fa-eye mr-2"></i>View Contact
                    </a>
                    <a href="index.php" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200 text-center">
                        <i class="fas fa-arrow-left mr-2"></i>Back to List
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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
            <!-- Email Form -->
            <div class="lg:col-span-2">
                <form method="POST" class="space-y-6">
                    <!-- Template Selection -->
                    <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">Email Template</h2>
                        
                        <div class="mb-4">
                            <label for="template_type" class="block text-sm font-medium text-gray-700 mb-2">Choose Template</label>
                            <select id="template_type" name="template_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="custom">Custom Message</option>
                                <option value="acknowledgment">Acknowledgment</option>
                                <option value="service_quote">Service Quote</option>
                                <option value="partnership">Partnership Response</option>
                                <option value="support">Support Response</option>
                            </select>
                        </div>
                        
                        <button type="button" onclick="loadTemplate()" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                            <i class="fas fa-magic mr-2"></i>Load Template
                        </button>
                    </div>

                    <!-- Email Content -->
                    <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">Email Content</h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="email_subject" class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                                <input type="text" id="email_subject" name="email_subject" required
                                       value="Re: <?= htmlspecialchars($contact['subject']) ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label for="email_body" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                                <textarea id="email_body" name="email_body" rows="12" required
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                          placeholder="Write your professional response here..."></textarea>
                            </div>
                            
                            <div class="flex items-center">
                                <input type="checkbox" id="send_copy" name="send_copy" class="mr-2">
                                <label for="send_copy" class="text-sm text-gray-700">Send a copy to my email</label>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                        <div class="space-y-3">
                            <button type="submit" class="w-full bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700 transition duration-200">
                                <i class="fas fa-paper-plane mr-2"></i>Save Response
                            </button>
                            
                            <button type="button" onclick="copyEmailContent()" class="w-full bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition duration-200">
                                <i class="fas fa-copy mr-2"></i>Copy Email to Send Manually
                            </button>
                            
                            <a href="mailto:<?= htmlspecialchars($contact['email']) ?>?subject=Re: <?= urlencode($contact['subject']) ?>" 
                               class="w-full bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 transition duration-200 flex items-center justify-center">
                                <i class="fas fa-envelope mr-2"></i>Open in Email Client
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Contact Info & Original Message -->
            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Contact Information</h3>
                    
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="font-medium text-gray-700">Name:</span>
                            <span class="text-gray-900"><?= htmlspecialchars($contact['name']) ?></span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Email:</span>
                            <span class="text-gray-900"><?= htmlspecialchars($contact['email']) ?></span>
                        </div>
                        <?php if ($contact['company']): ?>
                        <div>
                            <span class="font-medium text-gray-700">Company:</span>
                            <span class="text-gray-900"><?= htmlspecialchars($contact['company']) ?></span>
                        </div>
                        <?php endif; ?>
                        <div>
                            <span class="font-medium text-gray-700">Type:</span>
                            <span class="text-gray-900"><?= ucfirst(str_replace('_', ' ', $contact['contact_type'])) ?></span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Original Message</h3>
                    
                    <div class="mb-3">
                        <span class="font-medium text-gray-700">Subject:</span>
                        <p class="text-gray-900"><?= htmlspecialchars($contact['subject']) ?></p>
                    </div>
                    
                    <div>
                        <span class="font-medium text-gray-700">Message:</span>
                        <div class="bg-gray-50 rounded-md p-3 mt-2">
                            <p class="text-gray-900 text-sm whitespace-pre-wrap"><?= htmlspecialchars($contact['message']) ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 rounded-lg p-4">
                    <h4 class="font-semibold text-blue-900 mb-2">Email Best Practices</h4>
                    <ul class="text-blue-700 text-sm space-y-1">
                        <li>• Use professional tone and language</li>
                        <li>• Include clear call-to-action</li>
                        <li>• Provide contact information</li>
                        <li>• Keep response timely and relevant</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        const templates = <?= json_encode($templates) ?>;
        const contactName = <?= json_encode($contact['name']) ?>;
        const contactSubject = <?= json_encode($contact['subject']) ?>;
        const contactCompany = <?= json_encode($contact['company'] ?? '') ?>;

        function loadTemplate() {
            const templateType = document.getElementById('template_type').value;
            const template = templates[templateType];
            
            if (template) {
                // Replace placeholders
                let subject = template.subject.replace('{subject}', contactSubject);
                let body = template.body
                    .replace(/{name}/g, contactName)
                    .replace(/{subject}/g, contactSubject)
                    .replace(/{company}/g, contactCompany);
                
                document.getElementById('email_subject').value = subject;
                document.getElementById('email_body').value = body;
            }
        }
        
        function copyEmailContent() {
            const subject = document.getElementById('email_subject').value;
            const body = document.getElementById('email_body').value;
            
            const emailContent = `To: <?= htmlspecialchars($contact['email']) ?>
Subject: ${subject}

${body}

---
CodeMateRwa
Kigali, Rwanda
+250 123 456 789
info@codematerwa.com`;
            
            navigator.clipboard.writeText(emailContent).then(() => {
                alert('Email content copied! You can paste it into your email client.');
            }).catch(() => {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = emailContent;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                alert('Email content copied! You can paste it into your email client.');
            });
        }
    </script>
</body>
</html>