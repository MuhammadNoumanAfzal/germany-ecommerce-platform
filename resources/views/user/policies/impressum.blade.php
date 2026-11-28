@extends('user.layouts.app')

@section('title', 'Impressum & Anbieterkennzeichnung (§ 5 DDG) | Maison MEHAAJ Germany')
@section('meta_description', 'Gesetzliche Anbieterkennzeichnung der Maison MEHAAJ gemäß § 5 DDG und § 18 MStV. Rechtliche Transparenz und Europäische Unternehmensangaben.')
@section('meta_keywords', 'impressum mehaaj, § 5 ddg, anbieterkennzeichnung, maison mehaaj deutschland, rechtliche hinweise lederwaren')
@section('canonical', route('policy.impressum'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "@id": "{{ route('policy.impressum') }}/#breadcrumb",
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
            "name": "Impressum (§ 5 DDG)",
            "item": "{{ route('policy.impressum') }}"
        }
    ]
}
</script>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "Maison MEHAAJ",
    "url": "{{ url('/') }}",
    "logo": "{{ asset('images/logo.png') }}",
    "email": "concierge@mehaaj.com",
    "telephone": "+49 30 8965 2410",
    "address": {
        "@type": "PostalAddress",
        "addressLocality": "München",
        "addressRegion": "Bayern",
        "addressCountry": "DE"
    }
}
</script>
@endpush

@section('content')
<div class="bg-[#FBF8F3] dark:bg-[#120104] min-h-screen text-black dark:text-ivory">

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
                        <span>Maison MEHAAJ • § 5 DDG & § 18 MStV</span>
                    </div>

                    <!-- Editorial Headline with Gold Accent -->
                    <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-white leading-tight">
                        Impressum & <span class="italic font-serif text-gold">Anbieter</span>
                    </h1>

                    <p class="text-sm sm:text-base text-ivory-200/95 mt-3 font-normal leading-relaxed">
                        Gesetzlich vorgeschriebene Unternehmens- und Transparenzangaben für die Bundesrepublik Deutschland und den europäischen Binnenmarkt.
                    </p>
                </div>

                <!-- Minimalist Badges -->
                <div class="flex flex-wrap lg:flex-col items-start lg:items-end gap-2.5 text-xs font-mono">
                    <span class="px-3.5 py-1.5 rounded-full bg-black/40 border border-gold/30 text-gold-300 shadow-sm backdrop-blur-xs flex items-center gap-2">
                        <i data-lucide="shield-check" class="w-4 h-4 text-gold"></i>
                        <span>Amtsgericht München • HRB 284910</span>
                    </span>
                    <span class="px-3.5 py-1.5 rounded-full bg-black/40 border border-gold/30 text-gold-300 shadow-sm backdrop-blur-xs flex items-center gap-2">
                        <i data-lucide="award" class="w-4 h-4 text-gold"></i>
                        <span>USt-IdNr.: DE 364 892 105</span>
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
                    
                    <div class="p-5 rounded-2xl bg-white dark:bg-[#1E0308] border-2 border-crimson-800/15 dark:border-white/10 shadow-sm">
                        <div class="flex items-center gap-2 text-xs font-mono uppercase tracking-wider text-crimson-800 dark:text-gold mb-3 font-bold pb-2 border-b border-crimson-100 dark:border-white/10">
                            <i data-lucide="compass" class="w-4 h-4 text-crimson-700 dark:text-gold"></i>
                            <span>Inhaltsübersicht</span>
                        </div>
                        <nav class="space-y-1.5 text-sm font-medium">
                            <a href="#anbieter" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                1. Angaben gemäß § 5 DDG
                            </a>
                            <a href="#kontakt" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                2. Kontakt & Concierge
                            </a>
                            <a href="#register" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                3. Register & USt-IdNr.
                            </a>
                            <a href="#redaktion" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                4. Verantwortlich (§ 18 MStV)
                            </a>
                            <a href="#streitschlichtung" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                5. EU-Streitschlichtung (ODR)
                            </a>
                            <a href="#haftung" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                6. Haftung für Inhalte & Links
                            </a>
                        </nav>
                    </div>

                    <!-- Concierge Quick Contact Card in Deep Maroon Gradient -->
                    <div class="p-6 rounded-2xl bg-gradient-to-br from-[#240307] via-[#3A060D] to-[#160205] text-white border-2 border-gold/40 shadow-md">
                        <div class="w-10 h-10 rounded-xl bg-white/10 text-gold flex items-center justify-center mb-3 border border-gold/30">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                        </div>
                        <h4 class="font-serif text-base font-bold text-white mb-1.5">Direkter Rechts- & Kundendienst</h4>
                        <p class="text-xs text-ivory-200/90 leading-relaxed font-normal mb-3.5">
                            Für behördliche Anfragen oder Atelier-Support erreichen Sie unsere Rechtsabteilung unmittelbar:
                        </p>
                        <a href="mailto:concierge@mehaaj.com" class="inline-flex items-center gap-2 text-xs font-mono font-bold text-gold hover:text-gold-light hover:underline">
                            <i data-lucide="mail" class="w-3.5 h-3.5"></i>
                            <span>concierge@mehaaj.com</span>
                        </a>
                        <div class="mt-2 text-xs font-mono text-ivory-300">
                            WhatsApp: +49 30 8965 2410
                        </div>
                    </div>

                </div>
            </aside>

            <!-- Legal Content Articles -->
            <main class="lg:col-span-8 space-y-7">

                <!-- 1. Angaben gemäß § 5 DDG (Rich Maroon Featured Box) -->
                <article id="anbieter" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1E0308] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-sm reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-crimson-100 text-crimson-900 border border-crimson-300 dark:bg-crimson-950/60 dark:text-gold dark:border-crimson-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Rechtliche Kennzeichnung
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        1. Angaben gemäß § 5 DDG (Digitale-Dienste-Gesetz)
                    </h2>
                    
                    <!-- Highlighted Maroon Feature Box -->
                    <div class="p-6 rounded-2xl bg-gradient-to-br from-[#2D050B] via-[#4A0714] to-[#2D050B] text-white border border-[#70101D] shadow-md mb-5 space-y-2 font-sans">
                        <div class="flex items-center justify-between">
                            <p class="font-serif font-bold text-xl text-gold">Maison MEHAAJ GmbH i.G.</p>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/10 text-gold-300 text-[10px] font-mono border border-gold/30">ATELIER DEUTSCHLAND</span>
                        </div>
                        <p class="text-ivory-100 font-medium text-sm">Europäische Manufaktur & Luxus-Lederwaren</p>
                        <p class="text-ivory-200/90 text-sm">Maximilianstraße 35 • 80539 München, Deutschland</p>
                        <p class="text-gold-300 font-mono text-xs pt-1 border-t border-white/15">Europäischer Logistikhub: Frankfurt am Main, Deutschland</p>
                    </div>

                    <div class="text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 space-y-3 font-normal">
                        <p>
                            <strong class="font-bold text-black dark:text-white">Vertreten durch die Geschäftsführung:</strong><br>
                            Maison MEHAAJ Executive Board • Atelier Direction Europe
                        </p>
                    </div>
                </article>

                <!-- 2. Kontakt & Concierge -->
                <article id="kontakt" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1E0308] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-sm reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-amber-100 text-amber-950 border border-amber-300 dark:bg-amber-950/40 dark:text-gold dark:border-amber-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Kommunikation
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        2. Kontaktmöglichkeiten
                    </h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="p-5 rounded-xl bg-crimson-50/60 dark:bg-[#1E0308] border border-crimson-200 dark:border-crimson-900/40">
                            <div class="w-8 h-8 rounded-lg bg-crimson-700 text-white flex items-center justify-center mb-2">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <span class="text-xs uppercase font-mono text-crimson-900 dark:text-gold block mb-1 font-bold">E-Mail Concierge</span>
                            <a href="mailto:concierge@mehaaj.com" class="font-mono text-crimson-700 dark:text-gold font-bold text-base hover:underline">
                                concierge@mehaaj.com
                            </a>
                            <p class="text-xs text-black/80 dark:text-ivory-300 mt-1.5 font-normal">Reaktionszeit unter 4 Arbeitsstunden</p>
                        </div>

                        <div class="p-5 rounded-xl bg-emerald-50/60 dark:bg-[#142018] border border-emerald-200 dark:border-emerald-900/40">
                            <div class="w-8 h-8 rounded-lg bg-emerald-700 text-white flex items-center justify-center mb-2">
                                <i data-lucide="message-circle" class="w-4 h-4"></i>
                            </div>
                            <span class="text-xs uppercase font-mono text-emerald-900 dark:text-emerald-400 block mb-1 font-bold">WhatsApp Atelier</span>
                            <a href="https://wa.me/493089652410" target="_blank" rel="noopener" class="font-mono text-emerald-800 dark:text-emerald-300 font-bold text-base hover:underline">
                                +49 30 8965 2410
                            </a>
                            <p class="text-xs text-black/80 dark:text-ivory-300 mt-1.5 font-normal">Montag – Samstag: 09:00 – 19:00 CET</p>
                        </div>
                    </div>
                </article>

                <!-- 3. Register & Umsatzsteuer-ID -->
                <article id="register" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1E0308] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-sm reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-blue-100 text-blue-950 border border-blue-300 dark:bg-blue-950/40 dark:text-blue-300 dark:border-blue-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Handelsregister & Fiskal
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        3. Registereintrag & Umsatzsteuer-Identifikationsnummer
                    </h2>
                    
                    <div class="space-y-4 text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 font-normal">
                        <div class="p-4 rounded-xl bg-[#FAF8F5] dark:bg-[#140105] border-l-4 border-l-crimson-700 border border-black/10 dark:border-white/10">
                            <strong class="font-bold text-black dark:text-white block mb-1 text-base">Registereintragung:</strong>
                            Eintragung im Handelsregister.<br>
                            Registergericht: Amtsgericht München / Frankfurt am Main<br>
                            Registernummer: <span class="font-mono font-bold text-crimson-800 dark:text-gold text-base">HRB 284910</span> (Zentralregister Bayern)
                        </div>

                        <div class="p-4 rounded-xl bg-[#FAF8F5] dark:bg-[#140105] border-l-4 border-l-gold border border-black/10 dark:border-white/10">
                            <strong class="font-bold text-black dark:text-white block mb-1 text-base">Umsatzsteuer-Identifikationsnummer (§ 27 a UStG):</strong>
                            USt-IdNr.: <span class="font-mono font-bold text-crimson-800 dark:text-gold text-lg">DE 364 892 105</span><br>
                            Wirtschafts-Identifikationsnummer gemäß § 139 c AO: DE-364892105-W
                        </div>
                    </div>
                </article>

                <!-- 4. Verantwortlich nach § 18 MStV -->
                <article id="redaktion" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1E0308] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-xs reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-purple-100 text-purple-950 border border-purple-300 dark:bg-purple-950/40 dark:text-purple-300 dark:border-purple-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Publikation
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-3">
                        4. Verantwortlich für den Inhalt nach § 18 Abs. 2 MStV
                    </h2>
                    <p class="text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 font-normal">
                        Maison MEHAAJ Editorial & Brand Governance<br>
                        Maximilianstraße 35, 80539 München, Deutschland<br>
                        E-Mail: <a href="mailto:press@mehaaj.com" class="text-crimson-800 dark:text-gold underline font-mono font-bold">press@mehaaj.com</a>
                    </p>
                </article>

                <!-- 5. EU-Streitschlichtung (ODR) -->
                <article id="streitschlichtung" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1E0308] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-xs reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-crimson-100 text-crimson-900 border border-crimson-300 dark:bg-crimson-950/60 dark:text-gold dark:border-crimson-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Verbraucherschutz
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-3">
                        5. EU-Streitschlichtung & Verbraucherbeilegung
                    </h2>
                    <div class="space-y-4 text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 font-normal">
                        <p>
                            Die Europäische Kommission stellt eine Plattform zur Online-Streitbeilegung (OS) bereit, die Sie unter folgendem Link finden:
                            <a href="https://ec.europa.eu/consumers/odr" target="_blank" rel="noopener" class="text-crimson-800 dark:text-gold font-mono font-bold underline block mt-1.5">
                                https://ec.europa.eu/consumers/odr
                            </a>
                        </p>
                        <div class="p-4 rounded-xl bg-amber-50/70 dark:bg-[#1E0308] border border-amber-300 dark:border-amber-900/40 text-sm leading-relaxed">
                            <strong class="font-bold text-amber-950 dark:text-gold block mb-1">Verbraucherstreitbeilegung / Universalschlichtungsstelle:</strong>
                            Wir sind nicht bereit oder verpflichtet, an Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle teilzunehmen. Als engagiertes europäisches Luxus-Atelier lösen wir jedes Anliegen im direkten und persönlichen Dialog über unseren persönlichen WhatsApp Concierge.
                        </div>
                    </div>
                </article>

                <!-- 6. Haftung für Inhalte & Links -->
                <article id="haftung" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1E0308] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-xs reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-stone-200 text-stone-900 border border-stone-400 dark:bg-white/10 dark:text-ivory-200 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Rechtshinweise
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-3">
                        6. Haftung für Inhalte und Urheberrecht
                    </h2>
                    <div class="space-y-4 text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 font-normal">
                        <p>
                            Als Diensteanbieter sind wir gemäß § 7 Abs. 1 DDG für eigene Inhalte auf diesen Seiten nach den allgemeinen Gesetzen verantwortlich. Nach §§ 8 bis 10 DDG sind wir als Diensteanbieter jedoch nicht verpflichtet, übermittelte oder gespeicherte fremde Informationen zu überwachen.
                        </p>
                        <p>
                            Die durch die Seitenbetreiber erstellten Inhalte und Werke auf diesen Seiten (Fotografien, Produktarchitektur, Manufakturtexte) unterliegen dem deutschen Urheberrecht. Die Vervielfältigung, Bearbeitung, Verbreitung und jede Art der Verwertung bedürfen der schriftlichen Zustimmung der Maison MEHAAJ.
                        </p>
                    </div>
                </article>

            </main>

        </div>
    </div>

</div>
@endsection
