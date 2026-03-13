<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Services Management';
$db = new Database();

// Get services
$db->query('SELECT * FROM services ORDER BY sort_order ASC, created_at DESC');
$services = $db->resultSet();

// Get stats
$db->query('SELECT COUNT(*) as total FROM services');
$total_services = $db->single()['total'];

$db->query('SELECT COUNT(*) as active FROM services WHERE status = "active"');
$active_services = $db->single()['active'];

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
                    <h1 class="text-2xl font-bold text-slate-900 mb-1">Services Management</h1>
                    <p class="text-slate-600">Manage your company services and offerings</p>
                </div>
                <div class="flex gap-3">
                    <a href="add.php" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add Service
                    </a>
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-slate-100 text-slate-700">
                    <?php echo $total_services; ?> Total Services
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                    <?php echo $active_services; ?> Active
                </span>
            </div>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($services)): ?>
            <div class="col-span-full text-center py-16">
                <div class="text-slate-400">
                    <div class="w-24 h-24 bg-slate-100 rounded-3xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">No Services</h3>
                    <p class="text-slate-500 mb-6">Add your first service to get started.</p>
                    <a href="add.php" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add First Service
                    </a>
                </div>
            </div>
            <?php else: ?>
            <?php foreach ($services as $service): ?>
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-lg transition-all duration-200">
                <!-- Service Image -->
                <div class="h-48 bg-gradient-to-br from-blue-500 to-purple-600 relative overflow-hidden">
                    <?php if ($service['image']): ?>
                    <img src="../../uploads/services/<?php echo $service['image']; ?>" alt="<?php echo htmlspecialchars($service['name']); ?>" 
                         class="w-full h-full object-cover">
                    <?php endif; ?>
                    <div class="absolute top-4 right-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold <?php echo $service['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                            <?php echo ucfirst($service['status']); ?>
                        </span>
                    </div>
                    <?php if ($service['icon']): ?>
                    <div class="absolute bottom-4 left-4 w-12 h-12 bg-white rounded-lg flex items-center justify-center text-2xl">
                        <?php echo $service['icon']; ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Service Details -->
                <div class="p-6">
                    <h3 class="font-semibold text-slate-900 text-lg mb-2">
                        <?php echo htmlspecialchars($service['name']); ?>
                    </h3>
                    
                    <?php if ($service['short_description']): ?>
                    <p class="text-slate-600 text-sm mb-4 line-clamp-2">
                        <?php echo htmlspecialchars($service['short_description']); ?>
                    </p>
                    <?php endif; ?>
                    
                    <?php if ($service['technologies']): ?>
                    <div class="mb-4">
                        <div class="flex flex-wrap gap-1">
                            <?php 
                            $technologies = explode(',', $service['technologies']);
                            $displayTech = array_slice($technologies, 0, 3);
                            foreach ($displayTech as $tech): 
                            ?>
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                <?php echo htmlspecialchars(trim($tech)); ?>
                            </span>
                            <?php endforeach; ?>
                            <?php if (count($technologies) > 3): ?>
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-slate-100 text-slate-600">
                                +<?php echo count($technologies) - 3; ?> more
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="flex items-center text-sm text-slate-500 mb-4">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Created <?php echo date('M j, Y', strtotime($service['created_at'])); ?>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex gap-2">
                        <a href="edit.php?id=<?php echo $service['id']; ?>" 
                           class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit
                        </a>
                        <button onclick="deleteService(<?php echo $service['id']; ?>)" 
                                class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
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
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Delete Service</h3>
                    <p class="text-gray-600 mb-6">Are you sure you want to delete this service? This action cannot be undone.</p>
                    <div class="flex gap-3 justify-center">
                        <button onclick="closeDeleteModal()" class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                            Cancel
                        </button>
                        <button id="confirmDeleteBtn" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium">
                            Delete Service
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.main-content { background-color: #f8fafc; min-height: 100vh; padding: 0.75rem; }
.content-area { max-width: 1200px; margin: 0 auto; }
.line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

@media (max-width: 768px) {
    .main-content { padding: 0.5rem; }
    .content-area { padding: 0 0.5rem; }
    .p-6 { padding: 1.25rem !important; }
    .text-2xl { font-size: 1.25rem !important; }
    .grid { gap: 0.75rem !important; }
}
</style>

<script>
let deleteServiceId = null;

function deleteService(id) {
    deleteServiceId = id;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    deleteServiceId = null;
}

document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (deleteServiceId) {
        window.location.href = `delete.php?id=${deleteServiceId}`;
    }
});

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});
</script>

<?php include '../includes/footer.php'; ?>