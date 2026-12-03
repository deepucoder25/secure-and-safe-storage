<?php
// Page banner (breadcrumb + H1 + intro) → app/Modules/About/Views/dynamic_breadcrumb.php
$bcTitle   = 'Packers & Movers Across India';
$bcText    = ['Door-to-door moving, vehicle transport and storage across India.'];
$bcLinks   = [];
$bcCurrent = 'All India Locations';
?>
<?= view('Modules\About\Views\dynamic_breadcrumb', compact('bcTitle', 'bcText', 'bcLinks', 'bcCurrent'), ['saveData' => false]) ?>

<?php
/*
 * State images: put one image per state in public/assets/img/state/ named by slug,
 * e.g. delhi.webp, maharashtra.webp, uttar-pradesh.webp (.webp / .jpg / .png).
 * If no image is found, a coloured card with the state code is shown instead.
 */
$stateImg = static function (string $slug): ?string {
    foreach (['webp', 'jpg', 'jpeg', 'png'] as $ext) {
        $rel = "assets/img/state/{$slug}.{$ext}";
        if (is_file(FCPATH . $rel)) {
            return base_url($rel);
        }
    }
    return null;
};
?>
<section class="ss-sec ss-states py-5" aria-labelledby="states-title">
    <div class="container py-lg-3">

        <header class="ss-head text-center mx-auto mb-4 mb-lg-5">
            <div class="ss-kicker d-flex justify-content-center align-items-center gap-3 mb-3">
                <span class="ss-eyebrow d-inline-flex align-items-center gap-2 rounded-pill">
                    <i class="fa-solid fa-map-location-dot" aria-hidden="true"></i> Nationwide Network
                </span>
            </div>
            <h2 id="states-title" class="ss-title mb-2">Select Your <span class="ss-accent">State</span></h2>
            <div class="ss-divider d-flex justify-content-center align-items-center gap-3 mb-3" aria-hidden="true">
                <i class="fa-solid fa-star"></i>
            </div>
            <p class="ss-lead mx-auto mb-0">Choose your state to find trusted packers and movers, local shifting charges and secure storage near you.</p>
        </header>

        <ul class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 row-cols-xl-6 g-3 list-unstyled mb-0">
            <?php foreach ($states as $i => $st): ?>
                <?php $img = $stateImg($st['slug']); ?>
                <li class="col">
                    <a href="<?= site_url('city/' . $st['slug']) ?>" class="ss-state d-flex flex-column h-100 rounded-4 overflow-hidden text-decoration-none"
                       title="Packers and Movers in <?= esc($st['name'], 'attr') ?>">
                        <div class="ss-state__media position-relative d-block <?= $img ? '' : 'ss-state__media--empty ss-state--c' . (($i % 6) + 1) ?>">
                            <?php if ($img): ?>
                                <img src="<?= $img ?>" alt="Packers and movers in <?= esc($st['name'], 'attr') ?>"
                                     class="ss-state__img w-100 h-100" width="400" height="300" loading="lazy" decoding="async">
                            <?php else: ?>
                                <span class="ss-state__code position-absolute top-50 start-50 translate-middle fw-bold" aria-hidden="true"><?= esc($st['code']) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="ss-state__body d-flex align-items-center justify-content-between gap-2 p-2 px-3">
                            <div class="lh-sm text-truncate">
                                <h3 class="ss-state__name text-truncate mb-0"><?= esc($st['name']) ?></h3>
                                <small class="ss-state__sub">Packers &amp; Movers</small>
                            </div>
                            <span class="ss-state__go d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
                        </div>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

    </div>
</section>
