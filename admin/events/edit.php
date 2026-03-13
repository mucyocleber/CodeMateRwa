<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Edit Event';

$event_id = $_GET['id'] ?? 0;
if (!$event_id) {
    header('Location: ./');
    exit;
}

$db = new Database();
$db->query('SELECT * FROM events WHERE id = :id');
$db->bind(':id', $event_id);
$event = $db->single();

if (!$event) {
    header('Location: ./');
    exit;
}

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
            <h1 class="text-2xl font-semibold text-gray-900">Edit Event</h1>
            <a href="./" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                ← Back to Events
            </a>
        </div>

        <div class="bg-white shadow rounded-lg">
            <form id="eventForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                
                <div class="px-6 py-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Event Title *</label>
                            <input type="text" id="title" name="title" required value="<?= htmlspecialchars($event['title']) ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div>
                            <label for="event_type" class="block text-sm font-medium text-gray-700 mb-2">Event Type *</label>
                            <select id="event_type" name="event_type" required class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="">Select Type</option>
                                <?php
                                $types = ['workshop', 'hackathon', 'meetup', 'conference', 'training', 'webinar', 'bootcamp', 'networking', 'competition', 'seminar'];
                                foreach ($types as $type) {
                                    $selected = $event['event_type'] === $type ? 'selected' : '';
                                    echo "<option value=\"$type\" $selected>" . ucfirst($type) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                            <select id="category" name="category" required class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="">Select Category</option>
                                <?php
                                $categories = ['technology', 'business', 'design', 'marketing', 'entrepreneurship', 'career', 'education', 'community'];
                                foreach ($categories as $cat) {
                                    $selected = $event['category'] === $cat ? 'selected' : '';
                                    echo "<option value=\"$cat\" $selected>" . ucfirst($cat) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div>
                            <label for="event_date" class="block text-sm font-medium text-gray-700 mb-2">Event Date & Time *</label>
                            <input type="datetime-local" id="event_date" name="event_date" required value="<?= date('Y-m-d\TH:i', strtotime($event['event_date'])) ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">End Date & Time</label>
                            <input type="datetime-local" id="end_date" name="end_date" value="<?= $event['end_date'] ? date('Y-m-d\TH:i', strtotime($event['end_date'])) : '' ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div>
                            <label for="format" class="block text-sm font-medium text-gray-700 mb-2">Event Format *</label>
                            <select id="format" name="format" required class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="in_person" <?= $event['format'] === 'in_person' ? 'selected' : '' ?>>In Person</option>
                                <option value="virtual" <?= $event['format'] === 'virtual' ? 'selected' : '' ?>>Virtual</option>
                                <option value="hybrid" <?= $event['format'] === 'hybrid' ? 'selected' : '' ?>>Hybrid</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="max_participants" class="block text-sm font-medium text-gray-700 mb-2">Max Participants</label>
                            <input type="number" id="max_participants" name="max_participants" value="<?= $event['max_participants'] ?>" min="1" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div id="venue_fields" class="<?= $event['format'] === 'virtual' ? 'hidden' : '' ?>">
                            <label for="venue_name" class="block text-sm font-medium text-gray-700 mb-2">Venue Name</label>
                            <input type="text" id="venue_name" name="venue_name" value="<?= htmlspecialchars($event['venue_name'] ?? '') ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div id="virtual_fields" class="<?= $event['format'] === 'in_person' ? 'hidden' : '' ?>">
                            <label for="virtual_link" class="block text-sm font-medium text-gray-700 mb-2">Virtual Link</label>
                            <input type="url" id="virtual_link" name="virtual_link" value="<?= htmlspecialchars($event['virtual_link'] ?? '') ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div class="sm:col-span-2">
                            <label for="short_description" class="block text-sm font-medium text-gray-700 mb-2">Short Description</label>
                            <textarea id="short_description" name="short_description" rows="2" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"><?= htmlspecialchars($event['short_description'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="sm:col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Full Description *</label>
                            <textarea id="description" name="description" rows="6" required class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"><?= htmlspecialchars($event['description']) ?></textarea>
                        </div>
                        
                        <div>
                            <label for="featured_image" class="block text-sm font-medium text-gray-700 mb-2">Featured Image</label>
                            <?php if ($event['featured_image']): ?>
                                <div class="mb-2">
                                    <img src="../../uploads/events/<?= $event['featured_image'] ?>" alt="Current image" class="w-32 h-32 object-cover rounded-lg border">
                                    <p class="text-sm text-gray-500 mt-1">Current image</p>
                                </div>
                            <?php endif; ?>
                            <input type="file" id="featured_image" name="featured_image" accept="image/*" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div>
                            <label for="tags" class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                            <input type="text" id="tags" name="tags" value="<?= htmlspecialchars($event['tags'] ?? '') ?>" placeholder="react, javascript, workshop" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        
                        <div class="sm:col-span-2">
                            <div class="flex items-center space-x-6">
                                <div class="flex items-center">
                                    <input id="is_featured" name="is_featured" type="checkbox" value="1" <?= $event['is_featured'] ? 'checked' : '' ?> class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="is_featured" class="ml-2 block text-sm text-gray-900">Featured Event</label>
                                </div>
                                <div class="flex items-center">
                                    <input id="is_free" name="is_free" type="checkbox" value="1" <?= $event['is_free'] ? 'checked' : '' ?> class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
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
                        <span class="btn-text">Update Event</span>
                        <span class="btn-loading hidden">Updating...</span>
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
        
        const response = await fetch('./api/edit_event.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Event updated successfully!');
            window.location.href = './';
        } else {
            alert('Error: ' + result.message);
        }
    } catch (error) {
        alert('Error updating event');
    } finally {
        submitBtn.disabled = false;
        btnText.classList.remove('hidden');
        btnLoading.classList.add('hidden');
    }
});
</script>

<?php include '../includes/footer.php'; ?>