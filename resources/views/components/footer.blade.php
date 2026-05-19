<!-- rts footer area start -->
<div class="rts-footer-area" style="padding-top: 100px; background-color: black;">
    <div class="container">
        <div class="row">
            <!-- Column 1: Logo & About -->
            <div class="col-lg-4 col-md-6 col-12">
                <div class="footer-wrapper-left-one">
                    <a href="{{ route('home') }}" class="logo">
                        <img src="{{ asset('assets/img/logo/logo-1.webp') }}" alt="logo">
                    </a>
                    <p class="disc">
                        we’re committed to elevating the construction experience for our clients. With a passion for
                        innovation and quality craftsmanship,
                    </p>
                    <div class="social-area-wrapper-one">
                        <ul>
                            <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Column 2: Useful Links -->
            <div class="col-lg-4 col-md-6 col-12 mt-4 mt-md-0">
                <div class="single-nav-area-footer use-link">
                    <h4 class="title">Useful Links</h4>
                    <ul>
                        <li><a href="{{ route('home') }}"><i class="fa-regular fa-arrow-right-long"></i>Home</a>
                        </li>
                        <li><a href="{{ route('about') }}"><i class="fa-regular fa-arrow-right-long"></i>About
                                Us</a></li>
                        <li><a href="{{ route('services') }}"><i class="fa-regular fa-arrow-right-long"></i>Our
                                Services</a></li>
                        <!-- <li><a href="{{ route('blogs') }}"><i class="fa-regular fa-arrow-right-long"></i>Blogs</a>
                        </li> -->
                        <li><a href="{{ route('contact') }}"><i class="fa-regular fa-arrow-right-long"></i>Contact
                                Us</a></li>
                    </ul>
                </div>
            </div>

            <!-- Column 4: Contact Info -->
            <div class="col-lg-4 col-md-6 col-12 mt-4 mt-lg-0">
                <div class="single-nav-area-footer contact-info-footer">
                    <h4 class="title">Contact Info</h4>
                    <ul class="list-unstyled mt-4">
                        <li class="mb-4">
                            <a href="tel:{{ config('contact.number_tel') }}" class="d-flex align-items-center"
                                style="text-decoration: none; color: var(--color-white); transition: 0.3s;">
                                <i class="fa-solid fa-phone"
                                    style="color: var(--color-primary); font-size: 18px;"></i>
                                {{ config('contact.number') }}
                            </a>
                        </li>
                        <li class="mb-4">
                            <a href="mailto:{{ config('contact.email') }}" class="d-flex align-items-center"
                                style="text-decoration: none; color: var(--color-white); transition: 0.3s;">
                                <i class="fa-solid fa-envelope"
                                    style="color: var(--color-primary);  font-size: 18px;"></i>
                                {{ config('contact.email') }}
                            </a>
                        </li>
                        <li class="d-flex align-items-start" style="color: var(--color-white);">
                            <i class="fa-solid fa-location-dot"
                                style="color: var(--color-primary); margin-right: 17px; font-size: 18px; margin-top: 5px;"></i>
                            <span style="line-height: 1.5;">Pakistan</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container-full copyright-area-one">
        <div class="row">
            <div class="col-lg-12">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 d-flex justify-content-center">
                            <div class="copyright-wrapper">
                                <p class="my-2">Copyright &copy; 2026. All Rights Reserved. Designed By <a
                                        href="https://bmgroupinc.com/" target="_blank"
                                        style="text-decoration: none; color: var(--color-primary);">BM
                                        IT</a>
                                </p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- rts footer area end -->