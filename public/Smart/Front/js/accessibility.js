$(document).ready(function() {
    // Toggle accessibility panel
    $('#accessibilityToggle').click(function() {
        $('#accessibilityPanel').toggle();
    });

    // Initialize settings from localStorage
    const fontSize = localStorage.getItem('fontSize') || 'medium';
    const colorContrast = localStorage.getItem('colorContrast') || 'default';

    // Apply saved settings
    applyFontSize(fontSize);
    applyColorContrast(colorContrast);

    // Set dropdown values
    $('#fontSize').val(fontSize);
    $('#colorContrast').val(colorContrast);

    // Font size change handler
    $('#fontSize').change(function() {
        const size = $(this).val();
        localStorage.setItem('fontSize', size);
        applyFontSize(size);
    });

    // Color contrast change handler
    $('#colorContrast').change(function() {
        const contrast = $(this).val();
        localStorage.setItem('colorContrast', contrast);
        applyColorContrast(contrast);
    });

    // Reset settings handler
    $('#resetAccessibility').click(function() {
        localStorage.removeItem('fontSize');
        localStorage.removeItem('colorContrast');
        $('#fontSize').val('medium');
        $('#colorContrast').val('default');
        applyFontSize('medium');
        applyColorContrast('default');
    });

    // Apply font size
    function applyFontSize(size) {
        $('body').removeClass('accessibility-small accessibility-medium accessibility-large accessibility-xlarge');
        if (size !== 'medium') {
            $('body').addClass('accessibility-' + size);
        }
    }

    // Apply color contrast
    function applyColorContrast(contrast) {
        $('body').removeClass('accessibility-high-contrast accessibility-dark-mode accessibility-light-mode');
        if (contrast !== 'default') {
            $('body').addClass('accessibility-' + contrast);
        }
    }

    // Close panel when clicking outside
    $(document).click(function(event) {
        if (!$(event.target).closest('.accessibility-controls').length) {
            $('#accessibilityPanel').hide();
        }
    });
});
$(document).ready(function() {
    // Initialize settings from localStorage
    const fontSize = localStorage.getItem('fontSize') || 'medium';
    const colorMode = localStorage.getItem('colorMode') || 'default';

    // Apply saved settings
    applyFontSize(fontSize);
    applyColorMode(colorMode);

    // Set active buttons
    $(`.accessibility-font-btn[data-size="${fontSize}"]`).addClass('active').siblings().removeClass('active');
    $(`.accessibility-color-btn[data-mode="${colorMode}"]`).addClass('active').siblings().removeClass('active');

    // Font size button handler
    $('.accessibility-font-btn').click(function() {
        const size = $(this).data('size');
        localStorage.setItem('fontSize', size);
        $(this).addClass('active').siblings().removeClass('active');
        applyFontSize(size);
    });

    // Color mode button handler
    $('.accessibility-color-btn').click(function() {
        const mode = $(this).data('mode');
        localStorage.setItem('colorMode', mode);
        $(this).addClass('active').siblings().removeClass('active');
        applyColorMode(mode);
    });

    // Reset settings handler
    $('#resetAccessibility').click(function() {
        localStorage.removeItem('fontSize');
        localStorage.removeItem('colorMode');
        $('.accessibility-font-btn[data-size="medium"]').addClass('active').siblings().removeClass('active');
        $('.accessibility-color-btn[data-mode="default"]').addClass('active').siblings().removeClass('active');
        applyFontSize('medium');
        applyColorMode('default');
    });

    // Apply font size
    function applyFontSize(size) {
        $('body').removeClass('accessibility-small accessibility-medium accessibility-large accessibility-xlarge');
        if (size !== 'medium') {
            $('body').addClass('accessibility-' + size);
        }
    }

    // Apply color mode
    function applyColorMode(mode) {
        $('body').removeClass('accessibility-default accessibility-high-contrast accessibility-dark-mode');
        $('body').addClass('accessibility-' + mode);
    }
});
document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const toggleBtn = document.getElementById('accessibilityToggle');
    const panel = document.querySelector('.accessibility-panel');
    const fontButtons = document.querySelectorAll('[data-size]');
    const colorButtons = document.querySelectorAll('[data-mode]');
    const resetBtn = document.getElementById('resetAccessibility');
    
    // Show/hide panel
    toggleBtn.addEventListener('click', function() {
        panel.style.display = panel.style.display === 'block' ? 'none' : 'block';
    });
    
    // Initialize from storage
    function initSettings() {
        const fontSize = localStorage.getItem('accessibilityFontSize') || 'medium';
        const colorMode = localStorage.getItem('accessibilityColorMode') || 'default';
        
        document.body.classList.remove('font-small', 'font-medium', 'font-large', 'font-xlarge');
        document.body.classList.add(`font-${fontSize}`);
        
        document.body.classList.remove('color-high-contrast', 'color-dark');
        if (colorMode !== 'default') {
            document.body.classList.add(`color-${colorMode}`);
        }
        
        // Update active buttons
        document.querySelector(`[data-size="${fontSize}"]`).classList.add('active');
        document.querySelector(`[data-mode="${colorMode}"]`).classList.add('active');
    }
    
    // Font size handler
    fontButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const size = this.dataset.size;
            localStorage.setItem('accessibilityFontSize', size);
            document.body.classList.remove('font-small', 'font-medium', 'font-large', 'font-xlarge');
            document.body.classList.add(`font-${size}`);
            
            // Update active state
            fontButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });
    
    // Color mode handler
    colorButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const mode = this.dataset.mode;
            localStorage.setItem('accessibilityColorMode', mode);
            document.body.classList.remove('color-high-contrast', 'color-dark');
            
            if (mode !== 'default') {
                document.body.classList.add(`color-${mode}`);
            }
            
            // Update active state
            colorButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });
    
    // Reset handler
    resetBtn.addEventListener('click', function() {
        localStorage.removeItem('accessibilityFontSize');
        localStorage.removeItem('accessibilityColorMode');
        document.body.className = document.body.className.replace(/\b(color-\w+|font-\w+)\b/g, '');
        
        // Reset buttons
        fontButtons.forEach(b => b.classList.remove('active'));
        document.querySelector('[data-size="medium"]').classList.add('active');
        
        colorButtons.forEach(b => b.classList.remove('active'));
        document.querySelector('[data-mode="default"]').classList.add('active');
    });
    
    // Initialize on load
    initSettings();
    
    // Close when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#accessibilityWidget')) {
            panel.style.display = 'none';
        }
    });
});