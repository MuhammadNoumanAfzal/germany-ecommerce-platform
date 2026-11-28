@extends('user.layouts.app')

@section('title', 'Sicherer Checkout | Maison MEHAAJ Feintäschnerkunst')
@section('meta_description', 'Schließen Sie Ihre Bestellung bei Maison MEHAAJ sicher ab. Kostenloser DHL Express Versand in Deutschland & der EU. Zahlung per Klarna, PayPal, Kreditkarte oder Vorkasse.')
@section('robots', 'noindex, nofollow')

@section('content')
<div 
    x-data="checkoutForm()" 
    class="bg-[#FAF7F2] min-h-screen py-8 lg:py-12 text-stone-900 selection:bg-[#C5A16B]/30 selection:text-[#240307]"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb Stepper (German Standard) -->
        <nav aria-label="Bestellfortschritt" class="max-w-xl mx-auto mb-8 no-print" x-show="!orderPlaced">
            <div class="flex items-center justify-between text-xs font-mono font-semibold">
                
                <!-- Step 1: Warenkorb -->
                <a href="{{ route('cart') }}" class="flex items-center gap-2 text-stone-600 hover:text-stone-900 transition-colors">
                    <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center text-[10px] font-bold">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                    </span>
                    <span class="hidden sm:inline">1. Warenkorb</span>
                </a>

                <div class="flex-1 h-0.5 mx-3 bg-stone-200">
                    <div class="h-full bg-[#C5A16B] transition-all duration-500" :style="orderPlaced ? 'width: 100%' : 'width: 50%'"></div>
                </div>

                <!-- Step 2: Kasse & Zahlung -->
                <div class="flex items-center gap-2" :class="orderPlaced ? 'text-stone-600' : 'text-[#8A1A28] font-bold'">
                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px]" :class="orderPlaced ? 'bg-emerald-100 text-emerald-800' : 'bg-[#38050E] text-[#E5C287] font-bold shadow-xs'">
                        <template x-if="orderPlaced">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        </template>
                        <template x-if="!orderPlaced">
                            <span>2</span>
                        </template>
                    </span>
                    <span class="hidden sm:inline">2. Kasse &amp; Zahlung</span>
                </div>

                <div class="flex-1 h-0.5 mx-3 bg-stone-200">
                    <div class="h-full bg-[#C5A16B] transition-all duration-500" :style="orderPlaced ? 'width: 100%' : 'width: 0%'"></div>
                </div>

                <!-- Step 3: Bestätigung -->
                <div class="flex items-center gap-2" :class="orderPlaced ? 'text-[#8A1A28] font-bold' : 'text-stone-400'">
                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px]" :class="orderPlaced ? 'bg-[#38050E] text-[#E5C287] font-bold shadow-xs' : 'bg-stone-200 text-stone-500'">
                        <span>3</span>
                    </span>
                    <span class="hidden sm:inline">3. Bestätigung</span>
                </div>
            </div>
        </nav>

        <!-- Header -->
        <div class="mb-8 text-center max-w-2xl mx-auto no-print" x-show="!orderPlaced">
            <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[10.5px] uppercase font-mono tracking-widest font-bold border border-emerald-200 mb-2 shadow-2xs">
                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-600"></i>
                <span>Sichere SSL 256-Bit Verbindung • Gast-Bestellung</span>
            </span>
            <h1 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-bold text-stone-900 tracking-tight">
                Bestellung abschließen
            </h1>
            <p class="text-xs sm:text-sm text-stone-600 mt-1.5 font-light leading-relaxed">
                Handgefertigt aus 100% zertifiziertem Vollnarbenleder. Kostenloser Expressversand mit DHL.
            </p>
        </div>


        <!-- =========================================================================
             SUCCESS: ORDER CONFIRMATION VIEW (Bestellbestätigung)
             ========================================================================= -->
        <div 
            id="order-confirmation-receipt"
            x-show="orderPlaced" 
            x-cloak 
            x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0 translate-y-6 scale-98"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            class="max-w-2xl mx-auto bg-white p-6 sm:p-10 rounded-3xl border border-[#C5A16B]/40 shadow-2xl text-center relative overflow-hidden print-invoice"
        >
            <div class="text-[10.5px] font-mono tracking-widest text-[#8A1A28] font-bold uppercase mb-2">
                Maison MEHAAJ Atelier München
            </div>

            <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-4 rounded-full bg-emerald-50 border-2 border-emerald-300 text-emerald-600 flex items-center justify-center shadow-lg ring-8 ring-emerald-50/50">
                <i data-lucide="check" class="w-8 h-8 sm:w-10 sm:h-10 text-emerald-600"></i>
            </div>
            
            <span class="text-xs uppercase font-mono tracking-widest text-[#C5A16B] font-bold">
                Auftrag erfolgreich erteilt
            </span>

            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900 mt-1 mb-2">
                Vielen Dank, <span x-text="firstName" class="text-[#8A1A28]"></span>!
            </h2>

            <p class="text-xs sm:text-sm text-stone-600 mb-6 leading-relaxed max-w-lg mx-auto font-light">
                Ihre Bestellung wurde erfolgreich erfasst mit der Auftragsnummer <strong class="text-stone-900 font-mono bg-[#FAF7F2] px-2 py-0.5 rounded border border-stone-300 select-all" x-text="orderNumber"></strong>. Wir haben eine Bestätigung an <span class="font-bold text-stone-900" x-text="email"></span> gesendet.
            </p>

            <!-- Order Details Box -->
            <div class="bg-[#FAF8F5] p-5 sm:p-6 rounded-2xl border border-stone-200 text-left text-xs text-stone-800 space-y-3 mb-6 shadow-2xs">
                
                <div class="flex justify-between items-center border-b border-stone-200 pb-2">
                    <span class="text-stone-500">Zahlungsart:</span>
                    <span class="font-bold text-stone-900" x-text="{
                        'card': 'Kreditkarte (Visa / Mastercard)',
                        'paypal': 'PayPal (Käuferschutz)',
                        'klarna': 'Klarna Rechnungskauf',
                        'sepa': 'SEPA-Lastschrift',
                        'vorkasse': 'Vorkasse / Banküberweisung'
                    }[paymentMethod] || 'Kreditkarte'"></span>
                </div>

                <div class="flex justify-between items-center border-b border-stone-200 pb-2">
                    <span class="text-stone-500">Lieferadresse:</span>
                    <span class="font-semibold text-right text-stone-900" x-text="address + ', ' + postalCode + ' ' + city + ' (' + country + ')'"></span>
                </div>

                <div class="flex justify-between items-center border-b border-stone-200 pb-2 font-serif text-sm font-bold text-stone-900">
                    <span class="flex items-center gap-1.5 text-stone-900">
                        <i data-lucide="truck" class="w-4 h-4 text-[#8A1A28]"></i>
                        Voraussichtliche Zustellung:
                    </span>
                    <span class="text-emerald-700 font-bold">1–2 Werktage (DHL Express)</span>
                </div>

                <!-- Items Breakdown -->
                <div class="pt-2 divide-y divide-stone-200" x-show="placedOrderItems && placedOrderItems.length > 0">
                    <div class="text-[10px] font-bold font-mono uppercase tracking-wider text-stone-500 pb-2 flex justify-between">
                        <span>Bestellte Meisterstücke</span>
                        <span x-text="placedOrderDate"></span>
                    </div>

                    <template x-for="item in placedOrderItems" :key="'placed-' + item.key">
                        <div class="py-2.5 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-3 min-w-0">
                                <img :src="item.image" class="w-10 h-12 object-cover rounded-lg border border-stone-200 shrink-0">
                                <div class="min-w-0">
                                    <div class="font-bold text-stone-900 truncate" x-text="item.name"></div>
                                    <div class="text-[10px] text-stone-500 flex items-center gap-1.5 flex-wrap">
                                        <span x-show="item.variant" x-text="item.variant"></span>
                                        <span x-show="item.engraved_name" class="text-[#8A1A28] font-bold" x-text="'Gravur: ' + item.engraved_name"></span>
                                        <span>•</span>
                                        <span class="font-bold text-stone-700" x-text="'Menge: ' + item.quantity"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="font-serif font-bold text-stone-900 shrink-0" x-text="formatCurrency(item.price * item.quantity)"></div>
                        </div>
                    </template>

                    <div class="pt-3 space-y-1.5 text-xs">
                        <div class="flex justify-between text-stone-600">
                            <span>Zwischensumme:</span>
                            <span class="font-bold text-stone-900" x-text="formatCurrency(placedOrderSubtotal)"></span>
                        </div>
                        <div class="flex justify-between text-emerald-700 font-semibold" x-show="placedOrderDiscount > 0">
                            <span>Rabatt:</span>
                            <span x-text="'- ' + formatCurrency(placedOrderDiscount)"></span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>DHL Express Versand:</span>
                            <span class="font-bold text-emerald-700">Kostenlos (0,00 €)</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-stone-300 font-serif text-base font-bold text-stone-950">
                            <span>Gesamtbetrag (inkl. 19% MwSt.):</span>
                            <span class="text-[#8A1A28] font-bold" x-text="formatCurrency(placedOrderTotal)"></span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 no-print">
                <button 
                    type="button" 
                    @click="window.print()" 
                    class="w-full sm:w-auto px-5 py-2.5 bg-stone-900 hover:bg-black text-white text-xs uppercase tracking-widest font-bold rounded-xl shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer"
                >
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Bestellbeleg drucken</span>
                </button>

                <a 
                    href="{{ route('contact') }}" 
                    class="w-full sm:w-auto px-5 py-2.5 bg-white hover:bg-stone-100 text-stone-800 text-xs uppercase tracking-widest font-semibold rounded-xl border border-stone-300 transition-colors flex items-center justify-center gap-2"
                >
                    <i data-lucide="message-square" class="w-4 h-4 text-[#8A1A28]"></i>
                    <span>Atelier-Concierge</span>
                </a>

                <a 
                    href="{{ route('shop') }}" 
                    class="w-full sm:w-auto px-5 py-2.5 bg-gradient-to-r from-[#240307] to-[#3E0610] text-white text-xs uppercase tracking-widest font-semibold rounded-xl shadow-md border border-[#C5A16B]/40 transition-all flex items-center justify-center gap-2 cursor-pointer"
                >
                    Weiter einkaufen
                </a>
            </div>

        </div>


        <!-- =========================================================================
             ACTIVE CHECKOUT INTERFACE: 2-COLUMN LUXURY GRID
             ========================================================================= -->
        <div x-show="!orderPlaced" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Column: Checkout Steps (7 Cols) -->
            <div class="lg:col-span-7 space-y-6">
                
                <form @submit.prevent="submitOrder()" class="space-y-6" id="checkout-main-form">
                    
                    <!-- STEP 1: Rechnungs- & Lieferadresse (German Standard) -->
                    <div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-7 shadow-sm space-y-5">
                        
                        <div class="flex items-center justify-between pb-3 border-b border-stone-200">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-lg bg-[#38050E] text-[#E5C287] flex items-center justify-center font-mono text-xs font-bold">
                                    1
                                </span>
                                <h2 class="font-serif text-base sm:text-lg font-bold text-stone-900">
                                    Liefer- &amp; Rechnungsadresse
                                </h2>
                            </div>
                            <span class="text-[11px] text-stone-500 font-mono">Schritt 1 von 2</span>
                        </div>

                        <!-- Country Selection (Deutschland pre-selected) -->
                        <div>
                            <label for="country" class="block text-xs font-mono uppercase tracking-wider font-bold text-stone-700 mb-1">
                                Land / Region <span class="text-red-500">*</span>
                            </label>
                            <select 
                                id="country" 
                                x-model="country"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:border-[#8A1A28] focus:ring-1 focus:ring-[#8A1A28] text-xs font-medium text-stone-900 bg-[#FAF8F5] transition-colors"
                            >
                                <option value="Deutschland" selected>Deutschland (Kostenloser DHL Express)</option>
                                <option value="Österreich">Österreich (Kostenloser DHL Express)</option>
                                <option value="Schweiz">Schweiz (Zollfrei versichert)</option>
                                <option value="Niederlande">Niederlande</option>
                                <option value="Belgien">Belgien</option>
                                <option value="Luxemburg">Luxemburg</option>
                                <option value="Frankreich">Frankreich</option>
                                <option value="Italien">Italien</option>
                                <option value="Spanien">Spanien</option>
                            </select>
                        </div>

                        <!-- Name Fields (Vorname & Nachname) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="first_name" class="block text-xs font-mono uppercase tracking-wider font-bold text-stone-700 mb-1">
                                    Vorname <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="first_name" 
                                    x-model="firstName" 
                                    required 
                                    placeholder="z.B. Maximilian"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:border-[#8A1A28] focus:ring-1 focus:ring-[#8A1A28] text-xs text-stone-900 bg-white placeholder-stone-400 transition-colors"
                                >
                            </div>

                            <div>
                                <label for="last_name" class="block text-xs font-mono uppercase tracking-wider font-bold text-stone-700 mb-1">
                                    Nachname <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="last_name" 
                                    x-model="lastName" 
                                    required 
                                    placeholder="z.B. von Weber"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:border-[#8A1A28] focus:ring-1 focus:ring-[#8A1A28] text-xs text-stone-900 bg-white placeholder-stone-400 transition-colors"
                                >
                            </div>
                        </div>

                        <!-- Street & House Number -->
                        <div>
                            <label for="address" class="block text-xs font-mono uppercase tracking-wider font-bold text-stone-700 mb-1">
                                Straße und Hausnummer <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="address" 
                                x-model="address" 
                                required 
                                placeholder="z.B. Maximilianstraße 35"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:border-[#8A1A28] focus:ring-1 focus:ring-[#8A1A28] text-xs text-stone-900 bg-white placeholder-stone-400 transition-colors"
                            >
                        </div>

                        <!-- Postal Code & City (Standard German format: PLZ & Ort) -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label for="postal_code" class="block text-xs font-mono uppercase tracking-wider font-bold text-stone-700 mb-1">
                                    Postleitzahl <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="postal_code" 
                                    x-model="postalCode" 
                                    required 
                                    placeholder="80539"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:border-[#8A1A28] focus:ring-1 focus:ring-[#8A1A28] text-xs text-stone-900 bg-white placeholder-stone-400 font-mono transition-colors"
                                >
                            </div>

                            <div class="sm:col-span-2">
                                <label for="city" class="block text-xs font-mono uppercase tracking-wider font-bold text-stone-700 mb-1">
                                    Ort / Stadt <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="city" 
                                    x-model="city" 
                                    required 
                                    placeholder="z.B. München"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:border-[#8A1A28] focus:ring-1 focus:ring-[#8A1A28] text-xs text-stone-900 bg-white placeholder-stone-400 transition-colors"
                                >
                            </div>
                        </div>

                        <!-- Contact Details: Email & Phone -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-stone-100">
                            <div>
                                <label for="email" class="block text-xs font-mono uppercase tracking-wider font-bold text-stone-700 mb-1">
                                    E-Mail-Adresse <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    x-model="email" 
                                    required 
                                    placeholder="fuer.dhl.tracking@beispiel.de"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:border-[#8A1A28] focus:ring-1 focus:ring-[#8A1A28] text-xs text-stone-900 bg-white placeholder-stone-400 transition-colors"
                                >
                                <span class="text-[10px] text-stone-500 mt-0.5 block">Für DHL Express Tracking &amp; Bestellbeleg</span>
                            </div>

                            <div>
                                <label for="phone" class="block text-xs font-mono uppercase tracking-wider font-bold text-stone-700 mb-1">
                                    Telefonnummer <span class="text-stone-400 font-normal">(Optional)</span>
                                </label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    x-model="phone" 
                                    placeholder="+49 170 1234567"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:border-[#8A1A28] focus:ring-1 focus:ring-[#8A1A28] text-xs text-stone-900 bg-white placeholder-stone-400 font-mono transition-colors"
                                >
                                <span class="text-[10px] text-stone-500 mt-0.5 block">Für Lieferavisierung bei DHL Express</span>
                            </div>
                        </div>

                        <!-- Order Notes -->
                        <div class="pt-2 border-t border-stone-100">
                            <label for="order_notes" class="block text-xs font-mono uppercase tracking-wider font-bold text-stone-700 mb-1">
                                Anmerkung zur Bestellung <span class="text-stone-400 font-normal">(Optional)</span>
                            </label>
                            <input 
                                type="text" 
                                id="order_notes" 
                                x-model="orderNotes" 
                                placeholder="z.B. Paket beim Nachbarn abgeben oder Klingelhinweis"
                                class="w-full px-3.5 py-2 rounded-xl border border-stone-300 focus:border-[#8A1A28] text-xs text-stone-900 bg-white placeholder-stone-400 transition-colors"
                            >
                        </div>

                    </div>


                    <!-- STEP 2: Zahlungsmethode wählen (Modern German Standard) -->
                    <div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-7 shadow-sm space-y-4">
                        
                        <div class="flex items-center justify-between pb-3 border-b border-stone-200">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-lg bg-[#38050E] text-[#E5C287] flex items-center justify-center font-mono text-xs font-bold">
                                    2
                                </span>
                                <h2 class="font-serif text-base sm:text-lg font-bold text-stone-900">
                                    Zahlungsart wählen
                                </h2>
                            </div>
                            <span class="text-[11px] text-stone-500 font-mono">Schritt 2 von 2</span>
                        </div>

                        <!-- Payment Method Radio Cards -->
                        <div class="space-y-3">
                            
                            <!-- 1. Kreditkarte -->
                            <label class="p-3.5 rounded-xl border cursor-pointer block transition-all" :class="paymentMethod === 'card' ? 'border-[#8A1A28] bg-[#FAF7F2] shadow-xs ring-1 ring-[#8A1A28]' : 'border-stone-200 hover:border-stone-300 bg-white'">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <input type="radio" name="payment_method" value="card" x-model="paymentMethod" class="text-[#8A1A28] focus:ring-[#8A1A28]">
                                        <div>
                                            <span class="font-serif text-xs sm:text-sm font-bold text-stone-900 block">Kreditkarte (Visa, Mastercard, Amex)</span>
                                            <span class="text-[11px] text-stone-600 block">Sichere 256-Bit SSL-Verschlüsselung mit 3D-Secure</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1.5 text-stone-500 font-mono text-[10px]">
                                        <span class="px-1.5 py-0.5 rounded bg-stone-100 border border-stone-200 font-bold">VISA</span>
                                        <span class="px-1.5 py-0.5 rounded bg-stone-100 border border-stone-200 font-bold">MC</span>
                                        <span class="px-1.5 py-0.5 rounded bg-stone-100 border border-stone-200 font-bold">AMEX</span>
                                    </div>
                                </div>
                            </label>

                            <!-- 2. PayPal -->
                            <label class="p-3.5 rounded-xl border cursor-pointer block transition-all" :class="paymentMethod === 'paypal' ? 'border-[#8A1A28] bg-[#FAF7F2] shadow-xs ring-1 ring-[#8A1A28]' : 'border-stone-200 hover:border-stone-300 bg-white'">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <input type="radio" name="payment_method" value="paypal" x-model="paymentMethod" class="text-[#8A1A28] focus:ring-[#8A1A28]">
                                        <div>
                                            <span class="font-serif text-xs sm:text-sm font-bold text-stone-900 block">PayPal</span>
                                            <span class="text-[11px] text-stone-600 block">Bequem und sicher bezahlen mit vollständigem PayPal-Käuferschutz</span>
                                        </div>
                                    </div>
                                    <span class="px-2 py-0.5 rounded bg-[#003087]/10 text-[#003087] font-bold text-xs font-mono">PayPal</span>
                                </div>
                            </label>

                            <!-- 3. Klarna -->
                            <label class="p-3.5 rounded-xl border cursor-pointer block transition-all" :class="paymentMethod === 'klarna' ? 'border-[#8A1A28] bg-[#FAF7F2] shadow-xs ring-1 ring-[#8A1A28]' : 'border-stone-200 hover:border-stone-300 bg-white'">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <input type="radio" name="payment_method" value="klarna" x-model="paymentMethod" class="text-[#8A1A28] focus:ring-[#8A1A28]">
                                        <div>
                                            <span class="font-serif text-xs sm:text-sm font-bold text-stone-900 block">Klarna (Rechnung &amp; Sofort)</span>
                                            <span class="text-[11px] text-stone-600 block">Erst Meisterstück begutachten, dann entspannt innerhalb von 30 Tagen zahlen</span>
                                        </div>
                                    </div>
                                    <span class="px-2 py-0.5 rounded bg-[#FFB3C7]/30 text-stone-900 font-bold text-xs font-mono">Klarna.</span>
                                </div>
                            </label>

                            <!-- 4. SEPA-Lastschrift -->
                            <label class="p-3.5 rounded-xl border cursor-pointer block transition-all" :class="paymentMethod === 'sepa' ? 'border-[#8A1A28] bg-[#FAF7F2] shadow-xs ring-1 ring-[#8A1A28]' : 'border-stone-200 hover:border-stone-300 bg-white'">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <input type="radio" name="payment_method" value="sepa" x-model="paymentMethod" class="text-[#8A1A28] focus:ring-[#8A1A28]">
                                        <div>
                                            <span class="font-serif text-xs sm:text-sm font-bold text-stone-900 block">SEPA-Lastschrift</span>
                                            <span class="text-[11px] text-stone-600 block">Direkter, sicherer Bankeinzug von Ihrem europäischen Girokonto</span>
                                        </div>
                                    </div>
                                    <span class="px-2 py-0.5 rounded bg-stone-100 border border-stone-200 text-stone-800 font-bold text-xs font-mono">SEPA</span>
                                </div>
                            </label>

                            <!-- 5. Vorkasse / Banküberweisung -->
                            <label class="p-3.5 rounded-xl border cursor-pointer block transition-all" :class="paymentMethod === 'vorkasse' ? 'border-[#8A1A28] bg-[#FAF7F2] shadow-xs ring-1 ring-[#8A1A28]' : 'border-stone-200 hover:border-stone-300 bg-white'">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <input type="radio" name="payment_method" value="vorkasse" x-model="paymentMethod" class="text-[#8A1A28] focus:ring-[#8A1A28]">
                                        <div>
                                            <span class="font-serif text-xs sm:text-sm font-bold text-stone-900 block">Vorkasse / Banküberweisung</span>
                                            <span class="text-[11px] text-stone-600 block">Direkte Überweisung auf unser deutsches Atelier-Geschäftskonto</span>
                                        </div>
                                    </div>
                                    <i data-lucide="building-2" class="w-4 h-4 text-stone-500"></i>
                                </div>
                            </label>

                        </div>

                    </div>


                    <!-- STEP 3: Rechtliche Bestätigungen (§ 312j BGB / Button-Lösung) -->
                    <div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-7 shadow-sm space-y-4">
                        
                        <div class="space-y-3">
                            <!-- Checkbox 1: AGB & Widerrufsbelehrung -->
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input 
                                    type="checkbox" 
                                    x-model="acceptedTerms" 
                                    required 
                                    class="mt-1 text-[#8A1A28] focus:ring-[#8A1A28] rounded border-stone-300"
                                >
                                <span class="text-xs text-stone-700 leading-relaxed font-light">
                                    Ich habe die <a href="{{ route('policy.terms') }}" target="_blank" class="font-semibold text-stone-900 underline hover:text-[#8A1A28]">Allgemeinen Geschäftsbedingungen (AGB)</a> und die <a href="{{ route('policy.returns') }}" target="_blank" class="font-semibold text-stone-900 underline hover:text-[#8A1A28]">Widerrufsbelehrung</a> gelesen und erkläre mich mit deren Geltung einverstanden. <span class="text-red-500">*</span>
                                </span>
                            </label>

                            <!-- Checkbox 2: Datenschutz (DSGVO) -->
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input 
                                    type="checkbox" 
                                    x-model="acceptedPrivacy" 
                                    required 
                                    class="mt-1 text-[#8A1A28] focus:ring-[#8A1A28] rounded border-stone-300"
                                >
                                <span class="text-xs text-stone-700 leading-relaxed font-light">
                                    Ich willige in die Verarbeitung meiner Daten gemäß der <a href="{{ route('policy.privacy') }}" target="_blank" class="font-semibold text-stone-900 underline hover:text-[#8A1A28]">Datenschutzerklärung</a> ein. <span class="text-red-500">*</span>
                                </span>
                            </label>
                        </div>

                        <!-- Error Message Alert -->
                        <div x-show="errorMessage" x-cloak class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
                            <span x-text="errorMessage"></span>
                        </div>

                        <!-- Button-Lösung (§ 312j Abs. 3 BGB): Legally Mandatory Button Label -->
                        <button 
                            type="submit" 
                            :disabled="isSubmitting || !acceptedTerms || !acceptedPrivacy || ($store.cart && $store.cart.count === 0)"
                            class="w-full py-4 px-6 bg-gradient-to-r from-[#240307] via-[#4A0714] to-[#240307] hover:from-[#35040B] hover:to-[#35040B] text-white text-sm uppercase tracking-widest font-serif font-bold rounded-xl shadow-lg border border-[#C5A16B]/50 transition-all flex items-center justify-center gap-2.5 active:scale-[0.98] cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <template x-if="isSubmitting">
                                <span class="flex items-center gap-2">
                                    <i data-lucide="loader-2" class="w-4 h-4 animate-spin text-[#E5C287]"></i>
                                    <span>Bestellung wird übermittelt...</span>
                                </span>
                            </template>
                            <template x-if="!isSubmitting">
                                <span class="flex items-center gap-2">
                                    <i data-lucide="lock" class="w-4 h-4 text-[#E5C287]"></i>
                                    <span>Zahlungspflichtig bestellen</span>
                                </span>
                            </template>
                        </button>

                        <p class="text-[10px] text-stone-500 text-center leading-snug">
                            Mit Klick auf „Zahlungspflichtig bestellen“ schließen Sie einen rechtsverbindlichen Kaufvertrag ab. Widerrufsfrist: 30 Tage.
                        </p>

                    </div>

                </form>

            </div>


            <!-- Right Column: Bestellübersicht (Order Summary Sidebar - 5 Cols) -->
            <div class="lg:col-span-5 bg-white rounded-2xl border border-stone-200 shadow-sm p-6 space-y-5 sticky top-24">
                
                <h3 class="font-serif text-base font-bold text-stone-900 uppercase tracking-wider pb-3 border-b border-stone-200 flex items-center justify-between">
                    <span>Ihre Bestellung</span>
                    <span class="text-xs font-mono text-stone-500 font-normal">
                        (<span x-text="$store.cart ? $store.cart.count : 0"></span> Meisterstücke)
                    </span>
                </h3>

                <!-- Cart Items List (Compact Scrollable) -->
                <div class="space-y-3.5 max-h-72 overflow-y-auto divide-y divide-stone-100 pr-1 scrollbar-thin">
                    <template x-for="item in ($store.cart ? $store.cart.items : [])" :key="'checkout-' + item.key">
                        <div class="pt-3.5 first:pt-0 flex items-center gap-3">
                            <div class="relative w-14 h-16 rounded-xl bg-stone-100 border border-stone-200 overflow-hidden shrink-0">
                                <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                                <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-[#38050E] text-[#E5C287] text-[10px] font-mono font-bold flex items-center justify-center border border-white" x-text="item.quantity"></span>
                            </div>
                            <div class="min-w-0 flex-1 text-xs">
                                <h4 class="font-serif font-bold text-stone-900 truncate" x-text="item.name"></h4>
                                <div class="text-[10.5px] text-stone-500 flex items-center gap-1.5 flex-wrap mt-0.5">
                                    <span x-show="item.variant" x-text="item.variant"></span>
                                    <span x-show="item.engraved_name" class="text-[#8A1A28] font-bold" x-text="'Gravur: ' + item.engraved_name"></span>
                                </div>
                            </div>
                            <div class="font-serif font-bold text-sm text-stone-900 shrink-0">
                                <span x-text="formatCurrency(item.price * item.quantity)"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Coupon / Gutscheincode Input -->
                <div class="pt-3 border-t border-stone-200" x-data="{ couponInput: '' }">
                    <div class="flex gap-2">
                        <input 
                            type="text" 
                            x-model="couponInput" 
                            placeholder="Gutscheincode"
                            class="flex-1 px-3 py-2 rounded-xl border border-stone-300 text-xs text-stone-900 uppercase font-mono placeholder-stone-400 focus:border-[#8A1A28] focus:ring-1 focus:ring-[#8A1A28]"
                        >
                        <button 
                            type="button" 
                            @click="applyCouponCode(couponInput)" 
                            class="px-4 py-2 bg-stone-900 hover:bg-black text-white text-xs font-mono font-bold uppercase rounded-xl transition-colors cursor-pointer"
                        >
                            Einlösen
                        </button>
                    </div>
                </div>

                <!-- Price Breakdown (Legal German Standards) -->
                <div class="space-y-2 pt-3 border-t border-stone-200 text-xs text-stone-700">
                    
                    <div class="flex justify-between">
                        <span>Warenwert (Zwischensumme):</span>
                        <span class="font-semibold text-stone-900" x-text="formatCurrency($store.cart ? $store.cart.subtotal : 0)"></span>
                    </div>

                    <div class="flex justify-between text-emerald-700 font-semibold" x-show="$store.cart && $store.cart.discount > 0">
                        <span>Aktionsrabatt:</span>
                        <span x-text="'- ' + formatCurrency($store.cart.discount)"></span>
                    </div>

                    <div class="flex justify-between">
                        <span>DHL Express Versand (DE &amp; EU):</span>
                        <span class="font-bold text-emerald-700">Kostenlos (0,00 €)</span>
                    </div>

                    <div class="pt-2.5 border-t border-stone-200 flex justify-between items-baseline text-base font-bold text-stone-950 font-serif">
                        <span>Gesamtbetrag:</span>
                        <span class="text-xl text-[#8A1A28] font-bold" x-text="formatCurrency($store.cart ? $store.cart.total : 0)"></span>
                    </div>

                    <div class="text-[10.5px] text-stone-500 text-right leading-tight">
                        Enthält 19% MwSt. (<span x-text="formatCurrency($store.cart ? $store.cart.vatAmount : 0)"></span>)
                    </div>

                </div>

                <!-- German Reassurance Protocol -->
                <div class="pt-4 border-t border-stone-200 space-y-2 text-[11px] text-stone-600">
                    <div class="flex items-center gap-2">
                        <i data-lucide="truck" class="w-4 h-4 text-[#8A1A28]"></i>
                        <span>DHL Express Lieferung in 1–2 Werktagen</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="shield-check" class="w-4 h-4 text-[#8A1A28]"></i>
                        <span>30 Tage uneingeschränktes Rückgaberecht</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="lock" class="w-4 h-4 text-[#8A1A28]"></i>
                        <span>End-to-End SSL 256-Bit &amp; DSGVO geschützt</span>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

@push('scripts')
<script>
function checkoutForm() {
    return {
        country: 'Deutschland',
        firstName: '',
        lastName: '',
        email: '',
        phone: '',
        address: '',
        postalCode: '',
        city: '',
        orderNotes: '',
        paymentMethod: 'card',
        acceptedTerms: false,
        acceptedPrivacy: false,
        isSubmitting: false,
        errorMessage: '',
        orderPlaced: false,
        orderNumber: '',
        placedOrderItems: [],
        placedOrderDate: '',
        placedOrderSubtotal: 0,
        placedOrderDiscount: 0,
        placedOrderTotal: 0,

        formatCurrency(amount) {
            const val = Number(amount) || 0;
            return val.toLocaleString('de-DE', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
        },

        applyCouponCode(code) {
            if (!code || !code.trim()) return;
            const clean = code.trim().toUpperCase();
            if (window.Alpine && Alpine.store('cart')) {
                // Apply coupon logic
                Alpine.store('cart').applyCoupon(clean, 10, 'Aktionsrabatt');
            }
        },

        async submitOrder() {
            this.errorMessage = '';

            if (!this.acceptedTerms || !this.acceptedPrivacy) {
                this.errorMessage = 'Bitte stimmen Sie den AGB, der Widerrufsbelehrung und der Datenschutzerklärung zu.';
                return;
            }

            const cart = window.Alpine ? Alpine.store('cart') : null;
            if (!cart || cart.items.length === 0) {
                this.errorMessage = 'Ihr Warenkorb ist leer. Bitte wählen Sie ein Meisterstück aus.';
                return;
            }

            this.isSubmitting = true;

            const payload = {
                first_name: this.firstName,
                last_name: this.lastName,
                email: this.email,
                phone: this.phone || '+49',
                address: this.address,
                city: this.city,
                postal_code: this.postalCode,
                country: this.country,
                order_notes: this.orderNotes,
                payment_method: this.paymentMethod,
                subtotal: cart.subtotal,
                discount: cart.discount || 0,
                shipping_fee: 0,
                total: cart.total,
                items: cart.items
            };

            try {
                const response = await fetch('{{ route('checkout.process') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    this.orderPlaced = true;
                    this.orderNumber = data.order_number || ('MH-2026-' + Math.floor(10000 + Math.random() * 90000));
                    this.placedOrderItems = [...cart.items];
                    this.placedOrderDate = new Date().toLocaleDateString('de-DE');
                    this.placedOrderSubtotal = cart.subtotal;
                    this.placedOrderDiscount = cart.discount || 0;
                    this.placedOrderTotal = cart.total;

                    // Clear cart
                    cart.clear();

                    window.scrollTo({ top: 0, behavior: 'smooth' });

                    setTimeout(() => {
                        if (window.refreshLucideIcons) window.refreshLucideIcons();
                    }, 100);
                } else {
                    this.errorMessage = data.message || 'Die Bestellung konnte nicht abgeschlossen werden. Bitte prüfen Sie Ihre Angaben.';
                }
            } catch (err) {
                console.error('Checkout error:', err);
                this.errorMessage = 'Ein Netzwerkfehler ist aufgetreten. Bitte versuchen Sie es erneut.';
            } finally {
                this.isSubmitting = false;
            }
        }
    };
}
</script>
@endpush
@endsection
