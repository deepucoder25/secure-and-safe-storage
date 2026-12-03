<?php
/**
 * Shared bottom CTA for the gallery pages.
 * Expects: $addressRegion, $phone, $phonehtml
 */
?>
<div class="ss-gl__cta d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4 text-center text-lg-start mt-5">
    <div class="d-flex flex-column flex-sm-row align-items-center gap-3">
        <span class="ss-gl__cta-ico d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-warehouse"></i></span>
        <div>
            <h2 class="ss-gl__cta-title mb-1">Want to See Our Facility in Person?</h2>
            <p class="ss-gl__cta-text mb-0">Visit our storage facility in <?= esc($addressRegion) ?> or get a free quote for your move.</p>
        </div>
    </div>
    <div class="d-flex flex-wrap justify-content-center gap-2 flex-shrink-0">
        <a href="<?= site_url('contact-us') ?>" class="btn ss-btn ss-btn--yellow rounded-pill fw-semibold d-inline-flex align-items-center gap-2">
            Get Free Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
        <a <?= $phonehtml ?> class="ss-gl__cta-call rounded-pill fw-semibold d-inline-flex align-items-center gap-2 text-decoration-none">
            <i class="fa-solid fa-phone" aria-hidden="true"></i> <?= esc($phone) ?>
        </a>
    </div>
</div>
