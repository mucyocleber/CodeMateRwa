<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'FAQs Management';
$db = new Database();

// Get filters
$category_filter = $_GET['category'] ?? '';
$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$where_conditions = [];
$params = [];

if ($category_filter) {
    $where_conditions[] = "category = :category";
    $params[':category'] = $category_filter;
}
if ($status_filter) {
    $where_conditions[] = "is_active = :status";
    $params[':status'] = $status_filter === 'active' ? 1 : 0;
}
if ($search) {
    $where_conditions[] = "(question LIKE :search OR answer LIKE :search)";
    $params[':search'] = "%$search%";
}

$where_clause = $where_conditions ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$db->query("SELECT * FROM faqs $where_clause ORDER BY sort_order ASC, created_at DESC");

foreach ($params as $key => $value) {
    $db->bind($key, $value);
}

$faqs = $db->resultSet();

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
                    <h1 class="text-2xl font-bold text-slate-900 mb-1">FAQs Management</h1>
                    <p class="text-slate-600">Manage frequently asked questions</p>
                </div>
                <a href="add.php" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add FAQ
                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6 shadow-sm">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Search FAQs..." 
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <select name="category" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Categories</option>
                        <option value="general" <?php echo $category_filter === 'general' ? 'selected' : ''; ?>>General</option>
                        <option value="services" <?php echo $category_filter === 'services' ? 'selected' : ''; ?>>Services</option>
                        <option value="pricing" <?php echo $category_filter === 'pricing' ? 'selected' : ''; ?>>Pricing</option>
                        <option value="technical" <?php echo $category_filter === 'technical' ? 'selected' : ''; ?>>Technical</option>
                        <option value="partnership" <?php echo $category_filter === 'partnership' ? 'selected' : ''; ?>>Partnership</option>
                    </select>
                </div>
                <div>
                    <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Status</option>
                        <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Filter</button>
                    <a href="index.php" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors">Clear</a>
                </div>
            </form>
        </div>

        <!-- FAQs List -->
        <div class="space-y-4">
            <?php foreach ($faqs as $faq): ?>
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="px-2 py-1 text-xs rounded-full
                                    <?php 
                                    switch($faq['category']) {
                                        case 'general': echo 'bg-blue-100 text-blue-800'; break;
                                        case 'services': echo 'bg-green-100 text-green-800'; break;
                                        case 'pricing': echo 'bg-yellow-100 text-yellow-800'; break;
                                        case 'technical': echo 'bg-purple-100 text-purple-800'; break;
                                        case 'partnership': echo 'bg-pink-100 text-pink-800'; break;
                                        default: echo 'bg-gray-100 text-gray-800';
                                    }
                                    ?>">
                                    <?php echo ucfirst($faq['category']); ?>
                                </span>
                                <span class="px-2 py-1 text-xs rounded-full <?php echo $faq['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                    <?php echo $faq['is_active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                                <span class="text-xs text-slate-500">Order: <?php echo $faq['sort_order']; ?></span>
                            </div>
                            <h3 class="text-lg font-semibold text-slate-900 mb-3">
                                <?php echo htmlspecialchars($faq['question']); ?>
                            </h3>
                            <div class="text-slate-600 prose prose-sm max-w-none">
                                <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                        <div class="flex items-center gap-2">
                            <a href="edit.php?id=<?php echo $faq['id']; ?>" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Edit</a>
                            <span class="text-slate-300">|</span>
                            <button onclick="deleteFaq(<?php echo $faq['id']; ?>, '<?php echo htmlspecialchars(substr($faq['question'], 0, 50)); ?>...')" 
                                    class="text-red-600 hover:text-red-700 text-sm font-medium">Delete</button>
                        </div>
                        <div class="text-xs text-slate-400">
                            <?php echo date('M j, Y', strtotime($faq['created_at'])); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($faqs)): ?>
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center">
            <svg class="w-16 h-16 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="text-lg font-medium text-slate-900 mb-2">No FAQs found</h3>
            <p class="text-slate-600 mb-4">Get started by adding your first FAQ.</p>
            <a href="add.php" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                Add FAQ
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
        <h3 class="text-lg font-semibold text-slate-900 mb-2">Delete FAQ</h3>
        <p class="text-slate-600 mb-4">Are you sure you want to delete "<span id="faqQuestion" class="font-medium"></span>"? This action cannot be undone.</p>
        <div class="flex justify-end gap-3">
            <button onclick="hideDeleteModal()" class="px-4 py-2 text-slate-600 hover:text-slate-800">Cancel</button>
            <button id="confirmDelete" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Delete</button>
        </div>
    </div>
</div>

<style>
.main-content { background-color: #f8fafc; min-height: 100vh; padding: 0.75rem; }
.content-area { max-width: 1000px; margin: 0 auto; }
</style>

<script>
function deleteFaq(id, question) {
    document.getElementById('faqQuestion').textContent = question;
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