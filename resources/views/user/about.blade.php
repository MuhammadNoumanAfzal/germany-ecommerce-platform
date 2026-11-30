@extends('user.layouts.app')

@php
    $rawLang = request()->cookie('mehaaj_lang') ?: ($_COOKIE['mehaaj_lang'] ?? null);
    $isGerman = ($rawLang === 'de');
@endphp

@section('title', $isGerman ? 'Maison MEHAAJ Dossier | Haute Maroquinerie, 50.000 Jahre Tradition' : 'Maison MEHAAJ Dossier | Haute Maroquinerie, 50,000 Years of Tradition')
@section('meta_description', $isGerman ? 'Offizielles Maison Dossier von MEHAAJ: Haute Maroquinerie, 50.000 Jahre Ledergeschichte, die sechs Säulen der Maison-Lederkunst und europäische Meisterateliers.' : 'Official Maison MEHAAJ Dossier: Haute Maroquinerie, 50,000 years of leather history, the six pillars of artisanal leathercraft, and European master ateliers.')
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
                <span>{{ $isGerman ? 'Über das Haus MEHAAJ • Feintäschnerkunst' : 'Maison MEHAAJ • Haute Maroquinerie' }}</span>
                <span>◈</span>
            </div>

            <!-- Grand Brand Title -->
            <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-3 leading-tight tracking-tight">
                {{ $isGerman ? 'Die Seele echter Lederkunst' : 'The Soul of True Leather Artistry' }}
            </h1>

            <p class="font-serif text-sm sm:text-base lg:text-lg text-amber-100/90 font-light max-w-2xl mx-auto mb-6 leading-relaxed">
                {{ $isGerman ? 'Europäische Handwerkskunst, erlesenes Vollnarbenleder und zeitlose Eleganz – gefertigt für Generationen.' : 'European craftsmanship, select full-grain leather, and timeless elegance — sculpted for generations.' }}
            </p>

            <!-- Sleek Minimalist Value Chips -->
            <div class="inline-flex flex-wrap items-center justify-center gap-2.5 sm:gap-3 p-2 rounded-2xl bg-black/40 backdrop-blur-md border border-white/10 text-xs sm:text-sm font-serif">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/[0.06] border border-white/10 text-white">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                    <span>{{ $isGerman ? '100% Vollnarbenleder' : '100% Full-Grain Leather' }}</span>
                </span>
                <span class="hidden sm:inline text-[#C5A16B]">•</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/[0.06] border border-white/10 text-white">
                    <i data-lucide="award" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                    <span>{{ $isGerman ? 'Meisterliche Handarbeit' : 'Artisanal Mastercraft' }}</span>
                </span>
                <span class="hidden sm:inline text-[#C5A16B]">•</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white/[0.06] border border-white/10 text-[#E5C287] font-semibold">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                    <span>{{ $isGerman ? 'Luxus in Ihrer Tasche' : 'Luxury in Your Pocket' }}</span>
                </span>
            </div>

        </div>

        <div class="absolute bottom-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-[#C5A16B]/60 to-transparent"></div>
    </section>


    <!-- =========================================================================
         TEIL I: DIE 4 HISTORISCHEN LEDERKAPITEL (DYNAMIC EN/DE)
         ========================================================================= -->
    <div class="py-8 sm:py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-12">
        
        <!-- Section Masthead -->
        <div class="text-center max-w-2xl mx-auto reveal">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#38050E]/10 border border-[#38050E]/20 text-[#38050E] text-[10.5px] uppercase tracking-widest font-serif font-bold mb-1.5">
                {{ $isGerman ? 'Teil I' : 'Part I' }}
            </span>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900 tracking-tight">
                {{ $isGerman ? 'Die 4 historischen Lederkapitel' : 'The 4 Historical Leather Chapters' }}
            </h2>
            <p class="text-xs text-stone-600 font-mono uppercase tracking-wider mt-1">
                {{ $isGerman ? 'Geschichte • Herkunft • Handwerk' : 'Heritage • Provenance • Mastercraft' }}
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
                                {{ $isGerman ? 'Ursprung & Königliche Insignien' : 'Origins & Royal Insignia' }}
                            </span>
                        </div>

                        <h3 class="font-serif text-lg sm:text-xl lg:text-2xl font-bold text-stone-900 mb-2.5 leading-tight">
                            {{ $isGerman ? '50.000 Jahre Tradition: Vom Schild zur Krone' : '50,000 Years of Tradition: From Shield to Crown' }}
                        </h3>

                        <!-- Body Text -->
                        <div class="p-3.5 sm:p-4 rounded-xl bg-[#FAF8F5] border border-stone-200 mb-3">
                            <p class="text-xs sm:text-sm text-stone-800 leading-relaxed font-light">
                                @if($isGerman)
                                    Die Geschichte des Leders reicht fast 50.000 Jahre zurück. Zunächst nutzten die frühen Menschen rohe Tierfelle zum Schutz vor der Natur. Mit der Entdeckung der Gerbkunst wurde Leder zu einem geschmeidigen, resistenten Material, das die Menschheit durch eisige Winter und glühende Hitze brachte und ihr Überleben sicherte.
                                @else
                                    The history of leather spans nearly 50,000 years. Early humans first relied on raw animal hides for protection against the elements. With the discovery of tanning, leather transformed into a supple, resilient material that carried humanity through freezing winters and scorching heat, safeguarding our survival.
                                @endif
                            </p>
                        </div>

                        <!-- Royal Callout -->
                        <div class="p-3.5 sm:p-4 rounded-xl bg-gradient-to-r from-[#240307] to-[#3E0610] text-amber-50 border border-[#C5A16B]/30 shadow-sm">
                            <span class="text-[9.5px] uppercase font-mono tracking-widest text-[#E5C287] font-bold block mb-1">
                                {{ $isGerman ? 'Königlicher & adliger Zusammenhang' : 'Royal Heritage & Aristocratic Nobility' }}
                            </span>
                            <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                                @if($isGerman)
                                    Leder wuchs rasch über das bloße Überleben hinaus und wurde zum ultimativen Symbol des Adels. Königliche Gewänder, goldverzierte Schuhe und prunkvolle Reisetruhen wurden meisterhaft daraus gefertigt. Bis heute ist es das höchste internationale Symbol für Luxus – es prägt die Haute Maroquinerie (feine Lederwaren), edle Uhrenarmbänder und maßgeschneiderte Jacketts.
                                @else
                                    Leather quickly surpassed mere survival to become the ultimate symbol of nobility. Royal garments, gold-embossed footwear, and opulent travel trunks were masterfully sculpted from it. Today, it remains the pinnacle of international luxury — defining Haute Maroquinerie, fine watch bands, and tailored apparel.
                                @endif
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
                            <span class="text-[9.5px] uppercase font-mono text-[#E5C287] tracking-wider block">{{ $isGerman ? 'Kapitel I' : 'Chapter I' }}</span>
                            <span class="font-serif text-xs font-bold leading-tight block">{{ $isGerman ? '50.000 Jahre Tradition: Vom Schild zur Krone' : '50,000 Years of Tradition: From Shield to Crown' }}</span>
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
                            <span class="text-[9.5px] uppercase font-mono text-[#E5C287] tracking-wider block">{{ $isGerman ? 'Kapitel II' : 'Chapter II' }}</span>
                            <span class="font-serif text-xs font-bold leading-tight block">{{ $isGerman ? 'Dichte Faserstruktur für Generationen' : 'Dense Fiber Structure for Generations' }}</span>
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
                                {{ $isGerman ? 'Anatomie der Stärke' : 'Anatomy of Strength' }}
                            </span>
                        </div>

                        <h3 class="font-serif text-lg sm:text-xl lg:text-2xl font-bold text-stone-900 mb-2.5 leading-tight">
                            {{ $isGerman ? 'Die widerstandsfähigsten Leder der Welt: Büffel & Rind' : 'The Most Resilient Hides in the World: Buffalo & Steer' }}
                        </h3>

                        <!-- Body Text -->
                        <div class="p-3.5 sm:p-4 rounded-xl bg-[#FAF8F5] border border-stone-200 mb-3">
                            <p class="text-xs sm:text-sm text-stone-800 leading-relaxed font-light">
                                @if($isGerman)
                                    Unter Kennern gelten Wasserbüffel- und Rindleder als die stärksten Lederfasern der Welt. Ihre dichte Faserstruktur macht sie unersetzlich für zeitlose Reisetaschen und edle Aktentaschen, die Generationen überdauern ohne ihrer Funktion nicht gerecht zu werden.
                                @else
                                    Among connoisseurs, water buffalo and steer hides are recognized as having the strongest organic leather fibers in the world. Their dense interlocked grain makes them irreplaceable for heirloom travel bags and briefcases that endure for generations.
                                @endif
                            </p>
                        </div>

                        <!-- Spezialleder Callout -->
                        <div class="p-3.5 sm:p-4 rounded-xl bg-stone-100 border border-stone-300">
                            <span class="text-[9.5px] uppercase font-mono tracking-widest text-[#8A1A28] font-bold block mb-1">
                                {{ $isGerman ? 'Spezialleder & Haptik' : 'Specialty Leathers & Tactile Touch' }}
                            </span>
                            <p class="text-xs text-stone-700 leading-relaxed font-light">
                                @if($isGerman)
                                    Schaf- & Ziegen-Nappa bietet eine seidige, federleichte Haptik für Futter und feine Kartenetuis, während seltene Küstenexoten exklusive Narbenstrukturen für limitierte Maßanfertigungen bieten.
                                @else
                                    Lambskin and goat nappa deliver a silken, featherlight touch for linings and slim cardholders, while rare coastal hides offer distinctive grain textures for limited atelier editions.
                                @endif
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
                                {{ $isGerman ? 'Veredelung & Umweltzertifikate' : 'Finishing & Environmental Standards' }}
                            </span>
                        </div>

                        <h3 class="font-serif text-lg sm:text-xl lg:text-2xl font-bold text-stone-900 mb-2.5 leading-tight">
                            {{ $isGerman ? 'Crazy Horse, Pull-Up & LWG-Zertifizierte Gerbereien' : 'Crazy Horse, Pull-Up & LWG-Certified Tanneries' }}
                        </h3>

                        <!-- Body Text -->
                        <div class="p-3.5 sm:p-4 rounded-xl bg-[#FAF8F5] border border-stone-200 mb-3">
                            <p class="text-xs sm:text-sm text-stone-800 leading-relaxed font-light">
                                @if($isGerman)
                                    Jahrhundertealte Gerbtraditionen in Sialkot und Karachi genießen Weltruf und rangieren direkt nach Italien in Lederqualität. Ausgestattet mit LWG-Zertifizierungen (Leather Working Group) erfüllen diese Meistergerbereien höchste europäische Umwelt- und Qualitätsstandards.
                                @else
                                    Centuries-old tanning traditions in Sialkot and Karachi enjoy worldwide acclaim, standing directly alongside Italy in leather mastery. Certified by the Leather Working Group (LWG), these master tanneries adhere to the highest European environmental and safety protocols.
                                @endif
                            </p>
                        </div>

                        <!-- Handwerkliche Veredelungen Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <div class="p-3 rounded-xl bg-stone-100 border border-stone-200">
                                <span class="text-xs font-serif font-bold text-stone-900 block mb-1">
                                    • {{ $isGerman ? 'Crazy Horse Vollnarbenleder:' : 'Crazy Horse Full-Grain Leather:' }}
                                </span>
                                <p class="text-[11px] text-stone-700 leading-relaxed">
                                    {{ $isGerman ? 'Mit natürlichem Carnaubawachs und organischen Ölen durchtränkt. Kratzer verschwinden durch die Wärme der Hand und entwickeln eine lebendige Vintage-Patina.' : 'Infused with natural carnauba wax and organic oils. Scratches soften and buff away with hand warmth, cultivating a rich vintage patina.' }}
                                </p>
                            </div>

                            <div class="p-3 rounded-xl bg-stone-100 border border-stone-200">
                                <span class="text-xs font-serif font-bold text-stone-900 block mb-1">
                                    • {{ $isGerman ? 'Pull-Up-Anilinleder:' : 'Pull-Up Aniline Leather:' }}
                                </span>
                                <p class="text-[11px] text-stone-700 leading-relaxed">
                                    {{ $isGerman ? 'Zeigt beim Biegen einen dramatischen zweifarbigen Wechsel und legt hellere Untertöne darunter frei.' : 'Displays a dramatic two-tone burst when flexed, revealing lighter organic undertones beneath.' }}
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
                            <span class="text-[9.5px] uppercase font-mono text-[#E5C287] tracking-wider block">{{ $isGerman ? 'Kapitel III' : 'Chapter III' }}</span>
                            <span class="font-serif text-xs font-bold leading-tight block">{{ $isGerman ? 'LWG-Zertifiziert & Biologisches Carnaubawachs' : 'LWG-Certified & Organic Carnauba Wax' }}</span>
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
                            <span class="text-[9.5px] uppercase font-mono text-[#E5C287] tracking-wider block">{{ $isGerman ? 'Kapitel IV' : 'Chapter IV' }}</span>
                            <span class="font-serif text-xs font-bold leading-tight block">{{ $isGerman ? 'Die Hingabe des Ateliers • Luxus in Ihrer Tasche' : 'Atelier Dedication • Luxury in Your Pocket' }}</span>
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
                                {{ $isGerman ? 'Gründungsvision' : 'Founding Vision' }}
                            </span>
                        </div>

                        <h3 class="font-serif text-lg sm:text-xl lg:text-2xl font-bold text-stone-900 mb-2.5 leading-tight">
                            {{ $isGerman ? 'Maison MEHAAJ: Liebe, handgefertigt & die lange Reise' : 'Maison MEHAAJ: Passion, Handcrafted & The Long Journey' }}
                        </h3>

                        <!-- Body Text -->
                        <div class="p-3.5 sm:p-4 rounded-xl bg-[#FAF8F5] border border-stone-200 mb-3">
                            <p class="text-xs sm:text-sm text-stone-800 leading-relaxed font-light">
                                @if($isGerman)
                                    Obwohl MEHAAJ im Jahr 2026 offiziell gegründet wurde, reicht die Vision dahinter seit Jahrzehnten: 50.000 Jahre Ledergeschichte mit moderner europäischer Raffinesse zu verbinden. Jedes einzigartige Stück entsteht im Einklang mit menschlichen Emotionen und zeitlosem Wert.
                                @else
                                    Though formally founded in 2026, the underlying vision spans decades: connecting 50,000 years of leather history with modern European refinement. Each individual piece is sculpted in harmony with human emotion and enduring value.
                                @endif
                            </p>
                        </div>

                        <!-- Atelier Callout -->
                        <div class="p-3.5 sm:p-4 rounded-xl bg-gradient-to-r from-[#240307] to-[#3E0610] text-amber-50 border border-[#C5A16B]/30 shadow-sm">
                            <span class="text-[9.5px] uppercase font-mono tracking-widest text-[#E5C287] font-bold block mb-1">
                                {{ $isGerman ? 'Die Hingabe des Ateliers' : 'The Atelier Dedication' }}
                            </span>
                            <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                                @if($isGerman)
                                    Hinter unserem digitalen Schaufenster schlägt das wahre Herz von Mehaaj: ausgebildete Handwerker, die Tage und Wochen sorgfältiger Handarbeit aufwenden – Zuschneiden, Sattlernaht, Polieren und Formen jedes Stücks kann nur mit echter Hingabe vollbracht werden. Danach tritt jedes Stück eine lange Reise zu Ihnen an, gefertigt, um von Ihnen und Ihren Liebsten ein Leben lang geschätzt zu werden.
                                @else
                                    Behind our digital showcase beats the true heart of Mehaaj: skilled artisans who dedicate days and weeks to painstaking manual craft — precision cutting, saddle-stitching, hand-burnishing, and sculpting each creation with genuine dedication. From our workbench, each creation embarks on its journey to you, built to be cherished for a lifetime.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </div>


    <!-- =========================================================================
         TEIL II: DIE SECHS SÄULEN DER MAISON-LEDERKUNST (DYNAMIC EN/DE)
         ========================================================================= -->
    <section class="py-10 sm:py-14 bg-[#F4EFE6] border-y border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10 reveal">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#38050E]/10 border border-[#38050E]/20 text-[#38050E] text-[10.5px] uppercase tracking-widest font-serif font-bold mb-1.5">
                    {{ $isGerman ? 'Teil II' : 'Part II' }}
                </span>
                <h2 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-bold text-stone-900 tracking-tight">
                    {{ $isGerman ? 'Die sechs Säulen der Maison-Lederkunst' : 'The Six Pillars of Maison Leathercraft' }}
                </h2>
                <p class="text-xs text-stone-600 font-mono uppercase tracking-wider mt-1">
                    {{ $isGerman ? 'Systematik & Materialkunde' : 'Systematics & Material Science' }}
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
                            {{ $isGerman ? 'Säule 01' : 'Pillar 01' }}
                        </span>
                    </div>
                    <h3 class="font-serif text-base font-bold text-white mb-2">
                        {{ $isGerman ? 'Kuhleder · Vollnarbiges Rindleder' : 'Cowhide · Full-Grain Steer Leather' }}
                    </h3>
                    <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                        {{ $isGerman ? 'Leicht, geschmeidig und extrem reißfest. Mit Bienenwachs und Ölen veredelt, reift es zu einem angenehmen bernsteinfarbenen Glanz heran.' : 'Lightweight, supple, and extraordinarily tear-resistant. Finished with organic beeswax and oils, developing an amber glow over time.' }}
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
                            {{ $isGerman ? 'Säule 02' : 'Pillar 02' }}
                        </span>
                    </div>
                    <h3 class="font-serif text-base font-bold text-white mb-2">
                        {{ $isGerman ? 'Pull-Up-Leder · Anilin, zweifarbig' : 'Pull-Up Leather · Aniline Two-Tone' }}
                    </h3>
                    <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                        {{ $isGerman ? 'Gesättigt mit Ölen und Anilinfarben. Beim Biegen wandern die Öle und erzeugen einen faszinierenden zweifarbigen Farbkontrast.' : 'Infused with natural oils and aniline dyes. As the leather flexes, oils shift to reveal dramatic dual-tone lighter organic undertones.' }}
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
                            {{ $isGerman ? 'Säule 03' : 'Pillar 03' }}
                        </span>
                    </div>
                    <h3 class="font-serif text-base font-bold text-white mb-2">
                        {{ $isGerman ? 'Crazy Horse · Wachsgetränkte Patina' : 'Crazy Horse · Wax-Treated Living Patina' }}
                    </h3>
                    <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                        {{ $isGerman ? 'Hochwertiges Vollleder, mit Carnaubawachs heiß versiegelt. Kratzer heilen durch Handwärme und entwickeln eine unverwechselbare Patina.' : 'Premium full-grain leather heat-treated with natural carnauba wax. Scratches soften with body warmth to form a vintage patina.' }}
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
                            {{ $isGerman ? 'Säule 04' : 'Pillar 04' }}
                        </span>
                    </div>
                    <h3 class="font-serif text-base font-bold text-white mb-2">
                        {{ $isGerman ? 'Wasserbüffel · Unzerstörbare Dichte' : 'Water Buffalo · Indestructible Fiber Density' }}
                    </h3>
                    <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                        {{ $isGerman ? 'Gilt weltweit als das widerstandsfähigste Leder. Die dichte Faserstruktur schützt vor Abrieb und garantiert generationenlange Haltbarkeit.' : 'World-renowned as the toughest hide in master saddlery. Dense interlocked fibers resist wear and guarantee generational endurance.' }}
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
                            {{ $isGerman ? 'Säule 05' : 'Pillar 05' }}
                        </span>
                    </div>
                    <h3 class="font-serif text-base font-bold text-white mb-2">
                        {{ $isGerman ? 'Schaf & Lamm · Seidenweiches Nappa' : 'Sheep & Lamb · Silken Cashmere Nappa' }}
                    </h3>
                    <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                        {{ $isGerman ? 'Samtig, anschmiegsam und kaschmirweich. Perfekt für edle Futterstoffe, zarte Kartenetuis und handschmeichelnde Accessoires.' : 'Velvety, supple, and cashmere-soft. Ideal for interior linings, sleek cardholders, and tactile everyday carry accessories.' }}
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
                            {{ $isGerman ? 'Säule 06' : 'Pillar 06' }}
                        </span>
                    </div>
                    <h3 class="font-serif text-base font-bold text-white mb-2">
                        {{ $isGerman ? 'Küste & Exoten · Maßgeschneiderte Zuteilung' : 'Coastal & Exotic · Bespoke Allocations' }}
                    </h3>
                    <p class="text-xs text-amber-100/90 leading-relaxed font-light">
                        {{ $isGerman ? 'Streng limitierte Zuteilungen aus maritimen Handwerkszentren. Gefertigt für exklusive Uhrenarmbänder und maßgeschneiderte Unikate.' : 'Strictly limited allocations from maritime artisanal centers. Sculpted for bespoke watch accessories and custom commissions.' }}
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
                {{ $isGerman ? 'Zeitlose Eleganz • Haute Maroquinerie' : 'Timeless Elegance • Haute Maroquinerie' }}
            </span>
            
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-white mt-1.5 mb-2 leading-tight">
                {{ $isGerman ? 'Erleben Sie Maison MEHAAJ' : 'Experience Maison MEHAAJ' }}
            </h2>
            
            <p class="text-xs sm:text-sm text-amber-100/85 font-light max-w-xl mx-auto leading-relaxed mb-6">
                {{ $isGerman ? 'Entdecken Sie unsere Kollektion handgefertigter Ledergürtel, Bifold-Brieftaschen und Reisetaschen – maßgeschneidert für den anspruchsvollen europäischen Geschmack.' : 'Discover our collection of handcrafted leather belts, bifold wallets, and weekender duffles — sculpted for discerning European tastes.' }}
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a 
                    href="{{ route('shop') }}" 
                    class="w-full sm:w-auto px-6 py-2.5 bg-gradient-to-r from-[#240307] via-[#4A0714] to-[#240307] hover:from-[#35040B] hover:to-[#35040B] text-white text-xs uppercase tracking-wider font-serif font-bold rounded-xl shadow-md border border-[#C5A16B]/40 transition-all active:scale-95 inline-flex items-center justify-center gap-2 cursor-pointer"
                >
                    <span>{{ $isGerman ? 'Kollektion Entdecken' : 'Explore Collection' }}</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                </a>

                <a 
                    href="{{ route('contact') }}" 
                    class="w-full sm:w-auto px-6 py-2.5 bg-white/[0.08] hover:bg-white/[0.15] text-white text-xs uppercase tracking-wider font-semibold rounded-xl border border-white/20 hover:border-[#C5A16B]/60 transition-all inline-flex items-center justify-center gap-2 active:scale-95"
                >
                    <i data-lucide="message-square" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                    <span>{{ $isGerman ? 'Atelier-Concierge Kontaktieren' : 'Contact Atelier Concierge' }}</span>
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
