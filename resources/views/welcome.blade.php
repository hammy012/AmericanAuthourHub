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
                        USA'S #1 BOOK WRITING & PUBLISHING AGENCY
                    </span>
                    <h1 class="hero-title mb-3 animate-hero animate-fade-up delay-100" style="font-size: clamp(2rem, 3.3vw, 2.75rem) !important; line-height: 1.2 !important;">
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

            <!-- 4 Writing Stages Grid -->
            <div class="row g-4 mb-5" data-aos="fade-up" data-aos-delay="50">
                <div class="col-md-6">
                    <div class="feature-box-card h-100">
                        <h5 class="fw-bold text-dark mb-2">I have an idea and need help writing it.</h5>
                        <p class="text-muted small mb-0" style="line-height: 1.7;">
                            Bring your notes, recordings, or the story you keep telling people you’ll write someday. Our
                            <a href="{{ url('/service/ghostwriting') }}" class="text-danger fw-semibold">book ghostwriting services</a>
                            start with a conversation about what belongs in your book and who you’re writing it for. Planning a short digital guide? Explore
                            <a href="{{ url('/service/e-book-writing') }}" class="text-danger fw-semibold">eBook writing</a>.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="feature-box-card h-100">
                        <h5 class="fw-bold text-dark mb-2">I’ve written a draft and want another set of eyes.</h5>
                        <p class="text-muted small mb-0" style="line-height: 1.7;">
                            An editor can help you spot the chapter that starts too late or the argument that needs a better example. Explore
                            <a href="{{ url('/service/book-editing') }}" class="text-danger fw-semibold">book editing</a>
                            for work on the writing itself, or choose
                            <a href="{{ url('/service/proofreading') }}" class="text-danger fw-semibold">proofreading</a>
                            for a final check before release.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="feature-box-card h-100">
                        <h5 class="fw-bold text-dark mb-2">My manuscript is ready. I want to publish.</h5>
                        <p class="text-muted small mb-0" style="line-height: 1.7;">
                            Give your book a <a href="{{ url('/service/book-cover') }}" class="text-danger fw-semibold">custom cover</a>, prepare the
                            <a href="{{ url('/service/book-formatting') }}" class="text-danger fw-semibold">interior for print and eBook</a>,
                            and get help setting up your
                            <a href="{{ url('/service/publishing') }}" class="text-danger fw-semibold">retail listings</a>.
                            If you need copies for an event, explore
                            <a href="{{ url('/service/book-printing') }}" class="text-danger fw-semibold">book printing</a>.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="feature-box-card h-100">
                        <h5 class="fw-bold text-dark mb-2">My book is out. I want to reach more readers.</h5>
                        <p class="text-muted small mb-0" style="line-height: 1.7;">
                            Introduce your work through an
                            <a href="{{ url('/service/author-website') }}" class="text-danger fw-semibold">author website</a>,
                            a <a href="{{ url('/service/book-video-trailer') }}" class="text-danger fw-semibold">book trailer</a>,
                            or a <a href="{{ url('/service/book-promotion') }}" class="text-danger fw-semibold">book promotion campaign</a>.
                            An <a href="{{ url('/service/audio-book') }}" class="text-danger fw-semibold">audiobook edition</a>
                            gives readers another way to spend time with your story.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Dynamic Services Slick Slider -->
            <div class="row" data-aos="fade-up" data-aos-delay="100">
                <div class="col-12">
                    <div class="what-we-slider">
                        @foreach ($services as $service)
                            <div class="px-2 pb-2">
                                <div class="feature-box-card">
                                    <div>
                                        <div class="feature-icon-red">
                                            @if ($service->icon_image)
                                                <img src="{{ asset($service->icon_image) }}" alt="{{ $service->title }}">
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
                                            Learn More <i class="fa-solid fa-arrow-right small"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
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

    <!-- Featured Books Carousel -->
    @include('layouts.creative')

    <!-- PRICING -->
    @include('layouts.pricing')

    <!-- Author Testimonials -->
    @include('layouts.reviews')

    <!-- Call To Action Banner -->
    @include('layouts.cta')

    <!-- Contact Form Section -->
    @include('layouts.contact')

@endsection