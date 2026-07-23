<!DOCTYPE html>
<html lang="en" class="sow-portal-root">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? lang('App.siteTitle')) ?></title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/scrap-portal.css') ?>">
</head>
<body class="min-h-screen flex flex-col sow-portal" style="background-color: var(--white);">

<!-- Main Navbar -->
<header class="sow-header-fixed sow-main-header bg-white border-b" style="z-index: 1000; border-color: #bababa;">
    <div class="sow-header-inner sow-header-inner--figma">
        <nav class="sow-navbar sow-navbar--figma">
            <a href="<?= site_url('/') ?>" class="sow-navbar-logo">
                <img src="<?= sow_figma_icon('logo') ?>" alt="Scrap on Wheels — Our Wheel, Your Wealth" class="sow-logo-img sow-logo-img--figma">
            </a>

            <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition sow-mobile-toggle" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: var(--sow-green);">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>

            <ul class="sow-navbar-menu sow-navbar-menu--figma hidden lg:flex items-center">
                <li><a href="<?= site_url('/') ?>" class="sow-nav-link sow-nav-link--figma <?= ($activeNav ?? '') === 'home' ? 'active' : '' ?>">Home</a></li>
                <li class="sow-nav-dropdown">
                    <a href="<?= site_url('services') ?>" class="sow-nav-link sow-nav-link--figma sow-nav-link--dropdown <?= ($activeNav ?? '') === 'services' ? 'active' : '' ?>">
                        Services
                        <img src="<?= sow_figma_icon('chevron-down') ?>" alt="" class="sow-nav-chevron" width="17" height="9">
                    </a>
                </li>
                <li><a href="<?= site_url('about-us') ?>" class="sow-nav-link sow-nav-link--figma <?= ($activeNav ?? '') === 'about' ? 'active' : '' ?>">About</a></li>
            </ul>

            <div class="sow-navbar-actions hidden lg:flex items-center">
                <a href="<?= site_url('contact') ?>" class="sow-btn-contact">
                    Contact us
                    <img src="<?= sow_figma_icon('arrow-contact') ?>" alt="" class="sow-btn-contact-arrow" width="24" height="24">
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
                        <li><a href="<?= site_url('about-us') ?>" class="block px-4 py-3 rounded-lg font-medium hover:bg-gray-100" onclick="closeMobileMenu()">About</a></li>
                    </ul>
                    <div class="mt-6 pt-4 border-t">
                        <a href="<?= site_url('contact') ?>" class="sow-btn-contact block text-center justify-center" onclick="closeMobileMenu()">
                            Contact us
                            <img src="<?= sow_figma_icon('arrow-contact') ?>" alt="" class="sow-btn-contact-arrow" width="24" height="24">
                        </a>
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
