<?php
/* --------------------------------------------------------------------------
   MENU — edit these lists to change the main navigation
   -------------------------------------------------------------------------- */

// "About Us" dropdown
$aboutItems = [
    ['url' => 'about',                'label' => 'About Us',           'icon' => 'fa-building',        'pages' => ['about', 'why-choose-us']],
    ['url' => 'faqs',                 'label' => 'FAQs',               'icon' => 'fa-circle-question', 'pages' => ['faqs']],
    ['url' => 'testimonials',         'label' => 'Testimonials',       'icon' => 'fa-quote-left',      'pages' => ['testimonials']],
    ['url' => 'reviews',              'label' => 'Reviews',            'icon' => 'fa-star',            'pages' => ['reviews', 'single-review']],
    ['url' => 'photo-gallery',        'label' => 'Gallery',            'icon' => 'fa-images',          'pages' => ['photo-gallery', 'video-gallery']],
    ['url' => 'privacy-policy',       'label' => 'Privacy Policy',     'icon' => 'fa-shield-halved',   'pages' => ['privacy']],
    ['url' => 'terms-and-conditions', 'label' => 'Terms & Conditions', 'icon' => 'fa-file-contract',   'pages' => ['terms']],
];

// "Services" dropdown — pulled from ServiceModel, so new services appear automatically
$serviceItems = [];
foreach ((new \Modules\Services\Models\ServiceModel())->getAll() as $svc) {
    $serviceItems[] = [
        'url'    => $svc['slug'],
        'label'  => $svc['title'],
        'icon'   => $svc['icon'] ?? 'fa-truck',
        'active' => uri_string() === $svc['slug'],
    ];
}
foreach ($aboutItems as &$item) {
    $item['active'] = in_array($page, $item['pages'], true);
}
unset($item);

// Simple links (no dropdown)
$isActive = fn(array $pages) => in_array($page, $pages, true) ? ' active" aria-current="page' : '';

// Social links show only when a real URL is set in app/Config/Site.php
$socials = array_filter([
    'fa-facebook-f'  => $facebookhtml ?? '#',
    'fa-x-twitter'   => $twitterhtml ?? '#',
    'fa-instagram'   => $instagramhtml ?? '#',
    'fa-linkedin-in' => $linkedinhtml ?? '#',
    'fa-youtube'     => $youtubehtml ?? '#',
], fn($url) => !empty($url) && $url !== '#');

$telLink  = 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
$logoFile = 'assets/img/logo/logo.webp'; // put your logo here; until then the name shows as text

// Renders a dropdown (Bootstrap): simple one-column list
$dropdown = function (string $label, array $items, string $footUrl = '', string $footLabel = '', string $icon = '') {
    $anyActive = in_array(true, array_column($items, 'active'), true);
    $html  = '<li class="nav-item dropdown">';
    $html .= '<a class="nav-link dropdown-toggle' . ($anyActive ? ' active' : '') . '" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">'
        . ($icon ? '<i class="fa-solid ' . $icon . ' m-ico d-xl-none"></i>' : '') . esc($label) . '</a>';
    $html .= '<div class="dropdown-menu border-0 shadow-lg rounded-4 p-0 overflow-hidden">';
    $html .= '<div class="d-flex flex-column gap-1 p-2">';
    foreach ($items as $it) {
        $html .= '<a class="dropdown-item dd-tile d-flex align-items-center gap-3 rounded-3 px-2 py-2 fw-semibold text-wrap' . ($it['active'] ? ' active' : '') . '" href="' . site_url($it['url']) . '">'
            . '<span class="dd-icon rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0"><i class="fa-solid ' . esc($it['icon'], 'attr') . '"></i></span>'
            . '<span class="lh-sm">' . esc($it['label']) . '</span>'
            . '<i class="fa-solid fa-chevron-right dd-arrow ms-auto"></i></a>';
    }
    if ($footUrl) {
        $html .= '<a class="dropdown-item dd-all d-flex align-items-center justify-content-between rounded-3 px-3 py-2 mt-1 fw-bold" href="' . site_url($footUrl) . '">'
            . esc($footLabel) . ' <i class="fa-solid fa-arrow-right"></i></a>';
    }
    $html .= '</div>';

    return $html . '</div></li>';
};
?>
<!-- ===================== TOP BAR ===================== -->
<div class="topbar py-2">
    <div class="container d-flex justify-content-between align-items-center gap-3">
        <!-- Left: tagline (from Site.php) -->
        <div class="d-none d-lg-flex align-items-center gap-2 text-truncate">
            <span class="badge tb-badge rounded-pill fw-semibold px-2 py-1"><i class="fa-solid fa-shield-halved"></i> Insured</span>
            <span class="text-truncate"><?= esc($tagline ?? '') ?></span>
        </div>

        <!-- Right: contact details, social, admin -->
        <div class="d-flex align-items-center gap-3 mx-auto mx-lg-0 flex-shrink-0">
            <a <?= $phonehtml ?> class="d-inline-flex align-items-center gap-2 fw-semibold">
                <i class="fa-solid fa-phone"></i><?= esc($phone) ?>
            </a>
            <span class="vr d-none d-md-block"></span>
            <a href="<?= esc($mailhtml) ?>" class="d-none d-md-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-envelope"></i><?= esc($mail) ?>
            </a>
            <span class="vr d-none d-xl-block"></span>
            <span class="d-none d-xl-inline-flex align-items-center gap-2">
                <i class="fa-regular fa-clock"></i><?= esc($site->workingHours) ?>
            </span>
            <?php if ($socials): ?>
                <span class="vr d-none d-md-block"></span>
                <span class="d-none d-md-flex gap-3">
                    <?php foreach ($socials as $icon => $url): ?>
                        <a href="<?= esc($url) ?>" target="_blank" rel="noopener"><i class="fa-brands <?= $icon ?>"></i></a>
                    <?php endforeach; ?>
                </span>
            <?php endif; ?>
            <span class="vr d-none d-md-block"></span>
            <a href="<?= site_url('admin/login') ?>" class="d-none d-md-inline-flex" title="Admin Login" aria-label="Admin Login"><i class="fa-solid fa-user-lock"></i></a>
        </div>
    </div>
</div>

<!-- ===================== MAIN BAR ===================== -->
<nav class="navbar navbar-expand-xl mainbar sticky-top border-bottom py-3" id="mainbar" aria-label="Main">
    <div class="container">
        <a href="<?= site_url('/') ?>" class="navbar-brand m-0">
            <?php if (is_file(FCPATH . $logoFile)): ?>
                <img src="<?= base_url($logoFile) ?>" alt="<?= esc(ucwords(strtolower($company3)) . ' logo - Home', 'attr') ?>" class="brand-logo-img" loading="eager" fetchpriority="high" decoding="async">
            <?php else: ?>
                <span class="d-block fw-bolder text-uppercase lh-sm fs-6" style="max-width: 170px;"><?= esc($company3) ?></span>
            <?php endif; ?>
        </a>

        <!-- Desktop: inline menu | Mobile: slide-in panel (Bootstrap offcanvas) -->
        <div class="offcanvas-xl offcanvas-end ms-xl-auto" tabindex="-1" id="mainMenu" aria-labelledby="mainMenuLabel">
            <!-- Mobile panel header -->
            <div class="offcanvas-header m-head text-white align-items-start">
                <div>
                    <p class="offcanvas-title h5 fw-bold text-uppercase lh-sm mb-1" id="mainMenuLabel"><?= esc($company3) ?></p>
                    <small class="m-head-sub d-block"><?= esc($tagline ?? '') ?></small>
                </div>
                <button type="button" class="btn-close btn-close-white flex-shrink-0 ms-3" data-bs-dismiss="offcanvas" data-bs-target="#mainMenu" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body flex-column flex-xl-row">
                <small class="m-label text-uppercase fw-bold d-xl-none mb-2">Menu</small>
                <ul class="navbar-nav align-items-xl-center gap-1">
                    <li class="nav-item"><a class="nav-link<?= $isActive(['home']) ?>" href="<?= site_url('/') ?>"><i class="fa-solid fa-house m-ico d-xl-none"></i>Home</a></li>
                    <?= $dropdown('About Us', $aboutItems, '', '', 'fa-building') ?>
                    <?= $dropdown('Services', $serviceItems, 'services', 'View All Services', 'fa-truck-fast') ?>
                    <li class="nav-item"><a class="nav-link<?= $isActive(['blog', 'blog-details']) ?>" href="<?= site_url('blog') ?>"><i class="fa-solid fa-newspaper m-ico d-xl-none"></i>Blog</a></li>
                    <li class="nav-item"><a class="nav-link<?= $isActive(['city']) ?>" href="<?= site_url('city') ?>"><i class="fa-solid fa-map-location-dot m-ico d-xl-none"></i>States</a></li>
                    <li class="nav-item"><a class="nav-link<?= $isActive(['contact']) ?>" href="<?= site_url('contact') ?>"><i class="fa-solid fa-envelope m-ico d-xl-none"></i>Contact Us</a></li>
                </ul>

                <!-- Mobile-only: contact card + Get Quote -->
                <div class="d-xl-none mt-4">
                    <small class="m-label text-uppercase fw-bold d-block mb-2">Get in Touch</small>
                    <div class="m-contact rounded-4 p-3 d-grid gap-3">
                        <a href="<?= $telLink ?>" class="d-flex align-items-center gap-3 text-decoration-none">
                            <span class="m-contact-ico rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0"><i class="fa-solid fa-phone-volume"></i></span>
                            <span class="lh-sm"><small class="d-block m-contact-label">Call Us Anytime</small><strong><?= esc($phone) ?></strong></span>
                        </a>
                        <a href="<?= esc($mailhtml) ?>" class="d-flex align-items-center gap-3 text-decoration-none">
                            <span class="m-contact-ico rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0"><i class="fa-solid fa-envelope"></i></span>
                            <span class="lh-sm text-break"><small class="d-block m-contact-label">Email Us</small><strong><?= esc($mail) ?></strong></span>
                        </a>
                        <a href="<?= site_url('contact') ?>" class="btn btn-quote rounded-pill py-3 fw-bold d-flex align-items-center justify-content-center gap-2">
                            Get Free Quote <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                    <?php if ($socials): ?>
                        <div class="d-flex justify-content-center gap-2 mt-3">
                            <?php foreach ($socials as $icon => $url): ?>
                                <a href="<?= esc($url) ?>" target="_blank" rel="noopener" class="m-social rounded-circle d-inline-flex align-items-center justify-content-center"><i class="fa-brands <?= $icon ?>"></i></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 ms-auto ms-xl-4">
            <!-- CTA box: Get Quote + Phone -->
            <div class="cta-box d-flex align-items-center gap-2 p-2 rounded-pill border">
                <a href="<?= site_url('contact') ?>" class="btn btn-quote rounded-pill ps-4 pe-2 py-2 fw-bold d-none d-sm-inline-flex align-items-center gap-3">
                    Get Quote
                    <span class="quote-arrow rounded-circle d-inline-flex align-items-center justify-content-center"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="<?= $telLink ?>" class="phone-box d-flex align-items-center gap-3 rounded-pill p-1 pe-xxl-4 border" aria-label="Call <?= esc($phone, 'attr') ?>">
                    <span class="phone-icon rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0">
                        <i class="fa-solid fa-phone-volume"></i>
                        <span class="phone-online position-absolute top-0 end-0 rounded-circle border border-2 border-white"></span>
                    </span>
                    <span class="d-none d-xxl-flex flex-column lh-sm">
                        <small class="phone-label fw-semibold text-uppercase">Call Us Anytime</small>
                        <strong class="phone-number"><?= esc($phone) ?></strong>
                    </span>
                </a>
            </div>
            <button class="navbar-toggler border-0 shadow-none px-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#mainMenu" aria-controls="mainMenu" aria-label="Open menu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </div>
</nav>

<script>
// Main bar shadow after scrolling (Bootstrap "shadow-sm" class)
window.addEventListener('scroll', function () {
    document.getElementById('mainbar').classList.toggle('shadow-sm', window.scrollY > 40);
}, { passive: true });
</script>
