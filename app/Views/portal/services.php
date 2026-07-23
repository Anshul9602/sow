<?php
use Config\SowContent;

$serviceCards = SowContent::servicesPageCards();
$rowOne = array_slice($serviceCards, 0, 3);
$rowTwo = array_slice($serviceCards, 3, 3);
?>

<!-- Services Page -->
<section class="sow-services-page sow-header-offset">
    <div class="container mx-auto px-4">
        <div class="sow-home-services-heading sow-services-page-heading">
            <span class="sow-label">OUR SERVICES</span>
            <h2>Scrap Management Solutions</h2>
        </div>

        <div class="sow-services-page-rows">
            <div class="sow-services-page-row">
                <?php foreach ($rowOne as $service): ?>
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

            <div class="sow-services-page-row">
                <?php foreach ($rowTwo as $service): ?>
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
