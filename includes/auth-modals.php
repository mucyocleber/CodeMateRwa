<?php
$is_logged_in = isset($_SESSION['user_id']);
?>

<!-- Login Modal -->
<div class="auth-modal" id="loginModal">
    <div class="modal-overlay" onclick="closeModal('login')"></div>
    <div class="modal-content">
        <div class="modal-header">
            <button class="close-btn" onclick="closeModal('login')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="modal-body">
            <div class="auth-header">
                <h2>Welcome back</h2>
                <p>Sign in to your CodeMateRwa account</p>
            </div>
        
        <div class="auth-error" id="loginError" style="display: none;"></div>
        
        <button class="google-btn" onclick="loginWithGoogle()">
            <i class="fab fa-google"></i>
            Continue with Google
        </button>
        
        <div class="divider">
            <span>or</span>
        </div>
        
        <form id="loginForm" onsubmit="handleLogin(event)">
            <div class="form-group">
                <label>Email or Username</label>
                <input type="text" name="email_username" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <div class="password-field">
                    <input type="password" id="login_password" name="password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('login_password')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <div class="form-options">
                <label class="remember">
                    <input type="checkbox" name="remember">
                    <span>Remember me</span>
                </label>
                <a href="#" class="forgot">Forgot password?</a>
            </div>
            
            <button type="submit" class="btn-primary">
                <span class="btn-text">Sign In</span>
                <span class="btn-loading" style="display: none;">
                    <i class="fas fa-spinner fa-spin"></i>
                </span>
            </button>
        </form>
        
            <div class="auth-switch">
                Don't have an account? <a href="#" onclick="switchModal('login', 'signup')">Sign up</a>
            </div>
        </div>
    </div>
</div>

<!-- Signup Modal -->
<div class="auth-modal" id="signupModal">
    <div class="modal-overlay" onclick="closeModal('signup')"></div>
    <div class="modal-content">
        <div class="modal-header">
            <button class="close-btn" onclick="closeModal('signup')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="modal-body">
            <div class="auth-header">
                <h2>Create account</h2>
                <p>Join CodeMateRwa community today</p>
            </div>
        
        <div class="auth-error" id="signupError" style="display: none;"></div>
        
        <button class="google-btn" onclick="registerWithGoogle()">
            <i class="fab fa-google"></i>
            Continue with Google
        </button>
        
        <div class="divider">
            <span>or</span>
        </div>
        
        <form id="signupForm" onsubmit="handleSignup(event)">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>
            
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <div class="password-field">
                    <input type="password" id="signup_password" name="password" required minlength="8">
                    <button type="button" class="password-toggle" onclick="togglePassword('signup_password')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <div class="form-group">
                <label>Confirm Password</label>
                <div class="password-field">
                    <input type="password" id="signup_confirm" name="confirm_password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('signup_confirm')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <button type="submit" class="btn-primary">
                <span class="btn-text">Create Account</span>
                <span class="btn-loading" style="display: none;">
                    <i class="fas fa-spinner fa-spin"></i>
                </span>
            </button>
        </form>
        
            <div class="auth-switch">
                Already have an account? <a href="#" onclick="switchModal('signup', 'login')">Sign in</a>
            </div>
        </div>
    </div>
</div>

<style>
.auth-modal {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    z-index: 10000 !important;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    background: rgba(0, 0, 0, 0.5) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 20px !important;
    box-sizing: border-box !important;
}

.auth-modal.active {
    opacity: 1;
    visibility: visible;
}

.modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.modal-content {
    background: white !important;
    border-radius: 16px !important;
    padding: 0 !important;
    width: 100% !important;
    max-width: 420px !important;
    position: relative !important;
    transform: translateY(-20px) scale(0.95) !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    max-height: calc(100vh - 40px) !important;
    overflow-y: auto !important;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15) !important;
    border: 1px solid rgba(0, 0, 0, 0.05) !important;
}

.auth-modal.active .modal-content {
    transform: translateY(0) scale(1);
}

.modal-header {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    padding: 24px 32px;
    border-bottom: 1px solid #e2e8f0;
    position: relative;
}

.close-btn {
    position: absolute;
    top: 16px;
    right: 16px;
    width: 36px;
    height: 36px;
    border: none;
    background: rgba(255, 255, 255, 0.8);
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    transition: all 0.2s ease;
    backdrop-filter: blur(10px);
}

.close-btn:hover {
    background: white;
    color: #374151;
    transform: scale(1.05);
}

.modal-body {
    padding: 32px;
}

.auth-header {
    text-align: center;
    margin-bottom: 28px;
}

.auth-header h2 {
    font-size: 26px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 8px;
    letter-spacing: -0.5px;
}

.auth-header p {
    color: #64748b;
    font-size: 15px;
    font-weight: 500;
}

.form-group {
    margin-bottom: 24px;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 8px;
    font-size: 14px;
    letter-spacing: 0.2px;
}

.form-group input {
    width: 100%;
    padding: 16px 20px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 16px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    background: #fafbfc;
    box-sizing: border-box;
    font-weight: 500;
}

.form-group input:focus {
    outline: none;
    border-color: #3b82f6;
    background: white;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.08);
    transform: translateY(-1px);
}

.password-field {
    position: relative;
}

.password-toggle {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #6b7280;
    cursor: pointer;
    font-size: 16px;
}

.btn-primary {
    width: 100%;
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    border: none;
    padding: 18px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    margin-bottom: 20px;
    position: relative;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 14px rgba(59, 130, 246, 0.3);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
}

.google-btn {
    width: 100%;
    background: white;
    color: #374151;
    border: 2px solid #e5e7eb;
    padding: 16px;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-bottom: 24px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.google-btn:hover {
    background: #fafbfc;
    border-color: #3b82f6;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.divider {
    text-align: center;
    margin: 20px 0;
    position: relative;
    color: #6b7280;
    font-size: 14px;
}

.divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: #e5e7eb;
}

.divider span {
    background: white;
    padding: 0 16px;
}

.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    font-size: 14px;
}

.remember {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    color: #666;
}

.forgot {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 500;
}

.forgot:hover {
    text-decoration: underline;
}

.auth-switch {
    text-align: center;
    margin-top: 24px;
    color: #6b7280;
    font-size: 14px;
}

.auth-switch a {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 500;
}

.auth-switch a:hover {
    text-decoration: underline;
}

.auth-error {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
}

.btn-loading {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

@media (max-width: 480px) {
    .modal-content {
        margin: 16px;
        border-radius: 12px;
    }
    
    .modal-header {
        padding: 20px 24px;
    }
    
    .modal-body {
        padding: 24px;
    }
    
    .auth-header h2 {
        font-size: 24px;
    }
    
    .form-group input {
        padding: 14px 16px;
    }
    
    .btn-primary {
        padding: 16px;
    }
}
</style>

<script>
function openModal(type) {
    const modal = document.getElementById(type + 'Modal');
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(type) {
    const modal = document.getElementById(type + 'Modal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
        clearErrors();
    }
}

function switchModal(from, to) {
    closeModal(from);
    setTimeout(() => openModal(to), 150);
}

function clearErrors() {
    document.querySelectorAll('.auth-error').forEach(el => {
        el.style.display = 'none';
        el.textContent = '';
    });
}

function showError(type, message) {
    const errorEl = document.getElementById(type + 'Error');
    if (errorEl) {
        errorEl.textContent = message;
        errorEl.style.display = 'block';
    }
}

function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const toggle = input.parentElement.querySelector('.password-toggle i');
    
    if (input.type === 'password') {
        input.type = 'text';
        toggle.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        toggle.className = 'fas fa-eye';
    }
}

async function handleLogin(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const submitBtn = form.querySelector('.btn-primary');
    const btnText = submitBtn.querySelector('.btn-text');
    const btnLoading = submitBtn.querySelector('.btn-loading');
    
    submitBtn.disabled = true;
    btnText.style.display = 'none';
    btnLoading.style.display = 'block';
    clearErrors();
    
    try {
        const response = await fetch('auth/login-process.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            setTimeout(() => {
                window.location.href = result.redirect || 'dashboard.php';
            }, 500);
        } else {
            showError('login', result.message);
        }
    } catch (error) {
        showError('login', 'An error occurred. Please try again.');
    } finally {
        submitBtn.disabled = false;
        btnText.style.display = 'block';
        btnLoading.style.display = 'none';
    }
}

async function handleSignup(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const submitBtn = form.querySelector('.btn-primary');
    const btnText = submitBtn.querySelector('.btn-text');
    const btnLoading = submitBtn.querySelector('.btn-loading');
    
    submitBtn.disabled = true;
    btnText.style.display = 'none';
    btnLoading.style.display = 'block';
    clearErrors();
    
    try {
        const response = await fetch('auth/register-process.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            setTimeout(() => {
                switchModal('signup', 'login');
            }, 1000);
        } else {
            showError('signup', result.message);
        }
    } catch (error) {
        showError('signup', 'An error occurred. Please try again.');
    } finally {
        submitBtn.disabled = false;
        btnText.style.display = 'block';
        btnLoading.style.display = 'none';
    }
}

function loginWithGoogle() {
    alert('Google login integration coming soon!');
}

function registerWithGoogle() {
    loginWithGoogle();
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.auth-modal.active').forEach(modal => {
            modal.classList.remove('active');
        });
        document.body.style.overflow = '';
    }
});
</script>