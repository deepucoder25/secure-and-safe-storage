<?php
/**
 * Testimonials page
 * Styles: public/assets/css/style.css → "TESTIMONIALS PAGE (.ss-tm-*)"
 * Data: $stats (average/total from reviews table, used in the rating pill)
 */

// Page banner (breadcrumb + H1 + intro) → app/Modules/About/Views/dynamic_breadcrumb.php
$bcTitle   = 'Customer Testimonials & Reviews';
$bcText    = ['Real feedback from customers who stored and moved with us in ' . $addressRegion . '.'];
$bcLinks   = [];
$bcCurrent = 'Testimonials';

$brandName   = ucwords(strtolower($company3));
$stats       = $stats ?? ['total' => 0, 'average' => 0];
$avg         = (float) $stats['average'];

// Featured stories (edit here)
$featured = [
    ['name' => 'Rajesh Sharma', 'meta' => 'IT Professional', 'route' => 'Mumbai → Bangalore', 'service' => 'Home Shifting',
     'text' => 'Exceptional service! They shifted our entire 3BHK from Mumbai to Bangalore in 48 hours without a single scratch on our crockery or glass furniture.'],
    ['name' => 'Pooja Kulkarni', 'meta' => 'Car Transport', 'route' => 'Pune → Delhi', 'service' => 'Car Carrier',
     'text' => 'Very polite team and punctual timing. The car carrier service was top-notch with live location tracking on WhatsApp.'],
    ['name' => 'Amit Verma', 'meta' => 'Operations Head', 'route' => 'Ahmedabad', 'service' => 'Office Relocation',
     'text' => 'We moved our office with 40 computer systems and files over the weekend. On Monday morning our team started work without any downtime!'],
];

$stars = static function (float $v): string {
    $h = '';
    for ($i = 1; $i <= 5; $i++) {
        $h .= $v >= $i ? '<i class="fa-solid fa-star"></i>' : ($v >= $i - 0.5 ? '<i class="fa-solid fa-star-half-stroke"></i>' : '<i class="fa-regular fa-star"></i>');
    }
    return $h;
};
?>
<?= view('Modules\About\Views\dynamic_breadcrumb', compact('bcTitle', 'bcText', 'bcLinks', 'bcCurrent'), ['saveData' => false]) ?>

<section class="ss-sec ss-tm py-5" aria-labelledby="tm-title">
    <div class="container py-lg-3">

        <!-- Intro + rating pill -->
        <header class="ss-head text-center mx-auto mb-5">
            <div class="ss-kicker d-flex justify-content-center align-items-center gap-3 mb-3">
                <span class="ss-eyebrow d-inline-flex align-items-center gap-2 rounded-pill">
                    <i class="fa-solid fa-heart" aria-hidden="true"></i> Testimonials
                </span>
            </div>
            <h2 id="tm-title" class="ss-title mb-3">Stories From <span class="ss-accent">Happy Customers</span></h2>
            <p class="ss-lead mx-auto mb-4">
                Families and businesses trust <?= esc($brandName) ?> with their homes, offices, vehicles and storage in
                <?= esc($addressRegion) ?>. Here’s what they say about our packers and movers and storage service.
            </p>
            <a href="<?= site_url('reviews') ?>" class="ss-tm__pill d-inline-flex flex-wrap align-items-center justify-content-center gap-2 text-decoration-none">
                <span class="ss-tm__pill-stars" role="img" aria-label="Average rating <?= esc(number_format($avg, 1), 'attr') ?> out of 5"><?= $stars($avg) ?></span>
                <strong><?= esc(number_format($avg, 1)) ?>/5</strong>
                <span class="ss-tm__pill-sep" aria-hidden="true"></span>
                <span><?= esc(number_format((int) $stats['total'])) ?> review<?= (int) $stats['total'] === 1 ? '' : 's' ?></span>
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </header>

        <!-- Featured stories -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($featured as $t): ?>
                <div class="col">
                    <figure class="ss-tm-card h-100 d-flex flex-column mb-0">
                        <i class="fa-solid fa-quote-right ss-tm-card__mark" aria-hidden="true"></i>
                        <div class="ss-tm-card__stars mb-3" role="img" aria-label="5 out of 5 stars"><?= $stars(5) ?></div>
                        <blockquote class="ss-tm-card__text flex-grow-1 mb-4"><p class="mb-0"><?= esc($t['text']) ?></p></blockquote>
                        <figcaption class="ss-tm-card__foot d-flex align-items-center gap-3">
                            <span class="ss-tm-card__avatar d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><?= esc(mb_substr($t['name'], 0, 1)) ?></span>
                            <span class="lh-sm flex-grow-1">
                                <strong class="ss-tm-card__name d-block"><?= esc($t['name']) ?></strong>
                                <small class="ss-tm-card__meta"><?= esc($t['route']) ?></small>
                            </span>
                            <span class="ss-tm-card__tag flex-shrink-0"><?= esc($t['service']) ?></span>
                        </figcaption>
                    </figure>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- CTA -->
        <div class="ss-tm__cta d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4 text-center text-lg-start mt-5">
            <div>
                <h2 class="ss-tm__cta-title mb-1">Moved or Stored With Us?</h2>
                <p class="ss-tm__cta-text mb-0">Share your experience and help other families in <?= esc($addressRegion) ?> choose with confidence.</p>
            </div>
            <div class="d-flex flex-wrap justify-content-center gap-2 flex-shrink-0">
                <a href="<?= site_url('reviews') ?>" class="btn ss-btn ss-btn--primary rounded-pill fw-semibold d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Write a Review
                </a>
                <a href="<?= site_url('contact-us') ?>" class="ss-tm__cta-call rounded-pill fw-semibold d-inline-flex align-items-center gap-2 text-decoration-none">
                    Get Free Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>
