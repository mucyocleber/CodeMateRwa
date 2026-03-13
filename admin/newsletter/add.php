<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $company = trim($_POST['company']);
    $phone = trim($_POST['phone']);
    $location = trim($_POST['location']);
    $interests = $_POST['interests'] ?? [];
    $content_types = $_POST['content_types'] ?? [];
    $status = $_POST['status'];
    $lifecycle_stage = $_POST['lifecycle_stage'];
    $vip_status = isset($_POST['vip_status']) ? 1 : 0;
    
    if (empty($email)) {
        $error = 'Email is required.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO newsletter_subscribers 
                (email, first_name, last_name, company, phone, location, 
                 interests, content_types, status, lifecycle_stage, vip_status,
                 subscription_source, confirmed_at, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'manual', NOW(), NOW())");
            
            $stmt->execute([
                $email, $first_name, $last_name, $company, $phone, $location,
                json_encode($interests), json_encode($content_types), 
                $status, $lifecycle_stage, $vip_status
            ]);
            
            $message = 'Subscriber added successfully!';
            
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'Email already exists in the system.';
            } else {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Subscriber - CodeMateRwa Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="lg:ml-64 p-4 lg:p-8">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Add New Subscriber</h1>
                    <p class="text-gray-600">Add a new subscriber to your newsletter</p>
                </div>
                <a href="index.php" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Subscribers
                </a>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-lg shadow p-6">
            <form method="POST" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Basic Information -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                        <input type="email" id="email" name="email" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                        <input type="text" id="first_name" name="first_name"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                        <input type="text" id="last_name" name="last_name"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label for="company" class="block text-sm font-medium text-gray-700 mb-2">Company</label>
                        <input type="text" id="company" name="company"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                        <input type="tel" id="phone" name="phone"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                        <input type="text" id="location" name="location"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <!-- Interests -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Interests</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        <label class="flex items-center">
                            <input type="checkbox" name="interests[]" value="web_development" class="mr-2">
                            Web Development
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="interests[]" value="mobile_apps" class="mr-2">
                            Mobile Apps
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="interests[]" value="ai_ml" class="mr-2">
                            AI & Machine Learning
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="interests[]" value="blockchain" class="mr-2">
                            Blockchain
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="interests[]" value="cybersecurity" class="mr-2">
                            Cybersecurity
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="interests[]" value="cloud_computing" class="mr-2">
                            Cloud Computing
                        </label>
                    </div>
                </div>

                <!-- Content Types -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Content Preferences</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        <label class="flex items-center">
                            <input type="checkbox" name="content_types[]" value="newsletters" class="mr-2" checked>
                            Newsletters
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="content_types[]" value="product_updates" class="mr-2">
                            Product Updates
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="content_types[]" value="events" class="mr-2">
                            Events
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="content_types[]" value="promotions" class="mr-2">
                            Promotions
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="content_types[]" value="tech_tips" class="mr-2">
                            Tech Tips
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="active">Active</option>
                            <option value="pending">Pending</option>
                            <option value="unsubscribed">Unsubscribed</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="lifecycle_stage" class="block text-sm font-medium text-gray-700 mb-2">Lifecycle Stage</label>
                        <select id="lifecycle_stage" name="lifecycle_stage" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="new">New</option>
                            <option value="engaged">Engaged</option>
                            <option value="regular">Regular</option>
                            <option value="vip">VIP</option>
                            <option value="at_risk">At Risk</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    
                    <div class="flex items-center pt-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="vip_status" class="mr-2">
                            <span class="text-sm font-medium text-gray-700">VIP Status</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="index.php" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400">
                        Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                        <i class="fas fa-save mr-2"></i>Add Subscriber
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>