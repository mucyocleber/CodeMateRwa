<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Admin Users Management';
$db = new Database();

// Get admin users with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

$db->query('SELECT COUNT(*) as total FROM admin_users');
$total_admins = $db->single()['total'];
$total_pages = ceil($total_admins / $limit);

$db->query('SELECT * FROM admin_users ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
$db->bind(':limit', $limit);
$db->bind(':offset', $offset);
$admins = $db->resultSet();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="main-content">
    <div class="content-area">
        <!-- Page Header -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0 mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 mb-1">Admin Users Management</h1>
                    <p class="text-slate-600">Manage system administrators and their permissions</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <button onclick="toggleFilters()" id="filterToggle" class="inline-flex items-center justify-center px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors font-medium text-sm">
                        <svg class="w-4 h-4 mr-2 transition-transform duration-200" id="filterIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        <span id="filterText">Filters</span>
                    </button>
                    <a href="add.php" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add Admin
                    </a>
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-slate-100 text-slate-700">
                    <?php echo $total_admins; ?> Total Admins
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                    <?php 
                        $db->query('SELECT COUNT(*) as total FROM admin_users WHERE status = "active"');
                        echo $db->single()['total'];
                    ?> Active
                </span>
            </div>
        </div>

        <!-- Filters Panel -->
        <div id="filtersPanel" class="bg-white rounded-xl border border-slate-200 shadow-sm mb-6 overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0; opacity: 0;">
            <div class="p-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Search</label>
                        <input type="text" id="searchInput" placeholder="Search admins..." 
                               class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                        <select id="statusFilter" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="suspended">Suspended</option>
                            <option value="locked">Locked</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Sort</label>
                        <select id="sortFilter" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="date_desc">Date (Newest)</option>
                            <option value="date_asc">Date (Oldest)</option>
                            <option value="name">Name A-Z</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-between items-center mt-4 pt-4 border-t border-slate-200">
                    <button onclick="clearAllFilters()" class="text-slate-600 hover:text-slate-800 font-medium text-sm">
                        Clear Filters
                    </button>
                    <div class="text-sm text-slate-500">
                        <span id="resultsCount"><?php echo $total_admins; ?></span> admins
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Users Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6" id="adminsGrid">
            <?php foreach ($admins as $admin): ?>
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-lg transition-all duration-200 admin-card" 
                 data-status="<?php echo $admin['status']; ?>"
                 data-name="<?php echo strtolower($admin['full_name']); ?>"
                 data-date="<?php echo strtotime($admin['created_at']); ?>">
                
                <!-- Admin Avatar -->
                <div class="p-6 text-center border-b border-slate-100">
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-2xl font-bold">
                        <?php echo strtoupper(substr($admin['full_name'], 0, 2)); ?>
                    </div>
                    
                    <!-- Status Badge -->
                    <div class="mb-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                            <?php 
                            $statusColors = [
                                'active' => 'bg-green-100 text-green-800',
                                'inactive' => 'bg-gray-100 text-gray-800',
                                'suspended' => 'bg-red-100 text-red-800',
                                'locked' => 'bg-orange-100 text-orange-800'
                            ];
                            echo $statusColors[$admin['status']] ?? 'bg-gray-100 text-gray-800';
                            ?>">
                            <?php echo ucfirst($admin['status']); ?>
                        </span>
                    </div>
                    
                    <h3 class="font-semibold text-slate-900 text-lg mb-1">
                        <?php echo htmlspecialchars($admin['full_name']); ?>
                    </h3>
                    <p class="text-slate-600 text-sm">
                        <?php echo htmlspecialchars($admin['email']); ?>
                    </p>
                </div>
                
                <!-- Admin Details -->
                <div class="p-6">
                    <div class="space-y-3 mb-4">
                        <div class="flex items-center text-sm text-slate-600">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            @<?php echo htmlspecialchars($admin['username']); ?>
                        </div>
                        <div class="flex items-center text-sm text-slate-600">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            <?php echo ucfirst($admin['role']); ?>
                        </div>
                        <?php if ($admin['last_login']): ?>
                        <div class="flex items-center text-sm text-slate-600">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Last: <?php echo date('M j, Y', strtotime($admin['last_login'])); ?>
                        </div>
                        <?php endif; ?>
                        <div class="flex items-center text-sm text-slate-600">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Joined <?php echo date('M j, Y', strtotime($admin['created_at'])); ?>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex gap-2">
                        <a href="edit.php?id=<?php echo $admin['id']; ?>" 
                           class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit
                        </a>
                        <button onclick="deleteAdmin(<?php echo $admin['id']; ?>)" 
                                class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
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
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Delete Admin User</h3>
                    <p class="text-gray-600 mb-6">Are you sure you want to delete this admin user? This action cannot be undone.</p>
                    <div class="flex gap-3 justify-center">
                        <button onclick="closeDeleteModal()" class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                            Cancel
                        </button>
                        <button id="confirmDeleteBtn" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium">
                            Delete Admin
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="flex justify-center mt-8">
            <nav class="flex space-x-2">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" 
                       class="px-3 py-2 text-sm font-medium rounded-md <?php echo $i == $page ? 'bg-blue-600 text-white' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50'; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.main-content { background-color: #f8fafc; min-height: 100vh; padding: 0.75rem; }
.content-area { max-width: 1200px; margin: 0 auto; }
.admin-card { transition: all 0.2s ease; }
.admin-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }

@media (max-width: 768px) {
    .main-content { padding: 0.5rem; }
    .content-area { padding: 0 0.5rem; }
    .bg-white { margin: 0.25rem 0; }
    .p-6 { padding: 1.25rem !important; }
    .text-2xl { font-size: 1.25rem !important; }
    .grid { gap: 0.75rem !important; }
    .space-y-6 > * + * { margin-top: 1rem !important; }
}

@media (max-width: 480px) {
    .main-content { padding: 0.375rem; }
    .p-6 { padding: 1rem !important; }
    .px-4 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
    .py-3 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
    .text-sm { font-size: 0.75rem !important; }
}

@media (max-width: 360px) {
    .p-6 { padding: 0.75rem !important; }
    .gap-6 { gap: 0.5rem !important; }
    .px-6 { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
    .py-3 { padding-top: 0.375rem !important; padding-bottom: 0.375rem !important; }
}
</style>

<script>
let deleteAdminId = null;

function toggleFilters() {
    const panel = document.getElementById('filtersPanel');
    const filterIcon = document.getElementById('filterIcon');
    const filterText = document.getElementById('filterText');
    const isOpen = panel.style.maxHeight && panel.style.maxHeight !== '0px';
    
    if (isOpen) {
        panel.style.maxHeight = '0px';
        panel.style.opacity = '0';
        filterIcon.style.transform = 'rotate(0deg)';
        filterText.textContent = 'Filters';
    } else {
        panel.style.maxHeight = '300px';
        panel.style.opacity = '1';
        filterIcon.style.transform = 'rotate(180deg)';
        filterText.textContent = 'Hide';
    }
}

function deleteAdmin(id) {
    deleteAdminId = id;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    deleteAdminId = null;
}

document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (deleteAdminId) {
        window.location.href = `delete.php?id=${deleteAdminId}`;
    }
});

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});

function clearAllFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('sortFilter').value = 'date_desc';
    filterAdmins();
}

function filterAdmins() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const status = document.getElementById('statusFilter').value;
    const sort = document.getElementById('sortFilter').value;
    const cards = document.querySelectorAll('.admin-card');
    let visibleCount = 0;

    let filteredCards = Array.from(cards).filter(card => {
        const name = card.dataset.name;
        const cardStatus = card.dataset.status;
        
        const matchesSearch = !search || name.includes(search);
        const matchesStatus = !status || cardStatus === status;
        
        return matchesSearch && matchesStatus;
    });

    // Sort cards
    if (sort === 'date_asc') {
        filteredCards.sort((a, b) => parseInt(a.dataset.date) - parseInt(b.dataset.date));
    } else if (sort === 'date_desc') {
        filteredCards.sort((a, b) => parseInt(b.dataset.date) - parseInt(a.dataset.date));
    } else if (sort === 'name') {
        filteredCards.sort((a, b) => a.dataset.name.localeCompare(b.dataset.name));
    }

    // Hide all cards first
    cards.forEach(card => card.style.display = 'none');
    
    // Show filtered cards
    filteredCards.forEach(card => {
        card.style.display = 'block';
        visibleCount++;
    });

    document.getElementById('resultsCount').textContent = visibleCount;
}

// Add event listeners
document.getElementById('searchInput').addEventListener('input', filterAdmins);
document.getElementById('statusFilter').addEventListener('change', filterAdmins);
document.getElementById('sortFilter').addEventListener('change', filterAdmins);
</script>

<?php include '../includes/footer.php'; ?>