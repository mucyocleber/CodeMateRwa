<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - CodeMateRwa</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <header class="header">
        <nav class="navigation">
            <div class="nav-wrapper">
                <div class="logo-section">
                    <a href="index.php" class="logo">
                        <img src="assets/images/logo.svg" alt="CodeMateRwa">
                        <span>CodeMateRwa</span>
                    </a>
                </div>
                <div class="nav-actions">
                    <div class="user-menu">
                        <button class="user-trigger">
                            <img src="assets/images/default-avatar.png" alt="User">
                            <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="user-dropdown">
                            <div class="dropdown-body">
                                <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                                <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
                                <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
                                <hr>
                                <a href="auth/logout.php"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main style="margin-top: 100px; padding: 40px 20px;">
        <div class="container">
            <div class="form-container">
                <h2>Account Settings</h2>
                <div class="services-grid">
                    <div class="service-card">
                        <i class="fas fa-key"></i>
                        <h3>Change Password</h3>
                        <p>Update your account password</p>
                    </div>
                    <div class="service-card">
                        <i class="fas fa-bell"></i>
                        <h3>Notifications</h3>
                        <p>Manage your notification preferences</p>
                    </div>
                    <div class="service-card">
                        <i class="fas fa-shield-alt"></i>
                        <h3>Privacy</h3>
                        <p>Control your privacy settings</p>
                    </div>
                </div>
                <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
            </div>
        </div>
    </main>
</body>
</html>