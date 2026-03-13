<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Edit Project';
$project_id = $_GET['id'] ?? 0;

if (!$project_id) {
    header('Location: ./');
    exit;
}

$db = new Database();

// Get project data
$db->query('SELECT * FROM portfolio_projects WHERE id = :id');
$db->bind(':id', $project_id);
$project = $db->single();

if (!$project) {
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

<div class="main-content">
    <div class="content-area">
        <div class="form-header">
            <div>
                <h2>Edit Project</h2>
                <p>Update project information</p>
            </div>
            <a href="./" class="back-btn">← Back to Projects</a>
        </div>

        <!-- Step Progress -->
        <div class="step-progress">
            <div class="step active" data-step="1">1</div>
            <div class="step" data-step="2">2</div>
            <div class="step" data-step="3">3</div>
            <div class="step" data-step="4">4</div>
        </div>

        <div class="form-container">
            <form id="editProjectForm" class="project-form" enctype="multipart/form-data">
                <input type="hidden" name="project_id" value="<?php echo $project['id']; ?>">
                
                <!-- Step 1: Basic Info -->
                <div class="step-content active" data-step="1">
                    <div class="step-header">
                        <h3>📋 Basic Information</h3>
                        <p>Update your project details</p>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="title">Project Title *</label>
                            <input type="text" id="title" name="title" maxlength="200" value="<?php echo htmlspecialchars($project['title']); ?>" required>
                            <span class="form-error" id="title-error"></span>
                        </div>
                        
                        <div class="form-group">
                            <label for="project_type">Project Type *</label>
                            <select id="project_type" name="project_type" required>
                                <option value="">Select Project Type</option>
                                <optgroup label="Development">
                                    <option value="web_app" <?php echo $project['project_type'] == 'web_app' ? 'selected' : ''; ?>>🌐 Web Application</option>
                                    <option value="mobile_app" <?php echo $project['project_type'] == 'mobile_app' ? 'selected' : ''; ?>>📱 Mobile Application</option>
                                    <option value="desktop_app" <?php echo $project['project_type'] == 'desktop_app' ? 'selected' : ''; ?>>💻 Desktop Application</option>
                                    <option value="api" <?php echo $project['project_type'] == 'api' ? 'selected' : ''; ?>>🔌 API/Backend Service</option>
                                    <option value="microservice" <?php echo $project['project_type'] == 'microservice' ? 'selected' : ''; ?>>⚡ Microservice</option>
                                    <option value="saas" <?php echo $project['project_type'] == 'saas' ? 'selected' : ''; ?>>☁️ SaaS Platform</option>
                                    <option value="ecommerce" <?php echo $project['project_type'] == 'ecommerce' ? 'selected' : ''; ?>>🛒 E-commerce</option>
                                </optgroup>
                                <optgroup label="Design & UI/UX">
                                    <option value="ui_design" <?php echo $project['project_type'] == 'ui_design' ? 'selected' : ''; ?>>🎨 UI/UX Design</option>
                                    <option value="branding" <?php echo $project['project_type'] == 'branding' ? 'selected' : ''; ?>>🏷️ Branding & Identity</option>
                                    <option value="prototype" <?php echo $project['project_type'] == 'prototype' ? 'selected' : ''; ?>>🔧 Prototype</option>
                                    <option value="wireframe" <?php echo $project['project_type'] == 'wireframe' ? 'selected' : ''; ?>>📐 Wireframe</option>
                                </optgroup>
                                <optgroup label="Services">
                                    <option value="consulting" <?php echo $project['project_type'] == 'consulting' ? 'selected' : ''; ?>>💼 Consulting</option>
                                    <option value="training" <?php echo $project['project_type'] == 'training' ? 'selected' : ''; ?>>📚 Training & Workshop</option>
                                    <option value="maintenance" <?php echo $project['project_type'] == 'maintenance' ? 'selected' : ''; ?>>🔧 Maintenance & Support</option>
                                    <option value="integration" <?php echo $project['project_type'] == 'integration' ? 'selected' : ''; ?>>🔗 System Integration</option>
                                </optgroup>
                                <optgroup label="Emerging Tech">
                                    <option value="ai_ml" <?php echo $project['project_type'] == 'ai_ml' ? 'selected' : ''; ?>>🤖 AI/ML Solution</option>
                                    <option value="blockchain" <?php echo $project['project_type'] == 'blockchain' ? 'selected' : ''; ?>>⛓️ Blockchain</option>
                                    <option value="iot" <?php echo $project['project_type'] == 'iot' ? 'selected' : ''; ?>>📡 IoT Solution</option>
                                    <option value="ar_vr" <?php echo $project['project_type'] == 'ar_vr' ? 'selected' : ''; ?>>🥽 AR/VR Experience</option>
                                </optgroup>
                            </select>
                            <span class="form-error" id="project_type-error"></span>
                        </div>
                        
                        <div class="form-group">
                            <label for="client_name">Client Name</label>
                            <input type="text" id="client_name" name="client_name" maxlength="100" value="<?php echo htmlspecialchars($project['client_name'] ?? ''); ?>">
                            <span class="form-error" id="client_name-error"></span>
                        </div>
                        
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" required>
                                <option value="">Select Status</option>
                                <optgroup label="Active">
                                    <option value="planning" <?php echo $project['status'] == 'planning' ? 'selected' : ''; ?>>📋 Planning & Design</option>
                                    <option value="ongoing" <?php echo $project['status'] == 'ongoing' ? 'selected' : ''; ?>>⚡ In Development</option>
                                    <option value="testing" <?php echo $project['status'] == 'testing' ? 'selected' : ''; ?>>🧪 Testing & QA</option>
                                    <option value="deployment" <?php echo $project['status'] == 'deployment' ? 'selected' : ''; ?>>🚀 Deployment</option>
                                </optgroup>
                                <optgroup label="Completed">
                                    <option value="completed" <?php echo $project['status'] == 'completed' ? 'selected' : ''; ?>>✅ Completed</option>
                                    <option value="maintenance" <?php echo $project['status'] == 'maintenance' ? 'selected' : ''; ?>>🔧 Maintenance Mode</option>
                                </optgroup>
                                <optgroup label="Inactive">
                                    <option value="archived" <?php echo $project['status'] == 'archived' ? 'selected' : ''; ?>>📁 Archived</option>
                                    <option value="cancelled" <?php echo $project['status'] == 'cancelled' ? 'selected' : ''; ?>>❌ Cancelled</option>
                                </optgroup>
                            </select>
                            <span class="form-error" id="status-error"></span>
                        </div>
                    </div>
                    
                    <div class="recommendations">
                        <h4>💡 Update Tips</h4>
                        <ul>
                            <li>Keep project information current and accurate</li>
                            <li>Update status to reflect current progress</li>
                            <li>Client name helps track relationships</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Step 2: Description -->
                <div class="step-content" data-step="2">
                    <div class="step-header">
                        <h3>📝 Project Description</h3>
                        <p>Update project details and technologies</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="short_description">Short Description</label>
                        <input type="text" id="short_description" name="short_description" maxlength="255" value="<?php echo htmlspecialchars($project['short_description'] ?? ''); ?>" placeholder="Brief project summary...">
                        <span class="form-error" id="short_description-error"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Full Description *</label>
                        <textarea id="description" name="description" rows="6" placeholder="Detailed project description..." required><?php echo htmlspecialchars($project['description']); ?></textarea>
                        <span class="form-error" id="description-error"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="technologies">Technologies Used *</label>
                        <input type="text" id="technologies" name="technologies" value="<?php echo htmlspecialchars($project['technologies']); ?>" placeholder="e.g., React, Node.js, MongoDB" required>
                        <span class="form-error" id="technologies-error"></span>
                    </div>
                    
                    <div class="recommendations">
                        <h4>✍️ Content Tips</h4>
                        <ul>
                            <li>Keep descriptions up-to-date with current features</li>
                            <li>Add new technologies as project evolves</li>
                            <li>Highlight recent improvements or updates</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Step 3: Media & Features -->
                <div class="step-content" data-step="3">
                    <div class="step-header">
                        <h3>📷 Media & Features</h3>
                        <p>Update project visuals and key features</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="featured_image">Featured Image</label>
                        <div class="file-upload-area" onclick="document.getElementById('featured_image').click()">
                            <div class="upload-icon">📷</div>
                            <div class="upload-text">Click to upload featured image</div>
                            <div class="upload-hint">PNG, JPG up to 10MB</div>
                        </div>
                        <input type="file" id="featured_image" name="featured_image" accept="image/*" style="display: none;">
                        <?php if ($project['featured_image']): ?>
                            <div class="current-file">Current: <?php echo $project['featured_image']; ?></div>
                        <?php endif; ?>
                        <div id="featured-preview"></div>
                        <span class="form-error" id="featured_image-error"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="gallery_images">Gallery Images</label>
                        <div class="file-upload-area" onclick="document.getElementById('gallery_images').click()">
                            <div class="upload-icon">🖼️</div>
                            <div class="upload-text">Upload multiple images</div>
                            <div class="upload-hint">Select multiple files</div>
                        </div>
                        <input type="file" id="gallery_images" name="gallery_images[]" accept="image/*" multiple style="display: none;">
                        <div id="gallery-preview"></div>
                        <span class="form-error" id="gallery_images-error"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="demo_video">Demo Video</label>
                        <div class="file-upload-area" onclick="document.getElementById('demo_video').click()">
                            <div class="upload-icon">🎥</div>
                            <div class="upload-text">Upload demo video</div>
                            <div class="upload-hint">MP4, WebM up to 100MB</div>
                        </div>
                        <input type="file" id="demo_video" name="demo_video" accept="video/*" style="display: none;">
                        <div id="video-preview"></div>
                        <span class="form-error" id="demo_video-error"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="features">Key Features</label>
                        <textarea id="features" name="features" rows="4" placeholder="List main features separated by commas..."><?php echo htmlspecialchars($project['features'] ?? ''); ?></textarea>
                        <span class="form-error" id="features-error"></span>
                    </div>
                    
                    <div class="recommendations">
                        <h4>📸 Media Guidelines</h4>
                        <ul>
                            <li>Upload new screenshots if UI has changed</li>
                            <li>Update features list with new functionality</li>
                            <li>Keep visuals current and professional</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Step 4: Links & Details -->
                <div class="step-content" data-step="4">
                    <div class="step-header">
                        <h3>🔗 Links & Final Details</h3>
                        <p>Update project links and additional information</p>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="live_url">🌐 Live Demo URL</label>
                            <input type="url" id="live_url" name="live_url" value="<?php echo htmlspecialchars($project['live_url'] ?? ''); ?>" placeholder="https://your-project.com">
                            <span class="form-error" id="live_url-error"></span>
                        </div>
                        
                        <div class="form-group">
                            <label for="github_url">💻 GitHub Repository</label>
                            <input type="url" id="github_url" name="github_url" value="<?php echo htmlspecialchars($project['github_url'] ?? ''); ?>" placeholder="https://github.com/username/repo">
                            <span class="form-error" id="github_url-error"></span>
                        </div>
                        
                        <div class="form-group">
                            <label for="project_duration">Project Duration</label>
                            <input type="text" id="project_duration" name="project_duration" maxlength="50" value="<?php echo htmlspecialchars($project['project_duration'] ?? ''); ?>" placeholder="e.g., 3 months">
                            <span class="form-error" id="project_duration-error"></span>
                        </div>
                    </div>
                    
                    <div class="recommendations">
                        <h4>🚀 Final Checklist</h4>
                        <ul>
                            <li>Verify all links are working and current</li>
                            <li>Update duration if project scope changed</li>
                            <li>Ensure all information reflects current state</li>
                        </ul>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" id="prevBtn" class="btn-secondary" style="display: none;">← Previous</button>
                    <button type="button" onclick="window.location.href='./'" class="btn-secondary">Cancel</button>
                    <button type="button" id="nextBtn" class="btn-primary">Next →</button>
                    <button type="submit" class="btn-primary" id="submitBtn" style="display: none;">
                        <span class="btn-text">Update Project</span>
                        <span class="btn-loader" style="display: none;">Updating...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modern Popup -->
<div id="messagePopup" class="modern-popup">
    <div class="popup-overlay"></div>
    <div class="popup-card">
        <div class="popup-header" id="popupHeader">
            <div class="popup-icon" id="popupIcon"></div>
            <h3 id="popupTitle"></h3>
        </div>
        <div class="popup-body">
            <p id="popupMessage"></p>
            <div id="popupDetails" class="popup-details"></div>
        </div>
        <div class="popup-footer">
            <button class="popup-btn" onclick="closePopup()">OK</button>
        </div>
    </div>
</div>

<style>
.form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e2e8f0;
}

.form-header h2 {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0.25rem;
}

.form-header p {
    color: #64748b;
    font-size: 0.875rem;
}

.back-btn {
    background: #f1f5f9;
    color: #475569;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s;
}

.back-btn:hover {
    background: #e2e8f0;
    color: #334155;
}

.form-container {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    padding: 2rem;
    max-width: 1000px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    font-weight: 600;
    color: #374151;
    font-size: 0.875rem;
}

.form-group input,
.form-group select,
.form-group textarea {
    padding: 0.875rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 0.875rem;
    transition: all 0.2s;
    background: #fafafa;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #f59e0b;
    background: white;
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
}

.form-error {
    color: #ef4444;
    font-size: 0.75rem;
    font-weight: 500;
    display: none;
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    padding-top: 1rem;
    border-top: 1px solid #f1f5f9;
}

.btn-secondary {
    background: #f8fafc;
    color: #64748b;
    border: 1px solid #e2e8f0;
    padding: 0.875rem 2rem;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-secondary:hover {
    background: #f1f5f9;
    color: #475569;
}

.btn-primary {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    border: none;
    padding: 0.875rem 2rem;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(245, 158, 11, 0.3);
}

.btn-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.modern-popup {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.modern-popup.show {
    opacity: 1;
}

.popup-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(4px);
}

.popup-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    max-width: 450px;
    width: 90%;
    position: relative;
    transform: scale(0.8) translateY(20px);
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    overflow: hidden;
}

.modern-popup.show .popup-card {
    transform: scale(1) translateY(0);
}

.popup-header {
    padding: 2rem 2rem 1rem;
    text-align: center;
    border-bottom: 1px solid #f1f5f9;
}

.popup-header.success {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border-bottom: none;
}

.popup-header.error {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    border-bottom: none;
}

.popup-icon {
    font-size: 3.5rem;
    margin-bottom: 1rem;
    display: block;
}

.popup-header h3 {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
}

.popup-body {
    padding: 1.5rem 2rem;
    text-align: center;
}

.popup-body p {
    font-size: 1rem;
    color: #64748b;
    margin: 0 0 1rem;
    line-height: 1.6;
}

.popup-details {
    background: #f8fafc;
    border-radius: 8px;
    padding: 1rem;
    margin-top: 1rem;
    text-align: left;
    display: none;
}

.popup-details.show {
    display: block;
}

.popup-details ul {
    margin: 0;
    padding-left: 1.5rem;
    color: #ef4444;
    font-size: 0.875rem;
}

.popup-footer {
    padding: 1rem 2rem 2rem;
    text-align: center;
}

.popup-btn {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    border: none;
    padding: 0.875rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    min-width: 120px;
}

.popup-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(245, 158, 11, 0.3);
}

.step-progress {
    display: flex;
    justify-content: center;
    margin-bottom: 2rem;
    gap: 1rem;
}

.step {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e2e8f0;
    color: #64748b;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    transition: all 0.3s;
}

.step.active {
    background: #f59e0b;
    color: white;
}

.step.completed {
    background: #10b981;
    color: white;
}

.form-container {
    background: white;
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    padding: 2rem;
    max-width: 800px;
    border: 1px solid rgba(226, 232, 240, 0.6);
}

.step-content {
    display: none;
}

.step-content.active {
    display: block;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.step-header {
    text-align: center;
    margin-bottom: 2rem;
}

.step-header h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0.5rem;
}

.step-header p {
    color: #64748b;
    font-size: 0.875rem;
}

.recommendations {
    background: #fef3c7;
    border: 1px solid #fbbf24;
    border-radius: 12px;
    padding: 1.5rem;
    margin-top: 2rem;
}

.recommendations h4 {
    color: #92400e;
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.recommendations ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.recommendations li {
    color: #78350f;
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
    padding-left: 1rem;
    position: relative;
}

.recommendations li:before {
    content: '•';
    color: #92400e;
    position: absolute;
    left: 0;
}

.preview-item {
    position: relative;
    display: inline-block;
    margin: 0.5rem;
    border-radius: 8px;
    overflow: hidden;
    border: 2px solid #e2e8f0;
}

.preview-item img,
.preview-item video {
    width: 120px;
    height: 120px;
    object-fit: cover;
    display: block;
}

.remove-btn {
    position: absolute;
    top: 5px;
    right: 5px;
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
}

.remove-btn:hover {
    background: #dc2626;
}

#gallery-preview {
    display: flex;
    flex-wrap: wrap;
    margin-top: 1rem;
}

#featured-preview,
#video-preview {
    margin-top: 1rem;
}

.current-file {
    color: #64748b;
    font-size: 0.875rem;
    margin-top: 0.5rem;
}

.file-upload-area {
    border: 2px dashed #cbd5e1;
    border-radius: 12px;
    padding: 2rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #fafafa;
    margin-bottom: 1rem;
}

.file-upload-area:hover {
    border-color: #f59e0b;
    background: #fef3c7;
}

.upload-icon {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
}

.upload-text {
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.25rem;
}

.upload-hint {
    font-size: 0.875rem;
    color: #64748b;
}

.form-group select optgroup {
    font-weight: 600;
    color: #374151;
    background: #f8fafc;
}

.form-group select option {
    padding: 0.5rem;
    font-size: 0.875rem;
}

@media (max-width: 768px) {
    .form-header {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .content-area {
        padding: 1rem !important;
    }
    
    .main-content {
        padding-bottom: 100px !important;
    }
}
</style>

<script>
let currentStep = 1;
const totalSteps = 4;

// Step navigation
document.getElementById('nextBtn').addEventListener('click', function() {
    if (validateCurrentStep()) {
        if (currentStep < totalSteps) {
            currentStep++;
            showStep(currentStep);
        }
    }
});

document.getElementById('prevBtn').addEventListener('click', function() {
    if (currentStep > 1) {
        currentStep--;
        showStep(currentStep);
    }
});

function showStep(step) {
    // Hide all steps
    document.querySelectorAll('.step-content').forEach(content => {
        content.classList.remove('active');
        content.style.display = 'none';
    });
    
    // Show current step
    const currentStepEl = document.querySelector(`.step-content[data-step="${step}"]`);
    if (currentStepEl) {
        currentStepEl.classList.add('active');
        currentStepEl.style.display = 'block';
    }
    
    // Update progress
    document.querySelectorAll('.step-progress .step').forEach((stepEl, index) => {
        stepEl.classList.remove('active', 'completed');
        if (index + 1 < step) {
            stepEl.classList.add('completed');
        } else if (index + 1 === step) {
            stepEl.classList.add('active');
        }
    });
    
    // Update buttons
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');
    
    prevBtn.style.display = step === 1 ? 'none' : 'inline-block';
    
    if (step === totalSteps) {
        nextBtn.style.display = 'none';
        submitBtn.style.display = 'inline-block';
    } else {
        nextBtn.style.display = 'inline-block';
        submitBtn.style.display = 'none';
    }
}

function validateCurrentStep() {
    const requiredFields = {
        1: ['title', 'project_type', 'status'],
        2: ['description', 'technologies'],
        3: [],
        4: []
    };
    
    const fields = requiredFields[currentStep] || [];
    let isValid = true;
    
    fields.forEach(fieldName => {
        const field = document.getElementById(fieldName);
        const errorEl = document.getElementById(fieldName + '-error');
        
        if (!field.value.trim()) {
            errorEl.textContent = 'This field is required';
            errorEl.style.display = 'block';
            isValid = false;
        } else {
            errorEl.style.display = 'none';
        }
    });
    
    return isValid;
}

document.getElementById('editProjectForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    const btnText = submitBtn.querySelector('.btn-text');
    const btnLoader = submitBtn.querySelector('.btn-loader');
    
    // Clear previous errors
    document.querySelectorAll('.form-error').forEach(error => {
        error.style.display = 'none';
        error.textContent = '';
    });
    
    // Show loading state
    submitBtn.disabled = true;
    btnText.style.display = 'none';
    btnLoader.style.display = 'inline';
    
    const formData = new FormData(this);
    
    try {
        const response = await fetch('api/edit_project.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showPopup('success', '🎉', 'Updated!', result.message);
            setTimeout(() => {
                window.location.href = './';
            }, 2000);
        } else {
            let errorDetails = '';
            if (result.errors) {
                const errorList = Object.entries(result.errors).map(([field, error]) => {
                    const errorElement = document.getElementById(field + '-error');
                    if (errorElement) {
                        errorElement.textContent = error;
                        errorElement.style.display = 'block';
                    }
                    return `<li>${field.replace('_', ' ')}: ${error}</li>`;
                }).join('');
                errorDetails = `<ul>${errorList}</ul>`;
            }
            showPopup('error', '⚠️', 'Validation Error', result.message || 'Please fix the errors below:', errorDetails);
        }
    } catch (error) {
        showPopup('error', '🔌', 'Connection Error', 'Unable to connect to server. Please check your internet connection and try again.');
    }
    
    // Reset button state
    submitBtn.disabled = false;
    btnText.style.display = 'inline';
    btnLoader.style.display = 'none';
});

function showPopup(type, icon, title, message, details = null) {
    const popup = document.getElementById('messagePopup');
    const popupHeader = document.getElementById('popupHeader');
    const popupIcon = document.getElementById('popupIcon');
    const popupTitle = document.getElementById('popupTitle');
    const popupMessage = document.getElementById('popupMessage');
    const popupDetails = document.getElementById('popupDetails');
    
    // Reset classes
    popupHeader.className = 'popup-header';
    popupDetails.className = 'popup-details';
    
    // Set content
    popupIcon.textContent = icon;
    popupTitle.textContent = title;
    popupMessage.textContent = message;
    
    // Add type class
    popupHeader.classList.add(type);
    
    // Show details if provided
    if (details) {
        popupDetails.innerHTML = details;
        popupDetails.classList.add('show');
    }
    
    popup.style.display = 'flex';
    setTimeout(() => popup.classList.add('show'), 10);
    
    if (type === 'success') {
        setTimeout(closePopup, 3000);
    }
}

function closePopup() {
    const popup = document.getElementById('messagePopup');
    popup.classList.remove('show');
    setTimeout(() => popup.style.display = 'none', 300);
}

// Fix popup overlay click
document.addEventListener('click', function(e) {
    const popup = document.getElementById('messagePopup');
    if (e.target.classList.contains('popup-overlay')) {
        closePopup();
    }
});

// File preview functionality
document.getElementById('featured_image').addEventListener('change', function(e) {
    previewFile(e.target, 'featured-preview', 'image');
});

document.getElementById('gallery_images').addEventListener('change', function(e) {
    previewMultipleFiles(e.target, 'gallery-preview', 'image');
});

document.getElementById('demo_video').addEventListener('change', function(e) {
    previewFile(e.target, 'video-preview', 'video');
});

function previewFile(input, previewId, type) {
    const preview = document.getElementById(previewId);
    const file = input.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const container = document.createElement('div');
            container.className = 'preview-item';
            
            if (type === 'image') {
                container.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <button type="button" class="remove-btn" onclick="removePreview('${previewId}', '${input.id}')">×</button>
                `;
            } else {
                container.innerHTML = `
                    <video controls>
                        <source src="${e.target.result}" type="${file.type}">
                    </video>
                    <button type="button" class="remove-btn" onclick="removePreview('${previewId}', '${input.id}')">×</button>
                `;
            }
            
            preview.innerHTML = '';
            preview.appendChild(container);
        };
        reader.readAsDataURL(file);
    }
}

function previewMultipleFiles(input, previewId, type) {
    const preview = document.getElementById(previewId);
    preview.innerHTML = '';
    
    Array.from(input.files).forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const container = document.createElement('div');
            container.className = 'preview-item';
            container.innerHTML = `
                <img src="${e.target.result}" alt="Preview">
                <button type="button" class="remove-btn" onclick="removeGalleryItem(${index}, '${input.id}')">×</button>
            `;
            preview.appendChild(container);
        };
        reader.readAsDataURL(file);
    });
}

function removePreview(previewId, inputId) {
    document.getElementById(previewId).innerHTML = '';
    document.getElementById(inputId).value = '';
}

function removeGalleryItem(index, inputId) {
    const input = document.getElementById(inputId);
    const dt = new DataTransfer();
    
    Array.from(input.files).forEach((file, i) => {
        if (i !== index) dt.items.add(file);
    });
    
    input.files = dt.files;
    previewMultipleFiles(input, 'gallery-preview', 'image');
}


</script>

<?php include '../includes/footer.php'; ?>