<?php
use Config\SowContent;

$team = SowContent::aboutTeam();
?>

<!-- About Hero (Figma 3156:77) -->
<section class="sow-about-hero sow-header-offset">
    <div class="sow-about-hero-media" aria-hidden="true">
        <img src="<?= sow_img('about/about-hero-bg.png') ?>" alt="">
    </div>
    <div class="sow-about-hero-overlay" aria-hidden="true"></div>
    <div class="sow-about-hero-inner">
        <div class="sow-about-hero-copy">
            <h1 class="sow-about-hero-title">Building India's Smart Recycling Network</h1>
            <hr class="sow-about-hero-line">
            <p class="sow-about-hero-desc">Scrap On Wheels connects buyers and sellers through a technology-driven B2B marketplace, making scrap trading faster and efficient.</p>
        </div>
    </div>
</section>

<!-- About Intro (Figma 3156:98) -->
<section class="sow-about-intro">
    <div class="container mx-auto px-4">
        <div class="sow-about-intro-grid">
            <div class="sow-about-intro-text">
                <h2 class="sow-about-intro-heading">
                    <span>About</span>
                    <span class="sow-about-intro-heading-accent">Scrap On Wheels</span>
                </h2>
                <p>Scrap On Wheels is India's technology-driven B2B scrap marketplace connecting businesses across the recycling ecosystem.</p>
                <p>We simplify scrap buying, selling, and procurement with verified vendors, live market rates, digital transactions, and nationwide connectivity.</p>
            </div>
            <div class="sow-about-intro-panel">
                <div class="sow-about-intro-panel-content">
                    <p>We support ferrous &amp; non-ferrous metals, paper, plastic, e-waste, batteries, machinery, industrial scrap, and vehicle scrap.</p>
                    <p>By enabling responsible recycling, we help businesses recover value while supporting India's circular economy.</p>
                </div>
                <img src="<?= sow_img('about/about-recycle-graphic.svg') ?>" alt="" class="sow-about-intro-panel-graphic" width="497" height="442">
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission (Figma 3156:133) -->
<section class="sow-about-vm">
    <div class="container mx-auto px-4">
        <div class="sow-about-vm-grid">
            <article class="sow-about-vm-card">
                <h2 class="sow-about-vm-heading">
                    <span>Our</span>
                    <span class="sow-about-vm-heading-accent"> Vision</span>
                </h2>
                <hr class="sow-about-vm-line">
                <p>To build India's most trusted digital marketplace for the recycling industry.</p>
            </article>
            <article class="sow-about-vm-card">
                <h2 class="sow-about-vm-heading">
                    <span>Our </span>
                    <span class="sow-about-vm-heading-accent">Mission</span>
                </h2>
                <hr class="sow-about-vm-line">
                <ul class="sow-about-vm-list">
                    <li>Digitize India's scrap industry</li>
                    <li>Connect verified businesses nationwide</li>
                    <li>Deliver transparent market rates</li>
                    <li>Simplify scrap trading</li>
                    <li>Promote sustainable recycling</li>
                </ul>
            </article>
        </div>
    </div>
</section>

<!-- Our Team (Figma 3156:161) -->
<section class="sow-about-team">
    <div class="container mx-auto px-4">
        <div class="sow-about-team-heading">
            <h2 class="sow-about-team-title">
                <span>Our</span>
                <span class="sow-about-team-title-accent"> Team</span>
            </h2>
            <p>A passionate team of industry experts, technology leaders, and business professionals building India's future recycling marketplace.</p>
        </div>
        <div class="sow-about-team-grid">
            <?php foreach ($team as $member): ?>
            <article class="sow-about-team-card">
                <div class="sow-about-team-photo">
                    <img src="<?= sow_img($member['image']) ?>" alt="<?= esc($member['name']) ?>" loading="lazy">
                </div>
                <div class="sow-about-team-info">
                    <h3><?= esc($member['name']) ?></h3>
                    <p class="sow-about-team-role"><?= esc($member['role']) ?></p>
                    <p class="sow-about-team-desc"><?= esc($member['desc']) ?></p>
                </div>
            </article>
            <?php endforeach; ?>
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

<!-- Download App Banner -->
<section id="download-app" class="sow-app-download-banner">
    <div class="sow-app-download-inner">
        <div class="sow-app-download-content">
            <h2 class="sow-app-download-title">
                <span class="sow-app-download-title-line">Download the</span>
                <span class="sow-app-download-title-brand">
                    <img src="<?= sow_figma_icon('logo') ?>" alt="Scrap On Wheels" class="sow-app-download-title-logo" width="135" height="59">
                    <span>Scrap On Wheels</span>
                </span>
                <span class="sow-app-download-title-line">App Now!</span>
            </h2>
            <div class="sow-app-download-btns">
                <a href="<?= esc(sow_app_ios_url()) ?>" class="sow-btn-app-store sow-btn-app-store--ios" target="_blank" rel="noopener noreferrer">
                    <img src="<?= sow_figma_icon('apple') ?>" alt="" width="38" height="38">
                    Download for ios
                </a>
                <a href="<?= esc(sow_app_android_url()) ?>" class="sow-btn-app-store sow-btn-app-store--android" target="_blank" rel="noopener noreferrer">
                    <img src="<?= sow_figma_icon('android') ?>" alt="" width="38" height="38">
                    Download for Android
                </a>
            </div>
        </div>
        <div class="sow-app-download-phones" aria-hidden="true">
            <div class="sow-app-download-phone sow-app-download-phone--back">
                <img src="<?= sow_img('home/app-mockup.png') ?>" alt="">
            </div>
            <div class="sow-app-download-phone sow-app-download-phone--front">
                <img src="<?= sow_img('home/app-mockup.png') ?>" alt="">
                <div class="sow-app-download-phone-badge">
                    <img src="<?= sow_figma_icon('logo') ?>" alt="" width="117" height="51">
                    <span>Scrap On Wheels</span>
                </div>
            </div>
        </div>
    </div>
</section>
