<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/fav.png') }}">    <link rel="shortcut icon" type="image/x-icon" href="">
 -->
    <title>Construction Services in Lahore | Best Construction Company</title>
    <meta name="description"
    content="Professional construction services in Lahore. Best construction company offering building, renovation, and project management services.">
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="Construction Services in Lahore | Best Construction Company">
    <meta property="og:description"
    content="Professional construction services in Lahore. Best construction company offering
    building, renovation, and project management services.">
    <meta property="og:image" content="{{ asset('assets/img/logo/logo.webp') }}">
    <meta property="og:site_name" content="Elever Construction">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="Construction Services in Lahore | Best Construction Company">
    <meta name="twitter:description"
    content="Professional construction services in Lahore. Best construction company offering building,
    renovation, and project management services.">
    <meta name="twitter:image" content="{{ asset('assets/img/logo/logo.webp') }}">
    <!-- fontawesome css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" preload href="{{ asset('assets/css/plugins/aos.css') }}">
    <!-- swiper css-->
    <link rel="stylesheet" preload href="{{ asset('assets/css/plugins/odometer.css') }}">
    <link rel="stylesheet" preload href="{{ asset('assets/css/plugins/swiper.css') }}">
    <link rel="stylesheet" preload href="{{ asset('assets/css/plugins/metismenu.css') }}">
    <!-- <link rel="stylesheet" preload href="{{ asset('assets/css/plugins/magnifying-popup.css') }}"> -->
    <!-- bootstrap css -->
    <link rel="stylesheet" preload href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">
    <!-- custom css here -->
    <link rel="stylesheet" preload href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    @include('components.header')
    @yield('content')
    @include('components.footer')

    <!-- scripts -->
    <script src="{{ asset('assets/js/plugins/jquery.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/odometer.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/jquery-appear.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/metismenu.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/swiper.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/aos.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/nice-select.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/smooth-scroll.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/waw.js') }}"></script>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAuSiPhoDaOJ7aqtJVtQhYhLzwwJ7rQlmA"></script>
    <script src="{{ asset('assets/js/vendor/marker.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/info-box.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/magnific-popup.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/contact.form.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const accordionItems = document.querySelectorAll('.accordion-item');

            accordionItems.forEach(item => {
                const collapse = item.querySelector('.accordion-collapse');

                if (collapse) {
                    collapse.addEventListener('show.bs.collapse', () => {
                        accordionItems.forEach(i => i.classList.remove('active'));
                        item.classList.add('active');
                    });
                    collapse.addEventListener('hide.bs.collapse', () => {
                        item.classList.remove('active');
                    });
                }
            });
        });

    </script>
    <script>
        let lastScrollY = window.scrollY;
        let marquee = document.querySelector('.marquee');
        let position = 0; // Current position of the marquee text
        let scrollTimeout;

        // Function to update marquee position based on scroll
        function updateMarqueeOnScroll() {
            if (!marquee) return;
            const currentScrollY = window.scrollY;

            // Determine scroll direction
            if (currentScrollY > lastScrollY) {
                // Scrolling down: Move marquee left
                position -= 4; // Adjust speed as needed
            } else if (currentScrollY < lastScrollY) {
                // Scrolling up: Move marquee right
                position += 4; // Adjust speed as needed
            }

            // Update marquee position
            marquee.style.transform = `translateX(${position}px)`;

            lastScrollY = currentScrollY;

            // Clear timeout and reset after scrolling stops
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(() => {
                if (marquee) marquee.style.transform = `translateX(${position}px)`;
            }, 50);
        }

        // Listen for scroll events
        window.addEventListener('scroll', updateMarqueeOnScroll);
    </script>
</body>
</html>