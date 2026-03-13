<?php
function sendWelcomeEmail($email, $name) {
    $to = $email;
    $subject = "Welcome to CodeMateRwa - Let's Build the Future Together!";
    
    $message = "
    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
        <div style='background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0;'>
            <h1>Welcome to CodeMateRwa!</h1>
            <p>Rwanda's Leading Tech Innovation Hub</p>
        </div>
        <div style='background: #f8fafc; padding: 30px; border-radius: 0 0 10px 10px;'>
            <h2>Hello " . htmlspecialchars($name) . "!</h2>
            <p>Thank you for joining CodeMateRwa! We're excited to have you as part of Rwanda's most innovative tech community.</p>
            
            <h3>What's Next?</h3>
            <ul>
                <li>Complete your profile to unlock all features</li>
                <li>Explore our cutting-edge services and solutions</li>
                <li>Connect with fellow tech innovators</li>
                <li>Stay updated with the latest tech trends in Rwanda</li>
            </ul>
            
            <p>Ready to transform your ideas into reality?</p>
            <a href='http://localhost/codematerwa/profile.php' style='display: inline-block; background: #3b82f6; color: white; padding: 12px 30px; text-decoration: none; border-radius: 25px; margin: 20px 0;'>Complete Your Profile</a>
            
            <p>If you have any questions, feel free to reach out to us at <strong>codematerwa@gmail.com</strong> or call us at <strong>+250 791 291 980</strong>.</p>
            
            <p>Welcome aboard!</p>
            <p><strong>The CodeMateRwa Team</strong></p>
        </div>
        <div style='text-align: center; margin-top: 30px; color: #64748b; font-size: 14px;'>
            <p>CodeMateRwa - Empowering Rwanda's Tech Innovators</p>
            <p>Gabaso Rusororo, Gasabo, Kigali, Rwanda</p>
            <p>Email: codematerwa@gmail.com | Phone: +250 791 291 980</p>
        </div>
    </div>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: CodeMateRwa <noreply@localhost>" . "\r\n";
    $headers .= "Reply-To: codematerwa@gmail.com" . "\r\n";
    
    // Log email attempt
    error_log("Sending welcome email to: " . $email);
    
    $result = mail($to, $subject, $message, $headers);
    
    if (!$result) {
        error_log("Failed to send welcome email to: " . $email);
    }
    
    return $result;
}
?>