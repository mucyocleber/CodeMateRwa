-- Admin Notifications Table
USE codematerwa;
CREATE TABLE IF NOT EXISTS admin_notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NULL,
    type VARCHAR(50) NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admin_users(id) ON DELETE CASCADE
);

-- Sample notifications for testing
INSERT INTO admin_notifications (admin_id, type, title, message, is_read, created_at) VALUES
(NULL, 'user_register', 'New user registered', 'John Doe just registered on the website', FALSE, NOW() - INTERVAL 2 MINUTE),
(NULL, 'subscriber', 'New newsletter subscriber', 'jane@example.com subscribed to newsletter', FALSE, NOW() - INTERVAL 5 MINUTE),
(NULL, 'application', 'New job application', 'Application received for Developer position', FALSE, NOW() - INTERVAL 15 MINUTE),
(NULL, 'contact', 'New contact form', 'Contact form submitted by visitor', TRUE, NOW() - INTERVAL 1 HOUR),
(NULL, 'system', 'System backup completed', 'Daily backup completed successfully', TRUE, NOW() - INTERVAL 2 HOUR);