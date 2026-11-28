@props([
    'variant' => 'default', // 'default', 'white', 'original'
    'height' => 'h-10 sm:h-12',
    'class' => ''
])

<a href="{{ route('home') }}" class="group inline-flex items-center transition-all duration-300 hover:opacity-95 focus:outline-none {{ $class }}" aria-label="Mehaaj — Handcrafted Luxury Leather">
    @if($variant === 'white')
        <!-- Forced White/Ivory Logo (e.g. for dark footers or dark cards) -->
        <picture class="inline-block">
            @if(file_exists(public_path('images/logo-white.webp')))
                <source srcset="{{ asset('images/logo-white.webp') }}" type="image/webp">
            @endif
            <img 
                src="{{ asset('images/logo-white.png') }}" 
                alt="Mehaaj" 
                class="{{ $height }} w-auto object-contain transition-transform duration-300 group-hover:scale-[1.02] drop-shadow-xs"
                loading="eager"
            >
        </picture>
    @elseif($variant === 'original')
        <!-- Forced Original Red & Gold Logo -->
        <picture class="inline-block">
            @if(file_exists(public_path('images/logo.webp')))
                <source srcset="{{ asset('images/logo.webp') }}" type="image/webp">
            @endif
            <img 
                src="{{ asset('images/logo.png') }}" 
                alt="Mehaaj" 
                class="{{ $height }} w-auto object-contain transition-transform duration-300 group-hover:scale-[1.02]"
                loading="eager"
            >
        </picture>
    @else
        <!-- Adaptive Logo: Authentic Red & Gold in Light Mode, Crisp White & Gold in Dark Mode -->
        <picture class="inline-block dark:hidden">
            @if(file_exists(public_path('images/logo.webp')))
                <source srcset="{{ asset('images/logo.webp') }}" type="image/webp">
            @endif
            <img 
                src="{{ asset('images/logo.png') }}" 
                alt="Mehaaj" 
                class="{{ $height }} w-auto object-contain transition-transform duration-300 group-hover:scale-[1.02]"
                loading="eager"
            >
        </picture>

        <picture class="hidden dark:inline-block">
            @if(file_exists(public_path('images/logo-white.webp')))
                <source srcset="{{ asset('images/logo-white.webp') }}" type="image/webp">
            @elseif(file_exists(public_path('images/logo-white.png')))
                <source srcset="{{ asset('images/logo-white.png') }}" type="image/png">
            @endif
            <img 
                src="{{ asset(file_exists(public_path('images/logo-white.png')) ? 'images/logo-white.png' : 'images/logo.png') }}" 
                alt="Mehaaj" 
                class="{{ $height }} w-auto object-contain transition-transform duration-300 group-hover:scale-[1.02] drop-shadow-xs"
                loading="eager"
            >
        </picture>
    @endif
</a>
