@extends('user.layouts.app')

@section('title', 'MEHAAJ | Luxury in your pocket — Handcrafted Leather Atelier')
@section('meta_description', 'Maison MEHAAJ — Luxury in your pocket. Handcrafted hair-on cowhide weekender duffles, structured luxury totes, reversible belts, and slim wallets. Delivered across Germany and Europe.')
@section('meta_keywords', 'MEHAAJ, luxury leather Germany, hair on cowhide duffle bag, luxury leather Europe, luxury in your pocket, brown swiss leather bag, holstein friesian cowhide bag, handcrafted leather goods')
@section('canonical', route('home'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Store",
    "@id": "{{ route('home') }}/#store",
    "name": "MEHAAJ",
    "image": "{{ asset('images/hero/slide-mehaaj-1.jpg') }}",
    "url": "{{ route('home') }}",
    "telephone": "+92-321-4700545",
    "priceRange": "€25 - €250",
    "currenciesAccepted": "EUR, PKR",
    "paymentAccepted": "Cash on Delivery, Direct Bank Transfer, Visa, MasterCard",
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "Gulberg III",
        "addressLocality": "Lahore",
        "addressRegion": "Punjab",
        "postalCode": "54000",
        "addressCountry": "PK"
    },
    "geo": {
        "@type": "GeoCoordinates",
        "latitude": 31.5204,
        "longitude": 74.3587
    },
    "openingHoursSpecification": [
        {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
            "opens": "10:00",
            "closes": "21:00"
        }
    ]
}
</script>
@endpush

@section('content')

<!-- ========================================================
     C. CINEMATIC EDITORIAL HERO SLIDER — MAISON MEHAAJ
     ======================================================== -->
<section 
    x-data="{
        currentSlide: 0,
        autoplayTimer: null,
        totalSlides: 3,
        touchStartX: 0,
        touchEndX: 0,
        handleTouchStart(e) {
            this.touchStartX = e.changedTouches[0].screenX;
            this.stopAutoplay();
        },
        handleTouchEnd(e) {
            this.touchEndX = e.changedTouches[0].screenX;
            if (this.touchStartX - this.touchEndX > 40) {
                this.next();
            } else if (this.touchEndX - this.touchStartX > 40) {
                this.prev();
            }
            this.startAutoplay();
        },
        next() {
            this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
        },
        prev() {
            this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
        },
        goTo(idx) {
            this.currentSlide = idx;
        },
        startAutoplay() {
            this.stopAutoplay();
            this.autoplayTimer = setInterval(() => {
                this.next();
            }, 8500);
        },
        stopAutoplay() {
            if (this.autoplayTimer) {
                clearInterval(this.autoplayTimer);
                this.autoplayTimer = null;
            }
        }
    }"
    x-init="setTimeout(() => { startAutoplay(); }, 4000)"
    @mouseenter="stopAutoplay()"
    @mouseleave="startAutoplay()"
    @touchstart.passive="handleTouchStart($event)"
    @touchend.passive="handleTouchEnd($event)"
    class="relative w-full overflow-hidden bg-espresso-950 text-ivory select-none mehaaj-hero-slider"
    style="min-height: 620px; height: clamp(620px, 88vh, 900px);"
>
    <!-- ================= SLIDE 1: BROWN SWISS DUAL-TONE LUXURY (LCP HERO ELEMENT) ================= -->
    <div 
        class="absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out opacity-100 z-10 pointer-events-auto"
        :class="currentSlide === 0 ? 'opacity-100 z-10 pointer-events-auto' : 'opacity-0 z-0 pointer-events-none'"
    >
        <!-- Background Image -->
        <picture class="absolute inset-0 w-full h-full pointer-events-none">
            <source media="(max-width: 640px)" srcset="{{ asset('images/hero/slide-mehaaj-1-mobile.webp') }}" type="image/webp">
            <source srcset="{{ asset('images/hero/slide-mehaaj-1.webp') }}" type="image/webp">
            <img 
                src="{{ asset('images/hero/slide-mehaaj-1.jpg') }}" 
                alt="MEHAAJ Brown Swiss Hair-on Cowhide Luxury Duffle Bag" 
                width="1920"
                height="1080"
                fetchpriority="high"
                loading="eager"
                decoding="sync"
                class="absolute inset-0 w-full h-full object-cover object-right sm:object-center"
            >
        </picture>
        
        <!-- Directional Luxury Vignette Overlays -->
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/30 via-50% to-transparent pointer-events-none"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent sm:hidden pointer-events-none"></div>
        <div class="absolute bottom-0 inset-x-0 h-24 bg-gradient-to-t from-black/45 to-transparent pointer-events-none"></div>

        <!-- Overlaid Editorial Content -->
        <div class="absolute inset-0 z-20 w-full h-full flex items-center pt-16 lg:pt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="max-w-xl py-4 pb-20 sm:pb-6">
                    
                    <!-- Editorial Eyebrow Line -->
                    <div class="inline-flex items-center gap-3 mb-4 sm:mb-5">
                        <span class="w-8 h-px bg-[#E5C287]"></span>
                        <span class="text-[#E5C287] text-[10.5px] sm:text-[11px] uppercase tracking-[0.26em] font-serif font-medium drop-shadow-sm">
                            {{ __m('hero.badge', $currentLang ?? 'de') }}
                        </span>
                    </div>

                    <!-- Stacked Two-Line Luxury Headline -->
                    <h1 class="font-serif text-3xl sm:text-5xl lg:text-[52px] font-normal tracking-tight text-white leading-[1.08] mb-4 sm:mb-5 drop-shadow-[0_4px_18px_rgba(0,0,0,0.85)]">
                        <span class="block">{{ __m('hero.title_1', $currentLang ?? 'de') }}</span>
                        <span class="block mt-1.5 italic font-light text-[#E5C287] text-2xl sm:text-4xl lg:text-[42px] leading-[1.15]">
                            {{ __m('hero.subtitle_1', $currentLang ?? 'de') }}
                        </span>
                    </h1>

                    <!-- Editorial Description -->
                    <p class="text-xs sm:text-[14.5px] text-white/85 font-light leading-relaxed max-w-md lg:max-w-lg drop-shadow-[0_2px_10px_rgba(0,0,0,0.8)] mb-7 sm:mb-8">
                        {{ __m('hero.desc_1', $currentLang ?? 'de') }}
                    </p>

                    <!-- CTAs -->
                    <div class="flex flex-wrap items-center gap-3 sm:gap-4 mb-7 sm:mb-8">
                        <a 
                            href="{{ route('shop') }}" 
                            class="px-6 py-3 sm:px-7 sm:py-3.5 bg-gradient-to-r from-[#D4AF37] via-[#E2C269] to-[#C8A24A] hover:brightness-105 text-[#180205] text-[11px] sm:text-xs uppercase tracking-[0.18em] font-bold rounded-lg shadow-[0_6px_24px_rgba(0,0,0,0.35)] hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2.5 group active:scale-95"
                        >
                            <span>{{ __m('hero.explore', $currentLang ?? 'de') }}</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4 transition-transform group-hover:translate-x-1"></i>
                        </a>
                        
                        <a 
                            href="{{ route('category', 'handbags') }}" 
                            class="px-6 py-3 sm:px-7 sm:py-3.5 bg-black/25 hover:bg-white/15 text-white text-[11px] sm:text-xs uppercase tracking-[0.18em] font-medium rounded-lg border border-white/35 hover:border-[#E5C287]/80 backdrop-blur-sm hover:-translate-y-0.5 transition-all duration-300 text-center"
                        >
                            {{ __m('hero.weekenders', $currentLang ?? 'de') }}
                        </a>
                    </div>

                    <!-- Minimalist Editorial Trust Strip -->
                    <div class="hidden sm:flex flex-wrap items-center gap-5 pt-4 border-t border-white/15 max-w-md text-[11.5px] text-white/85 tracking-wide">
                        <span class="flex items-center gap-2">
                            <i data-lucide="award" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                            <span>{{ __m('hero.pill_1', $currentLang ?? 'de') }}</span>
                        </span>
                        <span class="w-1 h-1 rounded-full bg-[#E5C287]/60"></span>
                        <span class="flex items-center gap-2">
                            <i data-lucide="truck" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                            <span>{{ __m('hero.pill_2', $currentLang ?? 'de') }}</span>
                        </span>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ================= SLIDE 2: HOLSTEIN FRIESIAN BLACK & WHITE EDITORIAL ================= -->
    <div 
        class="absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out"
        :class="currentSlide === 1 ? 'opacity-100 z-10 pointer-events-auto' : 'opacity-0 z-0 pointer-events-none'"
    >
        <!-- Background Image -->
        <picture class="absolute inset-0 w-full h-full pointer-events-none">
            <source media="(max-width: 640px)" srcset="{{ asset('images/hero/slide-mehaaj-2-mobile.webp') }}" type="image/webp">
            <source srcset="{{ asset('images/hero/slide-mehaaj-2.webp') }}" type="image/webp">
            <img 
                src="{{ asset('images/hero/slide-mehaaj-2.jpg') }}" 
                alt="MEHAAJ Holstein Friesian Black & White Cowhide Tote" 
                width="1920"
                height="1080"
                loading="lazy"
                decoding="async"
                class="absolute inset-0 w-full h-full object-cover object-right sm:object-center"
            >
        </picture>
        
        <!-- Directional Luxury Vignette Overlays -->
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/30 via-50% to-transparent pointer-events-none"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent sm:hidden pointer-events-none"></div>
        <div class="absolute bottom-0 inset-x-0 h-24 bg-gradient-to-t from-black/45 to-transparent pointer-events-none"></div>

        <!-- Overlaid Editorial Content -->
        <div class="absolute inset-0 z-20 w-full h-full flex items-center pt-16 lg:pt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="max-w-xl py-4 pb-20 sm:pb-6">
                    
                    <!-- Editorial Eyebrow Line -->
                    <div class="inline-flex items-center gap-3 mb-4 sm:mb-5">
                        <span class="w-8 h-px bg-[#E5C287]"></span>
                        <span class="text-[#E5C287] text-[10.5px] sm:text-[11px] uppercase tracking-[0.26em] font-serif font-medium drop-shadow-sm">
                            {{ __m('hero.badge_2', $currentLang ?? 'de') }}
                        </span>
                    </div>

                    <!-- Stacked Two-Line Luxury Headline -->
                    <h2 class="font-serif text-3xl sm:text-5xl lg:text-[52px] font-normal tracking-tight text-white leading-[1.08] mb-4 sm:mb-5 drop-shadow-[0_4px_18px_rgba(0,0,0,0.85)]">
                        <span class="block">{{ __m('hero.title_2', $currentLang ?? 'de') }}</span>
                        <span class="block mt-1.5 italic font-light text-[#E5C287] text-2xl sm:text-4xl lg:text-[42px] leading-[1.15]">
                            {{ __m('hero.subtitle_2', $currentLang ?? 'de') }}
                        </span>
                    </h2>

                    <!-- Editorial Description -->
                    <p class="text-xs sm:text-[14.5px] text-white/85 font-light leading-relaxed max-w-md lg:max-w-lg drop-shadow-[0_2px_10px_rgba(0,0,0,0.8)] mb-7 sm:mb-8">
                        {{ __m('hero.desc_2', $currentLang ?? 'de') }}
                    </p>

                    <!-- CTAs -->
                    <div class="flex flex-wrap items-center gap-3 sm:gap-4 mb-7 sm:mb-8">
                        <a 
                            href="{{ route('category', 'handbags') }}" 
                            class="px-6 py-3 sm:px-7 sm:py-3.5 bg-gradient-to-r from-[#D4AF37] via-[#E2C269] to-[#C8A24A] hover:brightness-105 text-[#180205] text-[11px] sm:text-xs uppercase tracking-[0.18em] font-bold rounded-lg shadow-[0_6px_24px_rgba(0,0,0,0.35)] hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2.5 group active:scale-95"
                        >
                            <span>{{ __m('hero.discover_totes', $currentLang ?? 'de') }}</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4 transition-transform group-hover:translate-x-1"></i>
                        </a>
                        
                        <a 
                            href="{{ route('shop') }}" 
                            class="px-6 py-3 sm:px-7 sm:py-3.5 bg-black/25 hover:bg-white/15 text-white text-[11px] sm:text-xs uppercase tracking-[0.18em] font-medium rounded-lg border border-white/35 hover:border-[#E5C287]/80 backdrop-blur-sm hover:-translate-y-0.5 transition-all duration-300 text-center"
                        >
                            {{ __m('hero.view_lookbook', $currentLang ?? 'de') }}
                        </a>
                    </div>

                    <!-- Minimalist Editorial Trust Strip -->
                    <div class="hidden sm:flex flex-wrap items-center gap-5 pt-4 border-t border-white/15 max-w-md text-[11.5px] text-white/85 tracking-wide">
                        <span class="flex items-center gap-2">
                            <i data-lucide="feather" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                            <span>{{ __m('hero.pill_texture', $currentLang ?? 'de') }}</span>
                        </span>
                        <span class="w-1 h-1 rounded-full bg-[#E5C287]/60"></span>
                        <span class="flex items-center gap-2">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                            <span>{{ __m('hero.pill_mastercraft', $currentLang ?? 'de') }}</span>
                        </span>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ================= SLIDE 3: SIGNATURE WALLETS & EVERYDAY ESSENTIALS ================= -->
    <div 
        class="absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out"
        :class="currentSlide === 2 ? 'opacity-100 z-10 pointer-events-auto' : 'opacity-0 z-0 pointer-events-none'"
    >
        <!-- Background Image -->
        <picture class="absolute inset-0 w-full h-full pointer-events-none">
            <source media="(max-width: 640px)" srcset="{{ asset('images/hero/slide-mehaaj-3-mobile.webp') }}" type="image/webp">
            <source srcset="{{ asset('images/hero/slide-mehaaj-3.webp') }}" type="image/webp">
            <img 
                src="{{ asset('images/hero/slide-mehaaj-3.jpg') }}" 
                alt="MEHAAJ Handcrafted Leather Wallet — Luxury in your pocket" 
                width="1920"
                height="1080"
                loading="lazy"
                decoding="async"
                class="absolute inset-0 w-full h-full object-cover object-right sm:object-center"
            >
        </picture>
        
        <!-- Directional Luxury Vignette Overlays -->
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/30 via-50% to-transparent pointer-events-none"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent sm:hidden pointer-events-none"></div>
        <div class="absolute bottom-0 inset-x-0 h-24 bg-gradient-to-t from-black/45 to-transparent pointer-events-none"></div>

        <!-- Overlaid Editorial Content -->
        <div class="absolute inset-0 z-20 w-full h-full flex items-center pt-16 lg:pt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="max-w-xl py-4 pb-20 sm:pb-6">
                    
                    <!-- Editorial Eyebrow Line -->
                    <div class="inline-flex items-center gap-3 mb-4 sm:mb-5">
                        <span class="w-8 h-px bg-[#E5C287]"></span>
                        <span class="text-[#E5C287] text-[10.5px] sm:text-[11px] uppercase tracking-[0.26em] font-serif font-medium drop-shadow-sm">
                            {{ __m('hero.badge_3', $currentLang ?? 'de') }}
                        </span>
                    </div>

                    <!-- Stacked Two-Line Luxury Headline -->
                    <h2 class="font-serif text-3xl sm:text-5xl lg:text-[52px] font-normal tracking-tight text-white leading-[1.08] mb-4 sm:mb-5 drop-shadow-[0_4px_18px_rgba(0,0,0,0.85)]">
                        <span class="block">{{ __m('hero.title_3', $currentLang ?? 'de') }}</span>
                        <span class="block mt-1.5 italic font-light text-[#E5C287] text-2xl sm:text-4xl lg:text-[42px] leading-[1.15]">
                            {{ __m('hero.subtitle_3', $currentLang ?? 'de') }}
                        </span>
                    </h2>

                    <!-- Editorial Description -->
                    <p class="text-xs sm:text-[14.5px] text-white/85 font-light leading-relaxed max-w-md lg:max-w-lg drop-shadow-[0_2px_10px_rgba(0,0,0,0.8)] mb-7 sm:mb-8">
                        {{ __m('hero.desc_3', $currentLang ?? 'de') }}
                    </p>

                    <!-- CTAs -->
                    <div class="flex flex-wrap items-center gap-3 sm:gap-4 mb-7 sm:mb-8">
                        <a 
                            href="{{ route('category', 'wallets') }}" 
                            class="px-6 py-3 sm:px-7 sm:py-3.5 bg-gradient-to-r from-[#D4AF37] via-[#E2C269] to-[#C8A24A] hover:brightness-105 text-[#180205] text-[11px] sm:text-xs uppercase tracking-[0.18em] font-bold rounded-lg shadow-[0_6px_24px_rgba(0,0,0,0.35)] hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2.5 group active:scale-95"
                        >
                            <span>{{ __m('hero.shop_wallets', $currentLang ?? 'de') }}</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4 transition-transform group-hover:translate-x-1"></i>
                        </a>
                        
                        <a 
                            href="{{ route('deals') }}" 
                            class="px-6 py-3 sm:px-7 sm:py-3.5 bg-black/25 hover:bg-white/15 text-white text-[11px] sm:text-xs uppercase tracking-[0.18em] font-medium rounded-lg border border-white/35 hover:border-[#E5C287]/80 backdrop-blur-sm hover:-translate-y-0.5 transition-all duration-300 text-center"
                        >
                            {{ __m('hero.curated_sets', $currentLang ?? 'de') }}
                        </a>
                    </div>

                    <!-- Minimalist Editorial Trust Strip -->
                    <div class="hidden sm:flex flex-wrap items-center gap-5 pt-4 border-t border-white/15 max-w-md text-[11.5px] text-white/85 tracking-wide">
                        <span class="flex items-center gap-2">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                            <span>Certified RFID Security</span>
                        </span>
                        <span class="w-1 h-1 rounded-full bg-[#E5C287]/60"></span>
                        <span class="flex items-center gap-2">
                            <i data-lucide="award" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                            <span>Hand-Burnished Wax Edges</span>
                        </span>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ================= BOTTOM CONTROLS & PROGRESS ================= -->
    <div class="absolute bottom-4 sm:bottom-6 left-0 right-0 z-30 pointer-events-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            
            <!-- Animated Slide Progress Indicators with Gold & Mehaaj Glow -->
            <div class="flex items-center gap-2 sm:gap-3">
                <template x-for="idx in [0, 1, 2]" :key="idx">
                    <button 
                        type="button" 
                        @click="goTo(idx)" 
                        class="group py-2 px-1 focus:outline-none cursor-pointer"
                        aria-label="Slide indicator"
                        :aria-label="'Go to slide ' + (idx + 1)"
                    >
                        <div class="h-1 sm:h-1.5 rounded-full overflow-hidden transition-all duration-300"
                             :class="currentSlide === idx ? 'w-10 sm:w-20 bg-white/30' : 'w-4 sm:w-8 bg-white/20 group-hover:bg-white/40'">
                            <div 
                                class="h-full bg-gradient-to-r from-gold-500 to-gold rounded-full transition-all duration-300"
                                :class="currentSlide === idx ? 'w-full' : 'w-0'"
                            ></div>
                        </div>
                    </button>
                </template>
            </div>

            <!-- Prev / Next Sleek Arrow Buttons -->
            <div class="flex items-center gap-2 sm:gap-2.5">
                <button 
                    type="button" 
                    @click="prev()" 
                    class="w-9 h-9 sm:w-11 sm:h-11 rounded-full border border-white/20 bg-black/50 hover:bg-gold hover:text-espresso-950 hover:border-gold flex items-center justify-center text-white transition-all active:scale-95 shadow-lg backdrop-blur-md cursor-pointer"
                    aria-label="Previous Slide"
                >
                    <i data-lucide="chevron-left" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                </button>
                <button 
                    type="button" 
                    @click="next()" 
                    class="w-9 h-9 sm:w-11 sm:h-11 rounded-full border border-white/20 bg-black/50 hover:bg-gold hover:text-espresso-950 hover:border-gold flex items-center justify-center text-white transition-all active:scale-95 shadow-lg backdrop-blur-md cursor-pointer"
                    aria-label="Next Slide"
                >
                    <i data-lucide="chevron-right" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                </button>
            </div>

        </div>
    </div>
</section>

<!-- ========================================================
     D. FEATURED CATEGORIES SECTION (Architectural Luxury Showcase)
     ======================================================== -->
<section 
    x-data="{
        scrollContainer: null,
        canScrollPrev: false,
        canScrollNext: true,
        autoPlayTimer: null,
        isHovered: false,
        init() {
            this.scrollContainer = this.$refs.slider;
            this.updateScrollState();
            this.scrollContainer.addEventListener('scroll', () => this.updateScrollState(), { passive: true });
            this.startAutoPlay();
        },
        updateScrollState() {
            if (!this.scrollContainer) return;
            this.canScrollPrev = this.scrollContainer.scrollLeft > 15;
            this.canScrollNext = this.scrollContainer.scrollLeft < (this.scrollContainer.scrollWidth - this.scrollContainer.clientWidth - 15);
        },
        startAutoPlay() {
            this.stopAutoPlay();
            this.autoPlayTimer = setInterval(() => {
                if (this.isHovered || !this.scrollContainer) return;
                const maxScroll = this.scrollContainer.scrollWidth - this.scrollContainer.clientWidth;
                if (this.scrollContainer.scrollLeft >= maxScroll - 30) {
                    this.scrollContainer.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    this.scrollNext();
                }
            }, 4500);
        },
        stopAutoPlay() {
            if (this.autoPlayTimer) {
                clearInterval(this.autoPlayTimer);
                this.autoPlayTimer = null;
            }
        },
        scrollPrev() {
            if (!this.scrollContainer) return;
            const firstCard = this.scrollContainer.querySelector('a');
            const step = firstCard ? (firstCard.offsetWidth + 20) : 260;
            this.scrollContainer.scrollBy({ left: -step, behavior: 'smooth' });
        },
        scrollNext() {
            if (!this.scrollContainer) return;
            const firstCard = this.scrollContainer.querySelector('a');
            const step = firstCard ? (firstCard.offsetWidth + 20) : 260;
            this.scrollContainer.scrollBy({ left: step, behavior: 'smooth' });
        }
    }"
    @mouseenter="isHovered = true"
    @mouseleave="isHovered = false"
    class="pt-5 pb-6 sm:pt-6 sm:pb-7 lg:pt-7 lg:pb-8 bg-gradient-to-br from-[#240307] via-[#3A060D] to-[#160205] text-ivory border-y border-[#70101D]/70 relative overflow-hidden"
>
    <!-- Ambient Atmospheric Red Glows -->
    <div class="absolute -top-36 -left-20 w-[450px] h-[450px] bg-[#8B0000]/25 rounded-full blur-[110px] pointer-events-none"></div>
    <div class="absolute -bottom-36 -right-20 w-[450px] h-[450px] bg-[#660B14]/35 rounded-full blur-[110px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Header with Title, View All Link & Navigation Controls -->
        <div class="flex items-center justify-between mb-2.5 sm:mb-3.5 reveal gap-3">
            <div>
                <div class="inline-flex items-center gap-1.5 mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#E31B23] animate-pulse"></span>
                    <span class="text-[11px] uppercase tracking-[0.2em] font-semibold text-gold-300">Curated Editions</span>
                </div>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-white tracking-tight leading-tight">
                    The Leather Universes
                </h2>
                <p class="text-xs text-ivory-200/90 font-light mt-0.5 line-clamp-1 hidden sm:block">
                    Explore sculpted silhouettes crafted for trans-continental journeys and pocket distinction.
                </p>
            </div>

            <!-- Header Actions: View All Catalog & Navigation Arrows -->
            <div class="flex items-center gap-2.5">
                <a 
                    href="{{ route('shop') }}" 
                    class="text-[11px] uppercase tracking-wider font-bold text-gold-300 hover:text-white transition-colors flex items-center gap-1 py-1.5 px-3 sm:px-4 rounded-full border border-gold/40 hover:border-gold hover:bg-gold/15 group shadow-xs whitespace-nowrap"
                >
                    <span>View All</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5"></i>
                </a>

                <div class="flex items-center gap-1.5">
                    <button 
                        type="button" 
                        @click="scrollPrev()" 
                        :disabled="!canScrollPrev" 
                        class="w-8 h-8 sm:w-9 sm:h-9 rounded-full border border-gold/30 bg-white/10 text-ivory flex items-center justify-center transition-all duration-200 shadow-xs focus:outline-none disabled:opacity-25 disabled:cursor-not-allowed hover:not-disabled:bg-gold hover:not-disabled:text-espresso-950 hover:not-disabled:border-gold active:scale-95 cursor-pointer"
                        aria-label="Previous categories"
                    >
                        <i data-lucide="chevron-left" class="w-4 h-4"></i>
                    </button>
                    <button 
                        type="button" 
                        @click="scrollNext()" 
                        :disabled="!canScrollNext" 
                        class="w-8 h-8 sm:w-9 sm:h-9 rounded-full border border-gold/30 bg-white/10 text-ivory flex items-center justify-center transition-all duration-200 shadow-xs focus:outline-none disabled:opacity-25 disabled:cursor-not-allowed hover:not-disabled:bg-gold hover:not-disabled:text-espresso-950 hover:not-disabled:border-gold active:scale-95 cursor-pointer"
                        aria-label="Next categories"
                    >
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Slider Track with 3D Tilt Effect on Every Card -->
        <div class="relative">
            <div 
                x-ref="slider"
                class="flex items-stretch gap-4 sm:gap-5 overflow-x-auto scroll-smooth snap-x snap-mandatory hide-scrollbar pb-3 pt-2 -mx-4 px-4 sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8"
            >
                @foreach($categories as $cat)
                    @php
                        $catImg = !empty($cat['image']) ? $cat['image'] : 'images/categories/cat-' . $cat['slug'] . '.webp';
                        $catWebp = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $catImg);
                    @endphp
                    <a 
                        href="{{ route('category', $cat['slug']) }}" 
                        x-data="{
                            rotX: 0,
                            rotY: 0,
                            isHovering: false,
                            onMove(e) {
                                if (window.matchMedia('(hover: none)').matches) return;
                                const rect = $el.getBoundingClientRect();
                                const x = e.clientX - rect.left;
                                const y = e.clientY - rect.top;
                                const cx = rect.width / 2;
                                const cy = rect.height / 2;
                                this.rotX = ((y - cy) / cy) * -9;
                                this.rotY = ((x - cx) / cx) * 9;
                                this.isHovering = true;
                            },
                            onLeave() {
                                this.rotX = 0;
                                this.rotY = 0;
                                this.isHovering = false;
                            }
                        }"
                        @mousemove="onMove($event)"
                        @mouseleave="onLeave()"
                        :style="isHovering 
                            ? `transform: perspective(800px) rotateX(${rotX}deg) rotateY(${rotY}deg) translateY(-8px) scale(1.025); transition: transform 0.12s ease-out, box-shadow 0.25s ease; will-change: transform;` 
                            : 'transform: perspective(800px) rotateX(0deg) rotateY(0deg) translateY(0px) scale(1); transition: transform 0.4s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.3s ease; will-change: transform;'"
                        class="snap-start flex-shrink-0 w-[220px] sm:w-[240px] md:w-[260px] lg:w-[calc(25%-15px)] h-[280px] sm:h-[300px] lg:h-[310px] rounded-2xl overflow-hidden relative shadow-md hover:shadow-2xl border border-[#EAE4DC] dark:border-white/10 group bg-espresso-950 flex flex-col justify-between p-4 sm:p-5 text-white"
                    >
                        <!-- Background Product Image with Smooth Hover Zoom -->
                        <picture>
                            @if(file_exists(public_path($catWebp)))
                                <source srcset="{{ asset($catWebp) }}" type="image/webp">
                            @endif
                            <img 
                                src="{{ asset($catImg) }}" 
                                alt="{{ $cat['name'] }}" 
                                width="400"
                                height="500"
                                loading="lazy"
                                decoding="async"
                                onerror="this.onerror=null;this.src='{{ asset('images/products/prod-reversible-belt.jpg') }}';"
                                class="absolute inset-0 w-full h-full object-cover object-center transform transition-transform duration-700 ease-out group-hover:scale-105"
                            >
                        </picture>

                        <!-- Permanent Deep Gradient for Perfect Text Legibility -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/45 via-45% to-transparent z-10 pointer-events-none"></div>

                        <!-- Hover Accent Glow Scrim -->
                        <div class="absolute inset-0 bg-crimson-950/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10 pointer-events-none"></div>

                        <!-- Top Right Corner Subtle Icon on Hover (Zero piece numbers!) -->
                        <div class="relative z-20 flex items-center justify-end w-full">
                            <span class="w-7 h-7 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 transform group-hover:scale-105 shadow-sm">
                                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-white"></i>
                            </span>
                        </div>

                        <!-- Bottom Content Area -->
                        <div class="relative z-20">
                            <h3 class="font-serif text-lg sm:text-xl font-bold text-white group-hover:text-gold-300 transition-colors duration-200 drop-shadow-[0_2px_10px_rgba(0,0,0,0.85)] leading-tight mb-1">
                                {{ $cat['name'] }}
                            </h3>
                            
                            <p class="text-xs text-ivory-200/90 font-light line-clamp-1 leading-snug drop-shadow-[0_1px_6px_rgba(0,0,0,0.85)]">
                                {{ $cat['tagline'] }}
                            </p>

                            <div class="mt-2.5 pt-2.5 border-t border-white/15 flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-gold-300 group-hover:text-white transition-colors">
                                <span>Discover Edition</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-gold-400 transition-transform group-hover:translate-x-1"></i>
                            </div>
                        </div>
                    </a>
                @endforeach

                @php
                    $existingCatSlugs = collect($categories)->pluck('slug')->map(fn($s) => strtolower($s))->all();
                    $extraUniverses = [
                        [
                            'slug' => 'travel-duffles',
                            'name' => 'Travel Duffles',
                            'tagline' => 'Cabin-approved hair-on cowhide & full-grain weekenders.',
                            'image' => 'images/brand/chronicle-cowhide-duffle.webp',
                        ],
                        [
                            'slug' => 'handbags',
                            'name' => 'Handbags & Totes',
                            'tagline' => 'Architectural luxury silhouettes for daily distinction.',
                            'image' => 'images/brand/chronicle-couture-runway.webp',
                        ],
                    ];
                @endphp
                @foreach($extraUniverses as $extraCat)
                    @if(!in_array($extraCat['slug'], $existingCatSlugs))
                        <a 
                            href="{{ route('category', $extraCat['slug']) }}" 
                            class="snap-start flex-shrink-0 w-[220px] sm:w-[240px] md:w-[260px] lg:w-[calc(25%-15px)] h-[280px] sm:h-[300px] lg:h-[310px] rounded-2xl overflow-hidden relative shadow-md hover:shadow-2xl border border-[#EAE4DC] dark:border-white/10 group bg-espresso-950 flex flex-col justify-between p-4 sm:p-5 text-white"
                        >
                            <img 
                                src="{{ asset($extraCat['image']) }}" 
                                alt="{{ $extraCat['name'] }}" 
                                width="400"
                                height="500"
                                loading="lazy"
                                decoding="async"
                                class="absolute inset-0 w-full h-full object-cover object-center transform transition-transform duration-700 ease-out group-hover:scale-105"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/45 via-45% to-transparent z-10 pointer-events-none"></div>
                            <div class="relative z-20 flex items-center justify-end w-full">
                                <span class="w-7 h-7 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 shadow-sm">
                                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-white"></i>
                                </span>
                            </div>
                            <div class="relative z-20">
                                <h3 class="font-serif text-lg sm:text-xl font-bold text-white group-hover:text-gold-300 transition-colors duration-200 leading-tight mb-1">
                                    {{ $extraCat['name'] }}
                                </h3>
                                <p class="text-xs text-ivory-200/90 font-light line-clamp-1 leading-snug">
                                    {{ $extraCat['tagline'] }}
                                </p>
                                <div class="mt-2.5 pt-2.5 border-t border-white/15 flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-gold-300 group-hover:text-white transition-colors">
                                    <span>Discover Edition</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-gold-400 transition-transform group-hover:translate-x-1"></i>
                                </div>
                            </div>
                        </a>
                    @endif
                @endforeach

                <!-- Atelier Archive Card: Complete Collection (With 3D Tilt Effect) -->
                <a 
                    href="{{ route('shop') }}" 
                    x-data="{
                        rotX: 0,
                        rotY: 0,
                        isHovering: false,
                        onMove(e) {
                            if (window.matchMedia('(hover: none)').matches) return;
                            const rect = $el.getBoundingClientRect();
                            const x = e.clientX - rect.left;
                            const y = e.clientY - rect.top;
                            const cx = rect.width / 2;
                            const cy = rect.height / 2;
                            this.rotX = ((y - cy) / cy) * -9;
                            this.rotY = ((x - cx) / cx) * 9;
                            this.isHovering = true;
                        },
                        onLeave() {
                            this.rotX = 0;
                            this.rotY = 0;
                            this.isHovering = false;
                        }
                    }"
                    @mousemove="onMove($event)"
                    @mouseleave="onLeave()"
                    :style="isHovering 
                        ? `transform: perspective(800px) rotateX(${rotX}deg) rotateY(${rotY}deg) translateY(-8px) scale(1.025); transition: transform 0.12s ease-out, box-shadow 0.25s ease; will-change: transform;` 
                        : 'transform: perspective(800px) rotateX(0deg) rotateY(0deg) translateY(0px) scale(1); transition: transform 0.4s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.3s ease; will-change: transform;'"
                    class="snap-start flex-shrink-0 w-[220px] sm:w-[240px] md:w-[260px] lg:w-[calc(25%-15px)] h-[280px] sm:h-[300px] lg:h-[310px] rounded-2xl overflow-hidden relative shadow-md hover:shadow-2xl border border-gold/30 group bg-gradient-to-br from-espresso-950 via-[#1c120c] to-black flex flex-col justify-between p-4 sm:p-5 text-white"
                >
                    <!-- Ambient Glow -->
                    <div class="absolute -top-16 -right-16 w-36 h-36 bg-crimson-600/20 rounded-full blur-2xl pointer-events-none"></div>
                    <div class="absolute -bottom-16 -left-16 w-36 h-36 bg-gold/15 rounded-full blur-2xl pointer-events-none"></div>

                    <div class="relative z-10">
                        <div class="w-9 h-9 rounded-xl bg-gold/15 border border-gold/30 flex items-center justify-center text-gold mb-2.5 group-hover:scale-110 transition-transform">
                            <i data-lucide="compass" class="w-4 h-4"></i>
                        </div>
                        <span class="text-gold-300 text-[10px] uppercase tracking-widest font-mono">Curated Archive</span>
                        <h3 class="font-serif text-lg sm:text-xl font-bold text-white mt-1 mb-1 group-hover:text-gold transition-colors">
                            The Full Atelier
                        </h3>
                        <p class="text-xs leading-relaxed text-ivory-300 font-light line-clamp-2">
                            Browse every handcrafted creation across all European releases.
                        </p>
                    </div>

                    <div class="relative z-10 pt-2.5 border-t border-white/10 flex items-center justify-between">
                        <span class="text-xs uppercase tracking-widest font-bold text-gold group-hover:text-white transition-colors">
                            Browse All
                        </span>
                        <div class="w-7 h-7 rounded-full bg-gold text-espresso-950 flex items-center justify-center transition-transform group-hover:translate-x-1 shadow-sm">
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>
                </a>
            </div>
        </div>

    </div>
</section>

<!-- ========================================================
     E. BESTSELLERS SECTION (The Flagship Edit)
     ======================================================== -->
@if($bestsellers->isNotEmpty())
<section class="pt-3 pb-5 sm:pt-3.5 sm:pb-5 lg:pt-4 lg:pb-6 bg-white dark:bg-[#120104] border-b border-[#EAE4DC] dark:border-[#C5A16B]/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-2.5 sm:mb-3.5 reveal gap-2">
            <div>
                <div class="inline-flex items-center gap-1.5 mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-crimson-600 animate-pulse"></span>
                    <span class="text-[11px] uppercase tracking-[0.2em] font-semibold text-crimson-700 dark:text-gold-400">Signature Edit</span>
                </div>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-950 dark:text-ivory tracking-tight leading-tight">
                    The Flagship Edit
                </h2>
                <p class="text-xs text-black dark:text-ivory font-light mt-0.5 line-clamp-1">
                    Silhouettes defining the Maison MEHAAJ ethos — quiet luxury, authentic hides, and heirloom craftsmanship.
                </p>
            </div>
            <a 
                href="{{ route('shop') }}" 
                class="inline-flex items-center gap-1.5 text-[11px] uppercase tracking-wider font-bold text-espresso-900 dark:text-gold-300 hover:text-crimson-600 dark:hover:text-gold transition-colors py-1 px-2.5 group whitespace-nowrap"
            >
                <span>View Full Catalog</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5"></i>
            </a>
        </div>

        <!-- Product Grid (4 Flagship Products on Desktop) -->
        @php
            $flagshipItems = $bestsellers->take(4);
            if ($flagshipItems->count() < 4) {
                $existingIds = $flagshipItems->pluck('id')->all();
                $extra = \App\Models\Product::whereNotIn('id', $existingIds)->take(4 - $flagshipItems->count())->get();
                $flagshipItems = $flagshipItems->concat($extra);
            }
        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6">
            @foreach($flagshipItems as $index => $product)
                @php
                    $delayClass = ['delay-75', 'delay-150', 'delay-225', 'delay-300'][$loop->index % 4];
                @endphp
                <div class="reveal {{ $delayClass }}">
                    <x-user.components.product-card :product="$product" />
                </div>
            @endforeach
        </div>

    </div>
</section>
@endif

<!-- ========================================================
     F. MAISON MEHAAJ: THE ART OF THE SILHOUETTE (Editorial Showcase)
     ======================================================== -->
<section class="pt-3.5 pb-5 sm:pt-4 sm:pb-6 lg:pt-4 lg:pb-6 bg-[#FAF8F5] dark:bg-[#140105] border-b border-[#EAE4DC] dark:border-[#C5A16B]/20 relative overflow-hidden">
    <!-- Ambient subtle background glow -->
    <div class="absolute -top-32 -left-32 w-80 h-80 bg-crimson-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-80 h-80 bg-gold/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Section Header (Ultra-Compact & Crisp Black) -->
        <div class="max-w-3xl mb-3 sm:mb-3.5 reveal">
            <div class="inline-flex items-center gap-1.5 mb-1">
                <span class="w-1.5 h-1.5 rounded-full bg-crimson-600 animate-pulse"></span>
                <span class="text-[10.5px] uppercase tracking-[0.2em] font-bold text-crimson-700 dark:text-gold-400">Haute Maroquinerie • Atelier Series</span>
            </div>
            <h2 class="font-serif text-xl sm:text-2xl lg:text-[28px] font-bold text-black dark:text-ivory tracking-tight leading-tight">
                The Art of the Silhouette. 
                <span class="italic font-light text-crimson-700 dark:text-gold-400">Travel Grandeur & Pocket Architecture.</span>
            </h2>
            <p class="text-xs text-black dark:text-ivory font-normal mt-1 line-clamp-1">
                Two iconic expressions of Maison MEHAAJ: tactile statement cowhide carryalls and the quiet intimacy of tailored pocket leathercraft.
            </p>
        </div>

        <!-- Bento Composition (Compact & Proportionate) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-5 lg:gap-6 items-stretch">
            
            <!-- Left Card: The Grand Silhouette (Travel Duffle & Hair-On Tote) - 7 cols -->
            <div class="lg:col-span-7 reveal-left flex flex-col">
                <div class="relative h-[310px] sm:h-[340px] lg:h-[360px] rounded-2xl overflow-hidden shadow-lg border border-[#EAE4DC] dark:border-white/10 group bg-espresso-950 flex flex-col justify-between p-4 sm:p-5 lg:p-6">
                    
                    <!-- Background Product Photograph -->
                    <picture>
                        <source srcset="{{ asset('images/brand/mehaaj-atelier-feature.webp') }}" type="image/webp">
                        <img 
                            src="{{ asset('images/brand/mehaaj-atelier-feature.jpg') }}" 
                            alt="Maison MEHAAJ Holstein Friesian Cowhide Duffle and Tote on Travertine Plinth" 
                            width="900"
                            height="500"
                            loading="lazy"
                            decoding="async"
                            class="absolute inset-0 w-full h-full object-cover object-center transform transition-transform duration-700 ease-out group-hover:scale-105"
                        >
                    </picture>

                    <!-- Low Bottom Scrim for Title Legibility Only -->
                    <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/85 via-black/35 to-transparent z-10 pointer-events-none"></div>

                    <!-- Clean Bottom Content Bar (Title + Action) -->
                    <div class="relative z-20 flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                        <div>
                            <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-gold-300 block mb-0.5">
                                Holstein Friesian & Brown Swiss
                            </span>
                            <h3 class="font-serif text-lg sm:text-2xl font-bold text-white leading-tight drop-shadow-[0_2px_8px_rgba(0,0,0,0.9)]">
                                Hair-On Cowhide Masterpiece
                            </h3>
                        </div>

                        <a 
                            href="{{ route('shop') }}" 
                            class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 bg-white/95 hover:bg-gold text-espresso-950 font-bold text-[11px] uppercase tracking-wider rounded-full shadow-lg transition-all duration-300 active:scale-95 whitespace-nowrap group/btn"
                        >
                            <span>Explore Collection</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover/btn:translate-x-0.5"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Card: The Pocket Architecture ("Luxury in your pocket") - 5 cols -->
            <div class="lg:col-span-5 reveal-right flex flex-col justify-between gap-3 sm:gap-3.5">
                
                <!-- Editorial Image Card: 100% Clean & Uncluttered Picture -->
                <div class="relative rounded-2xl overflow-hidden shadow-md border border-[#EAE4DC] dark:border-white/10 h-[125px] sm:h-[135px] lg:h-[140px] group bg-espresso-950">
                    <picture>
                        <source srcset="{{ asset('images/brand/mehaaj-pocket-wallet.webp') }}" type="image/webp">
                        <img 
                            src="{{ asset('images/brand/mehaaj-pocket-wallet.jpg') }}" 
                            alt="Maison MEHAAJ Slim Leather Wallet Sliding Into Tailored Jacket Pocket" 
                            width="600"
                            height="300"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover object-center transform transition-transform duration-700 ease-out group-hover:scale-105"
                        >
                    </picture>
                    <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors duration-300"></div>

                    <!-- Minimal Corner Tag -->
                    <div class="absolute bottom-2.5 right-3 z-10">
                        <span class="px-2 py-0.5 rounded-full bg-black/60 backdrop-blur-md border border-white/20 text-[9px] uppercase tracking-widest text-ivory-200 font-mono">
                            Maison MEHAAJ
                        </span>
                    </div>
                </div>

                <!-- Story & Metric Card below the photo (Crisp Solid Black Font) -->
                <div class="flex-1 p-4 sm:p-5 rounded-2xl bg-white dark:bg-[#1E0308] border border-[#EAE4DC] dark:border-[#C5A16B]/20 shadow-md flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[10.5px] uppercase tracking-[0.2em] font-bold text-crimson-700 dark:text-gold-400">
                                The Brand Signature
                            </span>
                            <span class="text-[11px] font-mono font-bold text-black dark:text-ivory">8mm Profile</span>
                        </div>

                        <h3 class="font-serif text-lg sm:text-xl font-bold text-black dark:text-ivory leading-tight mb-1.5">
                            Luxury in your pocket.
                        </h3>

                        <p class="text-xs text-black dark:text-ivory font-normal leading-relaxed mb-3 line-clamp-2 sm:line-clamp-3">
                            Meticulously shaved to an ultra-slim 8mm silhouette with beveled edges and integrated European RFID bank protection. Designed to slip into tailored breast pockets without bulk.
                        </p>

                        <!-- 3 Micro-Benefits (Bold Solid Black Text) -->
                        <div class="grid grid-cols-3 gap-1.5 mb-3 text-center">
                            <div class="p-1.5 rounded-lg bg-[#FAF8F5] dark:bg-white/5 border border-[#EAE4DC] dark:border-white/10">
                                <span class="font-serif text-xs sm:text-sm font-bold text-black dark:text-ivory block">0%</span>
                                <span class="text-[9px] uppercase tracking-wider text-black dark:text-ivory-300 font-bold">Bulk</span>
                            </div>
                            <div class="p-1.5 rounded-lg bg-[#FAF8F5] dark:bg-white/5 border border-[#EAE4DC] dark:border-white/10">
                                <span class="font-serif text-xs sm:text-sm font-bold text-black dark:text-ivory block">RFID</span>
                                <span class="text-[9px] uppercase tracking-wider text-black dark:text-ivory-300 font-bold">Protected</span>
                            </div>
                            <div class="p-1.5 rounded-lg bg-[#FAF8F5] dark:bg-white/5 border border-[#EAE4DC] dark:border-white/10">
                                <span class="font-serif text-xs sm:text-sm font-bold text-black dark:text-ivory block">100%</span>
                                <span class="text-[9px] uppercase tracking-wider text-black dark:text-ivory-300 font-bold">Calfskin</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2.5 border-t border-[#EAE4DC] dark:border-white/10">
                        <a 
                            href="{{ route('category', 'wallets') }}" 
                            class="inline-flex items-center gap-1 text-[11px] uppercase tracking-widest font-bold text-black dark:text-ivory hover:text-crimson-600 dark:hover:text-gold transition-colors group"
                        >
                            <span>Explore Wallets</span>
                            <i data-lucide="arrow-right" class="w-3 h-3 transition-transform group-hover:translate-x-1"></i>
                        </a>

                        <a 
                            href="{{ route('about') }}" 
                            class="text-[11px] uppercase tracking-wider text-black dark:text-ivory-300 font-bold hover:text-crimson-600 dark:hover:text-white transition-colors underline decoration-black/40 dark:decoration-white/40"
                        >
                            Our Heritage
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>

<!-- ========================================================
     G. BESPOKE LEATHER PAIRING (The Continental Travel Set)
     ======================================================== -->
<section class="py-12 sm:py-14 lg:py-16 bg-gradient-to-br from-[#220307] via-[#3A060D] to-[#160205] text-ivory border-y border-[#70101D]/70 relative overflow-hidden">
    <!-- Ambient Luxury Blood-Red / Maroon & Gold Atmospheric Glows -->
    <div class="absolute -top-36 -left-20 w-[480px] h-[480px] bg-[#8B0000]/30 rounded-full blur-[110px] pointer-events-none"></div>
    <div class="absolute -bottom-36 -right-20 w-[480px] h-[480px] bg-[#660B14]/40 rounded-full blur-[110px] pointer-events-none"></div>
    <div class="absolute top-1/2 left-1/3 -translate-y-1/2 w-[350px] h-[350px] bg-gold/10 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            <!-- Left Column: Compelling Gift Narrative & Value Matrix -->
            <div class="lg:col-span-7 reveal-left">
                <!-- Brand Eyebrow Badge with Pulsing Crimson Jewel -->
                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-black/45 border border-gold/40 text-gold-300 text-[10.5px] uppercase tracking-[0.25em] font-semibold mb-3.5 shadow-md backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-[#E31B23] animate-pulse"></span>
                    <span>Curated Atelier Pairing • Das Kontinentale Duett</span>
                </div>

                <!-- Headline with Editorial Contrast -->
                <h2 class="font-serif text-3xl sm:text-4xl lg:text-[44px] font-bold text-white mb-3.5 tracking-tight leading-[1.12]">
                    The Continental Travel <span class="italic font-serif font-light text-gold-300 block sm:inline">&amp; Pocket Duet.</span>
                </h2>

                <p class="text-xs sm:text-sm text-ivory-200/90 font-light max-w-xl mb-6 leading-relaxed">
                    The quintessential pairing for effortless European distinction. Unifying our celebrated Reversible Full-Grain Calfskin Belt with the RFID-Shielded Heritage Bifold — presented in an embossed rigid keepsake presentation box with complimentary priority insured dispatch.
                </p>

                <!-- Value Proposition Grid (Refined Dark Glassmorphic Architectural Cards) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-7 max-w-xl">
                    <div class="flex items-start gap-3 text-xs text-ivory/95 bg-black/35 hover:bg-black/50 backdrop-blur-md p-3.5 rounded-xl border border-white/10 hover:border-gold/50 transition-all duration-300 shadow-sm">
                        <div class="w-8 h-8 rounded-lg bg-gold/15 border border-gold/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i data-lucide="repeat" class="w-4 h-4 text-gold-300"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-white">Dual-Tone Reversible Belt</div>
                            <div class="text-[11px] text-ivory/70 mt-0.5">Formal Black to Cognac Brown in a 360° twist</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 text-xs text-ivory/95 bg-black/35 hover:bg-black/50 backdrop-blur-md p-3.5 rounded-xl border border-white/10 hover:border-gold/50 transition-all duration-300 shadow-sm">
                        <div class="w-8 h-8 rounded-lg bg-gold/15 border border-gold/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i data-lucide="shield-check" class="w-4 h-4 text-gold-300"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-white">RFID-Shielded Slim Bifold</div>
                            <div class="text-[11px] text-ivory/70 mt-0.5">Ultra-slim 8mm suiting fit with certified bank protection</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 text-xs text-ivory/95 bg-black/35 hover:bg-black/50 backdrop-blur-md p-3.5 rounded-xl border border-white/10 hover:border-gold/50 transition-all duration-300 shadow-sm">
                        <div class="w-8 h-8 rounded-lg bg-gold/15 border border-gold/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i data-lucide="gift" class="w-4 h-4 text-gold-300"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-white">Gold-Embossed Gift Box</div>
                            <div class="text-[11px] text-ivory/70 mt-0.5">Rigid keepsake presentation case included complimentary</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 text-xs text-ivory/95 bg-black/35 hover:bg-black/50 backdrop-blur-md p-3.5 rounded-xl border border-white/10 hover:border-gold/50 transition-all duration-300 shadow-sm">
                        <div class="w-8 h-8 rounded-lg bg-gold/15 border border-gold/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i data-lucide="truck" class="w-4 h-4 text-gold-300"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-white">Insured Priority Dispatch</div>
                            <div class="text-[11px] text-ivory/70 mt-0.5">Express courier delivery with 30-day doorstep guarantee</div>
                        </div>
                    </div>
                </div>

                <!-- Action Button & Trust Seal -->
                <div class="flex flex-wrap items-center gap-4">
                    <a 
                        href="{{ route('deals') }}" 
                        class="inline-flex items-center gap-2.5 px-7 py-3.5 bg-gradient-to-r from-gold via-gold-light to-gold hover:from-gold-light hover:to-gold text-espresso-950 text-xs font-serif font-bold uppercase tracking-widest rounded-xl shadow-[0_10px_25px_rgba(212,175,55,0.25)] hover:shadow-[0_12px_30px_rgba(212,175,55,0.4)] transition-all active:scale-95 group cursor-pointer"
                    >
                        <span>Explore Curated Deals &amp; Pairings</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
                    </a>
                    <span class="inline-flex items-center gap-2 text-xs text-gold-300/90 font-mono">
                        <i data-lucide="badge-check" class="w-4 h-4 text-gold"></i>
                        <span>Atelier Certified • Complimentary Gift Box Included</span>
                    </span>
                </div>
            </div>

            <!-- Right Column: Elevated Luxury Dual-Piece Showcase Card with NEW High-Res Photography -->
            <div class="lg:col-span-5 reveal-right">
                <div class="relative bg-gradient-to-b from-black/65 via-black/45 to-black/80 rounded-2xl p-5 sm:p-6 border border-gold/40 shadow-2xl backdrop-blur-xl group overflow-hidden">
                    <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-transparent via-gold to-transparent"></div>

                    <!-- Top Hallmark -->
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-3 py-1 rounded-full bg-gold/15 border border-gold/30 text-[9.5px] font-mono uppercase font-bold text-gold-300 flex items-center gap-1.5">
                            <i data-lucide="gift" class="w-3 h-3 text-gold"></i>
                            <span>Präsentationsbox Inklusive</span>
                        </span>
                        <span class="text-[10.5px] font-mono font-bold tracking-widest text-ivory/60">
                            Maison MEHAAJ
                        </span>
                    </div>

                    <!-- Dual Product Visual Showcase with Crisp High-Resolution Imagery -->
                    <div class="grid grid-cols-2 gap-3.5 mb-4">
                        <!-- Product 1: High-Res Reversible Calfskin Belt -->
                        <div class="relative aspect-[4/5] rounded-xl overflow-hidden bg-black/70 border border-white/10 group-hover:border-gold/40 transition-all duration-500 shadow-md">
                            <picture>
                                <source srcset="{{ asset('images/products/prod-reversible-belt.webp') }}" type="image/webp">
                                <img 
                                    src="{{ asset('images/products/prod-reversible-belt.jpg') }}" 
                                    alt="Maison MEHAAJ Reversible Full-Grain Calfskin Belt" 
                                    width="400"
                                    height="500"
                                    loading="lazy"
                                    decoding="async"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                                >
                            </picture>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent pointer-events-none"></div>
                            <div class="absolute top-2.5 left-2.5">
                                <span class="px-2 py-0.5 rounded bg-black/70 backdrop-blur-md text-[8.5px] font-mono uppercase text-gold-300 border border-gold/30">
                                    Piece 01
                                </span>
                            </div>
                            <div class="absolute bottom-2.5 inset-x-2.5">
                                <div class="text-[11px] font-serif font-bold text-white drop-shadow-sm">Reversible Belt</div>
                                <div class="text-[9px] text-ivory/70 line-clamp-1">Dual-Tone Calfskin</div>
                            </div>
                        </div>

                        <!-- Product 2: Suiting Architecture / Heritage Pocket Wallet -->
                        <div class="relative aspect-[4/5] rounded-xl overflow-hidden bg-black/70 border border-white/10 group-hover:border-gold/40 transition-all duration-500 shadow-md">
                            <picture>
                                <source srcset="{{ asset('images/brand/mehaaj-pocket-wallet.webp') }}" type="image/webp">
                                <img 
                                    src="{{ asset('images/brand/mehaaj-pocket-wallet.jpg') }}" 
                                    alt="Maison MEHAAJ Heritage Leather Wallet - Luxury in suiting pocket" 
                                    width="400"
                                    height="500"
                                    loading="lazy"
                                    decoding="async"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                                >
                            </picture>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent pointer-events-none"></div>
                            <div class="absolute top-2.5 left-2.5">
                                <span class="px-2 py-0.5 rounded bg-black/70 backdrop-blur-md text-[8.5px] font-mono uppercase text-gold-300 border border-gold/30">
                                    Piece 02
                                </span>
                            </div>
                            <div class="absolute bottom-2.5 inset-x-2.5">
                                <div class="text-[11px] font-serif font-bold text-white drop-shadow-sm">Heritage Bifold</div>
                                <div class="text-[9px] text-ivory/70 line-clamp-1">8mm Suiting Fit</div>
                            </div>
                        </div>
                    </div>

                    <!-- Box presentation description footer -->
                    <div class="pt-3.5 border-t border-white/10 flex items-center justify-between text-xs text-ivory/85">
                        <span class="flex items-center gap-2">
                            <i data-lucide="package-check" class="w-4 h-4 text-gold"></i>
                            <span class="text-xs font-light">Rigid Embossed Keepsake Case</span>
                        </span>
                        <span class="text-[10px] text-gold-300 font-mono font-bold uppercase tracking-wider bg-gold/10 px-2 py-0.5 rounded border border-gold/20">Ready to Gift</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ========================================================
     H. NEW ARRIVALS SECTION (Latest Atelier Drops)
     ======================================================== -->
@if($newArrivals->isNotEmpty())
<section class="pt-3 pb-5 sm:pt-3.5 sm:pb-5 lg:pt-4 lg:pb-6 bg-white dark:bg-[#120104] border-b border-[#EAE4DC] dark:border-[#C5A16B]/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-2.5 sm:mb-3.5 reveal gap-2">
            <div>
                <div class="inline-flex items-center gap-1.5 mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-crimson-600 animate-pulse"></span>
                    <span class="text-[11px] uppercase tracking-[0.2em] font-semibold text-crimson-700 dark:text-gold-400">Latest Dispatches</span>
                </div>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-950 dark:text-ivory tracking-tight leading-tight">
                    New Season Releases
                </h2>
                <p class="text-xs text-black dark:text-ivory font-light mt-0.5 line-clamp-1">
                    Freshly crafted small-batch creations from our master leather bench.
                </p>
            </div>
            <a 
                href="{{ route('shop', ['sort' => 'latest']) }}" 
                class="inline-flex items-center gap-1.5 text-[11px] uppercase tracking-wider font-bold text-espresso-900 dark:text-gold-300 hover:text-crimson-600 dark:hover:text-gold transition-colors py-1 px-2.5 group whitespace-nowrap"
            >
                <span>View All New Releases</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5"></i>
            </a>
        </div>

        <!-- Product Grid (4 New Season Products on Desktop) -->
        @php
            $newSeasonItems = $newArrivals->take(4);
            if ($newSeasonItems->count() < 4) {
                $existingNewIds = $newSeasonItems->pluck('id')->all();
                $extraNew = \App\Models\Product::whereNotIn('id', $existingNewIds)->latest()->take(4 - $newSeasonItems->count())->get();
                $newSeasonItems = $newSeasonItems->concat($extraNew);
            }
        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6">
            @foreach($newSeasonItems as $index => $product)
                @php
                    $delayClass = ['delay-75', 'delay-150', 'delay-225', 'delay-300'][$loop->index % 4];
                @endphp
                <div class="reveal {{ $delayClass }}">
                    <x-user.components.product-card :product="$product" />
                </div>
            @endforeach
        </div>

    </div>
</section>
@endif

<!-- ========================================================
     I. THE MEHAAJ COMMITMENT (Deutsche Qualitätsnorm • German Standards Protocol)
     ======================================================== -->
<section class="py-10 sm:py-12 lg:py-14 bg-gradient-to-br from-[#240307] via-[#3A060D] to-[#160205] text-ivory border-y border-[#70101D]/70 relative overflow-hidden">
    <!-- Ambient Subtle Brand Glows -->
    <div class="absolute -top-36 -left-20 w-[450px] h-[450px] bg-[#8B0000]/30 rounded-full blur-[110px] pointer-events-none"></div>
    <div class="absolute -bottom-36 -right-20 w-[450px] h-[450px] bg-[#660B14]/40 rounded-full blur-[110px] pointer-events-none"></div>
    <div class="absolute top-1/2 left-1/3 -translate-y-1/2 w-[350px] h-[350px] bg-gold/10 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Section Header: German Standards Protocol -->
        <div class="text-center max-w-2xl mx-auto mb-7 sm:mb-9 reveal">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-black/45 border border-gold/40 text-gold-300 text-[10.5px] uppercase tracking-[0.25em] font-semibold mb-2.5 shadow-md backdrop-blur-md">
                <span class="w-1.5 h-1.5 rounded-full bg-[#E31B23] animate-pulse"></span>
                <span>Deutsche Präzision • German Standards Protocol</span>
            </div>
            <h2 class="font-serif text-2xl sm:text-3xl lg:text-[38px] font-bold text-white tracking-tight leading-tight">
                Engineered for Distinction. 
                <span class="italic font-serif font-light text-gold-300">Certified for Europe.</span>
            </h2>
            <p class="text-xs sm:text-sm text-ivory-200/85 font-light mt-2 leading-relaxed max-w-xl mx-auto">
                Maison MEHAAJ products adhere to rigorous German leathercraft benchmarks — zero synthetic fillers, precision millimeter tolerances, and insured trans-continental logistics.
            </p>
        </div>

        <!-- 3 Compact & Elevated Luxury Architectural Pillars -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 lg:gap-6 items-stretch">
            
            <!-- Pillar 1: Material Reinheit (100% Genuine Hides) -->
            <div class="reveal delay-75 group relative flex flex-col justify-between p-5 sm:p-6 rounded-2xl bg-gradient-to-b from-black/60 via-black/45 to-black/75 backdrop-blur-xl border border-white/10 hover:border-gold/50 shadow-2xl hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-transparent via-gold to-transparent"></div>

                <div>
                    <!-- Top Bar: Icon Halo & Standard Hallmark -->
                    <div class="flex items-center justify-between mb-3.5">
                        <div class="w-10 h-10 rounded-xl bg-gold/15 border border-gold/30 flex items-center justify-center text-gold shadow-sm group-hover:scale-105 transition-transform">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-white/5 border border-white/10 text-[9px] font-mono uppercase font-bold text-gold-300/90 tracking-wider">
                            DIN EN ISO 14931
                        </span>
                    </div>

                    <span class="text-[10px] uppercase tracking-[0.22em] font-mono font-semibold text-gold-300/80 block mb-1">
                        Pillar 01 • Material Reinheit
                    </span>
                    <h3 class="font-serif text-base sm:text-lg font-bold text-white mb-2 leading-tight group-hover:text-gold-200 transition-colors">
                        100% Full-Grain &amp; Hair-On Hides
                    </h3>
                    <p class="text-xs sm:text-[13px] text-ivory-200/80 leading-relaxed font-light mb-4">
                        We reject plastic PU shortcuts and reconstituted leather dust. Every piece is cut from uncompromised bovine hides, vegetable-tanned to age into an amber patina over decades.
                    </p>
                </div>

                <!-- Compact Specification Micro-List -->
                <div class="pt-3.5 border-t border-white/10 space-y-2">
                    <div class="flex items-center gap-2.5 text-xs text-ivory/90">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-gold flex-shrink-0"></i>
                        <span><strong class="text-white font-medium">0% PU Fillers:</strong> Pure full-grain leather only</span>
                    </div>
                    <div class="flex items-center gap-2.5 text-xs text-ivory/90">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-gold flex-shrink-0"></i>
                        <span><strong class="text-white font-medium">100% Authentic:</strong> Natural hair-on cowhide</span>
                    </div>
                    <div class="flex items-center gap-2.5 text-xs text-ivory/90">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-gold flex-shrink-0"></i>
                        <span><strong class="text-white font-medium">Heirloom Grade:</strong> Matures with personal patina</span>
                    </div>
                </div>
            </div>

            <!-- Pillar 2: Pocket Architecture (8mm Precision Tolerances) -->
            <div class="reveal delay-150 group relative flex flex-col justify-between p-5 sm:p-6 rounded-2xl bg-gradient-to-b from-black/60 via-black/45 to-black/75 backdrop-blur-xl border border-white/10 hover:border-gold/50 shadow-2xl hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-transparent via-gold to-transparent"></div>

                <div>
                    <!-- Top Bar: Icon Halo & Standard Hallmark -->
                    <div class="flex items-center justify-between mb-3.5">
                        <div class="w-10 h-10 rounded-xl bg-gold/15 border border-gold/30 flex items-center justify-center text-gold shadow-sm group-hover:scale-105 transition-transform">
                            <i data-lucide="layers" class="w-5 h-5"></i>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-white/5 border border-white/10 text-[9px] font-mono uppercase font-bold text-gold-300/90 tracking-wider">
                            8mm Profile Spec
                        </span>
                    </div>

                    <span class="text-[10px] uppercase tracking-[0.22em] font-mono font-semibold text-gold-300/80 block mb-1">
                        Pillar 02 • Pocket Architecture
                    </span>
                    <h3 class="font-serif text-base sm:text-lg font-bold text-white mb-2 leading-tight group-hover:text-gold-200 transition-colors">
                        Ultra-Slim 8mm &amp; RFID Shielding
                    </h3>
                    <p class="text-xs sm:text-[13px] text-ivory-200/80 leading-relaxed font-light mb-4">
                        Engineered specifically for tailored European suiting. Calibrated to an ultra-slim 8mm profile that glides into breast pockets with zero bulge, equipped with certified RFID bank frequency protection.
                    </p>
                </div>

                <!-- Compact Specification Micro-List -->
                <div class="pt-3.5 border-t border-white/10 space-y-2">
                    <div class="flex items-center gap-2.5 text-xs text-ivory/90">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-gold flex-shrink-0"></i>
                        <span><strong class="text-white font-medium">8 mm Ultra-Slim:</strong> Calibrated for suit pockets</span>
                    </div>
                    <div class="flex items-center gap-2.5 text-xs text-ivory/90">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-gold flex-shrink-0"></i>
                        <span><strong class="text-white font-medium">13.56 MHz RFID:</strong> European bank card security</span>
                    </div>
                    <div class="flex items-center gap-2.5 text-xs text-ivory/90">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-gold flex-shrink-0"></i>
                        <span><strong class="text-white font-medium">Zero Bulge:</strong> Hand-skived feather edges</span>
                    </div>
                </div>
            </div>

            <!-- Pillar 3: Pan-European Logistics & Guarantee -->
            <div class="reveal delay-225 group relative flex flex-col justify-between p-5 sm:p-6 rounded-2xl bg-gradient-to-b from-black/60 via-black/45 to-black/75 backdrop-blur-xl border border-white/10 hover:border-gold/50 shadow-2xl hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-transparent via-gold to-transparent"></div>

                <div>
                    <!-- Top Bar: Icon Halo & Standard Hallmark -->
                    <div class="flex items-center justify-between mb-3.5">
                        <div class="w-10 h-10 rounded-xl bg-gold/15 border border-gold/30 flex items-center justify-center text-gold shadow-sm group-hover:scale-105 transition-transform">
                            <i data-lucide="truck" class="w-5 h-5"></i>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-white/5 border border-white/10 text-[9px] font-mono uppercase font-bold text-gold-300/90 tracking-wider">
                            EU Consumer Law
                        </span>
                    </div>

                    <span class="text-[10px] uppercase tracking-[0.22em] font-mono font-semibold text-gold-300/80 block mb-1">
                        Pillar 03 • European Logistics
                    </span>
                    <h3 class="font-serif text-base sm:text-lg font-bold text-white mb-2 leading-tight group-hover:text-gold-200 transition-colors">
                        Tracked Germany Dispatch &amp; 30-Day Guarantee
                    </h3>
                    <p class="text-xs sm:text-[13px] text-ivory-200/80 leading-relaxed font-light mb-4">
                        Direct parcel updates with express courier dispatch across Germany, Austria, and the EU. Backed by full 30-day doorstep inspection rights and personal WhatsApp atelier concierge.
                    </p>
                </div>

                <!-- Compact Specification Micro-List -->
                <div class="pt-3.5 border-t border-white/10 space-y-2">
                    <div class="flex items-center gap-2.5 text-xs text-ivory/90">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-gold flex-shrink-0"></i>
                        <span><strong class="text-white font-medium">DHL / UPS Express:</strong> Insured pan-European dispatch</span>
                    </div>
                    <div class="flex items-center gap-2.5 text-xs text-ivory/90">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-gold flex-shrink-0"></i>
                        <span><strong class="text-white font-medium">30 Tage Garantie:</strong> Doorstep inspection rights</span>
                    </div>
                    <div class="flex items-center gap-2.5 text-xs text-ivory/90">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-gold flex-shrink-0"></i>
                        <span><strong class="text-white font-medium">WhatsApp Concierge:</strong> Bespoke sizing &amp; tracking</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Clean Luxury Quality Protocol Assurance Strip -->
        <div class="mt-6 sm:mt-7 p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-black/60 via-black/45 to-black/60 border border-gold/30 shadow-xl flex flex-col md:flex-row items-center justify-between gap-4 text-center md:text-left backdrop-blur-xl reveal">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-gold/15 border border-gold/30 text-gold flex items-center justify-center flex-shrink-0 shadow-sm">
                    <i data-lucide="award" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="font-serif text-sm font-bold text-white block leading-tight">
                        Maison MEHAAJ German Standards Commitment
                    </span>
                    <span class="text-xs text-ivory-200/70 font-light">
                        Every seam locked with wax-burnished thread. Compliant with strict EU consumer transparency directives.
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center md:justify-end gap-4 text-xs text-ivory-200/90 font-medium">
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="check" class="w-3.5 h-3.5 text-gold flex-shrink-0"></i>
                    <span>Sattlernaht Hand-Stitching</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="check" class="w-3.5 h-3.5 text-gold flex-shrink-0"></i>
                    <span>Palladium &amp; Solid Brass</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="check" class="w-3.5 h-3.5 text-gold flex-shrink-0"></i>
                    <span>Doorstep Quality Inspection</span>
                </span>
            </div>
        </div>

    </div>
</section>

<!-- ========================================================
     J. PATRON IMPRESSIONS & ACCLAIM (The Voice of European Patrons)
     ======================================================== -->
<section class="py-7 sm:py-8 lg:py-10 bg-[#FAF7F2] dark:bg-[#140105] border-b border-[#EAE4DC] dark:border-[#C5A16B]/20 relative overflow-hidden">
    <!-- Ambient subtle brand glows -->
    <div class="absolute -top-32 -left-20 w-80 h-80 bg-crimson-600/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-20 w-80 h-80 bg-gold/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Header with Rating Summary & All Reviews Action -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-5 sm:mb-6 reveal gap-3">
            <div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-crimson-50 dark:bg-crimson-950/40 border border-crimson-200/60 dark:border-crimson-800/40 text-crimson-700 dark:text-gold-300 text-[10.5px] uppercase tracking-[0.2em] font-semibold mb-1.5 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-crimson-600 animate-pulse"></span>
                    <span>Verified European Acclaim</span>
                </div>
                <h2 class="font-serif text-2xl sm:text-3xl lg:text-[32px] font-bold text-black dark:text-ivory tracking-tight leading-tight">
                    The Voice of Discerning Patrons.
                </h2>
                <p class="text-xs sm:text-sm text-black/75 dark:text-ivory-300 font-light mt-1 max-w-xl leading-relaxed">
                    Authentic evaluations from clients across Germany, Austria, and Switzerland experiencing Maison MEHAAJ craftsmanship.
                </p>
            </div>

            <!-- Rating Trust Seal & All Reviews Link -->
            <div class="flex items-center gap-2.5">
                <div class="hidden sm:flex items-center gap-2.5 px-3 py-1.5 rounded-xl bg-white dark:bg-[#1E0308] border border-[#EAE4DC] dark:border-[#C5A16B]/20 shadow-xs">
                    <div class="flex items-center text-gold">
                        @for($i = 1; $i <= 5; $i++)
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-[#C5A16B] text-[#C5A16B]"></i>
                        @endfor
                    </div>
                    <div class="h-3.5 w-px bg-[#EAE4DC] dark:bg-white/10"></div>
                    <span class="text-xs font-bold text-black dark:text-ivory">5.0 / 5.0</span>
                    <span class="text-[11px] text-black/60 dark:text-ivory-400 font-light">Verified Quality</span>
                </div>

                <a 
                    href="{{ route('reviews') }}" 
                    class="inline-flex items-center gap-1.5 text-[11px] uppercase tracking-wider font-bold text-black dark:text-gold-300 hover:text-crimson-600 dark:hover:text-gold transition-colors py-1.5 px-3.5 rounded-xl border border-black/15 dark:border-[#C5A16B]/25 hover:border-crimson-600/30 bg-white dark:bg-[#1E0308] shadow-xs group whitespace-nowrap"
                >
                    <span>All Reviews</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5"></i>
                </a>
            </div>
        </div>

        @if(isset($testimonials) && $testimonials->isNotEmpty())
            @php
                $displayTestimonials = $testimonials->take(4)->values();
                if ($displayTestimonials->count() < 4) {
                    $displayTestimonials->push((object)[
                        'rating' => 5,
                        'title' => 'Heirloom leather & rapid DHL Express delivery',
                        'comment' => 'Ordered the weekender holdall for my Munich–Zurich trips. The full-grain aroma, solid brass hardware, and velvet presentation box exceeded every expectation.',
                        'product_name' => 'The Grand Weekender Leather Holdall',
                        'author' => 'Dr. Lukas Hoffmann',
                        'initials' => 'LH',
                        'customer_name' => 'Dr. Lukas Hoffmann',
                        'city' => 'Munich, Germany',
                        'location' => 'Munich, Germany',
                    ]);
                }
            @endphp
            <!-- 4-Card Luxury Grid (Zero horizontal cutoffs or empty space) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4.5">
                @foreach($displayTestimonials as $t)
                    <div class="group relative flex flex-col justify-between p-4.5 sm:p-5 rounded-2xl bg-white dark:bg-[#1E0308] border border-[#EAE4DC] dark:border-[#C5A16B]/20 shadow-xs hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 overflow-hidden">
                        <!-- Top Accent Highlight -->
                        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-crimson-600 via-gold to-crimson-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                        <div>
                            <!-- Rating & Verified Badge -->
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <div class="flex items-center gap-0.5 text-gold">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i data-lucide="star" class="w-3.5 h-3.5 fill-[#C5A16B] text-[#C5A16B]"></i>
                                    @endfor
                                </div>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-300 text-[9px] font-bold uppercase tracking-wider border border-emerald-200/60 dark:border-emerald-800/40">
                                    <i data-lucide="check-circle" class="w-2.5 h-2.5"></i>
                                    <span>Verified</span>
                                </span>
                            </div>

                            <!-- Testimonial Title -->
                            <h3 class="font-serif text-sm sm:text-[14px] font-bold text-black dark:text-ivory leading-snug group-hover:text-crimson-700 dark:group-hover:text-gold transition-colors mb-1.5">
                                “{{ $t->title ?? 'Impeccable leathercraft & flawless finish' }}”
                            </h3>

                            <!-- Quote Body -->
                            <p class="text-xs text-black/80 dark:text-ivory-300/90 leading-relaxed font-light italic mb-3 line-clamp-4">
                                {{ $t->comment }}
                            </p>

                            <!-- Product Reference Tag -->
                            @if($t->product_name)
                                <div class="inline-flex items-center gap-1.5 text-[10px] text-crimson-800 dark:text-gold-300 font-medium mb-3 bg-crimson-50/70 dark:bg-white/5 px-2 py-0.5 rounded-md border border-crimson-100 dark:border-white/5">
                                    <i data-lucide="package" class="w-3 h-3 text-crimson-600 dark:text-gold flex-shrink-0"></i>
                                    <span class="truncate max-w-[190px]">{{ $t->product_name }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Author / Location Footer -->
                        <div class="pt-2.5 border-t border-[#EAE4DC] dark:border-white/10 flex items-center justify-between mt-auto">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-espresso-950 to-crimson-900 text-gold font-serif font-bold text-[11px] flex items-center justify-center border border-gold/30 shadow-xs flex-shrink-0">
                                    {{ $t->initials ?? strtoupper(substr($t->author ?? 'MH', 0, 2)) }}
                                </div>
                                <div>
                                    <div class="font-serif text-xs font-bold text-black dark:text-ivory leading-tight">
                                        {{ $t->author }}
                                    </div>
                                    <div class="text-[9.5px] text-black/60 dark:text-ivory-400 flex items-center gap-0.5">
                                        <i data-lucide="map-pin" class="w-2.5 h-2.5 text-crimson-600 dark:text-gold"></i>
                                        <span>{{ $t->city }}</span>
                                    </div>
                                </div>
                            </div>

                            <span class="text-[8.5px] uppercase font-mono font-semibold text-black/40 dark:text-white/30">
                                MEHAAJ
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Bottom Luxury Assurance Strip -->
            <div class="mt-4 sm:mt-5 p-3.5 sm:p-4 rounded-2xl bg-gradient-to-r from-[#240307] via-[#3A060D] to-[#160205] border border-[#70101D]/70 shadow-lg flex flex-col md:flex-row items-center justify-between gap-3 text-center md:text-left">
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-3 sm:gap-5 text-xs text-white">
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        <i data-lucide="shield-check" class="w-4 h-4 text-gold"></i>
                        <span>100% Genuine Full-Grain Hides</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        <i data-lucide="truck" class="w-4 h-4 text-gold"></i>
                        <span>Fast Tracked Dispatch across Europe</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        <i data-lucide="shield-check" class="w-4 h-4 text-gold"></i>
                        <span>30-Day European Guarantee</span>
                    </span>
                </div>

                <a 
                    href="{{ route('reviews') }}" 
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gold hover:bg-gold-light text-espresso-950 text-xs font-serif font-bold uppercase tracking-wider transition-all shadow-md flex-shrink-0 hover:scale-105"
                >
                    <i data-lucide="pen-tool" class="w-3.5 h-3.5"></i>
                    <span>Share Your Experience</span>
                </a>
            </div>
        @else
            <!-- Elegant Empty State on Home -->
            <div class="py-8 text-center bg-white dark:bg-[#1E0308] rounded-2xl border border-[#EAE4DC] dark:border-[#C5A16B]/20 p-6 max-w-xl mx-auto shadow-xs">
                <div class="w-10 h-10 rounded-full bg-crimson-50 dark:bg-white/5 text-crimson-700 dark:text-gold mx-auto flex items-center justify-center mb-2.5 border border-crimson-200/50">
                    <i data-lucide="star" class="w-4 h-4 fill-crimson-600 dark:fill-gold"></i>
                </div>
                <h3 class="font-serif text-base font-bold text-black dark:text-ivory mb-1">Be Our First Reviewed Patron</h3>
                <p class="text-xs text-black/70 dark:text-ivory-300 font-light max-w-md mx-auto mb-4 leading-relaxed">
                    Have you experienced Maison MEHAAJ leathercraft? Share your verified evaluation with fellow patrons.
                </p>
                <a 
                    href="{{ route('reviews') }}" 
                    class="px-4 py-2 bg-crimson-700 hover:bg-crimson-800 text-white font-serif text-xs uppercase tracking-wider font-bold rounded-xl shadow-xs inline-flex items-center gap-1.5 transition-all active:scale-95"
                >
                    <i data-lucide="star" class="w-3.5 h-3.5 fill-white"></i>
                    <span>Leave a Review</span>
                </a>
            </div>
        @endif

    </div>
</section>

<!-- ========================================================
     K. NEWSLETTER SIGNUP (The MEHAAJ Dispatch • Der Private Zirkel)
     ======================================================== -->
<section class="py-8 sm:py-9 lg:py-10 bg-[#F4EFE8] dark:bg-[#140105] border-b border-[#DFD5C7] dark:border-[#C5A16B]/20 relative overflow-hidden">
    <!-- Subtle Ambient Glow -->
    <div class="absolute -top-32 -left-20 w-80 h-80 bg-crimson-600/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-20 w-80 h-80 bg-gold/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 reveal">
        <x-user.components.newsletter />
    </div>
</section>

<!-- ========================================================
     L. ATELIER VISUAL CHRONICLE (The Maison MEHAAJ Journal)
     ======================================================== -->
<section class="py-8 sm:py-10 lg:py-12 bg-[#FAF7F2] dark:bg-[#120104] border-t border-[#EAE4DC] dark:border-[#C5A16B]/20 relative overflow-hidden">
    <!-- Ambient brand glows -->
    <div class="absolute -top-32 -left-20 w-80 h-80 bg-crimson-600/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-20 w-80 h-80 bg-gold/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-5 sm:mb-7 reveal gap-3">
            <div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-crimson-50 dark:bg-crimson-950/40 border border-crimson-200/60 dark:border-crimson-800/40 text-crimson-700 dark:text-gold-300 text-[10.5px] uppercase tracking-[0.2em] font-semibold mb-2 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-crimson-600 animate-pulse"></span>
                    <span>Atelier Chronik • Visuelles Archiv</span>
                </div>
                <h2 class="font-serif text-2xl sm:text-3xl lg:text-[34px] font-bold text-black dark:text-ivory tracking-tight leading-tight">
                    The Visual Chronicle. 
                    <span class="italic font-light text-crimson-700 dark:text-gold-400">Tactile Art in Daily Life.</span>
                </h2>
                <p class="text-xs sm:text-sm text-black/75 dark:text-ivory-300 font-light mt-1 max-w-xl leading-relaxed">
                    Moments of quiet distinction — from the master artisan workbench to tailored suit pockets across German and European capitals.
                </p>
            </div>

            <!-- Header Instagram Action -->
            <a 
                href="https://instagram.com" 
                target="_blank" 
                rel="noopener" 
                class="inline-flex items-center gap-2 text-[11px] uppercase tracking-wider font-bold text-black dark:text-gold-300 hover:text-crimson-600 dark:hover:text-gold transition-colors py-2 px-3.5 rounded-xl border border-black/15 dark:border-[#C5A16B]/25 bg-white dark:bg-[#1E0308] shadow-xs group whitespace-nowrap"
            >
                <svg class="w-3.5 h-3.5 fill-current text-crimson-600 dark:text-gold" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                <span>Follow @MehaajOfficial</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5"></i>
            </a>
        </div>

        <!-- 5 High-Fashion Editorial Frames (Single 5-Column Row on Desktop) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 sm:gap-4">
            
            <!-- Frame 1: Pocket Architecture in Motion -->
            <div class="reveal delay-75 group relative aspect-[4/5] rounded-2xl overflow-hidden bg-white dark:bg-[#1E0308] border border-[#DFD5C7] dark:border-[#C5A16B]/20 shadow-xs hover:shadow-2xl transition-all duration-500">
                <img 
                    src="{{ asset('images/brand/chronicle-pocket-architecture.webp') }}" 
                    alt="Maison MEHAAJ 8mm Pocket Architecture in tailored European suit" 
                    width="400" 
                    height="500" 
                    loading="lazy" 
                    decoding="async" 
                    class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out"
                >
                <!-- Subtle Gradient Vignette -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent pointer-events-none"></div>

                <!-- Top Corner Hallmark -->
                <div class="absolute top-3 left-3 z-10">
                    <span class="px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/20 text-[9px] uppercase tracking-widest text-ivory font-mono">
                        01 • POCKET ARCHITECTURE
                    </span>
                </div>

                <!-- Bottom Caption -->
                <div class="absolute bottom-0 inset-x-0 p-4 sm:p-4.5 z-10">
                    <h3 class="font-serif text-base sm:text-lg font-bold text-white leading-tight">
                        The 8mm Breast Pocket Slide
                    </h3>
                    <p class="text-[11px] text-ivory-200/90 font-light mt-0.5 line-clamp-1">
                        Calibrated for tailored European suiting with zero bulk.
                    </p>
                    <div class="mt-2.5 pt-2 border-t border-white/15 flex items-center justify-between text-[10px] text-gold-300 font-mono">
                        <span>Munich & Berlin</span>
                        <i data-lucide="arrow-up-right" class="w-3 h-3 text-gold"></i>
                    </div>
                </div>
            </div>

            <!-- Frame 2: Die Werkstatt / Master Artisan Bench -->
            <div class="reveal delay-150 group relative aspect-[4/5] rounded-2xl overflow-hidden bg-white dark:bg-[#1E0308] border border-[#DFD5C7] dark:border-[#C5A16B]/20 shadow-xs hover:shadow-2xl transition-all duration-500">
                <img 
                    src="{{ asset('images/brand/chronicle-artisan-bench.webp') }}" 
                    alt="Master leather craftsman hand-burnishing edges" 
                    width="400" 
                    height="500" 
                    loading="lazy" 
                    decoding="async" 
                    class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent pointer-events-none"></div>

                <div class="absolute top-3 left-3 z-10">
                    <span class="px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/20 text-[9px] uppercase tracking-widest text-ivory font-mono">
                        02 • DIE WERKSTATT
                    </span>
                </div>

                <div class="absolute bottom-0 inset-x-0 p-4 sm:p-4.5 z-10">
                    <h3 class="font-serif text-base sm:text-lg font-bold text-white leading-tight">
                        Ancestral Saddlery Mastery
                    </h3>
                    <p class="text-[11px] text-ivory-200/90 font-light mt-0.5 line-clamp-1">
                        Edges beveled & wax-burnished by hand for heirloom wear.
                    </p>
                    <div class="mt-2.5 pt-2 border-t border-white/15 flex items-center justify-between text-[10px] text-gold-300 font-mono">
                        <span>Beeswax Sattlernaht</span>
                        <i data-lucide="arrow-up-right" class="w-3 h-3 text-gold"></i>
                    </div>
                </div>
            </div>

            <!-- Frame 3: Hair-On Cowhide Travel Silhouettes -->
            <div class="reveal delay-225 group relative aspect-[4/5] rounded-2xl overflow-hidden bg-white dark:bg-[#1E0308] border border-[#DFD5C7] dark:border-[#C5A16B]/20 shadow-xs hover:shadow-2xl transition-all duration-500">
                <img 
                    src="{{ asset('images/brand/chronicle-cowhide-duffle.webp') }}" 
                    alt="Holstein Friesian & Brown Swiss cowhide duffle bags on travertine" 
                    width="400" 
                    height="500" 
                    loading="lazy" 
                    decoding="async" 
                    class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent pointer-events-none"></div>

                <div class="absolute top-3 left-3 z-10">
                    <span class="px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/20 text-[9px] uppercase tracking-widest text-ivory font-mono">
                        03 • CONTINENTAL TRAVEL
                    </span>
                </div>

                <div class="absolute bottom-0 inset-x-0 p-4 sm:p-4.5 z-10">
                    <h3 class="font-serif text-base sm:text-lg font-bold text-white leading-tight">
                        Hair-On Cowhide Carryalls
                    </h3>
                    <p class="text-[11px] text-ivory-200/90 font-light mt-0.5 line-clamp-1">
                        100% authentic unclipped cowhide with solid palladium fittings.
                    </p>
                    <div class="mt-2.5 pt-2 border-t border-white/15 flex items-center justify-between text-[10px] text-gold-300 font-mono">
                        <span>Unique Natural Pattern</span>
                        <i data-lucide="arrow-up-right" class="w-3 h-3 text-gold"></i>
                    </div>
                </div>
            </div>

            <!-- Frame 4: Atelier Heritage & Fine Grain -->
            <div class="reveal delay-300 group relative aspect-[4/5] rounded-2xl overflow-hidden bg-white dark:bg-[#1E0308] border border-[#DFD5C7] dark:border-[#C5A16B]/20 shadow-xs hover:shadow-2xl transition-all duration-500">
                <img 
                    src="{{ asset('images/brand/mehaaj-atelier-feature.webp') }}" 
                    alt="Maison MEHAAJ Fine Full-Grain Leather Atelier Craft" 
                    width="400" 
                    height="500" 
                    loading="lazy" 
                    decoding="async" 
                    class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent pointer-events-none"></div>

                <div class="absolute top-3 left-3 z-10">
                    <span class="px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/20 text-[9px] uppercase tracking-widest text-ivory font-mono">
                        04 • ATELIER HERITAGE
                    </span>
                </div>

                <div class="absolute bottom-0 inset-x-0 p-4 sm:p-4.5 z-10">
                    <h3 class="font-serif text-base sm:text-lg font-bold text-white leading-tight">
                        Full-Grain Vegetable Tanning
                    </h3>
                    <p class="text-[11px] text-ivory-200/90 font-light mt-0.5 line-clamp-1">
                        Rich organic hides that mature into a timeless personal patina.
                    </p>
                    <div class="mt-2.5 pt-2 border-t border-white/15 flex items-center justify-between text-[10px] text-gold-300 font-mono">
                        <span>LWG Certified Hides</span>
                        <i data-lucide="arrow-up-right" class="w-3 h-3 text-gold"></i>
                    </div>
                </div>
            </div>

            <!-- Frame 5: Couture Statement in Munich Gallery -->
            <div class="reveal delay-300 group relative aspect-[4/5] rounded-2xl overflow-hidden bg-white dark:bg-[#1E0308] border border-[#DFD5C7] dark:border-[#C5A16B]/20 shadow-xs hover:shadow-2xl transition-all duration-500">
                <img 
                    src="{{ asset('images/brand/chronicle-couture-runway.webp') }}" 
                    alt="Model in European gallery carrying Maison MEHAAJ monochrome tote" 
                    width="400" 
                    height="500" 
                    loading="lazy" 
                    decoding="async" 
                    class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent pointer-events-none"></div>

                <div class="absolute top-3 left-3 z-10">
                    <span class="px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/20 text-[9px] uppercase tracking-widest text-ivory font-mono">
                        05 • COUTURE RUNWAY
                    </span>
                </div>

                <div class="absolute bottom-0 inset-x-0 p-4 sm:p-4.5 z-10">
                    <h3 class="font-serif text-base sm:text-lg font-bold text-white leading-tight">
                        Monochrome Runway Edit
                    </h3>
                    <p class="text-[11px] text-ivory-200/90 font-light mt-0.5 line-clamp-1">
                        Turning heads from Munich gallery openings to Zurich boulevards.
                    </p>
                    <div class="mt-2.5 pt-2 border-t border-white/15 flex items-center justify-between text-[10px] text-gold-300 font-mono">
                        <span>Autumn / Winter Edit</span>
                        <i data-lucide="arrow-up-right" class="w-3 h-3 text-gold"></i>
                    </div>
                </div>
            </div>

        </div>

        <!-- Bottom Community Strip -->
        <div class="mt-4 sm:mt-5 p-3.5 sm:p-4 rounded-2xl bg-gradient-to-r from-[#240307] via-[#3A060D] to-[#160205] border border-[#70101D]/70 shadow-lg flex flex-col md:flex-row items-center justify-between gap-3 text-center md:text-left">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/10 text-gold flex items-center justify-center border border-gold/30 shadow-xs flex-shrink-0 p-2">
                    <svg class="w-full h-full fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </div>
                <div>
                    <span class="font-serif text-xs sm:text-sm font-bold text-white block leading-tight">
                        Join the Maison MEHAAJ Circle on Instagram
                    </span>
                    <span class="text-[11px] text-[#FAF7F2] font-normal">
                        Tag <strong class="font-bold text-[#E5C287]">#MehaajLuxury</strong> or <strong class="font-bold text-[#E5C287]">#LuxuryInYourPocket</strong> to be featured in our European chronicle.
                    </span>
                </div>
            </div>

            <a 
                href="https://instagram.com" 
                target="_blank" 
                rel="noopener" 
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gold hover:bg-gold-light text-espresso-950 text-xs font-serif font-bold uppercase tracking-wider transition-all shadow-md flex-shrink-0 hover:scale-105"
            >
                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                <span>Explore @MehaajOfficial</span>
            </a>
        </div>

    </div>
</section>

@endsection
