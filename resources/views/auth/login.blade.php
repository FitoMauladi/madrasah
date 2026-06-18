<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.theme-init')
    <title>Masuk — Madrasah Luru Ilmu</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap"
        rel="stylesheet">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* ── Theme tokens ── */
        :root {
            --green-950: #052e16;
            --green-900: #14532d;
            --green-800: #166534;
            --green-700: #15803d;
            --green-600: #16a34a;
            --green-500: #22c55e;
            --green-400: #4ade80;
            --green-300: #86efac;
            --green-100: #dcfce7;
            --green-50: #f0fdf4;
            --gold: #ca8a04;
            --gold-bg: #fef9c3;
        }

        /* Light mode */
        [data-theme="light"] {
            --bg-page: #f4f7f4;
            --bg-card: #ffffff;
            --bg-input: #f8faf8;
            --bg-input-focus: #ffffff;
            --bg-role-idle: #f4f7f4;
            --bg-role-hover: #edfbf1;
            --bg-role-active: #e6f9ed;
            --border: #d9e8dc;
            --border-focus: #22c55e;
            --border-role-active: #16a34a;
            --text-primary: #0f2417;
            --text-secondary: #3d6649;
            --text-muted: #7aa889;
            --text-placeholder: #9bbda8;
            --shadow-card: 0 4px 24px rgba(15, 36, 23, .07), 0 1px 4px rgba(15, 36, 23, .04);
            --shadow-btn: 0 4px 16px rgba(22, 163, 74, .35);
            --divider: #daeadd;
            --err-bg: #fef2f2;
            --err-border: #fecaca;
            --err-text: #b91c1c;
            --toggle-bg: #e2ece5;
            --toggle-knob: #ffffff;
            --toggle-icon: #3d6649;
        }

        /* Dark mode */
        [data-theme="dark"] {
            --bg-page: #0c1810;
            --bg-card: #121f15;
            --bg-input: #182b1d;
            --bg-input-focus: #1e3525;
            --bg-role-idle: #182b1d;
            --bg-role-hover: #1e3525;
            --bg-role-active: #1e3b27;
            --border: #243d2a;
            --border-focus: #22c55e;
            --border-role-active: #16a34a;
            --text-primary: #e8f5ec;
            --text-secondary: #86c99a;
            --text-muted: #4d7a5c;
            --text-placeholder: #3a5e47;
            --shadow-card: 0 4px 32px rgba(0, 0, 0, .5), 0 1px 6px rgba(0, 0, 0, .3);
            --shadow-btn: 0 4px 20px rgba(22, 163, 74, .4);
            --divider: #1e3525;
            --err-bg: #2a1515;
            --err-border: #7f2d2d;
            --err-text: #fca5a5;
            --toggle-bg: #1e3525;
            --toggle-knob: #4ade80;
            --toggle-icon: #4ade80;
        }

        html {
            height: 100%;
        }

        body {
            font-family: 'Sora', sans-serif;
            min-height: 100vh;
            background: var(--bg-page);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            transition: background .3s;
            color: var(--text-primary);
        }

        /* ── Floating BG blobs ── */
        .bg-blobs {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: .18;
            transition: opacity .4s;
        }

        [data-theme="dark"] .blob {
            opacity: .12;
        }

        .blob-1 {
            width: 500px;
            height: 500px;
            background: #22c55e;
            top: -160px;
            left: -160px;
        }

        .blob-2 {
            width: 400px;
            height: 400px;
            background: #16a34a;
            bottom: -120px;
            right: -120px;
        }

        .blob-3 {
            width: 300px;
            height: 300px;
            background: #4ade80;
            top: 40%;
            left: 55%;
        }

        /* ── Main card ── */
        .card {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            max-width: 900px;
            min-height: 580px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-card);
            border: 1px solid var(--border);
            background: var(--bg-card);
            animation: fadeUp .5s cubic-bezier(.22, 1, .36, 1) both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ── Left panel ── */
        .left {
            background: linear-gradient(145deg, var(--green-950) 0%, var(--green-800) 60%, var(--green-600) 100%);
            padding: 2.25rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .left-noise {
            position: absolute;
            inset: 0;
            opacity: .035;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 23px, rgba(255, 255, 255, 1) 23px, rgba(255, 255, 255, 1) 24px),
                repeating-linear-gradient(90deg, transparent, transparent 23px, rgba(255, 255, 255, 1) 23px, rgba(255, 255, 255, 1) 24px);
        }

        .left-glow {
            position: absolute;
            bottom: -100px;
            right: -80px;
            width: 340px;
            height: 340px;
            background: radial-gradient(circle, rgba(74, 222, 128, .18) 0%, transparent 70%);
            pointer-events: none;
        }

        .left-glow-top {
            position: absolute;
            top: -80px;
            left: 40%;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(255, 255, 255, .06) 0%, transparent 70%);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            position: relative;
            z-index: 1;
        }

        .brand-mark {
            width: 56px;
            height: 56px;
            flex-shrink: 0;
            display: inline-block;
            background-color: #fff;
            /* green left panel → white logo via mask; cover crops empty canvas margins */
            -webkit-mask: url("{{ asset('images/logo.svg') }}") center / cover no-repeat;
            mask: url("{{ asset('images/logo.svg') }}") center / cover no-repeat;
        }

        .brand-name {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            line-height: 1.3;
        }

        .brand-place {
            font-size: 11px;
            color: rgba(255, 255, 255, .4);
            margin-top: 1px;
        }

        .left-mid {
            position: relative;
            z-index: 1;
        }

        .badge-live {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .16);
            color: #a7f3c2;
            font-size: 10.5px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 100px;
            margin-bottom: 1.25rem;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .live-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--green-400);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: .5;
                transform: scale(.82);
            }
        }

        .left-heading {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(1.65rem, 2.4vw, 2.2rem);
            color: #fff;
            line-height: 1.2;
            margin-bottom: .75rem;
        }

        .left-heading em {
            font-style: italic;
            color: var(--green-400);
        }

        .left-desc {
            font-size: 13px;
            color: rgba(255, 255, 255, .55);
            line-height: 1.75;
            margin-bottom: 1.75rem;
            max-width: 300px;
        }

        .role-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .role-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 13px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 11px;
            transition: background .2s;
        }

        .role-row:hover {
            background: rgba(255, 255, 255, .11);
        }

        .role-row-l {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 800;
            color: #fff;
        }

        .avatar svg {
            width: 17px;
            height: 17px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .rr-name {
            font-size: 12.5px;
            font-weight: 600;
            color: #fff;
        }

        .rr-sub {
            font-size: 11px;
            color: rgba(255, 255, 255, .4);
            margin-top: 1px;
        }

        .pill {
            font-size: 10px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 100px;
            letter-spacing: .3px;
        }

        .pill-admin {
            background: var(--gold-bg);
            color: var(--gold);
        }

        .pill-guru {
            background: rgba(74, 222, 128, .15);
            color: var(--green-400);
        }

        .pill-siswa {
            background: rgba(255, 255, 255, .1);
            color: rgba(255, 255, 255, .6);
        }

        .left-footer {
            position: relative;
            z-index: 1;
            font-size: 11px;
            color: rgba(255, 255, 255, .25);
        }

        /* ── Right panel ── */
        .right {
            padding: 2.25rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--bg-card);
            position: relative;
            transition: background .3s;
        }

        .right::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 1px;
            height: 100%;
            background: linear-gradient(to bottom, transparent 0%, var(--border) 20%, var(--border) 80%, transparent 100%);
        }

        /* Theme toggle */
        .theme-toggle {
            position: absolute;
            top: 1.25rem;
            right: 1.25rem;
            width: 46px;
            height: 25px;
            background: var(--toggle-bg);
            border-radius: 100px;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            padding: 3px;
            transition: background .3s;
        }

        .toggle-knob {
            width: 19px;
            height: 19px;
            border-radius: 50%;
            background: var(--toggle-knob);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            transition: transform .3s, background .3s;
            transform: translateX(0);
        }

        [data-theme="dark"] .toggle-knob {
            transform: translateX(21px);
        }

        .toggle-knob svg {
            width: 11px;
            height: 11px;
            stroke: var(--toggle-icon);
            stroke-width: 2;
            fill: none;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 500;
            color: var(--text-muted);
            text-decoration: none;
            margin-bottom: 1.5rem;
            transition: color .2s;
        }

        .back-link:hover {
            color: var(--green-600);
        }

        .back-link svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            stroke-width: 2;
            fill: none;
        }

        .r-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.6rem;
            color: var(--text-primary);
            margin-bottom: 4px;
            line-height: 1.2;
        }

        .r-sub {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 1.5rem;
        }

        /* Role selector */
        .r-label {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--text-secondary);
            letter-spacing: .3px;
            margin-bottom: 8px;
            display: block;
            text-transform: uppercase;
        }

        .role-tabs {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 7px;
            margin-bottom: 1.1rem;
        }

        .rtab {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            padding: 10px 6px;
            border: 1.5px solid var(--border);
            border-radius: 11px;
            cursor: pointer;
            background: var(--bg-role-idle);
            transition: border-color .18s, background .18s, box-shadow .18s;
        }

        .rtab:hover {
            border-color: var(--green-400);
            background: var(--bg-role-hover);
        }

        .rtab.active {
            border-color: var(--border-role-active);
            background: var(--bg-role-active);
            box-shadow: 0 0 0 3px rgba(22, 163, 74, .12);
        }

        .rtab-ico {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            transition: color .18s;
        }

        .rtab.active .rtab-ico {
            color: var(--border-role-active);
        }

        .rtab-name {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-secondary);
            letter-spacing: .2px;
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: .15rem 0 .9rem;
            color: var(--text-muted);
            font-size: 11px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: .5px;
            background: var(--divider);
        }

        /* Error box */
        .err-box {
            display: none;
            align-items: center;
            gap: 8px;
            background: var(--err-bg);
            border: 1px solid var(--err-border);
            color: var(--err-text);
            border-radius: 10px;
            padding: 9px 13px;
            font-size: 12.5px;
            font-weight: 500;
            margin-bottom: .9rem;
        }

        .err-box.show {
            display: flex;
        }

        .err-box svg {
            width: 15px;
            height: 15px;
            stroke: currentColor;
            stroke-width: 2;
            fill: none;
            flex-shrink: 0;
        }

        /* Fields */
        .field {
            margin-bottom: .9rem;
        }

        .field label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 5px;
            letter-spacing: .2px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap svg.ico {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            stroke: var(--text-muted);
            stroke-width: 2;
            fill: none;
            pointer-events: none;
        }

        .input-wrap input {
            width: 100%;
            padding: 10px 13px 10px 36px;
            font-family: 'Sora', sans-serif;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-primary);
            background: var(--bg-input);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            outline: none;
            transition: border-color .18s, background .18s, box-shadow .18s;
        }

        .input-wrap input::placeholder {
            color: var(--text-placeholder);
        }

        .input-wrap input:focus {
            border-color: var(--border-focus);
            background: var(--bg-input-focus);
            box-shadow: 0 0 0 3px rgba(34, 197, 94, .1);
        }

        .pw-toggle {
            position: absolute;
            right: 11px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-muted);
            padding: 3px;
        }

        .pw-toggle:hover {
            color: var(--green-600);
        }

        .pw-toggle svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            stroke-width: 2;
            fill: none;
            display: block;
        }

        /* Footer row */
        .foot-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.1rem;
        }

        .check-label {
            display: flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            font-size: 12.5px;
            color: var(--text-secondary);
        }

        .check-label input[type="checkbox"] {
            accent-color: var(--green-600);
            width: 14px;
            height: 14px;
            cursor: pointer;
        }

        .forgot {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--green-600);
            text-decoration: none;
            transition: color .2s;
        }

        .forgot:hover {
            color: var(--green-800);
        }

        /* Submit button */
        .btn {
            width: 100%;
            padding: 12px;
            background: var(--green-700);
            color: #fff;
            font-family: 'Sora', sans-serif;
            font-size: 14px;
            font-weight: 700;
            border: none;
            border-radius: 11px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background .18s, transform .12s, box-shadow .18s;
            letter-spacing: .2px;
        }

        .btn:hover {
            background: var(--green-800);
            transform: translateY(-1px);
            box-shadow: var(--shadow-btn);
        }

        .btn:active {
            transform: translateY(0);
            box-shadow: none;
        }

        .btn svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            stroke-width: 2.5;
            fill: none;
        }

        /* Note */
        .note {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 11.5px;
            color: var(--text-muted);
            line-height: 1.65;
        }

        .note a {
            color: var(--green-600);
            text-decoration: none;
            font-weight: 600;
        }

        .note a:hover {
            text-decoration: underline;
        }

        /* ── Responsive ── */
        @media (max-width: 700px) {
            body {
                padding: 1rem;
                align-items: flex-start;
                padding-top: 2.5rem;
            }

            .card {
                grid-template-columns: 1fr;
                min-height: unset;
            }

            .left {
                display: none;
            }

            .right::before {
                display: none;
            }

            .right {
                padding: 2rem 1.5rem;
            }
        }

        @media (max-width: 420px) {
            body {
                padding: .75rem;
                padding-top: 1.75rem;
            }

            .right {
                padding: 1.6rem 1.15rem;
            }

            .theme-toggle {
                top: .9rem;
                right: .9rem;
            }
        }
    </style>
</head>

<body>

    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <div class="card">

        <!-- LEFT PANEL -->
        <div class="left">
            <div class="left-noise"></div>
            <div class="left-glow"></div>
            <div class="left-glow-top"></div>

            <a href="/" class="brand" style="text-decoration:none;">
                <span class="brand-mark" role="img" aria-label="Logo Madrasah Luru Ilmu"></span>
                <div>
                    <div class="brand-name">Madrasah Luru Ilmu</div>
                    <div class="brand-place">Jakarta Pusat</div>
                </div>
            </a>

            <div class="left-mid">
                <div class="badge-live">
                    <span class="live-dot"></span>
                    Sistem Informasi Akademik
                </div>
                <h1 class="left-heading">
                    Selamat Datang<br>di Madrasah <em>Digital</em>
                </h1>
                <p class="left-desc">
                    Masuk untuk mengakses nilai, absensi, jadwal, dan pengumuman dalam satu platform terintegrasi.
                </p>

                <div class="role-list">
                    <div class="role-row">
                        <div class="role-row-l">
                            <div class="avatar" style="background:var(--green-900);"><svg viewBox="0 0 24 24"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="M6.376 18.91a6 6 0 0 1 11.249.003"/><circle cx="12" cy="11" r="4"/></svg></div>
                            <div>
                                <div class="rr-name">Administrator</div>
                                <div class="rr-sub">Kelola seluruh sistem akademik</div>
                            </div>
                        </div>
                        <span class="pill pill-admin">Admin</span>
                    </div>
                    <div class="role-row">
                        <div class="role-row-l">
                            <div class="avatar" style="background:var(--green-700);"><svg viewBox="0 0 24 24"><path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></svg></div>
                            <div>
                                <div class="rr-name">Dewan Guru</div>
                                <div class="rr-sub">Input nilai & absensi siswa</div>
                            </div>
                        </div>
                        <span class="pill pill-guru">Guru</span>
                    </div>
                    <div class="role-row">
                        <div class="role-row-l">
                            <div class="avatar" style="background:var(--green-500); color:var(--green-950);"><svg viewBox="0 0 24 24"><path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg></div>
                            <div>
                                <div class="rr-name">Siswa</div>
                                <div class="rr-sub">Lihat nilai, jadwal & absensi</div>
                            </div>
                        </div>
                        <span class="pill pill-siswa">Siswa</span>
                    </div>
                </div>
            </div>

            <div class="left-footer">
                © {{ date('Y') }} Madrasah Luru Ilmu · v1.0
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="right">

            <!-- Theme Toggle -->
            <button class="theme-toggle" id="themeToggle" aria-label="Ganti tema">
                <div class="toggle-knob" id="toggleKnob">
                    <!-- Sun icon (light) -->
                    <svg id="iconSun" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="5" />
                        <path
                            d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
                    </svg>
                    <!-- Moon icon (dark) — hidden initially -->
                    <svg id="iconMoon" viewBox="0 0 24 24" style="display:none;">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                    </svg>
                </div>
            </button>

            <a href="/" class="back-link">
                <svg viewBox="0 0 24 24">
                    <path d="M19 12H5M12 5l-7 7 7 7" />
                </svg>
                Kembali ke Beranda
            </a>

            <h2 class="r-title">Masuk ke Sistem</h2>
            <p class="r-sub">Gunakan akun yang diberikan oleh madrasah</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Role selector -->
                <span class="r-label">Masuk sebagai</span>
                <div class="role-tabs">
                    <div class="rtab" id="tab-admin" onclick="selectRole('admin')" role="button" tabindex="0">
                        <span class="rtab-ico">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
                        </span>
                        <span class="rtab-name">Admin</span>
                    </div>
                    <div class="rtab active" id="tab-guru" onclick="selectRole('guru')" role="button" tabindex="0">
                        <span class="rtab-ico">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20"/><path d="M8 11h8"/><path d="M8 7h6"/></svg>
                        </span>
                        <span class="rtab-name">Guru</span>
                    </div>
                    <div class="rtab" id="tab-siswa" onclick="selectRole('siswa')" role="button" tabindex="0">
                        <span class="rtab-ico">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13.4 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-7.4"/><path d="M2 6h4"/><path d="M2 10h4"/><path d="M2 14h4"/><path d="M2 18h4"/><path d="M21.378 5.626a1 1 0 1 0-3.004-3.004l-5.01 5.012a2 2 0 0 0-.506.854l-.837 2.87a.5.5 0 0 0 .62.62l2.87-.837a2 2 0 0 0 .854-.506z"/></svg>
                        </span>
                        <span class="rtab-name">Siswa</span>
                    </div>
                </div>
                <input type="hidden" name="role" id="roleInput" value="guru">

                <div class="divider">detail akun</div>

                <!-- Error alert -->
                @if ($errors->any())
                    <div class="err-box show">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 8v4M12 16h.01" />
                        </svg>
                        <span>Username, email, atau password salah.</span>
                    </div>
                @endif

                <!-- Login field -->
                <div class="field">
                    <label for="login">Email / Username / NIP / NISN</label>
                    <div class="input-wrap">
                        <svg class="ico" viewBox="0 0 24 24">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <input type="text" id="login" name="login" value="{{ old('login') }}"
                            placeholder="Email / Username / NIP / NISN" autocomplete="username" required autofocus>
                    </div>
                </div>

                <!-- Password field -->
                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <svg class="ico" viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        <input type="password" id="password" name="password" placeholder="••••••••"
                            autocomplete="current-password" required>
                        <button type="button" class="pw-toggle" id="pwToggle" aria-label="Tampilkan password">
                            <svg id="eye-show" viewBox="0 0 24 24">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg id="eye-hide" viewBox="0 0 24 24" style="display:none;">
                                <path
                                    d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19M1 1l22 22" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember + forgot -->
                <div class="foot-row">
                    <label class="check-label">
                        <input type="checkbox" name="remember" id="remember">
                        <span>Ingat saya</span>
                    </label>
                    <a href="#" class="forgot">Lupa password?</a>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn">
                    Masuk Sekarang
                    <svg viewBox="0 0 24 24">
                        <path d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </button>

            </form>

            <p class="note">
                Kendala saat login? Hubungi administrator madrasah.<br>
                <a href="mailto:info@madrasahluruilu.sch.id">info@madrasahluruilu.sch.id</a>
            </p>

        </div><!-- /right -->
    </div><!-- /card -->

    <script>
        // ── Role selector ──
        function selectRole(role) {
            ['admin', 'guru', 'siswa'].forEach(r => {
                document.getElementById('tab-' + r).classList.remove('active');
            });
            document.getElementById('tab-' + role).classList.add('active');
            document.getElementById('roleInput').value = role;
        }

        // Keyboard accessibility for role tabs
        document.querySelectorAll('.rtab').forEach(tab => {
            tab.addEventListener('keydown', e => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    tab.click();
                }
            });
        });

        // ── Password toggle ──
        document.getElementById('pwToggle').addEventListener('click', function () {
            const pw = document.getElementById('password');
            const eyeShow = document.getElementById('eye-show');
            const eyeHide = document.getElementById('eye-hide');
            const showing = pw.type === 'password';
            pw.type = showing ? 'text' : 'password';
            eyeShow.style.display = showing ? 'none' : 'block';
            eyeHide.style.display = showing ? 'block' : 'none';
            this.setAttribute('aria-label', showing ? 'Sembunyikan password' : 'Tampilkan password');
        });

        // ── Theme toggle ──
        const html = document.documentElement;
        const toggleBtn = document.getElementById('themeToggle');
        const iconSun = document.getElementById('iconSun');
        const iconMoon = document.getElementById('iconMoon');

        // Restore saved preference
        const savedTheme = html.getAttribute('data-theme') || localStorage.getItem('theme') || 'light';
        applyTheme(savedTheme);

        toggleBtn.addEventListener('click', () => {
            const next = html.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
            applyTheme(next);
            localStorage.setItem('theme', next);
        });

        function applyTheme(theme) {
            html.setAttribute('data-theme', theme);
            if (theme === 'dark') {
                iconSun.style.display = 'none';
                iconMoon.style.display = 'block';
            } else {
                iconSun.style.display = 'block';
                iconMoon.style.display = 'none';
            }
        }
    </script>

</body>

</html>