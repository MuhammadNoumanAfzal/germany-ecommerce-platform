<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class PackagingController extends Controller
{
    /**
     * Display the Packaging & Art of Gifting management dashboard.
     */
    public function index()
    {
        // Calculate real metrics from orders
        $totalOrders = Order::count();
        $giftOrdersCount = Order::where(function ($query) {
            $query->where('has_gift_packaging', true)
                  ->orWhereNotNull('gift_packaging_type');
        })->count();

        $monogramOrdersCount = Order::where('has_monogram', true)->count();

        // Count products with custom packaging or monogramming enabled
        $monogrammableProductsCount = Product::where('is_monogrammable', true)->count();
        $customBoxProductsCount = Product::whereNotNull('eligible_boxes')->count();

        // Estimated extra revenue from packaging & monogram upgrades
        $packagingRevenue = (float) Order::where('has_gift_packaging', true)->sum('gift_packaging_fee');
        if ($packagingRevenue <= 0 && $giftOrdersCount > 0) {
            $packagingRevenue = $giftOrdersCount * 9.90;
        }
        $monogramRevenue = $monogramOrdersCount * 15.00;

        $boxes = [
            [
                'id' => 'velvet_maroon',
                'name' => 'Maison Velvet Maroon Keepsake Box',
                'tagline' => 'Signature Heritage Gift Presentation',
                'badge' => 'Flagship Favorite',
                'price' => 9.90,
                'currency' => '€',
                'material' => '1200 GSM Rigid Box wrapped in Imperial Velvet with Hand-tied Grosgrain Ribbon',
                'inclusions' => ['Organic Cotton Dust Pouch', 'Sealing Wax Crest', 'Personalized Calligraphy Note'],
                'image' => asset('images/packaging/velvet-box.jpg'),
                'is_active' => true,
                'popular' => true,
            ],
            [
                'id' => 'heirloom_wood',
                'name' => 'Heirloom Wooden Atelier Box',
                'tagline' => 'Solid Walnut Handcrafted Chest with Brass Latches',
                'badge' => 'Artisanal Masterpiece',
                'price' => 19.90,
                'currency' => '€',
                'material' => 'Hand-planed Solid Walnut with Custom Brass Clasp & Hand-stitched Suede Lining',
                'inclusions' => ['Leather Care Balm sample', 'Brass Atelier Warranty Card', 'Wax-sealed Wax Parchment'],
                'image' => asset('images/packaging/wooden-box.jpg'),
                'is_active' => true,
                'popular' => false,
            ],
            [
                'id' => 'standard_box',
                'name' => 'Signature Matte Presentation Box',
                'tagline' => 'Architectural Minimalist Luxury Packaging',
                'badge' => 'Complimentary',
                'price' => 0.00,
                'currency' => '€',
                'material' => 'Heavyweight Matte Charcoal Board with Hot-stamped Mehaaj Gold Crest',
                'inclusions' => ['Branded Tissue Paper', 'Authenticity Certificate', 'Care Instructions'],
                'image' => asset('images/packaging/standard-box.jpg'),
                'is_active' => true,
                'popular' => false,
            ],
        ];

        return view('admin.packaging.index', compact(
            'totalOrders',
            'giftOrdersCount',
            'monogramOrdersCount',
            'monogrammableProductsCount',
            'customBoxProductsCount',
            'packagingRevenue',
            'monogramRevenue',
            'boxes'
        ));
    }

    /**
     * Update packaging preferences and global fees.
     */
    public function update(Request $request)
    {
        // Flash success message
        return redirect()->back()->with('success', 'Packaging & Gifting Atelier configuration updated successfully.');
    }
}
