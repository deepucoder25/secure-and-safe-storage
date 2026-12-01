<?php
/**
 * FAQs widget (home page)
 * Styles: public/assets/css/style.css → "HOME WIDGETS / FAQS"
 * Uses native <details>/<summary> (no JS, content crawlable) + FAQPage JSON-LD.
 */

$faqs = [
    ['q' => 'What types of storage units do you offer?',
     'a' => 'We offer clean and spacious storage units for household goods, office files and furniture, vehicles and business inventory, available for short-term and long-term storage with flexible weekly or monthly plans.'],
    ['q' => 'Is my stored property safe and secure?',
     'a' => 'Yes. Our facility is monitored 24x7 by CCTV, is pest-controlled and equipped with fire-safety systems, so your belongings stay safe and secure at all times.'],
    ['q' => 'How are moving and storage charges calculated?',
     'a' => 'Charges depend on the volume of goods, distance between origin and destination, packing quality, floor levels, storage duration and optional transit insurance. Contact us for a free, no-obligation quote.'],
    ['q' => 'Is transit insurance provided?',
     'a' => 'Yes, we offer comprehensive transit insurance covering unforeseen physical loss or damage during intercity and intracity relocation.'],
    ['q' => 'How many days in advance should I book?',
     'a' => 'We recommend booking 2 to 4 days in advance for local shifting and 5 to 7 days for intercity relocation to ensure a dedicated truck and time slot.'],
    ['q' => 'Can you relocate cars and two-wheelers?',
     'a' => 'Yes, we use covered car carriers and customised bike crating to move vehicles safely, with a pre-transit scratch inspection report.'],
];

$faqSchema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(static fn ($f) => [
        '@type'          => 'Question',
        'name'           => $f['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
    ], $faqs),
];
?>
<section class="ss-sec ss-faq position-relative overflow-hidden py-5" id="faqs" aria-labelledby="faq-title">
    <div class="container position-relative z-1 py-lg-3">
        <div class="row g-4 g-lg-5">

            <!-- Left: heading + help card -->
            <div class="col-lg-5">
                <div class="ss-faq__side text-center text-lg-start">
                    <header class="ss-head ss-head--start text-center text-lg-start mb-4">
                        <div class="ss-kicker d-flex justify-content-center justify-content-lg-start align-items-center gap-3 mb-3">
                            <span class="ss-eyebrow d-inline-flex align-items-center gap-2 rounded-pill">
                                <i class="fa-solid fa-circle-question" aria-hidden="true"></i> FAQs
                            </span>
                        </div>
                        <h2 id="faq-title" class="ss-title mb-2">Frequently Asked <span class="ss-accent">Questions</span></h2>
                        <div class="ss-divider d-flex justify-content-center justify-content-lg-start align-items-center gap-3 mb-3" aria-hidden="true">
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <p class="ss-lead mx-auto mx-lg-0 mb-0">Everything you need to know about our storage and moving services. Can&rsquo;t find your answer? We&rsquo;re just a call away.</p>
                    </header>

                    <div class="ss-faq__help rounded-4 p-4 text-start">
                        <p class="ss-faq__help-title fw-bold mb-1">Still have questions?</p>
                        <p class="ss-faq__help-text mb-3">Talk to our storage experts &mdash; <?= esc($workingHours) ?></p>
                        <ul class="list-unstyled d-grid gap-2 mb-0">
                            <li>
                                <a <?= $phonehtml ?> class="ss-faq__link d-flex align-items-center gap-3 text-decoration-none">
                                    <span class="ss-faq__link-icon d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                                    <?= $phone ?>
                                </a>
                            </li>
                            <li>
                                <a href="<?= $whatsapphtml ?>" target="_blank" rel="noopener" class="ss-faq__link d-flex align-items-center gap-3 text-decoration-none">
                                    <span class="ss-faq__link-icon d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
                                    Chat on WhatsApp
                                </a>
                            </li>
                            <li>
                                <a href="<?= $mailhtml ?>" class="ss-faq__link d-flex align-items-center gap-3 text-decoration-none text-break">
                                    <span class="ss-faq__link-icon d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                                    <?= $mail ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Right: accordion -->
            <div class="col-lg-7">
                <div class="ss-faq__list d-grid gap-3">
                    <?php foreach ($faqs as $i => $f): ?>
                        <details class="ss-faq__item rounded-4" name="home-faq"<?= $i === 0 ? ' open' : '' ?>>
                            <summary class="ss-faq__q d-flex align-items-center gap-3">
                                <span class="ss-faq__num d-flex align-items-center justify-content-center rounded-3 flex-shrink-0 fw-bold" aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                                <h3 class="ss-faq__q-text flex-grow-1 mb-0"><?= esc($f['q']) ?></h3>
                                <span class="ss-faq__toggle d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                            </summary>
                            <div class="ss-faq__a">
                                <p class="mb-0"><?= esc($f['a']) ?></p>
                            </div>
                        </details>
                    <?php endforeach; ?>
                </div>
                <p class="text-center text-lg-start mt-4 mb-0">
                    <a href="<?= site_url('faqs') ?>" class="ss-faq__more fw-semibold text-decoration-none">View all FAQs <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </p>
            </div>

        </div>
    </div>
</section>
<script type="application/ld+json"><?= json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
