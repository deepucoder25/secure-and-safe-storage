<!-- Hero Slider Section (styles: public/assets/css/style.css → "HERO SLIDER") -->
<link rel="preload" as="image" href="<?= base_url('assets/img/hero-section.webp') ?>">

<section class="ss-hero position-relative overflow-hidden pt-4 pb-4 pt-xl-5">
    <div class="ss-hero__bg position-absolute top-0 start-0 w-100 h-100" aria-hidden="true"></div>

    <div class="container position-relative z-1">
        <div class="row">
            <div class="ss-hero__content col-12 col-lg-10 col-xl-auto mx-auto mx-xl-0 text-center text-xl-start pb-3">

                <!-- Pill -->
                <div class="ss-pill position-relative overflow-hidden d-inline-flex align-items-center gap-2 gap-sm-3 rounded-pill text-white fw-semibold mb-3 ss-anim ss-d1">
                    <span class="ss-pill__icon d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0"><i class="fa-solid fa-shield-halved"></i></span>
                    <span class="d-inline-flex align-items-center gap-1 text-nowrap"><i class="fa-solid fa-circle-check"></i> Safe</span>
                    <span class="d-inline-flex align-items-center gap-1 text-nowrap"><i class="fa-solid fa-circle-check"></i> Reliable</span>
                    <span class="d-inline-flex align-items-center gap-1 text-nowrap"><i class="fa-solid fa-circle-check"></i> Affordable</span>
                </div>

                <!-- Title -->
                <h1 class="ss-hero__title mb-3 ss-anim ss-d2">
                    Your Trusted<br>
                    <span class="ss-grad d-inline-block">Storage Partner</span>
                </h1>

                <!-- Subtitle -->
                <p class="ss-hero__sub ss-glass d-inline-block rounded-4 fw-medium mb-3 ss-anim ss-d3">
                    Keep Your Belongings <strong class="fw-bold">Safe &amp; Secure</strong><br class="d-none d-md-inline">
                    with Our Modern Storage Solutions
                </p>

                <!-- Features -->
                <div class="ss-hero__feats row row-cols-2 row-cols-md-4 row-cols-xl-2 g-2 mb-4 text-start ss-anim ss-d4">
                    <div class="col">
                        <div class="ss-feat ss-glass d-flex align-items-center gap-2 h-100 rounded-4 p-2 fw-medium">
                            <span class="ss-feat__icon d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"><i class="fa-solid fa-shield-halved"></i></span>
                            <span>Top-Class<br>Security</span>
                        </div>
                    </div>
                    <div class="col">
                        <div class="ss-feat ss-glass d-flex align-items-center gap-2 h-100 rounded-4 p-2 fw-medium">
                            <span class="ss-feat__icon d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"><i class="fa-solid fa-clock-rotate-left"></i></span>
                            <span>24/7<br>Access</span>
                        </div>
                    </div>
                    <div class="col">
                        <div class="ss-feat ss-glass d-flex align-items-center gap-2 h-100 rounded-4 p-2 fw-medium">
                            <span class="ss-feat__icon d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"><i class="fa-solid fa-warehouse"></i></span>
                            <span>Clean &amp;<br>Spacious Units</span>
                        </div>
                    </div>
                    <div class="col">
                        <div class="ss-feat ss-glass d-flex align-items-center gap-2 h-100 rounded-4 p-2 fw-medium">
                            <span class="ss-feat__icon d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"><i class="fa-solid fa-handshake"></i></span>
                            <span>Flexible<br>Plans</span>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-center justify-content-xl-start gap-2 gap-sm-3 ss-anim ss-d5">
                    <a href="<?= site_url('contact') ?>" class="btn ss-btn ss-btn--primary rounded-pill fw-semibold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap flex-fill flex-sm-grow-0">
                        Get a Free Quote <i class="fa-solid fa-arrow-right d-none d-sm-inline"></i>
                    </a>
                    <a href="<?= site_url('about-us') ?>" class="btn ss-btn ss-btn--outline rounded-pill fw-semibold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap flex-fill flex-sm-grow-0">
                        <span class="ss-btn__icon d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0"><i class="fa-solid fa-building-shield"></i></span>
                        About Us
                    </a>
                </div>

                <!-- Rating -->
                <div class="ss-rating ss-glass d-inline-flex align-items-center gap-2 gap-sm-3 rounded-pill mt-3 ss-anim ss-d6">
                    <div class="d-flex flex-shrink-0" aria-hidden="true">
                        <span class="ss-rating__avatar d-flex align-items-center justify-content-center rounded-circle text-white fw-semibold">RK</span>
                        <span class="ss-rating__avatar d-flex align-items-center justify-content-center rounded-circle text-white fw-semibold">AS</span>
                        <span class="ss-rating__avatar d-flex align-items-center justify-content-center rounded-circle text-white fw-semibold">PM</span>
                        <span class="ss-rating__avatar d-flex align-items-center justify-content-center rounded-circle text-white fw-semibold">5K+</span>
                    </div>
                    <div class="text-start">
                        <div class="ss-rating__stars lh-1 text-nowrap" aria-label="Rated 4.9 out of 5">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                            <span class="ss-rating__score fw-bold ms-1">4.9/5</span>
                        </div>
                        <div class="ss-rating__text mt-1">Rated by <strong>5,000+</strong> Happy Customers</div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Bottom trust bar -->
        <div class="ss-bar ss-glass row row-cols-2 row-cols-xl-4 g-0 position-relative rounded-4 mx-0 mt-3 p-1 py-xl-2 ss-anim ss-d6">
            <div class="col">
                <div class="ss-bar__item d-flex align-items-center justify-content-xl-center gap-2 gap-md-3 h-100 px-2 px-md-4 py-3 fw-medium">
                    <span class="ss-bar__icon d-flex align-items-center justify-content-center rounded-circle text-white flex-shrink-0"><i class="fa-solid fa-house-lock"></i></span>
                    <span><strong class="d-block fw-semibold">Safe &amp; Secure</strong>Storage Facility</span>
                </div>
            </div>
            <div class="col">
                <div class="ss-bar__item d-flex align-items-center justify-content-xl-center gap-2 gap-md-3 h-100 px-2 px-md-4 py-3 fw-medium">
                    <span class="ss-bar__icon d-flex align-items-center justify-content-center rounded-circle text-white flex-shrink-0"><i class="fa-solid fa-thumbs-up"></i></span>
                    <span><strong class="d-block fw-semibold">Trusted by</strong>Thousands</span>
                </div>
            </div>
            <div class="col">
                <div class="ss-bar__item d-flex align-items-center justify-content-xl-center gap-2 gap-md-3 h-100 px-2 px-md-4 py-3 fw-medium">
                    <span class="ss-bar__icon d-flex align-items-center justify-content-center rounded-circle text-white flex-shrink-0"><i class="fa-solid fa-location-dot"></i></span>
                    <span><strong class="d-block fw-semibold">Multiple</strong>Locations</span>
                </div>
            </div>
            <div class="col">
                <div class="ss-bar__item d-flex align-items-center justify-content-xl-center gap-2 gap-md-3 h-100 px-2 px-md-4 py-3 fw-medium">
                    <span class="ss-bar__icon d-flex align-items-center justify-content-center rounded-circle text-white flex-shrink-0"><i class="fa-solid fa-headset"></i></span>
                    <span><strong class="d-block fw-semibold">Dedicated</strong>Support</span>
                </div>
            </div>
        </div>
    </div>
</section>
