<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Edit Admin User';
$db = new Database();

$error = '';
$success = '';
$admin_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$admin_id) {
    header('Location: index.php');
    exit;
}

// Get admin user data
$db->query('SELECT * FROM admin_users WHERE id = :id');
$db->bind(':id', $admin_id);
$admin = $db->single();

if (!$admin) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $role = $_POST['role'];
    $status = $_POST['status'];
    
    if (empty($full_name) || empty($email) || empty($username)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Check if email or username already exists (excluding current user)
        $db->query('SELECT id FROM admin_users WHERE (email = :email OR username = :username) AND id != :id');
        $db->bind(':email', $email);
        $db->bind(':username', $username);
        $db->bind(':id', $admin_id);
        if ($db->single()) {
            $error = 'Email or username already exists.';
        } else {
            // Handle avatar upload
            $avatar = $admin['avatar']; // Keep existing avatar by default
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = '../../uploads/avatars/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $file_extension = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                
                if (in_array($file_extension, $allowed_extensions)) {
                    // Delete old avatar if exists
                    if ($admin['avatar'] && file_exists($upload_dir . $admin['avatar'])) {
                        unlink($upload_dir . $admin['avatar']);
                    }
                    
                    $avatar = uniqid() . '.' . $file_extension;
                    $upload_path = $upload_dir . $avatar;
                    
                    if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_path)) {
                        $error = 'Failed to upload avatar.';
                    }
                } else {
                    $error = 'Invalid image format. Please use JPG, PNG, or GIF.';
                }
            }
            
            if (!$error) {
                // Handle password update
                $password_update = '';
                $password_params = [];
                
                if (!empty($new_password)) {
                    if (empty($current_password)) {
                        $error = 'Current password is required to set new password.';
                    } elseif (!password_verify($current_password, $admin['password'])) {
                        $error = 'Current password is incorrect.';
                    } else {
                        $password_update = ', password = :password';
                        $password_params[':password'] = password_hash($new_password, PASSWORD_DEFAULT);
                    }
                }
                
                if (!$error) {
                    $sql = 'UPDATE admin_users SET full_name = :full_name, email = :email, username = :username, 
                           role = :role, status = :status' . $password_update . ' WHERE id = :id';
                    
                    $db->query($sql);
                    $db->bind(':full_name', $full_name);
                    $db->bind(':email', $email);
                    $db->bind(':username', $username);
                    $db->bind(':role', $role);
                    $db->bind(':status', $status);
                    $db->bind(':id', $admin_id);
                    
                    // Bind password parameter if updating
                    foreach ($password_params as $key => $value) {
                        $db->bind($key, $value);
                    }
                    
                    if ($db->execute()) {
                        $success = 'Admin user updated successfully!';
                        // Refresh admin data
                        $db->query('SELECT * FROM admin_users WHERE id = :id');
                        $db->bind(':id', $admin_id);
                        $admin = $db->single();
                    } else {
                        $error = 'Failed to update admin user. Please try again.';
                    }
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
                    <h1 class="text-2xl font-bold text-slate-900 mb-1">Edit Admin User</h1>
                    <p class="text-slate-600">Update administrator account details</p>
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
                    <div class="space-y-6">
                        <!-- Basic Information -->
                        <div class="bg-slate-50 border border-slate-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-slate-900 mb-4">Basic Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Full Name -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Full Name *</label>
                                    <input type="text" name="full_name" required value="<?php echo htmlspecialchars($admin['full_name']); ?>"
                                           class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                           placeholder="Enter full name">
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Email Address *</label>
                                    <input type="email" name="email" required value="<?php echo htmlspecialchars($admin['email']); ?>"
                                           class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                           placeholder="admin@example.com">
                                </div>

                                <!-- Username -->
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Username *</label>
                                    <input type="text" name="username" required value="<?php echo htmlspecialchars($admin['username']); ?>"
                                           class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                           placeholder="Enter username">
                                </div>
                            </div>
                        </div>

                        <!-- Permissions & Access -->
                        <div class="bg-slate-50 border border-slate-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-slate-900 mb-4">Permissions & Access</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Role -->
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Role</label>
                                    <select name="role" 
                                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="super_admin" <?php echo $admin['role'] === 'super_admin' ? 'selected' : ''; ?>>Super Admin</option>
                                        <option value="admin" <?php echo $admin['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                        <option value="moderator" <?php echo $admin['role'] === 'moderator' ? 'selected' : ''; ?>>Moderator</option>
                                    </select>
                                </div>

                                <!-- Status -->
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                                    <select name="status" 
                                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="active" <?php echo $admin['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo $admin['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                        <option value="suspended" <?php echo $admin['status'] === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                                        <option value="locked" <?php echo $admin['status'] === 'locked' ? 'selected' : ''; ?>>Locked</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Password Management -->
                        <div class="bg-slate-50 border border-slate-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-slate-900 mb-4">Password Management</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Current Password -->
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Current Password</label>
                                    <div class="relative">
                                        <input type="password" name="current_password" id="currentPassword"
                                               class="w-full px-4 py-3 pr-12 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                               placeholder="Enter current password">
                                        <button type="button" onclick="togglePassword('currentPassword', 'currentPasswordIcon')" 
                                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                            <svg id="currentPasswordIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">Required to change password</p>
                                </div>

                                <!-- New Password -->
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">New Password</label>
                                    <div class="relative">
                                        <input type="password" name="new_password" id="newPassword"
                                               class="w-full px-4 py-3 pr-12 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                               placeholder="Enter new password">
                                        <button type="button" onclick="togglePassword('newPassword', 'newPasswordIcon')" 
                                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                            <svg id="newPasswordIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">Leave empty to keep current</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex gap-4 pt-6 border-t border-slate-200">
                        <button type="submit" 
                                class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                            Update Admin User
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


// Toggle password visibility
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = `
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
        `;
    } else {
        input.type = 'password';
        icon.innerHTML = `
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
        `;
    }
}

// Show notification popup
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    ${type === 'success' ? 
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>' :
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>'
                    }
                </svg>
                <span>${message}</span>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    `;
    
    document.body.appendChild(notification);
    setTimeout(() => notification.classList.add('show'), 100);
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}

// Check for success/error messages
<?php if ($success): ?>
showNotification('<?php echo addslashes($success); ?>', 'success');
<?php endif; ?>
<?php if ($error): ?>
showNotification('<?php echo addslashes($error); ?>', 'error');
<?php endif; ?>
</script>

<?php include '../includes/footer.php'; ?>