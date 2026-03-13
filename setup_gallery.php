<?php
require_once 'config/database.php';

try {
    // Create gallery table if not exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS gallery (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        type ENUM('image', 'video') DEFAULT 'image',
        image_url VARCHAR(500) NOT NULL,
        thumbnail_url VARCHAR(500) NULL,
        video_url VARCHAR(500) NULL,
        alt_text VARCHAR(255) NULL,
        description TEXT NULL,
        sort_order INT DEFAULT 0,
        is_active BOOLEAN DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Check if gallery has data
    $count = $pdo->query("SELECT COUNT(*) FROM gallery")->fetchColumn();
    
    if ($count == 0) {
        // Insert sample gallery data
        $gallery_items = [
            [
                'title' => 'Web Development Workshop',
                'type' => 'image',
                'image_url' => 'https://images.unsplash.com/photo-1517180102446-f3ece451e9d8?w=400&q=80',
                'alt_text' => 'Web development workshop session',
                'description' => 'Students learning modern web development',
                'sort_order' => 1
            ],
            [
                'title' => 'Mobile App Development',
                'type' => 'image', 
                'image_url' => 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=400&q=80',
                'alt_text' => 'Mobile app development',
                'description' => 'Creating innovative mobile applications',
                'sort_order' => 2
            ],
            [
                'title' => 'AI & Machine Learning',
                'type' => 'image',
                'image_url' => 'https://images.unsplash.com/photo-1555949963-aa79dcee981c?w=400&q=80',
                'alt_text' => 'AI and machine learning',
                'description' => 'Exploring artificial intelligence',
                'sort_order' => 3
            ],
            [
                'title' => 'Cloud Computing',
                'type' => 'image',
                'image_url' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=400&q=80',
                'alt_text' => 'Cloud computing infrastructure',
                'description' => 'Modern cloud solutions',
                'sort_order' => 4
            ],
            [
                'title' => 'Coding Tutorial',
                'type' => 'video',
                'image_url' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400&q=80',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400&q=80',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'alt_text' => 'Coding tutorial video',
                'description' => 'Learn programming fundamentals',
                'sort_order' => 5
            ],
            [
                'title' => 'Tech Innovation',
                'type' => 'image',
                'image_url' => 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=400&q=80',
                'alt_text' => 'Technology innovation',
                'description' => 'Latest tech innovations',
                'sort_order' => 6
            ]
        ];

        $stmt = $pdo->prepare("INSERT INTO gallery (title, type, image_url, thumbnail_url, video_url, alt_text, description, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)");
        
        foreach ($gallery_items as $item) {
            $stmt->execute([
                $item['title'],
                $item['type'],
                $item['image_url'],
                $item['thumbnail_url'] ?? null,
                $item['video_url'] ?? null,
                $item['alt_text'],
                $item['description'],
                $item['sort_order']
            ]);
        }
        
        echo "Gallery table created and populated with sample data!";
    } else {
        echo "Gallery table already has $count items.";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>