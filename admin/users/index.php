<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Users Management';
$db = new Database();

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Simple error handling
$users = [];
$total_users = 0;
$total_pages = 0;

try {
    $db->query('SELECT COUNT(*) as total FROM users');
    $result = $db->single();
    $total_users = $result ? $result['total'] : 0;
    $total_pages = ceil($total_users / $limit);
    
    $db->query('SELECT id, username, full_name, email, role, status, created_at FROM users ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
    $db->bind(':limit', $limit);
    $db->bind(':offset', $offset);
    $users = $db->resultSet();
} catch (Exception $e) {
    $users = [];
    $total_users = 0;
    $total_pages = 0;
}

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
                    <h1 class="text-2xl font-bold text-slate-900 mb-1">Users Management</h1>
                    <p class="text-slate-600">Manage website users and their accounts</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <button onclick="toggleFilters()" id="filterToggle" class="inline-flex items-center justify-center px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors font-medium text-sm">
                        <svg class="w-4 h-4 mr-2 transition-transform duration-200" id="filterIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        <span id="filterText">Filters</span>
                    </button>

                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-slate-100 text-slate-700">
                    <?php echo $total_users; ?> Total Users
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                    <?php 
                        try {
                            $db->query('SELECT COUNT(*) as total FROM users WHERE status = "verified"');
                            echo $db->single()['total'];
                        } catch (Exception $e) {
                            echo '0';
                        }
                    ?> Verified
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                    <?php 
                        try {
                            $db->query('SELECT COUNT(*) as total FROM users WHERE role = "member"');
                            echo $db->single()['total'];
                        } catch (Exception $e) {
                            echo '0';
                        }
                    ?> Members
                </span>
            </div>
        </div>

        <!-- Filters Panel -->
        <div id="filtersPanel" class="bg-white rounded-xl border border-slate-200 shadow-sm mb-6 overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0; opacity: 0;">
            <div class="p-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Search</label>
                        <input type="text" id="searchInput" placeholder="Search users..." 
                               class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Role</label>
                        <select id="roleFilter" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="">All Roles</option>
                            <option value="member">Member</option>
                            <option value="partner">Partner</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                        <select id="statusFilter" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="">All Status</option>
                            <option value="verified">Verified</option>
                            <option value="not_verified">Not Verified</option>
                            <option value="suspended">Suspended</option>
                            <option value="spam">Spam</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-between items-center mt-4 pt-4 border-t border-slate-200">
                    <button onclick="clearAllFilters()" class="text-slate-600 hover:text-slate-800 font-medium text-sm">
                        Clear Filters
                    </button>
                    <div class="text-sm text-slate-500">
                        <span id="resultsCount"><?php echo $total_users; ?></span> users
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6" id="usersGrid">
            <?php if (empty($users)): ?>
            <div class="col-span-full text-center py-16">
                <div class="text-slate-400">
                    <div class="w-24 h-24 bg-slate-100 rounded-3xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">No Users Found</h3>
                    <p class="text-slate-500 mb-6">No users have been registered yet.</p>
                </div>
            </div>
            <?php else: ?>
            <?php foreach ($users as $user): ?>
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-lg transition-all duration-200 user-card" 
                 data-role="<?php echo $user['role']; ?>" 
                 data-status="<?php echo $user['status']; ?>"
                 data-name="<?php echo strtolower($user['full_name'] ?? $user['username']); ?>"
                 data-email="<?php echo strtolower($user['email'] ?? ''); ?>">
                
                <!-- User Avatar -->
                <div class="p-6 text-center border-b border-slate-100">
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-2xl font-bold">
                        <?php echo strtoupper(substr($user['full_name'] ?? $user['username'] ?? 'U', 0, 2)); ?>
                    </div>
                    
                    <!-- Status Badge -->
                    <div class="mb-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                            <?php 
                            $statusColors = [
                                'verified' => 'bg-green-100 text-green-800',
                                'not_verified' => 'bg-yellow-100 text-yellow-800',
                                'suspended' => 'bg-red-100 text-red-800',
                                'spam' => 'bg-purple-100 text-purple-800'
                            ];
                            echo $statusColors[$user['status']] ?? 'bg-gray-100 text-gray-800';
                            ?>">
                            <?php echo ucfirst($user['status']); ?>
                        </span>
                    </div>
                    
                    <h3 class="font-semibold text-slate-900 text-lg mb-1">
                        <?php echo htmlspecialchars($user['full_name'] ?? $user['username'] ?? 'Unknown'); ?>
                    </h3>
                    <p class="text-slate-600 text-sm">
                        <?php echo htmlspecialchars($user['email'] ?? 'No email'); ?>
                    </p>
                </div>
                
                <!-- User Details -->
                <div class="p-6">
                    <div class="space-y-3 mb-4">
                        <div class="flex items-center text-sm text-slate-600">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            @<?php echo htmlspecialchars($user['username'] ?? 'unknown'); ?>
                        </div>
                        <div class="flex items-center text-sm text-slate-600">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            <?php echo ucfirst($user['role']); ?>
                        </div>
                        <div class="flex items-center text-sm text-slate-600">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Joined <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="space-y-2">
                        <div class="flex gap-2">
                            <button onclick="viewUser(<?php echo $user['id']; ?>)" 
                                    class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                View
                            </button>
                            <button onclick="deleteUser(<?php echo $user['id']; ?>)" 
                                    class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm font-medium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Quick Status Actions -->
                        <div class="flex gap-1">
                            <?php if ($user['status'] !== 'verified'): ?>
                            <button onclick="changeStatus(<?php echo $user['id']; ?>, 'verified')" 
                                    class="flex-1 px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-medium hover:bg-green-200 transition-colors">
                                ✓ Verify
                            </button>
                            <?php endif; ?>
                            
                            <?php if ($user['status'] !== 'suspended'): ?>
                            <button onclick="changeStatus(<?php echo $user['id']; ?>, 'suspended')" 
                                    class="flex-1 px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-medium hover:bg-red-200 transition-colors">
                                ⚠ Suspend
                            </button>
                            <?php endif; ?>
                            
                            <?php if ($user['status'] !== 'spam'): ?>
                            <button onclick="changeStatus(<?php echo $user['id']; ?>, 'spam')" 
                                    class="flex-1 px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs font-medium hover:bg-purple-200 transition-colors">
                                🚫 Spam
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Status Change Confirmation Modal -->
        <div id="statusModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
            <div class="bg-white rounded-xl p-6 max-w-md mx-4 w-full transform transition-all duration-300 scale-95 opacity-0" id="statusModalContent">
                <div class="text-center">
                    <div id="statusIcon" class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <!-- Icon will be set by JavaScript -->
                    </div>
                    <h3 id="statusTitle" class="text-lg font-semibold text-gray-900 mb-2"></h3>
                    <p id="statusMessage" class="text-gray-600 mb-6"></p>
                    <div class="flex gap-3 justify-center">
                        <button onclick="closeStatusModal()" class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                            Cancel
                        </button>
                        <button id="confirmStatusBtn" class="px-4 py-2 rounded-lg transition-colors font-medium">
                            <!-- Text will be set by JavaScript -->
                        </button>
                    </div>
                </div>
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
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Delete User</h3>
                    <p class="text-gray-600 mb-6">Are you sure you want to delete this user? This action cannot be undone.</p>
                    <div class="flex gap-3 justify-center">
                        <button onclick="closeDeleteModal()" class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                            Cancel
                        </button>
                        <button id="confirmDeleteBtn" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium">
                            Delete User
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
.user-card { transition: all 0.2s ease; }
.user-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }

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
let deleteUserId = null;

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

function viewUser(id) {
    window.location.href = `view.php?id=${id}`;
}

let statusChangeData = null;

function changeStatus(id, status) {
    statusChangeData = { id, status };
    
    const modal = document.getElementById('statusModal');
    const content = document.getElementById('statusModalContent');
    const icon = document.getElementById('statusIcon');
    const title = document.getElementById('statusTitle');
    const message = document.getElementById('statusMessage');
    const confirmBtn = document.getElementById('confirmStatusBtn');
    
    switch(status) {
        case 'verified':
            icon.className = 'w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4';
            icon.innerHTML = '<svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
            title.textContent = 'Verify User';
            message.textContent = 'This will mark the user as verified and grant them full access to the platform.';
            confirmBtn.className = 'px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium';
            confirmBtn.textContent = 'Yes, Verify User';
            break;
        case 'suspended':
            icon.className = 'w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4';
            icon.innerHTML = '<svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>';
            title.textContent = 'Suspend User';
            message.textContent = 'This will temporarily restrict their access to the platform. They can be reactivated later.';
            confirmBtn.className = 'px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors font-medium';
            confirmBtn.textContent = 'Yes, Suspend User';
            break;
        case 'spam':
            icon.className = 'w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4';
            icon.innerHTML = '<svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"></path></svg>';
            title.textContent = 'Mark as Spam';
            message.textContent = 'This will permanently flag them as spam and block all access. This action should only be used for confirmed spam accounts.';
            confirmBtn.className = 'px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium';
            confirmBtn.textContent = 'Yes, Mark as Spam';
            break;
    }
    
    modal.classList.remove('hidden');
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeStatusModal() {
    const modal = document.getElementById('statusModal');
    const content = document.getElementById('statusModalContent');
    
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.classList.add('hidden');
        statusChangeData = null;
    }, 300);
}

document.getElementById('confirmStatusBtn').addEventListener('click', function() {
    if (statusChangeData) {
        fetch('change_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${statusChangeData.id}&status=${statusChangeData.status}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to change status');
            }
        })
        .catch(error => {
            alert('Error occurred');
        });
        closeStatusModal();
    }
});

function deleteUser(id) {
    deleteUserId = id;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    deleteUserId = null;
}

document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (deleteUserId) {
        window.location.href = `delete.php?id=${deleteUserId}`;
    }
});

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});

document.getElementById('statusModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeStatusModal();
    }
});

function clearAllFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('roleFilter').value = '';
    document.getElementById('statusFilter').value = '';
    filterUsers();
}

function filterUsers() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const role = document.getElementById('roleFilter').value;
    const status = document.getElementById('statusFilter').value;
    const cards = document.querySelectorAll('.user-card');
    let visibleCount = 0;

    cards.forEach(card => {
        const name = card.dataset.name || '';
        const email = card.dataset.email || '';
        const cardRole = card.dataset.role || '';
        const cardStatus = card.dataset.status || '';
        
        const matchesSearch = !search || name.includes(search) || email.includes(search);
        const matchesRole = !role || cardRole === role;
        const matchesStatus = !status || cardStatus === status;
        
        if (matchesSearch && matchesRole && matchesStatus) {
            card.style.display = 'block';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    document.getElementById('resultsCount').textContent = visibleCount;
}

// Add event listeners
document.getElementById('searchInput').addEventListener('input', filterUsers);
document.getElementById('roleFilter').addEventListener('change', filterUsers);
document.getElementById('statusFilter').addEventListener('change', filterUsers);
</script>

<?php include '../includes/footer.php'; ?>