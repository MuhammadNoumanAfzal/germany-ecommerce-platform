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
    $pageHeading = $activeSubName
        ? $activeSubName
        : ($activeCatObj ? $activeCatObj['name'] : ($isGerman ? 'Alle Meisterstücke' : 'All Collections'));
@endphp

@section('title', $pageHeading . ' | Maison MEHAAJ')
@section('meta_description', $isGerman ? 'Entdecken Sie die handgefertigte Kollektion von Maison MEHAAJ aus 100% zertifiziertem Vollnarbenleder.' : 'Explore the handcrafted Maison MEHAAJ leather collection sculpted from certified full-grain European hides.')
@section('canonical', url()->current())

@section('content')
<div
    x-data="{ priceOpen: false }"
    class="bg-[#FAF7F2] dark:bg-[#100103] min-h-screen text-stone-900 dark:text-stone-100"
>
    <!-- =========================================================================
         1. CLEAN MINIMAL COLLECTION HEADER (NO HEAVY HERO BANNER)
         ========================================================================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10 pb-6">
        <!-- Readable Breadcrumb -->
        <nav aria-label="Breadcrumb" class="mb-4">
            <ol class="flex flex-wrap items-center gap-2 text-sm text-stone-500 dark:text-stone-400">
                <li>
                    <a href="{{ route('home') }}" class="hover:text-stone-900 dark:hover:text-white transition-colors">
                        {{ $isGerman ? 'Startseite' : 'Home' }}
                    </a>
                </li>
                <li class="text-stone-300">/</li>
                <li>
                    <a href="{{ route('shop') }}" class="hover:text-stone-900 dark:hover:text-white transition-colors {{ !$activeCatObj && !$activeSubName ? 'text-stone-900 dark:text-white font-semibold' : '' }}">
                        {{ $isGerman ? 'Shop' : 'Shop' }}
                    </a>
                </li>
                @if($activeCatObj)
                    <li class="text-stone-300">/</li>
                    <li>
                        <a href="{{ route('category', $activeCatObj['slug']) }}" class="hover:text-stone-900 dark:hover:text-white transition-colors {{ !$activeSubName ? 'text-stone-900 dark:text-white font-semibold' : '' }}">
                            {{ $activeCatObj['name'] }}
                        </a>
                    </li>
                @endif
                @if($activeSubName)
                    <li class="text-stone-300">/</li>
                    <li class="text-stone-900 dark:text-white font-semibold" aria-current="page">{{ $activeSubName }}</li>
                @endif
            </ol>
        </nav>

        <!-- Title + Count Row -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pb-6 border-b border-stone-200 dark:border-white/10">
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl font-medium text-stone-900 dark:text-white tracking-tight">
                    {{ $pageHeading }}
                </h1>
                @if($activeCatObj && $activeSubName)
                    <p class="text-sm text-stone-500 dark:text-stone-400 mt-1">
                        {{ $activeCatObj['name'] }} &middot; {{ $products->total() }} {{ $isGerman ? 'Artikel' : \Illuminate\Support\Str::plural('Creation', $products->total()) }}
                    </p>
                @else
                    <p class="text-sm text-stone-500 dark:text-stone-400 mt-1">
                        {{ $products->total() }} {{ $isGerman ? 'handgefertigte Artikel' : \Illuminate\Support\Str::plural('Handcrafted Creation', $products->total()) }}
                    </p>
                @endif
            </div>

            <!-- Right Controls: Price Filter Popover + Sort Select -->
            <div class="flex flex-wrap items-center gap-3">
                <!-- Clean Price Filter Dropdown -->
                <div class="relative" @click.outside="priceOpen = false">
                    <button
                        type="button"
                        @click="priceOpen = !priceOpen"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white dark:bg-[#1A0307] border border-stone-200 dark:border-white/15 text-sm font-medium text-stone-800 dark:text-stone-100 hover:border-[#C5A16B] transition-colors cursor-pointer shadow-2xs"
                    >
                        <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#801B2B] dark:text-[#E5C287]"></i>
                        <span>{{ $isGerman ? 'Preisfilter' : 'Price' }}</span>
                        @if(request('min_price') || request('max_price'))
                            <span class="w-2 h-2 rounded-full bg-[#C5A16B]"></span>
                        @endif
                        <i data-lucide="chevron-down" class="w-4 h-4 text-stone-400 transition-transform" :class="priceOpen ? 'rotate-180' : ''"></i>
                    </button>

                    <div
                        x-show="priceOpen"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        class="absolute right-0 mt-2 w-72 rounded-2xl bg-white dark:bg-[#1A0307] border border-stone-200 dark:border-[#C5A16B]/30 shadow-2xl p-5 z-40"
                    >
                        <form action="{{ url()->current() }}" method="GET" class="space-y-4">
                            @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                            @if(request('subcategory'))<input type="hidden" name="subcategory" value="{{ request('subcategory') }}">@endif
                            @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif

                            <div class="text-sm font-semibold text-stone-900 dark:text-white">
                                {{ $isGerman ? 'Preisspanne (€)' : 'Price Range (€)' }}
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs text-stone-500 mb-1">Min (€)</label>
                                    <input
                                        type="number"
                                        name="min_price"
                                        value="{{ request('min_price') }}"
                                        placeholder="0"
                                        min="0"
                                        class="w-full px-3 py-2 text-sm rounded-lg bg-[#FAF8F5] dark:bg-black/30 border border-stone-200 dark:border-white/15 text-stone-900 dark:text-white focus:outline-none focus:border-[#C5A16B]"
                                    >
                                </div>
                                <div>
                                    <label class="block text-xs text-stone-500 mb-1">Max (€)</label>
                                    <input
                                        type="number"
                                        name="max_price"
                                        value="{{ request('max_price') }}"
                                        placeholder="500"
                                        min="0"
                                        class="w-full px-3 py-2 text-sm rounded-lg bg-[#FAF8F5] dark:bg-black/30 border border-stone-200 dark:border-white/15 text-stone-900 dark:text-white focus:outline-none focus:border-[#C5A16B]"
                                    >
                                </div>
                            </div>

                            <button
                                type="submit"
                                class="w-full py-2.5 rounded-xl text-xs uppercase tracking-[0.16em] font-semibold text-white transition-colors cursor-pointer"
                                style="background: #26060E;"
                            >
                                {{ $isGerman ? 'Anwenden' : 'Apply Filter' }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Clean Sort Select -->
                <form action="{{ url()->current() }}" method="GET" class="inline-flex items-center">
                    @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                    @if(request('subcategory'))<input type="hidden" name="subcategory" value="{{ request('subcategory') }}">@endif
                    @if(request('min_price'))<input type="hidden" name="min_price" value="{{ request('min_price') }}">@endif
                    @if(request('max_price'))<input type="hidden" name="max_price" value="{{ request('max_price') }}">@endif

                    <select
                        name="sort"
                        onchange="this.form.submit()"
                        aria-label="Sort products"
                        class="px-4 py-2.5 rounded-xl bg-white dark:bg-[#1A0307] border border-stone-200 dark:border-white/15 text-sm font-medium text-stone-800 dark:text-stone-100 hover:border-[#C5A16B] focus:outline-none focus:border-[#C5A16B] cursor-pointer shadow-2xs"
                    >
                        <option value="" {{ !request('sort') ? 'selected' : '' }}>{{ $isGerman ? 'Sortieren: Empfohlen' : 'Sort: Featured' }}</option>
                        <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>{{ $isGerman ? 'Neueste zuerst' : 'Newest First' }}</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>{{ $isGerman ? 'Preis: Aufsteigend' : 'Price: Low to High' }}</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>{{ $isGerman ? 'Preis: Absteigend' : 'Price: High to Low' }}</option>
                    </select>
                </form>

                @if($activeCategory !== 'all' || $activeSubSlug || request('min_price') || request('max_price') || request('sort'))
                    <a
                        href="{{ route('shop') }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl text-sm font-medium text-rose-700 hover:bg-rose-50 transition-colors"
                    >
                        <i data-lucide="x" class="w-4 h-4"></i>
                        <span>{{ $isGerman ? 'Zurücksetzen' : 'Reset' }}</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- =========================================================================
             2. CLEAN READABLE HORIZONTAL CATEGORY & SUBCATEGORY PILLS
             ========================================================================= -->
        <div class="pt-5 space-y-3">
            <!-- Top-Level Categories -->
            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('shop') }}"
                    class="px-4 py-2 rounded-full text-sm font-medium transition-all"
                    style="{{ $activeCategory === 'all' && !$activeSubSlug ? 'background: #26060E; color: #FFFFFF;' : 'background: #FFFFFF; color: #3D3530; border: 1px solid #E5DDD0;' }}"
                >
                    {{ $isGerman ? 'Alle' : 'All' }}
                </a>
                @foreach($categories as $slug => $cat)
                    <a
                        href="{{ route('category', $slug) }}"
                        class="px-4 py-2 rounded-full text-sm font-medium transition-all"
                        style="{{ $activeCategory === $slug ? 'background: #26060E; color: #FFFFFF;' : 'background: #FFFFFF; color: #3D3530; border: 1px solid #E5DDD0;' }}"
                    >
                        {{ $cat['name'] }}
                    </a>
                @endforeach
            </div>

            <!-- Subcategories Row (Shown when a Category like Men or Women is selected) -->
            @if($activeCatObj && !empty($activeCatObj['subcategories']))
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <span class="text-xs uppercase tracking-[0.16em] text-stone-400 font-semibold mr-1">
                        {{ $activeCatObj['name'] }}:
                    </span>
                    <a
                        href="{{ route('category', $activeCatObj['slug']) }}"
                        class="px-3.5 py-1.5 rounded-full text-sm transition-all"
                        style="{{ !$activeSubSlug ? 'background: #E5C287; color: #180205; font-weight: 600;' : 'background: #F4EFE6; color: #4A403A;' }}"
                    >
                        {{ $isGerman ? 'Alle' : 'All' }} {{ $activeCatObj['name'] }}
                    </a>
                    @foreach($activeCatObj['subcategories'] as $sub)
                        <a
                            href="{{ route('shop', ['category' => $activeCatObj['slug'], 'subcategory' => $sub['slug']]) }}"
                            class="px-3.5 py-1.5 rounded-full text-sm transition-all"
                            style="{{ $activeSubSlug === $sub['slug'] ? 'background: #E5C287; color: #180205; font-weight: 600;' : 'background: #F4EFE6; color: #4A403A;' }}"
                        >
                            {{ $sub['name'] }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- =========================================================================
         3. FULL-WIDTH 4-COLUMN PRODUCT GRID (ZERO SIDEBAR CLUTTER)
         ========================================================================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 pt-2">
        @if(count($products) > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @foreach($products as $product)
                    <div>
                        <x-user.components.product-card :product="$product" />
                    </div>
                @endforeach
            </div>

            @if($products->hasPages())
                <div class="mt-12 pt-8 border-t border-stone-200 dark:border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-sm text-stone-600 dark:text-stone-400">
                        {{ $isGerman ? 'Zeige' : 'Showing' }} <strong class="text-stone-900 dark:text-white">{{ $products->firstItem() }}–{{ $products->lastItem() }}</strong> {{ $isGerman ? 'von' : 'of' }} <strong class="text-stone-900 dark:text-white">{{ $products->total() }}</strong>
                    </p>
                    <nav class="flex items-center gap-1.5" aria-label="Pagination">
                        @if ($products->onFirstPage())
                            <span class="px-4 py-2 rounded-xl border border-stone-200 text-sm text-stone-400 cursor-not-allowed bg-stone-50">
                                {{ $isGerman ? 'Zurück' : 'Previous' }}
                            </span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="px-4 py-2 rounded-xl border border-stone-200 bg-white text-sm font-medium text-stone-800 hover:border-[#C5A16B] transition-colors">
                                {{ $isGerman ? 'Zurück' : 'Previous' }}
                            </a>
                        @endif

                        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                            @if ($page == $products->currentPage())
                                <span class="w-10 h-10 rounded-xl text-sm font-semibold flex items-center justify-center text-white" style="background: #26060E;">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="w-10 h-10 rounded-xl border border-stone-200 bg-white text-sm font-medium text-stone-700 hover:border-[#C5A16B] flex items-center justify-center transition-colors">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        @if ($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="px-4 py-2 rounded-xl border border-stone-200 bg-white text-sm font-medium text-stone-800 hover:border-[#C5A16B] transition-colors">
                                {{ $isGerman ? 'Weiter' : 'Next' }}
                            </a>
                        @else
                            <span class="px-4 py-2 rounded-xl border border-stone-200 text-sm text-stone-400 cursor-not-allowed bg-stone-50">
                                {{ $isGerman ? 'Weiter' : 'Next' }}
                            </span>
                        @endif
                    </nav>
                </div>
            @endif
        @else
            <div class="bg-white dark:bg-[#1A0307] rounded-2xl border border-stone-200 dark:border-white/10 p-12 text-center max-w-lg mx-auto my-8 shadow-xs">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-[#FAF7F2] border border-[#C5A16B]/30 flex items-center justify-center text-[#801B2B]">
                    <i data-lucide="shopping-bag" class="w-7 h-7"></i>
                </div>
                <h3 class="font-serif text-2xl font-medium text-stone-900 dark:text-white mb-2">
                    {{ $isGerman ? 'Noch keine Artikel in dieser Auswahl' : 'No Creations Here Yet' }}
                </h3>
                <p class="text-sm text-stone-500 dark:text-stone-400 mb-6">
                    {{ $isGerman ? 'Entdecken Sie unsere gesamte Kollektion oder setzen Sie die Filter zurück.' : 'Explore our full collection or reset your active filters.' }}
                </p>
                <a
                    href="{{ route('shop') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-xs uppercase tracking-[0.16em] font-semibold text-white transition-colors"
                    style="background: #26060E;"
                >
                    <span>{{ $isGerman ? 'Alle Kollektionen ansehen' : 'View All Collections' }}</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-[#E5C287]"></i>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
