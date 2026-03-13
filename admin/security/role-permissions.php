<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';
require_once '../includes/AdminAuth.php';

$page_title = 'Role Permissions';
$db = new Database();
$auth = new AdminAuth();

// Permission check temporarily disabled

$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'update_permissions') {
        $role = $_POST['role'];
        $permissions = $_POST['permissions'] ?? [];
        
        // Delete existing permissions for role
        $db->query('DELETE FROM admin_role_permissions WHERE role = :role');
        $db->bind(':role', $role);
        $db->execute();
        
        // Add new permissions
        foreach ($permissions as $permission_id) {
            $db->query('INSERT INTO admin_role_permissions (role, permission_id) VALUES (:role, :permission_id)');
            $db->bind(':role', $role);
            $db->bind(':permission_id', $permission_id);
            $db->execute();
        }
        
        $success = "Permissions updated for $role role";
    }
}

// Get all permissions
$db->query('SELECT * FROM admin_permissions ORDER BY name');
$all_permissions = $db->resultSet();

// Get role permissions
$roles = ['super_admin', 'admin', 'moderator'];
$role_permissions = [];

foreach ($roles as $role) {
    $db->query('
        SELECT p.id, p.name, p.description 
        FROM admin_permissions p 
        JOIN admin_role_permissions rp ON p.id = rp.permission_id 
        WHERE rp.role = :role 
        ORDER BY p.name
    ');
    $db->bind(':role', $role);
    $role_permissions[$role] = $db->resultSet();
}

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
                    <h1 class="text-2xl font-bold text-slate-900">Role Permissions</h1>
                    <p class="text-slate-600">Manage permissions for each admin role</p>
                </div>
                <a href="../dashboard.php" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors text-sm">
                    ← Back
                </a>
            </div>
        </div>

        <!-- Role Tabs -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="border-b border-slate-200">
                <nav class="flex space-x-8 px-6">
                    <?php foreach ($roles as $i => $role): ?>
                    <button onclick="showRole('<?php echo $role; ?>')" 
                            class="role-tab py-4 px-1 border-b-2 font-medium text-sm transition-colors
                                   <?php echo $i === 0 ? 'border-blue-500 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'; ?>"
                            data-role="<?php echo $role; ?>">
                        <?php echo ucfirst(str_replace('_', ' ', $role)); ?>
                        <span class="ml-2 bg-slate-100 text-slate-600 py-1 px-2 rounded-full text-xs">
                            <?php echo count($role_permissions[$role]); ?>
                        </span>
                    </button>
                    <?php endforeach; ?>
                </nav>
            </div>

            <?php foreach ($roles as $i => $role): ?>
            <div id="role-<?php echo $role; ?>" class="role-content p-6 <?php echo $i !== 0 ? 'hidden' : ''; ?>">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">
                            <?php echo ucfirst(str_replace('_', ' ', $role)); ?> Permissions
                        </h3>
                        <p class="text-sm text-slate-600">
                            <?php 
                            $descriptions = [
                                'super_admin' => 'Full system access with all permissions',
                                'admin' => 'Administrative access with most permissions',
                                'moderator' => 'Limited access for content moderation'
                            ];
                            echo $descriptions[$role];
                            ?>
                        </p>
                    </div>
                    <button onclick="editRole('<?php echo $role; ?>')" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
                        ✏️ Edit Permissions
                    </button>
                </div>

                <!-- Current Permissions -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php if (empty($role_permissions[$role])): ?>
                        <div class="col-span-full text-center py-8 text-slate-500">
                            <div class="text-4xl mb-2">🔒</div>
                            <p>No permissions assigned to this role</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($role_permissions[$role] as $permission): ?>
                        <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
                            <div class="font-medium text-slate-900 text-sm"><?php echo htmlspecialchars($permission['name']); ?></div>
                            <div class="text-xs text-slate-600 mt-1"><?php echo htmlspecialchars($permission['description'] ?? ''); ?></div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Edit Permissions Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-xl p-6 max-w-4xl mx-4 w-full max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-slate-900">Edit Role Permissions</h3>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form method="POST" id="editForm">
            <input type="hidden" name="action" value="update_permissions">
            <input type="hidden" name="role" id="editRole">
            
            <div class="mb-4">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-medium text-slate-900">Available Permissions</h4>
                    <div class="flex gap-2">
                        <button type="button" onclick="selectAll()" class="text-sm text-blue-600 hover:text-blue-800">Select All</button>
                        <button type="button" onclick="selectNone()" class="text-sm text-slate-600 hover:text-slate-800">Select None</button>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-96 overflow-y-auto border border-slate-200 rounded-lg p-4">
                    <?php foreach ($all_permissions as $permission): ?>
                    <label class="flex items-start space-x-3 p-3 rounded-lg hover:bg-slate-50 cursor-pointer">
                        <input type="checkbox" name="permissions[]" value="<?php echo $permission['id']; ?>" 
                               class="mt-1 permission-checkbox">
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium text-slate-900"><?php echo htmlspecialchars($permission['name']); ?></div>
                            <div class="text-xs text-slate-600"><?php echo htmlspecialchars($permission['description'] ?? ''); ?></div>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="flex gap-3 justify-end">
                <button type="button" onclick="closeEditModal()" 
                        class="px-4 py-2 text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 transition-colors">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Update Permissions
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.main-content { background-color: #f8fafc; min-height: 100vh; padding: 0.75rem; }
.content-area { max-width: 1200px; margin: 0 auto; }
</style>

<script>
const rolePermissions = <?php echo json_encode($role_permissions); ?>;

function showRole(role) {
    // Hide all role contents
    document.querySelectorAll('.role-content').forEach(el => el.classList.add('hidden'));
    
    // Show selected role content
    document.getElementById('role-' + role).classList.remove('hidden');
    
    // Update tab styles
    document.querySelectorAll('.role-tab').forEach(tab => {
        tab.classList.remove('border-blue-500', 'text-blue-600');
        tab.classList.add('border-transparent', 'text-slate-500');
    });
    
    document.querySelector(`[data-role="${role}"]`).classList.remove('border-transparent', 'text-slate-500');
    document.querySelector(`[data-role="${role}"]`).classList.add('border-blue-500', 'text-blue-600');
}

function editRole(role) {
    document.getElementById('editRole').value = role;
    
    // Clear all checkboxes
    document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = false);
    
    // Check permissions for this role
    if (rolePermissions[role]) {
        rolePermissions[role].forEach(permission => {
            const checkbox = document.querySelector(`input[value="${permission.id}"]`);
            if (checkbox) checkbox.checked = true;
        });
    }
    
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

function selectAll() {
    document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = true);
}

function selectNone() {
    document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = false);
}

// Close modal on outside click
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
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