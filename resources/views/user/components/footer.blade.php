@php
    $rawLang = request()->cookie('mehaaj_lang') ?: ($_COOKIE['mehaaj_lang'] ?? null);
    $isGerman = ($rawLang === 'de');
@endphp

<!-- =========================================================================
     TOP TRUST PROTOCOL STRIP (CLEAN WHITE GERMAN & EU TRUST STANDARDS)
     ========================================================================= -->
<div class="bg-white dark:bg-[#120104] border-y border-stone-200 dark:border-[#C5A16B]/20 py-6 sm:py-7 relative z-20 shadow-xs no-print print:hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 text-left">
            
            <div class="flex items-start gap-3 p-3.5 rounded-xl bg-[#FAF8F5] dark:bg-[#1E0308] border border-stone-200/80 dark:border-[#C5A16B]/25 hover:border-[#38050E]/30 dark:hover:border-[#C5A16B]/50 transition-all shadow-xs">
                <div class="w-9 h-9 rounded-xl bg-[#38050E]/10 dark:bg-[#C5A16B]/15 border border-[#38050E]/15 dark:border-[#C5A16B]/30 flex items-center justify-center text-[#38050E] dark:text-[#E5C287] flex-shrink-0 shadow-2xs">
                    <i data-lucide="truck" class="w-4.5 h-4.5 text-[#38050E] dark:text-[#E5C287]"></i>
                </div>
                <div>
                    <h4 class="font-serif text-xs sm:text-sm font-bold text-stone-900 dark:text-[#FAF7F2] leading-tight">DHL Express Dispatch</h4>
                    <p class="text-[11px] text-stone-600 dark:text-[#DECFBE] font-normal mt-0.5">
                        {{ $isGerman ? 'Sendungsverfolgung nach DE, AT & EU' : 'Tracked to Germany, Austria & EU' }}
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-3 p-3.5 rounded-xl bg-[#FAF8F5] dark:bg-[#1E0308] border border-stone-200/80 dark:border-[#C5A16B]/25 hover:border-[#38050E]/30 dark:hover:border-[#C5A16B]/50 transition-all shadow-xs">
                <div class="w-9 h-9 rounded-xl bg-[#38050E]/10 dark:bg-[#C5A16B]/15 border border-[#38050E]/15 dark:border-[#C5A16B]/30 flex items-center justify-center text-[#38050E] dark:text-[#E5C287] flex-shrink-0 shadow-2xs">
                    <i data-lucide="shield-check" class="w-4.5 h-4.5 text-[#38050E] dark:text-[#E5C287]"></i>
                </div>
                <div>
                    <h4 class="font-serif text-xs sm:text-sm font-bold text-stone-900 dark:text-[#FAF7F2] leading-tight">
                        {{ $isGerman ? '30-Tage EU-Garantie' : '30-Day EU Guarantee' }}
                    </h4>
                    <p class="text-[11px] text-stone-600 dark:text-[#DECFBE] font-normal mt-0.5">
                        {{ $isGerman ? 'Sorgenfreie Vor-Ort-Inspektion' : 'Doorstep inspection peace of mind' }}
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-3 p-3.5 rounded-xl bg-[#FAF8F5] dark:bg-[#1E0308] border border-stone-200/80 dark:border-[#C5A16B]/25 hover:border-[#38050E]/30 dark:hover:border-[#C5A16B]/50 transition-all shadow-xs">
                <div class="w-9 h-9 rounded-xl bg-[#38050E]/10 dark:bg-[#C5A16B]/15 border border-[#38050E]/15 dark:border-[#C5A16B]/30 flex items-center justify-center text-[#38050E] dark:text-[#E5C287] flex-shrink-0 shadow-2xs">
                    <i data-lucide="award" class="w-4.5 h-4.5 text-[#38050E] dark:text-[#E5C287]"></i>
                </div>
                <div>
                    <h4 class="font-serif text-xs sm:text-sm font-bold text-stone-900 dark:text-[#FAF7F2] leading-tight">
                        {{ $isGerman ? '100% Vollnarbenleder' : '100% Full-Grain Leather' }}
                    </h4>
                    <p class="text-[11px] text-stone-600 dark:text-[#DECFBE] font-normal mt-0.5">
                        {{ $isGerman ? 'Zertifiziertes Echtleder, 0% PU' : 'DIN-certified genuine hides, 0% PU' }}
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-3 p-3.5 rounded-xl bg-[#FAF8F5] dark:bg-[#1E0308] border border-stone-200/80 dark:border-[#C5A16B]/25 hover:border-[#38050E]/30 dark:hover:border-[#C5A16B]/50 transition-all shadow-xs">
                <div class="w-9 h-9 rounded-xl bg-[#38050E]/10 dark:bg-[#C5A16B]/15 border border-[#38050E]/15 dark:border-[#C5A16B]/30 flex items-center justify-center text-[#38050E] dark:text-[#E5C287] flex-shrink-0 shadow-2xs">
                    <i data-lucide="lock" class="w-4.5 h-4.5 text-[#38050E] dark:text-[#E5C287]"></i>
                </div>
                <div>
                    <h4 class="font-serif text-xs sm:text-sm font-bold text-stone-900 dark:text-[#FAF7F2] leading-tight">
                        {{ $isGerman ? 'DSGVO & SSL-Schutz' : 'GDPR & SSL Shield' }}
                    </h4>
                    <p class="text-[11px] text-stone-600 dark:text-[#DECFBE] font-normal mt-0.5">
                        {{ $isGerman ? 'Strikter europäischer Datenschutz' : 'Strict European data privacy' }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

<footer class="no-print print:hidden bg-gradient-to-b from-[#130205] to-[#0A0102] text-ivory border-t border-[#6E101D]/80 shadow-[0_-10px_35px_rgba(110,16,29,0.25)] relative overflow-hidden pt-10 sm:pt-12 lg:pt-14 pb-8 sm:pb-10">
    <!-- Ambient Brand Lighting -->
    <div class="absolute -top-32 -left-32 w-80 h-80 bg-[#8B0000]/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-80 h-80 bg-gold/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Main Footer Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-8 pb-10 sm:pb-12 border-b border-white/10">
            
            <!-- Col 1: Brand, Tagline & German Ethos (lg:col-span-4) -->
            <div class="lg:col-span-4">
                <x-user.components.logo variant="white" height="h-9 sm:h-10" />
                <span class="text-[11px] uppercase tracking-[0.25em] font-serif font-bold text-gold-300 block mt-2">
                    {{ $isGerman ? 'Luxus in Ihrer Tasche' : 'Luxury in your pocket' }}
                </span>
                
                <p class="mt-2.5 text-xs text-ivory-300 leading-relaxed font-light max-w-sm">
                    {{ $isGerman 
                        ? 'Maison MEHAAJ vereint traditionsreiche Sattlerkunst mit kompromissloser deutscher Präzision. Gefertigt für transkontinentale Reisen und feine Tascheneleganz in Deutschland und der EU.' 
                        : 'Maison MEHAAJ unites ancestral saddlery mastery with uncompromising German standards of precision. Sculpted for trans-continental journeys and pocket distinction across Germany and the European Union.' }}
                </p>

                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-[10px] uppercase font-mono text-gold-300 shadow-2xs mt-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-crimson-600 animate-pulse"></span>
                    <span>{{ $isGerman ? 'Deutsche Qualitätsnorm • Deutschland-Premiere' : 'German Quality Standard • European Launch' }}</span>
                </div>

                <div class="mt-4 flex items-center space-x-3 text-gold-200">
                    <span class="text-[11px] uppercase tracking-wider font-serif text-ivory-400">Atelier Feed:</span>
                    <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Follow Maison MEHAAJ on Instagram" class="w-7 h-7 rounded-full bg-white/5 border border-gold/30 flex items-center justify-center text-gold hover:bg-gold hover:text-espresso-950 transition-colors shadow-2xs p-1.5" title="Instagram @MehaajOfficial">
                        <svg class="w-full h-full fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="https://wa.me/493089652410" target="_blank" rel="noopener" aria-label="WhatsApp Concierge" class="w-7 h-7 rounded-full bg-white/5 border border-gold/30 flex items-center justify-center text-gold hover:bg-gold hover:text-espresso-950 transition-colors shadow-2xs p-1.5" title="WhatsApp Concierge">
                        <svg class="w-full h-full fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Col 2: Kollektionen (lg:col-span-2) -->
            <div class="lg:col-span-2">
                <h3 class="font-serif text-xs uppercase tracking-[0.2em] text-gold font-bold mb-3.5">
                    {{ $isGerman ? 'Kollektionen' : 'Collections' }}
                </h3>
                <ul class="space-y-2 text-xs tracking-wide text-ivory-300">
                    <li><a href="{{ route('category', 'travel-duffles') }}" class="hover:text-gold transition-colors">Cowhide Travel Duffels</a></li>
                    <li><a href="{{ route('category', 'handbags') }}" class="hover:text-gold transition-colors">Luxury Handbags &amp; Totes</a></li>
                    <li><a href="{{ route('category', 'leather-belts') }}" class="hover:text-gold transition-colors">Reversible Calfskin Belts</a></li>
                    <li><a href="{{ route('category', 'wallets') }}" class="hover:text-gold transition-colors">8mm Pocket Wallets</a></li>
                    <li><a href="{{ route('category', 'accessories') }}" class="hover:text-gold transition-colors">Key Fobs &amp; Accessories</a></li>
                    <li><a href="{{ route('shop') }}" class="hover:text-gold transition-colors text-gold-300 font-medium">{{ $isGerman ? 'Alle Kollektionen →' : 'All Collections →' }}</a></li>
                </ul>
            </div>

            <!-- Col 3: Kundenservice (lg:col-span-2) -->
            <div class="lg:col-span-2">
                <h3 class="font-serif text-xs uppercase tracking-[0.2em] text-gold font-bold mb-3.5">
                    {{ $isGerman ? 'Kundenservice' : 'Customer Service' }}
                </h3>
                <ul class="space-y-2 text-xs tracking-wide text-ivory-300">
                    <li><a href="{{ route('track-order') }}" class="text-gold hover:underline font-bold transition-colors flex items-center gap-1.5"><i data-lucide="compass" class="w-3 h-3"></i><span>{{ $isGerman ? 'Sendungsverfolgung' : 'Shipment Tracking' }}</span></a></li>
                    <li><a href="{{ route('policy.shipping') }}" class="hover:text-gold transition-colors">{{ $isGerman ? 'Versand & DHL-Lieferung' : 'Shipping & DHL Delivery' }}</a></li>
                    <li><a href="{{ route('policy.returns') }}" class="hover:text-gold transition-colors">{{ $isGerman ? '30-Tage Umtausch & Rückgabe' : '30-Day Exchange & Returns' }}</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-gold transition-colors">{{ $isGerman ? 'Häufige Fragen (FAQ)' : 'Frequently Asked Questions (FAQ)' }}</a></li>
                    <li><a href="{{ route('reviews') }}" class="hover:text-gold transition-colors">Patron Acclaim (5.0★)</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-gold transition-colors">{{ $isGerman ? 'Das Atelier MEHAAJ' : 'The MEHAAJ Atelier' }}</a></li>
                </ul>
            </div>

            <!-- Col 4: Rechtliches & Impressum (lg:col-span-2) -->
            <div class="lg:col-span-2">
                <h3 class="font-serif text-xs uppercase tracking-[0.2em] text-gold font-bold mb-3.5">
                    {{ $isGerman ? 'Rechtliches (§ 5 DDG)' : 'Legal Information (§ 5 DDG)' }}
                </h3>
                <ul class="space-y-2 text-xs tracking-wide text-ivory-300">
                    <li><a href="{{ route('policy.impressum') }}" class="hover:text-gold transition-colors">{{ $isGerman ? 'Impressum & Anbieter' : 'Legal Notice & Imprint' }}</a></li>
                    <li><a href="{{ route('policy.privacy') }}" class="hover:text-gold transition-colors">{{ $isGerman ? 'Datenschutz (DSGVO)' : 'Data Privacy (GDPR)' }}</a></li>
                    <li><a href="{{ route('policy.returns') }}" class="hover:text-gold transition-colors">{{ $isGerman ? 'Widerrufsbelehrung' : 'Cancellation Policy' }}</a></li>
                    <li><a href="{{ route('policy.shipping') }}" class="hover:text-gold transition-colors">{{ $isGerman ? 'Zahlung & Zollfrei in EU' : 'Payment & Duty-Free in EU' }}</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-gold transition-colors">{{ $isGerman ? 'Kontakt & Feedback' : 'Contact & Concierge' }}</a></li>
                </ul>
            </div>

            <!-- Col 5: Kontakt & Zentrale Europa (lg:col-span-2) -->
            <div class="lg:col-span-2">
                <h3 class="font-serif text-xs uppercase tracking-[0.2em] text-gold font-bold mb-3.5">
                    {{ $isGerman ? 'Kontakt & Atelier' : 'Contact & Atelier' }}
                </h3>
                <ul class="space-y-2.5 text-xs text-ivory-300">
                    <li class="flex items-start gap-2">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-gold flex-shrink-0 mt-0.5"></i>
                        <span>Munich &amp; Frankfurt Hub, Germany</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i data-lucide="mail" class="w-3.5 h-3.5 text-gold flex-shrink-0"></i>
                        <a href="mailto:concierge@mehaaj.com" class="hover:text-gold transition-colors font-mono">concierge@mehaaj.com</a>
                    </li>
                    <li class="flex items-center gap-2">
                        <i data-lucide="phone" class="w-3.5 h-3.5 text-gold flex-shrink-0"></i>
                        <a href="https://wa.me/493089652410" target="_blank" rel="noopener noreferrer" class="hover:text-gold transition-colors font-mono">+49 30 8965 2410</a>
                    </li>
                    <li class="flex items-start gap-2">
                        <i data-lucide="clock" class="w-3.5 h-3.5 text-gold flex-shrink-0 mt-0.5"></i>
                        <span>{{ $isGerman ? 'Mo – Fr: 09:00 – 18:00 MEZ / CET' : 'Mon – Fri: 09:00 – 18:00 CET' }}</span>
                    </li>
                </ul>
            </div>

        </div>

        <!-- Bottom Bar: German Transparency, Copyright & European Payments -->
        <div class="pt-6 sm:pt-7 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-ivory-400 text-center md:text-left">
            <div>
                <p class="font-light">&copy; {{ date('Y') }} Maison MEHAAJ. All Rights Reserved. {{ $isGerman ? 'Luxus in Ihrer Tasche.' : 'Luxury in your pocket.' }}</p>
                <p class="text-[11px] text-ivory-400/70 font-light mt-0.5">
                    {{ $isGerman 
                        ? 'Alle Preise inkl. MwSt. • Schneller, zollfreier Versand innerhalb Deutschlands und der EU.' 
                        : 'All prices include VAT • Fast, duty-free dispatch within Germany and the European Union.' }}
                </p>
            </div>

            <!-- Supported European Payment Badges -->
            <div class="flex flex-wrap items-center justify-center md:justify-end gap-1.5 sm:gap-2">
                <span class="text-[10px] uppercase tracking-wider text-gold-300 font-mono mr-1">
                    {{ $isGerman ? 'Zahlungsarten:' : 'Payment Methods:' }}
                </span>
                <span class="px-2 py-0.5 bg-white/5 border border-white/10 rounded text-[9.5px] text-ivory font-mono">
                    SEPA
                </span>
                <span class="px-2 py-0.5 bg-white/5 border border-white/10 rounded text-[9.5px] text-ivory font-mono">
                    Klarna
                </span>
                <span class="px-2 py-0.5 bg-white/5 border border-white/10 rounded text-[9.5px] text-ivory font-mono">
                    PayPal
                </span>
                <span class="px-2 py-0.5 bg-white/5 border border-white/10 rounded text-[9.5px] text-ivory font-mono">
                    Visa / MC
                </span>
                <span class="px-2 py-0.5 bg-white/5 border border-white/10 rounded text-[9.5px] text-ivory font-mono">
                    Apple Pay
                </span>
            </div>
        </div>

    </div>
</footer>
