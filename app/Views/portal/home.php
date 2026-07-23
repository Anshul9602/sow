<?php
use Config\SowContent;

$benefits = SowContent::homeBenefits();
$featuredServices = SowContent::homeFeaturedServices();
$businessFeatures = SowContent::businessFeatures();
?>

<!-- Hero Section -->
<section class="sow-hero sow-hero--figma sow-header-offset">
    <video class="sow-hero-video" autoplay muted loop playsinline poster="<?= sow_img('home bannerbg.png') ?>">
        <source src="<?= sow_img('sow.mp4') ?>" type="video/mp4">
    </video>
    <div class="sow-hero-inner">
        <div class="sow-hero-content sow-hero-content--figma">
            <h1 class="sow-hero-title sow-hero-title--figma">
                <span>India's Smart</span>
                <span>Scrap &amp; Recycling Platform</span>
            </h1>
            <p class="sow-hero-desc">Reliable scrap collection and responsible recycling for homes, businesses, industries, and institutions.</p>
            <div class="sow-hero-btns sow-hero-btns--figma">
                <a href="<?= site_url('contact') ?>" class="sow-btn-figma-primary">Request a Pickup</a>
                <a href="<?= site_url('resources') ?>" class="sow-btn-figma-dark">
                    <span class="sow-btn-figma-dark-icons">
                        <img src="<?= sow_figma_icon('apple') ?>" alt="" width="38" height="38">
                        <img src="<?= sow_figma_icon('android') ?>" alt="" width="38" height="38">
                    </span>
                    Download the App
                </a>
            </div>
        </div>
    </div>
    <div class="sow-hero-badge" aria-hidden="true">
        <img src="<?= sow_figma_icon('leaf-badge') ?>" alt="" class="sow-hero-badge-icon" width="54" height="54">
        <p class="sow-hero-badge-text">Sustainable Today for a Better Tomorrow</p>
    </div>
</section>

<!-- Benefits Bar -->
<section class="sow-benefits-bar">
    <div class="container mx-auto px-4">
        <div class="sow-benefits-grid">
            <?php foreach ($benefits as $benefit): ?>
            <div class="sow-benefit-item">
                <div class="sow-benefit-icon">
                    <img src="<?= sow_figma_icon($benefit['icon']) ?>" alt="" width="48" height="48">
                </div>
                <p><?= esc($benefit['label']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Our Services -->
<section id="services" class="sow-home-services">
    <div class="container mx-auto px-4">
        <div class="sow-home-services-heading">
            <span class="sow-label">OUR SERVICES</span>
            <h2>Scrap Management Solutions</h2>
        </div>
        <div class="sow-home-services-cards">
            <?php foreach ($featuredServices as $service): ?>
            <article class="sow-home-service-card">
                <div class="sow-home-service-card-img">
                    <img src="<?= sow_img($service['image']) ?>" alt="<?= esc($service['title']) ?>">
                </div>
                <div class="sow-home-service-card-body">
                    <h3><?= esc($service['title']) ?></h3>
                    <p><?= esc($service['desc']) ?></p>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <div class="sow-home-services-cta">
            <a href="<?= site_url('services') ?>" class="sow-btn-figma-black">Explore all services</a>
        </div>
    </div>
</section>

<!-- Grow With Us (Vendors) -->
<section class="sow-vendor-banner">
    <div class="sow-vendor-banner-inner">
        <div class="sow-vendor-banner-content">
            <span class="sow-label sow-label--white">FOR VENDORS</span>
            <h2>Grow With Us</h2>
            <p>Join our vendor network and unlock new opportunities.</p>
            <a href="<?= site_url('vendors') ?>" class="sow-btn-figma-black">
                Become a Vendor
                <img src="<?= sow_figma_icon('arrow-right') ?>" alt="" width="24" height="24">
            </a>
        </div>
        <div class="sow-vendor-banner-img">
            <img src="<?= sow_img('home/vendor-handshake.png') ?>" alt="Vendor partnership handshake">
        </div>
    </div>
</section>

<!-- Business Scrap Solutions -->
<section class="sow-business-banner">
    <div class="container mx-auto px-4">
        <div class="sow-business-banner-inner">
            <div class="sow-business-banner-img">
                <img src="<?= sow_img('home/vendor-handshake.png') ?>" alt="Business scrap solutions partnership">
            </div>
            <div class="sow-business-banner-content">
                <span class="sow-label">FOR BUSINESSES</span>
                <h2>Business Scrap Solutions</h2>
                <p>Efficient scrap management for organisations of every size.</p>
                <ul class="sow-business-features">
                    <?php foreach ($businessFeatures as $feature): ?>
                    <li>
                        <img src="<?= sow_figma_icon($feature['icon']) ?>" alt="" width="32" height="32">
                        <span><?= esc($feature['label']) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <a href="<?= site_url('contact') ?>" class="sow-btn-figma-black">
                    Get in Touch
                    <img src="<?= sow_figma_icon('arrow-right') ?>" alt="" width="24" height="24">
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Sustainability Banner -->
<section class="sow-sustainability-banner">
    <div class="container mx-auto px-4">
        <div class="sow-sustainability-inner">
            <div class="sow-sustainability-heading">
                <span class="sow-label">SUSTAINABILITY</span>
                <h2>Recycling for a <span class="capitalize">better tomorrow</span></h2>
            </div>
            <div class="sow-sustainability-divider" aria-hidden="true"></div>
            <p class="sow-sustainability-text">Every collection helps reduce waste, conserve resources and build a cleaner, greener future for generations to come.</p>
            <div class="sow-sustainability-img">
                <img src="<?= sow_img('home/sustainability-plant.png') ?>" alt="Green seedling representing sustainability">
            </div>
        </div>
    </div>
</section>