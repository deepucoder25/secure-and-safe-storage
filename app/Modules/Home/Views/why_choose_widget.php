<?php
$advantages = [
    ['icon' => 'fa-shield-halved', 'title' => '100% Insured Transit', 'desc' => 'Comprehensive transit insurance policy for complete peace of mind throughout the journey.'],
    ['icon' => 'fa-clock', 'title' => 'On-Time Guarantee', 'desc' => 'Strict schedule compliance with live GPS updates and committed delivery windows.'],
    ['icon' => 'fa-tags', 'title' => 'Transparent Rates', 'desc' => 'Zero hidden charges, upfront transparent quotes with no surprise toll or packaging costs.'],
    ['icon' => 'fa-user-tie', 'title' => 'Trained & Verified Crew', 'desc' => 'Background-checked movers who handle delicate electronics, antiques, and heavy furniture.'],
    ['icon' => 'fa-truck-fast', 'title' => 'Nationwide Container Fleet', 'desc' => 'Modern fleet of weatherproof enclosed container trucks connecting 500+ Indian cities.'],
    ['icon' => 'fa-headset', 'title' => '24x7 Personal Support', 'desc' => 'A dedicated relocation officer assigned to guide you from pickup survey until final unboxing.'],
];
?>
<section class="section ss-sec" aria-labelledby="why-title">
    <div class="container">
        <header class="ss-head text-center mx-auto mb-4 mb-lg-5">
            <div class="ss-kicker d-flex justify-content-center align-items-center gap-3 mb-3">
                <span class="ss-eyebrow d-inline-flex align-items-center gap-2 rounded-pill">
                    <i class="fa-solid fa-award" aria-hidden="true"></i> Core Advantages
                </span>
            </div>
            <h2 id="why-title" class="ss-title mb-2">Why Choose Us <span class="ss-accent">For Your Move?</span></h2>
            <div class="ss-divider d-flex justify-content-center align-items-center gap-3 mb-3" aria-hidden="true">
                <i class="fa-solid fa-star"></i>
            </div>
            <p class="ss-lead mx-auto mb-0">We combine proven field experience with modern logistics practices for a safe shifting experience.</p>
        </header>
        <div class="card-grid">
            <?php foreach ($advantages as $w): ?>
                <div style="background: #ffffff; padding: 25px; border-radius: var(--radius-lg); border: 1px solid var(--border-color); display: flex; gap: 18px; align-items: flex-start;">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;">
                        <i class="fa-solid <?= $w['icon'] ?>"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--dark); margin-bottom: 6px;"><?= $w['title'] ?></h3>
                        <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.5;"><?= $w['desc'] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
