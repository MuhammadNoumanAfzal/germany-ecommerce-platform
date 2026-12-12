@props([
    'variant' => 'default', // 'default', 'white', 'original'
    'height' => 'h-10 sm:h-11',
    'class' => ''
])

<a href="{{ route('home') }}" class="group inline-flex items-center gap-2.5 sm:gap-3 transition-all duration-300 hover:opacity-95 focus:outline-none notranslate {{ $class }}" translate="no" aria-label="Maison MEHAAJ — Handcrafted Luxury Leather">
    @if($variant === 'white')
        <!-- Gold MA Monogram + Crisp White Wordmark (for dark footers / dark cards) -->
        <img 
            src="{{ asset('images/mehaaj-monogram-gold.png') }}" 
            alt="Maison MEHAAJ" 
            class="{{ $height }} w-auto object-contain transition-transform duration-300 group-hover:scale-105 drop-shadow-xs"
            loading="eager"
        >
        <span class="font-serif text-lg sm:text-xl tracking-[0.22em] font-semibold uppercase text-white leading-none">
            MEHAAJ
        </span>
    @elseif($variant === 'original')
        <!-- Dark Espresso MA Monogram + Espresso Wordmark -->
        <img 
            src="{{ asset('images/mehaaj-monogram-dark.png') }}" 
            alt="Maison MEHAAJ" 
            class="{{ $height }} w-auto object-contain transition-transform duration-300 group-hover:scale-105"
            loading="eager"
        >
        <span class="font-serif text-lg sm:text-xl tracking-[0.22em] font-semibold uppercase text-[#26060E] leading-none">
            MEHAAJ
        </span>
    @else
        <!-- Metallic Gold MA Monogram + Adaptive Wordmark -->
        <img 
            src="{{ asset('images/mehaaj-monogram-gold.png') }}" 
            alt="Maison MEHAAJ" 
            class="inline-block {{ $height }} w-auto object-contain transition-transform duration-300 group-hover:scale-105 drop-shadow-xs"
            loading="eager"
        >
        <span class="font-serif text-lg sm:text-xl tracking-[0.22em] font-semibold uppercase text-[#26060E] dark:text-[#FAF7F2] leading-none">
            MEHAAJ
        </span>
    @endif
</a>
