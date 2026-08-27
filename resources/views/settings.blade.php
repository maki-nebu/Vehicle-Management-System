@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Accessibility Settings</h1>
    <p>Adjust the font size and color contrast for better visibility.</p>

    <div class="mb-3">
        <label class="form-label">Font Size</label><br>
        <button onclick="setFontSize('14px')" class="btn btn-outline-primary btn-sm">A-</button>
        <button onclick="setFontSize('16px')" class="btn btn-outline-primary btn-sm">A</button>
        <button onclick="setFontSize('18px')" class="btn btn-outline-primary btn-sm">A+</button>
    </div>

    <div class="mb-3">
        <label class="form-label">Contrast</label><br>
        <button onclick="toggleContrast()" class="btn btn-outline-dark btn-sm">Toggle High Contrast</button>
    </div>
</div>

<script>
    function setFontSize(size) {
        document.documentElement.style.setProperty('--font-size', size);
        localStorage.setItem('fontSize', size);
    }

    function toggleContrast() {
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
</script>
@endsection
