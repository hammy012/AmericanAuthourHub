<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Your Book Published — Packages From $349 | American Author Hub</title>
    <meta name="description" content="Tell us a little about your book and discover our professional publishing services and packages from $349.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/imgs/fav.png') }}">

    <!-- Google Font: Montserrat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>
        :root {
            --brand-blue: #002768;
            --brand-blue-dark: #001b4a;
            --brand-red: #9F0B07;
            --brand-red-hover: #820805;
            --bg-page: #f6f8fc;
            --bg-card: #ffffff;
            --text-main: #0f172a;
            --text-muted: #475569;
            --text-light: #64748b;
            --border-color: #e2e8f0;
            --shadow-card: 0 20px 50px rgba(0, 39, 104, 0.08);
            --radius-lg: 20px;
            --radius-md: 12px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            background:
                radial-gradient(circle at 10% 10%, rgba(0, 39, 104, 0.06) 0%, transparent 40%),
                radial-gradient(circle at 90% 20%, rgba(159, 11, 7, 0.05) 0%, transparent 40%),
                var(--bg-page);
            color: var(--text-main);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* Sticky Top Header */
        .chat-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
        }

        .chat-header-inner {
            max-width: 880px;
            margin: 0 auto;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .chat-logo img {
            height: 46px;
            width: auto;
            object-fit: contain;
            display: block;
        }

        .step-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.4px;
            color: var(--brand-blue);
            background: rgba(0, 39, 104, 0.07);
            padding: 7px 14px;
            border-radius: 999px;
        }

        .progress-track {
            width: 100%;
            height: 4px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            width: 25%;
            background: linear-gradient(90deg, var(--brand-blue), var(--brand-red));
            transition: width 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Main Container */
        .chat-main {
            max-width: 760px;
            margin: 0 auto;
            padding: 40px 20px 110px;
        }

        /* Hero Intro */
        .chat-hero {
            text-align: center;
            margin-bottom: 36px;
        }

        .price-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(159, 11, 7, 0.09);
            color: var(--brand-red);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 7px 16px;
            border-radius: 999px;
            margin-bottom: 16px;
        }

        .chat-hero h1 {
            margin: 0 0 14px;
            font-size: clamp(26px, 4.2vw, 38px);
            font-weight: 800;
            line-height: 1.2;
            color: var(--brand-blue);
            letter-spacing: -0.5px;
        }

        .chat-hero p {
            margin: 0 auto;
            max-width: 600px;
            font-size: clamp(15px, 2vw, 17px);
            font-weight: 500;
            line-height: 1.65;
            color: var(--text-muted);
        }

        /* Step Cards */
        .step-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            padding: 34px 32px;
            margin-bottom: 32px;
            scroll-margin-top: 100px;
            transition: opacity 0.45s ease, transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease;
        }

        .step-card.is-hidden {
            display: none;
            opacity: 0;
            transform: translateY(24px);
        }

        .step-card.is-visible {
            display: block;
            animation: fadeSlideUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .step-card.is-completed {
            border-color: rgba(0, 39, 104, 0.22);
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(22px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .question-meta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--brand-red);
            margin-bottom: 10px;
        }

        .question-title {
            margin: 0 0 22px;
            font-size: clamp(19px, 2.6vw, 23px);
            font-weight: 700;
            line-height: 1.35;
            color: var(--text-main);
        }

        /* Option Grid */
        .options-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .options-grid.two-col {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .option-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 14px;
            text-align: left;
            font-family: 'Montserrat', sans-serif;
            font-size: 15px;
            font-weight: 600;
            color: var(--text-main);
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: var(--radius-md);
            padding: 16px 18px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .option-btn:hover {
            background: #ffffff;
            border-color: var(--brand-blue);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 39, 104, 0.08);
        }

        .option-btn.selected {
            background: rgba(0, 39, 104, 0.05);
            border-color: var(--brand-blue);
            color: var(--brand-blue);
            box-shadow: 0 8px 22px rgba(0, 39, 104, 0.1);
        }

        .option-key {
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            transition: all 0.2s ease;
        }

        .option-btn.selected .option-key {
            background: var(--brand-blue);
            border-color: var(--brand-blue);
            color: #ffffff;
        }

        .option-label {
            flex: 1;
            line-height: 1.4;
        }

        .option-check {
            flex-shrink: 0;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--brand-red);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            opacity: 0;
            transform: scale(0.7);
            transition: all 0.2s ease;
        }

        .option-btn.selected .option-check {
            opacity: 1;
            transform: scale(1);
        }

        /* Contact Form */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-main);
        }

        .form-control {
            font-family: 'Montserrat', sans-serif;
            font-size: 15px;
            font-weight: 500;
            color: var(--text-main);
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: var(--radius-md);
            padding: 13px 16px;
            outline: none;
            transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus {
            background: #ffffff;
            border-color: var(--brand-blue);
            box-shadow: 0 0 0 4px rgba(0, 39, 104, 0.08);
        }

        .privacy-note {
            margin-top: 18px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-light);
            line-height: 1.5;
        }

        .privacy-note a {
            color: var(--brand-blue);
            font-weight: 700;
            text-decoration: underline;
        }

        .privacy-note a:hover {
            color: var(--brand-red);
        }

        .error-box {
            display: none;
            margin-top: 16px;
            padding: 12px 16px;
            border-radius: 10px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 13px;
            font-weight: 600;
        }

        .submit-btn {
            margin-top: 22px;
            width: 100%;
            font-family: 'Montserrat', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
            background: linear-gradient(135deg, var(--brand-red), #c0100b);
            border: none;
            border-radius: var(--radius-md);
            padding: 16px 24px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 10px 25px rgba(159, 11, 7, 0.25);
            transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
        }

        .submit-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(159, 11, 7, 0.32);
        }

        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .continue-btn {
            margin-top: 20px;
            width: 100%;
            font-family: 'Montserrat', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
            background: var(--brand-blue);
            border: none;
            border-radius: var(--radius-md);
            padding: 15px 24px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 8px 20px rgba(0, 39, 104, 0.2);
            transition: background 0.2s ease, transform 0.2s ease, opacity 0.2s ease;
        }

        .continue-btn:hover:not(:disabled) {
            background: var(--brand-blue-dark);
            transform: translateY(-1px);
        }

        .continue-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
            box-shadow: none;
        }

        .multi-hint {
            margin: -14px 0 18px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-light);
        }

        /* Completion Card */
        .completion-card {
            display: none;
            text-align: center;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            padding: 48px 32px;
            animation: fadeSlideUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .completion-icon {
            width: 72px;
            height: 72px;
            margin: 0 auto 22px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--brand-blue), var(--brand-red));
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            box-shadow: 0 12px 28px rgba(0, 39, 104, 0.22);
        }

        .completion-card h2 {
            margin: 0 0 14px;
            font-size: clamp(24px, 3.5vw, 30px);
            font-weight: 800;
            color: var(--brand-blue);
            line-height: 1.25;
        }

        .completion-card p {
            margin: 0 auto 28px;
            max-width: 520px;
            font-size: 16px;
            font-weight: 500;
            line-height: 1.65;
            color: var(--text-muted);
        }

        .summary-box {
            text-align: left;
            background: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 18px 22px;
            margin: 0 auto 28px;
            max-width: 540px;
            font-size: 14px;
        }

        .summary-item {
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .summary-item:last-child {
            border-bottom: none;
        }

        .summary-item span {
            display: block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-light);
            margin-bottom: 2px;
        }

        .summary-item strong {
            color: var(--text-main);
            font-weight: 600;
        }

        .home-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Montserrat', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            background: var(--brand-blue);
            padding: 13px 26px;
            border-radius: 999px;
            text-decoration: none;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .home-btn:hover {
            background: var(--brand-blue-dark);
            transform: translateY(-1px);
        }

        @media (max-width: 640px) {
            .step-card {
                padding: 24px 20px;
            }
            .options-grid.two-col,
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="chat-header">
        <div class="chat-header-inner">
            <a href="{{ route('home') }}" class="chat-logo" aria-label="American Author Hub Home">
                <img src="{{ asset('assets/imgs/logo.png') }}" alt="American Author Hub">
            </a>
            <div class="step-pill" id="step-indicator">
                <i class="fa-solid fa-book-open"></i>
                <span id="step-text">Step 1 of 4</span>
            </div>
        </div>
        <div class="progress-track">
            <div class="progress-fill" id="progress-fill"></div>
        </div>
    </header>

    <main class="chat-main">
        <!-- Headline & Introduction -->
        <section class="chat-hero" id="chat-hero">
            <div class="price-badge">
                <i class="fa-solid fa-sparkles"></i> Packages From $349
            </div>
            <h1>Get Your Book Published — Packages From $349</h1>
            <p>Tell us a little about your book and discover our professional publishing services and packages.</p>
        </section>

        <form id="chat-questionnaire" novalidate>
            <!-- Question 1 -->
            <section class="step-card is-visible" id="step-1" data-step="1">
                <div class="question-meta">
                    <span>Question 1 of 3</span>
                </div>
                <h2 class="question-title">1. Where are you currently with your book?</h2>
                <div class="options-grid">
                    <button type="button" class="option-btn" data-field="book_stage" data-value="I have a finished manuscript" data-next="step-2">
                        <span class="option-key">A</span>
                        <span class="option-label">I have a finished manuscript</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                    <button type="button" class="option-btn" data-field="book_stage" data-value="I have a partial draft" data-next="step-2">
                        <span class="option-key">B</span>
                        <span class="option-label">I have a partial draft</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                    <button type="button" class="option-btn" data-field="book_stage" data-value="I have an idea, but haven’t started writing" data-next="step-2">
                        <span class="option-key">C</span>
                        <span class="option-label">I have an idea, but haven’t started writing</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                    <button type="button" class="option-btn" data-field="book_stage" data-value="My book is already published" data-next="step-2">
                        <span class="option-key">D</span>
                        <span class="option-label">My book is already published</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                </div>
            </section>

            <!-- Question 2 -->
            <section class="step-card is-hidden" id="step-2" data-step="2">
                <div class="question-meta">
                    <span>Question 2 of 3</span>
                </div>
                <h2 class="question-title">2. What kind of book is it?</h2>
                <div class="options-grid two-col">
                    <button type="button" class="option-btn" data-field="book_type" data-value="Fiction" data-next="step-3">
                        <span class="option-key">A</span>
                        <span class="option-label">Fiction</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                    <button type="button" class="option-btn" data-field="book_type" data-value="Nonfiction / Memoir" data-next="step-3">
                        <span class="option-key">B</span>
                        <span class="option-label">Nonfiction / Memoir</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                    <button type="button" class="option-btn" data-field="book_type" data-value="Business / Academic" data-next="step-3">
                        <span class="option-key">C</span>
                        <span class="option-label">Business / Academic</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                    <button type="button" class="option-btn" data-field="book_type" data-value="Children’s / Illustrated" data-next="step-3">
                        <span class="option-key">D</span>
                        <span class="option-label">Children’s / Illustrated</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                    <button type="button" class="option-btn" data-field="book_type" data-value="Poetry" data-next="step-3">
                        <span class="option-key">E</span>
                        <span class="option-label">Poetry</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                    <button type="button" class="option-btn" data-field="book_type" data-value="Other / I’m not sure yet" data-next="step-3">
                        <span class="option-key">F</span>
                        <span class="option-label">Other / I’m not sure yet</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                </div>
            </section>

            <!-- Question 3 (Multiple Choice) -->
            <section class="step-card is-hidden" id="step-3" data-step="3">
                <div class="question-meta">
                    <span>Question 3 of 3</span>
                </div>
                <h2 class="question-title">3. What do you need help with?</h2>
                <p class="multi-hint"><i class="fa-regular fa-square-check"></i> Select all that apply</p>
                <div class="options-grid">
                    <button type="button" class="option-btn multi-option" data-field="help_needed" data-value="Publishing my completed manuscript">
                        <span class="option-key">A</span>
                        <span class="option-label">Publishing my completed manuscript</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                    <button type="button" class="option-btn multi-option" data-field="help_needed" data-value="Editing and proofreading">
                        <span class="option-key">B</span>
                        <span class="option-label">Editing and proofreading</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                    <button type="button" class="option-btn multi-option" data-field="help_needed" data-value="Cover design and formatting">
                        <span class="option-key">C</span>
                        <span class="option-label">Cover design and formatting</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                    <button type="button" class="option-btn multi-option" data-field="help_needed" data-value="Ghostwriting or completing my manuscript">
                        <span class="option-key">D</span>
                        <span class="option-label">Ghostwriting or completing my manuscript</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                    <button type="button" class="option-btn multi-option" data-field="help_needed" data-value="Marketing and distribution">
                        <span class="option-key">E</span>
                        <span class="option-label">Marketing and distribution</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                    <button type="button" class="option-btn multi-option" data-field="help_needed" data-value="I’m not sure — I need guidance">
                        <span class="option-key">F</span>
                        <span class="option-label">I’m not sure — I need guidance</span>
                        <span class="option-check"><i class="fa-solid fa-check"></i></span>
                    </button>
                </div>
                <button type="button" class="continue-btn" id="step-3-continue" disabled>
                    <span>Continue</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </section>

            <!-- Step 4: Contact Information -->
            <section class="step-card is-hidden" id="step-4" data-step="4">
                <div class="question-meta">
                    <span>Final Step</span>
                </div>
                <h2 class="question-title">Contact information</h2>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="first_name">First name *</label>
                        <input type="text" id="first_name" name="first_name" class="form-control" placeholder="John" required autocomplete="given-name">
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last name *</label>
                        <input type="text" id="last_name" name="last_name" class="form-control" placeholder="Doe" required autocomplete="family-name">
                    </div>
                    <div class="form-group">
                        <label for="email">Email address *</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="john@example.com" required autocomplete="email">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone number *</label>
                        <input type="tel" id="phone" name="phone" class="form-control" placeholder="+1 (555) 123-4567" required autocomplete="tel">
                    </div>
                </div>

                <p class="privacy-note">
                    By submitting your details, you agree to our
                    <a href="{{ route('privacy-policy') }}" target="_blank" rel="noopener">Privacy Policy</a>.
                </p>

                <div class="error-box" id="error-box"></div>

                <button type="submit" class="submit-btn" id="submit-btn">
                    <span>Submit &amp; Get Publishing Details</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </section>
        </form>

        <!-- Completion Section -->
        <section class="completion-card" id="completion-card">
            <div class="completion-icon">
                <i class="fa-solid fa-check"></i>
            </div>
            <h2>Thank You! We’re Excited to Hear About Your Book</h2>
            <p>Our publishing team will contact you to discuss your project, available services, and pricing.</p>

            <div class="summary-box" id="summary-box">
                <div class="summary-item">
                    <span>1. Book Stage</span>
                    <strong id="summary-stage"></strong>
                </div>
                <div class="summary-item">
                    <span>2. Book Type</span>
                    <strong id="summary-type"></strong>
                </div>
                <div class="summary-item">
                    <span>3. Help Needed</span>
                    <strong id="summary-help"></strong>
                </div>
            </div>

            <a href="{{ route('home') }}" class="home-btn">
                <i class="fa-solid fa-house"></i> Back to Homepage
            </a>
        </section>
    </main>

    <script>
        (function () {
            const answers = {
                book_stage: '',
                book_type: '',
                help_needed: []
            };

            const progressFill = document.getElementById('progress-fill');
            const stepText = document.getElementById('step-text');
            const form = document.getElementById('chat-questionnaire');
            const errorBox = document.getElementById('error-box');
            const submitBtn = document.getElementById('submit-btn');
            const completionCard = document.getElementById('completion-card');
            const chatHero = document.getElementById('chat-hero');
            const step3Continue = document.getElementById('step-3-continue');

            function updateProgress(stepNum) {
                const percent = Math.min(100, Math.max(25, stepNum * 25));
                progressFill.style.width = percent + '%';
                stepText.textContent = stepNum <= 4 ? `Step ${stepNum} of 4` : 'Completed';
            }

            function revealAndScrollTo(targetId) {
                const target = document.getElementById(targetId);
                if (!target) return;

                if (target.classList.contains('is-hidden')) {
                    target.classList.remove('is-hidden');
                    target.classList.add('is-visible');
                }

                const stepNum = parseInt(target.dataset.step || '1', 10);
                updateProgress(stepNum);

                setTimeout(() => {
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    if (targetId === 'step-4') {
                        setTimeout(() => {
                            document.getElementById('first_name')?.focus({ preventScroll: true });
                        }, 380);
                    }
                }, 220);
            }

            document.querySelectorAll('.option-btn').forEach((btn) => {
                btn.addEventListener('click', function () {
                    const field = this.dataset.field;
                    const value = this.dataset.value;
                    const nextId = this.dataset.next;
                    const parentCard = this.closest('.step-card');

                    if (this.classList.contains('multi-option')) {
                        this.classList.toggle('selected');
                        const selectedValues = Array.from(parentCard.querySelectorAll('.multi-option.selected'))
                            .map((el) => el.dataset.value);
                        answers[field] = selectedValues;
                        step3Continue.disabled = selectedValues.length === 0;
                        parentCard.classList.toggle('is-completed', selectedValues.length > 0);
                        return;
                    }

                    // Single-select: clear previous selection in this step
                    parentCard.querySelectorAll('.option-btn').forEach((b) => b.classList.remove('selected'));
                    this.classList.add('selected');
                    parentCard.classList.add('is-completed');

                    answers[field] = value;

                    if (nextId) {
                        revealAndScrollTo(nextId);
                    }
                });
            });

            step3Continue.addEventListener('click', function () {
                if (answers.help_needed.length === 0) return;
                revealAndScrollTo('step-4');
            });

            function showError(msg) {
                errorBox.textContent = msg;
                errorBox.style.display = 'block';
            }

            function hideError() {
                errorBox.style.display = 'none';
                errorBox.textContent = '';
            }

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                hideError();

                if (!answers.book_stage || !answers.book_type || !answers.help_needed.length) {
                    showError('Please answer all three questions above before submitting.');
                    return;
                }

                const firstName = document.getElementById('first_name').value.trim();
                const lastName = document.getElementById('last_name').value.trim();
                const email = document.getElementById('email').value.trim();
                const phone = document.getElementById('phone').value.trim();

                if (!firstName || !lastName || !email || !phone) {
                    showError('Please fill in your first name, last name, email address, and phone number.');
                    return;
                }

                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> <span>Sending Details...</span>';

                try {
                    const response = await fetch("{{ route('chat.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            book_stage: answers.book_stage,
                            book_type: answers.book_type,
                            help_needed: answers.help_needed,
                            first_name: firstName,
                            last_name: lastName,
                            email: email,
                            phone: phone
                        })
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        const firstError = result?.errors
                            ? Object.values(result.errors)[0][0]
                            : (result?.message || 'Something went wrong. Please check your details and try again.');
                        showError(firstError);
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<span>Submit &amp; Get Publishing Details</span> <i class="fa-solid fa-arrow-right"></i>';
                        return;
                    }

                    // Show completion screen
                    document.getElementById('summary-stage').textContent = answers.book_stage;
                    document.getElementById('summary-type').textContent = answers.book_type;
                    document.getElementById('summary-help').textContent = answers.help_needed.join(', ');

                    form.style.display = 'none';
                    chatHero.style.display = 'none';
                    completionCard.style.display = 'block';
                    progressFill.style.width = '100%';
                    stepText.textContent = 'Completed';

                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } catch (err) {
                    showError('Network error. Please try again in a moment.');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<span>Submit &amp; Get Publishing Details</span> <i class="fa-solid fa-arrow-right"></i>';
                }
            });
        })();
    </script>
</body>
</html>
