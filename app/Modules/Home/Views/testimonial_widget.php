<?php
/**
 * Testimonial widget (home page)
 * Styles: public/assets/css/style.css → "HOME WIDGETS / TESTIMONIALS"
 * Review/AggregateRating schema is already output in header.php, so no extra JSON-LD here.
 */

$testimonials = [
    ['name' => 'Rajesh Sharma',  'meta' => 'IT Professional, Mumbai to Bangalore', 'text' => 'Exceptional service! They shifted our entire 3BHK from Mumbai to Bangalore in 48 hours without a single scratch on our crockery or glass furniture.'],
    ['name' => 'Pooja Kulkarni', 'meta' => 'Pune to Delhi',                         'text' => 'Very polite team and punctual timing. The car carrier service was top-notch with live location tracking on WhatsApp.'],
    ['name' => 'Amit Verma',     'meta' => 'Operations Head, Ahmedabad',            'text' => 'We moved our office with 40 computer systems and files over the weekend. On Monday morning our team started work without any downtime!'],
];

$initials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name));
    return strtoupper(substr($parts[0], 0, 1) . substr(end($parts), 0, 1));
};
$ratingCountText = number_format((int) $ratingCount);
?>
<section class="ss-sec ss-testi position-relative overflow-hidden py-5" id="testimonials" aria-labelledby="testi-title">
    <div class="container position-relative z-1 py-lg-3">

        <header class="ss-head ss-head--light text-center mx-auto mb-4 mb-lg-5">
            <div class="ss-kicker d-flex justify-content-center align-items-center gap-3 mb-3">
                <span class="ss-eyebrow d-inline-flex align-items-center gap-2 rounded-pill">
                    <i class="fa-solid fa-comments" aria-hidden="true"></i> Testimonials
                </span>
            </div>
            <h2 id="testi-title" class="ss-title mb-2">What Our <span class="ss-accent">Customers Say</span></h2>
            <div class="ss-divider d-flex justify-content-center align-items-center gap-3 mb-3" aria-hidden="true">
                <i class="fa-solid fa-star"></i>
            </div>
            <p class="ss-lead mx-auto mb-0">Real experiences from families and businesses who trusted us with their belongings.</p>
        </header>

        <div class="ss-tscroll row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($testimonials as $t): ?>
                <div class="col">
                    <figure class="ss-tcard position-relative d-flex flex-column h-100 rounded-4 p-4 mb-0">
                        <i class="ss-tcard__quote fa-solid fa-quote-right position-absolute" aria-hidden="true"></i>
                        <div class="ss-tcard__stars mb-3" role="img" aria-label="5 out of 5 stars">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        </div>
                        <blockquote class="ss-tcard__text flex-grow-1 mb-4">
                            <p class="mb-0">&ldquo;<?= esc($t['text']) ?>&rdquo;</p>
                        </blockquote>
                        <figcaption class="d-flex align-items-center gap-3 pt-3 ss-tcard__author">
                            <span class="ss-tcard__avatar d-flex align-items-center justify-content-center rounded-circle text-white fw-semibold flex-shrink-0" aria-hidden="true"><?= esc($initials($t['name'])) ?></span>
                            <span class="lh-sm">
                                <cite class="ss-tcard__name d-block fst-normal fw-semibold"><?= esc($t['name']) ?></cite>
                                <small class="ss-tcard__meta"><?= esc($t['meta']) ?></small>
                            </span>
                        </figcaption>
                    </figure>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Rating summary -->
        <div class="ss-tsum d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 rounded-4 mt-5 p-3 px-md-4">
            <div class="d-flex align-items-center gap-3 text-center text-md-start">
                <span class="ss-tsum__score fw-bold lh-1"><?= esc($ratingValue) ?></span>
                <span>
                    <span class="ss-tcard__stars d-block mb-1" aria-hidden="true">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
                    </span>
                    <span class="ss-tsum__text">Rated <?= esc($ratingValue) ?>/5 by <strong><?= esc($ratingCountText) ?>+</strong> happy customers</span>
                </span>
            </div>
            <a href="<?= site_url('testimonials') ?>" class="btn ss-btn ss-btn--yellow rounded-pill fw-semibold d-inline-flex align-items-center gap-2">
                Read All Reviews <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>

    </div>
</section>
