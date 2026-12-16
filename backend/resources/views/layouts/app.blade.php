@php
    $aoccCssFile = base_path('public/css/aocc.css');
    $aoccJsFile = base_path('public/js/aocc.js');
    $aoccCssVersion = is_file($aoccCssFile) ? filemtime($aoccCssFile) : 1;
    $aoccJsVersion = is_file($aoccJsFile) ? filemtime($aoccJsFile) : 1;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AOCC Semarang — Alfa-Omega Community Church')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ephesis&family=Instrument+Serif:ital@0;1&family=Inter:wght@300;400;500;600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    @if (View::hasSection('opening_intro'))
    <script>
        (function () {
            try {
                var params = new URLSearchParams(window.location.search);
                var forceIntro = params.get('intro') === '1' || params.get('replay') === '1';
                var skipIntro = params.get('intro') === '0';
                var hasHash = Boolean(window.location.hash && window.location.hash !== '#hero');
                var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                var seen = sessionStorage.getItem('aocc_intro_played') === '1';
                if (!skipIntro && !reduced && (forceIntro || (!seen && !hasHash))) {
                    document.documentElement.classList.add('aocc-intro-active');
                    document.documentElement.dataset.introStage = 'black';
                }
            } catch (e) {}
        })();
    </script>
    @endif
    <link rel="stylesheet" href="{{ route('assets.serve', ['path' => 'css/aocc.css']) }}?v={{ $aoccCssVersion }}">
    <script id="aocc-site-config" type="application/json">@json($siteConfig ?? [])</script>
    <script src="{{ route('assets.serve', ['path' => 'js/aocc.js']) }}?v={{ $aoccJsVersion }}" defer></script>
</head>
<body>
    @yield('content')
</body>
</html>
