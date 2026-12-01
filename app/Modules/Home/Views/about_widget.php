<?php
/**
 * About widget (home page)
 * Styles: public/assets/css/style.css → "HOME WIDGETS / ABOUT"
 */

$aboutPoints = [
    '24x7 CCTV monitored facility',
    'Pest-controlled & fire-safety equipped',
    'Flexible weekly & monthly plans',
    'Trained & verified moving crew',
    'High-grade packing materials',
    'On-time doorstep delivery',
];
$aboutStats = [
    ['value' => $experience, 'label' => 'Years Experience'],
    ['value' => '25,000+', 'label' => 'Happy Customers'],
    ['value' => '500+', 'label' => 'Cities Covered'],
];
?>
<section class="ss-sec ss-about position-relative overflow-hidden py-5" id="about" aria-labelledby="about-title">
    <div class="container position-relative z-1 py-lg-4">
        <div class="row align-items-center g-5">

            <!-- Visual -->
            <div class="col-lg-6">
                <figure class="ss-about__media position-relative mb-0 mx-auto">
                    <img src="<?= base_url('assets/img/hero-section.webp') ?>"
                         alt="<?= esc(ucwords(strtolower($company3)), 'attr') ?> facility in <?= esc($addressRegion, 'attr') ?> - blue self-storage units with roll-up shutters, packed moving boxes and a hand trolley"
                         title="<?= esc(ucwords(strtolower($company3)), 'attr') ?> - Secure Storage Facility in <?= esc($addressRegion, 'attr') ?>"
                         class="ss-about__img w-100 rounded-4"
                         width="1800" height="900" loading="lazy" decoding="async">

                    <div class="ss-about__exp position-absolute d-flex align-items-center gap-3 rounded-4 text-white">
                        <span class="ss-about__exp-num fw-bold lh-1"><?= esc($experience) ?></span>
                        <span class="lh-sm">Years of<br>Trusted Service</span>
                    </div>

                    <div class="ss-about__float ss-glass position-absolute d-flex align-items-center gap-2 rounded-4">
                        <span class="ss-about__float-icon d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
                        <span class="lh-sm"><strong class="d-block">100% Secure</strong><small>CCTV Monitored</small></span>
                    </div>
                </figure>
            </div>

            <!-- Content -->
            <div class="col-lg-6 text-center text-lg-start">
                <header class="ss-head ss-head--start text-center text-lg-start mb-4">
                    <div class="ss-kicker d-flex justify-content-center justify-content-lg-start align-items-center gap-3 mb-3">
                        <span class="ss-eyebrow d-inline-flex align-items-center gap-2 rounded-pill">
                            <i class="fa-solid fa-building-shield" aria-hidden="true"></i> About Us
                        </span>
                    </div>
                    <h2 id="about-title" class="ss-title mb-2">Your Belongings, <span class="ss-accent">Our Responsibility</span></h2>
                    <div class="ss-divider d-flex justify-content-center justify-content-lg-start align-items-center gap-3 mb-3" aria-hidden="true">
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p class="ss-lead mx-auto mx-lg-0 mb-0">A trusted name in secure storage and safe relocation.</p>
                </header>
                <p class="ss-text mb-3">
                    Since <?= esc($startYear) ?>, <strong><?= esc($company3) ?></strong> has helped families and businesses
                    store and move their belongings with complete peace of mind. From short-term storage to full home
                    and office relocation, we handle every item as if it were our own.
                </p>
                <p class="ss-text mb-4">
                    Our clean, spacious and well-maintained storage units in <?= esc($addressRegion) ?> come with round-the-clock
                    security, while our trained crew makes packing, shifting and unloading completely stress-free.
                </p>

                <ul class="row row-cols-1 row-cols-sm-2 g-2 list-unstyled text-start mb-4">
                    <?php foreach ($aboutPoints as $point): ?>
                        <li class="col">
                            <span class="ss-about__point d-flex align-items-center gap-2">
                                <i class="fa-solid fa-circle-check" aria-hidden="true"></i> <?= esc($point) ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <dl class="ss-about__stats row row-cols-3 g-0 rounded-4 text-center mb-4">
                    <?php foreach ($aboutStats as $stat): ?>
                        <div class="col py-3 px-1">
                            <dt class="ss-about__stat-num"><?= esc($stat['value']) ?></dt>
                            <dd class="ss-about__stat-label mb-0"><?= esc($stat['label']) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>

                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                    <a href="<?= site_url('about') ?>" class="btn ss-btn ss-btn--primary rounded-pill fw-semibold d-inline-flex align-items-center gap-2">
                        Read More About Us <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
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
