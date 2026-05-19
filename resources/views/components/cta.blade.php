<div>
    <div class="col-lg-12">
        <div class="cta-main-wrapper-two bg_image d-flex align-items-center justify-content-center position-relative"
            style="background-image: url('{{ asset('assets/img/home/cta.webp') }}'); text-decoration: none; min-height: 500px;">
            <div class="overlay" style="background-color: rgba(20, 20, 22, 0.7); position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></div>
            <div class="inner-content-text text-center position-relative" style="z-index: 1;">
                <h3 class="text-white">Let us opportunity to help you</h3>
                <p class="text-white" style="font-size: 18px;">
                    Don’t hesitate to reach out for any inquiries, project discussions, <br>or to schedule a
                    consultation.
                </p>
                <a href="tel:{{ config('contact.number') }}" class="title cta-phone-hover text-white d-block"
                    style="text-decoration: none; font-size: clamp(28px, 6vw, 48px); font-weight: 700;">Call Us: {{ config('contact.number') }}</a>
                <div class="button-wrapper">
                    <a href="{{ route('contact') }}" class="rts-btn btn-primary mt-4">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</div>