<div class="sidebar">
    <div class="sidebar-header">
        <div class="company-logo">
            <img src="logo/logo.png" alt="CodeMateRwa" onerror="this.style.display='none'; this.parentElement.innerHTML='CM';">
        </div>
        <div class="company-name">CodeMateRwa</div>
        <div class="company-subtitle">Admin Portal</div>
    </div>
    
    <nav class="sidebar-nav">
        <?php 
        $current_dir = basename(dirname($_SERVER['PHP_SELF']));
        $base_path = ($current_dir == 'admin') ? '' : '../';
        ?>
        <a href="<?php echo $base_path; ?>dashboard.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <span class="nav-icon">📊</span>
            <span class="nav-text">Dashboard</span>
        </a>
        
        <a href="<?php echo $base_path; ?>admin-users/" class="nav-item">
            <span class="nav-icon">👨‍💼</span>
            <span class="nav-text">Admin Users</span>
        </a>
        
        <a href="<?php echo $base_path; ?>users/" class="nav-item">
            <span class="nav-icon">👥</span>
            <span class="nav-text">Website Users</span>
        </a>
        
        <a href="<?php echo $base_path; ?>projects/" class="nav-item">
            <span class="nav-icon">💼</span>
            <span class="nav-text">Projects</span>
        </a>
        
        <a href="<?php echo $base_path; ?>articles/" class="nav-item">
            <span class="nav-icon">📝</span>
            <span class="nav-text">Articles</span>
        </a>
        
        <a href="<?php echo $base_path; ?>events/" class="nav-item">
            <span class="nav-icon">📅</span>
            <span class="nav-text">Events</span>
        </a>
        
        <a href="<?php echo $base_path; ?>services/" class="nav-item">
            <span class="nav-icon">⚙️</span>
            <span class="nav-text">Services</span>
        </a>
        
        <a href="<?php echo $base_path; ?>partners/" class="nav-item">
            <span class="nav-icon">🤝</span>
            <span class="nav-text">Partners</span>
        </a>
        
        <a href="<?php echo $base_path; ?>testimonials/" class="nav-item">
            <span class="nav-icon">⭐</span>
            <span class="nav-text">Testimonials</span>
        </a>
        
        <a href="<?php echo $base_path; ?>team-members/" class="nav-item">
            <span class="nav-icon">👨‍💻</span>
            <span class="nav-text">Team Members</span>
        </a>
        
        <a href="<?php echo $base_path; ?>faqs/" class="nav-item">
            <span class="nav-icon">❓</span>
            <span class="nav-text">FAQs</span>
        </a>
        
        <a href="<?php echo $base_path; ?>newsletter/" class="nav-item">
            <span class="nav-icon">📧</span>
            <span class="nav-text">Newsletter</span>
        </a>
        
        <a href="<?php echo $base_path; ?>internships/" class="nav-item">
            <span class="nav-icon">🎓</span>
            <span class="nav-text">Internships</span>
        </a>
        
        <a href="<?php echo $base_path; ?>jobs/" class="nav-item">
            <span class="nav-icon">💼</span>
            <span class="nav-text">Job Posts</span>
        </a>
        
        <a href="<?php echo $base_path; ?>contacts/" class="nav-item">
            <span class="nav-icon">📞</span>
            <span class="nav-text">Contact Messages</span>
        </a>
        
        <a href="<?php echo $base_path; ?>partnership-requests/" class="nav-item">
            <span class="nav-icon">🤝</span>
            <span class="nav-text">Partnership Requests</span>
        </a>
        
        <a href="<?php echo $base_path; ?>settings/" class="nav-item">
            <span class="nav-icon">🔧</span>
            <span class="nav-text">Site Settings</span>
        </a>
        
        <div class="nav-divider"></div>
        
        <a href="<?php echo $base_path; ?>security/" class="nav-item">
            <span class="nav-icon">🔒</span>
            <span class="nav-text">Security</span>
        </a>
        
        <a href="<?php echo $base_path; ?>security/login-logs.php" class="nav-item">
            <span class="nav-icon">📋</span>
            <span class="nav-text">Login Logs</span>
        </a>
        
        <a href="<?php echo $base_path; ?>security/permissions.php" class="nav-item">
            <span class="nav-icon">🔑</span>
            <span class="nav-text">Permissions</span>
        </a>
        
        <a href="<?php echo $base_path; ?>security/role-permissions.php" class="nav-item">
            <span class="nav-icon">👥</span>
            <span class="nav-text">Role Permissions</span>
        </a>
        
        <a href="<?php echo $base_path; ?>ai-training.php" class="nav-item">
            <span class="nav-icon">🤖</span>
            <span class="nav-text">AI Training</span>
        </a>
        
        <div class="nav-divider"></div>
        
        <a href="../../" class="nav-item">
            <span class="nav-icon">🏠</span>
            <span class="nav-text">Back to Site</span>
        </a>
    </nav>
</div>

<style>
.sidebar {
    width: 280px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(25px);
    border-right: 1px solid rgba(226, 232, 240, 0.6);
    position: fixed;
    height: 100vh;
    overflow-y: auto;
    z-index: 200;
    box-shadow: 4px 0 32px rgba(59, 130, 246, 0.08);
    top: 0;
    left: 0;
}
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
        width: 100vw;
        max-width: 280px;
    }
    .sidebar.open {
        transform: translateX(0);
    }
}

.sidebar-header {
    padding: 2rem;
    border-bottom: 1px solid rgba(226, 232, 240, 0.6);
    text-align: center;
    background: rgba(59, 130, 246, 0.02);
    position: relative;
    overflow: hidden;
}
.sidebar-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(59, 130, 246, 0.05);
    pointer-events: none;
}

.company-logo {
    width: 56px;
    height: 56px;
    background: #3b82f6;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
    box-shadow: 0 8px 24px rgba(59, 130, 246, 0.3);
    position: relative;
    z-index: 1;
    overflow: hidden;
}
.company-logo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 16px;
}

.company-name {
    font-size: 20px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0.25rem;
    position: relative;
    z-index: 1;
}

.company-subtitle {
    font-size: 14px;
    color: #64748b;
    font-weight: 500;
    position: relative;
    z-index: 1;
}

.sidebar-nav {
    padding: 1rem 0;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 2rem;
    color: #64748b;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border-left: 3px solid transparent;
    margin: 0.25rem 0;
    position: relative;
    font-weight: 500;
}

.nav-item:hover {
    background: rgba(59, 130, 246, 0.08);
    color: #3b82f6;
    transform: translateX(4px);
    border-left-color: rgba(59, 130, 246, 0.3);
}

.nav-item.active {
    background: linear-gradient(90deg, rgba(59, 130, 246, 0.1) 0%, rgba(59, 130, 246, 0.05) 100%);
    color: #3b82f6;
    border-left-color: #3b82f6;
    font-weight: 600;
    box-shadow: inset 0 1px 0 rgba(59, 130, 246, 0.1);
}

.nav-icon {
    font-size: 20px;
    width: 24px;
    text-align: center;
    transition: transform 0.2s;
}
.nav-item:hover .nav-icon {
    transform: scale(1.1);
}

.nav-text {
    font-size: 15px;
    font-weight: inherit;
}

.nav-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent 0%, rgba(226, 232, 240, 0.8) 50%, transparent 100%);
    margin: 1.5rem 2rem;
}

/* Mobile Bottom Navigation */
.mobile-nav { 
    display: none; 
    position: fixed; 
    bottom: 0; 
    left: 0; 
    right: 0; 
    background: linear-gradient(135deg, rgba(255,255,255,0.98) 0%, rgba(248,250,252,0.95) 100%); 
    backdrop-filter: blur(25px); 
    border-top: 1px solid rgba(59,130,246,0.15); 
    padding: 8px 12px; 
    z-index: 1000; 
    box-shadow: 0 -8px 32px rgba(59,130,246,0.12);
}
.mobile-nav-grid { 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    max-width: 100%; 
}
.mobile-nav-item { 
    display: flex; 
    flex-direction: column; 
    align-items: center; 
    justify-content: center;
    padding: 10px 8px; 
    border-radius: 16px; 
    text-decoration: none; 
    color: #64748b; 
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
    cursor: pointer;
    min-width: 48px;
    position: relative;
    overflow: hidden;
}
.mobile-nav-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(59,130,246,0.1) 0%, rgba(99,102,241,0.08) 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
    border-radius: 16px;
}
.mobile-nav-item:hover::before, .mobile-nav-item.active::before { 
    opacity: 1;
}
.mobile-nav-item:hover, .mobile-nav-item.active { 
    color: #3b82f6; 
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 8px 20px rgba(59,130,246,0.2);
}
.mobile-nav-icon { 
    font-size: 22px; 
    margin-bottom: 4px; 
    transition: all 0.3s ease; 
    position: relative;
    z-index: 1;
}
.mobile-nav-text { 
    font-size: 10px; 
    font-weight: 600; 
    position: relative;
    z-index: 1;
    text-align: center;
    line-height: 1;
}
.mobile-nav-item:active {
    transform: translateY(-1px) scale(0.98);
}

.popup { 
    display: none; 
    position: fixed; 
    top: 0; 
    left: 0; 
    right: 0; 
    bottom: 0; 
    background: rgba(0,0,0,0.5); 
    z-index: 2000; 
    opacity: 0;
    transition: opacity 0.3s ease;
}
.popup.show { opacity: 1; }
.popup-content { 
    position: absolute; 
    bottom: 0; 
    left: 0; 
    right: 0; 
    background: white; 
    border-radius: 20px 20px 0 0; 
    padding: 2rem; 
    max-height: 80vh; 
    overflow-y: auto; 
    transform: translateY(100%);
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}
.popup.show .popup-content { transform: translateY(0); }
.popup-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
.popup-title { font-size: 20px; font-weight: 600; color: #1e293b; }
.popup-close { background: #f1f5f9; border: none; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; }
.popup-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }
.popup-item { 
    background: #f8fafc; 
    padding: 1rem; 
    border-radius: 12px; 
    text-align: center; 
    text-decoration: none; 
    color: #334155; 
    transition: all 0.2s; 
}
.popup-item:hover { background: #eff6ff; color: #3b82f6; transform: translateY(-2px); }
.popup-item-icon { font-size: 24px; margin-bottom: 0.5rem; }
.popup-item-text { font-size: 14px; font-weight: 500; }

@media (max-width: 768px) {
    .mobile-nav { display: block; }
}

@media (max-width: 480px) {
    .mobile-nav-item { 
        min-width: 44px;
        padding: 8px 6px;
    }
    .mobile-nav-text { font-size: 9px; }
    .mobile-nav-icon { font-size: 20px; }
}
</style>

<script>
function openPopup(type) {
    document.getElementById('popup-' + type).style.display = 'block';
    setTimeout(() => {
        document.getElementById('popup-' + type).classList.add('show');
    }, 10);
}

function closePopup(type) {
    document.getElementById('popup-' + type).classList.remove('show');
    setTimeout(() => {
        document.getElementById('popup-' + type).style.display = 'none';
    }, 300);
}

// Close popup when clicking outside
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('popup')) {
        const popupId = e.target.id.replace('popup-', '');
        closePopup(popupId);
    }
});
</script>

<!-- Mobile Bottom Navigation -->
<div class="mobile-nav" id="mobileNav">
    <div class="mobile-nav-grid">
        <a href="<?php echo $base_path; ?>dashboard.php" class="mobile-nav-item active">
            <div class="mobile-nav-icon">📊</div>
            <div class="mobile-nav-text">Dashboard</div>
        </a>
        <div class="mobile-nav-item" onclick="openPopup('users')">
            <div class="mobile-nav-icon">👥</div>
            <div class="mobile-nav-text">Users</div>
        </div>
        <div class="mobile-nav-item" onclick="openPopup('content')">
            <div class="mobile-nav-icon">📝</div>
            <div class="mobile-nav-text">Content</div>
        </div>
        <div class="mobile-nav-item" onclick="openPopup('system')">
            <div class="mobile-nav-icon">⚙️</div>
            <div class="mobile-nav-text">System</div>
        </div>
        <div class="mobile-nav-item" onclick="openPopup('security')">
            <div class="mobile-nav-icon">🔒</div>
            <div class="mobile-nav-text">Security</div>
        </div>
        <div class="mobile-nav-item" onclick="openPopup('profile')">
            <div class="mobile-nav-icon">👤</div>
            <div class="mobile-nav-text">Profile</div>
        </div>
    </div>
</div>

<!-- Popups -->
<div id="popup-users" class="popup">
    <div class="popup-content">
        <div class="popup-header">
            <div class="popup-title">User Management</div>
            <button class="popup-close" onclick="closePopup('users')">✕</button>
        </div>
        <div class="popup-grid">
            <a href="<?php echo $base_path; ?>admin-users/" class="popup-item">
                <div class="popup-item-icon">👨💼</div>
                <div class="popup-item-text">Admin Users</div>
            </a>
            <a href="<?php echo $base_path; ?>users/" class="popup-item">
                <div class="popup-item-icon">👥</div>
                <div class="popup-item-text">Website Users</div>
            </a>
            <a href="<?php echo $base_path; ?>team-members/" class="popup-item">
                <div class="popup-item-icon">👨💻</div>
                <div class="popup-item-text">Team Members</div>
            </a>
        </div>
    </div>
</div>

<div id="popup-content" class="popup">
    <div class="popup-content">
        <div class="popup-header">
            <div class="popup-title">Content Management</div>
            <button class="popup-close" onclick="closePopup('content')">✕</button>
        </div>
        <div class="popup-grid">
            <a href="<?php echo $base_path; ?>articles/" class="popup-item">
                <div class="popup-item-icon">📰</div>
                <div class="popup-item-text">Articles</div>
            </a>
            <a href="<?php echo $base_path; ?>events/" class="popup-item">
                <div class="popup-item-icon">📅</div>
                <div class="popup-item-text">Events</div>
            </a>
            <a href="<?php echo $base_path; ?>projects/" class="popup-item">
                <div class="popup-item-icon">💼</div>
                <div class="popup-item-text">Projects</div>
            </a>
            <a href="<?php echo $base_path; ?>services/" class="popup-item">
                <div class="popup-item-icon">⚙️</div>
                <div class="popup-item-text">Services</div>
            </a>
            <a href="<?php echo $base_path; ?>testimonials/" class="popup-item">
                <div class="popup-item-icon">⭐</div>
                <div class="popup-item-text">Testimonials</div>
            </a>
            <a href="<?php echo $base_path; ?>faqs/" class="popup-item">
                <div class="popup-item-icon">❓</div>
                <div class="popup-item-text">FAQs</div>
            </a>
        </div>
    </div>
</div>

<div id="popup-system" class="popup">
    <div class="popup-content">
        <div class="popup-header">
            <div class="popup-title">System Settings</div>
            <button class="popup-close" onclick="closePopup('system')">✕</button>
        </div>
        <div class="popup-grid">
            <a href="<?php echo $base_path; ?>partners/" class="popup-item">
                <div class="popup-item-icon">🤝</div>
                <div class="popup-item-text">Partners</div>
            </a>
            <a href="<?php echo $base_path; ?>partnership-requests/" class="popup-item">
                <div class="popup-item-icon">📋</div>
                <div class="popup-item-text">Partnership Requests</div>
            </a>
            <a href="<?php echo $base_path; ?>jobs/" class="popup-item">
                <div class="popup-item-icon">💼</div>
                <div class="popup-item-text">Job Posts</div>
            </a>
            <a href="<?php echo $base_path; ?>contacts/" class="popup-item">
                <div class="popup-item-icon">📞</div>
                <div class="popup-item-text">Contact Messages</div>
            </a>
            <a href="<?php echo $base_path; ?>newsletter/" class="popup-item">
                <div class="popup-item-icon">📧</div>
                <div class="popup-item-text">Newsletter</div>
            </a>
            <a href="<?php echo $base_path; ?>settings/" class="popup-item">
                <div class="popup-item-icon">🔧</div>
                <div class="popup-item-text">Site Settings</div>
            </a>
            <a href="<?php echo $base_path; ?>security/" class="popup-item">
                <div class="popup-item-icon">🔒</div>
                <div class="popup-item-text">Security</div>
            </a>
            <a href="<?php echo $base_path; ?>security/login-logs.php" class="popup-item">
                <div class="popup-item-icon">📋</div>
                <div class="popup-item-text">Login Logs</div>
            </a>
            <a href="<?php echo $base_path; ?>security/permissions.php" class="popup-item">
                <div class="popup-item-icon">🔑</div>
                <div class="popup-item-text">Permissions</div>
            </a>
        </div>
    </div>
</div>

<div id="popup-security" class="popup">
    <div class="popup-content">
        <div class="popup-header">
            <div class="popup-title">Security Management</div>
            <button class="popup-close" onclick="closePopup('security')">✕</button>
        </div>
        <div class="popup-grid">
            <a href="<?php echo $base_path; ?>security/" class="popup-item">
                <div class="popup-item-icon">🛡️</div>
                <div class="popup-item-text">Security Dashboard</div>
            </a>
            <a href="<?php echo $base_path; ?>security/login-logs.php" class="popup-item">
                <div class="popup-item-icon">📋</div>
                <div class="popup-item-text">Login Logs</div>
            </a>
            <a href="<?php echo $base_path; ?>security/permissions.php" class="popup-item">
                <div class="popup-item-icon">🔑</div>
                <div class="popup-item-text">Permissions</div>
            </a>
            <a href="<?php echo $base_path; ?>security/role-permissions.php" class="popup-item">
                <div class="popup-item-icon">👥</div>
                <div class="popup-item-text">Role Permissions</div>
            </a>
            <a href="<?php echo $base_path; ?>ai-training.php" class="popup-item">
                <div class="popup-item-icon">🤖</div>
                <div class="popup-item-text">AI Training</div>
            </a>
            <a href="<?php echo $base_path; ?>admin-users/" class="popup-item">
                <div class="popup-item-icon">👨‍💼</div>
                <div class="popup-item-text">Admin Users</div>
            </a>
        </div>
    </div>
</div>

<div id="popup-profile" class="popup">
    <div class="popup-content">
        <div class="popup-header">
            <div class="popup-title">Profile & Account</div>
            <button class="popup-close" onclick="closePopup('profile')">✕</button>
        </div>
        <div class="popup-grid">
            <a href="<?php echo $base_path; ?>profile.php" class="popup-item">
                <div class="popup-item-icon">👤</div>
                <div class="popup-item-text">My Profile</div>
            </a>
            <a href="<?php echo $base_path; ?>logout.php" class="popup-item">
                <div class="popup-item-icon">🚪</div>
                <div class="popup-item-text">Sign Out</div>
            </a>
        </div>
    </div>
</div>