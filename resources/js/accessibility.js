window.setFontSize = function(size) {
    document.documentElement.style.setProperty('--font-size', size);
    localStorage.setItem('fontSize', size);
}

window.toggleContrast = function() {
    document.body.classList.toggle('high-contrast');
    localStorage.setItem('contrast', document.body.classList.contains('high-contrast') ? 'on' : 'off');
}

document.addEventListener('DOMContentLoaded', () => {
    const savedSize = localStorage.getItem('fontSize');
    const savedContrast = localStorage.getItem('contrast');

    if (savedSize) {
        document.documentElement.style.setProperty('--font-size', savedSize);
    }
    if (savedContrast === 'on') {
        document.body.classList.add('high-contrast');
    }
});
