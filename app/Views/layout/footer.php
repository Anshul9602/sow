    </main>

    <footer class="sow-footer mt-0">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 mb-10">
                <!-- Brand + Social -->
                <div class="col-span-2 md:col-span-1 sow-footer-brand">
                    <a href="<?= site_url('/') ?>" class="block mb-4">
                        <img src="<?= sow_figma_icon('logo') ?>" alt="Scrap on Wheels — Our Wheel, Your Wealth" class="sow-footer-logo sow-footer-logo--figma">
                    </a>
                    <div class="flex gap-1">
                        <span class="sow-social-icon" aria-label="Facebook">f</span>
                        <span class="sow-social-icon" aria-label="Instagram">📷</span>
                        <span class="sow-social-icon" aria-label="LinkedIn">in</span>
                        <span class="sow-social-icon" aria-label="YouTube">▶</span>
                    </div>
                </div>

                <div>
                    <h3>Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="<?= site_url('/') ?>">Home</a></li>
                        <li><a href="<?= site_url('services') ?>">Services</a></li>
                        <li><a href="<?= site_url('about-us') ?>">About Us</a></li>
                    </ul>
                </div>

                <div>
                    <h3>Company</h3>
                    <ul class="space-y-2">
                       
                        <li><a href="<?= site_url('privacy-policy') ?>">Privacy Policy</a></li>
                        <li><a href="<?= site_url('terms-and-conditions') ?>">Terms &amp; Conditions</a></li>
                        <li><a href="<?= site_url('refund-policy') ?>">Refund &amp; Cancellation Policy</a></li>
                    </ul>
                </div>

                <div>
                    <h3>Contact Us</h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start gap-2">
                            <svg width="16" height="16" class="flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span><?= esc(lang('App.contactAddress')) ?></span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:+918094141410">80941 41410</a>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:info@scraponwheels.com">info@scraponwheels.com</a>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg width="16" height="16" class="flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
                            <span class="sow-footer-web">www.scrapon<br>wheels.com</span>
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

    <a href="<?= esc(sow_whatsapp_url()) ?>"
       class="sow-whatsapp-float"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Chat with Scrap On Wheels on WhatsApp">
        <svg class="sow-whatsapp-float-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.881 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>

    <script src="<?= base_url('assets/js/home-hero.js') ?>" defer></script>
</body>
</html>
