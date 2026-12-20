<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MehaajAdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Maison MEHAAJ Super Admin
        Admin::updateOrCreate(
            ['email' => 'admin@mehaaj.de'],
            [
                'name' => 'Maison MEHAAJ Admin',
                'password' => Hash::make('Mehaaj@2026'),
                'role' => 'super_admin',
                'avatar' => null,
            ]
        );

        // 2. Men & Women Categories with 4 Subcategories Each
        $structure = [
            [
                'name' => 'Men',
                'slug' => 'men',
                'tagline' => 'Tailored leather essentials for the modern gentleman.',
                'image' => 'images/brand/chronicle-pocket-architecture.webp',
                'sort_order' => 1,
                'subcategories' => [
                    ['name' => 'Bags', 'slug' => 'men-bags', 'description' => 'Crossbody, Messenger, Travel & Laptop bags.', 'image' => 'images/brand/chronicle-cowhide-duffle.webp'],
                    ['name' => 'Wallets', 'slug' => 'men-wallets', 'description' => 'Bi-fold, Mini, 8mm Slim & Organizer wallets.', 'image' => 'images/brand/chronicle-pocket-architecture.webp'],
                    ['name' => 'Belts', 'slug' => 'men-belts', 'description' => 'Handmade, Hair-On & Official dress belts.', 'image' => 'images/products/prod-reversible-belt.jpg'],
                    ['name' => 'Accessories', 'slug' => 'men-accessories', 'description' => 'Keychains, Card Holders & Passport Covers.', 'image' => 'images/brand/chronicle-artisan-bench.webp'],
                ],
            ],
            [
                'name' => 'Women',
                'slug' => 'women',
                'tagline' => 'Architectural luxury handbags and fine leather accessories.',
                'image' => 'images/brand/chronicle-couture-runway.webp',
                'sort_order' => 2,
                'subcategories' => [
                    ['name' => 'Bags', 'slug' => 'women-bags', 'description' => 'Totes, Crossbody, Handbags & Travel bags.', 'image' => 'images/brand/chronicle-couture-runway.webp'],
                    ['name' => 'Wallets', 'slug' => 'women-wallets', 'description' => 'Long Wallets, Mini Wallets & Organizers.', 'image' => 'images/brand/mehaaj-atelier-feature.webp'],
                    ['name' => 'Belts', 'slug' => 'women-belts', 'description' => 'Handmade, Hair-On & Tailored leather belts.', 'image' => 'images/brand/continental-duet-clean.jpg'],
                    ['name' => 'Accessories', 'slug' => 'women-accessories', 'description' => 'Keychains, Card Holders & Passport Covers.', 'image' => 'images/hero/slide-client-artisan-workshop-v2.jpg'],
                ],
            ],
        ];

        $subMap = [];
        $catMap = [];
        foreach ($structure as $catData) {
            $category = Category::updateOrCreate(
                ['slug' => $catData['slug']],
                [
                    'name' => $catData['name'],
                    'tagline' => $catData['tagline'],
                    'image' => $catData['image'],
                    'sort_order' => $catData['sort_order'],
                ]
            );
            $catMap[$catData['slug']] = $category;

            foreach ($catData['subcategories'] as $subData) {
                $sub = Subcategory::updateOrCreate(
                    ['slug' => $subData['slug']],
                    [
                        'category_id' => $category->id,
                        'name' => $subData['name'],
                        'description' => $subData['description'],
                        'image' => $subData['image'],
                    ]
                );
                $subMap[$subData['slug']] = $sub;
            }
        }

        // 3. Seed 2 Proper Luxury Products in EVERY Subcategory (16 Products Total)
        $products = [
            // --- MEN -> BAGS (2) ---
            [
                'slug' => 'continental-cowhide-weekender-duffle',
                'name' => 'Continental Cowhide Weekender Duffle',
                'category_slug' => 'men', 'subcategory_slug' => 'men-bags',
                'price' => 289.00, 'original_price' => 340.00, 'sku' => 'MH-M-BG01', 'badge' => 'Bestseller', 'is_bestseller' => true,
                'image' => '/images/brand/chronicle-cowhide-duffle.webp',
                'gallery' => ['/images/brand/chronicle-cowhide-duffle.webp', '/images/brand/mehaaj-atelier-feature.webp'],
                'short_description' => 'Cabin-approved hair-on cowhide & full-grain weekender crafted for European travel.',
                'description' => '<p>Handcrafted from <strong>authentic hair-on cowhide</strong> and reinforced with full-grain calfskin straps and solid brass hardware.</p><ul><li>Cabin-approved weekend capacity</li><li>Detachable padded leather shoulder strap</li><li>Hand-stitched stress points</li></ul>',
                'colors' => [['name' => 'Brown Swiss', 'hex' => '#5C3A21'], ['name' => 'Holstein Black & White', 'hex' => '#1C1C1C']],
                'specifications' => ['Material' => 'Hair-On Cowhide & Full-Grain Calfskin', 'Hardware' => 'Solid Brushed Brass', 'Dimensions' => '52 × 28 × 24 cm', 'Sizes' => 'One Size'],
            ],
            [
                'slug' => 'munich-executive-leather-messenger',
                'name' => 'Munich Executive Leather Messenger',
                'category_slug' => 'men', 'subcategory_slug' => 'men-bags',
                'price' => 229.00, 'original_price' => 275.00, 'sku' => 'MH-M-BG02', 'badge' => 'New Arrival', 'is_bestseller' => false,
                'image' => '/images/hero/slide-mehaaj-editorial.jpg',
                'gallery' => ['/images/hero/slide-mehaaj-editorial.jpg', '/images/brand/chronicle-cowhide-duffle.webp'],
                'short_description' => 'Structured full-grain laptop & crossbody messenger bag tailored for business travel.',
                'description' => '<p>Engineered to carry a <strong>15-inch laptop</strong> and daily executive essentials in full-grain vegetable-tanned leather.</p><ul><li>Padded laptop compartment &amp; document sleeve</li><li>Adjustable leather crossbody strap</li><li>Solid brass magnetic closures</li></ul>',
                'colors' => [['name' => 'Cognac Brown', 'hex' => '#8B4513'], ['name' => 'Espresso', 'hex' => '#3B2314']],
                'specifications' => ['Material' => '100% Full-Grain Calfskin', 'Hardware' => 'Brushed Solid Brass', 'Dimensions' => '40 × 30 × 11 cm', 'Sizes' => 'One Size'],
            ],

            // --- MEN -> WALLETS (2) ---
            [
                'slug' => 'imperial-8mm-slim-bifold-wallet',
                'name' => 'Imperial 8mm Slim Bifold Wallet',
                'category_slug' => 'men', 'subcategory_slug' => 'men-wallets',
                'price' => 89.00, 'original_price' => 115.00, 'sku' => 'MH-M-WL01', 'badge' => 'Bestseller', 'is_bestseller' => true,
                'image' => '/images/brand/chronicle-pocket-architecture.webp',
                'gallery' => ['/images/brand/chronicle-pocket-architecture.webp', '/images/brand/continental-duet-clean.jpg'],
                'short_description' => 'Hand-burnished 8mm full-grain European calfskin bifold with certified RFID protection.',
                'description' => '<p>Sculpted from <strong>100% full-grain vegetable-tanned European calfskin</strong>, calibrated for tailored breast pockets without bulk.</p><ul><li>Integrated European RFID shielding</li><li>6 precision card slots &amp; full-length Euro note compartment</li><li>Hand-beveled &amp; beeswax-burnished edges</li></ul>',
                'colors' => [['name' => 'Cognac Brown', 'hex' => '#8B4513'], ['name' => 'Jet Black', 'hex' => '#1A1A1A'], ['name' => 'Espresso', 'hex' => '#3B2314']],
                'specifications' => ['Material' => '100% Full-Grain Calfskin', 'Hardware' => 'RFID Shielded Lining', 'Dimensions' => '11.2 × 9.0 × 0.8 cm', 'Sizes' => 'One Size'],
            ],
            [
                'slug' => 'berlin-mini-pocket-card-wallet',
                'name' => 'Berlin Mini Pocket Wallet',
                'category_slug' => 'men', 'subcategory_slug' => 'men-wallets',
                'price' => 69.00, 'original_price' => 89.00, 'sku' => 'MH-M-WL02', 'badge' => 'Signature', 'is_bestseller' => false,
                'image' => '/images/brand/continental-duet-clean.jpg',
                'gallery' => ['/images/brand/continental-duet-clean.jpg', '/images/brand/chronicle-pocket-architecture.webp'],
                'short_description' => 'Ultra-compact minimalist leather mini wallet with quick-access pull tab.',
                'description' => '<p>Crafted for minimalists who demand <strong>zero pocket bulk</strong> with authentic saddle-stitched craftsmanship.</p><ul><li>Holds up to 6 cards &amp; folded Euro notes</li><li>Certified RFID protection</li><li>Hand-waxed linen saddle stitching</li></ul>',
                'colors' => [['name' => 'Jet Black', 'hex' => '#1A1A1A'], ['name' => 'Cognac', 'hex' => '#8B4513']],
                'specifications' => ['Material' => '100% Full-Grain Calfskin', 'Hardware' => 'RFID Shielded', 'Dimensions' => '9.8 × 7.2 × 0.6 cm', 'Sizes' => 'One Size'],
            ],

            // --- MEN -> BELTS (2) ---
            [
                'slug' => 'royal-reversible-calfskin-belt',
                'name' => 'Royal Reversible Calfskin Belt',
                'category_slug' => 'men', 'subcategory_slug' => 'men-belts',
                'price' => 119.00, 'original_price' => 145.00, 'sku' => 'MH-M-BL01', 'badge' => 'Bestseller', 'is_bestseller' => true,
                'image' => '/images/products/prod-reversible-belt.jpg',
                'gallery' => ['/images/products/prod-reversible-belt.jpg', '/images/brand/continental-duet-clean.jpg'],
                'short_description' => 'Dual-tone formal Black & Cognac Brown full-grain belt with 360° solid brass twist buckle.',
                'description' => '<p>Two timeless dress belts in one architectural piece. Twist the <strong>brushed solid brass buckle</strong> to switch between Formal Black and Warm Cognac.</p><ul><li>35mm tailored suiting width</li><li>Full-grain European calfskin strap</li><li>Hand-painted &amp; wax-sealed edges</li></ul>',
                'colors' => [['name' => 'Black / Cognac', 'hex' => '#2B1B12'], ['name' => 'Espresso / Tan', 'hex' => '#5C3317']],
                'specifications' => ['Material' => '100% Full-Grain Calfskin', 'Hardware' => 'Brushed Solid Brass 360°', 'Dimensions' => '3.5 cm Width', 'Sizes' => '85cm, 90cm, 95cm, 100cm, 105cm'],
            ],
            [
                'slug' => 'alpine-hair-on-cowhide-belt',
                'name' => 'Alpine Hair-On Cowhide Belt',
                'category_slug' => 'men', 'subcategory_slug' => 'men-belts',
                'price' => 109.00, 'original_price' => 135.00, 'sku' => 'MH-M-BL02', 'badge' => 'Limited', 'is_bestseller' => false,
                'image' => '/images/brand/continental-duet-clean.jpg',
                'gallery' => ['/images/brand/continental-duet-clean.jpg', '/images/products/prod-reversible-belt.jpg'],
                'short_description' => 'Distinctive hair-on cowhide statement belt backed with vegetable-tanned saddle leather.',
                'description' => '<p>Each Alpine Belt features a <strong>unique natural cowhide pattern</strong> hand-stitched onto thick full-grain backing leather.</p><ul><li>Authentic unclipped hair-on cowhide</li><li>Heavy cast solid brass buckle</li><li>Hand-numbered atelier edition</li></ul>',
                'colors' => [['name' => 'Brown Swiss', 'hex' => '#6E4228'], ['name' => 'Holstein', 'hex' => '#1C1C1C']],
                'specifications' => ['Material' => 'Hair-On Cowhide & Saddle Leather', 'Hardware' => 'Solid Cast Brass', 'Dimensions' => '3.8 cm Width', 'Sizes' => '85cm, 90cm, 95cm, 100cm, 105cm'],
            ],

            // --- MEN -> ACCESSORIES (2) ---
            [
                'slug' => 'atelier-brass-leather-keycase',
                'name' => 'Atelier Brass & Leather Keycase',
                'category_slug' => 'men', 'subcategory_slug' => 'men-accessories',
                'price' => 49.00, 'original_price' => 65.00, 'sku' => 'MH-M-AC01', 'badge' => 'Gift Pick', 'is_bestseller' => false,
                'image' => '/images/brand/chronicle-artisan-bench.webp',
                'gallery' => ['/images/brand/chronicle-artisan-bench.webp', '/images/brand/chronicle-pocket-architecture.webp'],
                'short_description' => 'Silent-carry full-grain leather key organizer with solid brass screw post.',
                'description' => '<p>Eliminate pocket jingle and protect your tailored trousers with our <strong>hand-stitched leather keycase</strong>.</p><ul><li>Holds 2–6 standard keys silently</li><li>Solid brass hardware &amp; D-ring</li><li>Eligible for 24k gold initial monogramming</li></ul>',
                'colors' => [['name' => 'Cognac', 'hex' => '#8B4513'], ['name' => 'Jet Black', 'hex' => '#1A1A1A']],
                'specifications' => ['Material' => '100% Full-Grain Calfskin', 'Hardware' => 'Solid Brass Post', 'Dimensions' => '9.0 × 3.2 cm', 'Sizes' => 'One Size'],
            ],
            [
                'slug' => 'frankfurt-leather-passport-cover',
                'name' => 'Frankfurt Leather Passport Cover',
                'category_slug' => 'men', 'subcategory_slug' => 'men-accessories',
                'price' => 65.00, 'original_price' => 85.00, 'sku' => 'MH-M-AC02', 'badge' => 'Travel Essential', 'is_bestseller' => false,
                'image' => '/images/hero/slide-client-artisan-workshop-v2.jpg',
                'gallery' => ['/images/hero/slide-client-artisan-workshop-v2.jpg', '/images/brand/chronicle-artisan-bench.webp'],
                'short_description' => 'Hand-stitched European passport sleeve with boarding pass & 3 card slots.',
                'description' => '<p>Elevate every trans-continental departure with a <strong>full-grain leather passport cover</strong> built to develop a rich patina.</p><ul><li>Fits all EU &amp; international passports</li><li>3 card slots + boarding pass sleeve</li><li>RFID protection built in</li></ul>',
                'colors' => [['name' => 'Espresso', 'hex' => '#3B2314'], ['name' => 'Cognac', 'hex' => '#8B4513']],
                'specifications' => ['Material' => '100% Full-Grain Calfskin', 'Hardware' => 'RFID Lined', 'Dimensions' => '14.0 × 10.2 cm', 'Sizes' => 'One Size'],
            ],

            // --- WOMEN -> BAGS (2) ---
            [
                'slug' => 'holstein-cowhide-atelier-tote',
                'name' => 'Holstein Hair-On Cowhide Tote',
                'category_slug' => 'women', 'subcategory_slug' => 'women-bags',
                'price' => 249.00, 'original_price' => 295.00, 'sku' => 'MH-W-BG01', 'badge' => 'Bestseller', 'is_bestseller' => true,
                'image' => '/images/brand/mehaaj-atelier-feature.webp',
                'gallery' => ['/images/brand/mehaaj-atelier-feature.webp', '/images/brand/chronicle-couture-runway.webp'],
                'short_description' => 'Structured authentic black-and-white hair-on cowhide luxury tote with full-grain handles.',
                'description' => '<p>Each Holstein Atelier Tote is a <strong>one-of-a-kind natural hide masterpiece</strong>, paired with structured full-grain leather gussets and solid brass feet.</p><ul><li>100% authentic unclipped hair-on cowhide</li><li>Fits 14-inch laptop &amp; daily essentials</li><li>Suede-lined interior with zipped pocket</li></ul>',
                'colors' => [['name' => 'Holstein Black & White', 'hex' => '#1C1C1C'], ['name' => 'Brown Swiss', 'hex' => '#6E4228']],
                'specifications' => ['Material' => 'Hair-On Cowhide & Full-Grain Trim', 'Hardware' => 'Solid Brushed Gold', 'Dimensions' => '36 × 28 × 14 cm', 'Sizes' => 'One Size'],
            ],
            [
                'slug' => 'vienna-structured-crossbody-bag',
                'name' => 'Vienna Structured Crossbody Bag',
                'category_slug' => 'women', 'subcategory_slug' => 'women-bags',
                'price' => 199.00, 'original_price' => 245.00, 'sku' => 'MH-W-BG02', 'badge' => 'New Arrival', 'is_bestseller' => false,
                'image' => '/images/brand/chronicle-couture-runway.webp',
                'gallery' => ['/images/brand/chronicle-couture-runway.webp', '/images/brand/mehaaj-atelier-feature.webp'],
                'short_description' => 'Architectural full-grain calfskin crossbody with detachable shoulder strap.',
                'description' => '<p>Tailored for gallery evenings and city afternoons, the Vienna Crossbody balances <strong>clean European lines</strong> with effortless utility.</p><ul><li>Supple full-grain calfskin exterior</li><li>Adjustable crossbody &amp; shoulder strap</li><li>Brushed gold turn-lock clasp</li></ul>',
                'colors' => [['name' => 'Camel Tan', 'hex' => '#B68A5A'], ['name' => 'Burgundy', 'hex' => '#5C0D1A']],
                'specifications' => ['Material' => '100% Full-Grain Calfskin', 'Hardware' => 'Brushed Gold Clasp', 'Dimensions' => '24 × 17 × 8 cm', 'Sizes' => 'One Size'],
            ],

            // --- WOMEN -> WALLETS (2) ---
            [
                'slug' => 'munich-continental-leather-wallet',
                'name' => 'Munich Continental Leather Wallet',
                'category_slug' => 'women', 'subcategory_slug' => 'women-wallets',
                'price' => 109.00, 'original_price' => 135.00, 'sku' => 'MH-W-WL01', 'badge' => 'Bestseller', 'is_bestseller' => true,
                'image' => '/images/brand/mehaaj-atelier-feature.webp',
                'gallery' => ['/images/brand/mehaaj-atelier-feature.webp', '/images/brand/chronicle-couture-runway.webp'],
                'short_description' => 'Refined full-grain continental organizer wallet with 12 card slots and zipped coin pocket.',
                'description' => '<p>Designed for effortless European elegance, the Munich Continental Wallet pairs supple <strong>full-grain calfskin</strong> with an organized silhouette.</p><ul><li>12 card slots, 2 bill compartments &amp; zipped coin section</li><li>Certified RFID protection</li><li>Delivered in signature keepsake packaging</li></ul>',
                'colors' => [['name' => 'Burgundy Velvet', 'hex' => '#5C0D1A'], ['name' => 'Cognac', 'hex' => '#8B4513'], ['name' => 'Midnight Black', 'hex' => '#161616']],
                'specifications' => ['Material' => '100% Full-Grain Calfskin', 'Hardware' => 'Brushed Gold Zipper', 'Dimensions' => '19.5 × 10.0 × 2.2 cm', 'Sizes' => 'One Size'],
            ],
            [
                'slug' => 'zurich-compact-zip-wallet',
                'name' => 'Zurich Compact Zip Wallet',
                'category_slug' => 'women', 'subcategory_slug' => 'women-wallets',
                'price' => 85.00, 'original_price' => 105.00, 'sku' => 'MH-W-WL02', 'badge' => 'New Arrival', 'is_bestseller' => false,
                'image' => '/images/brand/continental-duet-clean.jpg',
                'gallery' => ['/images/brand/continental-duet-clean.jpg', '/images/brand/mehaaj-atelier-feature.webp'],
                'short_description' => 'Compact zip-around full-grain leather wallet crafted for small handbags & clutches.',
                'description' => '<p>Sleek, structured, and effortlessly organized — the Zurich Compact Wallet fits neatly into <strong>crossbody bags and evening clutches</strong>.</p><ul><li>6 card slots &amp; central zipped coin pocket</li><li>Full-grain European calfskin</li><li>Smooth brass YKK Excella zipper</li></ul>',
                'colors' => [['name' => 'Cognac', 'hex' => '#8B4513'], ['name' => 'Jet Black', 'hex' => '#1A1A1A']],
                'specifications' => ['Material' => '100% Full-Grain Calfskin', 'Hardware' => 'YKK Excella Brass', 'Dimensions' => '11.5 × 9.5 × 1.8 cm', 'Sizes' => 'One Size'],
            ],

            // --- WOMEN -> BELTS (2) ---
            [
                'slug' => 'maison-slim-dress-calfskin-belt',
                'name' => 'Maison Slim Dress Calfskin Belt',
                'category_slug' => 'women', 'subcategory_slug' => 'women-belts',
                'price' => 95.00, 'original_price' => 120.00, 'sku' => 'MH-W-BL01', 'badge' => 'Signature', 'is_bestseller' => false,
                'image' => '/images/products/prod-reversible-belt.jpg',
                'gallery' => ['/images/products/prod-reversible-belt.jpg', '/images/brand/continental-duet-clean.jpg'],
                'short_description' => 'Refined 25mm tailored waist & trouser belt in supple full-grain calfskin.',
                'description' => '<p>A timeless 25mm silhouette crafted to cinch <strong>wool coats, tailored trousers, and dresses</strong> with quiet luxury.</p><ul><li>25mm refined width</li><li>Brushed gold minimalist buckle</li><li>Hand-burnished leather edges</li></ul>',
                'colors' => [['name' => 'Jet Black', 'hex' => '#1A1A1A'], ['name' => 'Cognac', 'hex' => '#8B4513']],
                'specifications' => ['Material' => '100% Full-Grain Calfskin', 'Hardware' => 'Brushed Gold Buckle', 'Dimensions' => '2.5 cm Width', 'Sizes' => '75cm, 80cm, 85cm, 90cm, 95cm'],
            ],
            [
                'slug' => 'couture-hair-on-waist-belt',
                'name' => 'Couture Hair-On Waist Belt',
                'category_slug' => 'women', 'subcategory_slug' => 'women-belts',
                'price' => 105.00, 'original_price' => 129.00, 'sku' => 'MH-W-BL02', 'badge' => 'Limited', 'is_bestseller' => false,
                'image' => '/images/brand/continental-duet-clean.jpg',
                'gallery' => ['/images/brand/continental-duet-clean.jpg', '/images/products/prod-reversible-belt.jpg'],
                'short_description' => 'Statement hair-on cowhide belt with sculpted gold buckle for elevated winter styling.',
                'description' => '<p>Pair with camel coats or monochrome tailoring — each belt showcases <strong>natural hair-on cowhide texture</strong>.</p><ul><li>Authentic unclipped cowhide</li><li>Soft calfskin inner lining</li><li>Solid brushed gold buckle</li></ul>',
                'colors' => [['name' => 'Holstein', 'hex' => '#1C1C1C'], ['name' => 'Brown Swiss', 'hex' => '#6E4228']],
                'specifications' => ['Material' => 'Hair-On Cowhide & Calfskin', 'Hardware' => 'Brushed Gold', 'Dimensions' => '3.0 cm Width', 'Sizes' => '75cm, 80cm, 85cm, 90cm'],
            ],

            // --- WOMEN -> ACCESSORIES (2) ---
            [
                'slug' => 'atelier-slim-leather-card-case',
                'name' => 'Atelier Slim Leather Card Case',
                'category_slug' => 'women', 'subcategory_slug' => 'women-accessories',
                'price' => 45.00, 'original_price' => 59.00, 'sku' => 'MH-W-AC01', 'badge' => 'Gift Pick', 'is_bestseller' => false,
                'image' => '/images/hero/slide-client-artisan-workshop-v2.jpg',
                'gallery' => ['/images/hero/slide-client-artisan-workshop-v2.jpg', '/images/brand/chronicle-artisan-bench.webp'],
                'short_description' => 'Featherlight 5-slot full-grain leather cardholder with 24k gold monogram option.',
                'description' => '<p>Effortless daily luxury in a <strong>5-slot slim card case</strong> hand-stitched in our atelier.</p><ul><li>4 exterior card slots + 1 central pocket</li><li>Certified RFID protection</li><li>Custom initial monogramming available</li></ul>',
                'colors' => [['name' => 'Burgundy', 'hex' => '#5C0D1A'], ['name' => 'Cognac', 'hex' => '#8B4513'], ['name' => 'Black', 'hex' => '#1A1A1A']],
                'specifications' => ['Material' => '100% Full-Grain Calfskin', 'Hardware' => 'RFID Lined', 'Dimensions' => '10.2 × 7.4 cm', 'Sizes' => 'One Size'],
            ],
            [
                'slug' => 'monogram-leather-tassel-keyring',
                'name' => 'Monogram Leather Keyring',
                'category_slug' => 'women', 'subcategory_slug' => 'women-accessories',
                'price' => 39.00, 'original_price' => 49.00, 'sku' => 'MH-W-AC02', 'badge' => 'New Arrival', 'is_bestseller' => false,
                'image' => '/images/brand/chronicle-artisan-bench.webp',
                'gallery' => ['/images/brand/chronicle-artisan-bench.webp', '/images/hero/slide-client-artisan-workshop-v2.jpg'],
                'short_description' => 'Handcrafted full-grain leather bag charm & keyring with brushed gold clasp.',
                'description' => '<p>A refined finishing touch for your tote or keys — sculpted from <strong>full-grain calfskin</strong> with solid brass hardware.</p><ul><li>Solid brushed gold lobster clasp &amp; ring</li><li>Hand-painted edges</li><li>Eligible for bespoke initial stamping</li></ul>',
                'colors' => [['name' => 'Cognac', 'hex' => '#8B4513'], ['name' => 'Holstein Cowhide', 'hex' => '#1C1C1C']],
                'specifications' => ['Material' => '100% Full-Grain Calfskin', 'Hardware' => 'Brushed Solid Brass', 'Dimensions' => '11.5 × 2.8 cm', 'Sizes' => 'One Size'],
            ],
        ];

        foreach ($products as $p) {
            $cat = $catMap[$p['category_slug']] ?? null;
            $sub = $subMap[$p['subcategory_slug']] ?? null;
            Product::updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'name' => $p['name'],
                    'category_id' => $cat?->id,
                    'category_slug' => $p['category_slug'],
                    'category_name' => $cat?->name ?? ucfirst($p['category_slug']),
                    'subcategory_id' => $sub?->id,
                    'price' => $p['price'],
                    'original_price' => $p['original_price'],
                    'stock_quantity' => 20,
                    'in_stock' => true,
                    'availability' => 'in_stock',
                    'sku' => $p['sku'],
                    'badge' => $p['badge'],
                    'is_bestseller' => $p['is_bestseller'],
                    'is_new' => true,
                    'image' => $p['image'],
                    'gallery' => $p['gallery'],
                    'short_description' => $p['short_description'],
                    'description' => $p['description'],
                    'colors' => $p['colors'],
                    'specifications' => $p['specifications'],
                    'is_monogrammable' => true,
                    'monogram_price' => 12.00,
                    'eligible_boxes' => ['standard_box', 'velvet_maroon', 'heirloom_wood'],
                    'rating' => 5.0,
                    'reviews_count' => 0,
                ]
            );
        }
    }
}
