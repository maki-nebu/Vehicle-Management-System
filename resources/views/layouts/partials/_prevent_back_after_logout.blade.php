{{-- Prevent Back Button After Logout --}}
<script>
    (function() {
        'use strict';
        
        // Reload page if accessed from browser cache (back button after logout)
        window.addEventListener('pageshow', function(event) {
            // Check if page was loaded from back/forward cache
            if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                // Force page reload to verify authentication status
                window.location.reload();
            }
        });
        
        // Additional check: verify session on focus
        window.addEventListener('focus', function() {
            // Only check if user was inactive for more than 5 seconds
            var lastCheck = sessionStorage.getItem('lastAuthCheck');
            var now = Date.now();
            
            if (!lastCheck || (now - parseInt(lastCheck)) > 5000) {
                sessionStorage.setItem('lastAuthCheck', now.toString());
                
                // Ping server to check if session is still valid
                fetch('{{ route("login") }}', {
                    method: 'HEAD',
                    credentials: 'same-origin'
                }).catch(function() {
                    // If request fails, session might be invalid
                    console.log('Session check failed');
                });
            }
        });
    })();
</script>
