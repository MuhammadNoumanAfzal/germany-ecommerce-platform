<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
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

        // 2. 3 Top-Level Categories with 3 Subcategories each (0 Products)
        $structure = [
            [
                'name' => 'Men',
                'slug' => 'men',
                'tagline' => 'Tailored leather essentials for the modern gentleman.',
                'image' => 'images/brand/chronicle-pocket-architecture.webp',
                'sort_order' => 1,
                'subcategories' => [
                    [
                        'name' => 'Wallets',
                        'slug' => 'men-wallets',
                        'description' => 'Slim full-grain bifold & RFID pocket wallets.',
                        'image' => 'images/brand/chronicle-pocket-architecture.webp',
                    ],
                    [
                        'name' => 'Belts',
                        'slug' => 'men-belts',
                        'description' => 'Reversible calfskin & solid brass dress belts.',
                        'image' => 'images/products/prod-reversible-belt.jpg',
                    ],
                    [
                        'name' => 'Accessories',
                        'slug' => 'men-accessories',
                        'description' => 'Handcrafted keycases, cardholders & folios.',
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
                        'name' => 'Handbags & Totes',
                        'slug' => 'women-handbags-totes',
                        'description' => 'Structured hair-on cowhide & calfskin totes.',
                        'image' => 'images/brand/chronicle-couture-runway.webp',
                    ],
                    [
                        'name' => 'Wallets',
                        'slug' => 'women-wallets',
                        'description' => 'Refined continental & compact leather wallets.',
                        'image' => 'images/brand/mehaaj-atelier-feature.webp',
                    ],
                    [
                        'name' => 'Card Cases',
                        'slug' => 'women-card-cases',
                        'description' => 'Minimalist everyday luxury cardholders.',
                        'image' => 'images/brand/continental-duet-clean.jpg',
                    ],
                ],
            ],
            [
                'name' => 'Travel',
                'slug' => 'travel',
                'tagline' => 'Cabin-approved cowhide duffles & continental weekenders.',
                'image' => 'images/brand/chronicle-cowhide-duffle.webp',
                'sort_order' => 3,
                'subcategories' => [
                    [
                        'name' => 'Cowhide Duffles',
                        'slug' => 'travel-cowhide-duffles',
                        'description' => 'Authentic hair-on cowhide weekender carryalls.',
                        'image' => 'images/brand/chronicle-cowhide-duffle.webp',
                    ],
                    [
                        'name' => 'Weekenders',
                        'slug' => 'travel-weekenders',
                        'description' => 'Full-grain leather overnight travel bags.',
                        'image' => 'images/hero/slide-mehaaj-editorial.jpg',
                    ],
                    [
                        'name' => 'Passport Holders',
                        'slug' => 'travel-passport-holders',
                        'description' => 'Hand-stitched European travel document wallets.',
                        'image' => 'images/hero/slide-client-artisan-workshop-v2.jpg',
                    ],
                ],
            ],
        ];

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

            foreach ($catData['subcategories'] as $subData) {
                Subcategory::updateOrCreate(
                    ['slug' => $subData['slug']],
                    [
                        'category_id' => $category->id,
                        'name' => $subData['name'],
                        'description' => $subData['description'],
                        'image' => $subData['image'],
                    ]
                );
            }
        }
    }
}
