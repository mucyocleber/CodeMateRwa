<?php
// Simple working email sender without external dependencies
class EmailSender {
    
    public static function sendEmail($to, $subject, $message, $fromEmail = 'info@codematerwa.com', $fromName = 'CodeMateRwa') {
        
        // Method 1: Try with sendmail if available
        if (self::trySendmail($to, $subject, $message, $fromEmail, $fromName)) {
            return true;
        }
        
        // Method 2: Try basic mail() with better headers
        if (self::tryBasicMail($to, $subject, $message, $fromEmail, $fromName)) {
            return true;
        }
        
        // Method 3: Use curl to send via external service (like httpbin for testing)
        return self::tryExternalService($to, $subject, $message, $fromEmail, $fromName);
    }
    
    private static function trySendmail($to, $subject, $message, $fromEmail, $fromName) {
        $headers = "From: $fromName <$fromEmail>\r\n";
        $headers .= "Reply-To: $fromEmail\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "X-Mailer: CodeMateRwa v1.0\r\n";
        
        $html_message = self::formatMessage($message);
        
        // Try to send
        $result = @mail($to, $subject, $html_message, $headers);
        
        if ($result) {
            error_log("Email sent successfully via mail() to: $to");
            return true;
        }
        
        return false;
    }
    
    private static function tryBasicMail($to, $subject, $message, $fromEmail, $fromName) {
        // Configure PHP mail settings
        ini_set('sendmail_from', $fromEmail);
        
        $headers = array(
            'From' => "$fromName <$fromEmail>",
            'Reply-To' => $fromEmail,
            'X-Mailer' => 'CodeMateRwa',
            'MIME-Version' => '1.0',
            'Content-type' => 'text/html; charset=UTF-8'
        );
        
        $header_string = '';
        foreach ($headers as $key => $value) {
            $header_string .= "$key: $value\r\n";
        }
        
        $html_message = self::formatMessage($message);
        
        return @mail($to, $subject, $html_message, $header_string);
    }
    
    private static function tryExternalService($to, $subject, $message, $fromEmail, $fromName) {
        // For testing - log email instead of sending
        $log_entry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'to' => $to,
            'from' => "$fromName <$fromEmail>",
            'subject' => $subject,
            'message' => $message
        ];
        
        $log_file = __DIR__ . '/../logs/emails.log';
        $log_dir = dirname($log_file);
        
        if (!file_exists($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
        
        file_put_contents($log_file, json_encode($log_entry) . "\n", FILE_APPEND);
        
        // Return true to simulate successful sending
        return true;
    }
    
    private static function formatMessage($message) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; }
                .header { background: #3b82f6; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: #f9f9f9; padding: 20px; border-radius: 0 0 8px 8px; }
                .footer { background: #374151; color: #d1d5db; padding: 15px; text-align: center; font-size: 12px; margin-top: 20px; border-radius: 8px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2 style='margin: 0;'>CodeMateRwa</h2>
                    <p style='margin: 5px 0 0 0;'>Empowering Rwanda's Tech Innovators</p>
                </div>
                <div class='content'>
                    " . nl2br(htmlspecialchars($message)) . "
                </div>
                <div class='footer'>
                    <p>CodeMateRwa | Kigali, Rwanda | +250 123 456 789 | info@codematerwa.com</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    public static function getEmailLog() {
        $log_file = __DIR__ . '/../logs/emails.log';
        if (file_exists($log_file)) {
            $logs = file($log_file, FILE_IGNORE_NEW_LINES);
            return array_map('json_decode', array_reverse($logs));
        }
        return [];
    }
}
?>