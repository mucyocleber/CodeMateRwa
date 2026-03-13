<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database connection for user data fetching
if (isset($_SESSION['user_id']) && !isset($pdo)) {
    try {
        require_once __DIR__ . '/../config/database.php';
    } catch (Exception $e) {
        error_log("Database connection error: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - CodeMateRwa' : 'CodeMateRwa - Empowering Rwanda\'s Tech Innovators'; ?></title>
    
    <!-- Preload critical resources -->
    <link rel="preload" href="assets/css/header-styles.css" as="style">
    <link rel="preload" href="images/logo/logo.png" as="image">
    
    <!-- Critical CSS - Load first -->
    <link href="assets/css/header-styles.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Other stylesheets -->
    <link href="assets/css/sections-style.css" rel="stylesheet">
    <link href="assets/css/home.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="assets/css/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    
    <!-- Preloaders -->
    <style>
        /* Simple Working Preloader */
        .page-preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            transition: opacity 0.5s ease;
        }
        
        body.dark .page-preloader {
            background: #0f172a;
        }
        
        .page-preloader.hide {
            opacity: 0;
            pointer-events: none;
        }
        
        .preloader-content {
            text-align: center;
        }
        
        .logo-container {
            width: 60px;
            height: 60px;
            margin: 0 auto 20px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid #3b82f6;
            animation: logoSpin 2s linear infinite;
        }
        
        .logo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        @keyframes logoSpin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .preloader-content h2 {
            font-size: 24px;
            color: #1e293b;
            margin: 0 0 10px 0;
            font-weight: 700;
        }
        
        body.dark .preloader-content h2 {
            color: #f1f5f9;
        }
        
        .preloader-content p {
            font-size: 14px;
            color: #64748b;
            margin: 0 0 20px 0;
        }
        
        body.dark .preloader-content p {
            color: #94a3b8;
        }
        
        .loading-dots {
            display: flex;
            justify-content: center;
            gap: 5px;
        }
        
        .loading-dots span {
            width: 8px;
            height: 8px;
            background: #3b82f6;
            border-radius: 50%;
            animation: dotBounce 1.4s ease-in-out infinite both;
        }
        
        .loading-dots span:nth-child(1) { animation-delay: -0.32s; }
        .loading-dots span:nth-child(2) { animation-delay: -0.16s; }
        .loading-dots span:nth-child(3) { animation-delay: 0s; }
        
        @keyframes dotBounce {
            0%, 80%, 100% {
                transform: scale(0);
            }
            40% {
                transform: scale(1);
            }
        }
    </style>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important; 
            padding-top: 72px !important;
            color: #1a1a1a !important;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }
        
        body:not(.dark) {
            background: #ffffff !important;
        }
        
        body.dark {
            background: #0f172a !important;
            color: #f1f5f9 !important;
        }
        
        /* Clean Professional Header */
        .futuristic-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .header-wrapper {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 24px;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        

        

        
        /* Single Floating Action Button */
        .floating-action-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 56px;
            height: 56px;
            background: var(--primary-color, #3b82f6);
            border: none;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .floating-action-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 12px 35px rgba(59, 130, 246, 0.6);
        }
        
        .floating-action-btn i {
            font-size: 20px;
            transition: transform 0.3s ease;
        }
        
        .floating-action-btn.active i {
            transform: rotate(90deg);
        }
        
        /* Expandable Navigation Menu */
        .expandable-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            border-radius: 20px 20px 0 0;
            padding: 24px 20px 32px;
            transform: translateY(100%);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 999;
            box-shadow: 0 -8px 32px rgba(0, 0, 0, 0.15);
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .expandable-nav.active {
            transform: translateY(0);
        }
        
        .menu-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .menu-title {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
        }
        
        .menu-close {
            width: 36px;
            height: 36px;
            border: none;
            background: #f1f5f9;
            border-radius: 50%;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        
        .menu-close:hover {
            background: #e2e8f0;
            color: #475569;
            transform: rotate(90deg);
        }
        
        .menu-section {
            margin-bottom: 24px;
        }
        
        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }
        
        .menu-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 16px 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .menu-card:hover {
            background: #f1f5f9;
            border-color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
        }
        
        .card-icon {
            width: 40px;
            height: 40px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3b82f6;
            font-size: 18px;
        }
        
        body:not(.dark) .card-icon {
            color: #3b82f6 !important;
            background: white !important;
        }
        
        .card-title {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
        }
        
        .user-section {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 16px;
        }
        
        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 2px solid white;
        }
        
        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .user-avatar i {
            color: #64748b;
            font-size: 20px;
        }
        
        .user-info {
            flex: 1;
        }
        
        .user-name {
            font-size: 16px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 2px;
        }
        
        .user-email {
            font-size: 13px;
            color: #64748b;
        }
        
        .auth-section {
            text-align: center;
            padding: 20px;
            background: var(--primary-color, #3b82f6);
            border-radius: 16px;
            margin-bottom: 16px;
        }
        
        .auth-title {
            color: white;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .auth-subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 13px;
            margin-bottom: 16px;
        }
        
        .auth-buttons {
            display: flex;
            gap: 8px;
        }
        
        .auth-btn {
            flex: 1;
            padding: 12px 16px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .auth-login {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .auth-login:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .auth-signup {
            background: white;
            color: #667eea;
        }
        
        .auth-signup:hover {
            background: #f8fafc;
            transform: translateY(-1px);
        }
        
        .menu-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #475569;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .menu-item:hover {
            background: #f1f5f9;
            color: #3b82f6;
        }
        
        .menu-item i {
            width: 16px;
            font-size: 14px;
            color: #94a3b8;
        }
        
        .menu-item:hover i {
            color: #3b82f6;
        }
        
        /* Dark Theme */
        body.dark .floating-action-btn {
            background: linear-gradient(135deg, #60a5fa, #3b82f6);
        }
        
        body.dark .expandable-nav {
            background: #1e293b;
        }
        
        body.dark .menu-title {
            color: #f1f5f9;
        }
        
        body.dark .menu-close {
            background: #334155;
            color: #94a3b8;
        }
        
        body.dark .menu-close:hover {
            background: #475569;
            color: #f1f5f9;
        }
        
        body.dark .section-title {
            color: #94a3b8;
        }
        
        body.dark .menu-card {
            background: #334155;
            border-color: #475569;
        }
        
        body.dark .menu-card:hover {
            background: #475569;
            border-color: #60a5fa;
        }
        
        body.dark .card-icon {
            background: #475569;
            border-color: #64748b;
            color: #60a5fa;
        }
        
        body.dark .card-title {
            color: #f1f5f9;
        }
        
        body.dark .user-section {
            background: linear-gradient(135deg, #334155, #475569);
            border-color: #64748b;
        }
        
        body.dark .user-avatar {
            background: #475569;
            border-color: #334155;
        }
        
        body.dark .user-name {
            color: #f1f5f9;
        }
        
        body.dark .user-email {
            color: #94a3b8;
        }
        
        body.dark .menu-item {
            color: #cbd5e1;
        }
        
        body.dark .menu-item:hover {
            background: #334155;
            color: #60a5fa;
        }
        
        body.dark .menu-item:hover i {
            color: #60a5fa;
        }
        
        /* Responsive */
        @media (min-width: 769px) {
            .floating-action-btn { display: none !important; }
            .expandable-nav { display: none !important; }
        }
        
        @media (max-width: 768px) {
            .floating-action-btn { display: flex !important; }
            body { padding-bottom: 20px !important; }
        }

        
        .profile-completion-popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 10001;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .profile-completion-popup .popup-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
        }
        
        .profile-completion-popup .popup-content {
            background: #fff;
            border-radius: 16px;
            padding: 32px;
            max-width: 400px;
            width: 90%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }
        
        .popup-header i {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            margin: 0 auto 16px;
        }
        
        .popup-header h3 {
            font-size: 20px;
            color: #1a202c;
            margin: 0 0 8px 0;
        }
        
        .popup-header p {
            color: #64748b;
            margin: 0 0 24px 0;
            font-size: 14px;
        }
        
        .completion-steps {
            margin-bottom: 24px;
        }
        
        .step {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            color: #475569;
            font-size: 14px;
        }
        
        .step i {
            width: 20px;
            color: #3b82f6;
        }
        
        .popup-actions {
            display: flex;
            gap: 12px;
        }
        
        .btn-secondary, .btn-primary {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .btn-secondary {
            background: #f1f5f9;
            color: #64748b;
        }
        
        .btn-secondary:hover {
            background: #e2e8f0;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }
        
        body.dark .profile-completion-popup .popup-content {
            background: #1e293b;
        }
        
        body.dark .popup-header h3 {
            color: #f1f5f9;
        }
        
        body.dark .popup-header p {
            color: #94a3b8;
        }
        
        body.dark .step {
            color: #cbd5e1;
        }
        
        body.dark .btn-secondary {
            background: #334155;
            color: #94a3b8;
        }
        
        body.dark .btn-secondary:hover {
            background: #475569;
        }
        
        .network-indicator {
            width: 50px;
            height: 44px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .network-indicator:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }
        
        .network-type {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
        }
        
        .signal-bars {
            display: flex;
            align-items: end;
            gap: 1px;
            height: 12px;
        }
        
        .bar {
            width: 2px;
            background: #94a3b8;
            border-radius: 1px;
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
        }
        
        .bar1 { height: 3px; animation-delay: 0s; }
        .bar2 { height: 6px; animation-delay: 0.2s; }
        .bar3 { height: 9px; animation-delay: 0.4s; }
        .bar4 { height: 12px; animation-delay: 0.6s; }
        
        @keyframes pulse {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 1; }
        }
        
        .network-label {
            font-size: 8px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .network-indicator.excellent .bar { background: #10b981; }
        .network-indicator.good .bar1, .network-indicator.good .bar2, .network-indicator.good .bar3 { background: #10b981; }
        .network-indicator.fair .bar1, .network-indicator.fair .bar2 { background: #f59e0b; }
        .network-indicator.poor .bar1 { background: #ef4444; }
        .network-indicator.offline .bar { background: #ef4444; opacity: 0.2; animation: none; }
        
        .network-indicator.offline .network-label { color: #ef4444; }
        
        .network-toast {
            position: fixed;
            top: 100px;
            left: 50%;
            transform: translateX(-50%) translateY(-100px);
            z-index: 10002;
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .network-toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
        
        .toast-content {
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        
        .toast-content.online {
            background: rgba(16, 185, 129, 0.9);
        }
        
        .toast-content.offline {
            background: rgba(239, 68, 68, 0.9);
        }
        
        .toast-content.warning {
            background: rgba(245, 158, 11, 0.9);
        }
        
        body.dark .network-indicator {
            background: #334155;
            border-color: #475569;
        }
        
        body.dark .network-indicator:hover {
            background: #475569;
        }
        
        @media (max-width: 768px) {
            .network-indicator {
                width: 40px;
                height: 40px;
            }
        }
        
        /* Modern Professional Brand */
        .modern-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #1a1a1a;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        
        .brand-container {
            position: relative !important;
            width: 44px !important;
            height: 44px !important;
            flex-shrink: 0 !important;
        }
        
        .brand-logo {
            width: 100% !important;
            height: 100% !important;
            border-radius: 50% !important;
            object-fit: cover !important;
            border: 2px solid #3b82f6 !important;
            transition: all 0.4s ease !important;
            position: relative !important;
            z-index: 2 !important;
        }
        
        .modern-brand:hover .brand-logo {
            transform: scale(1.1) !important;
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.4) !important;
        }
        
        .brand-glow {
            position: absolute !important;
            inset: -3px !important;
            background: linear-gradient(45deg, #3b82f6, #1d4ed8) !important;
            border-radius: 50% !important;
            opacity: 0.3 !important;
            z-index: 1 !important;
            animation: techPulse 2s ease-in-out infinite !important;
        }
        
        .modern-brand:hover .brand-glow {
            opacity: 0.6 !important;
            animation: techPulse 1s ease-in-out infinite !important;
        }
        
        @keyframes techPulse {
            0%, 100% { transform: scale(1); opacity: 0.3; }
            50% { transform: scale(1.05); opacity: 0.6; }
        }
        
        @keyframes textGlow {
            0% { filter: brightness(1) saturate(1); }
            100% { filter: brightness(1.2) saturate(1.3); }
        }
        
        /* Theme Transition Overlay */
        .theme-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 99999;
            opacity: 0;
        }
        
        .theme-overlay.light-sweep {
            background: radial-gradient(circle at 0% 0%, #ffffff 0%, transparent 70%);
            animation: lightSweep 0.8s ease-out;
        }
        
        .theme-overlay.dark-sweep {
            background: radial-gradient(circle at 100% 100%, #0f172a 0%, transparent 70%);
            animation: darkSweep 0.8s ease-out;
        }
        
        @keyframes lightSweep {
            0% {
                opacity: 0;
                transform: scale(0) translate(-50%, -50%);
            }
            50% {
                opacity: 0.9;
            }
            100% {
                opacity: 0;
                transform: scale(3) translate(0%, 0%);
            }
        }
        
        @keyframes darkSweep {
            0% {
                opacity: 0;
                transform: scale(0) translate(50%, 50%);
            }
            50% {
                opacity: 0.9;
            }
            100% {
                opacity: 0;
                transform: scale(3) translate(0%, 0%);
            }
        }
        
        .brand-text {
            display: flex;
            flex-direction: column;
            gap: 1px;
            min-width: 0;
        }
        
        .brand-name {
            font-size: 18px !important;
            font-weight: 800 !important;
            color: #3b82f6 !important;
            margin: 0 !important;
            letter-spacing: -0.2px !important;
            line-height: 1.2 !important;
            white-space: nowrap !important;
            display: block !important;
            background: none !important;
            -webkit-background-clip: unset !important;
            -webkit-text-fill-color: unset !important;
            background-clip: unset !important;
        }
        
        .brand-tagline {
            font-size: 10px !important;
            color: #64748b !important;
            font-weight: 500 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.8px !important;
            margin: 0 !important;
            line-height: 1 !important;
            white-space: nowrap !important;
            display: block !important;
        }
        
        /* Modern Professional Navigation */
        .modern-nav {
            display: flex;
            align-items: center;
        }
        
        .nav-container {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(248, 250, 252, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(226, 232, 240, 0.5);
            border-radius: 20px;
            padding: 8px 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            position: static;
        }
        
        .nav-item {
            position: relative;
            color: #64748b;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            padding: 12px 20px;
            border-radius: 12px;
            transition: all 0.3s ease;
            cursor: pointer;
            background: transparent;
            border: none;
            margin: 0 4px;
        }
        

        
        .nav-item:hover {
            color: #3b82f6;
            background: #f1f5f9;
        }
        
        .nav-item.active {
            background: #3b82f6;
            color: white;
        }
        
        /* Modern Dropdown */
        .nav-dropdown {
            position: relative;
        }
        
        .modern-nav {
            position: static;
            overflow: visible;
        }
        
        .dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            left: 50%;
            transform: translateX(-50%);
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.1);
            padding: 12px;
            min-width: 280px;
            opacity: 0;
            visibility: hidden;
            transform: translateX(-50%) translateY(-10px) scale(0.95);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
        }
        
        .nav-dropdown:hover .dropdown-menu,
        .user-menu .dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0) scale(1);
        }
        
        .user-menu .dropdown-menu {
            left: auto;
            right: 0;
            transform: translateY(-10px) scale(0.95);
            min-width: 200px;
        }
        
        .user-menu .dropdown-menu.show {
            transform: translateY(0) scale(1);
        }
        
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 20px;
            color: #475569;
            text-decoration: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 4px;
            position: relative;
            overflow: hidden;
        }
        
        .dropdown-item:last-child {
            margin-bottom: 0;
        }
        
        .dropdown-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.1), transparent);
            transition: left 0.5s ease;
        }
        
        .dropdown-item:hover::before {
            left: 100%;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            color: #3b82f6;
            transform: translateX(8px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.1);
        }
        
        .dropdown-icon {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            border-radius: 8px;
            font-size: 14px;
            color: #64748b;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        
        .dropdown-item:hover .dropdown-icon {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            transform: scale(1.1) rotate(5deg);
        }
        
        .dropdown-content {
            flex: 1;
            min-width: 0;
        }
        
        .dropdown-title {
            font-weight: 600 !important;
            font-size: 15px !important;
            margin-bottom: 4px !important;
            color: inherit !important;
            line-height: 1.2 !important;
        }
        
        .dropdown-subtitle {
            font-size: 12px !important;
            color: #94a3b8 !important;
            line-height: 1.3 !important;
            font-weight: 400 !important;
        }
        
        .dropdown-item:hover .dropdown-subtitle {
            color: #64748b !important;
        }
        

        
        /* Modern Professional Controls */
        .modern-controls {
            display: flex;
            align-items: center;
        }
        
        .control-panel {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .modern-btn {
            width: 44px;
            height: 44px;
            border: none;
            border-radius: 12px;
            background: rgba(248, 250, 252, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.5);
            color: #64748b;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            overflow: hidden;
        }
        
        .theme-icon {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            transform-origin: center;
        }
        
        .theme-icon.rotate {
            transform: rotate(360deg) scale(1.2);
        }
        
        .modern-btn:hover {
            background: rgba(59, 130, 246, 0.1);
            border-color: rgba(59, 130, 246, 0.3);
            color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.15);
        }
        
        .user-menu {
            position: relative;
        }
        
        .modern-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            border: 2px solid rgba(59, 130, 246, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .modern-avatar:hover {
            border-color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.2);
        }
        
        .modern-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .modern-avatar i {
            color: #64748b;
            font-size: 18px;
        }
        
        .auth-group {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(248, 250, 252, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.5);
            border-radius: 16px;
            padding: 6px;
        }
        
        .modern-login, .modern-signup {
            padding: 12px 20px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none !important;
            position: relative;
            overflow: hidden;
        }
        
        .modern-login {
            background: transparent;
            color: #64748b;
        }
        
        .modern-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.1), transparent);
            transition: left 0.5s ease;
        }
        
        .modern-login:hover::before {
            left: 100%;
        }
        
        .modern-login:hover {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            transform: translateY(-1px);
            text-decoration: none !important;
        }
        
        .modern-signup {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            position: relative;
        }
        
        .modern-signup::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #8b5cf6 0%, #3b82f6 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 12px;
        }
        
        .modern-signup:hover::after {
            opacity: 1;
        }
        
        .modern-signup:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
            text-decoration: none !important;
        }
        
        .modern-signup span {
            position: relative;
            z-index: 1;
        }
        
        .quantum-avatar {
            position: relative;
            width: 48px;
            height: 48px;
            cursor: pointer;
        }
        
        .avatar-ring {
            position: absolute;
            inset: -4px;
            border: 2px solid #00ffff;
            border-radius: 50%;
            animation: rotate 6s linear infinite;
        }
        
        .quantum-avatar > img, .quantum-avatar > i {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            background: rgba(0, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #00ffff;
            font-size: 20px;
        }
        
        .avatar-scan {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, #00ffff, transparent);
            animation: scan 3s ease-in-out infinite;
        }
        
        .quantum-avatar:hover {
            transform: scale(1.1);
        }
        
        .quantum-avatar:hover .avatar-ring {
            border-color: #ffff00;
            box-shadow: 0 0 20px rgba(255, 255, 0, 0.5);
        }
        
        .auth-quantum {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .login-btn {
            background: transparent;
            border-color: rgba(255, 255, 255, 0.3);
        }
        
        .signup-btn {
            background: linear-gradient(135deg, #00ffff 0%, #ff00ff 100%);
            color: #000;
            font-weight: 700;
        }
        
        .signup-btn:hover {
            background: linear-gradient(135deg, #ffff00 0%, #00ffff 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 255, 255, 0.4);
        }
        
        /* Futuristic Animations */
        @keyframes matrixFlow {
            0% { transform: translateY(-100%); opacity: 0; }
            50% { opacity: 1; }
            100% { transform: translateY(100%); opacity: 0; }
        }
        
        @keyframes scan {
            0% { top: 0; opacity: 1; }
            50% { opacity: 0.5; }
            100% { top: 100%; opacity: 0; }
        }
        
        @keyframes glitch {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-2px); }
            40% { transform: translateX(2px); }
            60% { transform: translateX(-1px); }
            80% { transform: translateX(1px); }
        }
        
        @keyframes navGlow {
            0%, 100% { opacity: 0; }
            50% { opacity: 0.3; }
        }
        
        @keyframes matrixSweep {
            0% { transform: translateX(-100%) rotate(45deg); }
            100% { transform: translateX(200%) rotate(45deg); }
        }
        

        
        @keyframes btnGlow {
            0%, 100% { opacity: 0; }
            50% { opacity: 0.2; }
        }
        
        /* Futuristic Dark Mode */
        body.dark .futuristic-header {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.95) 0%, rgba(10, 14, 39, 0.9) 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        body.dark .brand-name {
            color: #60a5fa !important;
        }
        
        body.dark .brand-tagline {
            color: #94a3b8;
        }
        body.dark .nav-container {
            background: rgba(30, 41, 59, 0.8);
            border-color: rgba(71, 85, 105, 0.5);
        }
        
        body:not(.dark) .nav-container {
            background: rgba(248, 250, 252, 0.9) !important;
            border-color: rgba(226, 232, 240, 0.5) !important;
        }
        
        body.dark .nav-item {
            color: #cbd5e1;
        }
        
        body:not(.dark) .nav-item {
            color: #64748b !important;
        }
        
        body.dark .nav-item:hover {
            color: #60a5fa;
            background: rgba(96, 165, 250, 0.1);
        }
        
        body.dark .nav-item.active {
            background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 100%);
            color: white;
        }
        body.dark .node-core {
            background: linear-gradient(135deg, #00ffff 0%, #ff00ff 100%);
            color: #000;
        }
        body.dark .nav-node:hover, body.dark .nav-node.active {
            background: rgba(0, 255, 255, 0.1);
        }
        body.dark .nav-node:hover .node-core, body.dark .nav-node.active .node-core {
            background: linear-gradient(135deg, #ffff00 0%, #00ffff 100%);
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.5);
        }
        body.dark .node-pulse {
            border-color: rgba(0, 255, 255, 0.5);
        }
        body.dark .quantum-btn { 
            background: rgba(0, 255, 255, 0.15);
            border-color: rgba(0, 255, 255, 0.3);
            color: #ffffff;
        }
        body.dark .quantum-btn:hover {
            background: rgba(0, 255, 255, 0.2);
            box-shadow: 0 8px 25px rgba(0, 255, 255, 0.3);
        }
        body.dark .quantum-dropdown {
            background: rgba(0, 0, 0, 0.95);
            border-color: rgba(0, 255, 255, 0.3);
        }
        body.dark .quantum-item {
            color: #ffffff;
        }
        body.dark .quantum-item:hover {
            background: rgba(0, 255, 255, 0.1);
            color: #00ffff;
        }
        body.dark .item-trail {
            background: linear-gradient(90deg, transparent, rgba(0, 255, 255, 0.3), transparent);
        }
        body.dark .dropdown-matrix {
            background: linear-gradient(45deg, transparent 30%, rgba(0, 255, 255, 0.05) 50%, transparent 70%);
        }
        
        body.dark .dropdown-menu {
            background: rgba(15, 23, 42, 0.98);
            border-color: rgba(71, 85, 105, 0.8);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.05);
        }
        
        body.dark .dropdown-item {
            color: #cbd5e1;
        }
        
        body.dark .dropdown-item:hover {
            background: linear-gradient(135deg, #334155 0%, #475569 100%);
            color: #60a5fa;
        }
        
        body.dark .dropdown-icon {
            background: linear-gradient(135deg, #334155 0%, #475569 100%);
            color: #94a3b8;
        }
        
        body.dark .dropdown-item:hover .dropdown-icon {
            background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
            color: white;
        }
        
        body.dark .dropdown-subtitle {
            color: #64748b !important;
        }
        
        body.dark .dropdown-item:hover .dropdown-subtitle {
            color: #94a3b8 !important;
        }
        
        body.dark .modern-btn {
            background: rgba(30, 41, 59, 0.8);
            border-color: rgba(71, 85, 105, 0.5);
            color: #94a3b8;
        }
        
        body:not(.dark) .modern-btn {
            background: rgba(248, 250, 252, 0.8) !important;
            border-color: rgba(226, 232, 240, 0.5) !important;
            color: #64748b !important;
        }
        
        body.dark .modern-btn:hover {
            background: rgba(96, 165, 250, 0.1);
            border-color: rgba(96, 165, 250, 0.3);
            color: #60a5fa;
        }
        
        body.dark .modern-avatar {
            background: linear-gradient(135deg, #334155 0%, #475569 100%);
            border-color: rgba(96, 165, 250, 0.2);
        }
        
        body.dark .modern-avatar:hover {
            border-color: #60a5fa;
        }
        
        body.dark .modern-avatar i {
            color: #94a3b8;
        }
        
        body.dark .auth-group {
            background: rgba(30, 41, 59, 0.8);
            border-color: rgba(71, 85, 105, 0.5);
        }
        
        body.dark .modern-login {
            color: #94a3b8;
        }
        
        body.dark .modern-login:hover {
            background: rgba(96, 165, 250, 0.1);
            color: #60a5fa;
        }
        
        body.dark .modern-signup {
            background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 100%);
        }
        
        @media (max-width: 900px) {
            .modern-nav { display: none; }
        }
        
        @media (max-width: 768px) {
            .futuristic-header {
                height: 60px;
            }
            
            .header-wrapper {
                height: 60px;
                padding: 0 16px;
            }
            
            .brand-container {
                width: 36px;
                height: 36px;
            }
            
            .brand-name {
                font-size: 16px;
                letter-spacing: -0.2px;
            }
            
            .brand-tagline {
                font-size: 8px;
                letter-spacing: 0.6px;
            }
            
            .modern-controls {
                gap: 8px;
            }
            
            .control-panel {
                gap: 8px;
            }
            
            .network-indicator {
                width: 36px;
                height: 36px;
            }
            
            .modern-btn {
                width: 36px;
                height: 36px;
            }
            
            .modern-avatar {
                width: 36px;
                height: 36px;
            }
            
            .auth-group {
                display: none !important;
            }
            
            body {
                padding-top: 60px !important;
            }
        }
    </style>
</head>
<body>
    <!-- Simple Working Preloader -->
    <div class="page-preloader" id="pagePreloader">
        <div class="preloader-content">
            <div class="logo-container">
                <img src="images/logo/logo.png" alt="CodeMateRwa">
            </div>
            <h2>CodeMateRwa</h2>
            <p>Loading...</p>
            <div class="loading-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
    
  
    <!-- Modern Professional Header -->
    <header class="futuristic-header">
        <div class="header-wrapper">
            <a href="index.php" class="modern-brand">
                <div class="brand-container">
                    <div class="brand-glow"></div>
                    <img src="images/logo/logo.png" alt="CodeMateRwa" class="brand-logo">
                </div>
                <div class="brand-text">
                    <h1 class="brand-name">CodeMateRwa</h1>
                    <p class="brand-tagline">Tech Innovation</p>
                </div>
            </a>
            
            <nav class="modern-nav">
                <div class="nav-container">
                    <a href="index.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">Home</a>
                    
                    <div class="nav-dropdown">
                        <span class="nav-item">About</span>
                        <div class="dropdown-menu">
                            <a href="about.php" class="dropdown-item">
                                <i class="fas fa-building dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">About Us</div>
                                    <div class="dropdown-subtitle">Our story & mission</div>
                                </div>
                            </a>
                            <a href="team.php" class="dropdown-item">
                                <i class="fas fa-users-cog dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Our Team</div>
                                    <div class="dropdown-subtitle">Meet the experts</div>
                                </div>
                            </a>
                            <a href="partners.php" class="dropdown-item">
                                <i class="fas fa-handshake dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Partners</div>
                                    <div class="dropdown-subtitle">Our collaborators</div>
                                </div>
                            </a>
                            <a href="testimonials.php" class="dropdown-item">
                                <i class="fas fa-star dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Testimonials</div>
                                    <div class="dropdown-subtitle">Client feedback</div>
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    <div class="nav-dropdown">
                        <span class="nav-item">Services</span>
                        <div class="dropdown-menu">
                            <a href="services.php" class="dropdown-item">
                                <i class="fas fa-rocket dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Our Services</div>
                                    <div class="dropdown-subtitle">Tech solutions</div>
                                </div>
                            </a>
                            <a href="projects.php" class="dropdown-item">
                                <i class="fas fa-laptop-code dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Projects</div>
                                    <div class="dropdown-subtitle">Our portfolio</div>
                                </div>
                            </a>
                            <a href="consulting.php" class="dropdown-item">
                                <i class="fas fa-lightbulb dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Consulting</div>
                                    <div class="dropdown-subtitle">Expert advice</div>
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    <div class="nav-dropdown">
                        <span class="nav-item">Internships</span>
                        <div class="dropdown-menu">
                            <a href="internships/index.php" class="dropdown-item">
                                <i class="fas fa-graduation-cap dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Program Overview</div>
                                    <div class="dropdown-subtitle">Learn about our program</div>
                                </div>
                            </a>
                            <a href="internships/apply.php" class="dropdown-item">
                                <i class="fas fa-user-plus dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Apply Now</div>
                                    <div class="dropdown-subtitle">Start your journey</div>
                                </div>
                            </a>
                            <a href="internships/requirements.php" class="dropdown-item">
                                <i class="fas fa-clipboard-check dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Requirements</div>
                                    <div class="dropdown-subtitle">What we look for</div>
                                </div>
                            </a>
                            <a href="internships/benefits.php" class="dropdown-item">
                                <i class="fas fa-star dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Benefits</div>
                                    <div class="dropdown-subtitle">What you'll gain</div>
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    <div class="nav-dropdown">
                        <span class="nav-item">Resources</span>
                        <div class="dropdown-menu">
                            <a href="blog.php" class="dropdown-item">
                                <i class="fas fa-blog dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Blog</div>
                                    <div class="dropdown-subtitle">Tech insights</div>
                                </div>
                            </a>
                            <a href="tutorials.php" class="dropdown-item">
                                <i class="fas fa-play-circle dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Tutorials</div>
                                    <div class="dropdown-subtitle">Learn & grow</div>
                                </div>
                            </a>
                            <a href="events.php" class="dropdown-item">
                                <i class="fas fa-calendar-alt dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Events</div>
                                    <div class="dropdown-subtitle">Upcoming activities</div>
                                </div>
                            </a>
                            <a href="newsletter.php" class="dropdown-item">
                                <i class="fas fa-envelope dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Newsletter</div>
                                    <div class="dropdown-subtitle">Stay updated</div>
                                </div>
                            </a>
                            <a href="faqs.php" class="dropdown-item">
                                <i class="fas fa-question-circle dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">FAQs</div>
                                    <div class="dropdown-subtitle">Get answers</div>
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    <a href="contact.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : ''; ?>">Contact</a>
                </div>
            </nav>
            
            <div class="modern-controls">
                <div class="control-panel">
                    <button class="modern-btn" onclick="toggleTheme()" id="themeBtn">
                        <i class="fas fa-moon" id="themeIcon"></i>
                    </button>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <div class="user-menu">
                            <div class="modern-avatar" onclick="toggleUserDropdown()">
                                <?php if(isset($_SESSION['avatar']) && $_SESSION['avatar']): ?>
                                    <img src="<?php echo htmlspecialchars($_SESSION['avatar']); ?>" alt="User">
                                <?php else: ?>
                                    <i class="fas fa-user"></i>
                                <?php endif; ?>
                            </div>
                            <div class="dropdown-menu" id="userDropdown">
                                <a href="profile.php" class="dropdown-item">
                                    <i class="fas fa-user-edit"></i>
                                    <span>Profile</span>
                                </a>
                                <a href="auth/logout.php" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Logout</span>
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="auth-group">
                            <a href="auth/login.php" class="modern-login">Login</a>
                            <a href="auth/register.php" class="modern-signup"><span>Get Started</span></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation -->
    <button class="floating-action-btn" onclick="toggleExpandableNav()">
        <i class="fas fa-bars"></i>
    </button>
    
    <div class="expandable-nav" id="expandableNav">
        <div class="menu-header">
            <h3 class="menu-title">Navigation</h3>
            <button class="menu-close" onclick="toggleExpandableNav()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="menu-section">
            <h5 class="section-title">Quick Access</h5>
            <div class="menu-grid">
                <a href="index.php" class="menu-card">
                    <div class="card-icon"><i class="fas fa-home"></i></div>
                    <div class="card-title">Home</div>
                </a>
                <a href="about.php" class="menu-card">
                    <div class="card-icon"><i class="fas fa-building"></i></div>
                    <div class="card-title">About</div>
                </a>
                <a href="services.php" class="menu-card">
                    <div class="card-icon"><i class="fas fa-rocket"></i></div>
                    <div class="card-title">Services</div>
                </a>
                <a href="projects.php" class="menu-card">
                    <div class="card-icon"><i class="fas fa-laptop-code"></i></div>
                    <div class="card-title">Projects</div>
                </a>
                <a href="internships.php" class="menu-card">
                    <div class="card-icon"><i class="fas fa-graduation-cap"></i></div>
                    <div class="card-title">Internships</div>
                </a>
                <a href="contact.php" class="menu-card">
                    <div class="card-icon"><i class="fas fa-envelope"></i></div>
                    <div class="card-title">Contact</div>
                </a>
                <a href="blog.php" class="menu-card">
                    <div class="card-icon"><i class="fas fa-blog"></i></div>
                    <div class="card-title">Blog</div>
                </a>
                <a href="events.php" class="menu-card">
                    <div class="card-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="card-title">Events</div>
                </a>
                <a href="team.php" class="menu-card">
                    <div class="card-icon"><i class="fas fa-users-cog"></i></div>
                    <div class="card-title">Team</div>
                </a>
            </div>
        </div>
        
        <?php if(isset($_SESSION['user_id'])): ?>
        <div class="user-section">
            <div class="user-avatar">
                <?php if(isset($_SESSION['avatar']) && $_SESSION['avatar']): ?>
                    <img src="<?php echo htmlspecialchars($_SESSION['avatar']); ?>" alt="User">
                <?php else: ?>
                    <i class="fas fa-user"></i>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <div class="user-name"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'User'); ?></div>
                <div class="user-email"><?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?></div>
            </div>
        </div>
        
        <div class="menu-section">
            <div class="menu-list">
                <a href="profile.php" class="menu-item">
                    <i class="fas fa-user-edit"></i>
                    <span>My Profile</span>
                </a>
                <a href="auth/logout.php" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
        <?php else: ?>
        <div class="auth-section">
            <h4 class="auth-title">Join CodeMateRwa</h4>
            <p class="auth-subtitle">Connect with Rwanda's tech community</p>
            <div class="auth-buttons">
                <a href="auth/login.php" class="auth-btn auth-login">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Login</span>
                </a>
                <a href="auth/register.php" class="auth-btn auth-signup">
                    <i class="fas fa-user-plus"></i>
                    <span>Sign Up</span>
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script>
        // Simple working preloader
        window.addEventListener('load', function() {
            const preloader = document.getElementById('pagePreloader');
            if (preloader) {
                setTimeout(() => {
                    preloader.classList.add('hide');
                    setTimeout(() => {
                        preloader.style.display = 'none';
                    }, 500);
                }, 1000);
            }
        });
        
        // Page transition for navigation
        document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('a[href]:not([href^="#"]):not([href^="mailto:"]):not([href^="tel:"]):not([target="_blank"])');
            
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    if (href && href.includes('.php') && this.hostname === window.location.hostname) {
                        const preloader = document.getElementById('pagePreloader');
                        if (preloader) {
                            preloader.style.display = 'flex';
                            preloader.classList.remove('hide');
                            preloader.querySelector('p').textContent = 'Loading page...';
                        }
                    }
                });
            });
        });

        // Theme toggle
        function toggleTheme() {
            document.body.classList.toggle('dark');
            const icon = document.getElementById('themeIcon');
            if (document.body.classList.contains('dark')) {
                icon.className = 'fas fa-sun';
                localStorage.setItem('theme', 'dark');
            } else {
                icon.className = 'fas fa-moon';
                localStorage.setItem('theme', 'light');
            }
        }

        // Load saved theme
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark');
            document.getElementById('themeIcon').className = 'fas fa-sun';
        }

        // User dropdown
        function toggleUserDropdown() {
            document.getElementById('userDropdown').classList.toggle('show');
        }

        // Mobile navigation toggle
        function toggleExpandableNav() {
            const nav = document.getElementById('expandableNav');
            const btn = document.querySelector('.floating-action-btn');
            
            nav.classList.toggle('active');
            btn.classList.toggle('active');
            
            if (nav.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.user-menu')) {
                document.getElementById('userDropdown')?.classList.remove('show');
            }
        });
    </script>