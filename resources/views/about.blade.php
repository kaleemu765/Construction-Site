@extends('main')
@section('content')
    <!-- rts banner area strart -->
    <div>
        <div class="about-breadcrumb-custom position-relative bg_image overflow-hidden"
            style="background-image: url('{{ asset('assets/img/banner/about-us.webp') }}');">
            <div class="overlay"></div>
            <div
                class="breadcrumb-content position-relative d-flex flex-column align-items-center justify-content-center text-center">
                <h1 class="title text-white mb-3">
                    Dedicated to Building Dreams, Crafting Quality, and Shaping the Future of Construction
                </h1>
                <p class="text-white mb-0">
                    Explore our history, our core values, and the dedicated team of professionals behind our most successful
                    and innovative construction projects.
                </p>
                <div class="breadcrumb-nav-pill d-inline-flex align-items-center bg-white justify-content-center">
                    <a href="{{ route('home') }}">HOME</a>
                    <span class="dot">&bull;</span>
                    <span class="current">ABOUT US</span>
                </div>
            </div>
        </div>
    </div>
    <!-- rts banner area end -->

    <!-- about us area start -->
    <div class="about-us-area-five rts-section-gap" style="background-color: #F4F1ED;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="about-wrapper-area-five">
                        <div class="about-left-wrapper">
                            <span class="pre"
                                style="color: #141414ff; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; font-size: 14px; margin-bottom: 10px; display: block;">OUR
                                COMMITMENT TO COMMUNITY</span>
                            <h2 class="title">We're focused on achieving your
                                project vision and business</h2>
                            <p class="disc">
                                Elever Construction is a leading builder dedicated to transforming architectural visions
                                into structural realities. With over two decades of excellence, we specialize in delivering
                                premium residential, commercial, and industrial construction projects that prioritize
                                sustainability, safety, and modern innovation.
                            </p>
                            <div class="button-wrapper d-flex mt--30 gap-4">
                                <a href="{{ route('contact') }}" class="rts-btn btn-primary">Contact Us</a>
                                <a href="tel:{{ config('contact.number') }}" class="rts-btn btn-primary-alta">Call Now</a>
                            </div>
                        </div>
                        <div class="right-thumbnail">
                            <img src="{{ asset('assets/img/about-us-page/about-1.webp') }}" alt="about elever" class="rounded shadow">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- about us area end -->

    <!-- why choose us area start -->
    <div class="why-choose-us-area rts-section-gap in-about-page">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-12 order-2 order-lg-1 pr--60 pr_md--0 pr_sm--0 mt-5 mt-lg-0">
                    <div class="reveal-item overflow-hidden aos-init">
                        <div class="reveal-animation reveal-end reveal-primary aos aos-init" data-aos="reveal-end">
                        </div>
                        <img src="{{ asset('assets/img/about-us-page/about-2.webp') }}" alt="how we work" class="rounded shadow">
                    </div>
                </div>
                <div class="col-lg-6 col-12 order-1 order-lg-2">
                    <div class="how-we-works-wrappers">
                        <div class="title-wrapper-left mb--50">
                            <span class="pre">How We Works</span>
                            <h2 class="title" s>
                                How To Work With Elever <br>
                                Construction Builder
                            </h2>
                        </div>
                        <div class="single-choose-us-one">
                            <div class="icon" style="background: var(--color-primary);">
                                <img src="{{ asset('assets/img/icons/building-construction.webp') }}" alt="service"
                                    style="filter: brightness(0) invert(1); width: 50px;">
                            </div>
                            <div class="info-wrapper pl--20">
                                <h5 class="title">Consultation & Planning</h5>
                                <p class="disc text-white">We begin with a thorough consultation to understand your vision, budget, and
                                    project goals. Our team develops a tailored roadmap.</p>
                            </div>
                        </div>
                        <div class="single-choose-us-one mt--30">
                            <div class="icon" style="background: var(--color-primary);">
                                <img src="{{ asset('assets/img/icons/building-construction.webp') }}" alt="service"
                                    style="filter: brightness(0) invert(1); width: 50px;">
                            </div>
                            <div class="info-wrapper pl--20">
                                <h5 class="title">Design & Engineering</h5>
                                <p class="disc text-white">Our architects and engineers craft precise blueprints and 3D models,
                                    ensuring every structural detail is optimized and safe.</p>
                            </div>
                        </div>
                        <div class="single-choose-us-one mt--30">
                            <div class="icon" display style="background: var(--color-primary);">
                                <img src="{{ asset('assets/img/icons/building-construction.webp') }}" alt="service"
                                    style="filter: brightness(0) invert(1); width: 50px;">
                            </div>
                            <div class="info-wrapper pl--20">
                                <h5 class="title">Construction & Delivery</h5>
                                <p class="disc text-white">We execute the build with rigorous quality control, providing regular
                                    updates until your turnkey project is ready.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- why choose us area end -->

    <!-- about area start -->
    <div class="about-three-area" style="margin-top: 120px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-12 mt_md--25 mt_sm--30">
                    <div class="about-area-right-3" style="margin-left: 0;">
                        <h2 class="title">Building the Future with Excellence</h2>
                        <p class="disc">
                            At Elever Construction, we build spaces that enhance life. From modern infrastructure and
                            innovative commercial complexes to premium homes, our focus is on quality, durability, and
                            design excellence. Every project reflects our commitment to elevating standards, ensuring
                            timeless value for our clients and communities. We don’t just construct buildings; we craft
                            lasting environments that shape the future.
                        </p>
                        <p class="disc mb--40">
                            At Elever, we blend modern design with solid engineering to create spaces that are beautiful,
                            functional, and built to last. From planning to completion, our focus is on excellence, on-time
                            delivery, and complete client satisfaction. We build with care, precision, and integrity—because
                            we believe great construction creates lasting value.
                        </p>

                        <!-- Elegant Check List -->
                        <div class="row mb--30">
                            <div class="col-sm-6 mb--15">
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-circle-check"
                                        style="color: var(--color-primary); font-size: 18px; margin-right: 10px;"></i>
                                    <span style="font-weight: 600; color: #141416; font-size: 15px;">Quality
                                        Craftsmanship</span>
                                </div>
                            </div>
                            <div class="col-sm-6 mb--15">
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-circle-check"
                                        style="color: var(--color-primary); font-size: 18px; margin-right: 10px;"></i>
                                    <span style="font-weight: 600; color: #141416; font-size: 15px;">On-Time Delivery</span>
                                </div>
                            </div>
                            <div class="col-sm-6 mb--15">
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-circle-check"
                                        style="color: var(--color-primary); font-size: 18px; margin-right: 10px;"></i>
                                    <span style="font-weight: 600; color: #141416; font-size: 15px;">Innovative
                                        Solutions</span>
                                </div>
                            </div>
                            <div class="col-sm-6 mb--15">
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-circle-check"
                                        style="color: var(--color-primary); font-size: 18px; margin-right: 10px;"></i>
                                    <span style="font-weight: 600; color: #141416; font-size: 15px;">Elite Safety
                                        Standards</span>
                                </div>
                            </div>
                        </div>

                        <div class="button-wrapper d-flex mt--30 gap-4">
                            <a href="{{ route('contact') }}" class="rts-btn btn-primary rounded-5">Contact Us</a>
                            <a href="tel:{{ config('contact.number') }}" class="rts-btn btn-primary-alta rounded-5">Call
                                Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12 mt-5 mt-lg-0">
                    <div class="thumbnail-about-three">
                        <div class="reveal-item overflow-hidden aos-init">
                            <div class="reveal-animation reveal-end reveal-primary aos aos-init" data-aos="reveal-end">
                            </div>
                            <img src="{{ asset('assets/img/about-us-page/about-3.webp') }}" alt="Elever Construction Mission"
                                class="rounded shadow">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- about area end -->

    <!-- rts testimonials area start -->
    <div class="testimonials-area-three testimonial-custom">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="swiper mySwiper-testimonails-3" dir="ltr">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div
                                    class="single-testimonials-wrapper-three testimonial-card-custom bg_white rounded shadow-sm border text-center">
                                    <div class="quote-icon">
                                        <i class="fa-solid fa-quote-right"></i>
                                    </div>
                                    <h3 class="title">"We couldn't be more thrilled with the experience and results from
                                        Elever."</h3>
                                    <p class="disc">
                                        The attention to detail in the craftsmanship exceeded our expectations, transforming
                                        our commercial space into exactly what we had envisioned. Their team created a plan
                                        that fit our vision perfectly, staying within budget and on schedule.
                                    </p>
                                    <div class="user-details d-flex align-items-center justify-content-center">
                                        <div
                                            class="testimonial-avatar text-white rounded-circle d-flex align-items-center justify-content-center">
                                            MA
                                        </div>
                                        <div class="text-left">
                                            <h5 class="name mb-0">Muhammad Ahmad</h5>
                                            <span class="degic">Client</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div
                                    class="single-testimonials-wrapper-three testimonial-card-custom bg_white rounded shadow-sm border text-center">
                                    <div class="quote-icon">
                                        <i class="fa-solid fa-quote-right"></i>
                                    </div>
                                    <h3 class="title">"Outstanding commitment to safety and high-end residential finishing."
                                    </h3>
                                    <p class="disc">
                                        Working with Elever Construction on our luxury villa was a fantastic experience.
                                        Their project managers kept us updated daily, and the onsite safety standards were
                                        the highest I've seen in the industry.
                                    </p>
                                    <div class="user-details d-flex align-items-center justify-content-center">
                                        <div
                                            class="testimonial-avatar text-white rounded-circle d-flex align-items-center justify-content-center">
                                            FK
                                        </div>
                                        <div class="text-left">
                                            <h5 class="name mb-0">Fatima Khalid</h5>
                                            <span class="degic">Client</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div
                                    class="single-testimonials-wrapper-three testimonial-card-custom bg_white rounded shadow-sm border text-center">
                                    <div class="quote-icon">
                                        <i class="fa-solid fa-quote-right"></i>
                                    </div>
                                    <h3 class="title">"Exceptional quality and timely delivery of our retail showroom."</h3>
                                    <p class="disc">
                                        I am highly impressed with their dedication to finishing details and strict adherence to structural safety. They completed our commercial project on time without any compromises.
                                    </p>
                                    <div class="user-details d-flex align-items-center justify-content-center">
                                        <div
                                            class="testimonial-avatar text-white rounded-circle d-flex align-items-center justify-content-center">
                                            ZY
                                        </div>
                                        <div class="text-left">
                                            <h5 class="name mb-0">Zainab Yousaf</h5>
                                            <span class="degic">Client</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div
                                    class="single-testimonials-wrapper-three testimonial-card-custom bg_white rounded shadow-sm border text-center">
                                    <div class="quote-icon">
                                        <i class="fa-solid fa-quote-right"></i>
                                    </div>
                                    <h3 class="title">"Highly professional team with transparent cost-estimates."</h3>
                                    <p class="disc">
                                        Elever Construction provided a detailed estimate and kept us in the loop throughout. Their value engineering saved us costs while maintaining top-notch build quality.
                                    </p>
                                    <div class="user-details d-flex align-items-center justify-content-center">
                                        <div
                                            class="testimonial-avatar text-white rounded-circle d-flex align-items-center justify-content-center">
                                            KA
                                        </div>
                                        <div class="text-left">
                                            <h5 class="name mb-0">Kamran Akmal</h5>
                                            <span class="degic">Client</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div
                                    class="single-testimonials-wrapper-three testimonial-card-custom bg_white rounded shadow-sm border text-center">
                                    <div class="quote-icon">
                                        <i class="fa-solid fa-quote-right"></i>
                                    </div>
                                    <h3 class="title">"Superb craftsmanship and attention to structural integrity."</h3>
                                    <p class="disc">
                                        From foundation to the finishing touches, the engineering team showcased great expertise. Our healthcare clinic renovation was executed seamlessly and professionally.
                                    </p>
                                    <div class="user-details d-flex align-items-center justify-content-center">
                                        <div
                                            class="testimonial-avatar text-white rounded-circle d-flex align-items-center justify-content-center">
                                            TM
                                        </div>
                                        <div class="text-left">
                                            <h5 class="name mb-0">Dr. Tariq Mahmood</h5>
                                            <span class="degic">Client</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-button-next"><i class="fas fa-chevron-right"></i></div>
        <div class="swiper-button-prev"><i class="fas fa-chevron-left"></i></div>
    </div>
    <!-- rts testimonials area end -->

    @include('components.cta')
@endsection