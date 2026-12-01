<?php
/**
 * Process widget (home page)
 * Styles: public/assets/css/style.css → "HOME WIDGETS / PROCESS"
 */

$steps = [
    ['icon' => 'fa-clipboard-list',  'title' => 'Request a Quote',        'desc' => 'Share your storage or moving details with us and get a free, no-obligation quote instantly.'],
    ['icon' => 'fa-headset',         'title' => 'Free Consultation',      'desc' => 'Our experts understand your needs and suggest the best storage unit or moving plan for you.'],
    ['icon' => 'fa-box-open',        'title' => 'Packing & Preparation',  'desc' => 'We use high-quality packing materials and pack your items safely and securely.'],
    ['icon' => 'fa-truck-fast',      'title' => 'Safe Transportation',    'desc' => 'Your belongings are transported safely using well-maintained vehicles and optimised routes.'],
    ['icon' => 'fa-house-circle-check', 'title' => 'Store or Settle In',  'desc' => 'We store your goods in our secure facility or unload and help you settle in at your new place.'],
];

$promises = [
    ['icon' => 'fa-shield-halved', 'title' => 'Safe & Secure',      'desc' => 'Your belongings are 100% safe with us.'],
    ['icon' => 'fa-clock',         'title' => 'On-Time Delivery',   'desc' => 'We value your time and always deliver on time.'],
    ['icon' => 'fa-users',         'title' => 'Experienced Team',   'desc' => 'Trained professionals handle everything with care.'],
    ['icon' => 'fa-hand-holding-heart', 'title' => 'Customer First', 'desc' => 'Your satisfaction is our top priority.'],
    ['icon' => 'fa-headset',       'title' => '24/7 Support',       'desc' => 'We are always here to assist you, anytime.'],
];
?>
<section class="ss-sec ss-process position-relative overflow-hidden py-5" id="process" aria-labelledby="process-title">
    <div class="container position-relative z-1 py-lg-3">

        <!-- Heading row -->
        <header class="ss-head text-center mx-auto mb-4 mb-lg-5">
            <div class="ss-kicker d-flex justify-content-center align-items-center gap-3 mb-3">
                <span class="ss-eyebrow d-inline-flex align-items-center gap-2 rounded-pill">
                    <i class="fa-solid fa-route" aria-hidden="true"></i> Our Process
                </span>
            </div>
            <h2 id="process-title" class="ss-title mb-2">A Smooth Move <span class="ss-accent">Every Step of the Way</span></h2>
            <div class="ss-divider d-flex justify-content-center align-items-center gap-3 mb-3" aria-hidden="true">
                <i class="fa-solid fa-star"></i>
            </div>
            <p class="ss-lead mx-auto mb-0">We handle everything with care and precision, so you can relax and look forward to your new beginning.</p>
        </header>

        <!-- Steps -->
        <ol class="ss-steps row row-cols-2 row-cols-lg-5 gx-2 gx-sm-4 gy-4 list-unstyled mb-5">
            <?php foreach ($steps as $i => $step): ?>
                <li class="col">
                    <div class="ss-step position-relative h-100 text-center">
                        <div class="ss-step__body position-relative h-100">
                            <h3 class="ss-step__title mb-0"><?= esc($step['title']) ?></h3>
                            <span class="ss-step__bar d-block mx-auto" aria-hidden="true"></span>
                            <p class="ss-step__desc mb-0"><?= esc($step['desc']) ?></p>
                        </div>
                        <div class="ss-step__icon position-absolute rounded-circle" aria-hidden="true">
                            <span class="ss-step__circle d-flex align-items-center justify-content-center rounded-circle w-100 h-100">
                                <i class="fa-solid <?= esc($step['icon']) ?>"></i>
                            </span>
                        </div>
                        <span class="ss-step__num position-absolute rounded-pill fw-bold">Step <?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>

        <!-- Promises strip -->
        <ul class="ss-promise row row-cols-1 row-cols-sm-2 row-cols-lg-5 g-0 list-unstyled rounded-4 mb-0">
            <?php foreach ($promises as $p): ?>
                <li class="col">
                    <div class="ss-promise__item d-flex align-items-center gap-3 h-100 px-3 py-3">
                        <span class="ss-promise__icon d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"><i class="fa-solid <?= esc($p['icon']) ?>" aria-hidden="true"></i></span>
                        <span class="lh-sm">
                            <strong class="ss-promise__title d-block mb-1"><?= esc($p['title']) ?></strong>
                            <span class="ss-promise__desc"><?= esc($p['desc']) ?></span>
                        </span>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>

    </div>
</section>
