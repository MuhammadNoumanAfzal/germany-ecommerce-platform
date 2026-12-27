@extends('admin.layouts.app')

@section('title', 'Store Settings | Maison Mehaaj Atelier')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{ step: 1 }">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">Store Settings</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Manage Maison Mehaaj identity, DHL Express policies, and European bank accounts.</p>
        </div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/50 text-[#0E4B3B] dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 w-fit">
            <span>Step <span x-text="step"></span> of 3</span>
        </span>
    </div>

    <!-- Clean Multi-Step Progress Bar (Real SVG Icons) -->
    <div class="grid grid-cols-3 gap-2.5 bg-white dark:bg-[#131920] p-2 rounded-2xl border border-slate-200 dark:border-slate-700/80 shadow-2xs">
        <button type="button" @click="step = 1" class="flex items-center justify-center sm:justify-start gap-2.5 px-4 py-3 rounded-xl text-xs font-semibold transition-all cursor-pointer" :class="step === 1 ? 'bg-[#0E4B3B] text-white shadow-sm' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800'">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span class="hidden sm:inline">1. Brand &amp; Contact</span>
            <span class="sm:hidden">1. Brand</span>
        </button>

        <button type="button" @click="step = 2" class="flex items-center justify-center sm:justify-start gap-2.5 px-4 py-3 rounded-xl text-xs font-semibold transition-all cursor-pointer" :class="step === 2 ? 'bg-[#0E4B3B] text-white shadow-sm' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800'">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            <span class="hidden sm:inline">2. Delivery &amp; Returns</span>
            <span class="sm:hidden">2. Delivery</span>
        </button>

        <button type="button" @click="step = 3" class="flex items-center justify-center sm:justify-start gap-2.5 px-4 py-3 rounded-xl text-xs font-semibold transition-all cursor-pointer" :class="step === 3 ? 'bg-[#0E4B3B] text-white shadow-sm' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800'">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            <span class="hidden sm:inline">3. Bank &amp; Payments</span>
            <span class="sm:hidden">3. Payments</span>
        </button>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-white dark:bg-[#131920] rounded-2xl border border-slate-200 dark:border-slate-700/80 shadow-xs overflow-hidden">
        @csrf

        <!-- STEP 1: BRAND & CONTACT -->
        <div x-show="step === 1" class="p-6 sm:p-8 space-y-6">
            <div class="pb-3 border-b border-slate-100 dark:border-slate-800">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Brand Identity &amp; Contact</h2>
                <p class="text-xs text-slate-500 mt-0.5">Core store details, EUR currency, and German concierge channels.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Store Brand Name</label>
                    <input type="text" name="store_name" value="{{ $settings['store_name'] ?? 'Maison MEHAAJ' }}" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Tagline</label>
                    <input type="text" name="store_tagline" value="{{ $settings['store_tagline'] ?? '' }}" placeholder="Luxury in your pocket" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Currency Symbol</label>
                    <input type="text" name="currency_symbol" value="{{ $settings['currency_symbol'] ?? '€' }}" placeholder="€" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-semibold focus:outline-none focus:border-[#108A68]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Currency Code</label>
                    <input type="text" name="currency_code" value="{{ $settings['currency_code'] ?? 'EUR' }}" placeholder="EUR" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Concierge Email</label>
                    <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" placeholder="concierge@mehaaj.de" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">WhatsApp / Phone Hotline</label>
                    <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" placeholder="+49 30 8965 2410" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Atelier City / Location</label>
                    <input type="text" name="warehouse_city" value="{{ $settings['warehouse_city'] ?? 'Munich, Germany' }}" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Concierge Timing</label>
                    <input type="text" name="store_timing" value="{{ $settings['store_timing'] ?? 'Mon – Sat: 09:00 – 19:00 CET' }}" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Free Shipping Threshold (EUR)</label>
                    <input type="number" name="free_shipping_threshold" value="{{ $settings['free_shipping_threshold'] ?? '0' }}" placeholder="0 for always free DHL Express" class="w-full sm:max-w-xs px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]">
                </div>
            </div>
        </div>

        <!-- STEP 2: DELIVERY & RETURNS -->
        <div x-show="step === 2" x-cloak class="p-6 sm:p-8 space-y-6">
            <div class="pb-3 border-b border-slate-100 dark:border-slate-800">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">DHL Express &amp; EU Return Policies</h2>
                <p class="text-xs text-slate-500 mt-0.5">Shown automatically on product pages and checkout.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Germany Delivery Timeline</label>
                    <input type="text" name="delivery_timeline_metro" value="{{ $settings['delivery_timeline_metro'] ?? '1–2 Business Days (Germany)' }}" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">EU Delivery Timeline</label>
                    <input type="text" name="delivery_timeline_other" value="{{ $settings['delivery_timeline_other'] ?? '2–4 Business Days (Austria, Switzerland & EU)' }}" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Courier &amp; Tracking Note</label>
                    <input type="text" name="delivery_courier_partners" value="{{ $settings['delivery_courier_partners'] ?? 'Dispatched via DHL Express with insured tracking across Germany & the EU.' }}" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Payment &amp; Dispatch Note</label>
                    <textarea name="cod_policy_note" rows="2" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]">{{ $settings['cod_policy_note'] ?? 'Insured DHL Express delivery with 19% statutory German VAT included.' }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Return Window</label>
                    <input type="text" name="exchange_policy_days" value="{{ $settings['exchange_policy_days'] ?? '30-Day EU Return & Exchange Guarantee' }}" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Return Instructions</label>
                    <textarea name="exchange_policy_note" rows="2" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]">{{ $settings['exchange_policy_note'] ?? 'Contact our Munich concierge within 30 days of delivery for complimentary return or exchange.' }}</textarea>
                </div>
            </div>
        </div>

        <!-- STEP 3: BANK & PAYMENTS -->
        <div x-show="step === 3" x-cloak class="p-6 sm:p-8 space-y-5">
            <div class="pb-3 border-b border-slate-100 dark:border-slate-800">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Bank Transfer (SEPA / Sparkasse) &amp; Checkout</h2>
                <p class="text-xs text-slate-500 mt-0.5">Configure your German bank account (IBAN) and payment options.</p>
            </div>

            <!-- SEPA / Sparkasse Bank Transfer -->
            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200 dark:border-slate-700 space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-200 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11M20 10v11M8 14v3M12 14v3M16 14v3"/></svg></span>
                        <div>
                            <div class="text-xs font-bold text-slate-900 dark:text-white">SEPA Bank Transfer (Vorkasse / Sparkasse)</div>
                            <div class="text-[11px] text-slate-500">Receive direct EUR transfers to your Sparkasse IBAN</div>
                        </div>
                    </div>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="payment_bank_enabled" value="1" class="w-4 h-4 accent-[#108A68]" {{ ($settings['payment_bank_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                        <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">Active</span>
                    </label>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 border-t border-slate-200/70 dark:border-slate-800">
                    <input type="text" name="payment_bank_name" value="{{ $settings['payment_bank_name'] ?? 'Sparkasse' }}" placeholder="Bank Name (e.g. Sparkasse)" class="px-3 py-2 text-xs rounded-lg bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                    <input type="text" name="payment_bank_account_title" value="{{ $settings['payment_bank_account_title'] ?? 'MAISON MEHAAJ' }}" placeholder="Account Holder" class="px-3 py-2 text-xs rounded-lg bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                    <input type="text" name="payment_bank_account_number" value="{{ $settings['payment_bank_account_number'] ?? '' }}" placeholder="BIC / SWIFT" class="px-3 py-2 text-xs rounded-lg bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono">
                    <input type="text" name="payment_bank_iban" value="{{ $settings['payment_bank_iban'] ?? '' }}" placeholder="DE89 3704 0044 0532 0130 00" class="sm:col-span-2 px-3 py-2 text-xs rounded-lg bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono uppercase">
                    <input type="text" name="payment_bank_title" value="{{ $settings['payment_bank_title'] ?? 'SEPA Bank Transfer (Vorkasse)' }}" placeholder="Display Title" class="px-3 py-2 text-xs rounded-lg bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                    <input type="text" name="payment_bank_instructions" value="{{ $settings['payment_bank_instructions'] ?? 'Please include your Order Number as payment reference (Verwendungszweck).' }}" placeholder="Instructions" class="sm:col-span-3 px-3 py-2 text-xs rounded-lg bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
            </div>

            <!-- Pay on Delivery (Optional) -->
            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200 dark:border-slate-700 space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950 text-[#0E4B3B] dark:text-emerald-300 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/></svg></span>
                        <div>
                            <div class="text-xs font-bold text-slate-900 dark:text-white">Cash on Delivery (Nachnahme)</div>
                            <div class="text-[11px] text-slate-500">Optional doorstep payment</div>
                        </div>
                    </div>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="payment_cod_enabled" value="1" class="w-4 h-4 accent-[#108A68]" {{ ($settings['payment_cod_enabled'] ?? '0') === '1' ? 'checked' : '' }}>
                        <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">Active</span>
                    </label>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-slate-200/70 dark:border-slate-800">
                    <input type="text" name="payment_cod_title" value="{{ $settings['payment_cod_title'] ?? 'Cash on Delivery' }}" placeholder="Display Title" class="px-3 py-2 text-xs rounded-lg bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                    <input type="text" name="payment_cod_desc" value="{{ $settings['payment_cod_desc'] ?? 'Pay upon DHL Express delivery.' }}" placeholder="Subtitle" class="px-3 py-2 text-xs rounded-lg bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
            </div>
        </div>

        <!-- Step Footer Controls -->
        <div class="px-6 sm:px-8 py-4 bg-slate-50 dark:bg-slate-900/60 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between gap-3">
            <button type="button" x-show="step > 1" @click="step--" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-800 cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                <span>Previous</span>
            </button>
            <div x-show="step === 1"></div>

            <div class="flex items-center gap-2.5">
                <button type="button" x-show="step < 3" @click="step++" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#0E4B3B] hover:bg-[#108A68] text-white text-xs font-semibold cursor-pointer transition-colors">
                    <span>Next Step</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
                <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#108A68] hover:bg-[#0D7356] text-white text-xs font-semibold cursor-pointer transition-colors shadow-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Save Settings</span>
                </button>
            </div>
        </div>
    </form>

</div>
@endsection
