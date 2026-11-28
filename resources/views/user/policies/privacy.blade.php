@extends('user.layouts.app')

@section('title', 'Datenschutzerklärung (DSGVO / GDPR) | Maison MEHAAJ Germany')
@section('meta_description', 'Informationen zur Verarbeitung Ihrer personenbezogenen Daten gemäß Art. 13 und 14 DSGVO bei Maison MEHAAJ. Maximale Datensicherheit und europäische Privatsphäre.')
@section('meta_keywords', 'datenschutz mehaaj, dsgvo lederwaren, gdpr germany, datensicherheit online shop, datenschutzerklärung deutschland')
@section('canonical', route('policy.privacy'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "@id": "{{ route('policy.privacy') }}/#breadcrumb",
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
            "name": "Datenschutz (DSGVO)",
            "item": "{{ route('policy.privacy') }}"
        }
    ]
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
                        <span>Maison MEHAAJ • DSGVO & GDPR KONFORM</span>
                    </div>

                    <!-- Editorial Headline with Gold Accent -->
                    <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-white leading-tight">
                        Datenschutz & <span class="italic font-serif text-gold">Privatsphäre</span>
                    </h1>

                    <p class="text-sm sm:text-base text-ivory-200/95 mt-3 font-normal leading-relaxed">
                        Transparente und lückenlose Information über die Verarbeitung Ihrer personenbezogenen Daten gemäß der EU-Datenschutz-Grundverordnung (Art. 13 & 14 DSGVO).
                    </p>
                </div>

                <!-- Minimalist Badges -->
                <div class="flex flex-wrap lg:flex-col items-start lg:items-end gap-2.5 text-xs font-mono">
                    <span class="px-3.5 py-1.5 rounded-full bg-black/40 border border-gold/30 text-gold-300 shadow-sm backdrop-blur-xs flex items-center gap-2">
                        <i data-lucide="lock" class="w-4 h-4 text-gold"></i>
                        <span>256-Bit SSL/TLS Verschlüsselung</span>
                    </span>
                    <span class="px-3.5 py-1.5 rounded-full bg-black/40 border border-gold/30 text-gold-300 shadow-sm backdrop-blur-xs flex items-center gap-2">
                        <i data-lucide="shield-check" class="w-4 h-4 text-gold"></i>
                        <span>Serverstandort: Frankfurt, DE (ISO 27001)</span>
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
                            <i data-lucide="shield" class="w-4 h-4 text-crimson-700 dark:text-gold"></i>
                            <span>DSGVO Abschnitte</span>
                        </div>
                        <nav class="space-y-1.5 text-sm font-medium">
                            <a href="#ueberblick" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                1. Datenschutz auf einen Blick
                            </a>
                            <a href="#verantwortlicher" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                2. Verantwortliche Stelle
                            </a>
                            <a href="#hosting" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                3. Hosting & SSL-Sicherheit
                            </a>
                            <a href="#datenerfassung" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                4. Datenerfassung auf der Website
                            </a>
                            <a href="#zahlung" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                5. Sichere Zahlungsdienste
                            </a>
                            <a href="#rechte" class="block px-3 py-2 rounded-xl text-black dark:text-ivory-200 hover:bg-crimson-800 hover:text-white transition-all">
                                6. Betroffenenrechte (Art. 15–21)
                            </a>
                        </nav>
                    </div>

                    <!-- Privacy Commitment Card in Deep Maroon Gradient -->
                    <div class="p-6 rounded-2xl bg-gradient-to-br from-[#240307] via-[#3A060D] to-[#160205] text-white border-2 border-gold/40 shadow-md">
                        <div class="w-10 h-10 rounded-xl bg-white/10 text-gold flex items-center justify-center mb-3 border border-gold/30">
                            <i data-lucide="lock" class="w-5 h-5"></i>
                        </div>
                        <h4 class="font-serif text-base font-bold text-white mb-1.5">Datenschutz-Team</h4>
                        <p class="text-xs text-ivory-200/90 leading-relaxed font-normal mb-3.5">
                            Für Auskunftsersuchen, Datenlöschungen oder Widerrufe steht Ihnen unser Datenschutzteam direkt zur Verfügung:
                        </p>
                        <a href="mailto:privacy@mehaaj.com" class="inline-flex items-center gap-2 text-xs font-mono font-bold text-gold hover:text-gold-light hover:underline">
                            <i data-lucide="mail" class="w-3.5 h-3.5"></i>
                            <span>privacy@mehaaj.com</span>
                        </a>
                    </div>

                </div>
            </aside>

            <!-- Legal Content Articles -->
            <main class="lg:col-span-8 space-y-7">

                <!-- 1. Überblick -->
                <article id="ueberblick" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1E0308] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-sm reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-crimson-100 text-crimson-900 border border-crimson-300 dark:bg-crimson-950/60 dark:text-gold dark:border-crimson-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Art. 13 DSGVO
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        1. Datenschutz auf einen Blick
                    </h2>
                    
                    <div class="space-y-4 text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 font-normal">
                        <p>
                            Die folgenden Hinweise geben einen einfachen und verständlichen Überblick darüber, was mit Ihren personenbezogenen Daten passiert, wenn Sie unsere Website besuchen. Personenbezogene Daten sind alle Daten, mit denen Sie persönlich identifiziert werden können.
                        </p>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                            <div class="p-5 rounded-xl bg-crimson-50/60 dark:bg-[#1E0308] border border-crimson-200 dark:border-crimson-900/40">
                                <div class="w-7 h-7 rounded-lg bg-crimson-700 text-white flex items-center justify-center mb-2">
                                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                                </div>
                                <span class="font-serif font-bold text-base text-crimson-900 dark:text-gold block mb-1.5">Wer ist verantwortlich?</span>
                                <p class="text-xs sm:text-sm text-black dark:text-ivory-300 leading-relaxed font-normal">
                                    Die Datenverarbeitung auf dieser Website erfolgt durch den Websitebetreiber Maison MEHAAJ. Die Kontaktdaten finden Sie im Impressum sowie im folgenden Abschnitt.
                                </p>
                            </div>
                            <div class="p-5 rounded-xl bg-amber-50/60 dark:bg-[#1E0308] border border-amber-200 dark:border-amber-900/40">
                                <div class="w-7 h-7 rounded-lg bg-amber-700 text-white flex items-center justify-center mb-2">
                                    <i data-lucide="package-check" class="w-4 h-4"></i>
                                </div>
                                <span class="font-serif font-bold text-base text-amber-950 dark:text-gold block mb-1.5">Wie erfassen wir Daten?</span>
                                <p class="text-xs sm:text-sm text-black dark:text-ivory-300 leading-relaxed font-normal">
                                    Daten werden erhoben, wenn Sie uns diese mitteilen (z. B. bei einer Bestellung oder im Kontaktformular), sowie automatisch durch IT-Systeme (technische Logfiles).
                                </p>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- 2. Verantwortlicher (Featured Card) -->
                <article id="verantwortlicher" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1E0308] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-sm reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-blue-100 text-blue-950 border border-blue-300 dark:bg-blue-950/40 dark:text-blue-300 dark:border-blue-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Verantwortliche Stelle
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        2. Verantwortliche Stelle im Sinne der DSGVO
                    </h2>
                    
                    <div class="p-6 rounded-2xl bg-gradient-to-br from-[#2D050B] via-[#4A0714] to-[#2D050B] text-white border border-[#70101D] shadow-md space-y-1.5 font-sans">
                        <div class="flex items-center justify-between">
                            <p class="font-serif font-bold text-lg text-gold">Maison MEHAAJ GmbH i.G.</p>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/10 text-gold-300 text-[10px] font-mono border border-gold/30">DATENSCHUTZ EUROPE</span>
                        </div>
                        <p class="text-ivory-100 font-medium text-sm">Maximilianstraße 35 • 80539 München, Deutschland</p>
                        <p class="text-gold-300 font-mono text-sm pt-1">E-Mail: <a href="mailto:privacy@mehaaj.com" class="underline font-bold text-white hover:text-gold">privacy@mehaaj.com</a></p>
                        <p class="text-ivory-200/90 font-mono text-xs">WhatsApp Concierge: +49 30 8965 2410</p>
                    </div>
                </article>

                <!-- 3. Hosting & SSL (Featured Maroon Security Box) -->
                <article id="hosting" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1E0308] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-sm reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-emerald-100 text-emerald-950 border border-emerald-300 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Infrastruktur & Sicherheit
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        3. Hosting und SSL-/TLS-Verschlüsselung
                    </h2>
                    
                    <div class="space-y-4 text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 font-normal">
                        <p>
                            Unsere Server stehen in nach ISO 27001 zertifizierten europäischen Rechenzentren in Frankfurt am Main, Deutschland. Wir verarbeiten personenbezogene Daten ausschließlich auf Rechtsgrundlage des Art. 6 Abs. 1 lit. f DSGVO (berechtigtes Interesse an einer technisch fehlerfreien Bereitstellung unseres Online-Angebots).
                        </p>
                        
                        <div class="p-6 rounded-2xl bg-gradient-to-br from-[#2D050B] via-[#4A0714] to-[#2D050B] text-white border border-[#70101D] shadow-md space-y-2">
                            <div class="flex items-center gap-2 font-bold text-gold text-base">
                                <i data-lucide="lock" class="w-5 h-5 text-gold"></i>
                                <span>End-to-End 256-Bit SSL/TLS-Verschlüsselung aktiv</span>
                            </div>
                            <p class="text-ivory-100 text-xs sm:text-sm font-normal leading-relaxed">
                                Diese Website nutzt aus Sicherheitsgründen und zum Schutz vertraulicher Inhalte eine lückenlose 256-Bit SSL/TLS-Verschlüsselung. Dritte können von Ihnen eingegebene Daten (Zahlungsinformationen, Adressen) nicht mitlesen.
                            </p>
                        </div>
                    </div>
                </article>

                <!-- 4. Datenerfassung -->
                <article id="datenerfassung" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1E0308] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-xs reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-purple-100 text-purple-950 border border-purple-300 dark:bg-purple-950/40 dark:text-purple-300 dark:border-purple-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Datenerhebung
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        4. Datenerfassung auf dieser Website
                    </h2>
                    
                    <div class="space-y-4 text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 font-normal">
                        <div class="p-4 rounded-xl bg-[#FAF8F5] dark:bg-[#140105] border-l-4 border-l-crimson-700 border border-black/10 dark:border-white/10">
                            <strong class="font-bold text-black dark:text-white block mb-1 text-base">Cookies & Lokale Speicherung:</strong>
                            Unsere Website verwendet technisch notwendige Cookies zur Gewährleistung der Warenkorbfunktion, der Session-Sicherheit und der Spracheinstellungen. Die Rechtsgrundlage hierfür ist § 25 Abs. 2 TDDDG i. V. m. Art. 6 Abs. 1 lit. f DSGVO.
                        </div>

                        <div class="p-4 rounded-xl bg-[#FAF8F5] dark:bg-[#140105] border-l-4 border-l-gold border border-black/10 dark:border-white/10">
                            <strong class="font-bold text-black dark:text-white block mb-1 text-base">Bestellabwicklung & Kundenkonto:</strong>
                            Wenn Sie in unserem Atelier bestellen, erfassen wir Name, Rechnungs- und Lieferadresse, E-Mail-Adresse und Telefonnummer. Diese Daten verarbeiten wir zur Vertragserfüllung gemäß Art. 6 Abs. 1 lit. b DSGVO. Die Daten werden zur Zustellung an geprüfte Versanddienstleister (DHL Express / UPS) übermittelt.
                        </div>
                    </div>
                </article>

                <!-- 5. Sichere Zahlungsdienste -->
                <article id="zahlung" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1E0308] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-xs reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-amber-100 text-amber-950 border border-amber-300 dark:bg-amber-950/40 dark:text-gold dark:border-amber-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Payment Gateways
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        5. Sichere Zahlungsabwicklung
                    </h2>
                    
                    <div class="space-y-4 text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 font-normal">
                        <p>
                            Wir binden Zahlungsdienste von zertifizierten Drittunternehmen ein. Bei der Bezahlung werden Ihre Zahlungsdaten direkt über die verschlüsselten Schnittstellen der jeweiligen Zahlungsdienstleister verarbeitet. Maison MEHAAJ speichert zu keinem Zeitpunkt vollständige Kreditkartennummern.
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                            <div class="p-3.5 rounded-xl bg-blue-50/70 dark:bg-white/5 border border-blue-200 dark:border-white/10">
                                <strong class="text-blue-900 dark:text-blue-300 block text-sm font-bold mb-1">Stripe</strong>
                                <span class="text-xs text-black/80 dark:text-ivory-300">Kreditkarten, Apple Pay, Google Pay via Stripe Dublin.</span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-sky-50/70 dark:bg-white/5 border border-sky-200 dark:border-white/10">
                                <strong class="text-sky-900 dark:text-sky-300 block text-sm font-bold mb-1">PayPal</strong>
                                <span class="text-xs text-black/80 dark:text-ivory-300">PayPal Express Checkout via PayPal Luxemburg.</span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-pink-50/70 dark:bg-white/5 border border-pink-200 dark:border-white/10">
                                <strong class="text-pink-900 dark:text-pink-300 block text-sm font-bold mb-1">Klarna</strong>
                                <span class="text-xs text-black/80 dark:text-ivory-300">Rechnungskauf & Sofortüberweisung via Klarna Schweden.</span>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- 6. Ihre Betroffenenrechte -->
                <article id="rechte" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#1E0308] border-t-4 border-t-crimson-800 border-x border-b border-black/10 dark:border-white/10 shadow-xs reveal">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-crimson-100 text-crimson-900 border border-crimson-300 dark:bg-crimson-950/60 dark:text-gold dark:border-crimson-800 text-xs font-mono uppercase tracking-wider mb-3.5 font-bold">
                        Betroffenenrechte
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-crimson-950 dark:text-white mb-4">
                        6. Ihre Rechte gemäß Art. 15–21 DSGVO
                    </h2>
                    
                    <div class="space-y-4 text-sm sm:text-base leading-relaxed text-black dark:text-ivory-200 font-normal">
                        <p>Sie haben im Rahmen der geltenden gesetzlichen Bestimmungen jederzeit das Recht auf:</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 pt-1">
                            <div class="p-4 rounded-xl bg-crimson-50/60 dark:bg-[#1E0308] border border-crimson-200 dark:border-crimson-900/40">
                                <strong class="font-bold text-crimson-950 dark:text-gold block text-sm mb-1">Auskunftsrecht (Art. 15 DSGVO)</strong>
                                <span class="text-xs sm:text-sm text-black dark:text-ivory-300">Unentgeltliche Auskunft über Herkunft, Empfänger und Zweck Ihrer gespeicherten Daten.</span>
                            </div>
                            <div class="p-4 rounded-xl bg-amber-50/60 dark:bg-[#1E0308] border border-amber-200 dark:border-amber-900/40">
                                <strong class="font-bold text-amber-950 dark:text-gold block text-sm mb-1">Berichtigung & Löschung (Art. 16, 17)</strong>
                                <span class="text-xs sm:text-sm text-black dark:text-ivory-300">Recht auf Berichtigung unrichtiger oder unverzügliche Löschung Ihrer Daten.</span>
                            </div>
                            <div class="p-4 rounded-xl bg-blue-50/60 dark:bg-[#151A20] border border-blue-200 dark:border-blue-900/40">
                                <strong class="font-bold text-blue-950 dark:text-blue-300 block text-sm mb-1">Datenübertragbarkeit (Art. 20)</strong>
                                <span class="text-xs sm:text-sm text-black dark:text-ivory-300">Aushändigung Ihrer Daten in einem gängigen, maschinenlesbaren Format.</span>
                            </div>
                            <div class="p-4 rounded-xl bg-emerald-50/60 dark:bg-[#142018] border border-emerald-200 dark:border-emerald-900/40">
                                <strong class="font-bold text-emerald-950 dark:text-emerald-300 block text-sm mb-1">Widerspruchsrecht (Art. 21)</strong>
                                <span class="text-xs sm:text-sm text-black dark:text-ivory-300">Jederzeitiges Widerspruchsrecht gegen Verarbeitungen auf Basis berechtigter Interessen.</span>
                            </div>
                        </div>
                        <div class="p-4 rounded-xl bg-stone-100 dark:bg-white/5 border border-stone-300 dark:border-white/10 text-xs sm:text-sm text-black dark:text-ivory-200 leading-relaxed mt-2">
                            <strong class="text-black dark:text-white">Beschwerderecht bei der Aufsichtsbehörde:</strong> Im Falle datenschutzrechtlicher Verstöße steht den Betroffenen ein Beschwerderecht bei einer zuständigen Aufsichtsbehörde zu (z. B. Bayerisches Landesamt für Datenschutzaufsicht - BayLDA, Promenade 18, 91522 Ansbach).
                        </div>
                    </div>
                </article>

            </main>

        </div>
    </div>

</div>
@endsection
