<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

$message = '';
$error = '';

// Get slide data
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$slide_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM hero_slides WHERE id = ?");
$stmt->execute([$slide_id]);
$slide = $stmt->fetch();

if (!$slide) {
    header('Location: index.php?error=Slide not found');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $background_image = $slide['background_image']; // Keep existing image
        
        // Handle new file upload
        if (isset($_FILES['background_image']) && $_FILES['background_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../../uploads/slides/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES['background_image']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($file_extension, $allowed_extensions) && $_FILES['background_image']['size'] <= 10485760) {
                $filename = 'slide_' . time() . '_' . uniqid() . '.' . $file_extension;
                $filepath = $upload_dir . $filename;
                
                if (move_uploaded_file($_FILES['background_image']['tmp_name'], $filepath)) {
                    // Delete old image if exists
                    if ($slide['background_image'] && file_exists('../../' . $slide['background_image'])) {
                        unlink('../../' . $slide['background_image']);
                    }
                    $background_image = 'uploads/slides/' . $filename;
                }
            }
        }
        
        $stmt = $pdo->prepare("UPDATE hero_slides SET title = ?, subtitle = ?, description = ?, 
                               cta_primary_text = ?, cta_primary_link = ?, background_image = ? WHERE id = ?");
        $stmt->execute([
            $_POST['title'],
            $_POST['subtitle'],
            $_POST['description'],
            $_POST['cta_text'],
            $_POST['cta_link'],
            $background_image,
            $slide_id
        ]);
        
        header('Location: index.php?message=Slide updated successfully');
        exit();
    } catch (PDOException $e) {
        $error = 'Error updating slide: ' . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Slide - CodeMateRwa Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="lg:ml-64 p-6">
        <div class="max-w-4xl mx-auto">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Hero Slide</h1>
                <a href="index.php" class="text-blue-600 hover:text-blue-800">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Settings
                </a>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-lg shadow p-6">
                <form method="POST" enctype="multipart/form-data">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                            <input type="text" name="title" value="<?= htmlspecialchars($slide['title']) ?>" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Subtitle</label>
                            <input type="text" name="subtitle" value="<?= htmlspecialchars($slide['subtitle']) ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea name="description" rows="4"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($slide['description']) ?></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Background Image</label>
                            <?php if ($slide['background_image']): ?>
                                <div class="mb-3">
                                    <img src="../../<?= htmlspecialchars($slide['background_image']) ?>" 
                                         alt="Current background" 
                                         class="w-32 h-20 object-cover rounded border">
                                    <p class="text-sm text-gray-500 mt-1">Current image</p>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="background_image" accept="image/*"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image. Recommended: 1920x1080px, Max: 10MB</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">CTA Text</label>
                            <input type="text" name="cta_text" value="<?= htmlspecialchars($slide['cta_primary_text']) ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">CTA Link</label>
                            <input type="text" name="cta_link" value="<?= htmlspecialchars($slide['cta_primary_link']) ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    
                    <div class="mt-6 flex space-x-3">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                            <i class="fas fa-save mr-2"></i>Update Slide
                        </button>
                        <a href="index.php" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>