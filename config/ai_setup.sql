-- Create AI knowledge base table
CREATE TABLE IF NOT EXISTS ai_knowledge_base (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content LONGTEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default knowledge base content
INSERT INTO ai_knowledge_base (content) VALUES 
('CodeMateRwa is a leading technology company based in Kigali, Rwanda, specializing in web development, mobile app development, UI/UX design, and digital solutions.

Our Services:
- Web Development: Custom websites, e-commerce platforms, web applications
- Mobile App Development: iOS and Android applications
- UI/UX Design: User interface and user experience design
- Digital Marketing: SEO, social media marketing, content marketing
- Consulting: Technology consulting and digital transformation

Contact Information:
- Email: codematerwa@gmail.com
- Phone: +250791291980
- WhatsApp: +250781697097
- Location: Kigali, Rwanda

We are committed to transforming Rwanda\'s digital landscape through innovative technology solutions and community-driven development. Our team of experienced developers and designers work closely with clients to deliver high-quality, scalable solutions that meet their business needs.

Business Hours: Monday to Friday, 8:00 AM to 6:00 PM (CAT)

We offer free consultations for new projects and provide ongoing support and maintenance for all our solutions.')
ON DUPLICATE KEY UPDATE content = VALUES(content);