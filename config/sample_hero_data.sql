-- Sample Hero Slides Data
INSERT INTO hero_slides (
    title, subtitle, description, 
    background_image, overlay_opacity,
    cta_primary_text, cta_primary_link, cta_primary_style,
    cta_secondary_text, cta_secondary_link, cta_secondary_style,
    text_alignment, animation_type, is_active, sort_order, display_duration
) VALUES 
(
    'Transforming Rwanda Through Digital Innovation',
    'Where Innovation Meets Impact',
    'Connecting visionary developers, entrepreneurs, and tech leaders to build Rwanda\'s digital future together.',
    'images/hero_slider/hero1.jpg',
    0.6,
    'Join Community',
    'community.php',
    'primary',
    'Explore Projects',
    'projects.php',
    'secondary',
    'center',
    'fade',
    1,
    1,
    5000
),
(
    'Building Tomorrow\'s Solutions Today',
    'Innovation Hub of East Africa',
    'From fintech innovations to e-governance platforms, we\'re creating sustainable digital solutions that drive real transformation.',
    'images/hero_slider/hero2.jpg',
    0.5,
    'Our Services',
    'services.php',
    'primary',
    'View Portfolio',
    'projects.php',
    'secondary',
    'center',
    'slide_left',
    1,
    2,
    5000
),
(
    'Empowering Rwanda\'s Tech Ecosystem',
    'Leading Africa\'s Digital Revolution',
    'Join a thriving community of innovators positioning Rwanda as a global leader in technology and digital transformation.',
    'images/hero_slider/hero3.jpg',
    0.7,
    'Get Started',
    'contact.php',
    'primary',
    'Learn More',
    'about.php',
    'secondary',
    'center',
    'slide_right',
    1,
    3,
    5000
);

-- Sample Company Stats Data
INSERT INTO company_stats (
    stat_name, stat_value, stat_label, description,
    icon, color, animation_type, count_from, count_to, count_suffix,
    category, is_active, sort_order
) VALUES 
(
    'active_projects',
    '150+',
    'Active Projects',
    'Innovative projects transforming industries across Rwanda',
    'fas fa-laptop-code',
    '#3b82f6',
    'counter',
    0,
    150,
    '+',
    'projects',
    1,
    1
),
(
    'community_members',
    '2500+',
    'Community Members',
    'Passionate developers and tech enthusiasts in our network',
    'fas fa-users',
    '#10b981',
    'counter',
    0,
    2500,
    '+',
    'clients',
    1,
    2
),
(
    'years_experience',
    '8+',
    'Years Experience',
    'Years of excellence in digital innovation and technology solutions',
    'fas fa-calendar-alt',
    '#f59e0b',
    'counter',
    0,
    8,
    '+',
    'experience',
    1,
    3
),
(
    'success_rate',
    '98%',
    'Success Rate',
    'Project completion rate with client satisfaction guarantee',
    'fas fa-chart-line',
    '#8b5cf6',
    'counter',
    0,
    98,
    '%',
    'custom',
    1,
    4
);

-- Sample Site Settings for Hero Section
INSERT INTO site_settings (setting_key, setting_value, setting_type, category, description, is_required, sort_order) VALUES 
('hero_auto_slide', 'true', 'boolean', 'hero', 'Enable automatic slide transitions', 0, 1),
('hero_slide_duration', '5000', 'number', 'hero', 'Duration for each slide in milliseconds', 0, 2),
('hero_animation_speed', '800', 'number', 'hero', 'Animation transition speed in milliseconds', 0, 3),
('hero_show_stats', 'true', 'boolean', 'hero', 'Display company statistics in hero section', 0, 4),
('hero_show_scroll_indicator', 'true', 'boolean', 'hero', 'Show scroll down indicator', 0, 5);