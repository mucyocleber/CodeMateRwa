<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Add Team Member';
$db = new Database();

$errors = [];
$success = '';

if ($_POST) {
    $full_name = trim($_POST['full_name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    $github_url = trim($_POST['github_url'] ?? '');
    $linkedin_url = trim($_POST['linkedin_url'] ?? '');
    $twitter_url = trim($_POST['twitter_url'] ?? '');
    $portfolio_url = trim($_POST['portfolio_url'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    
    // Validation
    if (empty($full_name)) $errors[] = 'Full name is required';
    if (empty($position)) $errors[] = 'Position is required';
    
    // Handle avatar upload
    $avatar = '';
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
        // Check for upload errors
        if ($_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            switch ($_FILES['avatar']['error']) {
                case UPLOAD_ERR_INI_SIZE:
                case UPLOAD_ERR_FORM_SIZE:
                    $errors[] = 'File is too large';
                    break;
                case UPLOAD_ERR_PARTIAL:
                    $errors[] = 'File upload was interrupted';
                    break;
                case UPLOAD_ERR_NO_TMP_DIR:
                    $errors[] = 'Missing temporary upload directory';
                    break;
                case UPLOAD_ERR_CANT_WRITE:
                    $errors[] = 'Failed to write file to disk';
                    break;
                default:
                    $errors[] = 'Unknown upload error';
            }
        } else {
        $upload_dir = '../../uploads/team/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Check file size (10MB max)
        if ($_FILES['avatar']['size'] > 10 * 1024 * 1024) {
            $errors[] = 'File size must be less than 10MB';
            } else {
                $file_extension = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                
                if (in_array($file_extension, $allowed_extensions)) {
                    $avatar = uniqid() . '.' . $file_extension;
                    $upload_path = $upload_dir . $avatar;
                    
                    if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_path)) {
                        $errors[] = 'Failed to upload avatar. Directory: ' . $upload_dir . ' - Check permissions.';
                        $avatar = '';
                    } else {
                        // Set proper file permissions
                        chmod($upload_path, 0644);
                    }
                } else {
                    $errors[] = 'Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed';
                }
            }
        }
    }
    
    if (empty($errors)) {
        try {
            $db->query('INSERT INTO team_members (full_name, position, bio, avatar, skills, github_url, linkedin_url, twitter_url, portfolio_url, is_active, sort_order) VALUES (:full_name, :position, :bio, :avatar, :skills, :github_url, :linkedin_url, :twitter_url, :portfolio_url, :is_active, :sort_order)');
            $db->bind(':full_name', $full_name);
            $db->bind(':position', $position);
            $db->bind(':bio', $bio);
            $db->bind(':avatar', $avatar);
            $db->bind(':skills', $skills);
            $db->bind(':github_url', $github_url);
            $db->bind(':linkedin_url', $linkedin_url);
            $db->bind(':twitter_url', $twitter_url);
            $db->bind(':portfolio_url', $portfolio_url);
            $db->bind(':is_active', $is_active);
            $db->bind(':sort_order', $sort_order);
            
            if ($db->execute()) {
                header('Location: index.php?success=Team member added successfully');
                exit;
            } else {
                $errors[] = 'Failed to add team member';
            }
        } catch (Exception $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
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
                    <h1 class="text-2xl font-bold text-slate-900 mb-1">Add Team Member</h1>
                    <p class="text-slate-600">Add a new member to your team</p>
                </div>
                <a href="index.php" class="inline-flex items-center px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors font-medium text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Team
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            <div class="p-6">
                <?php if (!empty($errors)): ?>
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div class="flex">
                        <svg class="w-5 h-5 text-red-400 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h3 class="text-sm font-medium text-red-800 mb-2">Please fix the following errors:</h3>
                            <ul class="text-sm text-red-700 list-disc list-inside">
                                <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" class="space-y-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Basic Information -->
                        <div class="space-y-6">
                            <h3 class="text-lg font-semibold text-slate-900 border-b border-slate-200 pb-2">Basic Information</h3>
                            
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Full Name *</label>
                                <input type="text" name="full_name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" 
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Position *</label>
                                <input type="text" name="position" value="<?php echo htmlspecialchars($_POST['position'] ?? ''); ?>" 
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Bio</label>
                                <textarea name="bio" rows="4" 
                                          class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?php echo htmlspecialchars($_POST['bio'] ?? ''); ?></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Skills (comma separated)</label>
                                <input type="text" name="skills" value="<?php echo htmlspecialchars($_POST['skills'] ?? ''); ?>" 
                                       placeholder="PHP, JavaScript, React, Node.js"
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <!-- Avatar & Settings -->
                        <div class="space-y-6">
                            <h3 class="text-lg font-semibold text-slate-900 border-b border-slate-200 pb-2">Avatar & Settings</h3>
                            
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Avatar</label>
                                <div class="flex items-center space-x-4">
                                    <div id="avatarPreview" class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center border-2 border-dashed border-slate-300">
                                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <input type="file" name="avatar" id="avatarInput" accept="image/*" 
                                               class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                        <p class="text-xs text-slate-500 mt-1">JPG, JPEG, PNG, GIF up to 10MB</p>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Sort Order</label>
                                <input type="number" name="sort_order" value="<?php echo htmlspecialchars($_POST['sort_order'] ?? '0'); ?>" 
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <p class="text-xs text-slate-500 mt-1">Lower numbers appear first</p>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" <?php echo !isset($_POST) || isset($_POST['is_active']) ? 'checked' : ''; ?> 
                                       class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                                <label for="is_active" class="ml-2 text-sm font-medium text-slate-700">Active Member</label>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="border-t border-slate-200 pt-6">
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">Social Links</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">GitHub URL</label>
                                <input type="url" name="github_url" value="<?php echo htmlspecialchars($_POST['github_url'] ?? ''); ?>" 
                                       placeholder="https://github.com/username"
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">LinkedIn URL</label>
                                <input type="url" name="linkedin_url" value="<?php echo htmlspecialchars($_POST['linkedin_url'] ?? ''); ?>" 
                                       placeholder="https://linkedin.com/in/username"
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Twitter URL</label>
                                <input type="url" name="twitter_url" value="<?php echo htmlspecialchars($_POST['twitter_url'] ?? ''); ?>" 
                                       placeholder="https://twitter.com/username"
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Portfolio URL</label>
                                <input type="url" name="portfolio_url" value="<?php echo htmlspecialchars($_POST['portfolio_url'] ?? ''); ?>" 
                                       placeholder="https://portfolio.com"
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="border-t border-slate-200 pt-6 flex gap-3">
                        <button type="submit" class="inline-flex items-center px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add Team Member
                        </button>
                        <a href="index.php" class="inline-flex items-center px-6 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors font-medium">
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
.content-area { max-width: 1200px; margin: 0 auto; }

@media (max-width: 768px) {
    .main-content { padding: 0.5rem; }
    .content-area { padding: 0 0.5rem; }
    .p-6 { padding: 1.25rem !important; }
    .text-2xl { font-size: 1.25rem !important; }
    .grid { gap: 0.75rem !important; }
}
</style>

<script>
document.getElementById('avatarInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('avatarPreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="w-full h-full object-cover rounded-full">`;
        };
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = `<svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>`;
    }
});
</script>

<?php include '../includes/footer.php'; ?>