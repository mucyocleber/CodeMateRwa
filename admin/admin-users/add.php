<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Add Admin User';
$db = new Database();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $status = $_POST['status'];
    
    if (empty($full_name) || empty($email) || empty($username) || empty($password) || empty($role)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Check if email or username already exists
        $db->query('SELECT id FROM admin_users WHERE email = :email OR username = :username');
        $db->bind(':email', $email);
        $db->bind(':username', $username);
        if ($db->single()) {
            $error = 'Email or username already exists.';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            

            
            if (!$error) {
                $db->query('INSERT INTO admin_users (full_name, email, username, password, role, status) 
                           VALUES (:full_name, :email, :username, :password, :role, :status)');
                $db->bind(':full_name', $full_name);
                $db->bind(':email', $email);
                $db->bind(':username', $username);
                $db->bind(':password', $hashed_password);
                $db->bind(':role', $role);
                $db->bind(':status', $status);
                
                if ($db->execute()) {
                    $success = 'Admin user created successfully!';
                    // Clear form data after success
                    $_POST = array();
                } else {
                    $error = 'Failed to create admin user. Please try again.';
                }
            }
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="main-content">
    <div class="content-area">
        <!-- Page Header -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 mb-1">Add New Admin User</h1>
                    <p class="text-slate-600">Create a new administrator account</p>
                </div>
                <a href="index.php" class="inline-flex items-center px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors font-medium text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Admin Users
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            <div class="p-6">
                <form method="POST" enctype="multipart/form-data" class="space-y-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Full Name -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Full Name *</label>
                            <input type="text" name="full_name" required 
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Enter full name">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Email Address *</label>
                            <input type="email" name="email" required 
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="admin@example.com">
                        </div>

                        <!-- Username -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Username *</label>
                            <input type="text" name="username" required 
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Enter username">
                        </div>

                        <!-- Password -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Password *</label>
                            <input type="password" name="password" required 
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Enter secure password">
                        </div>

                        <!-- Role -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Role *</label>
                            <select name="role" required
                                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select Role</option>
                                <option value="moderator">Moderator</option>
                                <option value="admin">Admin</option>
                                <?php if (isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'super_admin'): ?>
                                <option value="super_admin">Super Admin</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                            <select name="status" 
                                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                                <option value="locked">Locked</option>
                            </select>
                        </div>


                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex gap-4 pt-6 border-t border-slate-200">
                        <button type="submit" 
                                class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                            Create Admin User
                        </button>
                        <a href="index.php" 
                           class="px-6 py-3 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors font-medium">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.main-content { background-color: #f8fafc; min-height: 100vh; padding: 0.75rem; }
.content-area { max-width: 1000px; margin: 0 auto; }

@media (max-width: 768px) {
    .main-content { padding: 0.5rem; }
    .content-area { padding: 0 0.5rem; }
    .bg-white { margin: 0.25rem 0; }
    .p-6 { padding: 1.25rem !important; }
    .text-2xl { font-size: 1.25rem !important; }
    .grid { gap: 0.75rem !important; }
    .space-y-6 > * + * { margin-top: 1rem !important; }
    .lg\:col-span-2 { grid-column: span 1 !important; }
}

@media (max-width: 480px) {
    .main-content { padding: 0.375rem; }
    .p-6 { padding: 1rem !important; }
    .px-4 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
    .py-3 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
    .text-sm { font-size: 0.75rem !important; }
}

@media (max-width: 360px) {
    .p-6 { padding: 0.75rem !important; }
    .gap-6 { gap: 0.5rem !important; }
    .px-6 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
    .py-3 { padding-top: 0.375rem !important; padding-bottom: 0.375rem !important; }
}

/* Notification styles */
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1000;
    max-width: 400px;
    padding: 1rem;
    border-radius: 0.5rem;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    transform: translateX(100%);
    transition: transform 0.3s ease;
}

.notification.show {
    transform: translateX(0);
}

.notification.success {
    background-color: #10b981;
    color: white;
}

.notification.error {
    background-color: #ef4444;
    color: white;
}

@media (max-width: 480px) {
    .notification {
        top: 10px;
        right: 10px;
        left: 10px;
        max-width: none;
        transform: translateY(-100%);
    }
    .notification.show {
        transform: translateY(0);
    }
}
</style>

<script>
// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const role = document.querySelector('select[name="role"]').value;
    if (!role) {
        e.preventDefault();
        showNotification('Please select a role', 'error');
        return false;
    }
});

// Show notification popup
function showNotification(message, type = 'success') {
    // Remove any existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(n => n.remove());
    
    const notification = document.createElement('div');
    notification.className = `notification ${type} show`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        max-width: 400px;
        padding: 1rem;
        border-radius: 0.5rem;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        transform: translateX(0);
        transition: all 0.3s ease;
        ${type === 'success' ? 'background-color: #10b981; color: white;' : 'background-color: #ef4444; color: white;'}
    `;
    
    notification.innerHTML = `
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center;">
                <svg style="width: 20px; height: 20px; margin-right: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    ${type === 'success' ? 
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>' :
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>'
                    }
                </svg>
                <span>${message}</span>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" style="margin-left: 16px; background: none; border: none; color: inherit; cursor: pointer;">
                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

// Check for success/error messages when page loads
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($success): ?>
    setTimeout(() => {
        showNotification('<?php echo addslashes($success); ?>', 'success');
    }, 500);
    <?php endif; ?>
    <?php if ($error): ?>
    setTimeout(() => {
        showNotification('<?php echo addslashes($error); ?>', 'error');
    }, 500);
    <?php endif; ?>
});
</script>

<?php include '../includes/footer.php'; ?>