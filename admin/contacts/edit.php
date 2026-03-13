<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

$contact_id = $_GET['id'] ?? 0;
$message = '';
$error = '';

// Get contact details
$stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
$stmt->execute([$contact_id]);
$contact = $stmt->fetch();

if (!$contact) {
    header('Location: index.php');
    exit();
}

// Get admin users for assignment
$admin_users = $pdo->query("SELECT id, full_name FROM admin_users WHERE status = 'active' ORDER BY full_name")->fetchAll();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $company = trim($_POST['company']);
    $subject = trim($_POST['subject']);
    $message_content = trim($_POST['message']);
    $contact_type = $_POST['contact_type'];
    $priority = $_POST['priority'];
    $status = $_POST['status'];
    $assigned_to = $_POST['assigned_to'] ?: null;
    $follow_up_date = $_POST['follow_up_date'] ?: null;
    $admin_notes = trim($_POST['admin_notes']);
    
    if (empty($name) || empty($email) || empty($subject) || empty($message_content)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE contacts SET 
                                   name = ?, email = ?, phone = ?, company = ?, subject = ?, 
                                   message = ?, contact_type = ?, priority = ?, status = ?, 
                                   assigned_to = ?, follow_up_date = ?, admin_notes = ?,
                                   updated_at = CURRENT_TIMESTAMP
                                   WHERE id = ?");
            
            $stmt->execute([
                $name, $email, $phone, $company, $subject, $message_content,
                $contact_type, $priority, $status, $assigned_to, $follow_up_date,
                $admin_notes, $contact_id
            ]);
            
            $message = 'Contact updated successfully!';
            
            // Refresh contact data
            $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
            $stmt->execute([$contact_id]);
            $contact = $stmt->fetch();
            
        } catch (PDOException $e) {
            $error = 'Error updating contact: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Contact - CodeMateRwa Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="lg:ml-64 p-4 lg:p-8">
        <div class="mb-6 lg:mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="mb-4 lg:mb-0">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">Edit Contact</h1>
                    <p class="text-gray-600">Update contact information and management details</p>
                </div>
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                    <a href="view.php?id=<?= $contact['id'] ?>" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200 text-center">
                        <i class="fas fa-eye mr-2"></i>View Contact
                    </a>
                    <a href="index.php" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200 text-center">
                        <i class="fas fa-arrow-left mr-2"></i>Back to List
                    </a>
                </div>
            </div>
        </div>

        <?php include '../includes/notification.php'; ?>

        <form method="POST" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Contact Information -->
                    <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-6">Contact Information</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="name" name="name" required
                                       value="<?= htmlspecialchars($contact['name']) ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" id="email" name="email" required
                                       value="<?= htmlspecialchars($contact['email']) ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                                <input type="tel" id="phone" name="phone"
                                       value="<?= htmlspecialchars($contact['phone'] ?? '') ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label for="company" class="block text-sm font-medium text-gray-700 mb-2">Company</label>
                                <input type="text" id="company" name="company"
                                       value="<?= htmlspecialchars($contact['company'] ?? '') ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- Message Content -->
                    <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-6">Message Content</h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                                    Subject <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="subject" name="subject" required
                                       value="<?= htmlspecialchars($contact['subject']) ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                                    Message <span class="text-red-500">*</span>
                                </label>
                                <textarea id="message" name="message" rows="6" required
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($contact['message']) ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Admin Notes -->
                    <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-6">Admin Notes</h2>
                        
                        <div>
                            <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-2">Internal Notes</label>
                            <textarea id="admin_notes" name="admin_notes" rows="4"
                                      placeholder="Add internal notes about this contact..."
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($contact['admin_notes'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Management Settings -->
                    <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Management</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="contact_type" class="block text-sm font-medium text-gray-700 mb-2">Contact Type</label>
                                <select id="contact_type" name="contact_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="general" <?= $contact['contact_type'] === 'general' ? 'selected' : '' ?>>General</option>
                                    <option value="service_inquiry" <?= $contact['contact_type'] === 'service_inquiry' ? 'selected' : '' ?>>Service Inquiry</option>
                                    <option value="partnership" <?= $contact['contact_type'] === 'partnership' ? 'selected' : '' ?>>Partnership</option>
                                    <option value="support" <?= $contact['contact_type'] === 'support' ? 'selected' : '' ?>>Support</option>
                                    <option value="feedback" <?= $contact['contact_type'] === 'feedback' ? 'selected' : '' ?>>Feedback</option>
                                    <option value="complaint" <?= $contact['contact_type'] === 'complaint' ? 'selected' : '' ?>>Complaint</option>
                                    <option value="other" <?= $contact['contact_type'] === 'other' ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="priority" class="block text-sm font-medium text-gray-700 mb-2">Priority</label>
                                <select id="priority" name="priority" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="low" <?= $contact['priority'] === 'low' ? 'selected' : '' ?>>Low</option>
                                    <option value="medium" <?= $contact['priority'] === 'medium' ? 'selected' : '' ?>>Medium</option>
                                    <option value="high" <?= $contact['priority'] === 'high' ? 'selected' : '' ?>>High</option>
                                    <option value="urgent" <?= $contact['priority'] === 'urgent' ? 'selected' : '' ?>>Urgent</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="new" <?= $contact['status'] === 'new' ? 'selected' : '' ?>>New</option>
                                    <option value="read" <?= $contact['status'] === 'read' ? 'selected' : '' ?>>Read</option>
                                    <option value="in_progress" <?= $contact['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                    <option value="replied" <?= $contact['status'] === 'replied' ? 'selected' : '' ?>>Replied</option>
                                    <option value="resolved" <?= $contact['status'] === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                                    <option value="closed" <?= $contact['status'] === 'closed' ? 'selected' : '' ?>>Closed</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="assigned_to" class="block text-sm font-medium text-gray-700 mb-2">Assign To</label>
                                <select id="assigned_to" name="assigned_to" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Unassigned</option>
                                    <?php foreach ($admin_users as $admin): ?>
                                    <option value="<?= $admin['id'] ?>" <?= $contact['assigned_to'] == $admin['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($admin['full_name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div>
                                <label for="follow_up_date" class="block text-sm font-medium text-gray-700 mb-2">Follow-up Date</label>
                                <input type="date" id="follow_up_date" name="follow_up_date"
                                       value="<?= $contact['follow_up_date'] ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- Contact Details -->
                    <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Details</h3>
                        
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Source:</span>
                                <span class="font-medium"><?= ucfirst(str_replace('_', ' ', $contact['source'])) ?></span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-gray-600">Created:</span>
                                <span class="font-medium"><?= date('M j, Y', strtotime($contact['created_at'])) ?></span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-gray-600">Updated:</span>
                                <span class="font-medium"><?= date('M j, Y', strtotime($contact['updated_at'])) ?></span>
                            </div>
                            
                            <?php if ($contact['ip_address']): ?>
                            <div class="flex justify-between">
                                <span class="text-gray-600">IP Address:</span>
                                <span class="font-medium"><?= htmlspecialchars($contact['ip_address']) ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                        <div class="space-y-3">
                            <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200 text-sm lg:text-base">
                                <i class="fas fa-save mr-2"></i>Update Contact
                            </button>
                            
                            <a href="view.php?id=<?= $contact['id'] ?>" class="w-full bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200 flex items-center justify-center text-sm lg:text-base">
                                <i class="fas fa-eye mr-2"></i>View Contact
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</body>
</html>