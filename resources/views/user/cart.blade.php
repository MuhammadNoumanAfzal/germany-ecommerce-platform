@extends('user.layouts.app')

@section('title', 'Warenkorb | Maison MEHAAJ Feintäschnerkunst Deutschland')
@section('meta_description', 'Ihr persönlicher Warenkorb bei Maison MEHAAJ. Ausgewählte handgefertigte Meisterstücke aus 100% Vollnarbenleder. Kostenloser DHL Express Versand & 30 Tage Rückgaberecht.')
@section('robots', 'noindex, nofollow')

@section('content')
<div 
    x-data="cartPage()" 
    class="bg-[#FAF7F2] min-h-screen text-stone-900 selection:bg-[#C5A16B]/30 selection:text-[#240307]"
>
    <!-- =========================================================================
         SECTION 1: EDITORIAL LUXURY MASTHEAD & GERMAN CHECKOUT STEPPER
         ========================================================================= -->
    <header class="relative bg-gradient-to-b from-[#160205] via-[#2A040B] to-[#180205] text-amber-50 py-10 lg:py-14 border-b border-[#C5A16B]/30 overflow-hidden reveal">
        <!-- Ambient Radial Glows -->
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_25%,rgba(197,161,107,0.14)_0,transparent_55%)] pointer-events-none"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_75%,rgba(197,161,107,0.10)_0,transparent_50%)] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto space-y-4">
                
                <!-- Gold Hallmark Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/[0.08] backdrop-blur-md border border-[#C5A16B]/40 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                    <span class="text-[10.5px] uppercase tracking-widest text-[#E5C287] font-serif font-bold">
                        Maison MEHAAJ • Feintäschnerkunst • Ihre Auswahl
                    </span>
                    <span class="text-amber-200/40 text-[10px]">•</span>
                    <span class="text-[10px] text-amber-200/90 font-mono flex items-center gap-1">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-400"></i>
                        <span>Atelier Reservierung Aktiv</span>
                    </span>
                </div>

                <!-- Editorial Headline -->
                <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-light text-[#FAF7F2] tracking-tight leading-tight">
                    Ihr persönlicher <span class="font-serif italic font-normal text-[#E5C287]">Warenkorb</span>
                </h1>

                <!-- Subtitle -->
                <p class="text-xs sm:text-sm text-amber-100/85 font-light leading-relaxed max-w-xl mx-auto">
                    Handgefertigte Meisterstücke aus erlesenem Vollnarbenleder. Klimaneutraler DHL Express Versand mit persönlicher Sendungsverfolgung.
                </p>

                <!-- German Legal & Trust Pillars -->
                <div class="pt-2 flex flex-wrap items-center justify-center gap-3 sm:gap-6 text-[11px] font-mono text-[#EBD9B4]">
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="truck" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                        <span>DHL Express: 1–2 Werktage</span>
                    </span>
                    <span class="text-[#C5A16B]/50 hidden sm:inline">◆</span>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="shield" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                        <span>30 Tage Rückgaberecht</span>
                    </span>
                    <span class="text-[#C5A16B]/50 hidden sm:inline">◆</span>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="award" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                        <span>100% Vollnarbenleder</span>
                    </span>
                    <span class="text-[#C5A16B]/50 hidden sm:inline">◆</span>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="lock" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                        <span>DSGVO Datenschutz</span>
                    </span>
                </div>

            </div>

            <!-- Integrated Luxury Stepper (Matches Checkout) -->
            <div class="mt-8 max-w-xl mx-auto pt-6 border-t border-[#C5A16B]/20">
                <div class="flex items-center justify-between text-xs font-mono font-semibold">
                    
                    <!-- Step 1: Warenkorb (Active) -->
                    <div class="flex items-center gap-2 text-[#E5C287]">
                        <span class="w-7 h-7 rounded-full bg-[#C5A16B] text-[#1E0205] font-bold flex items-center justify-center text-xs shadow-md shadow-[#C5A16B]/30 ring-2 ring-[#FAF7F2]/40">
                            <span>1</span>
                        </span>
                        <span class="font-serif font-bold text-white tracking-wide">1. Warenkorb (<span x-text="$store.cart.count"></span>)</span>
                    </div>

                    <!-- Connector Line -->
                    <div class="flex-1 h-0.5 mx-3 sm:mx-4 bg-white/10 rounded-full overflow-hidden">
                        <div class="h-full bg-[#C5A16B]/40" style="width: 50%"></div>
                    </div>

                    <!-- Step 2: Kasse & Zahlung -->
                    <a 
                        :href="$store.cart.items.length > 0 ? '{{ route('checkout') }}' : '#'" 
                        class="flex items-center gap-2 text-stone-300 hover:text-white transition-colors group"
                        :class="$store.cart.items.length === 0 ? 'pointer-events-none opacity-50' : ''"
                    >
                        <span class="w-7 h-7 rounded-full bg-white/10 border border-white/20 text-stone-400 group-hover:border-[#C5A16B] group-hover:text-white flex items-center justify-center text-xs font-mono transition-colors">
                            <span>2</span>
                        </span>
                        <span class="hidden sm:inline">2. Kasse &amp; Zahlung</span>
                    </a>

                    <!-- Connector Line -->
                    <div class="flex-1 h-0.5 mx-3 sm:mx-4 bg-white/10 rounded-full overflow-hidden">
                        <div class="h-full bg-white/10" style="width: 0%"></div>
                    </div>

                    <!-- Step 3: Bestätigung -->
                    <div class="flex items-center gap-2 text-stone-400">
                        <span class="w-7 h-7 rounded-full bg-white/10 border border-white/20 text-stone-400 flex items-center justify-center text-xs font-mono">
                            <span>3</span>
                        </span>
                        <span class="hidden sm:inline">3. Bestätigung</span>
                    </div>
                </div>
            </div>

        </div>
    </header>


    <!-- =========================================================================
         SECTION 2: BREADCRUMBS & CONCIERGE ASSURANCE BAR
         ========================================================================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs font-mono text-stone-500 reveal">
            <!-- Breadcrumb Navigation -->
            <nav aria-label="Breadcrumb">
                <ol class="flex items-center gap-2">
                    <li>
                        <a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors flex items-center gap-1">
                            <i data-lucide="home" class="w-3.5 h-3.5"></i>
                            <span>Startseite</span>
                        </a>
                    </li>
                    <li><span class="text-stone-300">/</span></li>
                    <li class="text-stone-900 font-bold" aria-current="page">Warenkorb</li>
                </ol>
            </nav>

            <!-- Atelier Concierge Live Status -->
            <div class="flex items-center gap-2 text-stone-600 bg-white px-3 py-1.5 rounded-full border border-stone-200/80 shadow-xs self-start sm:self-auto">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-[11px] font-mono">Atelier-Reservierung garantiert für diesen Einkauf</span>
            </div>
        </div>
    </div>


    <!-- =========================================================================
         SECTION 3: MAIN CART CONTENT
         ========================================================================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 lg:pb-24">
        
        <!-- =====================================================================
             STATE A: EMPTY CART
             ===================================================================== -->
        <template x-if="$store.cart.items.length === 0">
            <div class="bg-white rounded-3xl border border-stone-200/90 p-10 sm:p-16 text-center max-w-xl mx-auto shadow-[0_10px_35px_rgba(0,0,0,0.03)] my-12 reveal-scale">
                <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-gradient-to-br from-[#FAF7F2] to-[#F2EDE4] border border-[#C5A16B]/40 flex items-center justify-center text-[#2A040B] shadow-inner">
                    <i data-lucide="shopping-bag" class="w-10 h-10 text-[#8A1A28]"></i>
                </div>
                
                <span class="inline-block px-3 py-1 rounded-full bg-[#38050E]/5 border border-[#38050E]/15 text-[#38050E] text-[10px] uppercase font-mono tracking-widest font-bold mb-3">
                    Keine Auswahl vorhanden
                </span>

                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900 mb-3 tracking-tight">
                    Ihr Warenkorb ist derzeit leer
                </h2>
                
                <p class="text-xs sm:text-sm text-stone-600 mb-8 leading-relaxed font-light max-w-md mx-auto">
                    Entdecken Sie unsere Meisterstücke aus meisterhafter Handarbeit: Handtaschen, Weekender, Wendegürtel und handgenähte Geldbörsen.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a 
                        href="{{ route('shop') }}" 
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-3.5 bg-gradient-to-r from-[#180205] via-[#35040B] to-[#180205] hover:from-[#2A040B] hover:to-[#2A040B] text-white text-xs uppercase tracking-widest font-serif font-bold rounded-xl shadow-lg shadow-[#180205]/20 border border-[#C5A16B]/40 transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer"
                    >
                        <span>Gesamte Kollektion ansehen</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-[#E5C287]"></i>
                    </a>

                    <a 
                        href="{{ route('home') }}" 
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white hover:bg-[#FAF7F2] text-stone-800 text-xs uppercase tracking-wider font-mono font-bold rounded-xl border border-stone-300 transition-colors"
                    >
                        <span>Zur Startseite</span>
                    </a>
                </div>
            </div>
        </template>


        <!-- =====================================================================
             STATE B: ACTIVE CART WITH ITEMS
             ===================================================================== -->
        <div x-show="$store.cart.items.length > 0" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- =================================================================
                 COLUMN 1: ITEMS LIST (8 Cols)
                 ================================================================= -->
            <div class="lg:col-span-8 space-y-4 reveal-left">
                
                <!-- Table / List Header -->
                <div class="bg-white rounded-2xl border border-stone-200/90 p-4 px-6 shadow-xs flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#8A1A28]"></span>
                        <h2 class="font-serif text-base sm:text-lg font-bold text-stone-900 tracking-wide">
                            Ausgewählte Meisterstücke (<span x-text="$store.cart.count"></span>)
                        </h2>
                    </div>

                    <div class="hidden sm:flex items-center gap-8 text-[11px] font-mono uppercase tracking-wider font-bold text-stone-500">
                        <span class="w-24 text-center">Einzelpreis</span>
                        <span class="w-28 text-center">Anzahl</span>
                        <span class="w-24 text-right">Gesamt</span>
                    </div>
                </div>

                <!-- Item Cards Repeater -->
                <template x-for="(item, index) in $store.cart.items" :key="item.key">
                    <div class="bg-white rounded-2xl border border-stone-200/90 shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:border-[#C5A16B]/40 hover:shadow-[0_8px_30px_rgba(0,0,0,0.05)] transition-all duration-300 p-5 sm:p-6 group">
                        
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">
                            
                            <!-- Product Image & Primary Details -->
                            <div class="flex items-start gap-4 sm:gap-5 flex-1 min-w-0 w-full sm:w-auto">
                                <div class="relative shrink-0 overflow-hidden rounded-xl border border-stone-200/80 bg-stone-100 w-20 h-24 sm:w-24 sm:h-28">
                                    <img 
                                        :src="item.image" 
                                        :alt="item.name" 
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                    >
                                    <span class="absolute top-1 left-1 px-1.5 py-0.5 rounded-md bg-[#160205]/80 text-[#E5C287] text-[9px] font-mono font-bold backdrop-blur-xs">
                                        #<span x-text="index + 1"></span>
                                    </span>
                                </div>

                                <div class="flex-1 min-w-0 space-y-1.5">
                                    <!-- Category Pill -->
                                    <div class="flex items-center gap-2">
                                        <span class="text-[9.5px] uppercase font-mono tracking-widest text-[#8A1A28] font-bold" x-text="item.category || 'Maison MEHAAJ'"></span>
                                        <span class="text-stone-300 text-xs">•</span>
                                        <span class="text-[10px] text-stone-500 font-mono">100% Vollnarbenleder</span>
                                    </div>

                                    <!-- Product Title -->
                                    <h3 class="font-serif text-base sm:text-lg font-bold text-stone-900 group-hover:text-[#8A1A28] transition-colors line-clamp-1" x-text="item.name"></h3>

                                    <!-- Variants & Engravings Badges -->
                                    <div class="flex flex-wrap items-center gap-1.5 pt-0.5" x-show="item.variant || item.engraved_name">
                                        <span 
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[10.5px] font-semibold text-stone-700 bg-[#FAF7F2] border border-stone-200/90" 
                                            x-show="item.variant"
                                        >
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#C5A16B]"></span>
                                            <span x-text="item.variant"></span>
                                        </span>

                                        <span 
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[10.5px] font-bold text-[#8A1A28] bg-amber-50 border border-amber-300/70" 
                                            x-show="item.engraved_name"
                                        >
                                            <i data-lucide="sparkles" class="w-3 h-3 text-[#C5A16B]"></i>
                                            <span>Gravur:</span> 
                                            <span class="font-mono" x-text="item.engraved_name"></span>
                                        </span>
                                    </div>

                                    <!-- Mobile Price Info -->
                                    <div class="sm:hidden font-mono text-xs text-stone-600 pt-1">
                                        <span class="font-semibold text-stone-900" x-text="$store.cart.formatPrice(item.price)"></span>
                                        <span class="text-[10px] text-stone-400"> / Stück</span>
                                    </div>

                                    <!-- Delete Button (Desktop & Mobile) -->
                                    <div class="pt-2">
                                        <button 
                                            type="button" 
                                            @click="$store.cart.removeItem(item.key)" 
                                            class="text-xs text-stone-400 hover:text-red-700 flex items-center gap-1.5 transition-colors cursor-pointer group/btn"
                                            title="Artikel aus Warenkorb entfernen"
                                        >
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5 group-hover/btn:text-red-700 transition-colors"></i>
                                            <span class="underline decoration-stone-300 group-hover/btn:decoration-red-700">Entfernen</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Controls: Price, Stepper & Subtotal (Desktop & Tablet) -->
                            <div class="w-full sm:w-auto flex items-center justify-between sm:gap-8 pt-3 sm:pt-0 border-t sm:border-t-0 border-stone-100">
                                
                                <!-- Unit Price (Desktop only) -->
                                <div class="hidden sm:block w-24 text-center font-mono text-sm text-stone-700">
                                    <span x-text="$store.cart.formatPrice(item.price)"></span>
                                </div>

                                <!-- Quantity Stepper -->
                                <div class="w-28 flex justify-center">
                                    <div class="inline-flex items-center bg-[#FAF8F5] border border-stone-300/80 rounded-xl shadow-xs overflow-hidden">
                                        <button 
                                            type="button" 
                                            @click="$store.cart.updateQuantity(item.key, item.quantity - 1)" 
                                            class="w-8 h-9 flex items-center justify-center hover:bg-stone-200 text-stone-700 transition-colors cursor-pointer active:scale-95 disabled:opacity-40 disabled:cursor-not-allowed"
                                            :disabled="item.quantity <= 1"
                                            aria-label="Menge verringern"
                                        >
                                            <i data-lucide="minus" class="w-3 h-3"></i>
                                        </button>

                                        <span class="w-10 text-center font-mono text-xs font-bold text-stone-900" x-text="item.quantity"></span>

                                        <button 
                                            type="button" 
                                            @click="$store.cart.updateQuantity(item.key, item.quantity + 1)" 
                                            class="w-8 h-9 flex items-center justify-center hover:bg-stone-200 text-stone-700 transition-colors cursor-pointer active:scale-95"
                                            aria-label="Menge erhöhen"
                                        >
                                            <i data-lucide="plus" class="w-3 h-3"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Item Subtotal -->
                                <div class="w-24 text-right">
                                    <span class="sm:hidden text-[10px] text-stone-500 font-mono block">Zwischensumme:</span>
                                    <span class="font-serif text-base sm:text-lg font-bold text-[#1E0205]">
                                        <span x-text="$store.cart.formatPrice(item.price * item.quantity)"></span>
                                    </span>
                                </div>

                            </div>

                        </div>

                    </div>
                </template>

                <!-- Column Action Footer -->
                <div class="bg-white rounded-2xl border border-stone-200/90 p-4 sm:p-5 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
                    <a 
                        href="{{ route('shop') }}" 
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 text-xs font-mono uppercase tracking-wider text-stone-700 hover:text-[#1E0205] font-bold px-4 py-2.5 rounded-xl border border-stone-200 hover:border-[#C5A16B]/50 hover:bg-[#FAF8F5] transition-all"
                    >
                        <i data-lucide="arrow-left" class="w-4 h-4 text-[#8A1A28]"></i>
                        <span>Weitere Meisterstücke ansehen</span>
                    </a>

                    <button 
                        type="button" 
                        @click="$store.cart.confirmClear()" 
                        class="text-xs text-stone-400 hover:text-red-700 flex items-center gap-1.5 transition-colors cursor-pointer underline decoration-stone-300 hover:decoration-red-700"
                    >
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        <span>Gesamten Warenkorb leeren</span>
                    </button>
                </div>

                <!-- German Shipping Note Banner -->
                <div class="p-4 bg-white/70 rounded-2xl border border-stone-200/80 flex items-center gap-3 text-xs text-stone-600">
                    <div class="w-8 h-8 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-[#8A1A28] shrink-0">
                        <i data-lucide="truck" class="w-4 h-4 text-[#8A1A28]"></i>
                    </div>
                    <div class="leading-relaxed">
                        <strong class="font-semibold text-stone-900">Kostenfreier DHL Express Versand:</strong> Alle Bestellungen nach Deutschland und Österreich werden versichert mit Sendungsverfolgung versendet.
                    </div>
                </div>

            </div>


            <!-- =================================================================
                 COLUMN 2: STICKY ORDER SUMMARY (4 Cols)
                 ================================================================= -->
            <div class="lg:col-span-4 sticky top-28 space-y-4 reveal-right">
                
                <div class="bg-white rounded-3xl border border-stone-200/90 shadow-[0_8px_30px_rgba(0,0,0,0.04)] p-6 sm:p-7 space-y-6">
                    
                    <!-- Card Header -->
                    <div class="pb-4 border-b border-stone-200/80 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-mono uppercase tracking-widest text-[#8A1A28] font-bold block">
                                Endabrechnung
                            </span>
                            <h2 class="font-serif text-xl font-bold text-stone-900">
                                Bestellübersicht
                            </h2>
                        </div>
                        <span class="px-2.5 py-1 rounded-md bg-[#FAF7F2] border border-[#C5A16B]/30 text-[10px] font-mono font-bold text-[#8A1A28]">
                            DE / EU
                        </span>
                    </div>

                    <!-- Free Express Shipping Ribbon -->
                    <div class="p-3.5 bg-gradient-to-r from-emerald-500/10 to-teal-500/5 rounded-2xl border border-emerald-500/20 space-y-1.5">
                        <div class="flex items-center justify-between text-xs font-bold text-emerald-900">
                            <span class="flex items-center gap-1.5">
                                <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i>
                                <span>Kostenloser DHL Expressversand</span>
                            </span>
                            <span class="font-mono text-emerald-700">0,00 €</span>
                        </div>
                        <p class="text-[11px] text-emerald-800/80 font-light leading-snug">
                            Zustellung in 1–2 Werktagen innerhalb Deutschlands via DHL Express mit lückenlosem Tracking.
                        </p>
                    </div>

                    <!-- Voucher / Promotional Code Accordion -->
                    <div class="pt-2 border-t border-stone-200/80" x-data="{ open: false }">
                        <button 
                            type="button" 
                            @click="open = !open" 
                            class="w-full flex items-center justify-between text-xs font-mono font-bold text-stone-700 hover:text-stone-950 transition-colors py-1 cursor-pointer"
                        >
                            <span class="flex items-center gap-1.5">
                                <i data-lucide="tag" class="w-3.5 h-3.5 text-[#8A1A28]"></i>
                                <span>Gutschein- oder Aktionscode?</span>
                            </span>
                            <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-300" :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" x-collapse class="pt-3 space-y-2">
                            <!-- Input Form -->
                            <form @submit.prevent="submitCoupon" class="flex gap-2">
                                <input 
                                    type="text" 
                                    x-model="couponInput"
                                    placeholder="z.B. MEHAAJ10"
                                    class="flex-1 px-3.5 py-2 text-xs font-mono rounded-xl border border-stone-300 bg-[#FAF8F5] focus:bg-white focus:outline-none focus:border-[#C5A16B] focus:ring-1 focus:ring-[#C5A16B] uppercase placeholder:normal-case placeholder:text-stone-400"
                                >
                                <button 
                                    type="submit" 
                                    :disabled="couponLoading || !couponInput.trim()"
                                    class="px-4 py-2 bg-[#1E0205] hover:bg-[#35040B] text-white text-xs font-serif font-bold rounded-xl transition-all disabled:opacity-50 cursor-pointer active:scale-95 shadow-xs shrink-0"
                                >
                                    <span x-show="!couponLoading">Einlösen</span>
                                    <span x-show="couponLoading" class="inline-flex items-center gap-1">
                                        <i data-lucide="rotate-cw" class="w-3 h-3 animate-spin"></i>
                                    </span>
                                </button>
                            </form>

                            <!-- Error Message -->
                            <p x-show="couponError" x-text="couponError" class="text-[11px] text-red-600 font-mono"></p>

                            <!-- Applied Coupon Pill -->
                            <div x-show="$store.cart.appliedCoupon" class="p-2.5 bg-emerald-50 rounded-xl border border-emerald-300/60 flex items-center justify-between text-xs">
                                <div class="flex items-center gap-1.5 text-emerald-900 font-mono">
                                    <i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i>
                                    <span class="font-bold" x-text="$store.cart.appliedCoupon ? $store.cart.appliedCoupon.code : ''"></span>
                                    <span class="text-[10px] text-emerald-700" x-text="$store.cart.appliedCoupon ? '(' + $store.cart.appliedCoupon.percent + '% Rabatt)' : ''"></span>
                                </div>
                                <button 
                                    type="button" 
                                    @click="$store.cart.removeCoupon()" 
                                    class="text-emerald-700 hover:text-red-600 text-xs font-mono cursor-pointer"
                                    title="Gutschein entfernen"
                                >
                                    <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Price Calculations Matrix -->
                    <div class="space-y-3 pt-3 border-t border-stone-200/80 text-xs">
                        
                        <!-- Subtotal -->
                        <div class="flex justify-between items-center text-stone-700">
                            <span>Warenwert (Zwischensumme)</span>
                            <span class="font-mono font-semibold text-stone-900" x-text="$store.cart.formatPrice($store.cart.subtotal)"></span>
                        </div>

                        <!-- Discount (if applicable) -->
                        <div class="flex justify-between items-center text-emerald-700 font-semibold" x-show="$store.cart.discount > 0">
                            <span class="flex items-center gap-1">
                                <span>Aktionsrabatt</span>
                                <span class="font-mono text-[10px]" x-text="$store.cart.appliedCoupon ? '(' + $store.cart.appliedCoupon.code + ')' : ''"></span>
                            </span>
                            <span class="font-mono" x-text="'- ' + $store.cart.formatPrice($store.cart.discount)"></span>
                        </div>

                        <!-- Shipping -->
                        <div class="flex justify-between items-center text-stone-700">
                            <span class="flex items-center gap-1">
                                <span>DHL Express Versand</span>
                                <span class="text-[10px] font-mono text-stone-400">(DE &amp; EU)</span>
                            </span>
                            <span class="font-mono font-bold text-emerald-700">Kostenlos (0,00 €)</span>
                        </div>

                        <!-- Grand Total -->
                        <div class="pt-4 border-t border-stone-200/90 flex justify-between items-baseline">
                            <div>
                                <span class="font-serif text-lg font-bold text-stone-950 block">Gesamtsumme</span>
                                <span class="text-[10.5px] text-stone-500 font-mono block">inkl. 19% gesetzl. MwSt.</span>
                            </div>
                            <div class="text-right">
                                <span class="font-serif text-2xl font-bold text-[#1E0205] block" x-text="$store.cart.formatPrice($store.cart.total)"></span>
                                <span class="text-[10px] text-stone-500 font-mono">
                                    Enthaltene MwSt.: <span x-text="$store.cart.formatPrice($store.cart.vatAmount)"></span>
                                </span>
                            </div>
                        </div>

                    </div>

                    <!-- Primary Checkout CTA Button -->
                    <div class="space-y-3 pt-2">
                        <a 
                            href="{{ route('checkout') }}" 
                            class="relative group/btn overflow-hidden w-full py-4 bg-gradient-to-r from-[#180205] via-[#35040B] to-[#180205] hover:from-[#2A040B] hover:to-[#2A040B] text-white text-xs uppercase tracking-widest font-serif font-bold rounded-2xl text-center shadow-xl shadow-[#180205]/20 transition-all border border-[#C5A16B]/40 flex items-center justify-center gap-2.5 cursor-pointer active:scale-[0.98]"
                        >
                            <!-- Ambient Light Shimmer -->
                            <div class="absolute inset-0 w-1/2 h-full bg-gradient-to-r from-transparent via-white/10 to-transparent -skew-x-12 -translate-x-full group-hover/btn:translate-x-[300%] transition-transform duration-1000 pointer-events-none"></div>

                            <span class="relative z-10">Zur Kasse gehen</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 text-[#E5C287] group-hover/btn:translate-x-1 transition-transform relative z-10"></i>
                        </a>

                        <p class="text-[10px] text-center text-stone-500 font-mono">
                            Sichere 256-Bit SSL-Verbindung • Keine versteckten Kosten
                        </p>
                    </div>

                    <!-- German Quality & Legal Pillars -->
                    <div class="space-y-2.5 pt-4 border-t border-stone-200/80 text-[11px] text-stone-600">
                        <div class="flex items-center gap-2.5">
                            <div class="w-6 h-6 rounded-lg bg-[#38050E]/10 flex items-center justify-center text-[#8A1A28] shrink-0">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#8A1A28]"></i>
                            </div>
                            <span>30 Tage EU-Garantie &amp; unkomplizierte Rückgabe</span>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <div class="w-6 h-6 rounded-lg bg-[#38050E]/10 flex items-center justify-center text-[#8A1A28] shrink-0">
                                <i data-lucide="award" class="w-3.5 h-3.5 text-[#8A1A28]"></i>
                            </div>
                            <span>100% DIN EN ISO 14931 Vollnarbenleder</span>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <div class="w-6 h-6 rounded-lg bg-[#38050E]/10 flex items-center justify-center text-[#8A1A28] shrink-0">
                                <i data-lucide="lock" class="w-3.5 h-3.5 text-[#8A1A28]"></i>
                            </div>
                            <span>DSGVO-konform &amp; 256-Bit SSL-Verschlüsselung</span>
                        </div>
                    </div>

                    <!-- Accepted Payment Badges -->
                    <div class="pt-4 border-t border-stone-200/80">
                        <span class="text-[10px] font-mono uppercase tracking-wider text-stone-400 block mb-2 text-center">
                            Akzeptierte Zahlungsmethoden
                        </span>
                        <div class="flex flex-wrap items-center justify-center gap-1.5 text-[10px] font-mono text-stone-600">
                            <span class="px-2 py-1 rounded bg-[#FAF8F5] border border-stone-200">Klarna</span>
                            <span class="px-2 py-1 rounded bg-[#FAF8F5] border border-stone-200">PayPal</span>
                            <span class="px-2 py-1 rounded bg-[#FAF8F5] border border-stone-200">Visa</span>
                            <span class="px-2 py-1 rounded bg-[#FAF8F5] border border-stone-200">Mastercard</span>
                            <span class="px-2 py-1 rounded bg-[#FAF8F5] border border-stone-200">SEPA</span>
                            <span class="px-2 py-1 rounded bg-[#FAF8F5] border border-stone-200">Apple Pay</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Alpine Cart Page Controller Script -->
<script>
function cartPage() {
    return {
        couponInput: '',
        couponLoading: false,
        couponError: '',

        async submitCoupon() {
            const code = this.couponInput.trim();
            if (!code) return;
            
            this.couponLoading = true;
            this.couponError = '';

            try {
                const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                const csrfToken = csrfMeta ? csrfMeta.content : '';

                const response = await fetch('/api/coupon/validate', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        code: code,
                        subtotal: (window.Alpine && Alpine.store('cart')) ? Alpine.store('cart').subtotal : 0
                    })
                });

                const data = await response.json();

                if (data.success) {
                    if (window.Alpine && Alpine.store('cart')) {
                        const percent = data.value || (data.discount && Alpine.store('cart').subtotal > 0 
                            ? Math.round((data.discount / Alpine.store('cart').subtotal) * 100) 
                            : 10);
                        Alpine.store('cart').applyCoupon(data.code, percent, data.description || 'Aktionsrabatt');
                    }
                    this.couponInput = '';
                } else {
                    this.couponError = data.message || 'Gutscheincode konnte nicht angewendet werden.';
                }
            } catch (err) {
                // Graceful fallback for demo codes
                const upper = code.toUpperCase();
                if (['MEHAAJ10', 'WELCOME10', 'LUXURY10', 'VIP10'].includes(upper)) {
                    if (window.Alpine && Alpine.store('cart')) {
                        Alpine.store('cart').applyCoupon(upper, 10, 'Willkommensrabatt 10%');
                    }
                    this.couponInput = '';
                } else {
                    this.couponError = 'Gutscheincode nicht gefunden oder abgelaufen.';
                }
            } finally {
                this.couponLoading = false;
                if (window.refreshLucideIcons) window.refreshLucideIcons();
            }
        }
    };
}
</script>
@endsection
