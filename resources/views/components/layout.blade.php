@props(['title' => null, 'description' => null, 'image' => null])

@php
    $fullTitle = $title ? "{$title} · {$site['name']}" : "{$site['name']} · {$site['role']}";
    $description ??= $site['intro'];
@endphp

<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#020e0c">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    @if ($image)
        <meta property="og:image" content="{{ $image }}">
    @endif
    <link rel="icon" href="{{ asset('favicon.svg') }}?v=2" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main">До змісту</a>
    <canvas class="triangles" data-triangles aria-hidden="true"></canvas>
    <x-site-header />
    <main id="main">{{ $slot }}</main>
    <x-site-footer />
</body>
</html>
