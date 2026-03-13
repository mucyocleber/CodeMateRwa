<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Edit Service';
$db = new Database();
$id = (int)($_GET['id'] ?? 0);
$errors = [];

$db->query('SELECT * FROM services WHERE id = :id');
$db->bind(':id', $id);
$service = $db->single();

if (!$service) {
    header('Location: index.php?error=Service not found');
    exit;
}

if ($_POST) {
    $name = trim($_POST['name'] ?? '');
    $service_type = $_POST['service_type'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $short_description = trim($_POST['short_description'] ?? '');
    $features = $_POST['features'] ?? [];
    $technologies = $_POST['technologies'] ?? [];
    $delivery_time = trim($_POST['delivery_time'] ?? '');
    $complexity_level = $_POST['complexity_level'] ?? 'standard';
    $target_audience = $_POST['target_audience'] ?? 'all';
    $requirements = trim($_POST['requirements'] ?? '');
    $process_steps = $_POST['process_steps'] ?? [];
    $case_studies = $_POST['case_studies'] ?? [];
    $meta_title = trim($_POST['meta_title'] ?? '');
    $meta_description = trim($_POST['meta_description'] ?? '');
    $revision_rounds = (int)($_POST['revision_rounds'] ?? 3);
    $support_included = isset($_POST['support_included']) ? 1 : 0;
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $status = $_POST['status'] ?? 'active';
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    
    if (empty($name)) $errors[] = 'Service name is required';
    if (empty($service_type)) $errors[] = 'Service type is required';
    if (empty($description)) $errors[] = 'Description is required';
    
    $valid_complexity = ['basic', 'standard', 'advanced', 'enterprise'];
    if (!in_array($complexity_level, $valid_complexity)) $complexity_level = 'standard';
    
    $valid_audience = ['startups', 'small_business', 'enterprise', 'individuals', 'all'];
    if (!in_array($target_audience, $valid_audience)) $target_audience = 'all';
    
    $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', trim($name, '-')));
    $service_icons = [
        'web_development' => '🌐', 'mobile_development' => '📱', 'desktop_development' => '💻',
        'api_development' => '🔌', 'cms_development' => '📝', 'ecommerce' => '🛍️',
        'database_design' => '🗄️', 'blockchain' => '⛓️', 'ui_ux_design' => '🎨',
        'graphic_design' => '🖼️', 'logo_branding' => '🏷️', 'web_design' => '🎯',
        'print_design' => '📄', 'digital_marketing' => '📈', 'seo_services' => '🔍',
        'social_media' => '📱', 'content_marketing' => '📝', 'email_marketing' => '📧',
        'ppc_advertising' => '💰', 'consulting' => '💡', 'business_analysis' => '📊',
        'project_management' => '📋', 'training' => '📚', 'technical_writing' => '✍️',
        'maintenance' => '🔧', 'hosting_services' => '☁️', 'security_audit' => '🔒',
        'performance_optimization' => '⚡', 'data_migration' => '📦'
    ];
    $icon = $service_icons[$service_type] ?? '⚙️';
    
    $db->query('SELECT id FROM services WHERE slug = :slug AND id != :id');
    $db->bind(':slug', $slug);
    $db->bind(':id', $id);
    if ($db->single()) $slug .= '-' . time();
    
    $features_json = !empty($features) ? json_encode(array_filter($features)) : null;
    $technologies_json = !empty($technologies) ? json_encode(array_filter($technologies)) : null;
    $process_steps_json = !empty($process_steps) ? json_encode(array_filter($process_steps)) : null;
    $case_studies_json = !empty($case_studies) ? json_encode(array_filter($case_studies)) : null;
    
    // Handle main image upload
    $image = $service['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image']['error'] === UPLOAD_ERR_OK && $_FILES['image']['size'] <= 10 * 1024 * 1024) {
            $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $upload_dir = '../../uploads/services/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
                if ($service['image'] && file_exists($upload_dir . $service['image'])) {
                    unlink($upload_dir . $service['image']);
                }
                $image = uniqid() . '.' . $file_extension;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image)) {
                    chmod($upload_dir . $image, 0644);
                } else {
                    $errors[] = 'Failed to upload image';
                    $image = $service['image'];
                }
            } else $errors[] = 'Invalid image type';
        }
    }
    
    // Handle gallery images upload
    $gallery_images = json_decode($service['gallery_images'], true) ?: [];
    if (isset($_FILES['gallery_images'])) {
        $upload_dir = '../../uploads/services/gallery/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        foreach ($_FILES['gallery_images']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['gallery_images']['error'][$key] === UPLOAD_ERR_OK) {
                if ($_FILES['gallery_images']['size'][$key] <= 10 * 1024 * 1024) {
                    $file_extension = strtolower(pathinfo($_FILES['gallery_images']['name'][$key], PATHINFO_EXTENSION));
                    if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                        $gallery_filename = uniqid() . '.' . $file_extension;
                        if (move_uploaded_file($tmp_name, $upload_dir . $gallery_filename)) {
                            chmod($upload_dir . $gallery_filename, 0644);
                            $gallery_images[] = $gallery_filename;
                        }
                    }
                }
            }
        }
    }
    $gallery_images_json = !empty($gallery_images) ? json_encode($gallery_images) : null;
    
    if (empty($errors)) {
        try {
            $db->query('UPDATE services SET name = :name, service_type = :service_type, slug = :slug, description = :description, short_description = :short_description, icon = :icon, features = :features, technologies = :technologies, delivery_time = :delivery_time, complexity_level = :complexity_level, target_audience = :target_audience, requirements = :requirements, process_steps = :process_steps, gallery_images = :gallery_images, case_studies = :case_studies, meta_title = :meta_title, meta_description = :meta_description, revision_rounds = :revision_rounds, support_included = :support_included, is_featured = :is_featured, image = :image, status = :status, sort_order = :sort_order WHERE id = :id');
            $db->bind(':name', $name);
            $db->bind(':service_type', $service_type);
            $db->bind(':slug', $slug);
            $db->bind(':description', $description);
            $db->bind(':short_description', $short_description);
            $db->bind(':icon', $icon);
            $db->bind(':features', $features_json);
            $db->bind(':technologies', $technologies_json);
            $db->bind(':delivery_time', $delivery_time);
            $db->bind(':complexity_level', $complexity_level);
            $db->bind(':target_audience', $target_audience);
            $db->bind(':requirements', $requirements);
            $db->bind(':process_steps', $process_steps_json);
            $db->bind(':gallery_images', $gallery_images_json);
            $db->bind(':case_studies', $case_studies_json);
            $db->bind(':meta_title', $meta_title);
            $db->bind(':meta_description', $meta_description);
            $db->bind(':revision_rounds', $revision_rounds);
            $db->bind(':support_included', $support_included);
            $db->bind(':is_featured', $is_featured);
            $db->bind(':image', $image);
            $db->bind(':status', $status);
            $db->bind(':sort_order', $sort_order);
            $db->bind(':id', $id);
            
            if ($db->execute()) {
                header('Location: index.php?success=Service updated successfully');
                exit;
            } else $errors[] = 'Failed to update service';
        } catch (Exception $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
} else {
    $_POST = $service;
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Service - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-shadow { box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .input-focus { transition: all 0.3s ease; }
        .input-focus:focus { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
        .step-active { background: linear-gradient(135deg, #4f46e5, #7c3aed); }
        .step-completed { background: linear-gradient(135deg, #10b981, #059669); }
        .step-inactive { background: #e5e7eb; }
        .animate-fade-in { animation: fadeIn 0.5s ease-in; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .dynamic-input { border: 2px solid #e5e7eb; transition: all 0.3s ease; }
        .dynamic-input:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
    </style>
</head>
<body class="bg-gray-50">

<div class="main-content min-h-screen">
    <div class="max-w-6xl mx-auto p-6">
        
        <!-- Header Section -->
        <div class="gradient-bg rounded-2xl p-8 mb-8 text-white card-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">
                        <i class="fas fa-edit mr-3"></i>Edit Service
                    </h1>
                    <p class="text-blue-100">Update <?php echo htmlspecialchars($service['name']); ?></p>
                </div>
                <a href="index.php" class="bg-white/20 hover:bg-white/30 px-6 py-3 rounded-xl transition-all duration-300 backdrop-blur-sm">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Services
                </a>
            </div>
        </div>

        <!-- Progress Steps -->
        <div class="bg-white rounded-2xl p-6 mb-8 card-shadow">
            <div class="flex items-center justify-between max-w-4xl mx-auto">
                <div class="step-indicator flex items-center" data-step="1">
                    <div class="step-circle w-12 h-12 rounded-full flex items-center justify-center text-white font-bold step-active">1</div>
                    <span class="ml-3 font-medium text-gray-700">Basic Info</span>
                </div>
                <div class="flex-1 h-1 bg-gray-200 mx-4 rounded"></div>
                <div class="step-indicator flex items-center" data-step="2">
                    <div class="step-circle w-12 h-12 rounded-full flex items-center justify-center text-gray-500 font-bold step-inactive">2</div>
                    <span class="ml-3 font-medium text-gray-500">Content</span>
                </div>
                <div class="flex-1 h-1 bg-gray-200 mx-4 rounded"></div>
                <div class="step-indicator flex items-center" data-step="3">
                    <div class="step-circle w-12 h-12 rounded-full flex items-center justify-center text-gray-500 font-bold step-inactive">3</div>
                    <span class="ml-3 font-medium text-gray-500">Features</span>
                </div>
                <div class="flex-1 h-1 bg-gray-200 mx-4 rounded"></div>
                <div class="step-indicator flex items-center" data-step="4">
                    <div class="step-circle w-12 h-12 rounded-full flex items-center justify-center text-gray-500 font-bold step-inactive">4</div>
                    <span class="ml-3 font-medium text-gray-500">Settings</span>
                </div>
            </div>
        </div>

        <!-- Error Messages -->
        <?php if (!empty($errors)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-6 mb-8 rounded-r-xl">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle text-red-500 text-xl mr-3"></i>
                <div>
                    <h3 class="text-red-800 font-semibold mb-2">Please fix the following errors:</h3>
                    <ul class="text-red-700 space-y-1">
                        <?php foreach ($errors as $error): ?>
                        <li><i class="fas fa-dot-circle text-xs mr-2"></i><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Main Form -->
        <form method="POST" enctype="multipart/form-data" class="space-y-8">
            
            <!-- Step 1: Basic Information -->
            <div class="step-content animate-fade-in" data-step="1">
                <div class="bg-white rounded-2xl p-8 card-shadow">
                    <div class="flex items-center mb-8">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold mr-4">1</div>
                        <h2 class="text-2xl font-bold text-gray-800">Basic Information</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-tag mr-2 text-blue-500"></i>Service Name *
                                </label>
                                <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" 
                                       class="w-full px-4 py-3 dynamic-input rounded-xl input-focus" 
                                       placeholder="Enter service name" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-layer-group mr-2 text-blue-500"></i>Service Type *
                                </label>
                                <select name="service_type" class="w-full px-4 py-3 dynamic-input rounded-xl input-focus" required>
                                    <option value="">Select Service Type</option>
                                    <option value="web_development" <?php echo ($_POST['service_type'] ?? '') === 'web_development' ? 'selected' : ''; ?>>🌐 Web Development</option>
                                    <option value="mobile_development" <?php echo ($_POST['service_type'] ?? '') === 'mobile_development' ? 'selected' : ''; ?>>📱 Mobile Development</option>
                                    <option value="ui_ux_design" <?php echo ($_POST['service_type'] ?? '') === 'ui_ux_design' ? 'selected' : ''; ?>>🎨 UI/UX Design</option>
                                    <option value="digital_marketing" <?php echo ($_POST['service_type'] ?? '') === 'digital_marketing' ? 'selected' : ''; ?>>📈 Digital Marketing</option>
                                    <option value="consulting" <?php echo ($_POST['service_type'] ?? '') === 'consulting' ? 'selected' : ''; ?>>💡 Consulting</option>
                                    <option value="training" <?php echo ($_POST['service_type'] ?? '') === 'training' ? 'selected' : ''; ?>>📚 Training</option>
                                    <option value="maintenance" <?php echo ($_POST['service_type'] ?? '') === 'maintenance' ? 'selected' : ''; ?>>🔧 Maintenance</option>
                                    <option value="api_development" <?php echo ($_POST['service_type'] ?? '') === 'api_development' ? 'selected' : ''; ?>>🔌 API Development</option>
                                    <option value="ecommerce" <?php echo ($_POST['service_type'] ?? '') === 'ecommerce' ? 'selected' : ''; ?>>🛍️ E-commerce</option>
                                    <option value="cms_development" <?php echo ($_POST['service_type'] ?? '') === 'cms_development' ? 'selected' : ''; ?>>📝 CMS Development</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-clock mr-2 text-blue-500"></i>Delivery Time
                                </label>
                                <input type="text" name="delivery_time" value="<?php echo htmlspecialchars($_POST['delivery_time'] ?? ''); ?>" 
                                       class="w-full px-4 py-3 dynamic-input rounded-xl input-focus" 
                                       placeholder="e.g., 2-4 weeks">
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-chart-line mr-2 text-blue-500"></i>Complexity Level
                                </label>
                                <select name="complexity_level" class="w-full px-4 py-3 dynamic-input rounded-xl input-focus">
                                    <option value="basic" <?php echo ($_POST['complexity_level'] ?? 'standard') === 'basic' ? 'selected' : ''; ?>>🟢 Basic - Simple & Straightforward</option>
                                    <option value="standard" <?php echo ($_POST['complexity_level'] ?? 'standard') === 'standard' ? 'selected' : ''; ?>>🟡 Standard - Moderate Complexity</option>
                                    <option value="advanced" <?php echo ($_POST['complexity_level'] ?? 'standard') === 'advanced' ? 'selected' : ''; ?>>🟠 Advanced - High Complexity</option>
                                    <option value="enterprise" <?php echo ($_POST['complexity_level'] ?? 'standard') === 'enterprise' ? 'selected' : ''; ?>>🔴 Enterprise - Mission Critical</option>

                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-users mr-2 text-blue-500"></i>Target Audience
                                </label>
                                <select name="target_audience" class="w-full px-4 py-3 dynamic-input rounded-xl input-focus">
                                    <option value="all" <?php echo ($_POST['target_audience'] ?? 'all') === 'all' ? 'selected' : ''; ?>>🌍 All Businesses</option>
                                    <optgroup label="Business Size">
                                        <option value="startups" <?php echo ($_POST['target_audience'] ?? 'all') === 'startups' ? 'selected' : ''; ?>>🚀 Startups</option>
                                        <option value="small_business" <?php echo ($_POST['target_audience'] ?? 'all') === 'small_business' ? 'selected' : ''; ?>>🏪 Small Business (1-50 employees)</option>
                                        <option value="medium_business" <?php echo ($_POST['target_audience'] ?? 'all') === 'medium_business' ? 'selected' : ''; ?>>🏬 Medium Business (51-250 employees)</option>
                                        <option value="enterprise" <?php echo ($_POST['target_audience'] ?? 'all') === 'enterprise' ? 'selected' : ''; ?>>🏢 Enterprise (250+ employees)</option>
                                    </optgroup>
                                    <optgroup label="Industry Sectors">
                                        <option value="healthcare" <?php echo ($_POST['target_audience'] ?? 'all') === 'healthcare' ? 'selected' : ''; ?>>🏥 Healthcare</option>
                                        <option value="education" <?php echo ($_POST['target_audience'] ?? 'all') === 'education' ? 'selected' : ''; ?>>🎓 Education</option>
                                        <option value="finance" <?php echo ($_POST['target_audience'] ?? 'all') === 'finance' ? 'selected' : ''; ?>>💰 Finance & Banking</option>
                                        <option value="retail" <?php echo ($_POST['target_audience'] ?? 'all') === 'retail' ? 'selected' : ''; ?>>🛒 Retail & E-commerce</option>
                                        <option value="technology" <?php echo ($_POST['target_audience'] ?? 'all') === 'technology' ? 'selected' : ''; ?>>💻 Technology</option>
                                        <option value="manufacturing" <?php echo ($_POST['target_audience'] ?? 'all') === 'manufacturing' ? 'selected' : ''; ?>>🏭 Manufacturing</option>
                                        <option value="real_estate" <?php echo ($_POST['target_audience'] ?? 'all') === 'real_estate' ? 'selected' : ''; ?>>🏠 Real Estate</option>
                                        <option value="hospitality" <?php echo ($_POST['target_audience'] ?? 'all') === 'hospitality' ? 'selected' : ''; ?>>🏨 Hospitality & Tourism</option>
                                        <option value="nonprofit" <?php echo ($_POST['target_audience'] ?? 'all') === 'nonprofit' ? 'selected' : ''; ?>>🤝 Non-Profit Organizations</option>
                                        <option value="government" <?php echo ($_POST['target_audience'] ?? 'all') === 'government' ? 'selected' : ''; ?>>🏛️ Government Agencies</option>
                                    </optgroup>
                                    <optgroup label="Client Types">
                                        <option value="individuals" <?php echo ($_POST['target_audience'] ?? 'all') === 'individuals' ? 'selected' : ''; ?>>👤 Individual Clients</option>
                                        <option value="freelancers" <?php echo ($_POST['target_audience'] ?? 'all') === 'freelancers' ? 'selected' : ''; ?>>💼 Freelancers & Consultants</option>
                                        <option value="agencies" <?php echo ($_POST['target_audience'] ?? 'all') === 'agencies' ? 'selected' : ''; ?>>🏢 Agencies & Partners</option>
                                        <option value="developers" <?php echo ($_POST['target_audience'] ?? 'all') === 'developers' ? 'selected' : ''; ?>>👨💻 Developers & Tech Teams</option>
                                    </optgroup>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-align-left mr-2 text-blue-500"></i>Short Description
                                </label>
                                <textarea name="short_description" rows="4" 
                                          class="w-full px-4 py-3 dynamic-input rounded-xl input-focus resize-none" 
                                          placeholder="Brief description of the service..."><?php echo htmlspecialchars($_POST['short_description'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 2: Content -->
            <div class="step-content" data-step="2" style="display: none;">
                <div class="bg-white rounded-2xl p-8 card-shadow">
                    <div class="flex items-center mb-8">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold mr-4">2</div>
                        <h2 class="text-2xl font-bold text-gray-800">Service Content</h2>
                    </div>
                    
                    <div class="space-y-8">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-file-alt mr-2 text-blue-500"></i>Detailed Description *
                            </label>
                            <textarea name="description" rows="8" 
                                      class="w-full px-4 py-3 dynamic-input rounded-xl input-focus resize-none" 
                                      placeholder="Provide a comprehensive description of your service..." required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-clipboard-list mr-2 text-blue-500"></i>Client Requirements
                            </label>
                            <textarea name="requirements" rows="6" 
                                      class="w-full px-4 py-3 dynamic-input rounded-xl input-focus resize-none" 
                                      placeholder="What does the client need to provide for this service?"><?php echo htmlspecialchars($_POST['requirements'] ?? ''); ?></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-image mr-2 text-blue-500"></i>Featured Service Image
                            </label>
                            <div class="flex items-center space-x-6">
                                <div id="imagePreview" class="w-32 h-32 bg-gray-100 rounded-xl border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden">
                                    <?php if ($service['image']): ?>
                                    <img src="../../uploads/services/<?php echo $service['image']; ?>" alt="Current Image" class="w-full h-full object-cover rounded-xl">
                                    <?php else: ?>
                                    <i class="fas fa-image text-3xl text-gray-400"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1">
                                    <input type="file" name="image" id="imageInput" accept="image/*" 
                                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all">
                                    <p class="text-xs text-gray-500 mt-2">Leave empty to keep current. JPG, JPEG, PNG, GIF, WEBP up to 10MB</p>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-images mr-2 text-blue-500"></i>Gallery Images
                            </label>
                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 bg-gray-50">
                                <div class="text-center mb-4">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                                    <p class="text-gray-600 font-medium">Upload Additional Images</p>
                                    <p class="text-xs text-gray-500">Select multiple images to add to gallery</p>
                                </div>
                                <input type="file" name="gallery_images[]" id="galleryInput" accept="image/*" multiple 
                                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all">
                                <div id="galleryPreview" class="grid grid-cols-3 gap-4 mt-4" style="display: none;"></div>
                                
                                <?php if (!empty($service['gallery_images'])): ?>
                                <div class="mt-4">
                                    <p class="text-sm font-medium text-gray-700 mb-2">Current Gallery Images:</p>
                                    <div class="grid grid-cols-4 gap-2">
                                        <?php 
                                        $current_gallery = json_decode($service['gallery_images'], true) ?: [];
                                        foreach ($current_gallery as $img): 
                                        ?>
                                        <img src="../../uploads/services/gallery/<?php echo $img; ?>" alt="Gallery" class="w-full h-20 object-cover rounded-lg border">
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 3: Features & Technologies -->
            <div class="step-content" data-step="3" style="display: none;">
                <div class="bg-white rounded-2xl p-8 card-shadow">
                    <div class="flex items-center mb-8">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold mr-4">3</div>
                        <h2 class="text-2xl font-bold text-gray-800">Features & Technologies</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-4">
                                <i class="fas fa-star mr-2 text-blue-500"></i>Service Features
                            </label>
                            <div id="featuresContainer" class="space-y-3">
                                <?php 
                                $features = json_decode($_POST['features'] ?? '[]', true) ?: [''];
                                foreach ($features as $index => $feature): 
                                ?>
                                <div class="flex gap-3">
                                    <input type="text" name="features[]" value="<?php echo htmlspecialchars($feature); ?>" placeholder="Enter feature" 
                                           class="flex-1 px-4 py-3 dynamic-input rounded-xl">
                                    <?php if ($index === 0): ?>
                                    <button type="button" onclick="addFeature()" 
                                            class="px-4 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                    <?php else: ?>
                                    <button type="button" onclick="removeElement(this)" 
                                            class="px-4 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-4">
                                <i class="fas fa-code mr-2 text-blue-500"></i>Technologies Used
                            </label>
                            <div id="technologiesContainer" class="space-y-3">
                                <?php 
                                $technologies = json_decode($_POST['technologies'] ?? '[]', true) ?: [''];
                                foreach ($technologies as $index => $tech): 
                                ?>
                                <div class="flex gap-3">
                                    <input type="text" name="technologies[]" value="<?php echo htmlspecialchars($tech); ?>" placeholder="Enter technology" 
                                           class="flex-1 px-4 py-3 dynamic-input rounded-xl">
                                    <?php if ($index === 0): ?>
                                    <button type="button" onclick="addTechnology()" 
                                            class="px-4 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                    <?php else: ?>
                                    <button type="button" onclick="removeElement(this)" 
                                            class="px-4 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <label class="block text-sm font-semibold text-gray-700 mb-4">
                            <i class="fas fa-tasks mr-2 text-blue-500"></i>Process Steps
                        </label>
                        <div id="processStepsContainer" class="space-y-3">
                            <?php 
                            $process_steps = json_decode($_POST['process_steps'] ?? '[]', true) ?: [''];
                            foreach ($process_steps as $index => $step): 
                            ?>
                            <div class="flex gap-3">
                                <input type="text" name="process_steps[]" value="<?php echo htmlspecialchars($step); ?>" placeholder="Enter process step" 
                                       class="flex-1 px-4 py-3 dynamic-input rounded-xl">
                                <?php if ($index === 0): ?>
                                <button type="button" onclick="addProcessStep()" 
                                        class="px-4 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-plus"></i>
                                </button>
                                <?php else: ?>
                                <button type="button" onclick="removeElement(this)" 
                                        class="px-4 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 4: Settings & SEO -->
            <div class="step-content" data-step="4" style="display: none;">
                <div class="bg-white rounded-2xl p-8 card-shadow">
                    <div class="flex items-center mb-8">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold mr-4">4</div>
                        <h2 class="text-2xl font-bold text-gray-800">Settings & SEO</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        <i class="fas fa-search mr-2 text-blue-500"></i>Meta Title
                                    </label>
                                    <input type="text" name="meta_title" value="<?php echo htmlspecialchars($_POST['meta_title'] ?? ''); ?>" 
                                           maxlength="200" class="w-full px-4 py-3 dynamic-input rounded-xl input-focus" 
                                           placeholder="SEO title for search engines">
                                    <p class="text-xs text-gray-500 mt-1">Recommended: 50-60 characters</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        <i class="fas fa-align-left mr-2 text-blue-500"></i>Meta Description
                                    </label>
                                    <textarea name="meta_description" rows="4" maxlength="300" 
                                              class="w-full px-4 py-3 dynamic-input rounded-xl input-focus resize-none" 
                                              placeholder="Brief description for search engines"><?php echo htmlspecialchars($_POST['meta_description'] ?? ''); ?></textarea>
                                    <p class="text-xs text-gray-500 mt-1">Recommended: 150-160 characters</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        <i class="fas fa-toggle-on mr-2 text-blue-500"></i>Status
                                    </label>
                                    <select name="status" class="w-full px-4 py-3 dynamic-input rounded-xl input-focus">
                                        <option value="active" <?php echo ($_POST['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>✅ Active - Available Now</option>
                                        <option value="inactive" <?php echo ($_POST['status'] ?? 'active') === 'inactive' ? 'selected' : ''; ?>>❌ Inactive - Not Available</option>
                                        <option value="coming_soon" <?php echo ($_POST['status'] ?? 'active') === 'coming_soon' ? 'selected' : ''; ?>>🚀 Coming Soon - In Development</option>

                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        <i class="fas fa-redo mr-2 text-blue-500"></i>Revision Rounds
                                    </label>
                                    <input type="number" name="revision_rounds" value="<?php echo htmlspecialchars($_POST['revision_rounds'] ?? '3'); ?>" 
                                           min="1" max="10" class="w-full px-4 py-3 dynamic-input rounded-xl input-focus">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        <i class="fas fa-sort mr-2 text-blue-500"></i>Sort Order
                                    </label>
                                    <input type="number" name="sort_order" value="<?php echo htmlspecialchars($_POST['sort_order'] ?? '0'); ?>" 
                                           min="0" class="w-full px-4 py-3 dynamic-input rounded-xl input-focus">
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="flex items-center p-4 bg-gray-50 rounded-xl">
                                    <input type="checkbox" name="support_included" id="support_included" <?php echo ($_POST['support_included'] ?? 1) ? 'checked' : ''; ?> 
                                           class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                                    <label for="support_included" class="ml-3 text-sm font-medium text-gray-700">
                                        <i class="fas fa-headset mr-2 text-blue-500"></i>Support Included
                                    </label>
                                </div>
                                <div class="flex items-center p-4 bg-gray-50 rounded-xl">
                                    <input type="checkbox" name="is_featured" id="is_featured" <?php echo ($_POST['is_featured'] ?? 0) ? 'checked' : ''; ?>
                                           class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                                    <label for="is_featured" class="ml-3 text-sm font-medium text-gray-700">
                                        <i class="fas fa-star mr-2 text-yellow-500"></i>Featured Service
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-book mr-2 text-blue-500"></i>Case Study IDs
                                </label>
                                <div id="caseStudiesContainer" class="space-y-3">
                                    <?php 
                                    $case_studies = json_decode($_POST['case_studies'] ?? '[]', true) ?: [''];
                                    foreach ($case_studies as $index => $case_study): 
                                    ?>
                                    <div class="flex gap-3">
                                        <input type="number" name="case_studies[]" value="<?php echo htmlspecialchars($case_study); ?>" placeholder="Enter case study ID" 
                                               class="flex-1 px-4 py-3 dynamic-input rounded-xl">
                                        <?php if ($index === 0): ?>
                                        <button type="button" onclick="addCaseStudy()" 
                                                class="px-4 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                        <?php else: ?>
                                        <button type="button" onclick="removeElement(this)" 
                                                class="px-4 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="bg-white rounded-2xl p-6 card-shadow">
                <div class="flex justify-between items-center">
                    <button type="button" id="prevBtn" onclick="changeStep(-1)" 
                            class="px-8 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-semibold" style="display: none;">
                        <i class="fas fa-arrow-left mr-2"></i>Previous
                    </button>
                    <div class="flex gap-4">
                        <button type="button" id="nextBtn" onclick="changeStep(1)" 
                                class="px-8 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-all font-semibold">
                            Next<i class="fas fa-arrow-right ml-2"></i>
                        </button>
                        <button type="submit" id="submitBtn" 
                                class="px-8 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-all font-semibold" style="display: none;">
                            <i class="fas fa-save mr-2"></i>Update Service
                        </button>
                    </div>
                    <a href="index.php" class="px-8 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-semibold">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
let currentStep = 1;
const totalSteps = 4;

function showStep(step) {
    document.querySelectorAll('.step-content').forEach(content => content.style.display = 'none');
    document.querySelector(`.step-content[data-step="${step}"]`).style.display = 'block';
    
    document.querySelectorAll('.step-indicator').forEach((indicator, index) => {
        const circle = indicator.querySelector('.step-circle');
        const text = indicator.querySelector('span');
        
        circle.className = 'step-circle w-12 h-12 rounded-full flex items-center justify-center text-white font-bold';
        text.className = 'ml-3 font-medium';
        
        if (index + 1 < step) {
            circle.classList.add('step-completed');
            text.classList.add('text-green-600');
        } else if (index + 1 === step) {
            circle.classList.add('step-active');
            text.classList.add('text-blue-600');
        } else {
            circle.classList.add('step-inactive');
            text.classList.add('text-gray-500');
        }
    });
    
    document.getElementById('prevBtn').style.display = step === 1 ? 'none' : 'inline-block';
    document.getElementById('nextBtn').style.display = step === totalSteps ? 'none' : 'inline-block';
    document.getElementById('submitBtn').style.display = step === totalSteps ? 'inline-block' : 'none';
}

function changeStep(direction) {
    const newStep = currentStep + direction;
    if (newStep >= 1 && newStep <= totalSteps) {
        currentStep = newStep;
        showStep(currentStep);
    }
}

function addFeature() {
    const container = document.getElementById('featuresContainer');
    const div = document.createElement('div');
    div.className = 'flex gap-3';
    div.innerHTML = `
        <input type="text" name="features[]" placeholder="Enter feature" class="flex-1 px-4 py-3 dynamic-input rounded-xl">
        <button type="button" onclick="removeElement(this)" class="px-4 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors">
            <i class="fas fa-minus"></i>
        </button>
    `;
    container.appendChild(div);
}

function addTechnology() {
    const container = document.getElementById('technologiesContainer');
    const div = document.createElement('div');
    div.className = 'flex gap-3';
    div.innerHTML = `
        <input type="text" name="technologies[]" placeholder="Enter technology" class="flex-1 px-4 py-3 dynamic-input rounded-xl">
        <button type="button" onclick="removeElement(this)" class="px-4 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors">
            <i class="fas fa-minus"></i>
        </button>
    `;
    container.appendChild(div);
}

function addProcessStep() {
    const container = document.getElementById('processStepsContainer');
    const div = document.createElement('div');
    div.className = 'flex gap-3';
    div.innerHTML = `
        <input type="text" name="process_steps[]" placeholder="Enter process step" class="flex-1 px-4 py-3 dynamic-input rounded-xl">
        <button type="button" onclick="removeElement(this)" class="px-4 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors">
            <i class="fas fa-minus"></i>
        </button>
    `;
    container.appendChild(div);
}

function addCaseStudy() {
    const container = document.getElementById('caseStudiesContainer');
    const div = document.createElement('div');
    div.className = 'flex gap-3';
    div.innerHTML = `
        <input type="number" name="case_studies[]" placeholder="Enter case study ID" class="flex-1 px-4 py-3 dynamic-input rounded-xl">
        <button type="button" onclick="removeElement(this)" class="px-4 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors">
            <i class="fas fa-minus"></i>
        </button>
    `;
    container.appendChild(div);
}

function removeElement(btn) {
    btn.parentElement.remove();
}

// Featured image preview
document.getElementById('imageInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="w-full h-full object-cover rounded-xl">`;
        };
        reader.readAsDataURL(file);
    }
});

// Gallery images preview
document.getElementById('galleryInput').addEventListener('change', function(e) {
    const files = e.target.files;
    const preview = document.getElementById('galleryPreview');
    
    if (files.length > 0) {
        preview.style.display = 'grid';
        preview.innerHTML = '';
        
        Array.from(files).forEach((file, index) => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'relative';
                    div.innerHTML = `
                        <img src="${e.target.result}" alt="Gallery ${index + 1}" class="w-full h-24 object-cover rounded-lg border-2 border-gray-200">
                        <div class="absolute top-1 right-1 bg-blue-600 text-white text-xs px-2 py-1 rounded">${index + 1}</div>
                    `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            }
        });
    } else {
        preview.style.display = 'none';
    }
});

showStep(1);
</script>

</body>
</html>

<?php include '../includes/notification.php'; ?>
<?php include '../includes/footer.php'; ?>