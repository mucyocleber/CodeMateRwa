<?php
session_start();
require_once '../config/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ../dashboard.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($full_name) || empty($email) || empty($username) || empty($password)) {
        $error = 'Please fill in all fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        $db = new Database();
        
        $db->query('SELECT id FROM users WHERE email = :email');
        $db->bind(':email', $email);
        if ($db->single()) {
            $error = 'Email already registered';
        } else {
            $db->query('SELECT id FROM users WHERE username = :username');
            $db->bind(':username', $username);
            if ($db->single()) {
                $error = 'Username already taken';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                $db->query('INSERT INTO users (full_name, email, username, password) VALUES (:full_name, :email, :username, :password)');
                $db->bind(':full_name', $full_name);
                $db->bind(':email', $email);
                $db->bind(':username', $username);
                $db->bind(':password', $hashed_password);
                
                if ($db->execute()) {
                    $user_id = $db->lastInsertId();
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['username'] = $username;
                    $_SESSION['full_name'] = $full_name;
                    $_SESSION['role'] = 'user';
                    
                    header('Location: ../complete-profile.php');
                    exit();
                } else {
                    $error = 'Registration failed. Please try again.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join CodeMateRwa - Rwanda's Premier Developer Community</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .register-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.12);
            width: 100%;
            max-width: 1000px;
            min-height: 600px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            position: relative;
        }
        
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 40px;
            height: 40px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            text-decoration: none;
            transition: all 0.2s;
            z-index: 10;
        }
        
        .back-btn:hover {
            background: #f1f5f9;
            color: #3b82f6;
        }
        
        .welcome-section {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
        }
        
        .welcome-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="20" cy="80" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .company-logo {
            width: 120px;
            height: 120px;
            margin-bottom: 32px;
            position: relative;
            z-index: 2;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 24px;
            padding: 4px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        
        .company-logo::before {
            content: '';
            position: absolute;
            top: -4px;
            left: -4px;
            right: -4px;
            bottom: -4px;
            background: linear-gradient(45deg, #3b82f6, #1d4ed8, #0ea5e9, #3b82f6);
            border-radius: 28px;
            z-index: -1;
            animation: techPulse 2s ease-in-out infinite;
        }
        
        .company-logo::after {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, rgba(59,130,246,0.1), rgba(255,255,255,0.8));
            border-radius: 26px;
            z-index: -1;
        }
        
        .logo-code-bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: 0.1;
            font-family: 'Courier New', monospace;
            font-size: 8px;
            color: #3b82f6;
            overflow: hidden;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1;
        }
        
        @keyframes techPulse {
            0%, 100% { 
                transform: scale(1);
                box-shadow: 0 0 20px rgba(59,130,246,0.3);
            }
            50% { 
                transform: scale(1.05);
                box-shadow: 0 0 30px rgba(59,130,246,0.6);
            }
        }
        
        .company-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 20px;
        }
        
        .logo-fallback {
            width: 112px;
            height: 112px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
            font-weight: 700;
        }
        
        .welcome-title {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 16px;
            line-height: 1.2;
            position: relative;
            z-index: 2;
        }
        
        .welcome-subtitle {
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 32px;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }
        
        .features {
            list-style: none;
            text-align: left;
            position: relative;
            z-index: 2;
        }
        
        .features li {
            display: flex;
            align-items: center;
            margin-bottom: 16px;
            font-size: 16px;
            font-weight: 500;
        }
        
        .features li i {
            width: 24px;
            height: 24px;
            background: rgba(255,255,255,0.2);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 12px;
        }
        
        .form-section {
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .form-header {
            margin-bottom: 32px;
        }
        
        .form-title {
            font-size: 32px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 8px;
            line-height: 1.2;
        }
        
        .form-subtitle {
            color: #64748b;
            font-size: 16px;
            font-weight: 500;
        }
        
        .alert {
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        
        .google-section {
            margin-bottom: 28px;
        }
        
        .custom-google-btn {
            width: 100%;
            height: 56px;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 2px solid transparent;
            border-radius: 16px;
            position: relative;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            font-size: 16px;
            font-weight: 600;
            color: #374151;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        
        .custom-google-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);
            transition: left 0.6s ease;
        }
        
        .custom-google-btn:hover::before {
            left: 100%;
        }
        
        .custom-google-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            border-color: #e5e7eb;
        }
        
        .google-icon {
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            font-weight: 700;
            position: relative;
            z-index: 2;
        }
        
        .google-icon::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #3b82f6, #0ea5e9);
            border-radius: 8px;
            z-index: -1;
            animation: techGlow 2s ease-in-out infinite;
        }
        
        @keyframes techGlow {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }
        
        .google-text {
            position: relative;
            z-index: 2;
        }
        
        .divider {
            text-align: center;
            margin: 24px 0;
            position: relative;
            color: #9ca3af;
            font-size: 14px;
            font-weight: 500;
        }
        
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e5e7eb;
        }
        
        .divider span {
            background: white;
            padding: 0 16px;
        }
        
        .form-group {
            margin-bottom: 24px;
            position: relative;
        }
        
        .input-container {
            position: relative;
            background: linear-gradient(145deg, #f8fafc, #ffffff);
            border-radius: 16px;
            padding: 2px;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.06);
        }
        
        .input-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, #3b82f6, #8b5cf6, #06b6d4);
            border-radius: 16px;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }
        
        .input-container.focused::before {
            opacity: 1;
        }
        
        .input-container.focused {
            padding: 2px;
            background: white;
        }
        
        .label {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            font-weight: 500;
            color: #9ca3af;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
            background: white;
            padding: 0 8px;
            z-index: 2;
        }
        
        .label.active {
            top: 0;
            font-size: 12px;
            font-weight: 600;
            color: #3b82f6;
            transform: translateY(-50%);
        }
        
        .input {
            width: 100%;
            height: 56px;
            padding: 20px 20px 8px 20px;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            background: transparent;
            color: #1a1a1a;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }
        
        .input:focus {
            outline: none;
        }
        
        .input-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            transition: all 0.3s ease;
            z-index: 3;
        }
        
        .input-container.focused .input-icon {
            color: #3b82f6;
        }
        
        .password-wrapper {
            position: relative;
        }
        
        .password-strength {
            position: absolute;
            bottom: -6px;
            left: 20px;
            right: 20px;
            height: 3px;
            background: #f1f5f9;
            border-radius: 2px;
            overflow: hidden;
        }
        
        .password-strength-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #ef4444, #f59e0b, #10b981);
            border-radius: 2px;
            transition: all 0.3s ease;
        }
        
        .toggle-btn {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            font-size: 18px;
            transition: all 0.3s ease;
            z-index: 3;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .toggle-btn:hover {
            color: #3b82f6;
            transform: translateY(-50%) scale(1.1);
        }
        
        .hint {
            font-size: 13px;
            color: #6b7280;
            margin-top: 6px;
        }
        
        .submit-btn {
            width: 100%;
            height: 56px;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            margin: 32px 0 24px 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(59,130,246,0.3);
        }
        
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s ease;
        }
        
        .submit-btn:hover::before {
            left: 100%;
        }
        
        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(59,130,246,0.4);
        }
        
        .submit-btn:active {
            transform: translateY(-1px);
        }
        
        .form-footer {
            text-align: center;
            font-size: 15px;
            color: #6b7280;
        }
        
        .form-footer a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 600;
        }
        
        .form-footer a:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .register-container {
                grid-template-columns: 1fr;
                max-width: 500px;
            }
            
            .welcome-section {
                order: -1;
                padding: 40px 30px;
                min-height: 300px;
            }
            
            .form-section {
                padding: 40px 30px;
            }
            
            .welcome-title {
                font-size: 28px;
            }
            
            .form-title {
                font-size: 24px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 16px;
            }
            
            .register-container {
                border-radius: 12px;
            }
            
            .form-section,
            .welcome-section {
                padding: 30px 24px;
            }
            
            .input,
            .submit-btn,
            .google-btn {
                height: 44px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <a href="../index.php" class="back-btn">
            <i class="fas fa-arrow-left"></i>
        </a>
        
        <div class="welcome-section">
            <div class="company-logo">
                <img src="../images/logo/logo.png" alt="CodeMateRwa" onerror="this.style.display='none'; this.parentNode.innerHTML='<div class=\'logo-fallback\'>CM</div>';">
                <div class="logo-code-bg">
                    &lt;/&gt; { } [ ] ( ) =&gt; &lt;/&gt;
                </div>
            </div>
            <h2 class="welcome-title">Join CodeMateRwa</h2>
            <p class="welcome-subtitle">Rwanda's Leading Developer Community</p>
            
            <ul class="features">
                <li>
                    <i class="fas fa-users"></i>
                    Connect with 10,000+ Rwandan developers
                </li>
                <li>
                    <i class="fas fa-code"></i>
                    Collaborate on innovative tech projects
                </li>
                <li>
                    <i class="fas fa-graduation-cap"></i>
                    Access exclusive learning resources
                </li>
                <li>
                    <i class="fas fa-briefcase"></i>
                    Discover high-paying tech opportunities
                </li>
                <li>
                    <i class="fas fa-rocket"></i>
                    Shape Rwanda's digital transformation
                </li>
            </ul>
        </div>
        
        <div class="form-section">
            <div class="form-header">
                <h1 class="form-title">Create Your Account</h1>
                <p class="form-subtitle">Start your journey with Rwanda's premier tech community</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="google-section">
                <div id="g_id_onload"
                     data-client_id="796675389563-e84sgdnaqnkvgp2sohavrfmgs64132c1.apps.googleusercontent.com"
                     data-callback="handleGoogleSignIn"
                     data-auto_prompt="false">
                </div>
                
                <div class="g_id_signin"
                     data-type="standard"
                     data-size="large"
                     data-theme="outline"
                     data-text="signup_with"
                     data-shape="rectangular"
                     data-width="100%">
                </div>
                
                <button type="button" class="custom-google-btn" onclick="handleCustomGoogle()" style="display: none;">
                    <div class="google-icon">G</div>
                    <span class="google-text">Sign up with Google</span>
                </button>
            </div>
            
            <div class="divider">
                <span>or register with email</span>
            </div>
            
            <form method="POST">
                <div class="form-group">
                    <div class="input-container">
                        <input type="text" name="full_name" class="input" 
                               value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" required>
                        <label class="label">Full Name</label>
                        <i class="fas fa-user input-icon"></i>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="input-container">
                        <input type="email" name="email" class="input" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                        <label class="label">Email Address</label>
                        <i class="fas fa-envelope input-icon"></i>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="input-container">
                        <input type="text" name="username" class="input" 
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                               pattern="[a-zA-Z0-9_]+" required>
                        <label class="label">Username</label>
                        <i class="fas fa-at input-icon"></i>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="input-container password-wrapper">
                        <input type="password" id="password" name="password" class="input" minlength="8" required>
                        <label class="label">Password</label>
                        <button type="button" class="toggle-btn" onclick="togglePassword('password', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                        <div class="password-strength">
                            <div class="password-strength-bar" id="strength-bar"></div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="input-container">
                        <input type="password" id="confirm_password" name="confirm_password" class="input" required>
                        <label class="label">Confirm Password</label>
                        <button type="button" class="toggle-btn" onclick="togglePassword('confirm_password', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn">Join CodeMateRwa</button>
            </form>
            
            <div class="form-footer">
                Already part of our community? <a href="login.php">Sign in here</a>
            </div>
        </div>
    </div>
    
    <script>
        function togglePassword(id, btn) {
            const input = document.getElementById(id);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }
        
        function handleCustomGoogle() {
            const clientId = '796675389563-e84sgdnaqnkvgp2sohavrfmgs64132c1.apps.googleusercontent.com';
            const redirectUri = encodeURIComponent(window.location.origin + '/codematerwa/auth/google-callback.php');
            const scope = encodeURIComponent('email profile');
            
            const url = 'https://accounts.google.com/o/oauth2/v2/auth?client_id=' + clientId + '&redirect_uri=' + redirectUri + '&scope=' + scope + '&response_type=code&access_type=offline';
            window.location.href = url;
        }
        
        function handleGoogleSignIn(response) {
            console.log('Google sign-in initiated');
            
            if (!response.credential) {
                console.error('No credential received from Google');
                alert('Google sign-in failed: No credential received');
                return;
            }
            
            fetch('google-signin.php', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ credential: response.credential })
            })
            .then(function(res) {
                if (!res.ok) {
                    throw new Error('Network response was not ok: ' + res.status);
                }
                return res.json();
            })
            .then(function(data) {
                console.log('Google sign-in response:', data);
                if (data.success) {
                    if (data.redirect) {
                        console.log('Redirecting to:', data.redirect);
                        window.location.href = data.redirect;
                    } else {
                        console.log('Redirecting to profile');
                        window.location.href = '../profile.php';
                    }
                } else {
                    console.error('Google sign-in failed:', data.error);
                    alert('Google sign-in failed: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(function(error) {
                console.error('Google sign-in error:', error);
                alert('Google sign-in failed. Please check your internet connection and try again.');
            });
        }
        
        // Show custom button as fallback
        window.addEventListener('load', function() {
            setTimeout(function() {
                const googleButton = document.querySelector('.g_id_signin iframe');
                const customBtn = document.querySelector('.custom-google-btn');
                
                if (!googleButton && customBtn) {
                    customBtn.style.display = 'flex';
                }
            }, 2000);
        });
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.input');
            const containers = document.querySelectorAll('.input-container');
            
            inputs.forEach(function(input, index) {
                const container = containers[index];
                const label = container.querySelector('.label');
                
                // Handle focus and blur
                input.addEventListener('focus', function() {
                    container.classList.add('focused');
                    label.classList.add('active');
                });
                
                input.addEventListener('blur', function() {
                    container.classList.remove('focused');
                    if (!input.value) {
                        label.classList.remove('active');
                    }
                });
                
                // Check if input has value on load
                if (input.value) {
                    label.classList.add('active');
                }
            });
            
            // Password strength indicator
            const passwordInput = document.getElementById('password');
            const strengthBar = document.getElementById('strength-bar');
            
            if (passwordInput && strengthBar) {
                passwordInput.addEventListener('input', function() {
                    const password = this.value;
                    let strength = 0;
                    
                    if (password.length >= 8) strength += 25;
                    if (/[a-z]/.test(password)) strength += 25;
                    if (/[A-Z]/.test(password)) strength += 25;
                    if (/[0-9]/.test(password) || /[^A-Za-z0-9]/.test(password)) strength += 25;
                    
                    strengthBar.style.width = strength + '%';
                });
            }
        });
    </script>
</body>
</html>