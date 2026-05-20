@extends('main')
@section('content')
    <div class="banner-two-main-wrapper">
        <!-- banner area start -->
        <div class="banner-area-start bg_banner-bg-area rts-section-gap bg_image"
            style="background-image: url('{{ asset('assets/img/slider/banner.webp') }}');">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div
                            class="banner-two-inner d-flex flex-column align-items-center justify-content-center text-center h-100">
                            <span>Building The Better Future</span>
                            <h1 class="title">Redefining Quality in Every <br>
                                Brick and Beam</h1>
                            <p class="disc">
                                We provide a range of services including residential and commercial
                                construction,
                                renovations, project management, and custom builds.
                            </p>
                            <div class="button-wrapper justify-content-center">
                                <a href="tel:{{ config('contact.number') }}" class="rts-btn btn-primary">Call Now
                                </a>
                                <a href="{{ route('contact') }}" class="rts-btn btn-white">Contact Us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- banner -->

    <!-- about area start -->
    <div class="about-service-main-wrapper rts-section-gap bg_white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 col-12 order-2 order-lg-1 mt-5 mt-lg-0">
                    <div class="thumbnail-main-wrapper-2">
                        <div class="reveal-item overflow-hidden aos-init">
                            <div class="reveal-animation reveal-end reveal-primary aos aos-init" data-aos="reveal-end">
                            </div>
                            <img src="{{ asset('assets/img/home/about-us-section.webp') }}" alt="journey-area">
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-12 order-1 order-lg-2 pl--60 pl_md--0 pl_sm--10 pt_md--30 pt_sm--30">
                    <div class="about-content-area-two">
                        <div class="title-style-two-left">
                            <div class="sub-text">
                                <h2 class="title">About Us</h2>
                            </div>
                            <h2 class="title">A Tradition of Craftsmanship, Innovation, and Client-Centered
                                Solutions in Every Project</h2>
                            <p class="disc">
                                We build multi-family and affordable housing communities, industrial facilities, public
                                and private healthcare facilities, fitness centers and office buildings. We improve the
                                supply chain management process, increase operational efficiencies and build
                                environments that foster creativity.
                            </p>
                            <div class="check-about-main-wrapper">
                                <div class="single-check">
                                    <i class="fa-solid fa-circle-check" style="margin-right: 10px;"></i>
                                    <p>Structural Integrity Verification</p>
                                </div>
                                <div class="single-check">
                                    <i class="fa-solid fa-circle-check" style="margin-right: 10px;"></i>
                                    <p>Energy Efficiency & Sustainability Compliance</p>
                                </div>
                                <div class="single-check">
                                    <i class="fa-solid fa-circle-check" style="margin-right: 10px;"></i>
                                    <p>Precision in Finishing Touches</p>
                                </div>
                            </div>
                            <a href="{{ route('about') }}" class="rts-btn btn-primary">More About Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- about area end -->

    <!-- rts service area start -->
    <div class="service-area-start rts-section-gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="title-style-two-center">
                        <h2 class="title">Why Choose Us</h2>
                        <p class="disc">
                            We combine traditional values of hard work and integrity with modern technology to deliver
                            projects that exceed expectations and endure for generations.
                        </p>
                    </div>
                </div>
            </div>
            <div class="row g-24 mt--40">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-single-wrapper d-flex flex-column h-100">
                        <div class="icon">
                            <img src="{{ asset('assets/img/icons/expertise-and-experience.webp') }}" alt="service"
                                style="width: 50px;">
                        </div>
                        <h5 class="title">Expertise and Experience</h5>
                        <p class="disc">
                            With decades of industry experience, our team of skilled professionals brings in-depth
                            knowledge to every project, ensuring precision and structural integrity.
                        </p>
                        <a href="{{ route('contact') }}" class="rts-btn btn-primary mt-auto">Contact Us</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-single-wrapper d-flex flex-column h-100">
                        <div class="icon">
                            <img src="{{ asset('assets/img/icons/customer-centered-approach.webp') }}" alt="service"
                                style="width: 50px;">
                        </div>
                        <h5 class="title">Customer-Centered Approach</h5>
                        <p class="disc">
                            Your satisfaction is our top priority. From the initial design phase to final handover,
                            we work closely with you to realize your vision perfectly.
                        </p>
                        <a href="{{ route('contact') }}" class="rts-btn btn-primary mt-auto">Contact Us</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="service-single-wrapper d-flex flex-column h-100">
                        <div class="icon">
                            <img src="{{ asset('assets/img/icons/innovative-solutions.webp') }}" alt="service"
                                style="width: 50px;">
                        </div>
                        <h5 class="title">Innovative Solutions</h5>
                        <p class="disc">
                            We stay ahead of industry trends by incorporating the latest BIM technologies and modern
                            sustainable construction techniques for a greener future.
                        </p>
                        <a href="{{ route('contact') }}" class="rts-btn btn-primary mt-auto">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- rts service area end -->

    <!-- project finmished area start -->
    <div class="project-finished-area-start rts-section-gap" style="background-color: black;">
        <div class="container">
            <div class="row mt--45 align-items-center">
                <!-- Left Side: Content -->
                <div class="col-lg-6 col-12">
                    <div class="title-style-two-left">
                        <h2 class="title text-white">Successfully Completed Projects.</h2>
                        <p class="text-white my-4">
                            We take pride in our diverse portfolio of successfully completed projects, ranging from custom
                            residential homes to large-scale commercial developments, all delivered with precision and care.
                        </p>
                    </div>
                    <div class="funfacts-area--two-wrapper">
                        <!-- fun fact 1 -->
                        <div class="single-fun-facts">
                            <div class="start-part">
                                <div class="icon">
                                    <img src="{{ asset('assets/img/icons/projects-completed.webp') }}" alt="portfolio"
                                        style="width: 50px;">
                                </div>
                                <div class="content-wrapper">
                                    <h2 class="counter title text-white"><span class="odometer" data-count="150">00</span>+
                                    </h2>
                                    <span class="deg text-white">Projects Completed</span>
                                </div>
                            </div>
                            <div class="end-part">
                                <p class="text-white">
                                    From luxury villas to industrial complexes, we've delivered over 150 projects with zero
                                    compromise on quality and safety.
                                </p>
                            </div>
                        </div>

                        <!-- fun fact 2 -->
                        <div class="single-fun-facts">
                            <div class="start-part">
                                <div class="icon">
                                    <img src="{{ asset('assets/img/icons/years-of-excellence.webp') }}" alt="portfolio"
                                        style="width: 50px;">
                                </div>
                                <div class="content-wrapper">
                                    <h2 class="counter title text-white"><span class="odometer"
                                            data-count="25">00</span>+
                                    </h2>
                                    <span class="deg text-white">Years of Excellence</span>
                                </div>
                            </div>
                            <div class="end-part">
                                <p class="disc text-white">
                                    Two decades of building trust and creating landmarks that define skylines and enhance
                                    communities across the nation.
                                </p>
                            </div>
                        </div>

                        <!-- fun fact 3 -->
                        <div class="single-fun-facts">
                            <div class="start-part">
                                <div class="icon">
                                    <img src="{{ asset('assets/img/icons/client-satisfaction.webp') }}" alt="portfolio"
                                        style="width: 50px;">
                                </div>
                                <div class="content-wrapper">
                                    <h2 class="counter title text-white"><span class="odometer"
                                            data-count="100">00</span>%
                                    </h2>
                                    <span class="deg text-white">Client Satisfaction</span>
                                </div>
                            </div>
                            <div class="end-part">
                                <p class="disc text-white">
                                    Our commitment to client needs ensures that every project is a collaborative journey
                                    resulting in absolute satisfaction.
                                </p>
                            </div>
                        </div>

                        <!-- fun fact 4 -->
                        <div class="single-fun-facts">
                            <div class="start-part">
                                <div class="icon">
                                    <img src="{{ asset('assets/img/icons/expert-engineers.webp') }}" alt="portfolio"
                                        style="width: 50px;">
                                </div>
                                <div class="content-wrapper">
                                    <h2 class="counter title text-white"><span class="odometer"
                                            data-count="50">00</span>+
                                    </h2>
                                    <span class="deg text-white">Expert Engineers</span>
                                </div>
                            </div>
                            <div class="end-part">
                                <p class="disc text-white">
                                    A dedicated team of licensed professionals bringing innovative solutions to complex
                                    engineering challenges.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Image -->
                <div class="col-lg-6 col-12 pl--25 pl_md--15 pl_sm--15 mt-5 mt-lg-0">
                    <div class="thumbnail-how-works">
                        <div class="reveal-item overflow-hidden aos-init">
                            <div class="reveal-animation reveal-end reveal-primary aos aos-init" data-aos="reveal-end">
                            </div>
                            <img src="{{ asset('assets/img/home/succefully-project.webp') }}" alt="working-process"
                                style="width: 100%; height: auto; max-height: 650px; min-height: 480px; object-fit: cover; border-radius: 8px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- project finmished area end -->

    <!-- rts services area start -->
    <div class="rts-services-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="title-style-two-center">
                        <h2 class="title">Our Services</h2>
                        <p class="disc">
                            From concept to completion, we deliver a comprehensive range of construction services tailored
                            to residential, commercial, and industrial needs.
                        </p>
                    </div>
                </div>
            </div>
            <div class="row g-24 mt--40">
                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <!-- single service card start -->
                    <div class="rts-blog-card-one d-flex flex-column h-100">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/img/services/general-contracting.webp') }}"
                                alt="General Contracting" style="height: 250px; object-fit: cover; width: 100%;">
                        </div>
                        <div class="inner-wrapper d-flex flex-column flex-grow-1">
                            <h5 class="title" style="color: var(--color-title);">General Contracting</h5>
                            <p class="disc flex-grow-1">
                                From site preparation to the final walkthrough, we manage every aspect of the construction
                                process with precision and accountability.
                            </p>
                            <div class="d-flex gap-2 mt-auto">
                                <a href="tel:{{ config('contact.number') }}"
                                    class="rts-btn btn-primary flex-grow-1 text-center"
                                    style="max-width: 100%; min-width: 0; padding: 12px 10px; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 6px;">
                                    Call Now
                                </a>
                                <a href="{{ route('contact') }}" class="rts-btn btn-primary-alta flex-grow-1 text-center"
                                    style="max-width: 100%; min-width: 0; padding: 12px 10px; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 6px;">
                                    Contact Us
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- single service card end -->
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <!-- single service card start -->
                    <div class="rts-blog-card-one d-flex flex-column h-100">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/img/services/residential-construction.webp') }}"
                                alt="Residential Construction" style="height: 250px; object-fit: cover; width: 100%;">
                        </div>
                        <div class="inner-wrapper d-flex flex-column flex-grow-1">
                            <h5 class="title" style="color: var(--color-title);">Residential Construction</h5>
                            <p class="disc flex-grow-1">
                                We build dream homes with a focus on custom design, quality materials, and energy-efficient
                                living spaces for modern families.
                            </p>
                            <div class="d-flex gap-2 mt-auto">
                                <a href="tel:{{ config('contact.number') }}"
                                    class="rts-btn btn-primary flex-grow-1 text-center"
                                    style="max-width: 100%; min-width: 0; padding: 12px 10px; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 6px;">
                                    Call Now
                                </a>
                                <a href="{{ route('contact') }}" class="rts-btn btn-primary-alta flex-grow-1 text-center"
                                    style="max-width: 100%; min-width: 0; padding: 12px 10px; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 6px;">
                                    Contact Us
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- single service card end -->
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <!-- single service card start -->
                    <div class="rts-blog-card-one d-flex flex-column h-100">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/img/services/commercial-developments.webp') }}"
                                alt="Commercial Developments" style="height: 250px; object-fit: cover; width: 100%;">
                        </div>
                        <div class="inner-wrapper d-flex flex-column flex-grow-1">
                            <h5 class="title" style="color: var(--color-title);">Commercial Developments</h5>
                            <p class="disc flex-grow-1">
                                Expertise in constructing retail spaces, office buildings, and industrial facilities that
                                drive
                                business growth and innovation.
                            </p>
                            <div class="d-flex gap-2 mt-auto">
                                <a href="tel:{{ config('contact.number') }}"
                                    class="rts-btn btn-primary flex-grow-1 text-center"
                                    style="max-width: 100%; min-width: 0; padding: 12px 10px; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 6px;">
                                    Call Now
                                </a>
                                <a href="{{ route('contact') }}" class="rts-btn btn-primary-alta flex-grow-1 text-center"
                                    style="max-width: 100%; min-width: 0; padding: 12px 10px; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 6px;">
                                    Contact Us
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- single service card end -->
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center">
                        <a href="{{ route('services') }}"
                            class="rts-btn btn-primary d-inline-flex align-items-center justify-content-center mt-5">View
                            More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- rts services area end -->

    <!-- how we works area starts -->
    <div class="how-we-work-area rts-section-gapTop pb--60 bg_dark">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6 col-12 pr_sm--0 pr_md--0 pr--60 order-2 order-lg-1">
                    <div class="thumbnail-how-works">
                        <div class="reveal-item overflow-hidden aos-init">
                            <div class="reveal-animation reveal-end reveal-primary aos aos-init" data-aos="reveal-end">
                            </div>
                            <img src="{{ asset('assets/img/home/how-we-work.webp') }}" alt="working-process"
                                style="border-radius: 10px;">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12 pr_md--0 pr_sm--0 mb_md--30 mb_sm--30 order-1 order-lg-2">
                    <div class="how-we-work-area-content-wrapper">
                        <div class="title-style-two-left mb--40">
                            <h2 class="title">How We Work</h2>
                            <p class="pre text-white">
                                Our streamlined process ensures transparency, efficiency, and quality at every stage, from
                                the first sketch to the final brick.
                            </p>
                        </div>
                        <div class="single-working-process-area">
                            <div class="icon">
                                <img src="{{ asset('assets/img/icons/experience-quality.webp') }}" alt="process"
                                    style="width: 50px;">
                            </div>
                            <div class="inner-content">
                                <h5 class="title">Experience & Quality</h5>
                                <p class="disc text-white">
                                    We has a reputation for delivering quality products and services. That’s because our
                                    employees work together.
                                </p>
                            </div>
                        </div>
                        <div class="single-working-process-area">
                            <div class="icon">
                                <img src="{{ asset('assets/img/icons/building-construction.webp') }}" alt="process"
                                    style="width: 50px;">
                            </div>
                            <div class="inner-content">
                                <h5 class="title">Building Construction</h5>
                                <p class="disc text-white">
                                    In this phase, we handle all necessary designs, permits, and site preparation. Our
                                    experts coordinate architectural plans, engineering requirements.
                                </p>
                            </div>
                        </div>
                        <div class="single-working-process-area">
                            <div class="icon">
                                <img src="{{ asset('assets/img/icons/customer-centered-approach.webp') }}" alt="process"
                                    style="width: 50px;">
                            </div>
                            <div class="inner-content">
                                <h5 class="title">Post-Construction Support</h5>
                                <p class="disc text-white">
                                    With plans in place, we begin construction, keeping you informed at every milestone.
                                    Our skilled team ensures each phase meets
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- how we works area end -->

    <!-- rts faq area start -->
    <div class="rts-faq-area rts-section-gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="faq-main-wrapper-one">
                        <h2 class="title">Everything you need to know about</h2>
                        <div class="faq-inner-one">
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item active">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            What is the typical timeline for a construction project?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">Typical timelines vary based on project scope.
                                            Residential renovations may take 2-6 months, while large commercial builds can
                                            span 12-24 months. We provide detailed schedules at the start.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                            aria-controls="collapseTwo">
                                            How do you ensure project costs stay within budget?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse"
                                        aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">We employ rigorous cost-estimation and value
                                            engineering. Regular budget reviews and transparent reporting ensure that we
                                            stay on track throughout the construction lifecycle.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            What permits and approvals are needed for my project?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">Our team handles all local permits and zoning
                                            approvals.
                                            We ensure your project complies with all building codes and safety regulations
                                            before and during construction.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseFour"
                                            aria-expanded="false" aria-controls="collapseFour">
                                            What permits and approvals are needed for my project?
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse"
                                        aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">default, until the collapse plugin adds the
                                            appropriate classes that we use
                                            to style each element. These classes control the overall appearance
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFive">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseFive"
                                            aria-expanded="false" aria-controls="collapseFive">
                                            What permits and approvals are needed for my project?
                                        </button>
                                    </h2>
                                    <div id="collapseFive" class="accordion-collapse collapse"
                                        aria-labelledby="headingFive" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">default, until the collapse plugin adds the
                                            appropriate classes that we use
                                            to style each element. These classes control the overall appearance
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="thumbnail-image">
                                <div class="reveal-item overflow-hidden aos-init">
                                    <div class="reveal-animation reveal-end reveal-primary aos aos-init"
                                        data-aos="reveal-end">
                                    </div>
                                    <img src="{{ asset('assets/img/home/everything-you.webp') }}" alt="journey-area">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- rts faq area end -->

    <!-- rts project area start -->
    <div class="rts-project-area rts-section-gapBottom bg-white pt--120">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="title-style-two-center">
                        <h2 class="title">Our Recent Projects</h2>
                        <p class="disc">
                            Showcasing our commitment to engineering excellence and high-quality construction across various
                            sectors including commercial, residential, and industrial developments.
                        </p>
                    </div>
                </div>
            </div>
            <div class="row g-4 mt--35">
                <!-- Project 1 -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="project-single-wrapper overflow-hidden rounded shadow-sm project-card-custom">
                        <div class="thumbnail overflow-hidden">
                            <img src="{{ asset('assets/img/gallery/project-1.webp') }}" alt="project"
                                class="w-100 project-card-img-custom">
                        </div>
                    </div>
                </div>
                <!-- Project 2 -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="project-single-wrapper overflow-hidden rounded shadow-sm project-card-custom">
                        <div class="thumbnail overflow-hidden">
                            <img src="{{ asset('assets/img/gallery/project-2.webp') }}" alt="project"
                                class="w-100 project-card-img-custom">
                        </div>
                    </div>
                </div>
                <!-- Project 3 -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="project-single-wrapper overflow-hidden rounded shadow-sm project-card-custom">
                        <div class="thumbnail overflow-hidden">
                            <img src="{{ asset('assets/img/gallery/project-3.webp') }}" alt="project"
                                class="w-100 project-card-img-custom">
                        </div>
                    </div>
                </div>
                <!-- Project 4 -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="project-single-wrapper overflow-hidden rounded shadow-sm project-card-custom">
                        <div class="thumbnail overflow-hidden">
                            <img src="{{ asset('assets/img/gallery/project-4.webp') }}" alt="project"
                                class="w-100 project-card-img-custom">
                        </div>
                    </div>
                </div>
                <!-- Project 5 -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="project-single-wrapper overflow-hidden rounded shadow-sm project-card-custom">
                        <div class="thumbnail overflow-hidden">
                            <img src="{{ asset('assets/img/gallery/project-5.webp') }}" alt="project"
                                class="w-100 project-card-img-custom">
                        </div>
                    </div>
                </div>
                <!-- Project 6 -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="project-single-wrapper overflow-hidden rounded shadow-sm project-card-custom">
                        <div class="thumbnail overflow-hidden">
                            <img src="{{ asset('assets/img/gallery/project-6.webp') }}" alt="project"
                                class="w-100 project-card-img-custom">
                        </div>
                    </div>
                </div>
                <!-- Project 7 -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="project-single-wrapper overflow-hidden rounded shadow-sm project-card-custom">
                        <div class="thumbnail overflow-hidden">
                            <img src="{{ asset('assets/img/gallery/project-7.webp') }}" alt="project"
                                class="w-100 project-card-img-custom">
                        </div>
                    </div>
                </div>
                <!-- Project 8 -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="project-single-wrapper overflow-hidden rounded shadow-sm project-card-custom">
                        <div class="thumbnail overflow-hidden">
                            <img src="{{ asset('assets/img/gallery/project-8.webp') }}" alt="project"
                                class="w-100 project-card-img-custom">
                        </div>
                    </div>
                </div>
                <!-- Project 9 -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="project-single-wrapper overflow-hidden rounded shadow-sm project-card-custom">
                        <div class="thumbnail overflow-hidden">
                            <img src="{{ asset('assets/img/gallery/project-9.webp') }}" alt="project"
                                class="w-100 project-card-img-custom">
                        </div>
                    </div>
                </div>
                <!-- Project 10 -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="project-single-wrapper overflow-hidden rounded shadow-sm project-card-custom">
                        <div class="thumbnail overflow-hidden">
                            <img src="{{ asset('assets/img/gallery/project-10.webp') }}" alt="project"
                                class="w-100 project-card-img-custom">
                        </div>
                    </div>
                </div>
                <!-- Project 11 -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="project-single-wrapper overflow-hidden rounded shadow-sm project-card-custom">
                        <div class="thumbnail overflow-hidden">
                            <img src="{{ asset('assets/img/gallery/project-11.webp') }}" alt="project"
                                class="w-100 project-card-img-custom">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- rts project area end -->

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
                                    <h3 class="title">"Outstanding commitment to safety and high-end residential
                                        finishing."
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
                                    <h3 class="title">"Exceptional quality and timely delivery of our retail showroom."
                                    </h3>
                                    <p class="disc">
                                        I am highly impressed with their dedication to finishing details and strict
                                        adherence to structural safety. They completed our commercial project on time
                                        without any compromises.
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
                                        Elever Construction provided a detailed estimate and kept us in the loop throughout.
                                        Their value engineering saved us costs while maintaining top-notch build quality.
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
                                        From foundation to the finishing touches, the engineering team showcased great
                                        expertise. Our healthcare clinic renovation was executed seamlessly and
                                        professionally.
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

    <style>
        /* Hide FAQ image on screens 1025px wide and below */
        @media only screen and (max-width: 1025px) {
            .faq-inner-one .thumbnail-image {
                display: none !important;
            }
        }
    </style>
@endsection
