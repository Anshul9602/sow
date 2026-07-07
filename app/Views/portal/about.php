<?php
$values = [
    ['icon' => 'recycle', 'title' => 'Sustainability First', 'desc' => 'Promoting responsible recycling for a cleaner, greener India.'],
    ['icon' => 'shield', 'title' => 'Trusted & Verified', 'desc' => 'Every vendor on our network is verified for quality and reliability.'],
    ['icon' => 'rupee', 'title' => 'Fair Pricing', 'desc' => 'Transparent, market-linked rates with no hidden charges.'],
    ['icon' => 'network', 'title' => 'Pan-India Reach', 'desc' => 'Serving customers and vendors across 1000+ cities nationwide.'],
];

$stats = [
    ['value' => '50,000+', 'label' => 'Vendors Network', 'icon' => 'users'],
    ['value' => '100,000+ MT', 'label' => 'Scrap Recycled', 'icon' => 'recycle'],
    ['value' => '1,000+', 'label' => 'Cities Covered', 'icon' => 'stat-building'],
];
?>

<!-- About Hero -->
<section class="sow-page-hero sow-about-hero sow-header-offset" style="background-image: url('<?= sow_img('vendors-hero-bg.png') ?>');">
    <div class="container mx-auto px-4 sow-page-hero-body">
        <div class="sow-page-hero-content">
            <h1 class="sow-page-hero-title">
                <span class="sow-hero-title-black">About</span>
                <span class="sow-hero-title-green">Scrap on Wheels</span>
            </h1>
            <p class="sow-page-hero-sub">India&rsquo;s leading scrap collection and recycling platform — connecting households, businesses, and vendors for a sustainable future.</p>
            <div class="sow-page-hero-btns">
                <a href="<?= site_url('services') ?>" class="sow-btn-hero-primary">
                    Our Services
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <a href="<?= site_url('contact') ?>" class="sow-btn-hero-light">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<!-- Mission -->
<section class="sow-page-section sow-about-mission">
    <div class="container mx-auto px-4">
        <div class="sow-about-mission-grid">
            <div class="sow-page-card">
                <div class="sow-section-heading sow-section-heading--left">
                    <h2>Our Mission</h2>
                    <div class="sow-title-underline"></div>
                </div>
                <p>To revolutionize scrap collection in India by providing a transparent, technology-driven platform that benefits customers, vendors, and the environment.</p>
            </div>
            <div class="sow-page-card">
                <div class="sow-section-heading sow-section-heading--left">
                    <h2>Our Vision</h2>
                    <div class="sow-title-underline"></div>
                </div>
                <p>To become India&rsquo;s most trusted scrap recycling ecosystem — making waste management simple, profitable, and sustainable for everyone.</p>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="sow-page-section sow-about-values">
    <div class="container mx-auto px-4">
        <div class="sow-section-heading">
            <h2>What We Stand For</h2>
            <div class="sow-title-underline"></div>
        </div>
        <div class="sow-about-values-grid">
            <?php foreach ($values as $value): ?>
            <div class="sow-about-value-card">
                <div class="sow-about-value-icon"><?= sow_icon($value['icon']) ?></div>
                <h3><?= esc($value['title']) ?></h3>
                <p><?= esc($value['desc']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="sow-page-section sow-about-stats">
    <div class="container mx-auto px-4">
        <div class="sow-svc-stats-bar">
            <?php foreach ($stats as $stat): ?>
            <div class="sow-svc-stat-item">
                <div class="sow-svc-stat-icon-wrap"><?= sow_icon($stat['icon']) ?></div>
                <div class="sow-svc-stat-text">
                    <strong><?= esc($stat['value']) ?></strong>
                    <span><?= esc($stat['label']) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="sow-page-section sow-about-cta">
    <div class="container mx-auto px-4">
        <div class="sow-page-cta-card" style="background-image: url('<?= sow_img('bulk-scrap-banner.png') ?>');">
            <div class="sow-page-cta-content">
                <h2>Join the Scrap on Wheels Movement</h2>
                <p>Whether you need a pickup, want to become a vendor, or explore corporate solutions — we&rsquo;re here to help.</p>
                <a href="<?= site_url('contact') ?>" class="sow-page-cta-btn">
                    Get Started
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>
