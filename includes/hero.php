<?php
try {
    $stmt = $pdo->query("SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY sort_order ASC");
    $slides = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $slides = [];
}

if (empty($slides)) {
    $slides = [
        [
            'title' => 'Empowering Rwanda\'s Tech Innovation',
            'subtitle' => 'Leading Digital Transformation Across East Africa',
            'description' => 'CodeMateRwa connects visionary developers, innovative startups, and forward-thinking enterprises to build scalable solutions that drive economic growth.',
            'background_image' => 'uploads/hero/hero1.jpg',
            'mobile_image' => 'uploads/hero/hero1.jpg',
            'cta_primary_text' => 'Join Our Community',
            'cta_primary_link' => '#community',
            'cta_secondary_text' => 'Explore Solutions',
            'cta_secondary_link' => '#solutions'
        ],
        [
            'title' => 'Building Tomorrow\'s Technology Today',
            'subtitle' => 'Innovation Hub for African Tech Leaders',
            'description' => 'From fintech to e-governance, we create cutting-edge digital solutions that transform industries and empower communities across Rwanda and beyond.',
            'background_image' => 'uploads/hero/hero2.jpg',
            'mobile_image' => 'uploads/hero/hero2.jpg',
            'cta_primary_text' => 'Start Building',
            'cta_primary_link' => '#build',
            'cta_secondary_text' => 'View Projects',
            'cta_secondary_link' => '#projects'
        ],
        [
            'title' => 'Transforming Ideas into Reality',
            'subtitle' => 'Your Partner in Digital Excellence',
            'description' => 'We specialize in custom software development, mobile applications, and enterprise solutions that accelerate business growth and digital transformation.',
            'background_image' => 'uploads/hero/hero3.jpg',
            'mobile_image' => 'uploads/hero/hero3.jpg',
            'cta_primary_text' => 'Get Started',
            'cta_primary_link' => '#contact',
            'cta_secondary_text' => 'Our Services',
            'cta_secondary_link' => '#services'
        ],
        [
            'title' => 'Connecting Africa to Global Markets',
            'subtitle' => 'Bridging Technology and Opportunity',
            'description' => 'Through strategic partnerships and innovative solutions, we help African businesses compete globally while fostering local talent and economic development.',
            'background_image' => 'uploads/hero/hero4.jpg',
            'mobile_image' => 'uploads/hero/hero4.jpg',
            'cta_primary_text' => 'Learn More',
            'cta_primary_link' => '#about',
            'cta_secondary_text' => 'Success Stories',
            'cta_secondary_link' => '#portfolio'
        ],
        [
            'title' => 'Empowering the Next Generation',
            'subtitle' => 'Education, Training & Mentorship',
            'description' => 'We invest in Rwanda\'s future by providing world-class training programs, mentorship opportunities, and resources for aspiring developers and entrepreneurs.',
            'background_image' => 'uploads/hero/hero5.jpg',
            'mobile_image' => 'uploads/hero/hero5.jpg',
            'cta_primary_text' => 'Join Training',
            'cta_primary_link' => '#training',
            'cta_secondary_text' => 'Mentorship',
            'cta_secondary_link' => '#mentorship'
        ]
    ];
}
?>

<section class="hero-section">
    <?php foreach ($slides as $index => $slide): ?>
    <div class="hero-slide <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>">
        
        <!-- Desktop Layout -->
        <div class="desktop-layout">
            <div class="text-section">
                <div class="brand-badge">CodeMateRwa</div>
                
                <h1 class="hero-title"><?php echo htmlspecialchars($slide['title']); ?></h1>
                
                <?php if (!empty($slide['subtitle'])): ?>
                <p class="hero-subtitle"><?php echo htmlspecialchars($slide['subtitle']); ?></p>
                <?php endif; ?>
                
                <?php if (!empty($slide['description'])): ?>
                <p class="hero-description"><?php echo htmlspecialchars($slide['description']); ?></p>
                <?php endif; ?>
                
                <div class="hero-buttons">
                    <?php if (!empty($slide['cta_primary_text'])): ?>
                    <a href="<?php echo htmlspecialchars($slide['cta_primary_link']); ?>" class="btn-primary">
                        <?php echo htmlspecialchars($slide['cta_primary_text']); ?>
                    </a>
                    <?php endif; ?>
                    
                    <?php if (!empty($slide['cta_secondary_text'])): ?>
                    <a href="<?php echo htmlspecialchars($slide['cta_secondary_link']); ?>" class="btn-secondary">
                        <?php echo htmlspecialchars($slide['cta_secondary_text']); ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="image-section">
                <?php if (!empty($slide['background_image'])): ?>
                <img src="<?php echo htmlspecialchars($slide['background_image']); ?>" 
                     alt="<?php echo htmlspecialchars($slide['title']); ?>" 
                     class="hero-image">
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Mobile Layout -->
        <div class="mobile-layout">
            <div class="mobile-image">
                <?php if (!empty($slide['mobile_image'])): ?>
                <img src="<?php echo htmlspecialchars($slide['mobile_image']); ?>" 
                     alt="<?php echo htmlspecialchars($slide['title']); ?>" 
                     class="mobile-hero-image">
                <?php elseif (!empty($slide['background_image'])): ?>
                <img src="<?php echo htmlspecialchars($slide['background_image']); ?>" 
                     alt="<?php echo htmlspecialchars($slide['title']); ?>" 
                     class="mobile-hero-image">
                <?php endif; ?>
            </div>
            
            <div class="mobile-content">
                <div class="brand-badge">CodeMateRwa</div>
                
                <h1 class="hero-title"><?php echo htmlspecialchars($slide['title']); ?></h1>
                
                <?php if (!empty($slide['subtitle'])): ?>
                <p class="hero-subtitle"><?php echo htmlspecialchars($slide['subtitle']); ?></p>
                <?php endif; ?>
                
                <?php if (!empty($slide['description'])): ?>
                <p class="hero-description"><?php echo htmlspecialchars($slide['description']); ?></p>
                <?php endif; ?>
                
                <div class="hero-buttons">
                    <?php if (!empty($slide['cta_primary_text'])): ?>
                    <a href="<?php echo htmlspecialchars($slide['cta_primary_link']); ?>" class="btn-primary">
                        <?php echo htmlspecialchars($slide['cta_primary_text']); ?>
                    </a>
                    <?php endif; ?>
                    
                    <?php if (!empty($slide['cta_secondary_text'])): ?>
                    <a href="<?php echo htmlspecialchars($slide['cta_secondary_link']); ?>\" class="btn-secondary">
                        <?php echo htmlspecialchars($slide['cta_secondary_text']); ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
    </div>
    <?php endforeach; ?>
    
    <?php if (count($slides) > 1): ?>
    <div class="hero-controls">
        <button class="prev-btn" onclick="changeSlide(-1)">‹</button>
        <div class="slide-indicators">
            <?php foreach ($slides as $index => $slide): ?>
            <button class="indicator <?php echo $index === 0 ? 'active' : ''; ?>" 
                    onclick="goToSlide(<?php echo $index; ?>)"></button>
            <?php endforeach; ?>
        </div>
        <button class="next-btn" onclick="changeSlide(1)">›</button>
    </div>
    <?php endif; ?>
</section>

<style>
/* Base Styles */
.hero-section {
    position: relative;
    min-height: 100vh;
    background: var(--bg-primary, linear-gradient(135deg, #0f172a 0%, #1e293b 100%));
    color: var(--text-primary, #ffffff);
    overflow: hidden;
}

/* Theme Support */
:root {
    --bg-primary: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    --text-primary: #ffffff;
    --text-secondary: rgba(255, 255, 255, 0.9);
    --accent-color: #3b82f6;
}

[data-theme="light"] {
    --bg-primary: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    --text-primary: #1e293b;
    --text-secondary: rgba(30, 41, 59, 0.8);
    --accent-color: #3b82f6;
}

[data-theme="dark"] {
    --bg-primary: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    --text-primary: #ffffff;
    --text-secondary: rgba(255, 255, 255, 0.9);
    --accent-color: #3b82f6;
}

.hero-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    visibility: hidden;
    transition: all 1s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    transform: translateX(100px);
}

.hero-slide.active {
    opacity: 1;
    visibility: visible;
    transform: translateX(0);
}

.hero-slide.prev {
    transform: translateX(-100px);
}

/* Desktop Layout */
.desktop-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    height: 100vh;
    align-items: center;
}

.mobile-layout {
    display: none;
}

.text-section {
    padding: 0 4rem;
    color: var(--text-primary);
}

.image-section {
    height: 100vh;
    overflow: hidden;
}

.hero-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transform: scale(1.1);
    transition: transform 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.hero-slide.active .hero-image,
.hero-slide.active .mobile-hero-image {
    transform: scale(1);
}

/* Content Styles */
.brand-badge {
    display: inline-block;
    background: rgba(59, 130, 246, 0.2);
    border: 1px solid rgba(59, 130, 246, 0.3);
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--accent-color);
    margin-bottom: 1.5rem;
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.2s;
}

.hero-slide.active .brand-badge {
    opacity: 1;
    transform: translateY(0);
}

.hero-title {
    font-size: clamp(2.5rem, 4vw, 3.5rem);
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, var(--text-primary) 0%, var(--accent-color) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    opacity: 0;
    transform: translateY(50px);
    transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.4s;
}

.hero-slide.active .hero-title {
    opacity: 1;
    transform: translateY(0);
}

.hero-subtitle {
    font-size: clamp(1.125rem, 1.5vw, 1.25rem);
    color: var(--accent-color);
    margin-bottom: 1.5rem;
    font-weight: 500;
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.6s;
}

.hero-slide.active .hero-subtitle {
    opacity: 1;
    transform: translateY(0);
}

.hero-description {
    font-size: clamp(1rem, 1.2vw, 1.125rem);
    line-height: 1.6;
    color: var(--text-secondary);
    margin-bottom: 2rem;
    max-width: 500px;
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.8s;
}

.hero-slide.active .hero-description {
    opacity: 1;
    transform: translateY(0);
}

.hero-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 3rem;
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) 1s;
}

.hero-slide.active .hero-buttons {
    opacity: 1;
    transform: translateY(0);
}

.btn-primary, .btn-secondary {
    padding: 1rem 2rem;
    border-radius: 0.5rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
}

.btn-primary {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    box-shadow: 0 4px 14px rgba(59, 130, 246, 0.3);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
}

.btn-secondary {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
}

.btn-secondary:hover {
    background: rgba(255, 255, 255, 0.2);
}

/* Controls */
.hero-controls {
    position: absolute;
    bottom: 1rem;
    right: 2rem;
    display: flex;
    align-items: center;
    gap: 1.5rem;
    z-index: 10;
    padding: 1rem 2rem;
    background: rgba(0, 0, 0, 0.1);
    border-radius: 50px;
    backdrop-filter: blur(10px);
}

@media (max-width: 1024px) {
    .hero-controls {
        display: none;
    }
}

.prev-btn, .next-btn {
    width: 3rem;
    height: 3rem;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.prev-btn:hover, .next-btn:hover {
    background: rgba(59, 130, 246, 0.3);
    border-color: #3b82f6;
}

.slide-indicators {
    display: flex;
    gap: 0.5rem;
}

.indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.indicator.active {
    background: #3b82f6;
    transform: scale(1.2);
}

/* Mobile Styles */
@media (max-width: 1024px) {
    .desktop-layout {
        display: none;
    }
    
    .mobile-layout {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }
    
    .mobile-image {
        flex: 0 0 50vh;
        overflow: hidden;
    }
    
    .mobile-hero-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }
    
    .mobile-content {
        flex: 1;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        justify-content: space-evenly;
        text-align: center;
        color: var(--text-primary);
        background: var(--bg-primary);
        min-height: 50vh;
        overflow-y: auto;
    }
    
    .mobile-content .hero-description {
        max-width: 100%;
    }
    
    .mobile-content .hero-buttons {
        display: flex;
        justify-content: center;
        flex-direction: row;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    
    .mobile-content .btn-primary,
    .mobile-content .btn-secondary {
        flex: 1;
        min-width: 120px;
        max-width: 160px;
        text-align: center;
    }
}

@media (max-width: 768px) {
    .mobile-image {
        flex: 0 0 40vh;
    }
    
    .mobile-content {
        padding: 1rem;
        min-height: 60vh;
        justify-content: space-around;
    }
    
    .hero-title {
        font-size: clamp(2rem, 6vw, 2.5rem);
        margin-bottom: 0.75rem;
    }
    
    .hero-subtitle {
        margin-bottom: 1rem;
    }
    
    .hero-description {
        margin-bottom: 1.5rem;
    }
}

@media (max-width: 480px) {
    .hero-section {
        min-height: 100vh;
    }
    
    .mobile-layout {
        min-height: 100vh;
    }
    
    .mobile-image {
        flex: 0 0 35vh;
    }
    
    .mobile-content {
        padding: 0.75rem;
        min-height: 65vh;
        justify-content: space-between;
        padding-bottom: 1.5rem;
    }
    
    .brand-badge {
        font-size: 0.75rem;
        padding: 0.4rem 0.8rem;
        margin-bottom: 0.75rem;
    }
    
    .hero-title {
        font-size: clamp(1.8rem, 8vw, 2.2rem);
        margin-bottom: 0.5rem;
    }
    
    .hero-subtitle {
        font-size: clamp(1rem, 4vw, 1.1rem);
        margin-bottom: 0.75rem;
    }
    
    .hero-description {
        font-size: clamp(0.9rem, 3vw, 1rem);
        margin-bottom: 1rem;
        line-height: 1.4;
    }
    
    .mobile-content .hero-buttons {
        margin-top: auto;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }
    
    .mobile-content .btn-primary,
    .mobile-content .btn-secondary {
        padding: 0.875rem 1.5rem;
        font-size: 0.9rem;
        max-width: 250px;
        position: relative;
        z-index: 5;
    }
}
</style>

<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.hero-slide');
const indicators = document.querySelectorAll('.indicator');
const totalSlides = slides.length;

function showSlide(index) {
    slides[currentSlide].classList.add('prev');
    
    setTimeout(() => {
        slides.forEach(slide => slide.classList.remove('active', 'prev'));
        indicators.forEach(indicator => indicator.classList.remove('active'));
        
        slides[index].classList.add('active');
        if (indicators[index]) indicators[index].classList.add('active');
    }, 100);
}

function goToSlide(index) {
    currentSlide = index;
    showSlide(currentSlide);
}

function changeSlide(direction) {
    currentSlide += direction;
    
    if (currentSlide >= totalSlides) currentSlide = 0;
    if (currentSlide < 0) currentSlide = totalSlides - 1;
    
    showSlide(currentSlide);
}

// Auto-play
if (totalSlides > 1) {
    setInterval(() => {
        changeSlide(1);
    }, 5000);
}

// Touch support
let startX = 0;
let endX = 0;

document.querySelector('.hero-section').addEventListener('touchstart', e => {
    startX = e.touches[0].clientX;
});

document.querySelector('.hero-section').addEventListener('touchend', e => {
    endX = e.changedTouches[0].clientX;
    if (startX - endX > 50) changeSlide(1);
    if (endX - startX > 50) changeSlide(-1);
});
</script>