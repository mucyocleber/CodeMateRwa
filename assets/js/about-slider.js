document.addEventListener('DOMContentLoaded', function() {
    // Media Slider
    let currentSlide = 0;
    const slides = document.querySelectorAll('.media-slide');
    const indicators = document.querySelectorAll('.indicator');
    const prevBtn = document.getElementById('prevSlide');
    const nextBtn = document.getElementById('nextSlide');
    
    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
        });
        indicators.forEach((indicator, i) => {
            indicator.classList.toggle('active', i === index);
        });
    }
    
    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }
    
    function prevSlide() {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(currentSlide);
    }
    
    nextBtn?.addEventListener('click', nextSlide);
    prevBtn?.addEventListener('click', prevSlide);
    
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => {
            currentSlide = index;
            showSlide(currentSlide);
        });
    });
    
    // Auto-play slider
    setInterval(nextSlide, 5000);
    
    // Timeline Animation
    const timelineItems = document.querySelectorAll('.timeline-item');
    
    function animateTimeline() {
        timelineItems.forEach((item, index) => {
            setTimeout(() => {
                item.classList.add('animate');
            }, index * 200);
        });
    }
    
    // Intersection Observer for timeline
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateTimeline();
                observer.unobserve(entry.target);
            }
        });
    });
    
    const timeline = document.querySelector('.story-timeline');
    if (timeline) observer.observe(timeline);
    
    // Media Modal
    const viewMediaBtn = document.getElementById('viewMediaBtn');
    const mediaModal = document.getElementById('mediaModal');
    const closeModal = document.getElementById('closeModal');
    const modalOverlay = document.querySelector('.modal-overlay');
    
    function openModal() {
        mediaModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    
    function closeModalFunc() {
        mediaModal.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    viewMediaBtn?.addEventListener('click', openModal);
    closeModal?.addEventListener('click', closeModalFunc);
    modalOverlay?.addEventListener('click', closeModalFunc);
    
    // Gallery item clicks
    const galleryItems = document.querySelectorAll('.gallery-item');
    galleryItems.forEach(item => {
        item.addEventListener('click', () => {
            item.classList.add('expanded');
            setTimeout(() => item.classList.remove('expanded'), 300);
        });
    });
});