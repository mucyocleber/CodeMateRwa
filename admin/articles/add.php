<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Add New Article';

// Get unread notifications count
$db = new Database();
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
            <h1 class="text-xl sm:text-2xl font-semibold text-gray-900">Add New Article</h1>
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
                <!-- Step 1: Basic Information -->
                <div class="step-content active" id="step-1">
                    <div class="px-6 py-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-6">Basic Information</h3>
                        
                        <div class="grid grid-cols-1 gap-4 sm:gap-6 sm:grid-cols-2">
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Article Title *</label>
                                <input type="text" id="title" name="title" required placeholder="Enter compelling article title" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            
                            <div>
                                <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                                <select id="category" name="category" required class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Select Category</option>
                                    <option value="technology">Technology</option>
                                    <option value="tutorial">Tutorial</option>
                                    <option value="guide">Guide</option>
                                    <option value="review">Review</option>
                                    <option value="business">Business</option>
                                    <option value="case_study">Case Study</option>
                                    <option value="startup">Startup</option>
                                    <option value="news">News</option>
                                    <option value="opinion">Opinion</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mt-4 sm:mt-6">
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Article Content *</label>
                            <textarea id="content" name="content" rows="8" required placeholder="Write your article content here..." class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 text-sm"></textarea>
                        </div>
                        
                        <div class="mt-6">
                            <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-2">Article Excerpt</label>
                            <textarea id="excerpt" name="excerpt" rows="3" placeholder="Brief summary of your article" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                        </div>
                        
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 mt-6">
                            <div>
                                <label for="tags" class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                                <input type="text" id="tags" name="tags" placeholder="react, javascript, tutorial" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            
                            <div>
                                <label for="language" class="block text-sm font-medium text-gray-700 mb-2">Language</label>
                                <select id="language" name="language" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="en">English</option>
                                    <option value="rw">Kinyarwanda</option>
                                    <option value="fr">French</option>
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
                                    <input type="radio" name="status" value="draft" checked class="sr-only">
                                    <span class="flex flex-1">
                                        <span class="flex flex-col">
                                            <span class="block text-sm font-medium text-gray-900">Draft</span>
                                            <span class="mt-1 text-sm text-gray-500">Save as draft</span>
                                        </span>
                                    </span>
                                    <span class="pointer-events-none absolute -inset-px rounded-lg border-2 border-transparent"></span>
                                </label>
                                
                                <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm">
                                    <input type="radio" name="status" value="published" class="sr-only">
                                    <span class="flex flex-1">
                                        <span class="flex flex-col">
                                            <span class="block text-sm font-medium text-gray-900">Published</span>
                                            <span class="mt-1 text-sm text-gray-500">Publish now</span>
                                        </span>
                                    </span>
                                    <span class="pointer-events-none absolute -inset-px rounded-lg border-2 border-transparent"></span>
                                </label>
                                
                                <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm">
                                    <input type="radio" name="status" value="scheduled" class="sr-only">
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
                        
                        <div class="mt-6 hidden" id="schedule-row">
                            <label for="scheduled_at" class="block text-sm font-medium text-gray-700 mb-2">Schedule Date & Time</label>
                            <input type="datetime-local" id="scheduled_at" name="scheduled_at" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div class="mt-4 sm:mt-6">
                            <label for="reading_time" class="block text-sm font-medium text-gray-700 mb-2">Reading Time (minutes)</label>
                            <input type="number" id="reading_time" name="reading_time" value="5" min="1" max="60" class="block w-full sm:w-32 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        </div>
                        
                        <div class="mt-8">
                            <h4 class="text-base font-medium text-gray-900 mb-4">Article Options</h4>
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <input id="is_featured" name="is_featured" type="checkbox" value="1" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="is_featured" class="ml-3 block text-sm font-medium text-gray-700">Featured Article</label>
                                </div>
                                <div class="flex items-center">
                                    <input id="is_trending" name="is_trending" type="checkbox" value="1" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="is_trending" class="ml-3 block text-sm font-medium text-gray-700">Trending</label>
                                </div>
                                <div class="flex items-center">
                                    <input id="allow_comments" name="allow_comments" type="checkbox" value="1" checked class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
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
                                <div class="upload-area" onclick="document.getElementById('featured_image').click()">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="mt-2 text-sm font-medium text-gray-900">Click to upload featured image</div>
                                    <div class="mt-1 text-xs text-gray-500">Recommended: 1200x630px, Max 5MB</div>
                                </div>
                                <input type="file" id="featured_image" name="featured_image" accept="image/*" class="hidden">
                                <div id="image-preview"></div>
                                
                                <div class="mt-4">
                                    <label for="featured_image_alt" class="block text-sm font-medium text-gray-700 mb-2">Image Alt Text</label>
                                    <input type="text" id="featured_image_alt" name="featured_image_alt" placeholder="Describe the image for accessibility" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                                </div>
                            </div>
                            
                            <div>
                                <h4 class="text-base font-medium text-gray-900 mb-4">Gallery Images</h4>
                                <div class="upload-area" onclick="document.getElementById('gallery_images').click()">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h36v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2zM6 20v16a2 2 0 002 2h32a2 2 0 002-2V20H6z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="mt-2 text-sm font-medium text-gray-900">Upload multiple images</div>
                                    <div class="mt-1 text-xs text-gray-500">Select multiple files, Max 5MB each</div>
                                </div>
                                <input type="file" id="gallery_images" name="gallery_images[]" accept="image/*" multiple class="hidden">
                                <div id="gallery-preview"></div>
                            </div>
                            
                            <div>
                                <h4 class="text-base font-medium text-gray-900 mb-4">Videos</h4>
                                <div class="upload-area" onclick="document.getElementById('videos').click()">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2v-8a2 2 0 012-2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="mt-2 text-sm font-medium text-gray-900">Upload videos</div>
                                    <div class="mt-1 text-xs text-gray-500">MP4, WebM, Max 50MB each</div>
                                </div>
                                <input type="file" id="videos" name="videos[]" accept="video/*" multiple class="hidden">
                                <div id="video-preview"></div>
                            </div>
                            
                            <div>
                                <h4 class="text-base font-medium text-gray-900 mb-4">SEO Settings</h4>
                                <div class="space-y-4">
                                    <div>
                                        <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-2">SEO Title</label>
                                        <input type="text" id="meta_title" name="meta_title" maxlength="60" placeholder="SEO optimized title" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    </div>
                                    
                                    <div>
                                        <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-2">SEO Description</label>
                                        <textarea id="meta_description" name="meta_description" rows="2" maxlength="160" placeholder="Brief description for search engines" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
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
                            <span class="btn-text">Create Article</span>
                            <span class="btn-loading hidden">Creating...</span>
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

#image-preview, #gallery-preview, #video-preview {
    margin-top: 1rem;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
    gap: 0.5rem;
}

@media (min-width: 640px) {
    #image-preview, #gallery-preview, #video-preview {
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

.preview-item img, .preview-item video {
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
    // Hide all steps
    document.querySelectorAll('.step-content').forEach(content => {
        content.classList.remove('active');
    });
    
    // Show current step
    document.getElementById(`step-${step}`).classList.add('active');
    
    // Update navigation
    document.querySelectorAll('.step-nav').forEach(nav => {
        nav.classList.remove('active');
    });
    document.querySelector(`[data-step="${step}"]`).classList.add('active');
    
    // Update buttons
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

// Step navigation event listeners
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

// Gallery images preview
document.getElementById('gallery_images').addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    const preview = document.getElementById('gallery-preview');
    preview.innerHTML = '';
    
    files.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.className = 'preview-item';
            div.innerHTML = `
                <img src="${e.target.result}" alt="Gallery image">
                <button type="button" class="remove-btn" onclick="removeGalleryImage(${index})">×</button>
            `;
            preview.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
});

// Videos preview
document.getElementById('videos').addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    const preview = document.getElementById('video-preview');
    preview.innerHTML = '';
    
    files.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.className = 'preview-item';
            div.innerHTML = `
                <video src="${e.target.result}" controls></video>
                <button type="button" class="remove-btn" onclick="removeVideo(${index})">×</button>
            `;
            preview.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
});

function removeFeaturedImage() {
    document.getElementById('featured_image').value = '';
    document.getElementById('image-preview').innerHTML = '';
}

function removeGalleryImage(index) {
    const input = document.getElementById('gallery_images');
    const dt = new DataTransfer();
    Array.from(input.files).forEach((file, i) => {
        if (i !== index) dt.items.add(file);
    });
    input.files = dt.files;
    input.dispatchEvent(new Event('change'));
}

function removeVideo(index) {
    const input = document.getElementById('videos');
    const dt = new DataTransfer();
    Array.from(input.files).forEach((file, i) => {
        if (i !== index) dt.items.add(file);
    });
    input.files = dt.files;
    input.dispatchEvent(new Event('change'));
}

// Form submission
document.getElementById('articleForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    const btnText = submitBtn.querySelector('.btn-text');
    const btnLoading = submitBtn.querySelector('.btn-loading');
    
    // Let server handle validation
    
    // Show loading
    submitBtn.disabled = true;
    btnText.classList.add('hidden');
    btnLoading.classList.remove('hidden');
    
    try {
        const formData = new FormData();
        
        // Manually collect all form fields from all steps
        const inputs = this.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            if (input.type === 'checkbox') {
                if (input.checked) formData.append(input.name, input.value);
            } else if (input.type === 'radio') {
                if (input.checked) formData.append(input.name, input.value);
            } else if (input.type === 'file') {
                if (input.files.length > 0) {
                    if (input.multiple) {
                        for (let file of input.files) {
                            formData.append(input.name, file);
                        }
                    } else {
                        formData.append(input.name, input.files[0]);
                    }
                }
            } else if (input.value) {
                formData.append(input.name, input.value);
            }
        });
        
        const response = await fetch('./api/add_article.php', {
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