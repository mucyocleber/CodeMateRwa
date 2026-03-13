<?php
class SimpleGmail {
    public static function sendEmail($to, $subject, $message) {
        $gmail_user = 'codematerwa@gmail.com';
        $gmail_pass = 'abcd efgh ijkl mnop'; // Replace with your Gmail app password
        
        $html_message = self::formatMessage($message);
        
        // Build email content
        $email_content = "To: $to\r\n";
        $email_content .= "From: CodeMateRwa <$gmail_user>\r\n";
        $email_content .= "Subject: $subject\r\n";
        $email_content .= "MIME-Version: 1.0\r\n";
        $email_content .= "Content-Type: text/html; charset=UTF-8\r\n";
        $email_content .= "\r\n";
        $email_content .= $html_message;
        
        // Use cURL to send via Gmail SMTP
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "smtps://smtp.gmail.com:465");
        curl_setopt($ch, CURLOPT_USE_SSL, CURLUSESSL_ALL);
        curl_setopt($ch, CURLOPT_USERNAME, $gmail_user);
        curl_setopt($ch, CURLOPT_PASSWORD, $gmail_pass);
        curl_setopt($ch, CURLOPT_MAIL_FROM, $gmail_user);
        curl_setopt($ch, CURLOPT_MAIL_RCPT, array($to));
        curl_setopt($ch, CURLOPT_READDATA, fopen('data://text/plain,' . $email_content, 'r'));
        curl_setopt($ch, CURLOPT_UPLOAD, 1);
        curl_setopt($ch, CURLOPT_VERBOSE, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        
        $result = curl_exec($ch);
        $error = curl_error($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if (!$error && $result !== false) {
            self::logEmail($to, $subject, $message, 'sent_curl', 'Email sent via cURL SMTP');
            return true;
        } else {
            self::logEmail($to, $subject, $message, 'failed_curl', 'Error: ' . $error);
            return false;
        }
    }
    
    private static function formatMessage($message) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #3b82f6, #1e40af); color: white; padding: 30px 20px; text-align: center; }
                .content { padding: 30px 20px; }
                .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2 style='margin: 0; font-size: 24px;'>CodeMateRwa</h2>
                    <p style='margin: 5px 0 0 0; opacity: 0.9;'>Empowering Rwanda's Tech Innovators</p>
                </div>
                <div class='content'>
                    " . nl2br(htmlspecialchars($message)) . "
                </div>
                <div class='footer'>
                    <p><strong>CodeMateRwa</strong><br>
                    Kigali, Rwanda | +250 123 456 789<br>
                    <a href='mailto:codematerwa@gmail.com'>codematerwa@gmail.com</a></p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    private static function logEmail($to, $subject, $message, $method, $extra_info = '') {
        $log_entry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'from' => 'codematerwa@gmail.com',
            'to' => $to,
            'subject' => $subject,
            'method' => $method,
            'extra_info' => $extra_info
        ];
        
        $log_file = __DIR__ . '/../logs/simple_gmail.log';
        $log_dir = dirname($log_file);
        
        if (!file_exists($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
        
        file_put_contents($log_file, json_encode($log_entry) . "\n", FILE_APPEND);
    }
}
?>