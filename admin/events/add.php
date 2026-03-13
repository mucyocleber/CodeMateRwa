<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Add New Event';

$db = new Database();
$db->query('SELECT COUNT(*) as total FROM admin_notifications WHERE (admin_id = :admin_id OR admin_id IS NULL) AND is_read = 0');
$db->bind(':admin_id', $_SESSION['admin_id']);
$unread_notifications = $db->single()['total'] ?? 0;

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="main-content">
    <div class="max-w-4xl mx-auto p-6">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-semibold text-gray-900">Add New Event</h1>
            <a href="./" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                ← Back to Events
            </a>
        </div>

        <div class="bg-white shadow rounded-lg">
            <form id="eventForm" method="POST" enctype="multipart/form-data">
                <div class="px-6 py-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Event Title *</label>
                            <input type="text" id="title" name="title" required class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div>
                            <label for="event_type" class="block text-sm font-medium text-gray-700 mb-2">Event Type *</label>
                            <select id="event_type" name="event_type" required class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="">Select Type</option>
                                <option value="workshop">Workshop</option>
                                <option value="hackathon">Hackathon</option>
                                <option value="meetup">Meetup</option>
                                <option value="conference">Conference</option>
                                <option value="training">Training</option>
                                <option value="webinar">Webinar</option>
                                <option value="bootcamp">Bootcamp</option>
                                <option value="networking">Networking</option>
                                <option value="competition">Competition</option>
                                <option value="seminar">Seminar</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                            <select id="category" name="category" required class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="">Select Category</option>
                                <option value="technology">Technology</option>
                                <option value="business">Business</option>
                                <option value="design">Design</option>
                                <option value="marketing">Marketing</option>
                                <option value="entrepreneurship">Entrepreneurship</option>
                                <option value="career">Career</option>
                                <option value="education">Education</option>
                                <option value="community">Community</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="event_date" class="block text-sm font-medium text-gray-700 mb-2">Event Date & Time *</label>
                            <input type="datetime-local" id="event_date" name="event_date" required class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">End Date & Time</label>
                            <input type="datetime-local" id="end_date" name="end_date" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div>
                            <label for="format" class="block text-sm font-medium text-gray-700 mb-2">Event Format *</label>
                            <select id="format" name="format" required class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="in_person">In Person</option>
                                <option value="virtual">Virtual</option>
                                <option value="hybrid">Hybrid</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="max_participants" class="block text-sm font-medium text-gray-700 mb-2">Max Participants</label>
                            <input type="number" id="max_participants" name="max_participants" value="50" min="1" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div id="venue_fields">
                            <label for="venue_name" class="block text-sm font-medium text-gray-700 mb-2">Venue Name</label>
                            <input type="text" id="venue_name" name="venue_name" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div id="virtual_fields" class="hidden">
                            <label for="virtual_link" class="block text-sm font-medium text-gray-700 mb-2">Virtual Link</label>
                            <input type="url" id="virtual_link" name="virtual_link" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div class="sm:col-span-2">
                            <label for="short_description" class="block text-sm font-medium text-gray-700 mb-2">Short Description</label>
                            <textarea id="short_description" name="short_description" rows="2" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                        </div>
                        
                        <div class="sm:col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Full Description *</label>
                            <textarea id="description" name="description" rows="6" required class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                        </div>
                        
                        <div>
                            <label for="featured_image" class="block text-sm font-medium text-gray-700 mb-2">Featured Image</label>
                            <input type="file" id="featured_image" name="featured_image" accept="image/*" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div>
                            <label for="tags" class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                            <input type="text" id="tags" name="tags" placeholder="react, javascript, workshop" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div class="sm:col-span-2">
                            <div class="flex items-center space-x-6">
                                <div class="flex items-center">
                                    <input id="is_featured" name="is_featured" type="checkbox" value="1" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="is_featured" class="ml-2 block text-sm text-gray-900">Featured Event</label>
                                </div>
                                <div class="flex items-center">
                                    <input id="is_free" name="is_free" type="checkbox" value="1" checked class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="is_free" class="ml-2 block text-sm text-gray-900">Free Event</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between">
                    <button type="button" onclick="window.location.href='./'" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">
                        <span class="btn-text">Create Event</span>
                        <span class="btn-loading hidden">Creating...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('format').addEventListener('change', function() {
    const venueFields = document.getElementById('venue_fields');
    const virtualFields = document.getElementById('virtual_fields');
    
    if (this.value === 'virtual') {
        venueFields.classList.add('hidden');
        virtualFields.classList.remove('hidden');
    } else if (this.value === 'in_person') {
        venueFields.classList.remove('hidden');
        virtualFields.classList.add('hidden');
    } else {
        venueFields.classList.remove('hidden');
        virtualFields.classList.remove('hidden');
    }
});

document.getElementById('eventForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const btnText = submitBtn.querySelector('.btn-text');
    const btnLoading = submitBtn.querySelector('.btn-loading');
    
    submitBtn.disabled = true;
    btnText.classList.add('hidden');
    btnLoading.classList.remove('hidden');
    
    try {
        const formData = new FormData(this);
        
        const response = await fetch('./api/add_event.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Event created successfully!');
            window.location.href = './';
        } else {
            alert('Error: ' + result.message);
        }
    } catch (error) {
        alert('Error creating event');
    } finally {
        submitBtn.disabled = false;
        btnText.classList.remove('hidden');
        btnLoading.classList.add('hidden');
    }
});
</script>

<?php include '../includes/footer.php'; ?>