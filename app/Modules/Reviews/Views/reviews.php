<?php
/**
 * Reviews page
 * Styles: public/assets/css/style.css → "REVIEWS PAGE (.ss-rv-*)"
 * Data: $reviews, $stats (average/total/byStar from DB), $star_filter, $total_rows, $per_page, $offset
 */

// Page banner (breadcrumb + H1 + intro) → app/Modules/About/Views/dynamic_breadcrumb.php
$bcTitle   = 'Customer Reviews & Ratings';
$bcText    = ['Genuine ratings and reviews for our storage and packers and movers services in ' . $addressRegion . '.'];
$bcLinks   = [];
$bcCurrent = 'Reviews';

$stats   = $stats ?? ['total' => 0, 'average' => 0, 'byStar' => [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0]];
$avg     = (float) $stats['average'];
$total   = (int) $stats['total'];

/** Renders 5 star icons (full / half / empty) for a rating. */
$starIcons = static function (float $value): string {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($value >= $i) {
            $html .= '<i class="fa-solid fa-star"></i>';
        } elseif ($value >= $i - 0.5) {
            $html .= '<i class="fa-solid fa-star-half-stroke"></i>';
        } else {
            $html .= '<i class="fa-regular fa-star"></i>';
        }
    }
    return $html;
};
?>
<?= view('Modules\About\Views\dynamic_breadcrumb', compact('bcTitle', 'bcText', 'bcLinks', 'bcCurrent'), ['saveData' => false]) ?>

<section class="ss-sec ss-rv py-5" id="reviewsContainer" aria-labelledby="rv-title">
    <div class="container py-lg-3">
        <div class="row g-4 g-lg-5">

            <!-- Left: rating summary -->
            <aside class="col-lg-4">
                <div class="ss-rv__summary">
                    <h2 id="rv-title" class="ss-rv__summary-title mb-3">What Our Customers Say</h2>

                    <div class="ss-rv__score d-flex align-items-center gap-3 mb-4">
                        <span class="ss-rv__score-num"><?= esc(number_format($avg, 1)) ?></span>
                        <div>
                            <div class="ss-rv__stars" role="img" aria-label="Average rating <?= esc(number_format($avg, 1), 'attr') ?> out of 5"><?= $starIcons($avg) ?></div>
                            <small class="ss-rv__score-sub">Based on <?= esc(number_format($total)) ?> review<?= $total === 1 ? '' : 's' ?></small>
                        </div>
                    </div>

                    <!-- Rating breakdown doubles as the star filter (plain links, works without JS) -->
                    <nav aria-label="Filter reviews by rating">
                        <ul class="list-unstyled d-grid gap-2 mb-4">
                            <li>
                                <a href="<?= site_url('reviews') ?>#reviewsContainer" class="ss-rv__bar-link ss-rv__bar-link--all d-flex align-items-center justify-content-between text-decoration-none<?= empty($star_filter) ? ' is-active' : '' ?>"<?= empty($star_filter) ? ' aria-current="true"' : '' ?>>
                                    <span>All reviews</span>
                                    <span class="ss-rv__bar-count"><?= esc(number_format($total)) ?></span>
                                </a>
                            </li>
                            <?php foreach ($stats['byStar'] as $s => $count):
                                $pct    = $total ? round($count / $total * 100) : 0;
                                $active = ((int) $star_filter === (int) $s);
                            ?>
                                <li>
                                    <a href="<?= site_url('reviews?star=' . $s) ?>#reviewsContainer" class="ss-rv__bar-link d-flex align-items-center gap-2 text-decoration-none<?= $active ? ' is-active' : '' ?>"<?= $active ? ' aria-current="true"' : '' ?>>
                                        <span class="ss-rv__bar-label flex-shrink-0"><?= $s ?> <i class="fa-solid fa-star" aria-hidden="true"></i></span>
                                        <span class="ss-rv__bar flex-grow-1" aria-hidden="true"><span style="width: <?= $pct ?>%"></span></span>
                                        <span class="ss-rv__bar-count flex-shrink-0"><?= $count ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>

                    <button type="button" class="btn ss-btn ss-btn--primary rounded-pill fw-semibold w-100 d-inline-flex align-items-center justify-content-center gap-2" data-bs-toggle="modal" data-bs-target="#reviewModal">
                        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Write a Review
                    </button>
                    <p class="ss-rv__note mb-0 mt-3"><i class="fa-solid fa-lock" aria-hidden="true"></i> Your email address is never shown publicly.</p>
                </div>
            </aside>

            <!-- Right: reviews -->
            <div class="col-lg-8">

                <!-- Live success alert (after AJAX submit) -->
                <div id="pageSuccessAlert" class="alert alert-success alert-dismissible fade show rounded-4 d-none" role="status">
                    <i class="fa-solid fa-circle-check me-2" aria-hidden="true"></i><span id="pageSuccessText">Thank you! Your review has been submitted successfully.</span>
                    <button type="button" class="btn-close" onclick="document.getElementById('pageSuccessAlert').classList.add('d-none')" aria-label="Close"></button>
                </div>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show rounded-4" role="status">
                        <i class="fa-solid fa-circle-check me-2" aria-hidden="true"></i><?= esc(session()->getFlashdata('success')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-4" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2" aria-hidden="true"></i><?= esc(session()->getFlashdata('error')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="ss-rv__list-head d-flex align-items-center justify-content-between gap-2 mb-3">
                    <p class="mb-0">
                        <?php if (!empty($star_filter)): ?>
                            Showing <strong><?= (int) $total_rows ?></strong> <?= (int) $star_filter ?>-star review<?= (int) $total_rows === 1 ? '' : 's' ?>
                        <?php else: ?>
                            Showing <strong><?= (int) $total_rows ?></strong> review<?= (int) $total_rows === 1 ? '' : 's' ?>
                        <?php endif; ?>
                    </p>
                    <?php if (!empty($star_filter)): ?>
                        <a href="<?= site_url('reviews') ?>#reviewsContainer" class="ss-rv__clear text-decoration-none"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Clear filter</a>
                    <?php endif; ?>
                </div>

                <div class="row row-cols-1 row-cols-md-2 g-4" id="reviewsList">
                    <?php if (!empty($reviews)): ?>
                        <?php foreach ($reviews as $r):
                            $starsCount = max(1, min(5, (int) ($r->stars ?? 5)));
                            $pDate      = !empty($r->posted_date) ? date('M d, Y', strtotime($r->posted_date)) : '';
                            $isoDate    = !empty($r->posted_date) ? date('Y-m-d', strtotime($r->posted_date)) : '';
                            $place      = trim((string) ($r->city ?: $r->r_title));
                            $photos     = array_filter(array_map('trim', explode(',', (string) ($r->r_img ?? ''))));
                            $reply      = trim((string) ($r->admin_reply ?? ''));
                        ?>
                            <div class="col">
                                <article class="ss-rv-card h-100 d-flex flex-column">
                                    <i class="fa-solid fa-quote-right ss-rv-card__q" aria-hidden="true"></i>

                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                        <div class="ss-rv__stars ss-rv__stars--sm" role="img" aria-label="<?= $starsCount ?> out of 5 stars"><?= $starIcons($starsCount) ?></div>
                                        <?php if ($pDate): ?><time class="ss-rv-card__date" datetime="<?= esc($isoDate, 'attr') ?>"><?= esc($pDate) ?></time><?php endif; ?>
                                    </div>

                                    <p class="ss-rv-card__text flex-grow-1 mb-3"><?= nl2br(esc($r->r_desc ?? '')) ?></p>

                                    <?php if ($photos): ?>
                                        <div class="d-flex flex-wrap gap-2 mb-3">
                                            <?php foreach ($photos as $ph): ?>
                                                <a href="<?= esc(base_url($ph), 'attr') ?>" target="_blank" rel="noopener">
                                                    <img src="<?= esc(base_url($ph), 'attr') ?>" class="ss-rv-card__photo" width="60" height="60" loading="lazy" alt="Photo shared by <?= esc($r->name ?? 'customer', 'attr') ?>">
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($reply !== ''): ?>
                                        <div class="ss-rv-card__reply mb-3">
                                            <strong class="d-block mb-1"><i class="fa-solid fa-reply" aria-hidden="true"></i> Reply from <?= esc(ucwords(strtolower($company3))) ?></strong>
                                            <p class="mb-0"><?= nl2br(esc($reply)) ?></p>
                                        </div>
                                    <?php endif; ?>

                                    <footer class="ss-rv-card__foot d-flex align-items-center gap-3">
                                        <span class="ss-rv-card__avatar d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><?= esc(strtoupper(mb_substr((string) ($r->name ?: 'C'), 0, 1))) ?></span>
                                        <div class="lh-sm">
                                            <strong class="ss-rv-card__name d-block"><?= esc($r->name ?: 'Customer') ?></strong>
                                            <?php if ($place !== ''): ?>
                                                <small class="ss-rv-card__place"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> <?= esc($place) ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </footer>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 w-100" id="initialEmptyAlert">
                            <div class="ss-rv__empty text-center">
                                <i class="fa-regular fa-star" aria-hidden="true"></i>
                                <h3 class="mb-2"><?= !empty($star_filter) ? 'No ' . (int) $star_filter . '-star reviews yet' : 'No reviews yet' ?></h3>
                                <p class="mb-3">Be the first to share your experience with us.</p>
                                <button type="button" class="btn ss-btn ss-btn--primary rounded-pill fw-semibold" data-bs-toggle="modal" data-bs-target="#reviewModal">Write a Review</button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total_rows > $per_page):
                    $totalPages  = (int) ceil($total_rows / $per_page);
                    $filterQuery = !empty($star_filter) ? ('&star=' . (int) $star_filter) : '';
                ?>
                    <nav class="d-flex justify-content-center mt-5" id="reviewsPagination" aria-label="Reviews pages">
                        <ul class="ss-rv__pages list-unstyled d-flex flex-wrap gap-2 mb-0">
                            <?php for ($i = 0; $i < $totalPages; $i++):
                                $currOffset = $i * $per_page;
                                $isCurrent  = ($currOffset == $offset);
                            ?>
                                <li>
                                    <a class="ss-rv__page d-inline-flex align-items-center justify-content-center text-decoration-none<?= $isCurrent ? ' is-active' : '' ?>"
                                       href="<?= site_url('reviews?per_page=' . $currOffset . $filterQuery) ?>#reviewsContainer"<?= $isCurrent ? ' aria-current="page"' : '' ?>><?= $i + 1 ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<?= view('Modules\Reviews\Views\reviewmodal') ?>

<script>
// Add the just-submitted review to the top of the list (text set via textContent, never innerHTML)
function prependReviewCard(r) {
    const list = document.getElementById('reviewsList');
    if (!list) return;
    const empty = document.getElementById('initialEmptyAlert');
    if (empty) empty.remove();

    const stars = Math.max(1, Math.min(5, parseInt(r.stars, 10) || 5));
    const col = document.createElement('div');
    col.className = 'col';
    col.innerHTML =
        '<article class="ss-rv-card ss-rv-card--new h-100 d-flex flex-column">' +
            '<i class="fa-solid fa-quote-right ss-rv-card__q" aria-hidden="true"></i>' +
            '<div class="d-flex align-items-center justify-content-between gap-2 mb-3">' +
                '<div class="ss-rv__stars ss-rv__stars--sm">' +
                    '<i class="fa-solid fa-star"></i>'.repeat(stars) + '<i class="fa-regular fa-star"></i>'.repeat(5 - stars) +
                '</div>' +
                '<span class="ss-rv-card__badge">Just now</span>' +
            '</div>' +
            '<p class="ss-rv-card__text flex-grow-1 mb-3"></p>' +
            '<footer class="ss-rv-card__foot d-flex align-items-center gap-3">' +
                '<span class="ss-rv-card__avatar d-inline-flex align-items-center justify-content-center flex-shrink-0"></span>' +
                '<div class="lh-sm"><strong class="ss-rv-card__name d-block"></strong><small class="ss-rv-card__place"></small></div>' +
            '</footer>' +
        '</article>';

    col.querySelector('.ss-rv-card__text').textContent = r.r_desc || '';
    col.querySelector('.ss-rv-card__avatar').textContent = (r.name || 'C').charAt(0).toUpperCase();
    col.querySelector('.ss-rv-card__name').textContent = r.name || 'Customer';
    col.querySelector('.ss-rv-card__place').textContent = r.city ? '\u{1F4CD} ' + r.city : '';
    list.prepend(col);
}
</script>
