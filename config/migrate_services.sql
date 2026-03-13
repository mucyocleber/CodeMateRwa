-- Migration script to fix services table structure
USE codematerwa;

-- Update complexity_level ENUM to match form options
ALTER TABLE services MODIFY COLUMN complexity_level ENUM('basic', 'standard', 'advanced', 'enterprise') DEFAULT 'standard';

-- Ensure target_audience ENUM has all required values
ALTER TABLE services MODIFY COLUMN target_audience ENUM('startups', 'small_business', 'enterprise', 'individuals', 'all') DEFAULT 'all';

-- Update any existing 'premium' values to 'advanced'
UPDATE services SET complexity_level = 'advanced' WHERE complexity_level = 'premium';