@extends('user.layouts.app')

@php
    $rawLang = ($_COOKIE['mehaaj_lang'] ?? null) ?: request()->cookie('mehaaj_lang');
    $isGerman = ($rawLang === 'de');
    $activeSubSlug = request('subcategory');
    $activeSubName = null;
    if ($activeSubSlug) {
        $subObj = \App\Models\Subcategory::where('slug', $activeSubSlug)->first();
        $activeSubName = $subObj?->name;
    }
    $activeCatObj = ($activeCategory !== 'all' && isset($categories[$activeCategory])) ? $categories[$activeCategory] : null;
    if ($activeSubName && $activeCatObj) {
        $pageHeading = $activeCatObj['name'] . "'s " . $activeSubName;
    } elseif ($activeCatObj) {
        $pageHeading = $activeCatObj['name'] . ($isGerman ? ' Kollektion' : "'s Handcrafted Collection");
    } else {
        $pageHeading = $isGerman ? 'Handgefertigte Kollektion' : 'Handcrafted Leather Collection';
    }
    $activeFiltersCount = (request('min_price') || request('max_price') ? 1 : 0) + (request('sort') ? 1 : 0);
@endphp

@section('title', $pageHeading . ' | Maison MEHAAJ')
@section('meta_description', $isGerman ? 'Entdecken Sie die handgefertigte Kollektion von Maison MEHAAJ aus 100% zertifiziertem Vollnarbenleder.' : 'Explore the handcrafted Maison MEHAAJ leather collection sculpted from certified full-grain European hides.')
@section('canonical', url()->current())

@section('content')
<div
    x-data="{ priceOpen: false }"
    class="min-h-screen text-stone-900 dark:text-stone-100"
    style="background-color: #F7F5F0;"
>
    <!-- =========================================================================
         1. EDITORIAL COLLECTION HEADER (CLEAN LUXURY REFERENCE LAYOUT)
         ========================================================================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10 pb-5">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="mb-3">
            <ol class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-stone-500">
                <li><a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors">{{ $isGerman ? 'Startseite' : 'Home' }}</a></li>
                <li class="text-stone-300">/</li>
                <li><a href="{{ route('shop') }}" class="hover:text-stone-900 transition-colors {{ !$activeCatObj ? 'text-stone-900 font-semibold' : '' }}">Shop</a></li>
                @if($activeCatObj)
                    <li class="text-stone-300">/</li>
                    <li><a href="{{ route('category', $activeCatObj['slug']) }}" class="hover:text-stone-900 transition-colors {{ !$activeSubName ? 'text-stone-900 font-semibold' : '' }}">{{ $activeCatObj['name'] }}</a></li>
                @endif
                @if($activeSubName)
                    <li class="text-stone-300">/</li>
                    <li class="text-stone-900 font-semibold" aria-current="page">{{ $activeSubName }}</li>
                @endif
            </ol>
        </nav>

        <!-- Title + Right Filter/Sort/Price Pills -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-6 border-b border-[#E6DFD3]">
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl font-normal text-[#1A0408] tracking-tight leading-tight">
                    {{ $pageHeading }}
                </h1>
                <p class="text-sm text-stone-500 mt-1.5 font-normal">
                    {{ $products->total() }} {{ $isGerman ? 'handgefertigte Stücke — aus europäischem Vollnarbenleder.' : 'Masterpiece Creations — Hand-stitched in limited batches from full-grain heritage leather.' }}
                </p>
            </div>

            <!-- Right 3 Clean Pill Controls -->
            <div class="flex flex-wrap items-center gap-2.5">
                @if($activeCategory !== 'all' || $activeSubSlug || $activeFiltersCount > 0)
                    <a
                        href="{{ route('shop') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-[#E2DAD0] text-xs sm:text-sm font-medium text-stone-800 hover:border-[#26060E] transition-colors"
                    >
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-stone-500"></i>
                        <span>{{ $isGerman ? 'Zurücksetzen' : 'Reset' }}</span>
                    </a>
                @endif

                <!-- Sort Pill -->
                <form action="{{ url()->current() }}" method="GET" class="inline-flex">
                    @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                    @if(request('subcategory'))<input type="hidden" name="subcategory" value="{{ request('subcategory') }}">@endif
                    @if(request('min_price'))<input type="hidden" name="min_price" value="{{ request('min_price') }}">@endif
                    @if(request('max_price'))<input type="hidden" name="max_price" value="{{ request('max_price') }}">@endif
                    <select
                        name="sort"
                        onchange="this.form.submit()"
                        aria-label="Sort products"
                        class="px-4 py-2 rounded-xl bg-white border border-[#E2DAD0] text-xs sm:text-sm font-medium text-stone-800 hover:border-[#C5A16B] focus:outline-none cursor-pointer"
                    >
                        <option value="" {{ !request('sort') ? 'selected' : '' }}>{{ $isGerman ? 'Sortieren: Empfohlen' : 'Sort: Featured' }}</option>
                        <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>{{ $isGerman ? 'Neueste' : 'Sort: Newest' }}</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>{{ $isGerman ? 'Preis: Aufsteigend' : 'Price: Low to High' }}</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>{{ $isGerman ? 'Preis: Absteigend' : 'Price: High to Low' }}</option>
                    </select>
                </form>

                <!-- Price Dropdown Pill -->
                <div class="relative" @click.outside="priceOpen = false">
                    <button
                        type="button"
                        @click="priceOpen = !priceOpen"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-[#E2DAD0] text-xs sm:text-sm font-medium text-stone-800 hover:border-[#C5A16B] transition-colors cursor-pointer"
                    >
                        <span>{{ request('min_price') || request('max_price') ? ('€' . (request('min_price') ?: 0) . '–€' . (request('max_price') ?: '∞')) : ($isGerman ? 'Preis: Alle' : 'Price: All') }}</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-stone-400"></i>
                    </button>

                    <div
                        x-show="priceOpen"
                        x-cloak
                        class="absolute right-0 mt-2 w-64 rounded-2xl bg-white border border-[#E2DAD0] shadow-xl p-4 z-40"
                    >
                        <form action="{{ url()->current() }}" method="GET" class="space-y-3">
                            @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                            @if(request('subcategory'))<input type="hidden" name="subcategory" value="{{ request('subcategory') }}">@endif
                            @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
                            <div class="grid grid-cols-2 gap-2.5">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min €" min="0" class="w-full px-3 py-2 text-xs rounded-lg bg-[#FAF8F5] border border-stone-200 focus:outline-none focus:border-[#C5A16B]">
                                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max €" min="0" class="w-full px-3 py-2 text-xs rounded-lg bg-[#FAF8F5] border border-stone-200 focus:outline-none focus:border-[#C5A16B]">
                            </div>
                            <button type="submit" class="w-full py-2 rounded-lg text-xs uppercase tracking-wider font-semibold text-white cursor-pointer" style="background: #26060E;">
                                {{ $isGerman ? 'Anwenden' : 'Apply' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- =========================================================================
             2. HORIZONTAL CATEGORY / SUBCATEGORY PILL STRIP + ITEM COUNT
             ========================================================================= -->
        <div class="pt-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                @if($activeCatObj && !empty($activeCatObj['subcategories']))
                    <span class="text-xs uppercase tracking-[0.14em] text-stone-500 font-semibold mr-1">
                        {{ $activeCatObj['name'] }}:
                    </span>
                    <a
                        href="{{ route('category', $activeCatObj['slug']) }}"
                        class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-all"
                        style="{{ !$activeSubSlug ? 'background: #2B070E; color: #FFFFFF;' : 'background: #EFECE6; color: #3D3530;' }}"
                    >
                        All {{ $activeCatObj['name'] }}
                    </a>
                    @foreach($activeCatObj['subcategories'] as $sub)
                        <a
                            href="{{ route('shop', ['category' => $activeCatObj['slug'], 'subcategory' => $sub['slug']]) }}"
                            class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-all"
                            style="{{ $activeSubSlug === $sub['slug'] ? 'background: #2B070E; color: #FFFFFF;' : 'background: #EFECE6; color: #3D3530;' }}"
                        >
                            {{ $sub['name'] }}
                        </a>
                    @endforeach
                @else
                    <a
                        href="{{ route('shop') }}"
                        class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-all"
                        style="{{ $activeCategory === 'all' ? 'background: #2B070E; color: #FFFFFF;' : 'background: #EFECE6; color: #3D3530;' }}"
                    >
                        {{ $isGerman ? 'Alle' : 'All Collections' }}
                    </a>
                    @foreach($categories as $slug => $cat)
                        <a
                            href="{{ route('category', $slug) }}"
                            class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-all"
                            style="{{ $activeCategory === $slug ? 'background: #2B070E; color: #FFFFFF;' : 'background: #EFECE6; color: #3D3530;' }}"
                        >
                            {{ $cat['name'] }}
                        </a>
                    @endforeach
                @endif
            </div>

            <span class="text-xs sm:text-sm text-stone-500 font-medium">
                {{ $products->total() }} {{ $isGerman ? 'Artikel' : \Illuminate\Support\Str::plural('Item', $products->total()) }}
            </span>
        </div>
    </div>

    <!-- =========================================================================
         3. BORDERLESS EDITORIAL 4-COLUMN PRODUCT GRID (PURE QUIET LUXURY)
         ========================================================================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 pt-3">
        @if(count($products) > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-x-5 gap-y-8 sm:gap-x-6 sm:gap-y-10">
                @foreach($products as $item)
                    @php
                        $p = is_array($item) ? $item : $item->toArray();
                        $primaryImg = !empty($p['image']) ? asset(ltrim($p['image'], '/')) : asset('images/brand/mehaaj-atelier-feature.webp');
                        $gallery = is_array($p['gallery'] ?? null) ? $p['gallery'] : [];
                        $hoverImg = count($gallery) > 1 ? asset(ltrim($gallery[1], '/')) : null;
                    @endphp
                    <div class="group flex flex-col">
                        <!-- Pure Borderless Rounded Photo -->
                        <div class="relative aspect-square w-full rounded-2xl overflow-hidden bg-[#EAE5DC] mb-3.5">
                            <a href="{{ route('product.details', $p['slug']) }}" class="block w-full h-full">
                                <img
                                    src="{{ $primaryImg }}"
                                    alt="{{ $p['name'] }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105"
                                >
                                @if($hoverImg)
                                    <img
                                        src="{{ $hoverImg }}"
                                        alt="{{ $p['name'] }}"
                                        loading="lazy"
                                        class="absolute inset-0 w-full h-full object-cover object-center opacity-0 group-hover:opacity-100 transition-opacity duration-500"
                                    >
                                @endif
                            </a>

                            @if(!empty($p['badge']))
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-[10px] uppercase tracking-[0.14em] font-semibold text-white backdrop-blur-md" style="background: rgba(24, 16, 14, 0.78);">
                                    {{ $p['badge'] }}
                                </span>
                            @endif

                            <!-- Clean Circular Wishlist Button -->
                            <button
                                type="button"
                                @click.prevent="$store.wishlist && $store.wishlist.toggle({ id: {{ $p['id'] }}, name: @js($p['name']), slug: @js($p['slug']), price: {{ (float)$p['price'] }}, image: @js($primaryImg) })"
                                class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 hover:bg-white text-stone-700 flex items-center justify-center shadow-sm transition-transform hover:scale-105 cursor-pointer"
                                aria-label="Save to wishlist"
                            >
                                <i data-lucide="heart" class="w-4 h-4" :class="$store.wishlist && $store.wishlist.has({{ $p['id'] }}) ? 'fill-[#801B2B] text-[#801B2B]' : ''"></i>
                            </button>
                        </div>

                        <!-- Minimalist Editorial Info Directly on Alabaster Canvas -->
                        <a href="{{ route('product.details', $p['slug']) }}" class="space-y-1 block">
                            <h3 class="font-serif text-base sm:text-[17px] font-medium text-[#1A0408] group-hover:text-[#801B2B] transition-colors leading-snug line-clamp-1">
                                {{ $p['name'] }}
                            </h3>
                            @if(!empty($p['short_description']))
                                <p class="text-xs text-stone-500 font-normal line-clamp-1">
                                    {{ $p['short_description'] }}
                                </p>
                            @endif
                            <div class="pt-1 flex items-center justify-between gap-2">
                                <div class="flex items-baseline gap-2">
                                    <span class="text-sm font-semibold text-[#1A0408]">
                                        {{ number_format((float)$p['price'], 2, ',', '.') }} €
                                    </span>
                                    @if(!empty($p['original_price']) && (float)$p['original_price'] > (float)$p['price'])
                                        <span class="text-xs text-stone-400 line-through">
                                            {{ number_format((float)$p['original_price'], 2, ',', '.') }} €
                                        </span>
                                    @endif
                                </div>
                                @if(!empty($p['colors']) && is_array($p['colors']))
                                    <div class="flex items-center gap-1">
                                        @foreach(array_slice($p['colors'], 0, 3) as $c)
                                            <span class="w-3 h-3 rounded-full border border-black/15" style="background: {{ $c['hex'] ?? '#4A2C2A' }};" title="{{ $c['name'] ?? '' }}"></span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            @if($products->hasPages())
                <div class="mt-12 pt-8 border-t border-[#E6DFD3] flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-sm text-stone-500">
                        {{ $isGerman ? 'Zeige' : 'Showing' }} <strong class="text-stone-900">{{ $products->firstItem() }}–{{ $products->lastItem() }}</strong> {{ $isGerman ? 'von' : 'of' }} <strong class="text-stone-900">{{ $products->total() }}</strong>
                    </p>
                    <nav class="flex items-center gap-1.5" aria-label="Pagination">
                        @if ($products->onFirstPage())
                            <span class="px-4 py-2 rounded-xl border border-[#E2DAD0] text-sm text-stone-400 cursor-not-allowed">{{ $isGerman ? 'Zurück' : 'Previous' }}</span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="px-4 py-2 rounded-xl border border-[#E2DAD0] bg-white text-sm font-medium text-stone-800 hover:border-[#26060E]">{{ $isGerman ? 'Zurück' : 'Previous' }}</a>
                        @endif
                        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                            @if ($page == $products->currentPage())
                                <span class="w-9 h-9 rounded-xl text-sm font-semibold flex items-center justify-center text-white" style="background: #26060E;">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="w-9 h-9 rounded-xl border border-[#E2DAD0] bg-white text-sm font-medium text-stone-700 hover:border-[#26060E] flex items-center justify-center">{{ $page }}</a>
                            @endif
                        @endforeach
                        @if ($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="px-4 py-2 rounded-xl border border-[#E2DAD0] bg-white text-sm font-medium text-stone-800 hover:border-[#26060E]">{{ $isGerman ? 'Weiter' : 'Next' }}</a>
                        @else
                            <span class="px-4 py-2 rounded-xl border border-[#E2DAD0] text-sm text-stone-400 cursor-not-allowed">{{ $isGerman ? 'Weiter' : 'Next' }}</span>
                        @endif
                    </nav>
                </div>
            @endif
        @else
            <div class="bg-white rounded-2xl border border-[#E6DFD3] p-12 text-center max-w-lg mx-auto my-8">
                <h3 class="font-serif text-2xl font-medium text-[#1A0408] mb-2">
                    {{ $isGerman ? 'Noch keine Artikel in dieser Auswahl' : 'No Creations Here Yet' }}
                </h3>
                <p class="text-sm text-stone-500 mb-6">
                    {{ $isGerman ? 'Entdecken Sie unsere gesamte Kollektion oder setzen Sie die Filter zurück.' : 'Explore our full collection or reset your active filters.' }}
                </p>
                <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-xs uppercase tracking-[0.16em] font-semibold text-white" style="background: #26060E;">
                    <span>{{ $isGerman ? 'Alle Kollektionen' : 'View All Collections' }}</span>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
