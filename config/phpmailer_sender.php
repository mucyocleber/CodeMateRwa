<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class PHPMailerSender {
    public static function sendEmail($to, $subject, $message) {
        $mail = new PHPMailer(true);
        
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'codematerwa@gmail.com';
            $mail->Password = 'your_app_password_here'; // Replace with actual app password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            
            // Recipients
            $mail->setFrom('codematerwa@gmail.com', 'CodeMateRwa');
            $mail->addAddress($to);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = self::formatMessage($message);
            
            $mail->send();
            self::logEmail($to, $subject, $message, 'sent_phpmailer', 'Email sent successfully');
            return true;
            
        } catch (Exception $e) {
            self::logEmail($to, $subject, $message, 'failed_phpmailer', 'Error: ' . $mail->ErrorInfo);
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
            'extra_info' => $extra_info,
            'status' => 'processed'
        ];
        
        $log_file = __DIR__ . '/../logs/phpmailer_emails.log';
        $log_dir = dirname($log_file);
        
        if (!file_exists($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
        
        file_put_contents($log_file, json_encode($log_entry) . "\n", FILE_APPEND);
    }
}
?>