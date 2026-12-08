{{-- Tag PWA: manifest, ikon, dan warna tema. Dipakai di <head> layout dan halaman login. --}}
<meta name="theme-color" content="#5a9e9a">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="SEC Mojoagung">
<link rel="manifest" href="{{ asset('manifest.json') }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/pwa/icon-192.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/pwa/apple-touch-icon.png') }}">
<script src="{{ asset('js/pwa.js') }}" defer></script>
