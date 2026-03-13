<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Articles Management';
$db = new Database();

// Get articles with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

$db->query('SELECT COUNT(*) as total FROM articles');
$total_articles = $db->single()['total'];
$total_pages = ceil($total_articles / $limit);

$db->query('SELECT a.*, 
           COALESCE(u.full_name, "Unknown Author") as author_name, 
           COALESCE(u.username, "system") as author_username
           FROM articles a 
           LEFT JOIN users u ON a.user_id = u.id 
           ORDER BY a.created_at DESC LIMIT :limit OFFSET :offset');
$db->bind(':limit', $limit);
$db->bind(':offset', $offset);
$articles = $db->resultSet();

// Get unread notifications count
$db->query('SELECT COUNT(*) as total FROM admin_notifications WHERE (admin_id = :admin_id OR admin_id IS NULL) AND is_read = 0');
$db->bind(':admin_id', $_SESSION['admin_id']);
$unread_notifications = $db->single()['total'] ?? 0;

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<script src="https://cdn.tailwindcss.com"></script>

<!-- Toast Container -->
<div id="toastContainer" class="fixed top-4 right-4 z-50 space-y-2"></div>

<!-- Confirmation Modal -->
<div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 max-w-sm mx-4">
        <div class="flex items-center mb-4">
            <svg class="w-6 h-6 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900">Confirm Delete</h3>
        </div>
        <p id="confirmMessage" class="text-gray-600 mb-6">Are you sure you want to delete this article? This action cannot be undone.</p>
        <div class="flex gap-3 justify-end">
            <button onclick="hideConfirm()" class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</button>
            <button id="confirmBtn" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Delete</button>
        </div>
    </div>
</div>

<style>
@keyframes slideIn {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
@keyframes slideOut {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(100%); opacity: 0; }
}
@keyframes slideDown {
    from { transform: translateY(-10px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.toast-enter { animation: slideIn 0.3s ease-out; }
.toast-exit { animation: slideOut 0.3s ease-in; }
.article-card {
    animation: fadeIn 0.5s ease-out;
}
.article-card:hover {
    animation: none;
}
</style>

<div class="main-content">
    <div class="max-w-7xl mx-auto p-4 sm:p-6">
        <!-- Header -->
        <div class="bg-gradient-to-br from-slate-50 to-blue-50 rounded-2xl lg:rounded-3xl p-4 sm:p-6 lg:p-8 mb-6 lg:mb-8 border border-slate-200 shadow-sm">
            <div class="flex flex-col space-y-4 lg:space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                    <div class="flex items-center space-x-3 sm:space-x-4">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 lg:w-16 lg:h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl lg:rounded-2xl flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 sm:w-7 sm:h-7 lg:w-8 lg:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-xl sm:text-2xl lg:text-4xl font-black text-slate-900 bg-gradient-to-r from-slate-900 to-blue-600 bg-clip-text text-transparent">Content Hub</h1>
                            <p class="text-slate-600 mt-1 text-sm sm:text-base lg:text-lg font-medium">Create, manage and publish engaging articles</p>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                        <button onclick="toggleFilters()" id="filterToggle" class="inline-flex items-center justify-center px-4 py-2.5 sm:px-6 sm:py-3 bg-white text-slate-700 rounded-lg sm:rounded-xl hover:bg-slate-50 transition-all duration-200 font-semibold border border-slate-200 shadow-sm hover:shadow-md text-sm sm:text-base">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2 transition-transform duration-200" id="filterIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                            </svg>
                            <span id="filterText">Smart Filters</span>
                        </button>
                        <a href="add.php" class="inline-flex items-center justify-center px-4 py-2.5 sm:px-6 sm:py-3 bg-gradient-to-r from-emerald-500 to-teal-600 text-white rounded-lg sm:rounded-xl hover:from-emerald-600 hover:to-teal-700 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl text-sm sm:text-base">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Create Article
                        </a>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 sm:gap-3">
                    <span class="inline-flex items-center px-2.5 py-1 sm:px-3 sm:py-1 rounded-full text-xs sm:text-sm font-semibold bg-white text-slate-700 border border-slate-200 shadow-sm">
                        📊 <?php echo $total_articles; ?> Articles
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 sm:px-3 sm:py-1 rounded-full text-xs sm:text-sm font-semibold bg-green-100 text-green-800 border border-green-200">
                        ✅ <?php 
                            $db->query('SELECT COUNT(*) as total FROM articles WHERE status = "published"');
                            echo $db->single()['total'];
                        ?> Published
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 sm:px-3 sm:py-1 rounded-full text-xs sm:text-sm font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                        ⚡ <?php 
                            $db->query('SELECT COUNT(*) as total FROM articles WHERE status = "draft"');
                            echo $db->single()['total'];
                        ?> Drafts
                    </span>
                </div>
            </div>
        </div>



        <!-- Advanced Filters -->
        <div id="filtersPanel" class="bg-white rounded-xl lg:rounded-2xl border border-slate-200 shadow-sm mb-6 lg:mb-8 overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0; opacity: 0;">
            <div class="bg-gradient-to-r from-slate-50 to-blue-50 px-4 sm:px-6 py-3 sm:py-4 border-b border-slate-200">
                <h3 class="text-base sm:text-lg font-bold text-slate-900 flex items-center">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"></path>
                    </svg>
                    Advanced Filters
                </h3>
            </div>
            <div class="p-4 sm:p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    <div class="space-y-2">
                        <label class="text-xs sm:text-sm font-semibold text-slate-700 flex items-center">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1 sm:mr-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Search Content
                        </label>
                        <input type="text" id="searchInput" placeholder="Search articles..." 
                               class="w-full px-3 py-2 sm:px-4 sm:py-3 border border-slate-300 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50 focus:bg-white text-sm sm:text-base">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs sm:text-sm font-semibold text-slate-700 flex items-center">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1 sm:mr-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            Category
                        </label>
                        <select id="categoryFilter" class="w-full px-3 py-2 sm:px-4 sm:py-3 border border-slate-300 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50 focus:bg-white text-sm sm:text-base">
                            <option value="">All Categories</option>
                            <option value="technology">💻 Technology</option>
                            <option value="tutorial">📚 Tutorial</option>
                            <option value="guide">🗺️ Guide</option>
                            <option value="review">⭐ Review</option>
                            <option value="business">💼 Business</option>
                            <option value="case_study">📈 Case Study</option>
                            <option value="startup">🚀 Startup</option>
                            <option value="entrepreneurship">💡 Entrepreneurship</option>
                            <option value="news">📰 News</option>
                            <option value="opinion">💬 Opinion</option>
                            <option value="announcement">📢 Announcement</option>
                            <option value="interview">🎤 Interview</option>
                            <option value="course">🎓 Course</option>
                            <option value="workshop">🔧 Workshop</option>
                            <option value="webinar">📹 Webinar</option>
                            <option value="certification">🏆 Certification</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs sm:text-sm font-semibold text-slate-700 flex items-center">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1 sm:mr-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Status
                        </label>
                        <select id="statusFilter" class="w-full px-3 py-2 sm:px-4 sm:py-3 border border-slate-300 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50 focus:bg-white text-sm sm:text-base">
                            <option value="">All Status</option>
                            <option value="published">✅ Published</option>
                            <option value="draft">📋 Draft</option>
                            <option value="scheduled">🕰️ Scheduled</option>
                            <option value="archived">📁 Archived</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs sm:text-sm font-semibold text-slate-700 flex items-center">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1 sm:mr-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path>
                            </svg>
                            Sort By
                        </label>
                        <select id="sortFilter" class="w-full px-3 py-2 sm:px-4 sm:py-3 border border-slate-300 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50 focus:bg-white text-sm sm:text-base">
                            <option value="newest">Newest First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="popular">Most Popular</option>
                            <option value="featured">Featured First</option>
                        </select>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mt-4 sm:mt-6 pt-4 sm:pt-6 border-t border-slate-200 space-y-3 sm:space-y-0">
                    <button onclick="clearAllFilters()" class="inline-flex items-center justify-center sm:justify-start px-4 py-2 text-slate-600 hover:text-slate-800 font-medium transition-colors text-sm sm:text-base">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Clear All Filters
                    </button>
                    <div class="text-xs sm:text-sm text-slate-500 text-center sm:text-right">
                        <span id="resultsCount"><?php echo $total_articles; ?></span> articles found
                    </div>
                </div>
            </div>
        </div>

        <!-- Articles Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-8" id="articlesGrid">
            <?php foreach ($articles as $article): ?>
            <div class="group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-300 hover:-translate-y-2 article-card" 
                 data-status="<?php echo $article['status']; ?>" 
                 data-category="<?php echo $article['category']; ?>"
                 data-views="<?php echo $article['views']; ?>"
                 data-likes="<?php echo $article['likes']; ?>"
                 data-featured="<?php echo $article['is_featured'] ? '1' : '0'; ?>">
                
                <!-- Image -->
                <div class="aspect-video bg-gradient-to-br from-slate-100 to-slate-200 relative overflow-hidden">
                    <?php 
                    $image_exists = false;
                    $image_src = '';
                    
                    if (!empty($article['featured_image'])) {
                        $paths = [
                            '../../' . $article['featured_image'],
                            '../../uploads/' . $article['featured_image'],
                            '../../uploads/articles/' . $article['featured_image']
                        ];
                        
                        foreach ($paths as $path) {
                            if (file_exists($path)) {
                                $image_exists = true;
                                $image_src = $path;
                                break;
                            }
                        }
                    }
                    ?>
                    
                    <?php if ($image_exists): ?>
                        <img src="<?php echo htmlspecialchars($image_src); ?>" 
                             alt="<?php echo htmlspecialchars($article['title']); ?>"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <?php else: ?>
                        <div class="w-full h-full flex flex-col items-center justify-center text-slate-400">
                            <div class="w-16 h-16 bg-slate-200 rounded-2xl flex items-center justify-center mb-3">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-medium">Add Featured Image</span>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Status Badge -->
                    <div class="absolute top-4 left-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold backdrop-blur-sm border
                            <?php echo $article['status'] == 'published' ? 'bg-emerald-100/90 text-emerald-800 border-emerald-200' : 
                                     ($article['status'] == 'draft' ? 'bg-amber-100/90 text-amber-800 border-amber-200' : 
                                     ($article['status'] == 'scheduled' ? 'bg-blue-100/90 text-blue-800 border-blue-200' : 'bg-slate-100/90 text-slate-800 border-slate-200')); ?>">
                            <?php 
                            $statusIcons = [
                                'published' => '✅',
                                'draft' => '📋',
                                'scheduled' => '🕰️',
                                'archived' => '📁'
                            ];
                            echo $statusIcons[$article['status']] ?? '📋';
                            ?>
                            <?php echo ucfirst($article['status']); ?>
                        </span>
                    </div>
                    
                    <!-- Special Badges -->
                    <div class="absolute top-4 right-4 flex flex-col gap-2">
                        <?php if ($article['is_featured']): ?>
                        <span class="inline-flex items-center px-3 py-1 bg-gradient-to-r from-yellow-400 to-orange-500 text-white text-xs font-bold rounded-full backdrop-blur-sm border border-yellow-300 shadow-lg">
                            ⭐ Featured
                        </span>
                        <?php endif; ?>
                        <?php if ($article['is_trending']): ?>
                        <span class="inline-flex items-center px-3 py-1 bg-gradient-to-r from-red-500 to-pink-600 text-white text-xs font-bold rounded-full backdrop-blur-sm border border-red-400 shadow-lg animate-pulse">
                            🔥 Trending
                        </span>
                        <?php endif; ?>
                        <?php if ($article['is_premium']): ?>
                        <span class="inline-flex items-center px-3 py-1 bg-gradient-to-r from-purple-500 to-indigo-600 text-white text-xs font-bold rounded-full backdrop-blur-sm border border-purple-400 shadow-lg">
                            💎 Premium
                        </span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Actions -->
                    <div class="absolute bottom-4 right-4 flex gap-2 opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-y-2 group-hover:translate-y-0">
                        <button onclick="window.location.href='edit.php?id=<?php echo $article['id']; ?>'" 
                                class="p-3 bg-white/90 backdrop-blur-sm rounded-xl shadow-lg hover:bg-white hover:shadow-xl transition-all duration-200 hover:scale-110">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button onclick="viewArticle(<?php echo $article['id']; ?>)" 
                                class="p-3 bg-white/90 backdrop-blur-sm rounded-xl shadow-lg hover:bg-white hover:shadow-xl transition-all duration-200 hover:scale-110">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                        <button onclick="deleteArticle(<?php echo $article['id']; ?>)" 
                                class="p-3 bg-white/90 backdrop-blur-sm rounded-xl shadow-lg hover:bg-white hover:shadow-xl transition-all duration-200 hover:scale-110">
                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Content -->
                <div class="p-4 sm:p-5 lg:p-6">
                    <!-- Category Badge -->
                    <div class="mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-blue-100 to-indigo-100 text-blue-800 border border-blue-200">
                            <?php 
                            $categoryIcons = [
                                'technology' => '💻',
                                'tutorial' => '📚',
                                'guide' => '🗺️',
                                'review' => '⭐',
                                'business' => '💼',
                                'case_study' => '📈',
                                'startup' => '🚀',
                                'entrepreneurship' => '💡',
                                'news' => '📰',
                                'opinion' => '💬',
                                'announcement' => '📢',
                                'interview' => '🎤',
                                'course' => '🎓',
                                'workshop' => '🔧',
                                'webinar' => '📹',
                                'certification' => '🏆'
                            ];
                            echo $categoryIcons[$article['category']] ?? '💻';
                            ?>
                            <?php echo ucfirst(str_replace('_', ' ', $article['category'])); ?>
                        </span>
                    </div>
                    
                    <!-- Title -->
                    <h3 class="font-bold text-slate-900 mb-3 text-base sm:text-lg leading-tight line-clamp-2 group-hover:text-blue-600 transition-colors duration-200">
                        <?php echo htmlspecialchars($article['title']); ?>
                    </h3>
                    
                    <!-- Excerpt -->
                    <p class="text-slate-600 text-sm mb-4 line-clamp-3 leading-relaxed">
                        <?php echo htmlspecialchars(substr($article['excerpt'] ?? strip_tags($article['content']), 0, 140)); ?><?php echo strlen($article['excerpt'] ?? strip_tags($article['content'])) > 140 ? '...' : ''; ?>
                    </p>
                    
                    <!-- Reading Time & Date -->
                    <div class="flex flex-wrap items-center gap-2 sm:gap-4 mb-4 text-xs text-slate-500">
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <?php echo $article['reading_time'] ?? 5; ?> min
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <?php echo date('M j', strtotime($article['created_at'])); ?>
                        </span>
                    </div>
                    
                    <!-- Stats -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 space-y-3 sm:space-y-0">
                        <div class="flex items-center gap-2 sm:gap-4">
                            <span class="flex items-center gap-1 text-xs sm:text-sm text-slate-600 bg-slate-100 px-2 sm:px-3 py-1 rounded-full">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <?php echo number_format($article['views']); ?>
                            </span>
                            <span class="flex items-center gap-1 text-xs sm:text-sm text-slate-600 bg-slate-100 px-2 sm:px-3 py-1 rounded-full">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 text-red-500" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"></path>
                                </svg>
                                <?php echo number_format($article['likes']); ?>
                            </span>
                        </div>
                        <div class="flex items-center gap-1 justify-end">
                            <button onclick="toggleStatus(<?php echo $article['id']; ?>, '<?php echo $article['status']; ?>')" 
                                    class="p-1.5 sm:p-2 text-slate-400 hover:text-blue-600 transition-colors rounded-lg hover:bg-blue-50" 
                                    title="Toggle Status">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                </svg>
                            </button>
                            <button onclick="toggleFeatured(<?php echo $article['id']; ?>, <?php echo $article['is_featured'] ? 'false' : 'true'; ?>)" 
                                    class="p-1.5 sm:p-2 <?php echo $article['is_featured'] ? 'text-yellow-500' : 'text-slate-400'; ?> hover:text-yellow-600 transition-colors rounded-lg hover:bg-yellow-50" 
                                    title="Toggle Featured">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Author -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pt-3 sm:pt-4 border-t border-slate-100 space-y-2 sm:space-y-0">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <div class="w-6 h-6 sm:w-8 sm:h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center">
                                <span class="text-white text-xs font-bold">
                                    <?php echo strtoupper(substr($article['author_name'] ?: 'Admin', 0, 2)); ?>
                                </span>
                            </div>
                            <div>
                                <p class="text-xs sm:text-sm font-semibold text-slate-900">
                                    <?php echo htmlspecialchars($article['author_name'] ?: 'Admin'); ?>
                                </p>
                                <p class="text-xs text-slate-500">Author</p>
                            </div>
                        </div>
                        <?php if ($article['seo_score'] > 0): ?>
                        <div class="flex items-center gap-1 text-xs">
                            <span class="font-medium text-slate-600">SEO:</span>
                            <div class="w-8 sm:w-12 h-1.5 sm:h-2 bg-slate-200 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-red-500 via-yellow-500 to-green-500 rounded-full" 
                                     style="width: <?php echo $article['seo_score']; ?>%"></div>
                            </div>
                            <span class="font-bold text-slate-700"><?php echo $article['seo_score']; ?>%</span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="flex justify-center mt-8">
            <nav class="flex space-x-2">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" 
                       class="px-3 py-2 text-sm font-medium rounded-md <?php echo $i == $page ? 'bg-indigo-600 text-white' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50'; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.article-card:hover .group-hover\:opacity-100 {
    opacity: 1;
}
</style>

<script>
// Enhanced search and filter functionality
document.getElementById('searchInput').addEventListener('input', filterArticles);
document.getElementById('categoryFilter').addEventListener('change', filterArticles);
document.getElementById('statusFilter').addEventListener('change', filterArticles);
document.getElementById('sortFilter').addEventListener('change', filterArticles);

// Toggle filters panel with smooth animation
function toggleFilters() {
    const panel = document.getElementById('filtersPanel');
    const filterIcon = document.getElementById('filterIcon');
    const filterText = document.getElementById('filterText');
    const isOpen = panel.style.maxHeight && panel.style.maxHeight !== '0px';
    
    if (isOpen) {
        // Close panel
        panel.style.maxHeight = '0px';
        panel.style.opacity = '0';
        filterIcon.style.transform = 'rotate(0deg)';
        filterText.textContent = 'Smart Filters';
    } else {
        // Open panel
        panel.style.maxHeight = '500px';
        panel.style.opacity = '1';
        filterIcon.style.transform = 'rotate(180deg)';
        filterText.textContent = 'Hide Filters';
    }
}

// Clear all filters
function clearAllFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('sortFilter').value = 'newest';
    filterArticles();
}

// View article function
function viewArticle(id) {
    window.open(`../../blog.php?article=${id}`, '_blank');
}

function filterArticles() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const categoryFilter = document.getElementById('categoryFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;
    const sortFilter = document.getElementById('sortFilter').value;
    const articles = Array.from(document.querySelectorAll('.article-card'));
    
    let visibleCount = 0;
    let filteredArticles = [];
    
    articles.forEach(article => {
        const title = article.querySelector('h3').textContent.toLowerCase();
        const excerptEl = article.querySelector('p.text-slate-600');
        const excerpt = excerptEl ? excerptEl.textContent.toLowerCase() : '';
        const category = article.dataset.category;
        const status = article.dataset.status;
        
        const matchesSearch = !searchTerm || 
            title.includes(searchTerm) || 
            excerpt.includes(searchTerm) ||
            category.replace('_', ' ').includes(searchTerm);
            
        const matchesCategory = !categoryFilter || category === categoryFilter;
        const matchesStatus = !statusFilter || status === statusFilter;
        
        const shouldShow = matchesSearch && matchesCategory && matchesStatus;
        
        if (shouldShow) {
            visibleCount++;
            filteredArticles.push(article);
            article.style.display = '';
        } else {
            article.style.display = 'none';
        }
    });
    
    // Sort filtered articles
    if (filteredArticles.length > 0) {
        filteredArticles.sort((a, b) => {
            switch (sortFilter) {
                case 'popular':
                    return parseInt(b.dataset.views) - parseInt(a.dataset.views);
                case 'featured':
                    return parseInt(b.dataset.featured) - parseInt(a.dataset.featured);
                case 'oldest':
                    return new Date(a.querySelector('.text-xs').textContent) - new Date(b.querySelector('.text-xs').textContent);
                default: // newest
                    return new Date(b.querySelector('.text-xs').textContent) - new Date(a.querySelector('.text-xs').textContent);
            }
        });
        
        // Reorder DOM elements
        const grid = document.getElementById('articlesGrid');
        filteredArticles.forEach(article => {
            grid.appendChild(article);
        });
    }
    
    // Update results count
    const resultsCount = document.getElementById('resultsCount');
    if (resultsCount) {
        resultsCount.textContent = visibleCount;
    }
    
    // Show/hide no results message
    let noResultsMsg = document.getElementById('noResultsMessage');
    if (visibleCount === 0) {
        if (!noResultsMsg) {
            noResultsMsg = document.createElement('div');
            noResultsMsg.id = 'noResultsMessage';
            noResultsMsg.className = 'col-span-full text-center py-16';
            noResultsMsg.innerHTML = `
                <div class="text-slate-400">
                    <div class="w-24 h-24 bg-slate-100 rounded-3xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">No articles found</h3>
                    <p class="text-slate-500 mb-6">Try adjusting your search or filter criteria</p>
                    <button onclick="clearAllFilters()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Clear Filters
                    </button>
                </div>
            `;
            document.getElementById('articlesGrid').appendChild(noResultsMsg);
        }
        noResultsMsg.style.display = 'block';
    } else if (noResultsMsg) {
        noResultsMsg.style.display = 'none';
    }
}

function toggleStatus(id, currentStatus) {
    const newStatus = currentStatus === 'published' ? 'draft' : 'published';
    
    fetch('api/update_field.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id: id, field: 'status', value: newStatus})
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showMessage('Status updated successfully', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showMessage('Failed to update status: ' + result.message, 'error');
        }
    })
    .catch(error => {
        showMessage('Network error occurred', 'error');
    });
}

function toggleFeatured(id, featured) {
    fetch('api/update_field.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id: id, field: 'is_featured', value: featured})
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showMessage('Featured status updated successfully', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showMessage('Failed to update featured status: ' + result.message, 'error');
        }
    })
    .catch(error => {
        showMessage('Network error occurred', 'error');
    });
}

function deleteArticle(id) {
    showConfirm('Are you sure you want to delete this article? This action cannot be undone.', () => {
        fetch('api/delete_article.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id: id})
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                showMessage('Article deleted successfully', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showMessage('Failed to delete article: ' + result.message, 'error');
            }
        })
        .catch(error => {
            showMessage('Network error occurred', 'error');
        });
    });
}

function showMessage(text, type = 'info') {
    const container = document.getElementById('toastContainer');
    const toastId = 'toast-' + Date.now();
    
    const colors = {
        success: 'bg-green-50 border-green-200 text-green-800',
        error: 'bg-red-50 border-red-200 text-red-800',
        warning: 'bg-yellow-50 border-yellow-200 text-yellow-800',
        info: 'bg-blue-50 border-blue-200 text-blue-800'
    };
    
    const icons = {
        success: '<svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>',
        error: '<svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>',
        warning: '<svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>',
        info: '<svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>'
    };
    
    const toast = document.createElement('div');
    toast.id = toastId;
    toast.className = `${colors[type]} border rounded-lg p-4 shadow-lg max-w-sm toast-enter`;
    toast.innerHTML = `
        <div class="flex items-start">
            <div class="flex-shrink-0 mr-3">${icons[type]}</div>
            <div class="flex-1">
                <p class="text-sm font-medium">${text}</p>
            </div>
            <button onclick="hideToast('${toastId}')" class="ml-2 text-gray-400 hover:text-gray-600">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
    `;
    
    container.appendChild(toast);
    setTimeout(() => hideToast(toastId), 4000);
}

function hideToast(toastId) {
    const toast = document.getElementById(toastId);
    if (toast) {
        toast.classList.add('toast-exit');
        setTimeout(() => toast.remove(), 300);
    }
}

function showConfirm(message, callback) {
    document.getElementById('confirmMessage').textContent = message;
    document.getElementById('confirmModal').classList.remove('hidden');
    document.getElementById('confirmBtn').onclick = () => {
        hideConfirm();
        callback();
    };
}

function hideConfirm() {
    document.getElementById('confirmModal').classList.add('hidden');
}
</script>

<?php include '../includes/footer.php'; ?>