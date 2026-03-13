<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $location = trim($_POST['location'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $experience_level = $_POST['experience_level'] ?? 'beginner';
    $hourly_rate = $_POST['hourly_rate'] ?? null;
    $is_available_for_hire = isset($_POST['is_available_for_hire']) ? 1 : 0;
    $github_url = trim($_POST['github_url'] ?? '');
    $linkedin_url = trim($_POST['linkedin_url'] ?? '');
    $website_url = trim($_POST['website_url'] ?? '');
    
    try {
        $db = new Database();
        
        // Check what columns exist first
        $db->query('DESCRIBE users');
        $columns = $db->resultset();
        $existing_columns = array_column($columns, 'Field');
        
        // Build dynamic query based on existing columns
        $update_fields = [];
        $params = [':user_id' => $_SESSION['user_id']];
        
        if (in_array('location', $existing_columns)) {
            $update_fields[] = 'location = :location';
            $params[':location'] = $location;
        }
        if (in_array('phone', $existing_columns)) {
            $update_fields[] = 'phone = :phone';
            $params[':phone'] = $phone;
        }
        if (in_array('bio', $existing_columns)) {
            $update_fields[] = 'bio = :bio';
            $params[':bio'] = $bio;
        }
        if (in_array('experience_level', $existing_columns)) {
            $update_fields[] = 'experience_level = :experience_level';
            $params[':experience_level'] = $experience_level;
        }
        if (in_array('hourly_rate', $existing_columns)) {
            $update_fields[] = 'hourly_rate = :hourly_rate';
            $params[':hourly_rate'] = $hourly_rate;
        }
        if (in_array('is_available_for_hire', $existing_columns)) {
            $update_fields[] = 'is_available_for_hire = :is_available_for_hire';
            $params[':is_available_for_hire'] = $is_available_for_hire;
        }
        if (in_array('github_url', $existing_columns)) {
            $update_fields[] = 'github_url = :github_url';
            $params[':github_url'] = $github_url;
        }
        if (in_array('linkedin_url', $existing_columns)) {
            $update_fields[] = 'linkedin_url = :linkedin_url';
            $params[':linkedin_url'] = $linkedin_url;
        }
        if (in_array('website_url', $existing_columns)) {
            $update_fields[] = 'website_url = :website_url';
            $params[':website_url'] = $website_url;
        }
        if (in_array('profile_completed', $existing_columns)) {
            $update_fields[] = 'profile_completed = 1';
        }
        
        if (!empty($update_fields)) {
            $query = 'UPDATE users SET ' . implode(', ', $update_fields) . ' WHERE id = :user_id';
            $db->query($query);
            
            foreach ($params as $param => $value) {
                $db->bind($param, $value);
            }
            
            if ($db->execute()) {
                $success = 'Profile completed successfully!';
                header("refresh:2;url=profile.php");
            } else {
                $error = 'Failed to update profile. Please try again.';
            }
        } else {
            $error = 'No profile fields available to update.';
        }
    } catch (Exception $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Profile - CodeMateRwa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .profile-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.12);
            width: 100%;
            max-width: 800px;
            min-height: 600px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            position: relative;
        }
        
        .welcome-section {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
        }
        
        .welcome-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .profile-icon {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            font-size: 32px;
            position: relative;
            z-index: 2;
        }
        
        .welcome-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
            position: relative;
            z-index: 2;
        }
        
        .welcome-subtitle {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 32px;
            position: relative;
            z-index: 2;
        }
        
        .progress-steps {
            list-style: none;
            text-align: left;
            position: relative;
            z-index: 2;
        }
        
        .progress-steps li {
            display: flex;
            align-items: center;
            margin-bottom: 16px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .progress-steps li i {
            width: 20px;
            height: 20px;
            background: rgba(255,255,255,0.2);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 10px;
        }
        
        .form-section {
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .form-header {
            margin-bottom: 32px;
        }
        
        .form-title {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 8px;
        }
        
        .form-subtitle {
            color: #64748b;
            font-size: 14px;
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        
        .alert-success {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        
        .input-container {
            position: relative;
            background: linear-gradient(145deg, #f8fafc, #ffffff);
            border-radius: 12px;
            padding: 2px;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .input-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, #3b82f6, #06b6d4);
            border-radius: 12px;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }
        
        .input-container.focused::before {
            opacity: 1;
        }
        
        .label {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 14px;
            font-weight: 500;
            color: #9ca3af;
            transition: all 0.3s ease;
            pointer-events: none;
            background: white;
            padding: 0 6px;
            z-index: 2;
        }
        
        .label.active {
            top: 0;
            font-size: 12px;
            font-weight: 600;
            color: #3b82f6;
        }
        
        .input, .select, .textarea {
            width: 100%;
            height: 48px;
            padding: 16px 16px 8px 16px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            background: transparent;
            color: #1a1a1a;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }
        
        .textarea {
            height: 80px;
            resize: vertical;
            font-family: inherit;
        }
        
        .input:focus, .select:focus, .textarea:focus {
            outline: none;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 16px;
        }
        
        .checkbox-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #3b82f6;
        }
        
        .checkbox-group label {
            font-size: 14px;
            color: #374151;
            font-weight: 500;
        }
        
        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 32px;
        }
        
        .btn {
            flex: 1;
            height: 48px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-secondary {
            background: #f8fafc;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }
        
        .btn-secondary:hover {
            background: #f1f5f9;
            color: #475569;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(59,130,246,0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(59,130,246,0.4);
        }
        
        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .loading {
            display: none;
        }
        
        .btn-primary:disabled .loading {
            display: inline-block;
        }
        
        .btn-primary:disabled .text {
            display: none;
        }
        
        /* Profile Picture Styles */
        .profile-picture-section {
            text-align: center;
            margin-bottom: 32px;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin: 0 auto 12px;
            position: relative;
            cursor: pointer;
            overflow: visible;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .avatar-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
            border: 2px dashed #cbd5e1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: #94a3b8;
            transition: all 0.3s ease;
        }
        
        .avatar-placeholder:hover {
            background: linear-gradient(135deg, #e2e8f0, #cbd5e1);
            border-color: #94a3b8;
        }
        
        #avatarImage {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #e2e8f0;
        }
        
        .avatar-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .profile-avatar:hover .avatar-overlay {
            opacity: 1;
        }
        
        .avatar-overlay i {
            color: white;
            font-size: 20px;
        }
        
        .avatar-text {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
        }
        
        /* Crop Modal Styles */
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
        
        .crop-modal {
            max-width: 500px;
            width: 95vw;
            max-height: 90vh;
            background: white;
            border-radius: 16px;
            padding: 0;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            transform: scale(0.9) translateY(20px);
            transition: all 0.3s ease;
            overflow-y: auto;
        }
        
        .popup-overlay.show .crop-modal {
            transform: scale(1) translateY(0);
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
        
        .popup-close {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #64748b;
        }
        
        .crop-container {
            flex-direction: column;
            padding: 15px;
            gap: 15px;
        }
        
        .crop-area {
            width: 100%;
            height: 250px;
            position: relative;
            background: #f8fafc;
            border-radius: 8px;
            overflow: hidden;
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
            width: 100%;
            text-align: center;
        }
        
        .preview-circle {
            width: 100px;
            height: 100px;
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
            padding: 15px;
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
            padding: 15px;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            border-top: 1px solid #e2e8f0;
        }
        
        .btn-cancel, .btn-save {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-cancel {
            background: #ef4444;
            color: white;
        }
        
        .btn-cancel:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }
        
        .btn-save {
            background: #10b981;
            color: white;
        }
        
        .btn-save:hover {
            background: #059669;
            transform: translateY(-2px);
        }
        
        @media (max-width: 640px) {
            .crop-modal {
                width: 98vw;
                max-height: 85vh;
            }
            
            .crop-area {
                height: 200px;
            }
            
            .preview-circle {
                width: 80px;
                height: 80px;
            }
            
            .control-buttons {
                gap: 8px;
            }
            
            .control-btn {
                width: 35px;
                height: 35px;
            }
        }
        
        @media (max-width: 768px) {
            .profile-container {
                grid-template-columns: 1fr;
                max-width: 500px;
            }
            
            .welcome-section {
                order: -1;
                padding: 40px 30px;
                min-height: 250px;
            }
            
            .form-section {
                padding: 40px 30px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 16px;
            }
            
            .profile-container {
                border-radius: 12px;
            }
            
            .form-section,
            .welcome-section {
                padding: 30px 24px;
            }
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="welcome-section">
            <div class="profile-icon">
                <i class="fas fa-user-edit"></i>
            </div>
            <h2 class="welcome-title">Complete Your Profile</h2>
            <p class="welcome-subtitle">Help us personalize your CodeMateRwa experience</p>
            
            <ul class="progress-steps">
                <li>
                    <i class="fas fa-map-marker-alt"></i>
                    Add location & contact info
                </li>
                <li>
                    <i class="fas fa-chart-line"></i>
                    Set your experience level
                </li>
                <li>
                    <i class="fas fa-link"></i>
                    Connect social profiles
                </li>
                <li>
                    <i class="fas fa-rocket"></i>
                    Start your coding journey
                </li>
            </ul>
        </div>
        
        <div class="form-section">
            <div class="form-header">
                <h1 class="form-title">Profile Setup</h1>
                <p class="form-subtitle">Tell us more about yourself</p>
            </div>
            
            <!-- Profile Picture Section -->
            <div class="profile-picture-section">
                <div class="profile-avatar">
                    <div class="avatar-placeholder" id="avatarPlaceholder">
                        <i class="fas fa-user"></i>
                    </div>
                    <img id="avatarImage" src="" alt="Profile" style="display: none;">
                    <div class="avatar-overlay" onclick="changeAvatar()">
                        <i class="fas fa-camera"></i>
                    </div>
                </div>
                <p class="avatar-text">Add Profile Picture</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?> Redirecting to profile...</div>
            <?php endif; ?>
            
            <form method="POST" id="profileForm">
                <div class="form-row">
                    <div class="form-group">
                        <div class="input-container">
                            <input type="text" name="location" class="input" value="<?php echo isset($_POST['location']) ? htmlspecialchars($_POST['location']) : ''; ?>">
                            <label class="label">Location</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="input-container">
                            <input type="tel" name="phone" class="input" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                            <label class="label">Phone Number</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="input-container">
                        <textarea name="bio" class="textarea" placeholder="Tell us about yourself..."><?php echo isset($_POST['bio']) ? htmlspecialchars($_POST['bio']) : ''; ?></textarea>
                        <label class="label">Bio</label>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <div class="input-container">
                            <select name="experience_level" class="select">
                                <option value="beginner" <?php echo (isset($_POST['experience_level']) && $_POST['experience_level'] == 'beginner') ? 'selected' : ''; ?>>Beginner</option>
                                <option value="intermediate" <?php echo (isset($_POST['experience_level']) && $_POST['experience_level'] == 'intermediate') ? 'selected' : ''; ?>>Intermediate</option>
                                <option value="advanced" <?php echo (isset($_POST['experience_level']) && $_POST['experience_level'] == 'advanced') ? 'selected' : ''; ?>>Advanced</option>
                                <option value="expert" <?php echo (isset($_POST['experience_level']) && $_POST['experience_level'] == 'expert') ? 'selected' : ''; ?>>Expert</option>
                            </select>
                            <label class="label">Experience Level</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="input-container">
                        <input type="url" name="github_url" class="input" value="<?php echo isset($_POST['github_url']) ? htmlspecialchars($_POST['github_url']) : ''; ?>">
                        <label class="label">GitHub Profile URL</label>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="input-container">
                        <input type="url" name="linkedin_url" class="input" value="<?php echo isset($_POST['linkedin_url']) ? htmlspecialchars($_POST['linkedin_url']) : ''; ?>">
                        <label class="label">LinkedIn Profile URL</label>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="input-container">
                        <input type="url" name="website_url" class="input" value="<?php echo isset($_POST['website_url']) ? htmlspecialchars($_POST['website_url']) : ''; ?>">
                        <label class="label">Personal Website URL</label>
                    </div>
                </div>
                
                <div class="checkbox-group" style="display: none;">
                    <input type="checkbox" name="is_available_for_hire" id="available" value="1" <?php echo (isset($_POST['is_available_for_hire'])) ? 'checked' : ''; ?>>
                    <label for="available">Available for hire</label>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="window.location.href='dashboard.php'">
                        Skip for now
                    </button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <span class="text">Complete Profile</span>
                        <span class="loading"><i class="fas fa-spinner fa-spin"></i></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Enhanced form interactions
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.input, .select, .textarea');
            const containers = document.querySelectorAll('.input-container');
            
            inputs.forEach(function(input, index) {
                const container = containers[index];
                const label = container.querySelector('.label');
                
                // Handle focus and blur
                input.addEventListener('focus', function() {
                    container.classList.add('focused');
                    if (label) label.classList.add('active');
                });
                
                input.addEventListener('blur', function() {
                    container.classList.remove('focused');
                    if (label && !input.value) {
                        label.classList.remove('active');
                    }
                });
                
                // Check if input has value on load
                if (input.value) {
                    if (label) label.classList.add('active');
                }
            });
            
            // Form submission
            const form = document.getElementById('profileForm');
            const submitBtn = document.getElementById('submitBtn');
            
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
            });
        });
        
        // Avatar functionality
        function changeAvatar() {
            document.getElementById('avatarInput').click();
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
                alert('Please select a valid image file.');
                return;
            }
            
            if (file.size > 5 * 1024 * 1024) {
                alert('Please select an image smaller than 5MB.');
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
            
            cropEditor.scale = 100;
            cropEditor.rotation = 0;
            
            zoomSlider.value = 100;
            zoomValue.textContent = '100%';
            
            zoomSlider.oninput = function() {
                cropEditor.scale = parseInt(this.value);
                zoomValue.textContent = this.value + '%';
                updateImageTransform();
                updatePreview();
            };
            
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
            
            setupCropEvents();
        }
        
        function setupCropEvents() {
            const cropBox = document.getElementById('cropBox');
            const handles = cropBox.querySelectorAll('.crop-handle');
            
            cropBox.addEventListener('mousedown', startDrag);
            cropBox.addEventListener('touchstart', startDrag);
            
            handles.forEach(handle => {
                handle.addEventListener('mousedown', startResize);
                handle.addEventListener('touchstart', startResize);
            });
            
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
        
        function closeCropModal() {
            document.getElementById('avatarCropModal').classList.remove('show');
            document.body.style.overflow = '';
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
                        const placeholder = document.getElementById('avatarPlaceholder');
                        
                        avatarImg.src = result.avatar_url + '?t=' + Date.now();
                        avatarImg.style.display = 'block';
                        placeholder.style.display = 'none';
                        
                        closeCropModal();
                    } else {
                        alert('Upload failed: ' + (result.message || 'Unknown error'));
                    }
                } catch (error) {
                    alert('Upload failed. Please try again.');
                }
            }, 'image/jpeg', 0.9);
        }
    </script>
</body>
</html>

<!-- Avatar Upload Input -->
<input type="file" id="avatarInput" accept="image/*" style="display: none;" onchange="showCropModal()">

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