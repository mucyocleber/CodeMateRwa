<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';
require_once '../includes/AdminAuth.php';

$page_title = 'Permissions Management';
$db = new Database();
$auth = new AdminAuth();

// Permission check temporarily disabled

$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_permission':
                $name = trim($_POST['name']);
                $description = trim($_POST['description']);
                
                if (empty($name)) {
                    $error = 'Permission name is required';
                } else {
                    $db->query('SELECT id FROM admin_permissions WHERE name = :name');
                    $db->bind(':name', $name);
                    if ($db->single()) {
                        $error = 'Permission already exists';
                    } else {
                        $db->query('INSERT INTO admin_permissions (name, description) VALUES (:name, :description)');
                        $db->bind(':name', $name);
                        $db->bind(':description', $description);
                        if ($db->execute()) {
                            $success = 'Permission added successfully';
                        } else {
                            $error = 'Failed to add permission';
                        }
                    }
                }
                break;
                
            case 'delete_permission':
                $id = (int)$_POST['id'];
                $db->query('DELETE FROM admin_permissions WHERE id = :id');
                $db->bind(':id', $id);
                if ($db->execute()) {
                    $success = 'Permission deleted successfully';
                } else {
                    $error = 'Failed to delete permission';
                }
                break;
        }
    }
}

// Get all permissions
$db->query('SELECT * FROM admin_permissions ORDER BY name');
$permissions = $db->resultSet();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="main-content">
    <div class="content-area">
        <!-- Header -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Permissions Management</h1>
                    <p class="text-slate-600">Manage system permissions and access controls</p>
                </div>
                <div class="flex gap-3">
                    <button onclick="showAddModal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
                        ➕ Add Permission
                    </button>
                    <a href="../dashboard.php" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors text-sm">
                        ← Back
                    </a>
                </div>
            </div>
        </div>

        <!-- Permissions Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-200">
                <h3 class="text-lg font-semibold text-slate-900">System Permissions</h3>
                <p class="text-sm text-slate-600 mt-1">Total: <?php echo count($permissions); ?> permissions</p>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Permission</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Created</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <?php foreach ($permissions as $permission): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-slate-900"><?php echo htmlspecialchars($permission['name']); ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-slate-600"><?php echo htmlspecialchars($permission['description'] ?? '-'); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                <?php echo date('M j, Y', strtotime($permission['created_at'])); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <button onclick="deletePermission(<?php echo $permission['id']; ?>)" 
                                        class="text-red-600 hover:text-red-900 font-medium">
                                    Delete
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Permission Modal -->
<div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-xl p-6 max-w-md mx-4 w-full">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Add New Permission</h3>
        <form method="POST">
            <input type="hidden" name="action" value="add_permission">
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-2">Permission Name</label>
                <input type="text" name="name" required placeholder="e.g., users.create" 
                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="text-xs text-slate-500 mt-1">Use dot notation (e.g., module.action)</p>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Description</label>
                <textarea name="description" rows="3" placeholder="Describe what this permission allows" 
                          class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="closeAddModal()" 
                        class="px-4 py-2 text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 transition-colors">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Add Permission
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-xl p-6 max-w-md mx-4 w-full">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Delete Permission</h3>
            <p class="text-gray-600 mb-6">Are you sure you want to delete this permission? This will also remove it from all roles.</p>
            <div class="flex gap-3 justify-center">
                <button onclick="closeDeleteModal()" 
                        class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    Cancel
                </button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete_permission">
                    <input type="hidden" name="id" id="deletePermissionId">
                    <button type="submit" 
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.main-content { background-color: #f8fafc; min-height: 100vh; padding: 0.75rem; }
.content-area { max-width: 1200px; margin: 0 auto; }
</style>

<script>
function showAddModal() {
    document.getElementById('addModal').classList.remove('hidden');
}

function closeAddModal() {
    document.getElementById('addModal').classList.add('hidden');
}

function deletePermission(id) {
    document.getElementById('deletePermissionId').value = id;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Close modals on outside click
document.getElementById('addModal').addEventListener('click', function(e) {
    if (e.target === this) closeAddModal();
});

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});

// Show notifications
<?php if ($success): ?>
setTimeout(() => {
    alert('<?php echo addslashes($success); ?>');
    window.location.reload();
}, 100);
<?php endif; ?>

<?php if ($error): ?>
setTimeout(() => {
    alert('<?php echo addslashes($error); ?>');
}, 100);
<?php endif; ?>
</script>

<?php include '../includes/footer.php'; ?>