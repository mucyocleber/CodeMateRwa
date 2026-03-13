-- =====================================================
-- CodeMateRwa Internship Management System
-- =====================================================
-- Description: Online internship application system for university students (L3-L5)
-- Price: 30,000 FRW with screenshot payment verification
-- Author: CodeMateRwa Development Team
-- Version: 1.0
-- Created: 2024
-- =====================================================

-- =====================================================
-- 1. MAIN APPLICATION TABLE
-- =====================================================

CREATE TABLE internship_applications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    application_number VARCHAR(20) UNIQUE NOT NULL,
    
    -- Personal Information
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('Male', 'Female') NOT NULL,
    
    -- Academic Information
    school_name VARCHAR(150) NOT NULL,
    school_level ENUM('L3', 'L4', 'L5') NOT NULL,
    school_combination ENUM('Software Development', 'Computer Science', 'Information Technology', 'Web Development', 'Mobile App Development', 'Database Management') NOT NULL,
    current_gpa DECIMAL(3,2),
    expected_graduation DATE,
    
    -- Emergency Contact
    emergency_contact_name VARCHAR(100) NOT NULL,
    emergency_contact_phone VARCHAR(20) NOT NULL,
    emergency_contact_relationship ENUM('Parent', 'Guardian', 'Sibling', 'Relative', 'Friend') NOT NULL,
    
    -- Address Information
    province VARCHAR(50) NOT NULL,
    district VARCHAR(50) NOT NULL,
    sector VARCHAR(50) NOT NULL,
    cell VARCHAR(50) NOT NULL,
    
    -- Internship Preferences
    preferred_track ENUM('Frontend Development', 'Backend Development', 'Full-Stack Development', 'Mobile App Development', 'Database Development', 'DevOps Engineering') NOT NULL,
    preferred_duration ENUM('1 Month', '2 Months', '3 Months') NOT NULL,
    preferred_start_date DATE NOT NULL,
    
    -- Technical Skills
    programming_languages JSON,
    frameworks_known JSON,
    computer_skills TEXT,
    github_profile VARCHAR(255),
    portfolio_url VARCHAR(255),
    previous_internships TEXT,
    motivation_letter TEXT NOT NULL,
    
    -- Payment Information
    payment_amount DECIMAL(10,2) DEFAULT 30000.00 NOT NULL,
    payment_method ENUM('Mobile Money', 'Bank Transfer', 'Cash') NOT NULL,
    payment_phone VARCHAR(20),
    payment_reference VARCHAR(100),
    payment_screenshot VARCHAR(255) NOT NULL,
    
    -- Status Management
    payment_status ENUM('Pending', 'Verified', 'Rejected') DEFAULT 'Pending',
    application_status ENUM('Submitted', 'Payment Pending', 'Under Review', 'Accepted', 'Rejected', 'Waitlisted') DEFAULT 'Payment Pending',
    
    -- Administrative Fields
    entry_source ENUM('Online', 'Admin') DEFAULT 'Online' NOT NULL,
    payment_verified_by INT NULL,
    payment_verified_at TIMESTAMP NULL,
    reviewed_by INT NULL,
    reviewed_at TIMESTAMP NULL,
    admin_notes TEXT,
    
    -- Audit Trail
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Indexes
    INDEX idx_email (email),
    INDEX idx_phone (phone),
    INDEX idx_application_number (application_number),
    INDEX idx_payment_status (payment_status),
    INDEX idx_application_status (application_status),
    INDEX idx_school_level (school_level),
    INDEX idx_preferred_track (preferred_track),
    INDEX idx_created_date (created_at)
);

-- =====================================================
-- 2. ACCEPTED INTERNS MANAGEMENT TABLE
-- =====================================================

CREATE TABLE internships (
    id INT PRIMARY KEY AUTO_INCREMENT,
    application_id INT NOT NULL,
    intern_id VARCHAR(20) UNIQUE NOT NULL,
    
    -- Student Information
    student_name VARCHAR(100) NOT NULL,
    student_email VARCHAR(100) NOT NULL,
    student_phone VARCHAR(20) NOT NULL,
    school_name VARCHAR(150) NOT NULL,
    school_level ENUM('L3', 'L4', 'L5') NOT NULL,
    school_combination VARCHAR(100) NOT NULL,
    
    -- Internship Assignment
    assigned_track ENUM('Frontend Development', 'Backend Development', 'Full-Stack Development', 'Mobile App Development', 'Database Development', 'DevOps Engineering') NOT NULL,
    supervisor_id INT,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    
    -- Progress Tracking
    status ENUM('Active', 'Completed', 'Terminated', 'On Hold') DEFAULT 'Active',
    progress_percentage INT DEFAULT 0 CHECK (progress_percentage >= 0 AND progress_percentage <= 100),
    
    -- Evaluation
    weekly_reports JSON,
    final_evaluation TEXT,
    certificate_issued BOOLEAN DEFAULT FALSE,
    certificate_file VARCHAR(255),
    
    -- Audit Trail
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Foreign Keys
    FOREIGN KEY (application_id) REFERENCES internship_applications(id) ON DELETE CASCADE,
    
    -- Indexes
    INDEX idx_intern_id (intern_id),
    INDEX idx_application_id (application_id),
    INDEX idx_status (status),
    INDEX idx_track (assigned_track),
    INDEX idx_dates (start_date, end_date)
);

-- =====================================================
-- 3. PAYMENT VERIFICATION LOG TABLE
-- =====================================================

CREATE TABLE payment_verifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    application_id INT NOT NULL,
    
    verified_by INT NOT NULL,
    verification_status ENUM('Approved', 'Rejected') NOT NULL,
    verification_notes TEXT,
    
    payment_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    payment_reference VARCHAR(100),
    
    verified_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (application_id) REFERENCES internship_applications(id) ON DELETE CASCADE,
    
    INDEX idx_application (application_id),
    INDEX idx_verified_by (verified_by),
    INDEX idx_verification_date (verified_at)
);

-- =====================================================
-- 4. SAMPLE DATA
-- =====================================================

INSERT INTO internship_applications (
    application_number, full_name, email, phone, date_of_birth, gender,
    school_name, school_level, school_combination,
    emergency_contact_name, emergency_contact_phone, emergency_contact_relationship,
    province, district, sector, cell,
    preferred_track, preferred_duration, preferred_start_date,
    programming_languages, frameworks_known, motivation_letter,
    payment_method, payment_phone, payment_reference, payment_screenshot,
    payment_status, application_status, entry_source
) VALUES 
(
    'INT2024001', 
    'Uwimana Jean Claude', 
    'jean.uwimana@gmail.com', 
    '+250788123456', 
    '2002-03-15', 
    'Male',
    'University of Rwanda', 
    'L5', 
    'Software Development',
    'Uwimana Pierre', 
    '+250788654321', 
    'Parent',
    'Kigali City', 
    'Nyarugenge', 
    'Nyarugenge', 
    'Rugenge',
    'Full-Stack Development', 
    '3 Months', 
    '2024-02-01',
    '["JavaScript", "PHP", "Python"]', 
    '["React", "Laravel", "Node.js"]',
    'I am passionate about technology and want to learn full-stack development.',
    'Mobile Money', 
    '+250788123456', 
    'MM240115001', 
    'uploads/payments/payment_proof_001.svg',
    'Verified', 
    'Accepted',
    'Online'
),
(
    'INT2024002', 
    'Mukamana Grace', 
    'grace.mukamana@gmail.com', 
    '+250789234567', 
    '2003-08-22', 
    'Female',
    'AUCA', 
    'L4', 
    'Computer Science',
    'Mukamana Alice', 
    '+250789876543', 
    'Parent',
    'Kigali City', 
    'Nyarugenge', 
    'Kimisagara', 
    'Kimisagara',
    'Frontend Development', 
    '2 Months', 
    '2024-02-15',
    '["HTML", "CSS", "JavaScript"]', 
    '["Bootstrap", "jQuery"]',
    'I want to specialize in frontend development and create beautiful user interfaces.',
    'Mobile Money', 
    '+250789234567', 
    'MM240116002', 
    'uploads/payments/payment_proof_002.svg',
    'Verified', 
    'Under Review',
    'Online'
);

-- =====================================================
-- 5. TRIGGERS FOR AUTO-GENERATION
-- =====================================================

DELIMITER //
CREATE TRIGGER trg_generate_application_number 
BEFORE INSERT ON internship_applications
FOR EACH ROW
BEGIN
    DECLARE next_num INT DEFAULT 1;
    
    SELECT COALESCE(MAX(CAST(SUBSTRING(application_number, 8) AS UNSIGNED)), 0) + 1 
    INTO next_num 
    FROM internship_applications 
    WHERE application_number LIKE CONCAT('INT', YEAR(NOW()), '%');
    
    SET NEW.application_number = CONCAT('INT', YEAR(NOW()), LPAD(next_num, 3, '0'));
END//
DELIMITER ;

DELIMITER //
CREATE TRIGGER trg_generate_intern_id
BEFORE INSERT ON internships
FOR EACH ROW
BEGIN
    DECLARE next_num INT DEFAULT 1;
    
    SELECT COALESCE(MAX(CAST(SUBSTRING(intern_id, 8) AS UNSIGNED)), 0) + 1 
    INTO next_num 
    FROM internships 
    WHERE intern_id LIKE CONCAT('INS', YEAR(NOW()), '%');
    
    SET NEW.intern_id = CONCAT('INS', YEAR(NOW()), LPAD(next_num, 3, '0'));
END//
DELIMITER ;

-- =====================================================
-- 6. DATABASE UPDATES FOR EXISTING INSTALLATIONS
-- =====================================================

-- Add entry_source column if it doesn't exist (for existing databases)
ALTER TABLE internship_applications 
ADD COLUMN IF NOT EXISTS entry_source ENUM('Online', 'Admin') DEFAULT 'Online' NOT NULL;