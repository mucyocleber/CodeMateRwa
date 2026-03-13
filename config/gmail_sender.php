<?php
// Try to use PHPMailer if available, fallback to basic mail
if (file_exists(__DIR__ . '/../vendor/phpmailer/autoload.php')) {
    require_once __DIR__ . '/../vendor/phpmailer/autoload.php';
    require_once __DIR__ . '/phpmailer_sender.php';
}

class GmailSender {
    private static $gmail_email = 'codematerwa@gmail.com';
    private static $gmail_password = '';
    
    private static function loadCredentials() {
        $config_file = __DIR__ . '/gmail_config.php';
        if (file_exists($config_file)) {
            include $config_file;
            if (defined('GMAIL_EMAIL') && defined('GMAIL_PASSWORD')) {
                self::$gmail_email = GMAIL_EMAIL;
                self::$gmail_password = GMAIL_PASSWORD;
                return true;
            }
        }
        return false;
    }
    
    public static function sendEmail($to, $subject, $message) {
        // Use simple Gmail cURL method
        require_once __DIR__ . '/simple_gmail.php';
        return SimpleGmail::sendEmail($to, $subject, $message);
    }
    
    private static function sendViaPhpMail($to, $subject, $message) {
        $html_message = self::formatMessage($message);
        
        // Configure SMTP settings for this request
        if (defined('GMAIL_EMAIL') && defined('GMAIL_PASSWORD')) {
            ini_set('SMTP', 'smtp.gmail.com');
            ini_set('smtp_port', 587);
            ini_set('sendmail_from', GMAIL_EMAIL);
        }
        
        // Set up headers for HTML email
        $headers = "From: CodeMateRwa <" . self::$gmail_email . ">\r\n";
        $headers .= "Reply-To: " . self::$gmail_email . "\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
        
        // Send email using PHP's mail function
        $result = mail($to, $subject, $html_message, $headers);
        
        if ($result) {
            self::logEmail($to, $subject, $message, 'sent_via_php_mail', 'Email sent successfully');
            return true;
        } else {
            $error = error_get_last();
            self::logEmail($to, $subject, $message, 'failed_php_mail', 'PHP mail failed: ' . ($error['message'] ?? 'Unknown error'));
            return false;
        }
    }
    
    private static function sendViaCurl($to, $subject, $message) {
        $html_message = self::formatMessage($message);
        
        // Gmail SMTP via cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "smtps://smtp.gmail.com:465");
        curl_setopt($ch, CURLOPT_USE_SSL, CURLUSESSL_ALL);
        curl_setopt($ch, CURLOPT_USERNAME, self::$gmail_email);
        curl_setopt($ch, CURLOPT_PASSWORD, self::$gmail_password);
        curl_setopt($ch, CURLOPT_MAIL_FROM, self::$gmail_email);
        curl_setopt($ch, CURLOPT_MAIL_RCPT, array($to));
        curl_setopt($ch, CURLOPT_READDATA, fopen('data://text/plain,' . self::buildEmailData($to, $subject, $html_message), 'r'));
        curl_setopt($ch, CURLOPT_UPLOAD, 1);
        curl_setopt($ch, CURLOPT_VERBOSE, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        
        $result = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        
        if (!$error && $result !== false) {
            self::logEmail($to, $subject, $message, 'sent_via_curl', 'Email sent via cURL');
            return true;
        } else {
            self::logEmail($to, $subject, $message, 'failed_curl', 'cURL failed: ' . $error);
            return false;
        }
    }
    
    private static function sendViaSocket($to, $subject, $message) {
        // Simple socket connection to Gmail SMTP
        $socket = @fsockopen('ssl://smtp.gmail.com', 465, $errno, $errstr, 30);
        
        if (!$socket) {
            return false;
        }
        
        // SMTP conversation
        $commands = [
            "EHLO localhost\r\n",
            "AUTH LOGIN\r\n",
            base64_encode(self::$gmail_email) . "\r\n",
            base64_encode(self::$gmail_password) . "\r\n",
            "MAIL FROM: <" . self::$gmail_email . ">\r\n",
            "RCPT TO: <$to>\r\n",
            "DATA\r\n",
            self::buildEmailData($to, $subject, self::formatMessage($message)) . "\r\n.\r\n",
            "QUIT\r\n"
        ];
        
        foreach ($commands as $command) {
            fwrite($socket, $command);
            $response = fgets($socket, 512);
            
            // Check for errors
            if (substr($response, 0, 1) == '5') {
                fclose($socket);
                self::logEmail($to, $subject, $message, 'failed_socket', 'SMTP error: ' . $response);
                return false;
            }
        }
        
        fclose($socket);
        self::logEmail($to, $subject, $message, 'sent_via_socket', 'Email sent via socket');
        return true;
    }
    
    private static function createMailtoLink($to, $subject, $message) {
        // Create a mailto link and log for manual sending
        $mailto_link = "mailto:$to?subject=" . urlencode($subject) . "&body=" . urlencode($message);
        
        self::logEmail($to, $subject, $message, 'mailto_fallback', 'All methods failed, mailto link: ' . $mailto_link);
        return false; // Return false since email wasn't actually sent
    }
    
    private static function buildEmailData($to, $subject, $html_message) {
        $headers = "From: CodeMateRwa <" . self::$gmail_email . ">\r\n";
        $headers .= "To: $to\r\n";
        $headers .= "Subject: $subject\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "Date: " . date('r') . "\r\n";
        $headers .= "\r\n";
        
        return $headers . $html_message;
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
            'from' => self::$gmail_email,
            'to' => $to,
            'subject' => $subject,
            'message' => $message,
            'method' => $method,
            'extra_info' => $extra_info,
            'status' => 'processed'
        ];
        
        $log_file = __DIR__ . '/../logs/gmail_emails.log';
        $log_dir = dirname($log_file);
        
        if (!file_exists($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
        
        file_put_contents($log_file, json_encode($log_entry) . "\n", FILE_APPEND);
    }
    
    public static function getEmailLog() {
        $log_file = __DIR__ . '/../logs/gmail_emails.log';
        if (file_exists($log_file)) {
            $logs = file($log_file, FILE_IGNORE_NEW_LINES);
            return array_map('json_decode', array_reverse($logs));
        }
        return [];
    }
    
    public static function setGmailCredentials($email, $password) {
        self::$gmail_email = $email;
        self::$gmail_password = $password;
    }
}
?>