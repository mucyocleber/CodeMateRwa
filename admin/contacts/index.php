<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

// Get filter parameters
$status_filter = $_GET['status'] ?? '';
$type_filter = $_GET['type'] ?? '';
$priority_filter = $_GET['priority'] ?? '';
$search = $_GET['search'] ?? '';

// Build query with filters
$where_conditions = [];
$params = [];

if ($status_filter) {
    $where_conditions[] = "status = ?";
    $params[] = $status_filter;
}

if ($type_filter) {
    $where_conditions[] = "contact_type = ?";
    $params[] = $type_filter;
}

if ($priority_filter) {
    $where_conditions[] = "priority = ?";
    $params[] = $priority_filter;
}

if ($search) {
    $where_conditions[] = "(name LIKE ? OR email LIKE ? OR subject LIKE ? OR company LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param, $search_param, $search_param]);
}

$where_clause = $where_conditions ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Get contacts with admin info
$query = "SELECT c.*, au.full_name as assigned_admin 
          FROM contacts c 
          LEFT JOIN admin_users au ON c.assigned_to = au.id 
          $where_clause 
          ORDER BY 
            CASE c.priority 
                WHEN 'urgent' THEN 1 
                WHEN 'high' THEN 2 
                WHEN 'medium' THEN 3 
                WHEN 'low' THEN 4 
            END,
            c.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$contacts = $stmt->fetchAll();

// Get statistics
$stats_query = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as new_count,
    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_count,
    SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved_count,
    SUM(CASE WHEN priority = 'urgent' THEN 1 ELSE 0 END) as urgent_count
    FROM contacts";
$stats = $pdo->query($stats_query)->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacts Management - CodeMateRwa Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .status-new { background: #dbeafe; color: #1e40af; }
        .status-read { background: #f3f4f6; color: #374151; }
        .status-in_progress { background: #fef3c7; color: #d97706; }
        .status-replied { background: #d1fae5; color: #065f46; }
        .status-resolved { background: #d1fae5; color: #065f46; }
        .status-closed { background: #f3f4f6; color: #6b7280; }
        
        .priority-urgent { background: #fee2e2; color: #dc2626; }
        .priority-high { background: #fed7aa; color: #ea580c; }
        .priority-medium { background: #fef3c7; color: #d97706; }
        .priority-low { background: #d1fae5; color: #059669; }
        
        .type-general { background: #dbeafe; color: #1e40af; }
        .type-service_inquiry { background: #e9d5ff; color: #7c3aed; }
        .type-partnership { background: #c7d2fe; color: #4338ca; }
        .type-support { background: #fed7aa; color: #ea580c; }
        .type-feedback { background: #d1fae5; color: #059669; }
        .type-complaint { background: #fee2e2; color: #dc2626; }
        .type-other { background: #f3f4f6; color: #6b7280; }
        
        @media (max-width: 768px) {
            .desktop-table { display: none; }
            .mobile-cards { display: block; }
        }
        @media (min-width: 769px) {
            .desktop-table { display: block; }
            .mobile-cards { display: none; }
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="lg:ml-64 p-4 lg:p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Contacts Management</h1>
            <p class="text-gray-600">Manage customer inquiries, support requests, and business communications</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 lg:gap-6 mb-6 lg:mb-8">
            <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                <div class="flex items-center">
                    <div class="p-2 lg:p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-envelope text-lg lg:text-xl"></i>
                    </div>
                    <div class="ml-3 lg:ml-4">
                        <p class="text-xs lg:text-sm font-medium text-gray-600">Total</p>
                        <p class="text-xl lg:text-2xl font-bold text-gray-900"><?= $stats['total'] ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                <div class="flex items-center">
                    <div class="p-2 lg:p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-star text-lg lg:text-xl"></i>
                    </div>
                    <div class="ml-3 lg:ml-4">
                        <p class="text-xs lg:text-sm font-medium text-gray-600">New</p>
                        <p class="text-xl lg:text-2xl font-bold text-blue-600"><?= $stats['new_count'] ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                <div class="flex items-center">
                    <div class="p-2 lg:p-3 rounded-full bg-yellow-100 text-yellow-600">
                        <i class="fas fa-clock text-lg lg:text-xl"></i>
                    </div>
                    <div class="ml-3 lg:ml-4">
                        <p class="text-xs lg:text-sm font-medium text-gray-600">Progress</p>
                        <p class="text-xl lg:text-2xl font-bold text-yellow-600"><?= $stats['in_progress_count'] ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                <div class="flex items-center">
                    <div class="p-2 lg:p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-check-circle text-lg lg:text-xl"></i>
                    </div>
                    <div class="ml-3 lg:ml-4">
                        <p class="text-xs lg:text-sm font-medium text-gray-600">Resolved</p>
                        <p class="text-xl lg:text-2xl font-bold text-green-600"><?= $stats['resolved_count'] ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                <div class="flex items-center">
                    <div class="p-2 lg:p-3 rounded-full bg-red-100 text-red-600">
                        <i class="fas fa-exclamation-triangle text-lg lg:text-xl"></i>
                    </div>
                    <div class="ml-3 lg:ml-4">
                        <p class="text-xs lg:text-sm font-medium text-gray-600">Urgent</p>
                        <p class="text-xl lg:text-2xl font-bold text-red-600"><?= $stats['urgent_count'] ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow mb-6 p-4 lg:p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" 
                           placeholder="Name, email, subject..." 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Statuses</option>
                        <option value="new" <?= $status_filter === 'new' ? 'selected' : '' ?>>New</option>
                        <option value="read" <?= $status_filter === 'read' ? 'selected' : '' ?>>Read</option>
                        <option value="in_progress" <?= $status_filter === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                        <option value="replied" <?= $status_filter === 'replied' ? 'selected' : '' ?>>Replied</option>
                        <option value="resolved" <?= $status_filter === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                        <option value="closed" <?= $status_filter === 'closed' ? 'selected' : '' ?>>Closed</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                    <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Types</option>
                        <option value="general" <?= $type_filter === 'general' ? 'selected' : '' ?>>General</option>
                        <option value="service_inquiry" <?= $type_filter === 'service_inquiry' ? 'selected' : '' ?>>Service Inquiry</option>
                        <option value="partnership" <?= $type_filter === 'partnership' ? 'selected' : '' ?>>Partnership</option>
                        <option value="support" <?= $type_filter === 'support' ? 'selected' : '' ?>>Support</option>
                        <option value="feedback" <?= $type_filter === 'feedback' ? 'selected' : '' ?>>Feedback</option>
                        <option value="complaint" <?= $type_filter === 'complaint' ? 'selected' : '' ?>>Complaint</option>
                        <option value="other" <?= $type_filter === 'other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Priority</label>
                    <select name="priority" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Priorities</option>
                        <option value="urgent" <?= $priority_filter === 'urgent' ? 'selected' : '' ?>>Urgent</option>
                        <option value="high" <?= $priority_filter === 'high' ? 'selected' : '' ?>>High</option>
                        <option value="medium" <?= $priority_filter === 'medium' ? 'selected' : '' ?>>Medium</option>
                        <option value="low" <?= $priority_filter === 'low' ? 'selected' : '' ?>>Low</option>
                    </select>
                </div>
                
                <div class="md:col-span-2 lg:col-span-1 flex items-end">
                    <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Desktop Table -->
        <div class="desktop-table bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Priority</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($contacts as $contact): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($contact['name']) ?></div>
                                    <div class="text-sm text-gray-500"><?= htmlspecialchars($contact['email']) ?></div>
                                    <?php if ($contact['company']): ?>
                                        <div class="text-xs text-gray-400"><?= htmlspecialchars($contact['company']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 max-w-xs truncate"><?= htmlspecialchars($contact['subject']) ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full type-<?= $contact['contact_type'] ?>">
                                    <?= ucfirst(str_replace('_', ' ', $contact['contact_type'])) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full priority-<?= $contact['priority'] ?>">
                                    <?= ucfirst($contact['priority']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full status-<?= $contact['status'] ?>">
                                    <?= ucfirst(str_replace('_', ' ', $contact['status'])) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?= date('M j, Y', strtotime($contact['created_at'])) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="view.php?id=<?= $contact['id'] ?>" class="text-blue-600 hover:text-blue-900 mr-3">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="edit.php?id=<?= $contact['id'] ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="deleteContact(<?= $contact['id'] ?>)" class="text-red-600 hover:text-red-900">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mobile Cards -->
        <div class="mobile-cards space-y-4">
            <?php foreach ($contacts as $contact): ?>
            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex-1">
                        <h3 class="font-medium text-gray-900"><?= htmlspecialchars($contact['name']) ?></h3>
                        <p class="text-sm text-gray-500"><?= htmlspecialchars($contact['email']) ?></p>
                        <?php if ($contact['company']): ?>
                            <p class="text-xs text-gray-400"><?= htmlspecialchars($contact['company']) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="flex space-x-2">
                        <a href="view.php?id=<?= $contact['id'] ?>" class="text-blue-600 hover:text-blue-900">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="edit.php?id=<?= $contact['id'] ?>" class="text-indigo-600 hover:text-indigo-900">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button onclick="deleteContact(<?= $contact['id'] ?>)" class="text-red-600 hover:text-red-900">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                
                <div class="mb-3">
                    <p class="text-sm text-gray-900 font-medium"><?= htmlspecialchars($contact['subject']) ?></p>
                    <p class="text-xs text-gray-500 mt-1"><?= date('M j, Y g:i A', strtotime($contact['created_at'])) ?></p>
                </div>
                
                <div class="flex flex-wrap gap-2">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full type-<?= $contact['contact_type'] ?>">
                        <?= ucfirst(str_replace('_', ' ', $contact['contact_type'])) ?>
                    </span>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full priority-<?= $contact['priority'] ?>">
                        <?= ucfirst($contact['priority']) ?>
                    </span>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full status-<?= $contact['status'] ?>">
                        <?= ucfirst(str_replace('_', ' ', $contact['status'])) ?>
                    </span>
                </div>
                
                <?php if ($contact['assigned_admin']): ?>
                <div class="mt-2 text-xs text-gray-500">
                    Assigned to: <?= htmlspecialchars($contact['assigned_admin']) ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg p-6 max-w-sm w-full">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Delete Contact</h3>
            <p class="text-sm text-gray-500 mb-6">Are you sure you want to delete this contact? This action cannot be undone.</p>
            <div class="flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3">
                <button onclick="closeDeleteModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
                    Cancel
                </button>
                <button id="confirmDelete" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700">
                    Delete
                </button>
            </div>
        </div>
    </div>

    <script>
        let deleteContactId = null;

        function deleteContact(id) {
            deleteContactId = id;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
            deleteContactId = null;
        }

        document.getElementById('confirmDelete').addEventListener('click', function() {
            if (deleteContactId) {
                window.location.href = `delete.php?id=${deleteContactId}`;
            }
        });
    </script>
</body>
</html>