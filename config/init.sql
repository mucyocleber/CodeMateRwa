-- CodeMateRwa Database Schema
CREATE DATABASE IF NOT EXISTS codematerwa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE codematerwa;


-- Secure Admin users table with advanced security features
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('super_admin', 'admin', 'moderator') DEFAULT 'admin',
    status ENUM('active', 'inactive', 'suspended', 'locked') DEFAULT 'active',
    two_factor_secret VARCHAR(32) NULL,
    two_factor_enabled BOOLEAN DEFAULT FALSE,
    login_attempts INT DEFAULT 0,
    locked_until TIMESTAMP NULL,
    last_login TIMESTAMP NULL,
    last_login_ip VARCHAR(45) NULL,
    password_changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    session_token VARCHAR(128) NULL,
    session_expires TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_session_token (session_token)
);

-- Admin login logs for security monitoring
CREATE TABLE IF NOT EXISTS admin_login_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    login_status ENUM('success', 'failed', 'blocked') NOT NULL,
    failure_reason VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admin_users(id) ON DELETE CASCADE,
    INDEX idx_admin_id (admin_id),
    INDEX idx_ip_address (ip_address),
    INDEX idx_created_at (created_at)
);

-- Admin permissions table
CREATE TABLE IF NOT EXISTS admin_permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin role permissions mapping
CREATE TABLE IF NOT EXISTS admin_role_permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role ENUM('super_admin', 'admin', 'moderator') NOT NULL,
    permission_id INT NOT NULL,
    FOREIGN KEY (permission_id) REFERENCES admin_permissions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_role_permission (role, permission_id)
);

-- Insert default permissions
INSERT IGNORE INTO admin_permissions (name, description) VALUES 
('users.view', 'View users'),
('users.create', 'Create users'),
('users.edit', 'Edit users'),
('users.delete', 'Delete users'),
('content.view', 'View content'),
('content.create', 'Create content'),
('content.edit', 'Edit content'),
('content.delete', 'Delete content'),
('settings.view', 'View settings'),
('settings.edit', 'Edit settings'),
('logs.view', 'View system logs'),
('admin.manage', 'Manage admin users');

-- Assign permissions to roles
INSERT IGNORE INTO admin_role_permissions (role, permission_id) 
SELECT 'super_admin', id FROM admin_permissions;

INSERT IGNORE INTO admin_role_permissions (role, permission_id) 
SELECT 'admin', id FROM admin_permissions WHERE name NOT IN ('admin.manage', 'settings.edit');

INSERT IGNORE INTO admin_role_permissions (role, permission_id) 
SELECT 'moderator', id FROM admin_permissions WHERE name IN ('users.view', 'content.view', 'content.edit');

-- Insert default super admin (password: SecureAdmin123!)
-- Note: Run create_admin_user.php to create admin with proper password hash
-- Default admin user creation removed for security
-- Run create_admin_user.php to create admin with proper password hash

-- Enhanced Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255),
    google_id VARCHAR(100),
    role ENUM('member', 'partner', 'admin') DEFAULT 'member',
    status ENUM('verified', 'not_verified', 'suspended', 'spam') DEFAULT 'not_verified',
    avatar VARCHAR(255),
    bio TEXT,
    skills JSON, -- Structured skills with proficiency levels
    github_url VARCHAR(255),
    linkedin_url VARCHAR(255),
    website_url VARCHAR(255),
    location VARCHAR(100),
    phone VARCHAR(20),
    experience_level ENUM('beginner', 'intermediate', 'advanced', 'expert') DEFAULT 'beginner',
    is_available_for_hire BOOLEAN DEFAULT FALSE,
    hourly_rate DECIMAL(8,2),
    timezone VARCHAR(50),
    preferred_contact ENUM('email', 'phone', 'linkedin') DEFAULT 'email',
    email_verified_at TIMESTAMP NULL,
    last_active TIMESTAMP NULL,
    profile_completion INT DEFAULT 0, -- Percentage
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_role (role),
    INDEX idx_available (is_available_for_hire)
);

-- Enhanced Services table for CodeMateRwa
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    service_type ENUM('web_development', 'mobile_development', 'ui_ux_design', 'digital_marketing', 'consulting', 'training', 'maintenance', 'api_development', 'ecommerce', 'cms_development') NOT NULL,
    slug VARCHAR(150) UNIQUE NOT NULL, -- Auto-generated from name
    description TEXT NOT NULL,
    short_description VARCHAR(300),
    icon VARCHAR(50), -- Auto-generated from service_type
    features JSON, -- Structured features list
    technologies JSON, -- Structured tech stack
    delivery_time VARCHAR(50), -- e.g., '2-4 weeks', '1-2 months'
    complexity_level ENUM('basic', 'standard', 'advanced', 'enterprise') DEFAULT 'standard',
    target_audience ENUM('startups', 'small_business', 'enterprise', 'individuals', 'all') DEFAULT 'all',
    image VARCHAR(255),
    gallery_images JSON, -- Multiple service images
    case_studies JSON, -- Related case study IDs
    requirements TEXT, -- What client needs to provide
    process_steps JSON, -- Service delivery process
    support_included BOOLEAN DEFAULT TRUE,
    revision_rounds INT DEFAULT 3,
    is_featured BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'inactive', 'coming_soon') DEFAULT 'active',
    sort_order INT DEFAULT 0,
    meta_title VARCHAR(200), -- SEO
    meta_description VARCHAR(300), -- SEO
    views INT DEFAULT 0,
    inquiries_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_service_type (service_type),
    INDEX idx_status (status),
    INDEX idx_featured (is_featured),
    INDEX idx_complexity (complexity_level)
);

-- Modify existing services table if service_type column was deleted
ALTER TABLE services ADD COLUMN IF NOT EXISTS service_type ENUM('web_development', 'mobile_development', 'ui_ux_design', 'digital_marketing', 'consulting', 'training', 'maintenance', 'api_development', 'ecommerce', 'cms_development') NOT NULL DEFAULT 'web_development' AFTER name;

-- Add index for service_type if it doesn't exist
ALTER TABLE services ADD INDEX IF NOT EXISTS idx_service_type (service_type);

-- Portfolio/Company Projects table (CodeMateRwa's own projects)
CREATE TABLE portfolio_projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    description TEXT NOT NULL,
    short_description VARCHAR(255),
    client_name VARCHAR(100),
    project_type ENUM('web_development', 'mobile_app', 'desktop_app', 'api', 'consulting', 'training') NOT NULL,
    technologies TEXT NOT NULL,
    features TEXT,
    challenges_solved TEXT,
    results_achieved TEXT,
    github_url VARCHAR(255),
    live_url VARCHAR(255),
    case_study_url VARCHAR(255),
    featured_image VARCHAR(255),
    gallery_images TEXT,
    project_duration VARCHAR(50),
    team_size INT,
    budget_range ENUM('under_1k', '1k_5k', '5k_10k', '10k_plus', 'enterprise'),
    completion_date DATE,
    status ENUM('completed', 'ongoing', 'maintenance', 'archived') DEFAULT 'completed',
    is_featured BOOLEAN DEFAULT FALSE,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Testimonials table
CREATE TABLE testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100) NOT NULL,
    client_position VARCHAR(100),
    client_company VARCHAR(100),
    client_avatar VARCHAR(255),
    testimonial TEXT NOT NULL,
    rating INT DEFAULT 5,
    project_id INT,
    service_id INT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    is_featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES portfolio_projects(id) ON DELETE SET NULL,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL,
    INDEX idx_project_id (project_id),
    INDEX idx_service_id (service_id)
);

-- Team members table
CREATE TABLE IF NOT EXISTS team_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    bio TEXT,
    avatar VARCHAR(255),
    skills TEXT,
    github_url VARCHAR(255),
    linkedin_url VARCHAR(255),
    twitter_url VARCHAR(255),
    portfolio_url VARCHAR(255),
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Partners table
CREATE TABLE IF NOT EXISTS partners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    logo VARCHAR(255),
    website_url VARCHAR(255),
    partnership_level ENUM('bronze', 'silver', 'gold', 'platinum', 'strategic') DEFAULT 'bronze',
    partnership_type ENUM('technology', 'academic', 'business', 'government', 'startup') DEFAULT 'business',
    location VARCHAR(100),
    established_year YEAR,
    is_featured BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'inactive', 'pending') DEFAULT 'active',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_partnership_level (partnership_level),
    INDEX idx_partnership_type (partnership_type),
    INDEX idx_status (status)
);ATE TABLE team_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    bio TEXT,
    avatar VARCHAR(255),
    skills TEXT,
    github_url VARCHAR(255),
    linkedin_url VARCHAR(255),
    twitter_url VARCHAR(255),
    portfolio_url VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- FAQ table
CREATE TABLE faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question VARCHAR(255) NOT NULL,
    answer TEXT NOT NULL,
    category ENUM('general', 'services', 'pricing', 'technical', 'partnership') DEFAULT 'general',
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Enhanced Newsletter Management System
CREATE TABLE newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) UNIQUE NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    full_name VARCHAR(100) GENERATED ALWAYS AS (CONCAT(COALESCE(first_name, ''), ' ', COALESCE(last_name, ''))) STORED,
    
    -- Subscriber Details
    phone VARCHAR(20),
    company VARCHAR(100),
    job_title VARCHAR(100),
    location VARCHAR(100),
    country VARCHAR(50) DEFAULT 'Rwanda',
    
    -- Subscription Management
    status ENUM('pending', 'active', 'unsubscribed', 'bounced', 'complained', 'blocked') DEFAULT 'pending',
    subscription_source ENUM('website', 'manual', 'import', 'api', 'event', 'referral', 'social_media') DEFAULT 'website',
    confirmation_token VARCHAR(64) UNIQUE,
    confirmed_at TIMESTAMP NULL,
    
    -- Preferences & Segmentation
    interests JSON, -- ['web_development', 'mobile_apps', 'ai_ml', 'blockchain', 'cybersecurity']
    preferred_language ENUM('en', 'rw', 'fr') DEFAULT 'en',
    email_frequency ENUM('daily', 'weekly', 'monthly', 'quarterly') DEFAULT 'weekly',
    content_types JSON, -- ['newsletters', 'product_updates', 'events', 'promotions', 'tech_tips']
    
    -- Engagement Tracking
    total_emails_sent INT DEFAULT 0,
    total_emails_opened INT DEFAULT 0,
    total_links_clicked INT DEFAULT 0,
    last_email_sent_at TIMESTAMP NULL,
    last_email_opened_at TIMESTAMP NULL,
    last_click_at TIMESTAMP NULL,
    engagement_score DECIMAL(3,2) DEFAULT 0.00, -- 0.00 to 1.00
    
    -- Subscriber Lifecycle
    lifecycle_stage ENUM('new', 'engaged', 'regular', 'vip', 'at_risk', 'inactive', 'churned') DEFAULT 'new',
    vip_status BOOLEAN DEFAULT FALSE,
    tags JSON, -- Custom tags for segmentation
    
    -- Technical & Compliance
    ip_address VARCHAR(45),
    user_agent TEXT,
    referrer_url VARCHAR(500),
    utm_source VARCHAR(100),
    utm_medium VARCHAR(100),
    utm_campaign VARCHAR(100),
    
    -- GDPR & Privacy
    consent_given BOOLEAN DEFAULT FALSE,
    consent_date TIMESTAMP NULL,
    consent_ip VARCHAR(45),
    data_processing_consent BOOLEAN DEFAULT FALSE,
    marketing_consent BOOLEAN DEFAULT TRUE,
    
    -- Unsubscribe Management
    unsubscribed_at TIMESTAMP NULL,
    unsubscribe_reason ENUM('too_frequent', 'not_relevant', 'never_signed_up', 'temporary', 'other') NULL,
    unsubscribe_feedback TEXT,
    unsubscribe_token VARCHAR(64) UNIQUE,
    
    -- Admin Management
    notes TEXT,
    assigned_to INT, -- admin_user_id for account management
    priority ENUM('low', 'medium', 'high', 'vip') DEFAULT 'medium',
    
    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Foreign Keys
    FOREIGN KEY (assigned_to) REFERENCES admin_users(id) ON DELETE SET NULL,
    
    -- Indexes for performance
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_source (subscription_source),
    INDEX idx_lifecycle (lifecycle_stage),
    INDEX idx_engagement (engagement_score),
    INDEX idx_created (created_at),
    INDEX idx_location (country, location),
    INDEX idx_vip (vip_status)
);

-- Newsletter Campaigns
CREATE TABLE newsletter_campaigns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    preview_text VARCHAR(150),
    
    -- Content
    html_content LONGTEXT,
    text_content TEXT,
    template_id INT,
    
    -- Campaign Settings
    campaign_type ENUM('newsletter', 'promotional', 'announcement', 'welcome', 'follow_up', 'survey') DEFAULT 'newsletter',
    status ENUM('draft', 'scheduled', 'sending', 'sent', 'paused', 'cancelled') DEFAULT 'draft',
    
    -- Targeting
    target_segments JSON, -- Subscriber segments to target
    exclude_segments JSON, -- Segments to exclude
    
    -- Scheduling
    scheduled_at TIMESTAMP NULL,
    sent_at TIMESTAMP NULL,
    
    -- Analytics
    total_recipients INT DEFAULT 0,
    delivered_count INT DEFAULT 0,
    opened_count INT DEFAULT 0,
    clicked_count INT DEFAULT 0,
    unsubscribed_count INT DEFAULT 0,
    bounced_count INT DEFAULT 0,
    complained_count INT DEFAULT 0,
    
    -- Rates (calculated)
    delivery_rate DECIMAL(5,2) DEFAULT 0.00,
    open_rate DECIMAL(5,2) DEFAULT 0.00,
    click_rate DECIMAL(5,2) DEFAULT 0.00,
    unsubscribe_rate DECIMAL(5,2) DEFAULT 0.00,
    
    -- Admin
    created_by INT NOT NULL,
    updated_by INT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES admin_users(id),
    FOREIGN KEY (updated_by) REFERENCES admin_users(id),
    
    INDEX idx_status (status),
    INDEX idx_type (campaign_type),
    INDEX idx_scheduled (scheduled_at),
    INDEX idx_created (created_at)
);

-- Campaign Delivery Tracking
CREATE TABLE newsletter_deliveries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campaign_id INT NOT NULL,
    subscriber_id INT NOT NULL,
    
    -- Delivery Status
    status ENUM('queued', 'sent', 'delivered', 'bounced', 'failed') DEFAULT 'queued',
    sent_at TIMESTAMP NULL,
    delivered_at TIMESTAMP NULL,
    
    -- Engagement
    opened_at TIMESTAMP NULL,
    open_count INT DEFAULT 0,
    first_click_at TIMESTAMP NULL,
    click_count INT DEFAULT 0,
    
    -- Technical
    message_id VARCHAR(100),
    bounce_reason TEXT,
    error_message TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (campaign_id) REFERENCES newsletter_campaigns(id) ON DELETE CASCADE,
    FOREIGN KEY (subscriber_id) REFERENCES newsletter_subscribers(id) ON DELETE CASCADE,
    
    UNIQUE KEY unique_campaign_subscriber (campaign_id, subscriber_id),
    INDEX idx_campaign (campaign_id),
    INDEX idx_subscriber (subscriber_id),
    INDEX idx_status (status),
    INDEX idx_sent (sent_at)
);

-- Email Templates
CREATE TABLE newsletter_templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    
    -- Template Content
    html_template LONGTEXT NOT NULL,
    text_template TEXT,
    
    -- Template Settings
    template_type ENUM('newsletter', 'welcome', 'promotional', 'transactional', 'custom') DEFAULT 'newsletter',
    is_active BOOLEAN DEFAULT TRUE,
    is_default BOOLEAN DEFAULT FALSE,
    
    -- Customization
    variables JSON, -- Available template variables
    styles JSON, -- CSS styles and theme settings
    
    -- Usage Stats
    usage_count INT DEFAULT 0,
    last_used_at TIMESTAMP NULL,
    
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES admin_users(id),
    
    INDEX idx_type (template_type),
    INDEX idx_active (is_active)
);

-- Newsletter Automation Rules
CREATE TABLE newsletter_automations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    
    -- Trigger Conditions
    trigger_type ENUM('new_subscriber', 'birthday', 'anniversary', 'inactivity', 'engagement_score', 'custom') NOT NULL,
    trigger_conditions JSON, -- Specific conditions for the trigger
    
    -- Actions
    action_type ENUM('send_email', 'add_tag', 'change_segment', 'update_score', 'notify_admin') NOT NULL,
    action_config JSON, -- Configuration for the action
    
    -- Settings
    is_active BOOLEAN DEFAULT TRUE,
    delay_minutes INT DEFAULT 0, -- Delay before executing action
    
    -- Stats
    execution_count INT DEFAULT 0,
    last_executed_at TIMESTAMP NULL,
    
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES admin_users(id),
    
    INDEX idx_trigger (trigger_type),
    INDEX idx_active (is_active)
);

-- Comprehensive Site Settings System
CREATE TABLE site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value LONGTEXT,
    setting_type ENUM('text', 'textarea', 'longtext', 'number', 'boolean', 'json', 'image', 'url', 'email', 'phone') DEFAULT 'text',
    category ENUM('general', 'hero', 'about', 'vision_mission', 'contact', 'social', 'footer', 'seo', 'branding', 'features', 'testimonials', 'stats') DEFAULT 'general',
    description VARCHAR(255),
    is_required BOOLEAN DEFAULT FALSE,
    sort_order INT DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_key (setting_key)
);

-- Hero Slider/Carousel System
CREATE TABLE hero_slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    subtitle TEXT,
    description TEXT,
    
    -- Visual Content
    background_image VARCHAR(255),
    background_video VARCHAR(255),
    overlay_color VARCHAR(7) DEFAULT '#000000',
    overlay_opacity DECIMAL(3,2) DEFAULT 0.50,
    
    -- Call to Action
    cta_primary_text VARCHAR(50),
    cta_primary_link VARCHAR(255),
    cta_primary_style ENUM('primary', 'secondary', 'outline', 'ghost') DEFAULT 'primary',
    cta_secondary_text VARCHAR(50),
    cta_secondary_link VARCHAR(255),
    cta_secondary_style ENUM('primary', 'secondary', 'outline', 'ghost') DEFAULT 'secondary',
    
    -- Layout & Animation
    text_alignment ENUM('left', 'center', 'right') DEFAULT 'left',
    text_color VARCHAR(7) DEFAULT '#FFFFFF',
    animation_type ENUM('fade', 'slide_left', 'slide_right', 'slide_up', 'zoom', 'none') DEFAULT 'fade',
    animation_duration INT DEFAULT 1000, -- milliseconds
    
    -- Display Settings
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    display_duration INT DEFAULT 5000, -- milliseconds
    
    -- Responsive Images
    mobile_image VARCHAR(255),
    tablet_image VARCHAR(255),
    
    -- SEO
    alt_text VARCHAR(200),
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_active (is_active),
    INDEX idx_order (sort_order)
);

-- About Us Content Sections
CREATE TABLE about_sections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section_type ENUM('intro', 'story', 'values', 'achievements', 'timeline', 'custom') NOT NULL,
    title VARCHAR(200) NOT NULL,
    subtitle VARCHAR(255),
    content LONGTEXT NOT NULL,
    
    -- Visual Content
    featured_image VARCHAR(255),
    gallery_images JSON, -- Array of image URLs
    video_url VARCHAR(255),
    
    -- Layout Options
    layout_type ENUM('text_only', 'image_left', 'image_right', 'image_top', 'image_background', 'grid', 'timeline') DEFAULT 'text_only',
    background_color VARCHAR(7),
    text_color VARCHAR(7),
    
    -- Interactive Elements
    stats JSON, -- [{"label": "Projects", "value": "100+", "icon": "fas fa-project"}]
    features JSON, -- [{"title": "Feature", "description": "Description", "icon": "fas fa-check"}]
    
    -- Display Settings
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    
    -- SEO
    meta_title VARCHAR(200),
    meta_description VARCHAR(300),
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_type (section_type),
    INDEX idx_active (is_active),
    INDEX idx_order (sort_order)
);

-- Vision & Mission Extended
CREATE TABLE vision_mission (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('vision', 'mission', 'values', 'goals') NOT NULL,
    title VARCHAR(200) NOT NULL,
    content LONGTEXT NOT NULL,
    short_description VARCHAR(500),
    
    -- Visual Elements
    icon VARCHAR(100), -- Font Awesome class or custom icon
    background_image VARCHAR(255),
    color_scheme VARCHAR(7) DEFAULT '#3B82F6',
    
    -- Additional Content
    key_points JSON, -- Array of key points
    timeline_items JSON, -- For goals with timelines
    
    -- Display Settings
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    display_style ENUM('card', 'banner', 'timeline', 'grid') DEFAULT 'card',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_type (type),
    INDEX idx_active (is_active)
);

-- Contact Information Extended
CREATE TABLE contact_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contact_type ENUM('main_office', 'branch_office', 'mailing_address', 'emergency', 'support', 'sales', 'hr') NOT NULL,
    office_name VARCHAR(100),
    
    -- Address Information
    address_line_1 VARCHAR(255),
    address_line_2 VARCHAR(255),
    city VARCHAR(100),
    state_province VARCHAR(100),
    postal_code VARCHAR(20),
    country VARCHAR(100) DEFAULT 'Rwanda',
    
    -- Contact Details
    phone_primary VARCHAR(20),
    phone_secondary VARCHAR(20),
    email_primary VARCHAR(100),
    email_secondary VARCHAR(100),
    whatsapp VARCHAR(20),
    
    -- Business Hours
    business_hours JSON, -- {"monday": "9:00-17:00", "tuesday": "9:00-17:00", ...}
    timezone VARCHAR(50) DEFAULT 'Africa/Kigali',
    
    -- Map Integration
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    map_zoom_level INT DEFAULT 15,
    
    -- Display Settings
    is_primary BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_type (contact_type),
    INDEX idx_primary (is_primary),
    INDEX idx_active (is_active)
);

-- Social Media & External Links
CREATE TABLE social_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform ENUM('facebook', 'twitter', 'linkedin', 'instagram', 'youtube', 'tiktok', 'github', 'behance', 'dribbble', 'medium', 'dev_to', 'stackoverflow', 'custom') NOT NULL,
    platform_name VARCHAR(50), -- For custom platforms
    url VARCHAR(500) NOT NULL,
    username VARCHAR(100),
    
    -- Display Settings
    icon_class VARCHAR(100), -- Font Awesome class
    color VARCHAR(7), -- Brand color
    is_active BOOLEAN DEFAULT TRUE,
    show_in_header BOOLEAN DEFAULT FALSE,
    show_in_footer BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    
    -- Analytics
    click_count INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_platform (platform),
    INDEX idx_active (is_active)
);

-- Website Features & Capabilities
CREATE TABLE site_features (
    id INT AUTO_INCREMENT PRIMARY KEY,
    feature_name VARCHAR(100) NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    
    -- Visual Elements
    icon VARCHAR(100),
    image VARCHAR(255),
    color VARCHAR(7) DEFAULT '#3B82F6',
    
    -- Feature Details
    benefits JSON, -- Array of benefits
    technical_specs JSON, -- Technical specifications
    
    -- Display Settings
    category ENUM('core', 'technical', 'business', 'support', 'security', 'performance') DEFAULT 'core',
    is_active BOOLEAN DEFAULT TRUE,
    is_featured BOOLEAN DEFAULT FALSE,
    sort_order INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_category (category),
    INDEX idx_featured (is_featured),
    INDEX idx_active (is_active)
);

-- Company Statistics & Achievements
CREATE TABLE company_stats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    stat_name VARCHAR(100) NOT NULL,
    stat_value VARCHAR(50) NOT NULL, -- e.g., "100+", "5 Years", "99.9%"
    stat_label VARCHAR(100) NOT NULL,
    description TEXT,
    
    -- Visual Elements
    icon VARCHAR(100),
    color VARCHAR(7) DEFAULT '#3B82F6',
    
    -- Animation Settings
    animation_type ENUM('counter', 'progress', 'static') DEFAULT 'counter',
    count_from INT DEFAULT 0,
    count_to INT,
    count_suffix VARCHAR(10), -- "+", "%", "K", "M"
    
    -- Display Settings
    category ENUM('projects', 'clients', 'experience', 'team', 'awards', 'custom') DEFAULT 'custom',
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_category (category),
    INDEX idx_active (is_active)
);

-- SEO & Meta Information
CREATE TABLE seo_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_type ENUM('homepage', 'about', 'services', 'portfolio', 'contact', 'blog', 'custom') NOT NULL,
    page_slug VARCHAR(255), -- For custom pages
    
    -- Meta Tags
    meta_title VARCHAR(200),
    meta_description VARCHAR(300),
    meta_keywords TEXT,
    canonical_url VARCHAR(500),
    
    -- Open Graph
    og_title VARCHAR(200),
    og_description VARCHAR(300),
    og_image VARCHAR(255),
    og_type VARCHAR(50) DEFAULT 'website',
    
    -- Twitter Cards
    twitter_card VARCHAR(50) DEFAULT 'summary_large_image',
    twitter_title VARCHAR(200),
    twitter_description VARCHAR(300),
    twitter_image VARCHAR(255),
    
    -- Schema.org
    schema_markup JSON,
    
    -- Settings
    robots_index BOOLEAN DEFAULT TRUE,
    robots_follow BOOLEAN DEFAULT TRUE,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_page (page_type, page_slug),
    INDEX idx_page_type (page_type)
);

-- Brand Assets & Styling
CREATE TABLE brand_assets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    asset_type ENUM('logo', 'favicon', 'banner', 'background', 'pattern', 'icon') NOT NULL,
    asset_name VARCHAR(100) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    
    -- Asset Variations
    variations JSON, -- {"dark": "path", "light": "path", "mobile": "path"}
    
    -- Usage Context
    usage_context ENUM('header', 'footer', 'hero', 'about', 'general', 'email', 'print') DEFAULT 'general',
    
    -- File Information
    file_size INT, -- in bytes
    dimensions VARCHAR(20), -- "1920x1080"
    file_format VARCHAR(10), -- "PNG", "SVG", "JPG"
    
    -- Display Settings
    is_active BOOLEAN DEFAULT TRUE,
    is_primary BOOLEAN DEFAULT FALSE,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_type (asset_type),
    INDEX idx_context (usage_context),
    INDEX idx_active (is_active)
);

-- Enhanced Partners table for professional partnership management
CREATE TABLE partners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL, -- For external website applications
    organization_name VARCHAR(150) NOT NULL,
    slug VARCHAR(150) UNIQUE NOT NULL, -- Auto-generated URL-friendly name
    organization_type ENUM('startup', 'sme', 'enterprise', 'university', 'school', 'tech_hub', 'incubator', 'accelerator', 'ngo', 'government', 'international_org', 'other') NOT NULL,
    partnership_type ENUM('strategic', 'technology', 'academic', 'funding', 'client', 'vendor', 'community', 'media') DEFAULT 'strategic',
    industry ENUM('technology', 'finance', 'healthcare', 'education', 'agriculture', 'manufacturing', 'retail', 'government', 'non_profit', 'other') DEFAULT 'technology',
    description TEXT NOT NULL,
    short_description VARCHAR(300),
    website VARCHAR(255),
    linkedin_url VARCHAR(255),
    twitter_url VARCHAR(255),
    facebook_url VARCHAR(255),
    
    -- Contact Information
    contact_person VARCHAR(100) NOT NULL,
    contact_title VARCHAR(100),
    contact_email VARCHAR(100) NOT NULL,
    contact_phone VARCHAR(20),
    secondary_contact_person VARCHAR(100),
    secondary_contact_email VARCHAR(100),
    
    -- Organization Details
    founded_year YEAR,
    employee_count ENUM('1-10', '11-50', '51-200', '201-1000', '1000+') DEFAULT '1-10',
    headquarters VARCHAR(100),
    local_office VARCHAR(100),
    annual_revenue ENUM('under_100k', '100k_1m', '1m_10m', '10m_100m', '100m+', 'undisclosed') DEFAULT 'undisclosed',
    
    -- Partnership Details
    partnership_level ENUM('bronze', 'silver', 'gold', 'platinum', 'strategic') DEFAULT 'bronze',
    collaboration_areas JSON, -- Areas of collaboration
    services_offered JSON, -- Services they can provide
    services_needed JSON, -- Services they need from us
    partnership_benefits TEXT, -- What they bring to the partnership
    
    -- Media & Branding
    logo VARCHAR(255),
    banner_image VARCHAR(255),
    brand_colors JSON, -- Primary and secondary colors
    
    -- Partnership Management
    partnership_start_date DATE,
    partnership_end_date DATE,
    contract_document VARCHAR(255),
    mou_document VARCHAR(255), -- Memorandum of Understanding
    
    -- Status & Visibility
    status ENUM('pending', 'under_review', 'approved', 'active', 'inactive', 'suspended', 'rejected', 'expired') DEFAULT 'pending',
    visibility ENUM('public', 'private', 'featured') DEFAULT 'public',
    is_featured BOOLEAN DEFAULT FALSE,
    is_strategic BOOLEAN DEFAULT FALSE,
    
    -- Admin Management
    source ENUM('website_application', 'admin_created', 'imported', 'referral') DEFAULT 'website_application',
    assigned_manager INT, -- admin_user_id managing this partnership
    priority ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    
    -- Analytics & Engagement
    profile_views INT DEFAULT 0,
    collaboration_count INT DEFAULT 0,
    last_interaction TIMESTAMP NULL,
    
    -- Notes & Internal Info
    admin_notes TEXT, -- Internal notes for admin team
    public_testimonial TEXT, -- Public testimonial from partner
    
    -- Metadata
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    approved_at TIMESTAMP NULL,
    approved_by INT NULL, -- admin_user_id who approved
    
    -- Foreign Keys
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_manager) REFERENCES admin_users(id) ON DELETE SET NULL,
    FOREIGN KEY (approved_by) REFERENCES admin_users(id) ON DELETE SET NULL,
    
    -- Indexes
    INDEX idx_status (status),
    INDEX idx_organization_type (organization_type),
    INDEX idx_partnership_type (partnership_type),
    INDEX idx_industry (industry),
    INDEX idx_featured (is_featured),
    INDEX idx_source (source),
    INDEX idx_created_at (created_at)
);

-- Service inquiries/requests table
CREATE TABLE service_inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_id INT NOT NULL,
    client_name VARCHAR(100) NOT NULL,
    client_email VARCHAR(100) NOT NULL,
    client_phone VARCHAR(20),
    company_name VARCHAR(100),
    project_description TEXT NOT NULL,
    budget_range ENUM('under_1k', '1k_5k', '5k_15k', '15k_plus', 'discuss') DEFAULT 'discuss',
    timeline VARCHAR(100),
    additional_requirements TEXT,
    status ENUM('new', 'reviewing', 'quoted', 'accepted', 'rejected', 'completed') DEFAULT 'new',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    assigned_to INT, -- admin_user_id
    notes TEXT, -- Internal notes
    quote_amount DECIMAL(10,2),
    quote_sent_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES admin_users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_service_id (service_id),
    INDEX idx_created_at (created_at)
);

-- Projects table (User community projects)
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    technologies TEXT,
    github_url VARCHAR(255),
    live_url VARCHAR(255),
    image VARCHAR(255),
    status ENUM('planning', 'development', 'completed', 'archived') DEFAULT 'planning',
    is_public BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Service categories for better organization
CREATE TABLE service_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    color VARCHAR(7), -- Hex color code
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Service-Category mapping (many-to-many)
CREATE TABLE service_category_mapping (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_id INT NOT NULL,
    category_id INT NOT NULL,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES service_categories(id) ON DELETE CASCADE,
    UNIQUE KEY unique_service_category (service_id, category_id)
);

-- Insert default service categories
INSERT IGNORE INTO service_categories (name, slug, description, icon, color, sort_order) VALUES
('Web Development', 'web-development', 'Custom websites and web applications', '🌐', '#3B82F6', 1),
('Mobile Apps', 'mobile-apps', 'iOS and Android mobile applications', '📱', '#10B981', 2),
('Design & UX', 'design-ux', 'UI/UX design and branding services', '🎨', '#F59E0B', 3),
('Digital Marketing', 'digital-marketing', 'SEO, social media, and online marketing', '📈', '#EF4444', 4),
('Consulting', 'consulting', 'Technical consulting and strategy', '💡', '#8B5CF6', 5),
('Training', 'training', 'Technical training and workshops', '📚', '#06B6D4', 6);

-- Insert services with correct service_type values
INSERT INTO services (name, service_type, slug, description, short_description, status) VALUES 
('Web Development', 'web_development', 'web-development', 'Custom web applications and websites', 'Professional web development services', 'active'),
('Mobile Development', 'mobile_development', 'mobile-development', 'iOS and Android mobile applications', 'Cross-platform mobile app development', 'active'),
('UI/UX Design', 'ui_ux_design', 'ui-ux-design', 'User interface and experience design', 'Modern UI/UX design solutions', 'active'),
('Digital Marketing', 'digital_marketing', 'digital-marketing', 'SEO and online marketing services', 'Comprehensive digital marketing', 'active'),
('Consulting', 'consulting', 'consulting', 'Technical consulting and strategy', 'Expert technology consulting', 'active'),
('Training', 'training', 'training', 'Technical training and workshops', 'Professional development training', 'active'),
('Maintenance', 'maintenance', 'maintenance', 'Website and application maintenance', 'Ongoing technical support', 'active'),
('API Development', 'api_development', 'api-development', 'Custom API development and integration', 'Scalable API solutions', 'active'),
('E-commerce', 'ecommerce', 'ecommerce', 'Online store development', 'Complete e-commerce solutions', 'active'),
('CMS Development', 'cms_development', 'cms-development', 'Content management systems', 'Custom CMS solutions', 'active');

-- Community projects extended table
CREATE TABLE community_projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    technologies TEXT,
    github_url VARCHAR(255),
    live_url VARCHAR(255),
    image VARCHAR(255),
    status ENUM('draft', 'published', 'featured') DEFAULT 'published',
    is_featured BOOLEAN DEFAULT FALSE,
    views INT DEFAULT 0,
    likes INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Project likes table
CREATE TABLE project_likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    project_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    UNIQUE KEY unique_like (user_id, project_id)
);

-- Articles/Blog posts table
CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL DEFAULT 1,
    author_id INT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    content LONGTEXT NOT NULL,
    excerpt TEXT,
    category ENUM('technology', 'tutorial', 'guide', 'review', 'business', 'case_study', 'startup', 'entrepreneurship', 'news', 'opinion', 'announcement', 'interview', 'course', 'workshop', 'webinar', 'certification') DEFAULT 'technology',
    tags TEXT,
    featured_image VARCHAR(500),
    featured_image_alt VARCHAR(255),
    gallery_images JSON,
    videos JSON,
    reading_time INT DEFAULT 5,
    meta_title VARCHAR(255),
    meta_description TEXT,
    meta_keywords TEXT,
    status ENUM('draft', 'published', 'scheduled', 'archived') DEFAULT 'draft',
    is_featured BOOLEAN DEFAULT FALSE,
    is_trending BOOLEAN DEFAULT FALSE,
    is_premium BOOLEAN DEFAULT FALSE,
    allow_comments BOOLEAN DEFAULT TRUE,
    scheduled_at DATETIME NULL,
    published_at DATETIME NULL,
    views INT DEFAULT 0,
    likes INT DEFAULT 0,
    shares INT DEFAULT 0,
    comments_count INT DEFAULT 0,
    read_time_analytics JSON,
    seo_score INT DEFAULT 0,
    language ENUM('en', 'rw', 'fr') DEFAULT 'en',
    priority INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_category (category),
    INDEX idx_published (published_at),
    INDEX idx_featured (is_featured),
    INDEX idx_trending (is_trending),
    INDEX idx_priority (priority),
    FULLTEXT KEY ft_search (title, content, excerpt, tags)
);

-- Job posts table
CREATE TABLE job_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    partner_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    requirements TEXT,
    location VARCHAR(100),
    job_type ENUM('full_time', 'part_time', 'contract', 'internship') NOT NULL,
    salary_range VARCHAR(100),
    application_url VARCHAR(255),
    application_email VARCHAR(100),
    status ENUM('active', 'closed', 'draft') DEFAULT 'active',
    expires_at DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (partner_id) REFERENCES partners(id) ON DELETE CASCADE
);

-- Professional Events Management System
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    organizer_id INT NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description LONGTEXT NOT NULL,
    short_description VARCHAR(500),
    
    -- Event Details
    event_type ENUM('workshop', 'hackathon', 'meetup', 'conference', 'training', 'webinar', 'bootcamp', 'networking', 'competition', 'seminar') NOT NULL,
    category ENUM('technology', 'business', 'design', 'marketing', 'entrepreneurship', 'career', 'education', 'community') DEFAULT 'technology',
    difficulty_level ENUM('beginner', 'intermediate', 'advanced', 'all_levels') DEFAULT 'all_levels',
    
    -- Scheduling
    event_date DATETIME NOT NULL,
    end_date DATETIME NULL,
    registration_start DATETIME NULL,
    registration_end DATETIME NULL,
    timezone VARCHAR(50) DEFAULT 'Africa/Kigali',
    
    -- Location & Format
    format ENUM('in_person', 'virtual', 'hybrid') DEFAULT 'in_person',
    venue_name VARCHAR(200),
    venue_address TEXT,
    city VARCHAR(100) DEFAULT 'Kigali',
    country VARCHAR(100) DEFAULT 'Rwanda',
    virtual_link VARCHAR(500),
    meeting_id VARCHAR(100),
    meeting_password VARCHAR(100),
    
    -- Capacity & Pricing
    max_participants INT DEFAULT 50,
    current_participants INT DEFAULT 0,
    is_free BOOLEAN DEFAULT TRUE,
    price DECIMAL(10,2) DEFAULT 0.00,
    currency VARCHAR(3) DEFAULT 'RWF',
    
    -- Registration
    registration_required BOOLEAN DEFAULT TRUE,
    registration_url VARCHAR(500),
    external_registration BOOLEAN DEFAULT FALSE,
    registration_form_fields JSON,
    
    -- Content & Media
    featured_image VARCHAR(500),
    featured_image_alt VARCHAR(255),
    gallery_images JSON,
    agenda JSON,
    speakers JSON,
    sponsors JSON,
    requirements TEXT,
    what_to_bring TEXT,
    
    -- SEO & Marketing
    meta_title VARCHAR(255),
    meta_description TEXT,
    tags TEXT,
    
    -- Status & Visibility
    status ENUM('draft', 'published', 'registration_open', 'registration_closed', 'ongoing', 'completed', 'cancelled', 'postponed') DEFAULT 'draft',
    visibility ENUM('public', 'private', 'members_only') DEFAULT 'public',
    is_featured BOOLEAN DEFAULT FALSE,
    is_recurring BOOLEAN DEFAULT FALSE,
    recurrence_pattern JSON,
    
    -- Analytics
    views INT DEFAULT 0,
    registrations_count INT DEFAULT 0,
    attendance_count INT DEFAULT 0,
    rating DECIMAL(3,2) DEFAULT 0.00,
    reviews_count INT DEFAULT 0,
    
    -- Admin
    approved_by INT NULL,
    approved_at TIMESTAMP NULL,
    published_at TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (organizer_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (approved_by) REFERENCES admin_users(id) ON DELETE SET NULL,
    
    INDEX idx_status (status),
    INDEX idx_event_type (event_type),
    INDEX idx_category (category),
    INDEX idx_event_date (event_date),
    INDEX idx_featured (is_featured),
    INDEX idx_format (format),
    INDEX idx_city (city),
    FULLTEXT KEY ft_search (title, description, tags)
);

-- Event Registrations
CREATE TABLE event_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NULL,
    
    -- Registration Details
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    company VARCHAR(100),
    job_title VARCHAR(100),
    experience_level ENUM('beginner', 'intermediate', 'advanced') DEFAULT 'beginner',
    
    -- Custom Fields
    custom_fields JSON,
    special_requirements TEXT,
    dietary_restrictions TEXT,
    
    -- Status
    status ENUM('pending', 'confirmed', 'attended', 'no_show', 'cancelled') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'refunded', 'waived') DEFAULT 'waived',
    payment_amount DECIMAL(10,2) DEFAULT 0.00,
    
    -- Communication
    confirmation_sent BOOLEAN DEFAULT FALSE,
    reminder_sent BOOLEAN DEFAULT FALSE,
    feedback_requested BOOLEAN DEFAULT FALSE,
    
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    confirmed_at TIMESTAMP NULL,
    attended_at TIMESTAMP NULL,
    
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    
    UNIQUE KEY unique_registration (event_id, email),
    INDEX idx_event (event_id),
    INDEX idx_status (status),
    INDEX idx_registered (registered_at)
);

-- Event Reviews & Feedback
CREATE TABLE event_reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NULL,
    registration_id INT NULL,
    
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review TEXT,
    
    -- Detailed Ratings
    content_rating INT CHECK (content_rating >= 1 AND content_rating <= 5),
    speaker_rating INT CHECK (speaker_rating >= 1 AND speaker_rating <= 5),
    organization_rating INT CHECK (organization_rating >= 1 AND organization_rating <= 5),
    venue_rating INT CHECK (venue_rating >= 1 AND venue_rating <= 5),
    
    -- Feedback
    would_recommend BOOLEAN DEFAULT TRUE,
    suggestions TEXT,
    
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (registration_id) REFERENCES event_registrations(id) ON DELETE SET NULL,
    
    INDEX idx_event (event_id),
    INDEX idx_rating (rating),
    INDEX idx_status (status)
);

-- Event Categories
CREATE TABLE event_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    color VARCHAR(7) DEFAULT '#3b82f6',
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default event categories
INSERT IGNORE INTO event_categories (name, slug, description, icon, color, sort_order) VALUES
('Technology', 'technology', 'Tech workshops, coding bootcamps, and software development events', '💻', '#3b82f6', 1),
('Business', 'business', 'Entrepreneurship, startup events, and business development', '💼', '#10b981', 2),
('Design', 'design', 'UI/UX design, graphic design, and creative workshops', '🎨', '#f59e0b', 3),
('Marketing', 'marketing', 'Digital marketing, social media, and growth hacking events', '📈', '#ef4444', 4),
('Career', 'career', 'Job fairs, career development, and professional networking', '🚀', '#8b5cf6', 5),
('Education', 'education', 'Learning workshops, skill development, and training programs', '📚', '#06b6d4', 6),
('Community', 'community', 'Networking events, meetups, and community building', '🤝', '#84cc16', 7);

-- Enhanced Contact messages table for comprehensive contact management
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    company VARCHAR(100),
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    contact_type ENUM('general', 'service_inquiry', 'partnership', 'support', 'feedback', 'complaint', 'other') DEFAULT 'general',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    status ENUM('new', 'read', 'in_progress', 'replied', 'resolved', 'closed') DEFAULT 'new',
    assigned_to INT, -- admin_user_id
    source ENUM('website', 'email', 'phone', 'social_media', 'referral', 'event', 'other') DEFAULT 'website',
    ip_address VARCHAR(45),
    user_agent TEXT,
    follow_up_date DATE,
    admin_notes TEXT,
    response_message TEXT,
    response_sent_at TIMESTAMP NULL,
    resolved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_to) REFERENCES admin_users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_contact_type (contact_type),
    INDEX idx_priority (priority),
    INDEX idx_created_at (created_at),
    INDEX idx_assigned_to (assigned_to)
);

-- Partnership collaboration projects table
CREATE TABLE partnership_collaborations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    partner_id INT NOT NULL,
    project_title VARCHAR(200) NOT NULL,
    project_description TEXT NOT NULL,
    collaboration_type ENUM('joint_project', 'service_delivery', 'training', 'event', 'research', 'funding', 'mentorship', 'other') NOT NULL,
    start_date DATE,
    end_date DATE,
    budget_range ENUM('under_1k', '1k_10k', '10k_50k', '50k_100k', '100k+', 'undisclosed') DEFAULT 'undisclosed',
    status ENUM('proposed', 'planning', 'active', 'completed', 'cancelled', 'on_hold') DEFAULT 'proposed',
    outcomes TEXT,
    success_metrics JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (partner_id) REFERENCES partners(id) ON DELETE CASCADE
);

-- Partnership contact history table
CREATE TABLE partnership_contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    partner_id INT NOT NULL,
    admin_user_id INT NOT NULL,
    contact_type ENUM('email', 'phone', 'meeting', 'event', 'proposal', 'follow_up', 'other') NOT NULL,
    subject VARCHAR(200),
    notes TEXT NOT NULL,
    next_action VARCHAR(200),
    next_action_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (partner_id) REFERENCES partners(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_user_id) REFERENCES admin_users(id) ON DELETE CASCADE
);

-- Insert default admin user
INSERT INTO users (full_name, email, username, password, role, status, bio, skills, location) VALUES 
('CodeMate Admin', 'admin@codematerwa.com', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active', 'System Administrator', 'System Administration,Project Management', 'Kigali, Rwanda');

-- Insert sample strategic partners
INSERT INTO partners (
    organization_name, slug, organization_type, partnership_type, industry, description, short_description,
    website, contact_person, contact_title, contact_email, contact_phone,
    founded_year, employee_count, headquarters, partnership_level, status, visibility, is_featured, is_strategic,
    source, partnership_start_date, collaboration_areas, services_offered, partnership_benefits
) VALUES 
(
    'Rwanda Development Board', 'rwanda-development-board', 'government', 'strategic', 'government',
    'Rwanda Development Board (RDB) is the development agency of the Government of Rwanda, mandated to fast-track economic development by enabling private sector growth.',
    'Government agency promoting private sector growth and investment',
    'https://rdb.rw', 'Jean Baptiste Habyarimana', 'CEO', 'info@rdb.rw', '+250 252 580 562',
    2009, '201-1000', 'Kigali, Rwanda', 'strategic', 'active', 'featured', TRUE, TRUE,
    'admin_created', '2023-01-15',
    '["Investment Promotion", "Business Development", "Policy Advocacy", "Market Access"]',
    '["Investment Facilitation", "Business Registration", "Market Intelligence", "Networking Events"]',
    'Strategic government partnership providing policy support, investment opportunities, and market access for tech initiatives'
),
(
    'University of Rwanda', 'university-of-rwanda', 'university', 'academic', 'education',
    'The University of Rwanda is the largest public university in Rwanda, committed to providing quality higher education and conducting impactful research.',
    'Leading public university in Rwanda for higher education and research',
    'https://ur.ac.rw', 'Prof. Alexandre Lyambabaje', 'Vice-Chancellor', 'info@ur.ac.rw', '+250 252 530 122',
    2013, '1000+', 'Kigali, Rwanda', 'gold', 'active', 'featured', TRUE, FALSE,
    'admin_created', '2023-03-20',
    '["Student Training", "Research Collaboration", "Curriculum Development", "Innovation Labs"]',
    '["Student Internships", "Research Projects", "Technical Training", "Innovation Incubation"]',
    'Academic partnership providing talent pipeline, research collaboration, and innovation ecosystem development'
),
(
    'Kigali Innovation City', 'kigali-innovation-city', 'tech_hub', 'strategic', 'technology',
    'Kigali Innovation City is a world-class innovation ecosystem designed to position Rwanda as a leading technology hub in Africa.',
    'World-class innovation ecosystem and technology hub',
    'https://kic.rw', 'Tonny Tugume', 'CEO', 'info@kic.rw', '+250 252 000 000',
    2019, '51-200', 'Kigali, Rwanda', 'platinum', 'active', 'featured', TRUE, TRUE,
    'admin_created', '2023-02-10',
    '["Innovation Hub", "Startup Incubation", "Technology Development", "Investment Facilitation"]',
    '["Office Space", "Mentorship Programs", "Funding Access", "Networking Events"]',
    'Strategic innovation partnership providing infrastructure, mentorship, and access to the broader tech ecosystem'
),
(
    'Bank of Kigali', 'bank-of-kigali', 'enterprise', 'technology', 'finance',
    'Bank of Kigali is Rwanda\'s leading commercial bank, driving financial inclusion and digital banking innovation across East Africa.',
    'Leading commercial bank driving digital banking innovation',
    'https://bk.rw', 'Dr. Diane Karusisi', 'CEO', 'info@bk.rw', '+250 252 595 000',
    1966, '1000+', 'Kigali, Rwanda', 'gold', 'active', 'public', TRUE, FALSE,
    'admin_created', '2023-06-01',
    '["Fintech Development", "Digital Banking", "Payment Solutions", "Financial Inclusion"]',
    '["Banking APIs", "Payment Processing", "Financial Services", "Technical Consulting"]',
    'Technology partnership enabling fintech innovation and digital financial services development'
);

-- Insert services
INSERT INTO services (name, slug, description, short_description, icon, features, technologies) VALUES 
('Web & Mobile Development', 'web-mobile-development', 'Custom web and mobile applications built with modern technologies and best practices for scalable, user-friendly solutions.', 'Custom web and mobile apps with modern tech stack', 'fas fa-code', 'Responsive Design,Cross-platform Compatibility,API Integration,Database Design,Performance Optimization', 'React,Vue.js,Angular,Node.js,Laravel,Flutter,React Native,MongoDB,MySQL,PostgreSQL'),
('UI/UX Design', 'ui-ux-design', 'User-centered design solutions that create engaging and intuitive digital experiences with focus on usability and conversion.', 'User-centered design for engaging digital experiences', 'fas fa-paint-brush', 'User Research,Wireframing,Prototyping,Visual Design,Usability Testing,Brand Identity', 'Figma,Adobe XD,Sketch,InVision,Adobe Creative Suite,Principle'),
('Tech Training & Mentorship', 'tech-training-mentorship', 'Comprehensive training programs and one-on-one mentorship to develop technical skills and advance careers in technology.', 'Skill development through training and mentorship', 'fas fa-graduation-cap', 'Bootcamp Programs,One-on-One Mentoring,Career Guidance,Certification Prep,Hands-on Projects', 'JavaScript,Python,Java,React,Node.js,Database Design,Git,Agile Methodologies'),
('Events & Hackathons', 'events-hackathons', 'Community events that bring together tech enthusiasts for learning, networking, and collaborative problem-solving.', 'Tech events fostering community and innovation', 'fas fa-users', 'Event Planning,Workshop Facilitation,Networking Sessions,Competition Management,Sponsor Coordination', 'Event Management,Community Building,Technical Workshops,Innovation Challenges'),
('AI & Emerging Technologies', 'ai-emerging-tech', 'Research and development in cutting-edge technologies including AI, machine learning, and blockchain solutions.', 'Innovation in AI and emerging technology solutions', 'fas fa-robot', 'Machine Learning Models,AI Integration,Blockchain Development,IoT Solutions,Data Analytics', 'Python,TensorFlow,PyTorch,Solidity,Arduino,Raspberry Pi,AWS,Google Cloud'),
('Partnership & Consultancy', 'partnership-consultancy', 'Strategic partnerships and technology consulting services for organizations looking to innovate and transform digitally.', 'Strategic tech consulting and partnership opportunities', 'fas fa-handshake', 'Technology Strategy,Digital Transformation,Partnership Development,Technical Audits,Innovation Consulting', 'Strategic Planning,Technology Assessment,Project Management,Business Analysis');

-- Insert team members
INSERT INTO team_members (full_name, position, bio, skills, github_url, linkedin_url, sort_order) VALUES 
('Jean Claude Niyonzima', 'Founder & CEO', 'Visionary leader with 8+ years in software development and tech entrepreneurship. Passionate about building Rwanda\'s tech ecosystem.', 'Leadership,Full-stack Development,Business Strategy,Community Building', 'https://github.com/jcniyonzima', 'https://linkedin.com/in/jcniyonzima', 1),
('Marie Uwimana', 'Chief Technology Officer', 'Tech innovator specializing in scalable architectures and emerging technologies. Leading our technical vision and development.', 'System Architecture,Cloud Computing,AI/ML,Team Leadership', 'https://github.com/marieuwimana', 'https://linkedin.com/in/marieuwimana', 2),
('Patrick Habimana', 'Community Manager', 'Community builder focused on creating inclusive spaces for tech growth and fostering collaboration among developers.', 'Community Management,Event Planning,Content Creation,Partnership Development', '', 'https://linkedin.com/in/patrickhabimana', 3),
('Sarah Mukamana', 'Lead UI/UX Designer', 'Creative designer with expertise in user-centered design and digital product strategy. Crafting beautiful, functional experiences.', 'UI/UX Design,User Research,Prototyping,Design Systems', 'https://github.com/sarahmukamana', 'https://linkedin.com/in/sarahmukamana', 4);

-- Insert portfolio projects (CodeMateRwa's completed projects)
INSERT INTO portfolio_projects (title, slug, description, short_description, client_name, project_type, technologies, features, challenges_solved, results_achieved, live_url, project_duration, team_size, completion_date, status, is_featured) VALUES 
('Rwanda Health Management System', 'rwanda-health-management', 'Comprehensive healthcare management platform serving 50+ health centers across Rwanda with patient records, appointment scheduling, and inventory management.', 'Healthcare platform serving 50+ centers nationwide', 'Ministry of Health Rwanda', 'web_development', 'Laravel,Vue.js,MySQL,Redis,Docker', 'Patient Management,Appointment Scheduling,Inventory Tracking,Reporting Dashboard,Multi-language Support', 'Digitized paper-based records,Streamlined appointment process,Real-time inventory tracking', '300% improvement in patient processing time,95% reduction in record errors,Serving 100,000+ patients', 'https://health.gov.rw', '8 months', 6, '2023-12-15', 'completed', TRUE),
('EduTech Learning Platform', 'edutech-learning-platform', 'Interactive e-learning platform for Rwandan universities with course management, virtual classrooms, and assessment tools.', 'E-learning platform for higher education', 'University of Rwanda', 'web_development', 'React,Node.js,MongoDB,WebRTC,AWS', 'Course Management,Virtual Classrooms,Assessment Tools,Progress Tracking,Mobile App', 'Remote learning infrastructure,Scalable video conferencing,Automated grading system', '85% student engagement increase,60% cost reduction in course delivery,20,000+ active users', 'https://learn.ur.ac.rw', '6 months', 5, '2023-10-20', 'completed', TRUE),
('AgriConnect Mobile App', 'agriconnect-mobile', 'Mobile application connecting farmers with buyers, providing market prices, weather updates, and agricultural best practices.', 'Farmer-to-market connection mobile platform', 'Rwanda Agriculture Board', 'mobile_app', 'Flutter,Firebase,Node.js,MongoDB', 'Market Price Updates,Weather Forecasts,Buyer-Seller Matching,Payment Integration,Offline Support', 'Market access for rural farmers,Real-time price information,Secure payment processing', '40% increase in farmer income,15,000+ registered farmers,500+ verified buyers', 'https://play.google.com/store/apps/details?id=rw.agriconnect', '4 months', 4, '2023-08-30', 'completed', TRUE),
('FinTech Payment Gateway', 'fintech-payment-gateway', 'Secure payment processing system for local businesses with mobile money integration and fraud detection.', 'Payment gateway with mobile money integration', 'Bank of Kigali', 'api', 'Node.js,PostgreSQL,Redis,Microservices', 'Payment Processing,Mobile Money Integration,Fraud Detection,API Management,Real-time Analytics', 'Unified payment interface,Enhanced security measures,Scalable transaction processing', '99.9% uptime,Processing $2M+ monthly,200+ integrated merchants', '', '10 months', 8, '2023-11-25', 'completed', TRUE),
('Smart City Dashboard', 'smart-city-dashboard', 'Real-time city management dashboard for Kigali with traffic monitoring, utility management, and citizen services.', 'City management dashboard with real-time monitoring', 'City of Kigali', 'web_development', 'React,Python,PostgreSQL,IoT Sensors,Grafana', 'Traffic Monitoring,Utility Management,Citizen Services,Data Visualization,Alert System', 'Centralized city data management,Real-time monitoring capabilities,Citizen engagement platform', '30% improvement in traffic flow,25% reduction in utility costs,50,000+ citizen interactions', 'https://dashboard.kigali.gov.rw', '12 months', 10, '2024-01-15', 'completed', TRUE),
('Tourism Rwanda Mobile App', 'tourism-rwanda-app', 'Comprehensive tourism app showcasing Rwanda\'s attractions with booking capabilities and virtual tours.', 'Tourism app with booking and virtual tours', 'Rwanda Development Board', 'mobile_app', 'React Native,Node.js,MongoDB,Stripe,AR/VR', 'Attraction Discovery,Booking System,Virtual Tours,Travel Planning,Offline Maps', 'Digital tourism promotion,Streamlined booking process,Immersive experience creation', '200% increase in online bookings,50,000+ app downloads,4.8/5 app store rating', 'https://apps.apple.com/app/visit-rwanda', '5 months', 6, '2023-09-10', 'completed', FALSE);

-- Insert testimonials
INSERT INTO testimonials (client_name, client_position, client_company, testimonial, rating, project_id, status, is_featured) VALUES 
('Dr. Agnes Binagwaho', 'Former Minister of Health', 'Ministry of Health Rwanda', 'CodeMateRwa delivered an exceptional healthcare management system that transformed how we serve our citizens. Their technical expertise and understanding of local needs made all the difference.', 5, 1, 'approved', TRUE),
('Prof. Alexandre Lyambabaje', 'Vice-Chancellor', 'University of Rwanda', 'The e-learning platform developed by CodeMateRwa revolutionized our educational delivery. Student engagement increased dramatically, and the system handles our scale perfectly.', 5, 2, 'approved', TRUE),
('Eng. Ildephonse Karengera', 'Director General', 'Rwanda Agriculture Board', 'AgriConnect has been a game-changer for our farmers. The app\'s user-friendly design and practical features have significantly improved market access and farmer incomes.', 5, 3, 'approved', TRUE),
('James Gatera', 'Head of Digital Banking', 'Bank of Kigali', 'CodeMateRwa\'s payment gateway solution exceeded our expectations. The security, reliability, and seamless integration capabilities are world-class.', 5, 4, 'approved', TRUE);

-- Insert sample community users and projects
INSERT INTO users (full_name, email, username, role, bio, skills, location, experience_level, github_url, linkedin_url) VALUES 
('Emmanuel Nkurunziza', 'emmanuel@example.com', 'emmanuelnk', 'member', 'Full-stack developer passionate about fintech solutions and blockchain technology.', 'JavaScript,React,Node.js,Solidity,Web3', 'Kigali, Rwanda', 'advanced', 'https://github.com/emmanuelnk', 'https://linkedin.com/in/emmanuelnk'),
('Grace Uwimana', 'grace@example.com', 'graceuwimana', 'member', 'Mobile app developer specializing in Flutter and React Native with focus on user experience.', 'Flutter,React Native,Dart,JavaScript,Firebase', 'Kigali, Rwanda', 'intermediate', 'https://github.com/graceuwimana', 'https://linkedin.com/in/graceuwimana'),
('David Mugisha', 'david@example.com', 'davidmugisha', 'member', 'Data scientist and AI enthusiast working on machine learning solutions for agriculture.', 'Python,TensorFlow,Pandas,Scikit-learn,SQL', 'Kigali, Rwanda', 'advanced', 'https://github.com/davidmugisha', 'https://linkedin.com/in/davidmugisha'),
('Keza Innovation Hub', 'info@kezahub.rw', 'kezahub', 'partner', 'Leading innovation hub supporting tech startups and entrepreneurs in Rwanda.', 'Startup Incubation,Mentorship,Funding,Networking', 'Kigali, Rwanda', 'expert', '', 'https://linkedin.com/company/kezahub');

-- Insert community projects
INSERT INTO projects (user_id, title, description, technologies, github_url, live_url, status, is_featured) VALUES 
(2, 'Crypto Wallet for Rwanda', 'Secure cryptocurrency wallet with mobile money integration for easy crypto-to-fiat conversion in Rwanda.', 'React,Node.js,Solidity,Web3.js,MongoDB', 'https://github.com/emmanuelnk/crypto-wallet-rw', 'https://cryptowallet.rw', 'published', TRUE),
(3, 'Maternal Health Tracker', 'Mobile app helping expectant mothers track pregnancy progress and connect with healthcare providers.', 'Flutter,Firebase,Node.js,MongoDB', 'https://github.com/graceuwimana/maternal-health', '', 'published', FALSE),
(4, 'Smart Farming Assistant', 'AI-powered mobile app providing crop recommendations and disease detection for smallholder farmers.', 'Python,TensorFlow,Flutter,FastAPI', 'https://github.com/davidmugisha/smart-farming', 'https://smartfarm.rw', 'published', TRUE);

-- Article categories table
CREATE TABLE article_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    color VARCHAR(7) DEFAULT '#3b82f6',
    icon VARCHAR(50),
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Article tags table
CREATE TABLE article_tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(50) UNIQUE NOT NULL,
    usage_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Article tag relationships
CREATE TABLE article_tag_relations (
    article_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (article_id, tag_id),
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES article_tags(id) ON DELETE CASCADE
);

-- Article comments table
CREATE TABLE article_comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    user_id INT,
    parent_id INT NULL,
    author_name VARCHAR(100),
    author_email VARCHAR(100),
    content TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'spam') DEFAULT 'pending',
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (parent_id) REFERENCES article_comments(id) ON DELETE CASCADE
);

-- Article likes table
CREATE TABLE article_likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    user_id INT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_like (article_id, user_id),
    UNIQUE KEY unique_ip_like (article_id, ip_address)
);

-- Insert default categories
INSERT INTO article_categories (name, slug, description, color, icon, sort_order) VALUES 
('Technology', 'technology', 'Latest tech trends, programming, and software development', '#3b82f6', 'fas fa-laptop-code', 1),
('Business', 'business', 'Entrepreneurship, startups, and business strategies', '#10b981', 'fas fa-briefcase', 2),
('Tutorial', 'tutorial', 'Step-by-step guides and how-to articles', '#f59e0b', 'fas fa-book-open', 3),
('News', 'news', 'Latest news and updates from tech industry', '#ef4444', 'fas fa-newspaper', 4),
('Opinion', 'opinion', 'Thought leadership and opinion pieces', '#8b5cf6', 'fas fa-comment-dots', 5),
('Case Study', 'case_study', 'Real-world project case studies and analysis', '#06b6d4', 'fas fa-chart-line', 6),
('Guide', 'guide', 'Comprehensive guides and documentation', '#84cc16', 'fas fa-map', 7),
('Review', 'review', 'Product and service reviews', '#f97316', 'fas fa-star', 8);

-- Insert sample tags
INSERT INTO article_tags (name, slug, usage_count) VALUES 
('React', 'react', 5),
('JavaScript', 'javascript', 8),
('Python', 'python', 6),
('Web Development', 'web-development', 10),
('Mobile Development', 'mobile-development', 4),
('AI/ML', 'ai-ml', 3),
('Blockchain', 'blockchain', 2),
('DevOps', 'devops', 3),
('UI/UX', 'ui-ux', 7),
('Startup', 'startup', 4);

-- Insert articles
INSERT INTO articles (user_id, author_id, title, slug, content, excerpt, category, tags, reading_time, meta_title, meta_description, status, is_featured, published_at) VALUES 
(2, 2, 'Building Fintech Solutions in Rwanda', 'building-fintech-solutions-rwanda', 'The fintech landscape in Rwanda is rapidly evolving with mobile money adoption and digital banking initiatives. This comprehensive guide explores the opportunities and challenges in developing financial technology solutions for the Rwandan market.\n\n## Market Overview\n\nRwanda has emerged as a leader in financial inclusion across Africa, with mobile money penetration reaching over 90% of the adult population. This creates unique opportunities for fintech innovation.\n\n## Key Technologies\n\n- Mobile Money APIs\n- Blockchain for transparency\n- AI for fraud detection\n- Cloud infrastructure\n\n## Challenges and Solutions\n\nDeveloping fintech solutions in Rwanda requires understanding local regulations, user behavior, and infrastructure limitations.', 'Exploring opportunities and challenges in Rwanda\'s fintech ecosystem and how to build successful financial technology solutions', 'technology', 'fintech,rwanda,mobile-money,blockchain,financial-inclusion', 8, 'Building Fintech Solutions in Rwanda - Complete Guide', 'Learn how to develop successful fintech solutions in Rwanda. Explore market opportunities, challenges, and best practices for financial technology.', 'published', TRUE, '2024-01-15 10:00:00'),
(3, 3, 'Mobile-First Design for African Markets', 'mobile-first-design-african-markets', 'Designing mobile applications for African markets requires understanding unique user behaviors, infrastructure constraints, and cultural preferences. This guide provides insights into creating effective mobile experiences.\n\n## Understanding the Context\n\nAfrican mobile users often face challenges like limited data, varying network quality, and diverse device capabilities.\n\n## Design Principles\n\n1. **Offline-First Approach**\n2. **Data-Conscious Design**\n3. **Inclusive Accessibility**\n4. **Cultural Sensitivity**\n\n## Best Practices\n\n- Optimize for low-end devices\n- Implement progressive loading\n- Use local languages and imagery\n- Consider payment preferences', 'Key considerations for mobile app design in Africa, focusing on user experience, accessibility, and cultural adaptation', 'tutorial', 'mobile-design,africa,ux,accessibility,cultural-design', 6, 'Mobile-First Design for African Markets - UX Guide', 'Master mobile app design for African markets. Learn about user behavior, infrastructure challenges, and cultural considerations.', 'published', FALSE, '2024-01-10 14:30:00'),
(4, 4, 'AI in Agriculture: Rwanda\'s Digital Transformation', 'ai-agriculture-rwanda-digital-transformation', 'Artificial intelligence is revolutionizing agriculture in Rwanda through precision farming, crop monitoring, and data-driven insights. This article explores current applications and future potential.\n\n## Current AI Applications\n\n### Crop Monitoring\nSatellite imagery and drone technology powered by AI help farmers monitor crop health and predict yields.\n\n### Weather Prediction\nMachine learning models provide accurate weather forecasts for better farming decisions.\n\n### Market Intelligence\nAI algorithms analyze market trends to help farmers optimize pricing and timing.\n\n## Success Stories\n\nSeveral Rwandan startups are already implementing AI solutions with measurable impact on farmer productivity and income.\n\n## Future Opportunities\n\nThe integration of IoT sensors, blockchain for supply chain transparency, and mobile AI applications presents exciting possibilities.', 'How AI is transforming Rwanda\'s agricultural sector through precision farming, data analytics, and smart technology solutions', 'case_study', 'ai,agriculture,rwanda,precision-farming,digital-transformation', 7, 'AI in Agriculture: Rwanda\'s Digital Transformation Story', 'Discover how artificial intelligence is revolutionizing agriculture in Rwanda. Learn about current applications and future opportunities.', 'published', TRUE, '2024-01-05 09:15:00');

-- Insert article tag relations
INSERT INTO article_tag_relations (article_id, tag_id) VALUES 
(1, 1), (1, 2), (1, 4), (1, 10),
(2, 5), (2, 9), (2, 4),
(3, 6), (3, 3), (3, 4);

-- Insert FAQs
INSERT INTO faqs (question, answer, category, sort_order) VALUES 
('What services does CodeMateRwa offer?', 'We offer web & mobile development, UI/UX design, tech training & mentorship, events & hackathons, AI & emerging technologies, and partnership & consultancy services.', 'services', 1),
('How can I join the CodeMateRwa community?', 'You can join by registering on our website. Membership is free and gives you access to our community features, events, and networking opportunities.', 'general', 2),
('Do you work with international clients?', 'Yes, while we\'re based in Rwanda, we work with clients globally. We have experience delivering projects for international organizations and businesses.', 'services', 3),
('What technologies do you specialize in?', 'We specialize in modern web technologies (React, Vue.js, Node.js), mobile development (Flutter, React Native), AI/ML (Python, TensorFlow), and cloud platforms (AWS, Google Cloud).', 'technical', 4),
('How can my organization become a partner?', 'Organizations can apply for partnership through our partners page. We review applications and approve partners who align with our mission of advancing Rwanda\'s tech ecosystem.', 'partnership', 5);

-- Insert sample contacts for demonstration
INSERT INTO contacts (name, email, phone, company, subject, message, contact_type, priority, status, source, created_at) VALUES 
('John Uwimana', 'john@techstartup.rw', '+250 788 123 456', 'TechStartup Rwanda', 'Partnership Opportunity', 'We are interested in exploring partnership opportunities with CodeMateRwa for our upcoming fintech project.', 'partnership', 'high', 'new', 'website', '2024-01-20 10:30:00'),
('Sarah Mukamana', 'sarah@university.ac.rw', '+250 789 654 321', 'University of Rwanda', 'Training Program Inquiry', 'We would like to discuss organizing a web development bootcamp for our computer science students.', 'service_inquiry', 'medium', 'read', 'email', '2024-01-19 14:15:00'),
('David Nkurunziza', 'david@gmail.com', '+250 787 987 654', '', 'Website Development Quote', 'I need a quote for developing an e-commerce website for my small business. Please contact me with pricing information.', 'service_inquiry', 'medium', 'replied', 'website', '2024-01-18 09:45:00'),
('Grace Uwimana', 'grace@ngo.org', '+250 786 456 789', 'Tech4Good NGO', 'Mobile App Development', 'Our NGO needs a mobile app to help farmers access market information. Can you help us with this project?', 'service_inquiry', 'high', 'in_progress', 'referral', '2024-01-17 16:20:00'),
('Emmanuel Habimana', 'emmanuel@bank.rw', '+250 785 321 987', 'Rwanda Development Bank', 'Technical Consultation', 'We need technical consultation for our digital transformation initiative. Please schedule a meeting.', 'general', 'urgent', 'new', 'phone', '2024-01-16 11:00:00');

-- Insert site settings
INSERT INTO site_settings (setting_key, setting_value, setting_type, description) VALUES 
('site_name', 'CodeMateRwa', 'text', 'Website name'),
('site_tagline', 'Empowering Rwanda\'s Tech Innovators', 'text', 'Website tagline'),
('contact_email', 'info@codematerwa.com', 'text', 'Primary contact email'),
('contact_phone', '+250 123 456 789', 'text', 'Primary contact phone'),
('address', 'Kigali, Rwanda', 'text', 'Business address'),
('social_linkedin', 'https://linkedin.com/company/codematerwa', 'text', 'LinkedIn profile URL'),
('social_github', 'https://github.com/codematerwa', 'text', 'GitHub organization URL'),
('social_twitter', 'https://twitter.com/codematerwa', 'text', 'Twitter profile URL'),
('social_instagram', 'https://instagram.com/codematerwa', 'text', 'Instagram profile URL');