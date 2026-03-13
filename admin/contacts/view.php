<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

$contact_id = $_GET['id'] ?? 0;

// Get contact details
$stmt = $pdo->prepare("SELECT c.*, au.full_name as assigned_admin 
                       FROM contacts c 
                       LEFT JOIN admin_users au ON c.assigned_to = au.id 
                       WHERE c.id = ?");
$stmt->execute([$contact_id]);
$contact = $stmt->fetch();

if (!$contact) {
    header('Location: index.php');
    exit();
}

// Mark as read if it's new
if ($contact['status'] === 'new') {
    $update_stmt = $pdo->prepare("UPDATE contacts SET status = 'read', updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $update_stmt->execute([$contact_id]);
    $contact['status'] = 'read';
}

// Get all admin users for assignment
$admin_users = $pdo->query("SELECT id, full_name FROM admin_users WHERE status = 'active' ORDER BY full_name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Details - CodeMateRwa Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="lg:ml-64 p-4 lg:p-8">
        <div class="mb-6 lg:mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="mb-4 lg:mb-0">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">Contact Details</h1>
                    <p class="text-gray-600">View and manage contact information</p>
                </div>
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                    <a href="edit.php?id=<?= $contact['id'] ?>" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200 text-center">
                        <i class="fas fa-edit mr-2"></i>Edit Contact
                    </a>
                    <a href="index.php" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200 text-center">
                        <i class="fas fa-arrow-left mr-2"></i>Back to List
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
            <!-- Contact Information -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow p-4 lg:p-6 mb-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Contact Information</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                            <p class="text-gray-900"><?= htmlspecialchars($contact['name']) ?></p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <p class="text-gray-900">
                                <a href="mailto:<?= htmlspecialchars($contact['email']) ?>" class="text-blue-600 hover:text-blue-800">
                                    <?= htmlspecialchars($contact['email']) ?>
                                </a>
                            </p>
                        </div>
                        
                        <?php if ($contact['phone']): ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <p class="text-gray-900">
                                <a href="tel:<?= htmlspecialchars($contact['phone']) ?>" class="text-blue-600 hover:text-blue-800">
                                    <?= htmlspecialchars($contact['phone']) ?>
                                </a>
                            </p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($contact['company']): ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Company</label>
                            <p class="text-gray-900"><?= htmlspecialchars($contact['company']) ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Source</label>
                            <p class="text-gray-900"><?= ucfirst(str_replace('_', ' ', $contact['source'])) ?></p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">IP Address</label>
                            <p class="text-gray-900"><?= htmlspecialchars($contact['ip_address'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                </div>

                <!-- Message Content -->
                <div class="bg-white rounded-lg shadow p-4 lg:p-6 mb-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Message</h2>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                        <p class="text-gray-900 font-medium"><?= htmlspecialchars($contact['subject']) ?></p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                        <div class="bg-gray-50 rounded-md p-3 lg:p-4">
                            <p class="text-gray-900 whitespace-pre-wrap text-sm lg:text-base"><?= htmlspecialchars($contact['message']) ?></p>
                        </div>
                    </div>
                </div>

                <!-- Admin Notes -->
                <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Admin Notes</h2>
                    
                    <form id="notesForm" class="space-y-4">
                        <div>
                            <textarea id="adminNotes" name="admin_notes" rows="4" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Add internal notes about this contact..."><?= htmlspecialchars($contact['admin_notes'] ?? '') ?></textarea>
                        </div>
                        
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                            <i class="fas fa-save mr-2"></i>Save Notes
                        </button>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Status & Priority -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Status & Priority</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select id="statusSelect" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="new" <?= $contact['status'] === 'new' ? 'selected' : '' ?>>New</option>
                                <option value="read" <?= $contact['status'] === 'read' ? 'selected' : '' ?>>Read</option>
                                <option value="in_progress" <?= $contact['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                <option value="replied" <?= $contact['status'] === 'replied' ? 'selected' : '' ?>>Replied</option>
                                <option value="resolved" <?= $contact['status'] === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                                <option value="closed" <?= $contact['status'] === 'closed' ? 'selected' : '' ?>>Closed</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Priority</label>
                            <select id="prioritySelect" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="low" <?= $contact['priority'] === 'low' ? 'selected' : '' ?>>Low</option>
                                <option value="medium" <?= $contact['priority'] === 'medium' ? 'selected' : '' ?>>Medium</option>
                                <option value="high" <?= $contact['priority'] === 'high' ? 'selected' : '' ?>>High</option>
                                <option value="urgent" <?= $contact['priority'] === 'urgent' ? 'selected' : '' ?>>Urgent</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Assign To</label>
                            <select id="assignSelect" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Unassigned</option>
                                <?php foreach ($admin_users as $admin): ?>
                                <option value="<?= $admin['id'] ?>" <?= $contact['assigned_to'] == $admin['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($admin['full_name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <button onclick="updateContact()" class="w-full bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition duration-200">
                            <i class="fas fa-save mr-2"></i>Update
                        </button>
                    </div>
                </div>

                <!-- Contact Details -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Details</h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Type:</span>
                            <span class="text-sm font-medium text-gray-900">
                                <?= ucfirst(str_replace('_', ' ', $contact['contact_type'])) ?>
                            </span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Created:</span>
                            <span class="text-sm font-medium text-gray-900">
                                <?= date('M j, Y g:i A', strtotime($contact['created_at'])) ?>
                            </span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Updated:</span>
                            <span class="text-sm font-medium text-gray-900">
                                <?= date('M j, Y g:i A', strtotime($contact['updated_at'])) ?>
                            </span>
                        </div>
                        
                        <?php if ($contact['follow_up_date']): ?>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Follow-up:</span>
                            <span class="text-sm font-medium text-gray-900">
                                <?= date('M j, Y', strtotime($contact['follow_up_date'])) ?>
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    
                    <div class="space-y-3">
                        <a href="reply.php?id=<?= $contact['id'] ?>" 
                           class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200 flex items-center justify-center">
                            <i class="fas fa-reply mr-2"></i>Reply Email
                        </a>
                        
                        <a href="mailto:<?= htmlspecialchars($contact['email']) ?>" 
                           class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition duration-200 flex items-center justify-center">
                            <i class="fas fa-envelope mr-2"></i>Direct Email
                        </a>
                        
                        <?php if ($contact['phone']): ?>
                        <a href="tel:<?= htmlspecialchars($contact['phone']) ?>" 
                           class="w-full bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition duration-200 flex items-center justify-center">
                            <i class="fas fa-phone mr-2"></i>Call
                        </a>
                        <?php endif; ?>
                        
                        <button onclick="deleteContact()" 
                                class="w-full bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition duration-200 flex items-center justify-center">
                            <i class="fas fa-trash mr-2"></i>Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <div id="message" class="fixed top-4 right-4 z-50 hidden"></div>

    <script>
        function updateContact() {
            const status = document.getElementById('statusSelect').value;
            const priority = document.getElementById('prioritySelect').value;
            const assignedTo = document.getElementById('assignSelect').value;
            
            fetch('update_contact.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    id: <?= $contact['id'] ?>,
                    status: status,
                    priority: priority,
                    assigned_to: assignedTo || null
                })
            })
            .then(response => response.json())
            .then(data => {
                showMessage(data.message, data.success ? 'success' : 'error');
            })
            .catch(error => {
                showMessage('Error updating contact', 'error');
            });
        }

        document.getElementById('notesForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const notes = document.getElementById('adminNotes').value;
            
            fetch('update_notes.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    id: <?= $contact['id'] ?>,
                    admin_notes: notes
                })
            })
            .then(response => response.json())
            .then(data => {
                showMessage(data.message, data.success ? 'success' : 'error');
            })
            .catch(error => {
                showMessage('Error saving notes', 'error');
            });
        });

        function deleteContact() {
            if (confirm('Are you sure you want to delete this contact? This action cannot be undone.')) {
                window.location.href = 'delete.php?id=<?= $contact['id'] ?>';
            }
        }

        function showMessage(message, type) {
            const messageDiv = document.getElementById('message');
            messageDiv.className = `fixed top-4 right-4 z-50 px-4 py-2 rounded-md ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white`;
            messageDiv.textContent = message;
            messageDiv.classList.remove('hidden');
            
            setTimeout(() => {
                messageDiv.classList.add('hidden');
            }, 3000);
        }
    </script>
</body>
</html>