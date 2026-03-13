-- Update existing records to add entry_source field
-- This script should be run after adding the entry_source column

-- Add the entry_source column if it doesn't exist
ALTER TABLE internship_applications 
ADD COLUMN IF NOT EXISTS entry_source ENUM('Online', 'Admin') DEFAULT 'Online' NOT NULL;

-- Update existing records to set entry_source as 'Online' (default for existing applications)
UPDATE internship_applications 
SET entry_source = 'Online' 
WHERE entry_source IS NULL OR entry_source = '';