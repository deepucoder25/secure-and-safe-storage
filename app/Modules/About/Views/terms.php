<?php
/**
 * Terms & Conditions page
 * Styles: public/assets/css/style.css → "LEGAL PAGES (.ss-lg-*)" (shared with Privacy Policy)
 * Values from app/Config/Site.php: $company3, $companydomain, $addressRegion, $address, $phone, $phonehtml, $mail, $mailhtml, $workingHours
 */

// Page banner (breadcrumb + H1 + intro) → app/Modules/About/Views/dynamic_breadcrumb.php
$bcTitle   = 'Terms & Conditions';
$bcText    = ['Terms for our storage, packers and movers and vehicle transport services in ' . $addressRegion . '.'];
$bcLinks   = [];
$bcCurrent = 'Terms & Conditions';

$brandName   = ucwords(strtolower($company3));
$city        = $addressRegion;
$lastUpdated = 'December 2026';

$toc = [
    'agreement'   => 'Agreement to These Terms',
    'quotes'      => 'Quotes, Surveys & Pricing',
    'booking'     => 'Booking, Payment & Rescheduling',
    'storage'     => 'Storage Services',
    'prohibited'  => 'Prohibited Items',
    'packing'     => 'Packing & Customer Preparation',
    'vehicles'    => 'Car & Bike Transport',
    'insurance'   => 'Transit Insurance & Claims',
    'liability'   => 'Liability & Delays',
    'website'     => 'Website Use & Reviews',
    'changes'     => 'Changes to These Terms',
    'contact'     => 'Contact Us',
];
?>
<?= view('Modules\About\Views\dynamic_breadcrumb', compact('bcTitle', 'bcText', 'bcLinks', 'bcCurrent'), ['saveData' => false]) ?>

<section class="ss-sec ss-lg py-5">
    <div class="container py-lg-3">

        <!-- Key points -->
        <div class="ss-lg__glance row row-cols-1 row-cols-md-3 g-3 mb-5">
            <div class="col">
                <div class="ss-lg__glance-item h-100 d-flex gap-3">
                    <span class="ss-lg__glance-ico d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-file-signature"></i></span>
                    <div><strong>Clear written quote</strong><p class="mb-0">Your price is based on a survey of your goods — no surprises on moving day.</p></div>
                </div>
            </div>
            <div class="col">
                <div class="ss-lg__glance-item h-100 d-flex gap-3">
                    <span class="ss-lg__glance-ico d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-calendar-days"></i></span>
                    <div><strong>Free rescheduling</strong><p class="mb-0">Change your date at no cost if you tell us at least 48 hours before packing.</p></div>
                </div>
            </div>
            <div class="col">
                <div class="ss-lg__glance-item h-100 d-flex gap-3">
                    <span class="ss-lg__glance-ico d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></span>
                    <div><strong>Transit insurance</strong><p class="mb-0">Optional cover for accidental damage while your goods are on the road.</p></div>
                </div>
            </div>
        </div>

        <div class="row g-4 g-lg-5">
            <!-- Table of contents -->
            <aside class="col-lg-4">
                <nav class="ss-lg__toc" aria-label="On this page">
                    <p class="ss-lg__toc-title mb-3"><i class="fa-solid fa-list" aria-hidden="true"></i> On this page</p>
                    <ol class="list-unstyled mb-0">
                        <?php $n = 0; foreach ($toc as $id => $label): $n++; ?>
                            <li><a href="#<?= $id ?>" class="d-flex align-items-center gap-2 text-decoration-none"><span><?= str_pad((string) $n, 2, '0', STR_PAD_LEFT) ?></span> <?= esc($label) ?></a></li>
                        <?php endforeach; ?>
                    </ol>
                    <p class="ss-lg__updated mb-0 mt-3"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i> Last updated: <?= esc($lastUpdated) ?></p>
                </nav>
            </aside>

            <!-- Content -->
            <article class="col-lg-8 ss-lg__doc">
                <p class="ss-lg__lead">
                    These Terms &amp; Conditions apply to all storage, packing, moving and vehicle transport services provided by
                    <strong><?= esc($brandName) ?></strong> in <?= esc($city) ?> and across India, and to the use of
                    <strong><?= esc($companydomain) ?></strong>. Please read them carefully before you book.
                </p>

                <section id="agreement" class="ss-lg__sec">
                    <h2><span>01</span> Agreement to These Terms</h2>
                    <p>By accepting a quote, signing a consignment note (G.R. / Bilty), booking a storage unit or using our website, you
                    agree to these terms. If a written agreement for your move or storage says something different, that agreement applies.</p>
                </section>

                <section id="quotes" class="ss-lg__sec">
                    <h2><span>02</span> Quotes, Surveys &amp; Pricing</h2>
                    <ul>
                        <li><strong>Based on your item list:</strong> every quote is prepared from the goods listed during the physical or virtual pre-move survey.</li>
                        <li><strong>Extra charges:</strong> items added on moving day, carrying distance of more than 50 feet from the truck, or no working lift on upper floors may cost extra.</li>
                        <li><strong>Technician services:</strong> uninstalling and reinstalling ACs, geysers, wall-mounted TVs and chimneys are charged separately.</li>
                        <li><strong>Taxes &amp; tolls:</strong> applicable taxes and any charges mentioned in your quote are payable as stated.</li>
                    </ul>
                </section>

                <section id="booking" class="ss-lg__sec">
                    <h2><span>03</span> Booking, Payment &amp; Rescheduling</h2>
                    <ul>
                        <li><strong>Confirming a booking:</strong> a booking amount confirms your date, truck and crew.</li>
                        <li><strong>Balance payment:</strong> the remaining amount is payable at loading or before unloading at the destination, as written in your booking.</li>
                        <li><strong>Rescheduling:</strong> you can change your moving date free of charge if you inform us at least 48 hours before the packing time.</li>
                        <li><strong>Late cancellation:</strong> same-day or short-notice cancellations may attract a minimum cancellation charge.</li>
                    </ul>
                </section>

                <section id="storage" class="ss-lg__sec">
                    <h2><span>04</span> Storage Services</h2>
                    <ul>
                        <li><strong>Storage period &amp; rent:</strong> storage is offered on weekly or monthly plans, and rent is payable as per your storage booking.</li>
                        <li><strong>Inventory:</strong> goods are listed at the time of handover, and the same list is used when they are returned.</li>
                        <li><strong>Access &amp; delivery:</strong> please give us advance notice to visit your goods or to schedule doorstep delivery.</li>
                        <li><strong>Packed by you:</strong> we are not responsible for the condition of contents inside cartons you packed and sealed yourself.</li>
                    </ul>
                </section>

                <section id="prohibited" class="ss-lg__sec">
                    <h2><span>05</span> Prohibited Items</h2>
                    <div class="ss-lg__callout"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> For everyone’s safety, these items cannot be moved or stored with us.</div>
                    <ul>
                        <li>Gas cylinders, fuel, kerosene, firecrackers, paints, chemicals or anything flammable or hazardous.</li>
                        <li>Cash, jewellery, bonds, original certificates and important personal documents — please keep these with you.</li>
                        <li>Perishable food, plants, pets or livestock, illegal goods and unlicensed weapons.</li>
                    </ul>
                    <p>If undeclared prohibited items are found, the customer is fully responsible for any resulting loss, damage or legal action.</p>
                </section>

                <section id="packing" class="ss-lg__sec">
                    <h2><span>06</span> Packing &amp; Customer Preparation</h2>
                    <ul>
                        <li><strong>Refrigerators:</strong> please defrost at least 24 hours before packing.</li>
                        <li><strong>Washing machines:</strong> drain all water before packing to avoid leakage in transit.</li>
                        <li><strong>Valuables &amp; essentials:</strong> keep jewellery, documents, medicines and daily essentials with you.</li>
                        <li><strong>Check before we leave:</strong> please check rooms, cupboards and lofts so nothing is left behind.</li>
                    </ul>
                </section>

                <section id="vehicles" class="ss-lg__sec">
                    <h2><span>07</span> Car &amp; Bike Transport</h2>
                    <ul>
                        <li><strong>Fuel:</strong> cars and two-wheelers must have an almost empty tank (less than 5 litres), as required by fire-safety transit norms.</li>
                        <li><strong>Inspection report:</strong> existing dents, scratches and the fuel reading are recorded in a joint inspection report before loading.</li>
                        <li><strong>Documents:</strong> please share a copy of the RC and insurance for the vehicle being moved.</li>
                    </ul>
                </section>

                <section id="insurance" class="ss-lg__sec">
                    <h2><span>08</span> Transit Insurance &amp; Claims</h2>
                    <p>Optional transit insurance covers accidental damage from collision, overturning or fire while goods are being transported.</p>
                    <ul>
                        <li><strong>Report within 48 hours:</strong> note any visible damage on the delivery copy of the consignment note and inform us within 48 hours of delivery.</li>
                        <li><strong>Documents needed:</strong> photos of the damaged items, proof of purchase and the signed inventory list.</li>
                        <li><strong>Not covered:</strong> internal mechanical or electrical faults not caused by physical impact, and damage to items in cartons packed by the customer.</li>
                    </ul>
                </section>

                <section id="liability" class="ss-lg__sec">
                    <h2><span>09</span> Liability &amp; Delays</h2>
                    <p>We handle every consignment with care. However, we are not liable for delays or losses caused by events beyond our
                    reasonable control — such as floods, earthquakes, landslides, civil unrest, road closures, bridge repairs or transport
                    strikes. We will keep you informed and deliver as soon as it is safe to do so.</p>
                </section>

                <section id="website" class="ss-lg__sec">
                    <h2><span>10</span> Website Use &amp; Reviews</h2>
                    <p>Prices and information on this website are a general guide; your written quote is final. Reviews you post must be
                    genuine and must not contain abusive, false or other people’s private information — we may remove reviews that break
                    these rules. How we handle your personal data is explained in our <a href="<?= site_url('privacy-policy') ?>">Privacy Policy</a>.</p>
                </section>

                <section id="changes" class="ss-lg__sec">
                    <h2><span>11</span> Changes to These Terms</h2>
                    <p>We may update these terms from time to time. The version on this page, with the “Last updated” date, applies to new
                    bookings. Bookings already confirmed follow the terms agreed at the time of booking.</p>
                </section>

                <section id="contact" class="ss-lg__sec ss-lg__contact">
                    <h2><span>12</span> Contact Us</h2>
                    <p>Questions about these terms or need a custom moving or storage agreement? Talk to <?= esc($brandName) ?>:</p>
                    <div class="row row-cols-1 row-cols-sm-2 g-3">
                        <div class="col">
                            <a href="<?= esc($mailhtml, 'attr') ?>" class="ss-lg__contact-item d-flex align-items-center gap-3 text-decoration-none text-break">
                                <span class="d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-envelope"></i></span>
                                <span><small class="d-block">Email</small><?= esc($mail) ?></span>
                            </a>
                        </div>
                        <div class="col">
                            <a <?= $phonehtml ?> class="ss-lg__contact-item d-flex align-items-center gap-3 text-decoration-none">
                                <span class="d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-phone"></i></span>
                                <span><small class="d-block">Phone · <?= esc($workingHours) ?></small><?= esc($phone) ?></span>
                            </a>
                        </div>
                        <div class="col-12 w-100">
                            <div class="ss-lg__contact-item d-flex align-items-center gap-3">
                                <span class="d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></span>
                                <span><small class="d-block">Head Office</small><?= esc($address) ?></span>
                            </div>
                        </div>
                    </div>
                </section>
            </article>
        </div>
    </div>
</section>
