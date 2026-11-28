<footer class="bg-[#130E0C] text-ivory border-t-2 border-gold/40 relative overflow-hidden pt-10 sm:pt-12 lg:pt-14 pb-8 sm:pb-10">
    <!-- Ambient Brand Lighting -->
    <div class="absolute -top-32 -left-32 w-80 h-80 bg-crimson-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-80 h-80 bg-gold/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Top Trust Strip: German & European Standards Protocol -->
        <div class="pb-8 sm:pb-10 mb-8 sm:mb-10 border-b border-white/10 grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 text-left">
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-gold flex-shrink-0 shadow-2xs">
                    <i data-lucide="truck" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h4 class="font-serif text-xs sm:text-sm font-bold text-white leading-tight">DHL Express Dispatch</h4>
                    <p class="text-[11px] text-ivory-300 font-light mt-0.5">Tracked to Germany, Austria & EU</p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-gold flex-shrink-0 shadow-2xs">
                    <i data-lucide="shield-check" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h4 class="font-serif text-xs sm:text-sm font-bold text-white leading-tight">30-Tage EU-Garantie</h4>
                    <p class="text-[11px] text-ivory-300 font-light mt-0.5">Doorstep inspection peace of mind</p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-gold flex-shrink-0 shadow-2xs">
                    <i data-lucide="award" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h4 class="font-serif text-xs sm:text-sm font-bold text-white leading-tight">100% Vollnarbenleder</h4>
                    <p class="text-[11px] text-ivory-300 font-light mt-0.5">DIN-certified genuine hides, 0% PU</p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-gold flex-shrink-0 shadow-2xs">
                    <i data-lucide="lock" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h4 class="font-serif text-xs sm:text-sm font-bold text-white leading-tight">DSGVO & SSL Shield</h4>
                    <p class="text-[11px] text-ivory-300 font-light mt-0.5">Strict European data privacy</p>
                </div>
            </div>
        </div>

        <!-- Main Footer Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-8 pb-10 sm:pb-12 border-b border-white/10">
            
            <!-- Col 1: Brand, Tagline & German Ethos (lg:col-span-4) -->
            <div class="lg:col-span-4">
                <x-user.components.logo variant="white" height="h-9 sm:h-10" />
                <span class="text-[11px] uppercase tracking-[0.25em] font-serif font-bold text-gold-300 block mt-2">
                    Luxury in your pocket
                </span>
                
                <p class="mt-2.5 text-xs text-ivory-300 leading-relaxed font-light max-w-sm">
                    Maison MEHAAJ unites ancestral saddlery mastery with uncompromising German standards of precision. Sculpted for trans-continental journeys and pocket distinction across Germany and the European Union.
                </p>

                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-[10px] uppercase font-mono text-gold-300 shadow-2xs mt-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-crimson-600 animate-pulse"></span>
                    <span>Deutsche Qualitätsnorm • Germany Launch</span>
                </div>

                <div class="mt-4 flex items-center space-x-3 text-gold-200">
                    <span class="text-[11px] uppercase tracking-wider font-serif text-ivory-400">Atelier Feed:</span>
                    <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Follow Maison MEHAAJ on Instagram" class="w-7 h-7 rounded-full bg-white/5 border border-gold/30 flex items-center justify-center text-gold hover:bg-gold hover:text-espresso-950 transition-colors shadow-2xs" title="Instagram @MehaajOfficial">
                        <i data-lucide="instagram" class="w-3.5 h-3.5"></i>
                    </a>
                    <a href="https://wa.me/493089652410" target="_blank" rel="noopener" aria-label="WhatsApp Concierge" class="w-7 h-7 rounded-full bg-white/5 border border-gold/30 flex items-center justify-center text-gold hover:bg-gold hover:text-espresso-950 transition-colors shadow-2xs" title="WhatsApp Concierge">
                        <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>

            <!-- Col 2: Kollektionen (lg:col-span-2) -->
            <div class="lg:col-span-2">
                <h3 class="font-serif text-xs uppercase tracking-[0.2em] text-gold font-bold mb-3.5">
                    Kollektionen
                </h3>
                <ul class="space-y-2 text-xs tracking-wide text-ivory-300">
                    <li><a href="{{ route('category', 'travel-duffles') }}" class="hover:text-gold transition-colors">Cowhide Travel Duffels</a></li>
                    <li><a href="{{ route('category', 'handbags') }}" class="hover:text-gold transition-colors">Luxury Handbags & Totes</a></li>
                    <li><a href="{{ route('category', 'leather-belts') }}" class="hover:text-gold transition-colors">Reversible Calfskin Belts</a></li>
                    <li><a href="{{ route('category', 'wallets') }}" class="hover:text-gold transition-colors">8mm Pocket Wallets</a></li>
                    <li><a href="{{ route('category', 'accessories') }}" class="hover:text-gold transition-colors">Key Fobs & Accessories</a></li>
                    <li><a href="{{ route('shop') }}" class="hover:text-gold transition-colors text-gold-300 font-medium">Alle Kollektionen →</a></li>
                </ul>
            </div>

            <!-- Col 3: Kundenservice (lg:col-span-2) -->
            <div class="lg:col-span-2">
                <h3 class="font-serif text-xs uppercase tracking-[0.2em] text-gold font-bold mb-3.5">
                    Kundenservice
                </h3>
                <ul class="space-y-2 text-xs tracking-wide text-ivory-300">
                    <li><a href="{{ route('track-order') }}" class="text-gold hover:underline font-bold transition-colors flex items-center gap-1.5"><i data-lucide="compass" class="w-3 h-3"></i><span>Sendungsverfolgung</span></a></li>
                    <li><a href="{{ route('policy.shipping') }}" class="hover:text-gold transition-colors">Versand & DHL Lieferung</a></li>
                    <li><a href="{{ route('policy.returns') }}" class="hover:text-gold transition-colors">30-Tage Umtausch & Rückgabe</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-gold transition-colors">Häufige Fragen (FAQ)</a></li>
                    <li><a href="{{ route('reviews') }}" class="hover:text-gold transition-colors">Patron Acclaim (5.0★)</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-gold transition-colors">Das Atelier MEHAAJ</a></li>
                </ul>
            </div>

            <!-- Col 4: Rechtliches & Impressum (lg:col-span-2) -->
            <div class="lg:col-span-2">
                <h3 class="font-serif text-xs uppercase tracking-[0.2em] text-gold font-bold mb-3.5">
                    Rechtliches (§ 5 DDG)
                </h3>
                <ul class="space-y-2 text-xs tracking-wide text-ivory-300">
                    <li><a href="{{ route('policy.privacy') }}" class="hover:text-gold transition-colors">Impressum & Anbieter</a></li>
                    <li><a href="{{ route('policy.privacy') }}" class="hover:text-gold transition-colors">Datenschutz (DSGVO)</a></li>
                    <li><a href="{{ route('policy.returns') }}" class="hover:text-gold transition-colors">Widerrufsbelehrung</a></li>
                    <li><a href="{{ route('policy.shipping') }}" class="hover:text-gold transition-colors">Zahlung & Zollfrei in EU</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-gold transition-colors">Kontakt & Feedback</a></li>
                </ul>
            </div>

            <!-- Col 5: Kontakt & Zentrale Europa (lg:col-span-2) -->
            <div class="lg:col-span-2">
                <h3 class="font-serif text-xs uppercase tracking-[0.2em] text-gold font-bold mb-3.5">
                    Kontakt & Atelier
                </h3>
                <ul class="space-y-2.5 text-xs text-ivory-300">
                    <li class="flex items-start gap-2">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-gold flex-shrink-0 mt-0.5"></i>
                        <span>Munich & Frankfurt Hub, Germany</span>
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
                        <span>Mo – Fr: 09:00 – 18:00 MEZ / CET</span>
                    </li>
                </ul>
            </div>

        </div>

        <!-- Bottom Bar: German Transparency, Copyright & European Payments -->
        <div class="pt-6 sm:pt-7 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-ivory-400 text-center md:text-left">
            <div>
                <p class="font-light">&copy; {{ date('Y') }} Maison MEHAAJ. All Rights Reserved. Luxury in your pocket.</p>
                <p class="text-[11px] text-ivory-400/70 font-light mt-0.5">Alle Preise inkl. MwSt. • Schneller, zollfreier Versand innerhalb Deutschlands und der EU.</p>
            </div>

            <!-- Supported European Payment Badges -->
            <div class="flex flex-wrap items-center justify-center md:justify-end gap-1.5 sm:gap-2">
                <span class="text-[10px] uppercase tracking-wider text-gold-300 font-mono mr-1">Zahlungsarten:</span>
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
