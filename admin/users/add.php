<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Add New User';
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
    $bio = trim($_POST['bio']);
    $skills = trim($_POST['skills']);
    $location = trim($_POST['location']);
    $phone = trim($_POST['phone']);
    $experience_level = $_POST['experience_level'];
    $github_url = trim($_POST['github_url']);
    $linkedin_url = trim($_POST['linkedin_url']);
    $website_url = trim($_POST['website_url']);
    
    if (empty($full_name) || empty($email) || empty($username) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Check if email or username already exists
        try {
            $db->query('SELECT id FROM users WHERE email = :email OR username = :username');
            $db->bind(':email', $email);
            $db->bind(':username', $username);
            if ($db->single()) {
                $error = 'Email or username already exists.';
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Handle avatar upload
                $avatar = '';
                if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = '../../uploads/avatars/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    $file_extension = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
                    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                    
                    if (in_array($file_extension, $allowed_extensions)) {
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
                    $db->query('INSERT INTO users (full_name, email, username, password, role, status, avatar, bio, skills, location, phone, experience_level, github_url, linkedin_url, website_url) VALUES (:full_name, :email, :username, :password, :role, :status, :avatar, :bio, :skills, :location, :phone, :experience_level, :github_url, :linkedin_url, :website_url)');
                    $db->bind(':full_name', $full_name);
                    $db->bind(':email', $email);
                    $db->bind(':username', $username);
                    $db->bind(':password', $hashed_password);
                    $db->bind(':role', $role);
                    $db->bind(':status', $status);
                    $db->bind(':avatar', $avatar);
                    $db->bind(':bio', $bio);
                    $db->bind(':skills', $skills);
                    $db->bind(':location', $location);
                    $db->bind(':phone', $phone);
                    $db->bind(':experience_level', $experience_level);
                    $db->bind(':github_url', $github_url);
                    $db->bind(':linkedin_url', $linkedin_url);
                    $db->bind(':website_url', $website_url);
                    
                    if ($db->execute()) {
                        $success = 'User created successfully!';
                        $_POST = array(); // Clear form
                    } else {
                        $error = 'Failed to create user. Please try again.';
                    }
                }
            }
        } catch (Exception $e) {
            $error = 'Database error occurred.';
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
                    <h1 class="text-2xl font-bold text-slate-900 mb-1">Add New User</h1>
                    <p class="text-slate-600">Create a new user account</p>
                </div>
                <a href="index.php" class="inline-flex items-center px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors font-medium text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Users
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            <div class="p-6">
                <form method="POST" enctype="multipart/form-data" class="space-y-6">
                    <!-- Basic Information Section -->
                    <div class="bg-slate-50 rounded-lg p-4 mb-6">
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">Basic Information</h3>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Full Name *</label>
                                <input type="text" name="full_name" required value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>"
                                       class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Username *</label>
                                <input type="text" name="username" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                                       class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Email Address *</label>
                                <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                       class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Password *</label>
                                <input type="password" name="password" required
                                       class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Phone</label>
                                <input type="tel" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                                       class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Avatar</label>
                                <input type="file" name="avatar" accept="image/*"
                                       class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- Account Settings Section -->
                    <div class="bg-slate-50 rounded-lg p-4 mb-6">
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">Account Settings</h3>
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Role</label>
                                <select name="role" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="member" <?php echo ($_POST['role'] ?? '') === 'member' ? 'selected' : ''; ?>>Member</option>
                                    <option value="partner" <?php echo ($_POST['role'] ?? '') === 'partner' ? 'selected' : ''; ?>>Partner</option>
                                    <option value="admin" <?php echo ($_POST['role'] ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                                <select name="status" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="active" <?php echo ($_POST['status'] ?? '') === 'active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="pending" <?php echo ($_POST['status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="suspended" <?php echo ($_POST['status'] ?? '') === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Experience Level</label>
                                <select name="experience_level" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="beginner" <?php echo ($_POST['experience_level'] ?? '') === 'beginner' ? 'selected' : ''; ?>>Beginner</option>
                                    <option value="intermediate" <?php echo ($_POST['experience_level'] ?? '') === 'intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                                    <option value="advanced" <?php echo ($_POST['experience_level'] ?? '') === 'advanced' ? 'selected' : ''; ?>>Advanced</option>
                                    <option value="expert" <?php echo ($_POST['experience_level'] ?? '') === 'expert' ? 'selected' : ''; ?>>Expert</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Information Section -->
                    <div class="bg-slate-50 rounded-lg p-4 mb-6">
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">Profile Information</h3>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Location</label>
                                <input type="text" name="location" value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>"
                                       class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Skills</label>
                                <input type="text" name="skills" value="<?php echo htmlspecialchars($_POST['skills'] ?? ''); ?>"
                                       placeholder="Comma-separated skills"
                                       class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">GitHub URL</label>
                                <input type="url" name="github_url" value="<?php echo htmlspecialchars($_POST['github_url'] ?? ''); ?>"
                                       class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">LinkedIn URL</label>
                                <input type="url" name="linkedin_url" value="<?php echo htmlspecialchars($_POST['linkedin_url'] ?? ''); ?>"
                                       class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="lg:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 mb-2">Website URL</label>
                                <input type="url" name="website_url" value="<?php echo htmlspecialchars($_POST['website_url'] ?? ''); ?>"
                                       class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="lg:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 mb-2">Bio</label>
                                <textarea name="bio" rows="4"
                                          class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                          placeholder="Brief description about the user..."><?php echo htmlspecialchars($_POST['bio'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex gap-4 pt-6 border-t border-slate-200">
                        <button type="submit" 
                                class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                            Create User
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
    .p-6 { padding: 1.25rem !important; }
    .text-2xl { font-size: 1.25rem !important; }
    .lg\:col-span-2 { grid-column: span 1 !important; }
}
</style>

<script>
// Show notification popup
function showNotification(message, type = 'success') {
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