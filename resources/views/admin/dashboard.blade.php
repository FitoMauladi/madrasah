<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.theme-init')
    <title>Dashboard Admin — Madrasah</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>

<body>
    <div id="progress-bar"></div>
    <div class="toast-container" id="toast-container"></div>

    @include('admin.partials.sidebar')

    <div class="overlay" id="overlay"></div>

    @include('admin.partials.mobile-nav')

    <div class="main">
        @include('admin.partials.topbar')

        <main class="content">
            @include('admin.partials.sections.overview')
            @include('admin.partials.sections.siswa')
            @include('admin.partials.sections.guru')
            @include('admin.partials.sections.kelas')
            @include('admin.partials.sections.mapel')
            @include('admin.partials.sections.nilai')
            @include('admin.partials.sections.absensi')
            @include('admin.partials.sections.jadwal')
            @include('admin.partials.sections.pengumuman')
        </main>
    </div><!-- /.main -->

    @include('admin.partials.modals.profil')
    @include('admin.partials.modals.siswa')
    @include('admin.partials.modals.guru')
    @include('admin.partials.modals.kelas')
    @include('admin.partials.modals.mapel')
    @include('admin.partials.modals.nilai')
    @include('admin.partials.modals.detail-nilai')
    @include('admin.partials.modals.absensi')
    @include('admin.partials.modals.jadwal')
    @include('admin.partials.modals.pengumuman')

    @include('admin.partials.scripts')
</body>

</html>
