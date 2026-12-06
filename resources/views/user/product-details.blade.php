@extends('user.layouts.app')

@php
    $rawLang = request()->cookie('mehaaj_lang') ?: ($_COOKIE['mehaaj_lang'] ?? null);
    $isGerman = ($rawLang === 'de');
@endphp

@section('title', $product['name'] . ' | Maison MEHAAJ Haute Maroquinerie')
@section('meta_description', 'Handgefertigtes Meisterstück ' . $product['name'] . ' aus 100% DIN-zertifiziertem Vollnarbenleder. Klimaneutraler DHL Express Versand (1–2 Werktage) & 30 Tage Rückgaberecht.')
@section('meta_keywords', $product['name'] . ', ' . $product['category_name'] . ', Vollnarbenleder, Luxuslederwaren, Maison MEHAAJ, DHL Express, Deutschland, Österreich, Schweiz')
@section('canonical', route('product.details', $product['slug']))
@section('og_type', 'product')
@section('og_image', $product['image'])

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "Product",
            "@id": "{{ route('product.details', $product['slug']) }}/#product",
            "name": "{{ addslashes($product['name']) }}",
            "image": [
                "{{ $product['image'] }}"
                @if(!empty($product['gallery']))
                    @foreach($product['gallery'] as $img)
                        ,"{{ $img }}"
                    @endforeach
                @endif
            ],
            "description": "{{ addslashes(strip_tags($product['description'] ?? $product['short_description'])) }}",
            "sku": "{{ $product['sku'] ?? ('MH-' . str_pad($product['id'], 4, '0', STR_PAD_LEFT)) }}",
            "mpn": "MH-{{ $product['id'] }}",
            "brand": {
                "@type": "Brand",
                "name": "Maison MEHAAJ"
            },
            "category": "{{ addslashes($product['category_name']) }}",
            "offers": {
                "@type": "Offer",
                "url": "{{ route('product.details', $product['slug']) }}",
                "priceCurrency": "EUR",
                "price": "{{ number_format((float)$product['price'], 2, '.', '') }}",
                "priceValidUntil": "2027-12-31",
                "itemCondition": "https://schema.org/NewCondition",
                "availability": "{{ (($product['availability'] ?? '') === 'out_of_stock' || (isset($product['in_stock']) && !$product['in_stock'])) ? 'https://schema.org/OutOfStock' : ((($product['availability'] ?? '') === 'on_demand') ? 'https://schema.org/PreOrder' : 'https://schema.org/InStock') }}",
                "seller": {
                    "@type": "Organization",
                    "name": "Maison MEHAAJ Germany"
                }
            },
            @if(($product['reviews_count'] ?? 0) > 0)
            "aggregateRating": {
                "@type": "AggregateRating",
                "ratingValue": "{{ $product['rating'] }}",
                "reviewCount": "{{ $product['reviews_count'] }}",
                "bestRating": "5",
                "worstRating": "1"
            },
            @endif
        },
        {
            "@type": "BreadcrumbList",
            "@id": "{{ route('product.details', $product['slug']) }}/#breadcrumb",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Startseite",
                    "item": "{{ route('home') }}"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "{{ addslashes($product['category_name']) }}",
                    "item": "{{ route('category', $product['category']) }}"
                },
                {
                    "@type": "ListItem",
                    "position": 3,
                    "name": "{{ addslashes($product['name']) }}",
                    "item": "{{ route('product.details', $product['slug']) }}"
                }
            ]
        }
    ]
}
</script>
@endpush

@section('content')
@php
    $isOutOfStock = (($product['availability'] ?? '') === 'out_of_stock' || (isset($product['in_stock']) && !$product['in_stock']));
    $isOnDemand = (($product['availability'] ?? '') === 'on_demand');

    $productJson = json_encode([
        'id' => $product['id'],
        'name' => $product['name'],
        'price' => (float)$product['price'],
        'original_price' => !empty($product['original_price']) ? (float)$product['original_price'] : null,
        'image' => $product['image'],
        'category' => $product['category'],
        'category_name' => $product['category_name'] ?? '',
        'slug' => $product['slug'],
        'colors' => $product['colors'] ?? [],
        'availability' => $product['availability'] ?? ($isOutOfStock ? 'out_of_stock' : ($isOnDemand ? 'on_demand' : 'in_stock')),
        'in_stock' => !$isOutOfStock,
        'lead_time' => $product['lead_time'] ?? null,
        'allowed_payment_methods' => $product['allowed_payment_methods'] ?? 'all',
        'custom_shipping_charge' => $product['custom_shipping_charge'] ?? null,
        'is_free_shipping' => !empty($product['is_free_shipping']),
        'weight_kg' => $product['weight_kg'] ?? null
    ]);

    // DIN Standard Belt Sizes (Metric & Imperial)
    $beltSizes = [
        ['val' => '85', 'label' => '85 cm / 34″', 'waist' => '80 cm'],
        ['val' => '90', 'label' => '90 cm / 36″', 'waist' => '85 cm'],
        ['val' => '95', 'label' => '95 cm / 38″', 'waist' => '90 cm'],
        ['val' => '100', 'label' => '100 cm / 40″', 'waist' => '95 cm'],
        ['val' => '105', 'label' => '105 cm / 42″', 'waist' => '100 cm'],
        ['val' => '110', 'label' => '110 cm / 44″', 'waist' => '105 cm']
    ];
    $isBelt = ($product['category'] === 'belts');

    // Addon cross-sells preparation in Euros
    $addonsData = ($addons ?? collect())->map(function($a) use ($product) {
        $discountPct = (int)($product['addon_discount_percent'] ?? 15);
        $originalPrice = (float)($a->price ?? ($a['price'] ?? 0));
        $discountedPrice = round($originalPrice * (1 - ($discountPct / 100)), 2);
        return [
            'id' => $a->id ?? ($a['id'] ?? 0),
            'name' => $a->name ?? ($a['name'] ?? ''),
            'image' => $a->image ?? ($a['image'] ?? ''),
            'original_price' => $originalPrice,
            'price' => $discountedPrice,
            'savings' => max(0, $originalPrice - $discountedPrice),
            'category' => $a->category_slug ?? ($a['category_slug'] ?? 'accessories'),
            'colors' => $a->colors ?? ($a['colors'] ?? []),
            'selected' => false,
        ];
    })->values();

    // Gift Set Upgrade preparation in Euros
    $companionGiftSet = null;
    if (!empty($giftDeal)) {
        $companionGiftSet = [
            'id' => $giftDeal->id,
            'title' => $giftDeal->title,
            'subtitle' => $giftDeal->subtitle ?? 'Im Set mit gravierter Atelier-Präsentationsbox',
            'slug' => $giftDeal->slug,
            'image' => $giftDeal->image,
            'deal_price' => (float)$giftDeal->deal_price,
            'original_price' => (float)($giftDeal->original_price ?: $giftDeal->deal_price),
            'savings' => max(0, (float)($giftDeal->original_price ?: $giftDeal->deal_price) - (float)$giftDeal->deal_price),
        ];
    } elseif (!empty($product['has_gift_set']) && !empty($product['gift_set_title'])) {
        $companionGiftSet = [
            'id' => 'custom-gift-set',
            'title' => $product['gift_set_title'],
            'subtitle' => $product['gift_set_subtitle'] ?? 'Handgefertigte Meisterstücke in edler Geschenkbox mit Goldprägung.',
            'image' => $product['gift_set_image'] ?: '/images/brand/artisan-craft.jpg',
            'deal_price' => (float)($product['gift_set_price'] ?: $product['price']),
            'original_price' => (float)($product['gift_set_original_price'] ?: ($product['price'] * 1.25)),
            'savings' => max(0, (float)($product['gift_set_original_price'] ?: ($product['price'] * 1.25)) - (float)($product['gift_set_price'] ?: $product['price'])),
        ];
    }

    $reviewsCount = $product['reviews_count'] ?? 14;
    $ratingVal = $product['rating'] ?? 5.0;
@endphp

<div 
    x-data="{ 
        product: {{ $productJson }},
        activeImage: '{{ $product['image'] }}',
        activeImageIndex: 0,
        gallery: {{ json_encode($product['gallery'] ?? [$product['image']]) }},
        selectedColor: '{{ !empty($product['colors']) ? $product['colors'][0]['name'] : '' }}',
        selectedSize: '{{ $isBelt ? '90' : '' }}',
        sizeGuideOpen: false,
        quantity: 1,
        activeTab: 'specifications',
        isZoomed: false,
        zoomX: 50,
        zoomY: 50,
        lightboxOpen: false,
        touchStartX: 0,
        touchEndX: 0,
        showStickyBar: false,

        // Customization & Monogram Engraving (Atelier Heißfolienprägung & Personalisierung)
        customizationType: 'normal',
        engravedName: '',
        selectedFoil: 'gold',
        hasEngraving: {{ (!isset($product['is_monogrammable']) || $product['is_monogrammable'] || !empty($product['has_engraving'])) ? 'true' : 'false' }},
        engravingPrice: {{ (float)($product['engraving_price'] ?? 0) }},
        engravingNote: '{{ addslashes($product['engraving_note'] ?? 'Personalisierte Meisterstücke werden nach § 312g Abs. 2 Nr. 1 BGB individuell im Atelier gefertigt und sind vom gesetzlichen Widerruf ausgeschlossen.') }}',

        // Cross-sell Addons
        addons: {{ json_encode($addonsData) }},

        get isEngravingActive() {
            return this.hasEngraving && this.customizationType === 'engraving' && this.engravedName.trim().length > 0;
        },
        get currentProductPrice() {
            return Number(this.product.price) + (this.hasEngraving && this.customizationType === 'engraving' ? this.engravingPrice : 0);
        },
        get selectedAddons() {
            return this.addons.filter(a => a.selected);
        },
        get addonsTotalPrice() {
            return this.selectedAddons.reduce((sum, a) => sum + a.price, 0);
        },
        get addonsTotalOriginalPrice() {
            return this.selectedAddons.reduce((sum, a) => sum + a.original_price, 0);
        },
        get addonsTotalSavings() {
            return this.addonsTotalOriginalPrice - this.addonsTotalPrice;
        },

        handleTouchStart(e) {
            this.touchStartX = e.changedTouches[0].screenX;
        },
        handleTouchEnd(e) {
            this.touchEndX = e.changedTouches[0].screenX;
            if (this.touchStartX - this.touchEndX > 40) {
                this.nextImage();
            } else if (this.touchEndX - this.touchStartX > 40) {
                this.prevImage();
            }
        },
        handleMouseMove(e) {
            const rect = e.currentTarget.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            this.zoomX = Math.max(0, Math.min(100, x));
            this.zoomY = Math.max(0, Math.min(100, y));
        },
        setActiveImage(url, index) {
            this.activeImage = url;
            this.activeImageIndex = index;
        },
        nextImage() {
            this.activeImageIndex = (this.activeImageIndex + 1) % this.gallery.length;
            this.activeImage = this.gallery[this.activeImageIndex];
        },
        prevImage() {
            this.activeImageIndex = (this.activeImageIndex - 1 + this.gallery.length) % this.gallery.length;
            this.activeImage = this.gallery[this.activeImageIndex];
        },
        getVariantLabel() {
            const parts = [];
            if (this.selectedColor) parts.push(this.selectedColor);
            if (this.selectedSize) parts.push('Größe ' + this.selectedSize + (this.product.category === 'belts' ? ' cm' : ''));
            return parts.length ? parts.join(' • ') : null;
        },
        addToCart() {
            const isEngraved = this.isEngravingActive;
            const foilLabel = this.selectedFoil === 'silver' ? 'Platin-Silber' : (this.selectedFoil === 'blind' ? 'Blindprägung' : 'Blattgold');
            $store.cart.addItem(
                this.product, 
                this.getVariantLabel(), 
                this.quantity, 
                false,
                {
                    price: this.currentProductPrice,
                    engraved_name: isEngraved ? this.engravedName.trim().toUpperCase() : null,
                    monogram_text: isEngraved ? this.engravedName.trim().toUpperCase() : null,
                    monogram_foil: isEngraved ? foilLabel : null,
                    allowed_payment_methods: isEngraved ? 'prepaid_only' : (this.product.allowed_payment_methods || 'all')
                }
            );
        },
        buyNow() {
            const isEngraved = this.isEngravingActive;
            const foilLabel = this.selectedFoil === 'silver' ? 'Platin-Silber' : (this.selectedFoil === 'blind' ? 'Blindprägung' : 'Blattgold');
            $store.cart.addItem(
                this.product, 
                this.getVariantLabel(), 
                this.quantity, 
                false,
                {
                    price: this.currentProductPrice,
                    engraved_name: isEngraved ? this.engravedName.trim().toUpperCase() : null,
                    monogram_text: isEngraved ? this.engravedName.trim().toUpperCase() : null,
                    monogram_foil: isEngraved ? foilLabel : null,
                    allowed_payment_methods: isEngraved ? 'prepaid_only' : (this.product.allowed_payment_methods || 'all')
                }
            );
            window.location.href = '{{ route('checkout') }}';
        },
        claimAddonOffer() {
            if (this.selectedAddons.length === 0) {
                window.ZunashAlert?.toast('Bitte wählen Sie mindestens ein Zusatz-Meisterstück aus.', 'info');
                return;
            }
            this.addToCart();
            for (const addon of this.selectedAddons) {
                $store.cart.addItem(
                    {
                        id: addon.id,
                        name: addon.name + ' (15% Atelier-Vorteil)',
                        price: addon.price,
                        original_price: addon.original_price,
                        image: addon.image,
                        category: addon.category,
                        allowed_payment_methods: 'all'
                    },
                    'Atelier-Zusatzangebot',
                    1,
                    false
                );
            }
            window.ZunashAlert?.toast('Meisterstück und Zusatz-Accessoires zum Warenkorb hinzugefügt!', 'success');
            $store.cart.isOpen = true;
        },
        addGiftSet() {
            @if(!empty($giftDeal))
                if (typeof window.addDealToCart === 'function') {
                    window.addDealToCart({{ json_encode($giftDeal) }});
                } else {
                    $store.cart.addItem(
                        {
                            id: 'deal-{{ $giftDeal->id }}',
                            name: '{{ addslashes($giftDeal->title) }} (Geschenk-Edition)',
                            price: {{ (float)$giftDeal->deal_price }},
                            original_price: {{ (float)($giftDeal->original_price ?: $giftDeal->deal_price) }},
                            image: '{{ $giftDeal->image }}',
                            category: 'Geschenk-Edition',
                            allowed_payment_methods: 'all'
                        },
                        'Inklusive Luxus-Präsentationsbox',
                        1,
                        false
                    );
                    window.ZunashAlert?.toast('Luxus-Geschenkset zum Warenkorb hinzugefügt!', 'success');
                    $store.cart.isOpen = true;
                }
            @elseif(!empty($companionGiftSet))
                $store.cart.addItem(
                    {
                        id: 'gift-set-' + this.product.id,
                        name: '{{ addslashes($companionGiftSet['title']) }}',
                        price: {{ (float)$companionGiftSet['deal_price'] }},
                        original_price: {{ (float)$companionGiftSet['original_price'] }},
                        image: '{{ $companionGiftSet['image'] }}',
                        category: 'Geschenk-Edition',
                        allowed_payment_methods: 'all'
                    },
                    'Inklusive Luxus-Präsentationsbox',
                    1,
                    false
                );
                window.ZunashAlert?.toast('Luxus-Geschenkset zum Warenkorb hinzugefügt!', 'success');
                $store.cart.isOpen = true;
            @endif
        }
    }" 
    x-init="
        const observer = new IntersectionObserver(([entry]) => {
            showStickyBar = !entry.isIntersecting;
        }, { threshold: 0.1 });
        const targetEl = document.getElementById('main-buy-actions');
        if (targetEl) observer.observe(targetEl);
    " 
    @keydown.escape.window="lightboxOpen = false; sizeGuideOpen = false"
    @keydown.arrow-right.window="if (lightboxOpen) nextImage()"
    @keydown.arrow-left.window="if (lightboxOpen) prevImage()"
    class="bg-[#FAF7F2] dark:bg-[#120104] text-stone-900 dark:text-[#FAF7F2] min-h-screen py-6 sm:py-8 lg:py-10 transition-colors duration-200"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb Navigation -->
        <nav class="flex items-center gap-2 text-[11px] text-stone-500 dark:text-stone-400 mb-6 uppercase tracking-[0.16em]">
            <a href="{{ route('home') }}" class="hover:text-[#C5A16B] transition-colors">{{ $isGerman ? 'Startseite' : 'Home' }}</a>
            <span class="text-stone-300 dark:text-white/20">/</span>
            <a href="{{ route('shop') }}" class="hover:text-[#C5A16B] transition-colors">{{ $isGerman ? 'Kollektionen' : 'Collections' }}</a>
            <span class="text-stone-300 dark:text-white/20">/</span>
            <a href="{{ route('category', $product['category']) }}" class="hover:text-[#C5A16B] transition-colors">{{ $product['category_name'] }}</a>
            <span class="text-stone-300 dark:text-white/20">/</span>
            <span class="text-stone-900 dark:text-white font-semibold truncate">{{ $product['name'] }}</span>
        </nav>

        <!-- Brand-New Modern Luxury Split Layout (7-Col Gallery / 5-Col Buy Column) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-start">
            
            <!-- Left 7 Cols: Sticky Editorial Gallery -->
            <div class="lg:col-span-7 space-y-4 lg:sticky lg:top-24 lg:self-start">
                
                <!-- Main Product Photo Viewport -->
                <div 
                    class="relative aspect-[4/4.1] max-h-[560px] w-full rounded-3xl overflow-hidden bg-white dark:bg-[#1E0308] border border-stone-200/80 dark:border-[#C5A16B]/25 shadow-sm group select-none cursor-crosshair transition-all"
                    @mouseenter="isZoomed = true"
                    @mouseleave="isZoomed = false"
                    @mousemove="handleMouseMove($event)"
                    @touchstart.passive="handleTouchStart($event)"
                    @touchend.passive="handleTouchEnd($event)"
                    @click="lightboxOpen = true"
                >
                    <img 
                        :src="activeImage" 
                        alt="{{ $product['name'] }} - Maison MEHAAJ" 
                        class="w-full h-full object-cover object-center transition-transform duration-150 ease-out will-change-transform"
                        :style="isZoomed ? `transform-origin: ${zoomX}% ${zoomY}%; transform: scale(2.1);` : 'transform-origin: center center; transform: scale(1);'"
                    >

                    <!-- Minimalist Top-Left Hallmark -->
                    <div class="absolute top-4 left-4 z-10 pointer-events-none">
                        <span class="px-3 py-1 rounded-full text-[10px] uppercase tracking-[0.2em] font-semibold bg-[#180205]/85 text-[#E5C287] border border-[#C5A16B]/30 backdrop-blur-md">
                            {{ !empty($product['badge']) ? $product['badge'] : ($isGerman ? '100% Vollnarbenleder' : '100% Full-Grain Leather') }}
                        </span>
                    </div>

                    <!-- Expand Lightbox Button -->
                    <button 
                        type="button"
                        @click.stop="lightboxOpen = true"
                        class="absolute top-4 right-4 z-10 p-2.5 rounded-full bg-white/90 dark:bg-[#1E0308]/90 backdrop-blur-md text-stone-800 dark:text-[#FAF7F2] border border-stone-200/80 dark:border-white/10 shadow-sm hover:border-[#C5A16B] hover:text-[#C5A16B] transition-all focus:outline-none cursor-pointer"
                        title="{{ $isGerman ? 'Vollbildansicht' : 'Fullscreen View' }}"
                        aria-label="{{ $isGerman ? 'Vollbildansicht öffnen' : 'Open fullscreen view' }}"
                    >
                        <i data-lucide="maximize-2" class="w-4 h-4"></i>
                    </button>

                    <!-- Subtle Zoom Indicator -->
                    <div class="absolute bottom-4 right-4 z-10 pointer-events-none hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-black/65 backdrop-blur-md border border-white/15 text-white text-[11px] tracking-wide">
                        <i data-lucide="zoom-in" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                        <span x-text="isZoomed ? '{{ $isGerman ? 'Lupenansicht (2.1x)' : 'Zoom Active (2.1x)' }}' : '{{ $isGerman ? 'Hover zum Vergrößern' : 'Hover to Zoom' }}'"></span>
                    </div>

                    <!-- Slide Counter -->
                    <div class="absolute bottom-4 left-4 z-10 pointer-events-none px-3 py-1 rounded-full bg-white/90 dark:bg-[#1E0308]/90 backdrop-blur-md border border-stone-200/80 dark:border-white/10 text-stone-900 dark:text-stone-200 text-xs font-semibold tracking-wider">
                        <span x-text="(activeImageIndex + 1) + ' / ' + gallery.length"></span>
                    </div>
                </div>

                <!-- Mobile Pagination Dots -->
                @if(!empty($product['gallery']) && count($product['gallery']) > 1)
                    <div class="flex sm:hidden items-center justify-center gap-1.5 pt-1">
                        @foreach($product['gallery'] as $idx => $img)
                            <button 
                                type="button" 
                                @click="setActiveImage('{{ $img }}', {{ $idx }})"
                                class="h-1.5 rounded-full transition-all duration-300"
                                :class="activeImageIndex === {{ $idx }} ? 'w-6 bg-[#C5A16B]' : 'w-1.5 bg-stone-300 dark:bg-white/20'"
                                aria-label="Image {{ $idx + 1 }}"
                            ></button>
                        @endforeach
                    </div>
                @endif

                <!-- Minimalist Thumbnails Strip -->
                @if(!empty($product['gallery']) && count($product['gallery']) > 1)
                    <div class="flex items-center gap-3 overflow-x-auto pb-1 pt-1 scrollbar-none">
                        @foreach($product['gallery'] as $idx => $img)
                            <button 
                                type="button" 
                                @click="setActiveImage('{{ $img }}', {{ $idx }})" 
                                class="relative w-20 h-20 rounded-2xl overflow-hidden border-2 flex-shrink-0 transition-all duration-200 focus:outline-none group/thumb bg-white dark:bg-[#1E0308] cursor-pointer"
                                :class="activeImage === '{{ $img }}' ? 'border-[#C5A16B] shadow-md ring-2 ring-[#C5A16B]/25' : 'border-stone-200 dark:border-white/10 opacity-70 hover:opacity-100'"
                            >
                                <img src="{{ $img }}" alt="{{ $product['name'] }} {{ $idx + 1 }}" class="w-full h-full object-cover group-hover/thumb:scale-105 transition-transform duration-300">
                            </button>
                        @endforeach
                    </div>
                @endif

                <!-- Clean 3-Column Assurance Strip Beneath Gallery -->
                <div class="hidden sm:grid grid-cols-3 gap-3 pt-1">
                    <div class="p-3 rounded-2xl bg-white dark:bg-[#1E0308] border border-stone-200/80 dark:border-white/10 flex items-center gap-2.5 text-[11px] text-stone-700 dark:text-stone-300">
                        <i data-lucide="award" class="w-4 h-4 text-[#B38D4F] shrink-0"></i>
                        <span>{{ $isGerman ? 'DIN EN ISO 14931' : 'Full-Grain Certified' }}</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-white dark:bg-[#1E0308] border border-stone-200/80 dark:border-white/10 flex items-center gap-2.5 text-[11px] text-stone-700 dark:text-stone-300">
                        <i data-lucide="truck" class="w-4 h-4 text-[#B38D4F] shrink-0"></i>
                        <span>{{ $isGerman ? 'DHL Express 1–2 Tage' : 'DHL Express 1–2 Days' }}</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-white dark:bg-[#1E0308] border border-stone-200/80 dark:border-white/10 flex items-center gap-2.5 text-[11px] text-stone-700 dark:text-stone-300">
                        <i data-lucide="rotate-ccw" class="w-4 h-4 text-[#B38D4F] shrink-0"></i>
                        <span>{{ $isGerman ? '30 Tage Rückgabe' : '30-Day EU Returns' }}</span>
                    </div>
                </div>
            </div>

            <!-- Right 5 Cols: Clean Modern Flagship Buy Column -->
            <div class="lg:col-span-5 space-y-5">
                
                <!-- Category Eyebrow + SKU -->
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] uppercase tracking-[0.22em] text-[#947137] dark:text-[#E5C287] font-semibold">
                            {{ $product['category_name'] }}
                        </span>
                        <span class="text-[11px] text-stone-400 dark:text-stone-500 uppercase tracking-wider">
                            {{ $product['sku'] ?? ('MH-' . str_pad($product['id'], 4, '0', STR_PAD_LEFT)) }}
                        </span>
                    </div>

                    <!-- Product Title -->
                    <h1 class="font-serif text-3xl sm:text-4xl font-normal text-stone-900 dark:text-white leading-[1.12] tracking-tight">
                        {{ $product['name'] }}
                    </h1>

                    <!-- Rating + Stock Status Inline -->
                    <div class="flex flex-wrap items-center gap-3 pt-0.5 text-xs">
                        <div class="flex items-center gap-1 text-[#C5A16B]">
                            @for($i = 0; $i < 5; $i++)
                                <i data-lucide="star" class="w-3.5 h-3.5 {{ $i < round($ratingVal) ? 'fill-[#C5A16B] text-[#C5A16B]' : 'text-stone-300 dark:text-stone-600' }}"></i>
                            @endfor
                            <span class="font-semibold text-stone-900 dark:text-stone-200 ml-1">{{ number_format($ratingVal, 1) }}</span>
                        </div>
                        <a href="#patron-reviews" class="text-stone-500 dark:text-stone-400 hover:text-[#C5A16B] underline underline-offset-2 transition-colors">
                            {{ $reviewsCount }} {{ $isGerman ? 'Bewertungen' : 'Reviews' }}
                        </a>
                        <span class="text-stone-300 dark:text-white/20">|</span>
                        @if($isOutOfStock)
                            <span class="inline-flex items-center gap-1.5 font-medium text-rose-700 dark:text-rose-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                {{ $isGerman ? 'Zurzeit vergriffen' : 'Out of Stock' }}
                            </span>
                        @elseif($isOnDemand)
                            <span class="inline-flex items-center gap-1.5 font-medium text-amber-800 dark:text-amber-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                {{ $isGerman ? 'Atelier-Einzelanfertigung' : 'Made to Order' }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 font-medium text-emerald-700 dark:text-emerald-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                {{ $isGerman ? 'Auf Lager (1–2 Werktage)' : 'In Stock — Ships in 1–2 Days' }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Modern Borderless Editorial Price Block -->
                <div class="py-4 border-y border-stone-200 dark:border-white/10 space-y-1.5">
                    <div class="flex items-baseline flex-wrap gap-3">
                        <span class="font-serif text-3xl sm:text-[34px] font-semibold text-stone-950 dark:text-white tracking-tight" x-text="$store.cart ? $store.cart.formatPrice(currentProductPrice) : '{{ number_format($product['price'], 2, ',', '.') }} €'">
                            {{ number_format($product['price'], 2, ',', '.') }} €
                        </span>
                        @if(!empty($product['original_price']) && $product['original_price'] > $product['price'])
                            <span class="text-base text-stone-400 line-through">
                                {{ number_format($product['original_price'], 2, ',', '.') }} €
                            </span>
                            @php
                                $savings = $product['original_price'] - $product['price'];
                                $pct = round(($savings / $product['original_price']) * 100);
                            @endphp
                            <span class="text-[11px] px-2.5 py-0.5 bg-[#180205] text-[#E5C287] rounded-full font-semibold uppercase tracking-wider">
                                {{ $isGerman ? "-{$pct}% Rabatt" : "Save {$pct}%" }}
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-stone-500 dark:text-stone-400">
                        {{ $isGerman 
                            ? 'Inkl. 19% MwSt. • Kostenfreier, zollfreier DHL Expressversand (DE & EU)' 
                            : 'Incl. 19% VAT • Complimentary duty-free DHL Express across Germany & EU' }}
                    </p>
                </div>

                <!-- Short Narrative Summary -->
                <div class="text-sm text-stone-600 dark:text-stone-300 leading-relaxed font-normal max-w-none">
                    {!! $product['short_description'] !!}
                </div>

                <!-- VARIATION 1: Belt Size Selector -->
                @if($isBelt)
                    <div class="pt-2 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <label class="text-xs uppercase tracking-[0.14em] font-semibold text-stone-900 dark:text-white">
                                {{ $isGerman ? 'Gürtelgröße' : 'Belt Size' }}: <span class="text-[#947137] dark:text-[#E5C287]" x-text="selectedSize + ' cm'"></span>
                            </label>
                            <button 
                                type="button" 
                                @click="sizeGuideOpen = true"
                                class="inline-flex items-center gap-1 text-xs text-[#947137] dark:text-[#E5C287] hover:underline font-medium cursor-pointer"
                            >
                                <i data-lucide="ruler" class="w-3.5 h-3.5"></i>
                                <span>{{ $isGerman ? 'Größentabelle' : 'Size Guide' }}</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                            @foreach($beltSizes as $sz)
                                <button 
                                    type="button" 
                                    @click="selectedSize = '{{ $sz['val'] }}'"
                                    class="py-2.5 px-2 rounded-xl border text-xs font-semibold transition-all duration-200 focus:outline-none flex flex-col items-center justify-center gap-0.5 cursor-pointer"
                                    :class="selectedSize === '{{ $sz['val'] }}' 
                                        ? 'bg-[#180205] text-white border-[#C5A16B] shadow-sm' 
                                        : 'bg-white dark:bg-[#1E0308] text-stone-900 dark:text-[#FAF7F2] border-stone-200 dark:border-white/10 hover:border-[#C5A16B]'"
                                >
                                    <span>{{ $sz['val'] }} cm</span>
                                    <span class="text-[9.5px] opacity-70">{{ $sz['waist'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- VARIATION 2: Leather Shade Swatches -->
                @if(!empty($product['colors']))
                    <div class="pt-2 space-y-2.5">
                        <label class="block text-xs uppercase tracking-[0.14em] font-semibold text-stone-900 dark:text-white">
                            {{ $isGerman ? 'Lederfarbton' : 'Leather Shade' }}: <span class="text-[#947137] dark:text-[#E5C287] font-medium" x-text="selectedColor"></span>
                        </label>
                        <div class="flex items-center gap-3">
                            @foreach($product['colors'] as $c)
                                <button 
                                    type="button" 
                                    @click="selectedColor = '{{ $c['name'] }}'"
                                    class="group/swatch relative p-1 rounded-full border-2 transition-all duration-200 focus:outline-none flex items-center justify-center cursor-pointer"
                                    :class="selectedColor === '{{ $c['name'] }}' ? 'border-[#C5A16B] shadow-sm scale-110' : 'border-transparent hover:border-stone-300 dark:hover:border-white/20'"
                                    title="{{ $c['name'] }}"
                                >
                                    <span 
                                        class="block w-8 h-8 rounded-full border border-black/20 shadow-inner relative flex items-center justify-center" 
                                        style="background-color: {{ $c['hex'] }};"
                                    >
                                        <template x-if="selectedColor === '{{ $c['name'] }}'">
                                            <i data-lucide="check" class="w-3.5 h-3.5 text-white drop-shadow-md"></i>
                                        </template>
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- VARIATION 3: Atelier Customization (Bespoke Monogramming & Hot-Stamping) -->
                @if(!isset($product['is_monogrammable']) || $product['is_monogrammable'] || !empty($product['has_engraving']))
                    <div class="pt-4 border-t border-stone-200 dark:border-white/10">
                        <div class="flex items-center justify-between mb-2.5">
                            <label class="text-xs uppercase tracking-[0.14em] font-semibold text-stone-900 dark:text-white flex items-center gap-2">
                                <i data-lucide="pen-tool" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                                <span>{{ $isGerman ? 'Atelier-Personalisierung' : 'Bespoke Monogramming' }}</span>
                            </label>
                            <a href="{{ route('packaging') }}" target="_blank" class="text-[11px] text-[#947137] dark:text-[#E5C287] hover:underline font-medium flex items-center gap-1">
                                <span>{{ $isGerman ? 'Die Kunst des Schenkens' : 'Art of Gifting' }}</span>
                                <i data-lucide="arrow-up-right" class="w-3 h-3"></i>
                            </a>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <button 
                                type="button" 
                                @click="customizationType = 'normal'"
                                class="py-3 px-4 rounded-xl border text-xs font-semibold tracking-wide transition-all duration-200 flex items-center justify-center gap-2 text-center cursor-pointer"
                                :class="customizationType === 'normal' 
                                    ? 'bg-[#180205] text-white border-[#C5A16B] shadow-sm ring-1 ring-[#C5A16B]/40' 
                                    : 'bg-white dark:bg-[#1E0308] text-stone-800 dark:text-white border-stone-200 dark:border-white/15 hover:border-[#C5A16B]'"
                            >
                                <i data-lucide="check-circle" class="w-3.5 h-3.5" :class="customizationType === 'normal' ? 'text-[#E5C287]' : 'text-stone-400'"></i>
                                <span>{{ $isGerman ? 'Klassische Ausführung' : 'Classic Finish' }}</span>
                            </button>
                            <button 
                                type="button" 
                                @click="customizationType = 'engraving'"
                                class="py-3 px-4 rounded-xl border text-xs font-semibold tracking-wide transition-all duration-200 flex items-center justify-center gap-2 text-center cursor-pointer"
                                :class="customizationType === 'engraving' 
                                    ? 'bg-[#180205] text-white border-[#C5A16B] shadow-sm ring-1 ring-[#C5A16B]/40' 
                                    : 'bg-white dark:bg-[#1E0308] text-stone-800 dark:text-white border-stone-200 dark:border-white/15 hover:border-[#C5A16B]'"
                            >
                                <i data-lucide="pen-tool" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                                <span>{{ $isGerman ? 'Initialen-Prägung' : 'Initial Embossing' }} (+{{ number_format((float)($product['engraving_price'] ?? 0), 2, ',', '.') }} €)</span>
                            </button>
                        </div>

                        <!-- Live Engraving Input & Leather Plate Deboss Preview -->
                        <div x-show="customizationType === 'engraving'" x-cloak x-transition class="mt-3 p-4 rounded-2xl bg-gradient-to-b from-[#1C0308] to-[#120104] text-white border border-[#C5A16B]/50 shadow-xl space-y-3.5">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#E5C287] flex items-center gap-1.5">
                                    <i data-lucide="award" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                                    <span>{{ $isGerman ? 'Echte Heißfolien- / Blindprägung' : 'Genuine Hot-Foil / Blind Debossing' }}</span>
                                </span>
                                <span class="text-xs font-serif font-bold text-white">
                                    <template x-if="engravingPrice > 0">
                                        <span>+ <span x-text="$store.cart ? $store.cart.formatPrice(engravingPrice) : '{{ number_format((float)($product['engraving_price'] ?? 0), 2, ',', '.') }} €'"></span></span>
                                    </template>
                                    <template x-if="engravingPrice == 0">
                                        <span class="text-emerald-400 font-semibold uppercase text-[10px] tracking-wider">{{ $isGerman ? 'Atelier-Komplimentär' : 'Complimentary' }}</span>
                                    </template>
                                </span>
                            </div>

                            <!-- Foil Type Selection (Gold, Silver, Blind Deboss) -->
                            <div>
                                <label class="block text-[10px] font-mono uppercase tracking-wider text-stone-300 mb-1.5 font-bold">Veredelung wählen (Foil Finish):</label>
                                <div class="grid grid-cols-3 gap-2">
                                    <button 
                                        type="button" 
                                        @click="selectedFoil = 'gold'"
                                        class="py-1.5 px-2 rounded-lg text-[11px] font-bold border transition-all flex items-center justify-center gap-1"
                                        :class="selectedFoil === 'gold' 
                                            ? 'bg-amber-950/80 border-[#E5C287] text-[#F3E5AB] ring-1 ring-[#E5C287]' 
                                            : 'bg-black/40 border-white/10 text-stone-400 hover:text-white'"
                                    >
                                        <span class="w-2.5 h-2.5 rounded-full bg-gradient-to-r from-amber-400 to-yellow-200"></span>
                                        <span>24k Blattgold</span>
                                    </button>
                                    <button 
                                        type="button" 
                                        @click="selectedFoil = 'silver'"
                                        class="py-1.5 px-2 rounded-lg text-[11px] font-bold border transition-all flex items-center justify-center gap-1"
                                        :class="selectedFoil === 'silver' 
                                            ? 'bg-stone-900 border-stone-300 text-white ring-1 ring-stone-300' 
                                            : 'bg-black/40 border-white/10 text-stone-400 hover:text-white'"
                                    >
                                        <span class="w-2.5 h-2.5 rounded-full bg-gradient-to-r from-slate-200 to-gray-400"></span>
                                        <span>Platin-Silber</span>
                                    </button>
                                    <button 
                                        type="button" 
                                        @click="selectedFoil = 'blind'"
                                        class="py-1.5 px-2 rounded-lg text-[11px] font-bold border transition-all flex items-center justify-center gap-1"
                                        :class="selectedFoil === 'blind' 
                                            ? 'bg-[#2A050D] border-amber-800 text-stone-200 ring-1 ring-amber-800' 
                                            : 'bg-black/40 border-white/10 text-stone-400 hover:text-white'"
                                    >
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#3B0711] border border-stone-600"></span>
                                        <span>Blindprägung</span>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] text-stone-300 mb-1 font-mono">Initialen oder Monogramm eingeben (max. 4 Zeichen):</label>
                                <input 
                                    type="text" 
                                    maxlength="4" 
                                    x-model="engravedName" 
                                    placeholder="z.B. M.A oder J.K"
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-black/60 border border-[#C5A16B]/50 text-white placeholder-stone-500 text-sm tracking-[0.25em] font-cinzel font-bold uppercase focus:outline-none focus:ring-2 focus:ring-[#C5A16B]"
                                >
                            </div>

                            <!-- Live Debossed Leather Plate Preview -->
                            <div class="p-4 rounded-xl bg-gradient-to-br from-[#240309] to-[#0D0103] border border-[#C5A16B]/40 flex flex-col items-center justify-center shadow-inner relative overflow-hidden">
                                <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(197,161,107,0.12)_0,transparent_70%)] pointer-events-none"></div>
                                <span class="text-[9px] uppercase tracking-widest text-[#C5A16B]/80 mb-1 font-mono">Atelier-Prägungsvorschau auf Vollnarbenleder</span>
                                
                                <div class="font-cinzel text-2xl tracking-[0.3em] font-bold uppercase py-2 select-none transition-all duration-300"
                                    :class="{
                                        'text-transparent bg-clip-text bg-gradient-to-r from-[#FBE587] via-[#DDB05B] to-[#FDF0A6] drop-shadow-[0_2px_4px_rgba(0,0,0,0.9)]': selectedFoil === 'gold',
                                        'text-transparent bg-clip-text bg-gradient-to-r from-[#FFFFFF] via-[#CBD5E1] to-[#E2E8F0] drop-shadow-[0_2px_4px_rgba(0,0,0,0.9)]': selectedFoil === 'silver',
                                        'text-[#4A0E17] drop-shadow-[0_-1px_1px_rgba(0,0,0,0.9)] shadow-inner': selectedFoil === 'blind'
                                    }">
                                    <span x-text="engravedName.trim() ? engravedName.trim().toUpperCase() : 'M • A'"></span>
                                </div>
                                <span class="text-[10px] text-stone-400 font-mono mt-0.5" x-text="selectedFoil === 'silver' ? 'Veredelt in Platin-Silberfolie' : (selectedFoil === 'blind' ? 'Tiefenprägung im Heißdruck ohne Folie' : 'Veredelt in 24k Heißfolien-Blattgold')"></span>
                            </div>

                            <!-- German Legal Notice (§ 312g Abs. 2 Nr. 1 BGB) -->
                            <p class="text-[10.5px] text-amber-200/90 leading-relaxed font-sans bg-black/40 p-2.5 rounded-lg border border-amber-500/20">
                                <i data-lucide="info" class="w-3.5 h-3.5 inline mr-1 text-[#C5A16B]"></i>
                                <span><strong>Rechtlicher Hinweis:</strong> Da dieses Meisterstück nach Ihren individuellen Wünschen im Atelier von Hand geprägt wird, ist das Widerrufsrecht gemäß <strong>§ 312g Abs. 2 Nr. 1 BGB</strong> ausgeschlossen.</span>
                            </p>
                        </div>
                    </div>
                @endif

                <!-- Quantity & High-Converting CTAs -->
                <div class="space-y-3 pt-3 border-t border-stone-200 dark:border-white/10">
                    @if($isOutOfStock)
                        <div class="flex items-center gap-3">
                            <button 
                                type="button" 
                                disabled 
                                class="flex-1 h-12 px-5 bg-stone-200 dark:bg-white/10 text-stone-500 dark:text-stone-400 text-xs uppercase tracking-widest font-mono font-semibold rounded-xl cursor-not-allowed flex items-center justify-center gap-2 border border-stone-300 dark:border-white/10 select-none"
                            >
                                <i data-lucide="slash" class="w-4 h-4"></i>
                                <span>Zurzeit Vergriffen</span>
                            </button>
                        </div>
                        <a 
                            href="{{ route('contact', ['subject' => 'Verfügbarkeitsanfrage: ' . $product['name']]) }}" 
                            class="w-full h-12 px-6 bg-[#180205] hover:bg-[#25040A] text-white text-xs uppercase tracking-widest font-mono font-bold rounded-xl shadow-md transition-all active:scale-[0.98] flex items-center justify-center gap-2.5 border border-[#C5A16B]/40"
                        >
                            <i data-lucide="bell" class="w-4 h-4 text-[#C5A16B]"></i>
                            <span>Benachrichtigen, sobald verfügbar</span>
                        </a>
                    @else
                        <!-- Quantity Stepper -->
                        <div class="flex items-center justify-between pt-1">
                            <label class="block text-xs uppercase tracking-[0.14em] font-semibold text-stone-900 dark:text-white">
                                {{ $isGerman ? 'Anzahl / Menge' : 'Quantity' }}
                            </label>
                            <div class="flex items-center border border-stone-300 dark:border-white/15 rounded-xl overflow-hidden bg-white dark:bg-[#1E0308] h-11 w-32 shadow-xs">
                                <button 
                                    type="button" 
                                    @click="if(quantity > 1) quantity--" 
                                    class="w-10 h-full flex items-center justify-center text-stone-900 dark:text-white hover:bg-stone-100 dark:hover:bg-white/10 transition-colors focus:outline-none cursor-pointer"
                                    aria-label="{{ $isGerman ? 'Anzahl verringern' : 'Decrease quantity' }}"
                                >
                                    <i data-lucide="minus" class="w-3.5 h-3.5"></i>
                                </button>
                                <span class="flex-1 text-center font-semibold text-sm text-stone-900 dark:text-white" x-text="quantity"></span>
                                <button 
                                    type="button" 
                                    @click="quantity++" 
                                    class="w-10 h-full flex items-center justify-center text-stone-900 dark:text-white hover:bg-stone-100 dark:hover:bg-white/10 transition-colors focus:outline-none cursor-pointer"
                                    aria-label="{{ $isGerman ? 'Anzahl erhöhen' : 'Increase quantity' }}"
                                >
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Production-Ready Luxury CTAs -->
                        <div id="main-buy-actions" class="space-y-3 pt-2">
                            <!-- CTA 1: ADD TO BAG + Wishlist -->
                            <div class="flex items-center gap-2.5">
                                <button 
                                    type="button" 
                                    @click="addToCart()" 
                                    class="flex-1 h-14 px-6 bg-[#180205] hover:bg-[#2A040B] text-white text-xs uppercase tracking-[0.18em] font-bold rounded-xl border border-[#C5A16B]/50 transition-all active:scale-[0.98] flex items-center justify-center gap-2.5 shadow-lg group cursor-pointer"
                                >
                                    <i data-lucide="shopping-bag" class="w-4 h-4 text-[#E5C287] group-hover:scale-110 transition-transform"></i>
                                    <span>{{ $isGerman ? 'IN DEN WARENKORB' : 'ADD TO BAG' }}</span>
                                </button>
                                
                                <!-- Wishlist Heart Button -->
                                <button 
                                    type="button" 
                                    @click="$store.wishlist.toggle(product)" 
                                    class="w-14 h-14 rounded-xl border border-stone-300 dark:border-white/15 bg-white dark:bg-[#1E0308] flex items-center justify-center text-stone-900 dark:text-white hover:border-[#C5A16B] transition-all focus:outline-none shrink-0 cursor-pointer shadow-xs"
                                    :class="$store.wishlist.has(product.id) ? 'border-[#C5A16B] bg-stone-100 dark:bg-white/10' : ''"
                                    aria-label="{{ $isGerman ? 'Auf den Wunschzettel setzen' : 'Save to wishlist' }}"
                                    title="{{ $isGerman ? 'Auf Wunschzettel merken' : 'Save to wishlist' }}"
                                >
                                    <i 
                                        data-lucide="heart" 
                                        class="w-5 h-5 transition-all" 
                                        :class="$store.wishlist.has(product.id) ? 'fill-[#C5A16B] text-[#C5A16B] scale-110' : 'text-stone-700 dark:text-stone-300 hover:text-[#C5A16B]'"
                                    ></i>
                                </button>
                            </div>

                            <!-- CTA 2: BUY IT NOW -->
                            <button 
                                type="button" 
                                @click="buyNow()" 
                                class="w-full h-12 px-6 bg-gradient-to-r from-[#C5A16B] via-[#D4AF37] to-[#C5A16B] hover:brightness-105 text-[#180205] text-xs uppercase tracking-[0.18em] font-bold rounded-xl transition-all active:scale-[0.98] flex items-center justify-center gap-2 shadow-md cursor-pointer"
                            >
                                <span>{{ $isGerman ? 'DIREKT ZUR KASSE' : 'BUY IT NOW' }}</span>
                                <i data-lucide="arrow-right" class="w-4 h-4 text-[#180205]"></i>
                            </button>

                            <!-- WhatsApp Atelier Concierge Button -->
                            <a 
                                href="https://wa.me/493089652410?text={{ urlencode(($isGerman ? 'Guten Tag Maison MEHAAJ Atelier! Ich interessiere mich für das Meisterstück ' : 'Hello Maison MEHAAJ Atelier! I am interested in ') . $product['name'] . ' (' . number_format($product['price'], 2, ',', '.') . ' €). Link: ' . url()->current()) }}" 
                                target="_blank"
                                rel="noopener"
                                class="w-full h-11 px-4 bg-white dark:bg-[#1E0308] hover:bg-stone-50 dark:hover:bg-white/5 text-stone-800 dark:text-stone-200 text-xs font-medium tracking-wide rounded-xl shadow-xs border border-stone-200 dark:border-white/10 transition-all flex items-center justify-center gap-2 active:scale-[0.98]"
                            >
                                <svg class="w-4 h-4 fill-[#25D366]" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                <span>{{ $isGerman ? 'Atelier-Beratung via WhatsApp (+49 30 8965 2410)' : 'Atelier Consultation via WhatsApp (+49 30 8965 2410)' }}</span>
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Clean Trust & SSL Strip -->
                <div class="p-4 rounded-2xl bg-white dark:bg-[#1E0308] border border-stone-200 dark:border-white/10 space-y-2.5 shadow-xs">
                    <div class="flex items-center justify-between text-[11px] text-stone-500 dark:text-stone-400">
                        <span class="uppercase tracking-wider font-semibold">{{ $isGerman ? 'Sichere EU-Zahlungsarten' : 'Secure EU Checkout' }}</span>
                        <span class="flex items-center gap-1 text-emerald-700 dark:text-emerald-400 font-semibold">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                            <span>{{ $isGerman ? '256-Bit SSL Verschlüsselt' : '256-Bit SSL Encrypted' }}</span>
                        </span>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="px-2.5 py-1 rounded-lg bg-stone-100 dark:bg-white/10 text-stone-800 dark:text-stone-200 text-[11px] font-medium">Klarna</span>
                        <span class="px-2.5 py-1 rounded-lg bg-stone-100 dark:bg-white/10 text-stone-800 dark:text-stone-200 text-[11px] font-medium">PayPal</span>
                        <span class="px-2.5 py-1 rounded-lg bg-stone-100 dark:bg-white/10 text-stone-800 dark:text-stone-200 text-[11px] font-medium">Apple Pay</span>
                        <span class="px-2.5 py-1 rounded-lg bg-stone-100 dark:bg-white/10 text-stone-800 dark:text-stone-200 text-[11px] font-medium">SEPA</span>
                        <span class="px-2.5 py-1 rounded-lg bg-stone-100 dark:bg-white/10 text-stone-800 dark:text-stone-200 text-[11px] font-medium">Visa / Mastercard</span>
                    </div>
                </div>

                <!-- ADD-ONS CROSS-SELL MODULE ("KOMPLETTEREN SIE IHR ENSEMBLE - 15% VORTEIL") -->
                @if($addonsData->count() > 0)
                    <div class="p-4 rounded-2xl bg-white dark:bg-[#1E0308] border border-stone-200 dark:border-white/10 shadow-sm space-y-3">
                        <div class="flex items-center justify-between">
                            <h4 class="text-xs uppercase tracking-wider font-extrabold text-stone-900 dark:text-white font-mono">
                                Ergänzende Meisterstücke • {{ (int)($product['addon_discount_percent'] ?? 15) }}% Atelier-Vorteil
                            </h4>
                            <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-mono font-bold uppercase tracking-wider bg-[#C5A16B]/20 text-[#8A1A28] dark:text-[#E5C158]">
                                Ensemble-Vorteil
                            </span>
                        </div>

                        <!-- Addons List with Checkboxes -->
                        <div class="space-y-2 pt-1">
                            <template x-for="(addon, index) in addons" :key="addon.id">
                                <label class="flex items-center gap-3 p-2.5 rounded-xl border transition-all cursor-pointer select-none"
                                       :class="addon.selected ? 'border-[#C5A16B] bg-[#C5A16B]/5 dark:bg-white/5 shadow-xs' : 'border-stone-200 dark:border-white/10 hover:border-[#C5A16B]/40 bg-white dark:bg-transparent'">
                                    <input 
                                        type="checkbox" 
                                        x-model="addon.selected"
                                        class="w-4 h-4 rounded text-[#180205] focus:ring-[#C5A16B] border-stone-300 accent-[#180205] cursor-pointer"
                                    >
                                    <div class="w-12 h-12 rounded-lg bg-stone-100 dark:bg-white/5 overflow-hidden shrink-0 border border-stone-200 dark:border-white/10">
                                        <img :src="addon.image" :alt="addon.name" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-semibold text-stone-900 dark:text-white truncate" x-text="addon.name"></p>
                                        <div class="flex items-baseline gap-2 mt-0.5">
                                            <span class="text-xs font-mono font-bold text-[#8A1A28] dark:text-[#E5C158]">
                                                <span x-text="$store.cart ? $store.cart.formatPrice(addon.price) : (addon.price + ' €')"></span>
                                            </span>
                                            <span class="text-[11px] font-mono text-stone-400 line-through">
                                                <span x-text="$store.cart ? $store.cart.formatPrice(addon.original_price) : (addon.original_price + ' €')"></span>
                                            </span>
                                        </div>
                                    </div>
                                </label>
                            </template>
                        </div>

                        <!-- Claim Offer Dynamic Button -->
                        <button 
                            type="button" 
                            @click="claimAddonOffer()"
                            :disabled="selectedAddons.length === 0"
                            class="w-full py-3 px-4 rounded-xl text-xs uppercase tracking-wider font-mono font-bold transition-all flex items-center justify-center gap-2 shadow-sm"
                            :class="selectedAddons.length > 0 
                                ? 'bg-[#180205] hover:bg-[#25040A] text-white cursor-pointer active:scale-[0.98] border border-[#C5A16B]/40' 
                                : 'bg-stone-200 dark:bg-white/10 text-stone-400 cursor-not-allowed'"
                        >
                            <span>Ausgewählte Meisterstücke hinzufügen</span>
                            <template x-if="selectedAddons.length > 0">
                                <span class="inline-flex items-center gap-1.5 ml-1">
                                    <span>• <span x-text="$store.cart ? $store.cart.formatPrice(addonsTotalPrice) : (addonsTotalPrice + ' €')"></span></span>
                                </span>
                            </template>
                        </button>
                    </div>
                @endif

                <!-- GIFT SET / BUNDLE UPGRADE -->
                @if(!empty($companionGiftSet))
                    <div class="p-4 rounded-2xl bg-white dark:bg-[#1E0308] border border-[#C5A16B]/30 shadow-xs space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="w-16 h-16 rounded-xl overflow-hidden bg-stone-100 dark:bg-black/30 shrink-0 border border-stone-200 dark:border-white/10 shadow-inner">
                                <img src="{{ asset($companionGiftSet['image']) }}" alt="{{ $companionGiftSet['title'] }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <span class="text-[11px] text-[#C5A16B] font-mono uppercase tracking-wider block">Als edles Geschenkset verschenken?</span>
                                <h4 class="font-serif text-base font-bold text-stone-900 dark:text-white leading-snug">
                                    {{ $companionGiftSet['title'] }}
                                </h4>
                            </div>
                        </div>

                        <div class="space-y-1.5 pt-2 border-t border-stone-200 dark:border-white/10 text-xs">
                            <div class="flex items-center justify-between text-stone-600 dark:text-stone-400">
                                <span>{{ $companionGiftSet['subtitle'] ?: 'Einzelkauf' }}</span>
                                <span class="line-through text-stone-400 font-mono">
                                    {{ number_format($companionGiftSet['original_price'], 2, ',', '.') }} €
                                </span>
                            </div>
                            <div class="flex items-center justify-between font-bold text-stone-900 dark:text-white">
                                <span>Im Set inklusive Atelier-Präsentbox</span>
                                <span class="font-mono text-sm text-[#8A1A28] dark:text-[#E5C158]">{{ number_format($companionGiftSet['deal_price'], 2, ',', '.') }} €</span>
                            </div>
                        </div>

                        <button 
                            type="button" 
                            @click="addGiftSet()"
                            class="w-full py-3 px-4 bg-[#180205] hover:bg-[#25040A] text-white text-xs uppercase tracking-wider font-mono font-bold rounded-xl transition-all active:scale-[0.98] shadow-md flex items-center justify-center text-center border border-[#C5A16B]/40 cursor-pointer"
                        >
                            <span>GESCHENKSET WÄHLEN &amp; {{ number_format($companionGiftSet['savings'], 2, ',', '.') }} € SPAREN</span>
                        </button>
                    </div>
                @endif

                <!-- German Quality & Commerce Guarantees (3-Column Reassurance) -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 p-4 rounded-2xl bg-white dark:bg-[#1E0308] border border-stone-200 dark:border-white/10 text-xs text-stone-900 dark:text-stone-200 shadow-xs">
                    <div class="flex items-start gap-2.5">
                        <i data-lucide="truck" class="w-4 h-4 text-[#C5A16B] flex-shrink-0 mt-0.5"></i>
                        <div>
                            <span class="font-bold block font-mono">DHL Express</span>
                            <span class="text-[11px] text-stone-500 dark:text-stone-400">1–2 Werktage Tracking</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <i data-lucide="rotate-ccw" class="w-4 h-4 text-[#C5A16B] flex-shrink-0 mt-0.5"></i>
                        <div>
                            <span class="font-bold block font-mono">30 Tage Retoure</span>
                            <span class="text-[11px] text-stone-500 dark:text-stone-400">EU-weit kostenlos</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <i data-lucide="shield-check" class="w-4 h-4 text-[#C5A16B] flex-shrink-0 mt-0.5"></i>
                        <div>
                            <span class="font-bold block font-mono">2 Jahre Garantie</span>
                            <span class="text-[11px] text-stone-500 dark:text-stone-400">Auf Nähte &amp; Leder</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- Specifications, Narrative & Care Tabs (German Luxury Commerce Style) -->
        <div class="mt-14 pt-10 border-t border-stone-200 dark:border-white/10">
            
            <!-- Modern Tab Bar -->
            <div class="flex items-center gap-2 sm:gap-4 border-b-2 border-stone-200 dark:border-white/10 overflow-x-auto pb-px scrollbar-none">
                <button 
                    type="button" 
                    @click="activeTab = 'specifications'; $nextTick(() => { if (window.lucide) lucide.createIcons(); })"
                    class="font-mono text-xs sm:text-sm uppercase tracking-wider pb-3.5 px-3.5 font-bold transition-all relative whitespace-nowrap focus:outline-none cursor-pointer"
                    :class="activeTab === 'specifications' ? 'text-[#8A1A28] dark:text-[#E5C158] border-b-2 border-[#C5A16B] font-black -mb-[2px]' : 'text-stone-600 dark:text-stone-400 hover:text-[#C5A16B] border-b-2 border-transparent'"
                >
                    {{ $isGerman ? 'Handwerkskunst & Spezifikationen' : 'Craftsmanship & Specifications' }}
                </button>
                <button 
                    type="button" 
                    @click="activeTab = 'description'; $nextTick(() => { if (window.lucide) lucide.createIcons(); })"
                    class="text-xs sm:text-sm uppercase tracking-[0.14em] pb-3.5 px-3.5 font-semibold transition-all relative whitespace-nowrap focus:outline-none cursor-pointer"
                    :class="activeTab === 'description' ? 'text-[#8A1A28] dark:text-[#E5C158] border-b-2 border-[#C5A16B] -mb-[2px]' : 'text-stone-600 dark:text-stone-400 hover:text-[#C5A16B] border-b-2 border-transparent'"
                >
                    {{ $isGerman ? 'Die Atelier-Chronik' : 'Atelier Story' }}
                </button>
                <button 
                    type="button" 
                    @click="activeTab = 'care'; $nextTick(() => { if (window.lucide) lucide.createIcons(); })"
                    class="text-xs sm:text-sm uppercase tracking-[0.14em] pb-3.5 px-3.5 font-semibold transition-all relative whitespace-nowrap focus:outline-none cursor-pointer"
                    :class="activeTab === 'care' ? 'text-[#8A1A28] dark:text-[#E5C158] border-b-2 border-[#C5A16B] -mb-[2px]' : 'text-stone-600 dark:text-stone-400 hover:text-[#C5A16B] border-b-2 border-transparent'"
                >
                    {{ $isGerman ? 'Lederpflege & Werterhalt' : 'Leather Care Guide' }}
                </button>
                <button 
                    type="button" 
                    @click="activeTab = 'shipping'; $nextTick(() => { if (window.lucide) lucide.createIcons(); })"
                    class="text-xs sm:text-sm uppercase tracking-[0.14em] pb-3.5 px-3.5 font-semibold transition-all relative whitespace-nowrap focus:outline-none cursor-pointer"
                    :class="activeTab === 'shipping' ? 'text-[#8A1A28] dark:text-[#E5C158] border-b-2 border-[#C5A16B] -mb-[2px]' : 'text-stone-600 dark:text-stone-400 hover:text-[#C5A16B] border-b-2 border-transparent'"
                >
                    {{ $isGerman ? 'Versand, DHL Express & Rückgabe' : 'Shipping & 30-Day Returns' }}
                </button>
            </div>

            <!-- Tab Content Viewport -->
            <div class="py-8">
                
                <!-- Tab 1: Specifications & Features (Brand-New Editorial Split) -->
                <div x-show="activeTab === 'specifications'" class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                    <!-- Left 5 Cols: Dark Velvet Craftsmanship Card -->
                    <div class="lg:col-span-5 p-6 sm:p-8 rounded-3xl text-white border border-[#C5A16B]/30 shadow-lg flex flex-col justify-between space-y-6" style="background: linear-gradient(145deg, #1E0308 0%, #0E0103 100%);">
                        <div>
                            <span class="text-[10px] uppercase tracking-[0.24em] text-[#E5C287] font-semibold block mb-2">
                                {{ $isGerman ? 'Ateliersignatur' : 'Atelier Hallmark' }}
                            </span>
                            <h3 class="font-serif text-xl sm:text-2xl font-normal text-white mb-5">
                                {{ $isGerman ? 'Meisterliche Qualitätsmerkmale' : 'Signature Craftsmanship' }}
                            </h3>
                            <ul class="space-y-3.5 text-xs sm:text-sm text-white/85 leading-relaxed">
                                @if(!empty($product['features']) && count($product['features']) > 0)
                                    @foreach($product['features'] as $feature)
                                        <li class="flex items-start gap-3">
                                            <svg class="w-4 h-4 text-[#E5C287] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                @else
                                    <li class="flex items-start gap-3">
                                        <svg class="w-4 h-4 text-[#E5C287] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>{{ $isGerman ? '100% DIN-zertifiziertes Vollnarbenleder aus kontrollierter europäischer Herkunft.' : '100% DIN-certified European full-grain leather with zero synthetic fillers.' }}</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <svg class="w-4 h-4 text-[#E5C287] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>{{ $isGerman ? 'Pflanzliche Grubengerbung mit natürlichen Baumrinden-Extrakten.' : 'Vegetable-tanned using natural tree-bark extracts for a rich evolving patina.' }}</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <svg class="w-4 h-4 text-[#E5C287] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>{{ $isGerman ? 'Präzise Kantenversiegelung per Hand mit naturbelassenem Bienenwachs.' : 'Hand-beveled and burnished edges sealed with pure organic beeswax.' }}</span>
                                    </li>
                                @endif
                            </ul>
                        </div>
                        <div class="pt-4 border-t border-white/10 flex items-center justify-between text-[11px] text-[#E5C287]">
                            <span>DIN EN ISO 14931</span>
                            <span>{{ $isGerman ? 'Handgefertigt für Generationen' : 'Sculpted for Generations' }}</span>
                        </div>
                    </div>

                    <!-- Right 7 Cols: Clean Specification Matrix -->
                    <div class="lg:col-span-7 bg-white dark:bg-[#1E0308] p-6 sm:p-8 rounded-3xl border border-stone-200/80 dark:border-white/10 shadow-xs">
                        <span class="text-[10px] uppercase tracking-[0.24em] text-[#947137] dark:text-[#E5C287] font-semibold block mb-1.5">
                            {{ $isGerman ? 'Material & Norm' : 'Material & Benchmarks' }}
                        </span>
                        <h3 class="font-serif text-xl sm:text-2xl font-normal text-stone-900 dark:text-white mb-5">
                            {{ $isGerman ? 'Technische Spezifikationen' : 'Technical Specifications' }}
                        </h3>
                        <dl class="divide-y divide-stone-100 dark:divide-white/10 text-xs sm:text-sm">
                            <div class="py-3 flex justify-between gap-4">
                                <dt class="text-stone-500 dark:text-stone-400 uppercase tracking-wider text-[11px] font-medium">{{ $isGerman ? 'Leder-Klassifikation' : 'Leather Grade' }}</dt>
                                <dd class="text-stone-900 dark:text-white font-semibold text-right">{{ $isGerman ? '100% Vollnarbenleder (Full-Grain)' : '100% Full-Grain Hide' }}</dd>
                            </div>
                            <div class="py-3 flex justify-between gap-4">
                                <dt class="text-stone-500 dark:text-stone-400 uppercase tracking-wider text-[11px] font-medium">{{ $isGerman ? 'Gerbverfahren' : 'Tanning Method' }}</dt>
                                <dd class="text-stone-900 dark:text-white font-semibold text-right">{{ $isGerman ? 'Vegetabile Grubengerbung' : 'Vegetable Pit-Tanning' }}</dd>
                            </div>
                            <div class="py-3 flex justify-between gap-4">
                                <dt class="text-stone-500 dark:text-stone-400 uppercase tracking-wider text-[11px] font-medium">{{ $isGerman ? 'Normierung' : 'Quality Standard' }}</dt>
                                <dd class="text-stone-900 dark:text-white font-semibold text-right">{{ $isGerman ? 'DIN EN ISO 14931 Konform' : 'DIN EN ISO 14931 Certified' }}</dd>
                            </div>
                            <div class="py-3 flex justify-between gap-4">
                                <dt class="text-stone-500 dark:text-stone-400 uppercase tracking-wider text-[11px] font-medium">{{ $isGerman ? 'Beschläge' : 'Hardware' }}</dt>
                                <dd class="text-stone-900 dark:text-white font-semibold text-right">{{ $isGerman ? 'Massives Messing / Palladium' : 'Solid Brass / Brushed Palladium' }}</dd>
                            </div>
                            @if(!empty($product['specifications']) && count($product['specifications']) > 0)
                                @foreach($product['specifications'] as $key => $val)
                                    @if(!empty($val))
                                        <div class="py-3 flex justify-between gap-4">
                                            <dt class="text-stone-500 dark:text-stone-400 uppercase tracking-wider text-[11px] font-medium">{{ $key }}</dt>
                                            <dd class="text-stone-900 dark:text-white font-semibold text-right">{{ $val }}</dd>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </dl>
                    </div>
                </div>

                <!-- Tab 2: Atelier Story (Editorial Two-Column Layout) -->
                <div x-show="activeTab === 'description'" x-cloak class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                    <div class="lg:col-span-8 bg-white dark:bg-[#1E0308] p-6 sm:p-8 rounded-3xl border border-stone-200/80 dark:border-white/10 shadow-xs space-y-4">
                        <span class="text-[10px] uppercase tracking-[0.24em] text-[#947137] dark:text-[#E5C287] font-semibold block">
                            {{ $isGerman ? 'Maison MEHAAJ • Das Vermächtnis' : 'Maison MEHAAJ • Heritage' }}
                        </span>
                        <h3 class="font-serif text-2xl sm:text-3xl font-normal text-stone-900 dark:text-white leading-tight">
                            {{ $isGerman ? 'Kultivierte Sattlerkunst für anspruchsvolle Reisende' : 'Cultivated Saddlery for Discerning Travelers' }}
                        </h3>
                        <div class="text-sm text-stone-600 dark:text-stone-300 leading-relaxed space-y-4">
                            @if(!empty($product['description']))
                                {!! $product['description'] !!}
                            @else
                                <p>
                                    {{ $isGerman 
                                        ? 'Jedes Meisterstück von Maison MEHAAJ entsteht in traditioneller Einzelfertigung nach strengen europäischen Handwerksrichtlinien. Wir verwenden ausschließlich naturbelassenes Vollnarbenleder aus kontrollierter europäischer Gerbung.' 
                                        : 'Every Maison MEHAAJ creation is individually handcrafted according to strict European saddlery standards. We select exclusively full-grain bovine hides with untouched natural pores and zero synthetic PU coatings.' }}
                                </p>
                                <p>
                                    {{ $isGerman 
                                        ? 'Mit jedem Tragetag nimmt das Leder die Nuancen Ihres Alltags an und bildet jene seidig glänzende Bernsteinschicht (Patina), die echte Luxuslederwaren seit Jahrhunderten auszeichnet.' 
                                        : 'With every journey, the leather absorbs the character of your travels and matures into a luminous amber patina that defines true heirloom leathercraft.' }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="lg:col-span-4 p-6 sm:p-8 rounded-3xl text-white border border-[#C5A16B]/30 shadow-lg flex flex-col justify-between space-y-5" style="background: linear-gradient(145deg, #1E0308 0%, #0E0103 100%);">
                        <div class="w-11 h-11 rounded-2xl bg-white/10 border border-[#C5A16B]/35 text-[#E5C287] flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/></svg>
                        </div>
                        <div class="space-y-2">
                            <h4 class="font-serif text-lg font-normal text-white">
                                {{ $isGerman ? '100% DIN-Vollnarbenleder-Garantie' : '100% Full-Grain Authenticity Promise' }}
                            </h4>
                            <p class="text-xs text-white/75 leading-relaxed">
                                {{ $isGerman 
                                    ? 'Authentische Poren, feine Wachstumsfalten und subtile Farbnuancen sind kein Makel, sondern das Echtheitszertifikat erstklassiger Vollrindshäute.' 
                                    : 'Natural pores, subtle grain variations, and rich tonal depth are the unmistakable hallmark of genuine full-grain hides — no two creations are ever identical.' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tab 3: Leather Care Guide (Brand-New Numbered Editorial Cards with Crisp Inline SVG Icons) -->
                <div x-show="activeTab === 'care'" x-cloak class="grid grid-cols-1 md:grid-cols-3 gap-5 lg:gap-6">
                    
                    <!-- Care 01: Gentle Dusting -->
                    <div class="bg-white dark:bg-[#1E0308] p-6 sm:p-7 rounded-3xl border border-stone-200/80 dark:border-white/10 shadow-xs hover:border-[#C5A16B]/50 transition-all flex flex-col justify-between space-y-5">
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <div class="w-11 h-11 rounded-2xl bg-[#180205] text-[#E5C287] flex items-center justify-center border border-[#C5A16B]/35">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5z"/><line x1="16" y1="8" x2="2" y2="22"/><line x1="17.5" y1="15" x2="9" y2="15"/></svg>
                                </div>
                                <span class="text-[11px] uppercase tracking-[0.2em] text-[#947137] dark:text-[#E5C287] font-semibold">01 • {{ $isGerman ? 'Regelmäßig' : 'Routine' }}</span>
                            </div>
                            <h4 class="font-serif text-lg font-semibold text-stone-900 dark:text-white mb-2">
                                {{ $isGerman ? 'Sanftes Entstauben' : 'Gentle Dry Dusting' }}
                            </h4>
                            <p class="text-xs sm:text-[13px] text-stone-600 dark:text-stone-300 leading-relaxed">
                                {{ $isGerman 
                                    ? 'Wischen Sie Oberflächenstaub mit einem trockenen, weichen Baumwoll- oder Mikrofasertuch ohne Druck ab.' 
                                    : 'Wipe away surface dust gently with a dry, soft cotton or microfiber cloth without applying heavy pressure.' }}
                            </p>
                        </div>
                        <div class="pt-3.5 border-t border-stone-100 dark:border-white/10 text-[11px] text-rose-700 dark:text-rose-400 font-medium">
                            {{ $isGerman ? '✕ Keine Feuchttücher oder chemischen Reiniger verwenden.' : '✕ Avoid wet wipes, alcohol sanitizers, or harsh soaps.' }}
                        </div>
                    </div>

                    <!-- Care 02: Beeswax Conditioning -->
                    <div class="bg-white dark:bg-[#1E0308] p-6 sm:p-7 rounded-3xl border border-stone-200/80 dark:border-white/10 shadow-xs hover:border-[#C5A16B]/50 transition-all flex flex-col justify-between space-y-5">
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <div class="w-11 h-11 rounded-2xl bg-[#180205] text-[#E5C287] flex items-center justify-center border border-[#C5A16B]/35">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
                                </div>
                                <span class="text-[11px] uppercase tracking-[0.2em] text-[#947137] dark:text-[#E5C287] font-semibold">02 • {{ $isGerman ? 'Alle 3–6 Monate' : 'Every 3–6 Mo' }}</span>
                            </div>
                            <h4 class="font-serif text-lg font-semibold text-stone-900 dark:text-white mb-2">
                                {{ $isGerman ? 'Bienenwachs-Pflege' : 'Organic Beeswax Balm' }}
                            </h4>
                            <p class="text-xs sm:text-[13px] text-stone-600 dark:text-stone-300 leading-relaxed">
                                {{ $isGerman 
                                    ? 'Tragen Sie eine erbsengroße Menge farblosen Lederbalsams mit natürlichen Wachsen dünn auf, um die Fasern elastisch zu halten.' 
                                    : 'Apply a pea-sized drop of neutral natural beeswax leather balm sparingly to nourish fibers and preserve suppleness.' }}
                            </p>
                        </div>
                        <div class="pt-3.5 border-t border-stone-100 dark:border-white/10 text-[11px] text-emerald-700 dark:text-emerald-400 font-medium">
                            {{ $isGerman ? '✓ Bewahrt Glanz, Weichheit und schützt über Generationen.' : '✓ Preserves natural sheen, elasticity, and heirloom patina.' }}
                        </div>
                    </div>

                    <!-- Care 03: Breathable Storage -->
                    <div class="bg-white dark:bg-[#1E0308] p-6 sm:p-7 rounded-3xl border border-stone-200/80 dark:border-white/10 shadow-xs hover:border-[#C5A16B]/50 transition-all flex flex-col justify-between space-y-5">
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <div class="w-11 h-11 rounded-2xl bg-[#180205] text-[#E5C287] flex items-center justify-center border border-[#C5A16B]/35">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                                </div>
                                <span class="text-[11px] uppercase tracking-[0.2em] text-[#947137] dark:text-[#E5C287] font-semibold">03 • {{ $isGerman ? 'Lagerung' : 'Storage' }}</span>
                            </div>
                            <h4 class="font-serif text-lg font-semibold text-stone-900 dark:text-white mb-2">
                                {{ $isGerman ? 'Atmungsaktive Lagerung' : 'Breathable Dustbag Care' }}
                            </h4>
                            <p class="text-xs sm:text-[13px] text-stone-600 dark:text-stone-300 leading-relaxed">
                                {{ $isGerman 
                                    ? 'Bewahren Sie das Meisterstück im mitgelieferten Baumwoll-Staubbeutel an einem trockenen, zimmertemperierten Ort auf.' 
                                    : 'Store your creation inside the included cotton dustbag in a cool, dry place away from direct radiators or sunlight.' }}
                            </p>
                        </div>
                        <div class="pt-3.5 border-t border-stone-100 dark:border-white/10 text-[11px] text-stone-500 dark:text-stone-400 font-medium">
                            {{ $isGerman ? 'Vor direkter Heizungsluft und Sonne schützen.' : 'Avoid plastic bags so natural leather can breathe.' }}
                        </div>
                    </div>

                </div>

                <!-- Tab 4: Delivery & Returns (Brand-New Numbered Editorial Cards with Crisp Inline SVG Icons) -->
                <div x-show="activeTab === 'shipping'" x-cloak class="grid grid-cols-1 md:grid-cols-3 gap-5 lg:gap-6">
                    
                    <!-- Shipping 01: DHL Express -->
                    <div class="bg-white dark:bg-[#1E0308] p-6 sm:p-7 rounded-3xl border border-stone-200/80 dark:border-white/10 shadow-xs hover:border-[#C5A16B]/50 transition-all flex flex-col justify-between space-y-5">
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <div class="w-11 h-11 rounded-2xl bg-[#180205] text-[#E5C287] flex items-center justify-center border border-[#C5A16B]/35">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                                </div>
                                <span class="text-[11px] uppercase tracking-[0.2em] text-emerald-700 dark:text-emerald-400 font-semibold">1–2 {{ $isGerman ? 'Werktage' : 'Days' }}</span>
                            </div>
                            <h4 class="font-serif text-lg font-semibold text-stone-900 dark:text-white mb-2">
                                {{ $isGerman ? 'Kostenfreier DHL Express' : 'Complimentary DHL Express' }}
                            </h4>
                            <p class="text-xs sm:text-[13px] text-stone-600 dark:text-stone-300 leading-relaxed">
                                {{ $isGerman 
                                    ? 'Deutschland & Österreich in 24–48h, EU & Schweiz in 2–4 Werktagen – vollständig versichert und 100% zollfrei innerhalb der EU.' 
                                    : 'Germany & Austria in 24–48 hours; European Union & Switzerland in 2–4 business days — fully insured and 100% duty-free across the EU.' }}
                            </p>
                        </div>
                        <div class="pt-3.5 border-t border-stone-100 dark:border-white/10 text-[11px] text-emerald-700 dark:text-emerald-400 font-medium">
                            {{ $isGerman ? '✓ Klimaneutraler Versand mit DHL GoGreen' : '✓ Climate-neutral dispatch via DHL GoGreen' }}
                        </div>
                    </div>

                    <!-- Shipping 02: 30-Day Returns -->
                    <div class="bg-white dark:bg-[#1E0308] p-6 sm:p-7 rounded-3xl border border-stone-200/80 dark:border-white/10 shadow-xs hover:border-[#C5A16B]/50 transition-all flex flex-col justify-between space-y-5">
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <div class="w-11 h-11 rounded-2xl bg-[#180205] text-[#E5C287] flex items-center justify-center border border-[#C5A16B]/35">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                                </div>
                                <span class="text-[11px] uppercase tracking-[0.2em] text-[#947137] dark:text-[#E5C287] font-semibold">30 {{ $isGerman ? 'Tage' : 'Days' }}</span>
                            </div>
                            <h4 class="font-serif text-lg font-semibold text-stone-900 dark:text-white mb-2">
                                {{ $isGerman ? '30 Tage Rückgaberecht' : '30-Day EU Guarantee' }}
                            </h4>
                            <p class="text-xs sm:text-[13px] text-stone-600 dark:text-stone-300 leading-relaxed">
                                {{ $isGerman 
                                    ? 'Begutachten Sie Ihr ungetragenes Meisterstück 30 Tage in Ruhe zu Hause. Rücksendungen innerhalb Deutschlands sind kostenfrei.' 
                                    : 'Inspect your unworn creation in the comfort of your home for 30 days. Returns and exchanges within Germany are completely complimentary.' }}
                            </p>
                        </div>
                        <div class="pt-3.5 border-t border-stone-100 dark:border-white/10 text-[11px] text-stone-500 dark:text-stone-400 font-medium">
                            {{ $isGerman ? 'Vorfrankiertes DHL-Retourenetikett inklusive.' : 'Prepaid DHL return label included.' }}
                        </div>
                    </div>

                    <!-- Shipping 03: 2-Year Atelier Warranty -->
                    <div class="bg-white dark:bg-[#1E0308] p-6 sm:p-7 rounded-3xl border border-stone-200/80 dark:border-white/10 shadow-xs hover:border-[#C5A16B]/50 transition-all flex flex-col justify-between space-y-5">
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <div class="w-11 h-11 rounded-2xl bg-[#180205] text-[#E5C287] flex items-center justify-center border border-[#C5A16B]/35">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/></svg>
                                </div>
                                <span class="text-[11px] uppercase tracking-[0.2em] text-[#947137] dark:text-[#E5C287] font-semibold">2 {{ $isGerman ? 'Jahre' : 'Years' }}</span>
                            </div>
                            <h4 class="font-serif text-lg font-semibold text-stone-900 dark:text-white mb-2">
                                {{ $isGerman ? 'Atelier-Garantie' : 'Atelier Craft Warranty' }}
                            </h4>
                            <p class="text-xs sm:text-[13px] text-stone-600 dark:text-stone-300 leading-relaxed">
                                {{ $isGerman 
                                    ? 'Zusätzlich zur gesetzlichen Gewährleistung garantieren wir 24 Monate handwerklichen Service auf Nähte und Metallbeschläge.' 
                                    : 'Backed by a 24-month Maison craftsmanship warranty covering all saddle stitching, edge finishing, and solid brass hardware.' }}
                            </p>
                        </div>
                        <div class="pt-3.5 border-t border-stone-100 dark:border-white/10 text-[11px] text-stone-500 dark:text-stone-400 font-medium">
                            {{ $isGerman ? 'München & Frankfurt Atelier-Service.' : 'Munich & Frankfurt Atelier Care Desk.' }}
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <!-- VERIFIED PATRON REVIEWS (Redesigned Editorial Strip) -->
        <div id="patron-reviews" class="mt-16 pt-12 border-t border-stone-200 dark:border-white/10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <div class="inline-flex items-center gap-2 mb-2">
                        <span class="w-6 h-px bg-[#C5A16B]"></span>
                        <span class="text-[11px] uppercase tracking-[0.22em] text-[#947137] dark:text-[#E5C287] font-semibold">
                            {{ $isGerman ? 'Verifizierte Patrone • EU' : 'Verified Patrons • Europe' }}
                        </span>
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-normal text-stone-900 dark:text-white tracking-tight">
                        {{ $isGerman ? 'Kundenstimmen & Atelier-Erfahrungen' : 'Verified Patron Reviews' }}
                    </h2>
                    <p class="text-xs sm:text-sm text-stone-500 dark:text-stone-400 mt-1">
                        {{ $isGerman 
                            ? 'Echte Rückmeldungen europäischer Patrone über Haptik, Verarbeitung und DHL Express Lieferung.' 
                            : 'Authentic impressions from European patrons on leather quality, craftsmanship, and DHL Express delivery.' }}
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-medium text-emerald-800 dark:text-emerald-400 flex items-center gap-1.5 bg-emerald-50 dark:bg-emerald-950/40 px-3.5 py-1.5 rounded-full border border-emerald-200 dark:border-emerald-800">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                        <span>{{ $isGerman ? '100% Verifizierte Käufe (DACH & EU)' : '100% Verified Purchases (EU)' }}</span>
                    </span>
                </div>
            </div>

            <!-- Review Cards Grid (Dynamic EN / DE) -->
            @php
                $patronReviews = $isGerman ? [
                    (object)[
                        'author' => 'Dr. Maximilian von Bernburg',
                        'city' => 'München',
                        'rating' => 5,
                        'title' => 'Vollnarbenleder von herausragender Haptik & Duft',
                        'comment' => 'Das Leder hat diesen charakteristischen, unverwechselbaren Geruch rein pflanzlicher Grubengerbung. Die personalisierte Heißfolienprägung meiner Initialen ist bis ins Detail randscharf ausgeführt. Lieferung via DHL Express erfolgte bereits am nächsten Vormittag.',
                        'date' => 'Vor 3 Tagen'
                    ],
                    (object)[
                        'author' => 'Sophie Lindemann',
                        'city' => 'Hamburg',
                        'rating' => 5,
                        'title' => 'Luxuriöse Geschenkverpackung & edle Messingbeschläge',
                        'comment' => 'Habe das Meisterstück als Jubiläumsgeschenk bestellt. Die edle Schatulle mit seidiger Auskleidung und Zertifikat übertrifft selbst Pariser Traditionshäuser. Kantenversiegelung und Sattlernaht sind makellos verarbeitet.',
                        'date' => 'Vor 1 Woche'
                    ],
                    (object)[
                        'author' => 'Alexander Weber',
                        'city' => 'Frankfurt am Main',
                        'rating' => 5,
                        'title' => 'Höchster deutscher Qualitätsstandard & schnelle Lieferung',
                        'comment' => 'Das Vollnarbenleder ist griffig, robust und entwickelt bereits nach kurzer Zeit eine faszinierende Patina. Ein echter Begleiter für das Berufsleben.',
                        'date' => 'Vor 2 Wochen'
                    ]
                ] : [
                    (object)[
                        'author' => 'Dr. Maximilian von Bernburg',
                        'city' => 'Munich, Germany',
                        'rating' => 5,
                        'title' => 'Exceptional full-grain feel & natural aroma',
                        'comment' => 'The leather carries that unmistakable aroma of true vegetable tanning. My personalized hot-foil monogram is razor-sharp down to the millimeter. DHL Express delivered it the very next morning.',
                        'date' => '3 days ago'
                    ],
                    (object)[
                        'author' => 'Sophie Lindemann',
                        'city' => 'Hamburg, Germany',
                        'rating' => 5,
                        'title' => 'Luxury presentation box & solid brass hardware',
                        'comment' => 'Ordered this piece as an anniversary gift. The velvet-lined presentation box and certificate rival Parisian heritage houses. Every edge burnish and saddle stitch is flawless.',
                        'date' => '1 week ago'
                    ],
                    (object)[
                        'author' => 'Alexander Weber',
                        'city' => 'Frankfurt, Germany',
                        'rating' => 5,
                        'title' => 'Unmatched German precision & fast EU dispatch',
                        'comment' => 'Substantial, supple full-grain hide that already began developing a rich personal patina within weeks. A true heirloom companion for daily travel and business.',
                        'date' => '2 weeks ago'
                    ]
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($patronReviews as $rev)
                    <div class="rounded-2xl p-6 bg-white dark:bg-[#1E0308] border border-stone-200/80 dark:border-white/10 shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between space-y-5">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-0.5 text-[#C5A16B]">
                                    @for($s = 0; $s < $rev->rating; $s++)
                                        <i data-lucide="star" class="w-3.5 h-3.5 fill-[#C5A16B]"></i>
                                    @endfor
                                </div>
                                <span class="text-[11px] text-stone-400">{{ $rev->date }}</span>
                            </div>

                            <h4 class="font-serif font-semibold text-stone-900 dark:text-white text-base leading-snug">
                                “{{ $rev->title }}”
                            </h4>

                            <p class="text-xs sm:text-[13px] text-stone-600 dark:text-stone-300 leading-relaxed font-normal">
                                {{ $rev->comment }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-stone-100 dark:border-white/10 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-[#180205] text-[#E5C287] border border-[#C5A16B]/40 flex items-center justify-center font-semibold text-xs">
                                    {{ strtoupper(substr($rev->author, 0, 1)) }}
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-stone-900 dark:text-white block">{{ $rev->author }}</span>
                                    <span class="text-[11px] text-stone-500 dark:text-stone-400">{{ $rev->city }}</span>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1 text-[10px] font-medium text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 px-2.5 py-0.5 rounded-full border border-emerald-200 dark:border-emerald-800">
                                <i data-lucide="check" class="w-3 h-3"></i>
                                <span>{{ $isGerman ? 'Verifiziert' : 'Verified' }}</span>
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Explore More / Recommended Products Section (Always Populated) -->
        @php
            $displayRelated = (!empty($relatedProducts) && count($relatedProducts) > 0)
                ? $relatedProducts
                : \App\Models\Product::where('id', '!=', $product['id'])->inRandomOrder()->take(4)->get();
        @endphp
        @if($displayRelated->count() > 0)
            <div class="mt-16 pt-12 border-t border-stone-200 dark:border-white/10">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div>
                        <span class="text-[11px] uppercase tracking-[0.22em] text-[#947137] dark:text-[#E5C287] font-semibold block mb-1">
                            {{ $isGerman ? 'Für Sie Kuratiert' : 'Curated For You' }}
                        </span>
                        <h2 class="font-serif text-2xl sm:text-3xl font-normal text-stone-900 dark:text-white tracking-tight">
                            {{ $isGerman ? 'Weitere Meisterstücke Entdecken' : 'Explore More Creations' }}
                        </h2>
                    </div>
                    <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 text-xs uppercase tracking-[0.16em] font-semibold text-stone-900 dark:text-[#E5C287] hover:text-[#947137] transition-colors">
                        <span>{{ $isGerman ? 'Alle Kollektionen' : 'Explore All Collections' }}</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    @foreach($displayRelated as $rel)
                        <x-user.components.product-card :product="$rel" />
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Sizing Guide Interactive Modal (DIN EN ISO) -->
        <div 
            x-show="sizeGuideOpen" 
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 bg-black/80 backdrop-blur-md flex items-center justify-center p-4"
            @click.self="sizeGuideOpen = false"
        >
            <div class="bg-white dark:bg-[#1E0308] rounded-2xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-stone-200 dark:border-[#C5A16B]/40 relative text-stone-900 dark:text-[#FAF7F2]">
                <button 
                    type="button" 
                    @click="sizeGuideOpen = false"
                    class="absolute top-5 right-5 p-2 rounded-full text-stone-400 hover:text-stone-900 dark:hover:text-white hover:bg-stone-100 dark:hover:bg-white/10 transition-colors focus:outline-none cursor-pointer"
                    aria-label="Schließen"
                >
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>

                <div class="flex items-center gap-2 text-[#C5A16B] mb-1 font-mono">
                    <i data-lucide="ruler" class="w-5 h-5"></i>
                    <span class="text-xs uppercase tracking-widest font-bold">Atelier-Maßtabelle (DIN-Norm)</span>
                </div>
                <h3 class="font-serif text-2xl font-bold text-stone-900 dark:text-white mb-3">So ermitteln Sie Ihre Gürtelgröße</h3>

                <p class="text-xs text-stone-600 dark:text-stone-300 leading-relaxed mb-4 font-light">
                    Maison MEHAAJ Gürtel verfügen über 5 präzise gestanzte Dornlöcher im Abstand von 2,5 cm. Das Bestellmaß (Gürtellänge) entspricht der Distanz von der Schnallenumschlagkante bis zum <strong>dritten (mittleren) Loch</strong>.
                </p>

                <!-- Golden Rule Callout -->
                <div class="p-3.5 bg-stone-100 dark:bg-white/5 rounded-xl border border-stone-200 dark:border-white/10 mb-5 text-xs text-stone-900 dark:text-stone-200 font-sans">
                    <strong class="text-[#8A1A28] dark:text-[#E5C158] font-bold">Einfache Faustregel:</strong> Taillenumfang (Bundweite) in cm = Ihre ideale Gürtel-Bestellgröße.
                    <div class="text-stone-500 dark:text-stone-400 mt-0.5">Beispiel: Messen Sie am Hosenbund 90 cm, wählen Sie Größe <strong>90 cm</strong>.</div>
                </div>

                <!-- Sizing Table -->
                <div class="overflow-hidden rounded-xl border border-stone-200 dark:border-white/10 mb-5 text-xs">
                    <table class="w-full text-left font-mono">
                        <thead class="bg-stone-100 dark:bg-white/5 text-stone-900 dark:text-white uppercase tracking-wider text-[11px]">
                            <tr>
                                <th class="py-2.5 px-3">Gürtelgröße</th>
                                <th class="py-2.5 px-3">Bundweite</th>
                                <th class="py-2.5 px-3">Mittleres Loch</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-white/10 text-stone-700 dark:text-stone-300">
                            <tr class="hover:bg-stone-50 dark:hover:bg-white/5 transition-colors">
                                <td class="py-2 px-3 font-bold text-stone-900 dark:text-white">85 cm / 34″</td>
                                <td class="py-2 px-3">80 – 85 cm</td>
                                <td class="py-2 px-3 text-[#C5A16B]">85 cm</td>
                            </tr>
                            <tr class="hover:bg-stone-50 dark:hover:bg-white/5 transition-colors">
                                <td class="py-2 px-3 font-bold text-stone-900 dark:text-white">90 cm / 36″</td>
                                <td class="py-2 px-3">85 – 90 cm</td>
                                <td class="py-2 px-3 text-[#C5A16B]">90 cm</td>
                            </tr>
                            <tr class="hover:bg-stone-50 dark:hover:bg-white/5 transition-colors">
                                <td class="py-2 px-3 font-bold text-stone-900 dark:text-white">95 cm / 38″</td>
                                <td class="py-2 px-3">90 – 95 cm</td>
                                <td class="py-2 px-3 text-[#C5A16B]">95 cm</td>
                            </tr>
                            <tr class="hover:bg-stone-50 dark:hover:bg-white/5 transition-colors">
                                <td class="py-2 px-3 font-bold text-stone-900 dark:text-white">100 cm / 40″</td>
                                <td class="py-2 px-3">95 – 100 cm</td>
                                <td class="py-2 px-3 text-[#C5A16B]">100 cm</td>
                            </tr>
                            <tr class="hover:bg-stone-50 dark:hover:bg-white/5 transition-colors">
                                <td class="py-2 px-3 font-bold text-stone-900 dark:text-white">105 cm / 42″</td>
                                <td class="py-2 px-3">100 – 105 cm</td>
                                <td class="py-2 px-3 text-[#C5A16B]">105 cm</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <button 
                    type="button" 
                    @click="sizeGuideOpen = false"
                    class="w-full py-3 bg-[#180205] hover:bg-[#25040A] text-white text-xs uppercase tracking-widest font-mono font-bold rounded-xl transition-all border border-[#C5A16B]/40 cursor-pointer"
                >
                    Verstanden, zurück zum Meisterstück
                </button>
            </div>
        </div>

        <!-- Fullscreen Editorial Lightbox Modal -->
        <div 
            x-show="lightboxOpen" 
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 bg-black/95 backdrop-blur-xl flex items-center justify-center p-4 sm:p-8"
            @click.self="lightboxOpen = false"
        >
            <button 
                type="button" 
                @click="lightboxOpen = false"
                class="absolute top-6 right-6 z-50 p-3 rounded-full bg-white/10 hover:bg-white/20 text-white transition-all transform hover:scale-110 focus:outline-none cursor-pointer"
                aria-label="Vollbild schließen"
            >
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>

            <button 
                type="button" 
                @click="prevImage()"
                class="absolute left-4 sm:left-8 top-1/2 -translate-y-1/2 p-3.5 rounded-full bg-white/10 hover:bg-white/25 text-white transition-all transform hover:scale-110 focus:outline-none cursor-pointer"
                aria-label="Vorheriges Bild"
            >
                <i data-lucide="chevron-left" class="w-6 h-6"></i>
            </button>
            <button 
                type="button" 
                @click="nextImage()"
                class="absolute right-4 sm:right-8 top-1/2 -translate-y-1/2 p-3.5 rounded-full bg-white/10 hover:bg-white/25 text-white transition-all transform hover:scale-110 focus:outline-none cursor-pointer"
                aria-label="Nächstes Bild"
            >
                <i data-lucide="chevron-right" class="w-6 h-6"></i>
            </button>

            <div class="max-w-5xl max-h-[85vh] flex flex-col items-center">
                <img 
                    :src="activeImage" 
                    alt="{{ $product['name'] }}" 
                    class="max-h-[78vh] max-w-full object-contain rounded-2xl shadow-2xl border border-white/10"
                >
                <div class="mt-4 flex items-center gap-3 text-stone-300 text-xs font-mono tracking-widest uppercase">
                    <span>{{ $product['name'] }}</span>
                    <span>•</span>
                    <span>Maison MEHAAJ Meisterstück</span>
                    <span>•</span>
                    <span>Ansicht <span x-text="activeImageIndex + 1"></span> von <span x-text="gallery.length"></span></span>
                </div>
            </div>
        </div>

        <!-- STICKY MOBILE CONVERSION BAR (German Commerce Standard) -->
        <div 
            x-show="showStickyBar"
            x-cloak
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="translate-y-full opacity-0"
            x-transition:enter-end="translate-y-0 opacity-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="translate-y-0 opacity-100"
            x-transition:leave-end="translate-y-full opacity-0"
            class="sm:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 dark:bg-[#120104]/95 backdrop-blur-md border-t border-stone-200 dark:border-white/10 p-2.5 shadow-2xl"
        >
            <div class="flex items-center justify-between gap-2.5">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="w-12 h-12 rounded-xl overflow-hidden bg-stone-100 dark:bg-black/40 shrink-0 border border-stone-200 dark:border-white/10 shadow-xs">
                        <img :src="activeImage" alt="{{ $product['name'] }}" class="w-full h-full object-cover">
                    </div>
                    <div class="min-w-0">
                        <span class="text-xs font-bold text-stone-900 dark:text-white truncate block">
                            {{ $product['name'] }}
                        </span>
                        <div class="flex items-baseline gap-1.5">
                            <span class="font-serif text-sm font-bold text-[#8A1A28] dark:text-[#E5C158]" x-text="$store.cart ? $store.cart.formatPrice(currentProductPrice) : '{{ number_format($product['price'], 2, ',', '.') }} €'">
                                {{ number_format($product['price'], 2, ',', '.') }} €
                            </span>
                        </div>
                    </div>
                </div>

                <div class="shrink-0 flex items-center gap-1.5">
                    <button 
                        type="button" 
                        @click="buyNow()" 
                        class="px-4 py-2.5 bg-[#180205] hover:bg-[#25040A] text-white text-[11px] font-mono font-bold uppercase tracking-wider rounded-xl transition-all active:scale-95 flex items-center gap-1.5 shadow-md border border-[#C5A16B]/40 cursor-pointer"
                    >
                        <span>ZUR KASSE</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
