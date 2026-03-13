// Modern Header JavaScript
function toggleTheme() {
    document.body.classList.toggle('dark');
    const icon = document.querySelector('.theme-btn i');
    const mobileIcon = document.querySelector('.popup-item i.fa-moon, .popup-item i.fa-sun');
    
    if (document.body.classList.contains('dark')) {
        icon.className = 'fas fa-sun';
        if (mobileIcon) mobileIcon.className = 'fas fa-sun';
        localStorage.setItem('theme', 'dark');
    } else {
        icon.className = 'fas fa-moon';
        if (mobileIcon) mobileIcon.className = 'fas fa-moon';
        localStorage.setItem('theme', 'light');
    }
}

function openPopup() {
    document.getElementById('popup').classList.add('active');
}

function closePopup() {
    document.getElementById('popup').classList.remove('active');
}

function openModal(type) {
    document.getElementById(type + 'Modal').classList.add('active');
}

function closeModal() {
    document.querySelectorAll('.modal').forEach(m => m.classList.remove('active'));
}

function switchModal(type) {
    closeModal();
    openModal(type);
}

// Load saved theme
document.addEventListener('DOMContentLoaded', function() {
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark');
        const icon = document.querySelector('.theme-btn i');
        if (icon) icon.className = 'fas fa-sun';
    }
});