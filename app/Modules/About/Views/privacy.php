<?php
/**
 * Privacy Policy page
 * Styles: public/assets/css/style.css → "LEGAL PAGES (.ss-lg-*)"
 * Values from app/Config/Site.php: $company3, $companydomain, $addressRegion, $address, $phone, $phonehtml, $mail, $mailhtml, $workingHours
 */

// Page banner (breadcrumb + H1 + intro) → app/Modules/About/Views/dynamic_breadcrumb.php
$bcTitle   = 'Privacy Policy';
$bcText    = ['How ' . ucwords(strtolower($company3)) . ' collects, uses and protects your personal information.'];
$bcLinks   = [];
$bcCurrent = 'Privacy Policy';

$brandName   = ucwords(strtolower($company3));
$city        = $addressRegion;
$lastUpdated = 'December 2026';

$toc = [
    'scope'      => 'Scope of This Policy',
    'collect'    => 'Information We Collect',
    'use'        => 'How We Use Your Information',
    'share'      => 'When We Share Information',
    'reviews'    => 'Customer Reviews & Photos',
    'cookies'    => 'Cookies',
    'security'   => 'How We Protect Your Data',
    'retention'  => 'How Long We Keep Data',
    'rights'     => 'Your Rights & Choices',
    'changes'    => 'Changes to This Policy',
    'contact'    => 'Contact Us',
];
?>
<?= view('Modules\About\Views\dynamic_breadcrumb', compact('bcTitle', 'bcText', 'bcLinks', 'bcCurrent'), ['saveData' => false]) ?>

<section class="ss-sec ss-lg py-5">
    <div class="container py-lg-3">

        <!-- At a glance -->
        <div class="ss-lg__glance row row-cols-1 row-cols-md-3 g-3 mb-5">
            <div class="col">
                <div class="ss-lg__glance-item h-100 d-flex gap-3">
                    <span class="ss-lg__glance-ico d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-ban"></i></span>
                    <div><strong>We never sell your data</strong><p class="mb-0">Your details are used only to quote, plan and deliver your move or storage.</p></div>
                </div>
            </div>
            <div class="col">
                <div class="ss-lg__glance-item h-100 d-flex gap-3">
                    <span class="ss-lg__glance-ico d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-user-shield"></i></span>
                    <div><strong>Only what we need</strong><p class="mb-0">We ask for contact and move details — nothing more than the job requires.</p></div>
                </div>
            </div>
            <div class="col">
                <div class="ss-lg__glance-item h-100 d-flex gap-3">
                    <span class="ss-lg__glance-ico d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-trash-can"></i></span>
                    <div><strong>Ask us to delete it</strong><p class="mb-0">Email or call us anytime to view, correct or remove your details.</p></div>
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
                    This Privacy Policy explains how <strong><?= esc($brandName) ?></strong> (“we”, “us”, “our”) collects, uses and protects
                    personal information when you visit <strong><?= esc($companydomain) ?></strong>, request a quote, or book our
                    storage, packing and moving services in <?= esc($city) ?> and across India.
                </p>

                <section id="scope" class="ss-lg__sec">
                    <h2><span>01</span> Scope of This Policy</h2>
                    <p>This policy applies to information you share with us through our website forms, phone calls, WhatsApp, email and
                    in person — for example when you ask for a storage unit, house shifting, office relocation or vehicle transport.</p>
                </section>

                <section id="collect" class="ss-lg__sec">
                    <h2><span>02</span> Information We Collect</h2>
                    <p>We only collect what we need to quote and deliver your service:</p>
                    <ul>
                        <li><strong>Contact details:</strong> your name, phone number and email address.</li>
                        <li><strong>Move &amp; storage details:</strong> pickup and delivery locations, type of move or service, preferred dates and any message you send us.</li>
                        <li><strong>Goods information:</strong> the items to be packed, moved or stored, and vehicle details for car or bike transport.</li>
                        <li><strong>Reviews:</strong> your name, email, city, rating, review text and any photos you choose to upload.</li>
                        <li><strong>Shipment tracking:</strong> the tracking or consignment number you enter to check delivery status.</li>
                    </ul>
                    <p>We do not ask for payment card details on this website.</p>
                </section>

                <section id="use" class="ss-lg__sec">
                    <h2><span>03</span> How We Use Your Information</h2>
                    <ul>
                        <li>To prepare a free quote and plan a survey for your move or storage.</li>
                        <li>To schedule our packing crew, vehicles and storage space.</li>
                        <li>To contact you by phone, SMS, WhatsApp or email about your booking, pickup and delivery.</li>
                        <li>To answer your questions and handle feedback or complaints.</li>
                        <li>To show customer reviews on our website (see section 05).</li>
                        <li>To keep records required for billing, tax and legal purposes.</li>
                    </ul>
                </section>

                <section id="share" class="ss-lg__sec">
                    <h2><span>04</span> When We Share Information</h2>
                    <div class="ss-lg__callout"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> We do not sell, rent or trade your personal information to anyone.</div>
                    <p>We share details only when it is needed to complete your service or required by law:</p>
                    <ul>
                        <li>With our own crew and drivers handling your packing, transport or storage.</li>
                        <li>With an insurance provider, if you choose transit insurance and a claim needs to be processed.</li>
                        <li>With government or law-enforcement authorities when we are legally required to.</li>
                    </ul>
                </section>

                <section id="reviews" class="ss-lg__sec">
                    <h2><span>05</span> Customer Reviews &amp; Photos</h2>
                    <p>When you post a review, your <strong>name, city, rating, review text and photos</strong> are shown publicly on our
                    <a href="<?= site_url('reviews') ?>">reviews page</a>. Your <strong>email address is never shown publicly</strong> — we use it
                    only to avoid duplicate reviews and to contact you if needed. Please don’t upload photos that show other people’s
                    personal information. You can ask us to edit or remove your review at any time.</p>
                </section>

                <section id="cookies" class="ss-lg__sec">
                    <h2><span>06</span> Cookies</h2>
                    <p>Our website uses only essential cookies needed for it to work — for example, to keep a form message on screen after
                    you submit it. We do not use advertising or tracking cookies. Videos embedded in our
                    <a href="<?= site_url('video-gallery') ?>">video gallery</a> (for example from YouTube) may set that provider’s own cookies
                    when you play them.</p>
                </section>

                <section id="security" class="ss-lg__sec">
                    <h2><span>07</span> How We Protect Your Data</h2>
                    <p>We take reasonable technical and organisational steps to protect your information: access to customer records is
                    limited to authorised staff, our admin system is password-protected, and uploaded files are checked before they are
                    saved. No website or storage method is 100% secure, but we work to keep your data safe.</p>
                </section>

                <section id="retention" class="ss-lg__sec">
                    <h2><span>08</span> How Long We Keep Data</h2>
                    <p>We keep your information for as long as needed to provide your service, handle any claims, and meet our legal,
                    tax and accounting obligations. After that, we delete it or keep it only in a form that no longer identifies you.</p>
                </section>

                <section id="rights" class="ss-lg__sec">
                    <h2><span>09</span> Your Rights &amp; Choices</h2>
                    <ul>
                        <li><strong>Access:</strong> ask what personal information we hold about you.</li>
                        <li><strong>Correction:</strong> ask us to fix details that are wrong or out of date.</li>
                        <li><strong>Deletion:</strong> ask us to delete your information, unless we must keep it by law.</li>
                        <li><strong>Opt out:</strong> ask us to stop sending you non-essential messages.</li>
                    </ul>
                    <p>To make a request, contact us using the details below. We may need to confirm your identity first.</p>
                </section>

                <section id="changes" class="ss-lg__sec">
                    <h2><span>10</span> Changes to This Policy</h2>
                    <p>We may update this Privacy Policy from time to time. The latest version will always be on this page, with the
                    “Last updated” date shown above.</p>
                </section>

                <section id="contact" class="ss-lg__sec ss-lg__contact">
                    <h2><span>11</span> Contact Us</h2>
                    <p>Questions about this policy or your personal information? Reach <?= esc($brandName) ?> at:</p>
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
                                <span><small class="d-block">Address</small><?= esc($address) ?></span>
                            </div>
                        </div>
                    </div>
                </section>
            </article>
        </div>
    </div>
</section>
