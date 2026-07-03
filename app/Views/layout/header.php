<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc(lang('App.siteTitle')) ?></title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <link rel="stylesheet" href="/assets/css/scrap-portal.css">
</head>
<body class="min-h-screen flex flex-col sow-portal" style="background-color:#FFFFFF;">

<!-- Top Bar -->
<div class="sow-top-bar sow-header-fixed" style="z-index: 1001;">
    <div class="container mx-auto px-4 py-2 flex flex-wrap items-center justify-between gap-2">
        <span class="hidden sm:inline">India's Leading Scrap Collection & Recycling Platform</span>
        <div class="flex items-center gap-4 ml-auto text-xs sm:text-sm">
            <a href="#" class="hover:underline opacity-90">Track Pickup</a>
            <a href="#" class="hover:underline opacity-90">Rate Card</a>
            <a href="tel:+911800123456" class="hover:underline opacity-90 flex items-center gap-1">
                📞 1800-123-456
            </a>
        </div>
    </div>
</div>

<!-- Main Navbar -->
<header class="sow-header-fixed bg-white border-b shadow-sm" style="top: 36px; z-index: 1000; border-color: #E5E7EB;">
    <div class="container mx-auto px-4 py-3">
        <nav class="flex items-center justify-between">
            <a href="/" class="flex items-center gap-2 group">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-xl font-bold flex-shrink-0" style="background-color: var(--sow-green);">
                    S
                </div>
                <div>
                    <div class="sow-logo-text">Scrap on Wheels</div>
                    <div class="sow-logo-sub">Recycle · Reuse · Reward</div>
                </div>
            </a>

            <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: var(--sow-green);">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>

            <div class="hidden md:flex items-center gap-6">
                <ul class="flex items-center gap-1">
                    <li><a href="<?= site_url('/') ?>" class="sow-nav-link px-3 py-2 rounded-lg hover:bg-gray-50"><?= esc(lang('App.navHome')) ?></a></li>
                    <li><a href="<?= site_url('/') ?>#services" class="sow-nav-link px-3 py-2 rounded-lg hover:bg-gray-50">Services</a></li>
                    <li><a href="#" class="sow-nav-link px-3 py-2 rounded-lg hover:bg-gray-50">Vendors</a></li>
                    <li><a href="#" class="sow-nav-link px-3 py-2 rounded-lg hover:bg-gray-50">Corporate Solutions</a></li>
                    <li><a href="#" class="sow-nav-link px-3 py-2 rounded-lg hover:bg-gray-50">Resources</a></li>
                    <li><a href="#" class="sow-nav-link px-3 py-2 rounded-lg hover:bg-gray-50">About Us</a></li>
                    <li><a href="<?= site_url('contact') ?>" class="sow-nav-link px-3 py-2 rounded-lg hover:bg-gray-50">Contact Us</a></li>
                </ul>
                <a href="<?= site_url('contact') ?>" class="sow-btn-primary px-4 py-2 text-sm inline-flex items-center gap-1 ml-2">
                    📅 Book Pickup
                </a>
            </div>
        </nav>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden md:hidden">
        <div class="fixed inset-y-0 right-0 w-72 bg-white shadow-xl z-50 transform translate-x-full transition-transform duration-300 ease-in-out" id="mobile-menu">
            <div class="flex flex-col h-full">
                <div class="flex items-center justify-between p-4 border-b">
                    <span class="font-semibold" style="color: var(--sow-green);"><?= esc(lang('App.navMenu')) ?></span>
                    <button id="mobile-menu-close" class="p-2 rounded-lg hover:bg-gray-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <div class="flex-1 overflow-y-auto py-4 px-4">
                    <ul class="space-y-1">
                        <li><a href="<?= site_url('/') ?>" class="block px-4 py-3 rounded-lg font-medium hover:bg-gray-100" onclick="closeMobileMenu()"><?= esc(lang('App.navHome')) ?></a></li>
                        <li><a href="<?= site_url('/') ?>#services" class="block px-4 py-3 rounded-lg font-medium hover:bg-gray-100" onclick="closeMobileMenu()">Services</a></li>
                        <li><a href="#" class="block px-4 py-3 rounded-lg font-medium hover:bg-gray-100" onclick="closeMobileMenu()">Vendors</a></li>
                        <li><a href="#" class="block px-4 py-3 rounded-lg font-medium hover:bg-gray-100" onclick="closeMobileMenu()">Corporate Solutions</a></li>
                        <li><a href="#" class="block px-4 py-3 rounded-lg font-medium hover:bg-gray-100" onclick="closeMobileMenu()">Resources</a></li>
                        <li><a href="#" class="block px-4 py-3 rounded-lg font-medium hover:bg-gray-100" onclick="closeMobileMenu()">About Us</a></li>
                        <li><a href="<?= site_url('contact') ?>" class="block px-4 py-3 rounded-lg font-medium hover:bg-gray-100" onclick="closeMobileMenu()">Contact Us</a></li>
                    </ul>
                    <div class="mt-6 pt-4 border-t">
                        <a href="<?= site_url('contact') ?>" class="sow-btn-primary block text-center px-4 py-3 text-sm" onclick="closeMobileMenu()">Book Pickup</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
(function() {
    var menuBtn = document.getElementById('mobile-menu-btn');
    var menuOverlay = document.getElementById('mobile-menu-overlay');
    var menuPanel = document.getElementById('mobile-menu');
    var closeBtn = document.getElementById('mobile-menu-close');

    function closeMobileMenu() {
        if (!menuPanel) return;
        menuPanel.classList.add('translate-x-full');
        setTimeout(function() {
            if (menuOverlay) menuOverlay.classList.add('hidden');
            document.body.style.overflow = '';
        }, 300);
    }

    function openMobileMenu() {
        if (!menuOverlay || !menuPanel) return;
        menuOverlay.classList.remove('hidden');
        setTimeout(function() { menuPanel.classList.remove('translate-x-full'); }, 10);
        document.body.style.overflow = 'hidden';
    }

    if (menuBtn) menuBtn.addEventListener('click', openMobileMenu);
    if (closeBtn) closeBtn.addEventListener('click', closeMobileMenu);
    if (menuOverlay) {
        menuOverlay.addEventListener('click', function(e) {
            if (e.target === menuOverlay) closeMobileMenu();
        });
    }
    window.closeMobileMenu = closeMobileMenu;
})();
</script>

<main class="flex-grow sow-main">
