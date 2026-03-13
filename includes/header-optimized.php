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
    
    <!-- Minimal preloader styles -->
    <style>
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #0a0e27;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            transition: opacity 0.5s ease;
        }
        .preloader.fade-out { opacity: 0; visibility: hidden; }
        .loading-text { color: #00ffff; font-size: 24px; font-weight: 700; }
    </style>
</head>
<body>
    <!-- Minimal preloader -->
    <div class="preloader" id="preloader">
        <div class="loading-text">CodeMateRwa</div>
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
                        <span class="nav-item">Company</span>
                        <div class="dropdown-menu">
                            <a href="about.php" class="dropdown-item">
                                <i class="fas fa-building"></i>
                                <span>About Us</span>
                            </a>
                            <a href="team.php" class="dropdown-item">
                                <i class="fas fa-users-cog"></i>
                                <span>Our Team</span>
                            </a>
                        </div>
                    </div>
                    
                    <div class="nav-dropdown">
                        <span class="nav-item">Solutions</span>
                        <div class="dropdown-menu">
                            <a href="services.php" class="dropdown-item">
                                <i class="fas fa-rocket"></i>
                                <span>Services</span>
                            </a>
                            <a href="projects.php" class="dropdown-item">
                                <i class="fas fa-laptop-code"></i>
                                <span>Projects</span>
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
                            <a href="auth/register.php" class="modern-signup">Get Started</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <script>
        // Fast preloader hide
        window.addEventListener('load', function() {
            setTimeout(() => {
                document.getElementById('preloader').classList.add('fade-out');
                setTimeout(() => {
                    document.getElementById('preloader').style.display = 'none';
                }, 500);
            }, 800);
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

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.user-menu')) {
                document.getElementById('userDropdown')?.classList.remove('show');
            }
        });
    </script>