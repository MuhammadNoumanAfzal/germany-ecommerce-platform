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
