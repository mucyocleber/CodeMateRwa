// Resource Loading Optimization
(function() {
    'use strict';
    
    // Preload critical resources
    const criticalResources = [
        'assets/css/main.css',
        'assets/css/responsive.css',
        'assets/js/main.js'
    ];
    
    // Function to preload resources
    function preloadResource(href, as = 'style') {
        const link = document.createElement('link');
        link.rel = 'preload';
        link.href = href;
        link.as = as;
        
        if (as === 'style') {
            link.onload = function() {
                this.onload = null;
                this.rel = 'stylesheet';
            };
        }
        
        document.head.appendChild(link);
    }
    
    // Preload resources when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            criticalResources.forEach(resource => {
                const extension = resource.split('.').pop();
                const asType = extension === 'css' ? 'style' : 'script';
                preloadResource(resource, asType);
            });
        });
    } else {
        criticalResources.forEach(resource => {
            const extension = resource.split('.').pop();
            const asType = extension === 'css' ? 'style' : 'script';
            preloadResource(resource, asType);
        });
    }
    
    // Optimize font loading
    const fontPreloads = [
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap'
    ];
    
    fontPreloads.forEach(font => {
        const link = document.createElement('link');
        link.rel = 'preload';
        link.href = font;
        link.as = 'style';
        link.crossOrigin = 'anonymous';
        document.head.appendChild(link);
        
        // Load the font stylesheet
        setTimeout(() => {
            const fontLink = document.createElement('link');
            fontLink.rel = 'stylesheet';
            fontLink.href = font;
            document.head.appendChild(fontLink);
        }, 100);
    });
    
})();