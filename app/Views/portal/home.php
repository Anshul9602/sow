<?php
$services = [
    ['icon' => '♻️', 'title' => 'Scrap Collection', 'desc' => 'Doorstep pickup of all types of scrap materials'],
    ['icon' => '💻', 'title' => 'E-Waste Recycling', 'desc' => 'Safe disposal and recycling of electronic waste'],
    ['icon' => '🏭', 'title' => 'Industrial Scrap', 'desc' => 'Bulk industrial scrap collection and processing'],
    ['icon' => '🔋', 'title' => 'Battery Recycling', 'desc' => 'Eco-friendly battery disposal and recycling'],
    ['icon' => '🚗', 'title' => 'Vehicle Scrapping', 'desc' => 'Authorized vehicle scrapping with certificates'],
    ['icon' => '🏗️', 'title' => 'Demolition Scrap', 'desc' => 'Construction and demolition waste management'],
];

$steps = [
    ['num' => 1, 'icon' => '📅', 'title' => 'Book Pickup', 'desc' => 'Schedule a pickup via app or website'],
    ['num' => 2, 'icon' => '🚛', 'title' => 'We Collect', 'desc' => 'Our verified vendor arrives at your doorstep'],
    ['num' => 3, 'icon' => '⚖️', 'title' => 'Weigh & Verify', 'desc' => 'Transparent weighing with live rates'],
    ['num' => 4, 'icon' => '💳', 'title' => 'Instant Payment', 'desc' => 'Get paid instantly via UPI or bank transfer'],
];

$rates = [
    ['material' => 'Copper', 'price' => '₹ 820 /kg'],
    ['material' => 'Aluminum', 'price' => '₹ 210 /kg'],
    ['material' => 'Iron', 'price' => '₹ 28 /kg'],
    ['material' => 'Brass', 'price' => '₹ 450 /kg'],
    ['material' => 'Newspaper', 'price' => '₹ 12 /kg'],
    ['material' => 'Plastic', 'price' => '₹ 8 /kg'],
];

$stats = [
    ['value' => '50,000+', 'label' => 'Vendors Network', 'icon' => '👥'],
    ['value' => '1,000+', 'label' => 'Corporate Clients', 'icon' => '🏢'],
    ['value' => '100,000+ MT', 'label' => 'Scrap Recycled', 'icon' => '♻️'],
    ['value' => '250,000+ Tons', 'label' => 'CO₂ Reduced', 'icon' => '🌱'],
];
?>

<!-- Hero Section -->
<section class="sow-hero-gradient sow-header-offset" style="padding: 48px 0 64px;">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div>
                <p class="text-sm font-semibold mb-3 uppercase tracking-wide" style="color: var(--sow-green-accent);">
                    India's Leading Scrap Collection & Recycling Platform
                </p>
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-5 leading-tight" style="color: var(--sow-green-dark);">
                    India's Smart Scrap &amp; Recycling Platform
                </h1>
                <p class="text-base md:text-lg mb-8 max-w-xl" style="color: var(--sow-text-muted);">
                    Collect, recycle, and create value from your scrap. Doorstep pickup, transparent pricing, instant payments — all in one platform.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="<?= site_url('contact') ?>" class="sow-btn-primary px-5 py-3 text-sm inline-flex items-center gap-2">
                        📅 Schedule Pickup
                    </a>
                    <a href="#" class="sow-btn-outline px-5 py-3 text-sm inline-flex items-center gap-2">
                        Become a Vendor
                    </a>
                    <a href="#" class="sow-btn-outline px-5 py-3 text-sm inline-flex items-center gap-2">
                        Corporate Solutions
                    </a>
                    <a href="#" class="sow-btn-outline px-5 py-3 text-sm inline-flex items-center gap-2">
                        ⬇ Download App
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="rounded-2xl overflow-hidden shadow-xl" style="background: linear-gradient(135deg, #2D6A4F 0%, #1B4332 100%); min-height: 320px;">
                    <div class="p-8 flex flex-col items-center justify-center h-full text-center text-white">
                        <div class="text-6xl mb-4">🚛</div>
                        <p class="text-lg font-semibold mb-2">Smart Scrap Collection</p>
                        <p class="text-sm opacity-80">Track your pickup in real-time via our mobile app</p>
                        <div class="flex gap-4 mt-6">
                            <div class="bg-white bg-opacity-20 rounded-xl p-3 w-24 h-40 flex items-center justify-center text-3xl">📱</div>
                            <div class="bg-white bg-opacity-20 rounded-xl p-3 w-24 h-40 flex items-center justify-center text-3xl">📱</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Bar -->
<section class="sow-stat-bar" style="padding: 32px 0;">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 text-center text-white">
            <?php foreach ($stats as $stat): ?>
            <div class="flex flex-col items-center">
                <span class="text-2xl mb-2"><?= $stat['icon'] ?></span>
                <strong class="text-2xl md:text-3xl font-bold block"><?= esc($stat['value']) ?></strong>
                <span class="text-sm opacity-90 mt-1"><?= esc($stat['label']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Our Services -->
<section id="services" style="padding: 64px 0; background-color: #FFFFFF;">
    <div class="container mx-auto px-4">
        <h2 class="sow-section-title text-2xl md:text-3xl text-center mb-10">Our Services</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($services as $service): ?>
            <div class="sow-service-card bg-white p-6">
                <div class="sow-icon-box mb-4"><?= $service['icon'] ?></div>
                <h3 class="text-lg font-semibold mb-2" style="color: var(--sow-green-dark);"><?= esc($service['title']) ?></h3>
                <p class="text-sm" style="color: var(--sow-text-muted);"><?= esc($service['desc']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How It Works & Live Scrap Rates -->
<section style="padding: 64px 0; background-color: var(--sow-gray);">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <!-- How It Works -->
            <div>
                <h2 class="sow-section-title text-2xl md:text-3xl mb-8">How It Works</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <?php foreach ($steps as $step): ?>
                    <div class="bg-white rounded-xl p-5 border border-gray-200">
                        <div class="flex items-start gap-4">
                            <div class="sow-step-circle flex-shrink-0 flex items-center justify-center"><?= $step['num'] ?></div>
                            <div>
                                <span class="text-xl block mb-1"><?= $step['icon'] ?></span>
                                <h4 class="font-semibold mb-1" style="color: var(--sow-green-dark);"><?= esc($step['title']) ?></h4>
                                <p class="text-sm" style="color: var(--sow-text-muted);"><?= esc($step['desc']) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Live Scrap Rates -->
            <div>
                <h2 class="sow-section-title text-2xl md:text-3xl mb-8">Live Scrap Rates</h2>
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <table class="w-full sow-rates-table">
                        <thead>
                            <tr>
                                <th class="text-left px-5 py-3 text-sm">Material</th>
                                <th class="text-right px-5 py-3 text-sm">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rates as $rate): ?>
                            <tr>
                                <td class="px-5 py-3 text-sm font-medium"><?= esc($rate['material']) ?></td>
                                <td class="px-5 py-3 text-sm text-right font-semibold" style="color: var(--sow-green);"><?= esc($rate['price']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="px-5 py-4 flex items-center justify-between border-t border-gray-200">
                        <a href="#" class="text-sm font-semibold" style="color: var(--sow-green);">View All Rates →</a>
                        <span class="text-xs" style="color: var(--sow-text-muted);">Rates updated today</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vendor & Corporate CTA -->
<section style="padding: 64px 0; background-color: #FFFFFF;">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Vendor Card -->
            <div class="sow-cta-card" style="background: url('https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=800&q=80') center/cover;">
                <div class="sow-cta-card-content p-8 md:p-10 text-white h-full flex flex-col justify-center">
                    <h3 class="text-xl md:text-2xl font-bold mb-4">Join India's Largest Scrap Vendor Network</h3>
                    <ul class="space-y-2 text-sm mb-6 opacity-95">
                        <li class="flex items-center gap-2"><span>✓</span> Daily scrap leads</li>
                        <li class="flex items-center gap-2"><span>✓</span> Smart route optimization</li>
                        <li class="flex items-center gap-2"><span>✓</span> Instant digital payments</li>
                        <li class="flex items-center gap-2"><span>✓</span> Dedicated vendor support</li>
                    </ul>
                    <a href="<?= site_url('contact') ?>" class="sow-btn-primary inline-block px-6 py-3 text-sm w-fit">Join Now</a>
                </div>
            </div>

            <!-- Corporate Card -->
            <div class="sow-cta-card" style="background: url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&q=80') center/cover;">
                <div class="sow-cta-card-content p-8 md:p-10 text-white h-full flex flex-col justify-center">
                    <h3 class="text-xl md:text-2xl font-bold mb-4">Corporate Solutions</h3>
                    <ul class="space-y-2 text-sm mb-6 opacity-95">
                        <li class="flex items-center gap-2"><span>✓</span> Bulk scrap procurement</li>
                        <li class="flex items-center gap-2"><span>✓</span> ESG & sustainability reporting</li>
                        <li class="flex items-center gap-2"><span>✓</span> Custom reporting dashboards</li>
                        <li class="flex items-center gap-2"><span>✓</span> Pan-India coverage</li>
                    </ul>
                    <a href="<?= site_url('contact') ?>" class="sow-btn-primary inline-block px-6 py-3 text-sm w-fit">Request a Proposal</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- App Download Section -->
<section style="padding: 64px 0; background: linear-gradient(135deg, #EDF5F0 0%, #F8FAF9 100%);">
    <div class="container mx-auto px-4">
        <h2 class="sow-section-title text-2xl md:text-3xl text-center mb-10">Download Our Apps</h2>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-center">
            <div class="text-center lg:text-left">
                <div class="inline-block bg-white rounded-2xl p-6 shadow-md mb-4">
                    <div class="text-5xl mb-3">📱</div>
                    <h4 class="font-semibold" style="color: var(--sow-green-dark);">Customer App</h4>
                    <p class="text-sm mt-1" style="color: var(--sow-text-muted);">Book pickups, track orders & get paid instantly</p>
                </div>
            </div>
            <div class="text-center">
                <div class="flex flex-col sm:flex-row gap-4 justify-center mb-4">
                    <a href="#" class="inline-flex items-center gap-2 bg-black text-white px-5 py-3 rounded-lg text-sm font-semibold hover:opacity-90 transition">
                        ▶ Get it on Google Play
                    </a>
                    <a href="#" class="inline-flex items-center gap-2 bg-black text-white px-5 py-3 rounded-lg text-sm font-semibold hover:opacity-90 transition">
                        🍎 Download on App Store
                    </a>
                </div>
                <div class="inline-block bg-white rounded-2xl p-6 shadow-md mt-4">
                    <div class="text-5xl mb-3">🚛</div>
                    <h4 class="font-semibold" style="color: var(--sow-green-dark);">Vendor App</h4>
                    <p class="text-sm mt-1" style="color: var(--sow-text-muted);">Manage pickups, routes & earnings on the go</p>
                </div>
            </div>
            <div class="hidden lg:flex justify-center">
                <div class="text-8xl">🚚</div>
            </div>
        </div>
    </div>
</section>
