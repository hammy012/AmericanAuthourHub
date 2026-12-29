@php
    $heroVariants = [
        'writing' => [
            'eyebrow' => 'SELF-PUBLISHING & BOOK MARKETING SERVICES',
            'headline_main' => 'Bring Your Book Idea to Life With',
            'headline_accent' => 'Expert Support',
            'subheadline' => 'Customized self-publishing, book marketing, and social media support from a dedicated team.',
            'stage_value' => 'Currently writing my book',
        ],
        'ready' => [
            'eyebrow' => 'SELF-PUBLISHING & BOOK MARKETING SERVICES',
            'headline_main' => 'Your Manuscript Is Ready. Let’s Get It',
            'headline_accent' => 'Published',
            'subheadline' => 'Customized self-publishing, book marketing, and social media support from a dedicated team.',
            'stage_value' => 'My manuscript is complete',
        ],
        'published' => [
            'eyebrow' => 'SELF-PUBLISHING & BOOK MARKETING SERVICES',
            'headline_main' => 'Published Your Book but Struggling to',
            'headline_accent' => 'Reach Readers?',
            'subheadline' => 'Targeted book marketing and author social media management built to grow your visibility.',
            'stage_value' => 'My book is already published',
        ],
    ];

    $defaultHero = [
        'eyebrow' => 'SELF-PUBLISHING & BOOK MARKETING SERVICES',
        'headline_main' => 'From Manuscript to Market — Publish With',
        'headline_accent' => 'Expert Support',
        'subheadline' => 'Self-publishing, book marketing, and social media management — tailored by a dedicated team.',
        'stage_value' => '',
    ];

    $hero = $heroVariants[$activeStage ?? ''] ?? $defaultHero;

    $books = [
        [
            'key' => 'journey',
            'title' => 'Survival of the Species',
            'subtitle' => 'The Journey',
            'author' => 'Suresh Gupta',
            'genre' => 'Cosmic Sci-Fi',
            'badge_class' => 'badge-scifi',
            'cover' => asset('assets/covers/thumbs/journey.webp'),
            'glow' => 'rgba(14, 165, 233, 0.32)',
            'modal_title' => 'Survival of the Species: The Journey • Suresh Gupta',
        ],
        [
            'key' => 'our_sun',
            'title' => 'Survival of the Species',
            'subtitle' => 'Our Sun',
            'author' => 'Suresh Gupta',
            'genre' => 'Trilogy Book I',
            'badge_class' => 'badge-solar',
            'cover' => asset('assets/covers/thumbs/our-sun.webp'),
            'glow' => 'rgba(249, 115, 22, 0.32)',
            'modal_title' => 'Survival of the Species: Our Sun • Suresh Gupta',
        ],
        [
            'key' => 'saved_words',
            'title' => 'Silent Words',
            'subtitle' => "What the Poems Didn't Say",
            'author' => 'Crystal Rauch',
            'genre' => 'Poetry & Memoir',
            'badge_class' => 'badge-memoir',
            'cover' => asset('assets/covers/thumbs/silent-words.webp'),
            'glow' => 'rgba(16, 185, 129, 0.32)',
            'modal_title' => "Silent Words: What the Poems Didn't Say • Crystal Rauch",
        ],
        [
            'key' => 'fog_steam',
            'title' => 'Fog of Steam',
            'subtitle' => 'Edwardian Mystery',
            'author' => 'Suresh Gupta',
            'genre' => 'Mystery',
            'badge_class' => 'badge-amber',
            'cover' => asset('assets/covers/thumbs/fog-of-steam.webp'),
            'glow' => 'rgba(217, 119, 6, 0.32)',
            'modal_title' => 'Fog of Steam • Written by Suresh Gupta',
        ],
        [
            'key' => 'shadow',
            'title' => 'Call of Shadow',
            'subtitle' => 'Talira',
            'author' => 'Lucas Hanley',
            'genre' => 'Dark Fantasy YA',
            'badge_class' => 'badge-fantasy',
            'cover' => asset('assets/covers/thumbs/call-of-shadow.webp'),
            'glow' => 'rgba(168, 85, 247, 0.32)',
            'modal_title' => 'Call of Shadow: Talira • Lucas Hanley',
        ],
    ];

    $preferredOrigin = rtrim(app()->environment('local') ? url('/') : config('app.url', url('/')), '/');
    $canonicalUrl = $preferredOrigin . '/self-publishing';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self-Publishing &amp; Book Marketing Services for Authors</title>
    <meta name="description" content="Publish and promote your book with professional self-publishing, book marketing and social media management. Get your personalized publishing plan.">
    <meta name="robots" content="index, follow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/imgs/fav.png') }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="American Author Hub">
    <meta property="og:title" content="Self-Publishing &amp; Book Marketing Services for Authors">
    <meta property="og:description" content="Publish and promote your book with professional self-publishing, book marketing and social media management. Get your personalized publishing plan.">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ asset('assets/imgs/og-cover.jpg') }}">

    <!-- Exact Home Page Fonts: Montserrat (headings) + Plus Jakarta Sans (body) + Outfit (labels) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800;900&family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome (non-blocking) -->
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"></noscript>

    <!-- Preload main hero cover -->
    <link rel="preload" as="image" href="{{ asset('assets/covers/thumbs/journey.webp') }}">

    <style>
        :root {
            --brand-red: #9F0B07;
            --brand-red-dark: #820805;
            --brand-navy: #001529;
            --brand-navy-light: #002768;
            --font-heading: 'Montserrat', sans-serif;
            --font-body: 'Plus Jakarta Sans', sans-serif;
            --font-label: 'Outfit', 'Plus Jakarta Sans', sans-serif;
            --text-dark: #001529;
            --text-body: #334155;
            --text-muted: #64748b;
            --border: rgba(226, 232, 240, 0.95);
            --radius-card: 18px;
            --radius-btn: 10px;
            --shadow-soft: 0 12px 34px rgba(0, 21, 41, 0.07);
            --shadow-hover: 0 22px 48px rgba(159, 11, 7, 0.12);
            --container: 1180px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            -webkit-text-size-adjust: 100%;
        }

        body {
            margin: 0;
            font-family: var(--font-body);
            background: #ffffff;
            color: var(--text-body);
            line-height: 1.6;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4 {
            font-family: var(--font-heading);
            color: var(--text-dark);
            letter-spacing: -0.015em;
            margin: 0;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .container {
            width: 100%;
            max-width: var(--container);
            margin: 0 auto;
            padding: 0 20px;
        }

        .text-red {
            color: var(--brand-red);
        }

        /* ========== Minimal Header (No Nav Menu) ========== */
        .lp-header {
            position: sticky;
            top: 0;
            z-index: 900;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
            transition: box-shadow 0.3s ease;
        }

        .lp-header.scrolled {
            box-shadow: 0 10px 28px rgba(0, 21, 41, 0.07);
        }

        .lp-header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 70px;
        }

        .lp-logo img {
            height: 44px;
            width: auto;
            object-fit: contain;
        }

        .lp-scroll-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: linear-gradient(90deg, var(--brand-navy) 0%, var(--brand-red) 100%);
            transition: width 0.08s linear;
        }

        /* ========== Buttons (Matching Home Page Style) ========== */
        .btn-red {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: var(--brand-red);
            color: #ffffff;
            text-decoration: none;
            font-family: var(--font-heading);
            font-weight: 700;
            font-size: 14.5px;
            padding: 15px 26px;
            border-radius: var(--radius-btn);
            border: none;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(159, 11, 7, 0.25);
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), background 0.25s ease, box-shadow 0.25s ease;
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .btn-red::after {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.28), transparent);
            transform: skewX(-20deg);
            transition: left 0.65s ease;
        }

        .btn-red:hover {
            background: var(--brand-red-dark);
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(159, 11, 7, 0.34);
            color: #ffffff;
        }

        .btn-red:hover::after {
            left: 150%;
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #ffffff;
            color: var(--text-dark);
            text-decoration: none;
            font-family: var(--font-heading);
            font-weight: 700;
            font-size: 14px;
            padding: 14px 22px;
            border-radius: var(--radius-btn);
            border: 1.5px solid #cbd5e1;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .btn-outline:hover {
            border-color: var(--brand-navy);
            color: var(--brand-red);
            transform: translateY(-2px);
        }

        .btn-header {
            display: none;
            padding: 11px 20px;
            font-size: 13px;
        }

        @media (min-width: 768px) {
            .btn-header {
                display: inline-flex;
            }
        }

        /* ========== Rich Slow Delayed Scrolling Appear Animations ========== */
        .reveal {
            opacity: 0;
            transform: translate3d(0, 50px, 0);
            transition:
                opacity 1.7s cubic-bezier(0.22, 1, 0.36, 1),
                transform 1.7s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        .reveal.from-left {
            transform: translate3d(-56px, 0, 0);
        }

        .reveal.from-right {
            transform: translate3d(56px, 0, 0);
        }

        .reveal.zoom-in {
            transform: scale(0.88) translate3d(0, 34px, 0);
        }

        .reveal.visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Hero entrance animations on page load (slow, graceful stagger) */
        .hero-anim {
            opacity: 0;
            transform: translate3d(0, 34px, 0);
            animation: heroEnter 1.45s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .hero-anim.d1 { animation-delay: 0.15s; }
        .hero-anim.d2 { animation-delay: 0.40s; }
        .hero-anim.d3 { animation-delay: 0.65s; }
        .hero-anim.d4 { animation-delay: 0.90s; }
        .hero-anim.d5 { animation-delay: 1.15s; }

        @keyframes heroEnter {
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .reveal, .hero-anim {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
                animation: none !important;
            }
            .hero-book-card {
                animation: none !important;
            }
        }

        /* ========== Section Headings ========== */
        .eyebrow {
            display: inline-block;
            font-family: var(--font-label);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--brand-red);
            margin-bottom: 10px;
        }

        .section-title {
            font-family: var(--font-heading);
            font-size: clamp(1.75rem, 3.3vw, 2.55rem);
            font-weight: 800;
            text-transform: uppercase;
            line-height: 1.18;
            color: var(--text-dark);
            margin-bottom: 12px;
        }

        .section-sub {
            font-size: 15.5px;
            color: var(--text-muted);
            max-width: 580px;
            margin: 0 auto;
        }

        .section-head {
            text-align: center;
            margin-bottom: 42px;
        }

        .section-pad {
            padding: 64px 0;
        }

        @media (min-width: 992px) {
            .section-pad {
                padding: 82px 0;
            }
        }

        /* ========== 01. HERO (Clean White Home-Page Style!) ========== */
        .hero {
            position: relative;
            background:
                radial-gradient(circle at 86% 22%, rgba(159, 11, 7, 0.065) 0%, transparent 45%),
                radial-gradient(circle at 12% 82%, rgba(0, 39, 104, 0.04) 0%, transparent 52%),
                #ffffff;
            overflow: hidden;
            padding: 36px 0 46px;
        }

        @media (min-width: 992px) {
            .hero {
                min-height: calc(100vh - 72px);
                display: flex;
                align-items: center;
                padding: 28px 0 38px;
            }
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 34px;
            align-items: center;
        }

        @media (min-width: 992px) {
            .hero-grid {
                grid-template-columns: 1.08fr 0.92fr;
                gap: 44px;
            }
        }

        .hero-title {
            font-family: var(--font-heading);
            font-size: clamp(1.9rem, 3.3vw, 2.75rem);
            font-weight: 800;
            text-transform: uppercase;
            line-height: 1.18;
            letter-spacing: -0.015em;
            color: var(--brand-navy);
            margin-bottom: 14px;
        }

        .hero-sub {
            font-size: 16px;
            color: var(--text-muted);
            max-width: 520px;
            margin: 0 0 18px;
            line-height: 1.62;
        }

        .hero-bullets {
            list-style: none;
            padding: 0;
            margin: 0 0 24px;
            display: grid;
            gap: 8px;
        }

        .hero-bullets li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .hero-bullets i {
            color: var(--brand-red);
            font-size: 13px;
        }

        .hero-btns {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        .hero-btns .btn-red {
            width: 100%;
        }

        .hero-btns .btn-outline {
            width: 100%;
        }

        @media (min-width: 520px) {
            .hero-btns .btn-red,
            .hero-btns .btn-outline {
                width: auto;
            }
        }

        .hero-note {
            margin: 12px 0 0;
            font-size: 12.5px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Hero Right 3D Book Pedestal Showcase */
        .hero-visual {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .hero-book-stage {
            position: relative;
            width: 290px;
            height: 295px;
            perspective: 1400px;
        }

        @media (min-width: 992px) {
            .hero-book-stage {
                width: 410px;
                height: 390px;
            }
        }

        .hero-pedestal {
            position: absolute;
            bottom: 12px;
            left: 50%;
            transform: translateX(-50%);
            width: 92%;
            height: 36px;
            border-radius: 50%;
            background: radial-gradient(ellipse at center, rgba(0, 21, 41, 0.22) 0%, rgba(0, 21, 41, 0.06) 55%, transparent 78%);
            z-index: 0;
        }

        .hero-book-card {
            position: absolute;
            border-radius: 4px 12px 12px 4px;
            overflow: hidden;
            cursor: pointer;
            box-shadow: -12px 20px 36px rgba(0, 21, 41, 0.28), 0 4px 14px rgba(0, 0, 0, 0.12);
            transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.5s ease;
            background: #0f172a;
        }

        .hero-book-card::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 11px;
            background: linear-gradient(to right, rgba(0,0,0,0.6), rgba(255,255,255,0.28), rgba(0,0,0,0.2));
            z-index: 2;
            pointer-events: none;
        }

        .hero-book-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-book-main {
            width: 162px;
            height: 244px;
            left: 50%;
            top: 12px;
            transform: translateX(-50%) rotateY(-12deg);
            z-index: 3;
            animation: floatCenter 5.5s ease-in-out infinite;
        }

        .hero-book-left {
            width: 122px;
            height: 184px;
            left: 0;
            top: 52px;
            transform: rotateY(16deg) rotateZ(-8deg);
            z-index: 1;
            animation: floatLeft 6.5s ease-in-out infinite;
        }

        .hero-book-right {
            width: 122px;
            height: 184px;
            right: 0;
            top: 58px;
            transform: rotateY(-18deg) rotateZ(8deg);
            z-index: 2;
            animation: floatRight 6s ease-in-out infinite;
        }

        @media (min-width: 992px) {
            .hero-book-main {
                width: 218px;
                height: 326px;
                top: 18px;
            }
            .hero-book-left {
                width: 164px;
                height: 246px;
                left: 0;
                top: 76px;
            }
            .hero-book-right {
                width: 164px;
                height: 246px;
                right: 0;
                top: 84px;
            }
        }

        @keyframes floatCenter {
            0%, 100% { transform: translateX(-50%) rotateY(-12deg) translateY(0); }
            50% { transform: translateX(-50%) rotateY(-7deg) translateY(-10px); }
        }

        @keyframes floatLeft {
            0%, 100% { transform: rotateY(16deg) rotateZ(-8deg) translateY(0); }
            50% { transform: rotateY(10deg) rotateZ(-6deg) translateY(-8px); }
        }

        @keyframes floatRight {
            0%, 100% { transform: rotateY(-18deg) rotateZ(8deg) translateY(0); }
            50% { transform: rotateY(-12deg) rotateZ(6deg) translateY(-7px); }
        }

        .hero-book-card:hover {
            box-shadow: -18px 26px 46px rgba(159, 11, 7, 0.25), 0 8px 22px rgba(0, 21, 41, 0.22);
        }

        .hero-hint-pill {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            z-index: 5;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 22px rgba(0, 21, 41, 0.12);
            color: var(--text-dark);
            font-family: var(--font-heading);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.03em;
            padding: 8px 16px;
            border-radius: 999px;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
        }

        .hero-hint-pill i {
            color: var(--brand-red);
        }

        /* ========== 02. Trust Strip ========== */
        .trust-strip {
            background: #f8fafc;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 20px 0;
        }

        .trust-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .trust-item {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            font-family: var(--font-heading);
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-dark);
        }

        @media (min-width: 768px) {
            .trust-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 20px;
            }
            .trust-item {
                justify-content: center;
            }
        }

        .trust-item i {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: rgba(159, 11, 7, 0.09);
            color: var(--brand-red);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        /* ========== 03. Author Journey (Compact & Punchy) ========== */
        .journey-section {
            background: #ffffff;
        }

        .journey-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 18px;
        }

        @media (min-width: 768px) {
            .journey-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 22px;
            }
        }

        .journey-card {
            background: #ffffff;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-card);
            padding: 26px 24px;
            cursor: pointer;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .journey-card:hover {
            transform: translateY(-7px);
            border-color: var(--brand-red);
            box-shadow: var(--shadow-hover);
        }

        .journey-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(0, 39, 104, 0.07);
            color: var(--brand-navy-light);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            transition: all 0.3s ease;
        }

        .journey-card:hover .journey-icon {
            background: var(--brand-red);
            color: #ffffff;
            transform: scale(1.08);
        }

        .journey-card h3 {
            font-size: 1.08rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .journey-card p {
            margin: 0;
            font-size: 14px;
            color: var(--text-muted);
            flex: 1;
        }

        .journey-link {
            font-family: var(--font-heading);
            font-size: 12.5px;
            font-weight: 700;
            color: var(--brand-red);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* ========== 04. Interactive 3D Book Portfolio (Light Editorial Match!) ========== */
        .portfolio-section {
            background: linear-gradient(180deg, #ffffff 0%, #faf6f6 52%, #f4eded 100%);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        /* Mobile static cover fallback */
        .books-mobile {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            align-items: start;
        }

        .books-mobile .m-book:last-child:nth-child(odd) {
            grid-column: 1 / -1;
            max-width: 210px;
            margin: 0 auto;
            width: 100%;
        }

        .m-book {
            background: #ffffff;
            border: 1px solid #eadede;
            border-radius: 14px;
            padding: 10px;
            text-align: center;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
            min-width: 0;
        }

        .m-book-cover {
            width: 100%;
            aspect-ratio: 2 / 3;
            border-radius: 4px 10px 10px 4px;
            overflow: hidden;
            margin-bottom: 10px;
            box-shadow: -4px 8px 16px rgba(0, 0, 0, 0.18);
            background: #0f172a;
        }

        .m-book img {
            width: 100%;
            height: 100%;
            aspect-ratio: 2 / 3;
            object-fit: cover;
            display: block;
        }

        .m-book h3 {
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 2px;
            line-height: 1.25;
        }

        .m-book p {
            font-size: 11.5px;
            color: var(--text-muted);
            margin: 0;
        }

        /* Desktop 3D Bookshelf */
        .books-3d-row1,
        .books-3d-row2,
        .shelf-ledge {
            display: none;
        }

        @media (min-width: 768px) {
            .books-mobile {
                display: none;
            }

            .books-3d-row1 {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 28px;
                justify-items: center;
            }

            .books-3d-row2 {
                display: flex;
                justify-content: center;
                gap: 48px;
                margin-top: 26px;
            }

            .shelf-ledge {
                display: block;
                height: 16px;
                background: linear-gradient(180deg, #2b130e 0%, #150805 100%);
                border-radius: 4px;
                box-shadow: 0 14px 28px rgba(0, 0, 0, 0.28), inset 0 2px 3px rgba(255, 255, 255, 0.14);
                margin: 22px 0 10px;
                position: relative;
            }

            .shelf-ledge::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 3px;
                background: linear-gradient(90deg, #9F0B07 0%, #c5a880 50%, #9F0B07 100%);
                opacity: 0.7;
            }
        }

        .book-3d {
            width: 100%;
            max-width: 255px;
            text-align: center;
            cursor: pointer;
            perspective: 1200px;
        }

        .book-3d-frame {
            position: relative;
            width: 100%;
            aspect-ratio: 2 / 3;
            border-radius: 4px 14px 14px 4px;
            overflow: hidden;
            transform-style: preserve-3d;
            box-shadow: -10px 16px 28px -4px rgba(0, 0, 0, 0.36), 0 4px 12px rgba(0, 0, 0, 0.12);
            transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.5s ease;
            margin-bottom: 14px;
            background: #0f172a;
        }

        .book-3d:hover .book-3d-frame {
            transform: translateY(-12px) rotateY(-14deg) rotateX(4deg) scale(1.03);
            box-shadow: -22px 28px 40px -6px rgba(0, 0, 0, 0.48), 0 0 32px var(--glow, rgba(159, 11, 7, 0.3));
        }

        .book-spine {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 13px;
            background: linear-gradient(to right, rgba(0,0,0,0.68) 0%, rgba(255,255,255,0.26) 45%, rgba(0,0,0,0.35) 100%);
            z-index: 4;
            pointer-events: none;
        }

        .book-sheen {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.14) 0%, transparent 40%, rgba(0,0,0,0.18) 100%);
            z-index: 3;
            pointer-events: none;
        }

        .book-3d-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .badge-genre {
            display: inline-block;
            font-family: var(--font-label);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            padding: 3px 10px;
            border-radius: 999px;
            margin-bottom: 6px;
        }

        .badge-scifi { background: rgba(14, 165, 233, 0.12); color: #0284c7; border: 1px solid rgba(14, 165, 233, 0.3); }
        .badge-solar { background: rgba(249, 115, 22, 0.12); color: #ea580c; border: 1px solid rgba(249, 115, 22, 0.3); }
        .badge-memoir { background: rgba(16, 185, 129, 0.12); color: #059669; border: 1px solid rgba(16, 185, 129, 0.3); }
        .badge-amber { background: rgba(217, 119, 6, 0.12); color: #d97706; border: 1px solid rgba(217, 119, 6, 0.3); }
        .badge-fantasy { background: rgba(168, 85, 247, 0.12); color: #9333ea; border: 1px solid rgba(168, 85, 247, 0.3); }

        .book-3d h3 {
            font-size: 1rem;
            font-weight: 800;
            margin-bottom: 2px;
        }

        .book-3d .book-author {
            font-size: 12.5px;
            color: var(--text-muted);
            margin: 0 0 10px;
        }

        .btn-flip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            padding: 9px 14px;
            border-radius: 999px;
            background: var(--brand-red);
            color: #ffffff;
            border: none;
            font-family: var(--font-heading);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.25s ease, transform 0.25s ease;
        }

        .book-3d:hover .btn-flip {
            background: var(--brand-red-dark);
            transform: translateY(-2px);
        }

        /* ========== 05. Services (Clean Compact Grid) ========== */
        .services-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 18px;
        }

        @media (min-width: 768px) {
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 22px;
            }
        }

        .service-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: var(--radius-card);
            padding: 24px 22px;
            display: flex;
            gap: 16px;
            align-items: flex-start;
            box-shadow: 0 4px 16px rgba(0, 21, 41, 0.03);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease, border-color 0.25s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
            border-color: rgba(159, 11, 7, 0.3);
            box-shadow: var(--shadow-soft);
        }

        .service-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--brand-navy);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .service-card.accent .service-icon {
            background: var(--brand-red);
        }

        .service-card h3 {
            font-size: 1.05rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .service-card p {
            margin: 0;
            font-size: 14px;
            color: var(--text-muted);
        }

        /* ========== 06. How It Works (4 Steps + Animated Line) ========== */
        .steps-section {
            background: #f8fafc;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .steps-wrap {
            position: relative;
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        @media (min-width: 992px) {
            .steps-wrap {
                grid-template-columns: repeat(4, 1fr);
                gap: 22px;
            }
        }

        .steps-line-bg {
            display: none;
        }

        @media (min-width: 992px) {
            .steps-line-bg {
                display: block;
                position: absolute;
                top: 30px;
                left: 12%;
                right: 12%;
                height: 3px;
                background: #e2e8f0;
                z-index: 0;
                overflow: hidden;
            }
            .steps-line-fill {
                height: 100%;
                width: 0%;
                background: linear-gradient(90deg, var(--brand-navy), var(--brand-red));
                transition: width 2.6s cubic-bezier(0.22, 1, 0.36, 1);
            }
            .steps-wrap.line-active .steps-line-fill {
                width: 100%;
            }
        }

        .step-card {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 0 8px;
        }

        .step-num {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #ffffff;
            border: 3px solid var(--brand-navy);
            color: var(--brand-navy);
            font-family: var(--font-heading);
            font-size: 1.25rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
            box-shadow: 0 8px 20px rgba(0, 21, 41, 0.08);
            transition: all 0.3s ease;
        }

        .step-card:hover .step-num {
            background: var(--brand-red);
            border-color: var(--brand-red);
            color: #ffffff;
            transform: scale(1.1);
        }

        .step-card h3 {
            font-size: 0.96rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .step-card p {
            margin: 0;
            font-size: 13.5px;
            color: var(--text-muted);
        }

        /* ========== 07. Two-Step Lead Form ========== */
        .form-section {
            background:
                radial-gradient(circle at 8% 12%, rgba(159, 11, 7, 0.05) 0%, transparent 45%),
                radial-gradient(circle at 92% 88%, rgba(0, 39, 104, 0.05) 0%, transparent 45%),
                #ffffff;
        }

        .form-layout {
            display: grid;
            grid-template-columns: 1fr;
            gap: 28px;
            align-items: start;
        }

        @media (min-width: 992px) {
            .form-layout {
                grid-template-columns: 0.88fr 1.12fr;
                gap: 44px;
            }
        }

        .includes-box {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: var(--radius-card);
            padding: 24px 22px;
            margin-top: 20px;
        }

        .includes-box h3 {
            font-size: 0.95rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .includes-list {
            list-style: none;
            padding: 0;
            margin: 0 0 20px;
            display: grid;
            gap: 10px;
        }

        .includes-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .includes-list i {
            color: var(--brand-red);
        }

        .mini-books-label {
            font-family: var(--font-label);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin: 0 0 10px;
        }

        .mini-books-row {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
        }

        .mini-book-btn {
            padding: 0;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
            background: #fff;
            cursor: pointer;
            aspect-ratio: 2 / 3;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .mini-book-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.16);
        }

        .mini-book-btn img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .lead-card {
            background: #ffffff;
            border: 1.5px solid var(--border);
            border-radius: 20px;
            padding: 26px 20px;
            box-shadow: 0 20px 50px rgba(0, 21, 41, 0.08);
        }

        @media (min-width: 640px) {
            .lead-card {
                padding: 34px 32px;
            }
        }

        .stepper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .step-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-family: var(--font-heading);
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
        }

        .step-pill.active { color: var(--brand-navy); }
        .step-pill.done { color: #059669; }

        .step-dot {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #475569;
            font-size: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .step-pill.active .step-dot { background: var(--brand-navy); color: #fff; }
        .step-pill.done .step-dot { background: #059669; color: #fff; }

        .form-bar {
            height: 4px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
            margin-bottom: 22px;
        }

        .form-bar-fill {
            height: 100%;
            width: 50%;
            background: linear-gradient(90deg, var(--brand-navy), var(--brand-red));
            transition: width 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .form-step {
            display: none;
            animation: stepFade 0.35s ease;
        }

        .form-step.active { display: block; }

        @keyframes stepFade {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .field-group { margin-bottom: 18px; }

        .field-label {
            display: block;
            font-family: var(--font-heading);
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 9px;
        }

        .option-list {
            display: grid;
            gap: 8px;
        }

        .option-tile {
            position: relative;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            cursor: pointer;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--text-dark);
            background: #fff;
            transition: all 0.2s ease;
        }

        .option-tile:hover {
            border-color: rgba(159, 11, 7, 0.45);
        }

        .option-tile input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .opt-check {
            width: 19px;
            height: 19px;
            border-radius: 50%;
            border: 2px solid #cbd5e1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            color: transparent;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .option-tile.is-check .opt-check { border-radius: 5px; }

        .option-tile.selected {
            border-color: var(--brand-navy);
            background: rgba(0, 21, 41, 0.04);
            font-weight: 600;
        }

        .option-tile.selected .opt-check {
            border-color: var(--brand-red);
            background: var(--brand-red);
            color: #fff;
        }

        .input-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        @media (min-width: 560px) {
            .input-grid { grid-template-columns: 1fr 1fr; }
            .input-full { grid-column: 1 / -1; }
        }

        .form-input {
            width: 100%;
            padding: 12px 14px;
            font-family: var(--font-body);
            font-size: 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            color: var(--text-dark);
            outline: none;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            background: #fff;
            border-color: var(--brand-navy);
            box-shadow: 0 0 0 4px rgba(0, 39, 104, 0.08);
        }

        .consent-row {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            font-size: 12.5px;
            color: var(--text-muted);
            margin: 14px 0 18px;
        }

        .consent-row input {
            width: 16px;
            height: 16px;
            margin-top: 2px;
            accent-color: var(--brand-red);
            flex-shrink: 0;
        }

        .consent-row a {
            color: var(--brand-navy-light);
            font-weight: 700;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-back {
            padding: 14px 18px;
            border-radius: var(--radius-btn);
            border: 1.5px solid #cbd5e1;
            background: #fff;
            color: var(--text-muted);
            font-family: var(--font-heading);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .form-error {
            display: none;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .form-error.show { display: block; }

        .form-success {
            display: none;
            text-align: center;
            padding: 24px 10px;
        }

        .form-success.show { display: block; animation: stepFade 0.4s ease; }

        .success-icon {
            width: 66px;
            height: 66px;
            border-radius: 50%;
            background: rgba(5, 150, 105, 0.12);
            color: #059669;
            font-size: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }

        /* ========== 08. FAQ ========== */
        .faq-section {
            background: #f8fafc;
            border-top: 1px solid var(--border);
        }

        .faq-list {
            max-width: 780px;
            margin: 0 auto;
            display: grid;
            gap: 10px;
        }

        .faq-item {
            background: #fff;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            transition: border-color 0.25s ease;
        }

        .faq-item.open { border-color: var(--brand-navy); }

        .faq-trigger {
            width: 100%;
            background: transparent;
            border: none;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            text-align: left;
            font-family: var(--font-heading);
            font-size: 14px;
            font-weight: 700;
            color: var(--text-dark);
            cursor: pointer;
        }

        .faq-plus {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: rgba(159, 11, 7, 0.08);
            color: var(--brand-red);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            flex-shrink: 0;
            transition: transform 0.3s ease, background 0.3s ease, color 0.3s ease;
        }

        .faq-item.open .faq-plus {
            transform: rotate(45deg);
            background: var(--brand-red);
            color: #fff;
        }

        .faq-panel {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .faq-panel-inner {
            padding: 0 18px 16px;
            font-size: 14px;
            color: var(--text-muted);
        }

        /* ========== 09. Final CTA ========== */
        .final-cta {
            background: #ffffff;
            border-top: 1px solid var(--border);
            text-align: center;
            padding: 68px 0;
        }

        .final-cta h2 {
            font-size: clamp(1.7rem, 3.6vw, 2.6rem);
            font-weight: 800;
            text-transform: uppercase;
            max-width: 720px;
            margin: 0 auto 12px;
            line-height: 1.18;
        }

        .final-cta p {
            color: var(--text-muted);
            max-width: 560px;
            margin: 0 auto 24px;
            font-size: 15.5px;
        }

        /* ========== Minimal Footer ========== */
        .lp-footer {
            background: var(--brand-navy);
            color: rgba(255, 255, 255, 0.72);
            padding: 24px 0 92px;
            font-size: 13px;
        }

        @media (min-width: 768px) {
            .lp-footer { padding: 24px 0; }
        }

        .lp-footer-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        @media (min-width: 768px) {
            .lp-footer-inner { flex-direction: row; }
        }

        .lp-footer-links {
            display: flex;
            gap: 18px;
        }

        .lp-footer-links a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
        }

        .lp-footer-links a:hover { color: #fff; text-decoration: underline; }

        /* ========== Sticky Mobile Bottom CTA ========== */
        .mobile-sticky-cta {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 850;
            padding: 10px 16px calc(10px + env(safe-area-inset-bottom));
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border-top: 1px solid var(--border);
            box-shadow: 0 -8px 24px rgba(0, 21, 41, 0.1);
            transform: translateY(115%);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .mobile-sticky-cta.visible { transform: translateY(0); }
        .mobile-sticky-cta .btn-red { width: 100%; padding: 14px 18px; font-size: 13.5px; }

        @media (min-width: 768px) {
            .mobile-sticky-cta { display: none; }
        }

        /* ========== Lead Form Scrollable Modal ========== */
        .lead-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 9500;
            background: rgba(0, 15, 35, 0.72);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 14px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .lead-modal-overlay.open {
            display: flex;
            opacity: 1;
        }

        .lead-modal-dialog {
            width: 100%;
            max-width: 600px;
            max-height: calc(100vh - 28px);
            max-height: calc(100dvh - 28px);
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 30px 70px rgba(0, 15, 35, 0.4);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transform: translateY(24px) scale(0.97);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .lead-modal-overlay.open .lead-modal-dialog {
            transform: translateY(0) scale(1);
        }

        .lead-modal-header {
            position: relative;
            padding: 18px 22px 16px;
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            flex-shrink: 0;
        }

        .lead-modal-title {
            font-family: var(--font-heading);
            font-size: clamp(1.02rem, 2.5vw, 1.22rem);
            font-weight: 800;
            text-transform: uppercase;
            color: var(--brand-navy);
            line-height: 1.25;
            margin: 0 0 3px;
        }

        .lead-modal-sub {
            font-size: 12.5px;
            color: var(--text-muted);
            margin: 0;
        }

        .lead-modal-close {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: #f8fafc;
            color: var(--text-dark);
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .lead-modal-close:hover {
            background: var(--brand-red);
            border-color: var(--brand-red);
            color: #ffffff;
        }

        .lead-modal-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 25%;
            background: linear-gradient(90deg, var(--brand-navy), var(--brand-red));
            transition: width 0.35s ease;
        }

        .lead-modal-body {
            position: relative;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            padding: 20px 22px 26px;
            scroll-behavior: smooth;
            flex: 1;
        }

        .q-block {
            padding: 18px 16px;
            border: 1.5px solid #edf2f7;
            border-radius: 14px;
            background: #fcfdff;
            margin-bottom: 16px;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
            scroll-margin-top: 14px;
        }

        .q-block.q-active {
            border-color: rgba(159, 11, 7, 0.45);
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(159, 11, 7, 0.08);
        }

        .q-block.q-done {
            border-color: rgba(5, 150, 105, 0.35);
            background: #ffffff;
        }

        .q-head {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .q-badge {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: var(--brand-navy);
            color: #ffffff;
            font-family: var(--font-heading);
            font-size: 12px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background 0.25s ease;
        }

        .q-block.q-done .q-badge {
            background: #059669;
        }

        .q-block .field-label {
            margin: 0;
        }

        .q-next-hint {
            margin-top: 10px;
            display: flex;
            justify-content: flex-end;
        }

        .btn-q-next {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(0, 21, 41, 0.07);
            color: var(--brand-navy);
            border: 1px solid rgba(0, 21, 41, 0.14);
            border-radius: 999px;
            padding: 7px 14px;
            font-family: var(--font-heading);
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-q-next:hover {
            background: var(--brand-navy);
            color: #ffffff;
        }

        .plan-callout-card {
            background: #ffffff;
            border: 1.5px solid var(--border);
            border-radius: 20px;
            padding: 32px 26px;
            box-shadow: 0 20px 50px rgba(0, 21, 41, 0.07);
            text-align: center;
        }

        @media (min-width: 640px) {
            .plan-callout-card {
                padding: 40px 36px;
            }
        }

        .plan-callout-card h3 {
            font-size: 1.2rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .plan-callout-card p {
            font-size: 14.5px;
            color: var(--text-muted);
            margin: 0 auto 22px;
            max-width: 380px;
        }

        /* ========== Fullscreen 3D Book Reader Modal ========== */
        .reader-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 999999;
            background: rgba(4, 2, 3, 0.96);
            backdrop-filter: blur(12px);
            display: none;
            flex-direction: column;
        }

        .reader-modal-overlay.open {
            display: flex;
            animation: stepFade 0.25s ease;
        }

        .reader-top-bar {
            padding: 12px 24px;
            background: #0d0305;
            border-bottom: 1px solid rgba(194, 28, 28, 0.45);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: #fff;
        }

        .reader-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .pulse-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #e04040;
            box-shadow: 0 0 10px #e04040;
            flex-shrink: 0;
        }

        .reader-book-title {
            font-family: var(--font-heading);
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .reader-close-btn {
            background: rgba(159, 11, 7, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            padding: 7px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-family: var(--font-heading);
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .reader-close-btn:hover { background: var(--brand-red); }

        .reader-iframe-wrap {
            flex: 1;
            position: relative;
        }

        .reader-loader {
            position: absolute;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 12px;
            color: #fff;
            font-family: var(--font-heading);
            font-size: 13.5px;
        }

        .reader-loader.show { display: flex; }

        .spinner {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 3px solid rgba(255, 255, 255, 0.22);
            border-top-color: #e04040;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .reader-iframe {
            width: 100%;
            height: 100%;
            border: none;
            background: transparent;
        }
    </style>
</head>
<body>

    <!-- Minimal Header (No Main Navigation Menu) -->
    <header class="lp-header" id="lpHeader">
        <div class="container lp-header-inner">
            <a href="{{ route('home') }}" aria-label="American Author Hub" class="lp-logo">
                <img src="{{ asset('assets/imgs/logo.png') }}" alt="American Author Hub" width="160" height="44">
            </a>
            <a href="#publishing-plan-form" class="btn-red btn-header js-scroll-cta">
                <i class="fa-solid fa-paper-plane"></i> Get My Personalized Publishing Plan
            </a>
        </div>
        <div class="lp-scroll-progress" id="scrollProgress"></div>
    </header>

    <main>
        <!-- 01. HERO SECTION (Light White Home-Page Aesthetic) -->
        <section class="hero" id="hero">
            <div class="container hero-grid">
                <div>
                    <span class="eyebrow hero-anim d1">{{ $hero['eyebrow'] }}</span>
                    <h1 class="hero-title hero-anim d2">
                        {{ $hero['headline_main'] }} <span class="text-red">{{ $hero['headline_accent'] }}</span>
                    </h1>
                    <p class="hero-sub hero-anim d3">{{ $hero['subheadline'] }}</p>

                    <ul class="hero-bullets hero-anim d3">
                        <li><i class="fa-solid fa-circle-check"></i> Customized publishing &amp; marketing packages</li>
                        <li><i class="fa-solid fa-circle-check"></i> Dedicated publishing &amp; marketing specialists</li>
                        <li><i class="fa-solid fa-circle-check"></i> Support from manuscript to book promotion</li>
                    </ul>

                    <div class="hero-btns hero-anim d4">
                        <a href="#publishing-plan-form" class="btn-red js-scroll-cta">
                            <i class="fa-solid fa-paper-plane"></i> Get My Personalized Publishing Plan
                        </a>
                        <a href="#portfolio-3d" class="btn-outline">
                            Explore 3D Portfolio <i class="fa-solid fa-chevron-right" style="font-size:11px;"></i>
                        </a>
                    </div>
                    <p class="hero-note hero-anim d5">
                        <i class="fa-regular fa-file-lines"></i> Receive a customized quotation based on your publishing goals.
                    </p>
                </div>

                <!-- Right: Interactive Floating 3D Book Showcase -->
                <div class="hero-visual hero-anim d3">
                    <div class="hero-book-stage" id="heroBookStage">
                        <div class="hero-pedestal" aria-hidden="true"></div>
                        <div class="hero-book-card hero-book-left js-open-book" data-book-key="our_sun" data-book-title="Survival of the Species: Our Sun • Suresh Gupta">
                            <img src="{{ asset('assets/covers/thumbs/our-sun.webp') }}" alt="Survival of the Species: Our Sun" width="164" height="246">
                        </div>
                        <div class="hero-book-card hero-book-main js-open-book" data-book-key="journey" data-book-title="Survival of the Species: The Journey • Suresh Gupta">
                            <img src="{{ asset('assets/covers/thumbs/journey.webp') }}" alt="Survival of the Species: The Journey" width="218" height="326" fetchpriority="high">
                        </div>
                        <div class="hero-book-card hero-book-right js-open-book" data-book-key="shadow" data-book-title="Call of Shadow: Talira • Lucas Hanley">
                            <img src="{{ asset('assets/covers/thumbs/call-of-shadow.webp') }}" alt="Call of Shadow: Talira" width="164" height="246">
                        </div>
                        <button type="button" class="hero-hint-pill js-open-book" data-book-key="journey" data-book-title="Survival of the Species: The Journey • Suresh Gupta">
                            <i class="fa-solid fa-book-open"></i> Click any book to flip pages
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 02. TRUST STRIP -->
        <section class="trust-strip" aria-label="Our Support">
            <div class="container trust-grid">
                <div class="trust-item reveal" data-delay="0">
                    <i class="fa-solid fa-user-tie"></i> Dedicated publishing specialists
                </div>
                <div class="trust-item reveal" data-delay="120">
                    <i class="fa-solid fa-layer-group"></i> Personalized packages
                </div>
                <div class="trust-item reveal" data-delay="240">
                    <i class="fa-solid fa-bullhorn"></i> Professional marketing support
                </div>
            </div>
        </section>

        <!-- 03. AUTHOR JOURNEY -->
        <section class="section-pad journey-section" id="author-journey">
            <div class="container">
                <div class="section-head reveal">
                    <span class="eyebrow">Every Author’s Journey</span>
                    <h2 class="section-title">Where Are You <span class="text-red">Right Now?</span></h2>
                    <p class="section-sub">Pick your stage and we’ll tailor your personalized publishing plan.</p>
                </div>

                <div class="journey-grid">
                    <div class="journey-card reveal" data-delay="0" data-stage="Currently writing my book">
                        <div class="journey-icon"><i class="fa-solid fa-pen-nib"></i></div>
                        <h3>I’m writing my book</h3>
                        <p>Get guidance to prepare your manuscript for publication.</p>
                        <span class="journey-link">Select stage <i class="fa-solid fa-arrow-right"></i></span>
                    </div>

                    <div class="journey-card reveal" data-delay="150" data-stage="My manuscript is complete">
                        <div class="journey-icon"><i class="fa-solid fa-book"></i></div>
                        <h3>My manuscript is ready</h3>
                        <p>Turn your finished manuscript into a professionally published book.</p>
                        <span class="journey-link">Select stage <i class="fa-solid fa-arrow-right"></i></span>
                    </div>

                    <div class="journey-card reveal" data-delay="300" data-stage="My book is already published">
                        <div class="journey-icon"><i class="fa-solid fa-chart-line"></i></div>
                        <h3>I’m already published</h3>
                        <p>Build your author presence and reach more readers.</p>
                        <span class="journey-link">Select stage <i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- 04. INTERACTIVE 3D BOOK PORTFOLIO (Replaces Testimonials) -->
        <section class="section-pad portfolio-section" id="portfolio-3d">
            <div class="container">
                <div class="section-head reveal">
                    <span class="eyebrow"><i class="fa-solid fa-cube"></i> Interactive 3D Portfolio</span>
                    <h2 class="section-title">Real Books. <span class="text-red">Real Author Journeys.</span></h2>
                    <p class="section-sub">Click any book to open its 3D covers and flip through pages in real-time.</p>
                </div>

                <!-- Mobile Static Cover Gallery Fallback -->
                <div class="books-mobile">
                    @foreach($books as $idx => $book)
                        <article class="m-book reveal zoom-in js-open-book" data-delay="{{ $idx * 90 }}" data-book-key="{{ $book['key'] }}" data-book-title="{{ $book['modal_title'] }}">
                            <div class="m-book-cover">
                                <img src="{{ $book['cover'] }}" alt="{{ $book['title'] }} by {{ $book['author'] }}" loading="lazy">
                            </div>
                            <h3>{{ $book['title'] }}</h3>
                            <p>{{ $book['author'] }}</p>
                        </article>
                    @endforeach
                </div>

                <!-- Desktop Interactive 3D Bookshelf Row 1 -->
                <div class="books-3d-row1">
                    @foreach(array_slice($books, 0, 3) as $idx => $book)
                        <article class="book-3d reveal zoom-in js-open-book" data-delay="{{ $idx * 150 }}" data-book-key="{{ $book['key'] }}" data-book-title="{{ $book['modal_title'] }}">
                            <div class="book-3d-frame" style="--glow: {{ $book['glow'] }};">
                                <div class="book-spine"></div>
                                <img src="{{ $book['cover'] }}" alt="{{ $book['title'] }} by {{ $book['author'] }}" loading="lazy" width="540" height="810">
                                <div class="book-sheen"></div>
                            </div>
                            <span class="badge-genre {{ $book['badge_class'] }}">{{ $book['genre'] }}</span>
                            <h3>{{ $book['title'] }}</h3>
                            <p class="book-author">{{ $book['subtitle'] }} &bull; {{ $book['author'] }}</p>
                            <button type="button" class="btn-flip"><i class="fa-solid fa-book-open"></i> Read &amp; Flip Pages</button>
                        </article>
                    @endforeach
                </div>

                <div class="shelf-ledge reveal" data-delay="120"></div>

                <!-- Desktop Interactive 3D Bookshelf Row 2 -->
                <div class="books-3d-row2">
                    @foreach(array_slice($books, 3, 2) as $idx => $book)
                        <article class="book-3d reveal zoom-in js-open-book" data-delay="{{ $idx * 180 }}" data-book-key="{{ $book['key'] }}" data-book-title="{{ $book['modal_title'] }}">
                            <div class="book-3d-frame" style="--glow: {{ $book['glow'] }};">
                                <div class="book-spine"></div>
                                <img src="{{ $book['cover'] }}" alt="{{ $book['title'] }} by {{ $book['author'] }}" loading="lazy" width="540" height="810">
                                <div class="book-sheen"></div>
                            </div>
                            <span class="badge-genre {{ $book['badge_class'] }}">{{ $book['genre'] }}</span>
                            <h3>{{ $book['title'] }}</h3>
                            <p class="book-author">{{ $book['subtitle'] }} &bull; {{ $book['author'] }}</p>
                            <button type="button" class="btn-flip"><i class="fa-solid fa-book-open"></i> Read &amp; Flip Pages</button>
                        </article>
                    @endforeach
                </div>

                <div class="shelf-ledge reveal" data-delay="120"></div>

                <div style="text-align:center; margin-top:34px;" class="reveal" data-delay="120">
                    <a href="#publishing-plan-form" class="btn-red js-scroll-cta">
                        <i class="fa-solid fa-paper-plane"></i> Get My Personalized Publishing Plan
                    </a>
                </div>
            </div>
        </section>

        <!-- 05. SERVICES & DEDICATED TEAM -->
        <section class="section-pad" id="services">
            <div class="container">
                <div class="section-head reveal">
                    <span class="eyebrow">Full-Service Support</span>
                    <h2 class="section-title">Everything Your Book Needs, <span class="text-red">Under One Roof</span></h2>
                </div>

                <div class="services-grid">
                    <div class="service-card reveal from-left" data-delay="0">
                        <div class="service-icon"><i class="fa-solid fa-book-open"></i></div>
                        <div>
                            <h3>Book publishing</h3>
                            <p>Editing, proofreading, cover design, formatting and distribution support.</p>
                        </div>
                    </div>

                    <div class="service-card reveal from-right" data-delay="140">
                        <div class="service-icon"><i class="fa-solid fa-bullhorn"></i></div>
                        <div>
                            <h3>Book marketing</h3>
                            <p>Launch strategies, audience research and targeted promotional campaigns.</p>
                        </div>
                    </div>

                    <div class="service-card reveal from-left" data-delay="220">
                        <div class="service-icon"><i class="fa-solid fa-share-nodes"></i></div>
                        <div>
                            <h3>Social media management</h3>
                            <p>Content planning, creative assets and author profile management.</p>
                        </div>
                    </div>

                    <div class="service-card accent reveal from-right" data-delay="320">
                        <div class="service-icon"><i class="fa-solid fa-people-group"></i></div>
                        <div>
                            <h3>Your dedicated team</h3>
                            <p>Publishing, creative and marketing specialists guiding every step.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 06. HOW IT WORKS -->
        <section class="section-pad steps-section" id="how-it-works">
            <div class="container">
                <div class="section-head reveal">
                    <span class="eyebrow">Simple Process</span>
                    <h2 class="section-title">From Manuscript to Market in <span class="text-red">Four Steps</span></h2>
                </div>

                <div class="steps-wrap" id="stepsWrap">
                    <div class="steps-line-bg" aria-hidden="true"><div class="steps-line-fill"></div></div>

                    <div class="step-card reveal" data-delay="0">
                        <div class="step-num">1</div>
                        <h3>Tell us about your book</h3>
                        <p>Share your stage and goals.</p>
                    </div>
                    <div class="step-card reveal" data-delay="150">
                        <div class="step-num">2</div>
                        <h3>Get a personalized plan</h3>
                        <p>Receive a customized proposal.</p>
                    </div>
                    <div class="step-card reveal" data-delay="300">
                        <div class="step-num">3</div>
                        <h3>Bring your book to life</h3>
                        <p>We coordinate your services.</p>
                    </div>
                    <div class="step-card reveal" data-delay="450">
                        <div class="step-num">4</div>
                        <h3>Reach your readers</h3>
                        <p>Grow with tailored marketing.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 07. PERSONALIZED PUBLISHING PLAN CTA SECTION (Opens Scrollable Modal) -->
        <section class="section-pad form-section" id="publishing-plan-form">
            <div class="container">
                <div class="form-layout">
                    <div class="reveal from-left">
                        <span class="eyebrow">Get Started</span>
                        <h2 class="section-title">Get Your <span class="text-red">Personalized</span> Publishing Plan</h2>
                        <p style="color:var(--text-muted); font-size:15px; margin:0;">
                            Answer 4 quick questions so we can recommend the right services and send a customized quotation.
                        </p>

                        <div class="includes-box">
                            <h3>Your personalized plan includes:</h3>
                            <ul class="includes-list">
                                <li><i class="fa-solid fa-circle-check"></i> Recommended services for your book</li>
                                <li><i class="fa-solid fa-circle-check"></i> Guidance on your next steps</li>
                                <li><i class="fa-solid fa-circle-check"></i> A customized quotation</li>
                            </ul>

                            <p class="mini-books-label">Real Books From Our 3D Portfolio</p>
                            <div class="mini-books-row">
                                @foreach($books as $book)
                                    <button type="button" class="mini-book-btn js-open-book" data-book-key="{{ $book['key'] }}" data-book-title="{{ $book['modal_title'] }}" aria-label="Preview {{ $book['title'] }}">
                                        <img src="{{ $book['cover'] }}" alt="{{ $book['title'] }}" loading="lazy" width="100" height="150">
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="plan-callout-card reveal from-right" data-delay="140">
                        <span class="eyebrow">Takes Less Than 60 Seconds</span>
                        <h3>Ready to Publish Your Book?</h3>
                        <p>Tell us about your manuscript stage, goals, and preferred services to receive your tailored publishing plan.</p>
                        <button type="button" class="btn-red js-open-lead-modal" style="width:100%; max-width:360px;">
                            <i class="fa-solid fa-paper-plane"></i> Get My Personalized Publishing Plan
                        </button>
                        <p style="margin:14px auto 0; font-size:12px; color:var(--text-muted);">
                            <i class="fa-solid fa-lock" style="color:var(--brand-navy);"></i> No obligation. Customized quotation based on your book.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 08. FAQ -->
        <section class="section-pad faq-section" id="faq">
            <div class="container">
                <div class="section-head reveal">
                    <span class="eyebrow">FAQs</span>
                    <h2 class="section-title">Have <span class="text-red">Questions?</span></h2>
                </div>

                <div class="faq-list">
                    @php
                        $faqs = [
                            ['q' => 'How much does it cost to self-publish a book?', 'a' => 'Costs depend on your manuscript and the services you need. We provide customized quotations based on your goals.'],
                            ['q' => 'Can you help if my manuscript isn’t finished?', 'a' => 'Yes. We can help you explore your options and prepare for the next stage.'],
                            ['q' => 'Can you market an already-published book?', 'a' => 'Yes. We offer book marketing and author social media management services.'],
                            ['q' => 'How long does publishing take?', 'a' => 'Timelines depend on manuscript readiness and selected services. We’ll discuss yours before starting.'],
                            ['q' => 'Will I retain ownership of my book?', 'a' => 'We’ll explain the applicable ownership, publishing rights and royalty arrangements before you commit to a package.'],
                            ['q' => 'Do you guarantee book sales?', 'a' => 'No. Sales depend on genre, demand and market conditions. Our marketing focuses on visibility and reaching relevant readers.'],
                        ];
                    @endphp
                    @foreach($faqs as $i => $faq)
                        <div class="faq-item reveal" data-delay="{{ $i * 70 }}">
                            <button type="button" class="faq-trigger" aria-expanded="false">
                                <span>{{ $faq['q'] }}</span>
                                <span class="faq-plus"><i class="fa-solid fa-plus"></i></span>
                            </button>
                            <div class="faq-panel">
                                <div class="faq-panel-inner">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 09. FINAL CTA -->
        <section class="final-cta">
            <div class="container reveal">
                <h2>You’ve Written the Story. Let’s Help the World <span class="text-red">Discover It.</span></h2>
                <p>Take the next step with a dedicated publishing and marketing team.</p>
                <a href="#publishing-plan-form" class="btn-red js-scroll-cta">
                    <i class="fa-solid fa-paper-plane"></i> Get My Personalized Publishing Plan
                </a>
            </div>
        </section>
    </main>

    <!-- Minimal Footer -->
    <footer class="lp-footer">
        <div class="container lp-footer-inner">
            <span>&copy; {{ date('Y') }} American Author Hub. All rights reserved.</span>
            <div class="lp-footer-links">
                <a href="{{ route('privacy-policy') }}">Privacy Policy</a>
                <a href="{{ route('terms-conditions') }}">Terms &amp; Conditions</a>
            </div>
        </div>
    </footer>

    <!-- Sticky Mobile CTA -->
    <div class="mobile-sticky-cta" id="mobileStickyCta">
        <a href="#publishing-plan-form" class="btn-red js-scroll-cta">
            <i class="fa-solid fa-paper-plane"></i> Get My Personalized Publishing Plan
        </a>
    </div>

    <!-- Scrollable Auto-Advance Lead Form Modal -->
    <div id="leadModal" class="lead-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="leadModalTitle">
        <div class="lead-modal-dialog">
            <div class="lead-modal-header">
                <div>
                    <h2 class="lead-modal-title" id="leadModalTitle">Get Your <span class="text-red">Personalized</span> Plan</h2>
                    <p class="lead-modal-sub">Select your answers — we’ll guide you step by step.</p>
                </div>
                <button type="button" class="lead-modal-close" id="closeLeadModalBtn" aria-label="Close modal">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <div class="lead-modal-progress" id="leadModalProgress"></div>
            </div>

            <div class="lead-modal-body" id="leadModalBody">
                <div class="form-error" id="formError" role="alert"></div>

                <form id="publishingPlanForm" novalidate>
                    @csrf

                    <!-- Q1: Stage -->
                    <div class="q-block q-active" id="qBlock1">
                        <div class="q-head">
                            <span class="q-badge">1</span>
                            <label class="field-label">What stage are you currently at?</label>
                        </div>
                        <div class="option-list" id="stageOptions">
                            @foreach(['Currently writing my book', 'My manuscript is complete', 'My book is already published'] as $opt)
                                @php $pre = ($hero['stage_value'] === $opt); @endphp
                                <label class="option-tile {{ $pre ? 'selected' : '' }}">
                                    <input type="radio" name="stage" value="{{ $opt }}" {{ $pre ? 'checked' : '' }} data-next-q="qBlock2">
                                    <span class="opt-check"><i class="fa-solid fa-check"></i></span>
                                    <span>{{ $opt }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Q2: Services -->
                    <div class="q-block" id="qBlock2">
                        <div class="q-head">
                            <span class="q-badge">2</span>
                            <label class="field-label">What services are you interested in? <span style="font-weight:500;color:var(--text-muted);font-size:12px;">(Select all that apply)</span></label>
                        </div>
                        <div class="option-list" id="serviceOptions">
                            @foreach([
                                'Book publishing',
                                'Book marketing',
                                'Social media management',
                                'Complete publishing and marketing package',
                                'I need professional guidance',
                            ] as $svc)
                                <label class="option-tile is-check">
                                    <input type="checkbox" name="services[]" value="{{ $svc }}">
                                    <span class="opt-check"><i class="fa-solid fa-check"></i></span>
                                    <span>{{ $svc }}</span>
                                </label>
                            @endforeach
                        </div>
                        <div class="q-next-hint">
                            <button type="button" class="btn-q-next" id="btnScrollToQ3">
                                Next Question <i class="fa-solid fa-arrow-down"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Q3: Budget Readiness -->
                    <div class="q-block" id="qBlock3">
                        <div class="q-head">
                            <span class="q-badge">3</span>
                            <label class="field-label">Are you ready to invest in professional publishing or marketing services?</label>
                        </div>
                        <div class="option-list" id="budgetOptions">
                            @foreach([
                                'Yes, I have an allocated budget',
                                'Yes, depending on the quotation',
                                'I haven’t decided on my budget',
                            ] as $b)
                                <label class="option-tile">
                                    <input type="radio" name="budget_readiness" value="{{ $b }}" data-next-q="qBlock4">
                                    <span class="opt-check"><i class="fa-solid fa-check"></i></span>
                                    <span>{{ $b }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Q4: Contact Details -->
                    <div class="q-block" id="qBlock4">
                        <div class="q-head">
                            <span class="q-badge">4</span>
                            <label class="field-label">Where should we send your personalized plan?</label>
                        </div>
                        <div class="input-grid">
                            <div class="input-full">
                                <input type="text" name="name" class="form-input" placeholder="Full name *" required autocomplete="name">
                            </div>
                            <div>
                                <input type="email" name="email" class="form-input" placeholder="Email address *" required autocomplete="email">
                            </div>
                            <div>
                                <input type="tel" name="phone" class="form-input" placeholder="Phone number *" required autocomplete="tel">
                            </div>
                            <div class="input-full">
                                <input type="text" name="genre" class="form-input" placeholder="Book genre or topic (optional)">
                            </div>
                        </div>

                        <label class="consent-row">
                            <input type="checkbox" name="privacy_consent" value="1" required>
                            <span>Your information will be used to contact you about your publishing requirements. Please review our <a href="{{ route('privacy-policy') }}" target="_blank" rel="noopener">Privacy Policy</a>.</span>
                        </label>

                        <button type="submit" class="btn-red" style="width:100%;" id="btnSubmitForm">
                            <i class="fa-solid fa-paper-plane"></i> Get My Personalized Publishing Plan
                        </button>
                    </div>
                </form>

                <div class="form-success" id="formSuccess">
                    <div class="success-icon"><i class="fa-solid fa-check"></i></div>
                    <h3 id="successHeadline" style="margin-bottom:8px;">Request Received!</h3>
                    <p id="successMessage" style="color:var(--text-muted); margin:0 0 20px; font-size:14.5px;"></p>
                    <button type="button" class="btn-outline" id="btnCloseSuccess">Done</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Fullscreen 3D Book Reader Modal -->
    <div id="readerModal" class="reader-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modalBookTitle">
        <div class="reader-top-bar">
            <div class="reader-title-wrap">
                <span class="pulse-dot"></span>
                <span id="modalBookTitle" class="reader-book-title">Book Preview</span>
            </div>
            <button type="button" id="closeReaderBtn" class="reader-close-btn">
                <i class="fa-solid fa-xmark"></i> Close Reader
            </button>
        </div>
        <div class="reader-iframe-wrap">
            <div class="reader-loader" id="readerLoader">
                <div class="spinner"></div>
                <span>Opening 3D Interactive Book...</span>
            </div>
            <iframe id="bookFrame" class="reader-iframe" sandbox="allow-scripts allow-same-origin allow-modals" title="Interactive 3D Book Preview"></iframe>
        </div>
    </div>

    <div id="lazyBookTemplatesMount" style="display:none;"></div>

    <script>
        (function () {
            'use strict';

            /* ---- Scroll progress + sticky header + mobile CTA ---- */
            var header = document.getElementById('lpHeader');
            var progressBar = document.getElementById('scrollProgress');
            var hero = document.getElementById('hero');
            var formSection = document.getElementById('publishing-plan-form');
            var mobileCta = document.getElementById('mobileStickyCta');
            var isFormVisible = false;

            function onScroll() {
                var st = window.pageYOffset || document.documentElement.scrollTop;
                var dh = document.documentElement.scrollHeight - window.innerHeight;
                progressBar.style.width = (dh > 0 ? Math.min(100, (st / dh) * 100) : 0) + '%';
                header.classList.toggle('scrolled', st > 12);

                if (mobileCta && hero) {
                    mobileCta.classList.toggle('visible', st > hero.offsetHeight * 0.65 && !isFormVisible);
                }
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();

            /* ---- Slow Graceful Staggered Scroll Appear Animations ---- */
            var revealEls = document.querySelectorAll('.reveal');
            if ('IntersectionObserver' in window) {
                var obs = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            var el = entry.target;
                            var baseDelay = parseInt(el.getAttribute('data-delay') || '0', 10);
                            var slowDelay = 160 + (baseDelay * 2);
                            setTimeout(function () {
                                el.classList.add('visible');
                            }, slowDelay);
                            obs.unobserve(el);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });

                revealEls.forEach(function (el) { obs.observe(el); });

                var stepsWrap = document.getElementById('stepsWrap');
                if (stepsWrap) {
                    var stepObs = new IntersectionObserver(function (entries) {
                        if (entries[0].isIntersecting) {
                            setTimeout(function () {
                                stepsWrap.classList.add('line-active');
                            }, 450);
                            stepObs.disconnect();
                        }
                    }, { threshold: 0.3 });
                    stepObs.observe(stepsWrap);
                }

                if (formSection) {
                    var formObs = new IntersectionObserver(function (entries) {
                        isFormVisible = entries[0].isIntersecting;
                        onScroll();
                    }, { threshold: 0.08 });
                    formObs.observe(formSection);
                }
            } else {
                revealEls.forEach(function (el) { el.classList.add('visible'); });
            }

            /* ---- Hero subtle mouse tilt (desktop) ---- */
            var stage = document.getElementById('heroBookStage');
            if (stage && window.matchMedia('(min-width: 992px)').matches) {
                stage.addEventListener('mousemove', function (e) {
                    var r = stage.getBoundingClientRect();
                    var x = (e.clientX - r.left) / r.width - 0.5;
                    var y = (e.clientY - r.top) / r.height - 0.5;
                    stage.style.transform = 'rotateY(' + (x * 8) + 'deg) rotateX(' + (-y * 6) + 'deg)';
                });
                stage.addEventListener('mouseleave', function () { stage.style.transform = ''; });
            }

            /* ---- Lead Modal Open / Close / Auto-open after 5s ---- */
            var leadModal = document.getElementById('leadModal');
            var leadModalBody = document.getElementById('leadModalBody');
            var leadModalProgress = document.getElementById('leadModalProgress');
            var autoOpenDone = false;
            var formSubmitted = false;
            var autoOpenTimer = null;

            function openLeadModal(scrollTargetId) {
                if (!leadModal) return;
                if (autoOpenTimer) {
                    clearTimeout(autoOpenTimer);
                    autoOpenTimer = null;
                }
                autoOpenDone = true;
                leadModal.classList.add('open');
                document.body.style.overflow = 'hidden';
                if (mobileCta) mobileCta.classList.remove('visible');

                if (scrollTargetId) {
                    setTimeout(function () {
                        scrollModalTo(scrollTargetId);
                    }, 220);
                }
            }

            function closeLeadModal() {
                if (!leadModal) return;
                leadModal.classList.remove('open');
                document.body.style.overflow = '';
                onScroll();
            }

            function scrollModalTo(blockId) {
                var target = document.getElementById(blockId);
                if (!target || !leadModalBody) return;
                document.querySelectorAll('.q-block').forEach(function (b) {
                    b.classList.remove('q-active');
                });
                target.classList.add('q-active');
                var bodyRect = leadModalBody.getBoundingClientRect();
                var targetRect = target.getBoundingClientRect();
                var topPos = leadModalBody.scrollTop + (targetRect.top - bodyRect.top) - 16;
                leadModalBody.scrollTo({ top: Math.max(0, topPos), behavior: 'smooth' });
            }

            function updateModalProgress() {
                var done = 0;
                if (form.querySelector('input[name="stage"]:checked')) done++;
                if (form.querySelectorAll('input[name="services[]"]:checked').length > 0) done++;
                if (form.querySelector('input[name="budget_readiness"]:checked')) done++;
                if (
                    form.querySelector('input[name="name"]').value.trim() &&
                    form.querySelector('input[name="email"]').value.trim() &&
                    form.querySelector('input[name="phone"]').value.trim()
                ) done++;
                var pct = Math.max(25, Math.min(100, done * 25));
                if (leadModalProgress) leadModalProgress.style.width = pct + '%';
            }

            /* Auto-open modal 8 seconds after page load */
            autoOpenTimer = setTimeout(function () {
                if (!autoOpenDone && !formSubmitted && !modal.classList.contains('open')) {
                    openLeadModal();
                }
            }, 8000);

            /* Open modal on any CTA click */
            document.querySelectorAll('.js-scroll-cta, .js-open-lead-modal').forEach(function (el) {
                el.addEventListener('click', function (e) {
                    e.preventDefault();
                    openLeadModal();
                });
            });

            /* Close modal handlers */
            document.getElementById('closeLeadModalBtn').addEventListener('click', closeLeadModal);
            document.getElementById('btnCloseSuccess').addEventListener('click', closeLeadModal);
            leadModal.addEventListener('click', function (e) {
                if (e.target === leadModal) closeLeadModal();
            });

            /* Author journey stage click -> preselect + open modal & scroll to Q2 */
            document.querySelectorAll('.journey-card[data-stage]').forEach(function (card) {
                card.addEventListener('click', function () {
                    var val = card.getAttribute('data-stage');
                    var input = document.querySelector('#stageOptions input[value="' + val + '"]');
                    if (input) {
                        input.checked = true;
                        var grp = input.closest('.option-list');
                        grp.querySelectorAll('.option-tile').forEach(function (t) { t.classList.remove('selected'); });
                        input.closest('.option-tile').classList.add('selected');
                        document.getElementById('qBlock1').classList.add('q-done');
                        updateModalProgress();
                    }
                    openLeadModal('qBlock2');
                });
            });

            /* ---- Interactive 3D Book Reader (FIXED: data-* attributes, lazy loaded) ---- */
            var templatesLoaded = false;
            var templatesPromise = null;
            var mount = document.getElementById('lazyBookTemplatesMount');
            var modal = document.getElementById('readerModal');
            var iframe = document.getElementById('bookFrame');
            var titleEl = document.getElementById('modalBookTitle');
            var loader = document.getElementById('readerLoader');

            function loadTemplates() {
                if (templatesLoaded) return Promise.resolve();
                if (templatesPromise) return templatesPromise;
                templatesPromise = fetch("{{ route('self-publishing.book-templates') }}")
                    .then(function (r) {
                        if (!r.ok) throw new Error('HTTP ' + r.status);
                        return r.text();
                    })
                    .then(function (html) {
                        mount.innerHTML = html;
                        templatesLoaded = true;
                    })
                    .catch(function (err) {
                        templatesPromise = null;
                        throw err;
                    });
                return templatesPromise;
            }

            function openBook(bookKey, title) {
                if (!bookKey) return;
                titleEl.textContent = title || '3D Book Preview';
                modal.classList.add('open');
                document.body.style.overflow = 'hidden';
                loader.classList.add('show');
                iframe.srcdoc = '';

                loadTemplates()
                    .then(function () {
                        var tpl = document.getElementById('template-' + bookKey);
                        if (!tpl && (bookKey === 'silent_words' || bookKey === 'silent-words')) {
                            tpl = document.getElementById('template-saved_words') || document.getElementById('template-silent_words');
                        }
                        if (!tpl && bookKey === 'saved_words') {
                            tpl = document.getElementById('template-silent_words') || document.getElementById('template-saved_words');
                        }
                        loader.classList.remove('show');
                        if (tpl) {
                            iframe.srcdoc = tpl.innerHTML;
                        } else {
                            iframe.srcdoc = '<p style="color:#fff;font-family:sans-serif;text-align:center;margin-top:20%;">Book preview not found.</p>';
                        }
                    })
                    .catch(function () {
                        loader.classList.remove('show');
                        iframe.srcdoc = '<p style="color:#fff;font-family:sans-serif;text-align:center;margin-top:20%;">Unable to load preview. Please try again.</p>';
                    });
            }

            function closeBook() {
                modal.classList.remove('open');
                iframe.srcdoc = '';
                document.body.style.overflow = '';
            }

            document.addEventListener('click', function (e) {
                var trigger = e.target.closest('.js-open-book');
                if (trigger) {
                    e.preventDefault();
                    openBook(trigger.getAttribute('data-book-key'), trigger.getAttribute('data-book-title'));
                }
            });

            document.getElementById('closeReaderBtn').addEventListener('click', closeBook);
            window.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    if (modal.classList.contains('open')) closeBook();
                    else if (leadModal.classList.contains('open')) closeLeadModal();
                }
            });
            window.addEventListener('message', function (e) {
                if (e.data && e.data.action === 'closeBook') closeBook();
            });

            /* ---- Scrollable Modal Form (Auto-scroll to next question!) ---- */
            var form = document.getElementById('publishingPlanForm');
            var err = document.getElementById('formError');
            var ok = document.getElementById('formSuccess');
            var btnSubmit = document.getElementById('btnSubmitForm');

            function showError(m, focusBlockId) {
                err.textContent = m;
                err.classList.add('show');
                if (focusBlockId) {
                    scrollModalTo(focusBlockId);
                } else if (leadModalBody) {
                    leadModalBody.scrollTo({ top: 0, behavior: 'smooth' });
                }
            }
            function hideError() {
                err.textContent = '';
                err.classList.remove('show');
            }

            /* Option tile selection + auto-scroll on radio questions */
            var servicesTimer = null;
            document.querySelectorAll('.option-tile input').forEach(function (inp) {
                inp.addEventListener('change', function () {
                    var tile = inp.closest('.option-tile');
                    var block = inp.closest('.q-block');
                    if (inp.type === 'radio') {
                        inp.closest('.option-list').querySelectorAll('.option-tile').forEach(function (t) {
                            t.classList.remove('selected');
                        });
                        if (inp.checked) tile.classList.add('selected');
                        if (block) block.classList.add('q-done');
                        hideError();
                        updateModalProgress();

                        var nextQ = inp.getAttribute('data-next-q');
                        if (nextQ) {
                            setTimeout(function () {
                                scrollModalTo(nextQ);
                            }, 280);
                        }
                    } else {
                        tile.classList.toggle('selected', inp.checked);
                        var anyChecked = block.querySelectorAll('input[type="checkbox"]:checked').length > 0;
                        block.classList.toggle('q-done', anyChecked);
                        hideError();
                        updateModalProgress();
                        if (servicesTimer) clearTimeout(servicesTimer);
                        if (anyChecked && !form.querySelector('input[name="budget_readiness"]:checked')) {
                            servicesTimer = setTimeout(function () {
                                scrollModalTo('qBlock3');
                            }, 950);
                        }
                    }
                });
            });

            document.getElementById('btnScrollToQ3').addEventListener('click', function () {
                if (servicesTimer) clearTimeout(servicesTimer);
                if (form.querySelectorAll('input[name="services[]"]:checked').length === 0) {
                    return showError('Please select at least one service.', 'qBlock2');
                }
                hideError();
                scrollModalTo('qBlock3');
            });

            form.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"]').forEach(function (field) {
                field.addEventListener('input', updateModalProgress);
            });

            updateModalProgress();

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                hideError();

                if (!form.querySelector('input[name="stage"]:checked')) {
                    return showError('Please select your current publishing stage.', 'qBlock1');
                }
                if (form.querySelectorAll('input[name="services[]"]:checked').length === 0) {
                    return showError('Please select at least one service.', 'qBlock2');
                }
                if (!form.querySelector('input[name="budget_readiness"]:checked')) {
                    return showError('Please select your budget readiness.', 'qBlock3');
                }
                var name = form.querySelector('input[name="name"]').value.trim();
                var email = form.querySelector('input[name="email"]').value.trim();
                var phone = form.querySelector('input[name="phone"]').value.trim();
                if (!name) return showError('Please enter your full name.', 'qBlock4');
                if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return showError('Please enter a valid email address.', 'qBlock4');
                if (!phone) return showError('Please enter your phone number.', 'qBlock4');
                if (!form.querySelector('input[name="privacy_consent"]').checked) {
                    return showError('Please agree to the Privacy Policy to continue.', 'qBlock4');
                }

                btnSubmit.disabled = true;
                var oldText = btnSubmit.textContent;
                btnSubmit.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';

                fetch("{{ route('self-publishing.store') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: new FormData(form)
                })
                .then(function (res) {
                    return res.json().then(function (data) { return { ok: res.ok, data: data }; });
                })
                .then(function (r) {
                    if (!r.ok) {
                        var msg = 'Please review your inputs and try again.';
                        if (r.data && r.data.errors) {
                            var k = Object.keys(r.data.errors)[0];
                            if (k) msg = r.data.errors[k][0];
                        } else if (r.data && r.data.message) {
                            msg = r.data.message;
                        }
                        showError(msg);
                        btnSubmit.disabled = false;
                        btnSubmit.textContent = oldText;
                        return;
                    }
                    formSubmitted = true;
                    if (typeof window.fbq === 'function') window.fbq('track', 'Lead', { content_name: 'Self-Publishing Landing Page' });
                    if (Array.isArray(window.dataLayer)) window.dataLayer.push({ event: 'self_publishing_lead' });

                    document.getElementById('successHeadline').textContent = r.data.headline || 'Request Received!';
                    document.getElementById('successMessage').textContent = r.data.message || 'Our team will contact you shortly.';
                    if (leadModalProgress) leadModalProgress.style.width = '100%';
                    form.style.display = 'none';
                    ok.classList.add('show');
                    leadModalBody.scrollTo({ top: 0, behavior: 'smooth' });
                })
                .catch(function () {
                    showError('Network error. Please try again.');
                    btnSubmit.disabled = false;
                    btnSubmit.textContent = oldText;
                });
            });

            /* ---- FAQ accordion ---- */
            document.querySelectorAll('.faq-trigger').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var item = btn.closest('.faq-item');
                    var panel = item.querySelector('.faq-panel');
                    var wasOpen = item.classList.contains('open');

                    document.querySelectorAll('.faq-item.open').forEach(function (o) {
                        o.classList.remove('open');
                        o.querySelector('.faq-trigger').setAttribute('aria-expanded', 'false');
                        o.querySelector('.faq-panel').style.maxHeight = null;
                    });

                    if (!wasOpen) {
                        item.classList.add('open');
                        btn.setAttribute('aria-expanded', 'true');
                        panel.style.maxHeight = panel.scrollHeight + 'px';
                    }
                });
            });
        })();
    </script>
</body>
</html>
