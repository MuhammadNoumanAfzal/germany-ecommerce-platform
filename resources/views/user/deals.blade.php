@extends('user.layouts.app')

@php
    $rawLang = request()->cookie('mehaaj_lang') ?: ($_COOKIE['mehaaj_lang'] ?? null);
    $isGerman = ($rawLang === 'de');
@endphp

@section('title', $isGerman ? 'Kuratierte Leder-Sets & Deals | Maison MEHAAJ Feintäschnerkunst Deutschland' : 'Curated Leather Sets & Deals | Maison MEHAAJ Luxury Atelier')
@section('meta_description', $isGerman ? 'Entdecken Sie kuratierte Luxusleder-Sets von Maison MEHAAJ. Vollnarbenleder-Gürtel, Brieftaschen und Reisetaschen im harmonischen Set mit exklusivem Preisvorteil und Geschenkbox.' : 'Discover curated luxury leather gift sets by Maison MEHAAJ. Handcrafted full-grain belts, wallets, and duffle bags in harmonized bundles with exclusive savings and keepsake packaging.')
@section('meta_keywords', 'Maison MEHAAJ, Leder Sets Deutschland, Ledergürtel und Geldbörse Set, Luxus Leder Bundles, Haute Maroquinerie Geschenkset')
@section('canonical', route('deals'))
@section('og_type', 'website')
@section('og_image', asset('images/brand/artisan-craft.jpg'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "CollectionPage",
            "@id": "{{ route('deals') }}/#deals",
            "name": "Maison MEHAAJ Kuratierte Leder-Sets & Atelier Deals",
            "description": "Entdecken Sie meisterhaft aufeinander abgestimmte Leder-Sets mit exklusivem Preisvorteil und luxuriöser Geschenkverpackung.",
            "url": "{{ route('deals') }}",
            "mainEntity": {
                "@type": "ItemList",
                "itemListElement": [
                    @foreach($deals as $idx => $d)
                    {
                        "@type": "ListItem",
                        "position": {{ $loop->iteration }},
                        "url": "{{ route('deal.details', $d->slug) }}",
                        "name": "{{ addslashes($d->title) }}"
                    }{{ !$loop->last ? ',' : '' }}
                    @endforeach
                ]
            }
        },
        {
            "@type": "BreadcrumbList",
            "@id": "{{ route('deals') }}/#breadcrumb",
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
                    "name": "Kuratierte Sets & Deals",
                    "item": "{{ route('deals') }}"
                }
            ]
        }
    ]
}
</script>
@endpush

@section('content')
<div 
    x-data="{ mobileFilterOpen: false }"
    class="bg-[#FAF7F2] min-h-screen text-stone-900 selection:bg-[#C5A16B]/30 selection:text-[#240307]"
>
    <!-- =========================================================================
         SECTION 1: ATELIER EDITORIAL MASTHEAD (AUTHENTIC LEATHER ATELIER BG)
         ========================================================================= -->
    <header class="relative bg-[#160205] text-amber-50 py-12 sm:py-16 lg:py-20 border-b border-[#C5A16B]/30 overflow-hidden reveal">
        
        <!-- Atmospheric Background Photography -->
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-transform duration-1000 scale-105 pointer-events-none"
             style="background-image: url('{{ asset('images/brand/chronicle-artisan-bench.jpg') }}'); opacity: 0.52;">
        </div>

        <!-- Balanced Velvet Maroon Vignette Overlay -->
        <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(180deg, rgba(20, 2, 5, 0.78) 0%, rgba(26, 3, 7, 0.60) 45%, rgba(18, 2, 5, 0.88) 100%), radial-gradient(ellipse at center, transparent 35%, rgba(18, 2, 5, 0.65) 90%);"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 rounded-full bg-[#C5A16B]/15 blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-2xl mx-auto space-y-3.5">
                
                <!-- Hallmark Gold Badge -->
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-black/50 backdrop-blur-md border border-[#C5A16B]/40 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#E5C287] animate-pulse"></span>
                    <span class="text-[10px] sm:text-[10.5px] uppercase tracking-widest text-[#E5C287] font-serif font-bold">
                        Maison MEHAAJ
                    </span>
                    <span class="text-amber-200/40 text-[10px]">•</span>
                    <span class="text-[10px] text-amber-200/90 font-mono">
                        {{ $deals->count() }} {{ $isGerman ? 'Kuratierte Sets' : 'Curated Sets' }}
                    </span>
                </div>

                <!-- Editorial Headline -->
                <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-light text-white tracking-tight leading-tight drop-shadow-sm">
                    {{ $isGerman ? 'Kuratierte Leder-Sets &' : 'Curated Leather Sets &' }} <span class="font-serif italic font-normal text-[#E5C287]">{{ $isGerman ? 'Atelier Deals' : 'Atelier Deals' }}</span>
                </h1>

                <!-- Subtitle (Short & Clean) -->
                <p class="text-xs sm:text-sm text-stone-200/90 font-light leading-relaxed max-w-xl mx-auto">
                    {{ $isGerman ? 'Harmonisch aufeinander abgestimmte Meisterstücke im Vorteils-Set mit Luxus-Geschenkbox.' : 'Harmoniously paired leather masterpieces in bundled sets with luxury keepsake box.' }}
                </p>

                <!-- Trust Pillars -->
                <div class="pt-1 flex flex-wrap items-center justify-center gap-3 sm:gap-5 text-[11px] font-mono text-[#EBD9B4]">
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="gift" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                        <span>{{ $isGerman ? 'Inkl. Geschenkbox' : 'Includes Keepsake Box' }}</span>
                    </span>
                    <span class="text-[#C5A16B]/40 hidden sm:inline">•</span>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="truck" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                        <span>DHL Express</span>
                    </span>
                    <span class="text-[#C5A16B]/40 hidden sm:inline">•</span>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="award" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                        <span>{{ $isGerman ? '100% Vollnarbenleder' : '100% Full-Grain Leather' }}</span>
                    </span>
                    <span class="text-[#C5A16B]/40 hidden sm:inline">•</span>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="shield" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                        <span>{{ $isGerman ? '30 Tage Rückgaberecht' : '30-Day Returns' }}</span>
                    </span>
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
                    <li class="text-stone-900 font-bold" aria-current="page">{{ $isGerman ? 'Kuratierte Sets & Deals' : 'Curated Sets & Deals' }}</li>
                </ol>
            </nav>

            <!-- Results Meta & Mobile Filter Trigger -->
            <div class="flex items-center justify-between sm:justify-end gap-4">
                <span class="text-xs font-mono text-stone-600">
                    <strong class="text-stone-900">{{ $deals->count() }}</strong> {{ $isGerman ? 'Sets verfügbar' : 'Sets Available' }}
                </span>

                <!-- Mobile Filter Toggle Button -->
                <button 
                    type="button" 
                    @click="mobileFilterOpen = !mobileFilterOpen"
                    class="lg:hidden inline-flex items-center gap-2 px-4 py-2 bg-white border border-stone-300 rounded-xl text-xs font-mono font-bold text-stone-800 shadow-xs hover:border-[#C5A16B] transition-colors"
                >
                    <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#8A1A28]"></i>
                    <span>{{ $isGerman ? 'Filter' : 'Filters' }} ({{ $activeCategory !== 'all' || $activePriceRange !== 'all' ? ($isGerman ? 'Aktiv' : 'Active') : ($isGerman ? 'Alle' : 'All') }})</span>
                </button>
            </div>
        </div>
    </div>


    <!-- =========================================================================
         SECTION 3: MAIN CONTENT (SIDEBAR + DEALS GRID)
         ========================================================================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 lg:pb-24">
        <div class="flex flex-col lg:flex-row gap-8 items-start">

            <!-- =================================================================
                 LEFT SIDEBAR FILTER (Desktop & Mobile Drawer)
                 ================================================================= -->
            <aside 
                :class="mobileFilterOpen ? 'block' : 'hidden lg:block'"
                class="w-full lg:w-72 shrink-0 sticky top-28 space-y-6 reveal-left"
            >
                <div class="bg-white rounded-3xl border border-stone-200/90 shadow-[0_4px_25px_rgba(0,0,0,0.03)] p-6 space-y-6">
                    
                    <!-- Sidebar Header with Active Reset -->
                    <div class="pb-4 border-b border-stone-200/80 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i data-lucide="filter" class="w-4 h-4 text-[#8A1A28]"></i>
                            <h2 class="font-serif text-base font-bold text-stone-900">
                                {{ $isGerman ? 'Sets filtern' : 'Filter Sets' }}
                            </h2>
                        </div>
                        @if($activeCategory !== 'all' || $activePriceRange !== 'all' || $activeSort !== 'featured')
                            <a 
                                href="{{ route('deals') }}" 
                                class="text-[11px] font-mono text-red-700 hover:underline flex items-center gap-1"
                                title="{{ $isGerman ? 'Alle Filter zurücksetzen' : 'Reset all filters' }}"
                            >
                                <i data-lucide="rotate-ccw" class="w-3 h-3"></i>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>

                    <form action="{{ route('deals') }}" method="GET" id="dealsFilterForm" class="space-y-6">

                        <!-- Category Filter -->
                        <div class="space-y-3">
                            <span class="text-[10px] font-mono uppercase tracking-widest text-[#8A1A28] font-bold block">
                                {{ $isGerman ? 'Set-Kategorie' : 'Set Category' }}
                            </span>
                            <div class="space-y-1.5 text-xs font-mono">
                                @php
                                    $categoriesList = [
                                        'all' => ['name' => $isGerman ? 'Alle kuratierten Sets' : 'All Curated Sets', 'count' => $categoryCounts['all'] ?? $deals->count()],
                                        'belts' => ['name' => $isGerman ? 'Gürtel-Kombinationen' : 'Belt Combinations', 'count' => $categoryCounts['belts'] ?? 0],
                                        'wallets' => ['name' => $isGerman ? 'Geldbörsen & Etuis' : 'Wallets & Cardholders', 'count' => $categoryCounts['wallets'] ?? 0],
                                        'handbags' => ['name' => $isGerman ? 'Taschen & Weekender Sets' : 'Bags & Weekender Sets', 'count' => $categoryCounts['handbags'] ?? 0],
                                        'accessories' => ['name' => $isGerman ? 'Accessoires Sets' : 'Accessories Sets', 'count' => $categoryCounts['accessories'] ?? 0],
                                    ];
                                @endphp

                                @foreach($categoriesList as $slug => $cat)
                                    <label class="flex items-center justify-between p-2 rounded-xl cursor-pointer transition-colors {{ $activeCategory === $slug ? 'bg-[#1E0205] text-[#E5C287] font-bold shadow-xs' : 'hover:bg-[#FAF8F5] text-stone-700' }}">
                                        <div class="flex items-center gap-2 truncate">
                                            <input 
                                                type="radio" 
                                                name="category" 
                                                value="{{ $slug }}" 
                                                {{ $activeCategory === $slug ? 'checked' : '' }}
                                                onchange="document.getElementById('dealsFilterForm').submit()"
                                                class="w-3.5 h-3.5 accent-[#8A1A28] cursor-pointer"
                                            >
                                            <span class="truncate">{{ $cat['name'] }}</span>
                                        </div>
                                        <span class="text-[10px] {{ $activeCategory === $slug ? 'text-[#E5C287]' : 'text-stone-400' }}">
                                            ({{ $cat['count'] }})
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Price Range Filter (In Euro) -->
                        <div class="pt-4 border-t border-stone-200/80 space-y-3">
                            <span class="text-[10px] font-mono uppercase tracking-widest text-[#8A1A28] font-bold block">
                                {{ $isGerman ? 'Preisspanne' : 'Price Range' }}
                            </span>
                            <div class="space-y-1.5 text-xs font-mono">
                                @php
                                    $priceTiers = [
                                        'all' => $isGerman ? 'Alle Preiskategorien' : 'All Price Ranges',
                                        'under-8k' => $isGerman ? 'Unter 1.500 €' : 'Under 1,500 €',
                                        '8k-15k' => '1.500 € – 3.000 €',
                                        'above-15k' => $isGerman ? 'Über 3.000 € (Haute Maroquinerie)' : 'Over 3,000 € (Haute Maroquinerie)',
                                    ];
                                @endphp
                                @foreach($priceTiers as $pKey => $pLabel)
                                    <label class="flex items-center gap-2 p-2 rounded-xl cursor-pointer transition-colors {{ $activePriceRange === $pKey ? 'bg-[#1E0205] text-[#E5C287] font-bold shadow-xs' : 'hover:bg-[#FAF8F5] text-stone-700' }}">
                                        <input 
                                            type="radio" 
                                            name="price_range" 
                                            value="{{ $pKey }}" 
                                            {{ $activePriceRange === $pKey ? 'checked' : '' }}
                                            onchange="document.getElementById('dealsFilterForm').submit()"
                                            class="w-3.5 h-3.5 accent-[#8A1A28] cursor-pointer"
                                        >
                                        <span>{{ $pLabel }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Sort Selection -->
                        <div class="pt-4 border-t border-stone-200/80 space-y-2">
                            <label class="text-[10px] font-mono uppercase tracking-widest text-[#8A1A28] font-bold block" for="dealSortSelect">
                                {{ $isGerman ? 'Sortierung' : 'Sort By' }}
                            </label>
                            <select 
                                id="dealSortSelect" 
                                name="sort" 
                                onchange="document.getElementById('dealsFilterForm').submit()"
                                class="w-full px-3 py-2 text-xs font-mono rounded-xl bg-[#FAF8F5] border border-stone-300 text-stone-900 focus:outline-none focus:border-[#C5A16B]"
                            >
                                <option value="featured" {{ $activeSort === 'featured' ? 'selected' : '' }}>{{ $isGerman ? 'Empfohlene Sets' : 'Featured Sets' }}</option>
                                <option value="discount" {{ $activeSort === 'discount' ? 'selected' : '' }}>{{ $isGerman ? 'Größter Preisvorteil (%)' : 'Highest Savings (%)' }}</option>
                                <option value="price_asc" {{ $activeSort === 'price_asc' ? 'selected' : '' }}>{{ $isGerman ? 'Preis: Aufsteigend' : 'Price: Low to High' }}</option>
                                <option value="price_desc" {{ $activeSort === 'price_desc' ? 'selected' : '' }}>{{ $isGerman ? 'Preis: Absteigend' : 'Price: High to Low' }}</option>
                            </select>
                        </div>

                    </form>

                    <!-- Atelier Value Guarantee Card -->
                    <div class="p-4 bg-gradient-to-br from-[#FAF7F2] to-[#F5ECE0] rounded-2xl border border-[#C5A16B]/30 space-y-2 text-xs">
                        <div class="flex items-center gap-1.5 font-bold text-[#1E0205]">
                            <i data-lucide="shield-check" class="w-4 h-4 text-[#8A1A28]"></i>
                            <span>{{ $isGerman ? 'Atelier-Versprechen' : 'Atelier Promise' }}</span>
                        </div>
                        <p class="text-[11px] text-stone-600 leading-relaxed font-light">
                            {{ $isGerman ? 'Jedes Set wird in einer mit Samt ausgekleideten, geprägten MEHAAJ-Geschenkbox geliefert. Vollständig zollfrei und versichert innerhalb der EU.' : 'Every curated set is delivered in a velvet-lined, foil-embossed MEHAAJ keepsake box. Fully duty-free and insured across the EU.' }}
                        </p>
                    </div>

                </div>
            </aside>


            <!-- =================================================================
                 RIGHT MAIN CONTENT: DEALS SHOWCASE GRID
                 ================================================================= -->
            <main class="flex-1 w-full min-w-0 space-y-6">

                @if($deals->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 reveal">
                        @foreach($deals as $deal)
                            <div 
                                id="{{ $deal->slug }}" 
                                class="group bg-white rounded-3xl border border-stone-200/90 shadow-[0_4px_25px_rgba(0,0,0,0.03)] hover:border-[#C5A16B]/50 hover:shadow-[0_12px_40px_rgba(0,0,0,0.08)] transition-all duration-500 overflow-hidden flex flex-col scroll-mt-28 reveal"
                            >
                                <!-- Top: Single High-Class Combination Image -->
                                <div class="relative w-full h-52 sm:h-56 bg-[#FAF8F5] overflow-hidden border-b border-stone-100">
                                    <a href="{{ route('deal.details', $deal->slug) }}" class="block w-full h-full">
                                        <img 
                                            src="{{ asset($deal->image ?: 'images/brand/artisan-craft.jpg') }}" 
                                            alt="{{ $deal->title }}" 
                                            class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out"
                                        >
                                    </a>
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60 group-hover:opacity-40 transition-opacity pointer-events-none"></div>

                                    <!-- Top-Left Badge -->
                                    <div class="absolute top-3 left-3 z-10">
                                        <span class="px-2.5 py-1 rounded-full bg-[#180205]/90 text-[#E5C287] text-[9.5px] font-mono font-bold uppercase tracking-wider backdrop-blur-xs border border-[#C5A16B]/40 shadow-xs">
                                            {{ $deal->badge ?: ($isGerman ? 'Kuratiertes Set' : 'Curated Set') }}
                                        </span>
                                    </div>

                                    <!-- Top-Right Savings Pill -->
                                    @if($deal->savings_amount > 0)
                                        <div class="absolute top-3 right-3 z-10">
                                            <span class="px-2.5 py-1 rounded-full bg-emerald-700/95 text-white text-[9.5px] font-mono font-bold backdrop-blur-xs shadow-xs">
                                                {{ $isGerman ? 'SPAREN SIE' : 'SAVE' }} {{ $deal->savings_percentage }}%
                                            </span>
                                        </div>
                                    @endif

                                    <!-- Bottom Gift Box Overlay -->
                                    <div class="absolute bottom-2.5 left-3 z-10 pointer-events-none">
                                        <span class="px-2.5 py-1 rounded-lg bg-black/70 backdrop-blur-xs text-[#FAF7F2] text-[10px] font-mono flex items-center gap-1.5 border border-white/10">
                                            <i data-lucide="gift" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                                            <span>{{ $isGerman ? 'Inkl. Luxus-Geschenkbox' : 'Includes Keepsake Box' }}</span>
                                        </span>
                                    </div>
                                </div>

                                <!-- Card Body -->
                                <div class="p-5 sm:p-6 flex flex-col flex-1 justify-between">
                                    <div>
                                        <!-- Tagline -->
                                        @if($deal->tagline)
                                            <span class="text-[9.5px] font-mono uppercase tracking-widest text-[#8A1A28] font-bold block mb-1">
                                                {{ $deal->tagline }}
                                            </span>
                                        @endif

                                        <!-- Deal Title -->
                                        <h3 class="font-serif text-lg font-bold text-stone-900 group-hover:text-[#8A1A28] transition-colors truncate mb-1">
                                            <a href="{{ route('deal.details', $deal->slug) }}">
                                                {{ $deal->title }}
                                            </a>
                                        </h3>

                                        <!-- Included Pieces Mini-List -->
                                        <div class="p-3 rounded-2xl bg-[#FAF8F5] border border-stone-200/80 my-3">
                                            <div class="text-[9.5px] font-mono uppercase tracking-wider text-stone-500 mb-2 flex items-center justify-between">
                                                <span>{{ $isGerman ? 'Enthaltene Meisterstücke:' : 'Included Pieces:' }}</span>
                                                <span class="text-[#8A1A28] font-bold">{{ $deal->products->count() }} {{ $isGerman ? 'Kreationen' : 'Creations' }}</span>
                                            </div>

                                            <div class="space-y-2">
                                                @foreach($deal->products as $item)
                                                    <div class="flex items-center justify-between gap-2 text-xs">
                                                        <div class="flex items-center gap-2 min-w-0">
                                                            <div class="w-8 h-8 rounded-lg overflow-hidden bg-white shrink-0 border border-stone-200">
                                                                <img src="{{ asset($item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                                            </div>
                                                            <a href="{{ route('product.details', $item->slug) }}" class="text-[11.5px] font-medium text-stone-800 truncate hover:text-[#8A1A28] transition-colors">
                                                                {{ $item->name }}
                                                            </a>
                                                        </div>
                                                        <span class="text-[10px] text-stone-500 font-mono shrink-0">
                                                            {{ number_format($item->price, 2, ',', '.') }} €
                                                        </span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Set Price vs Regular Price (Value Framing) -->
                                        <div class="flex items-center justify-between pt-1 mb-4">
                                            <div>
                                                <span class="text-[9px] uppercase tracking-wider text-stone-400 font-mono block leading-none mb-0.5">
                                                    {{ $isGerman ? 'Set-Vorteilspreis' : 'Bundle Price' }}
                                                </span>
                                                <div class="flex items-baseline gap-2">
                                                    <span class="font-serif text-xl font-bold text-[#1E0205]">
                                                        {{ number_format($deal->deal_price, 2, ',', '.') }} €
                                                    </span>
                                                    @if($deal->effective_original_price > $deal->deal_price)
                                                        <span class="text-xs text-stone-400 line-through font-mono">
                                                            {{ number_format($deal->effective_original_price, 2, ',', '.') }} €
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            @if($deal->savings_amount > 0)
                                                <div class="text-right">
                                                    <span class="text-[9px] text-stone-400 font-mono block">{{ $isGerman ? 'Ihr Ersparnis' : 'Your Savings' }}</span>
                                                    <span class="text-xs font-mono font-bold text-emerald-700">
                                                        -{{ number_format($deal->savings_amount, 2, ',', '.') }} €
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- 2 Action Buttons: View Details + Add Set to Bag -->
                                    <div class="grid grid-cols-2 gap-2.5 pt-3 border-t border-stone-100 mt-auto">
                                        <!-- Button 1: Details -->
                                        <a 
                                            href="{{ route('deal.details', $deal->slug) }}" 
                                            class="py-2.5 px-3 rounded-xl border border-stone-300 text-stone-800 hover:bg-[#FAF8F5] hover:border-stone-400 text-[11px] font-serif font-bold uppercase tracking-wider transition-colors flex items-center justify-center gap-1"
                                        >
                                            <span>Details</span>
                                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-stone-400"></i>
                                        </a>

                                        <!-- Button 2: Add Set to Bag -->
                                        <button 
                                            type="button" 
                                            @click="addDealToCart(@js($deal))" 
                                            class="py-2.5 px-3 rounded-xl bg-gradient-to-r from-[#180205] via-[#35040B] to-[#180205] hover:from-[#2A040B] hover:to-[#2A040B] text-white text-[11px] font-serif font-bold uppercase tracking-wider transition-all shadow-xs flex items-center justify-center gap-1.5 active:scale-95 cursor-pointer border border-[#C5A16B]/40"
                                        >
                                            <i data-lucide="shopping-bag" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                                            <span>{{ $isGerman ? 'Set wählen' : 'Select Set' }}</span>
                                        </button>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="py-16 text-center max-w-md mx-auto bg-white p-10 rounded-3xl border border-stone-200/90 shadow-sm reveal-scale">
                        <div class="w-16 h-16 rounded-full bg-[#FAF7F2] border border-[#C5A16B]/40 flex items-center justify-center text-[#8A1A28] mx-auto mb-4">
                            <i data-lucide="package-search" class="w-8 h-8"></i>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-stone-900 mb-2">
                            {{ $isGerman ? 'Keine passenden Sets gefunden' : 'No Matching Sets Found' }}
                        </h3>
                        <p class="text-xs text-stone-600 font-light mb-6 leading-relaxed">
                            {{ $isGerman ? 'Für die ausgewählte Preiskategorie sind aktuell keine kuratierten Kombinationen verfügbar.' : 'No curated combinations currently match your selected filters.' }}
                        </p>
                        <a 
                            href="{{ route('deals') }}" 
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#1E0205] text-white rounded-xl text-xs uppercase tracking-wider font-serif font-bold hover:bg-[#35040B] transition-colors shadow-xs"
                        >
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                            <span>{{ $isGerman ? 'Alle aktiven Sets ansehen' : 'View All Active Sets' }}</span>
                        </a>
                    </div>
                @endif

            </main>

        </div>
    </div>
</div>

<!-- ========================================================
     SCRIPT: ADD DEAL BUNDLE TO ALPINE SHOPPING BAG
     ======================================================== -->
<script>
function addDealToCart(deal) {
    if (!window.Alpine || !Alpine.store('cart')) {
        alert('Der Warenkorb wird geladen. Bitte versuchen Sie es in wenigen Sekunden erneut.');
        return;
    }

    const cart = Alpine.store('cart');
    const dealKey = `deal-${deal.id}`;
    const existing = cart.items.find(item => item.key === dealKey);

    const dealItem = {
        key: dealKey,
        id: `deal-${deal.id}`,
        name: deal.title + ' ({{ $isGerman ? 'Kuratiertes Set' : 'Curated Set' }})',
        price: Number(deal.deal_price),
        originalPrice: Number(deal.original_price || deal.deal_price),
        image: deal.image || (deal.products && deal.products[0] ? deal.products[0].image : '/images/brand/artisan-craft.jpg'),
        category: 'Atelier Set',
        variant: `${deal.products ? deal.products.length : 2} {{ $isGerman ? 'Kreationen im Set' : 'Creations in Set' }}`,
        quantity: 1
    };

    if (existing) {
        existing.quantity += 1;
    } else {
        cart.items.push(dealItem);
    }

    cart.save();
    if (window.refreshLucideIcons) {
        window.refreshLucideIcons();
    } else if (window.lucide) {
        window.lucide.createIcons();
    }

    if (window.ZunashAlert) {
        window.ZunashAlert.toast(`Set "${deal.title}" {{ $isGerman ? 'zum Warenkorb hinzugefügt.' : 'added to your bag.' }}`, 'success');
    }
    cart.isOpen = true;
}
</script>
@endsection
