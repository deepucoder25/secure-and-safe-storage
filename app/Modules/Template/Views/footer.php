<?php
/* --------------------------------------------------------------------------
   FOOTER — links same as the header navbar
   -------------------------------------------------------------------------- */
$ftQuickLinks = [
    '/'        => 'Home',
    'about'    => 'About Us',
    'services' => 'Our Services',
    'blog'     => 'Blog',
    'city'     => 'States',
    'faqs'     => 'FAQs',
    'reviews'  => 'Reviews',
    'contact'  => 'Contact Us',
];

// Services come from ServiceModel (same list as the navbar "Services" dropdown)
$ftServices = (new \Modules\Services\Models\ServiceModel())->getAll();

// Small trust badges under the company text
$ftBadges = [
    ['icon' => 'fa-shield-halved',      'label' => 'Safe Packing'],
    ['icon' => 'fa-clock-rotate-left',  'label' => 'On-Time Delivery'],
    ['icon' => 'fa-user-group',         'label' => 'Professional Team'],
    ['icon' => 'fa-heart',              'label' => 'Customer Satisfaction'],
];

// Social icons (set real URLs in app/Config/Site.php)
$ftSocials = [ // icon => [url, label]
    'fa-facebook-f'  => [$facebookhtml ?? '#', 'Facebook'],
    'fa-instagram'   => [$instagramhtml ?? '#', 'Instagram'],
    'fa-x-twitter'   => [$twitterhtml ?? '#', 'X (Twitter)'],
    'fa-youtube'     => [$youtubehtml ?? '#', 'YouTube'],
    'fa-linkedin-in' => [$linkedinhtml ?? '#', 'LinkedIn'],
];

// Company name: last word highlighted (e.g. "SECURE AND SAFE" + "STORAGE")
$ftNameWords = explode(' ', trim($company3 ?? ''));
$ftNameLast  = count($ftNameWords) > 1 ? array_pop($ftNameWords) : '';
$ftNameFirst = implode(' ', $ftNameWords);

$ftTel      = 'tel:' . preg_replace('/[^0-9+]/', '', $phone ?? '');
$ftLogoFile = 'assets/img/logo/logo.webp';
?>
<footer class="site-footer position-relative">

    <!-- ===================== MAIN COLUMNS ===================== -->
    <div class="position-relative">
        <!-- Right side decoration: "Pack Move Settle" (very wide screens) -->
        <div class="ft-deco position-absolute">
            <div class="ft-script fs-1 ps-4 pt-5" style="transform: rotate(-8deg);">Pack<br>Move<br>Settle <i class="fa-solid fa-heart fs-5" style="color: var(--ft-accent);"></i></div>
            <i class="fa-solid fa-house position-absolute bottom-0 end-0 me-3" style="font-size: 4rem; color: #d6ecfb;"></i>
        </div>

        <div class="container py-5">
            <div class="row g-4 g-lg-0">

                <!-- Company -->
                <div class="ft-col col-lg-4 pe-lg-5">
                    <a href="<?= site_url('/') ?>" class="d-inline-block mb-2">
                        <?php if (is_file(FCPATH . $ftLogoFile)): ?>
                            <img src="<?= base_url($ftLogoFile) ?>" alt="<?= esc(ucwords(strtolower($company3 ?? '')) . ' logo - Secure Storage, Packers and Movers in ' . ($addressRegion ?? ''), 'attr') ?>" class="img-fluid" style="max-height: 110px;" loading="lazy" decoding="async">
                        <?php else: ?>
                            <span class="d-block fs-3 fw-bolder text-uppercase lh-sm">
                                <span class="ft-heading"><?= esc($ftNameFirst) ?></span>
                                <span class="ft-accent"><?= esc($ftNameLast) ?></span>
                            </span>
                        <?php endif; ?>
                    </a>
                    <p class="ft-heading fw-semibold mb-3 ft-underline"><?= esc($tagline ?? '') ?></p>
                    <p class="mb-4"><?= esc($company3 ?? '') ?> provides safe, reliable and affordable storage and relocation solutions for your home, office and vehicle. We make your move stress-free and seamless.</p>

                    <div class="row row-cols-4 g-2 text-center small">
                        <?php foreach ($ftBadges as $b): ?>
                            <div class="col">
                                <span class="ft-icon rounded-circle d-inline-flex align-items-center justify-content-center mb-2 fs-5"><i class="fa-solid <?= $b['icon'] ?>"></i></span>
                                <div class="lh-sm"><?= esc($b['label']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Quick links -->
                <div class="ft-col col-6 col-md-4 col-lg-2 px-lg-4">
                    <h2 class="ft-heading fw-bold fs-4 mb-4">Quick Links</h2>
                    <ul class="ft-links list-unstyled d-grid gap-3 mb-0">
                        <?php foreach ($ftQuickLinks as $url => $label): ?>
                            <li><a href="<?= site_url($url) ?>" class="d-inline-flex align-items-center gap-3"><i class="fa-solid fa-chevron-right ft-accent small"></i><?= esc($label) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Services -->
                <div class="ft-col col-6 col-md-4 col-lg-3 px-lg-4">
                    <h2 class="ft-heading fw-bold fs-4 mb-4">Our Services</h2>
                    <ul class="ft-links list-unstyled d-grid gap-2 mb-0">
                        <?php foreach ($ftServices as $svc): ?>
                            <li>
                                <a href="<?= site_url($svc['slug']) ?>" class="d-inline-flex align-items-center gap-3">
                                    <span class="ft-icon rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;"><i class="fa-solid <?= esc($svc['icon'] ?? 'fa-truck', 'attr') ?>"></i></span>
                                    <?= esc($svc['title']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="ft-col col-md-4 col-lg-3 ps-lg-4">
                    <h2 class="ft-heading fw-bold fs-4 mb-4">Contact Us</h2>
                    <ul class="list-unstyled d-grid gap-4 mb-0">
                        <li class="d-flex gap-3">
                            <span class="ft-icon rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 fs-5"><i class="fa-solid fa-location-dot"></i></span>
                            <span class="small"><?= esc($address ?? '') ?></span>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <span class="ft-icon rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 fs-5"><i class="fa-solid fa-phone"></i></span>
                            <a href="<?= $ftTel ?>"><?= esc($phone ?? '') ?></a>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <span class="ft-icon rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 fs-5"><i class="fa-regular fa-envelope"></i></span>
                            <a href="<?= esc($mailhtml ?? '') ?>" class="text-break"><?= esc($mail ?? '') ?></a>
                        </li>
                        <?php if (!empty($companydomain)): ?>
                            <li class="d-flex align-items-center gap-3">
                                <span class="ft-icon rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 fs-5"><i class="fa-solid fa-globe"></i></span>
                                <a href="<?= base_url() ?>" class="text-break">www.<?= esc($companydomain) ?></a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================== WAVE ===================== -->
    <div class="position-relative">
        <svg class="ft-wave" viewBox="0 0 1440 110" preserveAspectRatio="none" aria-hidden="true">
            <defs>
                <linearGradient id="ftWaveL" x1="0" x2="1"><stop offset="0" style="stop-color: var(--ft-wave-left)"/><stop offset="1" stop-color="#1d4ed8"/></linearGradient>
                <linearGradient id="ftWaveR" x1="0" x2="1"><stop offset="0" stop-color="#7dd3fc"/><stop offset="1" style="stop-color: var(--ft-wave-right)"/></linearGradient>
            </defs>
            <path d="M1440,0 C1280,70 1080,95 860,100 L1440,110 Z" fill="url(#ftWaveR)"/>
            <path d="M0,40 C180,-5 420,10 600,75 C680,100 760,104 860,104 L0,110 Z" fill="url(#ftWaveL)"/>
            <rect x="0" y="100" width="1440" height="10" style="fill: var(--ft-bottom-bg)"/>
        </svg>
        <div class="ft-wave-text ft-script fs-3 position-absolute d-none d-md-block" style="color: #fff;">Moving Made Easy</div>
    </div>

    <!-- ===================== BOTTOM BAR ===================== -->
    <div class="ft-bottom">
        <div class="container py-4 d-flex flex-column flex-lg-row justify-content-between align-items-center gap-3 small text-center">
            <div>&copy; <?= date('Y') ?> <?= esc($company3 ?? '') ?>. All Rights Reserved.</div>
            <div class="vr d-none d-lg-block"></div>
            <div class="d-flex flex-wrap justify-content-center align-items-center gap-3">
                <a href="<?= site_url('privacy-policy') ?>">Privacy Policy</a>
                <span class="opacity-50">|</span>
                <a href="<?= site_url('terms-and-conditions') ?>">Terms &amp; Conditions</a>
                <span class="opacity-50">|</span>
                <a href="<?= site_url('faqs') ?>">FAQs</a>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="fw-semibold text-white me-2">Follow Us</span>
                <?php foreach ($ftSocials as $icon => [$url, $label]): ?>
                    <a href="<?= esc($url) ?>" target="_blank" rel="noopener" class="ft-social rounded-circle d-inline-flex align-items-center justify-content-center" aria-label="<?= esc(ucwords(strtolower($company3 ?? '')) . ' on ' . $label, 'attr') ?>" title="<?= esc($label, 'attr') ?>"><i class="fa-brands <?= $icon ?>" aria-hidden="true"></i></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</footer>

<!-- ===================== FLOATING BUTTONS: Call / WhatsApp / Get Quote ===================== -->
<!-- Desktop & tablet: round buttons stacked at bottom-right (label slides out on hover) -->
<div class="fab-stack position-fixed d-none d-md-flex flex-column align-items-end gap-3">
    <button type="button" class="fab fab-quote rounded-pill border-0 d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#qteModal" aria-label="Get Quote">
        <span class="fab-label fw-bold">Get Quote</span>
        <span class="fab-ico rounded-circle d-inline-flex align-items-center justify-content-center"><i class="fa-solid fa-file-invoice"></i></span>
    </button>
    <a href="<?= esc($whatsapphtml ?? '#') ?>" target="_blank" rel="noopener" class="fab fab-wa rounded-pill d-flex align-items-center" aria-label="WhatsApp">
        <span class="fab-label fw-bold">WhatsApp</span>
        <span class="fab-ico rounded-circle d-inline-flex align-items-center justify-content-center"><i class="fa-brands fa-whatsapp"></i></span>
    </a>
    <a href="<?= $ftTel ?>" class="fab fab-call rounded-pill d-flex align-items-center" aria-label="Call <?= esc($phone ?? '', 'attr') ?>">
        <span class="fab-label fw-bold">Call Now</span>
        <span class="fab-ico rounded-circle d-inline-flex align-items-center justify-content-center"><i class="fa-solid fa-phone-volume"></i></span>
    </a>
</div>

<!-- Mobile: fixed bottom bar with 3 buttons -->
<div class="fab-bar position-fixed bottom-0 start-0 end-0 d-flex d-md-none gap-2 p-2">
    <a href="<?= $ftTel ?>" class="fab-call flex-fill rounded-3 d-flex flex-column align-items-center justify-content-center py-2 fw-semibold small">
        <i class="fa-solid fa-phone-volume fs-5"></i> Call
    </a>
    <a href="<?= esc($whatsapphtml ?? '#') ?>" target="_blank" rel="noopener" class="fab-wa flex-fill rounded-3 d-flex flex-column align-items-center justify-content-center py-2 fw-semibold small">
        <i class="fa-brands fa-whatsapp fs-5"></i> WhatsApp
    </a>
    <button type="button" class="fab-quote flex-fill rounded-3 border-0 d-flex flex-column align-items-center justify-content-center py-2 fw-semibold small" data-bs-toggle="modal" data-bs-target="#qteModal">
        <i class="fa-solid fa-file-invoice fs-5"></i> Get Quote
    </button>
</div>

<!-- Quote Modal Component (Callable site-wide) -->
<?= view('Modules\Contacts\Views\quotemodal') ?>

<!-- Bootstrap 5 JS Bundle CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/form.js') ?>"></script>

</body>
</html>
