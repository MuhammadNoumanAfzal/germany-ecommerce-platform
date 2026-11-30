@extends('user.layouts.app')

@php
    $rawLang = request()->cookie('mehaaj_lang') ?: ($_COOKIE['mehaaj_lang'] ?? null);
    // Explicitly check for German ('de'); default strictly to English ('en')
    $isGerman = ($rawLang === 'de');
@endphp

@section('title', $isGerman ? 'L\'Art d\'Offrir — Verpackung & Monogramm-Atelier | Maison MEHAAJ' : 'L\'Art d\'Offrir — Luxury Packaging & Monogram Atelier | Maison MEHAAJ')
@section('meta_description', $isGerman ? 'L\'Art d\'Offrir: Entdecken Sie die exklusive Geschenkverpackung von Maison MEHAAJ. Handgegossenes Siegelwachs, Samtschatullen, 24k Heißfolienprägung und Kalligrafie-Karten.' : 'L\'Art d\'Offrir: Discover luxury bespoke packaging by Maison MEHAAJ. Velvet keepsake boxes, genuine wax seal crests, 24k hot foil debossing, and handwritten calligraphy cards.')
@section('canonical', route('packaging'))

@section('content')
<div class="bg-[#FAF7F2] dark:bg-[#100103] text-stone-900 dark:text-stone-100 min-h-screen selection:bg-[#C5A16B]/30 selection:text-white transition-colors duration-300 overflow-x-hidden">

    <!-- Scoped, Guaranteed Styling for Bulletproof Contrast & Visibility -->
    <style>
        /* Base Reveal Animations */
        .reveal-init {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.75s cubic-bezier(0.16, 1, 0.3, 1), transform 0.75s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-visible {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
        .delay-100 { transition-delay: 80ms; }
        .delay-200 { transition-delay: 160ms; }
        .delay-300 { transition-delay: 240ms; }
        .delay-400 { transition-delay: 320ms; }

        /* Hero Balanced Background & Overlay */
        .packaging-hero-wrapper {
            background-color: #1A0408 !important;
            color: #FFFFFF !important;
            position: relative;
        }
        .packaging-hero-overlay {
            background: linear-gradient(180deg, rgba(20, 2, 5, 0.52) 0%, rgba(26, 3, 7, 0.42) 45%, rgba(18, 2, 5, 0.72) 100%),
                        radial-gradient(ellipse at center, transparent 35%, rgba(18, 2, 5, 0.60) 90%) !important;
        }
        .hero-text-shadow {
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.9), 0 1px 3px rgba(0, 0, 0, 0.95);
        }

        /* Live Studio Guaranteed Deep Maroon Section */
        .packaging-studio-section {
            background: linear-gradient(180deg, #140104 0%, #280309 50%, #140104 100%) !important;
            color: #FFFFFF !important;
            position: relative;
        }
        .packaging-studio-card {
            background-color: #1E0308 !important;
            border: 1px solid rgba(197, 161, 107, 0.45) !important;
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.8) !important;
        }

        /* Leather Plaque Simulation Surface */
        .leather-plaque-surface {
            background: radial-gradient(circle at 50% 35%, #380710 0%, #200307 65%, #120103 100%) !important;
            box-shadow: inset 0 2px 4px rgba(255, 255, 255, 0.08), inset 0 -4px 12px rgba(0, 0, 0, 0.9), 0 15px 35px -10px rgba(0, 0, 0, 0.7) !important;
        }

        /* Metallic Gold Foil Dynamic Shine */
        .gold-foil-shine {
            background: linear-gradient(135deg, #FFF9D2 0%, #E5C287 30%, #DDB05B 50%, #FFF0A8 75%, #B88628 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 2px 8px rgba(221, 176, 91, 0.6)) drop-shadow(0 -1px 1px rgba(0, 0, 0, 0.9));
        }

        .silver-foil-shine {
            background: linear-gradient(135deg, #FFFFFF 0%, #F1F5F9 35%, #CBD5E1 60%, #FFFFFF 85%, #94A3B8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 2px 8px rgba(255, 255, 255, 0.5)) drop-shadow(0 -1px 1px rgba(0, 0, 0, 0.9));
        }

        .blind-deboss-effect {
            color: #100103;
            text-shadow: 0 1px 1px rgba(255, 255, 255, 0.15), 0 -2px 3px rgba(0, 0, 0, 0.98);
        }
    </style>

    <!-- ======================= 1. HERO SECTION (MAJESTIC LUXURY HEIGHT & BALANCED BG) ======================= -->
    <section class="packaging-hero-wrapper relative pt-24 pb-20 sm:pt-32 sm:pb-28 min-h-[460px] sm:min-h-[540px] flex items-center justify-center overflow-hidden">
        
        <!-- Atmospheric Background Photography (Lightened & Vivid) -->
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-transform duration-1000 scale-105 pointer-events-none"
             style="background-image: url('{{ asset('images/packaging/hero-packaging.jpg') }}'); opacity: 0.72;">
        </div>

        <!-- Balanced Velvet Maroon Vignette Overlay -->
        <div class="packaging-hero-overlay absolute inset-0 pointer-events-none"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 rounded-full bg-[#C5A16B]/15 blur-3xl pointer-events-none"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 relative z-10 text-center">
            
            <!-- Prestige Pill (Matching Website Font & Size) -->
            <div class="reveal-init inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#180205]/85 backdrop-blur-md border border-[#C5A16B]/50 mb-4 sm:mb-5 shadow-md">
                <i data-lucide="crown" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                <span class="text-[10px] sm:text-[10.5px] font-serif tracking-[0.2em] uppercase text-[#F3E5AB]">
                    {{ $isGerman ? 'L\'Art d\'Offrir • Die Kunst des Schenkens' : 'L\'Art d\'Offrir • The Art of Gifting' }}
                </span>
            </div>

            <!-- Headline (Following Website Layout Font Size) -->
            <h1 class="reveal-init delay-100 font-serif text-2xl sm:text-3xl md:text-4xl lg:text-[42px] font-normal tracking-tight text-white leading-[1.2] max-w-3xl mx-auto hero-text-shadow">
                @if($isGerman)
                    Unvergessliche Präsentation <br class="hidden sm:inline">
                    <span class="italic font-light text-transparent bg-clip-text bg-gradient-to-r from-[#FBE587] via-[#DDB05B] to-[#FDF0A6]">für höchste Ansprüche.</span>
                @else
                    An Unforgettable Presentation <br class="hidden sm:inline">
                    <span class="italic font-light text-transparent bg-clip-text bg-gradient-to-r from-[#FBE587] via-[#DDB05B] to-[#FDF0A6]">for the highest demands.</span>
                @endif
            </h1>

            <!-- Streamlined, Punchy Subtitle -->
            <p class="reveal-init delay-200 mt-3.5 text-xs sm:text-sm text-stone-200/95 max-w-lg mx-auto leading-relaxed font-light hero-text-shadow">
                @if($isGerman)
                    Handgefertigte Lederkreationen verdienen eine Präsentation von bleibendem Wert: Samtschatullen, echtes Siegelwachs und 24k Heißfolienprägung.
                @else
                    Handcrafted leather creations deserve a presentation of lasting value: velvet keepsake boxes, genuine sealing wax, and 24k hot foil stamping.
                @endif
            </p>

            <!-- 4 Trust Pillars (Compact, Clean & 100% Readable) -->
            <div class="reveal-init delay-300 mt-8 grid grid-cols-2 md:grid-cols-4 gap-2.5 max-w-2xl mx-auto text-left">
                <div class="p-2.5 rounded-xl bg-[#1A0206]/90 border border-[#C5A16B]/40 shadow-md flex items-center gap-2">
                    <div class="w-6 h-6 rounded-lg bg-[#C5A16B]/20 flex items-center justify-center shrink-0">
                        <i data-lucide="box" class="w-3 h-3 text-[#E5C287]"></i>
                    </div>
                    <span class="text-[11px] sm:text-xs font-medium text-white">{{ $isGerman ? 'FSC-Festeinband' : 'FSC Hardcover' }}</span>
                </div>

                <div class="p-2.5 rounded-xl bg-[#1A0206]/90 border border-[#C5A16B]/40 shadow-md flex items-center gap-2">
                    <div class="w-6 h-6 rounded-lg bg-[#C5A16B]/20 flex items-center justify-center shrink-0">
                        <i data-lucide="award" class="w-3 h-3 text-[#E5C287]"></i>
                    </div>
                    <span class="text-[11px] sm:text-xs font-medium text-white">{{ $isGerman ? 'Siegel-Wappen' : 'Wax Seal Crest' }}</span>
                </div>

                <div class="p-2.5 rounded-xl bg-[#1A0206]/90 border border-[#C5A16B]/40 shadow-md flex items-center gap-2">
                    <div class="w-6 h-6 rounded-lg bg-[#C5A16B]/20 flex items-center justify-center shrink-0">
                        <i data-lucide="feather" class="w-3 h-3 text-[#E5C287]"></i>
                    </div>
                    <span class="text-[11px] sm:text-xs font-medium text-white">{{ $isGerman ? 'Bütten-Kalligrafie' : 'Laid Calligraphy' }}</span>
                </div>

                <div class="p-2.5 rounded-xl bg-[#1A0206]/90 border border-[#C5A16B]/40 shadow-md flex items-center gap-2">
                    <div class="w-6 h-6 rounded-lg bg-[#C5A16B]/20 flex items-center justify-center shrink-0">
                        <i data-lucide="truck" class="w-3 h-3 text-[#E5C287]"></i>
                    </div>
                    <span class="text-[11px] sm:text-xs font-medium text-white">{{ $isGerman ? 'DHL Express' : 'DHL Express' }}</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================= 2. THE TWO LUXURY BOX TIERS ======================= -->
    <section class="py-16 sm:py-24 max-w-5xl mx-auto px-4 sm:px-6">
        <div class="reveal-init text-center max-w-xl mx-auto mb-12">
            <span class="text-xs uppercase font-mono tracking-[0.25em] text-[#801B2B] dark:text-[#C5A16B] font-bold block mb-1.5">
                {{ $isGerman ? 'Exklusive Manufaktur-Schatullen' : 'Exclusive Atelier Presentation Boxes' }}
            </span>
            <h2 class="font-cinzel text-2xl sm:text-4xl font-bold tracking-tight text-stone-900 dark:text-white">
                {{ $isGerman ? 'Wählen Sie Ihre Schatulle' : 'Choose Your Presentation Box' }}
            </h2>
            <p class="text-xs sm:text-sm text-stone-600 dark:text-stone-400 mt-2">
                {{ $isGerman ? 'Im Checkout oder direkt auf jeder Produktseite mit einem Klick aktivierbar.' : 'Selectable with one click at checkout or directly on any product page.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-7">
            
            <!-- TIER 1: MAISON VELVET MAROON BOX -->
            <div class="reveal-init delay-100 rounded-3xl bg-white dark:bg-[#1A0307] border border-[#E5DDD0] dark:border-[#38070F] shadow-lg overflow-hidden flex flex-col justify-between group hover:border-[#C5A16B] hover:shadow-2xl transition-all duration-300">
                <!-- Box Photography Header -->
                <div class="relative h-60 sm:h-64 overflow-hidden bg-stone-950">
                    <img 
                        src="{{ asset('images/packaging/velvet-box.jpg') }}" 
                        alt="Maison Velvet Maroon Keepsake Box"
                        class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                    
                    <!-- Floating Price & Badge (High-Contrast White & Gold Pills) -->
                    <div class="absolute top-4 left-4 right-4 flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full bg-[#180205] text-[#FAF0CD] text-[10px] font-mono uppercase font-bold tracking-widest border border-[#C5A16B]/60 shadow-md">
                            Signature Atelier
                        </span>
                        <div class="px-3.5 py-1 rounded-full bg-[#C5A16B] text-[#180205] text-xs font-bold font-mono shadow-md">
                            +9,90 €
                        </div>
                    </div>

                    <div class="absolute bottom-4 left-5 right-5 text-white">
                        <h3 class="font-cinzel text-xl sm:text-2xl font-bold text-white drop-shadow-md">
                            Maison Velvet Maroon Box
                        </h3>
                    </div>
                </div>

                <!-- Box Details (Clean, 3 Key Points) -->
                <div class="p-6 space-y-4 flex-1">
                    <p class="text-xs text-stone-700 dark:text-stone-300 leading-relaxed font-normal">
                        @if($isGerman)
                            1200 GSM Festeinband in edlem, tiefrotem Samt, versiegelt mit echtem goldenem Siegelwachs und dunklem Ripsband.
                        @else
                            1200 GSM rigid keepsake box wrapped in deep imperial red velvet, sealed with genuine gold wax crest and espresso grosgrain ribbon.
                        @endif
                    </p>

                    <!-- Clean 3-bullet Highlights -->
                    <div class="space-y-2.5 pt-1 text-xs text-stone-800 dark:text-stone-200">
                        <div class="flex items-center gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3 h-3"></i>
                            </span>
                            <span>{{ $isGerman ? 'Handgegossenes Bienenwachs-Siegel mit Maison-Wappen' : 'Hand-poured genuine beeswax seal with Maison crest' }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3 h-3"></i>
                            </span>
                            <span>{{ $isGerman ? 'Atmungsaktiver Samtstaubbeutel & Ripsband' : 'Breathable velvet dust bag & ribbon inside' }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3 h-3"></i>
                            </span>
                            <span>{{ $isGerman ? 'Handbeschriftete Kalligrafie-Karte auf Büttenpapier' : 'Handwritten calligraphy card on handmade paper' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Footer -->
                <div class="p-5 bg-[#FAF7F2] dark:bg-[#140105] border-t border-stone-200 dark:border-white/5 flex items-center justify-between">
                    <span class="text-[11px] font-mono text-stone-600 dark:text-stone-400">{{ $isGerman ? 'Für alle Accessoires & Gürtel' : 'For all accessories & belts' }}</span>
                    <a href="{{ route('category', 'all') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#801B2B] dark:text-[#C5A16B] hover:translate-x-0.5 transition-transform">
                        <span>{{ $isGerman ? 'Kollektion wählen' : 'Explore Collection' }}</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>

            <!-- TIER 2: HEIRLOOM WOODEN ATELIER BOX -->
            <div class="reveal-init delay-200 rounded-3xl bg-white dark:bg-[#1A0307] border border-[#E5DDD0] dark:border-[#38070F] shadow-lg overflow-hidden flex flex-col justify-between group hover:border-[#C5A16B] hover:shadow-2xl transition-all duration-300">
                <!-- Box Photography Header -->
                <div class="relative h-60 sm:h-64 overflow-hidden bg-stone-950">
                    <img 
                        src="{{ asset('images/packaging/wooden-box.jpg') }}" 
                        alt="Heirloom Wooden Atelier Box"
                        class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                    
                    <!-- Floating Price & Badge (High-Contrast White & Gold Pills) -->
                    <div class="absolute top-4 left-4 right-4 flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full bg-[#180205] text-[#FAF0CD] text-[10px] font-mono uppercase font-bold tracking-widest border border-[#C5A16B]/60 shadow-md">
                            Heirloom Prestige
                        </span>
                        <div class="px-3.5 py-1 rounded-full bg-[#C5A16B] text-[#180205] text-xs font-bold font-mono shadow-md">
                            +19,90 €
                        </div>
                    </div>

                    <div class="absolute bottom-4 left-5 right-5 text-white">
                        <h3 class="font-cinzel text-xl sm:text-2xl font-bold text-white drop-shadow-md">
                            {{ $isGerman ? 'Erbstück-Atelierbox aus Holz' : 'Heirloom Wooden Atelier Box' }}
                        </h3>
                    </div>
                </div>

                <!-- Box Details (Clean, 3 Key Points) -->
                <div class="p-6 space-y-4 flex-1">
                    <p class="text-xs text-stone-700 dark:text-stone-300 leading-relaxed font-normal">
                        @if($isGerman)
                            Massives europäisches Nussholz mit Messingbeschlägen und samtgepolstertem Innenbett. Für die Ewigkeit geschaffen.
                        @else
                            Solid European dark walnut hardwood box with antique brass hardware and plush velvet-cushioned compartment. Built for generations.
                        @endif
                    </p>

                    <!-- Clean 3-bullet Highlights -->
                    <div class="space-y-2.5 pt-1 text-xs text-stone-800 dark:text-stone-200">
                        <div class="flex items-center gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3 h-3"></i>
                            </span>
                            <span>{{ $isGerman ? 'Massives Holzgehäuse mit antiken Messingscharnieren' : 'Solid hardwood case with antique brass hinges' }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3 h-3"></i>
                            </span>
                            <span>{{ $isGerman ? 'Maßgefertigtes Samtbett & nummeriertes Zertifikat' : 'Custom velvet interior bed & master artisan certificate' }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3 h-3"></i>
                            </span>
                            <span>{{ $isGerman ? 'Persönliche Kalligrafie mit individuellem Wunschtext' : 'Personalized calligraphy with your dedicated message' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Footer -->
                <div class="p-5 bg-[#FAF7F2] dark:bg-[#140105] border-t border-stone-200 dark:border-white/5 flex items-center justify-between">
                    <span class="text-[11px] font-mono text-stone-600 dark:text-stone-400">{{ $isGerman ? 'Höchste Exklusivität für Präsente' : 'Ultimate exclusivity for gifts & milestones' }}</span>
                    <a href="{{ route('category', 'all') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#801B2B] dark:text-[#C5A16B] hover:translate-x-0.5 transition-transform">
                        <span>{{ $isGerman ? 'Kollektion wählen' : 'Explore Collection' }}</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- ======================= 3. LIVE INTERACTIVE MONOGRAM WORKSHOP ======================= -->
    <section class="packaging-studio-section py-16 sm:py-24 text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 relative z-10" x-data="{
            interactiveInitials: 'M.A',
            activeFoil: 'gold'
        }">
            <!-- Header (Explicit Gold & Pure White) -->
            <div class="reveal-init text-center max-w-xl mx-auto mb-10">
                <span class="text-xs uppercase font-mono tracking-[0.25em] text-[#E5C287] font-bold block mb-1.5">
                    {{ $isGerman ? 'Live-Atelier Simulator' : 'Live Atelier Simulator' }}
                </span>
                <h2 class="font-cinzel text-2xl sm:text-4xl font-bold tracking-tight text-white hero-text-shadow">
                    {{ $isGerman ? 'Prägung in Echtzeit testen' : 'Test Monogram Debossing in Real Time' }}
                </h2>
                <p class="text-xs sm:text-sm text-stone-300 mt-2 font-light">
                    {{ $isGerman ? 'Geben Sie Ihre Initialen ein und testen Sie die drei Veredelungen auf virtuellem Kalbsleder.' : 'Enter your initials and preview the three foil finishes on virtual calfskin leather.' }}
                </p>
            </div>

            <!-- Interactive Workshop Box (Dark Card with Gold Border) -->
            <div class="reveal-init delay-100 packaging-studio-card rounded-3xl p-6 sm:p-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    
                    <!-- Left: Control Panel -->
                    <div class="lg:col-span-6 space-y-5">
                        <div>
                            <label class="block text-xs font-mono uppercase tracking-wider text-[#FAF0CD] mb-2 font-bold">
                                {{ $isGerman ? '1. Initialen (Max. 4 Zeichen):' : '1. Enter Initials (Max. 4 characters):' }}
                            </label>
                            <input 
                                type="text" 
                                maxlength="4" 
                                x-model="interactiveInitials" 
                                placeholder="e.g. M.A"
                                class="w-full px-4 py-3 rounded-xl bg-black/40 border-2 border-[#C5A16B]/60 text-white placeholder-stone-500 text-lg tracking-[0.3em] font-cinzel font-bold uppercase focus:outline-none focus:ring-2 focus:ring-[#C5A16B]"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-mono uppercase tracking-wider text-[#FAF0CD] mb-2 font-bold">
                                {{ $isGerman ? '2. Veredelung wählen:' : '2. Select Foil Finish:' }}
                            </label>
                            <div class="grid grid-cols-3 gap-2.5">
                                <button 
                                    type="button" 
                                    @click="activeFoil = 'gold'"
                                    class="py-3 px-3 rounded-xl text-xs font-bold border transition-all flex flex-col items-center justify-center gap-1.5 cursor-pointer"
                                    :class="activeFoil === 'gold' ? 'bg-[#C5A16B]/30 border-[#F3E5AB] text-[#F3E5AB] ring-1 ring-[#F3E5AB]' : 'bg-black/30 border-white/15 text-stone-300 hover:text-white'"
                                >
                                    <span class="w-3.5 h-3.5 rounded-full bg-gradient-to-r from-amber-400 to-yellow-200 shadow-sm"></span>
                                    <span>{{ $isGerman ? '24k Blattgold' : '24k Gold Foil' }}</span>
                                </button>
                                <button 
                                    type="button" 
                                    @click="activeFoil = 'silver'"
                                    class="py-3 px-3 rounded-xl text-xs font-bold border transition-all flex flex-col items-center justify-center gap-1.5 cursor-pointer"
                                    :class="activeFoil === 'silver' ? 'bg-white/20 border-white text-white ring-1 ring-white' : 'bg-black/30 border-white/15 text-stone-300 hover:text-white'"
                                >
                                    <span class="w-3.5 h-3.5 rounded-full bg-gradient-to-r from-slate-200 to-gray-400 shadow-sm"></span>
                                    <span>{{ $isGerman ? 'Platin-Silber' : 'Platinum Silver' }}</span>
                                </button>
                                <button 
                                    type="button" 
                                    @click="activeFoil = 'blind'"
                                    class="py-3 px-3 rounded-xl text-xs font-bold border transition-all flex flex-col items-center justify-center gap-1.5 cursor-pointer"
                                    :class="activeFoil === 'blind' ? 'bg-[#4A0A15] border-amber-500 text-amber-200 ring-1 ring-amber-500' : 'bg-black/30 border-white/15 text-stone-300 hover:text-white'"
                                >
                                    <span class="w-3.5 h-3.5 rounded-full bg-[#180205] border border-amber-600 shadow-sm"></span>
                                    <span>{{ $isGerman ? 'Blindprägung' : 'Blind Deboss' }}</span>
                                </button>
                            </div>
                        </div>

                        <p class="text-[11px] text-stone-300 leading-relaxed font-light">
                            @if($isGerman)
                                Geprägt bei 115°C mit 2,5 Tonnen hydraulischem Druck direkt in das Narbenbild unseres Vollnarbenleders — abriebfest für Generationen.
                            @else
                                Hot-stamped at 115°C with 2.5 tons of hydraulic pressure directly into the grain of our full-grain leather — fade-proof for generations.
                            @endif
                        </p>
                    </div>

                    <!-- Right: Pure Calfskin Leather Swatch Plaque -->
                    <div class="lg:col-span-6">
                        <div class="leather-plaque-surface relative rounded-2xl border-2 border-[#C5A16B]/60 p-8 sm:p-12 shadow-2xl flex flex-col items-center justify-center min-h-[230px] overflow-hidden">
                            
                            <!-- Saddle Stitching Border -->
                            <div class="absolute inset-2 sm:inset-3 border border-dashed border-[#C5A16B]/40 rounded-xl pointer-events-none"></div>

                            <!-- 4 Corner Rivets -->
                            <div class="absolute top-4 left-4 w-2 h-2 rounded-full bg-[#C5A16B]/40 shadow-xs pointer-events-none"></div>
                            <div class="absolute top-4 right-4 w-2 h-2 rounded-full bg-[#C5A16B]/40 shadow-xs pointer-events-none"></div>
                            <div class="absolute bottom-4 left-4 w-2 h-2 rounded-full bg-[#C5A16B]/40 shadow-xs pointer-events-none"></div>
                            <div class="absolute bottom-4 right-4 w-2 h-2 rounded-full bg-[#C5A16B]/40 shadow-xs pointer-events-none"></div>

                            <span class="relative z-10 text-[10px] uppercase font-mono tracking-[0.3em] text-[#C5A16B] mb-2 font-bold select-none">
                                Atelier Maison MEHAAJ
                            </span>

                            <!-- Pure Debossed Monogram Render (User Input ONLY) -->
                            <div class="relative z-10 font-cinzel text-5xl sm:text-6xl tracking-[0.3em] font-bold uppercase py-3 select-none transition-all duration-300 min-h-[80px] flex items-center justify-center">
                                <span 
                                    :class="{
                                        'gold-foil-shine': activeFoil === 'gold',
                                        'silver-foil-shine': activeFoil === 'silver',
                                        'blind-deboss-effect': activeFoil === 'blind'
                                    }"
                                    x-text="interactiveInitials.trim() ? interactiveInitials.trim().toUpperCase() : 'M.A'"
                                ></span>
                            </div>

                            <div class="relative z-10 text-[11px] font-mono text-[#E5C287] mt-1 font-bold">
                                <template x-if="activeFoil === 'gold'">
                                    <span>{{ $isGerman ? '24k Heißfolien-Blattgoldprägung' : '24k Hot Foil Gold Stamping' }}</span>
                                </template>
                                <template x-if="activeFoil === 'silver'">
                                    <span>{{ $isGerman ? 'Sterling-Silber Heißfolienprägung' : 'Sterling Silver Foil Stamping' }}</span>
                                </template>
                                <template x-if="activeFoil === 'blind'">
                                    <span>{{ $isGerman ? 'Traditionelle Heiß-Blindprägung ohne Folie' : 'Traditional Heat Blind Debossing (No Foil)' }}</span>
                                </template>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ======================= 4. HOW IT WORKS: 4-STEP JOURNEY ======================= -->
    <section class="py-16 sm:py-24 max-w-5xl mx-auto px-4 sm:px-6">
        <div class="reveal-init text-center max-w-xl mx-auto mb-12">
            <span class="text-xs uppercase font-mono tracking-[0.25em] text-[#801B2B] dark:text-[#C5A16B] font-bold block mb-1.5">
                {{ $isGerman ? 'Ablauf & Übergabe' : 'Order & Unboxing Journey' }}
            </span>
            <h2 class="font-cinzel text-2xl sm:text-4xl font-bold tracking-tight text-stone-900 dark:text-white">
                {{ $isGerman ? 'Der Weg zu Ihrem Unboxing' : 'The Path to Your Unboxing Moment' }}
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            
            <!-- Step 01: Shopping Bag -->
            <div class="reveal-init delay-100 p-6 rounded-2xl bg-white dark:bg-[#1A0307] border border-[#E5DDD0] dark:border-[#38070F] shadow-md relative group hover:border-[#C5A16B] hover:shadow-lg transition-all">
                <span class="text-3xl font-cinzel font-bold text-[#801B2B]/20 dark:text-[#C5A16B]/25 absolute top-4 right-4">01</span>
                <div class="w-10 h-10 rounded-xl bg-[#180205] text-[#E5C287] flex items-center justify-center font-bold mb-4 shadow-sm">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                </div>
                <h3 class="font-cinzel font-bold text-base text-stone-900 dark:text-white">
                    {{ $isGerman ? 'Meisterstück wählen' : 'Choose Masterpiece' }}
                </h3>
                <p class="text-xs text-stone-700 dark:text-stone-300 mt-2 leading-relaxed font-normal">
                    {{ $isGerman ? 'Wählen Sie Ihren Gürtel, Geldbörse oder Tasche aus der Signature-Kollektion.' : 'Select your handcrafted belt, wallet, or duffle bag from our Signature Collection.' }}
                </p>
            </div>

            <!-- Step 02: Monogram Feather / Type -->
            <div class="reveal-init delay-200 p-6 rounded-2xl bg-white dark:bg-[#1A0307] border border-[#E5DDD0] dark:border-[#38070F] shadow-md relative group hover:border-[#C5A16B] hover:shadow-lg transition-all">
                <span class="text-3xl font-cinzel font-bold text-[#801B2B]/20 dark:text-[#C5A16B]/25 absolute top-4 right-4">02</span>
                <div class="w-10 h-10 rounded-xl bg-[#180205] text-[#E5C287] flex items-center justify-center font-bold mb-4 shadow-sm">
                    <i data-lucide="feather" class="w-5 h-5"></i>
                </div>
                <h3 class="font-cinzel font-bold text-base text-stone-900 dark:text-white">
                    {{ $isGerman ? 'Initialen prägen' : 'Custom Monogram' }}
                </h3>
                <p class="text-xs text-stone-700 dark:text-stone-300 mt-2 leading-relaxed font-normal">
                    {{ $isGerman ? 'Wunsch-Initialen eingeben und Veredelung in Blattgold, Silber oder Blindprägung wählen.' : 'Enter your initials and choose 24k gold, silver, or blind heat debossing.' }}
                </p>
            </div>

            <!-- Step 03: Gift Box -->
            <div class="reveal-init delay-300 p-6 rounded-2xl bg-white dark:bg-[#1A0307] border border-[#E5DDD0] dark:border-[#38070F] shadow-md relative group hover:border-[#C5A16B] hover:shadow-lg transition-all">
                <span class="text-3xl font-cinzel font-bold text-[#801B2B]/20 dark:text-[#C5A16B]/25 absolute top-4 right-4">03</span>
                <div class="w-10 h-10 rounded-xl bg-[#180205] text-[#E5C287] flex items-center justify-center font-bold mb-4 shadow-sm">
                    <i data-lucide="gift" class="w-5 h-5"></i>
                </div>
                <h3 class="font-cinzel font-bold text-base text-stone-900 dark:text-white">
                    {{ $isGerman ? 'Schatulle & Widmung' : 'Box & Dedication' }}
                </h3>
                <p class="text-xs text-stone-700 dark:text-stone-300 mt-2 leading-relaxed font-normal">
                    {{ $isGerman ? 'Im Checkout Geschenkverpackung wählen und persönliche Grußkarte verfassen.' : 'Select your keepsake gift box at checkout and write your personalized gift message.' }}
                </p>
            </div>

            <!-- Step 04: DHL Express -->
            <div class="reveal-init delay-400 p-6 rounded-2xl bg-white dark:bg-[#1A0307] border border-[#E5DDD0] dark:border-[#38070F] shadow-md relative group hover:border-[#C5A16B] hover:shadow-lg transition-all">
                <span class="text-3xl font-cinzel font-bold text-[#801B2B]/20 dark:text-[#C5A16B]/25 absolute top-4 right-4">04</span>
                <div class="w-10 h-10 rounded-xl bg-[#180205] text-[#E5C287] flex items-center justify-center font-bold mb-4 shadow-sm">
                    <i data-lucide="truck" class="w-5 h-5"></i>
                </div>
                <h3 class="font-cinzel font-bold text-base text-stone-900 dark:text-white">
                    {{ $isGerman ? 'Versiegelter Versand' : 'Sealed Express Delivery' }}
                </h3>
                <p class="text-xs text-stone-700 dark:text-stone-300 mt-2 leading-relaxed font-normal">
                    {{ $isGerman ? 'Sorgfältig versiegelt und versichert per DHL Express direkt zu Ihnen geliefert.' : 'Carefully packaged, wax-sealed, and insured via DHL Express directly to your address.' }}
                </p>
            </div>

        </div>

        <!-- CTA Bottom -->
        <div class="reveal-init delay-200 mt-12 text-center">
            <a href="{{ route('category', 'all') }}" class="inline-flex items-center gap-3 px-8 py-3.5 rounded-xl bg-[#180205] hover:bg-[#2A040B] text-white text-xs font-mono uppercase tracking-widest font-bold border border-[#C5A16B]/60 shadow-xl shadow-[#180205]/20 transition-all hover:scale-105 active:scale-95">
                <span>{{ $isGerman ? 'Jetzt Kollektion entdecken' : 'Explore Collection Now' }}</span>
                <i data-lucide="arrow-right" class="w-4 h-4 text-[#C5A16B]"></i>
            </a>
        </div>
    </section>

</div>

<!-- Scroll Reveal Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const reveals = document.querySelectorAll('.reveal-init');
    
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('reveal-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.08,
            rootMargin: '0px 0px -30px 0px'
        });

        reveals.forEach(el => observer.observe(el));
    } else {
        reveals.forEach(el => el.classList.add('reveal-visible'));
    }

    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
    }
});
</script>
@endsection
