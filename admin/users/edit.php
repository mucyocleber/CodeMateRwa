<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Edit User';
$db = new Database();

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';
$success = '';

if (!$user_id) {
    header('Location: index.php?error=invalid_id');
    exit;
}

// Get user data
try {
    $db->query('SELECT * FROM users WHERE id = :id');
    $db->bind(':id', $user_id);
    $user = $db->single();
    
    if (!$user) {
        header('Location: index.php?error=user_not_found');
        exit;
    }
} catch (Exception $e) {
    header('Location: index.php?error=database_error');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'];
    $status = $_POST['status'];
    
    if (empty($role) || empty($status)) {
        $error = 'Please select role and status.';
    } else {
        try {
                // Update only administrative fields
                $db->query('UPDATE users SET role = :role, status = :status, updated_at = CURRENT_TIMESTAMP WHERE id = :id');
                $db->bind(':role', $role);
                $db->bind(':status', $status);
                $db->bind(':id', $user_id);
                
                if ($db->execute()) {
                    $success = 'User updated successfully!';
                    // Refresh user data
                    $db->query('SELECT * FROM users WHERE id = :id');
                    $db->bind(':id', $user_id);
                    $user = $db->single();
                } else {
                    $error = 'Failed to update user. Please try again.';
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
                    <h1 class="text-2xl font-bold text-slate-900 mb-1">Edit User</h1>
                    <p class="text-slate-600">Update user information and settings</p>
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
                <form method="POST" class="space-y-6">
                    <!-- User Information (Read-Only) -->
                    <div class="bg-slate-50 rounded-lg p-4 mb-6">
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">User Information</h3>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Full Name</label>
                                <div class="w-full px-4 py-3 bg-gray-100 border border-slate-300 rounded-lg text-slate-600">
                                    <?php echo htmlspecialchars($user['full_name']); ?>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Username</label>
                                <div class="w-full px-4 py-3 bg-gray-100 border border-slate-300 rounded-lg text-slate-600">
                                    <?php echo htmlspecialchars($user['username']); ?>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                                <div class="w-full px-4 py-3 bg-gray-100 border border-slate-300 rounded-lg text-slate-600">
                                    <?php echo htmlspecialchars($user['email']); ?>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Joined Date</label>
                                <div class="w-full px-4 py-3 bg-gray-100 border border-slate-300 rounded-lg text-slate-600">
                                    <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                </div>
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
                                    <option value="member" <?php echo $user['role'] === 'member' ? 'selected' : ''; ?>>Member</option>
                                    <option value="partner" <?php echo $user['role'] === 'partner' ? 'selected' : ''; ?>>Partner</option>
                                    <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                                <select name="status" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="active" <?php echo $user['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="pending" <?php echo $user['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="suspended" <?php echo $user['status'] === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Experience Level</label>
                                <select name="experience_level" class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="beginner" <?php echo $user['experience_level'] === 'beginner' ? 'selected' : ''; ?>>Beginner</option>
                                    <option value="intermediate" <?php echo $user['experience_level'] === 'intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                                    <option value="advanced" <?php echo $user['experience_level'] === 'advanced' ? 'selected' : ''; ?>>Advanced</option>
                                    <option value="expert" <?php echo $user['experience_level'] === 'expert' ? 'selected' : ''; ?>>Expert</option>
                                </select>
                            </div>
                        </div>
                    </div>



                    <!-- Submit Buttons -->
                    <div class="flex gap-4 pt-6 border-t border-slate-200">
                        <button type="submit" 
                                class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                            Update User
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

@media (max-width: 480px) {
    .main-content { padding: 0.375rem; }
    .p-6 { padding: 1rem !important; }
    .px-4 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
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