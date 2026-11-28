@extends('user.layouts.app')

@section('title', 'Warenkorb | Maison MEHAAJ Feintäschnerkunst')
@section('meta_description', 'Ihr Warenkorb bei Maison MEHAAJ. Ausgewählte handgefertigte Meisterstücke aus 100% Vollnarbenleder. Kostenloser DHL Express Versand innerhalb Deutschlands.')
@section('robots', 'noindex, nofollow')

@section('content')
<div x-data class="bg-[#FAF7F2] min-h-screen py-10 lg:py-14 text-stone-900 selection:bg-[#C5A16B]/30 selection:text-[#240307]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb Navigation -->
        <nav aria-label="Breadcrumb" class="mb-6">
            <ol class="flex items-center gap-2 text-xs font-mono text-stone-500">
                <li>
                    <a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors">Startseite</a>
                </li>
                <li><span>/</span></li>
                <li class="text-stone-900 font-semibold" aria-current="page">Warenkorb</li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-stone-200 reveal">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-[#38050E]/10 border border-[#38050E]/20 text-[#38050E] text-[10px] uppercase font-mono tracking-widest font-bold mb-2">
                    Ihre Auswahl • Haute Maroquinerie
                </span>
                <h1 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-bold text-stone-900 tracking-tight">
                    Warenkorb (<span x-text="$store.cart.count"></span>)
                </h1>
            </div>

            <div class="flex items-center gap-2 text-xs text-stone-600 font-mono">
                <i data-lucide="shield-check" class="w-4 h-4 text-[#8A1A28]"></i>
                <span>DHL Express • 100% Vollnarbenleder • 30 Tage Rückgaberecht</span>
            </div>
        </div>

        <!-- Empty State -->
        <template x-if="$store.cart.items.length === 0">
            <div class="bg-white rounded-3xl border border-stone-200 p-10 sm:p-14 text-center max-w-lg mx-auto shadow-sm my-8">
                <div class="w-20 h-20 mx-auto mb-5 rounded-full bg-[#FAF7F2] border border-[#C5A16B]/30 flex items-center justify-center text-[#8A1A28] shadow-xs">
                    <i data-lucide="shopping-bag" class="w-9 h-9 text-[#8A1A28]"></i>
                </div>
                <h2 class="font-serif text-2xl font-bold text-stone-900 mb-2">Ihr Warenkorb ist leer</h2>
                <p class="text-xs text-stone-600 mb-8 leading-relaxed font-light">
                    Sie haben noch keine Meisterstücke ausgewählt. Entdecken Sie unsere handgefertigten Ledergürtel, Bifold-Brieftaschen und Reisetaschen.
                </p>
                <a 
                    href="{{ route('shop') }}" 
                    class="inline-flex items-center gap-2 px-7 py-3 bg-gradient-to-r from-[#240307] via-[#4A0714] to-[#240307] hover:from-[#35040B] hover:to-[#35040B] text-white text-xs uppercase tracking-widest font-serif font-bold rounded-xl shadow-md border border-[#C5A16B]/40 transition-all active:scale-95 cursor-pointer"
                >
                    <span>Kollektion entdecken</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-[#E5C287]"></i>
                </a>
            </div>
        </template>

        <!-- Active Bag Grid (Items on left, Summary on right) -->
        <div x-show="$store.cart.items.length > 0" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Items Table/Card Column (8 Cols) -->
            <div class="lg:col-span-8 bg-white rounded-2xl border border-stone-200 shadow-sm divide-y divide-stone-200 overflow-hidden reveal-left">
                
                <!-- Table Header (Desktop) -->
                <div class="p-4 bg-[#FAF8F5] hidden sm:grid sm:grid-cols-12 text-xs font-mono uppercase tracking-wider font-bold text-stone-700">
                    <div class="sm:col-span-6">Meisterstück</div>
                    <div class="sm:col-span-2 text-center">Einzelpreis</div>
                    <div class="sm:col-span-2 text-center">Anzahl</div>
                    <div class="sm:col-span-2 text-right">Zwischensumme</div>
                </div>

                <!-- Item Rows -->
                <template x-for="item in $store.cart.items" :key="item.key">
                    <div class="p-4 sm:p-6 sm:grid sm:grid-cols-12 sm:items-center gap-4 flex flex-col hover:bg-[#FAF8F5]/50 transition-colors">
                        
                        <!-- Product Info (6 cols) -->
                        <div class="sm:col-span-6 flex items-start gap-4 w-full">
                            <img 
                                :src="item.image" 
                                :alt="item.name" 
                                class="w-20 h-24 object-cover rounded-xl bg-stone-100 border border-stone-200 shadow-xs shrink-0"
                            >
                            <div class="flex-1 min-w-0">
                                <span class="text-[9.5px] uppercase font-mono tracking-wider text-[#8A1A28] font-bold block" x-text="item.category"></span>
                                <h3 class="font-serif text-base font-bold text-stone-900 truncate" x-text="item.name"></h3>
                                
                                <div class="mt-1 flex flex-wrap gap-1.5" x-show="item.variant || item.engraved_name">
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold text-stone-800 bg-[#FAF7F2] border border-stone-200" x-show="item.variant" x-text="item.variant"></span>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold text-[#8A1A28] bg-amber-50 border border-amber-300/60" x-show="item.engraved_name">
                                        <span>Gravur:</span> <strong x-text="item.engraved_name"></strong>
                                    </span>
                                </div>

                                <div class="sm:hidden font-mono text-xs text-stone-600 mt-1.5">
                                    <span x-text="$store.cart.formatPrice(item.price)"></span> je Stück
                                </div>

                                <button 
                                    type="button" 
                                    @click="$store.cart.removeItem(item.key)" 
                                    class="text-xs text-stone-400 hover:text-red-600 mt-2.5 flex items-center gap-1 focus:outline-none transition-colors cursor-pointer"
                                >
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    <span>Entfernen</span>
                                </button>
                            </div>
                        </div>

                        <!-- Price (2 cols) - Desktop only -->
                        <div class="hidden sm:block sm:col-span-2 text-center text-sm font-serif font-semibold text-stone-900">
                            <span x-text="$store.cart.formatPrice(item.price)"></span>
                        </div>

                        <!-- Mobile Bottom Action Row (Stepper + Subtotal) -->
                        <div class="w-full flex sm:contents items-center justify-between pt-2 border-t sm:border-t-0 border-stone-100">
                            <!-- Quantity Selector (2 cols) -->
                            <div class="sm:col-span-2 flex items-center sm:justify-center">
                                <div class="flex items-center border border-stone-300 rounded-lg overflow-hidden bg-[#FAF8F5]">
                                    <button 
                                        type="button" 
                                        @click="$store.cart.updateQuantity(item.key, item.quantity - 1)" 
                                        class="w-7 h-8 flex items-center justify-center hover:bg-stone-200 text-stone-800 transition-colors cursor-pointer"
                                        :disabled="item.quantity <= 1"
                                        aria-label="Menge verringern"
                                    >
                                        <i data-lucide="minus" class="w-3 h-3"></i>
                                    </button>
                                    <span class="w-8 text-center text-xs font-bold text-stone-900" x-text="item.quantity"></span>
                                    <button 
                                        type="button" 
                                        @click="$store.cart.updateQuantity(item.key, item.quantity + 1)" 
                                        class="w-7 h-8 flex items-center justify-center hover:bg-stone-200 text-stone-800 transition-colors cursor-pointer"
                                        aria-label="Menge erhöhen"
                                    >
                                        <i data-lucide="plus" class="w-3 h-3"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Subtotal (2 cols) -->
                            <div class="sm:col-span-2 text-right">
                                <span class="sm:hidden text-[10px] text-stone-500 block">Zwischensumme</span>
                                <span class="font-serif text-sm sm:text-base font-bold text-stone-950">
                                    <span x-text="$store.cart.formatPrice(item.price * item.quantity)"></span>
                                </span>
                            </div>
                        </div>

                    </div>
                </template>

                <!-- Cart Footer Actions -->
                <div class="p-4 bg-[#FAF8F5] flex items-center justify-between">
                    <a href="{{ route('shop') }}" class="text-xs font-mono uppercase tracking-wider text-stone-600 hover:text-stone-900 flex items-center gap-1.5 font-bold transition-colors">
                        <i data-lucide="arrow-left" class="w-3.5 h-3.5 text-[#8A1A28]"></i>
                        <span>Weiter einkaufen</span>
                    </a>
                    <button 
                        type="button" 
                        @click="$store.cart.confirmClear()" 
                        class="text-xs text-stone-500 hover:text-red-600 transition-colors underline cursor-pointer"
                    >
                        Warenkorb leeren
                    </button>
                </div>

            </div>

            <!-- Order Summary Sidebar (4 Cols) -->
            <div class="lg:col-span-4 bg-white rounded-2xl border border-stone-200 shadow-sm p-6 space-y-6 reveal-right">
                
                <h2 class="font-serif text-base font-bold text-stone-900 uppercase tracking-wider pb-3 border-b border-stone-200 flex items-center justify-between">
                    <span>Bestellübersicht</span>
                    <span class="text-xs text-[#8A1A28] font-mono font-bold">DE / EU</span>
                </h2>

                <div class="space-y-3 text-xs text-stone-800">
                    <div class="flex justify-between">
                        <span class="text-stone-600">Warenwert</span>
                        <span class="font-semibold text-stone-900" x-text="$store.cart.formatPrice($store.cart.subtotal)"></span>
                    </div>

                    <div class="flex justify-between text-emerald-700 font-semibold" x-show="$store.cart.discount > 0">
                        <span>Aktionsrabatt</span>
                        <span x-text="'- ' + $store.cart.formatPrice($store.cart.discount)"></span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-stone-600">DHL Express Versand</span>
                        <span class="font-bold text-emerald-700">Kostenlos (0,00 €)</span>
                    </div>

                    <div class="p-3 bg-[#FAF8F5] rounded-xl border border-stone-200 text-[11px] text-stone-700 space-y-1">
                        <div class="flex items-center gap-1.5 font-bold text-stone-900">
                            <i data-lucide="truck" class="w-3.5 h-3.5 text-[#8A1A28]"></i>
                            <span>Kostenloser Expressversand</span>
                        </div>
                        <p class="font-light text-stone-600 leading-snug">
                            Zustellung in 1–2 Werktagen innerhalb Deutschlands via DHL Express mit lückenloser Sendungsverfolgung.
                        </p>
                    </div>

                    <div class="pt-3 border-t border-stone-200 flex justify-between items-baseline text-base font-bold text-stone-950 font-serif">
                        <span>Gesamtsumme</span>
                        <span class="text-lg text-[#8A1A28] font-bold" x-text="$store.cart.formatPrice($store.cart.total)"></span>
                    </div>

                    <p class="text-[10.5px] text-stone-500 text-right leading-tight">
                        Inkl. 19% gesetzliche MwSt. (<span x-text="$store.cart.formatPrice($store.cart.vatAmount)"></span>)
                    </p>
                </div>

                <!-- Checkout CTA -->
                <a 
                    href="{{ route('checkout') }}" 
                    class="w-full py-3.5 bg-gradient-to-r from-[#240307] via-[#4A0714] to-[#240307] hover:from-[#35040B] hover:to-[#35040B] text-white text-xs uppercase tracking-widest font-serif font-bold rounded-xl text-center block shadow-md transition-all border border-[#C5A16B]/40 flex items-center justify-center gap-2 cursor-pointer active:scale-[0.98]"
                >
                    <span>Zur Kasse gehen</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-[#E5C287]"></i>
                </a>

                <!-- German Quality & Legal Reassurance Badges -->
                <div class="space-y-2.5 pt-3 border-t border-stone-200 text-[11px] text-stone-600">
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

            </div>

        </div>

    </div>
</div>
@endsection
