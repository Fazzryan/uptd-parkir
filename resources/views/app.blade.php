<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="index, follow" />
    <meta name="description" content="Situs Resmi UPTD Pengelola Parkir Dinas Perhubungan Kabupaten Tasikmalaya - Informasi Tarif Parkir, Wilayah Parkir Resmi, Panduan Juru Parkir, dan Berita Terkini." />

    {{-- Title Tag Utama untuk SEO & Inertia --}}
    <title inertia>{{ config('app.name') && config('app.name') !== 'Laravel' ? config('app.name') : 'UPTD Pengelola Parkir Dishub Kab. Tasikmalaya' }}</title>

    {{-- Fallback Open Graph / Social Media Preview --}}
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="UPTD Pengelola Parkir Kab. Tasikmalaya" />
    <meta property="og:title" content="UPTD Pengelola Parkir Kab. Tasikmalaya" />
    <meta property="og:description" content="Situs Resmi UPTD Pengelola Parkir Dinas Perhubungan Kabupaten Tasikmalaya - Informasi Tarif Parkir, Wilayah Parkir Resmi, Panduan Juru Parkir, dan Berita Terkini." />
    <meta property="og:image" content="{{ asset('assets/logo/logotasik.png') }}" />

    @viteReactRefresh
    @routes
    @vite(['resources/css/app.css', 'resources/js/app.tsx'])
    @inertiaHead
    {{-- icon website --}}
    <link rel="icon" type="image/png" href="{{ asset('assets/logo/logotasik.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="font-sans antialiased bg-gray-50 text-slate-900">
    @inertia
</body>

</html>
