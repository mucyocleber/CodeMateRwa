<?php
session_start();
require_once '../config/database.php';

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    
    if (empty($username) || empty($password)) {
        $error = 'Neural ID and Access Key required';
    } else {
        $db = new Database();
        
        // Try admin_users table first
        $db->query('SELECT * FROM admin_users WHERE (username = :username OR email = :username) AND status = "active"');
        $db->bind(':username', $username);
        $admin = $db->single();
        
        if ($admin) {
            // Check if account is locked
            if ($admin['status'] === 'locked' && $admin['locked_until'] && strtotime($admin['locked_until']) > time()) {
                $error = 'Access temporarily restricted. Neural protocols engaged.';
                
                // Log failed attempt
                $db->query('INSERT INTO admin_login_logs (admin_id, ip_address, user_agent, login_status, failure_reason) VALUES (:admin_id, :ip, :user_agent, "blocked", "Account locked")');
                $db->bind(':admin_id', $admin['id']);
                $db->bind(':ip', $ip_address);
                $db->bind(':user_agent', $user_agent);
                $db->execute();
            } elseif ($admin['status'] !== 'active') {
                $error = 'Neural access denied. Contact system administrator.';
            } elseif (password_verify($password, $admin['password'])) {
                // Successful login
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_role'] = $admin['role'];
                $_SESSION['admin_full_name'] = $admin['full_name'];
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['admin_login_time'] = time();
                
                session_regenerate_id(true);
                
                // Reset login attempts and update last login
                $db->query('UPDATE admin_users SET login_attempts = 0, locked_until = NULL, last_login = NOW(), last_login_ip = :ip WHERE id = :id');
                $db->bind(':ip', $ip_address);
                $db->bind(':id', $admin['id']);
                $db->execute();
                
                // Log successful login
                $db->query('INSERT INTO admin_login_logs (admin_id, ip_address, user_agent, login_status) VALUES (:admin_id, :ip, :user_agent, "success")');
                $db->bind(':admin_id', $admin['id']);
                $db->bind(':ip', $ip_address);
                $db->bind(':user_agent', $user_agent);
                $db->execute();
                
                $success = 'Neural connection established';
                header('Location: dashboard.php');
                exit;
            } else {
                // Increment login attempts
                $attempts = $admin['login_attempts'] + 1;
                $locked_until = null;
                
                if ($attempts >= 5) {
                    $locked_until = date('Y-m-d H:i:s', strtotime('+30 minutes'));
                    $error = 'Too many failed attempts. Access locked for 30 minutes.';
                } else {
                    $error = 'Invalid neural credentials. ' . (5 - $attempts) . ' attempts remaining.';
                }
                
                $db->query('UPDATE admin_users SET login_attempts = :attempts, locked_until = :locked_until WHERE id = :id');
                $db->bind(':attempts', $attempts);
                $db->bind(':locked_until', $locked_until);
                $db->bind(':id', $admin['id']);
                $db->execute();
                
                // Log failed attempt
                $db->query('INSERT INTO admin_login_logs (admin_id, ip_address, user_agent, login_status, failure_reason) VALUES (:admin_id, :ip, :user_agent, "failed", "Invalid password")');
                $db->bind(':admin_id', $admin['id']);
                $db->bind(':ip', $ip_address);
                $db->bind(':user_agent', $user_agent);
                $db->execute();
            }
        } else {
            $error = 'Neural ID not recognized in security matrix.';
            
            // Log failed attempt with unknown user
            $db->query('INSERT INTO admin_login_logs (ip_address, user_agent, login_status, failure_reason) VALUES (:ip, :user_agent, "failed", "Unknown username")');
            $db->bind(':ip', $ip_address);
            $db->bind(':user_agent', $user_agent);
            $db->execute();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeMateRwa - Neural Access Portal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #f1f5f9 100%);
            min-height: 100vh;
            position: relative;
        }
        
        .transition-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, #3b82f6 0%, #1d4ed8 50%, #0a0a0a 100%);
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        
        .transition-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        .transition-text {
            color: white;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease-out 0.3s forwards;
        }
        
        .transition-loader {
            width: 60px;
            height: 60px;
            border: 3px solid rgba(255, 255, 255, 0.2);
            border-top: 3px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Professional Background */
        .professional-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 20%, rgba(59, 130, 246, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(59, 130, 246, 0.02) 0%, transparent 50%);
            z-index: 1;
        }
        
        .professional-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(90deg, rgba(59, 130, 246, 0.02) 1px, transparent 1px),
                linear-gradient(rgba(59, 130, 246, 0.02) 1px, transparent 1px);
            background-size: 60px 60px;
            opacity: 0.5;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(1deg); }
        }
        
        /* Professional Container */
        .professional-container {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 2rem;
        }
        
        .login-panel {
            width: 100%;
            max-width: 420px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            position: relative;
            overflow: hidden;
            box-shadow: 
                0 20px 25px -5px rgba(0, 0, 0, 0.1),
                0 10px 10px -5px rgba(0, 0, 0, 0.04),
                0 0 0 1px rgba(59, 130, 246, 0.05);
        }
        
        .login-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #1d4ed8, #0ea5e9);
            border-radius: 16px 16px 0 0;
        }
        
        /* Professional Header */
        .professional-header {
            padding: 3rem 2.5rem 2rem;
            text-align: center;
            position: relative;
            background: linear-gradient(135deg, #fafbfc 0%, #f8fafc 100%);
            border-bottom: 1px solid #f1f5f9;
        }
        
        .professional-logo {
            width: 72px;
            height: 72px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            box-shadow: 
                0 10px 25px rgba(59, 130, 246, 0.15),
                0 0 0 1px rgba(59, 130, 246, 0.1);
        }
        
        .logo-img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            border-radius: 16px;
            z-index: 1;
        }
        
        .logo-text {
            color: white;
            font-size: 24px;
            font-weight: 800;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
            display: none;
        }
        
        .company-name {
            color: #1e293b;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }
        
        .login-title {
            color: #334155;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }
        
        .login-subtitle {
            color: #64748b;
            font-size: 15px;
            font-weight: 400;
            margin-bottom: 1rem;
        }
        
        /* Professional Form */
        .professional-form {
            padding: 2rem 2.5rem 2.5rem;
        }
        
        .input-group {
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .input-label {
            display: block;
            color: #374151;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .input-field {
            width: 100%;
            background: #ffffff;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px;
            color: #1e293b;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .input-field::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }
        
        .input-field:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .professional-btn {
            width: 100%;
            background: #3b82f6;
            border: none;
            border-radius: 12px;
            padding: 16px 24px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
            margin-top: 1.5rem;
            min-height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
        }
        
        .neural-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }
        
        .neural-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 16px;
            padding: 2px;
            background: linear-gradient(45deg, #3b82f6, #8b5cf6, #3b82f6);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .professional-btn:hover {
            background: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.25);
        }
        
        .neural-btn:hover::before {
            left: 100%;
        }
        
        .neural-btn:hover::after {
            opacity: 1;
            animation: borderGlow 2s linear infinite;
        }
        
        .neural-btn:active {
            transform: translateY(-2px) scale(0.98);
        }
        
        .neural-btn.loading {
            pointer-events: none;
            background: linear-gradient(135deg, #64748b 0%, #475569 100%);
        }
        
        .neural-btn.loading .btn-text {
            opacity: 0;
        }
        
        .neural-btn.success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            transform: scale(1.05);
        }
        
        .btn-text {
            transition: opacity 0.3s;
        }
        
        .btn-loader {
            position: absolute;
            width: 24px;
            height: 24px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .neural-btn.loading .btn-loader {
            opacity: 1;
        }
        
        .btn-success-icon {
            position: absolute;
            font-size: 24px;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .neural-btn.success .btn-success-icon {
            opacity: 1;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes borderGlow {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        /* Error Alert */
        .professional-alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 1.5rem;
            color: #dc2626;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
        }
        
        /* Security Features */
        .security-features {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin: 2rem 0 1rem;
            padding: 1rem 0;
            border-top: 1px solid #f1f5f9;
        }
        
        .security-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
        }
        
        .security-icon {
            width: 16px;
            height: 16px;
            color: #3b82f6;
        }
        
        /* Footer */
        .professional-footer {
            text-align: center;
            padding: 1rem 0;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 400;
        }
        
        /* Mobile Responsive Design */
        @media (max-width: 768px) {
            body {
                overflow: hidden;
                height: 100vh;
                width: 100vw;
            }
            
            .professional-container {
                padding: 1rem;
            }
            
            .login-panel {
                max-width: 100%;
                margin: 0;
            }
            
            .professional-header {
                padding: 2rem 1.5rem 1.5rem;
            }
            
            .neural-logo {
                width: 60px;
                height: 60px;
                margin-bottom: 1rem;
            }
            
            .logo-img {
                width: 45px;
                height: 45px;
            }
            
            .logo-text {
                font-size: 18px;
            }
            
            .company-name {
                font-size: 18px;
                margin-bottom: 0.75rem;
            }
            
            .access-title {
                font-size: 22px;
                margin-bottom: 0.25rem;
            }
            
            .access-subtitle {
                font-size: 12px;
            }
            
            .professional-form {
                padding: 1.5rem;
            }
            
            .input-group {
                margin-bottom: 1.25rem;
            }
            
            .input-field {
                padding: 16px 20px;
                font-size: 16px;
                border-radius: 14px;
            }
            
            .neural-btn {
                padding: 16px 20px;
                font-size: 14px;
                min-height: 52px;
                border-radius: 14px;
            }
            
            .security-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 0.75rem;
                margin: 1.5rem 0 1rem;
            }
            
            .security-node {
                padding: 0.75rem 0.5rem;
            }
            
            .node-icon {
                font-size: 16px;
                margin-bottom: 0.25rem;
            }
            
            .node-text {
                font-size: 9px;
            }
            
            .neural-footer {
                font-size: 10px;
                padding-top: 1rem;
            }
            
            .transition-text {
                font-size: 20px;
                margin-bottom: 1.5rem;
                padding: 0 1rem;
            }
        }
        
        @media (max-width: 480px) {
            .holo-container {
                padding: 0;
            }
            
            .access-panel {
                border-radius: 0;
                width: 100vw;
                height: 100vh;
            }
            
            .neural-header {
                padding: 1.25rem 1rem 0.75rem;
            }
            
            .neural-logo {
                width: 50px;
                height: 50px;
                margin-bottom: 0.75rem;
            }
            
            .logo-img {
                width: 35px;
                height: 35px;
            }
            
            .logo-text {
                font-size: 16px;
            }
            
            .company-name {
                font-size: 16px;
                margin-bottom: 0.5rem;
            }
            
            .access-title {
                font-size: 18px;
                margin-bottom: 0.25rem;
            }
            
            .access-subtitle {
                font-size: 11px;
            }
            
            .neural-form {
                padding: 0 1rem 1.25rem;
            }
            
            .input-group {
                margin-bottom: 1rem;
            }
            
            .input-field {
                padding: 14px 18px;
                font-size: 16px;
                border-radius: 12px;
            }
            
            .neural-btn {
                padding: 14px 18px;
                font-size: 13px;
                min-height: 48px;
                border-radius: 12px;
                margin-top: 0.75rem;
            }
            
            .security-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 0.5rem;
                margin: 1rem 0 0.75rem;
            }
            
            .security-node {
                padding: 0.5rem 0.25rem;
                border-radius: 10px;
            }
            
            .node-icon {
                font-size: 14px;
                margin-bottom: 0.25rem;
            }
            
            .node-text {
                font-size: 8px;
            }
            
            .neural-footer {
                font-size: 9px;
                padding-top: 0.75rem;
            }
            
            .transition-text {
                font-size: 18px;
                margin-bottom: 1rem;
            }
            
            .transition-loader {
                width: 50px;
                height: 50px;
            }
        }
        
        @media (max-width: 360px) {
            .holo-container {
                padding: 0;
            }
            
            .neural-header {
                padding: 1rem 0.75rem 0.5rem;
            }
            
            .neural-form {
                padding: 0 0.75rem 1rem;
            }
            
            .company-name {
                font-size: 14px;
            }
            
            .access-title {
                font-size: 16px;
            }
            
            .input-field {
                padding: 12px 16px;
            }
            
            .neural-btn {
                padding: 12px 16px;
                min-height: 44px;
            }
        }
        
        @media (max-height: 700px) and (max-width: 768px) {
            .holo-container {
                padding-top: 0.5rem;
                padding-bottom: 0.5rem;
            }
            
            .neural-header {
                padding: 1rem 1.5rem 0.75rem;
            }
            
            .security-grid {
                margin: 1rem 0 0.5rem;
            }
            
            .neural-footer {
                padding-top: 0.5rem;
            }
        }
        
        @media (max-height: 600px) and (max-width: 480px) {
            .neural-logo {
                width: 40px;
                height: 40px;
            }
            
            .logo-img {
                width: 28px;
                height: 28px;
            }
            
            .company-name {
                font-size: 14px;
            }
            
            .access-title {
                font-size: 16px;
            }
            
            .security-grid {
                margin: 0.75rem 0 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="professional-bg"></div>
    
    <div class="professional-container">
        <div class="login-panel">
            <div class="professional-header">
                <div class="professional-logo">
                    <img src="logo/logo.png" alt="CodeMateRwa" class="logo-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <div class="logo-text">CM</div>
                </div>
                <div class="company-name">CodeMateRwa</div>
                <h1 class="login-title">Admin Portal</h1>
                <p class="login-subtitle">Sign in to your administrator account</p>
            </div>
            
            <div class="professional-form">
                <?php if ($error): ?>
                    <div class="professional-alert">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" id="loginForm">
                    <div class="input-group">
                        <label for="username" class="input-label">Username or Email</label>
                        <input type="text" class="input-field" name="username" id="username" required autocomplete="username" autofocus>
                    </div>
                    
                    <div class="input-group">
                        <label for="password" class="input-label">Password</label>
                        <input type="password" class="input-field" name="password" id="password" required autocomplete="current-password">
                    </div>
                    
                    <button type="submit" class="professional-btn" id="loginBtn">
                        <span class="btn-text">Sign In</span>
                        <div class="btn-loader"></div>
                        <div class="btn-success-icon">✓</div>
                    </button>
                </form>
                
                <div class="security-features">
                    <div class="security-item">
                        <svg class="security-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        Secure Access
                    </div>
                    <div class="security-item">
                        <svg class="security-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        Encrypted
                    </div>
                </div>
                
                <div class="professional-footer">
                    © 2024 CodeMateRwa. All rights reserved.
                </div>
            </div>
        </div>
    </div>

    <div class="transition-overlay" id="transitionOverlay">
        <div class="transition-text">Authentication Successful<br>Redirecting to Dashboard...</div>
        <div class="transition-loader"></div>
    </div>

    <script>
        const loginBtn = document.getElementById('loginBtn');
        const loginForm = document.getElementById('loginForm');
        const transitionOverlay = document.getElementById('transitionOverlay');
        
        // Enhanced form submission with animations
        loginForm.addEventListener('submit', function(e) {
            const username = this.username.value.trim();
            const password = this.password.value;
            
            if (!username || !password) {
                e.preventDefault();
                showError('Neural ID and Access Key required for authentication');
                return;
            }
            
            // Start loading animation
            loginBtn.classList.add('loading');
            loginBtn.disabled = true;
            
            // Simulate processing time for better UX
            setTimeout(() => {
                // Let form submit naturally after animation
            }, 500);
        });
        
        // Check if login was successful (for redirect case)
        <?php if (isset($_SESSION['admin_id'])): ?>
        showSuccess();
        <?php endif; ?>
        
        function showSuccess() {
            loginBtn.classList.remove('loading');
            loginBtn.classList.add('success');
            
            setTimeout(() => {
                transitionOverlay.classList.add('active');
                
                setTimeout(() => {
                    window.location.href = 'dashboard.php';
                }, 1500);
            }, 800);
        }
        
        function showError(message) {
            loginBtn.classList.remove('loading');
            loginBtn.disabled = false;
            
            // Shake animation
            loginBtn.style.animation = 'shake 0.5s ease-in-out';
            setTimeout(() => {
                loginBtn.style.animation = '';
            }, 500);
        }
        
        // Input field effects
        document.querySelectorAll('.input-field').forEach(field => {
            field.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            field.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
        
        // Security node hover effects
        document.querySelectorAll('.security-node').forEach(node => {
            node.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 0 20px rgba(59, 130, 246, 0.2)';
            });
            
            node.addEventListener('mouseleave', function() {
                this.style.boxShadow = 'none';
            });
        });
        
        // Add shake animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>