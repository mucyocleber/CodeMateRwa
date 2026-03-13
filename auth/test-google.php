<?php
// Simple test for Google sign-in debugging
session_start();
require_once '../config/database.php';

echo "<h2>Google Sign-in Debug Test</h2>";

// Test database connection
try {
    $db = new Database();
    echo "<p>✅ Database connection successful</p>";
    
    // Test users table
    $db->query('SELECT COUNT(*) as count FROM users');
    $result = $db->single();
    echo "<p>✅ Users table accessible, contains " . $result['count'] . " users</p>";
    
} catch (Exception $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

// Test cURL
if (function_exists('curl_init')) {
    echo "<p>✅ cURL is available</p>";
    
    // Test Google API access
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/tokeninfo');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_NOBODY, true);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode == 400) { // Expected for no token
        echo "<p>✅ Google API is accessible</p>";
    } else {
        echo "<p>⚠️ Google API response: HTTP $httpCode</p>";
    }
} else {
    echo "<p>❌ cURL is not available</p>";
}

// Test Google config
require_once '../config/google-config.php';
echo "<p>✅ Google Client ID: " . GOOGLE_CLIENT_ID . "</p>";

// Test session
echo "<p>Session ID: " . session_id() . "</p>";
if (isset($_SESSION['user_id'])) {
    echo "<p>Current user: " . $_SESSION['full_name'] . " (ID: " . $_SESSION['user_id'] . ")</p>";
} else {
    echo "<p>No user logged in</p>";
}

echo "<hr>";
echo "<p><a href='register.php'>Back to Register</a> | <a href='login.php'>Back to Login</a></p>";
?>