@extends('admin.layouts.app')

@section('title', 'Packaging & Art of Gifting | Maison Mehaaj Control Center')

@section('content')
<div class="space-y-6" x-data="{
    activeTab: 'boxes',
    testInitials: 'M.K',
    testFoil: 'gold',
    testProduct: 'The Royal Reversible Calfskin Belt'
}">

    <!-- Header & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="font-cinzel text-2xl sm:text-3xl font-bold text-espresso-950 dark:text-white">
                    Packaging & Art of Gifting
                </h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-widest bg-[#801B2B]/15 text-[#801B2B] dark:text-[#E5C287] border border-[#801B2B]/30">
                    Bespoke Atelier
                </span>
            </div>
            <p class="text-xs text-[#8F8379] dark:text-[#A09387] mt-1">
                Manage luxury presentation boxes, unboxing inclusions, hot-stamped foil finishes, and initial monogramming rules.
            </p>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-center">
            <a 
                href="{{ url('/packaging') }}" 
                target="_blank"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white dark:bg-[#1E0308] hover:bg-[#FAF6F0] text-[#781D28] dark:text-[#E5C287] font-semibold text-xs border border-[#E5DDD0] dark:border-[#4A0E17] shadow-2xs transition-all"
            >
                <i data-lucide="external-link" class="w-3.5 h-3.5 text-gold-500"></i>
                <span>Live Gifting Page</span>
            </a>

            <a 
                href="{{ route('admin.products.create') }}" 
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#2A040B] hover:bg-[#4A0E17] text-white font-semibold text-xs shadow-md active:scale-95 transition-all border border-gold-400/30"
            >
                <i data-lucide="plus" class="w-4 h-4 text-gold-400"></i>
                <span>+ Add Product with Packaging</span>
            </a>
        </div>
    </div>

    <!-- Quick Metrics -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="p-4 rounded-2xl bg-white dark:bg-[#1A0307] border border-[#ECE6DE] dark:border-[#38070F] shadow-2xs">
            <div class="flex items-center justify-between">
                <div class="text-[10px] font-bold uppercase tracking-wider text-[#8F8379]">Gift Orders</div>
                <i data-lucide="gift" class="w-4 h-4 text-tan-600"></i>
            </div>
            <div class="font-cinzel text-2xl font-bold text-espresso-950 dark:text-white mt-1">
                {{ $giftOrdersCount }}
            </div>
            <p class="text-[10px] text-[#A09387] mt-0.5">Orders with keepsake boxes</p>
        </div>

        <div class="p-4 rounded-2xl bg-white dark:bg-[#1A0307] border border-[#ECE6DE] dark:border-[#38070F] shadow-2xs">
            <div class="flex items-center justify-between">
                <div class="text-[10px] font-bold uppercase tracking-wider text-[#C5A16B]">Bespoke Monograms</div>
                <i data-lucide="sparkles" class="w-4 h-4 text-[#C5A16B]"></i>
            </div>
            <div class="font-cinzel text-2xl font-bold text-[#C5A16B] mt-1">
                {{ $monogramOrdersCount }}
            </div>
            <p class="text-[10px] text-[#A09387] mt-0.5">Engraved initials crafted</p>
        </div>

        <div class="p-4 rounded-2xl bg-white dark:bg-[#1A0307] border border-[#ECE6DE] dark:border-[#38070F] shadow-2xs">
            <div class="flex items-center justify-between">
                <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Gifting Revenue</div>
                <i data-lucide="euro" class="w-4 h-4 text-emerald-600"></i>
            </div>
            <div class="font-cinzel text-2xl font-bold text-emerald-600 mt-1">
                €{{ number_format($packagingRevenue + $monogramRevenue, 2) }}
            </div>
            <p class="text-[10px] text-[#A09387] mt-0.5">Boxes & monogram upsells</p>
        </div>

        <div class="p-4 rounded-2xl bg-white dark:bg-[#1A0307] border border-[#ECE6DE] dark:border-[#38070F] shadow-2xs">
            <div class="flex items-center justify-between">
                <div class="text-[10px] font-bold uppercase tracking-wider text-[#781D28] dark:text-[#E5C287]">Eligible Catalog</div>
                <i data-lucide="shopping-bag" class="w-4 h-4 text-[#781D28] dark:text-[#E5C287]"></i>
            </div>
            <div class="font-cinzel text-2xl font-bold text-espresso-950 dark:text-white mt-1">
                {{ $monogrammableProductsCount }}
            </div>
            <p class="text-[10px] text-[#A09387] mt-0.5">Creations with engraving</p>
        </div>
    </div>

    <!-- How it Works Notification Banner -->
    <div class="p-4 rounded-2xl bg-gradient-to-r from-[#2A040B] to-[#4A0E17] text-white border border-[#C5A16B]/30 shadow-md flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-[#C5A16B]/20 border border-[#C5A16B]/40 flex items-center justify-center shrink-0">
                <i data-lucide="package" class="w-5 h-5 text-[#E5C287]"></i>
            </div>
            <div>
                <h3 class="font-cinzel text-sm font-bold text-[#FAF6F0]">Product Wizard Integration Active (Step 5)</h3>
                <p class="text-xs text-[#E5DDD0]/80 mt-0.5">
                    Har product create ya edit karte waqt <strong>Step 5: Packaging & Monogramming</strong> ke zariye aap har product ke liye specific boxes aur initial engraving enable kar sakte hain.
                </p>
            </div>
        </div>
        <a 
            href="{{ route('admin.products.create') }}" 
            class="whitespace-nowrap px-3.5 py-1.5 rounded-lg bg-[#C5A16B] hover:bg-[#E5C287] text-[#180205] font-bold text-xs transition-all shadow-xs"
        >
            Try Step 5 in Wizard &rarr;
        </a>
    </div>

    <!-- Main Section: 3 Luxury Presentation Boxes -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="font-cinzel text-lg font-bold text-espresso-950 dark:text-white">
                    Official Presentation Box Tiers
                </h2>
                <p class="text-xs text-[#8F8379] dark:text-[#A09387]">
                    These 3 bespoke box options are selectable during product creation and customer checkout.
                </p>
            </div>
            <span class="text-xs font-semibold text-tan-600">3 Tiers Standardized</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach($boxes as $box)
            <div class="rounded-2xl bg-white dark:bg-[#1A0307] border {{ $box['popular'] ? 'border-[#C5A16B] shadow-md ring-1 ring-[#C5A16B]/40' : 'border-[#ECE6DE] dark:border-[#38070F] shadow-2xs' }} overflow-hidden flex flex-col">
                <!-- Box Header with Badge -->
                <div class="p-5 border-b border-[#ECE6DE] dark:border-[#2C060B] bg-[#FAF8F5] dark:bg-[#200409]">
                    <div class="flex items-center justify-between mb-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $box['popular'] ? 'bg-[#801B2B] text-white' : 'bg-tan-100 text-tan-800 dark:bg-[#341219] dark:text-tan-300' }}">
                            {{ $box['badge'] }}
                        </span>
                        <div class="font-cinzel text-lg font-bold text-espresso-950 dark:text-white">
                            @if($box['price'] > 0)
                                +{{ $box['currency'] }}{{ number_format($box['price'], 2) }}
                            @else
                                <span class="text-emerald-600 dark:text-emerald-400">Included Free</span>
                            @endif
                        </div>
                    </div>
                    <h3 class="font-cinzel text-base font-bold text-espresso-950 dark:text-white">
                        {{ $box['name'] }}
                    </h3>
                    <p class="text-xs text-[#8F8379] dark:text-[#A09387] mt-0.5">
                        {{ $box['tagline'] }}
                    </p>
                </div>

                <!-- Box Details -->
                <div class="p-5 space-y-4 flex-1">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-[#A09387] mb-1">
                            Materials & Construction
                        </div>
                        <p class="text-xs text-espresso-900 dark:text-[#E8DDD4] leading-relaxed">
                            {{ $box['material'] }}
                        </p>
                    </div>

                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-[#A09387] mb-2">
                            Included In Unboxing Experience
                        </div>
                        <ul class="space-y-1.5">
                            @foreach($box['inclusions'] as $inc)
                            <li class="flex items-center gap-2 text-xs text-espresso-850 dark:text-[#D5C7BA]">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-600 shrink-0"></i>
                                <span>{{ $inc }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Box Card Footer -->
                <div class="p-4 border-t border-[#ECE6DE] dark:border-[#2C060B] bg-[#FAF8F5]/50 dark:bg-[#1E0308] flex items-center justify-between">
                    <div class="flex items-center gap-1.5 text-xs text-emerald-600 dark:text-emerald-400 font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Active in Atelier
                    </div>
                    <span class="text-[11px] font-mono text-[#8F8379]">ID: {{ $box['id'] }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Monogramming & Engraving Studio Preview -->
    <div class="p-6 rounded-2xl bg-white dark:bg-[#1A0307] border border-[#ECE6DE] dark:border-[#38070F] shadow-2xs">
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 pb-6 border-b border-[#ECE6DE] dark:border-[#2C060B]">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-cinzel text-lg font-bold text-espresso-950 dark:text-white">
                        Bespoke Initial Engraving & Foil Studio
                    </h2>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#C5A16B]/20 text-[#C5A16B] border border-[#C5A16B]/40">
                        Live Simulation
                    </span>
                </div>
                <p class="text-xs text-[#8F8379] dark:text-[#A09387] mt-1">
                    Preview how customer monogram initials are rendered on product pages with 24k Gold, Sterling Silver, and Blind Heated Debossing.
                </p>
            </div>

            <!-- Foil Finish Radios -->
            <div class="flex items-center gap-2 bg-[#FAF8F5] dark:bg-[#25050C] p-1.5 rounded-xl border border-[#ECE6DE] dark:border-[#4A0E17]">
                <button 
                    type="button"
                    @click="testFoil = 'gold'"
                    :class="testFoil === 'gold' ? 'bg-[#C5A16B] text-[#180205] shadow-xs font-bold' : 'text-[#6C635B] dark:text-[#C5B7AB] hover:text-black'"
                    class="px-3 py-1.5 rounded-lg text-xs transition-all flex items-center gap-1.5"
                >
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400 border border-amber-600"></span>
                    24k Gold Foil
                </button>
                <button 
                    type="button"
                    @click="testFoil = 'silver'"
                    :class="testFoil === 'silver' ? 'bg-[#D1D5DB] text-[#180205] shadow-xs font-bold' : 'text-[#6C635B] dark:text-[#C5B7AB] hover:text-black'"
                    class="px-3 py-1.5 rounded-lg text-xs transition-all flex items-center gap-1.5"
                >
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-300 border border-slate-400"></span>
                    Sterling Silver
                </button>
                <button 
                    type="button"
                    @click="testFoil = 'blind'"
                    :class="testFoil === 'blind' ? 'bg-[#3A1016] text-[#E5C287] shadow-xs font-bold' : 'text-[#6C635B] dark:text-[#C5B7AB] hover:text-black'"
                    class="px-3 py-1.5 rounded-lg text-xs transition-all flex items-center gap-1.5"
                >
                    <span class="w-2.5 h-2.5 rounded-full bg-[#1A0307] border border-[#55101B]"></span>
                    Blind Deboss
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6">
            <!-- Left: Interactive Test Inputs -->
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-espresso-900 dark:text-white uppercase tracking-wider mb-1.5">
                        Test Customer Initials
                    </label>
                    <input 
                        type="text" 
                        x-model="testInitials" 
                        maxlength="4"
                        placeholder="e.g. M.K"
                        class="w-full px-4 py-2.5 rounded-xl border border-[#DCD5CB] dark:border-[#4A0E17] bg-[#FAF8F5] dark:bg-[#1E0308] text-espresso-950 dark:text-white font-cinzel text-lg tracking-widest uppercase focus:outline-none focus:ring-2 focus:ring-[#C5A16B]"
                    >
                    <p class="text-[11px] text-[#A09387] mt-1">Accepts up to 4 characters (dots/letters).</p>
                </div>

                <div class="p-4 rounded-xl bg-[#FAF8F5] dark:bg-[#200409] border border-[#ECE6DE] dark:border-[#38070F] space-y-2">
                    <div class="text-xs font-bold text-espresso-950 dark:text-white flex items-center gap-2">
                        <i data-lucide="sliders" class="w-4 h-4 text-tan-600"></i>
                        <span>Atelier Pricing Standards</span>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-xs pt-1">
                        <div>
                            <span class="text-[#8F8379]">Standard Monogram Fee:</span>
                            <div class="font-bold text-espresso-950 dark:text-white">€15.00</div>
                        </div>
                        <div>
                            <span class="text-[#8F8379]">Lead Time Surcharge:</span>
                            <div class="font-bold text-espresso-950 dark:text-white">+24 Hours Crafting</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Live Leather Plaque Deboss Swatch -->
            <div class="flex flex-col items-center justify-center p-6 rounded-2xl bg-gradient-to-br from-[#1E0308] via-[#2A040B] to-[#120104] border border-[#C5A16B]/30 shadow-inner min-h-[180px]">
                <div class="text-[10px] uppercase font-bold tracking-widest text-[#E5C287]/60 mb-2">
                    Hand-Debossed Leather Plaque
                </div>

                <!-- Debossed Swatch -->
                <div class="relative px-8 py-5 rounded-lg border border-[#52131F] shadow-2xl bg-gradient-to-b from-[#35070F] to-[#220409] min-w-[220px] text-center">
                    <!-- Subtle stitch lines -->
                    <div class="absolute inset-1 border border-dashed border-[#5A1E28]/60 rounded pointer-events-none"></div>

                    <div 
                        class="font-cinzel text-3xl font-bold tracking-widest transition-all duration-300"
                        :class="{
                            'text-[#F2D093] drop-shadow-[0_1px_2px_rgba(0,0,0,0.9)]': testFoil === 'gold',
                            'text-[#E5E7EB] drop-shadow-[0_1px_2px_rgba(0,0,0,0.9)]': testFoil === 'silver',
                            'text-[#120104] drop-shadow-[0_1px_0_rgba(255,255,255,0.15)]': testFoil === 'blind'
                        }"
                        x-text="testInitials || 'M.K'"
                    ></div>
                </div>

                <div class="mt-3 flex items-center gap-2 text-[11px] text-[#E5DDD0]/70">
                    <span class="w-1.5 h-1.5 rounded-full bg-gold-400"></span>
                    <span x-text="testFoil === 'gold' ? '24k Champagne Gold Hot Foil Stamped' : (testFoil === 'silver' ? 'Sterling Silver Foil Stamped' : 'Deep Blind Heat Debossed (No Foil)')"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Navigation Link to Catalog -->
    <div class="p-4 rounded-xl bg-white dark:bg-[#1A0307] border border-[#ECE6DE] dark:border-[#38070F] flex items-center justify-between">
        <div class="text-xs text-[#8F8379] dark:text-[#A09387]">
            Looking to configure packaging for a specific product? Visit the <a href="{{ route('admin.products.index') }}" class="text-[#781D28] dark:text-[#E5C287] font-bold hover:underline">Products Catalog</a> and edit any piece.
        </div>
        <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-[#781D28] dark:text-[#E5C287] hover:underline flex items-center gap-1">
            <span>View All Products</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
        </a>
    </div>

</div>
@endsection
