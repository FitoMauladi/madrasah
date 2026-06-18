<!DOCTYPE html>
<html lang="id" data-theme="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    <title>Madrasah Luru Ilmu — Sistem Informasi Akademik</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,500;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap"
        rel="stylesheet" />
    <style>
        /* ── TOKENS ── */
        :root {
            --g950: #031d0c;
            --g900: #0a2e17;
            --g800: #0f4023;
            --g700: #166534;
            --g600: #16a34a;
            --g500: #22c55e;
            --g400: #4ade80;
            --g300: #86efac;
            --g100: #dcfce7;
            --g50: #f0fdf4;
            --gold: #f59e0b;
            --gold-bg: rgba(245, 158, 11, .12);
            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 22px;
            --radius-xl: 32px;
            --shadow-card: 0 2px 20px rgba(0, 0, 0, .07);
            --shadow-hover: 0 12px 40px rgba(0, 0, 0, .13);
            --transition: .25s cubic-bezier(.4, 0, .2, 1);
        }

        /* ── DARK THEME (default) ── */
        [data-theme="dark"] {
            --bg: #060e0a;
            --bg2: #0c1810;
            --bg3: #111e16;
            --surface: #162018;
            --surface2: #1c2a1e;
            --border: rgba(255, 255, 255, .07);
            --border2: rgba(255, 255, 255, .13);
            --text: #e8f5eb;
            --text2: rgba(232, 245, 235, .65);
            --text3: rgba(232, 245, 235, .38);
            --accent: var(--g400);
            --accent2: var(--g500);
            --hero-bg: linear-gradient(150deg, #031d0c 0%, #0f4023 50%, #166534 100%);
            --nav-bg: rgba(6, 14, 10, .88);
            --card-bg: rgba(22, 32, 24, .85);
            --hero-text: rgba(232, 245, 235, .72);
            --stat-bg: rgba(255, 255, 255, .05);
        }

        /* ── LIGHT THEME ── */
        [data-theme="light"] {
            --bg: #f8fdf9;
            --bg2: #f0fdf4;
            --bg3: #e8f8ed;
            --surface: #ffffff;
            --surface2: #f3faf5;
            --border: rgba(0, 0, 0, .08);
            --border2: rgba(0, 0, 0, .14);
            --text: #0f2417;
            --text2: #2d5a3a;
            --text3: #6b8f76;
            --accent: var(--g700);
            --accent2: var(--g600);
            --hero-bg: linear-gradient(150deg, #0f4023 0%, #15803d 50%, #16a34a 100%);
            --nav-bg: rgba(248, 253, 249, .92);
            --card-bg: rgba(255, 255, 255, .9);
            --hero-text: rgba(255, 255, 255, .78);
            --stat-bg: rgba(22, 101, 52, .06);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
            transition: background var(--transition), color var(--transition);
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--g700);
            border-radius: 99px;
        }

        /* ── NAVBAR ── */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 200;
            height: 68px;
            background: var(--nav-bg);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 2.5rem;
            gap: 1rem;
            transition: background var(--transition);
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .nav-logo {
            width: 54px;
            height: 54px;
            flex-shrink: 0;
            display: inline-block;
            /* white navbar (light mode) → dark-green logo via mask; cover crops empty canvas margins */
            background-color: #024319;
            -webkit-mask: url("{{ asset('images/logo.svg') }}") center / cover no-repeat;
            mask: url("{{ asset('images/logo.svg') }}") center / cover no-repeat;
        }

        /* green surfaces (hero card + footer) → white logo */
        .hero-card-top .nav-logo,
        .footer-brand .nav-logo {
            background-color: #fff;
        }

        /* navbar background turns dark in dark mode → white logo */
        [data-theme="dark"] #navbar .nav-logo {
            background-color: #fff;
        }

        .nav-title-wrap {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .nav-title-wrap .t1 {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text);
        }

        .nav-title-wrap .t2 {
            font-size: 11px;
            color: var(--text3);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.75rem;
            list-style: none;
            margin-left: auto;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            color: var(--text2);
            transition: color var(--transition);
            position: relative;
            padding-bottom: 2px;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1.5px;
            background: var(--accent);
            border-radius: 99px;
            transform: scaleX(0);
            transition: transform var(--transition);
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .nav-links a:hover::after {
            transform: scaleX(1);
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* ── Theme toggle (unified pill + sliding knob) ── */
        .theme-toggle {
            width: 46px;
            height: 25px;
            flex-shrink: 0;
            background: #e2ece5;
            border-radius: 100px;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            padding: 3px;
            transition: background .3s;
        }

        [data-theme="dark"] .theme-toggle {
            background: #1e3525;
        }

        .theme-toggle .toggle-knob {
            width: 19px;
            height: 19px;
            border-radius: 50%;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform .3s, background .3s;
            transform: translateX(0);
        }

        [data-theme="dark"] .theme-toggle .toggle-knob {
            transform: translateX(21px);
            background: #4ade80;
        }

        .theme-toggle .toggle-knob svg {
            width: 11px;
            height: 11px;
            fill: none;
            stroke: #3d6649;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        [data-theme="dark"] .theme-toggle .toggle-knob svg {
            stroke: #0c1810;
        }

        .theme-toggle .tt-moon {
            display: none;
        }

        [data-theme="dark"] .theme-toggle .tt-sun {
            display: none;
        }

        [data-theme="dark"] .theme-toggle .tt-moon {
            display: block;
        }

        .btn-masuk {
            background: linear-gradient(135deg, var(--g700), var(--g500));
            color: white;
            padding: 9px 20px;
            border-radius: var(--radius-sm);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all var(--transition);
            box-shadow: 0 2px 12px rgba(22, 163, 74, .3);
        }

        .btn-masuk:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 24px rgba(22, 163, 74, .4);
        }

        /* ── HERO ── */
        .hero {
            min-height: 100vh;
            background: var(--hero-bg);
            display: flex;
            align-items: center;
            padding: 120px 2.5rem 80px;
            position: relative;
            overflow: hidden;
        }

        .hero-noise {
            position: absolute;
            inset: 0;
            opacity: .035;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
            background-size: 180px;
            pointer-events: none;
        }

        .hero-dots {
            position: absolute;
            inset: 0;
            opacity: .04;
            background-image: radial-gradient(circle, white 1px, transparent 1px);
            background-size: 32px 32px;
            pointer-events: none;
        }

        .hero-glow {
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(74, 222, 128, .12) 0%, transparent 70%);
            top: -100px;
            right: -100px;
            pointer-events: none;
        }

        .hero-inner {
            max-width: 1120px;
            margin: 0 auto;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5rem;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(74, 222, 128, .12);
            border: 1px solid rgba(74, 222, 128, .25);
            color: var(--g300);
            font-size: 11px;
            font-weight: 600;
            padding: 5px 14px;
            border-radius: 99px;
            margin-bottom: 1.5rem;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .hero-badge .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--g400);
            animation: blink 2s infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: .3
            }
        }

        .hero h1 {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(2.4rem, 4.5vw, 3.6rem);
            font-weight: 400;
            line-height: 1.12;
            color: white;
            margin-bottom: 1.25rem;
        }

        .hero h1 em {
            font-style: italic;
            color: var(--g400);
        }

        .hero-desc {
            font-size: 15.5px;
            line-height: 1.8;
            color: var(--hero-text);
            margin-bottom: 2.25rem;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-hero-primary {
            background: white;
            color: var(--g900);
            padding: 13px 28px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 14.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all var(--transition);
            box-shadow: 0 4px 20px rgba(0, 0, 0, .18);
        }

        .btn-hero-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 32px rgba(0, 0, 0, .28);
        }

        .btn-hero-sec {
            background: rgba(255, 255, 255, .1);
            color: white;
            padding: 13px 28px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 14.5px;
            font-weight: 500;
            border: 1px solid rgba(255, 255, 255, .2);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all var(--transition);
        }

        .btn-hero-sec:hover {
            background: rgba(255, 255, 255, .18);
        }

        /* Hero stats card */
        .hero-card {
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .13);
            border-radius: var(--radius-lg);
            padding: 2rem;
            backdrop-filter: blur(12px);
        }

        .hero-card-top {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
        }

        .hero-card-top .label {
            font-size: 14px;
            font-weight: 600;
            color: white;
        }

        .hero-card-top .sub {
            font-size: 11px;
            color: rgba(255, 255, 255, .45);
            margin-top: 2px;
        }

        .stat-quad {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 1.25rem;
        }

        .sq-item {
            background: rgba(255, 255, 255, .07);
            border-radius: 12px;
            padding: 14px 12px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, .07);
            transition: background var(--transition);
            position: relative;
            overflow: hidden;
        }

        .sq-item:hover {
            background: rgba(255, 255, 255, .12);
        }

        /* ── STAT NUMBER EFFECTS ── */
        .sq-num {
            font-family: 'DM Mono', monospace;
            font-size: 28px;
            font-weight: 500;
            display: block;
            line-height: 1;
            position: relative;
            /* Gradient shimmer text */
            background: linear-gradient(90deg, var(--g300) 0%, var(--g400) 40%, #fff 60%, var(--g400) 80%, var(--g300) 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer-text 3s linear infinite;
        }

        @keyframes shimmer-text {
            0% {
                background-position: 200% center;
            }

            100% {
                background-position: -200% center;
            }
        }

        .sq-lbl {
            font-size: 10.5px;
            color: rgba(255, 255, 255, .5);
            margin-top: 5px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        /* Pulse ring on sq-item */
        .sq-item::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 12px;
            border: 1px solid rgba(74, 222, 128, 0);
            animation: pulse-ring 3s ease-out infinite;
        }

        .sq-item:nth-child(2)::after {
            animation-delay: .75s;
        }

        .sq-item:nth-child(3)::after {
            animation-delay: 1.5s;
        }

        .sq-item:nth-child(4)::after {
            animation-delay: 2.25s;
        }

        @keyframes pulse-ring {
            0% {
                border-color: rgba(74, 222, 128, 0);
                transform: scale(1);
            }

            40% {
                border-color: rgba(74, 222, 128, .35);
            }

            100% {
                border-color: rgba(74, 222, 128, 0);
                transform: scale(1.04);
            }
        }

        /* ── STATS BAR ENHANCED ── */
        .role-pills {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .rp {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 255, 255, .06);
            border-radius: 10px;
            padding: 10px 14px;
            border: 1px solid rgba(255, 255, 255, .06);
        }

        .rp-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .rp-av {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: white;
        }

        .rp-name {
            font-size: 13px;
            font-weight: 600;
            color: white;
        }

        .rp-desc {
            font-size: 11px;
            color: rgba(255, 255, 255, .4);
        }

        .rp-tag {
            font-size: 10.5px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 99px;
            letter-spacing: .4px;
        }

        .tag-admin {
            background: var(--gold-bg);
            color: var(--gold);
        }

        .tag-guru {
            background: rgba(74, 222, 128, .15);
            color: var(--g400);
        }

        .tag-siswa {
            background: rgba(255, 255, 255, .1);
            color: rgba(255, 255, 255, .6);
        }

        /* ── STATS BAR ── */
        .stats-bar {
            background: var(--g800);
            padding: 0 2.5rem;
            border-top: 1px solid rgba(255, 255, 255, .08);
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            position: relative;
            overflow: hidden;
        }

        /* Animated scanline on stats bar */
        .stats-bar::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(74, 222, 128, .04), transparent);
            animation: scanline 4s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes scanline {
            0% {
                left: -60%;
            }

            100% {
                left: 160%;
            }
        }

        .stats-bar-inner {
            max-width: 1120px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            position: relative;
            z-index: 1;
        }

        .sb-item {
            padding: 2rem 1.5rem;
            text-align: center;
            border-right: 1px solid rgba(255, 255, 255, .08);
            transition: background var(--transition);
            cursor: default;
            position: relative;
            overflow: hidden;
        }

        .sb-item:last-child {
            border-right: none;
        }

        .sb-item:hover {
            background: rgba(255, 255, 255, .04);
        }

        /* Glow bottom line on hover */
        .sb-item::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 20%;
            right: 20%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--g400), transparent);
            opacity: 0;
            transform: scaleX(0);
            transition: opacity .3s, transform .3s;
            border-radius: 99px;
        }

        .sb-item:hover::after {
            opacity: 1;
            transform: scaleX(1);
        }

        .sb-icon {
            font-size: 24px;
            display: block;
            margin-bottom: .6rem;
        }

        /* Big stat numbers in the bar */
        .sb-num {
            font-family: 'DM Mono', monospace;
            font-size: 2rem;
            font-weight: 500;
            display: block;
            line-height: 1;
            position: relative;
            /* Gradient glow text */
            background: linear-gradient(180deg, #fff 0%, var(--g300) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 0 8px rgba(74, 222, 128, .35));
            transition: filter .3s;
        }

        .sb-item:hover .sb-num {
            filter: drop-shadow(0 0 16px rgba(74, 222, 128, .7));
        }

        /* Odometer tick flash */
        .sb-num.tick {
            animation: tick-flash .08s ease;
        }

        @keyframes tick-flash {
            0% {
                opacity: 1;
            }

            50% {
                opacity: .55;
            }

            100% {
                opacity: 1;
            }
        }

        /* Incrementing digit wrapper */
        .sb-num-wrap {
            display: inline-flex;
            align-items: baseline;
            gap: 0;
        }

        .digit-slot {
            display: inline-block;
            overflow: hidden;
            position: relative;
            height: 1em;
            line-height: 1;
        }

        .digit-inner {
            display: flex;
            flex-direction: column;
            transition: transform 0s;
        }

        .digit-inner.rolling {
            transition: transform .1s ease-out;
        }

        .sb-lbl {
            font-size: 12px;
            color: rgba(255, 255, 255, .55);
            margin-top: 5px;
            font-weight: 500;
        }

        /* ── FITUR ── */
        .fitur {
            padding: 7rem 2.5rem;
            background: var(--bg);
        }

        .section-inner {
            max-width: 1120px;
            margin: 0 auto;
        }

        .section-eyebrow {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: var(--accent2);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-eyebrow::before {
            content: '';
            width: 28px;
            height: 2px;
            background: var(--accent2);
            border-radius: 99px;
            display: block;
        }

        .section-h {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(1.9rem, 3vw, 2.8rem);
            font-weight: 400;
            line-height: 1.2;
            color: var(--text);
            margin-bottom: .85rem;
        }

        .section-sub {
            font-size: 15.5px;
            color: var(--text2);
            line-height: 1.75;
            max-width: 520px;
        }

        .fitur-header {
            text-align: center;
            margin-bottom: 3.5rem;
        }

        .fitur-header .section-eyebrow {
            justify-content: center;
        }

        .fitur-header .section-eyebrow::before {
            display: none;
        }

        .fitur-header .section-sub {
            margin: 0 auto;
        }

        .fitur-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem;
        }

        .fc {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 2rem 1.75rem;
            transition: all var(--transition);
            cursor: default;
            position: relative;
            overflow: hidden;
        }

        .fc::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(74, 222, 128, .05), transparent);
            opacity: 0;
            transition: opacity var(--transition);
        }

        .fc:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
            border-color: var(--g500);
        }

        .fc:hover::before {
            opacity: 1;
        }

        .fc-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: var(--bg2);
            border: 1px solid var(--border2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 1.2rem;
        }

        .fc h3 {
            font-size: 15.5px;
            font-weight: 700;
            margin-bottom: .5rem;
            color: var(--text);
        }

        .fc p {
            font-size: 13.5px;
            color: var(--text2);
            line-height: 1.7;
        }

        /* ── PENGUMUMAN ── */
        .pengumuman {
            padding: 7rem 2.5rem;
            background: var(--bg2);
        }

        .peng-grid {
            max-width: 1120px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 340px 1fr;
            gap: 4rem;
            align-items: start;
        }

        .peng-left {
            position: sticky;
            top: 90px;
        }

        .btn-lihat {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--g700), var(--g500));
            color: white;
            padding: 11px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            margin-top: 2rem;
            transition: all var(--transition);
            box-shadow: 0 4px 16px rgba(22, 163, 74, .3);
        }

        .btn-lihat:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(22, 163, 74, .4);
        }

        .ann-tabs {
            display: flex;
            gap: 6px;
            margin-bottom: 1.25rem;
        }

        .ann-tab {
            font-size: 12.5px;
            font-weight: 600;
            padding: 6px 16px;
            border-radius: 99px;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text2);
            cursor: pointer;
            transition: all var(--transition);
        }

        .ann-tab.active,
        .ann-tab:hover {
            background: var(--g700);
            color: white;
            border-color: var(--g600);
        }

        .ann-search-wrap {
            position: relative;
            margin-bottom: 1rem;
        }

        .ann-search {
            width: 100%;
            padding: 10px 14px 10px 38px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border2);
            background: var(--surface);
            color: var(--text);
            font-size: 13.5px;
            font-family: 'DM Sans', sans-serif;
            transition: all var(--transition);
            outline: none;
        }

        .ann-search:focus {
            border-color: var(--g500);
            box-shadow: 0 0 0 3px rgba(34, 197, 94, .12);
        }

        .ann-search::placeholder {
            color: var(--text3);
        }

        .ann-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text3);
            pointer-events: none;
            font-size: 14px;
        }

        .ann-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .ann-item {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 1.25rem 1.5rem;
            display: flex;
            gap: 1rem;
            align-items: flex-start;
            transition: all var(--transition);
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .ann-item:hover {
            border-color: var(--g500);
            box-shadow: 0 4px 20px rgba(22, 163, 74, .1);
            transform: translateX(3px);
        }

        .ann-date-badge {
            min-width: 48px;
            text-align: center;
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 8px 6px;
            flex-shrink: 0;
        }

        .ann-day {
            font-family: 'DM Mono', monospace;
            font-size: 22px;
            font-weight: 500;
            color: var(--accent2);
            display: block;
            line-height: 1;
        }

        .ann-mon {
            font-size: 10px;
            font-weight: 700;
            color: var(--text3);
            text-transform: uppercase;
            letter-spacing: .4px;
            margin-top: 3px;
        }

        .ann-body {
            flex: 1;
            min-width: 0;
        }

        .ann-cat {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: var(--accent2);
            margin-bottom: 4px;
        }

        .ann-title {
            font-size: 14.5px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 5px;
            line-height: 1.35;
        }

        .ann-desc {
            font-size: 13px;
            color: var(--text2);
            line-height: 1.6;
        }

        .ann-meta {
            display: flex;
            gap: 12px;
            margin-top: 8px;
        }

        .ann-author {
            font-size: 11.5px;
            color: var(--text3);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .ann-empty {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--text3);
            font-size: 14px;
            background: var(--surface);
            border-radius: var(--radius-md);
            border: 1px dashed var(--border2);
        }


        /* ── SAMBUTAN ── */
        .sambutan-wrap {
            padding: 0 2.5rem 7rem;
            background: var(--bg2);
        }

        .sambutan-inner {
            max-width: 740px;
            margin: 0 auto;
        }

        .sambutan-card {
            background: linear-gradient(140deg, var(--g950), var(--g900));
            border: 1px solid rgba(74, 222, 128, .15);
            border-radius: var(--radius-xl);
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .sambutan-card::before {
            content: '\201C';
            position: absolute;
            top: -30px;
            right: 30px;
            font-family: 'DM Serif Display', serif;
            font-size: 220px;
            color: rgba(74, 222, 128, .05);
            line-height: 1;
            pointer-events: none;
        }

        .kep-info {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 1.75rem;
        }

        .kep-av {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--g800), var(--g600));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 800;
            color: white;
            border: 3px solid rgba(74, 222, 128, .25);
        }

        .kep-name {
            font-size: 16px;
            font-weight: 700;
            color: white;
        }

        .kep-job {
            font-size: 12.5px;
            color: rgba(255, 255, 255, .45);
            margin-top: 2px;
        }

        .sambutan-text {
            font-family: 'DM Serif Display', serif;
            font-size: 17px;
            font-style: italic;
            line-height: 1.9;
            color: rgba(255, 255, 255, .82);
            position: relative;
            z-index: 1;
        }

        /* ── ROLE ACCESS ── */
        .role-section {
            padding: 7rem 2.5rem;
            background: var(--bg);
        }

        .role-grid {
            max-width: 1120px;
            margin: 3rem auto 0;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem;
        }

        .role-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            overflow: hidden;
            transition: all var(--transition);
        }

        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
            border-color: var(--g500);
        }

        .rc-header {
            padding: 1.75rem 1.75rem 1.25rem;
            border-bottom: 1px solid var(--border);
        }

        .rc-icon-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: .75rem;
        }

        .rc-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .icon-admin {
            background: linear-gradient(135deg, var(--g800), var(--g600));
        }

        .icon-guru {
            background: linear-gradient(135deg, var(--g700), var(--g500));
        }

        .icon-siswa {
            background: linear-gradient(135deg, var(--g600), var(--g400));
        }

        .rc-role {
            font-size: 16.5px;
            font-weight: 700;
            color: var(--text);
        }

        .rc-desc {
            font-size: 12.5px;
            color: var(--text3);
        }

        .rc-body {
            padding: 1.25rem 1.75rem 1.75rem;
        }

        .rc-item {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 13.5px;
            color: var(--text2);
            padding: 6px 0;
            border-bottom: 1px solid var(--border);
        }

        .rc-item:last-child {
            border-bottom: none;
        }

        .rc-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--accent2);
            flex-shrink: 0;
        }

        /* ── KONTAK ── */
        .kontak {
            padding: 7rem 2.5rem;
            background: var(--bg2);
        }

        .kontak-inner {
            max-width: 1120px;
            margin: 0 auto;
        }

        .kontak-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3.5rem;
            align-items: start;
            margin-top: 3rem;
        }

        .contact-cards {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .cc {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 14px;
            transition: all var(--transition);
        }

        .cc:hover {
            border-color: var(--g500);
            transform: translateX(4px);
        }

        .cc-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: var(--bg2);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .cc-label {
            font-size: 11.5px;
            color: var(--text3);
            text-transform: uppercase;
            letter-spacing: .6px;
            margin-bottom: 3px;
        }

        .cc-val {
            font-size: 14.5px;
            font-weight: 600;
            color: var(--text);
        }

        .map-placeholder {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            height: 300px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            color: var(--text3);
            background-image: radial-gradient(var(--border2) 1px, transparent 1px);
            background-size: 24px 24px;
            position: relative;
            overflow: hidden;
        }

        .map-placeholder::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, transparent 60%, var(--surface));
        }

        .map-pin {
            font-size: 3rem;
            position: relative;
            z-index: 1;
        }

        .map-label {
            font-size: 14px;
            font-weight: 600;
            color: var(--text2);
            position: relative;
            z-index: 1;
        }

        .map-addr {
            font-size: 12.5px;
            color: var(--text3);
            position: relative;
            z-index: 1;
        }

        /* ── FOOTER ── */
        footer {
            background: var(--g950);
            color: rgba(255, 255, 255, .55);
            padding: 3.5rem 2.5rem 2rem;
            border-top: 1px solid rgba(255, 255, 255, .07);
        }

        .footer-inner {
            max-width: 1120px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            padding-bottom: 2.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .footer-brand .logo {
            margin-bottom: 1rem;
        }

        .footer-brand p {
            font-size: 13.5px;
            line-height: 1.7;
        }

        .footer-col h4 {
            font-size: 11.5px;
            font-weight: 700;
            color: rgba(255, 255, 255, .9);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-bottom: 1rem;
        }

        .footer-col ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .footer-col ul li {
            font-size: 13.5px;
        }

        .footer-col ul li a {
            color: rgba(255, 255, 255, .55);
            text-decoration: none;
            transition: color var(--transition);
        }

        .footer-col ul li a:hover {
            color: var(--g400);
        }

        .footer-bottom {
            max-width: 1120px;
            margin: 1.75rem auto 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12.5px;
            flex-wrap: wrap;
            gap: 8px;
        }

        .footer-bottom .version {
            background: rgba(74, 222, 128, .1);
            color: var(--g400);
            padding: 3px 10px;
            border-radius: 99px;
            font-size: 11.5px;
            font-family: 'DM Mono', monospace;
        }

        /* ── BACK TO TOP ── */
        .back-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 150;
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: var(--g700);
            color: white;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all var(--transition);
            box-shadow: 0 4px 20px rgba(22, 163, 74, .35);
            opacity: 0;
            pointer-events: none;
        }

        .back-top.show {
            opacity: 1;
            pointer-events: auto;
        }

        .back-top:hover {
            background: var(--g600);
            transform: translateY(-3px);
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text);
            font-size: 22px;
            padding: 4px;
        }

        .divider {
            height: 1px;
            background: var(--border);
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 1024px) {
            .fitur-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-inner {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .menu-toggle {
                display: flex;
            }

            .hero-inner {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }

            .hero-card {
                display: none;
            }

            .stats-bar-inner {
                grid-template-columns: 1fr 1fr;
            }

            .sb-item {
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, .08);
            }

            .sb-item:nth-child(2),
            .sb-item:nth-child(4) {
                border-bottom: none;
            }

            .fitur-grid {
                grid-template-columns: 1fr;
            }

            .peng-grid {
                grid-template-columns: 1fr;
            }

            .peng-left {
                position: static;
            }

            .role-grid {
                grid-template-columns: 1fr;
            }

            .kontak-grid {
                grid-template-columns: 1fr;
            }

            .footer-inner {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            /* tighten oversized desktop spacing on mobile */
            .hero {
                padding: 92px 1.5rem 56px;
                min-height: auto;
            }

            .stats-bar {
                padding: 0 1.5rem;
            }

            .fitur,
            .pengumuman,
            .role-section,
            .kontak {
                padding: 4.5rem 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .hero {
                padding: 84px 1.1rem 48px;
            }

            .hero-inner {
                gap: 2rem;
            }

            .hero h1 {
                font-size: 2.05rem;
            }

            .hero-actions {
                gap: 9px;
            }

            .hero-actions > a {
                flex: 1 1 100%;
                text-align: center;
            }

            .stats-bar-inner {
                grid-template-columns: 1fr 1fr;
            }

            .sb-item {
                padding: 1.4rem 1rem;
            }

            .fitur,
            .pengumuman,
            .role-section,
            .kontak {
                padding: 3.5rem 1.1rem;
            }

            .footer-inner {
                gap: 1.6rem;
            }
        }

        /* ── ANIMATIONS ── */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(28px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .anim {
            opacity: 0;
        }

        .anim.visible {
            animation: fadeUp .65s ease forwards;
        }

        .anim-d1 {
            animation-delay: .1s;
        }

        .anim-d2 {
            animation-delay: .2s;
        }

        .anim-d3 {
            animation-delay: .3s;
        }

        .anim-d4 {
            animation-delay: .4s;
        }

        .anim-d5 {
            animation-delay: .5s;
        }

        .anim-d6 {
            animation-delay: .6s;
        }

        .mobile-nav {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 300;
            background: var(--bg);
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2rem;
        }

        .mobile-nav.open {
            display: flex;
        }

        .mobile-nav a {
            font-family: 'DM Serif Display', serif;
            font-size: 2rem;
            color: var(--text);
            text-decoration: none;
            transition: color var(--transition);
        }

        .mobile-nav a:hover {
            color: var(--accent);
        }

        .mobile-nav-close {
            position: absolute;
            top: 1.5rem;
            right: 2rem;
            background: none;
            border: none;
            font-size: 28px;
            color: var(--text);
            cursor: pointer;
        }

        /* ── LIGHT MODE: override gradient text to solid for readability ── */
        [data-theme="light"] .sb-num {
            background: linear-gradient(180deg, var(--g800) 0%, var(--g700) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: none;
        }

        [data-theme="light"] .sb-item:hover .sb-num {
            filter: drop-shadow(0 0 8px rgba(22, 163, 74, .4));
        }

        [data-theme="light"] .sq-num {
            background: linear-gradient(90deg, var(--g700) 0%, var(--g600) 40%, var(--g800) 60%, var(--g600) 80%, var(--g700) 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ── LUCIDE ICONS (landing) ── */
        .sb-icon svg,
        .fc-icon svg,
        .cc-icon svg,
        .rc-icon svg,
        .map-pin svg,
        .ann-search-icon svg,
        .footer-col li svg,
        .ann-list svg,
        .menu-toggle svg,
        .mobile-nav-close svg,
        .back-top svg {
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .sb-icon {
            display: flex;
            justify-content: center;
        }

        .sb-icon svg {
            width: 26px;
            height: 26px;
            color: var(--g300);
        }

        .fc-icon svg {
            width: 24px;
            height: 24px;
            color: var(--accent);
        }

        .cc-icon svg {
            width: 20px;
            height: 20px;
            color: var(--accent);
        }

        .rc-icon svg {
            width: 22px;
            height: 22px;
            color: #fff;
        }

        .rp-av svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .map-pin svg {
            width: 42px;
            height: 42px;
            color: var(--accent);
        }

        .ann-search-icon svg {
            width: 15px;
            height: 15px;
            color: var(--text3);
        }

        .ann-author svg {
            width: 13px;
            height: 13px;
            vertical-align: -2px;
            margin-right: 3px;
        }

        .ann-empty svg {
            width: 34px;
            height: 34px;
            display: block;
            margin: 0 auto .75rem;
            color: var(--text3);
        }

        .footer-col li svg {
            width: 14px;
            height: 14px;
            vertical-align: -2px;
            margin-right: 7px;
        }

        .menu-toggle svg {
            width: 24px;
            height: 24px;
        }

        .mobile-nav-close svg {
            width: 27px;
            height: 27px;
        }

        .back-top svg {
            width: 20px;
            height: 20px;
        }
    </style>
</head>

<body>

    <!-- ── MOBILE NAV ── -->
    <div class="mobile-nav" id="mobileNav">
        <button class="mobile-nav-close" onclick="closeMobileNav()"><svg viewBox="0 0 24 24"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg></button>
        <a href="#beranda" onclick="closeMobileNav()">Beranda</a>
        <a href="#fitur" onclick="closeMobileNav()">Fitur</a>
        <a href="#pengumuman" onclick="closeMobileNav()">Pengumuman</a>
        <a href="#kontak" onclick="closeMobileNav()">Kontak</a>
        <a href="login"
            style="background:var(--g700);padding:12px 32px;border-radius:12px;color:white;font-size:1.1rem;">Masuk
            Sistem <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
    </div>

    <!-- ── NAVBAR ── -->
    <nav id="navbar">
        <a href="#beranda" class="nav-brand">
            <span class="nav-logo" role="img" aria-label="Logo Madrasah Luru Ilmu"></span>
            <div class="nav-title-wrap">
                <span class="t1">Madrasah Luru Ilmu</span>
                <span class="t2">Jakarta Pusat</span>
            </div>
        </a>

        <ul class="nav-links">
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#fitur">Fitur</a></li>
            <li><a href="#pengumuman">Pengumuman</a></li>
            <li><a href="#kontak">Kontak</a></li>
        </ul>

        <div class="nav-right">
            @include('partials.theme-toggle')
            <button class="menu-toggle" onclick="openMobileNav()"><svg viewBox="0 0 24 24"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg></button>
            <a href="login" class="btn-masuk">
                Masuk Sistem
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </nav>

    <!-- ── HERO ── -->
    <section class="hero" id="beranda">
        <div class="hero-noise"></div>
        <div class="hero-dots"></div>
        <div class="hero-glow"></div>
        <div class="hero-inner">
            <div>
                <div class="hero-badge"><span class="dot"></span> Sistem Informasi Akademik</div>
                <h1>Madrasah <em>Digital</em>,<br>Pendidikan Lebih Baik</h1>
                <p class="hero-desc">Platform pengelolaan akademik terpadu untuk admin, guru, dan siswa Madrasah Luru
                    Ilmu Jakarta Pusat — cepat, akurat, dan mudah diakses kapan saja.</p>
                <div class="hero-actions">
                    <a href="login" class="btn-hero-primary">
                        Masuk Sistem
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </a>
                    <a href="#pengumuman" class="btn-hero-sec">Lihat Pengumuman</a>
                </div>
            </div>

            <div class="hero-card">
                <div class="hero-card-top">
                    <span class="nav-logo" role="img" aria-label="Logo Madrasah Luru Ilmu"></span>
                    <div>
                        <div class="label">Dashboard Sistem</div>
                        <div class="sub">Tahun Ajaran 2024/2025</div>
                    </div>
                </div>
                <div class="stat-quad">
                    <div class="sq-item"><span class="sq-num" data-target="{{ $studentsCount ?? 487 }}">0</span>
                        <div class="sq-lbl">Total Siswa</div>
                    </div>
                    <div class="sq-item"><span class="sq-num" data-target="{{ $teachersCount ?? 32 }}">0</span>
                        <div class="sq-lbl">Total Guru</div>
                    </div>
                    <div class="sq-item"><span class="sq-num" data-target="{{ $classesCount ?? 18 }}">0</span>
                        <div class="sq-lbl">Total Kelas</div>
                    </div>
                    <div class="sq-item"><span class="sq-num" data-target="{{ $announcementsCount ?? 9 }}">0</span>
                        <div class="sq-lbl">Pengumuman</div>
                    </div>
                </div>
                <div class="role-pills">
                    <div class="rp">
                        <div class="rp-left">
                            <div class="rp-av" style="background:linear-gradient(135deg,#ca8a04,#fbbf24);"><svg viewBox="0 0 24 24"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="M6.376 18.91a6 6 0 0 1 11.249.003"/><circle cx="12" cy="11" r="4"/></svg></div>
                            <div>
                                <div class="rp-name">Administrator</div>
                                <div class="rp-desc">Kelola seluruh sistem</div>
                            </div>
                        </div>
                        <span class="rp-tag tag-admin">Admin</span>
                    </div>
                    <div class="rp">
                        <div class="rp-left">
                            <div class="rp-av" style="background:linear-gradient(135deg,#15803d,#22c55e);"><svg viewBox="0 0 24 24"><path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></svg></div>
                            <div>
                                <div class="rp-name">Dewan Guru</div>
                                <div class="rp-desc">Input nilai & absensi</div>
                            </div>
                        </div>
                        <span class="rp-tag tag-guru">Guru</span>
                    </div>
                    <div class="rp">
                        <div class="rp-left">
                            <div class="rp-av"
                                style="background:linear-gradient(135deg,#16a34a,#4ade80);color:#031d0c;"><svg viewBox="0 0 24 24"><path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg></div>
                            <div>
                                <div class="rp-name">Siswa</div>
                                <div class="rp-desc">Lihat nilai & jadwal</div>
                            </div>
                        </div>
                        <span class="rp-tag tag-siswa">Siswa</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── STATS BAR ── -->
    <section class="stats-bar">
        <div class="stats-bar-inner">
            <div class="sb-item">
                <span class="sb-icon"><svg viewBox="0 0 24 24"><path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg></span>
                <span class="sb-num" data-target="{{ $studentsCount ?? 487 }}">0</span>
                <div class="sb-lbl">Total Siswa</div>
            </div>
            <div class="sb-item">
                <span class="sb-icon"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
                <span class="sb-num" data-target="{{ $teachersCount ?? 32 }}">0</span>
                <div class="sb-lbl">Total Guru</div>
            </div>
            <div class="sb-item">
                <span class="sb-icon"><svg viewBox="0 0 24 24"><path d="M14 22v-4a2 2 0 1 0-4 0v4"/><path d="m18 10 3.447 1.724a1 1 0 0 1 .553.894V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-7.382a1 1 0 0 1 .553-.894L6 10"/><path d="M18 5v17"/><path d="m4 6 7.106-3.553a2 2 0 0 1 1.788 0L20 6"/><path d="M6 5v17"/><circle cx="12" cy="9" r="2"/></svg></span>
                <span class="sb-num" data-target="{{ $classesCount ?? 18 }}">0</span>
                <div class="sb-lbl">Total Kelas</div>
            </div>
            <div class="sb-item">
                <span class="sb-icon"><svg viewBox="0 0 24 24"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg></span>
                <span class="sb-num" data-target="{{ $announcementsCount ?? 9 }}">0</span>
                <div class="sb-lbl">Pengumuman Aktif</div>
            </div>
        </div>
    </section>

    <!-- ── FITUR ── -->
    <section class="fitur" id="fitur">
        <div class="section-inner">
            <div class="fitur-header">
                <div class="section-eyebrow">Fitur Unggulan</div>
                <h2 class="section-h">Semua yang Dibutuhkan<br>dalam Satu Platform</h2>
                <p class="section-sub">Enam modul terintegrasi untuk memudahkan pengelolaan akademik madrasah secara
                    menyeluruh.</p>
            </div>
            <div class="fitur-grid">
                <div class="fc anim anim-d1">
                    <div class="fc-icon"><svg viewBox="0 0 24 24"><path d="M18 21a8 8 0 0 0-16 0"/><circle cx="10" cy="8" r="5"/><path d="M22 20c0-3.37-2-6.5-4-8a5 5 0 0 0-.45-8.3"/></svg></div>
                    <h3>Manajemen Data Siswa</h3>
                    <p>Kelola data lengkap seluruh siswa — profil, kelas, dan riwayat akademik — dalam satu tempat yang
                        terstruktur.</p>
                </div>
                <div class="fc anim anim-d2">
                    <div class="fc-icon"><svg viewBox="0 0 24 24"><path d="M15 13a3 3 0 1 0-6 0"/><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20"/><circle cx="12" cy="8" r="2"/></svg></div>
                    <h3>Manajemen Data Guru</h3>
                    <p>Pengelolaan data guru, mata pelajaran yang diampu, dan jadwal mengajar secara terintegrasi.</p>
                </div>
                <div class="fc anim anim-d3">
                    <div class="fc-icon"><svg viewBox="0 0 24 24"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/></svg></div>
                    <h3>Pengelolaan Nilai</h3>
                    <p>Input dan rekap nilai akademik siswa per mata pelajaran dengan mudah dan akurat oleh guru.</p>
                </div>
                <div class="fc anim anim-d4">
                    <div class="fc-icon"><svg viewBox="0 0 24 24"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/><path d="m9 16 2 2 4-4"/></svg></div>
                    <h3>Absensi Siswa</h3>
                    <p>Pencatatan kehadiran siswa secara digital, lengkap dengan rekap bulanan yang dapat diakses kapan
                        saja.</p>
                </div>
                <div class="fc anim anim-d5">
                    <div class="fc-icon"><svg viewBox="0 0 24 24"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/></svg></div>
                    <h3>Jadwal Pelajaran</h3>
                    <p>Penyusunan dan penampilan jadwal pelajaran harian untuk setiap kelas dan guru secara otomatis.
                    </p>
                </div>
                <div class="fc anim anim-d6">
                    <div class="fc-icon"><svg viewBox="0 0 24 24"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg></div>
                    <h3>Pengumuman & Informasi</h3>
                    <p>Sampaikan informasi penting kepada seluruh warga madrasah dengan cepat melalui satu kanal resmi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ── PENGUMUMAN ── -->
    <section class="pengumuman" id="pengumuman">
        <div class="peng-grid">
            <div class="peng-left">
                <div class="section-eyebrow">Terbaru</div>
                <h2 class="section-h">Pengumuman<br>Madrasah</h2>
                <p class="section-sub">Informasi resmi terkini dari Madrasah Luru Ilmu untuk seluruh warga madrasah.</p>
                <a href="login" class="btn-lihat">
                    Lihat Semua
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"
                        viewBox="0 0 24 24">
                        <path d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            <div>
                <div class="ann-tabs">
                    <button class="ann-tab active" onclick="filterAnn('semua', this)">Semua</button>
                    <button class="ann-tab" onclick="filterAnn('akademik', this)">Akademik</button>
                    <button class="ann-tab" onclick="filterAnn('kegiatan', this)">Kegiatan</button>
                    <button class="ann-tab" onclick="filterAnn('umum', this)">Umum</button>
                </div>

                <div class="ann-search-wrap">
                    <span class="ann-search-icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></span>
                    <input type="text" class="ann-search" id="annSearch" placeholder="Cari pengumuman..."
                        oninput="searchAnn(this.value)" />
                </div>

                <div class="ann-list" id="annList"></div>
            </div>
        </div>
    </section>

    <!-- ── SAMBUTAN ── -->
    <section class="sambutan-wrap">
        <div class="sambutan-inner">
            <div class="sambutan-card">
                <div class="kep-info">
                    <div class="kep-av">K</div>
                    <div>
                        <div class="kep-name">Kepala Madrasah</div>
                        <div class="kep-job">Madrasah Luru Ilmu Jakarta Pusat</div>
                    </div>
                </div>
                <p class="sambutan-text">
                    "Dengan hadirnya sistem informasi akademik ini, kami berharap dapat memberikan pelayanan pendidikan
                    yang lebih baik, transparan, dan mudah diakses oleh seluruh warga madrasah. Semoga teknologi ini
                    menjadi jembatan menuju madrasah yang lebih maju dan berdaya saing."
                </p>
            </div>
        </div>
    </section>

    <!-- ── ROLE ACCESS ── -->
    <section class="role-section" id="akses">
        <div class="section-inner">
            <div class="section-eyebrow">Hak Akses</div>
            <h2 class="section-h">Tiga Jenis Pengguna,<br>Satu Sistem Terpadu</h2>
        </div>
        <div class="role-grid">
            <div class="role-card anim">
                <div class="rc-header">
                    <div class="rc-icon-wrap">
                        <div class="rc-icon icon-admin"><svg viewBox="0 0 24 24"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg></div>
                        <div>
                            <div class="rc-role">Administrator</div>
                            <div class="rc-desc">Akses penuh ke seluruh sistem</div>
                        </div>
                    </div>
                </div>
                <div class="rc-body">
                    <div class="rc-item"><span class="rc-dot"></span>Manajemen data siswa & guru</div>
                    <div class="rc-item"><span class="rc-dot"></span>Kelola kelas & mata pelajaran</div>
                    <div class="rc-item"><span class="rc-dot"></span>Publish pengumuman resmi</div>
                    <div class="rc-item"><span class="rc-dot"></span>Lihat laporan & statistik</div>
                    <div class="rc-item"><span class="rc-dot"></span>Manajemen akun pengguna</div>
                </div>
            </div>
            <div class="role-card anim anim-d2">
                <div class="rc-header">
                    <div class="rc-icon-wrap">
                        <div class="rc-icon icon-guru"><svg viewBox="0 0 24 24"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20"/><path d="M8 11h8"/><path d="M8 7h6"/></svg></div>
                        <div>
                            <div class="rc-role">Guru</div>
                            <div class="rc-desc">Pengelolaan kelas & akademik</div>
                        </div>
                    </div>
                </div>
                <div class="rc-body">
                    <div class="rc-item"><span class="rc-dot"></span>Input nilai siswa</div>
                    <div class="rc-item"><span class="rc-dot"></span>Kelola absensi kelas</div>
                    <div class="rc-item"><span class="rc-dot"></span>Lihat jadwal mengajar</div>
                    <div class="rc-item"><span class="rc-dot"></span>Unduh rekap nilai</div>
                    <div class="rc-item"><span class="rc-dot"></span>Baca pengumuman madrasah</div>
                </div>
            </div>
            <div class="role-card anim anim-d3">
                <div class="rc-header">
                    <div class="rc-icon-wrap">
                        <div class="rc-icon icon-siswa"><svg viewBox="0 0 24 24"><path d="M13.4 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-7.4"/><path d="M2 6h4"/><path d="M2 10h4"/><path d="M2 14h4"/><path d="M2 18h4"/><path d="M21.378 5.626a1 1 0 1 0-3.004-3.004l-5.01 5.012a2 2 0 0 0-.506.854l-.837 2.87a.5.5 0 0 0 .62.62l2.87-.837a2 2 0 0 0 .854-.506z"/></svg></div>
                        <div>
                            <div class="rc-role">Siswa</div>
                            <div class="rc-desc">Pantau perkembangan akademik</div>
                        </div>
                    </div>
                </div>
                <div class="rc-body">
                    <div class="rc-item"><span class="rc-dot"></span>Lihat nilai per mata pelajaran</div>
                    <div class="rc-item"><span class="rc-dot"></span>Cek rekap absensi</div>
                    <div class="rc-item"><span class="rc-dot"></span>Lihat jadwal pelajaran</div>
                    <div class="rc-item"><span class="rc-dot"></span>Baca pengumuman madrasah</div>
                    <div class="rc-item"><span class="rc-dot"></span>Unduh rapor digital</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── KONTAK ── -->
    <section class="kontak" id="kontak">
        <div class="kontak-inner">
            <div class="section-eyebrow">Kontak</div>
            <h2 class="section-h">Hubungi Kami</h2>
            <p class="section-sub">Ada pertanyaan tentang sistem atau madrasah? Kami siap membantu.</p>
            <div class="kontak-grid">
                <div class="contact-cards">
                    <div class="cc">
                        <div class="cc-icon"><svg viewBox="0 0 24 24"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg></div>
                        <div>
                            <div class="cc-label">Alamat</div>
                            <div class="cc-val">Jakarta Pusat, DKI Jakarta</div>
                        </div>
                    </div>
                    <div class="cc">
                        <div class="cc-icon"><svg viewBox="0 0 24 24"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg></div>
                        <div>
                            <div class="cc-label">Email</div>
                            <div class="cc-val">admin@madrasahluruilmu.sch.id</div>
                        </div>
                    </div>
                    <div class="cc">
                        <div class="cc-icon"><svg viewBox="0 0 24 24"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/></svg></div>
                        <div>
                            <div class="cc-label">Telp</div>
                            <div class="cc-val">(021) 4244357, 42873102</div>
                        </div>
                    </div>
                    <div class="cc">
                        <div class="cc-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                        <div>
                            <div class="cc-label">Jam Operasional</div>
                            <div class="cc-val">Senin – Jumat, 09.00 – 17.00</div>
                        </div>
                    </div>
                </div>
                <div class="map-placeholder">
                    <span class="map-pin"><svg viewBox="0 0 24 24"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg></span>
                    <div class="map-label">Madrasah Luru Ilmu</div>
                    <div class="map-addr">Jakarta Pusat, DKI Jakarta</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── FOOTER ── -->
    <footer>
        <div class="footer-inner">
            <div class="footer-brand">
                <div class="logo">
                    <span class="nav-logo" role="img" aria-label="Logo Madrasah Luru Ilmu" style="width:54px;height:54px;"></span>
                </div>
                <p>Sistem Informasi Akademik Berbasis Web<br>Madrasah Luru Ilmu, Jakarta Pusat</p>
                <p style="margin-top:.85rem;font-size:12.5px;opacity:.6;">Dikembangkan sebagai bagian dari tugas akhir
                    pengembangan sistem informasi akademik madrasah.</p>
            </div>
            <div class="footer-col">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#fitur">Fitur</a></li>
                    <li><a href="#pengumuman">Pengumuman</a></li>
                    <li><a href="#akses">Hak Akses</a></li>
                    <li><a href="#kontak">Kontak</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Sistem</h4>
                <ul>
                    <li><a href="login">Login Siswa</a></li>
                    <li><a href="login">Login Guru</a></li>
                    <li><a href="login">Login Admin</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Kontak</h4>
                <ul>
                    <li><svg viewBox="0 0 24 24"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>Jakarta Pusat</li>
                    <li><svg viewBox="0 0 24 24"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>info@madrasahluruilu.sch.id</li>
                    <li><svg viewBox="0 0 24 24"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/></svg>WhatsApp</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© 2025 Madrasah Luru Ilmu. All rights reserved.</span>
            <span class="version">SIA v1.0</span>
        </div>
    </footer>

    <button class="back-top" id="backTop" onclick="window.scrollTo({top:0,behavior:'smooth'})"><svg viewBox="0 0 24 24"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg></button>
    <!-- ── MODAL LOGIN ── -->
    <div id="loginModal"
        style="display:none;position:fixed;inset:0;z-index:500;background:rgba(0,0,0,.6);backdrop-filter:blur(6px);align-items:center;justify-content:center;">
        <div
            style="background:var(--surface);border:1px solid var(--border2);border-radius:var(--radius-lg);padding:2.5rem 2rem;max-width:360px;width:90%;text-align:center;position:relative;box-shadow:0 24px 60px rgba(0,0,0,.4);">
            <div
                style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,var(--g800),var(--g600));display:flex;align-items:center;justify-content:center;font-size:24px;margin:0 auto 1.25rem;">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div>
            <h3 style="font-size:17px;font-weight:700;color:var(--text);margin-bottom:.5rem;">Login Diperlukan</h3>
            <p style="font-size:13.5px;color:var(--text2);line-height:1.6;margin-bottom:1.75rem;">Silakan masuk ke
                sistem untuk membaca pengumuman selengkapnya.</p>
            <div style="display:flex;gap:10px;justify-content:center;">
                <button onclick="document.getElementById('loginModal').style.display='none'"
                    style="padding:10px 22px;border-radius:9px;border:1px solid var(--border2);background:var(--surface2);color:var(--text2);font-size:13.5px;font-weight:600;cursor:pointer;">Tutup</button>
                <a href="login"
                    style="padding:10px 22px;border-radius:9px;background:linear-gradient(135deg,var(--g700),var(--g500));color:white;font-size:13.5px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">Masuk
                    Sekarang <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
            </div>
        </div>
    </div>
    <script>
        /* ── DATA PENGUMUMAN ── */
        @php
            $landingAnnouncements = collect($announcements ?? [])->take(6)->map(function ($a) {
                $dateRaw = data_get($a, 'tgl') ?? data_get($a, 'date') ?? data_get($a, 'created_at') ?? now();
                $date = \Carbon\Carbon::parse($dateRaw);

                $catRaw = strtolower((string) (data_get($a, 'cat') ?? data_get($a, 'kategori') ?? data_get($a, 'category') ?? data_get($a, 'target') ?? 'umum'));
                $cat = in_array($catRaw, ['akademik', 'kegiatan', 'umum']) ? $catRaw : 'umum';

                return [
                    'id' => data_get($a, 'id'),
                    'cat' => $cat,
                    'day' => $date->format('d'),
                    'mon' => $date->locale('id')->translatedFormat('M'),
                    'year' => (int) $date->format('Y'),
                    'title' => data_get($a, 'judul') ?? data_get($a, 'title') ?? '-',
                    'desc' => data_get($a, 'isi') ?? data_get($a, 'desc') ?? data_get($a, 'content') ?? data_get($a, 'body') ?? '-',
                    'author' => data_get($a, 'author') ?? data_get($a, 'user.name') ?? 'Admin Madrasah',
                ];
            })->values();
        @endphp
        const announcements = @json($landingAnnouncements);

        let currentFilter = 'semua';
        let currentSearch = '';

        function renderAnn() {
            const list = document.getElementById('annList');
            let filtered = announcements;

            if (currentFilter !== 'semua') {
                filtered = filtered.filter(a => a.cat === currentFilter);
            }
            if (currentSearch.trim()) {
                const q = currentSearch.toLowerCase();
                filtered = filtered.filter(a =>
                    a.title.toLowerCase().includes(q) ||
                    a.desc.toLowerCase().includes(q)
                );
            }

            if (!filtered.length) {
                list.innerHTML = `<div class="ann-empty"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>Tidak ada pengumuman ditemukan.</div>`;
                return;
            }

            list.innerHTML = filtered.map(a => `
<div class="ann-item" onclick="showLoginModal()">                    <div class="ann-date-badge">
                        <span class="ann-day">${a.day}</span>
                        <div class="ann-mon">${a.mon}</div>
                    </div>
                    <div class="ann-body">
                        <div class="ann-cat">${a.cat.charAt(0).toUpperCase() + a.cat.slice(1)}</div>
                        <div class="ann-title">${a.title}</div>
                        <div class="ann-desc">${a.desc}</div>
                        <div class="ann-meta">
                            <span class="ann-author"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z"/></svg>${a.author}</span>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function filterAnn(cat, btn) {
            currentFilter = cat;
            document.querySelectorAll('.ann-tab').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            renderAnn();
        }

        function searchAnn(val) {
            currentSearch = val;
            renderAnn();
        }

        renderAnn();

        /* ── THEME TOGGLE (shared key 'theme'; initial theme set by partials.theme-init in <head>) ── */
        document.getElementById('themeToggle')?.addEventListener('click', function () {
            const html = document.documentElement;
            const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
        });

        /* ── BACK TO TOP ── */
        const backTop = document.getElementById('backTop');
        window.addEventListener('scroll', () => {
            backTop.classList.toggle('show', window.scrollY > 400);
        });

        /* ── SCROLL ANIMATIONS ── */
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    observer.unobserve(e.target);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.anim').forEach(el => observer.observe(el));

        /* ── COUNTER ANIMATION (enhanced with odometer-style tick) ── */
        function animateCounter(el) {
            const target = parseInt(el.dataset.target);
            const duration = 1800;
            const totalSteps = 60;
            const stepTime = duration / totalSteps;
            let step = 0;

            /* easeOutExpo easing */
            function easeOutExpo(t) {
                return t === 1 ? 1 : 1 - Math.pow(2, -10 * t);
            }

            const interval = setInterval(() => {
                step++;
                const progress = easeOutExpo(step / totalSteps);
                const current = Math.round(progress * target);
                el.textContent = current;

                /* tick flash on sb-num */
                if (el.classList.contains('sb-num')) {
                    el.classList.remove('tick');
                    void el.offsetWidth; /* reflow */
                    el.classList.add('tick');
                }

                if (step >= totalSteps) {
                    el.textContent = target;
                    clearInterval(interval);
                }
            }, stepTime);
        }

        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.querySelectorAll('[data-target]').forEach(animateCounter);
                    counterObserver.unobserve(e.target);
                }
            });
        }, { threshold: 0.3 });

        document.querySelectorAll('.stats-bar, .hero-card').forEach(el => counterObserver.observe(el));

        /* ── MOBILE NAV ── */
        function openMobileNav()  { document.getElementById('mobileNav').classList.add('open'); }
        function closeMobileNav() { document.getElementById('mobileNav').classList.remove('open'); }

        /* ── NAVBAR SCROLL EFFECT ── */
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            nav.style.boxShadow = window.scrollY > 10 ? '0 4px 30px rgba(0,0,0,.12)' : 'none';
        });
                function showLoginModal() {
            const m = document.getElementById('loginModal');
            m.style.display = 'flex';
            m.onclick = e => { if (e.target === m) m.style.display = 'none'; };
}
    </script>
</body>
</html>