@extends('layouts.app')

@section('title', 'Book Writing & Self-Publishing Services | American Author Hub')
@section('meta_description', 'Get help writing, editing, designing, and publishing your book. Explore self-publishing packages from $349 or talk with an advisor about your manuscript.')

@section('content')

    <!-- ==========================================================================
                                                         HERO SECTION (MATCHING BLUEPRINT LAYOUT)
                                                         ========================================================================== -->
    <section class="position-relative hero-bg-ref overflow-hidden d-flex align-items-center"
        style="padding-top: 20px !important; padding-bottom: 20px !important; min-height: calc(100vh - 88px);">
        <div class="container py-lg-2">
            <div class="row align-items-center g-5">

                <!-- Left Content -->
                <div class="col-lg-6">
                    <span class="hero-subtitle text-uppercase d-inline-block mb-3 animate-hero animate-fade-down">
                        INDEPENDENT BOOK WRITING &amp; PUBLISHING SERVICES
                    </span>
                    <h1 class="hero-title text-uppercase mb-3 animate-hero animate-fade-up delay-100" style="font-size: clamp(1.85rem, 3.1vw, 2.55rem) !important; line-height: 1.2 !important;">
                        Book writing and self-publishing services for <span class="text-brand-red">independent authors</span>
                    </h1>
                    <p class="hero-paragraph mb-3 animate-hero animate-fade-up delay-200" style="max-width: 560px;">
                        Have a story in your head, a draft on your desk, or a manuscript ready for print? American Author Hub helps you take the next step. Work with a ghostwriter to get your ideas on paper, an editor to strengthen your draft, or a publishing team to prepare your book for sale. You make the final decisions about the book that carries your name.
                    </p>

                    <!-- Buttons -->
                    <div class="d-flex flex-wrap align-items-center mb-3 animate-hero animate-fade-up delay-300">
                        <a href="{{ route('chat') }}" class="btn-red-pill" style="margin-right: 12px !important;">
                            <i class="fa-solid fa-paper-plane me-1"></i> Talk about my book
                        </a>
                        <a href="{{ route('our-work') }}" class="btn-brand-outline">
                            Browse our work <i class="fa-solid fa-chevron-right ms-1 small"></i>
                        </a>
                    </div>
                </div>

                <!-- Right Visual Display -->
                <div class="col-lg-6 text-center">
                    <div class="position-relative d-inline-block animate-hero animate-scale delay-200">
                        <img src="{{ asset('assets/imgs/main.png') }}" alt="Book Writing & Publishing"
                            class="img-fluid hero-floating-image" style="max-height: 425px; object-fit: contain;">
                    </div>
                </div>


            </div>
        </div>
    </section>

    <!-- ==========================================================================
                                                         ABOUT US SECTION (SEO OPTIMIZED & PROFESSIONAL)
                                                         ========================================================================== -->
    <section class="py-5 bg-white position-relative" id="home-about"
        style="border-top: 1px solid rgba(226, 232, 240, 0.4);">
        <div class="container py-lg-4">
            <div class="row align-items-center g-5">

                <!-- Left Visual Image -->
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="900">
                    <div class="position-relative d-inline-block text-center w-100">
                        <img src="{{ asset('assets/imgs/about.png') }}" alt="About American Author Hub" class="img-fluid"
                            style="max-height: 530px; object-fit: contain;">
                    </div>
                </div>

                <!-- Right Content -->
                <div class="col-lg-6" data-aos="fade-left" data-aos-duration="900">
                    <span class="hero-subtitle text-uppercase d-inline-block mb-2">
                        WHO WE ARE
                    </span>
                    <h2 class="hero-title mb-3" style="font-size: 2.3rem !important; line-height: 1.25 !important;">
                        Empowering Voices, <br>
                        Creating <span class="text-brand-red">Bestselling Authors</span>
                    </h2>
                    <p class="hero-paragraph mb-3">
                        At American Author Hub, we believe every story deserves to be told with excellence. We are a premier
                        team of book writing, editing, and publishing professionals committed to transforming your ideas
                        into market-ready books.
                    </p>
                    <p class="hero-paragraph mb-4" style="font-size: 15px !important;">
                        Our collaborative process pairs you with elite industry specialists who capture your unique voice,
                        refine your manuscript, design eye-catching covers, and navigate the entire publishing process on
                        Amazon KDP and global platforms.
                    </p>

                    <!-- Core Strengths Cards -->
                    <div class="row mb-4">
                        <div class="col-md-6 col-6 mb-3">
                            <div class="about-strength-card">
                                <div class="card-icon-circle">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                                <span class="strength-title">100% Original Content</span>
                            </div>
                        </div>
                        <div class="col-md-6 col-6 mb-3">
                            <div class="about-strength-card">
                                <div class="card-icon-circle">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                                <span class="strength-title">100% Royalties Ownership</span>
                            </div>
                        </div>
                        <div class="col-md-6 col-6 mb-3">
                            <div class="about-strength-card">
                                <div class="card-icon-circle">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                                <span class="strength-title">Elite Ghostwriters</span>
                            </div>
                        </div>
                        <div class="col-md-6 col-6 mb-3">
                            <div class="about-strength-card">
                                <div class="card-icon-circle">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                                <span class="strength-title">Global KDP Distribution</span>
                            </div>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="d-flex flex-wrap align-items-center">
                        <a href="{{ route('about-us') }}" class="btn-red-pill mr-3 mb-2">
                            Read Our Story <i class="fa-solid fa-arrow-right ms-1 small"></i>
                        </a>
                        <a href="{{ route('contact-us') }}" class="btn-brand-outline mb-2"
                            style="border: 1px solid #001529 !important;">
                            Let's Talk Project
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================================================
                                                         WHAT WE DO SECTION (MATCHING BLUEPRINT GRID)
                                                         ========================================================================== -->
    <section class="py-5 bg-light position-relative" id="what-we-do">
        <div class="container py-4">

            <!-- Centered Heading Content -->
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="text-uppercase text-danger fw-bold small tracking-wider">WHERE ARE YOU IN THE WRITING PROCESS?</span>
                <h2 class="display-6 fw-bold text-dark mt-2 mb-3">
                    Where are you in the writing process?
                </h2>
                <p class="text-muted mx-auto" style="max-width: 800px; font-size: 16px; line-height: 1.6;">
                    Whether you are starting from notes, revising a draft, preparing files for print, or promoting a published release, choose the stage that fits your book.
                </p>
            </div>

            <style>
                .writing-stages-grid {
                    display: grid;
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 26px;
                    margin-bottom: 48px;
                }
                .writing-stage-card {
                    background: #ffffff;
                    border: 1px solid #e2e8f0;
                    border-top: 4px solid #9F0B07;
                    border-radius: 16px;
                    padding: 28px 28px 26px;
                    box-shadow: 0 10px 28px rgba(0, 21, 41, 0.05);
                    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
                    display: flex;
                    flex-direction: column;
                    gap: 12px;
                }
                .writing-stage-card:nth-child(even) {
                    border-top-color: #002768;
                }
                .writing-stage-card:hover {
                    transform: translateY(-4px);
                    box-shadow: 0 18px 40px rgba(0, 21, 41, 0.1);
                }
                .stage-card-head {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                }
                .stage-icon-badge {
                    width: 42px;
                    height: 42px;
                    border-radius: 10px;
                    background: rgba(159, 11, 7, 0.08);
                    color: #9F0B07;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 17px;
                    flex-shrink: 0;
                }
                .writing-stage-card:nth-child(even) .stage-icon-badge {
                    background: rgba(0, 39, 104, 0.08);
                    color: #002768;
                }
                .stage-step-tag {
                    font-size: 11px;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.8px;
                    color: #64748b;
                }
                .writing-stage-card h5 {
                    margin: 0;
                    font-size: 17px;
                    font-weight: 700;
                    line-height: 1.35;
                    color: #001529;
                }
                .writing-stage-card p {
                    margin: 0;
                    font-size: 14.5px;
                    line-height: 1.7;
                    color: #475569;
                }
                .writing-stage-card a {
                    color: #9F0B07;
                    font-weight: 600;
                    text-decoration: none;
                    border-bottom: 1px solid rgba(159, 11, 7, 0.3);
                    transition: border-color 0.2s ease, color 0.2s ease;
                }
                .writing-stage-card a:hover {
                    color: #002768;
                    border-bottom-color: #002768;
                }
                @media (max-width: 767.98px) {
                    .writing-stages-grid {
                        grid-template-columns: 1fr;
                        gap: 18px;
                    }
                    .writing-stage-card {
                        padding: 22px 20px;
                    }
                }
            </style>

            <!-- 4 Writing Stages Grid -->
            <div class="writing-stages-grid" data-aos="fade-up" data-aos-delay="50">
                <div class="writing-stage-card">
                    <div class="stage-card-head">
                        <div class="stage-icon-badge"><i class="fa-solid fa-lightbulb"></i></div>
                        <span class="stage-step-tag">Stage 01 · Concept</span>
                    </div>
                    <h5>I have an idea and need help writing it.</h5>
                    <p>
                        Bring your notes, recordings, or the story you keep telling people you’ll write someday. Our
                        <a href="{{ url('/service/ghostwriting') }}">book ghostwriting services</a>
                        start with a conversation about what belongs in your book and who you’re writing it for. Planning a short digital guide? Explore
                        <a href="{{ url('/service/e-book-writing') }}">eBook writing</a>.
                    </p>
                </div>

                <div class="writing-stage-card">
                    <div class="stage-card-head">
                        <div class="stage-icon-badge"><i class="fa-solid fa-pen-to-square"></i></div>
                        <span class="stage-step-tag">Stage 02 · Revision</span>
                    </div>
                    <h5>I’ve written a draft and want another set of eyes.</h5>
                    <p>
                        An editor can help you spot the chapter that starts too late or the argument that needs a better example. Explore
                        <a href="{{ url('/service/book-editing') }}">book editing</a>
                        for work on the writing itself, or choose
                        <a href="{{ url('/service/proofreading') }}">proofreading</a>
                        for a final check before release.
                    </p>
                </div>

                <div class="writing-stage-card">
                    <div class="stage-card-head">
                        <div class="stage-icon-badge"><i class="fa-solid fa-book-open"></i></div>
                        <span class="stage-step-tag">Stage 03 · Production</span>
                    </div>
                    <h5>My manuscript is ready. I want to publish.</h5>
                    <p>
                        Give your book a <a href="{{ url('/service/book-cover') }}">custom cover</a>, prepare the
                        <a href="{{ url('/service/book-formatting') }}">interior for print and eBook</a>,
                        and get help setting up your
                        <a href="{{ url('/service/publishing') }}">retail listings</a>.
                        If you need copies for an event, explore
                        <a href="{{ url('/service/book-printing') }}">book printing</a>.
                    </p>
                </div>

                <div class="writing-stage-card">
                    <div class="stage-card-head">
                        <div class="stage-icon-badge"><i class="fa-solid fa-bullhorn"></i></div>
                        <span class="stage-step-tag">Stage 04 · Launch &amp; Growth</span>
                    </div>
                    <h5>My book is out. I want to reach more readers.</h5>
                    <p>
                        Introduce your work through an
                        <a href="{{ url('/service/author-website') }}">author website</a>,
                        a <a href="{{ url('/service/book-video-trailer') }}">book trailer</a>,
                        or a <a href="{{ url('/service/book-promotion') }}">book promotion campaign</a>.
                        An <a href="{{ url('/service/audio-book') }}">audiobook edition</a>
                        gives readers another way to spend time with your story.
                    </p>
                </div>
            </div>

            <!-- Services Grid (Single Semantic Render, Zero DOM Cloning) -->
            <style>
                .services-clean-grid {
                    display: grid;
                    grid-template-columns: repeat(3, minmax(0, 1fr));
                    gap: 24px;
                }
                @media (max-width: 991.98px) {
                    .services-clean-grid {
                        grid-template-columns: repeat(2, minmax(0, 1fr));
                    }
                }
                @media (max-width: 575.98px) {
                    .services-clean-grid {
                        grid-template-columns: 1fr;
                    }
                }
            </style>
            <div class="services-clean-grid" data-aos="fade-up" data-aos-delay="100">
                @foreach ($services as $service)
                    <div class="feature-box-card h-100">
                        <div>
                            <div class="feature-icon-red">
                                @if ($service->icon_image)
                                    <img src="{{ asset($service->icon_image) }}" alt="{{ $service->title }} — American Author Hub">
                                @else
                                    <i class="fa-solid fa-laptop-code"></i>
                                @endif
                            </div>
                            <h5 class="fw-bold text-dark mb-2">{{ $service->title }}</h5>
                            <p class="text-muted small mb-0">{{ $service->short_desc }}</p>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('service', \Illuminate\Support\Str::slug($service->title)) }}"
                                class="learn-more-link">
                                Explore {{ $service->title }} Services <i class="fa-solid fa-arrow-right small"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <section class="why-choose-us-sec py-5 position-relative">
        <div class="container py-4 position-relative" style="z-index: 2;">

            <!-- Centered Header -->
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="text-uppercase fw-bold small text-danger" style="letter-spacing: 2px;">— WHY CHOOSE US —</span>
                <h2 class="display-6 fw-bold text-dark mt-2 mb-3">
                    Why Thousands of Authors <span class="text-danger">Trust Us</span>
                </h2>
                <p class="text-muted mx-auto fs-6" style="max-width: 750px; line-height: 1.6;">
                    We combine creativity, expertise, and dedication to deliver exceptional results that set your book
                    apart.
                </p>
            </div>

            <!-- Two Columns content (Left Cards, Right Image) -->
            <div class="row align-items-center g-5">

                <!-- Left Column: 4 Grid Cards -->
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="900">
                    <div class="row g-4 g-md-5">

                        <!-- Card 1 -->
                        <div class="col-md-6">
                            <div class="why-card-modern">
                                <div class="why-card-icon">
                                    <i class="fa-solid fa-users"></i>
                                </div>
                                <h4 class="why-card-title">Expert Team</h4>
                                <p class="why-card-text">
                                    Skilled writers, editors and designers with years of industry experience.
                                </p>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="col-md-6">
                            <div class="why-card-modern">
                                <div class="why-card-icon">
                                    <i class="fa-solid fa-book-open"></i>
                                </div>
                                <h4 class="why-card-title">End-to-End Services</h4>
                                <p class="why-card-text">
                                    From writing and editing to publishing and marketing - we handle everything.
                                </p>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="col-md-6 mt-3">
                            <div class="why-card-modern">
                                <div class="why-card-icon">
                                    <i class="fa-solid fa-award"></i>
                                </div>
                                <h4 class="why-card-title">Quality Assurance</h4>
                                <p class="why-card-text">
                                    We follow industry best practices to deliver high-quality, error-free books.
                                </p>
                            </div>
                        </div>

                        <!-- Card 4 -->
                        <div class="col-md-6 mt-3">
                            <div class="why-card-modern">
                                <div class="why-card-icon">
                                    <i class="fa-solid fa-chart-line"></i>
                                </div>
                                <h4 class="why-card-title">Proven Results</h4>
                                <p class="why-card-text">
                                    Thousands of books published and authors empowered to achieve their dreams.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Right Column: Visual Mockup -->
                <div class="col-lg-6 text-center" data-aos="fade-left" data-aos-duration="900">
                    <div class="why-visual-wrapper">
                        <img src="{{ asset('assets/imgs/why_choose_us_books.png') }}" alt="Why Authors Trust Us"
                            class="img-fluid why-mockup-img">
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- PRICING -->
    @include('layouts.pricing')

    <!-- Author Testimonials -->
    @include('layouts.reviews')

    <!-- Homepage Q&A Block (SEO & GEO) -->
    <section class="py-5 bg-light" id="home-faqs">
        <div class="container py-lg-3">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="text-uppercase text-danger fw-bold small tracking-wider">FREQUENTLY ASKED QUESTIONS</span>
                <h2 class="display-6 fw-bold text-dark mt-2 mb-3">Publishing Questions Answered</h2>
                <p class="text-muted mx-auto" style="max-width: 680px;">
                    Clear, direct answers about publishing costs, book rights, editing, and timelines.
                </p>
            </div>

            <div class="writing-stages-grid" data-aos="fade-up" data-aos-delay="50">
                <div class="writing-stage-card">
                    <h3 class="h5 fw-bold text-dark mb-1">How much does it cost to publish with American Author Hub?</h3>
                    <p>
                        The Basic publishing package starts at $349 for editing, proofreading, formatting, and account setup. The Standard package is $450 and adds cover design, print and digital files, and ISBN assistance. The Premium package is $1,299 and includes five illustrations plus 30 days of support.
                    </p>
                </div>

                <div class="writing-stage-card">
                    <h3 class="h5 fw-bold text-dark mb-1">Do authors keep 100% of their rights and royalties?</h3>
                    <p>
                        Yes. You retain full ownership of your book, manuscript, and copyright. American Author Hub charges only for the services you select and takes no percentage of the author royalties paid to you by Amazon KDP, IngramSpark, or other retailers.
                    </p>
                </div>

                <div class="writing-stage-card">
                    <h3 class="h5 fw-bold text-dark mb-1">Can I work with you if I only have a book idea?</h3>
                    <p>
                        Yes. A rough outline, voice notes, or a conversation can be the starting point for our <a href="{{ url('/service/ghostwriting') }}">book ghostwriting services</a>. Your writer shapes an outline from your interviews and drafts chapters for your review in your voice.
                    </p>
                </div>

                <div class="writing-stage-card">
                    <h3 class="h5 fw-bold text-dark mb-1">Do I need book editing, proofreading, or both?</h3>
                    <p>
                        <a href="{{ url('/service/book-editing') }}">Book editing</a> helps when you are still improving chapter structure, pacing, clarity, or sentence flow. <a href="{{ url('/service/proofreading') }}">Proofreading</a> comes after revisions as a final pass for spelling, punctuation, grammar, and consistency before release.
                    </p>
                </div>
            </div>

            <div class="text-center mt-2">
                <a href="{{ route('faqs') }}" class="btn-brand-outline me-2">View All FAQs</a>
                <a href="{{ route('chat') }}" class="btn-red-pill">Ask About My Book</a>
            </div>
        </div>
    </section>

    <!-- Call To Action Banner -->
    @include('layouts.cta')

    <!-- Contact Form Section -->
    @include('layouts.contact')

@endsection