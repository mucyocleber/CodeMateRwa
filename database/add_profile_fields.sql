-- Add profile fields to users table
ALTER TABLE users 
ADD COLUMN phone VARCHAR(20),
ADD COLUMN location VARCHAR(100),
ADD COLUMN bio TEXT,
ADD COLUMN experience_level ENUM('beginner', 'intermediate', 'advanced', 'expert') DEFAULT 'beginner',
ADD COLUMN hourly_rate DECIMAL(10,2) DEFAULT 0.00,
ADD COLUMN is_available_for_hire BOOLEAN DEFAULT FALSE,
ADD COLUMN github_url VARCHAR(255),
ADD COLUMN linkedin_url VARCHAR(255),
ADD COLUMN website_url VARCHAR(255),
ADD COLUMN avatar VARCHAR(255),
ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;