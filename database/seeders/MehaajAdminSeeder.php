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

        // 2. Men & Women Categories with Bags, Wallets, Belts, Accessories (0 Products)
        $structure = [
            [
                'name' => 'Men',
                'slug' => 'men',
                'tagline' => 'Tailored leather essentials for the modern gentleman.',
                'image' => 'images/brand/chronicle-pocket-architecture.webp',
                'sort_order' => 1,
                'subcategories' => [
                    [
                        'name' => 'Bags',
                        'slug' => 'men-bags',
                        'description' => 'Crossbody, Messenger, Travel & Laptop bags.',
                        'image' => 'images/brand/chronicle-cowhide-duffle.webp',
                    ],
                    [
                        'name' => 'Wallets',
                        'slug' => 'men-wallets',
                        'description' => 'Bi-fold, Mini, 8mm Slim & Organizer wallets.',
                        'image' => 'images/brand/chronicle-pocket-architecture.webp',
                    ],
                    [
                        'name' => 'Belts',
                        'slug' => 'men-belts',
                        'description' => 'Handmade, Hair-On & Official dress belts.',
                        'image' => 'images/products/prod-reversible-belt.jpg',
                    ],
                    [
                        'name' => 'Accessories',
                        'slug' => 'men-accessories',
                        'description' => 'Keychains, Card Holders & Passport Covers.',
                        'image' => 'images/brand/chronicle-artisan-bench.webp',
                    ],
                ],
            ],
            [
                'name' => 'Women',
                'slug' => 'women',
                'tagline' => 'Architectural luxury handbags and fine leather accessories.',
                'image' => 'images/brand/chronicle-couture-runway.webp',
                'sort_order' => 2,
                'subcategories' => [
                    [
                        'name' => 'Bags',
                        'slug' => 'women-bags',
                        'description' => 'Totes, Crossbody, Handbags & Travel bags.',
                        'image' => 'images/brand/chronicle-couture-runway.webp',
                    ],
                    [
                        'name' => 'Wallets',
                        'slug' => 'women-wallets',
                        'description' => 'Long Wallets, Mini Wallets & Organizers.',
                        'image' => 'images/brand/mehaaj-atelier-feature.webp',
                    ],
                    [
                        'name' => 'Belts',
                        'slug' => 'women-belts',
                        'description' => 'Handmade, Hair-On & Tailored leather belts.',
                        'image' => 'images/brand/continental-duet-clean.jpg',
                    ],
                    [
                        'name' => 'Accessories',
                        'slug' => 'women-accessories',
                        'description' => 'Keychains, Card Holders & Passport Covers.',
                        'image' => 'images/hero/slide-client-artisan-workshop-v2.jpg',
                    ],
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

        // 3. Seed 2 Proper Luxury Products per Category (Men & Women)
        $products = [
            // MEN — Product 1 (Wallets)
            [
                'slug' => 'imperial-8mm-slim-bifold-wallet',
                'name' => 'Imperial 8mm Slim Bifold Wallet',
                'category_slug' => 'men',
                'subcategory_slug' => 'men-wallets',
                'price' => 89.00,
                'original_price' => 115.00,
                'stock_quantity' => 24,
                'sku' => 'MH-MEN-W001',
                'badge' => 'Bestseller',
                'is_bestseller' => true,
                'is_new' => true,
                'image' => '/images/brand/chronicle-pocket-architecture.webp',
                'gallery' => ['/images/brand/chronicle-pocket-architecture.webp', '/images/brand/continental-duet-clean.jpg'],
                'short_description' => 'Hand-burnished 8mm full-grain European calfskin bifold with certified RFID protection.',
                'description' => '<p>Sculpted from <strong>100% full-grain vegetable-tanned European calfskin</strong>, the Imperial 8mm Slim Bifold is calibrated for tailored breast pockets without bulk.</p><ul><li>Integrated European RFID shielding</li><li>6 precision card slots &amp; full-length Euro note compartment</li><li>Hand-beveled &amp; beeswax-burnished edges</li></ul>',
                'colors' => [
                    ['name' => 'Cognac Brown', 'hex' => '#8B4513'],
                    ['name' => 'Jet Black', 'hex' => '#1A1A1A'],
                    ['name' => 'Espresso', 'hex' => '#3B2314'],
                ],
                'specifications' => [
                    'Material' => '100% Full-Grain European Calfskin',
                    'Hardware' => 'RFID Shielded Lining',
                    'Dimensions' => '11.2 × 9.0 × 0.8 cm',
                    'Sizes' => 'One Size',
                ],
                'is_monogrammable' => true,
                'monogram_price' => 12.00,
                'eligible_boxes' => ['standard_box', 'velvet_maroon', 'heirloom_wood'],
            ],
            // MEN — Product 2 (Belts)
            [
                'slug' => 'royal-reversible-calfskin-belt',
                'name' => 'Royal Reversible Calfskin Belt',
                'category_slug' => 'men',
                'subcategory_slug' => 'men-belts',
                'price' => 119.00,
                'original_price' => 145.00,
                'stock_quantity' => 18,
                'sku' => 'MH-MEN-B002',
                'badge' => 'Signature',
                'is_bestseller' => true,
                'is_new' => true,
                'image' => '/images/products/prod-reversible-belt.jpg',
                'gallery' => ['/images/products/prod-reversible-belt.jpg', '/images/brand/continental-duet-clean.jpg'],
                'short_description' => 'Dual-tone formal Black & Cognac Brown full-grain belt with 360° solid brass twist buckle.',
                'description' => '<p>Two timeless dress belts in one architectural piece. Twist the <strong>brushed solid brass buckle</strong> to switch effortlessly between Formal Black and Warm Cognac.</p><ul><li>35mm tailored suiting width</li><li>Full-grain Italian &amp; German calfskin strap</li><li>Hand-painted &amp; wax-sealed edges</li></ul>',
                'colors' => [
                    ['name' => 'Black / Cognac', 'hex' => '#2B1B12'],
                    ['name' => 'Espresso / Tan', 'hex' => '#5C3317'],
                ],
                'specifications' => [
                    'Material' => '100% Full-Grain Calfskin',
                    'Hardware' => 'Brushed Solid Brass 360° Buckle',
                    'Dimensions' => '3.5 cm Width',
                    'Sizes' => '85cm, 90cm, 95cm, 100cm, 105cm',
                ],
                'is_monogrammable' => true,
                'monogram_price' => 12.00,
                'eligible_boxes' => ['standard_box', 'velvet_maroon', 'heirloom_wood'],
            ],
            // WOMEN — Product 1 (Bags)
            [
                'slug' => 'holstein-cowhide-atelier-tote',
                'name' => 'Holstein Hair-On Cowhide Tote',
                'category_slug' => 'women',
                'subcategory_slug' => 'women-bags',
                'price' => 249.00,
                'original_price' => 295.00,
                'stock_quantity' => 12,
                'sku' => 'MH-WMN-BG01',
                'badge' => 'Limited Edition',
                'is_bestseller' => true,
                'is_new' => true,
                'image' => '/images/brand/mehaaj-atelier-feature.webp',
                'gallery' => ['/images/brand/mehaaj-atelier-feature.webp', '/images/brand/chronicle-couture-runway.webp'],
                'short_description' => 'Structured authentic black-and-white hair-on cowhide luxury tote with full-grain handles.',
                'description' => '<p>Each Holstein Atelier Tote is a <strong>one-of-a-kind natural hide masterpiece</strong>, paired with structured full-grain leather gussets and solid brass feet.</p><ul><li>100% authentic unclipped hair-on cowhide</li><li>Fits 14-inch laptop &amp; daily essentials</li><li>Suede-lined interior with zipped pocket</li></ul>',
                'colors' => [
                    ['name' => 'Holstein Black & White', 'hex' => '#1C1C1C'],
                    ['name' => 'Brown Swiss', 'hex' => '#6E4228'],
                ],
                'specifications' => [
                    'Material' => 'Hair-On Cowhide & Full-Grain Trim',
                    'Hardware' => 'Solid Brushed Gold Fittings',
                    'Dimensions' => '36 × 28 × 14 cm',
                    'Sizes' => 'One Size',
                ],
                'is_monogrammable' => true,
                'monogram_price' => 15.00,
                'eligible_boxes' => ['standard_box', 'velvet_maroon'],
            ],
            // WOMEN — Product 2 (Wallets)
            [
                'slug' => 'munich-continental-leather-wallet',
                'name' => 'Munich Continental Leather Wallet',
                'category_slug' => 'women',
                'subcategory_slug' => 'women-wallets',
                'price' => 109.00,
                'original_price' => 135.00,
                'stock_quantity' => 20,
                'sku' => 'MH-WMN-W002',
                'badge' => 'New Arrival',
                'is_bestseller' => true,
                'is_new' => true,
                'image' => '/images/brand/chronicle-couture-runway.webp',
                'gallery' => ['/images/brand/chronicle-couture-runway.webp', '/images/brand/mehaaj-atelier-feature.webp'],
                'short_description' => 'Refined full-grain continental organizer wallet with 12 card slots and zipped coin pocket.',
                'description' => '<p>Designed for effortless European elegance, the Munich Continental Wallet pairs supple <strong>full-grain calfskin</strong> with an organized silhouette.</p><ul><li>12 card slots, 2 bill compartments &amp; zipped coin section</li><li>Certified RFID protection</li><li>Delivered in signature keepsake packaging</li></ul>',
                'colors' => [
                    ['name' => 'Burgundy Velvet', 'hex' => '#5C0D1A'],
                    ['name' => 'Cognac', 'hex' => '#8B4513'],
                    ['name' => 'Midnight Black', 'hex' => '#161616'],
                ],
                'specifications' => [
                    'Material' => '100% Full-Grain Calfskin',
                    'Hardware' => 'Brushed Gold Zipper',
                    'Dimensions' => '19.5 × 10.0 × 2.2 cm',
                    'Sizes' => 'One Size',
                ],
                'is_monogrammable' => true,
                'monogram_price' => 12.00,
                'eligible_boxes' => ['standard_box', 'velvet_maroon', 'heirloom_wood'],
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
                    'stock_quantity' => $p['stock_quantity'],
                    'in_stock' => true,
                    'availability' => 'in_stock',
                    'sku' => $p['sku'],
                    'badge' => $p['badge'],
                    'is_bestseller' => $p['is_bestseller'],
                    'is_new' => $p['is_new'],
                    'image' => $p['image'],
                    'gallery' => $p['gallery'],
                    'short_description' => $p['short_description'],
                    'description' => $p['description'],
                    'colors' => $p['colors'],
                    'specifications' => $p['specifications'],
                    'is_monogrammable' => $p['is_monogrammable'],
                    'monogram_price' => $p['monogram_price'],
                    'eligible_boxes' => $p['eligible_boxes'],
                    'rating' => 5.0,
                    'reviews_count' => 0,
                ]
            );
        }
    }
}
