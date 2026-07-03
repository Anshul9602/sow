    </main>

    <footer class="sow-footer mt-0 border-t-0">
        <div class="container mx-auto px-4 py-12">
            <div class="flex gap-4 mb-8">
                <a href="#" class="w-9 h-9 rounded-full bg-white bg-opacity-10 flex items-center justify-center hover:bg-opacity-20 transition text-sm" aria-label="Facebook">f</a>
                <a href="#" class="w-9 h-9 rounded-full bg-white bg-opacity-10 flex items-center justify-center hover:bg-opacity-20 transition text-sm" aria-label="Instagram">📷</a>
                <a href="#" class="w-9 h-9 rounded-full bg-white bg-opacity-10 flex items-center justify-center hover:bg-opacity-20 transition text-sm" aria-label="LinkedIn">in</a>
                <a href="#" class="w-9 h-9 rounded-full bg-white bg-opacity-10 flex items-center justify-center hover:bg-opacity-20 transition text-sm" aria-label="YouTube">▶</a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8 mb-10">
                <div>
                    <h3 class="text-white font-semibold mb-4 text-sm">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/" class="hover:underline opacity-80">Home</a></li>
                        <li><a href="#services" class="hover:underline opacity-80">Services</a></li>
                        <li><a href="#" class="hover:underline opacity-80">Rate Card</a></li>
                        <li><a href="#" class="hover:underline opacity-80">Track Pickup</a></li>
                        <li><a href="/contact" class="hover:underline opacity-80">Contact Us</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4 text-sm">Services</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:underline opacity-80">Scrap Collection</a></li>
                        <li><a href="#" class="hover:underline opacity-80">E-Waste Recycling</a></li>
                        <li><a href="#" class="hover:underline opacity-80">Industrial Scrap</a></li>
                        <li><a href="#" class="hover:underline opacity-80">Battery Recycling</a></li>
                        <li><a href="#" class="hover:underline opacity-80">Vehicle Scrapping</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4 text-sm">For Vendors</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:underline opacity-80">Join as Vendor</a></li>
                        <li><a href="#" class="hover:underline opacity-80">Vendor Login</a></li>
                        <li><a href="#" class="hover:underline opacity-80">Download Vendor App</a></li>
                        <li><a href="#" class="hover:underline opacity-80">Vendor Support</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4 text-sm">Company</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:underline opacity-80">About Us</a></li>
                        <li><a href="#" class="hover:underline opacity-80">Corporate Solutions</a></li>
                        <li><a href="#" class="hover:underline opacity-80">Careers</a></li>
                        <li><a href="#" class="hover:underline opacity-80">Blog</a></li>
                        <li><a href="/privacy-policy" class="hover:underline opacity-80">Privacy Policy</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4 text-sm">Contact Us</h3>
                    <ul class="space-y-2 text-sm opacity-80">
                        <li>Scrap on Wheels Global Pvt. Ltd.</li>
                        <li>123, Green Park, New Delhi – 110016</li>
                        <li>📞 1800-123-456</li>
                        <li>✉ info@scraponwheels.com</li>
                        <li>🌐 www.scraponwheels.com</li>
                    </ul>
                </div>
            </div>

            <div class="border-t pt-6 text-center text-sm opacity-70" style="border-color: rgba(255,255,255,0.2);">
                <p>
                    <?= str_replace('{year}', date('Y'), lang('App.footerCopyright')) ?>
                    <a href="/privacy-policy" class="hover:underline ml-2">Privacy Policy</a>
                    |
                    <a href="/terms-and-conditions" class="hover:underline ml-2">Terms of Use</a>
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
