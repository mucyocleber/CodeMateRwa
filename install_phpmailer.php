<?php
// Download and install PHPMailer manually
$phpmailer_url = 'https://github.com/PHPMailer/PHPMailer/archive/refs/tags/v6.8.0.zip';
$zip_file = 'phpmailer.zip';
$extract_dir = 'vendor/phpmailer/';

// Create vendor directory
if (!file_exists('vendor')) {
    mkdir('vendor', 0755, true);
}

// Download PHPMailer
echo "Downloading PHPMailer...\n";
$zip_content = file_get_contents($phpmailer_url);
file_put_contents($zip_file, $zip_content);

// Extract
$zip = new ZipArchive;
if ($zip->open($zip_file) === TRUE) {
    $zip->extractTo('temp/');
    $zip->close();
    
    // Move files to correct location
    if (!file_exists($extract_dir)) {
        mkdir($extract_dir, 0755, true);
    }
    
    // Copy PHPMailer files
    $source = 'temp/PHPMailer-6.8.0/src/';
    $dest = $extract_dir . 'phpmailer/src/';
    
    if (!file_exists($dest)) {
        mkdir($dest, 0755, true);
    }
    
    // Copy all PHP files
    $files = glob($source . '*.php');
    foreach ($files as $file) {
        copy($file, $dest . basename($file));
    }
    
    echo "PHPMailer installed successfully!\n";
    
    // Cleanup
    unlink($zip_file);
    rmdir('temp/PHPMailer-6.8.0/src');
    rmdir('temp/PHPMailer-6.8.0');
    rmdir('temp');
    
} else {
    echo "Failed to extract PHPMailer\n";
}

// Create autoloader
$autoloader = '<?php
// Simple autoloader for PHPMailer
spl_autoload_register(function ($class) {
    $prefix = "PHPMailer\\PHPMailer\\";
    $base_dir = __DIR__ . "/phpmailer/src/";
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace("\\", "/", $relative_class) . ".php";
    
    if (file_exists($file)) {
        require $file;
    }
});
?>';

file_put_contents($extract_dir . 'autoload.php', $autoloader);
echo "Autoloader created!\n";
?>