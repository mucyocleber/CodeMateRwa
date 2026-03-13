<?php
session_start();
require_once '../config/database.php';

if (!isset($_GET['code'])) {
    header('Location: login.php?error=google_auth_failed');
    exit;
}

$code = $_GET['code'];
$client_id = '796675389563-e84sgdnaqnkvgp2sohavrfmgs64132c1.apps.googleusercontent.com';
$client_secret = 'GOCSPX-your-client-secret'; // You need to add your client secret
$redirect_uri = $_SERVER['HTTP_HOST'] . '/codematerwa/auth/google-callback.php';

// Exchange code for access token
$token_url = 'https://oauth2.googleapis.com/token';
$token_data = [
    'code' => $code,
    'client_id' => $client_id,
    'client_secret' => $client_secret,
    'redirect_uri' => 'http://' . $redirect_uri,
    'grant_type' => 'authorization_code'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $token_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($token_data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);

$token_response = curl_exec($ch);
curl_close($ch);

$token_data = json_decode($token_response, true);

if (!isset($token_data['access_token'])) {
    header('Location: login.php?error=token_exchange_failed');
    exit;
}

// Get user info from Google
$user_info_url = 'https://www.googleapis.com/oauth2/v2/userinfo?access_token=' . $token_data['access_token'];
$user_response = file_get_contents($user_info_url);
$user_data = json_decode($user_response, true);

if (!$user_data || !isset($user_data['email'])) {
    header('Location: login.php?error=user_info_failed');
    exit;
}

try {
    $db = new Database();
    
    // Check if user exists
    $db->query('SELECT * FROM users WHERE email = :email');
    $db->bind(':email', $user_data['email']);
    $existing_user = $db->single();
    
    if ($existing_user) {
        // Login existing user
        $_SESSION['user_id'] = $existing_user['id'];
        $_SESSION['username'] = $existing_user['username'];
        $_SESSION['full_name'] = $existing_user['full_name'];
        $_SESSION['role'] = $existing_user['role'];
        
        header('Location: ../profile.php');
    } else {
        // Create new user
        $username = strtolower(str_replace(' ', '', $user_data['name'])) . rand(100, 999);
        
        $db->query('INSERT INTO users (full_name, email, username, avatar, status) VALUES (:full_name, :email, :username, :avatar, "active")');
        $db->bind(':full_name', $user_data['name']);
        $db->bind(':email', $user_data['email']);
        $db->bind(':username', $username);
        $db->bind(':avatar', $user_data['picture'] ?? '');
        
        if ($db->execute()) {
            $user_id = $db->lastInsertId();
            
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            $_SESSION['full_name'] = $user_data['name'];
            $_SESSION['role'] = 'user';
            
            header('Location: ../complete-profile.php');
        } else {
            header('Location: login.php?error=registration_failed');
        }
    }
} catch (Exception $e) {
    header('Location: login.php?error=database_error');
}
exit;
?>