<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.theme-init')
    <title>Portal Siswa — Madrasah Luru Ilmu</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;1,9..40,400&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/siswa-dashboard.css') }}">
</head>
<body>
    <div id="progress-bar"></div>
    <div class="toast-container" id="toast-container"></div>

    @include('siswa.partials.sidebar')

    <div class="overlay" id="overlay" onclick="closeSidebarMobile()"></div>

    @include('siswa.partials.mobile-nav')

    <div class="main">
        @include('siswa.partials.topbar')
        <main class="content">
            @include('siswa.partials.sections.dashboard')
            @include('siswa.partials.sections.nilai')
            @include('siswa.partials.sections.absensi')
            @include('siswa.partials.sections.pengumuman')
        </main>
    </div>

    @include('siswa.partials.modals.profil')
    @include('siswa.partials.modals.detail-nilai')
    @include('siswa.partials.scripts')
</body>
</html>
