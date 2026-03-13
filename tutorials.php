<?php
$page_title = 'Tutorials - CodeMateRwa';
require_once 'includes/header.php';
require_once 'config/database.php';

// Get tutorials from database
try {
    $stmt = $pdo->query("SELECT * FROM tutorials WHERE status = 'published' ORDER BY created_at DESC");
    $tutorials = $stmt->fetchAll();
} catch (Exception $e) {
    $tutorials = [];
}
?>

<div class="container">
    <main class="tutorials-page">
        <!-- Hero Section -->
        <section class="tutorials-hero">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Learn & Grow</span>
                </div>
                <h1>Tech <span class="highlight">Tutorials</span></h1>
                <p>Step-by-step guides and tutorials to master modern web development and programming skills.</p>
            </div>
        </section>

        <!-- Filter Tabs -->
        <section class="filter-section">
            <div class="filter-tabs">
                <button class="filter-btn active" data-filter="all">All Tutorials</button>
                <button class="filter-btn" data-filter="web">Web Development</button>
                <button class="filter-btn" data-filter="mobile">Mobile Apps</button>
                <button class="filter-btn" data-filter="backend">Backend</button>
                <button class="filter-btn" data-filter="database">Database</button>
            </div>
        </section>

        <!-- Tutorials Grid -->
        <section class="tutorials-section">
            <div class="tutorials-grid">
                <?php if (!empty($tutorials)): ?>
                    <?php foreach ($tutorials as $tutorial): ?>
                        <div class="tutorial-card" data-category="<?= strtolower($tutorial['category']) ?>">
                            <div class="tutorial-image">
                                <?php if (!empty($tutorial['featured_image'])): ?>
                                    <img src="uploads/tutorials/<?= htmlspecialchars($tutorial['featured_image']) ?>" alt="<?= htmlspecialchars($tutorial['title']) ?>">
                                <?php else: ?>
                                    <div class="tutorial-placeholder">
                                        <i class="fas fa-play-circle"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="tutorial-duration"><?= $tutorial['duration'] ?></div>
                            </div>
                            <div class="tutorial-content">
                                <div class="tutorial-meta">
                                    <span class="tutorial-category"><?= htmlspecialchars($tutorial['category']) ?></span>
                                    <span class="tutorial-level"><?= htmlspecialchars($tutorial['difficulty']) ?></span>
                                </div>
                                <h3><?= htmlspecialchars($tutorial['title']) ?></h3>
                                <p><?= htmlspecialchars($tutorial['description']) ?></p>
                                <div class="tutorial-stats">
                                    <span><i class="fas fa-eye"></i> <?= $tutorial['views'] ?></span>
                                    <span><i class="fas fa-clock"></i> <?= $tutorial['duration'] ?></span>
                                </div>
                                <a href="tutorial-view.php?id=<?= $tutorial['id'] ?>" class="tutorial-btn">
                                    <i class="fas fa-play"></i>
                                    <span>Start Tutorial</span>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback Content -->
                    <div class="tutorial-card" data-category="web">
                        <div class="tutorial-image">
                            <div class="tutorial-placeholder">
                                <i class="fas fa-code"></i>
                            </div>
                            <div class="tutorial-duration">45 min</div>
                        </div>
                        <div class="tutorial-content">
                            <div class="tutorial-meta">
                                <span class="tutorial-category">Web Development</span>
                                <span class="tutorial-level beginner">Beginner</span>
                            </div>
                            <h3>Building Your First Website with HTML & CSS</h3>
                            <p>Learn the fundamentals of web development by creating a responsive website from scratch.</p>
                            <div class="tutorial-stats">
                                <span><i class="fas fa-eye"></i> 2,450</span>
                                <span><i class="fas fa-clock"></i> 45 min</span>
                            </div>
                            <a href="#" class="tutorial-btn">
                                <i class="fas fa-play"></i>
                                <span>Start Tutorial</span>
                            </a>
                        </div>
                    </div>

                    <div class="tutorial-card" data-category="web">
                        <div class="tutorial-image">
                            <div class="tutorial-placeholder react">
                                <i class="fab fa-react"></i>
                            </div>
                            <div class="tutorial-duration">1h 20min</div>
                        </div>
                        <div class="tutorial-content">
                            <div class="tutorial-meta">
                                <span class="tutorial-category">Web Development</span>
                                <span class="tutorial-level intermediate">Intermediate</span>
                            </div>
                            <h3>React.js Complete Guide</h3>
                            <p>Master React components, hooks, and state management to build modern web applications.</p>
                            <div class="tutorial-stats">
                                <span><i class="fas fa-eye"></i> 1,890</span>
                                <span><i class="fas fa-clock"></i> 1h 20min</span>
                            </div>
                            <a href="#" class="tutorial-btn">
                                <i class="fas fa-play"></i>
                                <span>Start Tutorial</span>
                            </a>
                        </div>
                    </div>

                    <div class="tutorial-card" data-category="mobile">
                        <div class="tutorial-image">
                            <div class="tutorial-placeholder mobile">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="tutorial-duration">2h 15min</div>
                        </div>
                        <div class="tutorial-content">
                            <div class="tutorial-meta">
                                <span class="tutorial-category">Mobile Development</span>
                                <span class="tutorial-level advanced">Advanced</span>
                            </div>
                            <h3>Flutter Mobile App Development</h3>
                            <p>Build cross-platform mobile apps with Flutter and deploy to both iOS and Android.</p>
                            <div class="tutorial-stats">
                                <span><i class="fas fa-eye"></i> 1,234</span>
                                <span><i class="fas fa-clock"></i> 2h 15min</span>
                            </div>
                            <a href="#" class="tutorial-btn">
                                <i class="fas fa-play"></i>
                                <span>Start Tutorial</span>
                            </a>
                        </div>
                    </div>

                    <div class="tutorial-card" data-category="backend">
                        <div class="tutorial-image">
                            <div class="tutorial-placeholder backend">
                                <i class="fas fa-server"></i>
                            </div>
                            <div class="tutorial-duration">1h 45min</div>
                        </div>
                        <div class="tutorial-content">
                            <div class="tutorial-meta">
                                <span class="tutorial-category">Backend</span>
                                <span class="tutorial-level intermediate">Intermediate</span>
                            </div>
                            <h3>Node.js API Development</h3>
                            <p>Create RESTful APIs with Node.js, Express, and MongoDB for modern web applications.</p>
                            <div class="tutorial-stats">
                                <span><i class="fas fa-eye"></i> 987</span>
                                <span><i class="fas fa-clock"></i> 1h 45min</span>
                            </div>
                            <a href="#" class="tutorial-btn">
                                <i class="fas fa-play"></i>
                                <span>Start Tutorial</span>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="tutorials-cta">
            <div class="cta-content">
                <h2>Want to Create Tutorials?</h2>
                <p>Share your knowledge with the community and help others learn new skills.</p>
                <a href="contact.php" class="cta-btn">
                    <i class="fas fa-plus"></i>
                    <span>Submit Tutorial</span>
                </a>
            </div>
        </section>
    </main>
</div>

<style>
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.tutorials-page {
    background: #ffffff;
    color: #1a202c;
    min-height: 100vh;
}

body.dark .tutorials-page {
    background: #0f172a;
    color: #f1f5f9;
}

/* Hero Section */
.tutorials-hero {
    padding: 100px 0 60px;
    text-align: center;
    background: #3b82f6;
    color: white;
}

body.dark .tutorials-hero {
    background: #1e293b;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.2);
    padding: 12px 24px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 24px;
}

.hero-content h1 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 24px;
    line-height: 1.1;
}

.highlight {
    color: #60a5fa;
}

.hero-content p {
    font-size: 18px;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
}

/* Filter Section */
.filter-section {
    padding: 40px 0;
    background: #f8fafc;
    text-align: center;
}

body.dark .filter-section {
    background: #0f172a;
}

.filter-tabs {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 12px 24px;
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: 50px;
    color: #64748b;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

body.dark .filter-btn {
    background: #1e293b;
    border-color: #334155;
    color: #94a3b8;
}

.filter-btn:hover,
.filter-btn.active {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

/* Tutorials Section */
.tutorials-section {
    padding: 60px 0;
    background: #f8fafc;
}

body.dark .tutorials-section {
    background: #0f172a;
}

.tutorials-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 24px;
}

.tutorial-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border: 1px solid #e2e8f0;
}

body.dark .tutorial-card {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.tutorial-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.15);
}

.tutorial-image {
    position: relative;
    height: 180px;
    overflow: hidden;
}

.tutorial-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.tutorial-placeholder {
    width: 100%;
    height: 100%;
    background: #3b82f6;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 48px;
}

.tutorial-placeholder.react {
    background: #61dafb;
    color: #282c34;
}

.tutorial-placeholder.mobile {
    background: #10b981;
}

.tutorial-placeholder.backend {
    background: #f59e0b;
}

.tutorial-duration {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(0, 0, 0, 0.8);
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.tutorial-content {
    padding: 20px;
}

.tutorial-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}

.tutorial-category {
    background: #3b82f6;
    color: white;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.tutorial-level {
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.tutorial-level.beginner {
    background: #dcfce7;
    color: #166534;
}

.tutorial-level.intermediate {
    background: #fef3c7;
    color: #92400e;
}

.tutorial-level.advanced {
    background: #fecaca;
    color: #991b1b;
}

body.dark .tutorial-level.beginner {
    background: #166534;
    color: #dcfce7;
}

body.dark .tutorial-level.intermediate {
    background: #92400e;
    color: #fef3c7;
}

body.dark .tutorial-level.advanced {
    background: #991b1b;
    color: #fecaca;
}

.tutorial-card h3 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 12px;
    color: #1a202c;
}

body.dark .tutorial-card h3 {
    color: #f1f5f9;
}

.tutorial-card p {
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 16px;
    font-size: 14px;
}

body.dark .tutorial-card p {
    color: #94a3b8;
}

.tutorial-stats {
    display: flex;
    gap: 16px;
    margin-bottom: 16px;
    font-size: 12px;
    color: #64748b;
}

body.dark .tutorial-stats {
    color: #94a3b8;
}

.tutorial-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 12px 24px;
    background: #3b82f6;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.tutorial-btn:hover {
    background: #2563eb;
    transform: translateY(-2px);
    color: white;
}

/* CTA Section */
.tutorials-cta {
    padding: 80px 0;
    background: white;
    text-align: center;
}

body.dark .tutorials-cta {
    background: #1e293b;
}

.cta-content h2 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 16px;
    color: #1a202c;
}

body.dark .cta-content h2 {
    color: #f1f5f9;
}

.cta-content p {
    font-size: 18px;
    color: #64748b;
    margin-bottom: 32px;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

body.dark .cta-content p {
    color: #94a3b8;
}

.cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 32px;
    background: #3b82f6;
    color: white;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.cta-btn:hover {
    background: #2563eb;
    transform: translateY(-2px);
    color: white;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .tutorials-hero {
        padding: 60px 0 40px;
    }
    
    .hero-content h1 {
        font-size: 32px;
    }
    
    .filter-tabs {
        gap: 8px;
    }
    
    .filter-btn {
        padding: 10px 16px;
        font-size: 14px;
    }
    
    .tutorials-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .tutorial-content {
        padding: 16px;
    }
    
    .tutorials-cta {
        padding: 60px 0;
    }
    
    .cta-content h2 {
        font-size: 24px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 15px;
    }
    
    .hero-content h1 {
        font-size: 28px;
    }
    
    .hero-content p {
        font-size: 16px;
    }
    
    .filter-tabs {
        flex-direction: column;
        align-items: center;
    }
    
    .filter-btn {
        width: 200px;
    }
    
    .tutorial-image {
        height: 160px;
    }
    
    .tutorial-placeholder {
        font-size: 36px;
    }
}
</style>

<script>
// Filter functionality
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const tutorialCards = document.querySelectorAll('.tutorial-card');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.filter;
            
            // Update active button
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            // Filter tutorials
            tutorialCards.forEach(card => {
                const category = card.dataset.category;
                if (filter === 'all' || category === filter) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>