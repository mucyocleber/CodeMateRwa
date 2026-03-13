// Revolutionary Modern Header JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const header = document.getElementById('modernHeader');
    const mobileToggle = document.getElementById('mobileToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    const scrollProgress = document.getElementById('scrollProgress');
    
    // Header scroll effects
    let lastScrollY = window.scrollY;
    
    function updateHeader() {
        const currentScrollY = window.scrollY;
        
        // Add scrolled class for styling
        if (header) {
            if (currentScrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        }
        
        // Update scroll progress
        if (scrollProgress) {
            const scrollPercent = (currentScrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
            scrollProgress.style.width = Math.min(scrollPercent, 100) + '%';
        }
        
        lastScrollY = currentScrollY;
    }
    
    window.addEventListener('scroll', updateHeader, { passive: true });
    
    // Mobile menu toggle
    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', () => {
            mobileToggle.classList.toggle('active');
            mobileMenu.classList.toggle('active');
            document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
        });
        
        // Close mobile menu when clicking on links
        document.querySelectorAll('.mobile-nav-link').forEach(link => {
            link.addEventListener('click', () => {
                mobileToggle.classList.remove('active');
                mobileMenu.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
    }
    
    // Theme toggle is handled in theme.js to prevent conflicts
    
    // AI Search functionality
    const aiSearch = document.getElementById('aiSearch');
    const searchSuggestions = document.getElementById('searchSuggestions');
    
    if (aiSearch && searchSuggestions) {
        let searchTimeout;
        
        aiSearch.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            const query = e.target.value.trim();
            
            if (query.length > 2) {
                searchTimeout = setTimeout(() => {
                    // Simulate AI search suggestions
                    const suggestions = [
                        'React Development Projects',
                        'Python Machine Learning',
                        'Web Design Services',
                        'Community Events',
                        'Tech Workshops'
                    ].filter(item => item.toLowerCase().includes(query.toLowerCase()));
                    
                    if (suggestions.length > 0) {
                        searchSuggestions.innerHTML = suggestions.map(suggestion => 
                            `<div class="suggestion-item">${suggestion}</div>`
                        ).join('');
                        searchSuggestions.classList.add('active');
                    } else {
                        searchSuggestions.classList.remove('active');
                    }
                }, 300);
            } else {
                searchSuggestions.classList.remove('active');
            }
        });
        
        // Hide suggestions when clicking outside
        document.addEventListener('click', (e) => {
            if (!aiSearch.contains(e.target)) {
                searchSuggestions.classList.remove('active');
            }
        });
    }
    
    // Language selector
    const langBtn = document.getElementById('langBtn');
    const langMenu = document.getElementById('langMenu');
    
    if (langBtn && langMenu) {
        langMenu.addEventListener('click', (e) => {
            if (e.target.tagName === 'A') {
                e.preventDefault();
                const lang = e.target.dataset.lang;
                const langText = e.target.textContent.split(' ')[1];
                langBtn.querySelector('span').textContent = lang.toUpperCase();
                
                // Here you would implement actual language switching
                console.log('Language switched to:', lang);
            }
        });
    }
    
    // Notification center
    const notifBtn = document.getElementById('notifBtn');
    const notifPanel = document.getElementById('notifPanel');
    
    if (notifPanel) {
        const markReadBtn = notifPanel.querySelector('.mark-read');
        if (markReadBtn) {
            markReadBtn.addEventListener('click', () => {
                const unreadItems = notifPanel.querySelectorAll('.notif-item.unread');
                unreadItems.forEach(item => item.classList.remove('unread'));
                
                const notifCount = document.querySelector('.notif-count');
                if (notifCount) {
                    notifCount.style.display = 'none';
                }
            });
        }
    }
    
    // Google Auth
    const googleAuth = document.getElementById('googleAuth');
    if (googleAuth) {
        googleAuth.addEventListener('click', () => {
            // Implement Google OAuth flow
            console.log('Google Auth clicked');
            // You would redirect to your Google OAuth endpoint here
        });
    }
    
    // Ripple effect for buttons
    document.querySelectorAll('.control-btn, .google-auth-btn, .login-cta').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const ripple = this.querySelector('.btn-ripple');
            if (ripple) {
                ripple.style.transform = 'scale(0)';
                setTimeout(() => {
                    ripple.style.transform = 'scale(2)';
                }, 10);
                setTimeout(() => {
                    ripple.style.transform = 'scale(0)';
                }, 600);
            }
        });
    });
    
    // Smooth scroll for navigation links
    document.querySelectorAll('.nav-link, .mobile-nav-link').forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href && href.startsWith('#')) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    // Initialize header
    updateHeader();
});



// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = '#dc3545';
            isValid = false;
        } else {
            input.style.borderColor = '#e1e5e9';
        }
    });
    
    return isValid;
}

// Password strength checker
function checkPasswordStrength(password) {
    const strength = {
        score: 0,
        feedback: []
    };
    
    if (password.length >= 8) strength.score++;
    else strength.feedback.push('At least 8 characters');
    
    if (/[A-Z]/.test(password)) strength.score++;
    else strength.feedback.push('One uppercase letter');
    
    if (/[a-z]/.test(password)) strength.score++;
    else strength.feedback.push('One lowercase letter');
    
    if (/\d/.test(password)) strength.score++;
    else strength.feedback.push('One number');
    
    if (/[^A-Za-z0-9]/.test(password)) strength.score++;
    else strength.feedback.push('One special character');
    
    return strength;
}

// Show/hide password
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = input.nextElementSibling;
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Auto-hide alerts
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });
});

// Loading spinner
function showLoading(button) {
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
    button.disabled = true;
    
    return function() {
        button.innerHTML = originalText;
        button.disabled = false;
    };
}

// AJAX form submission
function submitForm(formId, successCallback) {
    const form = document.getElementById(formId);
    if (!form || !validateForm(formId)) return;
    
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const hideLoading = showLoading(submitBtn);
    
    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            if (successCallback) successCallback(data);
        } else {
            showAlert(data.message || 'An error occurred', 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showAlert('Network error occurred', 'error');
    });
}

// Show alert messages
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.innerHTML = message;
    
    const container = document.querySelector('.form-container') || document.body;
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(() => {
        alertDiv.style.opacity = '0';
        setTimeout(() => alertDiv.remove(), 300);
    }, 5000);
}