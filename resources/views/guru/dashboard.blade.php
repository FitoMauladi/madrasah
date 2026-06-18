<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.theme-init')
    <title>Dashboard Guru — Madrasah Luru Ilmu</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/guru-dashboard.css') }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
</head>
<body>
    <div id="progress-bar"></div>

    @include('guru.partials.sidebar')

    <div class="overlay" id="overlay"></div>

    @include('guru.partials.mobile-nav')

    <div class="main">
        @include('guru.partials.topbar')
        <main class="content">
            @include('guru.partials.sections.overview')
            @include('guru.partials.sections.nilai')
            @include('guru.partials.sections.absensi')
            @include('guru.partials.sections.jadwal')
            @include('guru.partials.sections.pengumuman')
        </main>
    </div>

    <div class="toast-container" id="toast-container"></div>

    @include('guru.partials.modals.profil')
    @include('guru.partials.modals.nilai')
    @include('guru.partials.modals.detail-nilai')
    @include('guru.partials.modals.absensi')
    @include('guru.partials.modals.detail-absensi')

    @include('guru.partials.scripts')
</body>
</html>
