<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Testimonials Management';
$db = new Database();

// Get filters
$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$where_conditions = [];
$params = [];

if ($status_filter) {
    $where_conditions[] = "t.status = :status";
    $params[':status'] = $status_filter;
}
if ($search) {
    $where_conditions[] = "(t.client_name LIKE :search OR t.client_company LIKE :search OR t.testimonial LIKE :search)";
    $params[':search'] = "%$search%";
}

$where_clause = $where_conditions ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$db->query("SELECT t.*, p.title as project_title, s.name as service_name 
           FROM testimonials t 
           LEFT JOIN portfolio_projects p ON t.project_id = p.id 
           LEFT JOIN services s ON t.service_id = s.id 
           $where_clause ORDER BY t.created_at DESC");

foreach ($params as $key => $value) {
    $db->bind($key, $value);
}

$testimonials = $db->resultSet();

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
                    <h1 class="text-2xl font-bold text-slate-900 mb-1">Testimonials Management</h1>
                    <p class="text-slate-600">Manage client testimonials and reviews</p>
                </div>
                <a href="add.php" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Testimonial
                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6 shadow-sm">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Search testimonials..." 
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Status</option>
                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="approved" <?php echo $status_filter === 'approved' ? 'selected' : ''; ?>>Approved</option>
                        <option value="rejected" <?php echo $status_filter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Filter</button>
                    <a href="index.php" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors">Clear</a>
                </div>
            </form>
        </div>

        <!-- Testimonials Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($testimonials as $testimonial): ?>
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center">
                            <?php if ($testimonial['client_avatar']): ?>
                            <img src="../../uploads/testimonials/<?php echo $testimonial['client_avatar']; ?>" alt="Avatar" class="w-12 h-12 rounded-full object-cover mr-3">
                            <?php else: ?>
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <?php endif; ?>
                            <div>
                                <h3 class="font-semibold text-slate-900 text-sm"><?php echo htmlspecialchars($testimonial['client_name']); ?></h3>
                                <p class="text-xs text-slate-500"><?php echo htmlspecialchars($testimonial['client_position']); ?></p>
                                <?php if ($testimonial['client_company']): ?>
                                <p class="text-xs text-slate-400"><?php echo htmlspecialchars($testimonial['client_company']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <?php if ($testimonial['is_featured']): ?>
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Featured</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Rating -->
                    <div class="flex items-center mb-3">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <svg class="w-4 h-4 <?php echo $i <= $testimonial['rating'] ? 'text-yellow-400' : 'text-gray-300'; ?>" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        <?php endfor; ?>
                        <span class="ml-2 text-sm text-slate-600"><?php echo $testimonial['rating']; ?>/5</span>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <span class="px-2 py-1 text-xs rounded-full
                            <?php 
                            switch($testimonial['status']) {
                                case 'approved': echo 'bg-green-100 text-green-800'; break;
                                case 'pending': echo 'bg-yellow-100 text-yellow-800'; break;
                                case 'rejected': echo 'bg-red-100 text-red-800'; break;
                                default: echo 'bg-gray-100 text-gray-800';
                            }
                            ?>">
                            <?php echo ucfirst($testimonial['status']); ?>
                        </span>
                    </div>

                    <!-- Testimonial Text -->
                    <blockquote class="text-sm text-slate-600 mb-4 italic line-clamp-3">
                        "<?php echo htmlspecialchars($testimonial['testimonial']); ?>"
                    </blockquote>

                    <!-- Related Project/Service -->
                    <?php if ($testimonial['project_title'] || $testimonial['service_name']): ?>
                    <div class="mb-4 p-3 bg-slate-50 rounded-lg">
                        <div class="text-xs text-slate-500 mb-1">Related to:</div>
                        <div class="text-sm font-medium text-slate-700">
                            <?php echo htmlspecialchars($testimonial['project_title'] ?: $testimonial['service_name']); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Actions -->
                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                        <div class="flex items-center gap-2">
                            <a href="edit.php?id=<?php echo $testimonial['id']; ?>" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Edit</a>
                            <span class="text-slate-300">|</span>
                            <button onclick="deleteTestimonial(<?php echo $testimonial['id']; ?>, '<?php echo htmlspecialchars($testimonial['client_name']); ?>')" 
                                    class="text-red-600 hover:text-red-700 text-sm font-medium">Delete</button>
                        </div>
                        <div class="text-xs text-slate-400">
                            <?php echo date('M j, Y', strtotime($testimonial['created_at'])); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($testimonials)): ?>
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center">
            <svg class="w-16 h-16 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
            </svg>
            <h3 class="text-lg font-medium text-slate-900 mb-2">No testimonials found</h3>
            <p class="text-slate-600 mb-4">Get started by adding your first testimonial.</p>
            <a href="add.php" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                Add Testimonial
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
        <h3 class="text-lg font-semibold text-slate-900 mb-2">Delete Testimonial</h3>
        <p class="text-slate-600 mb-4">Are you sure you want to delete the testimonial from <span id="clientName" class="font-medium"></span>? This action cannot be undone.</p>
        <div class="flex justify-end gap-3">
            <button onclick="hideDeleteModal()" class="px-4 py-2 text-slate-600 hover:text-slate-800">Cancel</button>
            <button id="confirmDelete" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Delete</button>
        </div>
    </div>
</div>

<style>
.main-content { background-color: #f8fafc; min-height: 100vh; padding: 0.75rem; }
.content-area { max-width: 1200px; margin: 0 auto; }
.line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
</style>

<script>
function deleteTestimonial(id, name) {
    document.getElementById('clientName').textContent = name;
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