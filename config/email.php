<?php
// Email configuration for CodeMateRwa
class EmailConfig {
    // SMTP Settings (recommended for production)
    const SMTP_HOST = 'smtp.gmail.com'; // or your SMTP server
    const SMTP_PORT = 587;
    const SMTP_USERNAME = 'info@codematerwa.com'; // your email
    const SMTP_PASSWORD = 'your_app_password'; // app password
    const SMTP_ENCRYPTION = 'tls';
    
    // Email settings
    const FROM_EMAIL = 'info@codematerwa.com';
    const FROM_NAME = 'CodeMateRwa';
    const REPLY_TO = 'info@codematerwa.com';
    
    // Anti-spam headers
    public static function getHeaders($to, $subject) {
        return [
            'From' => self::FROM_NAME . ' <' . self::FROM_EMAIL . '>',
            'Reply-To' => self::REPLY_TO,
            'Return-Path' => self::FROM_EMAIL,
            'X-Mailer' => 'CodeMateRwa Contact System v1.0',
            'X-Priority' => '3',
            'X-MSMail-Priority' => 'Normal',
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Transfer-Encoding' => '8bit',
            'Message-ID' => '<' . uniqid() . '@codematerwa.com>',
            'Date' => date('r'),
            'List-Unsubscribe' => '<mailto:unsubscribe@codematerwa.com>',
            'X-Auto-Response-Suppress' => 'OOF, DR, RN, NRN, AutoReply'
        ];
    }
    
    // Professional email template
    public static function getEmailTemplate($content, $subject = '') {
        return "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>$subject</title>
            <style>
                body { 
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                    line-height: 1.6; 
                    color: #333; 
                    margin: 0; 
                    padding: 0; 
                    background-color: #f4f4f4;
                }
                .container { 
                    max-width: 600px; 
                    margin: 20px auto; 
                    background: white; 
                    border-radius: 8px; 
                    overflow: hidden;
                    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                }
                .header { 
                    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); 
                    color: white; 
                    padding: 30px 20px; 
                    text-align: center; 
                }
                .header h1 { 
                    margin: 0; 
                    font-size: 28px; 
                    font-weight: 600; 
                }
                .header p { 
                    margin: 5px 0 0 0; 
                    font-size: 16px; 
                    opacity: 0.9; 
                }
                .content { 
                    padding: 30px 20px; 
                    background: white; 
                }
                .content p { 
                    margin: 0 0 15px 0; 
                    font-size: 16px; 
                }
                .footer { 
                    background: #374151; 
                    color: #d1d5db; 
                    padding: 20px; 
                    text-align: center; 
                    font-size: 14px; 
                }
                .footer a { 
                    color: #60a5fa; 
                    text-decoration: none; 
                }
                .footer .company-info { 
                    margin-bottom: 10px; 
                }
                .footer .disclaimer { 
                    font-size: 12px; 
                    opacity: 0.8; 
                    margin-top: 15px; 
                }
                @media (max-width: 600px) {
                    .container { margin: 10px; }
                    .header, .content, .footer { padding: 20px 15px; }
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>CodeMateRwa</h1>
                    <p>Empowering Rwanda's Tech Innovators</p>
                </div>
                <div class='content'>
                    $content
                </div>
                <div class='footer'>
                    <div class='company-info'>
                        <strong>CodeMateRwa</strong><br>
                        Kigali, Rwanda | +250 123 456 789<br>
                        <a href='mailto:info@codematerwa.com'>info@codematerwa.com</a> | 
                        <a href='https://codematerwa.com'>www.codematerwa.com</a>
                    </div>
                    <div class='disclaimer'>
                        This email was sent in response to your inquiry. 
                        If you did not request this email, please ignore it.
                    </div>
                </div>
            </div>
        </body>
        </html>";
    }
    
    // Send email function with anti-spam measures
    public static function sendEmail($to, $subject, $body, $isHtml = true) {
        $headers = self::getHeaders($to, $subject);
        
        if ($isHtml) {
            $body = self::getEmailTemplate($body, $subject);
        }
        
        // Build headers string
        $headerString = '';
        foreach ($headers as $key => $value) {
            $headerString .= "$key: $value\r\n";
        }
        
        // Additional anti-spam measures
        $headerString .= "X-Originating-IP: " . ($_SERVER['SERVER_ADDR'] ?? 'unknown') . "\r\n";
        $headerString .= "X-Sender: " . self::FROM_EMAIL . "\r\n";
        
        return mail($to, $subject, $body, $headerString);
    }
}
?>