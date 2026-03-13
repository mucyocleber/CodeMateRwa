<?php
// SMTP Configuration for real email sending
// This configures PHP's mail() function to use Gmail SMTP

// Gmail SMTP settings
$smtp_host = 'smtp.gmail.com';
$smtp_port = 587; // or 465 for SSL
$smtp_username = 'codematerwa@gmail.com';
$smtp_password = ''; // App password from Gmail

// Configure PHP mail settings
ini_set('SMTP', $smtp_host);
ini_set('smtp_port', $smtp_port);
ini_set('sendmail_from', $smtp_username);

// For systems with sendmail (Linux/Mac)
if (function_exists('ini_set')) {
    // Set sendmail path for Gmail SMTP
    $sendmail_path = "/usr/sbin/sendmail -t -i";
    ini_set('sendmail_path', $sendmail_path);
}

// Function to configure SMTP for Gmail
function configureGmailSMTP($email, $password) {
    // Update SMTP settings
    ini_set('SMTP', 'smtp.gmail.com');
    ini_set('smtp_port', 587);
    ini_set('sendmail_from', $email);
    
    // Save credentials for later use
    $config_content = "<?php\n";
    $config_content .= "define('GMAIL_EMAIL', '" . addslashes($email) . "');\n";
    $config_content .= "define('GMAIL_PASSWORD', '" . addslashes($password) . "');\n";
    $config_content .= "?>";
    
    file_put_contents(__DIR__ . '/gmail_config.php', $config_content);
    
    return true;
}

// Check if Gmail config exists and load it
$gmail_config_file = __DIR__ . '/gmail_config.php';
if (file_exists($gmail_config_file)) {
    include $gmail_config_file;
    if (defined('GMAIL_EMAIL') && defined('GMAIL_PASSWORD')) {
        ini_set('sendmail_from', GMAIL_EMAIL);
    }
}
?>