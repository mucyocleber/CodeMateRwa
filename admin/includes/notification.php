<!-- Notification Popup -->
<div id="notification" class="fixed top-4 right-4 z-50 transform translate-x-full transition-transform duration-300 ease-in-out">
    <div class="bg-white border border-slate-200 rounded-lg shadow-lg p-4 min-w-80">
        <div class="flex items-start">
            <div id="notificationIcon" class="flex-shrink-0 mr-3 mt-0.5"></div>
            <div class="flex-1">
                <h4 id="notificationTitle" class="text-sm font-medium text-slate-900"></h4>
                <p id="notificationMessage" class="text-sm text-slate-600 mt-1"></p>
            </div>
            <button onclick="hideNotification()" class="flex-shrink-0 ml-2 text-slate-400 hover:text-slate-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>
</div>

<script>
function showNotification(type, title, message) {
    const notification = document.getElementById('notification');
    const icon = document.getElementById('notificationIcon');
    const titleEl = document.getElementById('notificationTitle');
    const messageEl = document.getElementById('notificationMessage');
    
    titleEl.textContent = title;
    messageEl.textContent = message;
    
    if (type === 'success') {
        icon.innerHTML = '<div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center"><svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div>';
    } else if (type === 'error') {
        icon.innerHTML = '<div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center"><svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></div>';
    }
    
    notification.classList.remove('translate-x-full');
    setTimeout(() => hideNotification(), 5000);
}

function hideNotification() {
    document.getElementById('notification').classList.add('translate-x-full');
}

// Check for URL parameters
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('success')) {
        showNotification('success', 'Success!', urlParams.get('success'));
    } else if (urlParams.get('error')) {
        showNotification('error', 'Error!', urlParams.get('error'));
    }
});
</script>