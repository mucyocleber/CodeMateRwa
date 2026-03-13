        </div>
    </div>

<!-- Mobile Bottom Navigation -->
<div class="mobile-nav" id="mobileNav">
    <div class="mobile-nav-grid">
        <?php 
        $current_dir = basename(dirname($_SERVER['PHP_SELF']));
        $base_path = ($current_dir == 'admin') ? '' : '../';
        ?>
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
            <a href="<?php echo $base_path; ?>users/" class="popup-item">
                <div class="popup-item-icon">👁️</div>
                <div class="popup-item-text">View Users</div>
            </a>
            <a href="<?php echo $base_path; ?>users/add.php" class="popup-item">
                <div class="popup-item-icon">➕</div>
                <div class="popup-item-text">Add User</div>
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
            <a href="<?php echo $base_path; ?>settings/" class="popup-item">
                <div class="popup-item-icon">⚙️</div>
                <div class="popup-item-text">Settings</div>
            </a>
            <a href="<?php echo $base_path; ?>logs/" class="popup-item">
                <div class="popup-item-icon">📋</div>
                <div class="popup-item-text">Logs</div>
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

<script>
function toggleDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('show');
}

function toggleNotifications() {
    const dropdown = document.getElementById('notificationDropdown');
    dropdown.classList.toggle('show');
    if (dropdown.classList.contains('show')) {
        loadNotifications();
    }
}

function loadNotifications() {
    const list = document.getElementById('notificationList');
    if (!list) return; // Exit if notification elements don't exist on this page
    
    fetch('api/notifications.php')
        .then(response => response.json())
        .then(data => {
            if (data.length === 0) {
                list.innerHTML = '<div style="padding: 2rem; text-align: center; color: #64748b;">No new notifications</div>';
            } else {
                list.innerHTML = data.map(notif => `
                    <div class="notification-item ${notif.is_read ? '' : 'unread'}" onclick="markAsRead(${notif.id})">
                        <div class="notification-icon">${getNotificationIcon(notif.type)}</div>
                        <div class="notification-content">
                            <div class="notification-title">${notif.title}</div>
                            <div class="notification-time">${notif.time_ago}</div>
                        </div>
                    </div>
                `).join('');
            }
            updateNotificationBadge();
        })
        .catch(err => console.error('Failed to load notifications:', err));
}

function updateNotificationBadge() {
    const badge = document.getElementById('notificationBadge');
    if (!badge) return; // Exit if badge element doesn't exist on this page
    
    const unreadCount = document.querySelectorAll('.notification-item.unread').length;
    if (unreadCount > 0) {
        badge.textContent = unreadCount;
        badge.style.display = 'flex';
    } else {
        badge.style.display = 'none';
    }
}

function markAsRead(id) {
    fetch('api/mark_notification_read.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id: id})
    })
    .then(() => loadNotifications());
}

function getNotificationIcon(type) {
    const icons = {
        'user_register': '👤',
        'subscriber': '📧',
        'application': '📋',
        'contact': '💬',
        'system': '⚙️',
        'security': '🔒'
    };
    return icons[type] || '📢';
}

function markAllRead() {
    fetch('api/mark_all_notifications_read.php', { method: 'POST' })
        .then(() => loadNotifications());
}

function openPopup(type) {
    const popup = document.getElementById('popup-' + type);
    popup.style.display = 'block';
    setTimeout(() => popup.classList.add('show'), 10);
}

function closePopup(type) {
    const popup = document.getElementById('popup-' + type);
    popup.classList.remove('show');
    setTimeout(() => popup.style.display = 'none', 400);
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('.user-dropdown')) {
        const userDropdown = document.getElementById('userDropdown');
        if (userDropdown) userDropdown.classList.remove('show');
    }
    if (!e.target.closest('.notification-wrapper')) {
        const notificationDropdown = document.getElementById('notificationDropdown');
        if (notificationDropdown) notificationDropdown.classList.remove('show');
    }
});

document.querySelectorAll('.popup').forEach(popup => {
    popup.addEventListener('click', function(e) {
        if (e.target === this) {
            const popupId = this.id.replace('popup-', '');
            closePopup(popupId);
        }
    });
});

window.addEventListener('load', () => {
    document.querySelectorAll('[style*="font-size: 1.8rem"]').forEach(stat => {
        const finalValue = stat.textContent;
        stat.textContent = '0';
        animateValue(stat, 0, parseInt(finalValue), 1500);
    });
    if (typeof loadNotifications === 'function') {
        loadNotifications();
    }
    
    // Real-time user info update
    function updateUserInfo() {
        const currentDir = window.location.pathname.includes('/users/') ? '../' : '';
        fetch(currentDir + 'api/get_user_info.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const userName = document.querySelector('.user-trigger div:nth-child(2) div:first-child');
                    const userRole = document.querySelector('.user-trigger div:nth-child(2) div:last-child');
                    const userAvatar = document.querySelector('.user-trigger div:first-child');
                    
                    if (userName) userName.textContent = data.full_name || data.username;
                    if (userRole) userRole.textContent = data.role.charAt(0).toUpperCase() + data.role.slice(1);
                    if (userAvatar) userAvatar.textContent = data.username.substring(0, 2).toUpperCase();
                }
            })
            .catch(() => {});
    }
    
    setInterval(updateUserInfo, 10000);
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) updateUserInfo();
    });
});

function animateValue(element, start, end, duration) {
    const startTime = performance.now();
    function update(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const current = start + (end - start) * progress;
        element.textContent = Math.floor(current);
        if (progress < 1) requestAnimationFrame(update);
    }
    requestAnimationFrame(update);
}
</script>

</body>
</html>