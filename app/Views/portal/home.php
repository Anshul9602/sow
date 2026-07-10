<?php
$services = [
    ['icon' => 'truck', 'title' => 'Scrap Collection', 'desc' => 'Hassle-free doorstep scrap pickup service.'],
    ['icon' => 'ewaste', 'title' => 'E-Waste Recycling', 'desc' => 'Safe and responsible e-waste recycling.'],
    ['icon' => 'factory', 'title' => 'Industrial Scrap', 'desc' => 'Bulk scrap collection for industries.'],
    ['icon' => 'battery-recycle', 'title' => 'Battery Recycling', 'desc' => 'Safe disposal of all types of batteries.'],
    ['icon' => 'car', 'title' => 'Vehicle Scrapping', 'desc' => 'End-to-end vehicle scrapping solution.'],
    ['icon' => 'excavator', 'title' => 'Demolition Scrap', 'desc' => 'Collection of demolition and construction scrap.'],
];

$steps = [
    ['num' => 1, 'icon' => 'calendar', 'title' => 'Book Pickup', 'desc' => 'Schedule pickup online or via app'],
    ['num' => 2, 'icon' => 'truck', 'title' => 'We Collect', 'desc' => 'Our team will collect the scrap'],
    ['num' => 3, 'icon' => 'scale', 'title' => 'Weigh & Verify', 'desc' => 'Digital weighing for accuracy'],
    ['num' => 4, 'icon' => 'wallet', 'title' => 'Instant Payment', 'desc' => 'Get paid instantly in your wallet'],
];

$rates = [
    ['material' => 'Copper', 'price' => '₹ 820 /kg'],
    ['material' => 'Aluminum', 'price' => '₹ 210 /kg'],
    ['material' => 'Iron', 'price' => '₹ 42 /kg'],
    ['material' => 'Paper', 'price' => '₹ 18 /kg'],
    ['material' => 'Plastic', 'price' => '₹ 25 /kg'],
];

$stats = [
    ['value' => '50,000+', 'label' => 'Vendors Network', 'icon' => 'users'],
    ['value' => '1,000+', 'label' => 'Corporate Clients', 'icon' => 'stat-building'],
    ['value' => '100,000+ MT', 'label' => 'Scrap Recycled', 'icon' => 'recycle'],
    ['value' => '250,000+ Tons', 'label' => 'CO₂ Reduced', 'icon' => 'leaf'],
];
?>

<!-- Hero Section -->
<section class="sow-hero sow-header-offset" style="background-image: url('<?= sow_img('home bannerbg.png') ?>');">
    <div class="container mx-auto px-4 sow-hero-body">
        <div class="sow-hero-content">
            <h1 class="sow-hero-title">
                <span class="sow-hero-title-black">India's Smart</span>
                <span class="sow-hero-title-green">Scrap &amp; Recycling Platform</span>
            </h1>
            <div class="sow-hero-sub">
                <p>We collect. We recycle. We create value.</p>
                <p>Join us in building a cleaner and greener tomorrow.</p>
            </div>
            <div class="sow-hero-btns">
                <a href="<?= site_url('contact') ?>" class="sow-btn-hero-primary">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Schedule Pickup
                </a>
                <a href="<?= site_url('vendors') ?>" class="sow-btn-hero-light">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Become a Vendor
                </a>
                <a href="<?= site_url('corporate-solutions') ?>" class="sow-btn-hero-light">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2m-16 0H3"/></svg>
                    Corporate Solutions
                </a>
                <a href="#download-app" class="sow-btn-hero-download">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Download App
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Bar -->
<div class="sow-stat-bar-wrap container mx-auto px-4">
    <div class="sow-stat-bar">
        <div class="sow-stat-grid">
            <?php foreach ($stats as $stat): ?>
            <div class="sow-stat-item">
                <div class="sow-stat-icon-wrap">
                    <?= sow_icon($stat['icon']) ?>
                </div>
                <div class="sow-stat-text">
                    <strong><?= esc($stat['value']) ?></strong>
                    <span><?= esc($stat['label']) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Our Services -->
<section id="services" class="sow-services">
    <div class="container mx-auto px-4">
        <div class="sow-section-heading">
            <h2>Our Services</h2>
            <div class="sow-title-underline"></div>
        </div>
        <div class="sow-services-grid">
            <?php foreach ($services as $service): ?>
            <div class="sow-service-card">
                <div class="sow-service-icon-wrap">
                    <?= sow_icon($service['icon']) ?>
                </div>
                <h3><?= esc($service['title']) ?></h3>
                <p><?= esc($service['desc']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How It Works & Live Scrap Rates -->
<section class="sow-process-section">
    <div class="container mx-auto px-4">
        <div class="sow-process-row">
            <div class="sow-process-card">
                <h2 class="sow-process-title">How It Works</h2>
                <div class="sow-process-scroll">
                <div class="sow-process-steps">
                    <?php foreach ($steps as $index => $step): ?>
                    <?php if ($index > 0): ?>
                    <span class="sow-process-arrow" aria-hidden="true">&rsaquo;</span>
                    <?php endif; ?>
                    <div class="sow-process-step">
                        <div class="sow-step-num"><?= $step['num'] ?></div>
                        <div class="sow-step-icon-box"><?= sow_icon($step['icon']) ?></div>
                        <h4><?= esc($step['title']) ?></h4>
                        <p><?= esc($step['desc']) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
                </div>
            </div>

            <div class="sow-rates-card">
                <div class="sow-rates-header">
                    <h3>Live Scrap Rates</h3>
                    <a href="<?= site_url('rate-card') ?>">View All Rates</a>
                </div>
                <div class="sow-rates-list">
                    <?php foreach ($rates as $rate): ?>
                    <div class="sow-rates-row">
                        <span class="sow-rates-material"><?= esc($rate['material']) ?></span>
                        <span class="price"><?= esc($rate['price']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="sow-rates-footer">
                    Rates updated today, 10:30 AM
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vendor, Corporate & App Download -->
<section class="sow-promo-section">
    <div class="container mx-auto px-4">
        <div class="sow-promo-grid">
            <div class="sow-cta-vendor sow-promo-card">
                <div class="sow-cta-vendor-content">
                    <h3>Join India's Largest Scrap Vendor Network</h3>
                    <ul>
                        <li>Daily scrap leads</li>
                        <li>Smart route optimization</li>
                        <li>Instant payments</li>
                        <li>Digital invoices</li>
                        <li>Training &amp; support</li>
                    </ul>
                    <a href="<?= site_url('vendors') ?>" class="sow-btn-pill-white">
                        Join Now
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
                <div class="sow-cta-vendor-img">
                    <img src="<?= sow_img('split_1_2.png') ?>" alt="Scrap on Wheels vendor with truck">
                </div>
            </div>

            <div class="sow-cta-corporate sow-promo-card">
                <div class="sow-cta-corporate-content">
                    <h3>Corporate Solutions</h3>
                    <p class="sub">Simplify your scrap management and reduce costs.</p>
                    <ul>
                        <li>Bulk Scrap Procurement</li>
                        <li>Vendor Management</li>
                        <li>Custom Reporting</li>
                        <li>Sustainable Operations</li>
                    </ul>
                    <a href="<?= site_url('corporate-solutions') ?>" class="sow-btn-pill-green">
                        Request a Proposal
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
                <div class="sow-cta-corporate-img">
                    <img src="<?= sow_img('split_1_3.png') ?>" alt="Corporate dashboard">
                </div>
            </div>

            <div class="sow-app-preview sow-promo-card">
                <div class="sow-app-preview-phones">
                    <img src="<?= sow_img('split_2_2.png') ?>" alt="Customer and Vendor mobile apps">
                </div>
                <div class="sow-app-preview-text">
                    <div class="sow-app-preview-item">
                        <h4>Customer App</h4>
                        <p>Book pickup, track orders, check rates &amp; more.</p>
                    </div>
                    <div class="sow-app-preview-item">
                        <h4>Vendor App</h4>
                        <p>Manage pickups, track earnings &amp; invoices.</p>
                    </div>
                </div>
            </div>

            <div id="download-app" class="sow-app-download sow-promo-card">
                <div class="sow-app-download-content">
                    <h2>Download Our Apps</h2>
                    <p>Available on</p>
                    <div class="sow-store-badges">
                        <img src="<?= sow_img('split_3_0.png') ?>" alt="Get it on Google Play and App Store">
                    </div>
                </div>
                <div class="sow-app-download-illust">
                    <img src="<?= sow_img('split_2_3.png') ?>" alt="Scrap collection truck and delivery">
                </div>
            </div>
        </div>
    </div>
</section>
