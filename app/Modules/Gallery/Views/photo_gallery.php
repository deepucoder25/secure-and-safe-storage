<?php
/**
 * Photo Gallery page
 * Styles: public/assets/css/style.css → "GALLERY PAGES (.ss-gl-*)"
 * Click a photo → full-size view via CSS :target lightbox (no JS).
 */

// Page banner (breadcrumb + H1 + intro) → app/Modules/About/Views/dynamic_breadcrumb.php
$bcTitle   = 'Photo Gallery';
$bcText    = ['A look inside our storage facility and moving operations.'];
$bcLinks   = [];
$bcCurrent = 'Photo Gallery';

$brandName = ucwords(strtolower($company3));
$photos    = $photos ?? [];
?>
<?= view('Modules\About\Views\dynamic_breadcrumb', compact('bcTitle', 'bcText', 'bcLinks', 'bcCurrent'), ['saveData' => false]) ?>

<section class="ss-sec ss-gl py-5" id="gallery">
    <div class="container py-lg-3">

        <?= view('Modules\Gallery\Views\gallery_head', ['active' => 'photo', 'count' => count($photos), 'addressRegion' => $addressRegion], ['saveData' => false]) ?>

        <?php if (!empty($photos)): ?>
            <ul class="ss-gl__grid list-unstyled row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4 mb-0">
                <?php foreach ($photos as $i => $photo):
                    $file  = trim((string) ($photo->image ?? ''));
                    if ($file === '') continue;
                    $full  = base_url('assets/uploads/gallery/' . rawurlencode($file));
                    $thumb = is_file(FCPATH . 'assets/uploads/gallery/thumb/' . $file) ? base_url('assets/uploads/gallery/thumb/' . rawurlencode($file)) : $full;
                    $title = trim((string) ($photo->title ?? ''));
                    $album = trim((string) ($photo->album_name ?? ''));
                    $alt   = $title !== '' ? $title . ' - ' . $brandName . ', ' . $addressRegion : $brandName . ' storage and moving photo ' . ($i + 1);
                    $id    = 'photo-' . (int) $photo->auto_id;
                ?>
                    <li class="col">
                        <a href="#<?= $id ?>" class="ss-gl-card d-block text-decoration-none">
                            <span class="ss-gl-card__media d-block">
                                <img src="<?= esc($thumb, 'attr') ?>" alt="<?= esc($alt, 'attr') ?>" class="ss-gl-card__img" width="600" height="450" loading="lazy" decoding="async">
                                <span class="ss-gl-card__zoom d-inline-flex align-items-center justify-content-center" aria-hidden="true"><i class="fa-solid fa-expand"></i></span>
                            </span>
                            <?php if ($title !== '' || $album !== ''): ?>
                                <span class="ss-gl-card__body d-block">
                                    <?php if ($album !== ''): ?><span class="ss-gl-card__tag"><?= esc($album) ?></span><?php endif; ?>
                                    <?php if ($title !== ''): ?><span class="ss-gl-card__title d-block"><?= esc($title) ?></span><?php endif; ?>
                                </span>
                            <?php endif; ?>
                        </a>

                        <!-- Lightbox -->
                        <div class="ss-gl-box" id="<?= $id ?>" role="dialog" aria-label="<?= esc($title !== '' ? $title : 'Photo', 'attr') ?>">
                            <a href="#gallery" class="ss-gl-box__bg" aria-label="Close"></a>
                            <figure class="ss-gl-box__fig mb-0">
                                <img src="<?= esc($full, 'attr') ?>" alt="<?= esc($alt, 'attr') ?>" loading="lazy">
                                <?php if ($title !== ''): ?><figcaption><?= esc($title) ?></figcaption><?php endif; ?>
                            </figure>
                            <a href="#gallery" class="ss-gl-box__close d-inline-flex align-items-center justify-content-center text-decoration-none" aria-label="Close"><i class="fa-solid fa-xmark" aria-hidden="true"></i></a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div class="ss-gl__empty text-center">
                <span class="ss-gl__empty-ico d-inline-flex align-items-center justify-content-center mb-3" aria-hidden="true"><i class="fa-solid fa-images"></i></span>
                <h3 class="ss-gl__empty-title mb-2">Photos Coming Soon</h3>
                <p class="ss-gl__empty-text mx-auto mb-4">We're adding fresh photos of our storage units, packing work and moving fleet in <?= esc($addressRegion) ?>. Meanwhile, watch our videos or talk to our team.</p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="<?= site_url('video-gallery') ?>" class="btn ss-btn ss-btn--primary rounded-pill fw-semibold d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-circle-play" aria-hidden="true"></i> Watch Videos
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
