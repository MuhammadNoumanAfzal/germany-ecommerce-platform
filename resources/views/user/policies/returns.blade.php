@extends('user.layouts.app')

@section('title', 'Widerrufsbelehrung & 30-Tage Garantie | Maison MEHAAJ Germany')
@section('meta_description', 'Gesetzliche Widerrufsbelehrung (§ 355 BGB) und erweiterte 30-Tage Europäische Rückgabegarantie der Maison MEHAAJ mit kostenlosem DHL Retourenlabel und Muster-Formular.')
@section('meta_keywords', 'widerrufsbelehrung mehaaj, 30 tage rückgaberecht, muster widerrufsformular, dhl retoure deutschland, bgb rückgaberecht lederwaren')
@section('canonical', route('policy.returns'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "@id": "{{ route('policy.returns') }}/#breadcrumb",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "{{ route('home') }}"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Rechtliches",
            "item": "{{ route('policy.impressum') }}"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Widerrufsbelehrung",
            "item": "{{ route('policy.returns') }}"
        }
    ]
}
</script>
@endpush

@section('content')
<div class="bg-[#FBF8F3] dark:bg-[#120E0C] min-h-screen text-black dark:text-ivory" x-data="{ copied: false }">

    <!-- ========================================================
         HERO SECTION: SIGNATURE MAISON MEHAAJ MAROON LUXURY
         ======================================================== -->
    <section class="relative bg-gradient-to-r from-[#220307] via-[#4A0714] to-[#220307] text-white py-12 sm:py-16 lg:py-20 border-b border-[#70101D]/80 overflow-hidden shadow-lg">
        <!-- Ambient Atmospheric Glows -->
        <div class="absolute -top-28 -left-20 w-96 h-96 bg-[#8B0000]/35 rounded-full blur-[90px] pointer-events-none"></div>
        <div class="absolute -bottom-28 -right-20 w-96 h-96 bg-[#C8102E]/25 rounded-full blur-[90px] pointer-events-none"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#E8C586_1px,transparent_1px)] [background-size:24px_24px] opacity-15 pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 reveal">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <!-- Protocol Hallmark Badge -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-gold/40 text-gold text-xs font-mono uppercase tracking-[0.2em] font-bold mb-4 shadow-sm backdrop-blur-xs">
                        <span class="w-2 h-2 rounded-full bg-[#E31B23] animate-pulse"></span>
                        <span>Maison MEHAAJ • § 355 BGB & 30 TAGE RETOURE</span>
                    </div>

                    <!-- Editorial Headline with Gold Accent -->
                    <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-white leading-tight">
                        Widerrufsbelehrung & <span class="italic font-serif text-gold">Retouren</span>
                    </h1>

                    <p class="text-sm sm:text-base text-ivory-200/95 mt-3 font-normal leading-relaxed">
                        Gesetzliches Verbraucher-Widerrufsrecht für Deutschland und die EU, erweitert auf unsere 30-Tage European Atelier Guarantee mit kostenlosem DHL Retourenlabel.
                    </p>
                </div>

                <!-- Minimalist Badges -->
                <div class="flex flex-wrap lg:flex-col items-start lg:items-end gap-2.5 text-xs font-mono">
                    <span class="px-3.5 py-1.5 rounded-full bg-black/40 border border-gold/30 text-gold-300 shadow-sm backdrop-blur-xs flex items-center gap-2">
                        <i data-lucide="shield-check" class="w-4 h-4 text-gold"></i>
                        <span>30 Tage erweitertes Rückgaberecht</span>
                    </span>
                    <span class="px-3.5 py-1.5 rounded-full bg-black/40 border border-gold/30 text-gold-300 shadow-sm backdrop-blur-xs flex items-center gap-2">
                        <i data-lucide="truck" class="w-4 h-4 text-gold"></i>
                        <span>Kostenfreies DHL Retourenlabel</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================
         MAIN LEGAL BODY WITH SIDEBAR NAVIGATION
         ======================================================== -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">

            <!-- Sticky Table of Contents (Desktop Sidebar) -->
            <aside class="lg:col-span-4 reveal-left">
                <div class="sticky top-24 space-y-5">
                    
                    <div class="p-5 rounded-2xl bg-white dark:bg-[#1A1412] border-2 border-crimson-800/15 dark:border-white/10 shadow-sm">
                        <div class="flex items-center gap-2 text-xs font-mono uppercase tracking-wider text-crimson-800 dark:text-gold mb-3 font-bold pb-2 border-b border-crimson-100 dark:border-white/10">
                            <i data-lucide="repeat" class="w-4 h-4 text-crimson-700 dark:text-gold"></i>
                            <span>Retouren-Leitfaden</span>
                        </div>
                        <nav class="space-y-1.5 text-sm font-medium">
                            <a href="#widerrufsrecht" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                1. Gesetzliches Widerrufsrecht (§ 355 BGB)
                            </a>
                            <a href="#folgen" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                2. Widerrufsfolgen & Rückzahlung
                            </a>
                            <a href="#ablauf" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                3. 4-Schritte Rücksendeablauf
                            </a>
                            <a href="#ausschluss" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                4. Ausschluss des Widerrufsrechts
                            </a>
                            <a href="#formular" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                5. Muster-Widerrufsformular
                            </a>
                        </nav>
                    </div>

                    <!-- Retouren Portal Quick Action in Deep Maroon Gradient -->
                    <div class="p-6 rounded-2xl bg-gradient-to-br from-[#240307] via-[#3A060D] to-[#160205] text-white border-2 border-gold/40 shadow-md">
                        <div class="w-10 h-10 rounded-xl bg-white/10 text-gold flex items-center justify-center mb-3 border border-gold/30">
                            <i data-lucide="truck" class="w-5 h-5"></i>
                        </div>
                        <h4 class="font-serif text-base font-bold text-white mb-1.5">DHL Retourenlabel anfordern</h4>
                        <p class="text-xs text-ivory-200/90 leading-relaxed font-normal mb-3.5">
                            Starten Sie Ihre kostenlose Rücksendung unkompliziert über unseren WhatsApp Concierge oder das Retouren-Portal:
                        </p>
                        <a href="https://wa.me/493089652410?text=Hallo%20Maison%20MEHAAJ,%20ich%20moechte%20ein%20DHL%20Retourenlabel%20anfordern." target="_blank" rel="noopener" class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-gold hover:bg-gold-light text-espresso-950 text-xs font-serif font-bold uppercase tracking-wider transition-colors shadow-xs">
                            <i data-lucide="package-check" class="w-3.5 h-3.5"></i>
                            <span>Retourenlabel anfordern</span>
                        </a>
                    </div>

                </div>
            </aside>

            <!-- Legal Content Articles -->
            <main class="lg:col-span-8 space-y-7">

                <!-- 1. Widerrufsbelehrung Gesetzestext -->
                <article id="widerrufsrecht" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1A1412] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-sm reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-crimson-100 text-crimson-900 border border-crimson-300 dark:bg-crimson-950/60 dark:text-gold dark:border-crimson-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        § 355 BGB Belehrung
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        1. Gesetzliches Widerrufsrecht & 30-Tage Atelier-Garantie
                    </h2>
                    
                    <div class="space-y-4 text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 font-normal">
                        <p>
                            Sie haben das Recht, binnen dreißig (30) Tagen ohne Angabe von Gründen diesen Vertrag zu widerrufen (die gesetzliche Widerrufsfrist beträgt 14 Tage; Maison MEHAAJ verlängert diese freiwillig auf 30 Tage ab Zustellung).
                        </p>
                        <p>
                            Die Widerrufsfrist beträgt dreißig Tage ab dem Tag, an dem Sie oder ein von Ihnen benannter Dritter, der nicht der Beförderer ist, die letzte Ware in Besitz genommen haben bzw. hat.
                        </p>
                        
                        <!-- Rich Maroon Callout Box -->
                        <div class="p-6 rounded-2xl bg-gradient-to-br from-[#2D050B] via-[#4A0714] to-[#2D050B] text-white border border-[#70101D] shadow-md space-y-2">
                            <strong class="font-serif font-bold text-gold text-base block">Ausübung des Widerrufs:</strong>
                            <p class="text-xs sm:text-sm text-ivory-100">Um Ihr Widerrufsrecht auszuüben, müssen Sie uns:</p>
                            <div class="mt-2 pl-3 border-l-2 border-gold font-mono text-xs sm:text-sm space-y-1 text-ivory-200">
                                <div>Maison MEHAAJ Retourenzentrum</div>
                                <div>Maximilianstraße 35, 80539 München, Deutschland</div>
                                <div>E-Mail: concierge@mehaaj.com • WhatsApp: +49 30 8965 2410</div>
                            </div>
                            <div class="mt-2 text-xs sm:text-sm text-ivory-200/90 pt-1 border-t border-white/15">
                                mittels einer eindeutigen Erklärung (z. B. ein mit der Post versandter Brief, E-Mail oder WhatsApp-Nachricht) über Ihren Entschluss, diesen Vertrag zu widerrufen, informieren. Sie können dafür das unten bereitgestellte Muster-Widerrufsformular verwenden.
                            </div>
                        </div>
                    </div>
                </article>

                <!-- 2. Widerrufsfolgen -->
                <article id="folgen" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1A1412] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-sm reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-amber-100 text-amber-950 border border-amber-300 dark:bg-amber-950/40 dark:text-gold dark:border-amber-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Rückzahlung & Fristen
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        2. Widerrufsfolgen
                    </h2>
                    
                    <div class="space-y-4 text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 font-normal">
                        <p>
                            Wenn Sie diesen Vertrag widerrufen, haben wir Ihnen alle Zahlungen, die wir von Ihnen erhalten haben, einschließlich der Lieferkosten, unverzüglich und spätestens binnen vierzehn Tagen ab dem Tag zurückzuzahlen, an dem die Mitteilung über Ihren Widerruf dieses Vertrags bei uns eingegangen ist.
                        </p>
                        <div class="p-4 rounded-xl bg-amber-50/70 dark:bg-[#1F1A12] border-l-4 border-l-amber-600 border border-amber-300 dark:border-amber-900/40">
                            <strong class="font-bold text-amber-950 dark:text-gold block mb-1">Rückzahlungsmethode:</strong>
                            Für diese Rückzahlung verwenden wir dasselbe Zahlungsmittel, das Sie bei der ursprünglichen Transaktion eingesetzt haben (Kreditkarte, PayPal, Klarna, SEPA), es sei denn, mit Ihnen wurde ausdrücklich etwas anderes vereinbart.
                        </div>
                        <p>
                            Wir können die Rückzahlung verweigern, bis wir die Waren wieder zurückerhalten haben oder bis Sie den Nachweis erbracht haben, dass Sie die Waren zurückgesandt haben.
                        </p>
                    </div>
                </article>

                <!-- 3. Ablauf Schritt-für-Schritt (With Colorful Number Badges) -->
                <article id="ablauf" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1A1412] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-sm reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-emerald-100 text-emerald-950 border border-emerald-300 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Komfortable Rücksendung
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        3. Schritt-für-Schritt Ablauf für den Rückversand
                    </h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="p-5 rounded-xl bg-crimson-50/60 dark:bg-[#1F1614] border border-crimson-200 dark:border-crimson-900/40">
                            <div class="w-8 h-8 rounded-full bg-crimson-700 text-white flex items-center justify-center font-bold text-sm mb-2.5 shadow-xs">1</div>
                            <strong class="font-bold text-crimson-950 dark:text-white block mb-1 text-base">Label anfordern</strong>
                            <p class="text-xs sm:text-sm text-black dark:text-ivory-300 font-normal leading-relaxed">
                                Senden Sie kurz Ihre Bestellnummer per WhatsApp (+49 30 8965 2410) oder E-Mail. Wir senden das vorfrankierte DHL-Retourenticket binnen Minuten zu.
                            </p>
                        </div>

                        <div class="p-5 rounded-xl bg-amber-50/60 dark:bg-[#1E1A14] border border-amber-200 dark:border-amber-900/40">
                            <div class="w-8 h-8 rounded-full bg-amber-700 text-white flex items-center justify-center font-bold text-sm mb-2.5 shadow-xs">2</div>
                            <strong class="font-bold text-amber-950 dark:text-white block mb-1 text-base">Sicher verpacken</strong>
                            <p class="text-xs sm:text-sm text-black dark:text-ivory-300 font-normal leading-relaxed">
                                Legen Sie das Produkt in der goldenen Keepsake-Präsentationsbox und dem Staubbeutel in den Versandkarton.
                            </p>
                        </div>

                        <div class="p-5 rounded-xl bg-blue-50/60 dark:bg-[#151A20] border border-blue-200 dark:border-blue-900/40">
                            <div class="w-8 h-8 rounded-full bg-blue-700 text-white flex items-center justify-center font-bold text-sm mb-2.5 shadow-xs">3</div>
                            <strong class="font-bold text-blue-950 dark:text-white block mb-1 text-base">DHL Packstation / Filiale</strong>
                            <p class="text-xs sm:text-sm text-black dark:text-ivory-300 font-normal leading-relaxed">
                                Geben Sie das Paket kostenfrei in einer der über 30.000 DHL Filialen oder Packstationen in Deutschland und der EU ab.
                            </p>
                        </div>

                        <div class="p-5 rounded-xl bg-emerald-50/60 dark:bg-[#142018] border border-emerald-200 dark:border-emerald-900/40">
                            <div class="w-8 h-8 rounded-full bg-emerald-700 text-white flex items-center justify-center font-bold text-sm mb-2.5 shadow-xs">4</div>
                            <strong class="font-bold text-emerald-950 dark:text-white block mb-1 text-base">Sofortige Erstattung</strong>
                            <p class="text-xs sm:text-sm text-black dark:text-ivory-300 font-normal leading-relaxed">
                                Nach Wareneingang und Prüfung durch das Atelier erhalten Sie die Erstattung unverzüglich auf Ihre ursprüngliche Zahlungsart.
                            </p>
                        </div>
                    </div>
                </article>

                <!-- 4. Ausschlussgründe -->
                <article id="ausschluss" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1A1412] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-sm reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-purple-100 text-purple-950 border border-purple-300 dark:bg-purple-950/40 dark:text-purple-300 dark:border-purple-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Ausnahmen
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-3">
                        4. Ausschluss- und Erlöschensgründe (§ 312g Abs. 2 BGB)
                    </h2>
                    <div class="space-y-3 text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 font-normal">
                        <p>Das Widerrufsrecht besteht nicht bei Verträgen zur Lieferung von Waren:</p>
                        <ul class="list-disc pl-5 space-y-1.5 text-sm sm:text-base">
                            <li>die nicht vorgefertigt sind und für deren Herstellung eine individuelle Auswahl oder Bestimmung durch den Verbraucher maßgeblich ist (z. B. personalisierte Heißfolien-Prägung Ihrer Initialen oder Maßanfertigungen);</li>
                            <li>wenn diese nach der Lieferung auf Grund ihrer Beschaffenheit untrennbar mit anderen Gütern vermischt wurden.</li>
                        </ul>
                    </div>
                </article>

                <!-- 5. Muster-Widerrufsformular (In Rich Maroon Highlighted Box) -->
                <article id="formular" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1A1412] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-sm reveal">
                    <div class="flex items-center justify-between mb-3.5">
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-crimson-100 text-crimson-900 border border-crimson-300 dark:bg-crimson-950/60 dark:text-gold dark:border-crimson-800 text-xs font-mono uppercase tracking-wider font-bold">
                            Gesetzliches Formular
                        </div>
                        <button 
                            type="button" 
                            @click="navigator.clipboard.writeText($refs.formText.innerText); copied = true; setTimeout(() => copied = false, 2500)"
                            class="inline-flex items-center gap-1.5 text-xs font-mono py-1.5 px-4 rounded-xl border border-gold bg-gold hover:bg-gold-light text-espresso-950 transition-all cursor-pointer font-bold shadow-sm"
                        >
                            <i data-lucide="repeat" class="w-3.5 h-3.5"></i>
                            <span x-text="copied ? 'In die Zwischenablage kopiert!' : 'Text kopieren'">Text kopieren</span>
                        </button>
                    </div>

                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-2">
                        5. Muster-Widerrufsformular
                    </h2>
                    <p class="text-xs sm:text-sm text-black dark:text-ivory-300 font-normal mb-4">
                        (Wenn Sie den Vertrag widerrufen wollen, dann füllen Sie bitte dieses Formular aus und senden Sie es an uns zurück.)
                    </p>

                    <!-- Rich Form Styling -->
                    <div 
                        x-ref="formText"
                        class="p-6 rounded-2xl bg-gradient-to-br from-[#2D050B] via-[#3A060D] to-[#2D050B] text-white border border-[#70101D] font-mono text-xs sm:text-sm leading-relaxed space-y-2.5 select-all shadow-md"
                    >
                        <p class="font-bold text-gold">An:</p>
                        <p class="pl-2 text-ivory-100">Maison MEHAAJ Retourenzentrum<br>Maximilianstraße 35, 80539 München, Deutschland<br>E-Mail: concierge@mehaaj.com</p>
                        <p class="pt-2 text-gold">Hiermit widerrufe(n) ich/wir (*) den von mir/uns (*) abgeschlossenen Vertrag über den Kauf der folgenden Waren (*):</p>
                        <p class="pl-2 text-ivory-300 font-normal">[Artikelbezeichnung / Produktname / Bestellnummer]</p>
                        <p class="pt-1 text-gold">Bestellt am (*) / erhalten am (*):</p>
                        <p class="pl-2 text-ivory-300 font-normal">[Datum]</p>
                        <p class="pt-1 text-gold">Name des/der Verbraucher(s):</p>
                        <p class="pl-2 text-ivory-300 font-normal">[Ihr vollständiger Name]</p>
                        <p class="pt-1 text-gold">Anschrift des/der Verbraucher(s):</p>
                        <p class="pl-2 text-ivory-300 font-normal">[Straße, Hausnummer, PLZ, Ort, Land]</p>
                        <p class="pt-2 text-ivory-100">Unterschrift des/der Verbraucher(s) (nur bei Mitteilung auf Papier): ___________________</p>
                        <p class="pt-1 text-ivory-200">Datum: [Aktuelles Datum]</p>
                        <p class="text-xs text-gold-400 pt-2 font-normal border-t border-white/10">(*) Unzutreffendes streichen.</p>
                    </div>
                </article>

            </main>

        </div>
    </div>

</div>
@endsection
