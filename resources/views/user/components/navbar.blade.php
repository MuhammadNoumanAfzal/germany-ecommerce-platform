<header 
    x-data="{ 
        mobileMenuOpen: false, 
        searchOpen: false, 
        searchQuery: '',
        searchLoading: false,
        searchResults: { products: [], categories: [], total: 0 },
        searchTimer: null,
        onSearchInput() {
            if (this.searchQuery.trim().length < 1) {
                this.searchResults = { products: [], categories: [], total: 0 };
                return;
            }
            this.searchLoading = true;
            clearTimeout(this.searchTimer);
            this.searchTimer = setTimeout(() => {
                fetch('{{ route('search.live') }}?q=' + encodeURIComponent(this.searchQuery))
                    .then(res => res.json())
                    .then(data => {
                        this.searchResults = data;
                        this.searchLoading = false;
                        this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                    })
                    .catch(() => { this.searchLoading = false; });
            }, 200);
        },
        applyPopular(term) {
            this.searchQuery = term;
            this.onSearchInput();
        },
        collectionsOpen: false,
        mobileCollectionsOpen: true,
        hoverTimer: null,
        openCollections() {
            if (this.hoverTimer) clearTimeout(this.hoverTimer);
            this.collectionsOpen = true;
        },
        closeCollections() {
            if (this.hoverTimer) clearTimeout(this.hoverTimer);
            this.hoverTimer = setTimeout(() => {
                this.collectionsOpen = false;
            }, 250);
        },
        toggleCollections() {
            if (this.hoverTimer) clearTimeout(this.hoverTimer);
            this.collectionsOpen = !this.collectionsOpen;
        },
        isScrolled: false,
        isHome: {{ request()->routeIs('home') ? 'true' : 'false' }}
    }" 
    @scroll.window="isScrolled = (window.pageYOffset > 25)"
    class="transition-all duration-300 w-full inset-x-0 z-40 no-print print:hidden notranslate"
    translate="no"
    :class="{
        'fixed top-0 left-0 right-0': isHome,
        'sticky top-0 left-0 right-0': !isHome,
        'bg-gradient-to-b from-black/80 via-black/40 to-transparent dark:from-[#140105] dark:via-[#140105] dark:to-[#140105] dark:bg-[#140105] text-white border-b border-transparent dark:border-[#C5A16B]/25': isHome && !isScrolled,
        'bg-white/95 dark:bg-[#140105] backdrop-blur-md shadow-xs border-b border-ivory-300/80 dark:border-[#C5A16B]/25 text-espresso-900 dark:text-[#FAF7F2]': !isHome || isScrolled
    }"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative bg-transparent" @click.outside="collectionsOpen = false">
        <div class="flex items-center justify-between h-16 lg:h-20 transition-all duration-200">
            
            <!-- Mobile Left Controls: Back Button on inner pages + Menu Toggle -->
            <div class="flex items-center gap-1 lg:hidden">
                @if(!request()->routeIs('home'))
                    <button 
                        type="button" 
                        onclick="window.history.length > 1 ? window.history.back() : window.location.href='{{ route('home') }}'"
                        class="w-10 h-10 rounded-full hover:text-gold-600 transition-colors focus:outline-none flex items-center justify-center cursor-pointer"
                        :class="(isHome && !isScrolled) ? 'text-white hover:bg-white/15' : 'text-espresso-900 dark:text-ivory-200 hover:bg-ivory-100 dark:hover:bg-white/5'"
                        aria-label="Go back to previous page"
                        title="Back"
                    >
                        <i data-lucide="arrow-left" class="w-5 h-5"></i>
                    </button>
                @endif
                <button 
                    type="button" 
                    @click="mobileMenuOpen = !mobileMenuOpen" 
                    class="w-10 h-10 rounded-full flex items-center justify-center focus:outline-none transition-colors cursor-pointer"
                    :class="(isHome && !isScrolled) ? 'text-white hover:text-gold-300 hover:bg-white/15' : 'text-espresso-900 dark:text-ivory-200 hover:text-gold-600 hover:bg-ivory-100 dark:hover:bg-white/5'"
                    aria-label="Toggle navigation menu"
                >
                    <i data-lucide="menu" x-show="!mobileMenuOpen" class="w-5 h-5"></i>
                    <i data-lucide="x" x-show="mobileMenuOpen" x-cloak class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Brand Logo (Centered on Mobile, Left-aligned on Desktop) -->
            <div class="flex-shrink-0 flex items-center py-2">
                <a href="{{ route('home') }}" class="group inline-flex items-center transition-all duration-300 hover:opacity-95 focus:outline-none" aria-label="Mehaaj Home">
                    <!-- White Logo: Shown when transparent on Hero OR in Dark Mode -->
                    <picture :class="(isHome && !isScrolled) ? 'inline-block' : 'hidden dark:inline-block'">
                        @if(file_exists(public_path('images/logo-white.webp')))
                            <source srcset="{{ asset('images/logo-white.webp') }}" type="image/webp">
                        @endif
                        <img 
                            src="{{ asset('images/logo-white.png') }}" 
                            alt="Mehaaj" 
                            class="h-9 sm:h-11 lg:h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-[1.02] drop-shadow-sm"
                            loading="eager"
                        >
                    </picture>

                    <!-- Red Logo: Shown in Light Mode when scrolled or on inner pages -->
                    <picture :class="(isHome && !isScrolled) ? 'hidden' : 'inline-block dark:hidden'">
                        @if(file_exists(public_path('images/logo.webp')))
                            <source srcset="{{ asset('images/logo.webp') }}" type="image/webp">
                        @endif
                        <img 
                            src="{{ asset('images/logo.png') }}" 
                            alt="Mehaaj" 
                            class="h-9 sm:h-11 lg:h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-[1.02]"
                            loading="eager"
                        >
                    </picture>
                </a>
            </div>

            <!-- Desktop Navigation Links (Clean, Balanced & Spaced) -->
            <nav class="hidden lg:flex items-center space-x-6 xl:space-x-8">
                <a 
                    href="{{ route('home') }}" 
                    class="text-[11px] xl:text-xs uppercase tracking-[0.15em] font-medium transition-colors duration-200 relative py-2"
                    :class="(isHome && !isScrolled) 
                        ? '{{ request()->routeIs('home') ? 'text-gold-300 font-bold after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-gold-400 after:rounded-full drop-shadow-sm' : 'text-white/90 hover:text-gold-300 drop-shadow-sm' }}' 
                        : '{{ request()->routeIs('home') ? 'text-gold-700 dark:text-gold-400 font-bold after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-gold-500 after:rounded-full' : 'text-espresso-800 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold' }}'"
                >
                    {{ __m('nav.home', $currentLang ?? 'de') }}
                </a>

                <!-- Scalable Mega-Menu with Zero-Glitch Hover & Click Support -->
                <div 
                    @mouseenter="openCollections()"
                    @mouseleave="closeCollections()"
                >
                    <button 
                        type="button" 
                        @click="toggleCollections()"
                        class="text-[11px] xl:text-xs uppercase tracking-[0.15em] font-medium transition-colors duration-200 flex items-center gap-1.5 py-6 focus:outline-none relative cursor-pointer"
                        :class="collectionsOpen || {{ request()->is('category*') ? 'true' : 'false' }} 
                            ? ((isHome && !isScrolled) ? 'text-gold-300 font-bold after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-gold-400 after:rounded-full drop-shadow-sm' : 'text-gold-700 dark:text-gold-400 font-bold after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-gold-500 after:rounded-full') 
                            : ((isHome && !isScrolled) ? 'text-white/90 hover:text-gold-300 drop-shadow-sm' : 'text-espresso-800 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold')"
                        aria-label="Toggle collections menu"
                        aria-expanded="false"
                        :aria-expanded="collectionsOpen ? 'true' : 'false'"
                    >
                        <span>{{ __m('nav.collections', $currentLang ?? 'de') }}</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="collectionsOpen ? 'rotate-180 text-gold-400' : ''"></i>
                    </button>

                    <!-- Full-Width Luxury Mega-Menu Dropdown (Maison MEHAAJ Velvet Maroon & Gold Theme) -->
                    @php
                        $megaCategories = \App\Models\Category::with(['subcategories'])->withCount('products')->orderByRaw('products_count DESC, sort_order ASC')->take(3)->get();
                        $totalCreationsCount = \App\Models\Product::count();
                        $spotlightProduct = \App\Models\Product::where('is_bestseller', true)->orWhere('is_new', true)->first() ?: \App\Models\Product::first();
                    @endphp
                    <div 
                        x-show="collectionsOpen"
                        x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-1 pointer-events-none"
                        x-transition:enter-end="opacity-100 translate-y-0 pointer-events-auto"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        class="absolute top-full left-4 right-4 sm:left-6 sm:right-6 lg:left-8 lg:right-8 mt-1 bg-gradient-to-b from-[#180205] via-[#2A040B] to-[#180205] border border-[#C5A16B]/40 rounded-3xl shadow-[0_25px_60px_-15px_rgba(0,0,0,0.85)] z-50 pt-7 pb-0 px-8 overflow-hidden text-amber-50 backdrop-blur-xl before:absolute before:-top-6 before:left-0 before:right-0 before:h-6 before:content-['']"
                        @mouseenter="openCollections()"
                        @mouseleave="closeCollections()"
                    >
                        <!-- Ambient Radial Glows -->
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_25%,rgba(197,161,107,0.12)_0,transparent_55%)] pointer-events-none"></div>
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_75%,rgba(197,161,107,0.08)_0,transparent_50%)] pointer-events-none"></div>

                        <div class="grid grid-cols-12 gap-8 pb-7 items-stretch relative z-10">
                            @if($megaCategories->isNotEmpty())
                                <!-- Left Column: 3 Category Lists (8 Cols) -->
                                <div class="col-span-8 grid grid-cols-3 gap-6">
                                    @foreach($megaCategories as $cat)
                                        <div class="space-y-3">
                                            <a href="{{ route('category', $cat->slug) }}" class="group flex items-center justify-between pb-2.5 border-b border-[#C5A16B]/20">
                                                <h4 class="font-serif text-sm font-bold uppercase tracking-wider text-[#FAF7F2] group-hover:text-[#E5C287] transition-colors truncate">
                                                    {{ $cat->name }}
                                                </h4>
                                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#C5A16B] transition-transform group-hover:translate-x-1 shrink-0"></i>
                                            </a>

                                            @if($cat->subcategories->isNotEmpty())
                                                <ul class="space-y-1 text-xs">
                                                    @foreach($cat->subcategories->take(4) as $sub)
                                                        <li>
                                                            <a href="{{ route('shop', ['category' => $cat->slug, 'subcategory' => $sub->slug]) }}" class="text-amber-100/80 hover:text-white hover:bg-white/10 px-2.5 py-1.5 rounded-lg font-medium transition-all block">
                                                                {{ $sub->name }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                    <li class="pt-2">
                                                        <a href="{{ route('category', $cat->slug) }}" class="text-[11px] font-mono font-bold text-[#E5C287] hover:text-white uppercase tracking-wider flex items-center gap-1.5 px-2.5">
                                                            <span>
                                                                @if($cat->products_count > 0)
                                                                    Alle {{ $cat->name }} ({{ $cat->products_count }})
                                                                @else
                                                                    Kollektion ansehen
                                                                @endif
                                                            </span>
                                                            <i data-lucide="arrow-right" class="w-3 h-3"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            @elseif($cat->tagline)
                                                <p class="text-xs text-amber-200/60 font-light italic leading-relaxed px-1">
                                                    {{ $cat->tagline }}
                                                </p>
                                                <div class="pt-2">
                                                    <a href="{{ route('category', $cat->slug) }}" class="text-[11px] font-mono font-bold text-[#E5C287] hover:text-white uppercase tracking-wider flex items-center gap-1.5 px-1">
                                                        <span>Kollektion ansehen</span>
                                                        <i data-lucide="arrow-right" class="w-3 h-3"></i>
                                                    </a>
                                                </div>
                                            @else
                                                <div class="pt-1">
                                                    <a href="{{ route('category', $cat->slug) }}" class="text-[11px] font-mono font-bold text-[#E5C287] hover:text-white uppercase tracking-wider flex items-center gap-1.5 px-1">
                                                        <span>Kollektion ansehen</span>
                                                        <i data-lucide="arrow-right" class="w-3 h-3"></i>
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Right Column: Atelier Spotlight Card (4 Cols) -->
                                @if($spotlightProduct)
                                    <div class="col-span-4 bg-white/[0.06] border border-[#C5A16B]/30 rounded-2xl p-4 sm:p-5 backdrop-blur-md flex flex-col justify-between shadow-lg">
                                        <div>
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="text-[10px] uppercase tracking-widest text-[#E5C287] font-mono font-bold">
                                                    Maison MEHAAJ • Highlight
                                                </span>
                                                @if($spotlightProduct->badge)
                                                    <span class="text-[9.5px] uppercase font-mono tracking-wider text-emerald-300 bg-emerald-950/80 border border-emerald-500/30 px-2 py-0.5 rounded-full font-bold">
                                                        {{ $spotlightProduct->badge }}
                                                    </span>
                                                @endif
                                            </div>
                                            <h5 class="font-serif text-base font-bold text-[#FAF7F2] mb-1 truncate">
                                                {{ $spotlightProduct->name }}
                                            </h5>
                                            <p class="text-[11px] text-amber-100/75 leading-relaxed line-clamp-1 mb-3 font-light">
                                                {{ $spotlightProduct->short_description ?: $spotlightProduct->tagline ?: 'Handgefertigtes Meisterstück aus 100% Vollnarbenleder.' }}
                                            </p>
                                            @if($spotlightProduct->image)
                                                <div class="aspect-[16/10] rounded-xl overflow-hidden bg-black/40 mb-3 border border-[#C5A16B]/30 shadow-inner">
                                                    <img 
                                                        src="{{ $spotlightProduct->image }}" 
                                                        alt="{{ $spotlightProduct->name }}" 
                                                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                                                    >
                                                </div>
                                            @endif
                                        </div>
                                        <a 
                                            href="{{ route('product.details', $spotlightProduct->slug) }}" 
                                            class="w-full py-2.5 bg-gradient-to-r from-[#C5A16B] via-[#E5C287] to-[#C5A16B] hover:brightness-110 text-[#1E0205] text-xs uppercase tracking-wider font-serif font-bold rounded-xl text-center block transition-all shadow-lg border border-[#E5C287] active:scale-95"
                                        >
                                            Meisterstück ansehen • {{ number_format($spotlightProduct->price, 2, ',', '.') }} €
                                        </a>
                                    </div>
                                @endif
                            @else
                                <div class="col-span-12 py-8 text-center space-y-2">
                                    <p class="font-serif text-sm text-amber-100/90">
                                        Atelier-Kollektionen werden derzeit vorbereitet.
                                    </p>
                                    <a href="{{ route('shop') }}" class="inline-flex items-center gap-1.5 text-xs uppercase tracking-widest font-bold text-[#E5C287] hover:underline">
                                        <span>Gesamten Katalog ansehen</span>
                                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Mega Menu Bottom Reassurance Bar -->
                        <div class="-mx-8 py-3.5 px-8 bg-black/40 border-t border-[#C5A16B]/20 flex items-center justify-between text-xs text-amber-200/80 font-mono relative z-10">
                            <div class="flex items-center gap-6">
                                <span class="flex items-center gap-2 font-medium">
                                    <i data-lucide="award" class="w-4 h-4 text-[#C5A16B]"></i>
                                    100% DIN-zertifiziertes Vollnarbenleder
                                </span>
                                <span class="flex items-center gap-2 font-medium">
                                    <i data-lucide="truck" class="w-4 h-4 text-[#C5A16B]"></i>
                                    Kostenloser DHL Expressversand (DE &amp; EU)
                                </span>
                                <span class="hidden md:flex items-center gap-2 font-medium">
                                    <i data-lucide="shield-check" class="w-4 h-4 text-[#C5A16B]"></i>
                                    30 Tage EU-Rückgaberecht
                                </span>
                            </div>
                            <a href="{{ route('shop') }}" class="font-bold text-[#E5C287] hover:text-white uppercase tracking-wider text-xs flex items-center gap-1.5 group">
                                <span>Alle Meisterstücke ({{ $totalCreationsCount }})</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <a 
                    href="{{ route('shop') }}" 
                    class="text-[11px] xl:text-xs uppercase tracking-[0.15em] font-medium transition-colors duration-200 relative py-2"
                    :class="(isHome && !isScrolled) 
                        ? '{{ request()->routeIs('shop') && !request()->has('sort') ? 'text-gold-300 font-bold after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-gold-400 after:rounded-full drop-shadow-sm' : 'text-white/90 hover:text-gold-300 drop-shadow-sm' }}' 
                        : '{{ request()->routeIs('shop') && !request()->has('sort') ? 'text-gold-700 dark:text-gold-400 font-bold after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-gold-500 after:rounded-full' : 'text-espresso-800 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold' }}'"
                >
                    {{ __m('nav.shop_all', $currentLang ?? 'de') }}
                </a>

                <a 
                    href="{{ route('deals') }}" 
                    class="text-[11px] xl:text-xs uppercase tracking-[0.15em] font-medium transition-colors duration-200 flex items-center gap-1.5 relative py-2"
                    :class="(isHome && !isScrolled) 
                        ? '{{ request()->routeIs('deals*') ? 'text-gold-300 font-bold after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-gold-400 after:rounded-full drop-shadow-sm' : 'text-white/90 hover:text-gold-300 drop-shadow-sm' }}' 
                        : '{{ request()->routeIs('deals*') ? 'text-gold-700 dark:text-gold-400 font-bold after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-gold-500 after:rounded-full' : 'text-espresso-800 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold' }}'"
                >
                    <span>{{ __m('nav.deals', $currentLang ?? 'de') }}</span>
                    <span class="px-1.5 py-0.5 text-[9px] font-bold tracking-wider uppercase rounded-full"
                          :class="(isHome && !isScrolled) ? 'bg-gold/25 text-gold-200 border border-gold/40' : 'bg-gold/15 text-gold-700 dark:text-gold-300 border border-gold/20'">Sale</span>
                </a>

                <a 
                    href="{{ route('about') }}" 
                    class="text-[11px] xl:text-xs uppercase tracking-[0.15em] font-medium transition-colors duration-200 relative py-2"
                    :class="(isHome && !isScrolled) 
                        ? '{{ request()->routeIs('about') ? 'text-gold-300 font-bold after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-gold-400 after:rounded-full drop-shadow-sm' : 'text-white/90 hover:text-gold-300 drop-shadow-sm' }}' 
                        : '{{ request()->routeIs('about') ? 'text-gold-700 dark:text-gold-400 font-bold after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-gold-500 after:rounded-full' : 'text-espresso-800 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold' }}'"
                >
                    {{ __m('nav.our_story', $currentLang ?? 'de') }}
                </a>

                <a 
                    href="{{ route('contact') }}" 
                    class="text-[11px] xl:text-xs uppercase tracking-[0.15em] font-medium transition-colors duration-200 relative py-2"
                    :class="(isHome && !isScrolled) 
                        ? '{{ request()->routeIs('contact') ? 'text-gold-300 font-bold after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-gold-400 after:rounded-full drop-shadow-sm' : 'text-white/90 hover:text-gold-300 drop-shadow-sm' }}' 
                        : '{{ request()->routeIs('contact') ? 'text-gold-700 dark:text-gold-400 font-bold after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-gold-500 after:rounded-full' : 'text-espresso-800 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold' }}'"
                >
                    {{ __m('nav.contact', $currentLang ?? 'de') }}
                </a>

                <a 
                    href="{{ route('track-order') }}" 
                    class="text-[11px] xl:text-xs uppercase tracking-[0.15em] font-medium transition-colors duration-200 flex items-center gap-1.5 relative py-2"
                    :class="(isHome && !isScrolled) 
                        ? '{{ request()->routeIs('track-order') ? 'text-gold-300 font-bold after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-gold-400 after:rounded-full drop-shadow-sm' : 'text-white/90 hover:text-gold-300 drop-shadow-sm' }}' 
                        : '{{ request()->routeIs('track-order') ? 'text-gold-700 dark:text-gold-400 font-bold after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-gold-500 after:rounded-full' : 'text-espresso-800 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold' }}'"
                >
                    <i data-lucide="compass" class="w-3.5 h-3.5 text-gold-400"></i>
                    <span>{{ __m('nav.track_order', $currentLang ?? 'de') }}</span>
                </a>
            </nav>

            <!-- Right Action Icons (Uniform, Balanced Tactile Buttons) -->
            <div class="flex items-center gap-1 sm:gap-2">
                
                <!-- Search Button -->
                <button 
                    type="button" 
                    @click="searchOpen = !searchOpen" 
                    class="w-10 h-10 rounded-full flex items-center justify-center transition-colors focus:outline-none cursor-pointer"
                    :class="(isHome && !isScrolled) ? 'text-white hover:text-gold-300 hover:bg-white/15 drop-shadow-sm' : 'text-espresso-900 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold hover:bg-ivory-100 dark:hover:bg-white/10'"
                    aria-label="Search catalog"
                    title="Search"
                >
                    <i data-lucide="search" class="w-[19px] h-[19px]"></i>
                </button>

                <!-- Wishlist Icon with Dynamic Badge (Desktop & Tablet only) -->
                <a 
                    href="{{ route('wishlist') }}" 
                    class="relative w-10 h-10 rounded-full hidden md:flex items-center justify-center transition-colors focus:outline-none"
                    :class="(isHome && !isScrolled) ? 'text-white hover:text-gold-300 hover:bg-white/15 drop-shadow-sm' : 'text-espresso-900 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold hover:bg-ivory-100 dark:hover:bg-white/10'"
                    aria-label="Wishlist"
                    title="Wishlist"
                >
                    <i data-lucide="heart" class="w-[19px] h-[19px]"></i>
                    <span 
                        x-show="$store.wishlist.count > 0" 
                        x-text="$store.wishlist.count" 
                        x-cloak
                        class="absolute top-1 right-1 inline-flex items-center justify-center min-w-[17px] h-[17px] px-1 text-[10px] font-bold text-white bg-chocolate-700 rounded-full ring-2"
                        :class="(isHome && !isScrolled) ? 'ring-black/40' : 'ring-white dark:ring-[#140105]'"
                    ></span>
                </a>

                <!-- Shopping Bag Button with Dynamic Badge (Mobile & Desktop Core Conversion) -->
                <button 
                    type="button" 
                    @click="$store.cart.isOpen = true" 
                    class="relative w-10 h-10 rounded-full flex items-center justify-center transition-colors focus:outline-none cursor-pointer"
                    :class="(isHome && !isScrolled) ? 'text-white hover:text-gold-300 hover:bg-white/15 drop-shadow-sm' : 'text-espresso-900 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold hover:bg-ivory-100 dark:hover:bg-white/10'"
                    aria-label="Shopping Bag"
                    title="Shopping Bag"
                >
                    <i data-lucide="shopping-bag" class="w-[19px] h-[19px]"></i>
                    <span 
                        x-show="$store.cart.count > 0" 
                        x-text="$store.cart.count" 
                        x-cloak
                        class="absolute top-1 right-1 inline-flex items-center justify-center min-w-[17px] h-[17px] px-1 text-[10px] font-bold text-espresso-950 bg-gold rounded-full ring-2"
                        :class="(isHome && !isScrolled) ? 'ring-black/40' : 'ring-white dark:ring-[#140105]'"
                    ></span>
                </button>

                <!-- Theme Switcher Button (Desktop & Tablet only) -->
                <button 
                    type="button" 
                    @click="$store.theme.toggle()" 
                    class="w-10 h-10 rounded-full hidden md:flex items-center justify-center transition-colors focus:outline-none cursor-pointer"
                    :class="(isHome && !isScrolled) ? 'text-white hover:text-gold-300 hover:bg-white/15 drop-shadow-sm' : 'text-espresso-900 dark:text-ivory-200 hover:text-gold-600 dark:hover:text-gold hover:bg-ivory-100 dark:hover:bg-white/10'"
                    aria-label="Toggle light or dark theme"
                    :aria-label="$store.theme.current === 'dark' ? 'Switch to Light Theme' : 'Switch to Dark Atelier Theme'"
                    :title="$store.theme.current === 'dark' ? 'Switch to Light Theme' : 'Switch to Dark Atelier Theme'"
                >
                    <span x-show="$store.theme.current === 'dark'" x-cloak>
                        <i data-lucide="sun" class="w-[19px] h-[19px] text-gold"></i>
                    </span>
                    <span x-show="$store.theme.current === 'light'" x-cloak>
                        <i data-lucide="moon" class="w-[19px] h-[19px]" :class="(isHome && !isScrolled) ? 'text-white' : 'text-espresso-900'"></i>
                    </span>
                </button>

                <!-- Luxury Language Switcher Dropdown (Desktop & Tablet) -->
                <div 
                    x-data="{ 
                        langOpen: false,
                        currentLang: window.getMehaajLanguage ? window.getMehaajLanguage() : 'de',
                        languages: [
                            { code: 'de', label: 'Deutsch', short: 'DE', flag: '🇩🇪', sub: 'Deutschland / Österreich' },
                            { code: 'nl', label: 'Nederlands', short: 'NL', flag: '🇳🇱', sub: 'Nederland / België' },
                            { code: 'en', label: 'English', short: 'EN', flag: '🇬🇧', sub: 'International' }
                        ],
                        changeLang(code) {
                            this.currentLang = code;
                            this.langOpen = false;
                            if (window.setMehaajLanguage) {
                                window.setMehaajLanguage(code);
                            }
                        }
                    }" 
                    @click.outside="langOpen = false"
                    class="relative hidden md:block notranslate"
                    translate="no"
                >
                    <button 
                        type="button" 
                        @click="langOpen = !langOpen"
                        class="h-9 px-2.5 rounded-full flex items-center gap-1.5 transition-colors focus:outline-none cursor-pointer border shadow-2xs"
                        :class="(isHome && !isScrolled) 
                            ? 'text-white border-white/20 hover:border-gold/50 hover:bg-white/15 drop-shadow-sm' 
                            : 'text-stone-900 dark:text-[#FAF7F2] border-stone-200 dark:border-[#C5A16B]/30 hover:border-[#C5A16B] hover:bg-stone-100 dark:hover:bg-white/10'"
                        aria-label="Select Language"
                        title="Language: German, Dutch, English"
                    >
                        <span class="text-xs" x-text="languages.find(l => l.code === currentLang)?.flag || '🇩🇪'"></span>
                        <span class="text-[11px] font-mono font-bold uppercase tracking-wider" x-text="languages.find(l => l.code === currentLang)?.short || 'DE'"></span>
                        <i data-lucide="chevron-down" class="w-3 h-3 text-[#C5A16B] transition-transform duration-200" :class="langOpen ? 'rotate-180' : ''"></i>
                    </button>

                    <div 
                        x-show="langOpen" 
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                        class="absolute right-0 mt-2 w-48 rounded-2xl bg-white dark:bg-[#1E0308] border border-stone-200 dark:border-[#C5A16B]/40 shadow-2xl p-1.5 z-50 text-stone-900 dark:text-[#FAF7F2] overflow-hidden"
                    >
                        <div class="px-2.5 py-1 text-[9px] uppercase tracking-widest font-mono font-bold text-[#C5A16B] border-b border-stone-100 dark:border-white/10 mb-1">
                            Sprache / Language
                        </div>
                        
                        <template x-for="lang in languages" :key="lang.code">
                            <button 
                                type="button" 
                                @click="changeLang(lang.code)"
                                class="w-full flex items-center justify-between px-2.5 py-2 rounded-xl text-left text-xs transition-colors cursor-pointer"
                                :class="currentLang === lang.code 
                                    ? 'bg-[#180205] dark:bg-[#2A040B] text-[#E5C287] font-bold shadow-2xs' 
                                    : 'hover:bg-stone-100 dark:hover:bg-white/10 text-stone-800 dark:text-[#DECFBE]'"
                            >
                                <div class="flex items-center gap-2">
                                    <span class="text-sm" x-text="lang.flag"></span>
                                    <div>
                                        <span class="block text-xs font-semibold leading-tight" x-text="lang.label"></span>
                                        <span class="block text-[9.5px] opacity-70 font-light" x-text="lang.sub"></span>
                                    </div>
                                </div>
                                <div x-show="currentLang === lang.code" class="text-[#E5C287]">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                </div>
                            </button>
                        </template>

                        <div class="mt-1 pt-1 border-t border-stone-100 dark:border-white/10 px-2 py-0.5 flex items-center justify-between text-[9px] text-stone-400 dark:text-stone-500 font-mono">
                            <span>Google Translation</span>
                            <i data-lucide="globe" class="w-2.5 h-2.5 text-[#C5A16B]"></i>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Search Overlay Bar with Live Instant Autocomplete Dropdown -->
    <div 
        x-show="searchOpen" 
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="bg-white/95 dark:bg-[#180205]/95 backdrop-blur-md border-t border-b border-ivory-300 dark:border-[#C5A16B]/25 py-4 px-4 sm:px-6 shadow-md relative z-50 text-espresso-900 dark:text-ivory-100"
    >
        <div class="max-w-3xl mx-auto relative">
            <form action="{{ route('search') }}" method="GET" class="relative flex items-center">
                <i data-lucide="search" class="absolute left-4 w-5 h-5 text-muted pointer-events-none"></i>
                <input 
                    type="search" 
                    name="q" 
                    x-model="searchQuery" 
                    @input="onSearchInput()"
                    aria-label="Search fine leather catalog"
                    placeholder="Search fine leather belts, wallets, handbags, and accessories..." 
                    class="w-full pl-12 pr-28 py-3.5 bg-white dark:bg-[#1A0206] border border-ivory-300 dark:border-[#C5A16B]/30 rounded-xl text-sm text-espresso-900 dark:text-ivory-100 placeholder-muted focus:outline-none focus:ring-2 focus:ring-gold/60 focus:border-gold shadow-xs"
                    autofocus
                    autocomplete="off"
                >
                <div class="absolute right-2 flex items-center space-x-1.5">
                    <!-- Loading Indicator -->
                    <div x-show="searchLoading" class="mr-1 text-gold-600" x-cloak>
                        <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                    </div>

                    <button 
                        type="submit" 
                        class="px-4 py-1.5 bg-espresso hover:bg-chocolate-800 text-ivory text-xs uppercase tracking-wider font-semibold rounded-lg shadow-xs transition-all cursor-pointer"
                    >
                        Search
                    </button>
                    <button 
                        type="button" 
                        @click="searchOpen = false" 
                        class="p-2 text-muted hover:text-espresso-900 dark:hover:text-white transition-colors cursor-pointer"
                        aria-label="Close search"
                    >
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </form>

            <!-- Popular Suggestions Pills -->
            <div class="mt-2.5 flex items-center gap-2 text-xs text-muted flex-wrap">
                <span class="font-medium text-espresso-800 dark:text-ivory-200">Popular:</span>
                <button type="button" @click="applyPopular('Leather Belts')" class="hover:text-gold-600 dark:hover:text-gold underline underline-offset-2 cursor-pointer">Leather Belts</button>
                <span>•</span>
                <button type="button" @click="applyPopular('Reversible Belt')" class="hover:text-gold-600 dark:hover:text-gold underline underline-offset-2 cursor-pointer">Reversible Belts</button>
                <span>•</span>
                <button type="button" @click="applyPopular('Wallets')" class="hover:text-gold-600 dark:hover:text-gold underline underline-offset-2 cursor-pointer">Wallets</button>
                <span>•</span>
                <button type="button" @click="applyPopular('Handbags')" class="hover:text-gold-600 dark:hover:text-gold underline underline-offset-2 cursor-pointer">Handbags</button>
            </div>

            <!-- Instant Live Results Floating Card -->
            <div 
                x-show="searchQuery.trim().length >= 1" 
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="absolute left-0 right-0 top-full mt-2 bg-white dark:bg-[#180205] rounded-2xl shadow-2xl border border-ivory-300 dark:border-[#C5A16B]/30 overflow-hidden z-50 max-h-[70vh] overflow-y-auto scrollbar-thin divide-y divide-ivory-200 dark:divide-white/5"
            >
                <!-- If No Matches -->
                <div x-show="!searchLoading && searchResults.total === 0" class="p-8 text-center">
                    <div class="w-12 h-12 rounded-full bg-ivory-100 dark:bg-[#220308] text-muted mx-auto flex items-center justify-center mb-2.5">
                        <i data-lucide="search-x" class="w-6 h-6"></i>
                    </div>
                    <h4 class="font-serif font-bold text-sm text-espresso-950 dark:text-white">No creations found matching "<span x-text="searchQuery"></span>"</h4>
                    <p class="text-xs text-muted mt-1">Try searching by leather type, collection name, or SKU.</p>
                </div>

                <!-- Matched Products -->
                <div x-show="searchResults.products && searchResults.products.length > 0" class="p-3">
                    <div class="px-2 py-1 text-[10px] uppercase tracking-wider font-bold text-gold-700 dark:text-gold flex items-center justify-between">
                        <span>Handcrafted Creations</span>
                        <span class="text-muted font-normal" x-text="searchResults.products.length + ' matches'"></span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-1.5">
                        <template x-for="item in searchResults.products" :key="'sp-' + item.id">
                            <a 
                                :href="item.url" 
                                class="flex items-center gap-3 p-2 rounded-xl hover:bg-ivory-100 dark:hover:bg-[#220308] transition-all group border border-transparent hover:border-ivory-300 dark:hover:border-[#C5A16B]/20"
                            >
                                <div class="w-12 h-12 rounded-lg bg-ivory-50 dark:bg-black/30 overflow-hidden shrink-0 border border-ivory-200 dark:border-white/10 shadow-xs">
                                    <img :src="item.image" :alt="item.name" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <span class="text-[10px] text-gold-700 font-medium uppercase tracking-wider block" x-text="item.category"></span>
                                    <h5 class="text-xs font-serif font-bold text-espresso-950 dark:text-white truncate group-hover:text-gold-700 transition-colors" x-text="item.name"></h5>
                                    <span class="text-xs font-mono font-bold text-espresso-900 dark:text-ivory-100" x-text="item.price"></span>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>

                <!-- Matched Categories -->
                <div x-show="searchResults.categories && searchResults.categories.length > 0" class="p-3 bg-ivory-50/50 dark:bg-[#140105]/60">
                    <div class="px-2 py-0.5 text-[10px] uppercase tracking-wider font-bold text-gold-700 dark:text-gold">
                        Collections
                    </div>
                    <div class="flex items-center gap-2 flex-wrap mt-1.5">
                        <template x-for="cat in searchResults.categories" :key="'sc-' + cat.id">
                            <a 
                                :href="cat.url" 
                                class="px-3 py-1 rounded-full text-xs font-semibold bg-white dark:bg-[#220308] border border-ivory-300 dark:border-[#C5A16B]/25 text-espresso-900 dark:text-white hover:border-gold hover:text-gold-700 transition-colors inline-flex items-center gap-1.5"
                            >
                                <i data-lucide="folder" class="w-3 h-3 text-gold-600"></i>
                                <span x-text="cat.name"></span>
                            </a>
                        </template>
                    </div>
                </div>

                <!-- Full Search Page Link Footer -->
                <div class="p-2.5 bg-ivory-100/60 dark:bg-[#140105] text-center">
                    <a 
                        :href="'{{ route('search') }}?q=' + encodeURIComponent(searchQuery)" 
                        class="text-xs font-bold text-espresso-950 dark:text-gold hover:underline inline-flex items-center gap-1.5"
                    >
                        <span>View all matching creations in catalog</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>

            </div>

        </div>
    </div>

    <!-- Mobile Navigation Drawer with Accordion Subcategories (Teleported to body) -->
    <template x-teleport="body">
        <div 
            x-show="mobileMenuOpen" 
            x-cloak
            style="display: none;"
            class="lg:hidden fixed inset-0 z-[9999] flex"
        >
            <!-- Backdrop -->
            <div 
                x-show="mobileMenuOpen" 
                x-transition:enter="transition-opacity ease-linear duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-300"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="mobileMenuOpen = false" 
                class="fixed inset-0 bg-espresso-950/70 backdrop-blur-xs"
            ></div>

            <!-- Drawer Content -->
            <div 
                x-show="mobileMenuOpen" 
                x-transition:enter="transition ease-in-out duration-300 transform"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in-out duration-300 transform"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="relative max-w-xs w-full bg-white dark:bg-[#160205] dark:border-r dark:border-[#C5A16B]/30 h-full shadow-2xl flex flex-col justify-between py-6 px-6 z-10 overflow-y-auto"
            >
            <div>
                <!-- Drawer Header -->
                <div class="flex items-center justify-between pb-5 border-b border-ivory-200 dark:border-white/10">
                    <x-user.components.logo height="h-9 sm:h-10" />
                    <div class="flex items-center gap-1">
                        <!-- Mobile Theme Toggle -->
                        <button 
                            type="button" 
                            @click="$store.theme.toggle()" 
                            class="w-9 h-9 rounded-full flex items-center justify-center text-espresso-800 dark:text-ivory-200 hover:text-gold hover:bg-ivory-100 dark:hover:bg-white/5 transition-colors focus:outline-none"
                            aria-label="Toggle Theme"
                        >
                            <span x-show="$store.theme.current === 'dark'" x-cloak>
                                <i data-lucide="sun" class="w-4 h-4 text-gold"></i>
                            </span>
                            <span x-show="$store.theme.current === 'light'" x-cloak>
                                <i data-lucide="moon" class="w-4 h-4 text-espresso-800"></i>
                            </span>
                        </button>
                        <button 
                            type="button" 
                            @click="mobileMenuOpen = false" 
                            class="w-9 h-9 rounded-full flex items-center justify-center text-espresso-800 dark:text-ivory-200 hover:text-gold-600 hover:bg-ivory-100 dark:hover:bg-white/5 transition-colors focus:outline-none"
                            aria-label="Close menu"
                        >
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <!-- Navigation Links List with Accordion -->
                <nav class="mt-6 space-y-3">
                    <a 
                        href="{{ route('home') }}" 
                        @click="mobileMenuOpen = false"
                        class="block text-xs font-semibold tracking-[0.14em] uppercase py-1.5 transition-colors {{ request()->routeIs('home') ? 'text-gold-600 font-bold' : 'text-espresso-900 dark:text-ivory-100 hover:text-gold-600' }}"
                    >
                        {{ __m('nav.home', $currentLang ?? 'de') }}
                    </a>

                    <!-- Mobile Collections Accordion -->
                    <div class="py-1 border-t border-b border-ivory-200 dark:border-white/10">
                        <button 
                            type="button" 
                            @click="mobileCollectionsOpen = !mobileCollectionsOpen"
                            class="w-full flex items-center justify-between py-2 text-xs font-bold tracking-[0.14em] uppercase text-espresso-950 dark:text-ivory-100 focus:outline-none"
                        >
                            <span>{{ __m('nav.collections', $currentLang ?? 'de') }}</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="mobileCollectionsOpen ? 'rotate-180 text-gold-600' : ''"></i>
                        </button>

                        <div x-show="mobileCollectionsOpen" class="pl-3 pr-1 py-2 space-y-4">
                            @forelse($megaCategories as $cat)
                                <div>
                                    <div class="flex items-center justify-between text-xs font-bold text-espresso-900 dark:text-ivory uppercase font-serif pb-1">
                                        <a href="{{ route('category', $cat->slug) }}" @click="mobileMenuOpen = false" class="hover:text-gold-600">{{ $cat->name }}</a>
                                    </div>
                                    @if($cat->subcategories->isNotEmpty())
                                        <ul class="pl-2 space-y-1.5 text-xs text-muted dark:text-ivory-300">
                                            @foreach($cat->subcategories as $sub)
                                                <li>
                                                    <a href="{{ route('shop', ['category' => $cat->slug, 'subcategory' => $sub->slug]) }}" @click="mobileMenuOpen = false" class="hover:text-gold-600 block py-0.5">
                                                        {{ $sub->name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            @empty
                                <div class="text-xs text-muted py-2">
                                    <a href="{{ route('shop') }}" @click="mobileMenuOpen = false" class="hover:text-gold-600">{{ __m('nav.all_collections', $currentLang ?? 'de') }}</a>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <a 
                        href="{{ route('wishlist') }}" 
                        @click="mobileMenuOpen = false"
                        class="flex items-center justify-between text-xs font-semibold tracking-[0.14em] uppercase py-1.5 text-espresso-900 dark:text-ivory-100 hover:text-gold-600 transition-colors"
                    >
                        <span class="flex items-center gap-2">
                            <i data-lucide="heart" class="w-4 h-4 text-gold"></i>
                            <span>Wunschzettel (Wishlist)</span>
                        </span>
                        <span x-show="$store.wishlist.count > 0" x-text="$store.wishlist.count" class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-gold/20 text-gold-700"></span>
                    </a>

                    <a 
                        href="{{ route('shop') }}" 
                        @click="mobileMenuOpen = false"
                        class="block text-xs font-semibold tracking-[0.14em] uppercase py-1.5 transition-colors {{ request()->routeIs('shop') ? 'text-gold-600 font-bold' : 'text-espresso-900 hover:text-gold-600' }}"
                    >
                        {{ __m('nav.shop_all', $currentLang ?? 'de') }}
                    </a>
                    
                    <a 
                        href="{{ route('deals') }}" 
                        @click="mobileMenuOpen = false"
                        class="flex items-center justify-between text-xs font-semibold tracking-[0.14em] uppercase py-1.5 transition-colors {{ request()->routeIs('deals*') ? 'text-gold-600 font-bold' : 'text-espresso-900 hover:text-gold-600' }}"
                    >
                        <span>{{ __m('nav.deals', $currentLang ?? 'de') }}</span>
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-gold/20 text-gold-700">Sale</span>
                    </a>
                    
                    <a 
                        href="{{ route('about') }}" 
                        @click="mobileMenuOpen = false"
                        class="block text-xs font-semibold tracking-[0.14em] uppercase py-1.5 text-espresso-900 dark:text-ivory-100 hover:text-gold-600 transition-colors"
                    >
                        {{ __m('nav.our_story', $currentLang ?? 'de') }}
                    </a>
                    
                    <a 
                        href="{{ route('contact') }}" 
                        @click="mobileMenuOpen = false"
                        class="block text-xs font-semibold tracking-[0.14em] uppercase py-1.5 text-espresso-900 dark:text-ivory-100 hover:text-gold-600 transition-colors"
                    >
                        {{ __m('nav.contact', $currentLang ?? 'de') }}
                    </a>
                    
                    <a 
                        href="{{ route('track-order') }}" 
                        @click="mobileMenuOpen = false"
                        class="flex items-center gap-2 text-xs font-semibold tracking-[0.14em] uppercase py-1.5 transition-colors {{ request()->routeIs('track-order') ? 'text-gold-600 font-bold' : 'text-espresso-900 dark:text-ivory-100 hover:text-gold-600' }}"
                    >
                        <i data-lucide="compass" class="w-4 h-4 text-gold-600"></i>
                        <span>{{ __m('nav.track_order', $currentLang ?? 'de') }}</span>
                    </a>
                </nav>
            </div>

            <!-- Mobile Language Selector & Drawer Footer -->
            <div class="pt-5 border-t border-ivory-200 dark:border-white/10 space-y-3">
                <div>
                    <span class="text-[10px] uppercase font-mono font-bold tracking-wider text-[#C5A16B] block mb-1.5">
                        Sprache wählen / Language
                    </span>
                    <div class="grid grid-cols-3 gap-1.5" x-data="{ currentLang: window.getMehaajLanguage ? window.getMehaajLanguage() : 'de' }">
                        <button 
                            type="button" 
                            @click="if (window.setMehaajLanguage) window.setMehaajLanguage('de')"
                            class="py-1.5 px-2 rounded-xl text-center text-xs font-bold border transition-all cursor-pointer"
                            :class="currentLang === 'de' 
                                ? 'bg-[#180205] dark:bg-[#2A040B] text-[#E5C287] border-[#C5A16B] shadow-xs' 
                                : 'bg-stone-100 dark:bg-white/5 text-stone-700 dark:text-[#DECFBE] border-transparent'"
                        >
                            🇩🇪 DE
                        </button>
                        <button 
                            type="button" 
                            @click="if (window.setMehaajLanguage) window.setMehaajLanguage('nl')"
                            class="py-1.5 px-2 rounded-xl text-center text-xs font-bold border transition-all cursor-pointer"
                            :class="currentLang === 'nl' 
                                ? 'bg-[#180205] dark:bg-[#2A040B] text-[#E5C287] border-[#C5A16B] shadow-xs' 
                                : 'bg-stone-100 dark:bg-white/5 text-stone-700 dark:text-[#DECFBE] border-transparent'"
                        >
                            🇳🇱 NL
                        </button>
                        <button 
                            type="button" 
                            @click="if (window.setMehaajLanguage) window.setMehaajLanguage('en')"
                            class="py-1.5 px-2 rounded-xl text-center text-xs font-bold border transition-all cursor-pointer"
                            :class="currentLang === 'en' 
                                ? 'bg-[#180205] dark:bg-[#2A040B] text-[#E5C287] border-[#C5A16B] shadow-xs' 
                                : 'bg-stone-100 dark:bg-white/5 text-stone-700 dark:text-[#DECFBE] border-transparent'"
                        >
                            🇬🇧 EN
                        </button>
                    </div>
                </div>

                <div class="text-[11px] text-stone-500 dark:text-[#DECFBE] font-serif italic">
                    Maison MEHAAJ • Handgefertigte Haute Maroquinerie
                </div>
            </div>
        </div>
    </template>
</header>
