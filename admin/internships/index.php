<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Internship Management';
$db = new Database();

// Get statistics
$db->query('SELECT COUNT(*) as total FROM internship_applications');
$total_applications = $db->single()['total'] ?? 0;

$db->query('SELECT COUNT(*) as total FROM internship_applications WHERE payment_status = "Pending"');
$pending_payments = $db->single()['total'] ?? 0;

$db->query('SELECT COUNT(*) as total FROM internship_applications WHERE application_status = "Accepted"');
$accepted_applications = $db->single()['total'] ?? 0;

$db->query('SELECT COUNT(*) as total FROM internships WHERE status = "Active"');
$active_internships = $db->single()['total'] ?? 0;

// Get applications with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

$db->query('SELECT *, CASE WHEN entry_source IS NULL THEN "Online" ELSE entry_source END as source FROM internship_applications ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
$db->bind(':limit', $limit);
$db->bind(':offset', $offset);
$applications = $db->resultSet();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="main-content">
    <div class="max-w-7xl mx-auto p-4 sm:p-6">
        <!-- Header -->
        <div class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-2xl lg:rounded-3xl p-4 sm:p-6 lg:p-8 mb-6 lg:mb-8 border border-purple-200 shadow-sm">
            <div class="flex flex-col space-y-4 lg:space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                    <div class="flex items-center space-x-3 sm:space-x-4">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 lg:w-16 lg:h-16 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-xl lg:rounded-2xl flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 sm:w-7 sm:h-7 lg:w-8 lg:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-xl sm:text-2xl lg:text-4xl font-black text-slate-900 bg-gradient-to-r from-slate-900 to-purple-600 bg-clip-text text-transparent">Internship Hub</h1>
                            <p class="text-slate-600 mt-1 text-sm sm:text-base lg:text-lg font-medium">Manage student applications and internship programs</p>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                        <button onclick="toggleFilters()" id="filterToggle" class="inline-flex items-center justify-center px-4 py-2.5 sm:px-6 sm:py-3 bg-white text-slate-700 rounded-lg sm:rounded-xl hover:bg-slate-50 transition-all duration-200 font-semibold border border-slate-200 shadow-sm hover:shadow-md text-sm sm:text-base">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                            </svg>
                            Smart Filters
                        </button>
                        <a href="add.php" class="inline-flex items-center justify-center px-4 py-2.5 sm:px-6 sm:py-3 bg-gradient-to-r from-purple-500 to-indigo-600 text-white rounded-lg sm:rounded-xl hover:from-purple-600 hover:to-indigo-700 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl text-sm sm:text-base">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Add Intern
                        </a>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 sm:gap-3">
                    <span class="inline-flex items-center px-2.5 py-1 sm:px-3 sm:py-1 rounded-full text-xs sm:text-sm font-semibold bg-white text-slate-700 border border-slate-200 shadow-sm">
                        📊 <?php echo $total_applications; ?> Applications
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 sm:px-3 sm:py-1 rounded-full text-xs sm:text-sm font-semibold bg-green-100 text-green-800 border border-green-200">
                        ✅ <?php echo $accepted_applications; ?> Accepted
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 sm:px-3 sm:py-1 rounded-full text-xs sm:text-sm font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                        ⏳ <?php echo $pending_payments; ?> Pending
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 sm:px-3 sm:py-1 rounded-full text-xs sm:text-sm font-semibold bg-purple-100 text-purple-800 border border-purple-200">
                        🚀 <?php echo $active_internships; ?> Active
                    </span>
                </div>
            </div>
        </div>

        <!-- Applications Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-8" id="applicationsGrid">
            <?php foreach ($applications as $app): ?>
            <div class="group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-2xl hover:shadow-purple-500/10 transition-all duration-300 hover:-translate-y-2">
                <!-- Header -->
                <div class="bg-gradient-to-r from-purple-500 to-indigo-600 p-4 sm:p-5">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-white/90 text-sm font-medium"><?php echo htmlspecialchars($app['application_number']); ?></span>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-white/20 text-white border border-white/30">
                                <?php echo $app['school_level']; ?>
                            </span>
                            <?php if ($app['source'] == 'Admin'): ?>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-yellow-400/90 text-yellow-900 border border-yellow-300">
                                👤 Admin
                            </span>
                            <?php else: ?>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-green-400/90 text-green-900 border border-green-300">
                                🌐 Online
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <h3 class="text-white font-bold text-lg mb-2"><?php echo htmlspecialchars($app['full_name']); ?></h3>
                    <p class="text-white/80 text-sm"><?php echo htmlspecialchars($app['school_name']); ?></p>
                </div>
                
                <!-- Content -->
                <div class="p-4 sm:p-5">
                    <!-- Track Badge -->
                    <div class="mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-800 border border-purple-200">
                            💻 <?php echo htmlspecialchars($app['preferred_track']); ?>
                        </span>
                    </div>
                    
                    <!-- Details -->
                    <div class="space-y-3 mb-4">
                        <div class="flex items-center gap-2 text-sm text-slate-600">
                            <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <?php echo htmlspecialchars($app['email']); ?>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-slate-600">
                            <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <?php echo htmlspecialchars($app['phone']); ?>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-slate-600">
                            <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <?php echo date('M j, Y', strtotime($app['created_at'])); ?>
                        </div>
                    </div>
                    
                    <!-- Status Badges -->
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold
                            <?php echo $app['payment_status'] == 'Verified' ? 'bg-green-100 text-green-800 border border-green-200' : 
                                     ($app['payment_status'] == 'Pending' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-red-100 text-red-800 border border-red-200'); ?>">
                            <?php 
                            $paymentIcons = ['Verified' => '✅', 'Pending' => '⏳', 'Rejected' => '❌'];
                            echo $paymentIcons[$app['payment_status']] ?? '⏳';
                            ?>
                            <?php echo $app['payment_status']; ?>
                        </span>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold
                            <?php echo $app['application_status'] == 'Accepted' ? 'bg-green-100 text-green-800 border border-green-200' : 
                                     ($app['application_status'] == 'Under Review' ? 'bg-blue-100 text-blue-800 border border-blue-200' : 'bg-amber-100 text-amber-800 border border-amber-200'); ?>">
                            <?php 
                            $statusIcons = ['Accepted' => '✅', 'Under Review' => '👀', 'Payment Pending' => '💳', 'Rejected' => '❌'];
                            echo $statusIcons[$app['application_status']] ?? '📋';
                            ?>
                            <?php echo $app['application_status']; ?>
                        </span>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex gap-2">
                        <a href="view.php?id=<?php echo $app['id']; ?>" class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-purple-100 text-purple-700 rounded-lg hover:bg-purple-200 transition-colors text-sm font-medium">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            View
                        </a>
                        <?php if ($app['source'] == 'Admin'): ?>
                        <a href="edit.php?id=<?php echo $app['id']; ?>" class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-indigo-100 text-indigo-700 rounded-lg hover:bg-indigo-200 transition-colors text-sm font-medium">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit
                        </a>
                        <button onclick="confirmDelete(<?php echo $app['id']; ?>, '<?php echo htmlspecialchars($app['full_name'], ENT_QUOTES); ?>')" class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors text-sm font-medium">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Delete
                        </button>
                        <?php else: ?>
                        <span class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-gray-100 text-gray-500 rounded-lg cursor-not-allowed text-sm font-medium" title="Online applications cannot be edited">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                            Locked
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
function toggleFilters() {
    // Filter functionality to be implemented
    console.log('Filters toggled');
}

function confirmDelete(id, name) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    modal.innerHTML = `
        <div class="bg-white rounded-lg p-6 max-w-md mx-4">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Delete Application</h3>
                    <p class="text-sm text-gray-600">This action cannot be undone</p>
                </div>
            </div>
            <p class="text-gray-700 mb-6">Are you sure you want to delete the application for <strong>"${name}"</strong>?</p>
            <div class="flex gap-3 justify-end">
                <button onclick="this.closest('.fixed').remove()" class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Cancel</button>
                <button onclick="window.location.href='delete.php?id=${id}'" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">Delete</button>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
}
</script>

<?php include '../includes/footer.php'; ?>