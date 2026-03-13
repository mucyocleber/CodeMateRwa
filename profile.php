<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$db = new Database();
$db->query('SELECT * FROM users WHERE id = :id');
$db->bind(':id', $_SESSION['user_id']);
$user = $db->single();

if (!$user) {
    header('Location: index.php');
    exit;
}

$page_title = 'My Profile';
include 'includes/header.php';
?>

<div class="profile-container">
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="profile-cover">
            <div class="profile-avatar-section">
                <div class="profile-avatar">
                    <?php if(isset($user['avatar']) && $user['avatar']): ?>
                        <img src="<?php echo htmlspecialchars($user['avatar']); ?>" alt="Profile" id="avatarImage" onclick="viewAvatar()">
                    <?php else: ?>
                        <i class="fas fa-user"></i>
                    <?php endif; ?>
                    <div class="avatar-overlay" onclick="changeAvatar()">
                        <i class="fas fa-camera"></i>
                    </div>
                </div>
                <div class="profile-info">
                    <h1 class="profile-name"><?php echo htmlspecialchars($user['full_name']); ?></h1>
                    <p class="profile-username">@<?php echo htmlspecialchars($user['username']); ?></p>
                    <p class="profile-bio"><?php echo htmlspecialchars($user['bio'] ?? 'No bio available'); ?></p>
                </div>
            </div>
            <div class="profile-actions">
                <button class="btn-edit" onclick="toggleEditMode()">
                    <i class="fas fa-edit"></i>
                    <span id="editBtnText">Edit Profile</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="profile-content">
        <!-- Personal Information -->
        <div class="profile-card">
            <div class="card-header">
                <h3><i class="fas fa-user"></i> Personal Information</h3>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <label>Full Name</label>
                        <div class="info-display">
                            <span class="display-value"><?php echo htmlspecialchars($user['full_name']); ?></span>
                            <input type="text" class="edit-input" value="<?php echo htmlspecialchars($user['full_name']); ?>" name="full_name" style="display: none;">
                        </div>
                    </div>
                    <div class="info-item">
                        <label>Email</label>
                        <div class="info-display">
                            <span class="display-value"><?php echo htmlspecialchars($user['email']); ?></span>
                            <input type="email" class="edit-input" value="<?php echo htmlspecialchars($user['email']); ?>" name="email" style="display: none;">
                        </div>
                    </div>
                    <div class="info-item">
                        <label>Phone</label>
                        <div class="info-display">
                            <span class="display-value"><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></span>
                            <input type="tel" class="edit-input" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" name="phone" style="display: none;">
                        </div>
                    </div>
                    <div class="info-item">
                        <label>Location</label>
                        <div class="info-display">
                            <span class="display-value"><?php echo htmlspecialchars($user['location'] ?? 'Not provided'); ?></span>
                            <input type="text" class="edit-input" value="<?php echo htmlspecialchars($user['location'] ?? ''); ?>" name="location" style="display: none;">
                        </div>
                    </div>
                    <div class="info-item full-width">
                        <label>Bio</label>
                        <div class="info-display">
                            <span class="display-value"><?php echo htmlspecialchars($user['bio'] ?? 'Tell us about yourself...'); ?></span>
                            <textarea class="edit-input" name="bio" rows="3" style="display: none;"><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Professional Details -->
        <div class="profile-card">
            <div class="card-header">
                <h3><i class="fas fa-briefcase"></i> Professional Details</h3>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <label>Experience Level</label>
                        <div class="info-display">
                            <span class="display-value"><?php echo ucfirst($user['experience_level'] ?? 'Not specified'); ?></span>
                            <select class="edit-input" name="experience_level" style="display: none;">
                                <option value="beginner" <?php echo ($user['experience_level'] ?? '') == 'beginner' ? 'selected' : ''; ?>>Beginner</option>
                                <option value="intermediate" <?php echo ($user['experience_level'] ?? '') == 'intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                                <option value="advanced" <?php echo ($user['experience_level'] ?? '') == 'advanced' ? 'selected' : ''; ?>>Advanced</option>
                                <option value="expert" <?php echo ($user['experience_level'] ?? '') == 'expert' ? 'selected' : ''; ?>>Expert</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Links -->
        <div class="profile-card">
            <div class="card-header">
                <h3><i class="fas fa-link"></i> Social Links</h3>
            </div>
            <div class="card-body">
                <div class="social-links">
                    <div class="social-item">
                        <div class="social-icon github">
                            <i class="fab fa-github"></i>
                        </div>
                        <div class="social-info">
                            <label>GitHub</label>
                            <div class="info-display">
                                <span class="display-value">
                                    <?php if($user['github_url'] ?? ''): ?>
                                        <a href="<?php echo htmlspecialchars($user['github_url']); ?>" target="_blank"><?php echo htmlspecialchars($user['github_url']); ?></a>
                                    <?php else: ?>
                                        Not connected
                                    <?php endif; ?>
                                </span>
                                <input type="url" class="edit-input" value="<?php echo htmlspecialchars($user['github_url'] ?? ''); ?>" name="github_url" placeholder="https://github.com/username" style="display: none;">
                            </div>
                        </div>
                    </div>
                    <div class="social-item">
                        <div class="social-icon linkedin">
                            <i class="fab fa-linkedin"></i>
                        </div>
                        <div class="social-info">
                            <label>LinkedIn</label>
                            <div class="info-display">
                                <span class="display-value">
                                    <?php if($user['linkedin_url'] ?? ''): ?>
                                        <a href="<?php echo htmlspecialchars($user['linkedin_url']); ?>" target="_blank"><?php echo htmlspecialchars($user['linkedin_url']); ?></a>
                                    <?php else: ?>
                                        Not connected
                                    <?php endif; ?>
                                </span>
                                <input type="url" class="edit-input" value="<?php echo htmlspecialchars($user['linkedin_url'] ?? ''); ?>" name="linkedin_url" placeholder="https://linkedin.com/in/username" style="display: none;">
                            </div>
                        </div>
                    </div>
                    <div class="social-item">
                        <div class="social-icon website">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div class="social-info">
                            <label>Website</label>
                            <div class="info-display">
                                <span class="display-value">
                                    <?php if($user['website_url'] ?? ''): ?>
                                        <a href="<?php echo htmlspecialchars($user['website_url']); ?>" target="_blank"><?php echo htmlspecialchars($user['website_url']); ?></a>
                                    <?php else: ?>
                                        Not provided
                                    <?php endif; ?>
                                </span>
                                <input type="url" class="edit-input" value="<?php echo htmlspecialchars($user['website_url'] ?? ''); ?>" name="website_url" placeholder="https://yourwebsite.com" style="display: none;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Statistics -->
        <div class="profile-card">
            <div class="card-header">
                <h3><i class="fas fa-chart-bar"></i> Account Statistics</h3>
            </div>
            <div class="card-body">
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></span>
                            <span class="stat-label">Member Since</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value"><?php echo isset($user['updated_at']) ? date('M j, Y', strtotime($user['updated_at'])) : 'Never'; ?></span>
                            <span class="stat-label">Last Updated</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value status-badge status-active"><?php echo ucfirst($user['status']); ?></span>
                            <span class="stat-label">Account Status</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-user-tag"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value"><?php echo ucfirst($user['role']); ?></span>
                            <span class="stat-label">Role</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Mode Actions -->
    <div class="edit-actions" id="editActions" style="display: none;">
        <button class="btn-save" onclick="saveProfile()">
            <i class="fas fa-save"></i>
            <span id="saveBtnText">Save Changes</span>
            <span id="saveBtnLoading" style="display: none;"><i class="fas fa-spinner fa-spin"></i></span>
        </button>
        <button class="btn-cancel" onclick="cancelEdit()">
            <i class="fas fa-times"></i>
            Cancel
        </button>
    </div>
</div>

<!-- Success/Error Popup -->
<div id="messagePopup" class="popup-overlay">
    <div class="popup-content">
        <div class="popup-icon">
            <i id="popupIcon" class="fas"></i>
        </div>
        <h3 id="popupTitle"></h3>
        <p id="popupMessage"></p>
        <button id="closePopup" class="popup-btn">Got it!</button>
    </div>
</div>

<!-- Avatar Upload Input -->
<input type="file" id="avatarInput" accept="image/*" style="display: none;" onchange="showCropModal()">

<!-- Avatar View Modal -->
<div id="avatarViewModal" class="popup-overlay">
    <div class="popup-content avatar-view">
        <button class="popup-close" onclick="closeAvatarView()">
            <i class="fas fa-times"></i>
        </button>
        <img id="avatarViewImage" src="" alt="Profile Picture">
    </div>
</div>

<!-- Avatar Crop Modal -->
<div id="avatarCropModal" class="popup-overlay">
    <div class="popup-content crop-modal">
        <div class="crop-header">
            <h3>Edit Profile Picture</h3>
            <button class="popup-close" onclick="closeCropModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="crop-container">
            <div class="crop-area">
                <img id="cropImage" src="" alt="Crop">
                <div class="crop-overlay">
                    <div class="crop-box" id="cropBox">
                        <div class="crop-handle nw"></div>
                        <div class="crop-handle ne"></div>
                        <div class="crop-handle sw"></div>
                        <div class="crop-handle se"></div>
                    </div>
                </div>
            </div>
            <div class="crop-preview">
                <div class="preview-circle">
                    <canvas id="previewCanvas" width="150" height="150"></canvas>
                </div>
                <p>Preview</p>
            </div>
        </div>
        <div class="crop-controls">
            <div class="control-group">
                <label>Zoom: <span id="zoomValue">100%</span></label>
                <input type="range" id="zoomSlider" min="50" max="300" value="100">
            </div>
            <div class="control-buttons">
                <button class="control-btn" onclick="rotateImage(-90)"><i class="fas fa-undo"></i></button>
                <button class="control-btn" onclick="rotateImage(90)"><i class="fas fa-redo"></i></button>
                <button class="control-btn" onclick="resetCrop()"><i class="fas fa-refresh"></i></button>
            </div>
        </div>
        <div class="crop-actions">
            <button class="btn-cancel" onclick="closeCropModal()">Cancel</button>
            <button class="btn-save" onclick="saveCroppedAvatar()">Save</button>
        </div>
    </div>
</div>

<style>
body {
    background: #f8fafc;
    transition: all 0.3s ease;
}

body.dark {
    background: #0f172a;
}

.profile-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    margin-bottom: 24px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

body.dark .profile-header {
    background: #1e293b;
    border-color: #334155;
}

.profile-cover {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    padding: 40px;
    position: relative;
}

.profile-avatar-section {
    display: flex;
    align-items: center;
    gap: 24px;
    margin-bottom: 20px;
}

.profile-avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 4px solid rgba(255, 255, 255, 0.2);
    overflow: hidden;
    background: rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    cursor: pointer;
    transition: all 0.3s ease;
}

.profile-avatar:hover {
    transform: scale(1.05);
}

.profile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-avatar i {
    font-size: 48px;
    color: rgba(255, 255, 255, 0.8);
}

.avatar-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.3s ease;
    border-radius: 50%;
}

.profile-avatar:hover .avatar-overlay {
    opacity: 1;
}

.avatar-overlay i {
    font-size: 24px;
    color: white;
}

.profile-info {
    flex: 1;
    color: white;
}

.profile-name {
    font-size: 32px;
    font-weight: 700;
    margin: 0 0 8px 0;
}

.profile-username {
    font-size: 18px;
    opacity: 0.9;
    margin: 0 0 12px 0;
}

.profile-bio {
    font-size: 16px;
    opacity: 0.8;
    margin: 0;
    line-height: 1.5;
}

.profile-actions {
    display: flex;
    gap: 12px;
}

.btn-edit, .btn-settings {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 12px 20px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.btn-edit:hover, .btn-settings:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-2px);
}

.profile-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 24px;
}

.profile-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

body.dark .profile-card {
    background: #1e293b;
    border-color: #334155;
}

.card-header {
    background: #f8fafc;
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
}

body.dark .card-header {
    background: #334155;
    border-bottom-color: #475569;
}

.card-header h3 {
    font-size: 18px;
    font-weight: 700;
    color: #1f2937;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

body.dark .card-header h3 {
    color: #f1f5f9;
}

.card-body {
    padding: 24px;
}

.info-grid {
    display: grid;
    gap: 20px;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.info-item.full-width {
    grid-column: 1 / -1;
}

.info-item label {
    font-weight: 600;
    color: #374151;
    font-size: 14px;
}

body.dark .info-item label {
    color: #94a3b8;
}

.info-display {
    position: relative;
}

.display-value {
    color: #1f2937;
    font-weight: 500;
    display: block;
    padding: 12px 0;
}

body.dark .display-value {
    color: #f1f5f9;
}

.display-value a {
    color: #3b82f6;
    text-decoration: none;
}

.display-value a:hover {
    text-decoration: underline;
}

.edit-input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 16px;
    transition: all 0.2s ease;
    background: #ffffff;
}

.edit-input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

body.dark .edit-input {
    background: #334155;
    border-color: #475569;
    color: #f1f5f9;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    display: inline-block;
}

.status-active {
    background: #d1fae5;
    color: #065f46;
}

.status-available {
    background: #d1fae5;
    color: #065f46;
}

.status-unavailable {
    background: #fee2e2;
    color: #991b1b;
}

body.dark .status-active {
    background: #064e3b;
    color: #6ee7b7;
}

body.dark .status-available {
    background: #064e3b;
    color: #6ee7b7;
}

body.dark .status-unavailable {
    background: #7f1d1d;
    color: #fca5a5;
}

.social-links {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.social-item {
    display: flex;
    align-items: center;
    gap: 16px;
}

.social-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: white;
}

.social-icon.github {
    background: #333;
}

.social-icon.linkedin {
    background: #0077b5;
}

.social-icon.website {
    background: #3b82f6;
}

.social-info {
    flex: 1;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px;
    background: #f8fafc;
    border-radius: 12px;
}

body.dark .stat-item {
    background: #334155;
}

.stat-icon {
    width: 48px;
    height: 48px;
    background: #3b82f6;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
}

.stat-info {
    display: flex;
    flex-direction: column;
}

.stat-value {
    font-weight: 700;
    color: #1f2937 !important;
    font-size: 16px;
}

body.dark .stat-value {
    color: #f1f5f9 !important;
}

.stat-label {
    font-size: 14px;
    color: #64748b !important;
}

body.dark .stat-label {
    color: #94a3b8 !important;
}

.edit-actions {
    position: fixed;
    bottom: 24px;
    right: 24px;
    display: flex;
    gap: 12px;
    z-index: 1000;
}

.btn-save, .btn-cancel {
    padding: 16px 24px;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.btn-save {
    background: #10b981;
    color: white;
}

.btn-save:hover {
    background: #059669;
    transform: translateY(-2px);
}

.btn-cancel {
    background: #ef4444;
    color: white;
}

.btn-cancel:hover {
    background: #dc2626;
    transform: translateY(-2px);
}

.checkbox-container {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

.checkbox-container input[type="checkbox"] {
    width: auto;
    margin: 0;
}

/* Popup Styles */
.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 99999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    padding: 20px;
    box-sizing: border-box;
}

.popup-overlay.show {
    opacity: 1;
    visibility: visible;
}

.popup-content {
    background: white;
    border-radius: 16px;
    padding: 32px;
    text-align: center;
    max-width: 400px;
    width: 100%;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    transform: scale(0.9) translateY(20px);
    transition: all 0.3s ease;
    position: relative;
}

.popup-overlay.show .popup-content {
    transform: scale(1) translateY(0);
}

body.dark .popup-content {
    background: #1e293b !important;
}

.popup-icon {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 28px;
    color: white;
}

.popup-icon.success {
    background: #10b981;
}

.popup-icon.error {
    background: #ef4444;
}

.popup-content h3 {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 12px;
    color: #1f2937;
}

body.dark .popup-content h3 {
    color: #f1f5f9;
}

.popup-content p {
    font-size: 15px;
    color: #64748b;
    line-height: 1.5;
    margin-bottom: 24px;
}

body.dark .popup-content p {
    color: #94a3b8;
}

.popup-btn {
    background: #3b82f6;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.popup-btn:hover {
    background: #2563eb;
}

/* Avatar View Modal */
.avatar-view {
    max-width: 500px;
    padding: 0;
    background: transparent;
    box-shadow: none;
}

.avatar-view img {
    width: 100%;
    height: auto;
    border-radius: 16px;
    max-height: 80vh;
    object-fit: contain;
}

.popup-close {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1;
}

/* Crop Modal */
.crop-modal {
    max-width: 600px;
    width: 90vw;
    padding: 0;
}

.crop-header {
    padding: 20px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.crop-header h3 {
    margin: 0;
    color: #1f2937;
    font-size: 18px;
}

.crop-container {
    display: flex;
    padding: 20px;
    gap: 20px;
}

.crop-area {
    flex: 1;
    position: relative;
    background: #f8fafc;
    border-radius: 8px;
    overflow: hidden;
    min-height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
}

#cropImage {
    max-width: 100%;
    max-height: 100%;
    display: block;
    transform-origin: center;
    transition: transform 0.1s ease;
}

.crop-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
}

.crop-box {
    position: absolute;
    border: 2px solid #3b82f6;
    background: transparent;
    cursor: move;
    min-width: 50px;
    min-height: 50px;
}

.crop-handle {
    position: absolute;
    width: 12px;
    height: 12px;
    background: #3b82f6;
    border: 2px solid white;
    border-radius: 50%;
}

.crop-handle.nw { top: -6px; left: -6px; cursor: nw-resize; }
.crop-handle.ne { top: -6px; right: -6px; cursor: ne-resize; }
.crop-handle.sw { bottom: -6px; left: -6px; cursor: sw-resize; }
.crop-handle.se { bottom: -6px; right: -6px; cursor: se-resize; }

.crop-preview {
    width: 180px;
    text-align: center;
}

.preview-circle {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid #e2e8f0;
    margin: 0 auto 10px;
}

#previewCanvas {
    width: 100%;
    height: 100%;
    border-radius: 50%;
}

.crop-controls {
    padding: 20px;
    border-top: 1px solid #e2e8f0;
}

.control-group {
    margin-bottom: 15px;
}

.control-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #374151;
}

#zoomSlider {
    width: 100%;
}

.control-buttons {
    display: flex;
    gap: 10px;
    justify-content: center;
}

.control-btn {
    width: 40px;
    height: 40px;
    border: 1px solid #d1d5db;
    background: white;
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.control-btn:hover {
    background: #f3f4f6;
    border-color: #9ca3af;
}

.crop-actions {
    padding: 20px;
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    border-top: 1px solid #e2e8f0;
}

@media (max-width: 640px) {
    .crop-container {
        flex-direction: column;
    }
    
    .crop-preview {
        width: 100%;
    }
    
    .preview-circle {
        width: 120px;
        height: 120px;
    }
}

@media (max-width: 768px) {
    .profile-content {
        grid-template-columns: 1fr;
    }
    
    .profile-avatar-section {
        flex-direction: column;
        text-align: center;
        gap: 16px;
    }
    
    .profile-actions {
        justify-content: center;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .social-item {
        flex-wrap: wrap;
        gap: 12px;
    }
    
    .social-info {
        min-width: 0;
        flex: 1;
    }
    
    .social-info .display-value,
    .social-info .edit-input {
        word-break: break-all;
        overflow-wrap: break-word;
    }
    
    .edit-actions {
        position: static;
        justify-content: center;
        margin-top: 24px;
    }
}
</style>

<script>
let isEditMode = false;
let originalValues = {};

// Popup functionality
const popup = document.getElementById('messagePopup');
const popupIcon = document.getElementById('popupIcon');
const popupTitle = document.getElementById('popupTitle');
const popupMessage = document.getElementById('popupMessage');
const closePopup = document.getElementById('closePopup');

function showPopup(type, title, message) {
    popupIcon.className = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-triangle';
    popupIcon.parentElement.className = `popup-icon ${type}`;
    popupTitle.textContent = title;
    popupMessage.textContent = message;
    
    popup.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function hidePopup() {
    popup.classList.remove('show');
    document.body.style.overflow = '';
}

closePopup.addEventListener('click', hidePopup);
popup.addEventListener('click', (e) => {
    if (e.target === popup) hidePopup();
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && popup.classList.contains('show')) {
        hidePopup();
    }
});

function toggleEditMode() {
    isEditMode = !isEditMode;
    const editBtnText = document.getElementById('editBtnText');
    const editActions = document.getElementById('editActions');
    const displayValues = document.querySelectorAll('.display-value');
    const editInputs = document.querySelectorAll('.edit-input');
    
    if (isEditMode) {
        // Store original values
        editInputs.forEach(input => {
            originalValues[input.name] = input.value;
        });
        
        editBtnText.textContent = 'Cancel Edit';
        editActions.style.display = 'flex';
        
        displayValues.forEach(el => el.style.display = 'none');
        editInputs.forEach(el => el.style.display = 'block');
    } else {
        editBtnText.textContent = 'Edit Profile';
        editActions.style.display = 'none';
        
        displayValues.forEach(el => el.style.display = 'block');
        editInputs.forEach(el => el.style.display = 'none');
    }
}

function cancelEdit() {
    // Restore original values
    const editInputs = document.querySelectorAll('.edit-input');
    editInputs.forEach(input => {
        if (originalValues[input.name] !== undefined) {
            if (input.type === 'checkbox') {
                input.checked = originalValues[input.name] === '1';
            } else {
                input.value = originalValues[input.name];
            }
        }
    });
    
    toggleEditMode();
}

async function saveProfile() {
    const saveBtnText = document.getElementById('saveBtnText');
    const saveBtnLoading = document.getElementById('saveBtnLoading');
    
    saveBtnText.style.display = 'none';
    saveBtnLoading.style.display = 'inline-block';
    
    const formData = new FormData();
    const editInputs = document.querySelectorAll('.edit-input');
    
    editInputs.forEach(input => {
        if (input.type === 'checkbox') {
            formData.append(input.name, input.checked ? '1' : '0');
        } else {
            formData.append(input.name, input.value);
        }
    });
    
    try {
        const response = await fetch('auth/update-profile.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Update display values first
            editInputs.forEach(input => {
                const displayValue = input.parentElement.querySelector('.display-value');
                if (displayValue && input.type !== 'checkbox') {
                    if (input.name === 'hourly_rate') {
                        displayValue.textContent = '$' + parseFloat(input.value || 0).toFixed(2);
                    } else if (input.name.includes('_url') && input.value) {
                        displayValue.innerHTML = `<a href="${input.value}" target="_blank">${input.value}</a>`;
                    } else {
                        displayValue.textContent = input.value || 'Not provided';
                    }
                } else if (input.type === 'checkbox') {
                    const badge = input.parentElement.parentElement.querySelector('.status-badge');
                    if (badge) {
                        badge.textContent = input.checked ? 'Available' : 'Not Available';
                        badge.className = input.checked ? 'status-badge status-available' : 'status-badge status-unavailable';
                    }
                }
            });
            
            // Update profile header
            const nameInput = document.querySelector('input[name="full_name"]');
            const bioInput = document.querySelector('textarea[name="bio"]');
            if (nameInput) {
                document.querySelector('.profile-name').textContent = nameInput.value;
            }
            if (bioInput) {
                document.querySelector('.profile-bio').textContent = bioInput.value || 'No bio available';
            }
            
            toggleEditMode();
            showPopup('success', 'Profile Updated!', 'Your profile has been successfully updated.');
        } else {
            showPopup('error', 'Update Failed', result.message || 'An error occurred while updating your profile.');
        }
    } catch (error) {
        showPopup('error', 'Connection Error', 'Unable to connect to the server. Please try again.');
    } finally {
        saveBtnText.style.display = 'inline-block';
        saveBtnLoading.style.display = 'none';
    }
}

function changeAvatar() {
    document.getElementById('avatarInput').click();
}

function viewAvatar() {
    const avatarImg = document.getElementById('avatarImage');
    if (avatarImg && avatarImg.src) {
        document.getElementById('avatarViewImage').src = avatarImg.src;
        document.getElementById('avatarViewModal').classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

function closeAvatarView() {
    document.getElementById('avatarViewModal').classList.remove('show');
    document.body.style.overflow = '';
}

let cropEditor = {
    image: null,
    scale: 100,
    rotation: 0,
    cropBox: { x: 50, y: 50, width: 200, height: 200 },
    isDragging: false,
    isResizing: false,
    dragStart: { x: 0, y: 0 },
    resizeHandle: null
};

function showCropModal() {
    const fileInput = document.getElementById('avatarInput');
    const file = fileInput.files[0];
    
    if (!file) return;
    
    if (!file.type.startsWith('image/')) {
        showPopup('error', 'Invalid File', 'Please select a valid image file.');
        return;
    }
    
    if (file.size > 5 * 1024 * 1024) {
        showPopup('error', 'File Too Large', 'Please select an image smaller than 5MB.');
        return;
    }
    
    const reader = new FileReader();
    reader.onload = function(e) {
        cropEditor.image = new Image();
        cropEditor.image.onload = function() {
            initCropEditor();
            document.getElementById('avatarCropModal').classList.add('show');
            document.body.style.overflow = 'hidden';
        };
        cropEditor.image.src = e.target.result;
    };
    reader.readAsDataURL(file);
}

function initCropEditor() {
    const cropImage = document.getElementById('cropImage');
    const cropBox = document.getElementById('cropBox');
    const zoomSlider = document.getElementById('zoomSlider');
    const zoomValue = document.getElementById('zoomValue');
    
    cropImage.src = cropEditor.image.src;
    
    // Reset values
    cropEditor.scale = 100;
    cropEditor.rotation = 0;
    
    // Setup zoom
    zoomSlider.value = 100;
    zoomValue.textContent = '100%';
    
    zoomSlider.oninput = function() {
        cropEditor.scale = parseInt(this.value);
        zoomValue.textContent = this.value + '%';
        updateImageTransform();
        updatePreview();
    };
    
    // Position crop box in center
    setTimeout(() => {
        const cropArea = document.querySelector('.crop-area');
        const rect = cropArea.getBoundingClientRect();
        cropEditor.cropBox = {
            x: rect.width / 2 - 100,
            y: rect.height / 2 - 100,
            width: 200,
            height: 200
        };
        updateCropBox();
        updatePreview();
    }, 100);
    
    // Setup events
    setupCropEvents();
}

function setupCropEvents() {
    const cropBox = document.getElementById('cropBox');
    const handles = cropBox.querySelectorAll('.crop-handle');
    
    // Crop box drag
    cropBox.addEventListener('mousedown', startDrag);
    cropBox.addEventListener('touchstart', startDrag);
    
    // Handle resize
    handles.forEach(handle => {
        handle.addEventListener('mousedown', startResize);
        handle.addEventListener('touchstart', startResize);
    });
    
    // Global events
    document.addEventListener('mousemove', handleMove);
    document.addEventListener('mouseup', endDrag);
    document.addEventListener('touchmove', handleMove);
    document.addEventListener('touchend', endDrag);
}

function startDrag(e) {
    if (e.target.classList.contains('crop-handle')) return;
    e.preventDefault();
    cropEditor.isDragging = true;
    const clientX = e.clientX || e.touches[0].clientX;
    const clientY = e.clientY || e.touches[0].clientY;
    cropEditor.dragStart = { x: clientX - cropEditor.cropBox.x, y: clientY - cropEditor.cropBox.y };
}

function startResize(e) {
    e.preventDefault();
    e.stopPropagation();
    cropEditor.isResizing = true;
    cropEditor.resizeHandle = e.target.className.split(' ')[1];
    const clientX = e.clientX || e.touches[0].clientX;
    const clientY = e.clientY || e.touches[0].clientY;
    cropEditor.dragStart = { x: clientX, y: clientY };
}

function handleMove(e) {
    if (!cropEditor.isDragging && !cropEditor.isResizing) return;
    e.preventDefault();
    
    const clientX = e.clientX || e.touches[0].clientX;
    const clientY = e.clientY || e.touches[0].clientY;
    
    if (cropEditor.isDragging) {
        cropEditor.cropBox.x = clientX - cropEditor.dragStart.x;
        cropEditor.cropBox.y = clientY - cropEditor.dragStart.y;
    } else if (cropEditor.isResizing) {
        const deltaX = clientX - cropEditor.dragStart.x;
        const deltaY = clientY - cropEditor.dragStart.y;
        
        switch (cropEditor.resizeHandle) {
            case 'nw':
                cropEditor.cropBox.width -= deltaX;
                cropEditor.cropBox.height -= deltaY;
                cropEditor.cropBox.x += deltaX;
                cropEditor.cropBox.y += deltaY;
                break;
            case 'ne':
                cropEditor.cropBox.width += deltaX;
                cropEditor.cropBox.height -= deltaY;
                cropEditor.cropBox.y += deltaY;
                break;
            case 'sw':
                cropEditor.cropBox.width -= deltaX;
                cropEditor.cropBox.height += deltaY;
                cropEditor.cropBox.x += deltaX;
                break;
            case 'se':
                cropEditor.cropBox.width += deltaX;
                cropEditor.cropBox.height += deltaY;
                break;
        }
        
        // Maintain minimum size
        cropEditor.cropBox.width = Math.max(50, cropEditor.cropBox.width);
        cropEditor.cropBox.height = Math.max(50, cropEditor.cropBox.height);
        
        cropEditor.dragStart = { x: clientX, y: clientY };
    }
    
    updateCropBox();
    updatePreview();
}

function endDrag() {
    cropEditor.isDragging = false;
    cropEditor.isResizing = false;
    cropEditor.resizeHandle = null;
}

function updateCropBox() {
    const cropBox = document.getElementById('cropBox');
    cropBox.style.left = cropEditor.cropBox.x + 'px';
    cropBox.style.top = cropEditor.cropBox.y + 'px';
    cropBox.style.width = cropEditor.cropBox.width + 'px';
    cropBox.style.height = cropEditor.cropBox.height + 'px';
}

function updateImageTransform() {
    const cropImage = document.getElementById('cropImage');
    const scale = cropEditor.scale / 100;
    cropImage.style.transform = `scale(${scale}) rotate(${cropEditor.rotation}deg)`;
}

function updatePreview() {
    const canvas = document.getElementById('previewCanvas');
    const ctx = canvas.getContext('2d');
    const img = cropEditor.image;
    
    if (!img) return;
    
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    // Calculate crop area relative to image
    const cropImage = document.getElementById('cropImage');
    const imageRect = cropImage.getBoundingClientRect();
    const cropArea = document.querySelector('.crop-area');
    const areaRect = cropArea.getBoundingClientRect();
    
    const scaleX = img.naturalWidth / imageRect.width;
    const scaleY = img.naturalHeight / imageRect.height;
    
    const sourceX = (cropEditor.cropBox.x - (areaRect.width - imageRect.width) / 2) * scaleX;
    const sourceY = (cropEditor.cropBox.y - (areaRect.height - imageRect.height) / 2) * scaleY;
    const sourceWidth = cropEditor.cropBox.width * scaleX;
    const sourceHeight = cropEditor.cropBox.height * scaleY;
    
    ctx.drawImage(img, sourceX, sourceY, sourceWidth, sourceHeight, 0, 0, canvas.width, canvas.height);
}

function rotateImage(degrees) {
    cropEditor.rotation += degrees;
    updateImageTransform();
    updatePreview();
}

function resetCrop() {
    cropEditor.scale = 100;
    cropEditor.rotation = 0;
    
    document.getElementById('zoomSlider').value = 100;
    document.getElementById('zoomValue').textContent = '100%';
    
    updateImageTransform();
    
    // Reset crop box
    const cropArea = document.querySelector('.crop-area');
    const rect = cropArea.getBoundingClientRect();
    cropEditor.cropBox = {
        x: rect.width / 2 - 100,
        y: rect.height / 2 - 100,
        width: 200,
        height: 200
    };
    updateCropBox();
    updatePreview();
}

async function saveCroppedAvatar() {
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    canvas.width = 300;
    canvas.height = 300;
    
    const img = cropEditor.image;
    const cropImage = document.getElementById('cropImage');
    const imageRect = cropImage.getBoundingClientRect();
    const cropArea = document.querySelector('.crop-area');
    const areaRect = cropArea.getBoundingClientRect();
    
    const scaleX = img.naturalWidth / imageRect.width;
    const scaleY = img.naturalHeight / imageRect.height;
    
    const sourceX = (cropEditor.cropBox.x - (areaRect.width - imageRect.width) / 2) * scaleX;
    const sourceY = (cropEditor.cropBox.y - (areaRect.height - imageRect.height) / 2) * scaleY;
    const sourceWidth = cropEditor.cropBox.width * scaleX;
    const sourceHeight = cropEditor.cropBox.height * scaleY;
    
    ctx.drawImage(img, sourceX, sourceY, sourceWidth, sourceHeight, 0, 0, canvas.width, canvas.height);
    
    canvas.toBlob(async (blob) => {
        const formData = new FormData();
        formData.append('avatar', blob, 'avatar.jpg');
        
        try {
            const response = await fetch('auth/upload-avatar.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                const avatarImg = document.getElementById('avatarImage');
                if (avatarImg) {
                    avatarImg.src = result.avatar_url + '?t=' + Date.now();
                }
                closeCropModal();
                showPopup('success', 'Avatar Updated!', 'Your profile picture has been successfully updated.');
            } else {
                showPopup('error', 'Upload Failed', result.message || 'An error occurred while uploading your avatar.');
            }
        } catch (error) {
            showPopup('error', 'Connection Error', 'Unable to connect to the server. Please try again.');
        }
    }, 'image/jpeg', 0.9);
}

function closeCropModal() {
    document.getElementById('avatarCropModal').classList.remove('show');
    document.body.style.overflow = '';
}
</script>

<?php include 'includes/footer.php'; ?>