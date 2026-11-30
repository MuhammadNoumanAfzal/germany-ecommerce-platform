@extends('user.layouts.app')

@php
    $rawLang = request()->cookie('mehaaj_lang') ?: ($_COOKIE['mehaaj_lang'] ?? null);
    $isGerman = ($rawLang === 'de');
@endphp

@section('title', $isGerman ? 'Gesamtkatalog europäischer Meisterstücke | Maison MEHAAJ Feintäschnerkunst' : 'All Creations — Handcrafted Leather Masterpieces | Maison MEHAAJ')
@section('meta_description', $isGerman ? 'Entdecken Sie die gesamte Kollektion von Maison MEHAAJ: Handgefertigte Reisetaschen, Weekender, Wendegürtel und Brieftaschen aus 100% zertifiziertem Vollnarbenleder. Kostenloser DHL Expressversand.' : 'Explore the full Maison MEHAAJ signature collection: handcrafted hair-on cowhide weekender duffles, luxury reversible belts, and slim wallets sculpted from certified full-grain European hides.')
@section('meta_keywords', 'Maison MEHAAJ, Luxusleder Deutschland, Weekender Reisetasche, Wendegürtel Vollnarbenleder, Bifold Geldbörse, Haute Maroquinerie, handgefertigte Ledertaschen')
@section('canonical', route('shop'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "CollectionPage",
            "@id": "{{ route('shop') }}/#catalog",
            "name": "Maison MEHAAJ Gesamtkatalog europäischer Meisterstücke",
            "description": "Handgefertigte Feintäschnerkunst aus 100% Vollnarbenleder. Jedes Stück ein unverwechselbares Unikat mit lebenslanger Beständigkeit.",
            "url": "{{ route('shop') }}",
            "mainEntity": {
                "@type": "ItemList",
                "itemListElement": [
                    @foreach($products as $idx => $item)
                    {
                        "@type": "ListItem",
                        "position": {{ $loop->iteration }},
                        "url": "{{ route('product.details', $item['slug']) }}",
                        "name": "{{ addslashes($item['name']) }}"
                    }{{ !$loop->last ? ',' : '' }}
                    @endforeach
                ]
            }
        },
        {
            "@type": "BreadcrumbList",
            "@id": "{{ route('shop') }}/#breadcrumb",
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
                    "name": "Gesamtkatalog",
                    "item": "{{ route('shop') }}"
                }
            ]
        }
    ]
}
</script>
@endpush

@section('content')
<div 
    x-data="{ mobileFiltersOpen: false }"
    class="bg-[#FAF7F2] min-h-screen text-stone-900 selection:bg-[#C5A16B]/30 selection:text-[#240307]"
>
    <!-- =========================================================================
         SECTION 1: ATELIER EDITORIAL MASTHEAD (AUTHENTIC LEATHER ATELIER BG)
         ========================================================================= -->
    <header class="relative bg-[#160205] text-amber-50 py-12 sm:py-16 lg:py-20 border-b border-[#C5A16B]/30 overflow-hidden reveal">
        
        <!-- Atmospheric Atelier Background Photography -->
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-transform duration-1000 scale-105 pointer-events-none"
             style="background-image: url('{{ asset('images/brand/mehaaj-atelier-feature.jpg') }}'); opacity: 0.52;">
        </div>

        <!-- Balanced Velvet Maroon Vignette Overlay -->
        <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(180deg, rgba(20, 2, 5, 0.78) 0%, rgba(26, 3, 7, 0.60) 45%, rgba(18, 2, 5, 0.88) 100%), radial-gradient(ellipse at center, transparent 35%, rgba(18, 2, 5, 0.65) 90%);"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 rounded-full bg-[#C5A16B]/15 blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                
                <div class="max-w-2xl space-y-3">
                    <!-- Clean Hallmark Badge -->
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-black/50 backdrop-blur-md border border-[#C5A16B]/40 shadow-xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#E5C287] animate-pulse"></span>
                        <span class="text-[10px] sm:text-[10.5px] uppercase tracking-widest text-[#E5C287] font-serif font-bold">
                            Maison MEHAAJ
                        </span>
                        <span class="text-amber-200/40 text-[10px]">•</span>
                        <span class="text-[10px] text-amber-200/90 font-mono">
                            {{ $products->total() }} {{ $isGerman ? 'Meisterstücke' : 'Creations' }}
                        </span>
                    </div>

                    <!-- Clean Headline -->
                    <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-light text-white tracking-tight leading-tight drop-shadow-sm">
                        @if($activeCategory !== 'all' && isset($categories[$activeCategory]))
                            {{ $categories[$activeCategory]['name'] }} <span class="font-serif italic font-normal text-[#E5C287]">{{ $isGerman ? 'Kollektion' : 'Collection' }}</span>
                        @else
                            {{ $isGerman ? 'Europäische' : 'Handcrafted' }} <span class="font-serif italic font-normal text-[#E5C287]">{{ $isGerman ? 'Meisterstücke' : 'Masterpieces' }}</span>
                        @endif
                    </h1>

                    <!-- Clean, Concise One-Line Subtitle -->
                    <p class="text-xs sm:text-sm text-stone-200/90 font-light leading-relaxed max-w-xl">
                        {{ $isGerman ? 'Handgefertigt aus zertifiziertem europäischem Vollnarbenleder.' : 'Handcrafted from certified European full-grain leather.' }}
                    </p>

                    <!-- Minimal Trust Badges -->
                    <div class="pt-1 flex flex-wrap items-center gap-3 sm:gap-5 text-[11px] font-mono text-[#EBD9B4]">
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="truck" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                            <span>DHL Express</span>
                        </span>
                        <span class="text-[#C5A16B]/40 hidden sm:inline">•</span>
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="shield" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                            <span>{{ $isGerman ? '30 Tage Rückgaberecht' : '30-Day Returns' }}</span>
                        </span>
                        <span class="text-[#C5A16B]/40 hidden sm:inline">•</span>
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="award" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                            <span>{{ $isGerman ? '100% Vollnarbenleder' : '100% Full-Grain Leather' }}</span>
                        </span>
                    </div>
                </div>

                <!-- Right Hallmark Seal -->
                <div class="hidden lg:flex flex-col items-end text-right space-y-1.5 shrink-0">
                    <div class="px-4 py-2.5 rounded-2xl bg-black/45 border border-[#C5A16B]/35 backdrop-blur-md">
                        <span class="text-[10px] font-mono uppercase tracking-widest text-[#E5C287] font-bold block">
                            München &amp; Frankfurt
                        </span>
                        <span class="font-serif text-xs text-[#FAF7F2] font-normal">
                            {{ $isGerman ? 'Kostenloser Versand in Deutschland & EU' : 'Free Express Delivery in Germany & EU' }}
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </header>


    <!-- =========================================================================
         SECTION 2: BREADCRUMBS & CONTROL BAR
         ========================================================================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-stone-200/80 reveal">
            <!-- Breadcrumbs -->
            <nav aria-label="Breadcrumb">
                <ol class="flex items-center gap-2 text-xs font-mono text-stone-500">
                    <li>
                        <a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors flex items-center gap-1">
                            <i data-lucide="home" class="w-3.5 h-3.5"></i>
                            <span>{{ $isGerman ? 'Startseite' : 'Home' }}</span>
                        </a>
                    </li>
                    <li><span class="text-stone-300">/</span></li>
                    <li>
                        <a href="{{ route('shop') }}" class="hover:text-stone-900 transition-colors {{ $activeCategory === 'all' ? 'text-stone-900 font-bold' : '' }}">
                            {{ $isGerman ? 'Gesamtkatalog' : 'All Collections' }}
                        </a>
                    </li>
                    @if($activeCategory !== 'all' && isset($categories[$activeCategory]))
                        <li><span class="text-stone-300">/</span></li>
                        <li class="text-stone-900 font-bold" aria-current="page">{{ $categories[$activeCategory]['name'] }}</li>
                    @endif
                </ol>
            </nav>

            <!-- Results Meta & Mobile Filter Trigger -->
            <div class="flex items-center justify-between sm:justify-end gap-4">
                <span class="text-xs font-mono text-stone-600">
                    {{ $isGerman ? 'Zeige' : 'Showing' }} <strong class="text-stone-900">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</strong> {{ $isGerman ? 'von' : 'of' }} <strong class="text-stone-900">{{ $products->total() }}</strong> {{ $isGerman ? 'Unikaten' : 'Creations' }}
                </span>

                <!-- Mobile Filter Toggle Button -->
                <button 
                    type="button" 
                    @click="mobileFiltersOpen = true"
                    class="lg:hidden inline-flex items-center gap-2 px-4 py-2 bg-white border border-stone-300 rounded-xl text-xs font-mono font-bold text-stone-800 shadow-xs hover:border-[#C5A16B] transition-colors"
                >
                    <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#8A1A28]"></i>
                    <span>{{ $isGerman ? 'Filter' : 'Filters' }}</span>
                </button>
            </div>
        </div>
    </div>


    <!-- =========================================================================
         SECTION 3: MAIN CATALOG GRID (SIDEBAR + PRODUCTS)
         ========================================================================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 lg:pb-24">
        <div class="flex flex-col lg:flex-row gap-8 items-start">

            <!-- =================================================================
                 LEFT SIDEBAR: LUXURY ATELIER FILTERS (Desktop)
                 ================================================================= -->
            <aside class="hidden lg:block w-72 shrink-0 sticky top-28 space-y-6 reveal-left">
                <div class="bg-white rounded-3xl border border-stone-200/90 shadow-[0_4px_25px_rgba(0,0,0,0.03)] p-6 space-y-6">
                    
                    <!-- Sidebar Header with Active Reset -->
                    <div class="pb-4 border-b border-stone-200/80 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i data-lucide="filter" class="w-4 h-4 text-[#8A1A28]"></i>
                            <h2 class="font-serif text-base font-bold text-stone-900">
                                {{ $isGerman ? 'Filter & Auswahl' : 'Filters & Selection' }}
                            </h2>
                        </div>
                        @if($activeCategory !== 'all' || request('min_price') || request('max_price') || request('sort') || request('availability'))
                            <a 
                                href="{{ route('shop') }}" 
                                class="text-[11px] font-mono text-red-700 hover:underline flex items-center gap-1"
                                title="{{ $isGerman ? 'Alle Filter zurücksetzen' : 'Reset all filters' }}"
                            >
                                <i data-lucide="rotate-ccw" class="w-3 h-3"></i>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>

                    <!-- Category Filter Tree -->
                    <div class="space-y-3">
                        <span class="text-[10px] font-mono uppercase tracking-widest text-[#8A1A28] font-bold block">
                            {{ $isGerman ? 'Kategorien' : 'Categories' }}
                        </span>
                        
                        <div class="space-y-1 text-xs">
                            <!-- All Categories Option -->
                            <a 
                                href="{{ route('shop', array_filter(array_merge(request()->query(), ['category' => 'all', 'subcategory' => null, 'page' => 1]))) }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl transition-all {{ $activeCategory === 'all' ? 'bg-[#1E0205] text-[#E5C287] font-bold shadow-xs' : 'text-stone-700 hover:bg-[#FAF8F5]' }}"
                            >
                                <span class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $activeCategory === 'all' ? 'bg-[#C5A16B]' : 'bg-stone-300' }}"></span>
                                    <span>{{ $isGerman ? 'Alle Kollektionen' : 'All Collections' }}</span>
                                </span>
                                <span class="text-[10px] font-mono {{ $activeCategory === 'all' ? 'text-[#E5C287]' : 'text-stone-400' }}">
                                    ({{ $totalAllCount ?? $products->total() }})
                                </span>
                            </a>

                            <!-- Category List -->
                            @foreach($categories as $slug => $cat)
                                @php
                                    $isCatActive = ($activeCategory === $slug);
                                    $cCount = $categoryCounts[$slug] ?? 0;
                                @endphp
                                <div>
                                    <a 
                                        href="{{ route('shop', array_filter(array_merge(request()->query(), ['category' => $slug, 'subcategory' => null, 'page' => 1]))) }}"
                                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-all {{ $isCatActive ? 'bg-[#1E0205] text-[#E5C287] font-bold shadow-xs' : 'text-stone-700 hover:bg-[#FAF8F5]' }}"
                                    >
                                        <span class="flex items-center gap-2 truncate">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $isCatActive ? 'bg-[#C5A16B]' : 'bg-stone-300' }}"></span>
                                            <span class="truncate">{{ $cat['name'] }}</span>
                                        </span>
                                        <span class="text-[10px] font-mono {{ $isCatActive ? 'text-[#E5C287]' : 'text-stone-400' }}">
                                            ({{ $cCount }})
                                        </span>
                                    </a>

                                    <!-- Subcategories tree -->
                                    @if(!empty($cat['subcategories']) && ($isCatActive || request('subcategory')))
                                        <div class="pl-4 pr-1 py-1.5 space-y-1 my-1 border-l-2 border-[#C5A16B]/40 ml-3">
                                            @foreach($cat['subcategories'] as $sub)
                                                @php
                                                    $isSubActive = (request('subcategory') === $sub['slug']);
                                                @endphp
                                                <a 
                                                    href="{{ route('shop', array_filter(array_merge(request()->query(), ['category' => $slug, 'subcategory' => ($isSubActive ? null : $sub['slug']), 'page' => 1]))) }}"
                                                    class="flex items-center justify-between py-1 px-2.5 rounded-lg text-[11px] transition-colors {{ $isSubActive ? 'bg-[#38050E] text-white font-bold' : 'text-stone-600 hover:text-[#8A1A28] hover:bg-[#FAF8F5]' }}"
                                                >
                                                    <span class="truncate">↳ {{ $sub['name'] }}</span>
                                                    <span class="text-[10px] font-mono opacity-70">({{ $sub['count'] }})</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Filter Presets (In Euro) -->
                    <div class="pt-4 border-t border-stone-200/80 space-y-3">
                        <span class="text-[10px] font-mono uppercase tracking-widest text-[#8A1A28] font-bold block">
                            {{ $isGerman ? 'Preisspanne (€)' : 'Price Range (€)' }}
                        </span>

                        <div class="grid grid-cols-1 gap-1.5 text-xs font-mono">
                            @php
                                $isUnder1k = (request('max_price') == '1000' && !request('min_price'));
                                $is1kTo3k = (request('min_price') == '1000' && request('max_price') == '3000');
                                $isAbove3k = (request('min_price') == '3000' && !request('max_price'));
                            @endphp
                            <a 
                                href="{{ route('shop', array_filter(array_merge(request()->query(), ['min_price' => null, 'max_price' => ($isUnder1k ? null : 1000), 'page' => 1]))) }}"
                                class="px-3 py-2 rounded-xl text-[11px] border transition-all flex items-center justify-between {{ $isUnder1k ? 'bg-[#1E0205] text-[#E5C287] border-[#1E0205] font-bold' : 'border-stone-200 bg-[#FAF8F5] hover:border-[#C5A16B] text-stone-700' }}"
                            >
                                <span>{{ $isGerman ? 'Unter 1.000 €' : 'Under 1,000 €' }}</span>
                                <span class="text-[10px] opacity-60">{{ $isGerman ? 'Accessoires' : 'Accessories' }}</span>
                            </a>
                            <a 
                                href="{{ route('shop', array_filter(array_merge(request()->query(), ['min_price' => ($is1kTo3k ? null : 1000), 'max_price' => ($is1kTo3k ? null : 3000), 'page' => 1]))) }}"
                                class="px-3 py-2 rounded-xl text-[11px] border transition-all flex items-center justify-between {{ $is1kTo3k ? 'bg-[#1E0205] text-[#E5C287] border-[#1E0205] font-bold' : 'border-stone-200 bg-[#FAF8F5] hover:border-[#C5A16B] text-stone-700' }}"
                            >
                                <span>1.000 € – 3.000 €</span>
                                <span class="text-[10px] opacity-60">{{ $isGerman ? 'Gürtel & Wallets' : 'Belts & Wallets' }}</span>
                            </a>
                            <a 
                                href="{{ route('shop', array_filter(array_merge(request()->query(), ['min_price' => ($isAbove3k ? null : 3000), 'max_price' => null, 'page' => 1]))) }}"
                                class="px-3 py-2 rounded-xl text-[11px] border transition-all flex items-center justify-between {{ $isAbove3k ? 'bg-[#1E0205] text-[#E5C287] border-[#1E0205] font-bold' : 'border-stone-200 bg-[#FAF8F5] hover:border-[#C5A16B] text-stone-700' }}"
                            >
                                <span>{{ $isGerman ? 'Über 3.000 €' : 'Over 3,000 €' }}</span>
                                <span class="text-[10px] opacity-60">Weekender &amp; Totes</span>
                            </a>
                        </div>

                        <!-- Custom Price Inputs -->
                        <form method="GET" action="{{ route('shop') }}" class="space-y-2 pt-1">
                            @if(request('category'))
                                <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif
                            @if(request('sort'))
                                <input type="hidden" name="sort" value="{{ request('sort') }}">
                            @endif
                            @if(request('availability'))
                                <input type="hidden" name="availability" value="{{ request('availability') }}">
                            @endif

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="text-[9px] uppercase font-mono text-stone-400 block mb-1">Min (€)</label>
                                    <input 
                                        type="number" 
                                        name="min_price"
                                        value="{{ request('min_price') }}" 
                                        placeholder="0" 
                                        class="w-full px-2.5 py-1.5 bg-[#FAF8F5] border border-stone-300 rounded-xl text-xs font-mono text-stone-900 focus:outline-none focus:border-[#C5A16B]"
                                    >
                                </div>
                                <div>
                                    <label class="text-[9px] uppercase font-mono text-stone-400 block mb-1">Max (€)</label>
                                    <input 
                                        type="number" 
                                        name="max_price"
                                        value="{{ request('max_price') }}" 
                                        placeholder="5000" 
                                        class="w-full px-2.5 py-1.5 bg-[#FAF8F5] border border-stone-300 rounded-xl text-xs font-mono text-stone-900 focus:outline-none focus:border-[#C5A16B]"
                                    >
                                </div>
                            </div>

                            <button 
                                type="submit" 
                                class="w-full py-2 bg-[#1E0205] hover:bg-[#35040B] text-white text-xs font-serif font-bold rounded-xl transition-all shadow-xs cursor-pointer"
                            >
                                {{ $isGerman ? 'Preis anwenden' : 'Apply Price' }}
                            </button>
                        </form>
                    </div>

                    <!-- Sort Selection -->
                    <div class="pt-4 border-t border-stone-200/80 space-y-2">
                        <label for="catalogSort" class="text-[10px] font-mono uppercase tracking-widest text-[#8A1A28] font-bold block">
                            {{ $isGerman ? 'Sortierung' : 'Sort By' }}
                        </label>
                        <select 
                            id="catalogSort" 
                            name="sort" 
                            onchange="window.location.href = this.value"
                            class="w-full px-3 py-2 text-xs font-mono rounded-xl bg-[#FAF8F5] border border-stone-300 text-stone-900 focus:outline-none focus:border-[#C5A16B]"
                        >
                            <option value="{{ route('shop', array_filter(array_merge(request()->query(), ['sort' => 'featured', 'page' => 1]))) }}" {{ request('sort', 'featured') === 'featured' ? 'selected' : '' }}>
                                {{ $isGerman ? 'Empfohlene Meisterstücke' : 'Featured Masterpieces' }}
                            </option>
                            <option value="{{ route('shop', array_filter(array_merge(request()->query(), ['sort' => 'price_low', 'page' => 1]))) }}" {{ request('sort') === 'price_low' ? 'selected' : '' }}>
                                {{ $isGerman ? 'Preis: Niedrig bis Hoch' : 'Price: Low to High' }}
                            </option>
                            <option value="{{ route('shop', array_filter(array_merge(request()->query(), ['sort' => 'price_high', 'page' => 1]))) }}" {{ request('sort') === 'price_high' ? 'selected' : '' }}>
                                {{ $isGerman ? 'Preis: Hoch bis Niedrig' : 'Price: High to Low' }}
                            </option>
                            <option value="{{ route('shop', array_filter(array_merge(request()->query(), ['sort' => 'latest', 'page' => 1]))) }}" {{ request('sort') === 'latest' ? 'selected' : '' }}>
                                {{ $isGerman ? 'Neueste Editionen' : 'Latest Additions' }}
                            </option>
                        </select>
                    </div>

                    <!-- German Quality Promise Card -->
                    <div class="p-4 bg-gradient-to-br from-[#FAF7F2] to-[#F5ECE0] rounded-2xl border border-[#C5A16B]/30 space-y-2 text-xs">
                        <div class="flex items-center gap-1.5 font-bold text-[#1E0205]">
                            <i data-lucide="shield-check" class="w-4 h-4 text-[#8A1A28]"></i>
                            <span>{{ $isGerman ? 'MEHAAJ Atelier-Versprechen' : 'MEHAAJ Atelier Promise' }}</span>
                        </div>
                        <p class="text-[11px] text-stone-600 leading-relaxed font-light">
                            {{ $isGerman ? 'Ausschließlich 100% europäisches Vollnarbenleder. Keine Spaltleder oder Kunststoffe. Mit lebenslanger Naht-Garantie.' : 'Exclusively 100% European full-grain leather. No split leather or synthetics. Backed by a lifetime stitching warranty.' }}
                        </p>
                    </div>

                </div>
            </aside>


            <!-- =================================================================
                 RIGHT CONTENT: PRODUCT SHOWCASE GRID & PAGINATION
                 ================================================================= -->
            <main class="flex-1 w-full min-w-0 space-y-6">
                
                @if(count($products) > 0)
                    <!-- Product Grid (Responsive: 2 cols on mobile, 3 cols on desktop) -->
                    <div class="grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-6 reveal">
                        @foreach($products as $product)
                            <div class="reveal">
                                <x-user.components.product-card :product="$product" />
                            </div>
                        @endforeach
                    </div>

                    <!-- Luxury Pagination Bar (12 Products Per Page) -->
                    @if($products->hasPages())
                        <div class="mt-12 pt-8 border-t border-stone-200/80 flex flex-col sm:flex-row items-center justify-between gap-4 reveal">
                            <!-- Showing Info -->
                            <p class="text-xs text-stone-600 font-mono">
                                {{ $isGerman ? 'Zeige' : 'Showing' }} <strong class="text-stone-900">{{ $products->firstItem() }}</strong> {{ $isGerman ? 'bis' : 'to' }} <strong class="text-stone-900">{{ $products->lastItem() }}</strong> {{ $isGerman ? 'von' : 'of' }} <strong class="text-stone-900">{{ $products->total() }}</strong> {{ $isGerman ? 'Meisterstücken' : 'Creations' }}
                            </p>

                            <!-- Page Navigation Controls -->
                            <nav class="flex items-center gap-1.5 font-mono" aria-label="Catalog Pagination">
                                {{-- Previous Page Link --}}
                                @if ($products->onFirstPage())
                                    <span class="px-3.5 py-2 rounded-xl border border-stone-200 text-xs text-stone-400 cursor-not-allowed bg-[#FAF8F5] flex items-center gap-1 select-none">
                                        <i data-lucide="chevron-left" class="w-4 h-4"></i>
                                        <span class="hidden sm:inline font-medium">{{ $isGerman ? 'Zurück' : 'Previous' }}</span>
                                    </span>
                                @else
                                    <a 
                                        href="{{ $products->previousPageUrl() }}" 
                                        class="px-3.5 py-2 rounded-xl border border-stone-300 bg-white text-xs font-semibold text-stone-800 hover:bg-[#1E0205] hover:text-[#E5C287] hover:border-[#1E0205] transition-all flex items-center gap-1 shadow-2xs"
                                    >
                                        <i data-lucide="chevron-left" class="w-4 h-4"></i>
                                        <span class="hidden sm:inline font-medium">{{ $isGerman ? 'Zurück' : 'Previous' }}</span>
                                    </a>
                                @endif

                                {{-- Numbered Pages --}}
                                @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                    @if ($page == $products->currentPage())
                                        <span class="w-9 h-9 rounded-xl bg-[#1E0205] text-[#E5C287] text-xs font-bold flex items-center justify-center shadow-xs border border-[#1E0205]">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a 
                                            href="{{ $url }}" 
                                            class="w-9 h-9 rounded-xl border border-stone-200 bg-white text-xs font-medium text-stone-700 hover:border-[#C5A16B] hover:text-[#8A1A28] flex items-center justify-center transition-colors"
                                        >
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endforeach

                                {{-- Next Page Link --}}
                                @if ($products->hasMorePages())
                                    <a 
                                        href="{{ $products->nextPageUrl() }}" 
                                        class="px-3.5 py-2 rounded-xl border border-stone-300 bg-white text-xs font-semibold text-stone-800 hover:bg-[#1E0205] hover:text-[#E5C287] hover:border-[#1E0205] transition-all flex items-center gap-1 shadow-2xs"
                                    >
                                        <span class="hidden sm:inline font-medium">{{ $isGerman ? 'Weiter' : 'Next' }}</span>
                                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                                    </a>
                                @else
                                    <span class="px-3.5 py-2 rounded-xl border border-stone-200 text-xs text-stone-400 cursor-not-allowed bg-[#FAF8F5] flex items-center gap-1 select-none">
                                        <span class="hidden sm:inline font-medium">{{ $isGerman ? 'Weiter' : 'Next' }}</span>
                                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                                    </span>
                                @endif
                            </nav>
                        </div>
                    @endif

                @else
                    <!-- Empty Results State -->
                    <div class="bg-white rounded-3xl border border-stone-200/90 p-12 text-center max-w-lg mx-auto shadow-sm my-8 reveal-scale">
                        <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-[#FAF7F2] border border-[#C5A16B]/30 flex items-center justify-center text-[#8A1A28]">
                            <i data-lucide="search-x" class="w-9 h-9"></i>
                        </div>
                        <h3 class="font-serif text-2xl font-bold text-stone-900 mb-2">
                            {{ $isGerman ? 'Keine Meisterstücke gefunden' : 'No Creations Found' }}
                        </h3>
                        <p class="text-xs text-stone-600 mb-6 font-light leading-relaxed">
                            {{ $isGerman ? 'Für die gewählten Filterkriterien sind derzeit keine Kreationen verfügbar. Bitte passen Sie Ihre Filter an.' : 'No creations currently match your selected filters. Please adjust your criteria.' }}
                        </p>
                        <a 
                            href="{{ route('shop') }}" 
                            class="inline-flex items-center gap-2 px-6 py-3 bg-[#1E0205] hover:bg-[#35040B] text-white text-xs uppercase tracking-wider font-serif font-bold rounded-xl shadow-md transition-all"
                        >
                            <span>{{ $isGerman ? 'Alle Filter zurücksetzen' : 'Reset All Filters' }}</span>
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                        </a>
                    </div>
                @endif

            </main>

        </div>
    </div>


    <!-- =========================================================================
         MOBILE FILTER SLIDE-OVER DRAWER
         ========================================================================= -->
    <div 
        x-show="mobileFiltersOpen" 
        x-cloak
        class="fixed inset-0 z-50 lg:hidden"
        aria-modal="true"
    >
        <!-- Backdrop -->
        <div 
            x-show="mobileFiltersOpen"
            x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="mobileFiltersOpen = false"
            class="fixed inset-0 bg-black/60 backdrop-blur-xs"
        ></div>

        <!-- Sliding Panel -->
        <div 
            x-show="mobileFiltersOpen"
            x-transition:enter="transition ease-in-out duration-300 transform"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in-out duration-300 transform"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="relative ml-auto h-full w-full max-w-xs bg-white shadow-2xl p-6 overflow-y-auto flex flex-col justify-between"
        >
            <div class="space-y-6">
                <!-- Header -->
                <div class="flex items-center justify-between pb-4 border-b border-stone-200">
                    <h2 class="font-serif text-lg font-bold text-stone-900">{{ $isGerman ? 'Filter' : 'Filters' }}</h2>
                    <button 
                        type="button" 
                        @click="mobileFiltersOpen = false"
                        class="p-2 text-stone-500 hover:text-stone-900 rounded-lg hover:bg-stone-100"
                    >
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Mobile Categories -->
                <div class="space-y-2">
                    <span class="text-[10px] font-mono uppercase tracking-widest text-[#8A1A28] font-bold block">
                        {{ $isGerman ? 'Kategorien' : 'Categories' }}
                    </span>
                    <div class="space-y-1 text-xs">
                        <a 
                            href="{{ route('shop', ['category' => 'all']) }}" 
                            class="block px-3 py-2 rounded-xl {{ $activeCategory === 'all' ? 'bg-[#1E0205] text-[#E5C287] font-bold' : 'text-stone-700 bg-stone-50' }}"
                        >
                            {{ $isGerman ? 'Alle Kollektionen' : 'All Collections' }}
                        </a>
                        @foreach($categories as $slug => $cat)
                            <a 
                                href="{{ route('shop', ['category' => $slug]) }}" 
                                class="block px-3 py-2 rounded-xl {{ $activeCategory === $slug ? 'bg-[#1E0205] text-[#E5C287] font-bold' : 'text-stone-700 bg-stone-50' }}"
                            >
                                {{ $cat['name'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Mobile Sort -->
                <div class="space-y-2 pt-4 border-t border-stone-200">
                    <span class="text-[10px] font-mono uppercase tracking-widest text-[#8A1A28] font-bold block">
                        {{ $isGerman ? 'Sortierung' : 'Sort By' }}
                    </span>
                    <select 
                        onchange="window.location.href = this.value"
                        class="w-full px-3 py-2 text-xs font-mono rounded-xl bg-stone-50 border border-stone-300"
                    >
                        <option value="{{ route('shop', ['sort' => 'featured']) }}">{{ $isGerman ? 'Empfohlene' : 'Featured' }}</option>
                        <option value="{{ route('shop', ['sort' => 'price_low']) }}">{{ $isGerman ? 'Preis: Günstigste' : 'Price: Low to High' }}</option>
                        <option value="{{ route('shop', ['sort' => 'price_high']) }}">{{ $isGerman ? 'Preis: Exklusivste' : 'Price: High to Low' }}</option>
                    </select>
                </div>
            </div>

            <div class="pt-6 border-t border-stone-200">
                <button 
                    type="button" 
                    @click="mobileFiltersOpen = false"
                    class="w-full py-3 bg-[#1E0205] text-white text-xs font-serif font-bold rounded-xl shadow-md"
                >
                    {{ $isGerman ? 'Ergebnisse anzeigen' : 'Show Results' }}
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
