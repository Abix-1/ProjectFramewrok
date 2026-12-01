<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Render dynamic $title passed by child views; fallback to default string if null -->
    <title>{{ $title ?? 'Güss & Bjourdan | Visual First Portfolio' }}</title>

    <!-- Google Fonts Preconnect for reduced network latency -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500&family=Playfair Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">

    <!-- Vite directive injecting compiled asset bundles (CSS + Alpine/Vanilla JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="main-top" class="bg-[var(--surface)] text-[var(--color-text)] font-sans antialiased min-h-screen selection:bg-black selection:text-white relative">
    
    <!-- Outer Content Container: Relative z-index 10 creates a base stacking layer -->
    <div class="w-full relative z-10">
        <!-- Main slot where specific page views (e.g., home.blade.php) inject their HTML -->
        {{ $slot }}
    </div>

    <!-- Render Site Footer in high stacking context (z-index 40) above canvas -->
    <x-layouts.footer />

    <!-- 
        Stack Placeholder for viewport-fixed overlays (e.g. scroll veil).
        Pushed code renders at the end of <body> to avoid clipping/transform traps.
    -->
    @stack('overlays')

</body>
</html>