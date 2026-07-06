    </main>

    <footer class="sow-footer mt-0">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8 mb-10">
                <!-- Brand + Social -->
                <div class="col-span-2 md:col-span-1 sow-footer-brand">
                    <a href="/" class="block mb-4">
                        <img src="<?= sow_img('logo.png') ?>" alt="Scrap on Wheels — Our Wheel, Your Wealth" class="sow-footer-logo">
                    </a>
                    <div class="flex gap-1">
                        <a href="#" class="sow-social-icon" aria-label="Facebook">f</a>
                        <a href="#" class="sow-social-icon" aria-label="Instagram">📷</a>
                        <a href="#" class="sow-social-icon" aria-label="LinkedIn">in</a>
                        <a href="#" class="sow-social-icon" aria-label="YouTube">▶</a>
                    </div>
                </div>

                <div>
                    <h3>Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="/">Home</a></li>
                        <li><a href="<?= site_url('services') ?>">Services</a></li>
                        <li><a href="#">Vendor Network</a></li>
                        <li><a href="#">Rate Card</a></li>
                        <li><a href="#">Track Pickup</a></li>
                        <li><a href="/contact">Contact Us</a></li>
                    </ul>
                </div>

                <div>
                    <h3>Services</h3>
                    <ul class="space-y-2">
                        <li><a href="<?= site_url('services') ?>">Scrap Collection</a></li>
                        <li><a href="<?= site_url('services') ?>">E-Waste Recycling</a></li>
                        <li><a href="<?= site_url('services') ?>">Industrial Scrap</a></li>
                        <li><a href="<?= site_url('services') ?>">Battery Recycling</a></li>
                        <li><a href="<?= site_url('services') ?>">Vehicle Scrapping</a></li>
                        <li><a href="<?= site_url('services') ?>">Demolition Scrap</a></li>
                    </ul>
                </div>

                <div>
                    <h3>For Vendors</h3>
                    <ul class="space-y-2">
                        <li><a href="#">Become a Vendor</a></li>
                        <li><a href="#">Vendor Login</a></li>
                        <li><a href="#download-app">Download Vendor App</a></li>
                        <li><a href="#">Vendor Support</a></li>
                    </ul>
                </div>

                <div>
                    <h3>Company</h3>
                    <ul class="space-y-2">
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">News &amp; Media</a></li>
                        <li><a href="/contact">Contact Us</a></li>
                        <li><a href="/privacy-policy">Privacy Policy</a></li>
                    </ul>
                </div>

                <div>
                    <h3>Contact Us</h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start gap-2">
                            <svg width="16" height="16" class="flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Pune, Maharashtra, India</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:+918094141410">80941 41410</a>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:info@scraponwheels.com">info@scraponwheels.com</a>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
                            <span>www.scraponwheels.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t pt-6 text-center text-sm" style="border-color: rgba(255,255,255,0.2);">
                <p style="opacity:0.8;">
                    © <?= date('Y') ?> Scrap on Wheels Global Pvt. Ltd. All Rights Reserved.
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
