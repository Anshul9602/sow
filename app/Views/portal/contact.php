<?php
$quickContacts = [
    ['icon' => 'phone', 'title' => 'Call Us', 'value' => lang('App.contactPhone'), 'href' => 'tel:+918094141410', 'link' => true],
    ['icon' => 'email', 'title' => 'Email Us', 'value' => lang('App.contactEmail'), 'href' => 'mailto:info@scraponwheels.com', 'link' => true],
    ['icon' => 'location', 'title' => 'Visit Us', 'value' => lang('App.contactAddress'), 'href' => null, 'link' => false],
    ['icon' => 'clock', 'title' => 'Working Hours', 'value' => lang('App.contactHours'), 'href' => null, 'link' => false],
];

$contactDetails = [
    ['icon' => 'location', 'text' => lang('App.contactAddress')],
    ['icon' => 'phone', 'text' => lang('App.contactPhone'), 'href' => 'tel:+918094141410'],
    ['icon' => 'email', 'text' => lang('App.contactEmail'), 'href' => 'mailto:info@scraponwheels.com'],
    ['icon' => 'globe', 'text' => lang('App.contactWebsite')],
    ['icon' => 'clock', 'text' => lang('App.contactHours')],
];

$subjects = [
    'general'   => lang('App.contactSubjectGeneral'),
    'pickup'    => lang('App.contactSubjectPickup'),
    'vendor'    => lang('App.contactSubjectVendor'),
    'corporate' => lang('App.contactSubjectCorporate'),
    'other'     => lang('App.contactSubjectOther'),
];

$errors = is_array($errors ?? null) ? $errors : [];
?>

<!-- Contact Hero -->
<section class="sow-contact-page-hero sow-about-hero sow-header-offset">
    <div class="sow-about-hero-media" aria-hidden="true">
        <img src="<?= sow_img('about/about-hero-bg.png') ?>" alt="">
    </div>
    <div class="sow-about-hero-overlay" aria-hidden="true"></div>
    <div class="sow-about-hero-inner">
        <div class="sow-about-hero-copy">
            <h1 class="sow-about-hero-title"><?= esc(lang('App.contactTitle')) ?></h1>
            <hr class="sow-about-hero-line">
            <p class="sow-about-hero-desc"><?= esc(lang('App.contactHeroDesc')) ?></p>
            <div class="sow-contact-hero-btns">
                <a href="tel:+918094141410" class="sow-btn-figma-primary">Call Helpline</a>
                <a href="mailto:info@scraponwheels.com" class="sow-btn-figma-dark">Email Us</a>
            </div>
        </div>
    </div>
</section>

<!-- Quick Contact -->
<section class="sow-contact-quick">
    <div class="container mx-auto px-4">
        <div class="sow-contact-quick-grid">
            <?php foreach ($quickContacts as $item): ?>
            <div class="sow-contact-quick-card">
                <div class="sow-contact-quick-icon"><?= sow_icon($item['icon']) ?></div>
                <h3><?= esc($item['title']) ?></h3>
                <?php if ($item['link']): ?>
                <a href="<?= esc($item['href']) ?>"><?= esc($item['value']) ?></a>
                <?php else: ?>
                <p><?= esc($item['value']) ?></p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Contact Form & Info -->
<section class="sow-contact-form-section">
    <div class="container mx-auto px-4">
        <div class="sow-contact-form-grid">
            <div class="sow-contact-form-card">
                <div class="sow-contact-form-heading">
                    <h2><?= esc(lang('App.contactFormTitle')) ?></h2>
                    <p><?= esc(lang('App.contactFormDesc')) ?></p>
                </div>

                <?php if (! empty($success)): ?>
                <div class="sow-contact-alert sow-contact-alert--success" role="status">
                    <?= esc($success) ?>
                </div>
                <?php endif; ?>

                <?php if (! empty($errors['form'])): ?>
                <div class="sow-contact-alert sow-contact-alert--error" role="alert">
                    <?= esc($errors['form']) ?>
                </div>
                <?php endif; ?>

                <form action="<?= site_url('contact') ?>" method="post" class="sow-contact-form" id="contact-form" accept-charset="utf-8">
                    <?= csrf_field() ?>
                    <div class="sow-contact-form-row">
                        <div class="sow-contact-field">
                            <label for="contact-name"><?= esc(lang('App.contactFormName')) ?></label>
                            <input type="text" id="contact-name" name="name" value="<?= esc(old('name')) ?>" required autocomplete="name">
                            <?php if (! empty($errors['name'])): ?>
                            <span class="sow-contact-field-error"><?= esc($errors['name']) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="sow-contact-field">
                            <label for="contact-phone"><?= esc(lang('App.contactFormPhone')) ?></label>
                            <input type="tel" id="contact-phone" name="phone" value="<?= esc(old('phone')) ?>" required autocomplete="tel">
                            <?php if (! empty($errors['phone'])): ?>
                            <span class="sow-contact-field-error"><?= esc($errors['phone']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="sow-contact-form-row">
                        <div class="sow-contact-field">
                            <label for="contact-email"><?= esc(lang('App.contactFormEmail')) ?></label>
                            <input type="email" id="contact-email" name="email" value="<?= esc(old('email')) ?>" required autocomplete="email">
                            <?php if (! empty($errors['email'])): ?>
                            <span class="sow-contact-field-error"><?= esc($errors['email']) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="sow-contact-field">
                            <label for="contact-company"><?= esc(lang('App.contactFormCompany')) ?></label>
                            <input type="text" id="contact-company" name="company" value="<?= esc(old('company')) ?>" autocomplete="organization">
                            <?php if (! empty($errors['company'])): ?>
                            <span class="sow-contact-field-error"><?= esc($errors['company']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="sow-contact-field">
                        <label for="contact-subject"><?= esc(lang('App.contactFormSubject')) ?></label>
                        <select id="contact-subject" name="subject" required>
                            <option value="" disabled <?= old('subject') === null || old('subject') === '' ? 'selected' : '' ?>>Select a subject</option>
                            <?php foreach ($subjects as $value => $label): ?>
                            <option value="<?= esc($value) ?>" <?= old('subject') === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (! empty($errors['subject'])): ?>
                        <span class="sow-contact-field-error"><?= esc($errors['subject']) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="sow-contact-field">
                        <label for="contact-message"><?= esc(lang('App.contactFormMessage')) ?></label>
                        <textarea id="contact-message" name="message" rows="5" required><?= esc(old('message')) ?></textarea>
                        <?php if (! empty($errors['message'])): ?>
                        <span class="sow-contact-field-error"><?= esc($errors['message']) ?></span>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="sow-btn-figma-primary sow-contact-form-submit"><?= esc(lang('App.contactFormSubmit')) ?></button>
                </form>
            </div>

            <aside class="sow-contact-side">
                <div class="sow-contact-side-card">
                    <h2><?= esc(lang('App.contactInfoTitle')) ?></h2>
                    <p class="sow-contact-side-company"><?= esc(lang('App.contactCompany')) ?></p>
                    <ul class="sow-contact-info-list">
                        <?php foreach ($contactDetails as $detail): ?>
                        <li>
                            <span class="sow-contact-info-icon"><?= sow_icon($detail['icon']) ?></span>
                            <?php if (! empty($detail['href'])): ?>
                            <a href="<?= esc($detail['href']) ?>"><?= esc($detail['text']) ?></a>
                            <?php else: ?>
                            <span><?= esc($detail['text']) ?></span>
                            <?php endif; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="sow-contact-side-card sow-contact-app-card">
                    <h2><?= esc(lang('App.contactAppTitle')) ?></h2>
                    <p><?= esc(lang('App.contactAppDesc')) ?></p>
                    <div class="sow-contact-app-btns">
                        <a href="<?= esc(sow_app_ios_url()) ?>" class="sow-btn-app-store sow-btn-app-store--ios" target="_blank" rel="noopener noreferrer">
                            <img src="<?= sow_figma_icon('apple') ?>" alt="" width="32" height="32">
                            Download for iOS
                        </a>
                        <a href="<?= esc(sow_app_android_url()) ?>" class="sow-btn-app-store sow-btn-app-store--android" target="_blank" rel="noopener noreferrer">
                            <img src="<?= sow_figma_icon('android') ?>" alt="" width="32" height="32">
                            Download for Android
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="sow-contact-cta">
    <div class="container mx-auto px-4">
        <div class="sow-page-cta-card" style="background-image: url('<?= sow_img('bulk-scrap-banner.png') ?>');">
            <div class="sow-page-cta-content">
                <h2>Ready to Schedule a Pickup?</h2>
                <p>Book a doorstep scrap collection and get the best market rates with instant payment.</p>
                <a href="tel:+918094141410" class="sow-page-cta-btn">
                    Book Pickup
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>
