<?php
/**
 * About Us page
 * Styles: public/assets/css/style.css → "ABOUT US PAGE (.ss-ab-*)"
 * Values from app/Config/Site.php: $company3, $addressRegion, $startYear, $experience, $ratingValue, $ratingCount, $phone, $phonehtml
 */

// Page banner (breadcrumb + H1 + intro) → app/Modules/About/Views/dynamic_breadcrumb.php
$bcTitle   = 'About Our Storage & Moving Company';
$bcText    = ['Trusted storage and packers and movers in ' . $addressRegion . ' since ' . $startYear . '.'];
$bcLinks   = [];
$bcCurrent = 'About Us';

$brandName = ucwords(strtolower($company3));

$abStats = [
    ['icon' => 'fa-award',          'value' => $experience,                         'label' => 'Years Experience'],
    ['icon' => 'fa-face-smile',     'value' => '25,000+',                           'label' => 'Happy Customers'],
    ['icon' => 'fa-map-location-dot','value' => '500+',                             'label' => 'Cities Covered'],
    ['icon' => 'fa-star',           'value' => $ratingValue . '/5',                 'label' => 'Customer Rating'],
];

$abPillars = [
    ['icon' => 'fa-bullseye',  'title' => 'Our Mission', 'text' => 'To deliver effortless storage and moving experiences backed by punctuality, transparency and genuine care for every item.'],
    ['icon' => 'fa-eye',       'title' => 'Our Vision',  'text' => 'To be the most customer-centric storage and relocation brand, trusted by families and businesses across India.'],
    ['icon' => 'fa-handshake', 'title' => 'Our Promise', 'text' => 'Clear quotes with no hidden charges, verified crew, and belongings returned exactly the way you handed them over.'],
];


$abSteps = [
    ['title' => 'Free Survey',     'text' => 'We assess your goods and share a clear written quote.'],
    ['title' => 'Careful Packing', 'text' => 'Items are wrapped, labelled and inventoried by our crew.'],
    ['title' => 'Safe Transit',    'text' => 'Goods move in clean, covered vehicles to storage or destination.'],
    ['title' => 'Store or Deliver','text' => 'Secure storage for as long as you need, or doorstep delivery.'],
];
?>
<?= view('Modules\About\Views\dynamic_breadcrumb', compact('bcTitle', 'bcText', 'bcLinks', 'bcCurrent'), ['saveData' => false]) ?>

<!-- 1. Story -->
<section class="ss-sec ss-ab-story py-5" aria-labelledby="ab-story-title">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <figure class="ss-ab-story__media position-relative mb-0 mx-auto">
                    <img src="<?= base_url('assets/img/hero-section.webp') ?>"
                         alt="<?= esc($brandName, 'attr') ?> storage facility in <?= esc($addressRegion, 'attr') ?> with secure storage units and packed moving boxes"
                         class="ss-ab-story__img w-100"
                         width="1800" height="900" loading="lazy" decoding="async">
                    <figcaption class="ss-ab-story__since position-absolute text-center">
                        <small class="d-block">Since</small>
                        <strong class="d-block"><?= esc($startYear) ?></strong>
                    </figcaption>
                    <div class="ss-ab-story__rating position-absolute d-flex align-items-center gap-2">
                        <span class="ss-ab-story__rating-ico d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-star"></i></span>
                        <span class="lh-sm">
                            <strong class="d-block"><?= esc($ratingValue) ?>/5 Rated</strong>
                            <small><?= esc(number_format((int) $ratingCount)) ?>+ reviews</small>
                        </span>
                    </div>
                </figure>
            </div>

            <div class="col-lg-6 order-lg-1">
                <header class="ss-head ss-head--start text-center text-lg-start mb-4">
                    <div class="ss-kicker d-flex justify-content-center justify-content-lg-start align-items-center gap-3 mb-3">
                        <span class="ss-eyebrow d-inline-flex align-items-center gap-2 rounded-pill">
                            <i class="fa-solid fa-book-open" aria-hidden="true"></i> Our Story
                        </span>
                    </div>
                    <h2 id="ab-story-title" class="ss-title mb-0">Built on Trust, <span class="ss-accent">Driven by Care</span></h2>
                </header>

                <p class="ss-text mb-3">
                    Since <?= esc($startYear) ?>, <strong><?= esc($company3) ?></strong> has helped families and businesses in
                    <?= esc($addressRegion) ?> store and move their belongings with complete peace of mind. What began with
                    2 transport trucks has grown into a full storage and relocation network.
                </p>
                <p class="ss-text mb-4">
                    Today we run clean, CCTV-monitored storage units, a dedicated moving fleet and a team of 150+ trained
                    packing professionals — all focused on one thing: getting your goods where they need to be, safely.
                </p>

                <blockquote class="ss-ab-quote mb-4">
                    <i class="fa-solid fa-quote-left" aria-hidden="true"></i>
                    <p class="mb-0">We handle every item as if it were our own — because for our customers, it is everything they own.</p>
                </blockquote>

                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                    <a href="<?= site_url('contact-us') ?>" class="btn ss-btn ss-btn--primary rounded-pill fw-semibold d-inline-flex align-items-center gap-2">
                        Get a Free Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a <?= $phonehtml ?> class="btn ss-btn ss-btn--outline rounded-pill fw-semibold d-inline-flex align-items-center gap-2">
                        <span class="ss-btn__icon d-inline-flex align-items-center justify-content-center rounded-circle"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                        <?= esc($phone) ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Stats band -->
<section class="ss-sec ss-ab-stats" aria-label="Our numbers">
    <div class="container">
        <ul class="ss-ab-stats__grid row row-cols-2 row-cols-lg-4 g-0 mb-0 list-unstyled">
            <?php foreach ($abStats as $s): ?>
                <li class="col ss-ab-stats__item d-flex align-items-center gap-3">
                    <span class="ss-ab-stats__ico d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><i class="fa-solid <?= esc($s['icon'], 'attr') ?>"></i></span>
                    <p class="mb-0">
                        <strong class="ss-ab-stats__val d-block"><?= esc($s['value']) ?></strong>
                        <span class="ss-ab-stats__lbl d-block"><?= esc($s['label']) ?></span>
                    </p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- 3. Mission / Vision / Promise -->
<section class="ss-sec ss-ab-pillars py-5" aria-labelledby="ab-pillars-title">
    <div class="container py-lg-4">
        <header class="ss-head text-center mx-auto mb-5">
            <div class="ss-kicker d-flex justify-content-center align-items-center gap-3 mb-3">
                <span class="ss-eyebrow d-inline-flex align-items-center gap-2 rounded-pill">
                    <i class="fa-solid fa-compass" aria-hidden="true"></i> What Drives Us
                </span>
            </div>
            <h2 id="ab-pillars-title" class="ss-title mb-0">Mission, Vision <span class="ss-accent">&amp; Promise</span></h2>
        </header>
        <div class="row g-4">
            <?php foreach ($abPillars as $i => $p): ?>
                <div class="col-md-4">
                    <article class="ss-ab-pillar ss-ab-pillar--<?= $i + 1 ?> h-100">
                        <span class="ss-ab-pillar__num" aria-hidden="true">0<?= $i + 1 ?></span>
                        <span class="ss-ab-pillar__ico d-inline-flex align-items-center justify-content-center" aria-hidden="true"><i class="fa-solid <?= esc($p['icon'], 'attr') ?>"></i></span>
                        <h3 class="ss-ab-pillar__title"><?= esc($p['title']) ?></h3>
                        <p class="ss-ab-pillar__text mb-0"><?= esc($p['text']) ?></p>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4. How we work -->
<section class="ss-sec ss-ab-steps py-5" aria-labelledby="ab-steps-title">
    <div class="container py-lg-4">
        <header class="ss-head text-center mx-auto mb-5">
            <div class="ss-kicker d-flex justify-content-center align-items-center gap-3 mb-3">
                <span class="ss-eyebrow d-inline-flex align-items-center gap-2 rounded-pill">
                    <i class="fa-solid fa-route" aria-hidden="true"></i> How We Work
                </span>
            </div>
            <h2 id="ab-steps-title" class="ss-title mb-0">Simple, Safe <span class="ss-accent">4-Step Process</span></h2>
        </header>
        <ol class="ss-ab-steps__list row row-cols-2 row-cols-lg-4 g-3 g-md-4 list-unstyled mb-0">
            <?php foreach ($abSteps as $i => $st): ?>
                <li class="col">
                    <div class="ss-ab-step h-100 text-center">
                        <span class="ss-ab-step__num d-inline-flex align-items-center justify-content-center" aria-hidden="true"><?= $i + 1 ?></span>
                        <h3 class="ss-ab-step__title"><?= esc($st['title']) ?></h3>
                        <p class="ss-ab-step__text mb-0"><?= esc($st['text']) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- 5. CTA -->
<section class="ss-sec ss-ab-cta pb-5" aria-labelledby="ab-cta-title">
    <div class="container">
        <div class="ss-ab-cta__box d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4 text-center text-lg-start">
            <div>
                <h2 id="ab-cta-title" class="ss-ab-cta__title mb-2">Planning a Move or Need Storage in <?= esc($addressRegion) ?>?</h2>
                <p class="ss-ab-cta__text mb-0">Talk to our team today and get a free, no-obligation quote.</p>
            </div>
            <div class="d-flex flex-wrap justify-content-center gap-3 flex-shrink-0">
                <a href="<?= site_url('contact-us') ?>" class="btn ss-btn ss-btn--yellow rounded-pill fw-semibold d-inline-flex align-items-center gap-2">
                    Get Free Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a <?= $phonehtml ?> class="btn ss-ab-cta__call rounded-pill fw-semibold d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i> Call Now
                </a>
            </div>
        </div>
    </div>
</section>
