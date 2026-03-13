// Dark Mode Toggle
document.addEventListener('DOMContentLoaded', function() {
    const themeToggle = document.getElementById('themeToggle');
    const mobileThemeToggle = document.getElementById('mobileThemeToggle');
    const body = document.body;
    
    // Check for saved theme preference or default to light
    const currentTheme = localStorage.getItem('theme') || 'light';
    
    // Apply saved theme
    if (currentTheme === 'dark') {
        body.classList.add('dark-theme');
        updateThemeIcons(true);
    }
    
    function updateThemeIcons(isDark) {
        // Update desktop theme toggle
        const desktopIcon = themeToggle?.querySelector('i');
        if (desktopIcon) {
            if (isDark) {
                desktopIcon.classList.remove('fa-moon');
                desktopIcon.classList.add('fa-sun');
            } else {
                desktopIcon.classList.remove('fa-sun');
                desktopIcon.classList.add('fa-moon');
            }
        }
        
        // Update mobile theme toggle
        const mobileIcon = mobileThemeToggle?.querySelector('i');
        if (mobileIcon) {
            if (isDark) {
                mobileIcon.classList.remove('fa-moon');
                mobileIcon.classList.add('fa-sun');
            } else {
                mobileIcon.classList.remove('fa-sun');
                mobileIcon.classList.add('fa-moon');
            }
        }
        
        // Update mobile theme text
        const mobileSpan = mobileThemeToggle?.querySelector('span');
        if (mobileSpan) {
            mobileSpan.textContent = isDark ? 'Light Mode' : 'Dark Mode';
        }
    }
    
    function toggleTheme() {
        body.classList.toggle('dark-theme');
        const isDark = body.classList.contains('dark-theme');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        updateThemeIcons(isDark);
    }
    
    // Theme toggle functionality
    if (themeToggle) {
        themeToggle.addEventListener('click', toggleTheme);
    }
    if (mobileThemeToggle) {
        mobileThemeToggle.addEventListener('click', toggleTheme);
    }
    
    // Mobile popup functionality
    const mobileMenuTrigger = document.getElementById('mobileMenuTrigger');
    const mobilePopup = document.getElementById('mobilePopup');
    const closePopup = document.getElementById('closePopup');
    
    if (mobileMenuTrigger) {
        mobileMenuTrigger.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Mobile menu clicked');
            if (mobilePopup) {
                mobilePopup.classList.add('active');
            }
        });
    }
    
    if (closePopup) {
        closePopup.addEventListener('click', function() {
            if (mobilePopup) {
                mobilePopup.classList.remove('active');
            }
        });
    }
    
    if (mobilePopup) {
        mobilePopup.addEventListener('click', function(e) {
            if (e.target.classList.contains('popup-overlay')) {
                mobilePopup.classList.remove('active');
            }
        });
    }
    
    // Handle mobile login/signup buttons
    const mobileLoginBtn = document.getElementById('mobileLoginBtn');
    const mobileSignupBtn = document.getElementById('mobileSignupBtn');
    const loginModal = document.getElementById('loginModal');
    const signupModal = document.getElementById('signupModal');
    
    if (mobileLoginBtn && loginModal) {
        mobileLoginBtn.addEventListener('click', function(e) {
            e.preventDefault();
            mobilePopup?.classList.remove('active');
            loginModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    }
    
    if (mobileSignupBtn && signupModal) {
        mobileSignupBtn.addEventListener('click', function(e) {
            e.preventDefault();
            mobilePopup?.classList.remove('active');
            signupModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    }
    
    // Header scroll effect
    const header = document.getElementById('header');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            header?.classList.add('scrolled');
        } else {
            header?.classList.remove('scrolled');
        }
    });
    
    // Initialize modal functionality
    initializeModals();
});

// Modal Functions
function openLoginModal() {
    const loginModal = document.getElementById('loginModal');
    if (loginModal) {
        loginModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function openSignupModal() {
    const signupModal = document.getElementById('signupModal');
    if (signupModal) {
        signupModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeModals() {
    const modals = document.querySelectorAll('.auth-modal');
    modals.forEach(modal => {
        modal.classList.remove('active');
    });
    document.body.style.overflow = '';
}

function initializeModals() {
    // Get modal elements
    const loginModal = document.getElementById('loginModal');
    const signupModal = document.getElementById('signupModal');
    const loginClose = document.getElementById('loginClose');
    const signupClose = document.getElementById('signupClose');
    const switchToSignup = document.getElementById('switchToSignup');
    const switchToLogin = document.getElementById('switchToLogin');
    
    // Close modal handlers
    if (loginClose) {
        loginClose.addEventListener('click', closeModals);
    }
    if (signupClose) {
        signupClose.addEventListener('click', closeModals);
    }
    
    // Switch between modals
    if (switchToSignup) {
        switchToSignup.addEventListener('click', function(e) {
            e.preventDefault();
            if (loginModal) loginModal.classList.remove('active');
            if (signupModal) signupModal.classList.add('active');
        });
    }
    
    if (switchToLogin) {
        switchToLogin.addEventListener('click', function(e) {
            e.preventDefault();
            if (signupModal) signupModal.classList.remove('active');
            if (loginModal) loginModal.classList.add('active');
        });
    }
    
    // Close on outside click
    [loginModal, signupModal].forEach(modal => {
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeModals();
                }
            });
        }
    });
}