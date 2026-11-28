@extends('user.layouts.app')

@section('title', 'Maison MEHAAJ Dossier | Haute Maroquinerie, 50.000 Jahre Tradition')
@section('meta_description', 'Offizielles Maison Dossier von MEHAAJ: Haute Maroquinerie, 50.000 Jahre Ledergeschichte, die sechs Säulen der Maison-Lederkunst und europäische Meisterateliers.')
@section('meta_keywords', 'maison mehaaj about, mehaaj dossier, haute maroquinerie, leder tradition, vollnarbenleder deutschland, munich leather atelier')
@section('canonical', route('about'))
@section('og_type', 'article')
@section('og_image', asset('images/brand/chronicle-artisan-bench.webp'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "AboutPage",
            "@id": "{{ route('about') }}/#about",
            "name": "MEHAAJ Official Maison Dossier",
            "description": "Haute Maroquinerie, 50.000 Jahre Tradition & Einordnung des Leders. Mit Präzision und europäischer Exzellenz handgefertigt.",
            "url": "{{ route('about') }}"
        },
        {
            "@type": "Organization",
            "@id": "{{ route('home') }}/#organization",
            "name": "Maison MEHAAJ GmbH i.G.",
            "url": "{{ route('home') }}",
            "logo": "{{ asset('images/logo.png') }}",
            "description": "Purveyors of handcrafted 100% full-grain leather goods, reversible calfskin belts, and bespoke pocket architecture in Germany.",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "Maximilianstraße 35",
                "postalCode": "80539",
                "addressLocality": "München",
                "addressRegion": "Bayern",
                "addressCountry": "DE"
            }
        },
        {
            "@type": "BreadcrumbList",
            "@id": "{{ route('about') }}/#breadcrumb",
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
                    "name": "Maison Dossier & Tradition",
                    "item": "{{ route('about') }}"
                }
            ]
        }
    ]
}
</script>
@endpush

@section('content')
<div class="bg-[#FAF7F2] min-h-screen text-stone-900 selection:bg-[#C5A16B]/30 selection:text-[#240307]">

    <!-- =========================================================================
         SECTION 1: MINIMALIST LUXURY HERO
         ========================================================================= -->
    <section class="relative text-amber-50 py-10 sm:py-14 lg:py-16 overflow-hidden border-b border-[#C5A16B]/30 bg-[#180205]">
        
        <!-- High-Resolution Atelier Background Image with Luxury Overlay -->
        <div class="absolute inset-0 z-0">
            <img 
                src="{{ asset('images/brand/mehaaj-atelier-feature.webp') }}" 
                alt="Maison MEHAAJ Atelier Background" 
                class="w-full h-full object-cover object-center filter brightness-[0.40] contrast-125"
                onerror="this.src='{{ asset('images/brand/artisan-craft.webp') }}'"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-[#180205]/95 via-[#260309]/85 to-[#180205]/95"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(197,161,107,0.18)_0,transparent_60%)] pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_75%_80%,rgba(197,161,107,0.12)_0,transparent_55%)] pointer-events-none"></div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center reveal">
            
            <!-- Brand Hallmark Top Pill -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/[0.08] backdrop-blur-md border border-[#C5A16B]/40 text-[#E5C287] text-[10px] uppercase tracking-[0.24em] font-serif font-bold mb-4 shadow-xs">
                <span>◈</span>
                <span>Über das Haus MEHAAJ • Feintäschnerkunst</span>
                <span>◈</span>
            </div>

            <!-- Grand Brand Title -->
            <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-3 leading-tight tracking-tight">
                Die Seele echter Lederkunst
            </h1>

            <p class="font-serif text-sm sm:text-base lg:text-lg text-amber-100/90 font-light max-w-2xl mx-auto mb-6 leading-relaxed">
                Europäische Handwerkskunst, erlesenes Vollnarbenleder und zeitlose Eleganz – gefertigt für Generationen.
            </p>

            <!-- Sleek Minimalist Value Chips (Single Row, No Heavy Paragraphs) -->
            <div class="inline-flex flex-wrap items-center justify-center gap-2.5 sm:gap-3 p-2 rounded-2xl bg-black/40 backdrop-blur-md border border-white/10 text-xs sm:text-sm font-serif">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/[0.06] border border-white/10 text-white">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                    <span>100% Vollnarbenleder</span>
                </span>
                <span class="hidden sm:inline text-[#C5A16B]">•</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/[0.06] border border-white/10 text-white">
                    <i data-lucide="award" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                    <span>Meisterliche Handarbeit</span>
                </span>
                <span class="hidden sm:inline text-[#C5A16B]">•</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/[0.06] border border-white/10 text-[#E5C287] font-semibold">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                    <span>Luxus in Ihrer Tasche</span>
                </span>
            </div>

        </div>

        <div class="absolute bottom-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-[#C5A16B]/60 to-transparent"></div>
    </section>


    <!-- =========================================================================
         TEIL I: DIE 4 HISTORISCHEN LEDERKAPITEL (REIN DEUTSCHE FASSUNG)
         ========================================================================= -->
    <div class="py-8 sm:py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-12">
        
        <!-- Section Masthead -->
        <div class="text-center max-w-2xl mx-auto reveal">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#38050E]/10 border border-[#38050E]/20 text-[#38050E] text-[10.5px] uppercase tracking-widest font-serif font-bold mb-1.5">
                Teil I
            </span>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900 tracking-tight">
                Die 4 historischen Lederkapitel
            </h2>
            <p class="text-xs text-stone-600 font-mono uppercase tracking-wider mt-1">
                Geschichte • Herkunft • Handwerk
            </p>
        </div>


        <!-- =====================================================================
             KAPITEL I: 50.000 Jahre Tradition: Vom Schild zur Krone
             ===================================================================== -->
        <section class="bg-white rounded-3xl border border-[#4A0714]/15 shadow-sm hover:shadow-md transition-shadow overflow-hidden reveal">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                
                <!-- Left Editorial Text (8 Cols) -->
                <div class="lg:col-span-8 p-5 sm:p-6 lg:p-7 flex flex-col justify-center space-y-3 reveal-left">
                    <div>
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="w-6 h-6 rounded-md bg-[#38050E] text-[#E5C287] flex items-center justify-center font-mono text-xs font-bold shadow-xs">
                                I
                            </span>
                            <span class="text-[11px] uppercase tracking-widest font-mono text-[#8A1A28] font-bold">
                                Ursprung &amp; Königliche Insignien
                            </span>
                        </div>

                        <h3 class="font-serif text-lg sm:text-xl lg:text-2xl font-bold text-stone-900 mb-2.5 leading-tight">
                            50.000 Jahre Tradition: Vom Schild zur Krone
                        </h3>

                        <!-- German Body Text -->
                        <div class="p-3.5 sm:p-4 rounded-xl bg-[#FAF8F5] border border-stone-200 mb-3">
                            <p class="text-xs sm:text-sm text-stone-800 leading-relaxed font-light">
                                Die Geschichte des Leders reicht fast 50.000 Jahre zurück. Zunächst nutzten die frühen Menschen rohe Tierfelle zum Schutz vor der Natur. Mit der Entdeckung der Gerbkunst wurde Leder zu einem geschmeidigen, resistenten Material, das die Menschheit durch eisige Winter und glühende Hitze brachte und ihr Überleben sicherte.
                            </p>
                        </div>

                        <!-- Königlicher & Adliger Zusammenhang Callout -->
                        <div class="p-3.5 sm:p-4 rounded-xl bg-gradient-to-r from-[#240307] to-[#3E0610] text-amber-50 border border-[#C5A16B]/30 shadow-sm">
                            <span class="text-[9.5px] uppercase font-mono tracking-widest text-[#E5C287] font-bold block mb-1">
                                Königlicher &amp; adliger Zusammenhang
                            </span>
                            <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                                Leder wuchs rasch über das bloße Überleben hinaus und wurde zum ultimativen Symbol des Adels. Königliche Gewänder, goldverzierte Schuhe und prunkvolle Reisetruhen wurden meisterhaft daraus gefertigt. Bis heute ist es das höchste internationale Symbol für Luxus – es prägt die Haute Maroquinerie (feine Lederwaren), edle Uhrenarmbänder und maßgeschneiderte Jacketts.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Visual Aspect (4 Cols - Compact Framed Photo) -->
                <div class="lg:col-span-4 p-3.5 sm:p-4 lg:p-5 flex items-center justify-center reveal-right">
                    <div class="relative w-full h-48 sm:h-56 lg:h-64 max-h-[270px] rounded-2xl overflow-hidden border border-stone-200/90 shadow-xs bg-[#180205] group">
                        <img 
                            src="{{ asset('images/brand/chronicle-artisan-bench.webp') }}" 
                            alt="50,000 Jahre Lederkunst und Meisterhandwerk"
                            class="w-full h-full object-cover filter brightness-95 group-hover:scale-105 transition-transform duration-500"
                            onerror="this.src='{{ asset('images/brand/artisan-craft.webp') }}'"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-3 left-3 right-3 text-white">
                            <span class="text-[9.5px] uppercase font-mono text-[#E5C287] tracking-wider block">Kapitel I</span>
                            <span class="font-serif text-xs font-bold leading-tight block">50.000 Jahre Tradition: Vom Schild zur Krone</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>


        <!-- =====================================================================
             KAPITEL II: Die widerstandsfähigsten Leder der Welt: Büffel & Rind
             ===================================================================== -->
        <section class="bg-white rounded-3xl border border-[#4A0714]/15 shadow-sm hover:shadow-md transition-shadow overflow-hidden reveal">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                
                <!-- Left Visual Aspect (4 Cols - Inverted Layout) -->
                <div class="lg:col-span-4 order-2 lg:order-1 p-3.5 sm:p-4 lg:p-5 flex items-center justify-center reveal-left">
                    <div class="relative w-full h-48 sm:h-56 lg:h-64 max-h-[270px] rounded-2xl overflow-hidden border border-stone-200/90 shadow-xs bg-[#180205] group">
                        <img 
                            src="{{ asset('images/brand/chronicle-cowhide-duffle.webp') }}" 
                            alt="Widerstandsfähiges Rindleder und Büffelleder"
                            class="w-full h-full object-cover filter brightness-95 group-hover:scale-105 transition-transform duration-500"
                            onerror="this.src='{{ asset('images/brand/mehaaj-atelier-feature.webp') }}'"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-3 left-3 right-3 text-white">
                            <span class="text-[9.5px] uppercase font-mono text-[#E5C287] tracking-wider block">Kapitel II</span>
                            <span class="font-serif text-xs font-bold leading-tight block">Dichte Faserstruktur für Generationen</span>
                        </div>
                    </div>
                </div>

                <!-- Right Editorial Text (8 Cols) -->
                <div class="lg:col-span-8 order-1 lg:order-2 p-5 sm:p-6 lg:p-7 flex flex-col justify-center space-y-3 reveal-right">
                    <div>
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="w-6 h-6 rounded-md bg-[#38050E] text-[#E5C287] flex items-center justify-center font-mono text-xs font-bold shadow-xs">
                                II
                            </span>
                            <span class="text-[11px] uppercase tracking-widest font-mono text-[#8A1A28] font-bold">
                                Anatomie der Stärke
                            </span>
                        </div>

                        <h3 class="font-serif text-lg sm:text-xl lg:text-2xl font-bold text-stone-900 mb-2.5 leading-tight">
                            Die widerstandsfähigsten Leder der Welt: Büffel &amp; Rind
                        </h3>

                        <!-- German Body Text -->
                        <div class="p-3.5 sm:p-4 rounded-xl bg-[#FAF8F5] border border-stone-200 mb-3">
                            <p class="text-xs sm:text-sm text-stone-800 leading-relaxed font-light">
                                Unter Kennern gelten Wasserbüffel- und Rindleder als die stärksten Lederfasern der Welt. Ihre dichte Faserstruktur macht sie unersetzlich für zeitlose Reisetaschen und edle Aktentaschen, die Generationen überdauern ohne ihrer Funktion nicht gerecht zu werden.
                            </p>
                        </div>

                        <!-- Spezialleder Callout -->
                        <div class="p-3.5 sm:p-4 rounded-xl bg-stone-100 border border-stone-300">
                            <span class="text-[9.5px] uppercase font-mono tracking-widest text-[#8A1A28] font-bold block mb-1">
                                Spezialleder &amp; Haptik
                            </span>
                            <p class="text-xs text-stone-700 leading-relaxed font-light">
                                Schaf- &amp; Ziegen-Nappa bietet eine seidige, federleichte Haptik für Futter und feine Kartenetuis, während seltene Küstenexoten exklusive Narbenstrukturen für limitierte Maßanfertigungen bieten.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </section>


        <!-- =====================================================================
             KAPITEL III: Crazy Horse, Pull-Up & LWG-Zertifizierte Gerbereien
             ===================================================================== -->
        <section class="bg-white rounded-3xl border border-[#4A0714]/15 shadow-sm hover:shadow-md transition-shadow overflow-hidden reveal">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                
                <!-- Left Editorial Text (8 Cols) -->
                <div class="lg:col-span-8 p-5 sm:p-6 lg:p-7 flex flex-col justify-center space-y-3 reveal-left">
                    <div>
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="w-6 h-6 rounded-md bg-[#38050E] text-[#E5C287] flex items-center justify-center font-mono text-xs font-bold shadow-xs">
                                III
                            </span>
                            <span class="text-[11px] uppercase tracking-widest font-mono text-[#8A1A28] font-bold">
                                Veredelung &amp; Umweltzertifikate
                            </span>
                        </div>

                        <h3 class="font-serif text-lg sm:text-xl lg:text-2xl font-bold text-stone-900 mb-2.5 leading-tight">
                            Crazy Horse, Pull-Up &amp; LWG-Zertifizierte Gerbereien
                        </h3>

                        <!-- German Body Text -->
                        <div class="p-3.5 sm:p-4 rounded-xl bg-[#FAF8F5] border border-stone-200 mb-3">
                            <p class="text-xs sm:text-sm text-stone-800 leading-relaxed font-light">
                                Jahrhundertealte Gerbtraditionen in Sialkot und Karachi genießen Weltruf und rangieren direkt nach Italien in Lederqualität. Ausgestattet mit LWG-Zertifizierungen (Leather Working Group) erfüllen diese Meistergerbereien höchste europäische Umwelt- und Qualitätsstandards.
                            </p>
                        </div>

                        <!-- Handwerkliche Veredelungen Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <div class="p-3 rounded-xl bg-stone-100 border border-stone-200">
                                <span class="text-xs font-serif font-bold text-stone-900 block mb-1">
                                    • Crazy Horse Vollnarbenleder:
                                </span>
                                <p class="text-[11px] text-stone-700 leading-relaxed">
                                    Mit natürlichem Carnaubawachs und organischen Ölen durchtränkt. Kratzer verschwinden durch die Wärme der Hand und entwickeln eine lebendige Vintage-Patina.
                                </p>
                            </div>

                            <div class="p-3 rounded-xl bg-stone-100 border border-stone-200">
                                <span class="text-xs font-serif font-bold text-stone-900 block mb-1">
                                    • Pull-Up-Anilinleder:
                                </span>
                                <p class="text-[11px] text-stone-700 leading-relaxed">
                                    Zeigt beim Biegen einen dramatischen zweifarbigen Wechsel und legt hellere Untertöne darunter frei.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Right Visual Aspect (4 Cols - Compact Framed Photo) -->
                <div class="lg:col-span-4 p-3.5 sm:p-4 lg:p-5 flex items-center justify-center reveal-right">
                    <div class="relative w-full h-48 sm:h-56 lg:h-64 max-h-[270px] rounded-2xl overflow-hidden border border-stone-200/90 shadow-xs bg-[#180205] group">
                        <img 
                            src="{{ asset('images/brand/stitch-detail-v2.webp') }}" 
                            alt="Handwerkliche Lederveredelung und Sattlernaht"
                            class="w-full h-full object-cover filter brightness-95 group-hover:scale-105 transition-transform duration-500"
                            onerror="this.src='{{ asset('images/brand/stitch-detail.webp') }}'"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-3 left-3 right-3 text-white">
                            <span class="text-[9.5px] uppercase font-mono text-[#E5C287] tracking-wider block">Kapitel III</span>
                            <span class="font-serif text-xs font-bold leading-tight block">LWG-Zertifiziert &amp; Biologisches Carnaubawachs</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>


        <!-- =====================================================================
             KAPITEL IV: Maison MEHAAJ: Liebe, handgefertigt & die lange Reise
             ===================================================================== -->
        <section class="bg-white rounded-3xl border border-[#4A0714]/15 shadow-sm hover:shadow-md transition-shadow overflow-hidden reveal">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                
                <!-- Left Visual Aspect (4 Cols - Inverted Layout) -->
                <div class="lg:col-span-4 order-2 lg:order-1 p-3.5 sm:p-4 lg:p-5 flex items-center justify-center reveal-left">
                    <div class="relative w-full h-48 sm:h-56 lg:h-64 max-h-[270px] rounded-2xl overflow-hidden border border-stone-200/90 shadow-xs bg-[#180205] group">
                        <img 
                            src="{{ asset('images/brand/chronicle-pocket-architecture.webp') }}" 
                            alt="Maison MEHAAJ Pocket Architecture"
                            class="w-full h-full object-cover filter brightness-95 group-hover:scale-105 transition-transform duration-500"
                            onerror="this.src='{{ asset('images/brand/chronicle-couture-runway.webp') }}'"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-3 left-3 right-3 text-white">
                            <span class="text-[9.5px] uppercase font-mono text-[#E5C287] tracking-wider block">Kapitel IV</span>
                            <span class="font-serif text-xs font-bold leading-tight block">Die Hingabe des Ateliers • Luxus in Ihrer Tasche</span>
                        </div>
                    </div>
                </div>

                <!-- Right Editorial Text (8 Cols) -->
                <div class="lg:col-span-8 order-1 lg:order-2 p-5 sm:p-6 lg:p-7 flex flex-col justify-center space-y-3 reveal-right">
                    <div>
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="w-6 h-6 rounded-md bg-[#38050E] text-[#E5C287] flex items-center justify-center font-mono text-xs font-bold shadow-xs">
                                IV
                            </span>
                            <span class="text-[11px] uppercase tracking-widest font-mono text-[#8A1A28] font-bold">
                                Gründungsvision
                            </span>
                        </div>

                        <h3 class="font-serif text-lg sm:text-xl lg:text-2xl font-bold text-stone-900 mb-2.5 leading-tight">
                            Maison MEHAAJ: Liebe, handgefertigt &amp; die lange Reise
                        </h3>

                        <!-- German Body Text -->
                        <div class="p-3.5 sm:p-4 rounded-xl bg-[#FAF8F5] border border-stone-200 mb-3">
                            <p class="text-xs sm:text-sm text-stone-800 leading-relaxed font-light">
                                Obwohl MEHAAJ im Jahr 2026 offiziell gegründet wurde, reicht die Vision dahinter seit Jahrzehnten: 50.000 Jahre Ledergeschichte mit moderner europäischer Raffinesse zu verbinden. Jedes einzigartige Stück entsteht im Einklang mit menschlichen Emotionen und zeitlosem Wert.
                            </p>
                        </div>

                        <!-- Die Hingabe des Ateliers Callout -->
                        <div class="p-3.5 sm:p-4 rounded-xl bg-gradient-to-r from-[#240307] to-[#3E0610] text-amber-50 border border-[#C5A16B]/30 shadow-sm">
                            <span class="text-[9.5px] uppercase font-mono tracking-widest text-[#E5C287] font-bold block mb-1">
                                Die Hingabe des Ateliers
                            </span>
                            <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                                Hinter unserem digitalen Schaufenster schlägt das wahre Herz von Mehaaj: ausgebildete Handwerker, die Tage und Wochen sorgfältiger Handarbeit aufwenden – Zuschneiden, Sattlernaht, Polieren und Formen jedes Stücks kann nur mit echter Hingabe vollbracht werden. Danach tritt jedes Stück eine lange Reise zu Ihnen an, gefertigt, um von Ihnen und Ihren Liebsten ein Leben lang geschätzt zu werden.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </div>


    <!-- =========================================================================
         TEIL II: DIE SECHS SÄULEN DER MAISON-LEDERKUNST (SYSTEMATIK & MATERIALKUNDE)
         ========================================================================= -->
    <section class="py-10 sm:py-14 bg-[#F4EFE6] border-y border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10 reveal">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#38050E]/10 border border-[#38050E]/20 text-[#38050E] text-[10.5px] uppercase tracking-widest font-serif font-bold mb-1.5">
                    Teil II
                </span>
                <h2 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-bold text-stone-900 tracking-tight">
                    Die sechs Säulen der Maison-Lederkunst
                </h2>
                <p class="text-xs text-stone-600 font-mono uppercase tracking-wider mt-1">
                    Systematik &amp; Materialkunde
                </p>
            </div>

            <!-- 6 Pillar Cards Grid (Rich Maroon Theme) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-5">
                
                <!-- Pillar 01: Kuhleder -->
                <div class="relative overflow-hidden bg-gradient-to-b from-[#1E0205] via-[#35040B] to-[#1E0205] text-amber-50 p-5 rounded-2xl border border-[#C5A16B]/35 shadow-lg hover:border-[#C5A16B]/70 hover:-translate-y-1 transition-all duration-300 group reveal delay-75">
                    <div class="absolute top-0 inset-x-0 h-0.5 bg-gradient-to-r from-transparent via-[#C5A16B] to-transparent"></div>
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="w-7 h-7 rounded-lg bg-[#C5A16B]/20 border border-[#C5A16B]/40 flex items-center justify-center font-mono text-xs font-bold text-[#E5C287]">
                            01
                        </span>
                        <span class="text-[9.5px] font-mono uppercase tracking-wider text-[#E5C287] font-bold">
                            Säule 01
                        </span>
                    </div>
                    <h3 class="font-serif text-base font-bold text-white mb-2">
                        Kuhleder · Vollnarbiges Rindleder
                    </h3>
                    <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                        Leicht, geschmeidig und extrem reißfest. Mit Bienenwachs und Ölen veredelt, reift es zu einem angenehmen bernsteinfarbenen Glanz heran.
                    </p>
                </div>

                <!-- Pillar 02: Pull-Up-Leder -->
                <div class="relative overflow-hidden bg-gradient-to-b from-[#1E0205] via-[#35040B] to-[#1E0205] text-amber-50 p-5 rounded-2xl border border-[#C5A16B]/35 shadow-lg hover:border-[#C5A16B]/70 hover:-translate-y-1 transition-all duration-300 group reveal delay-150">
                    <div class="absolute top-0 inset-x-0 h-0.5 bg-gradient-to-r from-transparent via-[#C5A16B] to-transparent"></div>
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="w-7 h-7 rounded-lg bg-[#C5A16B]/20 border border-[#C5A16B]/40 flex items-center justify-center font-mono text-xs font-bold text-[#E5C287]">
                            02
                        </span>
                        <span class="text-[9.5px] font-mono uppercase tracking-wider text-[#E5C287] font-bold">
                            Säule 02
                        </span>
                    </div>
                    <h3 class="font-serif text-base font-bold text-white mb-2">
                        Pull-Up-Leder · Anilin, zweifarbig
                    </h3>
                    <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                        Gesättigt mit Ölen und Anilinfarben. Beim Biegen wandern die Öle und erzeugen einen faszinierenden zweifarbigen Farbkontrast.
                    </p>
                </div>

                <!-- Pillar 03: Crazy Horse -->
                <div class="relative overflow-hidden bg-gradient-to-b from-[#1E0205] via-[#35040B] to-[#1E0205] text-amber-50 p-5 rounded-2xl border border-[#C5A16B]/35 shadow-lg hover:border-[#C5A16B]/70 hover:-translate-y-1 transition-all duration-300 group reveal delay-225">
                    <div class="absolute top-0 inset-x-0 h-0.5 bg-gradient-to-r from-transparent via-[#C5A16B] to-transparent"></div>
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="w-7 h-7 rounded-lg bg-[#C5A16B]/20 border border-[#C5A16B]/40 flex items-center justify-center font-mono text-xs font-bold text-[#E5C287]">
                            03
                        </span>
                        <span class="text-[9.5px] font-mono uppercase tracking-wider text-[#E5C287] font-bold">
                            Säule 03
                        </span>
                    </div>
                    <h3 class="font-serif text-base font-bold text-white mb-2">
                        Crazy Horse · Wachsgetränkte Patina
                    </h3>
                    <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                        Hochwertiges Vollleder, mit Carnaubawachs heiß versiegelt. Kratzer heilen durch Handwärme und entwickeln eine unverwechselbare Patina.
                    </p>
                </div>

                <!-- Pillar 04: Wasserbüffel -->
                <div class="relative overflow-hidden bg-gradient-to-b from-[#1E0205] via-[#35040B] to-[#1E0205] text-amber-50 p-5 rounded-2xl border border-[#C5A16B]/35 shadow-lg hover:border-[#C5A16B]/70 hover:-translate-y-1 transition-all duration-300 group reveal delay-300">
                    <div class="absolute top-0 inset-x-0 h-0.5 bg-gradient-to-r from-transparent via-[#C5A16B] to-transparent"></div>
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="w-7 h-7 rounded-lg bg-[#C5A16B]/20 border border-[#C5A16B]/40 flex items-center justify-center font-mono text-xs font-bold text-[#E5C287]">
                            04
                        </span>
                        <span class="text-[9.5px] font-mono uppercase tracking-wider text-[#E5C287] font-bold">
                            Säule 04
                        </span>
                    </div>
                    <h3 class="font-serif text-base font-bold text-white mb-2">
                        Wasserbüffel · Unzerstörbare Dichte
                    </h3>
                    <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                        Gilt weltweit als das widerstandsfähigste Leder. Die dichte Faserstruktur schützt vor Abrieb und garantiert generationenlange Haltbarkeit.
                    </p>
                </div>

                <!-- Pillar 05: Schaf & Lamm -->
                <div class="relative overflow-hidden bg-gradient-to-b from-[#1E0205] via-[#35040B] to-[#1E0205] text-amber-50 p-5 rounded-2xl border border-[#C5A16B]/35 shadow-lg hover:border-[#C5A16B]/70 hover:-translate-y-1 transition-all duration-300 group reveal delay-375">
                    <div class="absolute top-0 inset-x-0 h-0.5 bg-gradient-to-r from-transparent via-[#C5A16B] to-transparent"></div>
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="w-7 h-7 rounded-lg bg-[#C5A16B]/20 border border-[#C5A16B]/40 flex items-center justify-center font-mono text-xs font-bold text-[#E5C287]">
                            05
                        </span>
                        <span class="text-[9.5px] font-mono uppercase tracking-wider text-[#E5C287] font-bold">
                            Säule 05
                        </span>
                    </div>
                    <h3 class="font-serif text-base font-bold text-white mb-2">
                        Schaf &amp; Lamm · Seidenweiches Nappa
                    </h3>
                    <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                        Samtig, anschmiegsam und kaschmirweich. Perfekt für edle Futterstoffe, zarte Kartenetuis und handschmeichelnde Accessoires.
                    </p>
                </div>

                <!-- Pillar 06: Küste & Exoten -->
                <div class="relative overflow-hidden bg-gradient-to-b from-[#1E0205] via-[#35040B] to-[#1E0205] text-amber-50 p-5 rounded-2xl border border-[#C5A16B]/35 shadow-lg hover:border-[#C5A16B]/70 hover:-translate-y-1 transition-all duration-300 group reveal delay-450">
                    <div class="absolute top-0 inset-x-0 h-0.5 bg-gradient-to-r from-transparent via-[#C5A16B] to-transparent"></div>
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="w-7 h-7 rounded-lg bg-[#C5A16B]/20 border border-[#C5A16B]/40 flex items-center justify-center font-mono text-xs font-bold text-[#E5C287]">
                            06
                        </span>
                        <span class="text-[9.5px] font-mono uppercase tracking-wider text-[#E5C287] font-bold">
                            Säule 06
                        </span>
                    </div>
                    <h3 class="font-serif text-base font-bold text-white mb-2">
                        Küste &amp; Exoten · Maßgeschneiderte Zuteilung
                    </h3>
                    <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                        Streng limitierte Zuteilungen aus maritimen Handwerkszentren. Gefertigt für exklusive Uhrenarmbänder und maßgeschneiderte Unikate.
                    </p>
                </div>

            </div>

        </div>
    </section>


    <!-- =========================================================================
         SECTION 5: GRAND CLOSING INVITATION (Compact Luxury Section)
         ========================================================================= -->
    <section class="relative bg-gradient-to-b from-[#180205] to-[#110103] text-amber-50 py-10 sm:py-14 overflow-hidden border-t border-[#C5A16B]/30">
        
        <div class="relative z-10 max-w-3xl mx-auto px-4 sm:px-6 text-center reveal-scale">
            
            <span class="text-[#E5C287] text-[10px] uppercase tracking-widest font-serif font-bold">
                Zeitlose Eleganz &bull; Haute Maroquinerie
            </span>
            
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-white mt-1.5 mb-2 leading-tight">
                Erleben Sie Maison MEHAAJ
            </h2>
            
            <p class="text-xs sm:text-sm text-amber-100/85 font-light max-w-xl mx-auto leading-relaxed mb-6">
                Entdecken Sie unsere Kollektion handgefertigter Ledergürtel, Bifold-Brieftaschen und Reisetaschen – maßgeschneidert für den anspruchsvollen europäischen Geschmack.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a 
                    href="{{ route('shop') }}" 
                    class="w-full sm:w-auto px-6 py-2.5 bg-gradient-to-r from-[#240307] via-[#4A0714] to-[#240307] hover:from-[#35040B] hover:to-[#35040B] text-white text-xs uppercase tracking-wider font-serif font-bold rounded-xl shadow-md border border-[#C5A16B]/40 transition-all active:scale-95 inline-flex items-center justify-center gap-2 cursor-pointer"
                >
                    <span>Kollektion Entdecken</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                </a>

                <a 
                    href="{{ route('contact') }}" 
                    class="w-full sm:w-auto px-6 py-2.5 bg-white/[0.08] hover:bg-white/[0.15] text-white text-xs uppercase tracking-wider font-semibold rounded-xl border border-white/20 hover:border-[#C5A16B]/60 transition-all inline-flex items-center justify-center gap-2 active:scale-95"
                >
                    <i data-lucide="message-square" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                    <span>Atelier-Concierge Kontaktieren</span>
                </a>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-4 text-[10px] text-amber-200/60 font-mono">
                <span>Düsseldorf • Sialkot • Florence • Paris</span>
                <span>•</span>
                <span>Maximilianstraße 35, München</span>
            </div>

        </div>

    </section>

</div>
@endsection
