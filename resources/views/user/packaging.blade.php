@extends('user.layouts.app')

@section('title', 'The Art of Gifting & Luxury Packaging | Maison MEHAAJ Atelier')
@section('meta_description', 'L\'Art d\'Offrir: Entdecken Sie die exklusive Geschenkverpackung von Maison MEHAAJ. Handgegossenes Siegelwachs, Samtschatullen, echte Heißfolienprägung und von Hand kalligrafierte Grußkarten.')
@section('canonical', route('packaging'))

@section('content')
<div class="bg-[#FAF7F2] dark:bg-[#120104] text-stone-900 dark:text-stone-100 min-h-screen selection:bg-[#C5A16B]/30 selection:text-white transition-colors duration-300">

    <!-- ======================= 1. HERO SECTION ======================= -->
    <section class="relative pt-24 pb-20 sm:pt-32 sm:pb-28 overflow-hidden bg-gradient-to-b from-[#180205] via-[#2D040C] to-[#180205] text-white">
        <!-- Luxury Ambient Glow -->
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#C5A16B]/20 via-transparent to-transparent pointer-events-none"></div>
        <div class="absolute -top-24 right-1/4 w-96 h-96 rounded-full bg-[#8A1A28]/20 blur-3xl pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 relative z-10 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/[0.08] backdrop-blur-md border border-[#C5A16B]/40 mb-6 shadow-sm">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                <span class="text-[11px] font-mono tracking-widest uppercase text-[#F3E5AB] font-bold">L'Art d'Offrir • Die Kunst des Schenkens</span>
            </div>

            <h1 class="font-cinzel text-3xl sm:text-5xl md:text-6xl font-bold tracking-tight text-white leading-tight max-w-4xl mx-auto drop-shadow-md">
                Unvergessliche Präsentation <br class="hidden sm:inline">
                <span class="italic font-serif font-normal text-transparent bg-clip-text bg-gradient-to-r from-[#FBE587] via-[#DDB05B] to-[#FDF0A6]">für höchste Ansprüche.</span>
            </h1>

            <p class="mt-6 text-sm sm:text-base text-stone-300 max-w-2xl mx-auto leading-relaxed font-light">
                Ein handgefertigtes Meisterstück aus europäischem Vollnarbenleder verdient eine Verpackung, die Vorfreude zelebriert. Handgegossenes Siegelwachs, tiefroter Samt, 24k Goldprägung und von Hand kalligrafierte Botschaften.
            </p>

            <!-- 4 Trust Pillars -->
            <div class="mt-10 grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 max-w-3xl mx-auto text-left">
                <div class="p-3 rounded-xl bg-white/[0.05] border border-white/10 backdrop-blur-xs flex items-center gap-2.5">
                    <i data-lucide="gift" class="w-4 h-4 text-[#C5A16B] shrink-0"></i>
                    <span class="text-xs font-mono text-stone-200">FSC-Zertifizierter Festeinband</span>
                </div>
                <div class="p-3 rounded-xl bg-white/[0.05] border border-white/10 backdrop-blur-xs flex items-center gap-2.5">
                    <i data-lucide="sparkles" class="w-4 h-4 text-[#C5A16B] shrink-0"></i>
                    <span class="text-xs font-mono text-stone-200">Echtes Siegelwachs mit Wappen</span>
                </div>
                <div class="p-3 rounded-xl bg-white/[0.05] border border-white/10 backdrop-blur-xs flex items-center gap-2.5">
                    <i data-lucide="pen-tool" class="w-4 h-4 text-[#C5A16B] shrink-0"></i>
                    <span class="text-xs font-mono text-stone-200">Kalligrafie auf Büttenpapier</span>
                </div>
                <div class="p-3 rounded-xl bg-white/[0.05] border border-white/10 backdrop-blur-xs flex items-center gap-2.5">
                    <i data-lucide="truck" class="w-4 h-4 text-[#C5A16B] shrink-0"></i>
                    <span class="text-xs font-mono text-stone-200">Versicherter DHL Express Versand</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================= 2. THE TWO LUXURY BOX TIERS ======================= -->
    <section class="py-16 sm:py-24 max-w-6xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs uppercase font-mono tracking-[0.25em] text-[#8A1A28] dark:text-[#C5A16B] font-bold block mb-2">Exklusive Manufaktur-Schatullen</span>
            <h2 class="font-cinzel text-2xl sm:text-4xl font-bold tracking-tight text-stone-900 dark:text-white">
                Wählen Sie Ihre Verpackungs-Klasse
            </h2>
            <p class="text-xs sm:text-sm text-stone-600 dark:text-stone-400 mt-2">
                Bei jedem Einkauf im Checkout oder direkt auf der Produktseite mit einem Klick zubuchbar.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- TIER 1: MAISON VELVET MAROON BOX -->
            <div class="rounded-3xl bg-white dark:bg-[#1C0308] border-2 border-[#C5A16B]/50 shadow-xl overflow-hidden flex flex-col justify-between group hover:border-[#C5A16B] transition-all duration-300">
                <div class="p-7 sm:p-9 space-y-6">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full bg-[#180205] text-[#F3E5AB] text-[10px] font-mono uppercase font-bold tracking-widest border border-[#C5A16B]/40">
                            Signature Atelier Tier
                        </span>
                        <div class="font-cinzel text-xl sm:text-2xl font-bold text-[#8A1A28] dark:text-[#E5C287]">
                            +9,90 €
                        </div>
                    </div>

                    <div>
                        <h3 class="font-cinzel text-2xl font-bold text-stone-950 dark:text-white">
                            Maison Velvet Maroon Box
                        </h3>
                        <p class="text-xs text-stone-600 dark:text-stone-300 mt-2 leading-relaxed">
                            Die ikonische Geschenkbox von Maison MEHAAJ. In edlem, tiefrotem Samt gehalten, verschlossen mit einem handgegossenen goldenen Siegelwachs-Stempel und dunkelbraunem Ripsband.
                        </p>
                    </div>

                    <!-- Feature Checklist -->
                    <div class="space-y-3 pt-2 text-xs text-stone-700 dark:text-stone-300">
                        <div class="flex items-center gap-3">
                            <span class="w-5 h-5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            </span>
                            <span>Handgegossenes goldenes Bienenwachs-Siegel mit Maison-Crest</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-5 h-5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            </span>
                            <span>Atmungsaktiver Samtstaubbeutel (Dust Bag) im Inneren</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-5 h-5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            </span>
                            <span>Von Hand beschriftete Kalligrafie-Karte auf Büttenpapier</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-5 h-5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            </span>
                            <span>Ideal für Gürtel, Geldbörsen, Keycases &amp; Accessoires</span>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-[#FAF7F2] dark:bg-[#140105] border-t border-stone-200 dark:border-white/10 flex items-center justify-between">
                    <span class="text-[11px] font-mono text-stone-500 dark:text-stone-400">Verfügbar für alle Artikel im Checkout</span>
                    <a href="{{ route('category', 'all') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#8A1A28] dark:text-[#C5A16B] hover:underline">
                        <span>Kollektion wählen</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>

            <!-- TIER 2: HEIRLOOM WOODEN ATELIER BOX -->
            <div class="rounded-3xl bg-white dark:bg-[#1C0308] border-2 border-[#C5A16B]/50 shadow-xl overflow-hidden flex flex-col justify-between group hover:border-[#C5A16B] transition-all duration-300">
                <div class="p-7 sm:p-9 space-y-6">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full bg-gradient-to-r from-[#2A050D] to-[#450915] text-[#F3E5AB] text-[10px] font-mono uppercase font-bold tracking-widest border border-[#C5A16B]/60 shadow-xs">
                            Heirloom Prestige Tier
                        </span>
                        <div class="font-cinzel text-xl sm:text-2xl font-bold text-[#8A1A28] dark:text-[#E5C287]">
                            +19,90 €
                        </div>
                    </div>

                    <div>
                        <h3 class="font-cinzel text-2xl font-bold text-stone-950 dark:text-white">
                            Heirloom Wooden Atelier Box
                        </h3>
                        <p class="text-xs text-stone-600 dark:text-stone-300 mt-2 leading-relaxed">
                            Aus massivem europäischem Hartholz gefertigt, dunkel gebeizt und mit massiven Messingscharnieren versehen. Eine Schatulle, die ein Leben lang als Aufbewahrungsort dient.
                        </p>
                    </div>

                    <!-- Feature Checklist -->
                    <div class="space-y-3 pt-2 text-xs text-stone-700 dark:text-stone-300">
                        <div class="flex items-center gap-3">
                            <span class="w-5 h-5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            </span>
                            <span>Massives Holzgehäuse mit antiken Messingbeschlägen</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-5 h-5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            </span>
                            <span>Maßgeschneidertes Samtbett zur passgenauen Einbettung</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-5 h-5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            </span>
                            <span>Nummeriertes Echtheits-Zertifikat des federführenden Feintäschners</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-5 h-5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            </span>
                            <span>Kalligrafie-Botschaft mit individuellem Text Ihrer Wahl</span>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-[#FAF7F2] dark:bg-[#140105] border-t border-stone-200 dark:border-white/10 flex items-center justify-between">
                    <span class="text-[11px] font-mono text-stone-500 dark:text-stone-400">Höchste Exklusivität für Jubiläen &amp; Präsente</span>
                    <a href="{{ route('category', 'all') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#8A1A28] dark:text-[#C5A16B] hover:underline">
                        <span>Kollektion wählen</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- ======================= 3. LIVE INTERACTIVE MONOGRAM WORKSHOP ======================= -->
    <section class="py-16 sm:py-20 bg-gradient-to-b from-[#180205] via-[#2A040B] to-[#180205] text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6" x-data="{
            interactiveInitials: 'M.A',
            activeFoil: 'gold'
        }">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs uppercase font-mono tracking-[0.25em] text-[#C5A16B] font-bold block mb-2">Live-Atelier Simulator</span>
                <h2 class="font-cinzel text-2xl sm:text-4xl font-bold tracking-tight text-white">
                    Erleben Sie Ihre Heißfolienprägung
                </h2>
                <p class="text-xs sm:text-sm text-stone-300 mt-2">
                    Geben Sie Ihre Initialen ein und testen Sie die drei Veredelungen unseres Berliner Meisterateliers in Echtzeit.
                </p>
            </div>

            <!-- Interactive Workshop Box -->
            <div class="bg-black/50 rounded-3xl border border-[#C5A16B]/50 p-6 sm:p-10 shadow-2xl backdrop-blur-md">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    
                    <!-- Left: Control Panel -->
                    <div class="lg:col-span-6 space-y-5">
                        <div>
                            <label class="block text-xs font-mono uppercase tracking-wider text-stone-300 mb-2 font-bold">1. Initialen eingeben (max. 4 Zeichen):</label>
                            <input 
                                type="text" 
                                maxlength="4" 
                                x-model="interactiveInitials" 
                                placeholder="z.B. N.A oder J.K"
                                class="w-full px-4 py-3 rounded-xl bg-white/10 border border-[#C5A16B]/60 text-white placeholder-stone-500 text-lg tracking-[0.3em] font-cinzel font-bold uppercase focus:outline-none focus:ring-2 focus:ring-[#C5A16B]"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-mono uppercase tracking-wider text-stone-300 mb-2 font-bold">2. Veredelung wählen:</label>
                            <div class="grid grid-cols-3 gap-2.5">
                                <button 
                                    type="button" 
                                    @click="activeFoil = 'gold'"
                                    class="py-2.5 px-3 rounded-xl text-xs font-bold border transition-all flex flex-col items-center justify-center gap-1.5"
                                    :class="activeFoil === 'gold' ? 'bg-[#C5A16B]/20 border-[#F3E5AB] text-[#F3E5AB] ring-1 ring-[#F3E5AB]' : 'bg-white/5 border-white/10 text-stone-400 hover:text-white'"
                                >
                                    <span class="w-3.5 h-3.5 rounded-full bg-gradient-to-r from-amber-400 to-yellow-200 shadow-sm"></span>
                                    <span>24k Blattgold</span>
                                </button>
                                <button 
                                    type="button" 
                                    @click="activeFoil = 'silver'"
                                    class="py-2.5 px-3 rounded-xl text-xs font-bold border transition-all flex flex-col items-center justify-center gap-1.5"
                                    :class="activeFoil === 'silver' ? 'bg-white/10 border-white text-white ring-1 ring-white' : 'bg-white/5 border-white/10 text-stone-400 hover:text-white'"
                                >
                                    <span class="w-3.5 h-3.5 rounded-full bg-gradient-to-r from-slate-200 to-gray-400 shadow-sm"></span>
                                    <span>Platin-Silber</span>
                                </button>
                                <button 
                                    type="button" 
                                    @click="activeFoil = 'blind'"
                                    class="py-2.5 px-3 rounded-xl text-xs font-bold border transition-all flex flex-col items-center justify-center gap-1.5"
                                    :class="activeFoil === 'blind' ? 'bg-[#3B0711]/60 border-amber-700 text-amber-200 ring-1 ring-amber-700' : 'bg-white/5 border-white/10 text-stone-400 hover:text-white'"
                                >
                                    <span class="w-3.5 h-3.5 rounded-full bg-[#3B0711] border border-stone-500 shadow-sm"></span>
                                    <span>Blindprägung</span>
                                </button>
                            </div>
                        </div>

                        <p class="text-xs text-stone-400 leading-relaxed font-light">
                            Unsere Buchdruck-Prägestempel werden mit einer Temperatur von 115°C und 2,5 Tonnen hydraulischem Druck tief in das Narbenbild geprägt. Das Resultat ist abriebfest für Generationen.
                        </p>
                    </div>

                    <!-- Right: Live Leather Simulation Plaque -->
                    <div class="lg:col-span-6">
                        <div class="relative rounded-2xl bg-gradient-to-br from-[#2D040C] via-[#1A0105] to-[#0A0002] border-2 border-[#C5A16B]/60 p-8 sm:p-12 shadow-2xl flex flex-col items-center justify-center min-h-[220px] overflow-hidden">
                            <!-- Leather Texture Ambient -->
                            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(197,161,107,0.15)_0,transparent_75%)] pointer-events-none"></div>

                            <span class="text-[10px] uppercase font-mono tracking-[0.25em] text-[#C5A16B] mb-2 font-bold">Atelier München / Berlin</span>

                            <!-- Monogram Text Render -->
                            <div class="font-cinzel text-4xl sm:text-5xl tracking-[0.3em] font-bold uppercase py-4 select-none transition-all duration-300"
                                :class="{
                                    'text-transparent bg-clip-text bg-gradient-to-r from-[#FDF0A6] via-[#DDB05B] to-[#FBE587] drop-shadow-[0_2px_8px_rgba(219,176,91,0.5)]': activeFoil === 'gold',
                                    'text-transparent bg-clip-text bg-gradient-to-r from-[#FFFFFF] via-[#CBD5E1] to-[#E2E8F0] drop-shadow-[0_2px_8px_rgba(255,255,255,0.4)]': activeFoil === 'silver',
                                    'text-[#3B0711] drop-shadow-[0_-1px_2px_rgba(0,0,0,0.95)] shadow-inner': activeFoil === 'blind'
                                }">
                                <span x-text="interactiveInitials.trim() ? interactiveInitials.trim().toUpperCase() : 'M • A'"></span>
                            </div>

                            <div class="text-[11px] font-mono text-[#E5C287] mt-2 font-bold" x-text="activeFoil === 'gold' ? '24k Heißfolien-Blattgoldprägung' : (activeFoil === 'silver' ? 'Sterling-Silber Heißfolienprägung' : 'Traditionelle Heiß-Blindprägung ohne Folie')"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ======================= 4. HOW IT WORKS: 4-STEP JOURNEY ======================= -->
    <section class="py-16 sm:py-24 max-w-6xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs uppercase font-mono tracking-[0.25em] text-[#8A1A28] dark:text-[#C5A16B] font-bold block mb-2">Ablauf &amp; Übergabe</span>
            <h2 class="font-cinzel text-2xl sm:text-4xl font-bold tracking-tight text-stone-900 dark:text-white">
                Der Weg zu Ihrem Unboxing-Moment
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <div class="p-6 rounded-2xl bg-white dark:bg-[#1C0308] border border-stone-200 dark:border-white/10 shadow-sm relative">
                <span class="text-3xl font-cinzel font-bold text-[#8A1A28]/20 dark:text-[#C5A16B]/20 absolute top-4 right-4">01</span>
                <div class="w-10 h-10 rounded-xl bg-[#180205] text-[#E5C287] flex items-center justify-center font-bold mb-4">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                </div>
                <h3 class="font-cinzel font-bold text-base text-stone-900 dark:text-white">Meisterstück wählen</h3>
                <p class="text-xs text-stone-600 dark:text-stone-400 mt-2 leading-relaxed">
                    Wählen Sie Ihren Lieblingsgürtel, Brieftasche oder Weekender aus unserer aktuellen Signature-Kollektion.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-white dark:bg-[#1C0308] border border-stone-200 dark:border-white/10 shadow-sm relative">
                <span class="text-3xl font-cinzel font-bold text-[#8A1A28]/20 dark:text-[#C5A16B]/20 absolute top-4 right-4">02</span>
                <div class="w-10 h-10 rounded-xl bg-[#180205] text-[#E5C287] flex items-center justify-center font-bold mb-4">
                    <i data-lucide="sparkles" class="w-5 h-5"></i>
                </div>
                <h3 class="font-cinzel font-bold text-base text-stone-900 dark:text-white">Monogramm festlegen</h3>
                <p class="text-xs text-stone-600 dark:text-stone-400 mt-2 leading-relaxed">
                    Geben Sie auf der Produktseite Ihre Wunsch-Initialen ein und wählen Sie Blattgold, Silber oder Blindprägung.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-white dark:bg-[#1C0308] border border-stone-200 dark:border-white/10 shadow-sm relative">
                <span class="text-3xl font-cinzel font-bold text-[#8A1A28]/20 dark:text-[#C5A16B]/20 absolute top-4 right-4">03</span>
                <div class="w-10 h-10 rounded-xl bg-[#180205] text-[#E5C287] flex items-center justify-center font-bold mb-4">
                    <i data-lucide="gift" class="w-5 h-5"></i>
                </div>
                <h3 class="font-cinzel font-bold text-base text-stone-900 dark:text-white">Schatulle &amp; Widmung</h3>
                <p class="text-xs text-stone-600 dark:text-stone-400 mt-2 leading-relaxed">
                    Aktivieren Sie im Checkout die Geschenkverpackung und verfassen Sie Ihre handgeschriebene Grußkarte.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-white dark:bg-[#1C0308] border border-stone-200 dark:border-white/10 shadow-sm relative">
                <span class="text-3xl font-cinzel font-bold text-[#8A1A28]/20 dark:text-[#C5A16B]/20 absolute top-4 right-4">04</span>
                <div class="w-10 h-10 rounded-xl bg-[#180205] text-[#E5C287] flex items-center justify-center font-bold mb-4">
                    <i data-lucide="truck" class="w-5 h-5"></i>
                </div>
                <h3 class="font-cinzel font-bold text-base text-stone-900 dark:text-white">Versiegelter DHL Express</h3>
                <p class="text-xs text-stone-600 dark:text-stone-400 mt-2 leading-relaxed">
                    Sorgfältig verpackt und versiegelt wird Ihre Bestellung per DHL Express versichert an Ihre Wunschadresse geliefert.
                </p>
            </div>

        </div>

        <!-- CTA Bottom -->
        <div class="mt-14 text-center">
            <a href="{{ route('category', 'all') }}" class="inline-flex items-center gap-3 px-8 py-4 rounded-xl bg-[#180205] hover:bg-[#2A040B] text-white text-xs font-mono uppercase tracking-widest font-bold border border-[#C5A16B]/60 shadow-xl shadow-[#180205]/20 transition-all hover:scale-105 active:scale-95">
                <span>Jetzt Kollektion entdecken &amp; personalisieren</span>
                <i data-lucide="arrow-right" class="w-4 h-4 text-[#C5A16B]"></i>
            </a>
        </div>
    </section>

</div>
@endsection
