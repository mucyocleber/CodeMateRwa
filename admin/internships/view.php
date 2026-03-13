<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'View Internship Application';
$db = new Database();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    header('Location: index.php');
    exit;
}

// Get application details
$db->query('SELECT *, CASE WHEN entry_source IS NULL THEN "Online" ELSE entry_source END as source FROM internship_applications WHERE id = :id');
$db->bind(':id', $id);
$application = $db->single();

if (!$application) {
    header('Location: index.php');
    exit;
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="main-content">
    <div class="max-w-4xl mx-auto p-4 sm:p-6">
        <!-- Header -->
        <div class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-2xl p-6 mb-6 border border-purple-200">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900">Application Details</h1>
                        <div class="flex items-center gap-2 mt-1">
                            <p class="text-slate-600"><?php echo htmlspecialchars($application['application_number']); ?></p>
                            <?php if ($application['source'] == 'Admin'): ?>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 border border-yellow-200">
                                👤 Admin Entry
                            </span>
                            <?php else: ?>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">
                                🌐 Online Application
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="flex gap-3">
                    <?php if ($application['source'] == 'Admin'): ?>
                    <a href="edit.php?id=<?php echo $application['id']; ?>" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit
                    </a>
                    <?php else: ?>
                    <span class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-500 rounded-lg cursor-not-allowed" title="Online applications cannot be edited">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        Read Only
                    </span>
                    <?php endif; ?>
                    <a href="index.php" class="inline-flex items-center px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back
                    </a>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Personal Information -->
                <div class="bg-white rounded-xl border border-slate-200 p-6">
                    <h2 class="text-lg font-bold text-slate-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Personal Information
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-slate-700">Full Name</label>
                            <p class="text-slate-900 font-medium"><?php echo htmlspecialchars($application['full_name']); ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Email</label>
                            <p class="text-slate-900"><?php echo htmlspecialchars($application['email']); ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Phone</label>
                            <p class="text-slate-900"><?php echo htmlspecialchars($application['phone']); ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Date of Birth</label>
                            <p class="text-slate-900"><?php echo date('M j, Y', strtotime($application['date_of_birth'])); ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Gender</label>
                            <p class="text-slate-900"><?php echo htmlspecialchars($application['gender']); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Academic Information -->
                <div class="bg-white rounded-xl border border-slate-200 p-6">
                    <h2 class="text-lg font-bold text-slate-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                        </svg>
                        Academic Information
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-slate-700">School</label>
                            <p class="text-slate-900 font-medium"><?php echo htmlspecialchars($application['school_name']); ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Level</label>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-purple-100 text-purple-800">
                                <?php echo $application['school_level']; ?>
                            </span>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Combination</label>
                            <p class="text-slate-900"><?php echo htmlspecialchars($application['school_combination']); ?></p>
                        </div>
                        <?php if ($application['current_gpa']): ?>
                        <div>
                            <label class="text-sm font-medium text-slate-700">GPA</label>
                            <p class="text-slate-900 font-medium"><?php echo $application['current_gpa']; ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Internship Preferences -->
                <div class="bg-white rounded-xl border border-slate-200 p-6">
                    <h2 class="text-lg font-bold text-slate-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                        </svg>
                        Internship Preferences
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-slate-700">Preferred Track</label>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-indigo-100 text-indigo-800">
                                💻 <?php echo htmlspecialchars($application['preferred_track']); ?>
                            </span>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Duration</label>
                            <p class="text-slate-900"><?php echo htmlspecialchars($application['preferred_duration']); ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Start Date</label>
                            <p class="text-slate-900"><?php echo date('M j, Y', strtotime($application['preferred_start_date'])); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Skills & Experience -->
                <?php if ($application['programming_languages'] || $application['frameworks_known'] || $application['computer_skills']): ?>
                <div class="bg-white rounded-xl border border-slate-200 p-6">
                    <h2 class="text-lg font-bold text-slate-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                        </svg>
                        Skills & Experience
                    </h2>
                    <div class="space-y-4">
                        <?php if ($application['programming_languages']): ?>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Programming Languages</label>
                            <div class="flex flex-wrap gap-2 mt-1">
                                <?php 
                                $languages = json_decode($application['programming_languages'], true);
                                if ($languages) {
                                    foreach ($languages as $lang) {
                                        echo '<span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-md text-sm">' . htmlspecialchars($lang) . '</span>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($application['frameworks_known']): ?>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Frameworks</label>
                            <div class="flex flex-wrap gap-2 mt-1">
                                <?php 
                                $frameworks = json_decode($application['frameworks_known'], true);
                                if ($frameworks) {
                                    foreach ($frameworks as $framework) {
                                        echo '<span class="px-2 py-1 bg-green-100 text-green-800 rounded-md text-sm">' . htmlspecialchars($framework) . '</span>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($application['computer_skills']): ?>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Computer Skills</label>
                            <p class="text-slate-900 mt-1"><?php echo htmlspecialchars($application['computer_skills']); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Motivation Letter -->
                <div class="bg-white rounded-xl border border-slate-200 p-6">
                    <h2 class="text-lg font-bold text-slate-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Motivation Letter
                    </h2>
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-slate-900 leading-relaxed"><?php echo nl2br(htmlspecialchars($application['motivation_letter'])); ?></p>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Status Card -->
                <div class="bg-white rounded-xl border border-slate-200 p-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Application Status</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-slate-700">Payment Status</label>
                            <div class="mt-1">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold
                                    <?php echo $application['payment_status'] == 'Verified' ? 'bg-green-100 text-green-800' : 
                                             ($application['payment_status'] == 'Pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800'); ?>">
                                    <?php 
                                    $icons = ['Verified' => '✅', 'Pending' => '⏳', 'Rejected' => '❌'];
                                    echo $icons[$application['payment_status']] ?? '⏳';
                                    ?>
                                    <?php echo $application['payment_status']; ?>
                                </span>
                            </div>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Application Status</label>
                            <div class="mt-1">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold
                                    <?php echo $application['application_status'] == 'Accepted' ? 'bg-green-100 text-green-800' : 
                                             ($application['application_status'] == 'Under Review' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800'); ?>">
                                    <?php echo $application['application_status']; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="mt-4 space-y-2">
                        <?php if ($application['payment_status'] == 'Pending'): ?>
                        <button onclick="updateStatus('payment', 'Verified', <?php echo $application['id']; ?>)" class="w-full px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm font-medium">
                            ✅ Verify Payment
                        </button>
                        <button onclick="updateStatus('payment', 'Rejected', <?php echo $application['id']; ?>)" class="w-full px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm font-medium">
                            ❌ Reject Payment
                        </button>
                        <?php endif; ?>
                        
                        <?php if ($application['payment_status'] == 'Verified' && $application['application_status'] == 'Under Review'): ?>
                        <button onclick="updateStatus('application', 'Accepted', <?php echo $application['id']; ?>)" class="w-full px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm font-medium">
                            ✅ Accept Application
                        </button>
                        <button onclick="updateStatus('application', 'Rejected', <?php echo $application['id']; ?>)" class="w-full px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm font-medium">
                            ❌ Reject Application
                        </button>
                        <?php endif; ?>
                        
                        <?php if ($application['application_status'] == 'Accepted'): ?>
                        <div class="text-center py-2">
                            <span class="text-green-600 font-medium">🎉 Application Complete!</span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Payment Information -->
                <div class="bg-white rounded-xl border border-slate-200 p-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Payment Information</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-slate-700">Amount</label>
                            <p class="text-lg font-bold text-green-600"><?php echo number_format($application['payment_amount']); ?> FRW</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Method</label>
                            <p class="text-slate-900"><?php echo htmlspecialchars($application['payment_method']); ?></p>
                        </div>
                        <?php if ($application['payment_reference']): ?>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Reference</label>
                            <p class="text-slate-900 font-mono text-sm"><?php echo htmlspecialchars($application['payment_reference']); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if ($application['payment_screenshot']): ?>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Payment Proof</label>
                            <div class="mt-2">
                                <?php 
                                $image_path = '../../' . $application['payment_screenshot'];
                                if (file_exists($image_path) && is_file($image_path)): 
                                ?>
                                    <img src="<?php echo htmlspecialchars($image_path); ?>" 
                                         alt="Payment Screenshot" 
                                         class="w-full rounded-lg border border-slate-200 cursor-pointer hover:opacity-90 transition-opacity"
                                         onclick="window.open(this.src, '_blank')">
                                <?php else: ?>
                                    <div class="w-full h-32 bg-slate-100 rounded-lg border border-slate-200 flex items-center justify-center">
                                        <div class="text-center text-slate-500">
                                            <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <p class="text-sm">Payment screenshot not found</p>
                                            <p class="text-xs text-slate-400"><?php echo htmlspecialchars($application['payment_screenshot']); ?></p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="bg-white rounded-xl border border-slate-200 p-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Emergency Contact</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-slate-700">Name</label>
                            <p class="text-slate-900"><?php echo htmlspecialchars($application['emergency_contact_name']); ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Phone</label>
                            <p class="text-slate-900"><?php echo htmlspecialchars($application['emergency_contact_phone']); ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Relationship</label>
                            <p class="text-slate-900"><?php echo htmlspecialchars($application['emergency_contact_relationship']); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Application Timeline -->
                <div class="bg-white rounded-xl border border-slate-200 p-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Timeline</h3>
                    <div class="space-y-3">
                        <div class="flex items-center text-sm">
                            <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                            <div>
                                <p class="font-medium">Application Submitted</p>
                                <p class="text-slate-500"><?php echo date('M j, Y g:i A', strtotime($application['created_at'])); ?></p>
                            </div>
                        </div>
                        <?php if ($application['payment_verified_at']): ?>
                        <div class="flex items-center text-sm">
                            <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                            <div>
                                <p class="font-medium">Payment Verified</p>
                                <p class="text-slate-500"><?php echo date('M j, Y g:i A', strtotime($application['payment_verified_at'])); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if ($application['reviewed_at']): ?>
                        <div class="flex items-center text-sm">
                            <div class="w-2 h-2 bg-purple-500 rounded-full mr-3"></div>
                            <div>
                                <p class="font-medium">Application Reviewed</p>
                                <p class="text-slate-500"><?php echo date('M j, Y g:i A', strtotime($application['reviewed_at'])); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateStatus(type, status, id) {
    const actionText = status === 'Verified' ? 'verify' : status === 'Rejected' ? 'reject' : status.toLowerCase();
    const typeText = type === 'payment' ? 'payment' : 'application';
    
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    modal.innerHTML = `
        <div class="bg-white rounded-lg p-6 max-w-md mx-4">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 ${status === 'Rejected' ? 'bg-red-100' : 'bg-green-100'} rounded-full flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 ${status === 'Rejected' ? 'text-red-600' : 'text-green-600'}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        ${status === 'Rejected' ? 
                            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>' :
                            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>'
                        }
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">${status} ${typeText.charAt(0).toUpperCase() + typeText.slice(1)}</h3>
                    <p class="text-sm text-gray-600">This action will update the status</p>
                </div>
            </div>
            <p class="text-gray-700 mb-6">Are you sure you want to <strong>${actionText}</strong> this ${typeText}?</p>
            <div class="flex gap-3 justify-end">
                <button onclick="this.closest('.fixed').remove()" class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Cancel</button>
                <button onclick="window.location.href='update_status.php?id=${id}&type=${type}&status=${status}'" class="px-4 py-2 ${status === 'Rejected' ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700'} text-white rounded-lg transition-colors">Confirm</button>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
}
</script>

<?php include '../includes/footer.php'; ?>