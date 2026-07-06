<div class="sow-header-offset" style="padding: 48px 0 64px;">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center mb-10">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold mb-4 sow-section-title"><?= esc(lang('App.contactTitle')) ?></h1>
                <p class="text-sm mb-6" style="color: var(--sow-text-muted);">
                    Have questions about scrap pickup, vendor registration, or corporate solutions? Our support team is ready to help.
                </p>
            </div>
            <div class="text-center lg:text-right">
                <img src="<?= sow_img('split_3_2.png') ?>" alt="Scrap on Wheels support team" class="inline-block max-w-full rounded-xl" style="max-height:220px;object-fit:contain;">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6 md:p-8 shadow-sm">
                <h2 class="text-xl font-semibold mb-4" style="color: var(--sow-green);"><?= esc(lang('App.contactCompany')) ?></h2>
                <ul class="space-y-3 text-sm" style="color: var(--sow-text-muted);">
                    <li class="flex items-start gap-2"><span>📍</span><span><?= esc(lang('App.contactAddress')) ?></span></li>
                    <li class="flex items-start gap-2"><span>📞</span><a href="tel:+918094141410" class="hover:underline" style="color: var(--sow-green);"><?= esc(lang('App.contactPhone')) ?></a></li>
                    <li class="flex items-start gap-2"><span>✉</span><a href="mailto:info@scraponwheels.com" class="hover:underline" style="color: var(--sow-green);"><?= esc(lang('App.contactEmail')) ?></a></li>
                    <li class="flex items-start gap-2"><span>🌐</span><span><?= esc(lang('App.contactWebsite')) ?></span></li>
                    <li class="flex items-start gap-2"><span>🕐</span><span><?= esc(lang('App.contactHours')) ?></span></li>
                </ul>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6 md:p-8 shadow-sm">
                <h2 class="text-xl font-semibold mb-4" style="color: var(--sow-green);">Get in Touch</h2>
                <p class="text-sm mb-6" style="color: var(--sow-text-muted);">
                    Reach out to us and our team will respond within 24 hours.
                </p>
                <div class="space-y-3">
                    <a href="tel:+918094141410" class="sow-btn-primary block text-center px-5 py-3 text-sm">Call Helpline</a>
                    <a href="mailto:info@scraponwheels.com" class="sow-btn-outline block text-center px-5 py-3 text-sm">Email Us</a>
                </div>
            </div>
        </div>
    </div>
</div>
