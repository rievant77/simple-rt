{{-- PWA Meta Tags --}}
<link rel="manifest" href="{{ asset('manifest.json') }}">
<meta name="theme-color" content="#6366f1">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="SI-RT">
<link rel="apple-touch-icon" href="{{ asset('pwa-192x192.png') }}">
<meta name="msapplication-TileImage" content="{{ asset('pwa-192x192.png') }}">
<meta name="msapplication-TileColor" content="#6366f1">

{{-- Service Worker Registration --}}
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
            navigator.serviceWorker.register('/sw.js')
                .then(function(registration) {
                    console.log('SW registered: ', registration.scope);
                })
                .catch(function(error) {
                    console.log('SW registration failed: ', error);
                });
        });
    }
</script>
