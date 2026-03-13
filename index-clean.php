<?php
session_start();
$page_title = 'CodeMateRwa - Empowering Rwanda\'s Tech Innovators';
require_once 'config/database.php';

// Simple check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
?>
<?php require_once 'includes/header.php'; ?>

<!-- Revolutionary Modern Preloader -->
<div class="preloader" id="preloader">
    <div class="neural-network">
        <div class="node node-1"></div>
        <div class="node node-2"></div>
        <div class="node node-3"></div>
        <div class="node node-4"></div>
        <div class="connection c1"></div>
        <div class="connection c2"></div>
        <div class="connection c3"></div>
    </div>
    <div class="hologram-logo">
        <div class="logo-core">
            <div class="logo-ring ring-1"></div>
            <div class="logo-ring ring-2"></div>
            <div class="logo-ring ring-3"></div>
            <div class="logo-center">CM</div>
        </div>
        <div class="scan-line"></div>
    </div>
    <div class="loading-text">
        <h1>CodeMateRwa</h1>
        <div class="typewriter">
            <span class="typing">Initializing Future...</span>
        </div>
        <div class="progress-wave">
            <div class="wave"></div>
        </div>
    </div>
    <div class="particles">
        <div class="particle p1"></div>
        <div class="particle p2"></div>
        <div class="particle p3"></div>
        <div class="particle p4"></div>
        <div class="particle p5"></div>
    </div>
</div>

<?php require_once 'includes/hero.php'; ?>

<?php require_once 'includes/footer.php'; ?>