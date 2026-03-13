<?php
// Simple Gmail SMTP sender
function sendEmailWithGmail($to, $subject, $message, $fromEmail, $fromPassword) {
    $headers = "From: CodeMateRwa <$fromEmail>\r\n";
    $headers .= "Reply-To: $fromEmail\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    // Configure PHP to use Gmail SMTP
    ini_set('SMTP', 'smtp.gmail.com');
    ini_set('smtp_port', '587');
    ini_set('sendmail_from', $fromEmail);
    
    return mail($to, $subject, $message, $headers);
}

// Usage example:
// sendEmailWithGmail('customer@example.com', 'Subject', 'Message', 'your-email@gmail.com', 'your-app-password');
?>