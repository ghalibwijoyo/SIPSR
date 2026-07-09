export function initSipsrTruncate() {
    function truncateText() {
        const elements = document.querySelectorAll('.js-dynamic-truncate');
        const viewport = window.innerWidth;
        
        elements.forEach(el => {
            const fullText = el.getAttribute('data-fulltext');
            const maxLimit = parseInt(el.getAttribute('data-max-limit'), 10);
            
            if (!fullText || isNaN(maxLimit)) return;

            let targetLimit = maxLimit;
            
            // Breakpoints matching app.css
            if (viewport <= 575.98) {
                targetLimit = Math.floor(maxLimit * 0.35);
            } else if (viewport <= 767.98) {
                targetLimit = Math.floor(maxLimit * 0.50);
            } else if (viewport <= 991.98) {
                targetLimit = Math.floor(maxLimit * 0.75);
            }
            
            // Limit minimum to 10 characters to prevent it from becoming too small
            targetLimit = Math.max(targetLimit, 10);
            
            if (fullText.length > targetLimit) {
                el.textContent = fullText.substring(0, targetLimit) + '...';
            } else {
                el.textContent = fullText;
            }
        });
    }

    // Run on init
    truncateText();

    // Run on resize with debounce
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(truncateText, 150);
    });
}
