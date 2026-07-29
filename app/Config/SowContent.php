<?php

namespace Config;

/**
 * Shared portal copy used across Home and Services pages.
 */
class SowContent
{
    public static function services(): array
    {
        return [
            [
                'icon'  => 'truck',
                'title' => 'Scrap Collection',
                'desc'  => 'Our Scrap Collection service makes selling scrap simple, convenient, and rewarding. Whether you are an office, shop, school, warehouse, factory, or business, we provide hassle-free doorstep pickup for all types of scrap categories, including paper, metal, plastic, e-waste, batteries, rubber, textile, construction, vehicle, and industrial scrap. Our trained team ensures accurate weighing, transparent pricing, and instant payment, helping you dispose of your scrap responsibly while receiving the best market value.',
            ],
            [
                'icon'  => 'ewaste',
                'title' => 'E-Waste Recycling',
                'desc'  => 'Our E-Waste Recycling service offers a safe and environmentally responsible way to dispose of outdated electronic devices. We collect computers, laptops, mobile phones, printers, servers, networking equipment, and other electronic waste, ensuring they are processed through certified recycling facilities. We work with authorized recycling partners to ensure secure, compliant, and eco-friendly disposal while protecting sensitive data and reducing electronic waste from ending up in landfills.',
            ],
            [
                'icon'  => 'factory',
                'title' => 'Industrial Scrap',
                'desc'  => 'Our Industrial Scrap solutions are designed for manufacturers, factories, warehouses, and large businesses that generate bulk scrap. We purchase ferrous and non-ferrous metals, industrial plastics, machinery scrap, and production waste at competitive market prices. With scheduled pickups, transparent transactions, and efficient logistics, we help industries maximize the value of their recyclable materials while maintaining a sustainable waste management process.',
            ],
            [
                'icon'  => 'battery-recycle',
                'title' => 'Battery Recycling',
                'desc'  => 'Our Battery Recycling service ensures the safe collection and responsible recycling of used batteries, including lead-acid, lithium-ion, inverter, UPS, automotive, and industrial batteries. Improper battery disposal can harm the environment, so we work with authorized recycling partners to recover valuable materials while preventing hazardous waste pollution. We offer convenient pickups and competitive prices for businesses and organizations.',
            ],
            [
                'icon'  => 'car',
                'title' => 'Vehicle Scrapping',
                'desc'  => 'Our Vehicle Scrapping service provides a legal and hassle-free solution for disposing of old, damaged, or end-of-life vehicles. We handle the complete process, from inspection and pickup to authorized dismantling and recycling, while ensuring compliance with government regulations. We work with authorized recycling partners to ensure every vehicle is dismantled and recycled responsibly, providing customers with fair valuation, transparent documentation, and environmentally compliant disposal.',
            ],
            [
                'icon'  => 'excavator',
                'title' => 'Demolition Scrap',
                'desc'  => 'Our Demolition Scrap service specializes in collecting and recycling scrap generated from construction, renovation, and demolition projects. We purchase structural steel, iron, aluminium, copper wiring, pipes, cables, and other construction materials directly from project sites. With timely pickups, bulk handling capabilities, and competitive pricing, we help contractors and developers recover maximum value while keeping project sites clean and sustainable.',
            ],
        ];
    }

    public static function homeBenefits(): array
    {
        return [
            ['icon' => 'truck', 'label' => 'Doorstep Collection'],
            ['icon' => 'price-tag', 'label' => 'Fair Pricing'],
            ['icon' => 'recycle', 'label' => 'Responsible Recycling'],
            ['icon' => 'time', 'label' => 'Timely Service'],
            ['icon' => 'box', 'label' => 'Bulk Pickup Solutions'],
            ['icon' => 'users', 'label' => 'Trusted Network'],
        ];
    }

    public static function homeHeroTypingWords(): array
    {
        return [
            'Scrap & Recycling',
            'Metal Trading',
            'E-Waste',
            'Industrial Scrap',
        ];
    }

    public static function homeHeroQuotes(): array
    {
        return [
            'Reliable scrap collection and responsible recycling for homes, businesses, industries, and institutions.',
            'Connect with verified vendors and get fair, transparent market rates across India.',
            'Schedule doorstep pickup in minutes — fast, simple, and hassle-free.',
            'Turn waste into value while building a cleaner, greener tomorrow.',
        ];
    }

    public static function homeFeaturedServices(): array
    {
        return [
            [
                'image' => 'home/service-scrap.png',
                'title' => 'Scrap Collection',
                'desc'  => 'Convenient pickup for paper, metal, plastic, textile, and more.',
            ],
            [
                'image' => 'home/service-ewaste.png',
                'title' => 'E-Waste Recycling',
                'desc'  => 'Safe disposal of electronic devices through authorized recyclers.',
            ],
            [
                'image' => 'home/service-industrial.png',
                'title' => 'Industrial Scrap',
                'desc'  => 'Bulk scrap collection for factories, warehouses, and industries.',
            ],
        ];
    }

    public static function businessFeatures(): array
    {
        return [
            ['icon' => 'recycle-green', 'label' => 'Responsible Recycling'],
            ['icon' => 'time-green', 'label' => 'Timely Service'],
            ['icon' => 'box-green', 'label' => 'Bulk Pickup Solutions'],
        ];
    }

    public static function servicesPageCards(): array
    {
        return [
            [
                'image' => 'home/service-scrap.png',
                'title' => 'Scrap Collection',
                'desc'  => 'Convenient pickup for paper, metal, plastic, textile, and more.',
            ],
            [
                'image' => 'home/service-ewaste.png',
                'title' => 'E-Waste Recycling',
                'desc'  => 'Safe disposal of electronic devices through authorized recyclers.',
            ],
            [
                'image' => 'home/service-industrial.png',
                'title' => 'Industrial Scrap',
                'desc'  => 'Bulk scrap collection for factories, warehouses, and industries.',
            ],
            [
                'image' => 'home/service-battery.png',
                'title' => 'Battery Recycling',
                'desc'  => 'Responsible collection and recycling of industrial and commercial batteries.',
            ],
            [
                'image' => 'home/service-vehicle.png',
                'title' => 'Vehicle Scrapping',
                'desc'  => 'Legal and environmentally compliant vehicle disposal.',
            ],
            [
                'image' => 'home/service-demolition.png',
                'title' => 'Demolition Scrap',
                'desc'  => 'Collection of recyclable materials from construction and demolition sites.',
            ],
        ];
    }

    public static function vendorBenefits(): array
    {
        return [
            [
                'icon'  => 'vnd-rates',
                'title' => 'Best Market Rates',
                'desc'  => 'Our platform connects you directly with verified buyers, traders, manufacturers, recyclers, and wholesalers across India, giving you access to a wide network of potential buyers. By receiving offers from multiple verified businesses, you can compare prices and secure the best possible market value for your paper, metal, plastic, e-waste, batteries, and other recyclable materials.',
            ],
            [
                'icon'  => 'vnd-transparent',
                'title' => 'Transparent Pricing',
                'desc'  => 'We believe in complete transparency. Our real-time pricing system reflects current market trends, allowing you to compare offers from multiple verified vendors without hidden charges or unexpected deductions. Every transaction is backed by accurate market data, ensuring fair pricing, honest negotiations, and complete confidence throughout the selling process.',
            ],
            [
                'icon'  => 'vnd-payment',
                'title' => 'Instant Payments',
                'desc'  => 'Get paid quickly and securely once your transaction is completed. Our trusted payment process ensures that funds are transferred directly to your bank account or preferred payment method without unnecessary delays. With secure transactions and a reliable payment system, you can focus on growing your business while we handle the rest.',
            ],
            [
                'icon'  => 'vnd-pickup',
                'title' => 'Regular Pickups',
                'desc'  => 'Managing scrap has never been easier. Schedule one-time or recurring pickups at your convenience, and our verified collection partners will ensure timely, reliable, and hassle-free service. Whether you\'re a retailer, warehouse, factory, office, school, or manufacturing unit, we provide flexible pickup solutions tailored to your scrap volume and business requirements.',
            ],
            [
                'icon'  => 'vnd-growth',
                'title' => 'Grow Your Business',
                'desc'  => 'Expand your reach by joining one of India\'s fastest-growing scrap marketplace networks. Connect with retailers, wholesalers, traders, manufacturers, recyclers, and industrial buyers across the country to generate more leads, close more deals, and build long-term business relationships. Our platform helps you increase your visibility, attract quality customers, and unlock new growth opportunities.',
            ],
            [
                'icon'  => 'vnd-support',
                'title' => 'Dedicated Support',
                'desc'  => 'Our dedicated support team is always available to assist you at every step of your journey. From vendor registration and account verification to resolving queries and helping you connect with the right buyers, we provide prompt and personalized assistance. Whether you need technical support, business guidance, or help using the platform, we\'re committed to ensuring a smooth, reliable, and successful experience with Scrap on Wheels.',
            ],
        ];
    }

    public static function aboutTeam(): array
    {
        return [
            [
                'name'  => 'Mehul Biyani',
                'role'  => 'Founder & CEO',
                'desc'  => 'Digitizing India\'s recycling industry through innovation.',
                'image' => 'mheul.jpeg',
            ],
            [
                'name'  => 'Hardik Ghori',
                'role'  => 'Co-Founder & COO',
                'desc'  => 'Leading operations, partnerships, and nationwide business expansion.',
                'image' => 'hardik.jpeg',
            ],
            [
                'name'  => 'Ronak Vaya',
                'role'  => 'Chief Technology Officer',
                'desc'  => 'A secure, scalable platform for seamless scrap trading.',
                'image' => 'ronak.jpeg',
            ],
        ];
    }

    public static function appStoreUrlIos(): string
    {
        return 'https://apps.apple.com/in/app/scrap-on-wheels-trader/id6670477932';
    }

    public static function appStoreUrlAndroid(): string
    {
        return 'https://play.google.com/store/apps/details?id=com.scraponwheelscollectorsv1.app';
    }
}
