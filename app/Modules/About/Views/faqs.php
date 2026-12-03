
<?php
/**
 * FAQs page
 * Styles: public/assets/css/style.css → "FAQS PAGE (.ss-fq-*)"
 * Uses native <details>/<summary> (no JS, answers stay crawlable) + FAQPage JSON-LD.
 * Values from app/Config/Site.php: $company3, $addressRegion, $startYear, $workingHours, $phone, $phonehtml, $whatsapphtml, $mailhtml
 */

// Page banner (breadcrumb + H1 + intro) → app/Modules/About/Views/dynamic_breadcrumb.php
$bcTitle   = 'Storage, Packers & Movers FAQs in ' . $addressRegion;
$bcText    = ['Clear answers on storage units, packing, shifting charges and transit insurance in ' . $addressRegion . '.'];
$bcLinks   = [];
$bcCurrent = 'FAQs';

$brandName = ucwords(strtolower($company3));
$city      = $addressRegion;

$faqs = [
    ['q' => 'What types of storage units do you offer in ' . $city . '?',
     'a' => $brandName . ' offers clean and spacious storage units in ' . $city . ' for household goods, furniture, office files, business inventory and vehicles. You can choose short-term or long-term storage on flexible weekly or monthly plans.'],
    ['q' => 'Is my stored property safe and secure?',
     'a' => 'Yes. Our storage facility is monitored 24x7 by CCTV, is regularly pest-controlled and is equipped with fire-safety systems, so your belongings stay safe for as long as they are stored with us.'],
    ['q' => 'Can I store my car or two-wheeler?',
     'a' => 'Yes, we provide covered vehicle storage for cars and bikes in ' . $city . ', along with a condition report at the time of handover.'],
    ['q' => 'Do you pick up goods from my home for storage?',
     'a' => 'Yes. Our team packs your items at your doorstep, moves them to the storage facility and delivers them back to your address whenever you need them.'],
    ['q' => 'Do you offer local and intercity shifting from ' . $city . '?',
     'a' => 'Yes. We handle local house shifting within ' . $city . ' as well as intercity relocation across India, including packing, loading, transport, unloading and unpacking.'],
    ['q' => 'Do you handle office relocation?',
     'a' => 'Yes, we move offices of all sizes — workstations, IT equipment, files and furniture — with planned schedules to keep business downtime to a minimum.'],
    ['q' => 'What packing materials do you use?',
     'a' => 'We use high-grade, multi-layer packing materials such as bubble wrap, corrugated sheets, stretch film and sturdy cartons, chosen to suit fragile, heavy and high-value items.'],
    ['q' => 'Can you relocate cars and two-wheelers?',
     'a' => 'Yes, we have covered multi-car trailers and customised bike crating systems to move vehicles safely, with a scratch-inspection report before transit.'],
    ['q' => 'How many days in advance should I book?',
     'a' => 'We recommend booking 2 to 4 days in advance for local shifting, and 5 to 7 days for intercity relocation to ensure a dedicated truck and time slot.'],
    ['q' => 'How are storage and moving charges calculated?',
     'a' => 'Charges depend on the volume of goods, distance between origin and destination, packing quality, floor levels, storage duration and optional transit insurance.'],
    ['q' => 'How do I get a free quote?',
     'a' => 'Call us on ' . $phone . ', message us on WhatsApp or fill in the quote form on our website. Share your move or storage details and our team will send you a free, no-obligation quote.'],
    ['q' => 'Is transit insurance provided?',
     'a' => 'Yes, we offer comprehensive transit insurance covering unforeseen physical loss or damage during intercity and intracity relocation.'],
];

$faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($faqs as $f) {
    $faqSchema['mainEntity'][] = [
        '@type'          => 'Question',
        'name'           => $f['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
    ];
}
?>
<?= view('Modules\About\Views\dynamic_breadcrumb', compact('bcTitle', 'bcText', 'bcLinks', 'bcCurrent'), ['saveData' => false]) ?>

<section class="ss-sec ss-fq py-5" aria-labelledby="fq-title">
    <div class="container py-lg-3">

        <header class="ss-head text-center mx-auto mb-5">
            <div class="ss-kicker d-flex justify-content-center align-items-center gap-3 mb-3">
                <span class="ss-eyebrow d-inline-flex align-items-center gap-2 rounded-pill">
                    <i class="fa-solid fa-circle-question" aria-hidden="true"></i> Help Centre
                </span>
            </div>
            <h2 id="fq-title" class="ss-title mb-3">Got Questions? <span class="ss-accent">We've Got Answers</span></h2>
            <p class="ss-lead mx-auto mb-0">
                Since <?= esc($startYear) ?>, <?= esc($brandName) ?> has helped families and businesses with secure storage
                and reliable packers and movers services in <?= esc($city) ?>. Here are the questions our customers ask most.
            </p>
        </header>

        <div class="ss-fq__list d-grid gap-3 mx-auto">
            <?php foreach ($faqs as $i => $f): ?>
                <details class="ss-fq-item" name="faq-page"<?= $i === 0 ? ' open' : '' ?>>
                    <summary class="ss-fq-item__q d-flex align-items-center gap-3">
                        <span class="ss-fq-item__num flex-shrink-0" aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <h3 class="ss-fq-item__title flex-grow-1 mb-0"><?= esc($f['q']) ?></h3>
                        <span class="ss-fq-item__icon flex-shrink-0" aria-hidden="true"></span>
                    </summary>
                    <div class="ss-fq-item__a">
                        <p class="mb-0"><?= esc($f['a']) ?></p>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>

        <!-- Help band -->
        <div class="ss-fq__help mx-auto d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4 text-center text-lg-start">
            <div>
                <h2 class="ss-fq__help-title mb-1">Still have a question?</h2>
                <p class="ss-fq__help-text mb-0">Talk to our storage and moving experts in <?= esc($city) ?> &mdash; <?= esc($workingHours) ?></p>
            </div>
            <div class="d-flex flex-wrap justify-content-center gap-2 flex-shrink-0">
                <a <?= $phonehtml ?> class="ss-fq__help-btn ss-fq__help-btn--yellow d-inline-flex align-items-center gap-2 text-decoration-none">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i> <?= esc($phone) ?>
                </a>
                <a href="<?= esc($whatsapphtml, 'attr') ?>" target="_blank" rel="noopener" class="ss-fq__help-btn d-inline-flex align-items-center gap-2 text-decoration-none">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp
                </a>
                <a href="<?= esc($mailhtml, 'attr') ?>" class="ss-fq__help-btn d-inline-flex align-items-center gap-2 text-decoration-none">
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i> Email Us
                </a>
            </div>
        </div>

    </div>
</section>
<script type="application/ld+json"><?= json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
