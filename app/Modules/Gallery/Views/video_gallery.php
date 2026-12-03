<?php
/**
 * Video Gallery page
 * Styles: public/assets/css/style.css → "GALLERY PAGES (.ss-gl-*)"
 */

// Page banner (breadcrumb + H1 + intro) → app/Modules/About/Views/dynamic_breadcrumb.php
$bcTitle   = 'Video Gallery';
$bcText    = ['Watch how we pack, move and store your belongings with care.'];
$bcLinks   = [];
$bcCurrent = 'Video Gallery';

$videos = $videos ?? [];
?>
<?= view('Modules\About\Views\dynamic_breadcrumb', compact('bcTitle', 'bcText', 'bcLinks', 'bcCurrent'), ['saveData' => false]) ?>

<section class="ss-sec ss-gl py-5" id="gallery">
    <div class="container py-lg-3">

        <?= view('Modules\Gallery\Views\gallery_head', ['active' => 'video', 'count' => count($videos), 'addressRegion' => $addressRegion], ['saveData' => false]) ?>

        <?php if (!empty($videos)): ?>
            <ul class="list-unstyled row row-cols-1 row-cols-md-2 g-4 mb-0">
                <?php foreach ($videos as $video):
                    $url = trim((string) ($video->video_url ?? ''));
                    if ($url === '') continue;
                    $title = trim((string) ($video->title ?? ''));
                ?>
                    <li class="col">
                        <article class="ss-gl-video h-100">
                            <div class="ratio ratio-16x9">
                                <iframe src="<?= esc($url, 'attr') ?>" title="<?= esc($title !== '' ? $title : 'Video', 'attr') ?>" loading="lazy"
                                        allow="accelerometer; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                            <?php if ($title !== ''): ?>
                                <h3 class="ss-gl-video__title d-flex align-items-center gap-2 mb-0">
                                    <i class="fa-solid fa-circle-play" aria-hidden="true"></i> <?= esc($title) ?>
                                </h3>
                            <?php endif; ?>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div class="ss-gl__empty text-center">
                <span class="ss-gl__empty-ico d-inline-flex align-items-center justify-content-center mb-3" aria-hidden="true"><i class="fa-solid fa-film"></i></span>
                <h3 class="ss-gl__empty-title mb-2">Videos Coming Soon</h3>
                <p class="ss-gl__empty-text mx-auto mb-4">We're recording videos of our packing, moving and storage process in <?= esc($addressRegion) ?>. Meanwhile, browse our photos or talk to our team.</p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="<?= site_url('photo-gallery') ?>" class="btn ss-btn ss-btn--primary rounded-pill fw-semibold d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-camera" aria-hidden="true"></i> View Photos
                    </a>
                    <a href="<?= site_url('contact-us') ?>" class="btn ss-btn ss-btn--outline rounded-pill fw-semibold d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i> Contact Us
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <?= view('Modules\Gallery\Views\gallery_cta', ['addressRegion' => $addressRegion, 'phone' => $phone, 'phonehtml' => $phonehtml], ['saveData' => false]) ?>
    </div>
</section>
