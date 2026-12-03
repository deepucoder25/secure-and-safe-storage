<?php
$telLink  = 'tel:' . preg_replace('/[^0-9+]/', '', $phone ?? '');
$waLink   = $whatsapphtml ?? ('https://wa.me/' . preg_replace('/[^0-9]/', '', $phone ?? ''));
$brandName = ucwords(strtolower($company3 ?? 'Secure And Safe Storage'));

// BreadcrumbList structured data (Google rich result)
$bcSchema = [
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => site_url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'All States', 'item' => site_url('city')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $stateName, 'item' => site_url('city/' . $stateSlug)],
        ['@type' => 'ListItem', 'position' => 4, 'name' => $cityName, 'item' => current_url()],
    ],
];

// City-specific FAQs + FAQPage structured data
$cityFaqs = [
    [
        'q' => "How much do packers and movers in {$cityName} charge for home shifting?",
        'a' => "Local home shifting charges in {$cityName}, {$stateName} typically start from ₹3,500 for 1 BHK, ₹5,500 for 2 BHK, and ₹8,500 for 3 BHK moves depending on goods volume, floor access, packing material tier, and distance. Contact {$brandName} for a free pre-move survey and fixed transparent quote.",
    ],
    [
        'q' => "Do you provide transit insurance for relocations from {$cityName}?",
        'a' => "Yes. Every local and intercity move booked in {$cityName} can be covered under comprehensive transit insurance against unforeseen damage or transit risks, backed by proper GST invoicing and inventory documentation.",
    ],
    [
        'q' => "How early should I book packers and movers in {$cityName}, {$stateName}?",
        'a' => "For local shifting within {$cityName}, booking 2 to 3 days in advance guarantees your preferred morning or weekend slot. For domestic intercity relocation from {$cityName}, we recommend reserving 5 to 7 days ahead for a dedicated enclosed container truck.",
    ],
    [
        'q' => "Can I store household goods or office furniture near {$cityName}?",
        'a' => "Yes. We offer 24x7 CCTV-monitored, pest-controlled, moisture-safe warehouse storage units accessible from {$cityName} and nearby {$stateName} hubs on flexible weekly and monthly plans.",
    ],
    [
        'q' => "Do you transport cars and two-wheelers safely from {$cityName}?",
        'a' => "Yes. We provide doorstep pickup in {$cityName} using enclosed car carrier trailers and foam-wrapped wooden crating for bikes, complete with a pre-transit condition checklist and live GPS tracking updates.",
    ],
];

$faqSchema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(static fn ($f) => [
        '@type'          => 'Question',
        'name'           => $f['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
    ], $cityFaqs),
];

// City-tailored customer reviews
$cityReviews = [
    [
        'initials' => 'KR',
        'name'     => 'Karthik Reddy',
        'route'    => "2 BHK Home Shifting in {$cityName}",
        'tag'      => 'Verified Move',
        'rating'   => '5.0',
        'text'     => "The crew arrived right on time in {$cityName}, wrapped our TV, fridge, and glass dining table in 5-layer packing, and delivered everything scratch-free.",
    ],
    [
        'initials' => 'SN',
        'name'     => 'Sneha Nair',
        'route'    => "Household & Bike Move • {$cityName}",
        'tag'      => 'On-Time Delivery',
        'rating'   => '4.9',
        'text'     => "Transparent quote with zero hidden surprises. Both our household boxes and scooter reached safely with regular WhatsApp tracking updates.",
    ],
    [
        'initials' => 'AM',
        'name'     => 'Arjun Mehta',
        'route'    => "Storage & Office Relocation • {$stateName}",
        'tag'      => 'CCTV Storage',
        'rating'   => '5.0',
        'text'     => "Used {$brandName} for 3 months of CCTV-guarded storage and office shifting near {$cityName}. Clean warehouse, proper GST billing, and polite staff.",
    ],
    [
        'initials' => 'PV',
        'name'     => 'Priya Venkat',
        'route'    => "3 BHK Villa Shifting in {$cityName}",
        'tag'      => 'Insured Transit',
        'rating'   => '5.0',
        'text'     => "From wardrobe dismantling to reassembly at our new home, the team handled fragile crockery and appliances with impressive care.",
    ],
    [
        'initials' => 'RK',
        'name'     => 'Rohan Kulkarni',
        'route'    => "Car Carrier • {$cityName} to Pune",
        'tag'      => 'Enclosed Carrier',
        'rating'   => '4.9',
        'text'     => "Doorstep pickup in {$cityName} with pre-transit inspection report. My car was delivered ahead of schedule without a single mark.",
    ],
];

// Local Service structured data
$serviceSchema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Service',
    'serviceType' => "Packers and Movers and Storage Services in {$cityName}, {$stateName}",
    'name'        => "Packers and Movers in {$cityName}, {$stateName}",
    'description' => "Professional household shifting, office relocation, car and bike transport, and 24x7 CCTV-guarded storage services in {$cityName}, {$stateName} by {$brandName}.",
    'url'         => current_url(),
    'areaServed'  => [
        '@type' => 'Place',
        'name'  => "{$cityName}, {$stateName}, India",
    ],
    'provider'    => [
        '@type'     => 'MovingCompany',
        'name'      => $company3 ?? $brandName,
        'telephone' => $phone ?? '',
        'email'     => $mail ?? '',
        'url'       => base_url(),
    ],
];

$rateRows = [
    [
        'type'     => '1 BHK Home Shifting',
        'desc'     => 'Studio / compact apartment goods',
        'local'    => '₹3,500 – ₹6,500',
        'km100'    => '₹7,000 – ₹12,000',
        'km200'    => '₹11,000 – ₹18,500',
        'km500'    => '₹15,000 – ₹25,000',
    ],
    [
        'type'     => '2 BHK Home Shifting',
        'desc'     => 'Standard family household move',
        'local'    => '₹5,500 – ₹9,500',
        'km100'    => '₹10,000 – ₹16,500',
        'km200'    => '₹15,500 – ₹25,000',
        'km500'    => '₹21,000 – ₹34,000',
    ],
    [
        'type'     => '3 BHK / Villa Shifting',
        'desc'     => 'Full home + appliances & furniture',
        'local'    => '₹8,500 – ₹14,500',
        'km100'    => '₹14,000 – ₹23,000',
        'km200'    => '₹20,500 – ₹33,000',
        'km500'    => '₹27,000 – ₹46,000',
    ],
    [
        'type'     => 'Office Relocation',
        'desc'     => 'Workstations, IT racks & files',
        'local'    => '₹6,500 – ₹18,000',
        'km100'    => '₹11,500 – ₹25,000',
        'km200'    => '₹17,500 – ₹36,000',
        'km500'    => 'Custom Survey Quote',
    ],
    [
        'type'     => 'Car & Bike Transport',
        'desc'     => 'Enclosed carrier + door pickup',
        'local'    => '₹2,500 – ₹5,000',
        'km100'    => '₹3,500 – ₹7,000',
        'km200'    => '₹5,500 – ₹11,000',
        'km500'    => '₹8,000 – ₹16,500',
    ],
];
?>

<!-- =========================================================================
     HERO SLIDER SECTION (City-Adapted Full Slider HTML)
     ========================================================================= -->
<link rel="preload" as="image" href="<?= base_url('assets/img/hero-section.webp') ?>">

<section class="ss-hero position-relative overflow-hidden pt-4 pb-4 pt-xl-5">
    <div class="ss-hero__bg position-absolute top-0 start-0 w-100 h-100" aria-hidden="true"></div>

    <div class="container position-relative z-1">
        <div class="row">
            <div class="ss-hero__content col-12 col-lg-10 col-xl-auto mx-auto mx-xl-0 text-center text-xl-start pb-3">

                <!-- Breadcrumb (Hero Content Side) -->
                <nav aria-label="breadcrumb" class="mb-3 ss-anim ss-d1">
                    <ol class="ss-city-bc ss-glass list-unstyled d-inline-flex flex-wrap align-items-center justify-content-center justify-content-xl-start mb-0">
                        <li>
                            <a href="<?= site_url('/') ?>"><i class="fa-solid fa-house" aria-hidden="true"></i> Home</a>
                        </li>
                        <li>
                            <a href="<?= site_url('city') ?>">All States</a>
                        </li>
                        <li>
                            <a href="<?= site_url('city/' . $stateSlug) ?>"><?= esc($stateName) ?></a>
                        </li>
                        <li aria-current="page"><?= esc($cityName) ?></li>
                    </ol>
                </nav>

                <!-- Pill -->
                <div class="ss-pill position-relative overflow-hidden d-inline-flex align-items-center gap-2 gap-sm-3 rounded-pill text-white fw-semibold mb-3 ss-anim ss-d1">
                    <span class="ss-pill__icon d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0"><i class="fa-solid fa-location-dot"></i></span>
                    <span class="d-inline-flex align-items-center gap-1 text-nowrap"><i class="fa-solid fa-circle-check"></i> Insured</span>
                    <span class="d-inline-flex align-items-center gap-1 text-nowrap"><i class="fa-solid fa-circle-check"></i> Local Crew</span>
                    <span class="d-inline-flex align-items-center gap-1 text-nowrap"><i class="fa-solid fa-circle-check"></i> On-Time</span>
                </div>

                <!-- Title (Single SEO H1) -->
                <h1 class="ss-hero__title ss-hero__title--city mb-3 ss-anim ss-d2">
                    Packers &amp; Movers in<br>
                    <span class="ss-grad d-inline-block"><?= esc($cityName) ?></span>
                </h1>

                <!-- Subtitle -->
                <p class="ss-hero__sub ss-glass d-inline-block rounded-4 fw-medium mb-3 ss-anim ss-d3">
                    Safe Home Shifting, Vehicle Transport &amp; <strong class="fw-bold">Secure Storage</strong><br class="d-none d-md-inline">
                    in <?= esc($cityName) ?>, <?= esc($stateName) ?>
                </p>

                <!-- Features -->
                <div class="ss-hero__feats row row-cols-2 row-cols-md-4 row-cols-xl-2 g-2 mb-4 text-start ss-anim ss-d4">
                    <div class="col">
                        <div class="ss-feat ss-glass d-flex align-items-center gap-2 h-100 rounded-4 p-2 fw-medium">
                            <span class="ss-feat__icon d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"><i class="fa-solid fa-shield-halved"></i></span>
                            <span>5-Layer<br>Safe Packing</span>
                        </div>
                    </div>
                    <div class="col">
                        <div class="ss-feat ss-glass d-flex align-items-center gap-2 h-100 rounded-4 p-2 fw-medium">
                            <span class="ss-feat__icon d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"><i class="fa-solid fa-clock-rotate-left"></i></span>
                            <span>Same-Day<br>Local Pickup</span>
                        </div>
                    </div>
                    <div class="col">
                        <div class="ss-feat ss-glass d-flex align-items-center gap-2 h-100 rounded-4 p-2 fw-medium">
                            <span class="ss-feat__icon d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"><i class="fa-solid fa-warehouse"></i></span>
                            <span>24x7 CCTV<br>Storage Units</span>
                        </div>
                    </div>
                    <div class="col">
                        <div class="ss-feat ss-glass d-flex align-items-center gap-2 h-100 rounded-4 p-2 fw-medium">
                            <span class="ss-feat__icon d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"><i class="fa-solid fa-handshake"></i></span>
                            <span>100% Insured<br>Transit</span>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-center justify-content-xl-start gap-2 gap-sm-3 ss-anim ss-d5">
                    <a href="<?= site_url('contact') ?>" class="btn ss-btn ss-btn--primary rounded-pill fw-semibold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap flex-fill flex-sm-grow-0">
                        Get Free Quote <i class="fa-solid fa-arrow-right d-none d-sm-inline"></i>
                    </a>
                    <a href="<?= esc($telLink, 'attr') ?>" class="btn ss-btn ss-btn--outline rounded-pill fw-semibold d-inline-flex align-items-center justify-content-center gap-2 text-nowrap flex-fill flex-sm-grow-0">
                        <span class="ss-btn__icon d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0"><i class="fa-solid fa-phone-volume"></i></span>
                        Call Now
                    </a>
                </div>

                <!-- Rating -->
                <div class="ss-rating ss-glass d-inline-flex align-items-center gap-2 gap-sm-3 rounded-pill mt-3 ss-anim ss-d6">
                    <div class="d-flex flex-shrink-0" aria-hidden="true">
                        <span class="ss-rating__avatar d-flex align-items-center justify-content-center rounded-circle text-white fw-semibold">RK</span>
                        <span class="ss-rating__avatar d-flex align-items-center justify-content-center rounded-circle text-white fw-semibold">AS</span>
                        <span class="ss-rating__avatar d-flex align-items-center justify-content-center rounded-circle text-white fw-semibold">PM</span>
                        <span class="ss-rating__avatar d-flex align-items-center justify-content-center rounded-circle text-white fw-semibold">5K+</span>
                    </div>
                    <div class="text-start">
                        <div class="ss-rating__stars lh-1 text-nowrap" aria-label="Rated 4.9 out of 5">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                            <span class="ss-rating__score fw-bold ms-1">4.9/5</span>
                        </div>
                        <div class="ss-rating__text mt-1">Trusted in <strong><?= esc($cityName) ?></strong> &amp; Across India</div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Bottom trust bar -->
        <div class="ss-bar ss-glass row row-cols-2 row-cols-xl-4 g-0 position-relative rounded-4 mx-0 mt-3 p-1 py-xl-2 ss-anim ss-d6">
            <div class="col">
                <div class="ss-bar__item d-flex align-items-center justify-content-xl-center gap-2 gap-md-3 h-100 px-2 px-md-4 py-3 fw-medium">
                    <span class="ss-bar__icon d-flex align-items-center justify-content-center rounded-circle text-white flex-shrink-0"><i class="fa-solid fa-location-dot"></i></span>
                    <span><strong class="d-block fw-semibold">Local <?= esc($cityName) ?></strong>Verified Crew</span>
                </div>
            </div>
            <div class="col">
                <div class="ss-bar__item d-flex align-items-center justify-content-xl-center gap-2 gap-md-3 h-100 px-2 px-md-4 py-3 fw-medium">
                    <span class="ss-bar__icon d-flex align-items-center justify-content-center rounded-circle text-white flex-shrink-0"><i class="fa-solid fa-boxes-packing"></i></span>
                    <span><strong class="d-block fw-semibold">5-Layer Safe</strong>Damage-Free Packing</span>
                </div>
            </div>
            <div class="col">
                <div class="ss-bar__item d-flex align-items-center justify-content-xl-center gap-2 gap-md-3 h-100 px-2 px-md-4 py-3 fw-medium">
                    <span class="ss-bar__icon d-flex align-items-center justify-content-center rounded-circle text-white flex-shrink-0"><i class="fa-solid fa-truck-fast"></i></span>
                    <span><strong class="d-block fw-semibold">GPS-Tracked</strong>Closed Containers</span>
                </div>
            </div>
            <div class="col">
                <div class="ss-bar__item d-flex align-items-center justify-content-xl-center gap-2 gap-md-3 h-100 px-2 px-md-4 py-3 fw-medium">
                    <span class="ss-bar__icon d-flex align-items-center justify-content-center rounded-circle text-white flex-shrink-0"><i class="fa-solid fa-house-lock"></i></span>
                    <span><strong class="d-block fw-semibold">24x7 Guarded</strong>Storage Facility</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     MAIN CITY LANDING WORKSPACE (Full-Width Single-Flow Layout)
     ========================================================================= -->
<section class="ss-sec ss-city-page py-5">
    <div class="container">

        <!-- 1. Local Overview & Bento Trust Showcase -->
        <article class="ss-city-panel ss-city-about mb-4">
            <div class="row g-4 g-xl-5 align-items-center position-relative z-1">
                <div class="col-lg-7">
                    <span class="ss-city-tag">
                        <i class="fa-solid fa-award" aria-hidden="true"></i> Local &amp; Interstate Relocation Experts
                    </span>
                    <h2 class="ss-city-h2 ss-city-about__title mt-2 mb-3">
                        Reliable Packers and Movers in <span class="ss-accent"><?= esc($cityName) ?>, <?= esc($stateName) ?></span>
                    </h2>
                    <div class="ss-city-about__rule mb-3" aria-hidden="true"></div>
                    <p class="ss-city-prose">
                        Searching for verified and affordable <strong>packers and movers in <?= esc($cityName) ?>, <?= esc($stateName) ?></strong>?
                        <strong><?= esc($company3) ?></strong> delivers end-to-end household shifting, corporate office relocation, vehicle transportation,
                        and climate-safe warehouse storage tailored for families, working professionals, and businesses across <?= esc($cityName) ?>.
                    </p>
                    <p class="ss-city-prose mb-4">
                        Whether you are planning a local apartment move within <?= esc($cityName) ?> or an intercity relocation from <?= esc($stateName) ?>
                        to anywhere in India, our background-verified packing crew uses heavy-duty 5-layer packaging, hydraulic lifting tools,
                        and weatherproof GPS-tracked container trucks for punctual, zero-damage doorstep delivery.
                    </p>

                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="ss-city-about__chip"><i class="fa-solid fa-file-invoice" aria-hidden="true"></i> GST &amp; IBA Ready Billing</span>
                        <span class="ss-city-about__chip"><i class="fa-solid fa-user-shield" aria-hidden="true"></i> Background-Verified Crew</span>
                        <span class="ss-city-about__chip"><i class="fa-solid fa-warehouse" aria-hidden="true"></i> 24x7 CCTV Storage</span>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2 gap-sm-3">
                        <a href="<?= site_url('contact') ?>" class="btn ss-btn ss-btn--primary rounded-pill fw-semibold d-inline-flex align-items-center gap-2">
                            Get Free <?= esc($cityName) ?> Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="<?= esc($telLink, 'attr') ?>" class="ss-city-about__call">
                            <span class="ss-city-about__call-ico" aria-hidden="true"><i class="fa-solid fa-phone-volume"></i></span>
                            <span>
                                <small>Speak to Move Expert</small>
                                <strong><?= esc($phone ?? '') ?></strong>
                            </span>
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="ss-city-about__panel">
                        <div class="row row-cols-2 g-3 mb-3">
                            <div class="col">
                                <div class="ss-city-kpi ss-city-kpi--blue">
                                    <span class="ss-city-kpi__ico" aria-hidden="true"><i class="fa-solid fa-award"></i></span>
                                    <span class="ss-city-kpi__val"><?= esc($experience) ?></span>
                                    <span class="ss-city-kpi__lbl">Years Experience</span>
                                </div>
                            </div>
                            <div class="col">
                                <div class="ss-city-kpi ss-city-kpi--gold">
                                    <span class="ss-city-kpi__ico" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></span>
                                    <span class="ss-city-kpi__val">100%</span>
                                    <span class="ss-city-kpi__lbl">Insured Transit</span>
                                </div>
                            </div>
                            <div class="col">
                                <div class="ss-city-kpi ss-city-kpi--teal">
                                    <span class="ss-city-kpi__ico" aria-hidden="true"><i class="fa-solid fa-layer-group"></i></span>
                                    <span class="ss-city-kpi__val">5-Layer</span>
                                    <span class="ss-city-kpi__lbl">Safety Packing</span>
                                </div>
                            </div>
                            <div class="col">
                                <div class="ss-city-kpi ss-city-kpi--indigo">
                                    <span class="ss-city-kpi__ico" aria-hidden="true"><i class="fa-solid fa-bolt"></i></span>
                                    <span class="ss-city-kpi__val">15 Min</span>
                                    <span class="ss-city-kpi__lbl">Fast Estimate</span>
                                </div>
                            </div>
                        </div>

                        <div class="ss-city-about__dispatch">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                <span class="ss-city-about__live">
                                    <span class="ss-city-about__dot" aria-hidden="true"></span> Active Dispatch in <?= esc($cityName) ?>
                                </span>
                                <span class="ss-city-about__rating"><i class="fa-solid fa-star" aria-hidden="true"></i> <?= esc($ratingValue ?? '4.9') ?>/5</span>
                            </div>
                            <p class="mb-0">Same-day local survey &amp; container availability across <?= esc($cityName) ?> &amp; <?= esc($stateName) ?>.</p>
                        </div>
                    </div>
                </div>
            </div>
        </article>

                <!-- 2. Estimated Shifting Charges Table in City -->
                <section class="ss-city-panel mb-4" id="city-rates" aria-labelledby="city-rates-heading">
                    <span class="ss-city-tag">
                        <i class="fa-solid fa-indian-rupee-sign" aria-hidden="true"></i> Transparent Pricing Guide
                    </span>
                    <h2 id="city-rates-heading" class="ss-city-h2 mt-2 mb-2">
                        Estimated Packers and Movers Charges in <?= esc($cityName) ?>
                    </h2>
                    <p class="ss-city-prose mb-3">
                        Compare approximate shifting charges from <?= esc($cityName) ?> by distance (km) &mdash; from local moves within <?= esc($cityName) ?> to intercity relocations across India.
                    </p>

                    <div class="ss-city-table-wrap table-responsive">
                        <table class="table ss-city-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Move Category</th>
                                    <th scope="col">Local (Up to 30 km)</th>
                                    <th scope="col">100 &ndash; 200 km</th>
                                    <th scope="col">200 &ndash; 500 km</th>
                                    <th scope="col">500 &ndash; 1,200+ km</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rateRows as $row): ?>
                                    <tr>
                                        <td>
                                            <strong class="ss-city-table__type"><?= esc($row['type']) ?></strong>
                                            <span class="ss-city-table__sub"><?= esc($row['desc']) ?></span>
                                        </td>
                                        <td><span class="ss-city-price"><?= esc($row['local']) ?></span></td>
                                        <td><span class="ss-city-price ss-city-price--mid"><?= esc($row['km100']) ?></span></td>
                                        <td><span class="ss-city-price ss-city-price--alt"><?= esc($row['km200']) ?></span></td>
                                        <td><span class="ss-city-price ss-city-price--long"><?= esc($row['km500']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <p class="ss-city-note mb-0 mt-3">
                        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                        Rates vary based on exact inventory volume, floor/lift availability, distance, and insurance option. Request a free video or doorstep survey for a fixed quote.
                    </p>
                </section>

                <!-- 4. 4-Step Shifting Process & 5-Layer Packing Standard -->
                <section class="ss-city-panel ss-city-proc-box mb-4" id="city-process" aria-labelledby="city-process-heading">
                    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-2 mb-4 position-relative z-1">
                        <div>
                            <span class="ss-city-tag">
                                <i class="fa-solid fa-route" aria-hidden="true"></i> How Your Move Works
                            </span>
                            <h2 id="city-process-heading" class="ss-city-h2 mt-2 mb-1">
                                Our 4-Step Relocation Process in <span class="ss-accent"><?= esc($cityName) ?></span>
                            </h2>
                            <p class="ss-city-prose mb-0">
                                Transparent, zero-hassle execution from pre-move inspection in <?= esc($cityName) ?> to final room setup.
                            </p>
                        </div>
                        <span class="ss-city-proc-pill flex-shrink-0">
                            <i class="fa-solid fa-bolt" aria-hidden="true"></i> Fast Doorstep Turnaround
                        </span>
                    </div>

                    <ol class="ss-city-proc row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 g-lg-4 list-unstyled mb-4 position-relative z-1">
                        <li class="col">
                            <article class="ss-city-pcard ss-city-pcard--1 h-100 d-flex flex-column">
                                <div class="ss-city-pcard__top d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <span class="ss-city-pcard__ico flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-clipboard-check"></i></span>
                                    <span class="ss-city-pcard__badge text-nowrap">15-Min Estimate</span>
                                    <span class="ss-city-pcard__num flex-shrink-0" aria-hidden="true">01</span>
                                </div>
                                <h3 class="ss-city-pcard__title">Pre-Move Survey</h3>
                                <p class="ss-city-pcard__desc flex-grow-1">Free video or doorstep survey in <?= esc($cityName) ?> to lock in a fixed, transparent shifting quote.</p>
                                <div class="ss-city-pcard__foot">
                                    <span><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Zero Survey Fee</span>
                                    <i class="fa-solid fa-arrow-right ss-city-pcard__arrow" aria-hidden="true"></i>
                                </div>
                            </article>
                        </li>
                        <li class="col">
                            <article class="ss-city-pcard ss-city-pcard--2 h-100 d-flex flex-column">
                                <div class="ss-city-pcard__top d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <span class="ss-city-pcard__ico flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-boxes-packing"></i></span>
                                    <span class="ss-city-pcard__badge text-nowrap">5-Layer Safety</span>
                                    <span class="ss-city-pcard__num flex-shrink-0" aria-hidden="true">02</span>
                                </div>
                                <h3 class="ss-city-pcard__title">Multi-Layer Packing</h3>
                                <p class="ss-city-pcard__desc flex-grow-1">Bubble wrap, corrugated sheets, foam corners, and labelled cartons protect fragile &amp; heavy items.</p>
                                <div class="ss-city-pcard__foot">
                                    <span><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Double-Wall Cartons</span>
                                    <i class="fa-solid fa-arrow-right ss-city-pcard__arrow" aria-hidden="true"></i>
                                </div>
                            </article>
                        </li>
                        <li class="col">
                            <article class="ss-city-pcard ss-city-pcard--3 h-100 d-flex flex-column">
                                <div class="ss-city-pcard__top d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <span class="ss-city-pcard__ico flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-truck-fast"></i></span>
                                    <span class="ss-city-pcard__badge text-nowrap">Live GPS</span>
                                    <span class="ss-city-pcard__num flex-shrink-0" aria-hidden="true">03</span>
                                </div>
                                <h3 class="ss-city-pcard__title">Insured Transit</h3>
                                <p class="ss-city-pcard__desc flex-grow-1">Hydraulic loading into weatherproof closed containers for safe local or intercity delivery.</p>
                                <div class="ss-city-pcard__foot">
                                    <span><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Closed Containers</span>
                                    <i class="fa-solid fa-arrow-right ss-city-pcard__arrow" aria-hidden="true"></i>
                                </div>
                            </article>
                        </li>
                        <li class="col">
                            <article class="ss-city-pcard ss-city-pcard--4 h-100 d-flex flex-column">
                                <div class="ss-city-pcard__top d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <span class="ss-city-pcard__ico flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-house-circle-check"></i></span>
                                    <span class="ss-city-pcard__badge text-nowrap">Room-by-Room</span>
                                    <span class="ss-city-pcard__num flex-shrink-0" aria-hidden="true">04</span>
                                </div>
                                <h3 class="ss-city-pcard__title">Unloading &amp; Setup</h3>
                                <p class="ss-city-pcard__desc flex-grow-1">Careful unloading, bed and wardrobe reassembly, and optional short-term storage support.</p>
                                <div class="ss-city-pcard__foot">
                                    <span><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Debris Cleanup</span>
                                    <i class="fa-solid fa-check-double ss-city-pcard__arrow" aria-hidden="true"></i>
                                </div>
                            </article>
                        </li>
                    </ol>

                    <div class="ss-city-layers position-relative z-1">
                        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                            <div class="ss-city-layers__head">
                                <span class="ss-city-layers__ico" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></span>
                                <div>
                                    <strong class="d-block">5-Layer Packaging Standard Included</strong>
                                    <small>Maximum protection for electronics, glassware &amp; furniture</small>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="ss-city-layer-chip"><b>01</b> Corrugated Rolls</span>
                                <span class="ss-city-layer-chip"><b>02</b> Air Bubble Wrap</span>
                                <span class="ss-city-layer-chip"><b>03</b> Foam Edge Guards</span>
                                <span class="ss-city-layer-chip"><b>04</b> Stretch Film Seal</span>
                                <span class="ss-city-layer-chip"><b>05</b> Waterproof Wrap</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 5. Reviews (col-6) & FAQs (col-6) -->
                <div class="row g-4 align-items-stretch mb-4">
                    <div class="col-lg-6">
                        <section class="ss-city-panel h-100 d-flex flex-column" id="city-reviews" aria-labelledby="city-reviews-heading">
                            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
                                <div>
                                    <span class="ss-city-tag">
                                        <i class="fa-solid fa-star" aria-hidden="true"></i> Verified Customer Reviews
                                    </span>
                                    <h2 id="city-reviews-heading" class="ss-city-h2 ss-city-h2--sm mt-2 mb-0">
                                        Customer Reviews in <?= esc($cityName) ?>
                                    </h2>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="ss-city-rev-hint" title="Scroll up or down to read more reviews">
                                        <i class="fa-solid fa-arrows-up-down" aria-hidden="true"></i> Slide
                                    </span>
                                    <div class="ss-city-rev-score" aria-label="Rated <?= esc($ratingValue ?? '4.9', 'attr') ?> out of 5">
                                        <strong><?= esc($ratingValue ?? '4.9') ?></strong><span>/5</span>
                                    </div>
                                </div>
                            </div>

                            <div class="ss-city-rwrap flex-grow-1">
                                <div class="ss-city-rscroll" tabindex="0" aria-label="Customer reviews vertical slider">
                                    <?php foreach ($cityReviews as $idx => $rev): ?>
                                        <figure class="ss-city-rev ss-city-rev--c<?= ($idx % 3) + 1 ?> mb-0">
                                            <i class="fa-solid fa-quote-right ss-city-rev__qmark" aria-hidden="true"></i>
                                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                                <div class="ss-city-rev__stars-row" role="img" aria-label="<?= esc($rev['rating'], 'attr') ?> out of 5 stars">
                                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                                </div>
                                                <span class="ss-city-rev__verified">
                                                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i> <?= esc($rev['tag']) ?>
                                                </span>
                                            </div>
                                            <blockquote class="ss-city-rev__quote mb-3">
                                                &ldquo;<?= esc($rev['text']) ?>&rdquo;
                                            </blockquote>
                                            <figcaption class="ss-city-rev__foot d-flex align-items-center justify-content-between gap-2">
                                                <div class="d-flex align-items-center gap-2 min-w-0">
                                                    <span class="ss-city-rev__avatar" aria-hidden="true"><?= esc($rev['initials']) ?></span>
                                                    <div class="min-w-0">
                                                        <span class="ss-city-rev__name d-block text-truncate"><?= esc($rev['name']) ?></span>
                                                        <small class="ss-city-rev__route d-block text-truncate"><?= esc($rev['route']) ?></small>
                                                    </div>
                                                </div>
                                                <span class="ss-city-rev__badge flex-shrink-0"><?= esc($rev['rating']) ?> ★</span>
                                            </figcaption>
                                        </figure>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3 pt-3 border-top border-light-subtle">
                                <a href="<?= site_url('reviews') ?>" class="ss-city-link-all">
                                    Read All Reviews <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </a>
                                <a href="<?= site_url('testimonials') ?>" class="ss-city-rev__more">
                                    Testimonials
                                </a>
                            </div>
                        </section>
                    </div>

                    <div class="col-lg-6">
                        <section class="ss-city-panel h-100 d-flex flex-column" id="city-faqs" aria-labelledby="city-faq-heading">
                            <div class="mb-3">
                                <span class="ss-city-tag">
                                    <i class="fa-solid fa-circle-question" aria-hidden="true"></i> Relocation Answers
                                </span>
                                <h2 id="city-faq-heading" class="ss-city-h2 ss-city-h2--sm mt-2 mb-0">
                                    FAQs About Packers &amp; Movers in <?= esc($cityName) ?>
                                </h2>
                            </div>

                            <div class="d-grid gap-3 flex-grow-1">
                                <?php foreach ($cityFaqs as $i => $faq): ?>
                                    <details class="ss-city-faq" name="city-faq"<?= $i === 0 ? ' open' : '' ?>>
                                        <summary class="ss-city-faq__q">
                                            <span class="ss-city-faq__qnum"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                                            <h3 class="ss-city-faq__qtext mb-0"><?= esc($faq['q']) ?></h3>
                                            <span class="ss-city-faq__ico" aria-hidden="true"><i class="fa-solid fa-plus"></i></span>
                                        </summary>
                                        <div class="ss-city-faq__a">
                                            <p class="mb-0"><?= esc($faq['a']) ?></p>
                                        </div>
                                    </details>
                                <?php endforeach; ?>
                            </div>

                            <div class="mt-3 pt-3 border-top border-light-subtle">
                                <a href="<?= site_url('faqs') ?>" class="ss-city-link-all">
                                    View All Relocation FAQs <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </section>
                    </div>
                </div>

                <!-- 6. Nearby Service Hubs in State -->
                <?php if (!empty($nearbyCities)): ?>
                    <section class="ss-city-panel ss-city-nearby" aria-labelledby="city-nearby-heading">
                        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">
                            <div>
                                <span class="ss-city-tag">
                                    <i class="fa-solid fa-map-location-dot" aria-hidden="true"></i> Nearby Coverage
                                </span>
                                <h2 id="city-nearby-heading" class="ss-city-h2 ss-city-h2--sm mt-2 mb-0">
                                    Other Locations We Serve in <?= esc($stateName) ?>
                                </h2>
                            </div>
                            <a href="<?= site_url('city/' . $stateSlug) ?>" class="ss-city-link-all">
                                View All <?= esc($stateName) ?> Hubs <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>

                        <ul class="ss-city-nearby-list list-unstyled d-flex flex-wrap gap-2 mb-0">
                            <?php foreach ($nearbyCities as $nc):
                                $nName = is_array($nc) ? ($nc['nm'] ?? 'City') : (string) $nc;
                                $nSlug = strtolower(str_replace(' ', '-', trim($nName)));
                            ?>
                                <li>
                                    <a href="<?= site_url('city/' . $stateSlug . '/' . $nSlug) ?>"
                                       class="ss-city-nearby-chip"
                                       title="Packers and Movers in <?= esc($nName, 'attr') ?>, <?= esc($stateName, 'attr') ?>">
                                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                        <span><?= esc($nName) ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endif; ?>

    </div>
</section>

<!-- Structured Data: BreadcrumbList, Service, FAQPage -->
<script type="application/ld+json"><?= json_encode($bcSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<script type="application/ld+json"><?= json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<script type="application/ld+json"><?= json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
