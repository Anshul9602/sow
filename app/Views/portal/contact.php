<div class="sow-header-offset" style="padding: 48px 0 64px;">
    <div class="container mx-auto px-4 max-w-4xl">
        <h1 class="text-3xl md:text-4xl font-bold mb-8 sow-section-title"><?= esc(lang('App.contactTitle')) ?></h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6 md:p-8 shadow-sm">
                <h2 class="text-xl font-semibold mb-4" style="color: var(--sow-green-dark);"><?= esc(lang('App.contactCompany')) ?></h2>
                <ul class="space-y-3 text-sm" style="color: var(--sow-text-muted);">
                    <li class="flex items-start gap-2"><span>📍</span><span><?= esc(lang('App.contactAddress')) ?></span></li>
                    <li class="flex items-start gap-2"><span>📞</span><a href="tel:+911800123456" class="hover:underline" style="color: var(--sow-green);"><?= esc(lang('App.contactPhone')) ?></a></li>
                    <li class="flex items-start gap-2"><span>✉</span><a href="mailto:info@scraponwheels.com" class="hover:underline" style="color: var(--sow-green);"><?= esc(lang('App.contactEmail')) ?></a></li>
                    <li class="flex items-start gap-2"><span>🌐</span><span><?= esc(lang('App.contactWebsite')) ?></span></li>
                    <li class="flex items-start gap-2"><span>🕐</span><span><?= esc(lang('App.contactHours')) ?></span></li>
                </ul>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6 md:p-8 shadow-sm">
                <h2 class="text-xl font-semibold mb-4" style="color: var(--sow-green-dark);">Get in Touch</h2>
                <p class="text-sm mb-6" style="color: var(--sow-text-muted);">
                    Have questions about scrap pickup, vendor registration, or corporate solutions? Reach out to us and our team will respond within 24 hours.
                </p>
                <div class="space-y-3">
                    <a href="tel:+911800123456" class="sow-btn-primary block text-center px-5 py-3 text-sm">Call Helpline</a>
                    <a href="mailto:info@scraponwheels.com" class="sow-btn-outline block text-center px-5 py-3 text-sm">Email Us</a>
                </div>
            </div>
        </div>
    </div>
</div>
