<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

$message = $_GET['message'] ?? '';
$error = $_GET['error'] ?? '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'update_general':
                    foreach ($_POST as $key => $value) {
                        if ($key !== 'action' && $key !== 'submit') {
                            $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value, category) VALUES (?, ?, 'general') 
                                                   ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
                            $stmt->execute([$key, $value]);
                        }
                    }
                    $message = 'General settings updated successfully!';
                    break;
                    
                case 'add_hero_slide':
                    $background_image = '';
                    
                    // Handle file upload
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
                                $background_image = 'uploads/slides/' . $filename;
                            }
                        }
                    }
                    
                    $stmt = $pdo->prepare("INSERT INTO hero_slides (title, subtitle, description, cta_primary_text, cta_primary_link, background_image, is_active) 
                                           VALUES (?, ?, ?, ?, ?, ?, 1)");
                    $stmt->execute([
                        $_POST['title'],
                        $_POST['subtitle'],
                        $_POST['description'],
                        $_POST['cta_text'],
                        $_POST['cta_link'],
                        $background_image
                    ]);
                    $message = 'Hero slide added successfully!';
                    break;
                    
                case 'update_contact':
                    $stmt = $pdo->prepare("INSERT INTO contact_info (contact_type, phone_primary, email_primary, address_line_1, city, country, is_primary) 
                                           VALUES ('main_office', ?, ?, ?, ?, 'Rwanda', 1)
                                           ON DUPLICATE KEY UPDATE 
                                           phone_primary = VALUES(phone_primary),
                                           email_primary = VALUES(email_primary),
                                           address_line_1 = VALUES(address_line_1),
                                           city = VALUES(city)");
                    $stmt->execute([
                        $_POST['phone'],
                        $_POST['email'],
                        $_POST['address'],
                        $_POST['city']
                    ]);
                    $message = 'Contact information updated successfully!';
                    break;
                    
                case 'update_social':
                    // Delete existing social links
                    $pdo->exec("DELETE FROM social_links");
                    
                    $platforms = ['facebook', 'twitter', 'linkedin', 'instagram', 'youtube'];
                    foreach ($platforms as $platform) {
                        if (!empty($_POST[$platform . '_url'])) {
                            $stmt = $pdo->prepare("INSERT INTO social_links (platform, url, is_active) VALUES (?, ?, 1)");
                            $stmt->execute([$platform, $_POST[$platform . '_url']]);
                        }
                    }
                    $message = 'Social media links updated successfully!';
                    break;
            }
        }
    } catch (PDOException $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

// Get current settings
$settings = [];
$stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings WHERE category = 'general'");
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Get hero slides
$hero_slides = $pdo->query("SELECT * FROM hero_slides ORDER BY sort_order, id")->fetchAll();

// Get contact info
$contact = $pdo->query("SELECT * FROM contact_info WHERE is_primary = 1 LIMIT 1")->fetch();

// Get social links
$social_links = [];
$stmt = $pdo->query("SELECT platform, url FROM social_links WHERE is_active = 1");
while ($row = $stmt->fetch()) {
    $social_links[$row['platform']] = $row['url'];
}

// Default values
$defaults = [
    'site_name' => 'CodeMateRwa',
    'site_tagline' => 'Empowering Rwanda\'s Tech Innovators',
    'site_description' => 'Leading software development company in Rwanda',
    'meta_keywords' => 'software development, Rwanda, web development, mobile apps',
    'footer_text' => '© 2024 CodeMateRwa. All rights reserved.'
];

foreach ($defaults as $key => $default) {
    if (!isset($settings[$key])) {
        $settings[$key] = $default;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Settings - CodeMateRwa Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="lg:ml-64 p-6">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Site Settings</h1>
                <p class="text-gray-600">Manage your website configuration and content</p>
            </div>

            <?php if ($message): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    <i class="fas fa-check-circle mr-2"></i><?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Tabs -->
            <div class="border-b border-gray-200 mb-8">
                <nav class="-mb-px flex space-x-8">
                    <button onclick="showTab('general')" class="tab-btn border-b-2 border-blue-500 text-blue-600 py-2 px-1 text-sm font-medium" data-tab="general">
                        <i class="fas fa-cog mr-2"></i>General
                    </button>
                    <button onclick="showTab('hero')" class="tab-btn border-b-2 border-transparent text-gray-500 hover:text-gray-700 py-2 px-1 text-sm font-medium" data-tab="hero">
                        <i class="fas fa-image mr-2"></i>Hero Slides
                    </button>
                    <button onclick="showTab('contact')" class="tab-btn border-b-2 border-transparent text-gray-500 hover:text-gray-700 py-2 px-1 text-sm font-medium" data-tab="contact">
                        <i class="fas fa-phone mr-2"></i>Contact
                    </button>
                    <button onclick="showTab('social')" class="tab-btn border-b-2 border-transparent text-gray-500 hover:text-gray-700 py-2 px-1 text-sm font-medium" data-tab="social">
                        <i class="fas fa-share-alt mr-2"></i>Social Media
                    </button>
                </nav>
            </div>

            <!-- General Settings Tab -->
            <div id="tab-general" class="tab-content">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold mb-6">General Settings</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="update_general">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Site Name</label>
                                <input type="text" name="site_name" value="<?= htmlspecialchars($settings['site_name']) ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Site Tagline</label>
                                <input type="text" name="site_tagline" value="<?= htmlspecialchars($settings['site_tagline']) ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Site Description</label>
                                <textarea name="site_description" rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($settings['site_description']) ?></textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Meta Keywords</label>
                                <input type="text" name="meta_keywords" value="<?= htmlspecialchars($settings['meta_keywords']) ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="keyword1, keyword2, keyword3">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Footer Text</label>
                                <input type="text" name="footer_text" value="<?= htmlspecialchars($settings['footer_text']) ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="mt-6">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                <i class="fas fa-save mr-2"></i>Save General Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Hero Slides Tab -->
            <div id="tab-hero" class="tab-content hidden">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold">Hero Slides</h2>
                        <button onclick="toggleAddSlide()" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                            <i class="fas fa-plus mr-2"></i>Add Slide
                        </button>
                    </div>

                    <!-- Add Slide Form -->
                    <div id="add-slide-form" class="hidden mb-6 p-4 border border-gray-200 rounded-lg bg-gray-50">
                        <h3 class="text-lg font-medium mb-4">Add New Slide</h3>
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="add_hero_slide">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                                    <input type="text" name="title" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Subtitle</label>
                                    <input type="text" name="subtitle"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                    <textarea name="description" rows="3"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Background Image</label>
                                    <input type="file" name="background_image" accept="image/*"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <p class="text-xs text-gray-500 mt-1">Recommended: 1920x1080px, Max: 10MB</p>
                                </div>
                                <div></div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">CTA Text</label>
                                    <input type="text" name="cta_text" placeholder="Get Started"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">CTA Link</label>
                                    <input type="text" name="cta_link" placeholder="/contact"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>
                            <div class="mt-4 flex space-x-3">
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                                    <i class="fas fa-save mr-2"></i>Save Slide
                                </button>
                                <button type="button" onclick="toggleAddSlide()" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Existing Slides -->
                    <div class="space-y-4">
                        <?php if (empty($hero_slides)): ?>
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-images text-4xl mb-4"></i>
                                <p>No hero slides found. Add your first slide above.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($hero_slides as $slide): ?>
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="flex items-start space-x-4">
                                                <div class="flex-1">
                                                    <h4 class="font-semibold text-lg"><?= htmlspecialchars($slide['title']) ?></h4>
                                                    <?php if ($slide['subtitle']): ?>
                                                        <p class="text-gray-600 mt-1"><?= htmlspecialchars($slide['subtitle']) ?></p>
                                                    <?php endif; ?>
                                                    <?php if ($slide['cta_primary_text']): ?>
                                                        <div class="mt-2">
                                                            <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">
                                                                <?= htmlspecialchars($slide['cta_primary_text']) ?>
                                                            </span>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if ($slide['background_image']): ?>
                                                    <div class="w-24 h-16 bg-gray-200 rounded overflow-hidden">
                                                        <img src="../../<?= htmlspecialchars($slide['background_image']) ?>" 
                                                             alt="Slide background" 
                                                             class="w-full h-full object-cover">
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="flex space-x-2 ml-4">
                                            <button onclick="editSlide(<?= $slide['id'] ?>)" class="text-blue-600 hover:text-blue-800">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button onclick="deleteSlide(<?= $slide['id'] ?>)" class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Contact Tab -->
            <div id="tab-contact" class="tab-content hidden">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold mb-6">Contact Information</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="update_contact">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                                <input type="text" name="phone" value="<?= htmlspecialchars($contact['phone_primary'] ?? '') ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" name="email" value="<?= htmlspecialchars($contact['email_primary'] ?? '') ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                                <input type="text" name="address" value="<?= htmlspecialchars($contact['address_line_1'] ?? '') ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                                <input type="text" name="city" value="<?= htmlspecialchars($contact['city'] ?? '') ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="mt-6">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                <i class="fas fa-save mr-2"></i>Save Contact Info
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Social Media Tab -->
            <div id="tab-social" class="tab-content hidden">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold mb-6">Social Media Links</h2>
                    <form method="POST">
                        <input type="hidden" name="action" value="update_social">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fab fa-facebook text-blue-600 mr-2"></i>Facebook URL
                                </label>
                                <input type="url" name="facebook_url" value="<?= htmlspecialchars($social_links['facebook'] ?? '') ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fab fa-twitter text-blue-400 mr-2"></i>Twitter URL
                                </label>
                                <input type="url" name="twitter_url" value="<?= htmlspecialchars($social_links['twitter'] ?? '') ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fab fa-linkedin text-blue-700 mr-2"></i>LinkedIn URL
                                </label>
                                <input type="url" name="linkedin_url" value="<?= htmlspecialchars($social_links['linkedin'] ?? '') ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fab fa-instagram text-pink-600 mr-2"></i>Instagram URL
                                </label>
                                <input type="url" name="instagram_url" value="<?= htmlspecialchars($social_links['instagram'] ?? '') ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fab fa-youtube text-red-600 mr-2"></i>YouTube URL
                                </label>
                                <input type="url" name="youtube_url" value="<?= htmlspecialchars($social_links['youtube'] ?? '') ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="mt-6">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                <i class="fas fa-save mr-2"></i>Save Social Links
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });
            
            // Remove active styles from all tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('border-blue-500', 'text-blue-600');
                btn.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Show selected tab
            document.getElementById(`tab-${tabName}`).classList.remove('hidden');
            
            // Add active styles to selected tab button
            const activeBtn = document.querySelector(`[data-tab="${tabName}"]`);
            activeBtn.classList.remove('border-transparent', 'text-gray-500');
            activeBtn.classList.add('border-blue-500', 'text-blue-600');
        }
        
        function toggleAddSlide() {
            const form = document.getElementById('add-slide-form');
            form.classList.toggle('hidden');
        }
        
        function deleteSlide(id) {
            if (confirm('Are you sure you want to delete this slide?')) {
                window.location.href = `delete_slide.php?id=${id}`;
            }
        }
        
        function editSlide(id) {
            window.location.href = `edit_slide.php?id=${id}`;
        }
    </script>
</body>
</html>