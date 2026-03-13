-- Internship Management Table for CodeMateRwa
-- Supports students from different academic levels (L3, L4, L5)

CREATE TABLE internships (
    id INT PRIMARY KEY AUTO_INCREMENT,
    
    -- Student Information
    student_name VARCHAR(100) NOT NULL,
    student_email VARCHAR(100) NOT NULL UNIQUE,
    student_phone VARCHAR(20),
    academic_level ENUM('L3', 'L4', 'L5') NOT NULL,
    university VARCHAR(100) NOT NULL,
    field_of_study VARCHAR(100) NOT NULL,
    
    -- Internship Details
    internship_title VARCHAR(150) NOT NULL,
    department ENUM('Development', 'Design', 'Marketing', 'Project Management', 'Data Science', 'DevOps', 'QA Testing') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    duration_months INT GENERATED ALWAYS AS (TIMESTAMPDIFF(MONTH, start_date, end_date)) STORED,
    
    -- Status & Progress
    status ENUM('Applied', 'Interview', 'Accepted', 'Active', 'Completed', 'Cancelled') DEFAULT 'Applied',
    progress_percentage INT DEFAULT 0 CHECK (progress_percentage >= 0 AND progress_percentage <= 100),
    
    -- Supervisor & Mentorship
    supervisor_id INT,
    mentor_notes TEXT,
    
    -- Skills & Requirements
    required_skills JSON,
    current_skills JSON,
    learning_objectives TEXT,
    
    -- Documents & Portfolio
    cv_file VARCHAR(255),
    portfolio_url VARCHAR(255),
    cover_letter TEXT,
    
    -- Evaluation & Feedback
    monthly_evaluations JSON,
    final_grade DECIMAL(3,2),
    completion_certificate VARCHAR(255),
    
    -- Administrative
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT,
    
    -- Indexes
    INDEX idx_student_email (student_email),
    INDEX idx_academic_level (academic_level),
    INDEX idx_status (status),
    INDEX idx_department (department),
    INDEX idx_dates (start_date, end_date),
    
    -- Foreign Keys (assuming these tables exist)
    FOREIGN KEY (supervisor_id) REFERENCES team_members(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Sample data for different academic levels
INSERT INTO internships (
    student_name, student_email, student_phone, academic_level, university, field_of_study,
    internship_title, department, start_date, end_date, status,
    required_skills, current_skills, learning_objectives, cv_file, portfolio_url
) VALUES 
(
    'Jean Baptiste Uwimana', 'jean.uwimana@student.ur.ac.rw', '+250788123456', 'L5',
    'University of Rwanda', 'Computer Science',
    'Full-Stack Developer Intern', 'Development', '2024-01-15', '2024-07-15', 'Active',
    '["React", "Node.js", "MongoDB", "Git", "REST APIs"]',
    '["JavaScript", "HTML", "CSS", "Python", "MySQL"]',
    'Master modern web development stack and contribute to real client projects',
    'uploads/internships/cv_jean_uwimana.pdf', 'https://github.com/jeanuwimana'
),
(
    'Marie Claire Mukamana', 'marie.mukamana@auca.ac.rw', '+250789234567', 'L4',
    'Adventist University of Central Africa', 'Information Technology',
    'UI/UX Design Intern', 'Design', '2024-02-01', '2024-06-01', 'Active',
    '["Figma", "Adobe XD", "Prototyping", "User Research", "Wireframing"]',
    '["Photoshop", "Illustrator", "Basic HTML/CSS"]',
    'Learn user-centered design principles and create professional UI/UX portfolios',
    'uploads/internships/cv_marie_mukamana.pdf', 'https://behance.net/mariemukamana'
),
(
    'Patrick Niyonshuti', 'patrick.niyonshuti@iprc.ac.rw', '+250787345678', 'L3',
    'IPRC Kigali', 'Software Development',
    'Junior Developer Intern', 'Development', '2024-03-01', '2024-08-01', 'Interview',
    '["PHP", "Laravel", "MySQL", "Git", "Basic Frontend"]',
    '["PHP", "HTML", "CSS", "JavaScript"]',
    'Build foundational development skills and work on small projects',
    'uploads/internships/cv_patrick_niyonshuti.pdf', NULL
);

-- Internship Applications Table (for tracking applications before acceptance)
CREATE TABLE internship_applications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    
    -- Applicant Info
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    academic_level ENUM('L3', 'L4', 'L5') NOT NULL,
    university VARCHAR(100) NOT NULL,
    field_of_study VARCHAR(100) NOT NULL,
    current_year INT NOT NULL,
    gpa DECIMAL(3,2),
    
    -- Application Details
    preferred_department ENUM('Development', 'Design', 'Marketing', 'Project Management', 'Data Science', 'DevOps', 'QA Testing') NOT NULL,
    preferred_start_date DATE NOT NULL,
    available_duration_months INT NOT NULL,
    
    -- Documents
    cv_file VARCHAR(255) NOT NULL,
    cover_letter TEXT NOT NULL,
    portfolio_url VARCHAR(255),
    transcript_file VARCHAR(255),
    
    -- Skills Assessment
    technical_skills JSON,
    programming_languages JSON,
    tools_experience JSON,
    previous_experience TEXT,
    
    -- Application Status
    status ENUM('Submitted', 'Under Review', 'Interview Scheduled', 'Accepted', 'Rejected', 'Waitlisted') DEFAULT 'Submitted',
    interview_date DATETIME,
    interview_notes TEXT,
    
    -- Timestamps
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL,
    decision_date TIMESTAMP NULL,
    
    -- Admin fields
    reviewed_by INT,
    
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_academic_level (academic_level),
    INDEX idx_department (preferred_department),
    INDEX idx_applied_date (applied_at),
    
    FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Internship Tasks/Projects Table
CREATE TABLE internship_tasks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    internship_id INT NOT NULL,
    
    task_title VARCHAR(150) NOT NULL,
    task_description TEXT NOT NULL,
    task_type ENUM('Project', 'Learning', 'Research', 'Documentation', 'Testing', 'Presentation') NOT NULL,
    
    assigned_date DATE NOT NULL,
    due_date DATE NOT NULL,
    completion_date DATE NULL,
    
    status ENUM('Assigned', 'In Progress', 'Review', 'Completed', 'Cancelled') DEFAULT 'Assigned',
    priority ENUM('Low', 'Medium', 'High', 'Critical') DEFAULT 'Medium',
    
    estimated_hours INT,
    actual_hours INT,
    
    supervisor_feedback TEXT,
    intern_notes TEXT,
    
    deliverables JSON,
    resources JSON,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (internship_id) REFERENCES internships(id) ON DELETE CASCADE,
    
    INDEX idx_internship (internship_id),
    INDEX idx_status (status),
    INDEX idx_due_date (due_date)
);

-- Monthly Evaluation Table
CREATE TABLE internship_evaluations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    internship_id INT NOT NULL,
    
    evaluation_month DATE NOT NULL,
    supervisor_id INT NOT NULL,
    
    -- Performance Ratings (1-5 scale)
    technical_skills_rating INT CHECK (technical_skills_rating >= 1 AND technical_skills_rating <= 5),
    communication_rating INT CHECK (communication_rating >= 1 AND communication_rating <= 5),
    teamwork_rating INT CHECK (teamwork_rating >= 1 AND teamwork_rating <= 5),
    initiative_rating INT CHECK (initiative_rating >= 1 AND initiative_rating <= 5),
    punctuality_rating INT CHECK (punctuality_rating >= 1 AND punctuality_rating <= 5),
    
    overall_rating DECIMAL(2,1) GENERATED ALWAYS AS (
        (technical_skills_rating + communication_rating + teamwork_rating + initiative_rating + punctuality_rating) / 5
    ) STORED,
    
    -- Feedback
    strengths TEXT,
    areas_for_improvement TEXT,
    goals_next_month TEXT,
    supervisor_comments TEXT,
    intern_self_assessment TEXT,
    
    -- Attendance
    days_present INT DEFAULT 0,
    days_absent INT DEFAULT 0,
    total_working_days INT DEFAULT 22,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (internship_id) REFERENCES internships(id) ON DELETE CASCADE,
    FOREIGN KEY (supervisor_id) REFERENCES team_members(id) ON DELETE RESTRICT,
    
    UNIQUE KEY unique_monthly_eval (internship_id, evaluation_month),
    INDEX idx_evaluation_month (evaluation_month)
);