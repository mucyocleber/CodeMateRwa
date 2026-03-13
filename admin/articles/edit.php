<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Edit Article';

// Get article ID
$article_id = $_GET['id'] ?? 0;
if (!$article_id) {
    header('Location: ./');
    exit;
}

// Get article data
$db = new Database();
$db->query('SELECT * FROM articles WHERE id = :id');
$db->bind(':id', $article_id);
$article = $db->single();

if (!$article) {
    header('Location: ./');
    exit;
}

// Get unread notifications count
$db->query('SELECT COUNT(*) as total FROM admin_notifications WHERE (admin_id = :admin_id OR admin_id IS NULL) AND is_read = 0');
$db->bind(':admin_id', $_SESSION['admin_id']);
$unread_notifications = $db->single()['total'] ?? 0;

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="main-content">
    <div class="max-w-4xl mx-auto p-3 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 sm:mb-8 space-y-3 sm:space-y-0">
            <h1 class="text-xl sm:text-2xl font-semibold text-gray-900">Edit Article</h1>
            <a href="./" class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                ← Back to Articles
            </a>
        </div>

        <div class="bg-white shadow rounded-lg">
            <!-- Step Navigation -->
            <div class="px-3 sm:px-6 py-4 border-b border-gray-200">
                <nav class="flex justify-center sm:justify-start space-x-4 sm:space-x-8">
                    <button type="button" class="step-nav active" data-step="1">
                        <span class="step-number">1</span>
                        <span class="step-title hidden sm:inline">Basic Info</span>
                    </button>
                    <button type="button" class="step-nav" data-step="2">
                        <span class="step-number">2</span>
                        <span class="step-title hidden sm:inline">Publishing</span>
                    </button>
                    <button type="button" class="step-nav" data-step="3">
                        <span class="step-number">3</span>
                        <span class="step-title hidden sm:inline">Media & SEO</span>
                    </button>
                </nav>
            </div>
            
            <form id="articleForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                
                <!-- Step 1: Basic Information -->
                <div class="step-content active" id="step-1">
                    <div class="px-6 py-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-6">Basic Information</h3>
                        
                        <div class="grid grid-cols-1 gap-4 sm:gap-6 sm:grid-cols-2">
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Article Title *</label>
                                <input type="text" id="title" name="title" required value="<?= htmlspecialchars($article['title']) ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            
                            <div>
                                <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                                <select id="category" name="category" required class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Select Category</option>
                                    <?php
                                    $categories = ['technology', 'tutorial', 'guide', 'review', 'business', 'case_study', 'startup', 'news', 'opinion'];
                                    foreach ($categories as $cat) {
                                        $selected = $article['category'] === $cat ? 'selected' : '';
                                        echo "<option value=\"$cat\" $selected>" . ucfirst(str_replace('_', ' ', $cat)) . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mt-4 sm:mt-6">
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Article Content *</label>
                            <textarea id="content" name="content" rows="8" required class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 text-sm"><?= htmlspecialchars($article['content']) ?></textarea>
                        </div>
                        
                        <div class="mt-6">
                            <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-2">Article Excerpt</label>
                            <textarea id="excerpt" name="excerpt" rows="3" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"><?= htmlspecialchars($article['excerpt'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 mt-6">
                            <div>
                                <label for="tags" class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                                <input type="text" id="tags" name="tags" value="<?= htmlspecialchars($article['tags'] ?? '') ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            
                            <div>
                                <label for="language" class="block text-sm font-medium text-gray-700 mb-2">Language</label>
                                <select id="language" name="language" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="en" <?= $article['language'] === 'en' ? 'selected' : '' ?>>English</option>
                                    <option value="rw" <?= $article['language'] === 'rw' ? 'selected' : '' ?>>Kinyarwanda</option>
                                    <option value="fr" <?= $article['language'] === 'fr' ? 'selected' : '' ?>>French</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Step 2: Publishing Options -->
                <div class="step-content" id="step-2">
                    <div class="px-6 py-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-6">Publishing Options</h3>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Publication Status</label>
                            <div class="grid grid-cols-1 gap-3">
                                <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm">
                                    <input type="radio" name="status" value="draft" <?= $article['status'] === 'draft' ? 'checked' : '' ?> class="sr-only">
                                    <span class="flex flex-1">
                                        <span class="flex flex-col">
                                            <span class="block text-sm font-medium text-gray-900">Draft</span>
                                            <span class="mt-1 text-sm text-gray-500">Save as draft</span>
                                        </span>
                                    </span>
                                    <span class="pointer-events-none absolute -inset-px rounded-lg border-2 border-transparent"></span>
                                </label>
                                
                                <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm">
                                    <input type="radio" name="status" value="published" <?= $article['status'] === 'published' ? 'checked' : '' ?> class="sr-only">
                                    <span class="flex flex-1">
                                        <span class="flex flex-col">
                                            <span class="block text-sm font-medium text-gray-900">Published</span>
                                            <span class="mt-1 text-sm text-gray-500">Publish now</span>
                                        </span>
                                    </span>
                                    <span class="pointer-events-none absolute -inset-px rounded-lg border-2 border-transparent"></span>
                                </label>
                                
                                <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm">
                                    <input type="radio" name="status" value="scheduled" <?= $article['status'] === 'scheduled' ? 'checked' : '' ?> class="sr-only">
                                    <span class="flex flex-1">
                                        <span class="flex flex-col">
                                            <span class="block text-sm font-medium text-gray-900">Scheduled</span>
                                            <span class="mt-1 text-sm text-gray-500">Schedule for later</span>
                                        </span>
                                    </span>
                                    <span class="pointer-events-none absolute -inset-px rounded-lg border-2 border-transparent"></span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="mt-6 <?= $article['status'] !== 'scheduled' ? 'hidden' : '' ?>" id="schedule-row">
                            <label for="scheduled_at" class="block text-sm font-medium text-gray-700 mb-2">Schedule Date & Time</label>
                            <input type="datetime-local" id="scheduled_at" name="scheduled_at" value="<?= $article['scheduled_at'] ? date('Y-m-d\TH:i', strtotime($article['scheduled_at'])) : '' ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div class="mt-4 sm:mt-6">
                            <label for="reading_time" class="block text-sm font-medium text-gray-700 mb-2">Reading Time (minutes)</label>
                            <input type="number" id="reading_time" name="reading_time" value="<?= $article['reading_time'] ?>" min="1" max="60" class="block w-full sm:w-32 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        </div>
                        
                        <div class="mt-8">
                            <h4 class="text-base font-medium text-gray-900 mb-4">Article Options</h4>
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <input id="is_featured" name="is_featured" type="checkbox" value="1" <?= $article['is_featured'] ? 'checked' : '' ?> class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="is_featured" class="ml-3 block text-sm font-medium text-gray-700">Featured Article</label>
                                </div>
                                <div class="flex items-center">
                                    <input id="is_trending" name="is_trending" type="checkbox" value="1" <?= $article['is_trending'] ? 'checked' : '' ?> class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="is_trending" class="ml-3 block text-sm font-medium text-gray-700">Trending</label>
                                </div>
                                <div class="flex items-center">
                                    <input id="allow_comments" name="allow_comments" type="checkbox" value="1" <?= $article['allow_comments'] ? 'checked' : '' ?> class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="allow_comments" class="ml-3 block text-sm font-medium text-gray-700">Allow Comments</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Step 3: Media & SEO -->
                <div class="step-content" id="step-3">
                    <div class="px-6 py-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-6">Media & SEO</h3>
                        
                        <div class="space-y-8">
                            <div>
                                <h4 class="text-base font-medium text-gray-900 mb-4">Featured Image</h4>
                                <?php if ($article['featured_image']): ?>
                                    <div class="mb-4">
                                        <img src="../../uploads/articles/<?= $article['featured_image'] ?>" alt="Current featured image" class="w-32 h-32 object-cover rounded-lg border">
                                        <p class="text-sm text-gray-500 mt-2">Current image</p>
                                    </div>
                                <?php endif; ?>
                                <div class="upload-area" onclick="document.getElementById('featured_image').click()">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="mt-2 text-sm font-medium text-gray-900">Click to upload new featured image</div>
                                    <div class="mt-1 text-xs text-gray-500">Recommended: 1200x630px, Max 5MB</div>
                                </div>
                                <input type="file" id="featured_image" name="featured_image" accept="image/*" class="hidden">
                                <div id="image-preview"></div>
                                
                                <div class="mt-4">
                                    <label for="featured_image_alt" class="block text-sm font-medium text-gray-700 mb-2">Image Alt Text</label>
                                    <input type="text" id="featured_image_alt" name="featured_image_alt" value="<?= htmlspecialchars($article['featured_image_alt'] ?? '') ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                                </div>
                            </div>
                            
                            <div>
                                <h4 class="text-base font-medium text-gray-900 mb-4">SEO Settings</h4>
                                <div class="space-y-4">
                                    <div>
                                        <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-2">SEO Title</label>
                                        <input type="text" id="meta_title" name="meta_title" maxlength="60" value="<?= htmlspecialchars($article['meta_title'] ?? '') ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    </div>
                                    
                                    <div>
                                        <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-2">SEO Description</label>
                                        <textarea id="meta_description" name="meta_description" rows="2" maxlength="160" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"><?= htmlspecialchars($article['meta_description'] ?? '') ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step Navigation Buttons -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between">
                    <button type="button" id="prevBtn" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 hidden">
                        ← Previous
                    </button>
                    <div class="flex space-x-3">
                        <button type="button" onclick="window.location.href='./'" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="button" id="nextBtn" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">
                            Next →
                        </button>
                        <button type="submit" id="submitBtn" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 hidden">
                            <span class="btn-text">Update Article</span>
                            <span class="btn-loading hidden">Updating...</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full" id="modal-icon-container">
                <span id="modal-icon" class="text-2xl"></span>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-2" id="modal-title"></h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500" id="modal-message"></p>
            </div>
            <div class="items-center px-4 py-3">
                <button onclick="closeModal()" class="px-4 py-2 bg-indigo-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-indigo-700">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Step Navigation */
.step-nav {
    display: flex;
    align-items: center;
    padding: 0.5rem;
    border-radius: 0.5rem;
    transition: all 0.15s ease;
    background: transparent;
    border: none;
    cursor: pointer;
}

@media (min-width: 640px) {
    .step-nav {
        padding: 0.5rem 1rem;
    }
}

.step-nav:hover {
    background: #f3f4f6;
}

.step-nav.active {
    background: #eff6ff;
    color: #1d4ed8;
}

.step-number {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 1.5rem;
    height: 1.5rem;
    border-radius: 50%;
    background: #e5e7eb;
    color: #6b7280;
    font-size: 0.75rem;
    font-weight: 600;
    margin-right: 0;
}

@media (min-width: 640px) {
    .step-number {
        margin-right: 0.5rem;
    }
}

.step-nav.active .step-number {
    background: #3b82f6;
    color: white;
}

.step-title {
    font-size: 0.875rem;
    font-weight: 500;
    color: #6b7280;
}

.step-nav.active .step-title {
    color: #1d4ed8;
    font-weight: 600;
}

/* Step Content */
.step-content {
    display: none;
}

.step-content.active {
    display: block;
}

/* Radio button styling */
input[type="radio"]:checked + span .pointer-events-none {
    border-color: #4f46e5;
}

/* Upload area styling */
.upload-area {
    border: 2px dashed #d1d5db;
    border-radius: 0.5rem;
    padding: 2rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.15s ease;
    background: #fafbfc;
}

.upload-area:hover {
    border-color: #4f46e5;
    background: #f9fafb;
}

#image-preview {
    margin-top: 1rem;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
    gap: 0.5rem;
}

@media (min-width: 640px) {
    #image-preview {
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 1rem;
    }
}

.preview-item {
    position: relative;
    border-radius: 0.5rem;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    background: white;
}

.preview-item img {
    width: 100%;
    height: 120px;
    object-fit: cover;
    display: block;
}

.remove-btn {
    position: absolute;
    top: 8px;
    right: 8px;
    background: #ef4444;
    color: white;
    border: none;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    cursor: pointer;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
}

.remove-btn:hover {
    background: #dc2626;
}
</style>

<script>
// Step Navigation
let currentStep = 1;
const totalSteps = 3;

function showStep(step) {
    document.querySelectorAll('.step-content').forEach(content => {
        content.classList.remove('active');
    });
    
    document.getElementById(`step-${step}`).classList.add('active');
    
    document.querySelectorAll('.step-nav').forEach(nav => {
        nav.classList.remove('active');
    });
    document.querySelector(`[data-step="${step}"]`).classList.add('active');
    
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');
    
    if (step === 1) {
        prevBtn.classList.add('hidden');
    } else {
        prevBtn.classList.remove('hidden');
    }
    
    if (step === totalSteps) {
        nextBtn.classList.add('hidden');
        submitBtn.classList.remove('hidden');
    } else {
        nextBtn.classList.remove('hidden');
        submitBtn.classList.add('hidden');
    }
}

document.querySelectorAll('.step-nav').forEach(nav => {
    nav.addEventListener('click', function() {
        const step = parseInt(this.dataset.step);
        currentStep = step;
        showStep(step);
    });
});

document.getElementById('nextBtn').addEventListener('click', function() {
    if (currentStep < totalSteps) {
        currentStep++;
        showStep(currentStep);
    }
});

document.getElementById('prevBtn').addEventListener('click', function() {
    if (currentStep > 1) {
        currentStep--;
        showStep(currentStep);
    }
});

// Status change handler
document.querySelectorAll('input[name="status"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('input[name="status"]').forEach(r => {
            const span = r.parentElement.querySelector('.pointer-events-none');
            if (r.checked) {
                span.classList.add('border-indigo-500');
                span.classList.remove('border-transparent');
            } else {
                span.classList.remove('border-indigo-500');
                span.classList.add('border-transparent');
            }
        });
        
        const scheduleRow = document.getElementById('schedule-row');
        if (this.value === 'scheduled') {
            scheduleRow.classList.remove('hidden');
            document.getElementById('scheduled_at').required = true;
        } else {
            scheduleRow.classList.add('hidden');
            document.getElementById('scheduled_at').required = false;
        }
    });
});

// Featured image preview
document.getElementById('featured_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('image-preview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `
                <div class="preview-item">
                    <img src="${e.target.result}" alt="Preview">
                    <button type="button" class="remove-btn" onclick="removeFeaturedImage()">×</button>
                </div>
            `;
        };
        reader.readAsDataURL(file);
    }
});

function removeFeaturedImage() {
    document.getElementById('featured_image').value = '';
    document.getElementById('image-preview').innerHTML = '';
}

// Form submission
document.getElementById('articleForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    const btnText = submitBtn.querySelector('.btn-text');
    const btnLoading = submitBtn.querySelector('.btn-loading');
    
    submitBtn.disabled = true;
    btnText.classList.add('hidden');
    btnLoading.classList.remove('hidden');
    
    try {
        const formData = new FormData();
        
        const inputs = this.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            if (input.type === 'checkbox') {
                if (input.checked) formData.append(input.name, input.value);
            } else if (input.type === 'radio') {
                if (input.checked) formData.append(input.name, input.value);
            } else if (input.type === 'file') {
                if (input.files.length > 0) {
                    formData.append(input.name, input.files[0]);
                }
            } else if (input.value) {
                formData.append(input.name, input.value);
            }
        });
        
        const response = await fetch('./api/edit_article.php', {
            method: 'POST',
            body: formData
        });
        
        const text = await response.text();
        let result;
        try {
            result = JSON.parse(text);
        } catch (e) {
            throw new Error('Invalid server response');
        }
        
        if (result.success) {
            showModal('success', '🎉', 'Success!', result.message);
            setTimeout(() => {
                window.location.href = './';
            }, 2000);
        } else {
            showModal('error', '⚠️', 'Error', result.message);
        }
    } catch (error) {
        showModal('error', '🔌', 'Connection Error', error.message);
    } finally {
        submitBtn.disabled = false;
        btnText.classList.remove('hidden');
        btnLoading.classList.add('hidden');
    }
});

function showModal(type, icon, title, message) {
    const modal = document.getElementById('modal');
    const iconContainer = document.getElementById('modal-icon-container');
    const iconEl = document.getElementById('modal-icon');
    const titleEl = document.getElementById('modal-title');
    const messageEl = document.getElementById('modal-message');
    
    iconContainer.className = 'mx-auto flex items-center justify-center h-12 w-12 rounded-full';
    
    if (type === 'success') {
        iconContainer.classList.add('bg-green-100');
        iconEl.className = 'text-2xl text-green-600';
    } else if (type === 'error') {
        iconContainer.classList.add('bg-red-100');
        iconEl.className = 'text-2xl text-red-600';
    }
    
    iconEl.textContent = icon;
    titleEl.textContent = title;
    messageEl.textContent = message;
    
    modal.classList.remove('hidden');
}

function closeModal() {
    document.getElementById('modal').classList.add('hidden');
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    showStep(1);
    
    const checkedRadio = document.querySelector('input[name="status"]:checked');
    if (checkedRadio) {
        const span = checkedRadio.parentElement.querySelector('.pointer-events-none');
        span.classList.add('border-indigo-500');
        span.classList.remove('border-transparent');
    }
});
</script>

<?php include '../includes/footer.php'; ?>