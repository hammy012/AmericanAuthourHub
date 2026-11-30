@extends('layouts.app')

@section('title', 'Contact a Publishing Advisor | American Author Hub')
@section('meta_description', 'Talk to American Author Hub about a manuscript, a book idea, or an upcoming release. Share your genre, word count, and the publishing help you need.')

@section('content')


    <section class="position-relative hero-bg-ref overflow-hidden d-flex align-items-center"
        style="padding-top: 60px !important; padding-bottom: 60px !important; min-height: 420px;">
        <div class="container py-lg-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="900">
                    <span class="hero-subtitle text-uppercase d-inline-block mb-3">
                        <i class="fa-solid fa-headset me-1 text-brand-red"></i> GET IN TOUCH
                    </span>
                    <h1 class="hero-title mb-3">
                        Talk to a publishing advisor <span class="gradient-text">about your book</span>
                    </h1>
                    <p class="hero-paragraph mb-3" style="max-width: 560px;">
                        Tell us what you’re working on and what you’d like help deciding. If you have a manuscript, include its genre and approximate word count. If you have an idea, a sentence or two about the book you want to write is enough.
                    </p>
                    <p class="hero-paragraph mb-4" style="max-width: 560px;">
                        Already published? Include your book link and tell us whether you’re exploring an audiobook, a new edition, or promotion. If a signing or launch is on the calendar, include the date.
                    </p>
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a href="{{ route('chat') }}" class="btn-red-pill">
                            <i class="fa-solid fa-comments me-1"></i> Start a book inquiry
                        </a>
                        <a href="tel:+13463476046" class="btn-brand-outline">
                            <i class="fa-solid fa-phone me-1"></i> Call Us Now
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center" data-aos="zoom-in" data-aos-duration="1000">
                    <div class="about-image-wrapper">
                        <img src="{{ asset('assets/imgs/contact-hero.png') }}" alt="Contact American Author Hub" class="img-fluid rounded-4">
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('layouts.cta')
    @include('layouts.contact')

@endsection