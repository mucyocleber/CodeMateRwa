<?php
// Settings helper functions
function getSetting($key, $default = '') {
    global $pdo;
    
    if (!isset($pdo)) {
        require_once __DIR__ . '/database.php';
    }
    
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        
        return $result ? $result['setting_value'] : $default;
    } catch (PDOException $e) {
        return $default;
    }
}

function getAllSettings() {
    global $pdo;
    
    if (!isset($pdo)) {
        require_once __DIR__ . '/database.php';
    }
    
    try {
        $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
        $settings = [];
        
        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        
        return $settings;
    } catch (PDOException $e) {
        return [];
    }
}

function setSetting($key, $value) {
    global $pdo;
    
    if (!isset($pdo)) {
        require_once __DIR__ . '/database.php';
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) 
                               ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        return $stmt->execute([$key, $value]);
    } catch (PDOException $e) {
        return false;
    }
}

// Initialize default settings if they don't exist
function initializeDefaultSettings() {
    $defaults = [
        'site_name' => 'CodeMateRwa',
        'site_tagline' => 'Empowering Rwanda\'s Tech Innovators',
        'hero_title' => 'Building Rwanda\'s Digital Future',
        'hero_subtitle' => 'We create innovative software solutions that drive business growth and technological advancement in Rwanda.',
        'hero_cta_text' => 'Get Started',
        'hero_cta_link' => '/contact',
        'about_title' => 'About CodeMateRwa',
        'about_description' => 'CodeMateRwa is a leading software development company in Rwanda, dedicated to creating innovative digital solutions that empower businesses and drive technological growth across East Africa.',
        'vision' => 'To be the leading technology partner in Rwanda, driving digital transformation and innovation across all sectors.',
        'mission' => 'We empower businesses and individuals through cutting-edge software solutions, fostering technological growth and digital literacy in Rwanda.',
        'company_email' => 'info@codematerwa.com',
        'company_phone' => '+250 123 456 789',
        'company_address' => 'Kigali, Rwanda',
        'facebook_url' => 'https://facebook.com/codematerwa',
        'twitter_url' => 'https://twitter.com/codematerwa',
        'linkedin_url' => 'https://linkedin.com/company/codematerwa',
        'instagram_url' => 'https://instagram.com/codematerwa',
        'footer_description' => 'CodeMateRwa - Your trusted partner for innovative software solutions in Rwanda. We build the future, one line of code at a time.',
        'copyright_text' => '© 2024 CodeMateRwa. All rights reserved.',
    ];
    
    foreach ($defaults as $key => $value) {
        if (!getSetting($key)) {
            setSetting($key, $value);
        }
    }
}

// Auto-initialize on include
initializeDefaultSettings();
?>