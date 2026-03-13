<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Edit Testimonial';
$db = new Database();

$id = (int)($_GET['id'] ?? 0);
$errors = [];

// Get testimonial
$db->query('SELECT * FROM testimonials WHERE id = :id');
$db->bind(':id', $id);
$testimonial = $db->single();

if (!$testimonial) {
    header('Location: index.php?error=Testimonial not found');
    exit;
}

// Get projects and services for dropdowns
$db->query('SELECT id, title FROM portfolio_projects ORDER BY title');
$projects = $db->resultSet();

$db->query('SELECT id, name FROM services ORDER BY name');
$services = $db->resultSet();

if ($_POST) {
    $client_name = trim($_POST['client_name'] ?? '');
    $client_position = trim($_POST['client_position'] ?? '');
    $client_company = trim($_POST['client_company'] ?? '');
    $testimonial_text = trim($_POST['testimonial'] ?? '');
    $rating = (int)($_POST['rating'] ?? 5);
    $project_id = $_POST['project_id'] ?: null;
    $service_id = $_POST['service_id'] ?: null;
    $status = $_POST['status'] ?? 'pending';
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    // Validation
    if (empty($client_name)) $errors[] = 'Client name is required';
    if (empty($testimonial_text)) $errors[] = 'Testimonial text is required';
    if ($rating < 1 || $rating > 5) $errors[] = 'Rating must be between 1 and 5';
    
    // Handle avatar upload
    $avatar = $testimonial['client_avatar']; // Keep existing by default
    if (isset($_FILES['client_avatar']) && $_FILES['client_avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['client_avatar']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../../uploads/testimonials/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            if ($_FILES['client_avatar']['size'] <= 5 * 1024 * 1024) {
                $file_extension = strtolower(pathinfo($_FILES['client_avatar']['name'], PATHINFO_EXTENSION));
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                
                if (in_array($file_extension, $allowed_extensions)) {
                    // Delete old avatar if exists
                    if ($testimonial['client_avatar'] && file_exists($upload_dir . $testimonial['client_avatar'])) {
                        unlink($upload_dir . $testimonial['client_avatar']);
                    }
                    
                    $avatar = uniqid() . '.' . $file_extension;
                    $upload_path = $upload_dir . $avatar;
                    
                    if (!move_uploaded_file($_FILES['client_avatar']['tmp_name'], $upload_path)) {
                        $errors[] = 'Failed to upload avatar';
                        $avatar = $testimonial['client_avatar']; // Revert to old avatar
                    } else {
                        chmod($upload_path, 0644);
                    }
                } else {
                    $errors[] = 'Invalid image type';
                }
            } else {
                $errors[] = 'Avatar size must be less than 5MB';
            }
        }
    }
    
    if (empty($errors)) {
        try {
            $db->query('UPDATE testimonials SET client_name = :client_name, client_position = :client_position, client_company = :client_company, client_avatar = :client_avatar, testimonial = :testimonial, rating = :rating, project_id = :project_id, service_id = :service_id, status = :status, is_featured = :is_featured WHERE id = :id');
            $db->bind(':client_name', $client_name);
            $db->bind(':client_position', $client_position);
            $db->bind(':client_company', $client_company);
            $db->bind(':client_avatar', $avatar);
            $db->bind(':testimonial', $testimonial_text);
            $db->bind(':rating', $rating);
            $db->bind(':project_id', $project_id);
            $db->bind(':service_id', $service_id);
            $db->bind(':status', $status);
            $db->bind(':is_featured', $is_featured);
            $db->bind(':id', $id);
            
            if ($db->execute()) {
                header('Location: index.php?success=Testimonial updated successfully');
                exit;
            } else {
                $errors[] = 'Failed to update testimonial';
            }
        } catch (Exception $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
} else {
    // Pre-fill form with existing data
    $_POST = $testimonial;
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
                    <h1 class="text-2xl font-bold text-slate-900 mb-1">Edit Testimonial</h1>
                    <p class="text-slate-600">Update testimonial from <?php echo htmlspecialchars($testimonial['client_name']); ?></p>
                </div>
                <a href="index.php" class="inline-flex items-center px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors font-medium text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Testimonials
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
                    <!-- Client Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Client Name *</label>
                            <input type="text" name="client_name" value="<?php echo htmlspecialchars($_POST['client_name'] ?? ''); ?>" 
                                   class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Client Position</label>
                            <input type="text" name="client_position" value="<?php echo htmlspecialchars($_POST['client_position'] ?? ''); ?>" 
                                   placeholder="e.g., CEO, Project Manager"
                                   class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Client Company</label>
                            <input type="text" name="client_company" value="<?php echo htmlspecialchars($_POST['client_company'] ?? ''); ?>" 
                                   class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Rating *</label>
                            <select name="rating" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                <option value="5" <?php echo ($_POST['rating'] ?? 5) == 5 ? 'selected' : ''; ?>>5 Stars - Excellent</option>
                                <option value="4" <?php echo ($_POST['rating'] ?? 5) == 4 ? 'selected' : ''; ?>>4 Stars - Very Good</option>
                                <option value="3" <?php echo ($_POST['rating'] ?? 5) == 3 ? 'selected' : ''; ?>>3 Stars - Good</option>
                                <option value="2" <?php echo ($_POST['rating'] ?? 5) == 2 ? 'selected' : ''; ?>>2 Stars - Fair</option>
                                <option value="1" <?php echo ($_POST['rating'] ?? 5) == 1 ? 'selected' : ''; ?>>1 Star - Poor</option>
                            </select>
                        </div>
                    </div>

                    <!-- Avatar Upload -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Client Avatar</label>
                        <div class="flex items-center space-x-4">
                            <div id="avatarPreview" class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center border-2 border-dashed border-slate-300 overflow-hidden">
                                <?php if ($testimonial['client_avatar']): ?>
                                <img src="../../uploads/testimonials/<?php echo $testimonial['client_avatar']; ?>" alt="Current Avatar" class="w-full h-full object-cover">
                                <?php else: ?>
                                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1">
                                <input type="file" name="client_avatar" id="avatarInput" accept="image/*" 
                                       class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                <p class="text-xs text-slate-500 mt-1">Leave empty to keep current. JPG, JPEG, PNG, GIF, WEBP up to 5MB</p>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial Text -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Testimonial *</label>
                        <textarea name="testimonial" rows="6" 
                                  placeholder="Enter the client's testimonial..."
                                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required><?php echo htmlspecialchars($_POST['testimonial'] ?? ''); ?></textarea>
                    </div>

                    <!-- Related Project/Service -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Related Project</label>
                            <select name="project_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select Project (Optional)</option>
                                <?php foreach ($projects as $project): ?>
                                <option value="<?php echo $project['id']; ?>" <?php echo ($_POST['project_id'] ?? '') == $project['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($project['title']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Related Service</label>
                            <select name="service_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select Service (Optional)</option>
                                <?php foreach ($services as $service): ?>
                                <option value="<?php echo $service['id']; ?>" <?php echo ($_POST['service_id'] ?? '') == $service['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($service['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Status and Options -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                            <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="pending" <?php echo ($_POST['status'] ?? 'pending') === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="approved" <?php echo ($_POST['status'] ?? 'pending') === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                <option value="rejected" <?php echo ($_POST['status'] ?? 'pending') === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                            </select>
                        </div>

                        <div class="flex items-center pt-6">
                            <input type="checkbox" name="is_featured" id="is_featured" <?php echo ($_POST['is_featured'] ?? 0) ? 'checked' : ''; ?>
                                   class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                            <label for="is_featured" class="ml-2 text-sm font-medium text-slate-700">Featured Testimonial</label>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end gap-3 pt-6 border-t border-slate-200">
                        <a href="index.php" class="px-6 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors font-medium">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                            Update Testimonial
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.main-content { background-color: #f8fafc; min-height: 100vh; padding: 0.75rem; }
.content-area { max-width: 800px; margin: 0 auto; }
</style>

<script>
// Avatar preview
document.getElementById('avatarInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('avatarPreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="w-full h-full object-cover rounded-full">`;
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php include '../includes/notification.php'; ?>
<?php include '../includes/footer.php'; ?>