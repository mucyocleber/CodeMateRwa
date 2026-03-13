-- Social media links table
CREATE TABLE IF NOT EXISTS social_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform VARCHAR(50) NOT NULL,
    url VARCHAR(255) NOT NULL,
    icon_class VARCHAR(100) NOT NULL,
    color VARCHAR(20) NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default social media links
INSERT IGNORE INTO social_links (platform, url, icon_class, color, is_active, sort_order) VALUES
('LinkedIn', 'https://linkedin.com/company/codematerwa', 'fab fa-linkedin-in', '#0077b5', TRUE, 1),
('GitHub', 'https://github.com/codematerwa', 'fab fa-github', '#333', TRUE, 2),
('Twitter', 'https://twitter.com/codematerwa', 'fab fa-twitter', '#1da1f2', TRUE, 3),
('Instagram', 'https://instagram.com/codematerwa', 'fab fa-instagram', 'linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%)', TRUE, 4),
('YouTube', 'https://youtube.com/@codematerwa', 'fab fa-youtube', '#ff0000', TRUE, 5);