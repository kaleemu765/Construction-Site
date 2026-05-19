<!-- header two area start -->
<header class="header-two header--sticky">
    <div class="header-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-top-wrapper">
                        <div class="left">
                            <div class="call">
                                <a href="tel:{{ config('contact.number_tel') }}" class="d-flex align-items-center"
                                    style="color: inherit; text-decoration: none;">
                                    <i class="fa-solid fa-phone me-2"></i>
                                    <span>{{ config('contact.number') }}</span>
                                </a>
                            </div>
                            <div class="call">
                                <a href="mailto:{{ config('contact.email') }}" class="d-flex align-items-center"
                                    style="color: inherit; text-decoration: none;">
                                    <i class="fa-solid fa-envelope me-2"></i>
                                    <span>{{ config('contact.email') }}</span>
                                </a>
                            </div>
                        </div>
                        <div class="right">
                            <div class="social-header">
                                <span>Follow Us On:</span>
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-whatsapp"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header-two-main-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-two-wrapper">
                        <a href="{{ route('home') }}" class="logo-area">
                            <img src="{{ asset('assets/img/logo/logo-1.webp') }}" alt="logo">
                        </a>
                        <div class="nav-area">
                            <ul class="">
                                <li class="main-nav {{ request()->routeIs('home') ? 'active' : '' }}"><a
                                        href="{{ route('home') }}">Home</a></li>
                                <li class="main-nav {{ request()->routeIs('about') ? 'active' : '' }}"><a
                                        href="{{ route('about') }}">About us</a></li>
                                <li class="main-nav {{ request()->routeIs('services') ? 'active' : '' }}"><a
                                        href="{{ route('services') }}">Our Services</a></li>
                                <!-- <li class="main-nav"><a href="{{ route('blogs') }}">Blogs</a></li> -->
                                <li class="main-nav {{ request()->routeIs('contact') ? 'active' : '' }}"><a
                                        href="{{ route('contact') }}">Contact us</a></li>
                            </ul>
                        </div>
                        <div class="header-end d-flex align-items-center">
                            <a href="tel:{{ config('contact.number_tel') }}"
                                class="rts-btn btn-primary d-none d-sm-block">Call Now</a>
                            <div class="menu-btn d-block d-xl-none" style="cursor: pointer; margin-left: 20px;">
                                <i class="fa-solid fa-bars" style="font-size: 28px; color: var(--color-primary);"></i>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</header>
<!-- header two area end -->

<!-- side bar for mobile menu start -->
<div id="side-bar" class="side-bar header-two">
    <button class="close-icon-menu"><i class="fa-solid fa-xmark"></i></button>
    <div class="mobile-menu-main">
        <div class="thumbnail text-center mb--30 mt--50">
            <img src="{{ asset('assets/img/logo/logo-1.webp') }}" alt="logo" style="max-width: 150px; display: block;">
        </div>
        <div class="mobile-menu d-block">
            <nav class="nav-main mainmenu-nav">
                <ul class="mainmenu" id="mobile-menu-active">
                    <li class="{{ request()->routeIs('home') ? 'active' : '' }}"><a href="{{ route('home') }}"
                            class="main">Home</a></li>
                    <li class="{{ request()->routeIs('about') ? 'active' : '' }}"><a href="{{ route('about') }}"
                            class="main">About Us</a></li>
                    <li class="{{ request()->routeIs('services') ? 'active' : '' }}"><a href="{{ route('services') }}"
                            class="main">Services</a></li>
                    <li class="{{ request()->routeIs('contact') ? 'active' : '' }}"><a href="{{ route('contact') }}"
                            class="main">Contact Us</a></li>
                </ul>
            </nav>
        </div>
        <div class="contact-info mt--30 pt--30" style="border-top: 1px solid #eee; padding-left: 20px;">
            <a href="tel:{{ config('contact.number_tel') }}" class="d-flex align-items-center mb-3 text-decoration-none"
                style="color: var(--color-title);">
                <i class="fa-solid fa-phone"
                    style="color: var(--color-primary); margin-right: 10px; font-size: 18px;"></i>
                {{ config('contact.number') }}
            </a>
            <a href="mailto:{{ config('contact.email') }}" class="d-flex align-items-center text-decoration-none"
                style="color: var(--color-title);">
                <i class="fa-solid fa-envelope"
                    style="color: var(--color-primary); margin-right: 10px; font-size: 18px;"></i>
                {{ config('contact.email') }}
            </a>
        </div>
    </div>
</div>
<div id="anywhere-home" class=""></div>
<!-- side bar for mobile menu end -->