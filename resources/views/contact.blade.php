@extends('main')
@section('content')
    <!-- rts banner area strart -->
    <div>
        <div class="about-breadcrumb-custom position-relative bg_image overflow-hidden"
            style="background-image: url('{{ asset('assets/img/banner/contact-us.webp') }}');">
            <div class="overlay"></div>
            <div
                class="breadcrumb-content position-relative d-flex flex-column align-items-center justify-content-center text-center">
                <h1 class="title text-white mb-3">
                    Contact Us
                </h1>
                <p class="text-white mb-0">
                    Get in touch with us for your next construction project.
                </p>
                <div class="breadcrumb-nav-pill d-inline-flex align-items-center bg-white justify-content-center">
                    <a href="{{ route('home') }}">HOME</a>
                    <span class="dot">&bull;</span>
                    <span class="current">CONTACT US</span>
                </div>
            </div>
        </div>
    </div>
    <!-- rts banner area end -->

    <!-- rta contact area stsart -->
    <div class="rts-contact-area-page rts-section-gap">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 pr--60 pr_sm--0 mb_sm--30 pr_md--10 pb_md--25 pb_sm--25">
                    <div class="contact-main-wrapper-left">
                        <span>Get In Touch</span>
                        <h3 class="title-main">
                            We are always ready to help you <br> and answer your questions
                        </h3>
                        <p class="disc">
                            Reach out to us to discuss your upcoming project, request a quote, or simply learn more about
                            how we can help build your vision.
                        </p>
                        <div class="row g-24">
                            <div class="col-xl-6 col-lg-12 col-md-6 col-12">
                                <a href="tel:{{ config('contact.number') }}"
                                    class="quick-contact-page-1 d-block text-decoration-none" style="color: inherit;">
                                    <div class="icon">
                                        <i class="fa-solid fa-phone"
                                            style="font-size: 24px; color: var(--color-primary);"></i>
                                    </div>
                                    <h5 class="title">Call Us :</h5>
                                    <p style="color: var(--color-body); word-break: break-all;">
                                        {{ config('contact.number') }}
                                    </p>
                                </a>
                            </div>
                            <div class="col-xl-6 col-lg-12 col-md-6 col-12">
                                <a href="mailto:{{ config('contact.email') }}"
                                    class="quick-contact-page-1 d-block text-decoration-none" style="color: inherit;">
                                    <div class="icon">
                                        <i class="fa-solid fa-envelope"
                                            style="font-size: 24px; color: var(--color-primary);"></i>
                                    </div>
                                    <h5 class="title">Email Us :</h5>
                                    <p style="color: var(--color-body); word-break: break-all;">
                                        {{ config('contact.email') }}
                                    </p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div id="form-messages"></div>
                    <form id="contact-form" action="https://html.themewant.com/elever/mailer.php"
                        class="contact-form-area-wrapper">
                        <h4 class="title">Let’s Get in Touch</h4>
                        <div class="half-inpur-wrapper">
                            <div class="single">
                                <input type="text" name="name" placeholder="Your Name" required>
                            </div>
                            <div class="single">
                                <input type="number" name="number" placeholder="Phone Number..." required>
                            </div>
                        </div>
                        <div class="single">
                            <input name="email" type="email" placeholder="Email Address..." required>
                        </div>
                        <textarea name="message" id="" placeholder="Type Your Message" required></textarea>
                        <button type="submit" class="rts-btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- rta contact area end -->

    <div class="rts-map-area rts-section-gapBottom">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7058064.152363843!2d63.70779367620089!3d30.256451317767805!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38db52d2f8fd751f%3A0x46b7a1f7e614925c!2sPakistan!5e0!3m2!1sen!2s!4v1778882036096!5m2!1sen!2s"
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>

@endsection