<?php
// Page banner (breadcrumb + H1 + intro) → app/Modules/About/Views/dynamic_breadcrumb.php
$bcTitle   = 'Customer Testimonials & Reviews';
$bcText    = ['Real feedback from customers who stored and moved with us in ' . $addressRegion . '.'];
$bcLinks   = [];
$bcCurrent = 'Testimonials';
?>
<?= view('Modules\About\Views\dynamic_breadcrumb', compact('bcTitle', 'bcText', 'bcLinks', 'bcCurrent'), ['saveData' => false]) ?>

<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
            <div style="background: #fff; padding: 30px; border-radius: var(--radius-md); border: 1px solid var(--border-color); box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
                <div style="color: #f59e0b; margin-bottom: 15px;">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p style="color: var(--text-muted); font-style: italic; margin-bottom: 20px;">"Exceptional service! They shifted our entire 3BHK from Mumbai to Bangalore in 48 hours without a single scratch on our crockery or glass furniture."</p>
                <div style="font-weight: 700; color: var(--dark);">Rajesh Sharma</div>
                <div style="font-size: 0.85rem; color: var(--text-muted);">IT Professional, Mumbai to Bangalore</div>
            </div>

            <div style="background: #fff; padding: 30px; border-radius: var(--radius-md); border: 1px solid var(--border-color); box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
                <div style="color: #f59e0b; margin-bottom: 15px;">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p style="color: var(--text-muted); font-style: italic; margin-bottom: 20px;">"Very polite team and punctual timing. The car carrier service was top-notch with live location tracking on WhatsApp."</p>
                <div style="font-weight: 700; color: var(--dark);">Pooja Kulkarni</div>
                <div style="font-size: 0.85rem; color: var(--text-muted);">Pune to Delhi</div>
            </div>

            <div style="background: #fff; padding: 30px; border-radius: var(--radius-md); border: 1px solid var(--border-color); box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
                <div style="color: #f59e0b; margin-bottom: 15px;">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p style="color: var(--text-muted); font-style: italic; margin-bottom: 20px;">"We moved our office with 40 computer systems and files over the weekend. On Monday morning our team started work without any downtime!"</p>
                <div style="font-weight: 700; color: var(--dark);">Amit Verma</div>
                <div style="font-size: 0.85rem; color: var(--text-muted);">Operations Head, Ahmedabad</div>
            </div>
        </div>
    </div>
</section>
