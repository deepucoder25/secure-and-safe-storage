<?php
/**
 * Services widget (home page)
 * Styles: public/assets/css/style.css → "HOME WIDGETS / SERVICES"
 * Expects: $services (array from ServiceModel::getAll()), Site.php variables ($company3, $phone, ...)
 */
$services = $services ?? [];

/*
 * Custom SVG icons per service slug (24x24 line icons, class "f" = soft fill).
 * Services come from ServiceModel — the same source the navigation menu uses.
 * Unknown slugs fall back to the Font Awesome icon from the model.
 */
$svcSvg = [
    // House + moving box
    'household-moving' =>
        '<path class="f" d="M5 10.2 12 4.5l7 5.7V12h-6v8H5z"/>'
      . '<path d="M2.8 11.6 12 4l9.2 7.6"/><path d="M5 10v10h6"/><path d="M19 10v2.5"/>'
      . '<path d="M9 20v-4.5a1 1 0 0 1 1-1h1"/>'
      . '<rect x="13" y="13.5" width="8.5" height="7" rx="1"/><path d="M13 16h8.5M17.25 13.5V16"/>',
    // Briefcase with relocation arrow
    'office-relocation' =>
        '<rect class="f" x="3" y="7.5" width="18" height="12.5" rx="2.2"/>'
      . '<rect x="3" y="7.5" width="18" height="12.5" rx="2.2"/>'
      . '<path d="M8.5 7.5V5.6A1.6 1.6 0 0 1 10.1 4h3.8a1.6 1.6 0 0 1 1.6 1.6v1.9"/>'
      . '<path d="M3 12.5h6.5M14.5 12.5H21"/>'
      . '<path d="M10 14h4.5M12.8 12.3l1.7 1.7-1.7 1.7"/>',
    // Car (front view)
    'vehicle-transportation' =>
        '<path class="f" d="M3.5 11.5h17v5.5h-17z"/>'
      . '<path d="M5 11.3 6.7 6.8A2 2 0 0 1 8.6 5.5h6.8a2 2 0 0 1 1.9 1.3l1.7 4.5"/>'
      . '<rect x="3" y="11" width="18" height="6.5" rx="2"/>'
      . '<path d="M5.5 17.5v2M18.5 17.5v2"/><path d="M5 11.3h14"/>'
      . '<circle cx="7.3" cy="14.2" r="1.1"/><circle cx="16.7" cy="14.2" r="1.1"/><path d="M10.3 14.2h3.4"/>',
    // Warehouse with roll-up shutter
    'warehouse-storage' =>
        '<path class="f" d="M8 12h8v8H8z"/>'
      . '<path d="M2.5 9.6 12 4l9.5 5.6"/><path d="M4.5 8.5V20h15V8.5"/>'
      . '<path d="M8 20v-8h8v8"/><path d="M8 14.6h8M8 17.3h8"/><path d="M2.5 20h19"/>',
    // Packed box with tape
    'packing-moving' =>
        '<path class="f" d="M12 12v8.5l8.5-4V8z"/>'
      . '<path d="M3.5 8 12 4l8.5 4v8.5L12 20.5l-8.5-4z"/>'
      . '<path d="M3.5 8 12 12l8.5-4M12 12v8.5"/>'
      . '<path d="m7.7 6 8.6 4v3.2"/>',
    // Hand truck / dolly with boxes
    'loading-unloading' =>
        '<rect class="f" x="10.5" y="10" width="8.5" height="6" rx="1"/>'
      . '<path d="M3.5 4h2.2l3.6 13.2"/><circle cx="10.4" cy="19" r="1.9"/><path d="M12.3 18.4 21 16.5"/>'
      . '<rect x="10.5" y="10" width="8.5" height="6" rx="1"/><path d="M14.75 10v2"/>'
      . '<rect x="11.8" y="4.5" width="5.5" height="5.5" rx="1"/>',
];
$renderSvcIcon = static function (array $srv, string $class) use ($svcSvg): string {
    if (isset($svcSvg[$srv['slug']])) {
        return '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" '
             . 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
             . $svcSvg[$srv['slug']] . '</svg>';
    }
    return '<i class="fa-solid ' . esc($srv['icon'], 'attr') . ' ' . $class . '" aria-hidden="true"></i>';
};
?>
<section class="ss-sec ss-services position-relative overflow-hidden py-5" id="services" aria-labelledby="services-title">
    <div class="container position-relative z-1 py-lg-3">

        <header class="ss-head text-center mx-auto mb-4 mb-lg-5">
            <div class="ss-kicker d-flex justify-content-center align-items-center gap-3 mb-3">
                <span class="ss-eyebrow d-inline-flex align-items-center gap-2 rounded-pill">
                    <i class="fa-solid fa-truck-fast" aria-hidden="true"></i> Our Services
                </span>
            </div>
            <h2 id="services-title" class="ss-title mb-2">Storage &amp; Moving <span class="ss-accent">Made Easy</span></h2>
            <div class="ss-divider d-flex justify-content-center align-items-center gap-3 mb-3" aria-hidden="true">
                <i class="fa-solid fa-star"></i>
            </div>
            <p class="ss-lead mx-auto mb-0">We provide end-to-end storage and relocation solutions tailored to your needs, ensuring a smooth, safe and hassle-free experience.</p>
        </header>

        <div class="row row-cols-2 row-cols-lg-3 row-cols-xxl-6 gx-2 gx-sm-3 gy-5">
            <?php foreach ($services as $i => $srv): ?>
                <div class="col">
                    <article class="ss-svc ss-c<?= ($i % 6) + 1 ?> d-flex flex-column text-center">
                        <div class="ss-svc__hexwrap" aria-hidden="true">
                            <div class="ss-svc__hex d-flex align-items-center justify-content-center">
                                <div class="ss-svc__hex-in d-flex align-items-center justify-content-center">
                                    <?= $renderSvcIcon($srv, 'ss-svc__svg') ?>
                                </div>
                            </div>
                        </div>
                        <span class="ss-svc__line mx-auto mb-3" aria-hidden="true"></span>

                        <h3 class="ss-svc__title mb-0">
                            <a href="<?= site_url($srv['slug']) ?>" class="stretched-link" title="<?= esc($srv['title']) ?> by <?= esc($company3) ?>">
                                <?= esc($srv['title']) ?>
                            </a>
                        </h3>
                        <span class="ss-svc__bar mx-auto" aria-hidden="true"></span>
                        <p class="ss-svc__desc flex-grow-1 mb-0"><?= esc($srv['desc']) ?></p>
                        <span class="ss-svc__more d-inline-flex align-items-center justify-content-center gap-2 mt-3 fw-semibold">Explore <span class="visually-hidden"><?= esc($srv['title']) ?></span> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                        <?= $renderSvcIcon($srv, 'ss-svc__mark') ?>

                        <div class="ss-svc__foot position-relative" aria-hidden="true">
                            <span class="ss-svc__num d-flex align-items-center justify-content-center"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>


    </div>
</section>
