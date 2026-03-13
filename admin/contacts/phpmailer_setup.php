<?php
// Download PHPMailer first
$phpmailer_url = 'https://github.com/PHPMailer/PHPMailer/archive/refs/heads/master.zip';
$zip_file = '/tmp/phpmailer.zip';
$extract_path = '../../vendor/';

// Create vendor directory
if (!file_exists($extract_path)) {
    mkdir($extract_path, 0755, true);
}

// Download PHPMailer
if (!file_exists($extract_path . 'PHPMailer')) {
    echo "Downloading PHPMailer...\n";
    file_put_contents($zip_file, file_get_contents($phpmailer_url));
    
    // Extract
    $zip = new ZipArchive;
    if ($zip->open($zip_file) === TRUE) {
        $zip->extractTo($extract_path);
        $zip->close();
        
        // Rename folder
        rename($extract_path . 'PHPMailer-master', $extract_path . 'PHPMailer');
        unlink($zip_file);
        echo "PHPMailer installed successfully!\n";
    }
}
?>