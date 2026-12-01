<?php
/**
 * City list widget (home page) - areas we serve
 * Styles: public/assets/css/style.css → "HOME WIDGETS / CITY LIST"
 * Uses Site.php variables directly ($addressRegion)
 * Locality names exist in Modules/City/Views/data/bangalore.php, so every link opens a valid city page.
 */
$cityStateSlug = 'bangalore';

$localities = [
    'Electronics City', 'Bommanahalli', 'Hongasandra', 'Hosur Road',
    'Hsr Layout', 'Koramangala', 'Bellandur', 'Attibele',
    'Indiranagar', 'Domlur', 'Jayanagar', 'J P Nagar',
    'Banashankari', 'Basavanagudi', 'Bannerghatta', 'Anekal',
    'Malleswaram', 'Rajajinagar', 'Mahadevapura', 'Marathahalli Colony',
];

$popularStates = [
    ['slug' => 'karnataka',   'name' => 'Karnataka'],
    ['slug' => 'tamil-nadu',  'name' => 'Tamil Nadu'],
    ['slug' => 'maharashtra', 'name' => 'Maharashtra'],
    ['slug' => 'telangana',   'name' => 'Telangana'],
    ['slug' => 'kerala',      'name' => 'Kerala'],
    ['slug' => 'delhi',       'name' => 'Delhi'],
    ['slug' => 'gujarat',     'name' => 'Gujarat'],
    ['slug' => 'west-bengal', 'name' => 'West Bengal'],
];

$citySlug = static fn (string $name): string => strtolower(str_replace(' ', '-', $name));
?>
<section class="ss-sec ss-city position-relative overflow-hidden py-5" id="areas-we-serve" aria-labelledby="city-title">
    <div class="container position-relative z-1 py-lg-3">

        <header class="ss-head text-center mx-auto mb-4 mb-lg-5">
            <div class="ss-kicker d-flex justify-content-center align-items-center gap-3 mb-3">
                <span class="ss-eyebrow d-inline-flex align-items-center gap-2 rounded-pill">
                    <i class="fa-solid fa-map-location-dot" aria-hidden="true"></i> Areas We Serve
                </span>
            </div>
            <h2 id="city-title" class="ss-title mb-2">Storage &amp; Moving <span class="ss-accent">Across <?= esc($addressRegion) ?></span></h2>
            <div class="ss-divider d-flex justify-content-center align-items-center gap-3 mb-3" aria-hidden="true">
                <i class="fa-solid fa-star"></i>
            </div>
            <p class="ss-lead mx-auto mb-0">From our facility in Electronic City, we provide secure storage, packing and moving services to every major locality in <?= esc($addressRegion) ?> and across India.</p>
        </header>

        <div class="row">

            <!-- Localities -->
            <div class="col-12">
                <div class="ss-city__panel h-100 rounded-4 p-3 p-md-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <h3 class="ss-city__panel-title fw-bold mb-0">Popular Localities in <?= esc($addressRegion) ?></h3>
                        <a href="<?= site_url('city/' . $cityStateSlug) ?>" class="ss-city__all fw-semibold text-decoration-none">
                            View all areas <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    <ul class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-2 list-unstyled mb-4">
                        <?php foreach ($localities as $loc): ?>
                            <li class="col">
                                <a href="<?= site_url('city/' . $cityStateSlug . '/' . $citySlug($loc)) ?>"
                                   class="ss-city__item d-flex align-items-center gap-2 h-100 rounded-3 text-decoration-none"
                                   title="Storage and Packers Movers in <?= esc($loc, 'attr') ?>, <?= esc($addressRegion, 'attr') ?>">
                                    <i class="fa-solid fa-location-dot ss-city__pin" aria-hidden="true"></i>
                                    <span class="flex-grow-1 text-truncate"><span class="visually-hidden">Storage and movers in </span><?= esc($loc) ?></span>
                                    <i class="fa-solid fa-chevron-right ss-city__go" aria-hidden="true"></i>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="ss-city__states rounded-4 p-3">
                        <p class="ss-city__states-title fw-semibold mb-2">
                            <i class="fa-solid fa-truck-fast" aria-hidden="true"></i> Moving out of <?= esc($addressRegion) ?>? We cover all of India
                        </p>
                        <ul class="d-flex flex-wrap gap-2 list-unstyled mb-0">
                            <?php foreach ($popularStates as $st): ?>
                                <li>
                                    <a href="<?= site_url('city/' . $st['slug']) ?>" class="ss-city__chip d-inline-block rounded-pill text-decoration-none" title="Packers and Movers in <?= esc($st['name'], 'attr') ?>">
                                        <?= esc($st['name']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                            <li>
                                <a href="<?= site_url('city') ?>" class="ss-city__chip ss-city__chip--all d-inline-block rounded-pill text-decoration-none">All States <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
