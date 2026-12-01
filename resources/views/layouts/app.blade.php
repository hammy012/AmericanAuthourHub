<!DOCTYPE html>
<html lang="en">

<head>
    @php
        $resolvedTitle = trim($__env->yieldContent('meta_title')) ?: trim($__env->yieldContent('title')) ?: 'Professional Book Writing & Ghostwriting Services | American Author Hub';
        $resolvedDescription = trim($__env->yieldContent('meta_description')) ?: 'American Author Hub is a professional book writing and ghostwriting company offering expert editing, publishing, book marketing and Amazon KDP services. Turn your idea into a bestselling book today.';
        $resolvedOgType = trim($__env->yieldContent('og_type')) ?: 'website';
        $resolvedRobots = trim($__env->yieldContent('robots')) ?: 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
        $preferredOrigin = rtrim(app()->environment('local') ? url('/') : config('app.url', url('/')), '/');
        $path = '/' . ltrim(request()->path(), '/');
        $canonicalUrl = $path === '/' ? $preferredOrigin . '/' : $preferredOrigin . $path;
        $ogImageUrl = $preferredOrigin . '/assets/imgs/og-cover.jpg';
        $logoUrl = $preferredOrigin . '/assets/imgs/logo.png';
    @endphp
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- ✅ Primary SEO --}}
    <title>{{ $resolvedTitle }}</title>
    <meta name="description" content="{{ $resolvedDescription }}">
    <meta name="keywords" content="@yield('meta_keywords', 'book writing company, ghostwriting services, professional book writers, hire a ghostwriter, book publishing services, Amazon KDP publishing, book editing services, ebook writing services, book marketing agency, American Author Hub')">
    <meta name="author" content="American Author Hub">
    <meta name="robots" content="{{ $resolvedRobots }}">

    <link rel="canonical" href="{{ $canonicalUrl }}" />

    <!-- Open Graph -->
    <meta property="og:type" content="{{ $resolvedOgType }}">
    <meta property="og:site_name" content="American Author Hub">
    <meta property="og:title" content="{{ $resolvedTitle }}">
    <meta property="og:description" content="{{ $resolvedDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImageUrl }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $resolvedTitle }}">
    <meta name="twitter:description" content="{{ $resolvedDescription }}">
    <meta name="twitter:image" content="{{ $ogImageUrl }}">
    <meta name="twitter:site" content="@AmericanAuthorHub">

    <!-- Geo Target (USA Focus) -->
    <meta name="geo.region" content="US">
    <meta name="geo.placename" content="United States">
    <meta name="language" content="English">

    @php
        $schemaGraph = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => ['ProfessionalService', 'Organization'],
                    '@id' => $preferredOrigin . '/#organization',
                    'name' => 'American Author Hub',
                    'url' => $preferredOrigin . '/',
                    'logo' => $logoUrl,
                    'email' => 'info@americanauthorhub.com',
                    'telephone' => '+1-346-347-6046',
                    'priceRange' => '$349 - $1,299+',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => '15155 Richmond Ave',
                        'addressLocality' => 'Houston',
                        'addressRegion' => 'TX',
                        'postalCode' => '77082',
                        'addressCountry' => 'US',
                    ],
                    'sameAs' => [
                        'https://www.facebook.com/profile.php?id=61583690636910',
                        'https://www.instagram.com/americanauthorhub/',
                        'https://www.youtube.com/@Americanauthorhub',
                    ],
                    'description' => 'Independent book writing, ghostwriting, editing, cover design, and self-publishing services. Authors retain full ownership and 100% of royalties.',
                    'areaServed' => [
                        '@type' => 'Country',
                        'name' => 'United States',
                    ],
                    'hasOfferCatalog' => [
                        '@type' => 'OfferCatalog',
                        'name' => 'Self-Publishing Packages',
                        'itemListElement' => [
                            [
                                '@type' => 'Offer',
                                'name' => 'Basic Publishing Package',
                                'price' => '349',
                                'priceCurrency' => 'USD',
                                'description' => 'Editing, proofreading, formatting, publishing account setup, and 7 days of support.',
                                'url' => $preferredOrigin . '/#pricing',
                            ],
                            [
                                '@type' => 'Offer',
                                'name' => 'Standard Publishing Package',
                                'price' => '450',
                                'priceCurrency' => 'USD',
                                'description' => 'eBook and paperback preparation, front and back cover design, print and digital files, category and keyword selection, ISBN assistance, and 14 days of support.',
                                'url' => $preferredOrigin . '/#pricing',
                            ],
                            [
                                '@type' => 'Offer',
                                'name' => 'Premium Publishing Package',
                                'price' => '1299',
                                'priceCurrency' => 'USD',
                                'description' => 'Illustrated release package with 5 illustrations, eBook and paperback setup, listing and distribution support, and 30 days of support.',
                                'url' => $preferredOrigin . '/#pricing',
                            ],
                        ],
                    ],
                ],
            ],
        ];

        if (request()->routeIs('home')) {
            $schemaGraph['@graph'][] = [
                '@type' => 'FAQPage',
                '@id' => $preferredOrigin . '/#faq',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'How much does it cost to publish with American Author Hub?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'The Basic publishing package starts at $349 for editing, proofreading, formatting, and account setup. The Standard package is $450 and adds cover design, print and digital files, and ISBN assistance. The Premium package is $1,299 and includes five illustrations plus 30 days of support.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Do authors keep 100% of their rights and royalties?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Yes. You retain full ownership of your book, manuscript, and copyright. American Author Hub charges only for the services you select and takes no percentage of the author royalties paid to you by Amazon KDP, IngramSpark, or other retailers.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Can I work with you if I only have a book idea?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Yes. A rough outline, voice notes, or a conversation can be the starting point for our book ghostwriting services. Your writer shapes an outline from your interviews and drafts chapters for your review in your voice.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Do I need book editing, proofreading, or both?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Book editing helps when you are still improving chapter structure, pacing, clarity, or sentence flow. Proofreading comes after revisions as a final pass for spelling, punctuation, grammar, and consistency before release.',
                        ],
                    ],
                ],
            ];
        }
    @endphp
    <script type="application/ld+json">{!! json_encode($schemaGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>

    {{-- ✅ Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('assets/imgs/fav.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    
    {{-- ✅ Theme Color --}}
    <meta name="theme-color" content="#0f172a">
    
    {{-- ✅ CSRF --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- SweetAlert2 CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- AOS Animation CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <!-- CSS from public/assets -->
    <link rel="stylesheet" href="{{ asset('assets/css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/christmas.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-theme.css') }}">
    <!-- Font Awesome (single version) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <!-- Swiper (single version) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- Chat widget inline CSS -->
    <style>
        :root {
            --accent-red: #9F0B07;
            --accent-blue: #002768;
            --widget-bg: #ffffff;
            --widget-shadow: 0 12px 30px rgba(2, 39, 104, 0.08);
        }

        /* container anchored bottom-right */
        #chat-widget {
            position: fixed;
            right: 15px;
            bottom: 15px;
            z-index: 1100;
            font-family: inherit;
        }

        /* panel positioned above the toggle (keeps toggle visible) */
        #chat-panel {
            position: absolute;
            right: 0;
            bottom: 65px;
            /* leave space for toggle */
            width: 360px;
            max-width: calc(100vw - 48px);
            background: var(--widget-bg);
            border-radius: 12px;
            box-shadow: var(--widget-shadow);
            overflow: hidden;
            transform-origin: bottom right;
            transition: transform .22s cubic-bezier(.2, .9, .3, 1), opacity .18s ease;
            opacity: 0;
            transform: translateY(12px) scale(.99);
            display: none;
            /* shown via script */
            max-height: 460px;
            /* user asked: keep inside 470px */
        }

        /* header */
        #chat-panel .panel-head {
            background: linear-gradient(90deg, var(--accent-blue), var(--accent-red));
            color: #fff;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        #chat-panel .panel-head .title {
            font-weight: 700;
            font-size: 14px;
        }

        #chat-panel .panel-head .sub {
            font-size: 12px;
            opacity: 0.95;
        }

        #chat-panel .panel-head .close-btn {
            margin-left: auto;
            background: rgba(255, 255, 255, 0.12);
            border: none;
            color: #fff;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        /* body area is scrollable if content exceeds height */
        #chat-panel .panel-body {
            padding: 12px 14px;
            background: #fff;
            max-height: calc(470px - 64px);
            /* header ~64px; ensure total <=470 */
            overflow-y: auto;
        }

        /* smaller fonts */
        #chat-panel label {
            display: block;
            font-size: 12px;
            color: #333;
            margin-bottom: 6px;
            font-weight: 600;
        }

        #chat-panel input[type="text"],
        #chat-panel input[type="email"],
        #chat-panel input[type="tel"],
        #chat-panel textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #e6e6e9;
            margin-bottom: 10px;
            box-sizing: border-box;
            font-size: 13px;
        }

        #chat-panel textarea {
            min-height: 90px;
            resize: vertical;
            max-height: 160px;
        }

        #chat-panel .note {
            font-size: 12px;
            color: #666;
            margin-bottom: 10px;
            line-height: 17px;
        }

        /* submit */
        #chat-panel .btn-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px 14px;
            border-radius: 8px;
            background: linear-gradient(90deg, var(--accent-red), var(--accent-blue));
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: 700;
            font-size: 14px;
        }

        /* success box */
        #chat-panel .success {
            display: none;
            padding: 12px 14px;
            text-align: center;
        }

        #chat-panel .success h4 {
            margin: 0 0 8px;
            color: var(--accent-blue);
            font-size: 14px;
        }

        #chat-panel .success p {
            margin: 0;
            color: #444;
            font-size: 13px;
        }

        /* floating toggle button */
        #chat-toggle {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-red));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            box-shadow: 0 8px 26px rgba(0, 0, 0, 0.18);
            cursor: pointer;
            border: none;
            overflow: hidden;
            transition: transform .14s ease, box-shadow .14s ease;
        }

        #chat-toggle:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
        }

        #chat-toggle .fa-comments {
            font-size: 18px;
        }

        /* responsive adjustments */
        @media (max-width:480px) {
            #chat-panel {
                position: fixed !important;
                width: auto !important;
                max-width: none !important;
                right: 15px !important;
                left: 15px !important;
                bottom: 85px !important;
                border-radius: 10px;
            }

            #chat-toggle {
                right: 15px;
                bottom: 15px;
                width: 52px;
                height: 52px;
            }
        }
    </style>
    
</head>

<body>

    <!-- Professional Brand Preloader -->
    <div id="preloader">
        <div class="spinner-wrapper">
            <div class="loader-spinner"></div>
        </div>
    </div>

    <script>
        window.addEventListener('load', function() {
            const loader = document.getElementById('preloader');
            if (loader) {
                loader.classList.add('fade-out');
                setTimeout(() => loader.style.display = 'none', 500);
            }
        });
    </script>

    @include('layouts.navbar')

    <main>
        @yield('content')
    </main>



    @include('layouts.footer')

    <!-- Scripts: load from public/assets (defer optional) -->
    <script src="{{ asset('assets/js/jquery.js') }}" defer></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/clock.js') }}" defer></script>
    <script src="{{ asset('assets/js/custom.js') }}" defer></script>
    <script src="{{ asset('assets/js/wow.min.js') }}" defer></script>

    <!-- Chat Widget HTML -->
    <div id="chat-widget" aria-live="polite">
        <!-- Panel -->
        <div id="chat-panel" role="dialog" aria-modal="false" aria-hidden="true" aria-labelledby="chat-title">
            <div class="panel-head">
                <div>
                    <div class="title" id="chat-title">Lets talk about your project</div>
                    <div class="sub mt-2">Quick message — we will reply soon</div>
                </div>
                <button class="close-btn" aria-label="Close chat" id="chat-close"><i
                        class="fa-solid fa-times"></i></button>
            </div>

            <div class="panel-body">
                <form id="chat-form" autocomplete="off" novalidate>
                    <div class="form-group">
                        <label for="cw-name">Name</label>
                        <input id="cw-name" name="name" type="text" placeholder="Your name" required>
                    </div>
                    <div class="form-group">
                        <label for="cw-email">Email</label>
                        <input id="cw-email" name="email" type="email" placeholder="you@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="cw-phone">Phone</label>
                        <input id="cw-phone" name="phone" type="tel" placeholder="Phone Number" minlength="10" required>
                    </div>
            
                    <div class="form-group">
                        <label for="cw-message">Message</label>
                        <textarea id="cw-message" name="message" placeholder="Tell us briefly about your project or question (optional)"></textarea>
                    </div>
            
                    <div class="note">By sending, you agree we may contact you regarding your enquiry.</div>
            
                    <button type="submit" class="btn-submit" id="chat-send">
                        <i class="fa-solid fa-paper-plane"></i> Send Message
                    </button>
                </form>
            
                <div class="success" id="chat-success" role="status" aria-live="polite" style="display:none;">
                    <h4>Thanks — message sent!</h4>
                    <p>We'll get back to you shortly. If you'd like, call us at <strong>+1 (346) 347-6046</strong>.</p>
                </div>
            </div>
        </div>

        <!-- Toggle Button -->
        <button id="chat-toggle" aria-controls="chat-panel" aria-expanded="false" aria-label="Open chat">
            <i class="fa-solid fa-comments"></i>
        </button>
    </div>
    
    
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                showConfirmButton: true,
                confirmButtonColor: '#3085d6',
            });
        </script>
    @endif
    
    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
            });
        </script>
    @endif


    <!-- Chat Widget Script (vanilla JS) -->
    <script>
    (function() {
        // Elements (may not exist in some pages — guard for null)
        const toggle = document.getElementById('chat-toggle');
        const panel = document.getElementById('chat-panel');
        const closeBtn = document.getElementById('chat-close');
        const form = document.getElementById('chat-form');
        const successBox = document.getElementById('chat-success');
        const sendBtn = document.getElementById('chat-send');
    
        // Safe no-op if form not present
        if (!form) return;
    
        // Small helpers for panel safety
        function safeOpenPanel() {
            if (!panel) return;
            panel.style.display = 'block';
            panel.setAttribute('aria-hidden', 'false');
            requestAnimationFrame(() => {
                panel.style.opacity = '1';
                panel.style.transform = 'translateY(0) scale(1)';
            });
            if (toggle) toggle.setAttribute('aria-expanded', 'true');
            form.style.display = '';
            if (successBox) successBox.style.display = 'none';
            const nameInput = document.getElementById('cw-name');
            if (nameInput) nameInput.focus();
        }
        function safeClosePanel() {
            if (!panel) return;
            panel.style.opacity = '0';
            panel.style.transform = 'translateY(12px) scale(.99)';
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
            setTimeout(() => {
                panel.style.display = 'none';
                panel.setAttribute('aria-hidden', 'true');
            }, 240);
        }
    
        // attach toggle listeners only if toggle exists
        if (toggle) {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                if (panel && panel.style.display === 'block') safeClosePanel();
                else safeOpenPanel();
            });
        }
    
        if (closeBtn) closeBtn.addEventListener('click', safeClosePanel);
    
        // click outside to close (if panel exists)
        if (panel) {
            document.addEventListener('click', function(e) {
                if (panel.style.display === 'block' && !e.target.closest('#chat-panel') && !e.target.closest('#chat-toggle')) {
                    safeClosePanel();
                }
            });
            document.addEventListener('keyup', function(e) {
                if (e.key === 'Escape' && panel.style.display === 'block') safeClosePanel();
            });
        }
    
        // Form submit handler (AJAX to contact.quick)
        form.addEventListener('submit', function(e) {
            e.preventDefault();
    
            const name = (document.getElementById('cw-name') || {}).value?.trim() || '';
            const email = (document.getElementById('cw-email') || {}).value?.trim() || '';
            const phone = (document.getElementById('cw-phone') || {}).value?.trim() || '';
            const message = (document.getElementById('cw-message') || {}).value?.trim() || '';
    
            if (!name) {
                Swal.fire({ icon: 'warning', title: 'Please enter your name' });
                document.getElementById('cw-name')?.focus();
                return;
            }
            if (!email || !/^\S+@\S+\.\S+$/.test(email)) {
                Swal.fire({ icon: 'warning', title: 'Please enter a valid email' });
                document.getElementById('cw-email')?.focus();
                return;
            }
            if (!phone || phone.replace(/\D/g, '').length < 10) {
                Swal.fire({ icon: 'warning', title: 'Please enter a valid phone number' });
                document.getElementById('cw-phone')?.focus();
                return;
            }
    
            // sending state
            if (sendBtn) {
                sendBtn.disabled = true;
                sendBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';
            }
    
            const fd = new FormData();
            fd.append('name', name);
            fd.append('email', email);
            fd.append('phone', phone);
            fd.append('message', message);
    
            const url = "{{ route('contact.quick') }}"; // Blade route
            const tokenMeta = document.querySelector('meta[name="csrf-token"]');
            const token = tokenMeta ? tokenMeta.getAttribute('content') : '';
    
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: fd
            })
            .then(async res => {
                if (res.status === 422) {
                    const data = await res.json();
                    const first = Object.values(data.errors || {}).flat()[0] || 'Please fix the errors and try again.';
                    throw { type: 'validation', message: first };
                }
                if (!res.ok) {
                    const text = await res.text();
                    throw { type: 'network', message: 'Server error. Please try again later.' , details: text};
                }
                return res.json();
            })
            .then(data => {
                // success behavior
                if (successBox) {
                    form.reset();
                    form.style.display = 'none';
                    successBox.style.display = 'block';
                } else {
                    Swal.fire({
                        icon: 'success',
                        title: 'Message sent',
                        text: data.message || 'Thanks — we will get back to you soon.',
                        timer: 3000,
                        showConfirmButton: false
                    });
                }
    
                // close panel after a short delay (if exists)
                setTimeout(() => safeClosePanel(), 1400);
            })
            .catch(err => {
                if (err && err.type === 'validation') {
                    Swal.fire({ icon: 'warning', title: 'Validation', text: err.message });
                } else {
                    console.error(err);
                    Swal.fire({ icon: 'error', title: 'Error', text: err.message || 'There was an error. Please try again later.' });
                }
            })
            .finally(() => {
                if (sendBtn) {
                    sendBtn.disabled = false;
                    sendBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Send Message';
                }
            });
        });
    
    })();
    </script>

    <!-- Custom IntersectionObserver Scroll Animations & Mobile Navigation Helper -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // 1. Scroll-triggered animations via IntersectionObserver
            const animatedElements = document.querySelectorAll('[data-aos]');
            
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(function (entries, observer) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            const el = entry.target;
                            const delay = el.getAttribute('data-aos-delay') || 0;
                            const duration = el.getAttribute('data-aos-duration') || 800;
                            
                            el.style.transitionDuration = duration + 'ms';
                            
                            setTimeout(function () {
                                el.classList.add('aos-animate');
                            }, delay);
                            
                            observer.unobserve(el); // Animate once
                        }
                    });
                }, {
                    threshold: 0.05,
                    rootMargin: '0px 0px -40px 0px'
                });
                
                animatedElements.forEach(function (el) {
                    observer.observe(el);
                });
            } else {
                // Fallback for older browsers
                animatedElements.forEach(function (el) {
                    el.classList.add('aos-animate');
                });
            }

            // 2. Mobile Menu Dropdown Toggle (Services)
            const serviceToggle = document.querySelector('.mobile-service-toggle');
            if (serviceToggle) {
                serviceToggle.addEventListener('click', function (e) {
                    e.preventDefault();
                    const submenu = this.nextElementSibling;
                    if (submenu) {
                        submenu.classList.toggle('open');
                        const icon = this.querySelector('i');
                        if (icon) {
                            icon.classList.toggle('fa-chevron-down');
                            icon.classList.toggle('fa-chevron-up');
                        }
                    }
                });
            }

            // 3. Close mobile menu when clicking outside of it
            document.addEventListener('click', function (e) {
                const menuWrap = document.querySelector('.menuWrap');
                const menuBar = document.querySelector('.menu-Bar');
                if (menuWrap && menuWrap.classList.contains('open')) {
                    if (!menuWrap.contains(e.target) && !menuBar.contains(e.target)) {
                        menuWrap.classList.remove('open');
                        menuBar.classList.remove('open');
                        document.body.classList.remove('ovr-hiddn');
                    }
                }
            });
        });
    </script>

    @stack('scripts')
</body>

</html>
