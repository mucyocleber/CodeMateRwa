ALTER TABLE internship_applications 
ADD COLUMN entry_source ENUM('Online', 'Admin') DEFAULT 'Online' NOT NULL;