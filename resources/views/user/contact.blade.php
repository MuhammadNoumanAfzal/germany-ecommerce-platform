@extends('user.layouts.app')

@php
    $rawLang = request()->cookie('mehaaj_lang') ?: ($_COOKIE['mehaaj_lang'] ?? null);
    $isGerman = ($rawLang === 'de');
    $contactPhone = !empty($storeSettings['contact_phone']) ? $storeSettings['contact_phone'] : '+49 30 8965 2410';
    $waNumber = preg_replace('/[^0-9]/', '', $contactPhone) ?: '493089652410';
    $contactEmail = !empty($storeSettings['contact_email']) ? $storeSettings['contact_email'] : 'concierge@mehaaj.de';
    $timing = !empty($storeSettings['store_timing']) ? $storeSettings['store_timing'] : ($isGerman ? 'Mo – Sa: 09:00 – 19:00 Uhr (CET)' : 'Mon – Sat: 09:00 – 19:00 CET');
@endphp

@section('title', $isGerman ? 'Client Concierge & Kontakt | Maison MEHAAJ Deutschland' : 'Client Concierge & Contact | Maison MEHAAJ Germany')
@section('meta_description', $isGerman ? 'Kontaktieren Sie den Maison MEHAAJ Concierge in München für Gürtelgrößen, Lederpflege, Firmenpräsente oder DHL Express Versand in Deutschland & der EU.' : 'Contact Maison MEHAAJ Concierge in Munich for bespoke belt sizing, calfskin care, corporate gifting, or DHL Express European support.')
@section('canonical', route('contact'))

@section('content')
<div class="bg-[#FAF8F5] min-h-screen text-stone-900">

    <!-- =========================================================================
         SECTION 1: DARK LUXURY CONCIERGE HERO + 3 QUICK ACTION CARDS (GERMANY)
         ========================================================================= -->
    <div class="relative bg-[#160205] text-white py-14 sm:py-20 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img
                src="{{ asset('images/brand/chronicle-artisan-bench.webp') }}"
                alt="Maison MEHAAJ Atelier"
                class="w-full h-full object-cover"
            >
            <div class="absolute inset-0" style="background: rgba(18, 3, 6, 0.78);"></div>
        </div>
        <div class="absolute inset-0 pointer-events-none" style="background: radial-gradient(ellipse at center, rgba(197,161,107,0.16) 0%, transparent 70%);"></div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 text-center">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 backdrop-blur-md border border-[#C5A16B]/40 text-[#E5C287] text-xs uppercase tracking-widest font-semibold mb-4">
                <span>◈</span>
                <span>{{ $isGerman ? 'Maison MEHAAJ Concierge-Desk · Deutschland' : 'Maison MEHAAJ Client Concierge · Germany' }}</span>
                <span>◈</span>
            </div>

            <h1 class="font-serif text-3xl sm:text-5xl font-bold text-white mb-4 leading-tight tracking-tight">
                {{ $isGerman ? 'Wie dürfen wir Ihnen helfen?' : 'How May We Assist You?' }}
            </h1>

            <p class="text-white/85 max-w-xl mx-auto leading-relaxed mb-10">
                {{ $isGerman
                    ? 'Ob Gürtelgrößen-Beratung, persönliche Gravur, Firmenpräsente oder Fragen zu Ihrer DHL Express Lieferung — unser Münchner Team ist persönlich für Sie da.'
                    : 'Whether you need belt sizing guidance, monogramming advice, corporate gifting, or DHL Express dispatch updates, our Munich concierge team is at your disposal.' }}
            </p>

            <!-- 3 Clean Quick Action Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 max-w-4xl mx-auto text-left" style="gap: 1.25rem;">
                <!-- WhatsApp -->
                <a
                    href="https://wa.me/{{ $waNumber }}?text={{ urlencode($isGerman ? 'Guten Tag Maison MEHAAJ Concierge, ich habe eine Anfrage.' : 'Hello Maison MEHAAJ Concierge, I would like assistance.') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="p-4 rounded-xl backdrop-blur-md transition-all group flex items-center gap-3.5"
                    style="background: rgba(18, 3, 6, 0.62); border: 1px solid rgba(255, 255, 255, 0.2);"
                >
                    <div class="w-10 h-10 rounded-full bg-[#25D366]/20 text-[#25D366] flex items-center justify-center flex-shrink-0">
                        <i data-lucide="message-circle" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5 text-white text-sm font-bold">
                            <span>WhatsApp</span>
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        </div>
                        <span class="text-xs text-white/80 block">{{ $contactPhone }}</span>
                    </div>
                </a>

                <!-- Email -->
                <a
                    href="mailto:{{ $contactEmail }}"
                    class="p-4 rounded-xl backdrop-blur-md transition-all group flex items-center gap-3.5"
                    style="background: rgba(18, 3, 6, 0.62); border: 1px solid rgba(255, 255, 255, 0.2);"
                >
                    <div class="w-10 h-10 rounded-full bg-[#C5A16B]/20 text-[#E5C287] flex items-center justify-center flex-shrink-0">
                        <i data-lucide="mail" class="w-5 h-5"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="text-white text-sm font-bold block">{{ $isGerman ? 'E-Mail Concierge' : 'Email Concierge' }}</span>
                        <span class="text-xs text-white/80 block truncate">{{ $contactEmail }}</span>
                    </div>
                </a>

                <!-- Hours / Munich -->
                <div class="p-4 rounded-xl backdrop-blur-md flex items-center gap-3.5" style="background: rgba(18, 3, 6, 0.62); border: 1px solid rgba(255, 255, 255, 0.2);">
                    <div class="w-10 h-10 rounded-full bg-white/15 text-[#E5C287] flex items-center justify-center flex-shrink-0">
                        <i data-lucide="map-pin" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="text-white text-sm font-bold block">{{ $isGerman ? 'Atelier München' : 'Munich Atelier' }}</span>
                        <span class="text-xs text-white/80 block">Maximilianstraße 35</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         SECTION 2: CLEAN 2-COLUMN MESSAGE FORM & GERMAN ATELIER DETAILS
         ========================================================================= -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            <!-- Left Column: Direct Message Form (7 cols) -->
            <div class="lg:col-span-7 bg-white rounded-2xl border border-[#EAE2D6] p-6 sm:p-8 shadow-xs" x-data="{ selectedTopic: '{{ old('subject', $isGerman ? 'Bestellung & DHL Versand' : 'Order & DHL Delivery') }}' }">
                <div class="mb-6">
                    <h2 class="font-serif text-2xl font-bold text-[#1A0408]">
                        {{ $isGerman ? 'Nachricht an unser Atelier' : 'Send a Direct Message' }}
                    </h2>
                    <p class="text-stone-600 mt-1">
                        {{ $isGerman ? 'Unser Team antwortet Ihnen in der Regel innerhalb von 2 Geschäftsstunden.' : 'Our Munich concierge typically responds within 2 business hours.' }}
                    </p>
                </div>

                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-start gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5"></i>
                        <p class="font-medium">{{ session('success') }}</p>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="hidden" name="subject" :value="selectedTopic">

                    <!-- Topic Pills -->
                    <div>
                        <label class="block font-semibold text-stone-800 mb-2">
                            {{ $isGerman ? 'Worum geht es?' : 'Select a Topic' }}
                        </label>
                        @php
                            $topics = $isGerman
                                ? ['Bestellung & DHL Versand', 'Gürtelgrößen & Pflege', 'Firmenpräsente', 'Allgemeine Anfrage']
                                : ['Order & DHL Delivery', 'Belt Sizing & Care', 'Corporate Gifting', 'General Inquiry'];
                        @endphp
                        <div class="flex flex-wrap gap-2">
                            @foreach($topics as $t)
                                <button
                                    type="button"
                                    @click="selectedTopic = '{{ $t }}'"
                                    class="px-3.5 py-2 rounded-lg text-sm font-medium transition-all cursor-pointer border"
                                    :style="selectedTopic === '{{ $t }}' ? 'background: #2B070E; color: #FFFFFF; border-color: #2B070E;' : 'background: #FAF8F5; color: #44403C; border-color: #E6DFD3;'"
                                >
                                    {{ $t }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contact-name" class="block font-semibold text-stone-800 mb-1.5">
                                {{ $isGerman ? 'Vollständiger Name' : 'Full Name' }} <span class="text-[#8A1A28]">*</span>
                            </label>
                            <input
                                id="contact-name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                placeholder="{{ $isGerman ? 'z. B. Lukas Weber' : 'e.g. Lukas Weber' }}"
                                class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-[#E2DAD0] text-stone-900 placeholder-stone-400 focus:bg-white focus:border-[#2B070E] focus:outline-none"
                            >
                        </div>
                        <div>
                            <label for="contact-email" class="block font-semibold text-stone-800 mb-1.5">
                                {{ $isGerman ? 'E-Mail-Adresse' : 'Email Address' }} <span class="text-[#8A1A28]">*</span>
                            </label>
                            <input
                                id="contact-email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="name@example.de"
                                class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-[#E2DAD0] text-stone-900 placeholder-stone-400 focus:bg-white focus:border-[#2B070E] focus:outline-none"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="contact-phone" class="block font-semibold text-stone-800 mb-1.5">
                            {{ $isGerman ? 'Telefon / WhatsApp (Optional)' : 'Phone / WhatsApp (Optional)' }}
                        </label>
                        <input
                            id="contact-phone"
                            type="tel"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="+49 170 1234567"
                            class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-[#E2DAD0] text-stone-900 placeholder-stone-400 focus:bg-white focus:border-[#2B070E] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="contact-message" class="block font-semibold text-stone-800 mb-1.5">
                            {{ $isGerman ? 'Ihre Nachricht' : 'Your Message' }} <span class="text-[#8A1A28]">*</span>
                        </label>
                        <textarea
                            id="contact-message"
                            name="message"
                            rows="5"
                            required
                            placeholder="{{ $isGerman ? 'Wie können wir Ihnen weiterhelfen?' : 'How can we assist you today?' }}"
                            class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-[#E2DAD0] text-stone-900 placeholder-stone-400 focus:bg-white focus:border-[#2B070E] focus:outline-none resize-none"
                        >{{ old('message') }}</textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full sm:w-auto px-8 py-3.5 rounded-xl text-xs uppercase tracking-[0.16em] font-semibold text-white inline-flex items-center justify-center gap-2 transition-all hover:brightness-115 cursor-pointer"
                        style="background: #2B070E;"
                    >
                        <span>{{ $isGerman ? 'Nachricht absenden' : 'Send Message' }}</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-[#E5C287]"></i>
                    </button>
                </form>
            </div>

            <!-- Right Column: German Atelier Details & EU Guarantees (5 cols) -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-2xl border border-[#EAE2D6] p-6 sm:p-7 space-y-5">
                    <h3 class="font-serif text-xl font-bold text-[#1A0408]">
                        {{ $isGerman ? 'Maison MEHAAJ · Deutschland' : 'Maison MEHAAJ · Germany' }}
                    </h3>

                    <div class="space-y-4">
                        <div class="flex items-start gap-3.5">
                            <i data-lucide="map-pin" class="w-5 h-5 text-[#8A1A28] flex-shrink-0 mt-0.5"></i>
                            <div>
                                <p class="font-semibold text-stone-900">{{ $isGerman ? 'Atelier-Adresse' : 'Atelier Address' }}</p>
                                <p class="text-stone-600">Maximilianstraße 35, 80539 München, Germany</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <i data-lucide="clock" class="w-5 h-5 text-[#8A1A28] flex-shrink-0 mt-0.5"></i>
                            <div>
                                <p class="font-semibold text-stone-900">{{ $isGerman ? 'Servicezeiten' : 'Concierge Hours' }}</p>
                                <p class="text-stone-600">{{ $timing }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <i data-lucide="truck" class="w-5 h-5 text-[#8A1A28] flex-shrink-0 mt-0.5"></i>
                            <div>
                                <p class="font-semibold text-stone-900">{{ $isGerman ? 'Versand & Rückgabe' : 'Shipping & Returns' }}</p>
                                <p class="text-stone-600">
                                    {{ $isGerman
                                        ? 'Kostenloser DHL Express Versand (1–2 Werktage) & 30 Tage Rückgaberecht innerhalb der EU.'
                                        : 'Complimentary DHL Express (1–2 business days) & 30-day returns across Germany & the EU.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EU Legal & Trust Card -->
                <div class="bg-white rounded-2xl border border-[#EAE2D6] p-6 space-y-3">
                    <h4 class="font-serif text-base font-bold text-[#1A0408]">
                        {{ $isGerman ? 'DSGVO & Käuferschutz' : 'GDPR & Buyer Protection' }}
                    </h4>
                    <p class="text-stone-600">
                        {{ $isGerman
                            ? 'Alle Preise inkl. 19% gesetzlicher MwSt. Ihre Daten werden streng gemäß DSGVO verarbeitet und niemals an Dritte weitergegeben.'
                            : 'All prices include 19% statutory German VAT. Your inquiry is handled strictly under EU GDPR privacy standards.' }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
