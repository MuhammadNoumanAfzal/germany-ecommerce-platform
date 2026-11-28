@extends('user.layouts.app')

@section('title', 'Allgemeine Geschäftsbedingungen (AGB) | Maison MEHAAJ Germany')
@section('meta_description', 'Allgemeine Geschäftsbedingungen (AGB) der Maison MEHAAJ für den Online-Verkauf von handgefertigten Lederwaren gem. deutsches Recht (BGB).')
@section('meta_keywords', 'agb mehaaj, allgemeine geschäftsbedingungen, e-commerce recht bgb, maison mehaaj deutschland, vertragsbedingungen lederwaren')
@section('canonical', route('policy.terms'))

@section('content')
<div class="min-h-screen bg-[#FAF7F2] py-12 md:py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs -->
        <nav class="flex items-center space-x-2 text-xs text-stone-500 mb-8 font-mono uppercase tracking-wider reveal">
            <a href="{{ route('home') }}" class="hover:text-[#1E0205] transition-colors">Startseite</a>
            <span>/</span>
            <a href="{{ route('policy.impressum') }}" class="hover:text-[#1E0205] transition-colors">Rechtliches</a>
            <span>/</span>
            <span class="text-stone-900 font-semibold">AGB</span>
        </nav>

        <!-- Header Card -->
        <div class="bg-gradient-to-br from-[#1E0205] via-[#2A050D] to-[#120103] text-white p-8 md:p-12 rounded-2xl shadow-xl relative overflow-hidden border border-[#C5A16B]/30 mb-10 reveal">
            <div class="absolute -right-16 -top-16 w-64 h-64 bg-[#C5A16B]/10 rounded-full blur-3xl pointer-events-none"></div>
            
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FAF7F2]/10 border border-[#C5A16B]/40 text-[#EBD9B4] text-xs font-mono uppercase tracking-widest mb-4">
                <span>§ Rechtliche Transparenz</span>
            </div>
            
            <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-light text-[#FAF7F2] tracking-tight mb-4">
                Allgemeine Geschäftsbedingungen (AGB)
            </h1>
            <p class="text-stone-300 text-sm sm:text-base max-w-2xl font-light leading-relaxed">
                Maison MEHAAJ – Maßstäbe deutscher Präzision und europäischer Feintäschnerei. Gültig für alle Verträge über den Online-Shop <span class="text-[#C5A16B]">mehaaj.com</span>.
            </p>
            <p class="text-xs text-stone-400 mt-4 font-mono">
                Stand: Januar 2026 • Geltungsbereich: Bundesrepublik Deutschland & Europäische Union
            </p>
        </div>

        <!-- Content Body -->
        <div class="bg-white rounded-2xl p-6 md:p-10 shadow-sm border border-stone-200/80 space-y-8 text-stone-700 text-sm leading-relaxed">
            
            <!-- § 1 Geltungsbereich -->
            <section class="border-b border-stone-100 pb-6 reveal">
                <h2 class="font-serif text-xl font-bold text-stone-900 mb-3 flex items-center gap-2">
                    <span class="text-[#8A1A28]">§ 1</span> Geltungsbereich & Vertragspartner
                </h2>
                <p>
                    (1) Für alle Geschäftsbeziehungen zwischen der <strong>Maison MEHAAJ</strong> (nachfolgend „Verkäufer“) und dem Kunden (nachfolgend „Kunde“) über diesen Online-Shop gelten ausschließlich die nachfolgenden Allgemeinen Geschäftsbedingungen in ihrer zum Zeitpunkt der Bestellung gültigen Fassung.
                </p>
                <p class="mt-2">
                    (2) Verbraucher im Sinne dieser Geschäftsbedingungen ist jede natürliche Person, die ein Rechtsgeschäft zu Zwecken abschließt, die überwiegend weder ihrer gewerblichen noch ihrer selbständigen beruflichen Tätigkeit zugerechnet werden können (§ 13 BGB).
                </p>
            </section>

            <!-- § 2 Vertragsschluss -->
            <section class="border-b border-stone-100 pb-6 reveal">
                <h2 class="font-serif text-xl font-bold text-stone-900 mb-3 flex items-center gap-2">
                    <span class="text-[#8A1A28]">§ 2</span> Vertragsschluss & Button-Lösung (§ 312j BGB)
                </h2>
                <p>
                    (1) Die Darstellung der Produkte im Online-Shop stellt kein rechtlich bindendes Angebot, sondern eine Aufforderung zur Bestellung dar.
                </p>
                <p class="mt-2">
                    (2) Durch Anklicken des mit den Worten <strong>„Zahlungspflichtig bestellen“</strong> beschrifteten Buttons gibt der Kunde eine verbindliche Bestellung der im Warenkorb enthaltenen Waren ab.
                </p>
                <p class="mt-2">
                    (3) Der Eingang der Bestellung wird unmittelbar durch eine automatisierte Bestätigungs-E-Mail bestätigt. Der Kaufvertrag kommt erst zustande, wenn wir die Bestellung durch eine Annahmeerklärung oder durch Auslieferung der Ware an den Transportdienstleister annehmen.
                </p>
            </section>

            <!-- § 3 Preise & Versandkosten -->
            <section class="border-b border-stone-100 pb-6 reveal">
                <h2 class="font-serif text-xl font-bold text-stone-900 mb-3 flex items-center gap-2">
                    <span class="text-[#8A1A28]">§ 3</span> Preise, Steuern (MwSt.) & Versandkosten
                </h2>
                <p>
                    (1) Alle angegebenen Preise sind Endpreise in Euro (€) und verstehen sich <strong>inklusive der gesetzlichen deutschen Mehrwertsteuer (19% MwSt.)</strong>.
                </p>
                <p class="mt-2">
                    (2) Der Versand innerhalb Deutschlands und Österreichs erfolgt klimaneutral via DHL Express und ist ab einem Bestellwert von 100,00 € versandkostenfrei.
                </p>
            </section>

            <!-- § 4 Zahlungsmethoden -->
            <section class="border-b border-stone-100 pb-6 reveal">
                <h2 class="font-serif text-xl font-bold text-stone-900 mb-3 flex items-center gap-2">
                    <span class="text-[#8A1A28]">§ 4</span> Zahlungsbedingungen
                </h2>
                <p>
                    Dem Kunden stehen die im Bestellvorgang angegebenen Zahlungsarten zur Verfügung:
                </p>
                <ul class="list-disc pl-5 mt-2 space-y-1 text-stone-600">
                    <li><strong>Kreditkarte</strong> (Visa, Mastercard, American Express) über verschlüsselte 3D-Secure-Authentifizierung.</li>
                    <li><strong>PayPal</strong> (Express & Käuferschutz).</li>
                    <li><strong>Klarna Rechnungskauf</strong> (30 Tage Zahlungsziel).</li>
                    <li><strong>SEPA-Lastschrift</strong> nach europäischem Bankstandard.</li>
                    <li><strong>Vorkasse / Banküberweisung</strong> mit 3% Skonto.</li>
                </ul>
            </section>

            <!-- § 5 Widerrufsrecht -->
            <section class="border-b border-stone-100 pb-6 reveal">
                <h2 class="font-serif text-xl font-bold text-stone-900 mb-3 flex items-center gap-2">
                    <span class="text-[#8A1A28]">§ 5</span> Widerrufsrecht & 30 Tage Rückgaberecht
                </h2>
                <p>
                    Verbrauchern steht das gesetzliche 14-tägige Widerrufsrecht zu. Maison MEHAAJ gewährt freiwillig ein erweitertes Rückgaberecht von insgesamt <strong>30 Tagen</strong> ab Erhalt der Ware. Die vollständige Belehrung und das Muster-Widerrufsformular finden Sie in unserer gesonderten <a href="{{ route('policy.returns') }}" class="text-[#8A1A28] font-semibold underline hover:text-stone-900">Widerrufsbelehrung</a>.
                </p>
            </section>

            <!-- § 6 Eigentumsvorbehalt -->
            <section class="border-b border-stone-100 pb-6 reveal">
                <h2 class="font-serif text-xl font-bold text-stone-900 mb-3 flex items-center gap-2">
                    <span class="text-[#8A1A28]">§ 6</span> Eigentumsvorbehalt
                </h2>
                <p>
                    Die gelieferte Ware bleibt bis zur vollständigen Bezahlung aller Forderungen im Eigentum der Maison MEHAAJ.
                </p>
            </section>

            <!-- § 7 Gewährleistung & Garantie -->
            <section class="border-b border-stone-100 pb-6 reveal">
                <h2 class="font-serif text-xl font-bold text-stone-900 mb-3 flex items-center gap-2">
                    <span class="text-[#8A1A28]">§ 7</span> Gewährleistung & Ledergarantie
                </h2>
                <p>
                    (1) Es gelten die gesetzlichen Vorschriften zur Mängelhaftung (§§ 437 ff. BGB).
                </p>
                <p class="mt-2">
                    (2) Naturleder ist ein lebendiges Naturmaterial. Geringfügige Abweichungen in Narbenstruktur, Farbtiefe oder minimale natürliche Hautmerkmale sind Zeichen von 100% echtem Vollnarbenleder und stellen keinen Sachmangel dar.
                </p>
            </section>

            <!-- § 8 Streitbeilegung -->
            <section class="reveal">
                <h2 class="font-serif text-xl font-bold text-stone-900 mb-3 flex items-center gap-2">
                    <span class="text-[#8A1A28]">§ 8</span> Online-Streitbeilegung (OS-Plattform)
                </h2>
                <p>
                    Die Europäische Kommission stellt eine Plattform zur Online-Streitbeilegung (OS) bereit, die Sie unter <a href="https://ec.europa.eu/consumers/odr" target="_blank" rel="noopener" class="text-[#8A1A28] underline hover:text-stone-900">https://ec.europa.eu/consumers/odr</a> finden. Wir sind stets bestrebt, etwaige Meinungsverschiedenheiten direkt und einvernehmlich mit unseren geschätzten Kunden beizulegen.
                </p>
            </section>

        </div>

        <!-- Back to Checkout / Shop Navigation -->
        <div class="mt-8 flex justify-between items-center text-sm reveal">
            <a href="{{ route('checkout') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-stone-900 font-medium transition-colors">
                <span>← Zurück zur Kasse</span>
            </a>
            <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 text-[#8A1A28] hover:text-[#1E0205] font-semibold transition-colors">
                <span>Zum Sortiment →</span>
            </a>
        </div>

    </div>
</div>
@endsection