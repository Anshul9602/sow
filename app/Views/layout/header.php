<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? lang('App.siteTitle')) ?></title>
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
        <div class="flex items-center gap-5 ml-auto text-xs sm:text-sm">
            <a href="#">Track Pickup</a>
            <a href="#">Rate Card</a>
            <a href="tel:+918094141410" class="flex items-center gap-1">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                80941 41410
            </a>
        </div>
    </div>
</div>

<!-- Main Navbar -->
<header class="sow-header-fixed bg-white border-b sow-main-header" style="top: 36px; z-index: 1000; border-color: #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
    <div class="container mx-auto px-4 py-3">
        <nav class="sow-navbar">
            <a href="/" class="sow-navbar-logo">
                <img src="<?= sow_img('logo.png') ?>" alt="Scrap on Wheels — Our Wheel, Your Wealth" class="sow-logo-img">
            </a>

            <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition sow-mobile-toggle" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: var(--sow-green);">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>

            <ul class="sow-navbar-menu hidden lg:flex items-center gap-1">
                <li><a href="<?= site_url('/') ?>" class="sow-nav-link <?= ($activeNav ?? '') === 'home' ? 'active' : '' ?> px-3 py-2">Home</a></li>
                <li><a href="<?= site_url('services') ?>" class="sow-nav-link <?= ($activeNav ?? '') === 'services' ? 'active' : '' ?> px-3 py-2">Services <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></a></li>
                <li><a href="#" class="sow-nav-link px-3 py-2">Vendors <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></a></li>
                <li><a href="#" class="sow-nav-link px-3 py-2">Corporate Solutions <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></a></li>
                <li><a href="#" class="sow-nav-link px-3 py-2">Resources <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></a></li>
                <li><a href="#" class="sow-nav-link px-3 py-2">About Us</a></li>
                <li><a href="<?= site_url('contact') ?>" class="sow-nav-link <?= ($activeNav ?? '') === 'contact' ? 'active' : '' ?> px-3 py-2">Contact Us</a></li>
            </ul>

            <div class="sow-navbar-actions hidden lg:flex items-center gap-3">
                <a href="#" class="sow-btn-login">Login</a>
                <a href="<?= site_url('contact') ?>" class="sow-btn-primary px-4 py-2 text-sm">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Book Pickup
                </a>
            </div>
        </nav>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden lg:hidden">
        <div class="fixed inset-y-0 right-0 w-72 bg-white shadow-xl z-50 transform translate-x-full transition-transform duration-300 ease-in-out" id="mobile-menu">
            <div class="flex flex-col h-full">
                <div class="flex items-center justify-between p-4 border-b">
                    <span class="font-semibold" style="color: var(--sow-green);">Menu</span>
                    <button id="mobile-menu-close" class="p-2 rounded-lg hover:bg-gray-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <div class="flex-1 overflow-y-auto py-4 px-4">
                    <ul class="space-y-1">
                        <li><a href="<?= site_url('/') ?>" class="block px-4 py-3 rounded-lg font-medium hover:bg-gray-100" onclick="closeMobileMenu()">Home</a></li>
                        <li><a href="<?= site_url('services') ?>" class="block px-4 py-3 rounded-lg font-medium hover:bg-gray-100" onclick="closeMobileMenu()">Services</a></li>
                        <li><a href="#" class="block px-4 py-3 rounded-lg font-medium hover:bg-gray-100" onclick="closeMobileMenu()">Vendors</a></li>
                        <li><a href="#" class="block px-4 py-3 rounded-lg font-medium hover:bg-gray-100" onclick="closeMobileMenu()">Corporate Solutions</a></li>
                        <li><a href="#" class="block px-4 py-3 rounded-lg font-medium hover:bg-gray-100" onclick="closeMobileMenu()">Resources</a></li>
                        <li><a href="#" class="block px-4 py-3 rounded-lg font-medium hover:bg-gray-100" onclick="closeMobileMenu()">About Us</a></li>
                        <li><a href="<?= site_url('contact') ?>" class="block px-4 py-3 rounded-lg font-medium hover:bg-gray-100" onclick="closeMobileMenu()">Contact Us</a></li>
                    </ul>
                    <div class="mt-6 pt-4 border-t space-y-3">
                        <a href="#" class="sow-btn-login block text-center px-4 py-3 text-sm" onclick="closeMobileMenu()">Login</a>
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
