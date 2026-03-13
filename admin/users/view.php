<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'View User';
$db = new Database();

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$user_id) {
    header('Location: index.php?error=invalid_id');
    exit;
}

// Get user data
try {
    $db->query('SELECT * FROM users WHERE id = :id');
    $db->bind(':id', $user_id);
    $user = $db->single();
    
    if (!$user) {
        header('Location: index.php?error=user_not_found');
        exit;
    }
} catch (Exception $e) {
    header('Location: index.php?error=database_error');
    exit;
}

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
                    <h1 class="text-2xl font-bold text-slate-900 mb-1">User Profile</h1>
                    <p class="text-slate-600">View user information and account details</p>
                </div>
                <a href="index.php" class="inline-flex items-center px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors font-medium text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Users
                </a>
            </div>
        </div>

        <!-- User Profile Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            <!-- Profile Header -->
            <div class="p-6 border-b border-slate-200">
                <div class="flex items-center space-x-4">
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                        <?php echo strtoupper(substr($user['full_name'], 0, 2)); ?>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900"><?php echo htmlspecialchars($user['full_name']); ?></h2>
                        <p class="text-slate-600">@<?php echo htmlspecialchars($user['username']); ?></p>
                        <div class="flex items-center space-x-2 mt-2">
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
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Details -->
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Contact Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">Contact Information</h3>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                            <p class="text-slate-900"><?php echo htmlspecialchars($user['email']); ?></p>
                        </div>
                        
                        <?php if ($user['phone']): ?>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
                            <p class="text-slate-900"><?php echo htmlspecialchars($user['phone']); ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($user['location']): ?>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Location</label>
                            <p class="text-slate-900"><?php echo htmlspecialchars($user['location']); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Account Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">Account Information</h3>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Experience Level</label>
                            <p class="text-slate-900"><?php echo ucfirst($user['experience_level']); ?></p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Member Since</label>
                            <p class="text-slate-900"><?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Last Updated</label>
                            <p class="text-slate-900"><?php echo date('F j, Y g:i A', strtotime($user['updated_at'])); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Skills -->
                <?php if ($user['skills']): ?>
                <div class="mt-6 pt-6 border-t border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-900 mb-3">Skills</h3>
                    <div class="flex flex-wrap gap-2">
                        <?php 
                        $skills = explode(',', $user['skills']);
                        foreach ($skills as $skill): 
                            $skill = trim($skill);
                            if ($skill):
                        ?>
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                            <?php echo htmlspecialchars($skill); ?>
                        </span>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Bio -->
                <?php if ($user['bio']): ?>
                <div class="mt-6 pt-6 border-t border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-900 mb-3">Bio</h3>
                    <p class="text-slate-700 leading-relaxed"><?php echo nl2br(htmlspecialchars($user['bio'])); ?></p>
                </div>
                <?php endif; ?>

                <!-- Social Links -->
                <?php if ($user['github_url'] || $user['linkedin_url'] || $user['website_url']): ?>
                <div class="mt-6 pt-6 border-t border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-900 mb-3">Social Links</h3>
                    <div class="flex flex-wrap gap-3">
                        <?php if ($user['github_url']): ?>
                        <a href="<?php echo htmlspecialchars($user['github_url']); ?>" target="_blank" 
                           class="inline-flex items-center px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-800 transition-colors text-sm">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                            GitHub
                        </a>
                        <?php endif; ?>
                        
                        <?php if ($user['linkedin_url']): ?>
                        <a href="<?php echo htmlspecialchars($user['linkedin_url']); ?>" target="_blank" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                            LinkedIn
                        </a>
                        <?php endif; ?>
                        
                        <?php if ($user['website_url']): ?>
                        <a href="<?php echo htmlspecialchars($user['website_url']); ?>" target="_blank" 
                           class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                            </svg>
                            Website
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.main-content { background-color: #f8fafc; min-height: 100vh; padding: 0.75rem; }
.content-area { max-width: 1000px; margin: 0 auto; }

@media (max-width: 768px) {
    .main-content { padding: 0.5rem; }
    .content-area { padding: 0 0.5rem; }
    .p-6 { padding: 1.25rem !important; }
    .text-2xl { font-size: 1.25rem !important; }
}
</style>

<?php include '../includes/footer.php'; ?>