@extends('user.layouts.app')

@section('title', 'Zahlung, Versand & Zollfrei in der EU | Maison MEHAAJ Germany')
@section('meta_description', 'Versand- und Zahlungsbedingungen der Maison MEHAAJ. 100% zollfreie EU-Lieferung mit DHL Express, versichertem Versand aus Deutschland und flexiblen Zahlungsmethoden wie Klarna & PayPal.')
@section('meta_keywords', 'versand mehaaj, zollfrei eu, dhl express deutschland, klarna rechnung lederwaren, zahlungsmethoden online shop deutschland')
@section('canonical', route('policy.shipping'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "@id": "{{ route('policy.shipping') }}/#breadcrumb",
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
            "name": "Zahlung & Zollfrei in EU",
            "item": "{{ route('policy.shipping') }}"
        }
    ]
}
</script>
@endpush

@section('content')
<div class="bg-[#FBF8F3] dark:bg-[#120E0C] min-h-screen text-black dark:text-ivory">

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
                        <span>Maison MEHAAJ • DHL EXPRESS & ZOLLFREI</span>
                    </div>

                    <!-- Editorial Headline with Gold Accent -->
                    <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-white leading-tight">
                        Zahlung, Versand & <span class="italic font-serif text-gold">Zollfrei in EU</span>
                    </h1>

                    <p class="text-sm sm:text-base text-ivory-200/95 mt-3 font-normal leading-relaxed">
                        Schneller, voll versicherter Versand aus unseren deutschen Logistikhubs in München und Frankfurt. 100% zollfrei innerhalb der gesamten Europäischen Union.
                    </p>
                </div>

                <!-- Minimalist Badges -->
                <div class="flex flex-wrap lg:flex-col items-start lg:items-end gap-2.5 text-xs font-mono">
                    <span class="px-3.5 py-1.5 rounded-full bg-black/40 border border-gold/30 text-gold-300 shadow-sm backdrop-blur-xs flex items-center gap-2">
                        <i data-lucide="shield-check" class="w-4 h-4 text-gold"></i>
                        <span>100% Zollfrei im EU-Schengenraum</span>
                    </span>
                    <span class="px-3.5 py-1.5 rounded-full bg-black/40 border border-gold/30 text-gold-300 shadow-sm backdrop-blur-xs flex items-center gap-2">
                        <i data-lucide="truck" class="w-4 h-4 text-gold"></i>
                        <span>DHL Express mit Live-Tracking</span>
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
                            <i data-lucide="truck" class="w-4 h-4 text-crimson-700 dark:text-gold"></i>
                            <span>Versand & Zahlung</span>
                        </div>
                        <nav class="space-y-1.5 text-sm font-medium">
                            <a href="#zollfrei" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                1. 100% Zollfrei in der EU
                            </a>
                            <a href="#tabelle" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                2. Lieferzeiten & Versandkosten
                            </a>
                            <a href="#verpackung" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                3. Präsentationsbox & Schutz
                            </a>
                            <a href="#zahlungsmethoden" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                4. Akzeptierte Zahlungsmethoden
                            </a>
                            <a href="#tracking" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                5. Sendungsverfolgung & Concierge
                            </a>
                        </nav>
                    </div>

                    <!-- Live Tracking Quick Link Card in Deep Maroon Gradient -->
                    <div class="p-6 rounded-2xl bg-gradient-to-br from-[#240307] via-[#3A060D] to-[#160205] text-white border-2 border-gold/40 shadow-md">
                        <div class="w-10 h-10 rounded-xl bg-white/10 text-gold flex items-center justify-center mb-3 border border-gold/30">
                            <i data-lucide="package" class="w-5 h-5"></i>
                        </div>
                        <h4 class="font-serif text-base font-bold text-white mb-1.5">Haben Sie bereits bestellt?</h4>
                        <p class="text-xs text-ivory-200/90 leading-relaxed font-normal mb-3.5">
                            Verfolgen Sie Ihr Maison MEHAAJ Paket live in unserem öffentlichen Sendungs-Portal mit Ihrer Bestellnummer:
                        </p>
                        <a href="{{ route('track-order') }}" class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-gold hover:bg-gold-light text-espresso-950 text-xs font-serif font-bold uppercase tracking-wider transition-colors shadow-xs">
                            <i data-lucide="compass" class="w-3.5 h-3.5"></i>
                            <span>Sendung jetzt verfolgen</span>
                        </a>
                    </div>

                </div>
            </aside>

            <!-- Legal Content Articles -->
            <main class="lg:col-span-8 space-y-7">

                <!-- 1. 100% Zollfrei in der EU (Featured Box) -->
                <article id="zollfrei" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1A1412] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-sm reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-emerald-100 text-emerald-950 border border-emerald-300 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        EU-Binnenmarkt & Steuer
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        1. 100% Zollfrei & Keine Einfuhrabgaben in der EU
                    </h2>
                    
                    <div class="space-y-4 text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 font-normal">
                        <p>
                            Alle Bestellungen von Maison MEHAAJ werden direkt aus unserem zentralen deutschen Versandzentrum in <strong class="font-bold text-black dark:text-white">Frankfurt am Main und München</strong> verschickt. 
                        </p>
                        
                        <!-- Rich Maroon Highlight Card -->
                        <div class="p-6 rounded-2xl bg-gradient-to-br from-[#2D050B] via-[#4A0714] to-[#2D050B] text-white border border-[#70101D] shadow-md space-y-2">
                            <div class="flex items-center gap-2 font-serif font-bold text-gold text-lg">
                                <i data-lucide="badge-check" class="w-5 h-5 text-gold"></i>
                                <span>Garantierte Zollfreiheit für alle 27 EU-Mitgliedstaaten</span>
                            </div>
                            <p class="text-xs sm:text-sm text-ivory-100 leading-relaxed font-normal">
                                Innerhalb des Europäischen Binnenmarktes und des Schengen-Raums (Deutschland, Österreich, Frankreich, Italien, Spanien, Benelux, Skandinavien etc.) fallen keinerlei Zollabgaben, Importsteuern oder Bearbeitungsgebühren an. Alle auf mehaaj.com ausgewiesenen Preise enthalten bereits die gesetzliche Mehrwertsteuer (MwSt. inkl.).
                            </p>
                        </div>
                    </div>
                </article>

                <!-- 2. Lieferzeiten & Versandkosten Tabelle (With Colorful Badges) -->
                <article id="tabelle" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1A1412] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-sm reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-crimson-100 text-crimson-900 border border-crimson-300 dark:bg-crimson-950/60 dark:text-gold dark:border-crimson-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Versandkonditionen
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        2. Versandzeiten & Tarife im Überblick
                    </h2>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm font-sans">
                            <thead>
                                <tr class="border-b-2 border-crimson-800 text-crimson-900 dark:text-gold font-mono uppercase text-xs tracking-wider">
                                    <th class="py-3.5 px-3.5">Zielland</th>
                                    <th class="py-3.5 px-3.5">Logistikpartner</th>
                                    <th class="py-3.5 px-3.5">Regellaufzeit</th>
                                    <th class="py-3.5 px-3.5">Versandkosten</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/10 dark:divide-white/10 font-normal text-black dark:text-ivory-200 text-sm">
                                <tr class="hover:bg-crimson-50/40 dark:hover:bg-white/5 transition-colors">
                                    <td class="py-4 px-3.5 font-bold text-black dark:text-white flex items-center gap-2 text-base">
                                        <span class="text-lg">🇩🇪</span>
                                        <span>Deutschland</span>
                                    </td>
                                    <td class="py-4 px-3.5 font-mono text-xs font-bold text-crimson-800 dark:text-gold">DHL Express / GOGREEN</td>
                                    <td class="py-4 px-3.5 font-medium">1 – 2 Werktage</td>
                                    <td class="py-4 px-3.5 font-bold text-crimson-800 dark:text-gold text-base">
                                        Kostenfrei ab 50 € 
                                        <span class="text-xs font-normal text-black/60 dark:text-ivory-400 block">(sonst 4,90 €)</span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-crimson-50/40 dark:hover:bg-white/5 transition-colors">
                                    <td class="py-4 px-3.5 font-bold text-black dark:text-white flex items-center gap-2 text-base">
                                        <span class="text-lg">🇦🇹</span>
                                        <span>Österreich</span>
                                    </td>
                                    <td class="py-4 px-3.5 font-mono text-xs font-bold text-crimson-800 dark:text-gold">DHL Express Paket</td>
                                    <td class="py-4 px-3.5 font-medium">2 – 3 Werktage</td>
                                    <td class="py-4 px-3.5 font-bold text-crimson-800 dark:text-gold text-base">
                                        Kostenfrei ab 75 € 
                                        <span class="text-xs font-normal text-black/60 dark:text-ivory-400 block">(sonst 6,90 €)</span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-crimson-50/40 dark:hover:bg-white/5 transition-colors">
                                    <td class="py-4 px-3.5 font-bold text-black dark:text-white flex items-center gap-2 text-base">
                                        <span class="text-lg">🇪🇺</span>
                                        <span>Europäische Union (Rest)</span>
                                    </td>
                                    <td class="py-4 px-3.5 font-mono text-xs font-bold text-crimson-800 dark:text-gold">DHL Express / UPS</td>
                                    <td class="py-4 px-3.5 font-medium">2 – 4 Werktage</td>
                                    <td class="py-4 px-3.5 font-bold text-crimson-800 dark:text-gold text-base">
                                        Kostenfrei ab 100 € 
                                        <span class="text-xs font-normal text-black/60 dark:text-ivory-400 block">(sonst 9,90 €)</span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-crimson-50/40 dark:hover:bg-white/5 transition-colors">
                                    <td class="py-4 px-3.5 font-bold text-black dark:text-white flex items-center gap-2 text-base">
                                        <span class="text-lg">🇨🇭</span>
                                        <span>Schweiz & Liechtenstein</span>
                                    </td>
                                    <td class="py-4 px-3.5 font-mono text-xs font-bold text-crimson-800 dark:text-gold">Swiss Post / DHL Express</td>
                                    <td class="py-4 px-3.5 font-medium">3 – 5 Werktage</td>
                                    <td class="py-4 px-3.5 font-bold text-crimson-800 dark:text-gold text-base">
                                        14,90 € 
                                        <span class="text-xs font-normal text-black/60 dark:text-ivory-400 block">(vorab zoll-deklariert)</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </article>

                <!-- 3. Präsentationsbox & Verpackung (Rich Maroon Callout Box) -->
                <article id="verpackung" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1A1412] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-sm reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-amber-100 text-amber-950 border border-amber-300 dark:bg-amber-950/40 dark:text-gold dark:border-amber-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Luxus-Unboxing
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        3. Exklusive Gold-Präsentationsbox inklusive
                    </h2>
                    
                    <div class="space-y-4 text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 font-normal">
                        <p>
                            Jedes Meisterstück der Maison MEHAAJ verlässt unser deutsches Atelier in unserer stabilen, schwarz-gold geprägten Keepsake-Präsentationsbox, geschützt durch ein atmungsaktives Baumwoll-Staubvlies und eine versiegelte Authentizitätskarte.
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                            <div class="p-5 rounded-xl bg-amber-50/70 dark:bg-[#1E1A14] border border-amber-300 dark:border-amber-900/40 flex items-start gap-3.5">
                                <i data-lucide="gift" class="w-6 h-6 text-amber-700 dark:text-gold flex-shrink-0 mt-0.5"></i>
                                <div>
                                    <strong class="font-bold text-black dark:text-white block text-base mb-1">Verschenkfertig geliefert</strong>
                                    <span class="text-xs sm:text-sm text-black dark:text-ivory-300">Ideal als edles Präsent ohne zusätzliche Geschenkverpackung.</span>
                                </div>
                            </div>
                            <div class="p-5 rounded-xl bg-emerald-50/70 dark:bg-[#142018] border border-emerald-300 dark:border-emerald-900/40 flex items-start gap-3.5">
                                <i data-lucide="shield-check" class="w-6 h-6 text-emerald-700 dark:text-emerald-400 flex-shrink-0 mt-0.5"></i>
                                <div>
                                    <strong class="font-bold text-black dark:text-white block text-base mb-1">100% Transportsicher</strong>
                                    <span class="text-xs sm:text-sm text-black dark:text-ivory-300">Verstärkter Karton schützt Kanten und Vollrindleder vor Druck.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- 4. Akzeptierte Zahlungsmethoden (Colorful Cards) -->
                <article id="zahlungsmethoden" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1A1412] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-sm reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-blue-100 text-blue-950 border border-blue-300 dark:bg-blue-950/40 dark:text-blue-300 dark:border-blue-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Payment Excellence
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        4. Sichere Europäische Zahlungsmethoden
                    </h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm leading-relaxed">
                        <div class="p-5 rounded-xl bg-blue-50/60 dark:bg-[#151A20] border border-blue-200 dark:border-blue-900/40">
                            <strong class="font-serif text-base font-bold text-blue-950 dark:text-blue-300 block mb-1">💳 Kredit- & Debitkarten</strong>
                            <p class="text-xs sm:text-sm text-black dark:text-ivory-300 font-normal">
                                Visa, Mastercard, American Express und Maestro. Abgesichert über 3D-Secure 2.0 und 256-Bit SSL-Verschlüsselung.
                            </p>
                        </div>

                        <div class="p-5 rounded-xl bg-sky-50/60 dark:bg-[#131A20] border border-sky-200 dark:border-sky-900/40">
                            <strong class="font-serif text-base font-bold text-sky-950 dark:text-sky-300 block mb-1">🅿️ PayPal Express</strong>
                            <p class="text-xs sm:text-sm text-black dark:text-ivory-300 font-normal">
                                Schneller 1-Klick-Checkout mit voller Absicherung durch den PayPal-Käuferschutz.
                            </p>
                        </div>

                        <div class="p-5 rounded-xl bg-pink-50/60 dark:bg-[#201518] border border-pink-200 dark:border-pink-900/40">
                            <strong class="font-serif text-base font-bold text-pink-950 dark:text-pink-300 block mb-1">⚡ Klarna Rechnung & Sofort</strong>
                            <p class="text-xs sm:text-sm text-black dark:text-ivory-300 font-normal">
                                Erst die Ware prüfen, dann binnen 30 Tagen bezahlen oder direkt per Klarna Sofortüberweisung bezahlen.
                            </p>
                        </div>

                        <div class="p-5 rounded-xl bg-stone-100 dark:bg-white/5 border border-stone-300 dark:border-white/10">
                            <strong class="font-serif text-base font-bold text-black dark:text-white block mb-1">🍎 Apple Pay & Google Pay</strong>
                            <p class="text-xs sm:text-sm text-black dark:text-ivory-300 font-normal">
                                Nahtloser mobiler Bezahlvorgang über Touch ID oder Face ID mit hinterlegter Bankkarte.
                            </p>
                        </div>
                    </div>
                </article>

                <!-- 5. Sendungsverfolgung & Concierge -->
                <article id="tracking" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1A1412] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-xs reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-purple-100 text-purple-950 border border-purple-300 dark:bg-purple-950/40 dark:text-purple-300 dark:border-purple-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Echtzeit-Tracking
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-3">
                        5. DHL Live-Tracking & WhatsApp Support
                    </h2>
                    <p class="text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 font-normal mb-3.5">
                        Unmittelbar nach der Übergabe an DHL Express erhalten Sie Ihre Sendungsnummer per E-Mail und SMS. Sie können den Zustelltag flexibel anpassen, einen Wunschnachbarn benennen oder die Abholung an einer Packstation veranlassen.
                    </p>
                    <div class="p-4 rounded-xl bg-crimson-50/60 dark:bg-[#1E1513] border border-crimson-200 dark:border-crimson-900/40 text-xs sm:text-sm text-black dark:text-ivory-200 font-normal">
                        Fragen zum Zustellstatus? Kontaktieren Sie unseren Concierge direkt auf WhatsApp unter <a href="https://wa.me/493089652410" class="text-crimson-700 dark:text-gold font-bold font-mono underline">+49 30 8965 2410</a> unter Angabe Ihrer Bestellnummer.
                    </div>
                </article>

            </main>

        </div>
    </div>

</div>
@endsection
