@extends('user.layouts.app')

@section('title', 'Sicherer Checkout & Meisterprüfung | Maison MEHAAJ Deutschland')
@section('meta_description', 'Schließen Sie Ihre Bestellung bei Maison MEHAAJ sicher ab. Handgefertigte Feintäschnerkunst, kostenloser DHL Express Versand in Deutschland & der EU. Zahlung per Klarna, PayPal, Kreditkarte oder SEPA.')
@section('robots', 'noindex, nofollow')

@section('content')
<div 
    x-data="checkoutForm()" 
    class="bg-[#FAF7F2] min-h-screen text-stone-900 selection:bg-[#C5A16B]/30 selection:text-[#240307]"
>
    <!-- =========================================================================
         SECTION 1: LUXURY ATELIER MASTHEAD & GERMAN STEPPER
         ========================================================================= -->
    <header class="relative bg-gradient-to-b from-[#160205] via-[#2A040B] to-[#180205] text-amber-50 py-10 lg:py-14 border-b border-[#C5A16B]/30 overflow-hidden no-print" x-show="!orderPlaced">
        <!-- Ambient Radial Glows -->
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_25%,rgba(197,161,107,0.14)_0,transparent_55%)] pointer-events-none"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_75%,rgba(197,161,107,0.10)_0,transparent_50%)] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="text-center max-w-3xl mx-auto space-y-4">
                
                <!-- Gold Hallmark Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/[0.08] backdrop-blur-md border border-[#C5A16B]/40 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                    <span class="text-[10.5px] uppercase tracking-widest text-[#E5C287] font-serif font-bold">
                        Maison MEHAAJ • Atelier Kasse &amp; Meisterabschluss
                    </span>
                    <span class="text-amber-200/40 text-[10px]">•</span>
                    <span class="text-[10px] text-amber-200/90 font-mono flex items-center gap-1">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-400"></i>
                        <span>256-Bit SSL Verschlüsselt</span>
                    </span>
                </div>

                <!-- Editorial Headline -->
                <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-light text-[#FAF7F2] tracking-tight leading-tight">
                    Bestellung <span class="font-serif italic font-normal text-[#E5C287]">abschließen</span>
                </h1>

                <!-- Subtitle -->
                <p class="text-xs sm:text-sm text-amber-100/85 font-light leading-relaxed max-w-xl mx-auto">
                    Ausschließlich zertifiziertes Vollnarbenleder höchster Güte. Klimaneutraler DHL Express Versand mit persönlicher Sendungsverfolgung.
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
                        <i data-lucide="scale" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                        <span>§ 312j BGB Konform</span>
                    </span>
                    <span class="text-[#C5A16B]/50 hidden sm:inline">◆</span>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="lock" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                        <span>DSGVO Datenschutz</span>
                    </span>
                </div>

            </div>

            <!-- Integrated Luxury Stepper -->
            <div class="mt-8 max-w-xl mx-auto pt-6 border-t border-[#C5A16B]/20">
                <div class="flex items-center justify-between text-xs font-mono font-semibold">
                    
                    <!-- Step 1: Warenkorb -->
                    <a href="{{ route('cart') }}" class="flex items-center gap-2 text-stone-300 hover:text-white transition-colors group">
                        <span class="w-7 h-7 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 flex items-center justify-center text-[10px] font-bold group-hover:bg-emerald-500/30 transition-all">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        </span>
                        <span class="hidden sm:inline">1. Warenkorb</span>
                    </a>

                    <!-- Connector Line -->
                    <div class="flex-1 h-0.5 mx-3 sm:mx-4 bg-white/10 rounded-full overflow-hidden">
                        <div class="h-full bg-[#C5A16B]" style="width: 100%"></div>
                    </div>

                    <!-- Step 2: Kasse & Zahlung (Active) -->
                    <div class="flex items-center gap-2 text-[#E5C287]">
                        <span class="w-7 h-7 rounded-full bg-[#C5A16B] text-[#1E0205] font-bold flex items-center justify-center text-xs shadow-md shadow-[#C5A16B]/30 ring-2 ring-[#FAF7F2]/40">
                            <span>2</span>
                        </span>
                        <span class="font-serif font-bold text-white tracking-wide">2. Kasse &amp; Zahlung</span>
                    </div>

                    <!-- Connector Line -->
                    <div class="flex-1 h-0.5 mx-3 sm:mx-4 bg-white/10 rounded-full overflow-hidden">
                        <div class="h-full bg-[#C5A16B]" :style="orderPlaced ? 'width: 100%' : 'width: 0%'"></div>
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
         SUCCESS: ORDER CONFIRMATION VIEW (Bestellbestätigung - Screen Display Only)
         ========================================================================= -->
    <div 
        id="order-confirmation-receipt"
        x-show="orderPlaced" 
        x-cloak 
        x-transition:enter="transition ease-out duration-500"
        x-transition:enter-start="opacity-0 translate-y-6 scale-98"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        class="no-print print:hidden max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12"
    >
        <div class="bg-white rounded-3xl border border-[#C5A16B]/30 p-8 sm:p-12 shadow-2xl relative overflow-hidden">
            <!-- Top Luxury Bar -->
            <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-[#1E0205] via-[#C5A16B] to-[#1E0205]"></div>
            
            <div class="text-center max-w-xl mx-auto space-y-4 mb-8">
                <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center mx-auto shadow-sm">
                    <i data-lucide="check" class="w-8 h-8 stroke-[2.5]"></i>
                </div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-mono uppercase tracking-widest font-semibold">
                    <span>Vielen Dank für Ihre Bestellung</span>
                </div>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 tracking-tight">
                    Auftrag erfolgreich erfasst
                </h2>
                <p class="text-xs sm:text-sm text-stone-600 font-light leading-relaxed">
                    Ihre Bestellung wurde verbindlich entgegengenommen. Die Auftragsnummer lautet:
                </p>
                <div class="inline-block bg-[#FAF7F2] border border-[#C5A16B]/40 px-5 py-2.5 rounded-xl">
                    <span class="text-base sm:text-lg font-mono font-bold text-[#1E0205] tracking-wider select-all" x-text="orderNumber"></span>
                </div>
                <p class="text-xs text-stone-500">
                    Eine detaillierte Auftragsbestätigung und Rechnung mit ausgewiesener Mehrwertsteuer (19% MwSt.) wurde an <strong class="text-stone-900" x-text="email"></strong> versandt.
                </p>
            </div>

            <!-- Receipt Breakdown Table -->
            <div class="bg-[#FAF8F5] p-6 sm:p-8 rounded-2xl border border-stone-200 text-xs text-stone-800 space-y-4 mb-8 shadow-xs">
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pb-4 border-b border-stone-200">
                    <div>
                        <span class="text-stone-500 block text-[10px] font-mono uppercase tracking-wider">Zahlungsmethode:</span>
                        <span class="font-bold text-stone-900 text-sm mt-0.5 block" x-text="{
                            'card': 'Kreditkarte (3D-Secure zertifiziert)',
                            'paypal': 'PayPal (Käuferschutz)',
                            'klarna': 'Klarna (Rechnung 30 Tage)',
                            'sepa': 'SEPA-Lastschrift',
                            'vorkasse': 'Vorkasse / Banküberweisung'
                        }[paymentMethod] || 'Kreditkarte'"></span>
                    </div>
                    <div>
                        <span class="text-stone-500 block text-[10px] font-mono uppercase tracking-wider">Lieferadresse &amp; Empfänger:</span>
                        <span class="font-semibold text-stone-900 text-sm mt-0.5 block" x-text="firstName + ' ' + lastName"></span>
                        <span class="text-stone-600 text-xs block" x-text="address + ', ' + postalCode + ' ' + city + ' (' + country + ')'"></span>
                    </div>
                </div>

                <div class="flex justify-between items-center py-2 border-b border-stone-200 font-serif text-sm">
                    <span class="flex items-center gap-2 text-stone-800">
                        <i data-lucide="truck" class="w-4 h-4 text-[#8A1A28]"></i>
                        <span>Versandpartner:</span>
                    </span>
                    <span class="text-emerald-700 font-bold font-mono">DHL Express Deutschland (Kostenlos)</span>
                </div>

                <!-- Placed items list -->
                <div class="pt-2 divide-y divide-stone-200" x-show="placedOrderItems && placedOrderItems.length > 0">
                    <div class="text-[10.5px] font-bold font-mono uppercase tracking-wider text-stone-500 pb-2 flex justify-between">
                        <span>Bestellte Meisterstücke</span>
                        <span x-text="placedOrderDate"></span>
                    </div>

                    <template x-for="item in placedOrderItems" :key="'placed-' + item.key">
                        <div class="py-3 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <img :src="item.image" class="w-12 h-14 object-cover rounded-xl border border-stone-200 shrink-0">
                                <div class="min-w-0">
                                    <div class="font-bold text-stone-900 truncate text-sm" x-text="item.name"></div>
                                    <div class="text-[11px] text-stone-500 flex items-center gap-2 flex-wrap mt-0.5">
                                        <span x-show="item.variant" x-text="item.variant" class="px-2 py-0.5 rounded-full bg-stone-100 text-stone-700 font-mono text-[10px]"></span>
                                        <span x-show="item.engraved_name" class="text-[#8A1A28] font-bold" x-text="'Gravur: ' + item.engraved_name"></span>
                                        <span>•</span>
                                        <span class="font-bold text-stone-700" x-text="'Menge: ' + item.quantity"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="font-serif font-bold text-stone-900 text-sm shrink-0" x-text="formatCurrency(item.price * item.quantity)"></div>
                        </div>
                    </template>

                    <div class="pt-4 space-y-2 text-xs">
                        <div class="flex justify-between text-stone-600">
                            <span>Warenwert (Netto):</span>
                            <span class="font-mono" x-text="formatCurrency(placedOrderTotal - (placedOrderTotal * (19 / 119)))"></span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>Enthaltene 19% MwSt.:</span>
                            <span class="font-mono text-stone-900 font-semibold" x-text="formatCurrency(placedOrderTotal * (19 / 119))"></span>
                        </div>
                        <div class="flex justify-between text-emerald-700 font-semibold" x-show="placedOrderDiscount > 0">
                            <span>Eingelöster Rabatt:</span>
                            <span class="font-mono" x-text="'- ' + formatCurrency(placedOrderDiscount)"></span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>DHL Express Zustellung:</span>
                            <span class="font-bold text-emerald-700 font-mono">0,00 € (Inklusive)</span>
                        </div>
                        <div class="flex justify-between pt-3 border-t border-stone-300 font-serif text-lg font-bold text-stone-950">
                            <span>Gesamtbetrag (Brutto):</span>
                            <span class="text-[#8A1A28]" x-text="formatCurrency(placedOrderTotal)"></span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3.5 no-print">
                <button 
                    type="button" 
                    @click="window.print()" 
                    class="w-full sm:w-auto px-6 py-3 bg-stone-900 hover:bg-black text-white text-xs uppercase tracking-widest font-mono font-bold rounded-xl shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer active:scale-95"
                >
                    <i data-lucide="printer" class="w-4 h-4 text-[#C5A16B]"></i>
                    <span>Bestellbeleg drucken</span>
                </button>

                <a 
                    href="{{ route('contact') }}" 
                    class="w-full sm:w-auto px-6 py-3 bg-white hover:bg-stone-50 text-stone-800 text-xs uppercase tracking-widest font-mono font-semibold rounded-xl border border-stone-300 shadow-xs transition-colors flex items-center justify-center gap-2"
                >
                    <i data-lucide="message-square" class="w-4 h-4 text-[#8A1A28]"></i>
                    <span>Atelier-Concierge</span>
                </a>

                <a 
                    href="{{ route('shop') }}" 
                    class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-[#1E0205] to-[#3B050E] text-white text-xs uppercase tracking-widest font-mono font-semibold rounded-xl shadow-md border border-[#C5A16B]/40 hover:brightness-110 transition-all flex items-center justify-center gap-2 cursor-pointer active:scale-95"
                >
                    <span>Zum Sortiment</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-[#C5A16B]"></i>
                </a>
            </div>

        </div>
    </div>


    <!-- =========================================================================
         OFFICIAL GERMAN INVOICE / AUFTRAGSBESTÄTIGUNG (PRINT ONLY: CLEAN DIN A4)
         ========================================================================= -->
    <div 
        id="official-print-invoice"
        x-show="orderPlaced" 
        x-cloak
        class="hidden print:block w-full max-w-[210mm] mx-auto bg-white text-black p-4 text-[12px] leading-relaxed"
        style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; page-break-inside: avoid; break-inside: avoid;"
    >
        <!-- Stationery Header -->
        <div class="border-b-2 border-stone-900 pb-4 mb-5 flex justify-between items-start">
            <div>
                <div class="font-serif text-2xl font-bold tracking-wider text-[#1E0205]">MAISON MEHAAJ</div>
                <div class="text-[11px] uppercase tracking-widest text-stone-600 font-semibold">Feintäschnerei &amp; Lederatelier München</div>
                <div class="text-[9.5px] text-stone-500 mt-1">
                    Maison MEHAAJ GmbH i.G. • Maximilianstraße 35 • 80539 München • Deutschland
                </div>
            </div>
            <div class="text-right">
                <div class="text-lg font-bold uppercase tracking-wider text-stone-900 font-serif">Auftragsbestätigung</div>
                <div class="text-[11px] font-mono text-stone-600">Rechnungsbeleg gem. § 14 UStG</div>
                <div class="mt-1 text-xs">
                    <strong>Auftrag-Nr.:</strong> <span class="font-mono font-bold" x-text="orderNumber"></span>
                </div>
                <div class="text-xs">
                    <strong>Datum:</strong> <span x-text="placedOrderDate || new Date().toLocaleDateString('de-DE')"></span>
                </div>
            </div>
        </div>

        <!-- Address & Meta Grid (DIN 5008 Compliant) -->
        <div class="grid grid-cols-2 gap-8 mb-6 pb-4 border-b border-stone-200">
            <!-- Left: Customer -->
            <div>
                <div class="text-[10px] uppercase font-mono tracking-wider text-stone-500 mb-1">Empfänger &amp; Lieferanschrift:</div>
                <div class="font-bold text-sm text-stone-900" x-text="firstName + ' ' + lastName"></div>
                <div class="text-xs text-stone-800" x-text="address"></div>
                <div class="text-xs text-stone-800" x-text="postalCode + ' ' + city"></div>
                <div class="text-xs text-stone-900 font-semibold" x-text="country"></div>
                <div class="text-[11px] text-stone-600 mt-2">
                    E-Mail: <span x-text="email"></span> <span x-show="phone" x-text="'• Tel: ' + phone"></span>
                </div>
            </div>

            <!-- Right: Order Protocol -->
            <div class="text-right space-y-1 text-xs">
                <div>
                    <span class="text-stone-500">Zahlungsart:</span>
                    <strong class="text-stone-900 ml-1" x-text="{
                        'card': 'Kreditkarte (3D-Secure)',
                        'paypal': 'PayPal (Käuferschutz)',
                        'klarna': 'Klarna Rechnungskauf (30 Tage)',
                        'sepa': 'SEPA-Lastschrift',
                        'vorkasse': 'Vorkasse / Banküberweisung'
                    }[paymentMethod] || 'Kreditkarte'"></strong>
                </div>
                <div>
                    <span class="text-stone-500">Lieferung:</span>
                    <strong class="text-stone-900 ml-1">DHL Express (Klimaneutral)</strong>
                </div>
                <div>
                    <span class="text-stone-500">USt-IdNr. des Verkäufers:</span>
                    <span class="font-mono text-stone-800 ml-1">DE 349 281 904</span>
                </div>
                <div>
                    <span class="text-stone-500">Status:</span>
                    <strong class="text-emerald-700 ml-1">Auftrag verbindlich erfasst</strong>
                </div>
            </div>
        </div>

        <!-- Position Table -->
        <div class="mb-5">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b-2 border-stone-900 text-[10.5px] uppercase font-mono tracking-wider text-stone-700 bg-stone-100">
                        <th class="py-2 px-2 text-center w-12">Pos.</th>
                        <th class="py-2 px-3">Artikelbezeichnung / Spezifikation</th>
                        <th class="py-2 px-2 text-center w-16">Menge</th>
                        <th class="py-2 px-3 text-right w-24">Einzelpreis</th>
                        <th class="py-2 px-3 text-right w-28">Gesamt (Brutto)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    <template x-for="(item, index) in placedOrderItems" :key="'print-' + item.key">
                        <tr>
                            <td class="py-2 px-2 text-center font-mono text-stone-500" x-text="index + 1"></td>
                            <td class="py-2 px-3">
                                <div class="font-bold text-stone-900" x-text="item.name"></div>
                                <div class="text-[10px] text-stone-600 space-x-2">
                                    <span x-show="item.variant" x-text="'Ausführung: ' + item.variant"></span>
                                    <span x-show="item.engraved_name" x-text="'• Gravur: ' + item.engraved_name" class="font-semibold text-stone-800"></span>
                                </div>
                            </td>
                            <td class="py-2 px-2 text-center font-mono" x-text="item.quantity"></td>
                            <td class="py-2 px-3 text-right font-mono" x-text="formatCurrency(item.price)"></td>
                            <td class="py-2 px-3 text-right font-mono font-bold text-stone-900" x-text="formatCurrency(item.price * item.quantity)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Financial Summary -->
        <div class="flex justify-end mb-6">
            <div class="w-72 space-y-1.5 text-xs">
                <div class="flex justify-between text-stone-600">
                    <span>Warenwert (Netto):</span>
                    <span class="font-mono text-stone-900" x-text="formatCurrency(placedOrderTotal - (placedOrderTotal * (19 / 119)))"></span>
                </div>
                <div class="flex justify-between text-stone-600">
                    <span>Zzgl. 19% Mehrwertsteuer (MwSt.):</span>
                    <span class="font-mono text-stone-900 font-semibold" x-text="formatCurrency(placedOrderTotal * (19 / 119))"></span>
                </div>
                <div class="flex justify-between text-emerald-800" x-show="placedOrderDiscount > 0">
                    <span>Rabatt / Nachlass:</span>
                    <span class="font-mono" x-text="'- ' + formatCurrency(placedOrderDiscount)"></span>
                </div>
                <div class="flex justify-between text-stone-600">
                    <span>DHL Express Versand (DE &amp; EU):</span>
                    <span class="font-mono font-semibold text-stone-900">0,00 € (Kostenlos)</span>
                </div>
                <div class="flex justify-between pt-2 border-t-2 border-stone-900 text-sm font-bold text-stone-950">
                    <span>Rechnungs-Gesamtbetrag:</span>
                    <span class="font-serif text-base" x-text="formatCurrency(placedOrderTotal)"></span>
                </div>
            </div>
        </div>

        <!-- Legal Notes & Guarantee Notice -->
        <div class="border-t border-stone-200 pt-3 mb-6 text-[10px] text-stone-600 leading-relaxed">
            <p>
                <strong>Hinweise zum Kaufvertrag:</strong> Das Leistungsdatum entspricht dem Bestelldatum. Die gelieferte Ware bleibt bis zur vollständigen Bezahlung unser Eigentum. Ihnen steht die gesetzliche Widerrufsfrist sowie unsere erweiterte 30-Tage europäische Manufakturgarantie zur Verfügung. Bei Fragen zu Retouren oder Pflege wenden Sie sich bitte an unser Atelier (concierge@mehaaj.com).
            </p>
        </div>

        <!-- German Stationery Legal Footer -->
        <div class="border-t border-stone-300 pt-3 text-[9px] text-stone-500 leading-tight grid grid-cols-3 gap-4">
            <div>
                <strong>Maison MEHAAJ GmbH i.G.</strong><br>
                Maximilianstraße 35<br>
                80539 München, Deutschland<br>
                E-Mail: concierge@mehaaj.com
            </div>
            <div>
                <strong>Registergericht &amp; Geschäftsführung</strong><br>
                Amtsgericht München • HRB 284910<br>
                Geschäftsführer: M. Nouman Afzal<br>
                USt-IdNr.: DE 349 281 904
            </div>
            <div>
                <strong>Bankverbindung</strong><br>
                Deutsche Bank München<br>
                IBAN: DE89 7001 0080 0987 6543 21<br>
                BIC: DEUTDEDBMUC
            </div>
        </div>
    </div>


    <!-- =========================================================================
         MAIN CHECKOUT FORM WORKSPACE (7 Cols Form + 5 Cols Sticky Summary)
         ========================================================================= -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 no-print" x-show="!orderPlaced">
        
        <!-- Empty Cart Notice (If accessed directly with empty cart) -->
        <div 
            x-show="!$store.cart || $store.cart.count === 0" 
            x-cloak
            class="bg-white rounded-3xl border border-[#C5A16B]/30 p-10 text-center max-w-xl mx-auto shadow-sm space-y-4"
        >
            <div class="w-16 h-16 rounded-full bg-stone-100 border border-stone-200 flex items-center justify-center mx-auto text-stone-400">
                <i data-lucide="shopping-bag" class="w-7 h-7"></i>
            </div>
            <h2 class="font-serif text-2xl font-bold text-stone-900">Ihr Warenkorb ist derzeit leer</h2>
            <p class="text-xs text-stone-600 font-light">
                Bitte wählen Sie ein handgefertigtes Meisterstück aus unserer Kollektion, um fortzufahren.
            </p>
            <div class="pt-2">
                <a 
                    href="{{ route('shop') }}" 
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-[#1E0205] to-[#3B050E] text-white text-xs uppercase tracking-widest font-mono font-bold shadow-md hover:brightness-110 transition-all"
                >
                    <span>Kollektionen entdecken</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                </a>
            </div>
        </div>

        <!-- Active Checkout Grid -->
        <div 
            x-show="$store.cart && $store.cart.count > 0"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start"
        >
            
            <!-- Left Column: Order Form (7 Cols) -->
            <div class="lg:col-span-7 space-y-8">
                
                <form @submit.prevent="submitOrder()" class="space-y-8">
                    
                    <!-- =========================================================
                         CARD 1: LIEFER- & RECHNUNGSADRESSE
                         ========================================================= -->
                    <div class="bg-white rounded-2xl border border-stone-200/90 shadow-sm overflow-hidden transition-all hover:border-[#C5A16B]/40">
                        
                        <!-- Card Header -->
                        <div class="bg-gradient-to-r from-[#1E0205] to-[#2B040B] text-white px-6 py-4 flex items-center justify-between border-b border-[#C5A16B]/30">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 rounded-lg bg-white/10 border border-[#C5A16B]/40 flex items-center justify-center font-mono text-xs font-bold text-[#E5C287]">
                                    01
                                </span>
                                <div>
                                    <h2 class="font-serif text-base font-bold text-white tracking-wide">
                                        Liefer- &amp; Rechnungsadresse
                                    </h2>
                                    <p class="text-[11px] text-stone-300 font-light">
                                        Versandkostenfrei via DHL Express Deutschland &amp; EU
                                    </p>
                                </div>
                            </div>
                            <i data-lucide="map-pin" class="w-4 h-4 text-[#C5A16B]"></i>
                        </div>

                        <!-- Card Body Fields -->
                        <div class="p-6 sm:p-7 space-y-5">
                            
                            <!-- Land / Region -->
                            <div>
                                <label for="checkout-country" class="block text-[11px] font-mono uppercase tracking-wider text-stone-700 font-semibold mb-1.5 flex items-center justify-between">
                                    <span>Land / Region <span class="text-[#8A1A28]">*</span></span>
                                    <span class="text-[10px] text-emerald-700 font-normal">Kostenloser DHL Express Versand</span>
                                </label>
                                <div class="relative">
                                    <select 
                                        id="checkout-country"
                                        x-model="country" 
                                        required
                                        class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-stone-300 focus:bg-white focus:border-[#C5A16B] focus:ring-2 focus:ring-[#C5A16B]/20 text-xs sm:text-sm text-stone-900 transition-all font-medium appearance-none cursor-pointer pr-10"
                                    >
                                        @foreach($europeanCountries ?? ['Deutschland', 'Österreich', 'Schweiz'] as $c)
                                            <option value="{{ $c }}">{{ $c }} (Kostenloser DHL Express)</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3.5 pointer-events-none text-stone-500">
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Name Fields (Vorname & Nachname) -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="checkout-first-name" class="block text-[11px] font-mono uppercase tracking-wider text-stone-700 font-semibold mb-1.5">
                                        Vorname <span class="text-[#8A1A28]">*</span>
                                    </label>
                                    <input 
                                        id="checkout-first-name"
                                        type="text" 
                                        x-model="firstName" 
                                        required 
                                        placeholder="z.B. Maximilian" 
                                        class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-stone-300 focus:bg-white focus:border-[#C5A16B] focus:ring-2 focus:ring-[#C5A16B]/20 text-xs sm:text-sm text-stone-900 transition-all font-medium placeholder-stone-400"
                                    >
                                </div>
                                <div>
                                    <label for="checkout-last-name" class="block text-[11px] font-mono uppercase tracking-wider text-stone-700 font-semibold mb-1.5">
                                        Nachname <span class="text-[#8A1A28]">*</span>
                                    </label>
                                    <input 
                                        id="checkout-last-name"
                                        type="text" 
                                        x-model="lastName" 
                                        required 
                                        placeholder="z.B. von Weber" 
                                        class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-stone-300 focus:bg-white focus:border-[#C5A16B] focus:ring-2 focus:ring-[#C5A16B]/20 text-xs sm:text-sm text-stone-900 transition-all font-medium placeholder-stone-400"
                                    >
                                </div>
                            </div>

                            <!-- Straße und Hausnummer -->
                            <div>
                                <label for="checkout-address" class="block text-[11px] font-mono uppercase tracking-wider text-stone-700 font-semibold mb-1.5 flex items-center justify-between">
                                    <span>Straße und Hausnummer <span class="text-[#8A1A28]">*</span></span>
                                    <span class="text-[10px] text-stone-400 font-normal">Packstationen möglich</span>
                                </label>
                                <input 
                                    id="checkout-address"
                                    type="text" 
                                    x-model="address" 
                                    required 
                                    placeholder="z.B. Maximilianstraße 35" 
                                    class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-stone-300 focus:bg-white focus:border-[#C5A16B] focus:ring-2 focus:ring-[#C5A16B]/20 text-xs sm:text-sm text-stone-900 transition-all font-medium placeholder-stone-400"
                                >
                            </div>

                            <!-- PLZ & Ort -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                                <div class="sm:col-span-4">
                                    <label for="checkout-postal-code" class="block text-[11px] font-mono uppercase tracking-wider text-stone-700 font-semibold mb-1.5">
                                        Postleitzahl <span class="text-[#8A1A28]">*</span>
                                    </label>
                                    <input 
                                        id="checkout-postal-code"
                                        type="text" 
                                        x-model="postalCode" 
                                        required 
                                        placeholder="80539" 
                                        class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-stone-300 focus:bg-white focus:border-[#C5A16B] focus:ring-2 focus:ring-[#C5A16B]/20 text-xs sm:text-sm text-stone-900 transition-all font-mono font-medium placeholder-stone-400"
                                    >
                                </div>
                                <div class="sm:col-span-8">
                                    <label for="checkout-city" class="block text-[11px] font-mono uppercase tracking-wider text-stone-700 font-semibold mb-1.5">
                                        Ort / Stadt <span class="text-[#8A1A28]">*</span>
                                    </label>
                                    <input 
                                        id="checkout-city"
                                        type="text" 
                                        x-model="city" 
                                        required 
                                        placeholder="z.B. München" 
                                        list="german-cities-list"
                                        class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-stone-300 focus:bg-white focus:border-[#C5A16B] focus:ring-2 focus:ring-[#C5A16B]/20 text-xs sm:text-sm text-stone-900 transition-all font-medium placeholder-stone-400"
                                    >
                                    <datalist id="german-cities-list">
                                        @foreach($germanCities ?? ['München', 'Berlin', 'Frankfurt', 'Hamburg'] as $gc)
                                            <option value="{{ $gc }}">
                                        @endforeach
                                    </datalist>
                                </div>
                            </div>

                            <!-- E-Mail & Telefon -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="checkout-email" class="block text-[11px] font-mono uppercase tracking-wider text-stone-700 font-semibold mb-1.5">
                                        E-Mail-Adresse <span class="text-[#8A1A28]">*</span>
                                    </label>
                                    <input 
                                        id="checkout-email"
                                        type="email" 
                                        x-model="email" 
                                        required 
                                        placeholder="fuer.dhl.tracking@beispiel.de" 
                                        class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-stone-300 focus:bg-white focus:border-[#C5A16B] focus:ring-2 focus:ring-[#C5A16B]/20 text-xs sm:text-sm text-stone-900 transition-all font-medium placeholder-stone-400"
                                    >
                                    <span class="text-[10px] text-stone-500 mt-1 block">Für DHL Express Tracking &amp; Bestellbeleg</span>
                                </div>
                                <div>
                                    <label for="checkout-phone" class="block text-[11px] font-mono uppercase tracking-wider text-stone-700 font-semibold mb-1.5 flex items-center justify-between">
                                        <span>Telefonnummer</span>
                                        <span class="text-[10px] text-stone-400 font-normal">Optional</span>
                                    </label>
                                    <input 
                                        id="checkout-phone"
                                        type="tel" 
                                        x-model="phone" 
                                        placeholder="+49 170 1234567" 
                                        class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-stone-300 focus:bg-white focus:border-[#C5A16B] focus:ring-2 focus:ring-[#C5A16B]/20 text-xs sm:text-sm text-stone-900 transition-all font-medium placeholder-stone-400 font-mono"
                                    >
                                    <span class="text-[10px] text-stone-500 mt-1 block">Für Lieferankündigung bei DHL Express</span>
                                </div>
                            </div>

                            <!-- Anmerkung zur Bestellung -->
                            <div>
                                <label for="checkout-notes" class="block text-[11px] font-mono uppercase tracking-wider text-stone-700 font-semibold mb-1.5 flex items-center justify-between">
                                    <span>Anmerkung zur Bestellung</span>
                                    <span class="text-[10px] text-stone-400 font-normal">Optional</span>
                                </label>
                                <textarea 
                                    id="checkout-notes"
                                    x-model="orderNotes" 
                                    rows="2" 
                                    placeholder="z.B. Paket beim Nachbarn abgeben, Geschenkverpackung gewünscht oder Klingelhinweis..."
                                    class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-stone-300 focus:bg-white focus:border-[#C5A16B] focus:ring-2 focus:ring-[#C5A16B]/20 text-xs text-stone-900 transition-all placeholder-stone-400 resize-none"
                                ></textarea>
                            </div>

                        </div>

                    </div>


                    <!-- =========================================================
                         CARD 1.5: ART OF GIFTING — LUXUS-GESCHENKVERPACKUNG & KALLIGRAFIE
                         ========================================================= -->
                    <div class="bg-white rounded-2xl border border-stone-200/90 shadow-sm overflow-hidden transition-all hover:border-[#C5A16B]/60">
                        <!-- Card Header -->
                        <div class="bg-gradient-to-r from-[#240308] via-[#35070E] to-[#1E0205] text-white px-6 py-4 flex items-center justify-between border-b border-[#C5A16B]/30">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 rounded-lg bg-white/10 border border-[#C5A16B]/40 flex items-center justify-center font-mono text-xs font-bold text-[#E5C287]">
                                    <i data-lucide="gift" class="w-3.5 h-3.5 text-amber-300"></i>
                                </span>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h2 class="font-serif text-base font-bold text-white tracking-wide">
                                            Art of Gifting — Luxusverpackung &amp; Kalligrafie
                                        </h2>
                                        <span class="px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300 text-[10px] font-mono font-bold border border-amber-500/30">
                                            Optional
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-stone-300 font-light">
                                        Verschenken Sie unvergessliche Feintäschnerkunst in unserer handgefertigten Samtschatulle.
                                    </p>
                                </div>
                            </div>
                            <!-- Switch Toggle -->
                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                <input type="checkbox" x-model="hasGiftPackaging" class="sr-only peer">
                                <div class="w-11 h-6 bg-stone-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#2A050D]"></div>
                            </label>
                        </div>

                        <!-- Card Body Options -->
                        <div x-show="hasGiftPackaging" x-collapse x-cloak class="p-6 sm:p-7 space-y-4 bg-[#FAF8F5]/50">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold font-mono uppercase tracking-wider text-stone-700">Verpackungsschatulle wählen:</span>
                                <a href="{{ route('packaging') }}" target="_blank" class="text-[11px] font-mono text-[#8A1A28] hover:underline font-bold flex items-center gap-1">
                                    <span>Packaging Guide ansehen</span>
                                    <i data-lucide="arrow-up-right" class="w-3 h-3"></i>
                                </a>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <label class="p-4 rounded-xl border-2 cursor-pointer transition-all flex items-start gap-3 bg-white"
                                    :class="giftPackagingType === 'Signature Velvet Maroon Box' ? 'border-[#8A1A28] ring-1 ring-[#8A1A28] shadow-sm' : 'border-stone-200 hover:border-stone-300'">
                                    <input type="radio" name="gift_box_select" value="Signature Velvet Maroon Box" x-model="giftPackagingType" @change="giftPackagingFee = 9.90" class="mt-1 text-[#8A1A28] focus:ring-[#8A1A28]">
                                    <div class="text-xs">
                                        <div class="font-bold font-serif text-sm text-stone-900">Maison Velvet Maroon Box</div>
                                        <div class="text-[11px] text-stone-500 mt-1 leading-relaxed">Feste Samtschatulle mit handgegossenem goldenem Siegelwachs, Seidenband &amp; Samtstaubbeutel.</div>
                                        <div class="font-bold text-[#8A1A28] mt-2 font-mono text-xs">+9,90 €</div>
                                    </div>
                                </label>

                                <label class="p-4 rounded-xl border-2 cursor-pointer transition-all flex items-start gap-3 bg-white"
                                    :class="giftPackagingType === 'Heirloom Wooden Atelier Box' ? 'border-[#8A1A28] ring-1 ring-[#8A1A28] shadow-sm' : 'border-stone-200 hover:border-stone-300'">
                                    <input type="radio" name="gift_box_select" value="Heirloom Wooden Atelier Box" x-model="giftPackagingType" @change="giftPackagingFee = 19.90" class="mt-1 text-[#8A1A28] focus:ring-[#8A1A28]">
                                    <div class="text-xs">
                                        <div class="font-bold font-serif text-sm text-stone-900">Heirloom Wooden Atelier Box</div>
                                        <div class="text-[11px] text-stone-500 mt-1 leading-relaxed">Massive Nussbaum-Holzschatulle mit Messingscharnieren, Samtbett &amp; Atelier-Zertifikat.</div>
                                        <div class="font-bold text-[#8A1A28] mt-2 font-mono text-xs">+19,90 €</div>
                                    </div>
                                </label>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                                <div>
                                    <label class="block text-[11px] font-mono uppercase tracking-wider text-stone-700 font-semibold mb-1.5">
                                        Name des Beschenkten (Empfänger):
                                    </label>
                                    <input 
                                        type="text" 
                                        x-model="giftRecipientName" 
                                        placeholder="z.B. Clara von Hohenberg" 
                                        class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-stone-300 focus:border-[#C5A16B] focus:ring-1 focus:ring-[#C5A16B] text-xs font-medium text-stone-800"
                                    >
                                </div>
                                <div>
                                    <label class="block text-[11px] font-mono uppercase tracking-wider text-stone-700 font-semibold mb-1.5">
                                        Persönliche Grußbotschaft (Kalligrafie-Karte):
                                    </label>
                                    <textarea 
                                        x-model="giftMessage" 
                                        rows="2" 
                                        placeholder="Wird von Hand mit Tinte auf italienischem Büttenpapier geschrieben..." 
                                        class="w-full px-3.5 py-2 rounded-xl bg-white border border-stone-300 focus:border-[#C5A16B] focus:ring-1 focus:ring-[#C5A16B] text-xs text-stone-800 resize-none font-serif italic"
                                    ></textarea>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- =========================================================
                         CARD 2: ZAHLUNGSART WÄHLEN
                         ========================================================= -->
                    <div class="bg-white rounded-2xl border border-stone-200/90 shadow-sm overflow-hidden transition-all hover:border-[#C5A16B]/40">
                        
                        <!-- Card Header -->
                        <div class="bg-gradient-to-r from-[#1E0205] to-[#2B040B] text-white px-6 py-4 flex items-center justify-between border-b border-[#C5A16B]/30">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 rounded-lg bg-white/10 border border-[#C5A16B]/40 flex items-center justify-center font-mono text-xs font-bold text-[#E5C287]">
                                    02
                                </span>
                                <div>
                                    <h2 class="font-serif text-base font-bold text-white tracking-wide">
                                        Zahlungsart wählen
                                    </h2>
                                    <p class="text-[11px] text-stone-300 font-light">
                                        Zertifizierte deutsche &amp; europäische Zahlungsanbieter
                                    </p>
                                </div>
                            </div>
                            <i data-lucide="credit-card" class="w-4 h-4 text-[#C5A16B]"></i>
                        </div>

                        <!-- Card Body Payment Options -->
                        <div class="p-6 sm:p-7 space-y-3.5">
                            
                            <!-- 1. Kreditkarte -->
                            <label 
                                class="p-4 rounded-xl border-2 cursor-pointer block transition-all"
                                :class="paymentMethod === 'card' ? 'border-[#8A1A28] bg-gradient-to-r from-[#FAF7F2] to-white shadow-sm ring-1 ring-[#8A1A28]' : 'border-stone-200 hover:border-stone-300 bg-[#FAF8F5]/60'"
                            >
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3.5">
                                        <input 
                                            type="radio" 
                                            name="payment_method" 
                                            value="card" 
                                            x-model="paymentMethod" 
                                            class="w-4 h-4 text-[#8A1A28] focus:ring-[#8A1A28] border-stone-300"
                                        >
                                        <div>
                                            <span class="font-serif text-xs sm:text-sm font-bold text-stone-900 block">Kreditkarte (Visa, Mastercard, Amex)</span>
                                            <span class="text-[11px] text-stone-600 block">Sichere 256-Bit SSL-Verschlüsselung mit 3D-Secure 2.0</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1.5 font-mono text-[10px]">
                                        <span class="px-2 py-0.5 rounded bg-stone-100 border border-stone-200 font-bold text-stone-700">VISA</span>
                                        <span class="px-2 py-0.5 rounded bg-stone-100 border border-stone-200 font-bold text-stone-700">MC</span>
                                        <span class="px-2 py-0.5 rounded bg-stone-100 border border-stone-200 font-bold text-stone-700">AMEX</span>
                                    </div>
                                </div>

                                <!-- Card input fields mockup when selected -->
                                <div x-show="paymentMethod === 'card'" x-cloak class="mt-4 pt-3.5 border-t border-stone-200 space-y-3">
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                        <div class="sm:col-span-8">
                                            <input 
                                                type="text" 
                                                placeholder="Kartennummer (z.B. 4532 •••• •••• 8892)" 
                                                class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-stone-300 text-xs font-mono text-stone-800 placeholder-stone-400 focus:border-[#C5A16B] focus:ring-1 focus:ring-[#C5A16B]"
                                            >
                                        </div>
                                        <div class="sm:col-span-2">
                                            <input 
                                                type="text" 
                                                placeholder="MM/JJ" 
                                                class="w-full px-3 py-2.5 rounded-lg bg-white border border-stone-300 text-xs font-mono text-stone-800 placeholder-stone-400 focus:border-[#C5A16B] focus:ring-1 focus:ring-[#C5A16B] text-center"
                                            >
                                        </div>
                                        <div class="sm:col-span-2">
                                            <input 
                                                type="text" 
                                                placeholder="CVC" 
                                                class="w-full px-3 py-2.5 rounded-lg bg-white border border-stone-300 text-xs font-mono text-stone-800 placeholder-stone-400 focus:border-[#C5A16B] focus:ring-1 focus:ring-[#C5A16B] text-center"
                                            >
                                        </div>
                                    </div>
                                    <span class="text-[10px] text-stone-500 flex items-center gap-1.5 font-light">
                                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-600"></i>
                                        Ihre Kartendaten werden durch PCI-DSS Level 1 tokenisiert und zu keinem Zeitpunkt im Klartext gespeichert.
                                    </span>
                                </div>
                            </label>

                            <!-- 2. PayPal -->
                            <label 
                                class="p-4 rounded-xl border-2 cursor-pointer block transition-all"
                                :class="paymentMethod === 'paypal' ? 'border-[#8A1A28] bg-gradient-to-r from-[#FAF7F2] to-white shadow-sm ring-1 ring-[#8A1A28]' : 'border-stone-200 hover:border-stone-300 bg-[#FAF8F5]/60'"
                            >
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3.5">
                                        <input 
                                            type="radio" 
                                            name="payment_method" 
                                            value="paypal" 
                                            x-model="paymentMethod" 
                                            class="w-4 h-4 text-[#8A1A28] focus:ring-[#8A1A28] border-stone-300"
                                        >
                                        <div>
                                            <span class="font-serif text-xs sm:text-sm font-bold text-stone-900 block">PayPal</span>
                                            <span class="text-[11px] text-stone-600 block">Bequem und sicher bezahlen mit vollständigem PayPal-Käuferschutz</span>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded bg-[#003087]/10 text-[#003087] font-bold text-xs font-mono border border-[#003087]/20">
                                        PayPal
                                    </span>
                                </div>
                            </label>

                            <!-- 3. Klarna -->
                            <label 
                                class="p-4 rounded-xl border-2 cursor-pointer block transition-all"
                                :class="paymentMethod === 'klarna' ? 'border-[#8A1A28] bg-gradient-to-r from-[#FAF7F2] to-white shadow-sm ring-1 ring-[#8A1A28]' : 'border-stone-200 hover:border-stone-300 bg-[#FAF8F5]/60'"
                            >
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3.5">
                                        <input 
                                            type="radio" 
                                            name="payment_method" 
                                            value="klarna" 
                                            x-model="paymentMethod" 
                                            class="w-4 h-4 text-[#8A1A28] focus:ring-[#8A1A28] border-stone-300"
                                        >
                                        <div>
                                            <span class="font-serif text-xs sm:text-sm font-bold text-stone-900 block">Klarna (Rechnung &amp; Sofort)</span>
                                            <span class="text-[11px] text-stone-600 block">Erst Meisterstück begutachten, dann entspannt in 30 Tagen zahlen</span>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded bg-[#FFB3C7]/30 text-stone-900 font-bold text-xs font-mono border border-[#FFB3C7]">
                                        Klarna.
                                    </span>
                                </div>
                            </label>

                            <!-- 4. SEPA-Lastschrift -->
                            <label 
                                class="p-4 rounded-xl border-2 cursor-pointer block transition-all"
                                :class="paymentMethod === 'sepa' ? 'border-[#8A1A28] bg-gradient-to-r from-[#FAF7F2] to-white shadow-sm ring-1 ring-[#8A1A28]' : 'border-stone-200 hover:border-stone-300 bg-[#FAF8F5]/60'"
                            >
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3.5">
                                        <input 
                                            type="radio" 
                                            name="payment_method" 
                                            value="sepa" 
                                            x-model="paymentMethod" 
                                            class="w-4 h-4 text-[#8A1A28] focus:ring-[#8A1A28] border-stone-300"
                                        >
                                        <div>
                                            <span class="font-serif text-xs sm:text-sm font-bold text-stone-900 block">SEPA-Lastschrift</span>
                                            <span class="text-[11px] text-stone-600 block">Direkter, sicherer Bankeinzug von Ihrem europäischen Girokonto (IBAN)</span>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded bg-stone-100 border border-stone-200 text-stone-800 font-bold text-xs font-mono">
                                        SEPA
                                    </span>
                                </div>
                            </label>

                            <!-- 5. Vorkasse / Banküberweisung -->
                            <label 
                                class="p-4 rounded-xl border-2 cursor-pointer block transition-all"
                                :class="paymentMethod === 'vorkasse' ? 'border-[#8A1A28] bg-gradient-to-r from-[#FAF7F2] to-white shadow-sm ring-1 ring-[#8A1A28]' : 'border-stone-200 hover:border-stone-300 bg-[#FAF8F5]/60'"
                            >
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3.5">
                                        <input 
                                            type="radio" 
                                            name="payment_method" 
                                            value="vorkasse" 
                                            x-model="paymentMethod" 
                                            class="w-4 h-4 text-[#8A1A28] focus:ring-[#8A1A28] border-stone-300"
                                        >
                                        <div>
                                            <span class="font-serif text-xs sm:text-sm font-bold text-stone-900 block">Vorkasse / Banküberweisung</span>
                                            <span class="text-[11px] text-stone-600 block">Überweisung auf unser deutsches Atelier-Geschäftskonto (mit 3% Vorzugsskonto)</span>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded bg-stone-100 border border-stone-200 text-stone-800 font-bold text-[11px] font-mono">
                                        -3% SKONTO
                                    </span>
                                </div>
                            </label>

                        </div>

                    </div>


                    <!-- =========================================================
                         CARD 3: RECHTLICHE BESTÄTIGUNG & BUTTON-LÖSUNG (§ 312j BGB)
                         ========================================================= -->
                    <div class="bg-white rounded-2xl border border-stone-200/90 shadow-sm overflow-hidden p-6 sm:p-7 space-y-5">
                        
                        <div class="space-y-3.5 pb-2">
                            
                            <!-- Checkbox 1: AGB & Widerrufsbelehrung -->
                            <label class="flex items-start gap-3.5 cursor-pointer group">
                                <input 
                                    type="checkbox" 
                                    x-model="acceptedTerms" 
                                    required 
                                    class="mt-1 w-4 h-4 text-[#8A1A28] focus:ring-[#8A1A28] rounded border-stone-300 cursor-pointer"
                                >
                                <span class="text-xs text-stone-700 leading-relaxed font-light">
                                    Ich habe die <a href="{{ route('policy.terms') }}" target="_blank" class="font-semibold text-stone-900 underline hover:text-[#8A1A28]">Allgemeinen Geschäftsbedingungen (AGB)</a> und die <a href="{{ route('policy.returns') }}" target="_blank" class="font-semibold text-stone-900 underline hover:text-[#8A1A28]">Widerrufsbelehrung</a> gelesen und erkläre mich mit deren Geltung einverstanden. <span class="text-red-500 font-bold">*</span>
                                </span>
                            </label>

                            <!-- Checkbox 2: DSGVO Datenschutz -->
                            <label class="flex items-start gap-3.5 cursor-pointer group">
                                <input 
                                    type="checkbox" 
                                    x-model="acceptedPrivacy" 
                                    required 
                                    class="mt-1 w-4 h-4 text-[#8A1A28] focus:ring-[#8A1A28] rounded border-stone-300 cursor-pointer"
                                >
                                <span class="text-xs text-stone-700 leading-relaxed font-light">
                                    Ich willige in die Verarbeitung meiner Daten gemäß der <a href="{{ route('policy.privacy') }}" target="_blank" class="font-semibold text-stone-900 underline hover:text-[#8A1A28]">Datenschutzerklärung</a> ein. <span class="text-red-500 font-bold">*</span>
                                </span>
                            </label>

                        </div>

                        <!-- Error Message Alert -->
                        <div x-show="errorMessage" x-cloak class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs flex items-center gap-2">
                            <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 text-red-600"></i>
                            <span x-text="errorMessage"></span>
                        </div>

                        <!-- BUTTON-LÖSUNG (§ 312j Abs. 3 BGB): Gesetzlich bindender Button -->
                        <div class="pt-2">
                            <button 
                                type="submit" 
                                :disabled="isSubmitting"
                                class="w-full py-4 sm:py-5 px-6 bg-gradient-to-r from-[#180205] via-[#3E0610] to-[#180205] hover:from-[#2A040B] hover:to-[#2A040B] text-[#FAF7F2] text-sm uppercase tracking-widest font-serif font-bold rounded-xl shadow-xl shadow-[#180205]/20 border border-[#C5A16B]/60 hover:border-[#E5C287] transition-all flex items-center justify-center gap-3 active:scale-[0.98] cursor-pointer"
                            >
                                <template x-if="isSubmitting">
                                    <span class="flex items-center gap-2">
                                        <i data-lucide="loader-2" class="w-4 h-4 animate-spin text-[#E5C287]"></i>
                                        <span>Bestellung wird übermittelt...</span>
                                    </span>
                                </template>
                                <template x-if="!isSubmitting">
                                    <span class="flex items-center gap-2.5">
                                        <i data-lucide="lock" class="w-4 h-4 text-[#E5C287]"></i>
                                        <span>Zahlungspflichtig bestellen</span>
                                    </span>
                                </template>
                            </button>
                        </div>

                        <!-- German legal reassurance -->
                        <div class="text-center space-y-1">
                            <p class="text-[10.5px] text-stone-500 leading-snug">
                                Mit Klick auf <strong>„Zahlungspflichtig bestellen“</strong> schließen Sie einen rechtsverbindlichen Kaufvertrag ab.
                            </p>
                            <p class="text-[10px] text-stone-400 font-mono">
                                Widerrufsfrist: 30 Tage europäische Manufaktur-Garantie • Kostenloser Rückversand via DHL
                            </p>
                        </div>

                    </div>

                </form>

            </div>


            <!-- =========================================================
                 RIGHT COLUMN: BESTELLÜBERSICHT (STICKY SUMMARY - 5 COLS)
                 ========================================================= -->
            <aside class="lg:col-span-5 sticky top-24 space-y-5">
                
                <div class="bg-white rounded-2xl border border-stone-200/90 shadow-md p-6 sm:p-7 relative overflow-hidden">
                    <!-- Gold Top Accent Border -->
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-[#1E0205] via-[#C5A16B] to-[#1E0205]"></div>

                    <!-- Summary Header -->
                    <div class="pb-4 border-b border-stone-200 flex items-center justify-between">
                        <div>
                            <h3 class="font-serif text-lg font-bold text-stone-900 tracking-tight">
                                Ihre Bestellung
                            </h3>
                            <p class="text-[11px] text-stone-500 font-light">
                                Handgefertigte Meisterstücke
                            </p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-[#FAF7F2] border border-[#C5A16B]/40 text-[#8A1A28] font-mono text-xs font-bold">
                            <span x-text="$store.cart ? $store.cart.count : 0"></span> Stück
                        </span>
                    </div>

                    <!-- Cart Items List -->
                    <div class="py-4 space-y-3.5 max-h-72 overflow-y-auto divide-y divide-stone-100 pr-1">
                        <template x-for="item in ($store.cart ? $store.cart.items : [])" :key="'checkout-' + item.key">
                            <div class="pt-3.5 first:pt-0 flex items-center gap-3.5">
                                <div class="relative w-14 h-16 rounded-xl bg-stone-100 border border-stone-200 overflow-hidden shrink-0">
                                    <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                                    <span class="absolute top-0 right-0 w-4 h-4 bg-[#1E0205] text-[#E5C287] rounded-bl text-[9px] font-mono font-bold flex items-center justify-center" x-text="item.quantity"></span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h4 class="font-serif text-xs sm:text-sm font-bold text-stone-900 truncate" x-text="item.name"></h4>
                                    <div class="text-[10.5px] text-stone-500 mt-0.5 space-y-0.5">
                                        <div x-show="item.variant" class="font-light" x-text="item.variant"></div>
                                        <div x-show="item.monogram_text || item.engraved_name" class="text-[#8A1A28] font-bold flex items-center gap-1 text-[11px]">
                                            <i data-lucide="sparkles" class="w-3 h-3 text-[#C5A16B]"></i>
                                            <span>Monogramm: <strong class="uppercase tracking-widest text-[#8A1A28] font-cinzel" x-text="item.monogram_text || item.engraved_name"></strong> (<span x-text="item.monogram_foil || 'Blattgold'"></span>)</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="font-serif font-bold text-stone-900 text-xs sm:text-sm shrink-0" x-text="$store.cart.formatPrice(item.price * item.quantity)"></div>
                            </div>
                        </template>
                    </div>

                    <!-- Voucher / Gutscheincode Input -->
                    <div class="py-4 border-t border-b border-stone-200">
                        <label for="checkout-coupon" class="block text-[10.5px] font-mono uppercase tracking-wider text-stone-600 font-semibold mb-1.5">
                            Gutscheincode / Rabatt
                        </label>
                        <div class="flex gap-2">
                            <input 
                                id="checkout-coupon"
                                type="text" 
                                x-ref="couponCode"
                                placeholder="Gutscheincode eingeben" 
                                class="flex-1 px-3.5 py-2.5 rounded-xl bg-[#FAF8F5] border border-stone-300 text-xs uppercase font-mono tracking-wider focus:bg-white focus:border-[#C5A16B] focus:ring-1 focus:ring-[#C5A16B]"
                            >
                            <button 
                                type="button" 
                                @click="applyCouponCode($refs.couponCode.value)"
                                class="px-4 py-2.5 rounded-xl bg-stone-900 hover:bg-[#1E0205] text-[#FAF7F2] text-xs font-mono font-bold uppercase tracking-wider transition-colors cursor-pointer"
                            >
                                Einlösen
                            </button>
                        </div>
                    </div>

                    <!-- Financial Price Calculation -->
                    <div class="pt-4 space-y-2.5 text-xs text-stone-700">
                        
                        <div class="flex justify-between">
                            <span class="text-stone-600">Warenwert (Zwischensumme):</span>
                            <span class="font-mono text-stone-900 font-semibold" x-text="$store.cart ? $store.cart.formatPrice($store.cart.subtotal) : '0,00 €'"></span>
                        </div>

                        <!-- Discount Line -->
                        <div class="flex justify-between text-emerald-700 font-semibold" x-show="$store.cart && $store.cart.discount > 0">
                            <span>Eingelöster Rabatt:</span>
                            <span class="font-mono" x-text="'- ' + $store.cart.formatPrice($store.cart.discount)"></span>
                        </div>

                        <!-- DHL Express Free Shipping -->
                        <div class="flex justify-between items-center">
                            <span class="text-stone-600 flex items-center gap-1.5">
                                <i data-lucide="truck" class="w-3.5 h-3.5 text-stone-500"></i>
                                <span>DHL Express Versand:</span>
                            </span>
                            <span class="font-mono font-bold text-emerald-700">Kostenlos (0,00 €)</span>
                        </div>

                        <!-- Gift Packaging Line Item -->
                        <div class="flex justify-between items-center text-[#8A1A28] font-semibold py-1.5 border-t border-stone-200" x-show="hasGiftPackaging" x-cloak>
                            <span class="flex items-center gap-1.5 text-xs">
                                <i data-lucide="gift" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                                <span>Geschenkverpackung (<span x-text="giftPackagingType === 'Heirloom Wooden Atelier Box' ? 'Holz-Schatulle' : 'Samt-Schatulle'"></span>):</span>
                            </span>
                            <span class="font-mono font-bold" x-text="'+ ' + formatCurrency(giftPackagingFee)"></span>
                        </div>

                        <!-- Final Total -->
                        <div class="pt-3 border-t border-stone-200">
                            <div class="flex justify-between items-baseline">
                                <span class="font-serif text-base font-bold text-stone-950">Gesamtbetrag:</span>
                                <span class="font-serif text-xl sm:text-2xl font-bold text-[#8A1A28]" x-text="formatCurrency(orderTotalWithGift)"></span>
                            </div>
                            <div class="text-right text-[10.5px] text-stone-500 mt-1 font-mono">
                                <span>Enthält 19% MwSt. (</span><span x-text="$store.cart ? $store.cart.formatPrice($store.cart.vatAmount) : '0,00 €'"></span><span>)</span>
                            </div>
                        </div>

                    </div>

                    <!-- Delivery & Guarantee Micro Strip -->
                    <div class="mt-5 pt-4 border-t border-stone-200 space-y-2 text-[11px] text-stone-600 font-light">
                        <div class="flex items-center gap-2">
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-600 shrink-0"></i>
                            <span>DHL Express Lieferung in <strong>1–2 Werktagen</strong></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="shield" class="w-3.5 h-3.5 text-[#C5A16B] shrink-0"></i>
                            <span>30 Tage uneingeschränktes Rückgaberecht</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="lock" class="w-3.5 h-3.5 text-[#1E0205] shrink-0"></i>
                            <span>End-to-End SSL 256-Bit &amp; DSGVO geschützt</span>
                        </div>
                    </div>

                </div>

                <!-- Direct Atelier Help Box -->
                <div class="bg-gradient-to-br from-[#1E0205] via-[#2A050D] to-[#120103] text-white p-5 rounded-2xl border border-[#C5A16B]/30 shadow-md">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-mono uppercase tracking-widest text-[#E5C287] font-bold">
                            Atelier Concierge Hotline
                        </span>
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    </div>
                    <p class="text-xs text-stone-300 font-light mb-3">
                        Haben Sie Fragen zu Gürtelmaßen, Lederpflege oder DHL Tracking?
                    </p>
                    <div class="flex items-center gap-3">
                        <a 
                            href="{{ route('contact') }}" 
                            class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-[#FAF7F2] text-xs font-medium border border-white/20 transition-all flex items-center gap-1.5"
                        >
                            <i data-lucide="phone" class="w-3 h-3 text-[#C5A16B]"></i>
                            <span>München Desk</span>
                        </a>
                        <a 
                            href="https://wa.me/493089652410?text=Guten%20Tag%20Maison%20MEHAAJ,%20ich%20habe%20eine%20Frage%20zu%20meiner%20Bestellung." 
                            target="_blank" 
                            rel="noopener"
                            class="px-3 py-1.5 rounded-lg bg-[#25D366] hover:brightness-110 text-white text-xs font-bold transition-all flex items-center gap-1.5"
                        >
                            <i data-lucide="message-square" class="w-3 h-3"></i>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>

            </aside>

        </div>

    </main>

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
        hasGiftPackaging: false,
        giftPackagingType: 'Signature Velvet Maroon Box',
        giftPackagingFee: 9.90,
        giftRecipientName: '',
        giftMessage: '',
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

        get orderTotalWithGift() {
            const cart = window.Alpine ? Alpine.store('cart') : null;
            const base = cart ? Number(cart.total) : 0;
            return base + (this.hasGiftPackaging ? Number(this.giftPackagingFee) : 0);
        },

        formatCurrency(amount) {
            const val = Number(amount) || 0;
            return val.toLocaleString('de-DE', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
        },

        applyCouponCode(code) {
            if (!code || !code.trim()) return;
            const clean = code.trim().toUpperCase();
            if (window.Alpine && Alpine.store('cart')) {
                Alpine.store('cart').applyCoupon(clean, 10, 'Aktionsrabatt');
            }
        },

        async submitOrder() {
            this.errorMessage = '';

            if (!this.acceptedTerms || !this.acceptedPrivacy) {
                this.errorMessage = 'Bitte stimmen Sie den Allgemeinen Geschäftsbedingungen (AGB), der Widerrufsbelehrung und der Datenschutzerklärung zu.';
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
                total: this.orderTotalWithGift,
                items: cart.items,
                has_monogram: cart.items.some(i => i.monogram_text || i.engraved_name),
                has_gift_packaging: this.hasGiftPackaging,
                gift_packaging_type: this.hasGiftPackaging ? this.giftPackagingType : null,
                gift_packaging_fee: this.hasGiftPackaging ? Number(this.giftPackagingFee) : 0,
                gift_recipient_name: this.hasGiftPackaging ? this.giftRecipientName : null,
                gift_message: this.hasGiftPackaging ? this.giftMessage : null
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