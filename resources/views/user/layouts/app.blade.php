<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Primary SEO Meta Tags -->
    <title>@yield('title', 'Maison MEHAAJ | Luxury in your pocket — Handcrafted Leather Atelier')</title>
    <meta name="title" content="@yield('title', 'Maison MEHAAJ | Luxury in your pocket — Handcrafted Leather Atelier')">
    <meta name="description" content="@yield('meta_description', 'Maison MEHAAJ — Luxury in your pocket. Handcrafted full-grain leather belts, luxury bifold wallets, cowhide weekender bags, and accessories across Germany and Europe.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Maison MEHAAJ, luxury leather Germany, full grain leather wallets, cowhide weekender duffle, handcrafted leather belts Europe, mehaaj.de')">
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">
    <meta name="author" content="Maison MEHAAJ Atelier">
    <!-- Canonical & Maison MEHAAJ Favicons -->
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="shortcut icon" href="{{ asset('images/favicon-ma.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-ma.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/favicon-ma.png') }}">
    <meta name="theme-color" content="#180205">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <!-- Regional & European E-Commerce SEO -->
    <meta name="geo.region" content="DE">
    <meta name="geo.placename" content="Munich, Frankfurt, Germany">
    <meta name="language" content="English">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="Maison MEHAAJ">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', View::getSection('title', 'Maison MEHAAJ | Luxury in your pocket'))">
    <meta property="og:description" content="@yield('og_description', View::getSection('meta_description', 'Handcrafted full-grain leather silhouettes, cowhide weekender duffles, reversible belts, and slim wallets across Germany and the EU.'))">
    <meta property="og:image" content="@yield('og_image', asset('images/hero/slide-mehaaj-1.jpg'))">
    <meta property="og:image:alt" content="Maison MEHAAJ Luxury Leathercraft">
    <meta property="og:locale" content="en_US">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('og_title', View::getSection('title', 'Maison MEHAAJ | Luxury in your pocket'))">
    <meta name="twitter:description" content="@yield('og_description', View::getSection('meta_description', 'Handcrafted full-grain leather silhouettes, cowhide weekender duffles, reversible belts, and slim wallets across Germany and the EU.'))">
    <meta name="twitter:image" content="@yield('og_image', asset('images/hero/slide-mehaaj-1.jpg'))">

    <!-- Google Global Structured Data (Organization, Brand, Knowledge Graph & Sitelinks) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": ["Organization", "Brand", "OnlineStore"],
                "@id": "{{ url('/') }}/#organization",
                "name": "By Zunash",
                "legalName": "By Zunash Luxury Leather",
                "alternateName": [
                    "ByZunash",
                    "byzunash.com",
                    "By Zunash Atelier",
                    "Zunash",
                    "Zunash Leather"
                ],
                "url": "{{ url('/') }}",
                "logo": {
                    "@type": "ImageObject",
                    "@id": "{{ url('/') }}/#logo",
                    "url": "{{ asset('images/logo.png') }}",
                    "caption": "By Zunash Luxury Leather Monogram & Identity",
                    "width": "512",
                    "height": "512"
                },
                "image": "{{ asset('images/logo.png') }}",
                "slogan": "Crafted for a Lifetime of Elegance",
                "description": "By Zunash is an authentic Pakistani luxury leather atelier specializing in handcrafted full-grain calfskin belts, RFID wallets, and structural handbags.",
                "disambiguatingDescription": "Official website and atelier of By Zunash Luxury Leather Goods Pakistan, distinct from social media personal accounts or other fashion labels.",
                "knowsAbout": [
                    "Luxury Leather Goods",
                    "Handcrafted Leather Bags",
                    "Full-Grain Calfskin Belts",
                    "RFID Leather Wallets",
                    "Pakistani Artisanal Craftsmanship"
                ],
                "address": {
                    "@type": "PostalAddress",
                    "streetAddress": "Gulberg III",
                    "addressLocality": "Lahore",
                    "addressRegion": "Punjab",
                    "postalCode": "54000",
                    "addressCountry": "PK"
                },
                "contactPoint": {
                    "@type": "ContactPoint",
                    "telephone": "+92-321-4700545",
                    "contactType": "customer service",
                    "areaServed": "PK",
                    "availableLanguage": ["English", "Urdu"]
                },
                "sameAs": [
                    "https://www.instagram.com/byzunash",
                    "https://www.facebook.com/byzunash"
                ]
            },
            {
                "@type": "WebSite",
                "@id": "{{ url('/') }}/#website",
                "url": "{{ url('/') }}",
                "name": "By Zunash",
                "alternateName": "ByZunash",
                "publisher": {
                    "@id": "{{ url('/') }}/#organization"
                },
                "potentialAction": {
                    "@type": "SearchAction",
                    "target": "{{ route('search') }}?q={search_term_string}",
                    "query-input": "required name=search_term_string"
                }
            },
            {
                "@type": "SiteNavigationElement",
                "@id": "{{ url('/') }}/#navigation",
                "name": [
                    "Handcrafted Handbags",
                    "Reversible Belts",
                    "RFID Wallets",
                    "Curated Deals & Bundles",
                    "Atelier Catalog",
                    "Our Story & Craft",
                    "Client Reviews",
                    "Contact Atelier"
                ],
                "url": [
                    "{{ route('category', 'handbags') }}",
                    "{{ route('category', 'belts') }}",
                    "{{ route('category', 'wallets') }}",
                    "{{ route('deals') }}",
                    "{{ route('shop') }}",
                    "{{ route('about') }}",
                    "{{ route('reviews') }}",
                    "{{ route('contact') }}"
                ]
            }
        ]
    }
    </script>

    @stack('schema')

    @if(request()->routeIs('home'))
    <!-- Preload Critical Hero LCP Image for Instant Mobile & Desktop Performance -->
    <link rel="preload" as="image" href="{{ asset('images/hero/slide-mehaaj-1-mobile.webp') }}" type="image/webp" media="(max-width: 640px)" fetchpriority="high">
    <link rel="preload" as="image" href="{{ asset('images/hero/slide-mehaaj-1.webp') }}" type="image/webp" media="(min-width: 641px)" fetchpriority="high">
    @endif

    <!-- Luxury E-Commerce Typography: Playfair Display (Refined Serif Headings) + Plus Jakarta Sans (Clean Modern UI) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap">
    <style>
        html, body, p, a, span, li, button, input, select, textarea, .font-sans {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
        }
        h1, h2, h3, h4, .font-serif, .font-cinzel {
            font-family: 'Playfair Display', Georgia, serif !important;
            font-weight: 500;
        }
        html:not(.dark) body,
        html:not(.dark) main,
        html:not(.dark) .bg-\[\#FAF7F2\],
        html:not(.dark) .bg-\[\#FAF8F5\],
        html:not(.dark) .bg-\[\#FAF9F6\],
        html:not(.dark) .bg-ivory {
            background-color: #F7F5F0 !important;
        }
        /* Sleek, Compact Product Buy Buttons */
        #main-buy-actions button,
        #main-buy-actions a {
            height: 40px !important;
            padding-top: 0.45rem !important;
            padding-bottom: 0.45rem !important;
            font-size: 0.8125rem !important;
            border-radius: 0.5rem !important;
        }
    </style>

    <!-- Critical Alpine Cloak Protection, Mobile Overflow Lock & Print Styling -->
    <style>
        [x-cloak] {
            display: none !important;
        }
        html, body {
            overflow-x: clip !important;
            max-width: 100vw !important;
        }
        main, section {
            overflow-x: clip;
            max-width: 100%;
        }
        @media print {
            header, footer, nav, aside,
            .no-print, [no-print], .print\:hidden,
            a[href*="wa.me"], a[href*="whatsapp"],
            #whatsapp-button, .trust-strip, .mobile-nav,
            [role="dialog"], #byzunash-announcement-bar {
                display: none !important;
                visibility: hidden !important;
            }
            html, body {
                background: #ffffff !important;
                color: #111111 !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            main {
                margin: 0 !important;
                padding: 0 !important;
            }
            @page {
                size: A4 portrait;
                margin: 8mm 10mm 8mm 10mm;
            }
        }
        /* Sleek, Compact Product Buy Buttons */
        #main-buy-actions button,
        #main-buy-actions a {
            height: 40px !important;
            padding-top: 0.45rem !important;
            padding-bottom: 0.45rem !important;
            font-size: 0.8125rem !important;
            border-radius: 0.5rem !important;
        }
    </style>

    <!-- Immediate Theme & Dynamic Store Settings Initialization -->
    @php
        $freeShippingThreshold = (int) \App\Models\StoreSetting::get('free_shipping_threshold', 5000);
        $currencySymbol = \App\Models\StoreSetting::get('currency_symbol', 'Rs.');
        $validProductIds = \App\Models\Product::pluck('id')->map(fn($id) => (string) $id)->values()->all();
    @endphp
    <script>
        window.BYZUNASH_FREE_SHIPPING_THRESHOLD = {{ $freeShippingThreshold }};
        window.BYZUNASH_CURRENCY_SYMBOL = "{{ $currencySymbol }}";
        (function() {
            // Auto-clean stale cart & wishlist items that no longer exist in DB
            try {
                const validIds = new Set(@json($validProductIds));
                const rawCart = localStorage.getItem('byzunash_cart');
                if (rawCart) {
                    const parsed = JSON.parse(rawCart);
                    if (Array.isArray(parsed)) {
                        const cleaned = parsed.filter(item => item && validIds.has(String(item.id)));
                        if (cleaned.length !== parsed.length) {
                            localStorage.setItem('byzunash_cart', JSON.stringify(cleaned));
                        }
                    }
                }
                const rawWish = localStorage.getItem('byzunash_wishlist');
                if (rawWish) {
                    const parsedW = JSON.parse(rawWish);
                    if (Array.isArray(parsedW)) {
                        const cleanedW = parsedW.filter(item => item && validIds.has(String(item.id ?? item)));
                        if (cleanedW.length !== parsedW.length) {
                            localStorage.setItem('byzunash_wishlist', JSON.stringify(cleanedW));
                        }
                    }
                }
            } catch (e) {}

            const saved = localStorage.getItem('byzunash_theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <!-- Stylesheet & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Standard Storefront Typography Scale (Clean, Readable, Luxury Standard) -->
    <style>
        html {
            font-size: 16px;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }
        main p, footer p {
            font-size: 1rem;
            line-height: 1.72;
        }
        main p.text-xs,
        main p.text-\[10px\],
        main p.text-\[11px\],
        main p.text-\[12px\],
        main p.text-\[13px\],
        footer p.text-xs,
        footer p.text-\[11px\],
        footer p.text-\[12px\] {
            font-size: 0.9375rem !important; /* 15px */
            line-height: 1.7 !important;
        }
        main p.text-sm,
        footer p.text-sm {
            font-size: 1rem !important; /* 16px */
            line-height: 1.75 !important;
        }
        main li, footer li, footer a {
            font-size: 0.9375rem; /* 15px */
            line-height: 1.65;
        }
        main .text-\[10px\],
        main .text-\[11px\] {
            font-size: 0.8rem !important; /* 12.8px */
        }
        main .text-xs {
            font-size: 0.875rem !important; /* 14px */
            line-height: 1.55 !important;
        }
        main .text-sm {
            font-size: 0.96875rem !important; /* 15.5px */
            line-height: 1.65 !important;
        }
        main input, main select, main textarea, main label {
            font-size: 0.9375rem; /* 15px */
        }
        /* Consistent, Compact, Easy-to-Read Buttons Across Entire Site */
        main a.uppercase[class*="px-"],
        main button.uppercase[class*="px-"],
        [role="dialog"] a.uppercase[class*="px-"],
        [role="dialog"] button.uppercase[class*="px-"] {
            text-transform: capitalize !important;
            letter-spacing: 0.02em !important;
            font-size: 0.875rem !important;
            font-weight: 600 !important;
            padding: 0.625rem 1.25rem !important;
            border-radius: 0.5rem !important;
            line-height: 1.25 !important;
        }
        /* Sleek, Compact Product Buy Buttons */
        #main-buy-actions button,
        #main-buy-actions a {
            height: 40px !important;
            padding-top: 0.45rem !important;
            padding-bottom: 0.45rem !important;
            font-size: 0.8125rem !important;
            border-radius: 0.5rem !important;
        }
    </style>
    
    @stack('styles')
</head>
<body class="antialiased bg-[#FAF8F5] dark:bg-[#120104] text-espresso-900 dark:text-[#FAF7F2] selection:bg-gold selection:text-white flex flex-col min-h-screen overflow-x-hidden transition-colors duration-300">
    
    <!-- Main Navigation Bar -->
    <x-user.components.navbar />

    <!-- Main Page Content -->
    <main class="flex-grow overflow-x-hidden">
        @yield('content')
    </main>

    <!-- Global Footer -->
    <x-user.components.footer />

    <!-- Slide-over Shopping Bag Drawer (Zero-FOUC Glitch Protected) -->
    <div 
        x-data 
        x-show="$store.cart.isOpen" 
        x-cloak 
        x-effect="if ($store.cart.isOpen) { setTimeout(() => window.refreshLucideIcons && window.refreshLucideIcons(), 50); }"
        style="display: none;"
        class="fixed inset-0 z-50 overflow-hidden" 
        role="dialog" 
        aria-modal="true"
        aria-labelledby="cart-drawer-title"
    >
        <!-- Background Backdrop -->
        <div 
            x-show="$store.cart.isOpen" 
            x-cloak
            x-transition:enter="ease-in-out duration-400"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in-out duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="$store.cart.isOpen = false" 
            class="fixed inset-0 bg-espresso-950/70 backdrop-blur-xs transition-opacity"
        ></div>

        <div class="fixed inset-y-0 right-0 max-w-full flex pl-6 sm:pl-10" x-show="$store.cart.isOpen" x-cloak style="display: none;">
            <div 
                x-show="$store.cart.isOpen" 
                x-cloak
                x-transition:enter="transform transition ease-out duration-300 sm:duration-400"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in duration-250 sm:duration-300"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="w-screen max-w-md bg-white dark:bg-[#180205] shadow-2xl flex flex-col h-full border-l border-ivory-300 dark:border-[#C5A16B]/30"
            >
                @php
                    $isCartDe = (($currentLang ?? 'en') === 'de');
                @endphp
                <!-- Minimal Luxury Drawer Header -->
                <div class="px-6 py-5 bg-white dark:bg-[#160205] border-b border-stone-200/80 dark:border-white/10 flex items-center justify-between flex-shrink-0">
                    <div class="flex items-baseline gap-2">
                        <h2 id="cart-drawer-title" class="font-serif text-lg font-semibold text-stone-900 dark:text-white tracking-tight">
                            {{ $isCartDe ? 'Warenkorb' : 'Shopping Bag' }}
                        </h2>
                        <span class="text-xs text-stone-400 font-medium" x-text="'(' + $store.cart.count + ')'"></span>
                    </div>
                    <button 
                        type="button" 
                        @click="$store.cart.isOpen = false" 
                        class="w-8 h-8 rounded-full hover:bg-stone-100 dark:hover:bg-white/10 text-stone-500 hover:text-stone-900 dark:text-stone-400 dark:hover:text-white flex items-center justify-center transition-colors focus:outline-none cursor-pointer"
                        aria-label="{{ $isCartDe ? 'Warenkorb schließen' : 'Close shopping bag' }}"
                    >
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Sleek 1-Line Delivery Bar -->
                <div class="px-6 py-2.5 bg-stone-50 dark:bg-white/[0.03] border-b border-stone-200/70 dark:border-white/10 flex items-center gap-2 flex-shrink-0">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 flex-shrink-0"></span>
                    <span class="text-[11px] text-stone-600 dark:text-stone-300">
                        @if($isCartDe)
                            Kostenloser <strong class="text-stone-900 dark:text-white font-semibold">DHL Express</strong> Versand (1–2 Werktage)
                        @else
                            Complimentary <strong class="text-stone-900 dark:text-white font-semibold">DHL Express</strong> across Germany &amp; EU (1–2 Days)
                        @endif
                    </span>
                </div>

                <!-- Cart Items List -->
                <div class="flex-1 overflow-y-auto overflow-x-hidden px-6 divide-y divide-stone-100 dark:divide-white/10 scrollbar-thin bg-white dark:bg-[#160205]">
                    
                    <!-- Empty State -->
                    <template x-if="$store.cart.items.length === 0">
                        <div class="py-20 text-center px-4">
                            <div class="w-12 h-12 mx-auto mb-4 rounded-full bg-stone-100 dark:bg-white/5 flex items-center justify-center text-stone-400">
                                <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                            </div>
                            <h3 class="font-serif text-base font-semibold text-stone-900 dark:text-white mb-1">
                                {{ $isCartDe ? 'Ihr Warenkorb ist leer' : 'Your bag is empty' }}
                            </h3>
                            <p class="text-xs text-stone-500 dark:text-stone-400 max-w-[230px] mx-auto mb-6 leading-relaxed">
                                {{ $isCartDe 
                                    ? 'Entdecken Sie handgefertigte Lederwaren aus unserem Atelier.' 
                                    : 'Explore handcrafted full-grain leather pieces from our atelier.' }}
                            </p>
                            <a 
                                href="{{ route('shop') }}" 
                                @click="$store.cart.isOpen = false" 
                                class="inline-flex items-center justify-center px-6 py-2.5 bg-stone-900 dark:bg-white text-white dark:text-stone-950 text-[11px] uppercase tracking-[0.15em] font-semibold rounded-lg hover:bg-stone-800 transition-colors cursor-pointer"
                            >
                                {{ $isCartDe ? 'Kollektion ansehen' : 'Explore Collection' }}
                            </a>
                        </div>
                    </template>

                    <!-- Clean Minimalist Item Rows -->
                    <template x-for="item in $store.cart.items" :key="item.key">
                        <div class="py-4 flex items-start gap-4">
                            
                            <!-- Thumbnail -->
                            <img 
                                :src="item.image" 
                                :alt="item.name" 
                                class="rounded-lg bg-stone-50 border border-stone-200/80 flex-shrink-0"
                                style="width: 72px; height: 84px; min-width: 72px; object-fit: cover;"
                            >

                            <!-- Details -->
                            <div class="flex-1 min-w-0 flex flex-col justify-between min-h-[84px]">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <h4 class="text-[13px] font-semibold text-stone-900 dark:text-white leading-snug line-clamp-2" x-text="item.name"></h4>
                                        <button 
                                            type="button" 
                                            @click="$store.cart.removeItem(item.key)" 
                                            class="text-stone-400 hover:text-red-600 p-1 -mr-1 -mt-0.5 transition-colors flex-shrink-0 cursor-pointer"
                                            aria-label="{{ $isCartDe ? 'Entfernen' : 'Remove item' }}"
                                        >
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </div>

                                    <!-- Variant & Monogram -->
                                    <div class="mt-1 flex flex-wrap items-center gap-1.5 text-[11px] text-stone-500 dark:text-stone-400" x-show="item.variant || item.engraved_name">
                                        <span x-show="item.variant" x-text="item.variant"></span>
                                        <span x-show="item.variant && item.engraved_name">·</span>
                                        <span class="text-[#8A1A28] dark:text-amber-300 font-medium" x-show="item.engraved_name">
                                            {{ $isCartDe ? 'Gravur:' : 'Monogram:' }} <strong x-text="item.engraved_name"></strong>
                                        </span>
                                    </div>
                                </div>

                                <!-- Bottom Row: Qty + Price -->
                                <div class="mt-3 flex items-center justify-between">
                                    <div class="inline-flex items-center h-7 rounded-md border border-stone-200 dark:border-white/15 bg-stone-50/70 dark:bg-white/5">
                                        <button 
                                            type="button" 
                                            @click="$store.cart.updateQuantity(item.key, item.quantity - 1)" 
                                            class="w-7 h-full flex items-center justify-center text-stone-600 dark:text-stone-300 hover:text-stone-900 disabled:opacity-35 cursor-pointer"
                                            :disabled="item.quantity <= 1"
                                            aria-label="Decrease quantity"
                                        >
                                            <i data-lucide="minus" class="w-3 h-3"></i>
                                        </button>
                                        <span class="w-6 text-center text-xs font-semibold text-stone-900 dark:text-white tabular-nums" x-text="item.quantity"></span>
                                        <button 
                                            type="button" 
                                            @click="$store.cart.updateQuantity(item.key, item.quantity + 1)" 
                                            class="w-7 h-full flex items-center justify-center text-stone-600 dark:text-stone-300 hover:text-stone-900 cursor-pointer"
                                            aria-label="Increase quantity"
                                        >
                                            <i data-lucide="plus" class="w-3 h-3"></i>
                                        </button>
                                    </div>
                                    <span class="text-sm font-semibold text-stone-900 dark:text-white tabular-nums" x-text="$store.cart.formatPrice(item.price * item.quantity)"></span>
                                </div>
                            </div>

                        </div>
                    </template>

                </div>

                <!-- Clean Compact Footer -->
                <div x-show="$store.cart.items.length > 0" class="px-6 py-5 bg-stone-50/90 dark:bg-[#120104] border-t border-stone-200/80 dark:border-white/10 space-y-4 flex-shrink-0">
                    
                    <div class="space-y-1.5 text-xs">
                        <div class="flex justify-between text-stone-500 dark:text-stone-400">
                            <span>{{ $isCartDe ? 'Zwischensumme' : 'Subtotal' }}</span>
                            <span class="font-medium text-stone-900 dark:text-white tabular-nums" x-text="$store.cart.formatPrice($store.cart.subtotal)"></span>
                        </div>
                        <div class="flex justify-between text-emerald-700 font-medium" x-show="$store.cart.discount > 0">
                            <span>{{ $isCartDe ? 'Rabatt' : 'Discount' }}</span>
                            <span class="tabular-nums" x-text="'- ' + $store.cart.formatPrice($store.cart.discount)"></span>
                        </div>
                        <div class="flex justify-between text-stone-500 dark:text-stone-400">
                            <span>{{ $isCartDe ? 'DHL Express Versand' : 'DHL Express Shipping' }}</span>
                            <span class="font-semibold text-emerald-700">{{ $isCartDe ? 'Kostenlos' : 'Free' }}</span>
                        </div>
                        <div class="pt-2.5 mt-1 border-t border-stone-200 dark:border-white/10 flex items-baseline justify-between">
                            <div>
                                <span class="text-sm font-semibold text-stone-900 dark:text-white">{{ $isCartDe ? 'Gesamt' : 'Total' }}</span>
                                <span class="text-[10px] text-stone-400 ml-1">{{ $isCartDe ? 'inkl. 19% MwSt.' : 'incl. 19% VAT' }}</span>
                            </div>
                            <span class="text-base font-bold text-stone-950 dark:text-white tabular-nums" x-text="$store.cart.formatPrice(Math.max(0, $store.cart.subtotal - $store.cart.discount))"></span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <a 
                            href="{{ route('checkout') }}" 
                            @click="$store.cart.isOpen = false" 
                            class="w-full py-3 px-4 text-xs uppercase tracking-[0.15em] font-semibold rounded-lg text-center transition-colors flex items-center justify-center gap-2 cursor-pointer"
                            style="background: #240307; color: #FFFFFF;"
                        >
                            <span>{{ $isCartDe ? 'Zur Kasse' : 'Checkout' }}</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                        <a 
                            href="{{ route('cart') }}" 
                            @click="$store.cart.isOpen = false" 
                            class="w-full py-1.5 text-center block text-[11px] font-medium text-stone-500 hover:text-stone-900 dark:text-stone-400 dark:hover:text-white transition-colors"
                        >
                            {{ $isCartDe ? 'Warenkorb ansehen' : 'View full bag' }}
                        </a>
                    </div>

                </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Global Toast Alert -->
    <div 
        x-data 
        x-show="$store.toast.visible" 
        x-cloak
        style="display: none;"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-3"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-3"
        class="fixed top-6 right-6 z-50 max-w-sm w-full bg-espresso-950 text-ivory px-4 py-3 rounded-lg shadow-2xl border border-gold/40 flex items-center justify-between gap-3"
        role="alert"
    >
        <div class="flex items-center gap-3">
            <template x-if="$store.toast.type === 'success'">
                <div class="w-7 h-7 rounded-full bg-gold/20 flex items-center justify-center text-gold flex-shrink-0">
                    <i data-lucide="check" class="w-4 h-4"></i>
                </div>
            </template>
            <template x-if="$store.toast.type === 'info'">
                <div class="w-7 h-7 rounded-full bg-white/10 flex items-center justify-center text-ivory flex-shrink-0">
                    <i data-lucide="check" class="w-4 h-4 text-gold"></i>
                </div>
            </template>
            <p class="text-xs font-medium text-ivory-200" x-text="$store.toast.message"></p>
        </div>
        <button 
            type="button" 
            @click="$store.toast.hide()" 
            class="text-ivory-400 hover:text-white"
            aria-label="Dismiss notification"
        >
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>

    <!-- ================= FLOATING WHATSAPP CONCIERGE BUTTON ================= -->
    <a 
        href="https://wa.me/493089652410?text={{ urlencode('Guten Tag Maison MEHAAJ Concierge! I would like assistance with an inquiry or order.') }}" 
        target="_blank" 
        rel="noopener noreferrer" 
        x-data="{ showWa: {{ request()->routeIs('home') ? 'false' : 'true' }} }"
        x-init="if ({{ request()->routeIs('home') ? 'true' : 'false' }}) { window.addEventListener('scroll', () => { showWa = window.scrollY > 360; }, { passive: true }); }"
        x-show="showWa"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-90"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-90"
        class="fixed bottom-6 right-6 z-40 group flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 bg-[#25D366] hover:bg-[#20ba59] text-white rounded-full shadow-2xl hover:shadow-[#25D366]/40 hover:scale-110 active:scale-95 transition-all duration-300 no-print print:hidden"
        aria-label="Chat with Maison MEHAAJ Concierge on WhatsApp"
        title="Chat on WhatsApp (+49 30 8965 2410)"
    >
        <svg class="w-6 h-6 sm:w-7 sm:h-7 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
        <span class="absolute top-0 right-0 w-3.5 h-3.5 bg-white rounded-full flex items-center justify-center shadow-xs">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
        </span>
    </a>

    <!-- ================= GOOGLE TRANSLATE ENGINE ================= -->
    <div id="google_translate_element" style="position:absolute !important; top:-9999px !important; left:-9999px !important; width:1px !important; height:1px !important; overflow:hidden !important; opacity:0 !important; pointer-events:none !important;" aria-hidden="true"></div>
    <script type="text/javascript">
        window.getMehaajLanguage = function() {
            var lmatch = document.cookie.match(/(?:^|;\s*)mehaaj_lang=([a-z]{2})/i);
            if (lmatch && lmatch[1] && ['de', 'nl', 'en'].indexOf(lmatch[1].toLowerCase()) !== -1) {
                return lmatch[1].toLowerCase();
            }
            try {
                var stored = localStorage.getItem('mehaaj_lang');
                if (stored && ['de', 'nl', 'en'].indexOf(stored.toLowerCase()) !== -1) return stored.toLowerCase();
            } catch(e) {}
            var match = document.cookie.match(/(?:^|;\s*)googtrans=\/[^/]+\/([a-z]{2})/i);
            if (match && match[1] && ['de', 'nl', 'en'].indexOf(match[1].toLowerCase()) !== -1) {
                return match[1].toLowerCase();
            }
            return 'en';
        };

        window.setMehaajLanguage = function(langCode) {
            if (!langCode || ['de', 'nl', 'en'].indexOf(langCode) === -1) langCode = 'en';
            try {
                localStorage.setItem('mehaaj_lang', langCode);
            } catch(e) {}

            var host = window.location.hostname;
            var parts = host.split('.');
            var baseDomain = parts.length > 1 ? '.' + parts.slice(-2).join('.') : host;

            // 1. Set mehaaj_lang cookie for Laravel server-side rendering
            document.cookie = 'mehaaj_lang=' + langCode + '; path=/; max-age=31536000; SameSite=Lax';
            if (host !== 'localhost' && parts.length > 1) {
                document.cookie = 'mehaaj_lang=' + langCode + '; path=/; domain=' + baseDomain + '; max-age=31536000; SameSite=Lax';
            }

            // 2. Clear old googtrans cookies first
            var exp = '; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
            document.cookie = 'googtrans=' + exp;
            document.cookie = 'googtrans=' + exp + ' domain=' + host;
            document.cookie = 'googtrans=' + exp + ' domain=' + baseDomain;
            document.cookie = 'googtrans=' + exp + ' domain=.' + host;

            // 3. Set active googtrans cookie for Google Translate engine (/en/{langCode})
            var gVal = (langCode === 'en') ? '/en/en' : ('/en/' + langCode);
            document.cookie = 'googtrans=' + gVal + '; path=/; max-age=31536000; SameSite=Lax';
            if (host !== 'localhost' && parts.length > 1) {
                document.cookie = 'googtrans=' + gVal + '; path=/; domain=' + baseDomain + '; max-age=31536000; SameSite=Lax';
            }

            // 4. Trigger active translate combo if available in DOM
            try {
                var combo = document.querySelector('.goog-te-combo');
                if (combo) {
                    combo.value = langCode;
                    combo.dispatchEvent(new Event('change'));
                }
            } catch(e) {}

            // 5. Reload page cleanly so Laravel and Google Translate render selected language
            setTimeout(function() {
                window.location.reload();
            }, 80);
        };

        // Auto-prime translation cookies on initial visit so German is fully default
        (function() {
            var current = window.getMehaajLanguage();
            if (!document.cookie.includes('mehaaj_lang=')) {
                document.cookie = 'mehaaj_lang=' + current + '; path=/; max-age=31536000; SameSite=Lax';
            }
            if (current !== 'en' && !document.cookie.includes('googtrans=')) {
                var gVal = '/en/' + current;
                document.cookie = 'googtrans=' + gVal + '; path=/; max-age=31536000; SameSite=Lax';
            }
        })();

        function googleTranslateElementInit() {
            try {
                new google.translate.TranslateElement({
                    pageLanguage: 'en',
                    includedLanguages: 'de,nl,en',
                    autoDisplay: false
                }, 'google_translate_element');

                var active = window.getMehaajLanguage();
                var attempts = 0;
                var poll = setInterval(function() {
                    attempts++;
                    var combo = document.querySelector('.goog-te-combo');
                    if (combo) {
                        if (combo.value !== active) {
                            combo.value = active;
                            combo.dispatchEvent(new Event('change'));
                        }
                        clearInterval(poll);
                    }
                    if (attempts > 30) clearInterval(poll);
                }, 100);
            } catch(e) {}
        }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" defer></script>

    <!-- Smooth Auto-Scroll & Viewport Management -->
    <script>
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }
        window.addEventListener('pageshow', function() {
            if (!window.location.hash) {
                window.scrollTo(0, 0);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
