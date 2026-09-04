@props([
    'title' => 'Elias Ward',
    'description' => 'Elias Ward designs software and writes about the craft of it. Essays, projects, and what he is working on now.',
    'current' => '/',
])
<!DOCTYPE html>
<html lang="en" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,400..600;1,14..32,400..600&family=Newsreader:ital,opsz,wght@0,6..72,300..600;1,6..72,300..600&display=swap" rel="stylesheet">
    @vite(['resources/css/site.css'])
</head>
<body class="isolate bg-canvas font-sans text-ink" data-instant-navigation>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:bg-ink focus:px-4 focus:py-2 focus:text-sm focus:text-canvas">Skip to content</a>
    <x-nav :links="$site->nav_links" :current="$current"/>
    <main id="main">
        {{ $slot }}
    </main>
    <x-footer :links="$site->footer_links"/>
</body>
</html>
