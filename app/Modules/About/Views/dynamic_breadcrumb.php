<?php
/**
 * Dynamic page banner: H1 title + short intro line + breadcrumb (+ BreadcrumbList schema)
 * Styles: public/assets/css/style.css → "DYNAMIC BREADCRUMB BANNER"
 *
 * Variables (set at the top of each page view, then pass them in):
 *   $bcTitle   string  H1 of the page (required)
 *   $bcText    array   one short intro line (optional)
 *   $bcLinks   array   parent crumbs: ['Label' => url, ...] (Home is added automatically)
 *   $bcCurrent string  label of the current crumb (defaults to $bcTitle)
 *
 * Example:
 *   <?php
 *   $bcTitle   = 'Our Services';
 *   $bcText    = ['Short intro line...'];
 *   $bcLinks   = [];
 *   $bcCurrent = 'Services';
 *   ?>
 *   <?= view('Modules\About\Views\dynamic_breadcrumb', compact('bcTitle', 'bcText', 'bcLinks', 'bcCurrent'), ['saveData' => false]) ?>
 */
$bcTitle   = $bcTitle ?? '';
$bcText    = array_filter((array) ($bcText ?? []));
$bcLinks   = $bcLinks ?? [];
$bcCurrent = $bcCurrent ?? $bcTitle;

// BreadcrumbList structured data (Google rich result)
$bcSchemaItems = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => site_url('/')]];
$pos = 2;
foreach ($bcLinks as $label => $url) {
    $bcSchemaItems[] = ['@type' => 'ListItem', 'position' => $pos++, 'name' => $label, 'item' => $url];
}
$bcSchemaItems[] = ['@type' => 'ListItem', 'position' => $pos, 'name' => $bcCurrent, 'item' => current_url()];
?>
<section class="ss-sec ss-bc position-relative overflow-hidden text-white">
    <div class="container position-relative z-1">
        <div class="d-flex flex-column flex-lg-row align-items-center justify-content-between gap-3 gap-lg-5 text-center text-lg-start">

            <div class="ss-bc__head">
                <h1 class="ss-bc__title mb-2"><?= esc($bcTitle) ?></h1>
                <?php foreach ($bcText as $para): ?>
                    <p class="ss-bc__text mb-0"><?= esc($para) ?></p>
                <?php endforeach; ?>
            </div>

            <nav aria-label="breadcrumb" class="flex-shrink-0">
                <ol class="ss-bc__trail d-inline-flex flex-wrap align-items-center justify-content-center list-unstyled rounded-pill mb-0">
                    <li class="ss-bc__item">
                        <a href="<?= site_url('/') ?>" class="ss-bc__link d-inline-flex align-items-center gap-2 text-decoration-none">
                            <i class="fa-solid fa-house" aria-hidden="true"></i> Home
                        </a>
                    </li>
                    <?php foreach ($bcLinks as $label => $url): ?>
                        <li class="ss-bc__item">
                            <a href="<?= esc($url, 'attr') ?>" class="ss-bc__link text-decoration-none"><?= esc($label) ?></a>
                        </li>
                    <?php endforeach; ?>
                    <li class="ss-bc__item ss-bc__item--current text-truncate" aria-current="page"><?= esc($bcCurrent) ?></li>
                </ol>
            </nav>

        </div>
    </div>
</section>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $bcSchemaItems], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
