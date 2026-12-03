<?php
/**
 * Write Review modal
 * Styles: public/assets/css/style.css → "REVIEW MODAL (.ss-rm-*)"
 * Posts to reviews/submit (AJAX, falls back to normal POST).
 */
?>
<div class="modal fade ss-rm" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content ss-rm__content border-0">

            <div class="ss-rm__head position-relative d-flex align-items-center gap-3">
                <span class="ss-rm__head-ico d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-comment-dots"></i></span>
                <div class="flex-grow-1">
                    <h2 class="ss-rm__title mb-0" id="reviewModalLabel">Write a Review</h2>
                    <p class="ss-rm__sub mb-0">How was your experience with <?= esc(ucwords(strtolower($company3 ?? ''))) ?>?</p>
                </div>
                <button type="button" class="ss-rm__close d-inline-flex align-items-center justify-content-center flex-shrink-0" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>

            <div class="modal-body ss-rm__body">
                <div id="reviewModalResult" aria-live="polite"></div>

                <form id="reviewForm" action="<?= site_url('reviews/submit') ?>" method="post" onsubmit="handleReviewSubmit(event)" enctype="multipart/form-data" novalidate>

                    <!-- Star rating (pure CSS highlight; radios kept for accessibility) -->
                    <fieldset class="ss-rm__rating text-center mb-3">
                        <legend class="ss-rm__label mb-2">Your Rating</legend>
                        <div class="ss-rm__stars d-inline-flex flex-row-reverse justify-content-center">
                            <?php
                            $rateText = [5 => 'Excellent', 4 => 'Very Good', 3 => 'Good', 2 => 'Fair', 1 => 'Poor'];
                            for ($s = 5; $s >= 1; $s--): ?>
                                <input type="radio" class="ss-rm__star-input visually-hidden" name="rating" value="<?= $s ?>" id="rmStar<?= $s ?>" data-text="<?= $rateText[$s] ?>"<?= $s === 5 ? ' checked' : '' ?>>
                                <label for="rmStar<?= $s ?>" class="ss-rm__star" title="<?= $s ?> star<?= $s > 1 ? 's' : '' ?> – <?= $rateText[$s] ?>">
                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                    <span class="visually-hidden"><?= $s ?> star<?= $s > 1 ? 's' : '' ?></span>
                                </label>
                            <?php endfor; ?>
                        </div>
                        <span class="ss-rm__rate-text d-block mt-1" id="rmRateText">Excellent</span>
                    </fieldset>

                    <div class="row g-2 g-sm-3">
                        <div class="col-sm-6">
                            <label class="ss-rm__label" for="rmName">Full Name <span aria-hidden="true">*</span></label>
                            <div class="ss-rm__field">
                                <i class="fa-solid fa-user" aria-hidden="true"></i>
                                <input type="text" id="rmName" name="name" class="ss-rm__input" required autocomplete="name" placeholder="Your name">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label class="ss-rm__label" for="rmEmail">Email Address <span aria-hidden="true">*</span></label>
                            <div class="ss-rm__field">
                                <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                                <input type="email" id="rmEmail" name="email" class="ss-rm__input" required autocomplete="email" placeholder="you@example.com">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="ss-rm__label" for="rmCity">City / Location</label>
                            <div class="ss-rm__field">
                                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                <input type="text" id="rmCity" name="city" class="ss-rm__input" autocomplete="address-level2" placeholder="e.g. <?= esc($addressRegion ?? 'Bangalore', 'attr') ?>">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="ss-rm__label" for="rmReview">Your Experience <span aria-hidden="true">*</span></label>
                            <textarea id="rmReview" name="review" class="ss-rm__input ss-rm__textarea" rows="3" required maxlength="1500" placeholder="Tell us about the packing, moving or storage service you received..."></textarea>
                        </div>
                        <div class="col-12">
                            <span class="ss-rm__label">Add Photos <small>(optional, up to 3)</small></span>
                            <label class="ss-rm__drop d-flex align-items-center gap-3" for="rmPhotos">
                                <span class="ss-rm__drop-ico d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><i class="fa-solid fa-camera"></i></span>
                                <span class="lh-sm">
                                    <strong class="d-block" id="rmPhotosText">Click to upload photos</strong>
                                    <small>JPG, PNG or WEBP · max 5 MB each</small>
                                </span>
                            </label>
                            <input type="file" id="rmPhotos" name="review_images[]" class="visually-hidden" multiple accept="image/jpeg,image/png,image/webp,image/gif">
                        </div>
                    </div>

                    <button type="submit" id="reviewSubmitBtn" class="btn ss-btn ss-btn--primary rounded-pill fw-semibold w-100 d-inline-flex align-items-center justify-content-center gap-2 mt-3">
                        <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Submit Review
                    </button>
                    <p class="ss-rm__privacy text-center mb-0 mt-2"><i class="fa-solid fa-lock" aria-hidden="true"></i> Your email is never shown publicly.</p>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const form = document.getElementById('reviewForm');
    if (!form) return;

    // Rating label text
    form.querySelectorAll('.ss-rm__star-input').forEach(function (r) {
        r.addEventListener('change', function () {
            document.getElementById('rmRateText').textContent = r.dataset.text;
        });
    });

    // Selected photos text
    const photos = document.getElementById('rmPhotos');
    photos.addEventListener('change', function () {
        const n = photos.files.length;
        document.getElementById('rmPhotosText').textContent =
            n === 0 ? 'Click to upload photos' : (n > 3 ? 'Only the first 3 photos will be uploaded' : n + ' photo' + (n > 1 ? 's' : '') + ' selected');
    });
})();

function showReviewMsg(type, msg) {
    const box = document.getElementById('reviewModalResult');
    box.innerHTML = '';
    const div = document.createElement('div');
    div.className = 'ss-rm__alert ss-rm__alert--' + type;
    div.textContent = msg;
    box.appendChild(div);
}

function handleReviewSubmit(e) {
    e.preventDefault();
    const form = document.getElementById('reviewForm');
    const submitBtn = document.getElementById('reviewSubmitBtn');
    const btnHtml = '<i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Submit Review';

    const name = form.querySelector('[name="name"]').value.trim();
    const email = form.querySelector('[name="email"]');
    const review = form.querySelector('[name="review"]').value.trim();

    if (!name || !email.value.trim() || !review) {
        showReviewMsg('error', 'Please fill in your name, email and review.');
        return;
    }
    if (!email.checkValidity()) {
        showReviewMsg('error', 'Please enter a valid email address.');
        return;
    }

    const formData = new FormData(form);
    formData.append('ajax', '1');

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Submitting...';
    document.getElementById('reviewModalResult').innerHTML = '';

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function (res) { return res.json(); })
    .then(function (data) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = btnHtml;

        if (data.status === 'success') {
            showReviewMsg('success', data.message || 'Thank you! Your review has been submitted.');

            const pageAlert = document.getElementById('pageSuccessAlert');
            if (pageAlert) {
                pageAlert.classList.remove('d-none');
                document.getElementById('pageSuccessText').textContent = data.message || 'Thank you! Your review has been submitted.';
            }
            if (data.review && typeof prependReviewCard === 'function') {
                prependReviewCard(data.review);
            }

            form.reset();
            document.getElementById('rmRateText').textContent = 'Excellent';
            document.getElementById('rmPhotosText').textContent = 'Click to upload photos';

            setTimeout(function () {
                const modalEl = document.getElementById('reviewModal');
                (bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl)).hide();
                document.getElementById('reviewModalResult').innerHTML = '';
            }, 1600);
        } else {
            showReviewMsg('error', data.message || 'Something went wrong. Please try again.');
        }
    })
    .catch(function () {
        submitBtn.disabled = false;
        submitBtn.innerHTML = btnHtml;
        showReviewMsg('error', 'Unable to submit review. Please try again.');
    });
}
</script>
