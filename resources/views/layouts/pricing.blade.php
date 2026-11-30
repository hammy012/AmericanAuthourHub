@php
    $packagesConfig = config('packages');
    $basicPkg = $packagesConfig['basic'];
    $standardPkg = $packagesConfig['standard'];
    $premiumPkg = $packagesConfig['premium'];
    $basicSavings = $basicPkg['discount'] - $basicPkg['price'];
@endphp

<section id="pricing" class="pricing-section position-relative py-5 bg-light-gradient">
    <div class="container position-relative" style="z-index: 2;">

        <!-- Section Header -->
        <div class="pricing-header text-center mb-5" data-aos="fade-up">
            <span class="pricing-top-badge mb-2">
                <i class="fa-solid fa-tags me-1 text-warning"></i> BEST PUBLISHING RATES
            </span>
            <h2 class="fw-extrabold mt-2 mb-2">
                Compare <span class="gradient-text">self-publishing packages</span>
            </h2>
            <p class="pricing-subtitle text-muted mx-auto mb-0">
                You retain ownership of your book. American Author Hub charges for the services you choose and takes no share of the royalties your retailers or distributors pay you.
            </p>
        </div>

        <!-- Pricing Cards Grid -->
        <div class="row g-4 align-items-stretch justify-content-center">

            <!-- BASIC PACKAGE -->
            <div class="col-lg-4 col-md-6 mb-4 mb-lg-0" data-aos="fade-up" data-aos-delay="100">
                <div class="premium-pricing-card h-100 d-flex flex-column">
                    <div class="card-accent-line bg-red"></div>
                    <div class="card-discount-badge">Save ${{ number_format($basicSavings) }}</div>

                    <div class="plan-header-block mb-3">
                        <span class="plan-subtitle text-uppercase text-brand-red">Essential</span>
                        <h3 class="plan-title text-navy">{{ $basicPkg['name'] }}</h3>
                        <p class="plan-desc text-muted mb-0">For authors with a manuscript who need editing, proofreading, formatting, and help setting up their publishing account. Includes seven days of support.
                        </p>
                    </div>

                    <div class="price-container mb-3">
                        <span class="old-price">${{ number_format($basicPkg['discount']) }}</span>
                        <div class="d-flex align-items-baseline text-navy mt-1">
                            <span class="currency">$</span>
                            <span class="price-val">{{ number_format($basicPkg['price']) }}</span>
                            <span class="period">/ package</span>
                        </div>
                        <div class="mt-2">
                            <span class="price-badge-sub basic-sub">
                                <i class="fa-solid fa-credit-card"></i> One-Time Payment
                            </span>
                        </div>
                    </div>

                    <div class="plan-divider mb-3"></div>

                    <ul class="feature-checklist mb-4">
                        <li><i class="fa-solid fa-circle-check check-red"></i> <span>Publishing</span></li>
                        <li><i class="fa-solid fa-circle-check check-red"></i> <span>Formatting</span></li>
                        <li><i class="fa-solid fa-circle-check check-red"></i> <span>Editing</span></li>
                        <li><i class="fa-solid fa-circle-check check-red"></i> <span>Proofreading</span></li>
                        <li><i class="fa-solid fa-circle-check check-red"></i> <span>Account Setup Assistance</span>
                        </li>
                        <li><i class="fa-solid fa-circle-check check-red"></i> <span>100% Royalties</span></li>
                        <li><i class="fa-solid fa-circle-check check-red"></i> <span>Publish on Barnes & Noble, Amazon,
                                Walmart and globally 40+ other platforms</span></li>
                        <li><i class="fa-solid fa-circle-check check-red"></i> <span>7 Days Support</span></li>
                    </ul>

                    <div class="btn-container mt-auto">
                        <a href="{{ route('payment.checkout', 'basic') }}" class="pricing-action-btn btn-outline-brand">
                            Get Started Now <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- STANDARD PACKAGE (FEATURED) -->
            <div class="col-lg-4 col-md-6 mb-4 mb-lg-0" data-aos="fade-up" data-aos-delay="200">
                <div class="premium-pricing-card featured-card h-100 d-flex flex-column">
                    <div class="card-accent-line bg-gradient-brand"></div>
                    <div class="popular-pill">
                        <i class="fa-solid fa-fire me-1"></i> MOST POPULAR
                    </div>

                    <div class="plan-header-block mb-3">
                        <span class="plan-subtitle text-uppercase text-brand-red">Recommended</span>
                        <h3 class="plan-title text-navy">Standard Package</h3>
                        <p class="plan-desc text-muted mb-0">For authors preparing an eBook and paperback together. Includes front and back cover design, print and digital files, category and keyword selection, ISBN assistance if required, and 14 days of support.</p>
                    </div>

                    <div class="price-container mb-3">
                        <span class="old-price">$899</span>
                        <div class="d-flex align-items-baseline text-navy mt-1">
                            <span class="currency">$</span>
                            <span class="price-val text-brand-red">450</span>
                            <span class="period">/ package</span>
                        </div>
                        <div class="mt-2">
                            <span class="price-badge-sub standard-sub">
                                <i class="fa-solid fa-star text-warning"></i> Bestseller Launch Choice
                            </span>
                        </div>
                    </div>

                    <div class="plan-divider mb-3"></div>

                    <ul class="feature-checklist mb-4">
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>Publishing</span></li>
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>Formatting</span></li>
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>Editing</span></li>
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>Proofreading</span></li>
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>Account Setup Assistance</span>
                        </li>
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>Metadata Optimization</span></li>
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>Category & Keyword
                                Selection</span></li>
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>Front & Back Cover Design</span>
                        </li>
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>ISBN Assistance (if
                                required)</span></li>
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>Print-Ready and Digital
                                Files</span></li>
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>Unlimited Revisions During the
                                Design Phase</span></li>
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>100% Royalties</span></li>
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>Global Distribution Setup</span>
                        </li>
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>eBook & Paperback
                                Publishing</span></li>
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>Publish on Barnes & Noble,
                                Amazon, Walmart and globally 40+ other platforms</span></li>
                        <li><i class="fa-solid fa-circle-check check-brand"></i> <span>14 Days Support</span></li>
                    </ul>

                    <div class="btn-container mt-auto">
                        <a href="{{ route('payment.checkout', 'standard') }}" class="pricing-action-btn btn-brand-solid">
                            Claim Offer Now <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- PREMIUM PACKAGE -->
            <div class="col-lg-4 col-md-6 mb-4 mb-lg-0" data-aos="fade-up" data-aos-delay="300">
                <div class="premium-pricing-card h-100 d-flex flex-column">
                    <div class="card-accent-line bg-navy"></div>
                    <div class="card-discount-badge best-value-badge">Best Value</div>

                    <div class="plan-header-block mb-3">
                        <span class="plan-subtitle text-uppercase text-navy">VIP Suite</span>
                        <h3 class="plan-title text-navy">Premium Package</h3>
                        <p class="plan-desc text-muted mb-0">For authors planning an illustrated release. Includes five illustrations, eBook and paperback setup, help with listing details and distribution, and 30 days of support. Ask your advisor to confirm the writing and promotional work included for your particular book.</p>
                    </div>

                    <div class="price-container mb-3">
                        <span class="old-price">$2,599</span>
                        <div class="d-flex align-items-baseline text-navy mt-1">
                            <span class="currency">$</span>
                            <span class="price-val">1,299</span>
                            <span class="period">/ package</span>
                        </div>
                        <div class="mt-2">
                            <span class="price-badge-sub premium-sub">
                                <i class="fa-solid fa-gem text-primary"></i> Ghostwriting & Full Suite
                            </span>
                        </div>
                    </div>

                    <div class="plan-divider mb-3"></div>

                    <ul class="feature-checklist mb-4">
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>Publishing</span></li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>Formatting</span></li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>Editing</span></li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>Proofreading</span></li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>Account Setup Assistance</span>
                        </li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>100% Royalties</span></li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>5 High Quality
                                Illustrations</span></li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>Metadata Optimization</span></li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>Category & Keyword
                                Selection</span></li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>ISBN Assistance (if
                                required)</span></li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>Global Distribution Setup</span>
                        </li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>eBook & Paperback Publishing
                                Configuration</span></li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>eBook & Paperback
                                Publishing</span></li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>Unlimited Revisions During the
                                Design Phase</span></li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>100% Royalties</span></li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>Publish on Barnes & Noble, Amazon,
                                Walmart and globally 40+ other platforms</span></li>
                        <li><i class="fa-solid fa-circle-check check-navy"></i> <span>30 Days Support</span></li>
                    </ul>

                    <div class="btn-container mt-auto">
                        <a href="{{ route('payment.checkout', 'premium') }}" class="pricing-action-btn btn-outline-brand">
                            Get Started Now <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Custom Quote Help -->
        <div class="text-center mt-4" data-aos="fade-up">
            <p class="text-muted small">
                Need a custom publishing plan for a specific word count?
                <a href="{{ route('contact-us') }}"
                    class="text-brand-red fw-bold text-decoration-underline ms-1">Consult with our publishing team <i
                        class="fa-solid fa-arrow-right small ms-1"></i></a>
            </p>
        </div>

    </div>
</section>

<style>
    .pricing-section {
        padding: 55px 0 60px;
        background: radial-gradient(100% 100% at 50% 0%, #ffffff 0%, #f6f8fb 100%);
    }

    .pricing-header h2 {
        color: #002768;
        font-size: 32px;
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    .pricing-subtitle {
        max-width: 580px;
        font-size: 14.5px;
        line-height: 1.5;
    }

    .pricing-top-badge {
        display: inline-flex;
        align-items: center;
        background: rgba(159, 11, 7, 0.08);
        color: #9F0B07;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.2px;
        padding: 5px 14px;
        border-radius: 20px;
        border: 1px solid rgba(159, 11, 7, 0.12);
    }

    .gradient-text {
        background: linear-gradient(135deg, #9F0B07 0%, #002768 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Premium Pricing Card Design */
    .premium-pricing-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid rgba(0, 39, 104, 0.08);
        position: relative;
        padding: 26px 24px;
        transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        overflow: hidden;
    }

    .premium-pricing-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 38px rgba(0, 39, 104, 0.07);
        border-color: rgba(0, 39, 104, 0.15);
    }

    /* Accent top lines */
    .card-accent-line {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
    }

    .card-accent-line.bg-red {
        background: #9F0B07;
    }

    .card-accent-line.bg-navy {
        background: #002768;
    }

    .card-accent-line.bg-gradient-brand {
        background: linear-gradient(90deg, #9F0B07 0%, #002768 100%);
    }

    /* Featured Card Styling */
    .premium-pricing-card.featured-card {
        border: 1.5px solid rgba(159, 11, 7, 0.25);
        box-shadow: 0 8px 30px rgba(159, 11, 7, 0.07);
        transform: scale(1.02);
    }

    .premium-pricing-card.featured-card:hover {
        transform: scale(1.03) translateY(-6px);
        box-shadow: 0 18px 45px rgba(159, 11, 7, 0.12);
        border-color: #9F0B07;
    }

    .popular-pill {
        position: absolute;
        top: 15px;
        right: 18px;
        background: linear-gradient(135deg, #9F0B07 0%, #d91b15 100%);
        color: #ffffff;
        font-size: 9.5px;
        font-weight: 800;
        letter-spacing: 0.8px;
        padding: 4px 14px;
        border-radius: 20px;
        box-shadow: 0 3px 10px rgba(159, 11, 7, 0.3);
    }

    .card-discount-badge {
        position: absolute;
        top: 15px;
        right: 18px;
        background: rgba(159, 11, 7, 0.08);
        color: #9F0B07;
        font-size: 10px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 6px;
        border: 1px solid rgba(159, 11, 7, 0.12);
    }

    .card-discount-badge.best-value-badge {
        background: rgba(0, 39, 104, 0.08);
        color: #002768;
        border-color: rgba(0, 39, 104, 0.12);
    }

    .plan-header-block {
        margin-top: 10px;
    }

    .plan-subtitle {
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 1px;
        display: block;
        margin-bottom: 4px;
    }

    .plan-title {
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -0.3px;
    }

    .plan-desc {
        font-size: 13px;
        line-height: 1.4;
    }

    /* Price styling */
    .price-container {
        position: relative;
    }

    .old-price {
        font-size: 14px;
        font-weight: 600;
        color: #94a3b8;
        text-decoration: line-through;
    }

    .currency {
        font-size: 20px;
        font-weight: 700;
        align-self: flex-start;
        margin-top: 2px;
    }

    .price-val {
        font-size: 38px;
        font-weight: 900;
        line-height: 1;
        letter-spacing: -1px;
    }

    .period {
        font-size: 12px;
        color: #64748b;
        font-weight: 500;
        margin-left: 4px;
    }

    /* Premium Pill Badges for price subnotes - No Emojis */
    .price-badge-sub {
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .price-badge-sub.basic-sub {
        background: rgba(25, 135, 84, 0.08);
        color: #198754;
        border: 1px solid rgba(25, 135, 84, 0.15);
    }

    .price-badge-sub.standard-sub {
        background: rgba(253, 126, 20, 0.08);
        color: #fd7e14;
        border: 1px solid rgba(253, 126, 20, 0.15);
    }

    .price-badge-sub.premium-sub {
        background: rgba(0, 39, 104, 0.08);
        color: #002768;
        border: 1px solid rgba(0, 39, 104, 0.15);
    }

    .plan-divider {
        height: 1px;
        background: #f1f5f9;
    }

    /* Checklist block */
    .feature-checklist {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .feature-checklist li {
        padding: 5px 0;
        color: #334155;
        font-size: 13px;
        display: flex;
        align-items: flex-start;
        line-height: 1.4;
    }

    .feature-checklist li i {
        margin-top: 3px;
        margin-right: 10px;
        font-size: 14px;
        flex-shrink: 0;
    }

    .feature-checklist li span {
        display: block;
    }

    .check-red {
        color: #9F0B07;
    }

    .check-brand {
        color: #9F0B07;
    }

    .check-navy {
        color: #002768;
    }

    /* Action Buttons */
    .pricing-action-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 12px 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-outline-brand {
        background: #ffffff;
        color: #002768;
        border: 1.5px solid #cbd5e1;
    }

    .btn-outline-brand:hover {
        background: #002768;
        color: #ffffff;
        border-color: #002768;
        box-shadow: 0 4px 15px rgba(0, 39, 104, 0.15);
    }

    .btn-brand-solid {
        background: #9F0B07;
        color: #ffffff;
        border: none;
        box-shadow: 0 4px 15px rgba(159, 11, 7, 0.35);
    }

    .btn-brand-solid:hover {
        background: #002768;
        color: #ffffff;
        box-shadow: 0 6px 20px rgba(0, 39, 104, 0.25);
    }

    /* Trust badge styles */
    .trust-badge-strip {
        background: #ffffff;
    }

    .border-end-md {
        border-right: 1px solid #f1f5f9;
    }

    .text-navy {
        color: #002768 !important;
    }

    .fw-extrabold {
        font-weight: 900;
    }

    @media (max-width: 991px) {
        .premium-pricing-card.featured-card {
            transform: none;
        }

        .premium-pricing-card.featured-card:hover {
            transform: translateY(-6px);
        }

        .border-end-md {
            border-right: none;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 12px;
        }
    }

    @media (max-width: 767px) {
        .pricing-header h2 {
            font-size: 26px;
        }

        .pricing-section {
            padding: 40px 0;
        }
    }
</style>