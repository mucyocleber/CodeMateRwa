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
    $email_username = trim($_POST['email_username']);
    $password = $_POST['password'];
    
    if (empty($email_username) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        $db = new Database();
        
        if (filter_var($email_username, FILTER_VALIDATE_EMAIL)) {
            $db->query('SELECT * FROM users WHERE email = :email');
            $db->bind(':email', $email_username);
        } else {
            $db->query('SELECT * FROM users WHERE username = :username');
            $db->bind(':username', $email_username);
        }
        
        $user = $db->single();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            
            if ($user['role'] == 'admin') {
                header('Location: ../admin/dashboard.php');
            } else {
                header('Location: ../profile.php');
            }
            exit();
        } else {
            $error = 'Invalid credentials or account not active';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - CodeMateRwa</title>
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
        
        .login-container {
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
        
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            font-size: 14px;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: #6b7280;
            font-weight: 500;
        }
        
        .forgot-link {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }
        
        .forgot-link:hover {
            color: #2563eb;
            text-decoration: underline;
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
            .login-container {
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
            
            .form-options {
                flex-direction: column;
                gap: 12px;
                align-items: flex-start;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 16px;
            }
            
            .login-container {
                border-radius: 12px;
            }
            
            .form-section,
            .welcome-section {
                padding: 30px 24px;
            }
            
            .input,
            .submit-btn,
            .custom-google-btn {
                height: 44px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <a href="../index.php" class="back-btn">
            <i class="fas fa-arrow-left"></i>
        </a>
        
        <div class="welcome-section">
            <div class="company-logo">
                <img src="../images/logo/logo.png" alt="CodeMateRwa" onerror="this.style.display='none'; this.parentNode.innerHTML='<div class=\\'logo-fallback\\'>CM</div>';">
                <div class="logo-code-bg">
                    &lt;/&gt; { } [ ] ( ) =&gt; &lt;/&gt;
                </div>
            </div>
            <h2 class="welcome-title">Welcome Back</h2>
            <p class="welcome-subtitle">Continue your coding journey with us</p>
            
            <ul class="features">
                <li>
                    <i class="fas fa-code"></i>
                    Access your projects and collaborations
                </li>
                <li>
                    <i class="fas fa-users"></i>
                    Connect with your developer network
                </li>
                <li>
                    <i class="fas fa-chart-line"></i>
                    Track your coding progress
                </li>
                <li>
                    <i class="fas fa-bell"></i>
                    Stay updated with community news
                </li>
                <li>
                    <i class="fas fa-star"></i>
                    Showcase your achievements
                </li>
            </ul>
        </div>
        
        <div class="form-section">
            <div class="form-header">
                <h1 class="form-title">Sign In</h1>
                <p class="form-subtitle">Access your CodeMateRwa account</p>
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
                     data-text="signin_with"
                     data-shape="rectangular"
                     data-width="100%">
                </div>
                
                <button type="button" class="custom-google-btn" onclick="handleCustomGoogle()" style="display: none;">
                    <div class="google-icon">G</div>
                    <span class="google-text">Sign in with Google</span>
                </button>
            </div>
            
            <div class="divider">
                <span>or sign in with email</span>
            </div>
            
            <form method="POST">
                <div class="form-group">
                    <div class="input-container">
                        <input type="text" name="email_username" class="input" 
                               value="<?php echo isset($_POST['email_username']) ? htmlspecialchars($_POST['email_username']) : ''; ?>" required>
                        <label class="label">Email or Username</label>
                        <i class="fas fa-user input-icon"></i>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="input-container">
                        <input type="password" id="password" name="password" class="input" required>
                        <label class="label">Password</label>
                        <button type="button" class="toggle-btn" onclick="togglePassword('password', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="forgot-password.php" class="forgot-link">Forgot password?</a>
                </div>
                
                <button type="submit" class="submit-btn">Sign In to CodeMateRwa</button>
            </form>
            
            <div class="form-footer">
                New to our community? <a href="register.php">Create account</a>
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
        });
    </script>
</body>
</html>