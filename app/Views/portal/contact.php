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
?>

<!-- Contact Hero -->
<section class="sow-page-hero sow-contact-hero sow-header-offset" style="background-image: url('<?= sow_img('home bannerbg.png') ?>');">
    <div class="container mx-auto px-4 sow-page-hero-body">
        <div class="sow-page-hero-content">
            <h1 class="sow-page-hero-title">
                <span class="sow-hero-title-green"><?= esc(lang('App.contactTitle')) ?></span>
            </h1>
            <p class="sow-page-hero-sub">Have questions about scrap pickup, vendor registration, or corporate solutions? Our support team is ready to help.</p>
            <div class="sow-page-hero-btns">
                <a href="tel:+918094141410" class="sow-btn-hero-primary">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    Call Helpline
                </a>
                <a href="mailto:info@scraponwheels.com" class="sow-btn-hero-light">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Email Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Quick Contact -->
<section class="sow-page-section sow-contact-quick">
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

<!-- Contact Details -->
<section class="sow-page-section sow-contact-main">
    <div class="container mx-auto px-4">
        <div class="sow-contact-main-grid">
            <div class="sow-page-card sow-contact-info-card">
                <div class="sow-section-heading sow-section-heading--left">
                    <h2><?= esc(lang('App.contactCompany')) ?></h2>
                    <div class="sow-title-underline"></div>
                </div>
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

            <div class="sow-page-card sow-contact-action-card">
                <div class="sow-section-heading sow-section-heading--left">
                    <h2>Get in Touch</h2>
                    <div class="sow-title-underline"></div>
                </div>
                <p class="sow-contact-action-text">Reach out to us and our team will respond within 24 hours.</p>
                <div class="sow-contact-action-btns">
                    <a href="tel:+918094141410" class="sow-btn-primary block text-center px-5 py-3 text-sm">Call Helpline</a>
                    <a href="mailto:info@scraponwheels.com" class="sow-btn-outline block text-center px-5 py-3 text-sm">Email Us</a>
                    <a href="<?= site_url('vendors') ?>" class="sow-btn-outline block text-center px-5 py-3 text-sm">Become a Vendor</a>
                </div>
                <div class="sow-contact-action-visual">
                    <img src="<?= sow_img('split_3_2.png') ?>" alt="Scrap on Wheels support team" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="sow-page-section sow-contact-cta">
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
