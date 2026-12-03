<?php
// Page banner (breadcrumb + H1 + intro) → app/Modules/About/Views/dynamic_breadcrumb.php
$bcTitle   = 'Packers and Movers in ' . $stateName;
$bcText    = ['Safe home shifting, office relocation and storage across ' . $stateName . '.'];
$bcLinks   = ['All States' => site_url('city')];
$bcCurrent = $stateName;
?>
<?= view('Modules\About\Views\dynamic_breadcrumb', compact('bcTitle', 'bcText', 'bcLinks', 'bcCurrent'), ['saveData' => false]) ?>

<?php
$otherStates = array_filter($allStates, static fn ($st) => $st['slug'] !== $stateSlug);
?>
<section class="ss-sec ss-states py-5" aria-labelledby="cities-title">
    <div class="container py-lg-3">

        <header class="ss-head text-center mx-auto mb-4 mb-lg-5">
            <div class="ss-kicker d-flex justify-content-center align-items-center gap-3 mb-3">
                <span class="ss-eyebrow d-inline-flex align-items-center gap-2 rounded-pill">
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i> <?= esc($stateName) ?> Moving Hubs
                </span>
            </div>
            <h2 id="cities-title" class="ss-title mb-2">Select Your Location in <span class="ss-accent"><?= esc($stateName) ?></span></h2>
            <div class="ss-divider d-flex justify-content-center align-items-center gap-3 mb-3" aria-hidden="true">
                <i class="fa-solid fa-star"></i>
            </div>
            <p class="ss-lead mx-auto mb-0">Choose your area for local shifting charges, secure storage options and a free, no-obligation moving quote.</p>
        </header>

        <ul class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-3 list-unstyled mb-5">
            <?php foreach ($cities as $i => $c):
                $cityName = is_array($c) ? ($c['nm'] ?? 'City') : (string) $c;
                $citySlug = strtolower(str_replace(' ', '-', $cityName));
            ?>
                <li class="col">
                    <a href="<?= site_url('city/' . $stateSlug . '/' . $citySlug) ?>" class="ss-area ss-state--c<?= ($i % 6) + 1 ?> d-flex align-items-center gap-3 h-100 rounded-4 p-3 text-decoration-none"
                       title="Packers and Movers in <?= esc($cityName, 'attr') ?>, <?= esc($stateName, 'attr') ?>">
                        <span class="ss-area__icon d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></span>
                        <div class="lh-sm text-truncate flex-grow-1">
                            <h3 class="ss-area__name text-truncate mb-1"><?= esc($cityName) ?></h3>
                            <small class="ss-area__sub">Packers &amp; Movers</small>
                        </div>
                        <span class="ss-state__go d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <?php if (!empty($otherStates)): ?>
            <!-- Other states -->
            <div class="ss-city__states rounded-4 p-3 p-md-4">
                <h2 class="ss-city__states-title fw-bold mb-3 fs-6">
                    <i class="fa-solid fa-truck-fast" aria-hidden="true"></i> Moving out of <?= esc($stateName) ?>? We also serve
                </h2>
                <ul class="d-flex flex-wrap gap-2 list-unstyled mb-0">
                    <?php foreach ($otherStates as $st): ?>
                        <li>
                            <a href="<?= site_url('city/' . $st['slug']) ?>" class="ss-city__chip d-inline-block rounded-pill text-decoration-none" title="Packers and Movers in <?= esc($st['name'], 'attr') ?>">
                                <?= esc($st['name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

    </div>
</section>
