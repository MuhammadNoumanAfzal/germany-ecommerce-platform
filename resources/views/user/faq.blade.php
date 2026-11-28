@extends('user.layouts.app')

@section('title', 'Häufig Gestellte Fragen (FAQ) & Atelier-Ratgeber | Maison MEHAAJ Germany')
@section('meta_description', 'Finden Sie verlässliche Antworten zu Größenberatung, DHL Express Versand in Deutschland & der EU, 100% Vollnarbenleder und unserer 30-Tage Rückgabegarantie.')
@section('meta_keywords', 'maison mehaaj faq, lederpflege anleitung, gürtel größe ermitteln, dhl express versand deutschland, rfid schutz geldbeutel')
@section('canonical', route('faq'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "FAQPage",
            "@id": "{{ route('faq') }}/#faq",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "Wie lange dauert der Versand mit DHL Express innerhalb Deutschlands und der EU?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Bestellungen vor 14:00 Uhr werden noch am selben Werktag aus unserem deutschen Distributionshub versendet. Die Zustellung innerhalb Deutschlands erfolgt in 1–2 Werktagen, nach Österreich und in die EU in 2–4 Werktagen. Jede Sendung wird lückenlos per DHL Express Tracking überwacht."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Welche sicheren Zahlungsmethoden stehen zur Verfügung?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Wir akzeptieren Kreditkarten (Visa, Mastercard, American Express via 3D-Secure), PayPal, Klarna (Rechnung & Sofortüberweisung), SEPA-Lastschrift sowie Vorkasse / Banküberweisung. Alle Transaktionen sind mit 256-Bit SSL nach europäischen Bankenstandards verschlüsselt."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Wie bestimme ich meine exakte Gürtelgröße?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Die bewährte Faustregel der europäischen Maßschneiderei: Wählen Sie Ihren Gürtel genau 2 Inches bzw. 5 cm größer als Ihre normale Bundweite (Hosengröße). Bei einer Bundweite von 34 (85 cm) wählen Sie Gürtelgröße 36 (90 cm). So schließt der Dorn perfekt im mittleren Loch."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Was zeichnet 100% zertifiziertes Vollnarbenleder aus?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Vollnarbenleder (Full-Grain) ist die edelste und widerstandsfähigste Schicht der Rinderhaut. Die natürliche Narbenstruktur bleibt ungeschliffen erhalten. Im Gegensatz zu Spalt- oder Kunstleder entwickelt es über Jahre eine unverwechselbare Patina und wird mit dem Tragen geschmeidiger."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Gilt die 30-Tage EU-Garantie und wie funktioniert die Rückgabe?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Ja. Sie genießen 30 Tage uneingeschränktes Rückgaberecht ab Zustellung. Sollte ein Meisterstück nicht Ihren Vorstellungen entsprechen oder die Größe nicht passen, nutzen Sie unser digitales Retourenportal für einen kostenfreien Umtausch oder eine Erstattung."
                    }
                }
            ]
        }
    ]
}
</script>
@endpush

@section('content')
<div 
    x-data="{
        searchQuery: '',
        activeCategory: 'all',
        openedIndex: 0,
        trouserSize: 34,
        get recommendedBeltSize() {
            return parseInt(this.trouserSize) + 2;
        },
        get recommendedCm() {
            return Math.round(this.recommendedBeltSize * 2.54);
        },
        faqs: [
            {
                id: 1,
                cat: 'shipping',
                catLabel: 'Versand & DHL Express',
                icon: 'truck',
                question: 'Wie schnell erfolgt der Versand und wie wird mein Paket zugestellt?',
                answer: 'Alle Bestellungen werden direkt aus unserem deutschen Distributionshub per DHL Express versendet. Bei Bestelleingang vor 14:00 Uhr CET übergeben wir Ihr Paket am selben Tag an DHL. Die Regellaufzeit beträgt 1–2 Werktage innerhalb Deutschlands und 2–4 Werktage nach Österreich, in die Schweiz und die gesamte Europäische Union. Sie erhalten sofort nach Warenausgang einen lückenlosen DHL Tracking-Link per E-Mail und SMS.',
                helpful: 48,
                rated: false
            },
            {
                id: 2,
                cat: 'shipping',
                catLabel: 'Versand & DHL Express',
                icon: 'package-check',
                question: 'Fallen für den DHL Express Versand Gebühren an?',
                answer: 'Für Bestellungen innerhalb Deutschlands und der Europäischen Union ist der DHL Express Standardversand ab 50 € Warenwert vollständig kostenlos. Für Bestellungen darunter berechnen wir eine faire Pauschale von 4,90 €. Sämtliche Einfuhrzölle und Steuern innerhalb des EU-Binnenmarktes sind bereits im Bruttopreis enthalten – es entstehen keinerlei versteckte Nebenkosten.',
                helpful: 35,
                rated: false
            },
            {
                id: 3,
                cat: 'payment',
                catLabel: 'Zahlung & Sicherheit',
                icon: 'credit-card',
                question: 'Welche Zahlungsmethoden werden im Atelier-Checkout akzeptiert?',
                answer: 'Sie können mit allen gängigen europäischen Zahlungsmitteln zahlen: Kreditkarte (Visa, Mastercard, American Express mit 3D-Secure 2.0), PayPal (mit vollem Käuferschutz), Klarna Pay Later (Kauf auf Rechnung innerhalb von 30 Tagen), Klarna Sofort, SEPA-Banklastschrift sowie Vorkasse per direkter Banküberweisung auf unser deutsches Geschäftskonto. Alle Daten werden über zertifizierte 256-Bit SSL-Leitungen übertragen.',
                helpful: 52,
                rated: false
            },
            {
                id: 4,
                cat: 'payment',
                catLabel: 'Zahlung & Sicherheit',
                icon: 'receipt',
                question: 'Erhalte ich eine ordnungsgemäße Rechnung mit ausgewiesener MwSt.?',
                answer: 'Selbstverständlich. Unmittelbar nach Abschluss Ihrer Bestellung wird Ihnen eine gesetzeskonforme PDF-Rechnung mit separat ausgewiesener deutscher Mehrwertsteuer (19% MwSt.) automatisiert an Ihre angegebene E-Mail-Adresse zugestellt. Für Firmenkunden innerhalb der EU (außerhalb DE) steht die Angabe der USt-IdNr. für innergemeinschaftliche Lieferungen zur Verfügung.',
                helpful: 29,
                rated: false
            },
            {
                id: 5,
                cat: 'leather',
                catLabel: 'Leder & Handwerkskunst',
                icon: 'shield-check',
                question: 'Was bedeutet DIN EN ISO zertifiziertes Vollnarbenleder?',
                answer: 'Maison MEHAAJ verarbeitet ausnahmslos 100% vollnarbiges Rinds- und Kalbsleder (Full-Grain Hide), zertifiziert nach europäischen Umwelt- und Gerbnormen (DIN EN ISO 14931). Vollnarbenleder ist die oberste, dichteste Schicht der Tierhaut und besitzt die höchste Reißfestigkeit. Es wird weder künstlich geschliffen noch mit Plastikbeschichtungen versehen. Kleine natürliche Hautmerkmale sind der unverkennbare Beweis authentischer Herkunft.',
                helpful: 64,
                rated: false
            },
            {
                id: 6,
                cat: 'leather',
                catLabel: 'Leder & Handwerkskunst',
                icon: 'sparkles',
                question: 'Wie pflege ich mein Maison MEHAAJ Meisterstück richtig?',
                answer: 'Echtes Vollnarbenleder ist ein atmungsaktives Naturprodukt. Vermeiden Sie langanhaltende direkte Hitzeeinwirkung (Heizkörper) und aggressive chemische Reinigungsmittel. Sollte das Leder feucht werden, tupfen Sie es sanft mit einem Baumwolltuch trocken und lassen es bei Raumtemperatur ruhen. Zur Erhaltung der Geschmeidigkeit empfehlen wir alle 6–12 Monate das sparsame Auftragen eines neutralen Bienenwachs-Lederbalsams.',
                helpful: 41,
                rated: false
            },
            {
                id: 7,
                cat: 'leather',
                catLabel: 'Leder & Handwerkskunst',
                icon: 'layers',
                question: 'Was ist die 8mm Pocket Architecture bei Geldbörsen?',
                answer: 'Unsere Slim-Wallets und Cardholder werden auf eine ultraflache Profilstärke von maximal 8mm kalibriert. Durch eine geschützte Kantenabschrägung (Edge-Beveling) und integriertes europäisches RFID-Abschirmvlies schützt die Geldbörse Ihre Bankkarten vor unbemerktem kontaktlosem Auslesen, ohne in der Brust- oder Anzughosentasche unästhetisch aufzutragen.',
                helpful: 58,
                rated: false
            },
            {
                id: 8,
                cat: 'sizing',
                catLabel: 'Größenberatung & Maße',
                icon: 'ruler',
                question: 'Wie ermittle ich meine exakte Gürtelgröße für die Wende-Gürtel?',
                answer: 'Die europäische Herrenmaß-Regel: Nehmen Sie Ihre gewohnte Bundweite in Zoll (Hosengröße) und addieren Sie 2 Zoll. Tragen Sie beispielsweise Größe 34 (entspricht 86 cm), wählen Sie Gürtelgröße 36 (91 cm). Das gemessene Maß reicht vom Schnallenansatz bis zum 3. (mittleren) Loch, sodass Sie jeweils 2 Löcher Spielraum in beide Richtungen haben.',
                helpful: 73,
                rated: false
            },
            {
                id: 9,
                cat: 'sizing',
                catLabel: 'Größenberatung & Maße',
                icon: 'refresh-cw',
                question: 'Kann der reversible 360°-Wendegürtel gekürzt werden?',
                answer: 'Ja. Unsere Reversible-Modelle verfügen über eine präzise gefertigte Schnellverschluss-Mechanik. Sie können die Schnalle mit einem leichten Handgriff entriegeln, das Lederband bei Bedarf mit einer scharfen Schere um wenige Zentimeter kürzen und wieder arretieren. Ein Besuch beim Schuster ist dafür nicht erforderlich.',
                helpful: 39,
                rated: false
            },
            {
                id: 10,
                cat: 'returns',
                catLabel: 'Rückgabe & EU-Garantie',
                icon: 'rotate-ccw',
                question: 'Wie funktioniert die 30-Tage EU-Garantie und der Umtausch?',
                answer: 'Sollte ein Artikel nicht zu 100% Ihren Erwartungen entsprechen, gewähren wir Ihnen ab Zustelldatum volle 30 Tage Bedenkzeit. Melden Sie Ihre Retoure unkompliziert per E-Mail an concierge@mehaaj.com oder über unser Retourenportal an. Sie erhalten ein vorfrankiertes DHL Rücksendeetikett. Nach Eingang und kurzer Qualitätsprüfung erstatten wir den vollen Kaufbetrag binnen 48 Stunden über Ihre ursprüngliche Zahlungsmethode.',
                helpful: 67,
                rated: false
            },
            {
                id: 11,
                cat: 'returns',
                catLabel: 'Rückgabe & EU-Garantie',
                icon: 'gift',
                question: 'Sind personalisierte Produkte mit Monogramm umtauschbar?',
                answer: 'Einzelstücke, die mit einer Heißfolien-Prägung oder Heißprägung Ihrer Initialen individualisiert wurden (Debossed Monogram), sind aufgrund der maßgeschneiderten Anfertigung vom regulären Widerruf ausgeschlossen (§ 312g Abs. 2 Nr. 1 BGB). Selbstverständlich gilt die gesetzliche Gewährleistung bei Material- oder Verarbeitungsfehlern uneingeschränkt.',
                helpful: 33,
                rated: false
            }
        ],
        categories: [
            { id: 'all', label: 'Alle Themen', icon: 'compass' },
            { id: 'shipping', label: 'Versand & DHL Express', icon: 'truck' },
            { id: 'payment', label: 'Zahlung & Sicherheit', icon: 'credit-card' },
            { id: 'leather', label: 'Leder & Handwerk', icon: 'shield-check' },
            { id: 'sizing', label: 'Größenberatung', icon: 'ruler' },
            { id: 'returns', label: '30-Tage Rückgabe', icon: 'rotate-ccw' }
        ],
        get filteredFaqs() {
            let list = this.faqs;
            if (this.activeCategory !== 'all') {
                list = list.filter(item => item.cat === this.activeCategory);
            }
            if (this.searchQuery.trim() !== '') {
                const q = this.searchQuery.toLowerCase().trim();
                list = list.filter(item => 
                    item.question.toLowerCase().includes(q) || 
                    item.answer.toLowerCase().includes(q) ||
                    item.catLabel.toLowerCase().includes(q)
                );
            }
            return list;
        },
        toggleFaq(index) {
            this.openedIndex = this.openedIndex === index ? null : index;
        },
        rateHelpful(faq) {
            if (!faq.rated) {
                faq.helpful++;
                faq.rated = true;
            }
        }
    }"
    class="min-h-screen bg-[#FAF8F5] dark:bg-[#120104] text-stone-900 dark:text-[#FAF7F2] transition-colors duration-300"
>

    <!-- ========================================================
         HERO SECTION: ATELIER KNOWLEDGE BASE & SEARCH
         ======================================================== -->
    <section class="relative pt-24 pb-16 sm:pt-28 sm:pb-20 lg:pt-32 lg:pb-24 bg-gradient-to-b from-[#160205] via-[#220308] to-[#140105] text-white border-b border-[#C5A16B]/30 overflow-hidden">
        <!-- Ambient Velvet Glows -->
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-[#8B0000]/25 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-[#C5A16B]/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_40%,rgba(197,161,107,0.12)_0,transparent_60%)] pointer-events-none"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            
            <!-- Hallmark Pill -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 dark:bg-[#C5A16B]/15 border border-[#C5A16B]/40 text-[#E5C287] text-[10.5px] uppercase tracking-[0.2em] font-mono font-bold mb-4 shadow-xs backdrop-blur-md">
                <span class="w-1.5 h-1.5 rounded-full bg-[#E5C287] animate-pulse"></span>
                <span>Atelier Assistance • German Standards</span>
            </div>

            <!-- Main Heading -->
            <h1 class="font-serif text-3xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-[#FAF7F2] mb-3 leading-tight">
                Häufig Gestellte Fragen
            </h1>
            
            <p class="text-xs sm:text-sm text-[#DECFBE] max-w-xl mx-auto font-light leading-relaxed mb-8">
                Präzise Antworten zu Maßtabellen, 100% Vollnarbenleder, DHL Express Sendungsverfolgung und unserer 30-Tage EU-Zufriedenheitsgarantie.
            </p>

            <!-- Interactive Live Search Bar -->
            <div class="max-w-xl mx-auto relative">
                <div class="relative flex items-center">
                    <i data-lucide="search" class="w-5 h-5 text-[#C5A16B] absolute left-4.5 pointer-events-none"></i>
                    <input 
                        type="search" 
                        x-model="searchQuery"
                        placeholder="Suchbegriff eingeben (z.B. Gürtelgröße, DHL Express, Vollnarbenleder)..."
                        class="w-full pl-12 pr-28 py-3.5 sm:py-4 bg-white/95 dark:bg-[#1A0206] border border-[#C5A16B]/40 focus:border-[#C5A16B] rounded-2xl text-xs sm:text-sm text-stone-900 dark:text-[#FAF7F2] placeholder-stone-500 dark:placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-[#C5A16B]/50 shadow-xl transition-all"
                    >
                    <div class="absolute right-2.5 flex items-center gap-1.5">
                        <button 
                            type="button" 
                            x-show="searchQuery.length > 0" 
                            @click="searchQuery = ''"
                            class="p-1.5 text-stone-400 hover:text-stone-700 dark:hover:text-white transition-colors"
                            aria-label="Suche löschen"
                        >
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                        <span class="px-2.5 py-1 rounded-lg bg-[#C5A16B]/20 text-[#E5C287] font-mono text-[10px] font-bold">
                            <span x-text="filteredFaqs.length"></span> Antworten
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- ========================================================
         MAIN CONTENT: CATEGORIES, ACCORDIONS & CALCULATOR
         ======================================================== -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 lg:py-16">
        
        <!-- Category Filter Pills -->
        <div class="flex items-center justify-center gap-2 sm:gap-2.5 flex-wrap mb-10 sm:mb-12">
            <template x-for="cat in categories" :key="cat.id">
                <button 
                    type="button"
                    @click="activeCategory = cat.id; openedIndex = 0"
                    class="px-3.5 sm:px-4 py-2 rounded-xl text-xs uppercase tracking-wider font-semibold transition-all duration-200 inline-flex items-center gap-2 border shadow-xs"
                    :class="activeCategory === cat.id 
                        ? 'bg-[#180205] dark:bg-[#2A040B] text-[#E5C287] border-[#C5A16B] shadow-md ring-2 ring-[#C5A16B]/30' 
                        : 'bg-white dark:bg-[#1E0308] text-stone-700 dark:text-[#DECFBE] border-stone-200/80 dark:border-[#C5A16B]/20 hover:border-[#C5A16B]/50 hover:text-stone-900 dark:hover:text-white'"
                >
                    <i :data-lucide="cat.icon" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                    <span x-text="cat.label"></span>
                </button>
            </template>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Column: FAQ Accordion Stack (8 cols) -->
            <div class="lg:col-span-8 space-y-3.5">
                
                <template x-for="(faq, idx) in filteredFaqs" :key="faq.id">
                    <div 
                        class="rounded-2xl transition-all duration-300 border overflow-hidden shadow-xs"
                        :class="openedIndex === idx 
                            ? 'bg-white dark:bg-[#1E0308] border-[#C5A16B]/60 shadow-lg ring-1 ring-[#C5A16B]/30' 
                            : 'bg-white/90 dark:bg-[#1A0206] border-stone-200/80 dark:border-[#C5A16B]/20 hover:border-[#C5A16B]/40'"
                    >
                        <!-- Question Header Button -->
                        <button 
                            type="button" 
                            @click="toggleFaq(idx); $nextTick(() => { if (window.lucide) lucide.createIcons(); })"
                            class="w-full text-left p-4.5 sm:p-5 flex items-start justify-between gap-4 cursor-pointer focus:outline-none"
                            :aria-expanded="openedIndex === idx"
                        >
                            <div class="flex items-start gap-3.5">
                                <div 
                                    class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 transition-colors shadow-2xs mt-0.5"
                                    :class="openedIndex === idx 
                                        ? 'bg-[#C5A16B] text-[#1E0205]' 
                                        : 'bg-[#FAF8F5] dark:bg-[#25040A] text-[#C5A16B] border border-stone-200/60 dark:border-[#C5A16B]/30'"
                                >
                                    <i :data-lucide="faq.icon" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <span class="text-[10px] uppercase font-mono tracking-wider font-bold text-[#C5A16B] block mb-0.5" x-text="faq.catLabel"></span>
                                    <h3 
                                        class="font-serif text-sm sm:text-base font-bold transition-colors leading-snug"
                                        :class="openedIndex === idx 
                                            ? 'text-[#8B0000] dark:text-[#E5C287]' 
                                            : 'text-stone-900 dark:text-[#FAF7F2]'"
                                        x-text="faq.question"
                                    ></h3>
                                </div>
                            </div>

                            <!-- Animated Expand Chevron -->
                            <div 
                                class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 transition-transform duration-300 border"
                                :class="openedIndex === idx 
                                    ? 'rotate-180 bg-[#C5A16B]/20 text-[#E5C287] border-[#C5A16B]/40' 
                                    : 'bg-stone-100 dark:bg-white/5 text-stone-500 dark:text-stone-400 border-transparent'"
                            >
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </button>

                        <!-- Answer Collapse Body -->
                        <div 
                            x-show="openedIndex === idx" 
                            x-collapse
                            x-cloak
                            class="px-4.5 pb-5 sm:px-5 sm:pb-6 pt-1 text-xs sm:text-sm text-stone-700 dark:text-[#DECFBE] leading-relaxed border-t border-stone-100 dark:border-[#C5A16B]/15"
                        >
                            <p x-text="faq.answer" class="mb-4 font-light"></p>

                            <!-- Helpful Feedback Trigger -->
                            <div class="pt-3 border-t border-stone-100 dark:border-white/10 flex items-center justify-between text-xs text-stone-500 dark:text-stone-400">
                                <span class="text-[11px] font-mono">War diese Information hilfreich?</span>
                                <button 
                                    type="button" 
                                    @click="rateHelpful(faq)"
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg border text-[11px] font-semibold transition-all"
                                    :class="faq.rated 
                                        ? 'bg-[#C5A16B]/20 border-[#C5A16B] text-[#E5C287]' 
                                        : 'bg-stone-50 dark:bg-white/5 border-stone-200 dark:border-white/15 hover:border-[#C5A16B] text-stone-700 dark:text-[#FAF7F2]'"
                                >
                                    <i data-lucide="thumbs-up" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                                    <span>Hilfreich (<span x-text="faq.helpful"></span>)</span>
                                </button>
                            </div>
                        </div>

                    </div>
                </template>

                <!-- Zero Match State -->
                <div 
                    x-show="filteredFaqs.length === 0" 
                    x-cloak
                    class="p-10 text-center rounded-2xl bg-white dark:bg-[#1E0308] border border-stone-200 dark:border-[#C5A16B]/30 shadow-xs"
                >
                    <div class="w-12 h-12 rounded-full bg-[#C5A16B]/15 text-[#E5C287] flex items-center justify-center mx-auto mb-3 border border-[#C5A16B]/30">
                        <i data-lucide="search-x" class="w-6 h-6"></i>
                    </div>
                    <h4 class="font-serif text-base font-bold text-stone-900 dark:text-[#FAF7F2] mb-1">Keine passenden Antworten gefunden</h4>
                    <p class="text-xs text-stone-500 dark:text-[#DECFBE] max-w-sm mx-auto mb-4">
                        Probieren Sie einen anderen Suchbegriff oder kontaktieren Sie direkt unser Atelier-Concierge.
                    </p>
                    <button 
                        type="button" 
                        @click="searchQuery = ''; activeCategory = 'all'"
                        class="px-4 py-2 rounded-xl bg-[#180205] dark:bg-[#C5A16B] text-white dark:text-[#180205] text-xs uppercase tracking-wider font-bold shadow-xs hover:opacity-90 transition-opacity"
                    >
                        Filter zurücksetzen
                    </button>
                </div>

            </div>

            <!-- Right Column: Interactive Sizing Calculator & Concierge Cards (4 cols) -->
            <div class="lg:col-span-4 space-y-5">
                
                <!-- Interactive Belt Size Calculator -->
                <div class="p-5 sm:p-6 rounded-2xl bg-white dark:bg-[#1E0308] border border-[#C5A16B]/30 shadow-md relative overflow-hidden">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-7 h-7 rounded-lg bg-[#C5A16B]/20 text-[#E5C287] flex items-center justify-center border border-[#C5A16B]/40">
                            <i data-lucide="calculator" class="w-3.5 h-3.5"></i>
                        </div>
                        <h4 class="font-serif text-sm sm:text-base font-bold text-stone-900 dark:text-[#FAF7F2]">
                            Gürtelgrößen-Kalkulator
                        </h4>
                    </div>
                    <p class="text-[11px] text-stone-600 dark:text-[#DECFBE] font-light leading-relaxed mb-4">
                        Wählen Sie Ihre Hosengröße (Inch) zur sofortigen Berechnung der idealen Maison MEHAAJ Gürtellänge.
                    </p>

                    <!-- Trouser Size Selector -->
                    <div class="mb-4">
                        <label class="block text-[10px] uppercase font-mono tracking-wider font-bold text-[#C5A16B] mb-1.5">
                            Ihre Bundweite / Hosengröße
                        </label>
                        <select 
                            x-model="trouserSize" 
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#FAF8F5] dark:bg-[#140105] border border-stone-200 dark:border-[#C5A16B]/35 text-xs font-bold text-stone-900 dark:text-[#FAF7F2] focus:outline-none focus:ring-2 focus:ring-[#C5A16B]/50"
                        >
                            <option value="30">W30 (ca. 76 cm Bund)</option>
                            <option value="32">W32 (ca. 81 cm Bund)</option>
                            <option value="34">W34 (ca. 86 cm Bund)</option>
                            <option value="36">W36 (ca. 91 cm Bund)</option>
                            <option value="38">W38 (ca. 96 cm Bund)</option>
                            <option value="40">W40 (ca. 101 cm Bund)</option>
                            <option value="42">W42 (ca. 106 cm Bund)</option>
                        </select>
                    </div>

                    <!-- Recommended Size Box -->
                    <div class="p-3.5 rounded-xl bg-gradient-to-r from-[#180205] to-[#2A040B] text-white border border-[#C5A16B]/40 text-center">
                        <span class="text-[10px] uppercase font-mono tracking-widest text-[#E5C287] block mb-0.5">
                            Empfohlene Gürtelgröße
                        </span>
                        <div class="font-serif text-2xl font-bold text-[#FAF7F2]">
                            Größe <span x-text="recommendedBeltSize"></span> (<span x-text="recommendedCm"></span> cm)
                        </div>
                        <span class="text-[10.5px] text-[#DECFBE] font-light block mt-1">
                            Schließt perfekt im mittleren 3. Dornloch
                        </span>
                    </div>

                    <a 
                        href="{{ route('shop', ['category' => 'leather-belts']) }}" 
                        class="w-full mt-3.5 py-2.5 px-4 rounded-xl bg-[#C5A16B] hover:bg-[#E5C287] text-[#180205] text-[11px] font-serif font-bold uppercase tracking-wider text-center block transition-all shadow-xs active:scale-95"
                    >
                        Gürtel-Kollektion ansehen &rarr;
                    </a>
                </div>

                <!-- Atelier Concierge Contact Card -->
                <div class="p-5 sm:p-6 rounded-2xl bg-gradient-to-b from-[#180205] via-[#240307] to-[#180205] text-white border border-[#C5A16B]/40 shadow-xl relative overflow-hidden">
                    <div class="w-10 h-10 rounded-full bg-[#C5A16B]/20 text-[#E5C287] flex items-center justify-center mb-3.5 border border-[#C5A16B]/40 shadow-xs">
                        <i data-lucide="headphones" class="w-5 h-5 text-[#E5C287]"></i>
                    </div>

                    <h4 class="font-serif text-base sm:text-lg font-bold text-[#FAF7F2] mb-1">
                        Persönliche Beratung
                    </h4>
                    <p class="text-xs text-[#DECFBE] font-light leading-relaxed mb-4">
                        Unsere Leder-Spezialisten beantworten Ihre Fragen zu Passformen, Firmenbestellungen und Sonderanfertigungen.
                    </p>

                    <div class="space-y-2.5 text-xs">
                        <a 
                            href="https://wa.me/493089652410" 
                            target="_blank" 
                            rel="noopener"
                            class="flex items-center gap-2.5 p-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 transition-all text-[#FAF7F2]"
                        >
                            <i data-lucide="message-circle" class="w-4 h-4 text-emerald-400"></i>
                            <div>
                                <span class="font-bold block text-[11px]">WhatsApp Concierge</span>
                                <span class="text-[10px] text-stone-300">Mo – Fr 09:00 – 18:00 CET</span>
                            </div>
                        </a>

                        <a 
                            href="mailto:concierge@mehaaj.com" 
                            class="flex items-center gap-2.5 p-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 transition-all text-[#FAF7F2]"
                        >
                            <i data-lucide="mail" class="w-4 h-4 text-[#C5A16B]"></i>
                            <div>
                                <span class="font-bold block text-[11px]">E-Mail Direktanfrage</span>
                                <span class="text-[10px] text-stone-300">concierge@mehaaj.com</span>
                            </div>
                        </a>

                        <a 
                            href="{{ route('track-order') }}" 
                            class="flex items-center gap-2.5 p-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 transition-all text-[#FAF7F2]"
                        >
                            <i data-lucide="map-pin" class="w-4 h-4 text-amber-300"></i>
                            <div>
                                <span class="font-bold block text-[11px]">DHL Express Tracking</span>
                                <span class="text-[10px] text-stone-300">Sendung live verfolgen</span>
                            </div>
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>
@endsection
