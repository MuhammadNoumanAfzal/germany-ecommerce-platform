@extends('user.layouts.app')

@php
    $rawLang = request()->cookie('mehaaj_lang') ?: ($_COOKIE['mehaaj_lang'] ?? null);
    $isGerman = ($rawLang === 'de');
    $contactPhone = !empty($storeSettings['contact_phone']) ? $storeSettings['contact_phone'] : '+49 30 8965 2410';
    $waNumber = preg_replace('/[^0-9]/', '', $contactPhone);
    if (empty($waNumber)) {
        $waNumber = '493089652410';
    }
    $contactEmail = !empty($storeSettings['contact_email']) ? $storeSettings['contact_email'] : 'concierge@mehaaj.com';
    $timing = !empty($storeSettings['store_timing']) ? $storeSettings['store_timing'] : 'Mo – Sa: 09:00 – 19:00 Uhr (CET)';
@endphp

@section('title', $isGerman ? 'Atelier-Concierge & Privater Kontakt | Maison MEHAAJ Deutschland' : 'Atelier Concierge & Private Contact | Maison MEHAAJ Germany')
@section('meta_description', $isGerman ? 'Kontaktieren Sie das Maison MEHAAJ Concierge-Team in München & Frankfurt für Maßanfertigungen, Gürtelgrößen-Kalibrierung, Kalbslederpflege und DHL Express Sendungsverfolgung.' : 'Contact the Maison MEHAAJ client concierge desk in Munich & Frankfurt for bespoke belt sizing, calfskin care, DHL Express European dispatch tracking, or private consultations.')
@section('meta_keywords', 'contact maison mehaaj, luxury leather germany, bespoke belt sizing, calfskin customer concierge munich, dhl express leather europe, mehaaj contact')
@section('canonical', route('contact'))
@section('og_type', 'website')
@section('og_image', asset('images/brand/chronicle-artisan-bench.webp'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "ContactPage",
            "@id": "{{ route('contact') }}/#contact",
            "name": "{{ $isGerman ? 'Maison MEHAAJ Atelier-Concierge' : 'Maison MEHAAJ Atelier Concierge' }}",
            "description": "{{ $isGerman ? 'Direkter Kontakt zum Maison MEHAAJ Concierge-Desk in München & Frankfurt für Maßanfertigungen, europäische Sendungsverfolgung und Firmenpräsente.' : 'Direct contact with Maison MEHAAJ client concierge desk in Munich & Frankfurt for bespoke sizing, European tracking, and corporate gifting.' }}",
            "url": "{{ route('contact') }}",
            "mainEntity": {
                "@type": "Organization",
                "name": "Maison MEHAAJ GmbH i.G.",
                "telephone": "+49 30 8965 2410",
                "email": "concierge@mehaaj.com",
                "address": {
                    "@type": "PostalAddress",
                    "streetAddress": "Maximilianstraße 35",
                    "postalCode": "80539",
                    "addressLocality": "München",
                    "addressRegion": "Bayern",
                    "addressCountry": "DE"
                }
            }
        },
        {
            "@type": "BreadcrumbList",
            "@id": "{{ route('contact') }}/#breadcrumb",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "{{ $isGerman ? 'Startseite' : 'Home' }}",
                    "item": "{{ route('home') }}"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "{{ $isGerman ? 'Atelier-Concierge & Kontakt' : 'Atelier Concierge & Contact' }}",
                    "item": "{{ route('contact') }}"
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
         SECTION 1: COMPACT EDITORIAL ATELIER MASTHEAD (DYNAMIC EN / DE)
         ========================================================================= -->
    <section class="relative bg-gradient-to-b from-[#180205] via-[#2A040B] to-[#180205] text-amber-50 py-8 sm:py-10 lg:py-12 overflow-hidden border-b border-[#C5A16B]/30">
        
        <!-- Subtle Ambient Glow -->
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_25%,rgba(197,161,107,0.14)_0,transparent_55%)] pointer-events-none"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_75%,rgba(197,161,107,0.10)_0,transparent_50%)] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                
                <!-- Left Editorial Column (7 Cols) -->
                <div class="lg:col-span-7 space-y-3.5 reveal-left">
                    
                    <!-- Live Munich Status Badge -->
                    <div 
                        x-data="{ 
                            cetTime: '',
                            updateTime() {
                                const now = new Date();
                                const options = { timeZone: 'Europe/Berlin', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
                                this.cetTime = new Intl.DateTimeFormat([], options).format(now);
                            }
                        }" 
                        x-init="updateTime(); setInterval(() => updateTime(), 1000)"
                        class="inline-flex flex-wrap items-center gap-2.5 px-3 py-1.5 rounded-full bg-white/[0.08] backdrop-blur-md border border-[#C5A16B]/40 shadow-xs"
                    >
                        <span class="flex items-center gap-1.5 text-[11px] uppercase tracking-wider text-[#E5C287] font-serif font-bold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                            <span>{{ $isGerman ? 'München Atelier-Concierge' : 'Munich Atelier Concierge' }}</span>
                        </span>
                        <span class="text-amber-200/40 text-[10px]">•</span>
                        <span class="text-[11px] text-amber-200/90 font-mono flex items-center gap-1">
                            <i data-lucide="clock" class="w-3 h-3 text-[#C5A16B]"></i>
                            <span x-text="cetTime || '09:00:00'"></span> {{ $isGerman ? 'Uhr MEZ (Live)' : 'CET (Live)' }}
                        </span>
                        <span class="text-amber-200/40 text-[10px] hidden sm:inline">•</span>
                        <span class="text-[11px] text-emerald-400 font-medium hidden sm:inline">Online</span>
                    </div>

                    <!-- Compact Headline -->
                    <h1 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-tight leading-tight">
                        @if($isGerman)
                            Direkter Dialog mit unserem <br class="hidden sm:inline">
                            <span class="font-serif italic font-normal text-[#E5C287]">Münchner &amp; Frankfurter</span> Atelier.
                        @else
                            Direct Dialogue With Our <br class="hidden sm:inline">
                            <span class="font-serif italic font-normal text-[#E5C287]">Munich &amp; Frankfurt</span> Atelier.
                        @endif
                    </h1>

                    <!-- Paragraph description -->
                    <p class="text-xs sm:text-sm text-amber-100/85 font-light leading-relaxed max-w-xl">
                        {{ $isGerman 
                            ? 'Von der individuellen Gürtelgrößen-Kalibrierung für Maßanzüge bis zur europaweiten DHL Express Sendungsverfolgung – unsere Feintäschner und Logistik-Experten in Deutschland stehen Ihnen zur Seite.' 
                            : 'From bespoke reversible calfskin sizing calibrated to tailored suit trousers, to Pan-European DHL Express dispatch tracking — our master saddlers and logistics desk in Germany are at your service.' }}
                    </p>

                    <!-- Direct Connect Pills Strip -->
                    <div class="pt-2 flex flex-wrap items-center gap-2.5">
                        
                        <!-- WhatsApp VIP -->
                        <a 
                            href="https://wa.me/{{ $waNumber }}?text={{ $isGerman ? 'Guten%20Tag%20Maison%20MEHAAJ%20Concierge,%20ich%20habe%20eine%20Anfrage%20zu%20einer%20Bestellung%20oder%20Gr%C3%B6%C3%9Fenberatung.' : 'Hello%20Maison%20MEHAAJ%20Concierge,%20I%20have%20an%20inquiry%20regarding%20an%20order%20or%20sizing%20consultation.' }}" 
                            target="_blank" 
                            rel="noopener noreferrer"
                            class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-[#25D366] to-[#1ea952] hover:brightness-110 text-white text-xs font-bold tracking-wide shadow-md transition-all flex items-center gap-2 active:scale-95 group"
                        >
                            <i data-lucide="message-square" class="w-3.5 h-3.5 group-hover:scale-110 transition-transform"></i>
                            <span>{{ $isGerman ? 'WhatsApp-Beratung' : 'WhatsApp Consultation' }}</span>
                        </a>

                        <!-- Munich Telephone -->
                        <a 
                            href="tel:{{ $contactPhone }}" 
                            class="px-3.5 py-2 rounded-xl bg-white/[0.08] hover:bg-white/[0.15] border border-white/15 hover:border-[#C5A16B]/60 text-white text-xs font-semibold tracking-wide backdrop-blur-md transition-all flex items-center gap-2 active:scale-95"
                        >
                            <i data-lucide="phone-call" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                            <span class="font-mono">{{ $contactPhone }}</span>
                        </a>

                        <!-- Direct Email -->
                        <a 
                            href="mailto:{{ $contactEmail }}" 
                            class="px-3.5 py-2 rounded-xl bg-white/[0.08] hover:bg-white/[0.15] border border-white/15 hover:border-[#C5A16B]/60 text-white text-xs font-semibold tracking-wide backdrop-blur-md transition-all flex items-center gap-2 active:scale-95"
                        >
                            <i data-lucide="mail" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                            <span>{{ $contactEmail }}</span>
                        </a>

                    </div>

                    <!-- German Quality Pillars Bar -->
                    <div class="pt-2 flex flex-wrap items-center gap-4 text-[11px] text-amber-200/80 font-medium">
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="check-circle" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                            <span>{{ $isGerman ? 'Antwortgarantie' : 'Guaranteed Response' }} <strong class="text-white">&lt; 24h</strong></span>
                        </span>
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="check-circle" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                            <span>{{ $isGerman ? 'DHL Express Deutschland' : 'DHL Express Germany' }} <strong class="text-white">1–2 {{ $isGerman ? 'Tage' : 'Days' }}</strong></span>
                        </span>
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="check-circle" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                            <span>{{ $isGerman ? 'DSGVO-konform nach' : 'GDPR Compliant via' }} <strong class="text-white">Art. 13 &amp; 14</strong></span>
                        </span>
                    </div>

                </div>

                <!-- Right Editorial Visual Card (5 Cols) -->
                <div class="lg:col-span-5 relative reveal-right">
                    
                    <div class="relative rounded-2xl overflow-hidden border border-[#C5A16B]/40 shadow-xl group bg-[#110103]">
                        <!-- Image with reduced compact height -->
                        <img 
                            src="{{ asset('images/brand/chronicle-artisan-bench.webp') }}" 
                            alt="Maison MEHAAJ Master Artisan Workbench Munich"
                            class="w-full h-[220px] sm:h-[250px] lg:h-[280px] object-cover filter brightness-95 group-hover:scale-105 transition-transform duration-700 ease-out"
                            onerror="this.src='{{ asset('images/brand/artisan-craft.webp') }}'"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-[#140103] via-transparent to-transparent opacity-80"></div>

                        <!-- Top Floating Hallmark Pill -->
                        <div class="absolute top-3 left-3 right-3 flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md border border-[#C5A16B]/40 text-[9px] uppercase font-mono tracking-wider text-[#E5C287]">
                                DIN EN ISO 14931
                            </span>
                            <span class="px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md border border-white/15 text-[9px] uppercase font-mono tracking-wider text-amber-100/90">
                                {{ $isGerman ? 'MÜNCHNER ATELIER' : 'MUNICH ATELIER' }}
                            </span>
                        </div>

                        <!-- Bottom Editorial Quote Card -->
                        <div class="absolute bottom-3 inset-x-3 p-3.5 rounded-xl bg-black/75 backdrop-blur-xl border border-white/15 text-white shadow-md">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[10px] uppercase tracking-wider text-[#E5C287] font-serif font-bold">
                                    {{ $isGerman ? 'Traditionelle Sattlerkunst' : 'Ancestral Saddlery Standard' }}
                                </span>
                                <div class="flex items-center gap-0.5 text-[#E5C287]">
                                    <i data-lucide="star" class="w-3 h-3 fill-current"></i>
                                    <i data-lucide="star" class="w-3 h-3 fill-current"></i>
                                    <i data-lucide="star" class="w-3 h-3 fill-current"></i>
                                    <i data-lucide="star" class="w-3 h-3 fill-current"></i>
                                    <i data-lucide="star" class="w-3 h-3 fill-current"></i>
                                </div>
                            </div>
                            <p class="text-[11px] text-amber-100/90 italic font-serif leading-snug">
                                {{ $isGerman 
                                    ? '„Jede Naht ein Bekenntnis zu unkompromittierter deutscher Feintäschnerkunst — ohne Kunststoffe, handpoliert mit Bio-Bienenwachs.“' 
                                    : '“Every stitch a commitment to uncompromised German fine leathercraft — free of synthetics, hand-burnished with organic beeswax.”' }}
                            </p>
                            <div class="mt-1.5 pt-1.5 border-t border-white/10 flex items-center justify-between text-[10px] text-amber-200/70 font-mono">
                                <span>{{ $isGerman ? 'Meisterwerkstatt Maximilianstraße' : 'Master Atelier Maximilianstraße' }}</span>
                                <span>80539 {{ $isGerman ? 'München' : 'Munich' }}</span>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="absolute bottom-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-[#C5A16B]/60 to-transparent"></div>
    </section>


    <!-- =========================================================================
         SECTION 2: COMPACT INTERACTIVE CONCIERGE DOSSIER SUITE (DYNAMIC EN / DE)
         ========================================================================= -->
    <section class="py-8 sm:py-10 bg-[#FAF7F2] relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div 
                x-data="{ 
                    selectedService: 'sizing',
                    selectedSize: '85 cm (34&quot;)',
                    selectedFinish: 'Vegetable-Tanned Calfskin',
                    selectedOrderRef: '',
                    selectedCountry: 'Deutschland',
                    corporateUnits: '10–25 Units',
                    messagePlaceholder: '{{ $isGerman ? 'Bitte beschreiben Sie Ihre Hosenbundweite und die gewünschte Schließen-Optik (Massivmessing oder Palladium-Finish)...' : 'Please describe your tailored trouser waist spec and desired buckle hardware (solid brass or palladium finish)...' }}',
                    
                    setService(key) {
                        this.selectedService = key;
                        if (key === 'sizing') {
                            this.messagePlaceholder = '{{ $isGerman ? 'Bitte beschreiben Sie Ihre Hosenbundweite und die gewünschte Schließen-Optik (Massivmessing oder Palladium-Finish)...' : 'Please describe your tailored trouser waist spec and desired buckle hardware (solid brass or palladium finish)...' }}';
                        } else if (key === 'dispatch') {
                            this.messagePlaceholder = '{{ $isGerman ? 'Bitte geben Sie Ihre Bestellnummer (z. B. MH-DE-1084) und Ihre Lieferadresse in Deutschland oder Europa an...' : 'Please mention your order reference (e.g. MH-DE-1084) and your shipping destination city in Germany or Europe...' }}';
                        } else if (key === 'corporate') {
                            this.messagePlaceholder = '{{ $isGerman ? 'Bitte spezifizieren Sie Ihre Wunschinitialen für die 24k Goldprägung, Liefertermin und Geschenkbox-Optionen...' : 'Please specify custom 24k gold foil initials, delivery target date, and bespoke gift box ribbon preferences...' }}';
                        } else {
                            this.messagePlaceholder = '{{ $isGerman ? 'Wie kann unser Meisteratelier in München Sie bei Ihrer individuellen Anfrage unterstützen?' : 'How may our Munich atelier master artisan assist your custom request today?' }}';
                        }
                    }
                }"
                class="bg-white rounded-2xl border border-[#4A0714]/15 shadow-xl overflow-hidden reveal"
            >
                
                <!-- Section Header Banner with Maroon Top Accent (Compact) -->
                <div class="bg-gradient-to-r from-[#240307] via-[#4A0714] to-[#240307] text-white p-5 sm:p-7 relative overflow-hidden">
                    <div class="absolute -right-10 -bottom-10 w-36 h-36 bg-[#C5A16B]/20 rounded-full blur-2xl pointer-events-none"></div>
                    
                    <div class="max-w-3xl">
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/10 border border-[#C5A16B]/40 text-[#E5C287] text-[10px] uppercase tracking-widest font-serif font-bold mb-2">
                            <span>{{ $isGerman ? 'Atelier-Konsultationsdossier' : 'Atelier Consultation Dossier' }}</span>
                        </div>
                        <h2 class="font-serif text-xl sm:text-2xl lg:text-3xl font-bold tracking-tight text-white mb-1">
                            {{ $isGerman ? 'Wählen Sie Ihr Concierge-Portal' : 'Select Your Concierge Consultation Portal' }}
                        </h2>
                        <p class="text-xs text-amber-100/85 font-light leading-relaxed">
                            {{ $isGerman 
                                ? 'Jede Anfrage wird direkt an den spezialisierten Tisch in München oder Frankfurt mit persönlicher Beratung weitergeleitet.' 
                                : 'Each inquiry is routed directly to the specialized desk in Munich or Frankfurt with personal consultation rights.' }}
                        </p>
                    </div>

                    <!-- 4 Interactive Dossier Selector Tabs (Compact Cards) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5 mt-5">
                        
                        <!-- Tab 1: Bespoke Sizing -->
                        <button 
                            type="button" 
                            @click="setService('sizing')"
                            class="p-3 rounded-xl text-left transition-all duration-200 relative border cursor-pointer focus:outline-none"
                            :class="selectedService === 'sizing' 
                                ? 'bg-white text-stone-900 border-[#C5A16B] shadow-md ring-2 ring-[#C5A16B]/60' 
                                : 'bg-white/10 hover:bg-white/15 text-white border-white/15'"
                        >
                            <div class="flex items-center justify-between mb-1.5">
                                <div class="w-7 h-7 rounded-lg flex items-center justify-center" :class="selectedService === 'sizing' ? 'bg-[#38050E] text-[#E5C287]' : 'bg-white/15 text-amber-200'">
                                    <i data-lucide="scissors" class="w-3.5 h-3.5"></i>
                                </div>
                                <span class="text-[9px] font-mono uppercase tracking-wider font-bold" :class="selectedService === 'sizing' ? 'text-[#8A1A28]' : 'text-amber-200/80'">01</span>
                            </div>
                            <div class="font-serif font-bold text-xs sm:text-sm mb-0.5 leading-snug">
                                {{ $isGerman ? 'Maßgeschneiderte Gürtelgrößen' : 'Bespoke Belt Sizing' }}
                            </div>
                            <p class="text-[10px] leading-relaxed line-clamp-1" :class="selectedService === 'sizing' ? 'text-stone-600' : 'text-amber-200/70'">
                                {{ $isGerman ? 'Präzise Passform für Anzughosen ohne Aufwölbung.' : 'Calibrated fit for tailored trousers with zero bulk.' }}
                            </p>
                        </button>

                        <!-- Tab 2: European Dispatch & DHL -->
                        <button 
                            type="button" 
                            @click="setService('dispatch')"
                            class="p-3 rounded-xl text-left transition-all duration-200 relative border cursor-pointer focus:outline-none"
                            :class="selectedService === 'dispatch' 
                                ? 'bg-white text-stone-900 border-[#C5A16B] shadow-md ring-2 ring-[#C5A16B]/60' 
                                : 'bg-white/10 hover:bg-white/15 text-white border-white/15'"
                        >
                            <div class="flex items-center justify-between mb-1.5">
                                <div class="w-7 h-7 rounded-lg flex items-center justify-center" :class="selectedService === 'dispatch' ? 'bg-[#38050E] text-[#E5C287]' : 'bg-white/15 text-amber-200'">
                                    <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                                </div>
                                <span class="text-[9px] font-mono uppercase tracking-wider font-bold" :class="selectedService === 'dispatch' ? 'text-[#8A1A28]' : 'text-amber-200/80'">02</span>
                            </div>
                            <div class="font-serif font-bold text-xs sm:text-sm mb-0.5 leading-snug">
                                {{ $isGerman ? 'Europaweiter DHL-Expressversand' : 'European DHL Dispatch' }}
                            </div>
                            <p class="text-[10px] leading-relaxed line-clamp-1" :class="selectedService === 'dispatch' ? 'text-stone-600' : 'text-amber-200/70'">
                                {{ $isGerman ? '1–2 Tage Deutschland, versicherte Sendungsverfolgung.' : '1–2 days Germany, insured Frankfurt air tracking.' }}
                            </p>
                        </button>

                        <!-- Tab 3: Corporate Gifting & Monogram -->
                        <button 
                            type="button" 
                            @click="setService('corporate')"
                            class="p-3 rounded-xl text-left transition-all duration-200 relative border cursor-pointer focus:outline-none"
                            :class="selectedService === 'corporate' 
                                ? 'bg-white text-stone-900 border-[#C5A16B] shadow-md ring-2 ring-[#C5A16B]/60' 
                                : 'bg-white/10 hover:bg-white/15 text-white border-white/15'"
                        >
                            <div class="flex items-center justify-between mb-1.5">
                                <div class="w-7 h-7 rounded-lg flex items-center justify-center" :class="selectedService === 'corporate' ? 'bg-[#38050E] text-[#E5C287]' : 'bg-white/15 text-amber-200'">
                                    <i data-lucide="award" class="w-3.5 h-3.5"></i>
                                </div>
                                <span class="text-[9px] font-mono uppercase tracking-wider font-bold" :class="selectedService === 'corporate' ? 'text-[#8A1A28]' : 'text-amber-200/80'">03</span>
                            </div>
                            <div class="font-serif font-bold text-xs sm:text-sm mb-0.5 leading-snug">
                                {{ $isGerman ? 'Exklusive Monogrammierung' : 'Executive Monogramming' }}
                            </div>
                            <p class="text-[10px] leading-relaxed line-clamp-1" :class="selectedService === 'corporate' ? 'text-stone-600' : 'text-amber-200/70'">
                                {{ $isGerman ? '24k Blattgold-Prägung & Luxusboxen (ab 10 Stk).' : '24k gold leaf initials & luxury boxes (from 10 pcs).' }}
                            </p>
                        </button>

                        <!-- Tab 4: 30-Day Guarantee & Care -->
                        <button 
                            type="button" 
                            @click="setService('guarantee')"
                            class="p-3 rounded-xl text-left transition-all duration-200 relative border cursor-pointer focus:outline-none"
                            :class="selectedService === 'guarantee' 
                                ? 'bg-white text-stone-900 border-[#C5A16B] shadow-md ring-2 ring-[#C5A16B]/60' 
                                : 'bg-white/10 hover:bg-white/15 text-white border-white/15'"
                        >
                            <div class="flex items-center justify-between mb-1.5">
                                <div class="w-7 h-7 rounded-lg flex items-center justify-center" :class="selectedService === 'guarantee' ? 'bg-[#38050E] text-[#E5C287]' : 'bg-white/15 text-amber-200'">
                                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                </div>
                                <span class="text-[9px] font-mono uppercase tracking-wider font-bold" :class="selectedService === 'guarantee' ? 'text-[#8A1A28]' : 'text-amber-200/80'">04</span>
                            </div>
                            <div class="font-serif font-bold text-xs sm:text-sm mb-0.5 leading-snug">
                                {{ $isGerman ? '30-Tage EU-Garantie' : '30-Day EU Guarantee' }}
                            </div>
                            <p class="text-[10px] leading-relaxed line-clamp-1" :class="selectedService === 'guarantee' ? 'text-stone-600' : 'text-amber-200/70'">
                                {{ $isGerman ? 'Vor-Ort-Inspektion & Pflege mit Bio-Bienenwachs.' : 'Doorstep inspection & organic beeswax care.' }}
                            </p>
                        </button>

                    </div>

                </div>

                <!-- Main Form Body (Compact Spacing) -->
                <div class="p-5 sm:p-7">
                    
                    <!-- Alert Success -->
                    @if(session('success'))
                        <div class="mb-5 p-4 bg-emerald-50 border border-emerald-300 text-emerald-950 rounded-xl flex items-start gap-3 shadow-xs">
                            <div class="w-8 h-8 rounded-full bg-emerald-200 flex items-center justify-center text-emerald-900 flex-shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <h4 class="font-serif font-bold text-sm text-emerald-900">{{ $isGerman ? 'Anfrage Erfolgreich Übermittelt' : 'Inquiry Successfully Submitted' }}</h4>
                                <p class="text-xs text-emerald-800 mt-0.5 leading-relaxed">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Dynamic Context Banner based on selected Tab -->
                        <div class="p-3.5 rounded-xl bg-[#FAF8F5] border border-stone-200 space-y-3">
                            
                            <!-- Context 1: Sizing Chips -->
                            <div x-show="selectedService === 'sizing'" x-transition>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] uppercase font-bold tracking-wider text-stone-900">
                                        {{ $isGerman ? 'Wählen Sie Ihre Hosenbundweite:' : 'Select Your Trouser Waist Specification:' }}
                                    </span>
                                    <span class="text-[10px] text-stone-500 font-mono">{{ $isGerman ? 'Kalibriert auf das mittlere 3. Loch' : 'Calibrated to center 3rd hole' }}</span>
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="sz in ['75 cm (30&quot;)', '80 cm (32&quot;)', '85 cm (34&quot;)', '90 cm (36&quot;)', '95 cm (38&quot;)', '100 cm (40&quot;)', '105 cm (42&quot;)', '{{ $isGerman ? 'Individuelle Maßanfertigung' : 'Custom Bespoke Fit' }}']" :key="sz">
                                        <button 
                                            type="button" 
                                            @click="selectedSize = sz"
                                            class="px-2.5 py-1 rounded-lg text-xs font-semibold tracking-wide transition-all border cursor-pointer focus:outline-none"
                                            :class="selectedSize === sz 
                                                ? 'bg-[#38050E] text-white border-[#C5A16B] shadow-xs ring-1 ring-[#C5A16B]/40' 
                                                : 'bg-white text-stone-800 border-stone-300 hover:bg-stone-50'"
                                            x-text="sz"
                                        ></button>
                                    </template>
                                </div>
                            </div>

                            <!-- Context 2: Dispatch / Tracking -->
                            <div x-show="selectedService === 'dispatch'" x-transition class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] uppercase font-bold tracking-wider text-stone-900 mb-1">
                                        {{ $isGerman ? 'Bestellnummer (Order Reference):' : 'Order Reference (Bestellnummer):' }}
                                    </label>
                                    <input 
                                        type="text" 
                                        x-model="selectedOrderRef"
                                        placeholder="e.g. MH-DE-1048" 
                                        class="w-full px-3 py-2 bg-white border border-stone-300 rounded-lg text-xs font-mono font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-1 focus:ring-[#C5A16B]"
                                    >
                                </div>
                                <div>
                                    <label class="block text-[11px] uppercase font-bold tracking-wider text-stone-900 mb-1">
                                        {{ $isGerman ? 'Zielland:' : 'Destination Country:' }}
                                    </label>
                                    <select 
                                        x-model="selectedCountry"
                                        class="w-full px-3 py-2 bg-white border border-stone-300 rounded-lg text-xs font-medium text-stone-900 focus:outline-none focus:ring-1 focus:ring-[#C5A16B]"
                                    >
                                        <option value="Deutschland">{{ $isGerman ? 'Deutschland (1–2 Tage DHL Express)' : 'Germany (1–2 Days DHL Express)' }}</option>
                                        <option value="Österreich">{{ $isGerman ? 'Österreich (2 Tage)' : 'Austria (2 Days)' }}</option>
                                        <option value="Schweiz">{{ $isGerman ? 'Schweiz (2–3 Tage zollfrei)' : 'Switzerland (2–3 Days Duty-Free)' }}</option>
                                        <option value="Frankreich">{{ $isGerman ? 'Frankreich (2–3 Tage)' : 'France (2–3 Days)' }}</option>
                                        <option value="Andere EU">{{ $isGerman ? 'Weitere EU-Länder' : 'Other European Countries' }}</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Context 3: Corporate Gifting Units -->
                            <div x-show="selectedService === 'corporate'" x-transition class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] uppercase font-bold tracking-wider text-stone-900 mb-1">
                                        {{ $isGerman ? 'Geschätzte Stückzahl (ab 10 Stück):' : 'Estimated Units (From 10 Pieces):' }}
                                    </label>
                                    <select 
                                        x-model="corporateUnits"
                                        class="w-full px-3 py-2 bg-white border border-stone-300 rounded-lg text-xs font-medium text-stone-900 focus:outline-none focus:ring-1 focus:ring-[#C5A16B]"
                                    >
                                        <option value="10–25 Units">{{ $isGerman ? '10 – 25 Exklusive Geschenksets' : '10 – 25 Executive Gift Sets' }}</option>
                                        <option value="25–50 Units">{{ $isGerman ? '25 – 50 Firmenstücke' : '25 – 50 Corporate Pieces' }}</option>
                                        <option value="50+ Units">{{ $isGerman ? '50+ Jubiläums-Editionen' : '50+ Milestone Celebration Sets' }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] uppercase font-bold tracking-wider text-stone-900 mb-1">
                                        {{ $isGerman ? 'Individuelle Initialen / Monogramm:' : 'Custom Initials / Monogram:' }}
                                    </label>
                                    <input 
                                        type="text" 
                                        placeholder="{{ $isGerman ? 'z. B. 24k Goldprägung: M.v.W.' : 'e.g. 24k Gold Foil: M.v.W.' }}" 
                                        class="w-full px-3 py-2 bg-white border border-stone-300 rounded-lg text-xs font-mono font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-1 focus:ring-[#C5A16B]"
                                    >
                                </div>
                            </div>

                            <!-- Context 4: 30-Day Guarantee info -->
                            <div x-show="selectedService === 'guarantee'" x-transition class="flex items-center gap-2.5 text-xs text-stone-700">
                                <i data-lucide="shield" class="w-4 h-4 text-[#8A1A28] flex-shrink-0"></i>
                                <span>
                                    <strong>{{ $isGerman ? 'EU-Widerrufsrecht:' : 'EU Right of Withdrawal:' }}</strong> 
                                    {{ $isGerman 
                                        ? 'Gemäß BGB § 312g steht Ihnen ein uneingeschränktes 30-Tage-Rückgaberecht mit Vor-Ort-Inspektion zu.' 
                                        : 'Under EU Directive & German Civil Law (BGB § 312g), you enjoy an unconditional 30-day return right with complete doorstep inspection.' }}
                                </span>
                            </div>

                        </div>

                        <!-- Hidden Field for Category -->
                        <input 
                            type="hidden" 
                            name="subject" 
                            :value="'[' + selectedService.toUpperCase() + '] ' + (selectedService === 'sizing' ? 'Bespoke Sizing: ' + selectedSize : (selectedService === 'dispatch' ? 'Dispatch: ' + selectedOrderRef : (selectedService === 'corporate' ? 'Corporate: ' + corporateUnits : '30-Day Protocol')))"
                        >

                        <!-- Client Information Inputs Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                            
                            <!-- Full Name -->
                            <div>
                                <label class="block text-[11px] uppercase tracking-wider font-bold text-stone-900 mb-1">
                                    {{ $isGerman ? 'Vollständiger Name' : 'Your Full Name' }} <span class="text-[#8A1A28]">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                                        <i data-lucide="user" class="w-3.5 h-3.5"></i>
                                    </span>
                                    <input 
                                        type="text" 
                                        name="name" 
                                        value="{{ old('name') }}"
                                        placeholder="{{ $isGerman ? 'z. B. Maximilian von Weber' : 'e.g. Maximilian von Weber' }}" 
                                        class="w-full pl-9 pr-3 py-2 bg-white border @error('name') border-red-500 @else border-stone-300 @enderror rounded-xl text-xs sm:text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-1 focus:ring-[#C5A16B] focus:border-[#C5A16B] transition-all"
                                        required
                                    >
                                </div>
                                @error('name')
                                    <span class="text-red-600 text-[11px] mt-0.5 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Email Address -->
                            <div>
                                <label class="block text-[11px] uppercase tracking-wider font-bold text-stone-900 mb-1">
                                    {{ $isGerman ? 'E-Mail-Adresse' : 'Email Address' }} <span class="text-[#8A1A28]">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                                        <i data-lucide="mail" class="w-3.5 h-3.5"></i>
                                    </span>
                                    <input 
                                        type="email" 
                                        name="email" 
                                        value="{{ old('email') }}"
                                        placeholder="client@example.de" 
                                        class="w-full pl-9 pr-3 py-2 bg-white border @error('email') border-red-500 @else border-stone-300 @enderror rounded-xl text-xs sm:text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-1 focus:ring-[#C5A16B] focus:border-[#C5A16B] transition-all"
                                        required
                                    >
                                </div>
                                @error('email')
                                    <span class="text-red-600 text-[11px] mt-0.5 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Telephone / WhatsApp -->
                            <div>
                                <label class="block text-[11px] uppercase tracking-wider font-bold text-stone-900 mb-1">
                                    {{ $isGerman ? 'Telefon / WhatsApp' : 'Telephone / WhatsApp' }} <span class="text-stone-500 font-normal">({{ $isGerman ? 'EU-Format' : 'EU Format' }})</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                                        <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                                    </span>
                                    <input 
                                        type="tel" 
                                        name="phone" 
                                        value="{{ old('phone') }}"
                                        placeholder="+49 170 1234567" 
                                        class="w-full pl-9 pr-3 py-2 bg-white border border-stone-300 rounded-xl text-xs sm:text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-1 focus:ring-[#C5A16B] focus:border-[#C5A16B] transition-all"
                                    >
                                </div>
                            </div>

                        </div>

                        <!-- Detailed Message Input (Compact rows=3) -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-[11px] uppercase tracking-wider font-bold text-stone-900">
                                    {{ $isGerman ? 'Detaillierte Anfrage-Spezifikation' : 'Detailed Inquiry Specification' }} <span class="text-[#8A1A28]">*</span>
                                </label>
                                <span class="text-[10px] text-stone-500">Min. 10 {{ $isGerman ? 'Zeichen' : 'Characters' }}</span>
                            </div>
                            <textarea 
                                name="message" 
                                rows="3" 
                                :placeholder="messagePlaceholder"
                                class="w-full p-3 bg-white border @error('message') border-red-500 @else border-stone-300 @enderror rounded-xl text-xs sm:text-sm font-medium text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-1 focus:ring-[#C5A16B] focus:border-[#C5A16B] transition-all resize-y leading-relaxed"
                                required
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <span class="text-red-600 text-[11px] mt-0.5 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- German DSGVO Privacy Consent Box (Compact) -->
                        <div class="p-3 rounded-xl bg-[#FAF8F5] border border-stone-200">
                            <label class="flex items-start gap-2.5 cursor-pointer">
                                <input 
                                    type="checkbox" 
                                    required 
                                    class="mt-0.5 w-3.5 h-3.5 rounded border-stone-300 text-[#38050E] focus:ring-[#C5A16B] transition-colors"
                                >
                                <span class="text-[11px] text-stone-700 leading-snug select-none">
                                    @if($isGerman)
                                        Ich erkläre mich mit der Verarbeitung meiner Daten gemäß der 
                                        <a href="{{ route('policy.privacy') }}" target="_blank" class="text-[#38050E] font-bold underline hover:text-[#C5A16B]">Datenschutzerklärung (DSGVO)</a> 
                                        einverstanden. Die Daten werden vertraulich behandelt und nicht an Dritte weitergegeben.
                                    @else
                                        I agree to the processing of my data in accordance with the 
                                        <a href="{{ route('policy.privacy') }}" target="_blank" class="text-[#38050E] font-bold underline hover:text-[#C5A16B]">Privacy Policy (GDPR)</a>. 
                                        Your data is handled with strict confidentiality and never shared with third parties.
                                    @endif
                                </span>
                            </label>
                        </div>

                        <!-- Action Submit Strip -->
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-1">
                            <div class="flex items-center gap-2.5 text-[11px] text-stone-600 font-medium order-2 sm:order-1">
                                <span class="flex items-center gap-1">
                                    <i data-lucide="lock" class="w-3 h-3 text-[#C5A16B]"></i>
                                    <span>256-Bit SSL</span>
                                </span>
                                <span>•</span>
                                <span>{{ $isGerman ? 'München Concierge-Desk' : 'Munich Desk' }}</span>
                            </div>

                            <button 
                                type="submit" 
                                class="w-full sm:w-auto px-6 py-2.5 bg-gradient-to-r from-[#240307] via-[#4A0714] to-[#240307] hover:from-[#35040B] hover:to-[#35040B] text-white text-xs uppercase tracking-wider font-serif font-bold rounded-xl shadow-md transition-all border border-[#C5A16B]/40 flex items-center justify-center gap-2 active:scale-95 group cursor-pointer order-1 sm:order-2"
                            >
                                <span>{{ $isGerman ? 'Dossier an das Atelier Übermitteln' : 'Submit Dossier to Atelier' }}</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#E5C287] group-hover:translate-x-1 transition-transform"></i>
                            </button>
                        </div>

                    </form>

                </div>

            </div>

        </div>
    </section>


    <!-- =========================================================================
         SECTION 3: ARCHITECTURAL ATELIER HUBS (DYNAMIC EN / DE)
         ========================================================================= -->
    <section class="py-8 sm:py-10 bg-white border-y border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-2xl mx-auto mb-6 sm:mb-8 reveal">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#38050E]/10 border border-[#38050E]/20 text-[#38050E] text-[10px] uppercase tracking-widest font-serif font-bold mb-1.5">
                    {{ $isGerman ? 'Deutsche Atelier-Präsenz' : 'German Atelier Presence' }}
                </span>
                <h2 class="font-serif text-xl sm:text-2xl md:text-3xl font-bold text-stone-900 tracking-tight">
                    {{ $isGerman ? 'Zwei Deutsche Standorte' : 'Dual German Operations' }}
                </h2>
                <p class="text-xs text-stone-600 font-light mt-1 leading-relaxed">
                    {{ $isGerman 
                        ? 'Persönlicher Beratungssalon in München und automatisiertes Luftfracht-Logistikzentrum in Frankfurt am Main.' 
                        : 'Client consultation suite in Munich and automated air-freight logistics hub in Frankfurt am Main.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-6">
                
                <!-- Hub 1: Munich Flagship Atelier -->
                <div class="p-5 sm:p-6 rounded-2xl bg-[#FAF7F2] border border-[#4A0714]/15 shadow-sm relative overflow-hidden group hover:border-[#C5A16B]/60 transition-all reveal-left">
                    <div class="flex items-start justify-between mb-3.5">
                        <div class="w-9 h-9 rounded-xl bg-[#38050E] text-[#E5C287] flex items-center justify-center shadow-xs">
                            <i data-lucide="compass" class="w-4 h-4"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-white border border-stone-300 text-[10px] font-mono font-bold text-stone-800">
                            48° 08' 20.8&quot; N, 11° 34' 58.8&quot; E
                        </span>
                    </div>

                    <span class="text-[10px] uppercase tracking-wider text-[#8A1A28] font-serif font-bold block mb-0.5">
                        {{ $isGerman ? 'Privater Anprobe- & Maßtisch' : 'Private Fitting & Sizing Desk' }}
                    </span>
                    <h3 class="font-serif text-lg sm:text-xl font-bold text-stone-900 mb-1.5">
                        Maison MEHAAJ Atelier München
                    </h3>
                    <p class="text-xs text-stone-700 leading-relaxed font-light mb-3">
                        {{ $isGerman 
                            ? 'Im Herzen der Münchner Luxusmeile gelegen. Beherbergt unser Ledermuster-Archiv, den Beratungsraum unserer Feintäschner und die Kalibrierbank für individuelle Gürtelgrößen.' 
                            : 'Located along Munich\'s premier luxury boulevard. Houses our leather swatch archive, master saddler measuring suite, and individual belt sizing calibration bench.' }}
                    </p>

                    <div class="space-y-1.5 pt-3 border-t border-stone-300/80 text-xs text-stone-800">
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-[#C5A16B] flex-shrink-0"></i>
                            <span class="font-medium">Maximilianstraße 35, 80539 München, Germany</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="clock" class="w-3.5 h-3.5 text-[#C5A16B] flex-shrink-0"></i>
                            <span>{{ $timing }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="phone" class="w-3.5 h-3.5 text-[#C5A16B] flex-shrink-0"></i>
                            <a href="tel:{{ $contactPhone }}" class="font-mono font-bold hover:text-[#8A1A28] transition-colors">{{ $contactPhone }}</a>
                        </div>
                    </div>

                    <div class="mt-4 pt-2.5 flex items-center gap-2">
                        <a 
                            href="https://wa.me/{{ $waNumber }}?text={{ $isGerman ? 'Guten%20Tag,%20ich%20m%C3%B6chte%20einen%20pers%C3%B6nlichen%20Termin%20im%20M%C3%BCnchner%20Atelier%20anfragen.' : 'Hello,%20I%20would%20like%20to%20request%20a%20private%20consultation%20appointment%20at%20the%20Munich%20atelier.' }}" 
                            target="_blank"
                            class="inline-flex items-center gap-1.5 text-xs uppercase tracking-wider font-bold text-[#38050E] hover:text-[#C5A16B] transition-colors"
                        >
                            <span>{{ $isGerman ? 'Beratungstermin Vereinbaren' : 'Book Consultation Appointment' }}</span>
                            <i data-lucide="arrow-right" class="w-3 h-3"></i>
                        </a>
                    </div>
                </div>

                <!-- Hub 2: Frankfurt Logistics Gateway -->
                <div class="p-5 sm:p-6 rounded-2xl bg-[#FAF7F2] border border-[#4A0714]/15 shadow-sm relative overflow-hidden group hover:border-[#C5A16B]/60 transition-all reveal-right">
                    <div class="flex items-start justify-between mb-3.5">
                        <div class="w-9 h-9 rounded-xl bg-[#38050E] text-[#E5C287] flex items-center justify-center shadow-xs">
                            <i data-lucide="send" class="w-4 h-4"></i>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-white border border-stone-300 text-[10px] font-mono font-bold text-stone-800">
                            50° 02' 00.1&quot; N, 08° 34' 14.2&quot; E
                        </span>
                    </div>

                    <span class="text-[10px] uppercase tracking-wider text-[#8A1A28] font-serif font-bold block mb-0.5">
                        {{ $isGerman ? 'Europaweiter Expressversand' : 'Pan-European Express Dispatch' }}
                    </span>
                    <h3 class="font-serif text-lg sm:text-xl font-bold text-stone-900 mb-1.5">
                        Logistik-Gateway Frankfurt am Main
                    </h3>
                    <p class="text-xs text-stone-700 leading-relaxed font-light mb-3">
                        {{ $isGerman 
                            ? 'Direkt synchronisiert mit der DHL Express Luftfracht. Klimatisiertes Vollnarbenleder-Zentrallager mit garantierter tagesgleicher Versendung bei Bestelleingang vor 14:00 Uhr MEZ.' 
                            : 'Directly synchronized with DHL Express air cargo. Temperature-controlled full-grain leather storage vault guaranteeing same-day dispatch for orders received before 14:00 CET.' }}
                    </p>

                    <div class="space-y-1.5 pt-3 border-t border-stone-300/80 text-xs text-stone-800">
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="truck" class="w-3.5 h-3.5 text-[#C5A16B] flex-shrink-0"></i>
                            <span class="font-medium">Flughafen Cargo City Süd, 60549 Frankfurt am Main</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="check-circle" class="w-3.5 h-3.5 text-[#C5A16B] flex-shrink-0"></i>
                            <span>{{ $isGerman ? 'Deutschland: 24–48h | Österreich & EU: 2–4 Tage' : 'Germany: 24–48h | Austria & EU: 2–4 Days' }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="mail" class="w-3.5 h-3.5 text-[#C5A16B] flex-shrink-0"></i>
                            <a href="mailto:{{ $contactEmail }}" class="font-mono font-bold hover:text-[#8A1A28] transition-colors">{{ $contactEmail }}</a>
                        </div>
                    </div>

                    <div class="mt-4 pt-2.5 flex items-center gap-2">
                        <a 
                            href="https://wa.me/{{ $waNumber }}?text={{ $isGerman ? 'Guten%20Tag,%20ich%20bitte%20um%20Sendungsverfolgung%20meines%20DHL%20Express%20Pakets.' : 'Hello,%20I%20am%20requesting%20tracking%20assistance%20for%20my%20DHL%20Express%20parcel.' }}" 
                            target="_blank"
                            class="inline-flex items-center gap-1.5 text-xs uppercase tracking-wider font-bold text-[#38050E] hover:text-[#C5A16B] transition-colors"
                        >
                            <span>{{ $isGerman ? 'Express-Sendung mit Concierge Verfolgen' : 'Track Express Parcel with Concierge' }}</span>
                            <i data-lucide="arrow-right" class="w-3 h-3"></i>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- =========================================================================
         SECTION 4: COMPACT GERMAN PROTOCOL & INTERACTIVE FAQ MATRIX (DYNAMIC EN / DE)
         ========================================================================= -->
    <section class="py-8 sm:py-12 bg-gradient-to-b from-[#180205] via-[#2E050D] to-[#180205] text-amber-50 border-b border-[#C5A16B]/30 reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                
                <!-- Left Column: Standards Commitment Statement (5 Cols) -->
                <div class="lg:col-span-5 space-y-3.5 reveal-left">
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/10 border border-[#C5A16B]/40 text-[#E5C287] text-[10px] uppercase tracking-widest font-serif font-bold">
                        <span>{{ $isGerman ? 'Rechtliche Transparenz' : 'Legal Transparency' }}</span>
                    </div>

                    <h2 class="font-serif text-xl sm:text-2xl font-bold text-white tracking-tight leading-tight">
                        {{ $isGerman ? 'Deutsche Handwerkskunst &' : 'German Craftsmanship &' }} <br>
                        <span class="font-serif italic text-[#E5C287] font-normal">{{ $isGerman ? 'Verbraucherschutz.' : 'Consumer Protection.' }}</span>
                    </h2>

                    <p class="text-xs text-amber-100/85 font-light leading-relaxed">
                        {{ $isGerman 
                            ? 'Jede Transaktion, Maßanfrage und Sonderanfertigung erfolgt nach den strengen Vorgaben des Bürgerlichen Gesetzbuches (BGB) und den europäischen Verbraucherschutzrichtlinien.' 
                            : 'Every transaction, measurement inquiry, and bespoke commission is conducted under strict German civil law (BGB) and European consumer transparency guidelines.' }}
                    </p>

                    <!-- 4 Metric Indicators (Compact) -->
                    <div class="grid grid-cols-2 gap-2.5 pt-1">
                        <div class="p-2.5 rounded-xl bg-white/[0.05] border border-white/10">
                            <span class="font-mono text-lg font-bold text-[#E5C287] block">0%</span>
                            <span class="text-[11px] text-amber-200/80 font-medium">{{ $isGerman ? 'PU-Kunststoffe (ISO 14931)' : 'PU Synthetics (ISO 14931)' }}</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-white/[0.05] border border-white/10">
                            <span class="font-mono text-lg font-bold text-[#E5C287] block">1–2 {{ $isGerman ? 'Tage' : 'Days' }}</span>
                            <span class="text-[11px] text-amber-200/80 font-medium">{{ $isGerman ? 'DHL Express Deutschland' : 'DHL Express Germany' }}</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-white/[0.05] border border-white/10">
                            <span class="font-mono text-lg font-bold text-[#E5C287] block">30 {{ $isGerman ? 'Tage' : 'Days' }}</span>
                            <span class="text-[11px] text-amber-200/80 font-medium">{{ $isGerman ? 'Kostenlose Rückgabe' : 'Complimentary Returns' }}</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-white/[0.05] border border-white/10">
                            <span class="font-mono text-lg font-bold text-[#E5C287] block">DSGVO</span>
                            <span class="text-[11px] text-amber-200/80 font-medium">ISO 27001 Frankfurt</span>
                        </div>
                    </div>

                    <!-- Direct Artisan Button -->
                    <div class="pt-2">
                        <a 
                            href="https://wa.me/{{ $waNumber }}?text={{ $isGerman ? 'Guten%20Tag%20Maison%20MEHAAJ,%20ich%20habe%20eine%20spezielle%20Frage%20zu%20Qualit%C3%A4t%20und%20Materialien.' : 'Hello%20Maison%20MEHAAJ,%20I%20have%20a%20specific%20question%20regarding%20leather%20quality%20and%20materials.' }}"
                            target="_blank"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/[0.08] hover:bg-white/[0.14] border border-[#C5A16B]/40 text-[#E5C287] hover:text-white text-xs font-serif font-bold uppercase tracking-wider transition-all"
                        >
                            <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                            <span>{{ $isGerman ? 'Feintäschner via WhatsApp Fragen' : 'Ask Master Artisan on WhatsApp' }}</span>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Interactive Protocol Drawers (7 Cols) -->
                <div 
                    x-data="{ activeProtocol: 1 }" 
                    class="lg:col-span-7 space-y-2.5 reveal-right"
                >
                    
                    <!-- Protocol 1: Doorstep Inspection -->
                    <div class="rounded-xl bg-white/[0.05] border border-white/10 overflow-hidden transition-all duration-200 hover:border-[#C5A16B]/50">
                        <button 
                            type="button" 
                            @click="activeProtocol = activeProtocol === 1 ? null : 1" 
                            class="w-full p-3.5 sm:p-4 text-left flex items-center justify-between gap-3 focus:outline-none cursor-pointer"
                        >
                            <div class="flex items-center gap-3">
                                <span class="w-6 h-6 rounded-lg bg-[#C5A16B]/20 border border-[#C5A16B]/40 flex items-center justify-center font-mono text-[10px] font-bold text-[#E5C287]">
                                    01
                                </span>
                                <span class="font-serif text-xs sm:text-sm font-bold text-white">
                                    {{ $isGerman ? 'Kann ich meine Lederstücke begutachten, bevor ich mich entscheide?' : 'Can I inspect my leather pieces before deciding to keep them?' }}
                                </span>
                            </div>
                            <i 
                                data-lucide="chevron-down" 
                                class="w-4 h-4 text-[#E5C287] transition-transform duration-200 flex-shrink-0"
                                :class="activeProtocol === 1 ? 'rotate-180' : ''"
                            ></i>
                        </button>
                        <div 
                            x-show="activeProtocol === 1" 
                            x-collapse
                            class="px-4 pb-3.5 pt-1 text-xs text-amber-100/90 font-light leading-relaxed border-t border-white/10"
                        >
                            @if($isGerman)
                                Ja, uneingeschränkt. Jede Sendung des Hauses MEHAAJ in Deutschland und der Europäischen Union ist mit einer <strong>30-tägigen Garantie</strong> ausgestattet. Sie können die natürliche Felltextur, den Duft der pflanzlichen Gerbung und die massive Palladium-Schließe in Ruhe zu Hause prüfen. Sollten Sie eine andere Größe oder Ausführung wünschen, veranlasst unser Concierge einen reibungslosen Austausch direkt an Ihrer Haustür.
                            @else
                                Yes, unconditionally. Every Maison MEHAAJ shipment across Germany and the European Union comes with a <strong>30-Day European Guarantee</strong>. You may inspect the natural hair-on hide texture, vegetable-tanned fragrance, and palladium buckle hardware in the comfort of your home. Should you require another size or edition, our complimentary exchange concierge arranges a seamless doorstep exchange.
                            @endif
                        </div>
                    </div>

                    <!-- Protocol 2: Belt Sizing Calibration -->
                    <div class="rounded-xl bg-white/[0.05] border border-white/10 overflow-hidden transition-all duration-200 hover:border-[#C5A16B]/50">
                        <button 
                            type="button" 
                            @click="activeProtocol = activeProtocol === 2 ? null : 2" 
                            class="w-full p-3.5 sm:p-4 text-left flex items-center justify-between gap-3 focus:outline-none cursor-pointer"
                        >
                            <div class="flex items-center gap-3">
                                <span class="w-6 h-6 rounded-lg bg-[#C5A16B]/20 border border-[#C5A16B]/40 flex items-center justify-center font-mono text-[10px] font-bold text-[#E5C287]">
                                    02
                                </span>
                                <span class="font-serif text-xs sm:text-sm font-bold text-white">
                                    {{ $isGerman ? 'Wie wird die Gürtelgröße für europäische Maßanzüge kalibriert?' : 'How is bespoke belt sizing calibrated for tailored European trousers?' }}
                                </span>
                            </div>
                            <i 
                                data-lucide="chevron-down" 
                                class="w-4 h-4 text-[#E5C287] transition-transform duration-200 flex-shrink-0"
                                :class="activeProtocol === 2 ? 'rotate-180' : ''"
                            ></i>
                        </button>
                        <div 
                            x-show="activeProtocol === 2" 
                            x-collapse
                            class="px-4 pb-3.5 pt-1 text-xs text-amber-100/90 font-light leading-relaxed border-t border-white/10"
                        >
                            @if($isGerman)
                                Unsere Gürtelmaße werden vom inneren Anschlag des Dorns bis zum mittleren (dritten) Loch gemessen. Dadurch stehen Ihnen zwei Anpassungslöcher in beide Richtungen zur Verfügung. Wir empfehlen, zwei Zoll (ca. 5 cm) größer als Ihre reguläre Hosenbundweite zu bestellen (z. B. Hosenweite 34 = Gürtelgröße 36). Gerne berät Sie unser WhatsApp-Concierge unter <strong class="text-white font-mono">+49 30 8965 2410</strong> mit Ihren genauen Maßen für eine perfekte Abstimmung.
                            @else
                                Our belt sizing is calibrated from the inner pivot of the buckle prong to the center third hole. This allows two adjustment holes in both directions. We recommend ordering two inches (approx. 5 cm) above your casual trouser waist size (e.g., if you wear size 34 pants, select a size 36 belt). You may also message our WhatsApp concierge at <strong class="text-white font-mono">+49 30 8965 2410</strong> with your trouser waist measurement for instant bespoke calibration.
                            @endif
                        </div>
                    </div>

                    <!-- Protocol 3: Pan-European Dispatch -->
                    <div class="rounded-xl bg-white/[0.05] border border-white/10 overflow-hidden transition-all duration-200 hover:border-[#C5A16B]/50">
                        <button 
                            type="button" 
                            @click="activeProtocol = activeProtocol === 3 ? null : 3" 
                            class="w-full p-3.5 sm:p-4 text-left flex items-center justify-between gap-3 focus:outline-none cursor-pointer"
                        >
                            <div class="flex items-center gap-3">
                                <span class="w-6 h-6 rounded-lg bg-[#C5A16B]/20 border border-[#C5A16B]/40 flex items-center justify-center font-mono text-[10px] font-bold text-[#E5C287]">
                                    03
                                </span>
                                <span class="font-serif text-xs sm:text-sm font-bold text-white">
                                    {{ $isGerman ? 'Wie lange dauern Versand und Zustellung in Deutschland und der EU?' : 'What are the dispatch and delivery times across Germany and the EU?' }}
                                </span>
                            </div>
                            <i 
                                data-lucide="chevron-down" 
                                class="w-4 h-4 text-[#E5C287] transition-transform duration-200 flex-shrink-0"
                                :class="activeProtocol === 3 ? 'rotate-180' : ''"
                            ></i>
                        </button>
                        <div 
                            x-show="activeProtocol === 3" 
                            x-collapse
                            class="px-4 pb-3.5 pt-1 text-xs text-amber-100/90 font-light leading-relaxed border-t border-white/10"
                        >
                            @if($isGerman)
                                Bestellungen vor 14:00 Uhr MEZ werden noch am selben Werktag aus unserem Frankfurter Logistikzentrum versandt. Die Inlandslieferung innerhalb Deutschlands erfolgt in <strong>1–2 Werktagen per DHL Express</strong>. Lieferungen nach Österreich, in die Schweiz, nach Frankreich und in andere EU-Staaten dauern <strong>2–4 Werktage</strong> – inklusive lückenloser Sendungsverfolgung per SMS &amp; E-Mail.
                            @else
                                Orders placed before 14:00 CET are dispatched the same business day from our Frankfurt logistics gateway. Domestic delivery within Germany arrives in <strong>1–2 business days via DHL Express</strong>. Deliveries to Austria, Switzerland, France, and neighboring European countries arrive within <strong>2–4 business days</strong>, fully tracked with direct SMS &amp; email delivery alerts.
                            @endif
                        </div>
                    </div>

                    <!-- Protocol 4: Hair-on Hide & Leather Care -->
                    <div class="rounded-xl bg-white/[0.05] border border-white/10 overflow-hidden transition-all duration-200 hover:border-[#C5A16B]/50">
                        <button 
                            type="button" 
                            @click="activeProtocol = activeProtocol === 4 ? null : 4" 
                            class="w-full p-3.5 sm:p-4 text-left flex items-center justify-between gap-3 focus:outline-none cursor-pointer"
                        >
                            <div class="flex items-center gap-3">
                                <span class="w-6 h-6 rounded-lg bg-[#C5A16B]/20 border border-[#C5A16B]/40 flex items-center justify-center font-mono text-[10px] font-bold text-[#E5C287]">
                                    04
                                </span>
                                <span class="font-serif text-xs sm:text-sm font-bold text-white">
                                    {{ $isGerman ? 'Bestehen alle Stücke aus 100% Vollnarbenleder & Hair-on Kuhfell?' : 'Are all pieces made from 100% full-grain leather & hair-on cowhide?' }}
                                </span>
                            </div>
                            <i 
                                data-lucide="chevron-down" 
                                class="w-4 h-4 text-[#E5C287] transition-transform duration-200 flex-shrink-0"
                                :class="activeProtocol === 4 ? 'rotate-180' : ''"
                            ></i>
                        </button>
                        <div 
                            x-show="activeProtocol === 4" 
                            x-collapse
                            class="px-4 pb-3.5 pt-1 text-xs text-amber-100/90 font-light leading-relaxed border-t border-white/10"
                        >
                            @if($isGerman)
                                Ja, kompromisslos. Wir halten uns streng an die deutsche Qualitätsnorm <strong>DIN EN ISO 14931</strong>. Synthetisches PU-Kunstleder, minderwertiges Spaltleder und chemische Füllstoffe lehnen wir kategorisch ab. Jede Reisetasche verfügt über naturbelassenes, ungeschorenes Kuhfell mit einzigartiger Zeichnung, und unsere Geldbörsen werden ausschließlich aus der obersten Schicht pflanzlich gegerbten Rindleders gefertigt, das atmet und mit der Zeit eine edle Patina entwickelt.
                            @else
                                Yes, unconditionally. We strictly adhere to <strong>DIN EN ISO 14931</strong> German leather quality benchmarks. We reject synthetic PU vinyls, split bonded leather scrap composites, and plastic fillers. Every weekender duffle features 100% authentic unclipped hair-on hide with unique organic patterns, and our wallets are cut exclusively from top-layer vegetable-tanned bovine leather that breathes and matures into a rich personal patina.
                            @endif
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

</div>

@if(session('success'))
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.ZunashAlert) {
                window.ZunashAlert.toast('{{ session('success') }}', 'success');
            }
        });
    </script>
    @endpush
@endif
@endsection
