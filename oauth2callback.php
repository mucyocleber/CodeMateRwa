<?php
session_start();
require_once 'config/database.php';
require_once 'config/google-config.php';

// Handle OAuth callback
if (isset($_GET['code'])) {
    $code = $_GET['code'];
    
    // Exchange code for access token
    $tokenUrl = 'https://oauth2.googleapis.com/token';
    $tokenData = [
        'code' => $code,
        'client_id' => getGoogleClientId(),
        'client_secret' => 'YOUR_CLIENT_SECRET', // You need to add this
        'redirect_uri' => 'http://localhost/codematerwa/oauth2callback.php',
        'grant_type' => 'authorization_code'
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $tokenUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($tokenData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $tokenInfo = json_decode($response, true);
    
    if (isset($tokenInfo['access_token'])) {
        // Get user info
        $userInfoUrl = 'https://www.googleapis.com/oauth2/v2/userinfo?access_token=' . $tokenInfo['access_token'];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $userInfoUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $userResponse = curl_exec($ch);
        curl_close($ch);
        
        $userInfo = json_decode($userResponse, true);
        
        if (isset($userInfo['email'])) {
            // Process user login/registration
            try {
                $db = new Database();
                
                // Check if user exists
                $db->query('SELECT * FROM users WHERE email = :email');
                $db->bind(':email', $userInfo['email']);
                $user = $db->single();
                
                $isNewUser = false;
                if ($user) {
                    // Update existing user
                    $db->query('UPDATE users SET google_id = :google_id, full_name = :name, avatar = :avatar WHERE id = :id');
                    $db->bind(':google_id', $userInfo['id']);
                    $db->bind(':name', $userInfo['name']);
                    $db->bind(':avatar', $userInfo['picture'] ?? null);
                    $db->bind(':id', $user['id']);
                    $db->execute();
                    
                    $user_id = $user['id'];
                } else {
                    // Create new user
                    $isNewUser = true;
                    $username = strtolower(str_replace(' ', '', $userInfo['name'])) . rand(100, 999);
                    
                    $db->query('INSERT INTO users (full_name, email, username, google_id, avatar, status) VALUES (:name, :email, :username, :google_id, :avatar, "active")');
                    $db->bind(':name', $userInfo['name']);
                    $db->bind(':email', $userInfo['email']);
                    $db->bind(':username', $username);
                    $db->bind(':google_id', $userInfo['id']);
                    $db->bind(':avatar', $userInfo['picture'] ?? null);
                    $db->execute();
                    
                    $user_id = $db->lastInsertId();
                }
                
                // Set session
                $_SESSION['user_id'] = $user_id;
                $_SESSION['full_name'] = $userInfo['name'];
                $_SESSION['email'] = $userInfo['email'];
                $_SESSION['avatar'] = $userInfo['picture'] ?? null;
                $_SESSION['role'] = $user['role'] ?? 'member';
                
                // Redirect new users to complete profile
                if ($isNewUser) {
                    $_SESSION['profile_incomplete'] = true;
                    header('Location: complete-profile.php');
                } else {
                    header('Location: index.php?login=success');
                }
                exit;
                
            } catch (Exception $e) {
                header('Location: index.php?error=database');
                exit;
            }
        }
    }
}

header('Location: index.php?error=oauth');
exit;
?>