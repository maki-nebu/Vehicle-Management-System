import './bootstrap';
import './accessibility';

    // Load saved font size on page load
    document.addEventListener('DOMContentLoaded', () => {
        const savedSize = localStorage.getItem('fontSize');
        if (savedSize) {
            document.documentElement.style.setProperty('--font-size', savedSize);
        }
    });

    // Change font size and save choice
    function setFontSize(size) {
        document.documentElement.style.setProperty('--font-size', size);
        localStorage.setItem('fontSize', size);
    }

