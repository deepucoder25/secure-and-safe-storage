<?php
/**
 * Shared heading + Photos/Videos switch for the gallery pages.
 * Expects: $active ('photo' | 'video'), $count (int), $addressRegion
 * Styles: public/assets/css/style.css → "GALLERY PAGES (.ss-gl-*)"
 */
$isPhoto = ($active === 'photo');
?>
<div class="ss-gl__top d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4 mb-5">
    <header class="ss-head ss-head--start text-center text-lg-start mb-0">
        <div class="ss-kicker d-flex justify-content-center justify-content-lg-start align-items-center gap-3 mb-3">
            <span class="ss-eyebrow d-inline-flex align-items-center gap-2 rounded-pill">
                <i class="fa-solid <?= $isPhoto ? 'fa-images' : 'fa-film' ?>" aria-hidden="true"></i> <?= $isPhoto ? 'Photo Gallery' : 'Video Gallery' ?>
            </span>
        </div>
        <h2 class="ss-title mb-2">Inside Our <span class="ss-accent"><?= $isPhoto ? 'Storage &amp; Moving' : 'Daily Operations' ?></span></h2>
        <p class="ss-lead mx-auto mx-lg-0 mb-0">
            <?= $isPhoto
                ? 'Real photos of our storage facility, packing work and moving fleet in ' . esc($addressRegion) . '.'
                : 'See how our team packs, loads, moves and stores belongings in ' . esc($addressRegion) . '.' ?>
        </p>
    </header>

    <nav class="ss-gl__switch d-inline-flex flex-shrink-0" aria-label="Gallery type">
        <a href="<?= site_url('photo-gallery') ?>" class="ss-gl__switch-btn d-inline-flex align-items-center gap-2 text-decoration-none<?= $isPhoto ? ' is-active' : '' ?>"<?= $isPhoto ? ' aria-current="page"' : '' ?>>
            <i class="fa-solid fa-camera" aria-hidden="true"></i> Photos
        </a>
        <a href="<?= site_url('video-gallery') ?>" class="ss-gl__switch-btn d-inline-flex align-items-center gap-2 text-decoration-none<?= !$isPhoto ? ' is-active' : '' ?>"<?= !$isPhoto ? ' aria-current="page"' : '' ?>>
            <i class="fa-solid fa-circle-play" aria-hidden="true"></i> Videos
        </a>
    </nav>
</div>
