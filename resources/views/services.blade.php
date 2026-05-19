@extends('main')
@section('content')
    <!-- rts banner area strart -->
    <div>
        <div class="about-breadcrumb-custom position-relative bg_image overflow-hidden"
            style="background-image: url('{{ asset('assets/img/banner/our-services.webp') }}');">
            <div class="overlay"></div>
            <div
                class="breadcrumb-content position-relative d-flex flex-column align-items-center justify-content-center text-center">
                <h1 class="title text-white mb-3">
                    Our Specialized Services
                </h1>
                <p class="text-white mb-0">
                    We provide a comprehensive range of construction services tailored to meet the unique needs of our
                    clients.
                </p>
                <div class="breadcrumb-nav-pill d-inline-flex align-items-center bg-white justify-content-center">
                    <a href="{{ route('home') }}">HOME</a>
                    <span class="dot">&bull;</span>
                    <span class="current">OUR SERVICES</span>
                </div>
            </div>
        </div>
    </div>
    <!-- rts banner area end -->

    <!-- services section start -->
    <div class="services-section rts-section-gap">
        <div class="container">
            <div class="row text-center mb--50">
                <div class="col-lg-12">
                    <div class="title-style-two-center">
                        <h2 class="title">Building the Future Together</h2>
                        <p class="disc">
                            We provide a comprehensive range of construction services tailored to meet the unique needs of
                            our clients. From concept to completion, we deliver excellence in every project.
                        </p>
                    </div>
                </div>
            </div>
            <div class="row g-24">
                <!-- Service 1 -->
                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="rts-blog-card-one d-flex flex-column h-100">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/img/services/general-contracting.webp') }}" alt="General Contracting"
                                style="height: 250px; object-fit: cover; width: 100%;">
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
                </div>

                <!-- Service 2 -->
                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="rts-blog-card-one d-flex flex-column h-100">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/img/services/residential-construction.webp') }}" alt="Residential Construction"
                                style="height: 250px; object-fit: cover; width: 100%;">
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
                </div>

                <!-- Service 3 -->
                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="rts-blog-card-one d-flex flex-column h-100">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/img/services/commercial-developments.webp') }}" alt="Commercial Developments"
                                style="height: 250px; object-fit: cover; width: 100%;">
                        </div>
                        <div class="inner-wrapper d-flex flex-column flex-grow-1">
                            <h5 class="title" style="color: var(--color-title);">Commercial Developments</h5>
                            <p class="disc flex-grow-1">
                                Expertise in constructing retail spaces, office buildings, and industrial facilities that
                                drive business growth and innovation.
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
                </div>

                <!-- Service 4 -->
                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="rts-blog-card-one d-flex flex-column h-100">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/img/services/renovations-remodeling.webp') }}" alt="Renovations & Remodeling"
                                style="height: 250px; object-fit: cover; width: 100%;">
                        </div>
                        <div class="inner-wrapper d-flex flex-column flex-grow-1">
                            <h5 class="title" style="color: var(--color-title);">Renovations & Remodeling</h5>
                            <p class="disc flex-grow-1">
                                Transforming existing structures into modern, functional spaces with our expert remodeling
                                and interior renovation services.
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
                </div>

                <!-- Service 5 -->
                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="rts-blog-card-one d-flex flex-column h-100">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/img/services/project-management.webp') }}" alt="Project Management"
                                style="height: 250px; object-fit: cover; width: 100%;">
                        </div>
                        <div class="inner-wrapper d-flex flex-column flex-grow-1">
                            <h5 class="title" style="color: var(--color-title);">Project Management</h5>
                            <p class="disc flex-grow-1">
                                Our dedicated project managers ensure every project is completed on time, within budget, and
                                to the highest quality standards.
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
                </div>

                <!-- Service 6 -->
                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="rts-blog-card-one d-flex flex-column h-100">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/img/services/architectural-design.webp') }}" alt="Architectural Design"
                                style="height: 250px; object-fit: cover; width: 100%;">
                        </div>
                        <div class="inner-wrapper d-flex flex-column flex-grow-1">
                            <h5 class="title" style="color: var(--color-title);">Architectural Design</h5>
                            <p class="disc flex-grow-1">
                                Innovative and functional architectural solutions that blend aesthetic appeal with
                                structural integrity for lasting impact.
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
                </div>

                <!-- Service 7 -->
                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="rts-blog-card-one d-flex flex-column h-100">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/img/services/custom-home-building.webp') }}" alt="Custom Home Building"
                                style="height: 250px; object-fit: cover; width: 100%;">
                        </div>
                        <div class="inner-wrapper d-flex flex-column flex-grow-1">
                            <h5 class="title" style="color: var(--color-title);">Custom Home Building</h5>
                            <p class="disc flex-grow-1">
                                We craft personalized, high-end homes from the ground up, ensuring every detail reflects
                                your unique lifestyle and vision.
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
                </div>

                <!-- Service 8 -->
                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="rts-blog-card-one d-flex flex-column h-100">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/img/services/civil-engineering.webp') }}" alt="Civil Engineering"
                                style="height: 250px; object-fit: cover; width: 100%;">
                        </div>
                        <div class="inner-wrapper d-flex flex-column flex-grow-1">
                            <h5 class="title" style="color: var(--color-title);">Civil Engineering</h5>
                            <p class="disc flex-grow-1">
                                Providing expert infrastructure design and analysis to ensure safe, sustainable, and
                                scalable large-scale developments.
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
                </div>

                <!-- Service 9 -->
                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="rts-blog-card-one d-flex flex-column h-100">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/img/services/green-building-solutions.webp') }}" alt="Green Building Solutions"
                                style="height: 250px; object-fit: cover; width: 100%;">
                        </div>
                        <div class="inner-wrapper d-flex flex-column flex-grow-1">
                            <h5 class="title" style="color: var(--color-title);">Green Building Solutions</h5>
                            <p class="disc flex-grow-1">
                                Implementing eco-friendly materials and energy-efficient systems to reduce environmental
                                impact and lower operating costs.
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
                </div>

                <!-- Service 10 -->
                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="rts-blog-card-one d-flex flex-column h-100">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/img/services/infrastructure-development.webp') }}" alt="Infrastructure Development"
                                style="height: 250px; object-fit: cover; width: 100%;">
                        </div>
                        <div class="inner-wrapper d-flex flex-column flex-grow-1">
                            <h5 class="title" style="color: var(--color-title);">Infrastructure Development</h5>
                            <p class="disc flex-grow-1">
                                Building robust public and private infrastructure, including roads, bridges, and essential
                                utility networks for modern communities.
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
                </div>

                <!-- Service 11 -->
                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="rts-blog-card-one d-flex flex-column h-100">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/img/services/site-preparation-excavation.webp') }}"
                                alt="Site Preparation & Excavation" style="height: 250px; object-fit: cover; width: 100%;">
                        </div>
                        <div class="inner-wrapper d-flex flex-column flex-grow-1">
                            <h5 class="title" style="color: var(--color-title);">Site Preparation & Excavation</h5>
                            <p class="disc flex-grow-1">
                                Professional land clearing, grading, and foundation excavation to ensure a solid and safe
                                start for any construction project.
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
                </div>

                <!-- Service 12 -->
                <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                    <div class="rts-blog-card-one d-flex flex-column h-100">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/img/services/interior-build-outs.webp') }}" alt="Interior Build-Outs"
                                style="height: 250px; object-fit: cover; width: 100%;">
                        </div>
                        <div class="inner-wrapper d-flex flex-column flex-grow-1">
                            <h5 class="title" style="color: var(--color-title);">Interior Build-Outs</h5>
                            <p class="disc flex-grow-1">
                                Tailoring commercial and residential interiors with precise carpentry, drywall, and
                                finishing to match your specific needs.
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
                </div>

            </div>
        </div>
    </div>
    <!-- services section end -->

    @include('components.cta')
@endsection