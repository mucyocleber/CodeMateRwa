<?php
// Simple email test
$to = "test@example.com";
$subject = "Test Email from CodeMateRwa";
$message = "This is a test email to verify the system is working.";

$headers = "From: CodeMateRwa <info@codematerwa.com>\r\n";
$headers .= "Reply-To: info@codematerwa.com\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

$html_message = "<div style='font-family: Arial, sans-serif;'>";
$html_message .= "<h2 style='color: #3b82f6;'>CodeMateRwa</h2>";
$html_message .= "<p>$message</p>";
$html_message .= "<hr>";
$html_message .= "<p style='font-size: 12px; color: #666;'>CodeMateRwa | Kigali, Rwanda</p>";
$html_message .= "</div>";

// Check if mail function exists
if (function_exists('mail')) {
    echo "✓ Mail function is available<br>";
    
    // Try to send email
    $result = @mail($to, $subject, $html_message, $headers);
    
    if ($result) {
        echo "✓ Email sent successfully<br>";
    } else {
        echo "✗ Email failed to send<br>";
        echo "Error: " . error_get_last()['message'] ?? 'Unknown error';
    }
} else {
    echo "✗ Mail function is not available<br>";
}

// Check PHP mail configuration
echo "<br><strong>PHP Mail Configuration:</strong><br>";
echo "sendmail_path: " . ini_get('sendmail_path') . "<br>";
echo "SMTP: " . ini_get('SMTP') . "<br>";
echo "smtp_port: " . ini_get('smtp_port') . "<br>";
?>