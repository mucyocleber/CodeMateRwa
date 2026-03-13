-- Migration script to enhance partners table
USE codematerwa;

-- Drop existing partners table and recreate with enhanced structure
DROP TABLE IF EXISTS partnership_requests;
DROP TABLE IF EXISTS partners;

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