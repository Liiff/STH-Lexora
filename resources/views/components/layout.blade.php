@props(['title' => null, 'description' => null])

@php
    $site = \App\Support\PublicShowcaseData::site();
    $pageTitle = $title
        ? $title . ' — ' . $site['full_name']
        : $site['full_name'] . ' | Membangun Integritas, Menegakkan Keadilan.';
    $metaDescription = $description ?? $site['description'];
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="theme-color" content="#14243A">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased min-h-screen flex flex-col">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:bg-primary focus:text-on-primary focus:px-gutter-md focus:py-2 focus:rounded-sm focus:font-label focus:text-label-lg">
        Lewati ke konten utama
    </a>

    <x-navbar />

    <main id="konten-utama" class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
