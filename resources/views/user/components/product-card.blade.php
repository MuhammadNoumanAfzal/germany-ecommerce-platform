@props(['product'])

@php
    $rawLang = request()->cookie('mehaaj_lang') ?: ($_COOKIE['mehaaj_lang'] ?? null);
    $isGerman = ($rawLang === 'de');

    $isOutOfStock = ($product['availability'] ?? '') === 'out_of_stock' || (isset($product['in_stock']) && !$product['in_stock']);
    $isOnDemand = ($product['availability'] ?? '') === 'on_demand';

    $productJson = json_encode([
        'id' => $product['id'],
        'name' => $product['name'],
        'price' => $product['price'],
        'original_price' => $product['original_price'] ?? null,
        'image' => $product['image'],
        'category' => $product['category'],
        'category_name' => $product['category_name'] ?? '',
        'slug' => $product['slug'],
        'colors' => $product['colors'] ?? [],
        'availability' => $product['availability'] ?? ($isOutOfStock ? 'out_of_stock' : ($isOnDemand ? 'on_demand' : 'in_stock')),
        'in_stock' => !$isOutOfStock,
        'lead_time' => $product['lead_time'] ?? null,
        'allowed_payment_methods' => $product['allowed_payment_methods'] ?? 'all',
        'custom_shipping_charge' => $product['custom_shipping_charge'] ?? null,
        'is_free_shipping' => !empty($product['is_free_shipping']),
        'weight_kg' => $product['weight_kg'] ?? null
    ]);
@endphp

<div 
    x-data="{ 
        product: {{ $productJson }},
        isHovered: false,
        rotX: 0,
        rotY: 0,
        isTilting: false,
        onMove(e) {
            if (window.matchMedia('(hover: none)').matches) return;
            const rect = $el.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const cx = rect.width / 2;
            const cy = rect.height / 2;
            this.rotX = ((y - cy) / cy) * -5;
            this.rotY = ((x - cx) / cx) * 5;
            this.isTilting = true;
        },
        onLeave() {
            this.rotX = 0;
            this.rotY = 0;
            this.isTilting = false;
            this.isHovered = false;
        }
    }" 
    @mousemove="onMove($event)"
    @mouseenter="isHovered = true"
    @mouseleave="onLeave()"
    :style="isTilting 
        ? `transform: perspective(1000px) rotateX(${rotX.toFixed(2)}deg) rotateY(${rotY.toFixed(2)}deg) translateY(-6px) scale(1.015); transition: transform 0.18s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.35s ease;` 
        : 'transform: perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0px) scale(1); transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s ease;'"
    class="group relative flex flex-col bg-white rounded-2xl border {{ $isOutOfStock ? 'border-stone-200 opacity-95' : 'border-stone-200/90 hover:border-[#C5A16B]/50' }} overflow-hidden shadow-xs hover:shadow-[0_12px_35px_rgba(0,0,0,0.08)] hover:z-20 h-full will-change-transform transition-all"
>
    <!-- Image & Badges Container -->
    <div class="relative w-full aspect-square bg-[#FAF8F5] overflow-hidden">
        <!-- Badges -->
        <div class="absolute top-3 left-3 z-10 pointer-events-none">
            @if($isOutOfStock)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-[9.5px] uppercase font-mono tracking-wider font-bold border rounded-full backdrop-blur-md shadow-xs bg-[#1E0205]/90 text-stone-200 border-stone-600/60">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                    {{ $isGerman ? 'Ausverkauft' : 'Sold Out' }}
                </span>
            @elseif($isOnDemand)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-[9.5px] uppercase font-mono tracking-wider font-bold border rounded-full backdrop-blur-md shadow-xs bg-[#38050E]/90 text-[#E5C287] border-[#C5A16B]/50">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                    {{ $isGerman ? 'Maßanfertigung' : 'Bespoke Order' }}
                </span>
            @elseif(!empty($product['badge']))
                <x-user.components.product-badge :badge="$product['badge']" />
            @endif
        </div>

        <!-- Wishlist Button -->
        <button 
            type="button"
            @click.stop="$store.wishlist.toggle(product)"
            class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full bg-white/90 backdrop-blur-md border border-stone-200 flex items-center justify-center text-stone-800 transition-all duration-200 hover:scale-110 hover:bg-white shadow-xs focus:outline-none"
            aria-label="Auf Wunschliste setzen"
            :aria-label="$store.wishlist.has(product.id) ? 'Von Wunschliste entfernen' : 'Auf Wunschliste setzen'"
        >
            <i 
                data-lucide="heart" 
                class="w-4 h-4 transition-colors duration-200"
                :class="$store.wishlist.has(product.id) ? 'fill-red-600 text-red-600' : 'text-stone-600 hover:text-[#8A1A28]'"
            ></i>
        </button>

        <!-- Product Image Link -->
        <a href="{{ route('product.details', $product['slug']) }}" class="block w-full h-full relative" aria-label="View {{ $product['name'] }} details">
            @php
                $mainWebp = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $product['image']);
            @endphp
            <picture>
                @if(file_exists(public_path($mainWebp)))
                    <source srcset="{{ asset($mainWebp) }}" type="image/webp">
                @endif
                <img 
                    src="{{ asset($product['image']) }}" 
                    alt="{{ $product['name'] }} - Handcrafted Full-Grain Leather by Zunash Pakistan" 
                    width="400"
                    height="400"
                    loading="lazy"
                    decoding="async"
                    class="w-full h-full object-cover object-center transform transition-transform duration-700 ease-out group-hover:scale-105 {{ $isOutOfStock ? 'grayscale-[20%] opacity-85' : '' }}"
                >
            </picture>
            <!-- Secondary Image Hover Transition (Gallery 2nd image or curated detail fallback) -->
            @if(!$isOutOfStock)
                @php
                    $hoverSrc = (!empty($product['gallery']) && count($product['gallery']) > 1)
                        ? $product['gallery'][1]
                        : match($product['category'] ?? '') {
                            'handbags', 'travel-duffles' => 'images/brand/chronicle-cowhide-duffle.webp',
                            'wallets' => 'images/brand/chronicle-pocket-architecture.webp',
                            default => 'images/brand/chronicle-artisan-bench.webp',
                        };
                    $hoverWebp = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $hoverSrc);
                @endphp
                <picture>
                    @if(file_exists(public_path($hoverWebp)))
                        <source srcset="{{ asset($hoverWebp) }}" type="image/webp">
                    @endif
                    <img 
                        src="{{ asset($hoverSrc) }}" 
                        alt="{{ $product['name'] }} - Atelier Craftsmanship Detail Angle" 
                        width="400"
                        height="400"
                        loading="lazy"
                        decoding="async"
                        class="absolute inset-0 w-full h-full object-cover object-center opacity-0 group-hover:opacity-100 transition-opacity duration-500 ease-in-out"
                    >
                </picture>
            @endif

            @if($isOutOfStock)
                <div class="absolute inset-0 bg-espresso-950/20 flex items-center justify-center pointer-events-none">
                    <span class="px-3 py-1 rounded bg-espresso-950/90 text-ivory text-[10px] uppercase tracking-widest font-bold border border-white/20 shadow-md">
                        Temporarily Sold Out
                    </span>
                </div>
            @endif
        </a>

        <!-- Quick Action Button Overlay (Slide Up on Hover) -->
        <div class="absolute inset-x-3 bottom-3 z-10 translate-y-3 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 ease-out">
            @if($isOutOfStock)
                <a 
                    href="{{ route('product.details', $product['slug']) }}"
                    class="w-full py-2 px-3 bg-[#180205]/95 backdrop-blur-sm text-stone-200 text-[11px] uppercase tracking-widest font-semibold rounded-xl shadow-lg hover:bg-[#35040B] transition-all flex items-center justify-center gap-1.5 border border-stone-700"
                >
                    <i data-lucide="bell" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                    <span>{{ $isGerman ? 'Benachrichtigen' : 'Notify Me' }}</span>
                </a>
            @elseif($isOnDemand)
                <a 
                    href="{{ route('product.details', $product['slug']) }}"
                    class="w-full py-2 px-3 bg-gradient-to-r from-[#180205] via-[#35040B] to-[#180205] backdrop-blur-sm text-[#E5C287] text-[11px] uppercase tracking-widest font-semibold rounded-xl shadow-lg hover:from-[#2A040B] hover:to-[#2A040B] transition-all flex items-center justify-center gap-1.5 border border-[#C5A16B]/40"
                >
                    <i data-lucide="hammer" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                    <span>{{ $isGerman ? 'Maßanfertigung' : 'Bespoke Order' }}</span>
                </a>
            @else
                <button 
                    type="button" 
                    @click.stop="$store.cart.addItem(product)"
                    aria-label="{{ $isGerman ? 'In den Warenkorb' : 'Add to Bag' }}"
                    class="w-full py-2 px-3 bg-gradient-to-r from-[#180205] via-[#35040B] to-[#180205] backdrop-blur-sm text-white text-[11px] uppercase tracking-widest font-semibold rounded-xl shadow-lg hover:from-[#2A040B] hover:to-[#2A040B] active:scale-95 transition-all flex items-center justify-center gap-1.5 border border-[#C5A16B]/40"
                >
                    <i data-lucide="shopping-bag" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                    <span>{{ $isGerman ? 'In den Warenkorb' : 'Add to Bag' }}</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Product Details -->
    <div class="p-3.5 sm:p-4 flex flex-col flex-grow justify-between bg-white">
        <div>
            <!-- Category Tag -->
            <div class="flex items-center justify-between gap-1 mb-1">
                <span class="text-[9.5px] uppercase tracking-widest text-black font-bold block truncate">
                    {{ $product['category_name'] ?? $product['category'] }}
                    @if(!empty($product['subcategory_name']))
                        <span class="text-stone-400 font-normal">/</span> {{ $product['subcategory_name'] }}
                    @endif
                </span>
                @if($isOutOfStock)
                    <span class="text-[9.5px] font-bold text-rose-700 uppercase tracking-wider">
                        {{ $isGerman ? 'Vergriffen' : 'Sold Out' }}
                    </span>
                @elseif($isOnDemand)
                    <span class="text-[9.5px] font-bold text-amber-800 uppercase tracking-wider">
                        Bespoke
                    </span>
                @endif
            </div>

            <!-- Title -->
            <h3 class="font-serif text-[15px] sm:text-[16px] font-bold text-black group-hover:text-[#8A1A28] transition-colors line-clamp-1 mb-1.5 leading-snug">
                <a href="{{ route('product.details', $product['slug']) }}">
                    {{ $product['name'] }}
                </a>
            </h3>

            <!-- Color Swatches preview if available -->
            @if(!empty($product['colors']))
                <div class="flex items-center gap-1.5 mb-2">
                    @foreach($product['colors'] as $c)
                        <span 
                            class="w-2.5 h-2.5 rounded-full border border-black/20 shadow-xs inline-block" 
                            style="background-color: {{ $c['hex'] }};" 
                            title="{{ $c['name'] }}"
                        ></span>
                    @endforeach
                    <span class="text-[10px] text-stone-800 font-medium">({{ count($product['colors']) }} {{ $isGerman ? 'Varianten' : 'Variants' }})</span>
                </div>
            @endif
        </div>

        <!-- Price & Details Button Section -->
        <div class="pt-2.5 border-t border-stone-100 flex flex-col gap-2 mt-auto">
            <div class="flex items-baseline justify-between gap-1">
                <div class="flex flex-col">
                    <span class="text-[9.5px] uppercase tracking-wider text-stone-800 font-medium leading-none mb-0.5">
                        {{ $isGerman ? 'Preis inkl. MwSt.' : 'Price incl. VAT' }}
                    </span>
                    <div class="flex items-baseline gap-1.5 flex-wrap">
                        <span class="font-serif text-[16px] sm:text-[17px] font-bold text-black tracking-tight">
                            {{ number_format($product['price'], 2, ',', '.') }} €
                        </span>
                        @if(!empty($product['original_price']))
                            <span class="text-[11px] text-stone-500 line-through">
                                {{ number_format($product['original_price'], 2, ',', '.') }} €
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Details Button - Full Width Touch Target -->
            <a 
                href="{{ route('product.details', $product['slug']) }}" 
                class="w-full py-2 px-2.5 rounded-xl bg-[#FAF8F5] hover:bg-[#1E0205] text-stone-800 hover:text-white border border-stone-200/90 hover:border-[#1E0205] text-[10px] sm:text-[11px] font-serif font-bold tracking-wider uppercase transition-all duration-200 flex items-center justify-center gap-1.5 group/btn shadow-2xs active:scale-[0.98]"
            >
                <span>{{ $isGerman ? 'Meisterstück ansehen' : 'View Creation' }}</span>
                <i data-lucide="arrow-right" class="w-3 h-3 text-[#8A1A28] group-hover/btn:text-[#E5C287] transition-transform group-hover/btn:translate-x-0.5"></i>
            </a>
        </div>
    </div>
</div>
