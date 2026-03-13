<?php
require_once 'config/database.php';

try {
    // Create articles table if it doesn't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS articles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        slug VARCHAR(255) UNIQUE NOT NULL,
        excerpt TEXT,
        short_description VARCHAR(500),
        content LONGTEXT,
        featured_image VARCHAR(500),
        published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        reading_time INT DEFAULT 5,
        category VARCHAR(100) DEFAULT 'technology',
        tags TEXT,
        views INT DEFAULT 0,
        likes INT DEFAULT 0,
        status ENUM('draft', 'published') DEFAULT 'published',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Insert sample articles
    $articles = [
        [
            'title' => 'Rwanda\'s Digital Transformation Journey',
            'slug' => 'rwanda-digital-transformation',
            'excerpt' => 'Exploring how Rwanda is becoming a leading digital hub in East Africa through innovative technology solutions.',
            'content' => 'Rwanda has made significant strides in digital transformation, positioning itself as a leader in technology adoption across East Africa...',
            'category' => 'technology',
            'reading_time' => 5,
            'tags' => 'rwanda, digital transformation, technology, east africa'
        ],
        [
            'title' => 'Building Scalable APIs with Node.js',
            'slug' => 'building-scalable-apis-nodejs',
            'excerpt' => 'Learn best practices for creating robust and scalable REST APIs using Node.js and Express.',
            'content' => 'Building scalable APIs is crucial for modern web applications. In this tutorial, we\'ll explore best practices...',
            'category' => 'tutorial',
            'reading_time' => 8,
            'tags' => 'nodejs, api, express, backend, tutorial'
        ],
        [
            'title' => 'React Best Practices for 2024',
            'slug' => 'react-best-practices-2024',
            'excerpt' => 'Discover the latest React patterns and best practices that will make your applications more maintainable.',
            'content' => 'React continues to evolve, and with it, the best practices for building modern applications...',
            'category' => 'frontend',
            'reading_time' => 6,
            'tags' => 'react, javascript, frontend, best practices'
        ],
        [
            'title' => 'Mobile App Development in Rwanda',
            'slug' => 'mobile-app-development-rwanda',
            'excerpt' => 'The growing mobile app market in Rwanda and opportunities for local developers.',
            'content' => 'Rwanda\'s mobile penetration continues to grow, creating opportunities for local app developers...',
            'category' => 'mobile',
            'reading_time' => 7,
            'tags' => 'mobile, rwanda, app development, flutter'
        ],
        [
            'title' => 'Database Design Fundamentals',
            'slug' => 'database-design-fundamentals',
            'excerpt' => 'Essential principles for designing efficient and scalable database schemas.',
            'content' => 'Good database design is the foundation of any successful application...',
            'category' => 'backend',
            'reading_time' => 10,
            'tags' => 'database, mysql, design, backend'
        ],
        [
            'title' => 'UI/UX Design Trends in Africa',
            'slug' => 'ui-ux-design-trends-africa',
            'excerpt' => 'How African designers are shaping global UI/UX trends with local insights.',
            'content' => 'African designers bring unique perspectives to global design challenges...',
            'category' => 'design',
            'reading_time' => 4,
            'tags' => 'design, ui, ux, africa, trends'
        ]
    ];

    foreach ($articles as $article) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO articles (title, slug, excerpt, content, category, reading_time, tags, featured_image, views, likes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $article['title'],
            $article['slug'],
            $article['excerpt'],
            $article['content'],
            $article['category'],
            $article['reading_time'],
            $article['tags'],
            'article-' . $article['slug'] . '.jpg',
            rand(50, 500),
            rand(10, 100)
        ]);
    }

    // Insert sample events
    $events = [
        [
            'title' => 'Full-Stack Development Bootcamp',
            'slug' => 'fullstack-bootcamp-2024',
            'short_description' => 'Join our intensive 3-day bootcamp covering modern web development technologies.',
            'description' => 'A comprehensive bootcamp covering React, Node.js, MongoDB, and deployment strategies.',
            'event_type' => 'bootcamp',
            'format' => 'hybrid',
            'venue_name' => 'Kigali Innovation Hub',
            'city' => 'Kigali',
            'event_date' => date('Y-m-d H:i:s', strtotime('+7 days 14:00')),
            'status' => 'published'
        ],
        [
            'title' => 'Tech Innovation Summit 2024',
            'slug' => 'tech-summit-2024',
            'short_description' => 'Rwanda\'s premier technology innovation summit featuring industry leaders.',
            'description' => 'Connect with tech leaders, startups, and innovators shaping Rwanda\'s digital future.',
            'event_type' => 'conference',
            'format' => 'in_person',
            'venue_name' => 'Kigali Convention Centre',
            'city' => 'Kigali',
            'event_date' => date('Y-m-d H:i:s', strtotime('+14 days 09:00')),
            'status' => 'published'
        ]
    ];

    foreach ($events as $event) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO events (title, slug, short_description, description, event_type, format, venue_name, city, event_date, status, featured_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $event['title'],
            $event['slug'],
            $event['short_description'],
            $event['description'],
            $event['event_type'],
            $event['format'],
            $event['venue_name'],
            $event['city'],
            $event['event_date'],
            $event['status'],
            'event-' . $event['slug'] . '.jpg'
        ]);
    }

    echo "Sample content added successfully!<br>";
    echo "Articles added: " . count($articles) . "<br>";
    echo "Events added: " . count($events) . "<br>";
    echo "<a href='index.php'>View Homepage</a>";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>