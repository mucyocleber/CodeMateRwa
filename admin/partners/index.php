<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Partners Management';
$db = new Database();

// Get filters
$status_filter = $_GET['status'] ?? '';
$type_filter = $_GET['type'] ?? '';
$source_filter = $_GET['source'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$where_conditions = [];
$params = [];

if ($status_filter) {
    $where_conditions[] = "status = :status";
    $params[':status'] = $status_filter;
}
if ($type_filter) {
    $where_conditions[] = "organization_type = :type";
    $params[':type'] = $type_filter;
}
if ($source_filter) {
    $where_conditions[] = "source = :source";
    $params[':source'] = $source_filter;
}
if ($search) {
    $where_conditions[] = "(organization_name LIKE :search OR contact_person LIKE :search OR contact_email LIKE :search)";
    $params[':search'] = "%$search%";
}

$where_clause = $where_conditions ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$db->query("SELECT p.*, au.full_name as manager_name FROM partners p 
           LEFT JOIN admin_users au ON p.assigned_manager = au.id 
           $where_clause ORDER BY p.created_at DESC");

foreach ($params as $key => $value) {
    $db->bind($key, $value);
}

$partners = $db->resultSet();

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
                    <h1 class="text-2xl font-bold text-slate-900 mb-1">Partners Management</h1>
                    <p class="text-slate-600">Manage strategic partnerships and collaborations</p>
                </div>
                <a href="add.php" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Partner
                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6 shadow-sm">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Search partners..." 
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Status</option>
                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="approved" <?php echo $status_filter === 'approved' ? 'selected' : ''; ?>>Approved</option>
                        <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        <option value="rejected" <?php echo $status_filter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                </div>
                <div>
                    <select name="type" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Types</option>
                        <option value="startup" <?php echo $type_filter === 'startup' ? 'selected' : ''; ?>>Startup</option>
                        <option value="enterprise" <?php echo $type_filter === 'enterprise' ? 'selected' : ''; ?>>Enterprise</option>
                        <option value="university" <?php echo $type_filter === 'university' ? 'selected' : ''; ?>>University</option>
                        <option value="government" <?php echo $type_filter === 'government' ? 'selected' : ''; ?>>Government</option>
                        <option value="tech_hub" <?php echo $type_filter === 'tech_hub' ? 'selected' : ''; ?>>Tech Hub</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Filter</button>
                    <a href="index.php" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors">Clear</a>
                </div>
            </form>
        </div>

        <!-- Partners Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($partners as $partner): ?>
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center">
                            <?php if ($partner['logo']): ?>
                            <img src="../../uploads/partners/<?php echo $partner['logo']; ?>" alt="Logo" class="w-12 h-12 rounded-lg object-cover mr-3">
                            <?php else: ?>
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H3m2 0h4M9 7h6m-6 4h6m-6 4h6"></path>
                                </svg>
                            </div>
                            <?php endif; ?>
                            <div>
                                <h3 class="font-semibold text-slate-900 text-sm"><?php echo htmlspecialchars($partner['organization_name']); ?></h3>
                                <p class="text-xs text-slate-500"><?php echo ucfirst(str_replace('_', ' ', $partner['organization_type'])); ?></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <?php if ($partner['is_featured']): ?>
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Featured</span>
                            <?php endif; ?>
                            <?php if ($partner['is_strategic']): ?>
                            <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">Strategic</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Status & Level -->
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2 py-1 text-xs rounded-full
                            <?php 
                            switch($partner['status']) {
                                case 'active': echo 'bg-green-100 text-green-800'; break;
                                case 'pending': echo 'bg-yellow-100 text-yellow-800'; break;
                                case 'approved': echo 'bg-blue-100 text-blue-800'; break;
                                case 'inactive': echo 'bg-gray-100 text-gray-800'; break;
                                case 'rejected': echo 'bg-red-100 text-red-800'; break;
                                default: echo 'bg-gray-100 text-gray-800';
                            }
                            ?>">
                            <?php echo ucfirst($partner['status']); ?>
                        </span>
                        <span class="px-2 py-1 bg-slate-100 text-slate-700 text-xs rounded-full">
                            <?php echo ucfirst($partner['partnership_level']); ?>
                        </span>
                    </div>

                    <!-- Description -->
                    <p class="text-sm text-slate-600 mb-4 line-clamp-2">
                        <?php echo htmlspecialchars($partner['short_description'] ?: substr($partner['description'], 0, 100) . '...'); ?>
                    </p>

                    <!-- Contact Info -->
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-xs text-slate-500">
                            <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <?php echo htmlspecialchars($partner['contact_person']); ?>
                        </div>
                        <div class="flex items-center text-xs text-slate-500">
                            <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <?php echo htmlspecialchars($partner['contact_email']); ?>
                        </div>
                        <?php if ($partner['manager_name']): ?>
                        <div class="flex items-center text-xs text-slate-500">
                            <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Manager: <?php echo htmlspecialchars($partner['manager_name']); ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                        <div class="flex items-center gap-2">
                            <a href="edit.php?id=<?php echo $partner['id']; ?>" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Edit</a>
                            <span class="text-slate-300">|</span>
                            <button onclick="deletePartner(<?php echo $partner['id']; ?>, '<?php echo htmlspecialchars($partner['organization_name']); ?>')" 
                                    class="text-red-600 hover:text-red-700 text-sm font-medium">Delete</button>
                        </div>
                        <div class="text-xs text-slate-400">
                            <?php echo date('M j, Y', strtotime($partner['created_at'])); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($partners)): ?>
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center">
            <svg class="w-16 h-16 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H3m2 0h4M9 7h6m-6 4h6m-6 4h6"></path>
            </svg>
            <h3 class="text-lg font-medium text-slate-900 mb-2">No partners found</h3>
            <p class="text-slate-600 mb-4">Get started by adding your first partner.</p>
            <a href="add.php" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                Add Partner
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
        <h3 class="text-lg font-semibold text-slate-900 mb-2">Delete Partner</h3>
        <p class="text-slate-600 mb-4">Are you sure you want to delete <span id="partnerName" class="font-medium"></span>? This action cannot be undone.</p>
        <div class="flex justify-end gap-3">
            <button onclick="hideDeleteModal()" class="px-4 py-2 text-slate-600 hover:text-slate-800">Cancel</button>
            <button id="confirmDelete" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Delete</button>
        </div>
    </div>
</div>

<style>
.main-content { background-color: #f8fafc; min-height: 100vh; padding: 0.75rem; }
.content-area { max-width: 1200px; margin: 0 auto; }
.line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>

<script>
function deletePartner(id, name) {
    document.getElementById('partnerName').textContent = name;
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
    
    document.getElementById('confirmDelete').onclick = function() {
        window.location.href = 'delete.php?id=' + id;
    };
}

function hideDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.getElementById('deleteModal').classList.remove('flex');
}
</script>

<?php include '../includes/notification.php'; ?>
<?php include '../includes/footer.php'; ?>