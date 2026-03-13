<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database connection for user data fetching
if (isset($_SESSION['user_id']) && !isset($pdo)) {
    try {
        require_once __DIR__ . '/../config/database.php';
    } catch (Exception $e) {
        // Silently handle database connection errors
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - CodeMateRwa' : 'CodeMateRwa - Empowering Rwanda\'s Tech Innovators'; ?></title>
    
    <!-- Critical CSS - Load first to prevent FOUC -->
    <link rel="preload" href="assets/css/critical.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="assets/css/critical.css"></noscript>
    
    <!-- Resource Loading Optimization -->
    <script src="assets/js/resource-loader.js" async></script>
    
    <!-- Sections Styling -->
    <link href="assets/css/sections-style.css" rel="stylesheet">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/home.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="assets/css/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="assets/css/fixes.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="assets/css/about-section.css?v=<?php echo time(); ?>" rel="stylesheet">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    
    <!-- Preloader Styles -->
    <style>
        /* CRITICAL: Hide all content until preloader completes */
        html {
            overflow: hidden;
        }
        
        body {
            margin: 0;
            padding: 0;
            overflow: hidden;
            visibility: hidden;
        }
        
        body.preloader-ready {
            visibility: visible;
        }
        
        /* Critical Preloader Styles - Must load first */
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(ellipse at center, #0a0e27 0%, #000000 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            opacity: 1;
            visibility: visible;
            transition: opacity 1s ease, visibility 1s ease;
            overflow: hidden;
        }
        
        .preloader.fade-out {
            opacity: 0;
            visibility: hidden;
        }
        
        .neural-network {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0.3;
        }
        
        .node {
            position: absolute;
            width: 4px;
            height: 4px;
            background: #00ffff;
            border-radius: 50%;
            box-shadow: 0 0 20px #00ffff;
            animation: pulse 2s ease-in-out infinite;
        }
        
        .node-1 { top: 20%; left: 15%; animation-delay: 0s; }
        .node-2 { top: 30%; right: 20%; animation-delay: 0.5s; }
        .node-3 { bottom: 25%; left: 25%; animation-delay: 1s; }
        .node-4 { bottom: 35%; right: 15%; animation-delay: 1.5s; }
        
        .connection {
            position: absolute;
            height: 1px;
            background: linear-gradient(90deg, transparent, #00ffff, transparent);
            animation: dataFlow 3s ease-in-out infinite;
        }
        
        .c1 { top: 22%; left: 15%; width: 200px; transform: rotate(15deg); }
        .c2 { top: 32%; right: 20%; width: 150px; transform: rotate(-25deg); }
        .c3 { bottom: 27%; left: 25%; width: 180px; transform: rotate(35deg); }
        
        .hologram-logo {
            position: relative;
            margin-bottom: 40px;
            animation: logoAppear 2s ease 0.5s both;
        }
        
        .logo-core {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto;
        }
        
        .logo-ring {
            position: absolute;
            border: 2px solid;
            border-radius: 50%;
            animation: rotate 4s linear infinite;
        }
        
        .ring-1 {
            width: 120px;
            height: 120px;
            border-color: #00ffff;
            animation-duration: 4s;
        }
        
        .ring-2 {
            width: 90px;
            height: 90px;
            top: 15px;
            left: 15px;
            border-color: #ff00ff;
            animation-duration: 3s;
            animation-direction: reverse;
        }
        
        .ring-3 {
            width: 60px;
            height: 60px;
            top: 30px;
            left: 30px;
            border-color: #ffff00;
            animation-duration: 2s;
        }
        
        .logo-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 32px;
            font-weight: 900;
            color: #ffffff;
            text-shadow: 0 0 20px #00ffff;
            animation: glow 2s ease-in-out infinite alternate;
        }
        
        .scan-line {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #00ffff, transparent);
            animation: scan 2s ease-in-out infinite;
        }
        
        .loading-text {
            text-align: center;
            animation: textAppear 1s ease 1s both;
        }
        
        .loading-text h1 {
            font-size: 48px;
            font-weight: 900;
            background: linear-gradient(45deg, #00ffff, #ff00ff, #ffff00, #00ffff);
            background-size: 400% 400%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientShift 3s ease-in-out infinite;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 4px;
        }
        
        .typewriter {
            height: 30px;
            margin-bottom: 30px;
        }
        
        .typing {
            font-size: 18px;
            color: #00ffff;
            font-family: 'Courier New', monospace;
            animation: typewriter 2s steps(20) infinite;
        }
        
        .progress-wave {
            width: 300px;
            height: 4px;
            background: rgba(0, 255, 255, 0.2);
            border-radius: 2px;
            margin: 0 auto;
            overflow: hidden;
        }
        
        .wave {
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #00ffff, #ff00ff, #ffff00);
            animation: waveMove 2s ease-in-out infinite;
        }
        
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }
        
        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background: #00ffff;
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        .p1 { top: 10%; left: 10%; animation-delay: 0s; }
        .p2 { top: 20%; right: 15%; animation-delay: 1s; }
        .p3 { bottom: 15%; left: 20%; animation-delay: 2s; }
        .p4 { bottom: 25%; right: 25%; animation-delay: 3s; }
        .p5 { top: 50%; left: 50%; animation-delay: 4s; }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.5); opacity: 0.7; }
        }
        
        @keyframes dataFlow {
            0% { opacity: 0; transform: scaleX(0); }
            50% { opacity: 1; transform: scaleX(1); }
            100% { opacity: 0; transform: scaleX(0); }
        }
        
        @keyframes logoAppear {
            0% { opacity: 0; transform: scale(0.5) rotateY(180deg); }
            100% { opacity: 1; transform: scale(1) rotateY(0deg); }
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes glow {
            0% { text-shadow: 0 0 20px #00ffff; }
            100% { text-shadow: 0 0 40px #00ffff, 0 0 60px #00ffff; }
        }
        
        @keyframes scan {
            0% { top: 0; opacity: 1; }
            50% { top: 50%; opacity: 0.5; }
            100% { top: 100%; opacity: 0; }
        }
        
        @keyframes textAppear {
            0% { opacity: 0; transform: translateY(50px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        @keyframes typewriter {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0; }
        }
        
        @keyframes waveMove {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-20px) rotate(120deg); }
            66% { transform: translateY(10px) rotate(240deg); }
        }
        
        @media (max-width: 768px) {
            .logo-core { width: 80px; height: 80px; }
            .ring-1 { width: 80px; height: 80px; }
            .ring-2 { width: 60px; height: 60px; top: 10px; left: 10px; }
            .ring-3 { width: 40px; height: 40px; top: 20px; left: 20px; }
            .logo-center { font-size: 20px; }
            .loading-text h1 { font-size: 32px; letter-spacing: 2px; }
            .progress-wave { width: 250px; }
        }
        
        /* Enhanced body control during preloader */
        body.preloader-active {
            overflow: hidden;
            position: fixed;
            width: 100%;
            height: 100%;
        }
        
        body.preloader-complete {
            overflow: auto;
            position: static;
            width: auto;
            height: auto;
        }
    </style>
    
    <!-- Preloader JavaScript -->
    <script>
    // Enhanced preloader control - Prevent FOUC
    (function() {
        let isPreloaderHidden = false;
        
        function hidePreloader() {
            if (isPreloaderHidden) return;
            isPreloaderHidden = true;
            
            const preloader = document.getElementById('preloader');
            const body = document.body;
            const html = document.documentElement;
            
            if (preloader) {
                preloader.classList.add('fade-out');
                body.classList.remove('preloader-active');
                body.classList.add('preloader-complete');
                html.style.overflow = 'auto';
                
                setTimeout(() => {
                    preloader.style.display = 'none';
                    preloader.remove(); // Clean up DOM
                }, 1000);
            }
        }
        
        // Wait for both DOM and all resources
        let domReady = false;
        let resourcesReady = false;
        
        function checkReady() {
            if (domReady && resourcesReady) {
                setTimeout(hidePreloader, 1500); // Minimum display time
            }
        }
        
        // DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                domReady = true;
                checkReady();
            });
        } else {
            domReady = true;
        }
        
        // All resources loaded
        window.addEventListener('load', function() {
            resourcesReady = true;
            checkReady();
        });
        
        // Fallback: Force hide after 6 seconds
        setTimeout(hidePreloader, 6000);
        
        // Handle page visibility changes (back/forward navigation)
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden && isPreloaderHidden) {
                // Page became visible and preloader was already hidden
                const body = document.body;
                const html = document.documentElement;
                body.classList.remove('preloader-active');
                body.classList.add('preloader-complete');
                html.style.overflow = 'auto';
            }
        });
    })();
    </script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important; 
            padding-top: 72px !important;
            background: #ffffff !important;
            color: #1a1a1a !important;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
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
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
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
            font-size: 24px;
            transition: transform 0.3s ease;
        }
        
        .floating-action-btn.active i {
            transform: rotate(45deg);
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
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            top: calc(100% + 5px);
            right: 0;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 8px;
            min-width: 180px;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s ease, visibility 0.2s ease;
            z-index: 1000;
        }
        
        .nav-dropdown:hover .dropdown-menu,
        .user-menu .dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1) rotateX(0deg);
        }
        
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            color: #64748b;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 2px;
        }
        
        .dropdown-item:last-child {
            margin-bottom: 0;
        }
        
        .dropdown-item:hover {
            background: #f1f5f9;
            color: #3b82f6;
        }
        
        .dropdown-icon {
            width: 20px;
            font-size: 16px;
            color: #94a3b8;
            transition: color 0.2s ease;
        }
        
        .dropdown-item:hover .dropdown-icon {
            color: #3b82f6;
        }
        
        .dropdown-content {
            flex: 1;
        }
        
        .dropdown-title {
            font-weight: 600 !important;
            font-size: 14px !important;
            margin-bottom: 2px !important;
            color: inherit !important;
        }
        
        .dropdown-subtitle {
            font-size: 12px !important;
            color: #94a3b8 !important;
            line-height: 1.3 !important;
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
            gap: 8px;
            background: rgba(248, 250, 252, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.5);
            border-radius: 14px;
            padding: 4px;
        }
        
        .modern-login, .modern-signup {
            padding: 10px 18px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .modern-login {
            background: transparent;
            color: #64748b;
        }
        
        .modern-login:hover {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            transform: translateY(-1px);
        }
        
        .modern-signup {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }
        
        .modern-signup:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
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
            background: rgba(15, 23, 42, 0.95);
            border-color: rgba(71, 85, 105, 0.5);
        }
        
        body.dark .dropdown-item {
            color: #cbd5e1;
        }
        
        body.dark .dropdown-item:hover {
            background: linear-gradient(135deg, #334155 0%, #475569 100%);
            color: #60a5fa;
        }
        
        body.dark .dropdown-item i {
            color: #94a3b8;
        }
        
        body.dark .dropdown-item:hover i {
            color: #60a5fa;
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
<body class="preloader-active preloader-ready">

    
    <!-- Theme Transition Overlay -->
    <div class="theme-overlay" id="themeOverlay"></div>
    
    <!-- Network Toast Notification -->
    <div class="network-toast" id="networkToast">
        <div class="toast-content">
            <i class="fas fa-wifi" id="toastIcon"></i>
            <span id="toastMessage">Connection restored</span>
        </div>
    </div>
    
    <?php if(false): // Disabled profile completion popup ?>
    <div class="profile-completion-popup" id="profilePopup">
        <div class="popup-overlay"></div>
        <div class="popup-content">
            <div class="popup-header">
                <i class="fas fa-user-edit"></i>
                <h3>Complete Your Profile</h3>
                <p>Help us personalize your experience in just a few steps</p>
            </div>
            <div class="completion-steps">
                <div class="step">
                    <i class="fas fa-user"></i>
                    <span>Add bio & location</span>
                </div>
                <div class="step">
                    <i class="fas fa-briefcase"></i>
                    <span>Set experience level</span>
                </div>
                <div class="step">
                    <i class="fas fa-link"></i>
                    <span>Connect social profiles</span>
                </div>
            </div>
            <div class="popup-actions">
                <button class="btn-secondary" onclick="skipProfile()">Skip for now</button>
                <button class="btn-primary" onclick="completeProfile()">Complete Profile</button>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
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
                        <span class="nav-item">Company</span>
                        <div class="dropdown-menu">
                            <a href="about.php" class="dropdown-item">
                                <i class="fas fa-building dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">About Us</div>
                                    <div class="dropdown-subtitle">Our story, mission & vision</div>
                                </div>
                            </a>
                            <a href="team.php" class="dropdown-item">
                                <i class="fas fa-users-cog dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Our Team</div>
                                    <div class="dropdown-subtitle">Meet our expert developers</div>
                                </div>
                            </a>
                            <a href="partners.php" class="dropdown-item">
                                <i class="fas fa-handshake dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Partners</div>
                                    <div class="dropdown-subtitle">Strategic collaborations</div>
                                </div>
                            </a>
                            <a href="testimonials.php" class="dropdown-item">
                                <i class="fas fa-quote-right dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Reviews</div>
                                    <div class="dropdown-subtitle">Client success stories</div>
                                </div>
                            </a>
                            <a href="careers.php" class="dropdown-item">
                                <i class="fas fa-briefcase dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Careers</div>
                                    <div class="dropdown-subtitle">Join our team</div>
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    <div class="nav-dropdown">
                        <span class="nav-item">Solutions</span>
                        <div class="dropdown-menu">
                            <a href="services.php" class="dropdown-item">
                                <i class="fas fa-rocket dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Services</div>
                                    <div class="dropdown-subtitle">Web, mobile & cloud solutions</div>
                                </div>
                            </a>
                            <a href="projects.php" class="dropdown-item">
                                <i class="fas fa-laptop-code dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Projects</div>
                                    <div class="dropdown-subtitle">Our portfolio & case studies</div>
                                </div>
                            </a>
                            <a href="pricing.php" class="dropdown-item">
                                <i class="fas fa-tags dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Pricing</div>
                                    <div class="dropdown-subtitle">Transparent pricing plans</div>
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    <div class="nav-dropdown">
                        <span class="nav-item">Resources</span>
                        <div class="dropdown-menu">
                            <a href="blog.php" class="dropdown-item">
                                <i class="fas fa-newspaper dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Blog</div>
                                    <div class="dropdown-subtitle">Latest tech insights & updates</div>
                                </div>
                            </a>
                            <a href="events.php" class="dropdown-item">
                                <i class="fas fa-calendar-alt dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Events</div>
                                    <div class="dropdown-subtitle">Workshops & tech meetups</div>
                                </div>
                            </a>
                            <a href="tutorials.php" class="dropdown-item">
                                <i class="fas fa-graduation-cap dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Tutorials</div>
                                    <div class="dropdown-subtitle">Learn with our guides</div>
                                </div>
                            </a>
                            <a href="documentation.php" class="dropdown-item">
                                <i class="fas fa-book dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Documentation</div>
                                    <div class="dropdown-subtitle">Technical documentation</div>
                                </div>
                            </a>
                            <a href="support.php" class="dropdown-item">
                                <i class="fas fa-life-ring dropdown-icon"></i>
                                <div class="dropdown-content">
                                    <div class="dropdown-title">Support</div>
                                    <div class="dropdown-subtitle">Get help & assistance</div>
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    <a href="contact.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : ''; ?>">Contact</a>
                </div>
            </nav>
            
            <div class="modern-controls">
                <div class="control-panel">
                    <div class="network-indicator" id="networkIndicator">
                        <div class="network-type">
                            <div class="signal-bars">
                                <div class="bar bar1"></div>
                                <div class="bar bar2"></div>
                                <div class="bar bar3"></div>
                                <div class="bar bar4"></div>
                            </div>
                            <span class="network-label" id="networkLabel">WiFi</span>
                        </div>
                    </div>
                    
                    <button class="modern-btn" onclick="toggleTheme()" id="themeBtn">
                        <i class="fas fa-moon theme-icon" id="themeIcon"></i>
                    </button>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php
                        // Fetch fresh user data including avatar
                        if (isset($pdo)) {
                            $stmt = $pdo->prepare("SELECT avatar FROM users WHERE id = ?");
                            $stmt->execute([$_SESSION['user_id']]);
                            $user_data = $stmt->fetch();
                            if ($user_data) {
                                $_SESSION['avatar'] = $user_data['avatar'];
                            }
                        }
                        ?>
                        <div class="user-menu" id="userMenu">
                            <div class="modern-avatar" onclick="toggleUserDropdown()">
                                <?php if(isset($_SESSION['avatar']) && $_SESSION['avatar']): ?>
                                    <img src="<?php echo htmlspecialchars($_SESSION['avatar']); ?>?t=<?php echo time(); ?>" alt="<?php echo htmlspecialchars($_SESSION['full_name']); ?>">
                                <?php else: ?>
                                    <i class="fas fa-user"></i>
                                <?php endif; ?>
                            </div>
                            <div class="dropdown-menu" id="userDropdown">
                                <a href="/codematerwa/profile.php" class="dropdown-item">
                                    <i class="fas fa-user-edit"></i>
                                    <span>Profile</span>
                                </a>
                                <a href="/codematerwa/auth/logout.php" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Logout</span>
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="auth-group">
                            <a href="auth/login.php" class="modern-login">Login</a>
                            <a href="auth/register.php" class="modern-signup">Get Started</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Single Floating Action Button -->
    <button class="floating-action-btn" onclick="toggleExpandableNav()">
        <i class="fas fa-plus"></i>
    </button>
    
    <!-- Expandable Navigation Menu -->
    <div class="expandable-nav" id="expandableNav">
        <div class="menu-header">
            <h3 class="menu-title">Navigation</h3>
            <button class="menu-close" onclick="toggleExpandableNav()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <!-- Quick Navigation -->
        <div class="menu-section">
            <h5 class="section-title">Quick Access</h5>
            <div class="menu-grid">
                <a href="index.php" class="menu-card">
                    <div class="card-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <div class="card-title">Home</div>
                </a>
                <a href="about.php" class="menu-card">
                    <div class="card-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="card-title">About</div>
                </a>
                <a href="services.php" class="menu-card">
                    <div class="card-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <div class="card-title">Services</div>
                </a>
                <a href="projects.php" class="menu-card">
                    <div class="card-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <div class="card-title">Projects</div>
                </a>
                <a href="contact.php" class="menu-card">
                    <div class="card-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="card-title">Contact</div>
                </a>
                <a href="blog.php" class="menu-card">
                    <div class="card-icon">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="card-title">Blog</div>
                </a>
            </div>
        </div>
        
        <!-- Company Section -->
        <div class="menu-section">
            <h5 class="section-title">Company</h5>
            <div class="menu-list">
                <a href="team.php" class="menu-item">
                    <i class="fas fa-users-cog"></i>
                    <span>Our Team</span>
                </a>
                <a href="partners.php" class="menu-item">
                    <i class="fas fa-handshake"></i>
                    <span>Partners</span>
                </a>
                <a href="testimonials.php" class="menu-item">
                    <i class="fas fa-quote-right"></i>
                    <span>Reviews</span>
                </a>
                <a href="careers.php" class="menu-item">
                    <i class="fas fa-briefcase"></i>
                    <span>Careers</span>
                </a>
            </div>
        </div>
        
        <!-- Resources Section -->
        <div class="menu-section">
            <h5 class="section-title">Resources</h5>
            <div class="menu-list">
                <a href="events.php" class="menu-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Events</span>
                </a>
                <a href="tutorials.php" class="menu-item">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Tutorials</span>
                </a>
                <a href="documentation.php" class="menu-item">
                    <i class="fas fa-book"></i>
                    <span>Documentation</span>
                </a>
                <a href="support.php" class="menu-item">
                    <i class="fas fa-life-ring"></i>
                    <span>Support</span>
                </a>
            </div>
        </div>
        
        <?php if(isset($_SESSION['user_id'])): ?>
        <div class="user-section">
            <div class="user-avatar">
                <?php if(isset($_SESSION['avatar']) && $_SESSION['avatar']): ?>
                    <img src="<?php echo htmlspecialchars($_SESSION['avatar']); ?>?t=<?php echo time(); ?>" alt="<?php echo htmlspecialchars($_SESSION['full_name']); ?>">
                <?php else: ?>
                    <i class="fas fa-user"></i>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <div class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></div>
                <div class="user-email"><?php echo htmlspecialchars($_SESSION['email']); ?></div>
            </div>
        </div>
        
        <div class="menu-section">
            <div class="menu-list">
                <a href="/codematerwa/profile.php" class="menu-item">
                    <i class="fas fa-user-edit"></i>
                    <span>My Profile</span>
                </a>
                <a href="/codematerwa/auth/logout.php" class="menu-item">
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
        
        function toggleTheme() {
            const icon = document.getElementById('themeIcon');
            const overlay = document.getElementById('themeOverlay');
            const isDark = document.body.classList.contains('dark');
            
            if (icon && overlay) {
                icon.classList.add('rotate');
                
                // Add sweep animation
                overlay.className = 'theme-overlay ' + (isDark ? 'light-sweep' : 'dark-sweep');
                
                setTimeout(() => {
                    document.body.classList.toggle('dark');
                    
                    if (document.body.classList.contains('dark')) {
                        icon.className = 'fas fa-sun theme-icon';
                        localStorage.setItem('theme', 'dark');
                    } else {
                        icon.className = 'fas fa-moon theme-icon';
                        localStorage.setItem('theme', 'light');
                    }
                }, 300);
                
                setTimeout(() => {
                    icon.classList.remove('rotate');
                    overlay.className = 'theme-overlay';
                }, 800);
            }
        }
        
        function openMobilePopup(type) {
            document.querySelectorAll('.mobile-popup').forEach(p => {
                p.classList.remove('active');
            });
            const popup = document.getElementById('popup-' + type);
            if (popup) {
                popup.classList.add('active');
                document.body.style.overflow = 'hidden';
                
                if (type === 'menu') {
                    document.querySelector('.nav-more').classList.add('active');
                }
            }
        }
        
        function closeMobilePopup() {
            document.querySelectorAll('.mobile-popup').forEach(p => {
                p.classList.remove('active');
            });
            document.querySelector('.nav-more').classList.remove('active');
            document.body.style.overflow = '';
        }
        

        

        
        // Load saved theme
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark');
            const themeIcon = document.getElementById('themeIcon');
            if (themeIcon) themeIcon.className = 'fas fa-sun theme-icon';
        }
        
        // Close popup on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeMobilePopup();
                document.getElementById('networkToast').classList.remove('show');
            }
        });
        
        function skipProfile() {
            fetch('auth/skip-profile.php', { method: 'POST' })
                .then(() => {
                    document.getElementById('profilePopup').style.display = 'none';
                });
        }
        
        function completeProfile() {
            window.location.href = 'complete-profile.php';
        }
        
        // Network Status Detection
        let isOnline = navigator.onLine;
        let connectionQuality = 'excellent';
        let connectionType = 'WiFi';
        let lastQuality = 'excellent';
        let toastTimeout;
        let failureCount = 0;
        let lastSuccessTime = Date.now();
        
        function detectConnectionType() {
            // Simple detection: assume WiFi for desktop, mobile data for mobile devices
            const isMobile = /Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
            
            if ('connection' in navigator && navigator.connection) {
                const connection = navigator.connection;
                
                // Check connection type first
                if (connection.type === 'wifi' || connection.type === 'ethernet') {
                    connectionType = 'WiFi';
                } else if (connection.type === 'cellular') {
                    const effectiveType = connection.effectiveType;
                    if (effectiveType === '4g') connectionType = '4G';
                    else if (effectiveType === '3g') connectionType = '3G';
                    else if (effectiveType === '2g') connectionType = '2G';
                    else connectionType = '4G'; // default for cellular
                } else {
                    // Fallback based on device type
                    connectionType = isMobile ? '4G' : 'WiFi';
                }
            } else {
                // Fallback based on device type
                connectionType = isMobile ? '4G' : 'WiFi';
            }
        }
        
        function updateNetworkDisplay(quality) {
            const indicator = document.getElementById('networkIndicator');
            const label = document.getElementById('networkLabel');
            
            indicator.className = 'network-indicator ' + quality;
            label.textContent = quality === 'offline' ? 'OFF' : connectionType;
            
            // Show warning for quality changes
            if (lastQuality !== quality) {
                if (quality === 'offline') {
                    showToast(false, 'Network lost', 'offline');
                } else if (quality === 'poor') {
                    showToast(false, 'Weak signal detected', 'warning');
                } else if (lastQuality === 'offline' && quality !== 'offline') {
                    showToast(true, 'Connection restored');
                }
                lastQuality = quality;
            }
            
            connectionQuality = quality;
        }
        
        function showToast(online, message, type = null) {
            const toast = document.getElementById('networkToast');
            const content = toast.querySelector('.toast-content');
            const icon = document.getElementById('toastIcon');
            const msg = document.getElementById('toastMessage');
            
            if (type === 'warning') {
                icon.className = 'fas fa-exclamation-triangle';
                content.className = 'toast-content warning';
            } else if (online) {
                icon.className = 'fas fa-check-circle';
                content.className = 'toast-content online';
            } else {
                icon.className = 'fas fa-times-circle';
                content.className = 'toast-content offline';
            }
            
            msg.textContent = message;
            toast.classList.add('show');
            
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.remove('show');
            }, 4000);
        }
        
        function measureConnectionSpeed() {
            const startTime = Date.now();
            
            fetch('/favicon.ico?t=' + Date.now(), { 
                method: 'HEAD',
                cache: 'no-cache',
                timeout: 5000
            })
            .then(() => {
                const responseTime = Date.now() - startTime;
                failureCount = 0;
                lastSuccessTime = Date.now();
                
                if (!isOnline) {
                    isOnline = true;
                }
                
                // Update connection type only on successful connection
                detectConnectionType();
                
                // More conservative quality assessment
                let newQuality;
                if (responseTime < 200) {
                    newQuality = 'excellent';
                } else if (responseTime < 800) {
                    newQuality = 'good';
                } else if (responseTime < 2000) {
                    newQuality = 'fair';
                } else {
                    newQuality = 'poor';
                }
                
                updateNetworkDisplay(newQuality);
            })
            .catch(() => {
                failureCount++;
                
                // Only mark as offline after multiple failures
                if (failureCount >= 2 && (Date.now() - lastSuccessTime) > 10000) {
                    if (isOnline) {
                        isOnline = false;
                        updateNetworkDisplay('offline');
                    }
                }
            });
        }
        
        // Network event listeners
        window.addEventListener('online', () => {
            isOnline = true;
            detectConnectionType();
            measureConnectionSpeed();
        });
        
        window.addEventListener('offline', () => {
            isOnline = false;
            updateNetworkDisplay('offline');
        });
        
        // Listen for connection changes
        if ('connection' in navigator) {
            navigator.connection.addEventListener('change', () => {
                detectConnectionType();
                setTimeout(measureConnectionSpeed, 500);
            });
        }
        
        // Check connection every 15 seconds
        setInterval(measureConnectionSpeed, 15000);
        
        // Initial connection check
        setTimeout(measureConnectionSpeed, 1000);
        
        // Smooth home navigation
        function goHome() {
            document.body.style.opacity = '0.8';
            document.body.style.transform = 'scale(0.98)';
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 200);
        }
        
        // User dropdown functionality
        function toggleUserDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('show');
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const userMenu = document.getElementById('userMenu');
            if (userMenu && !userMenu.contains(e.target)) {
                document.getElementById('userDropdown').classList.remove('show');
            }
        });
    </script>