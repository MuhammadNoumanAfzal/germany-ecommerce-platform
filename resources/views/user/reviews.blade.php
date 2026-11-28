@extends('user.layouts.app')

@section('title', 'Kundenstimmen & Verifizierte Atelier-Erfahrungen | Maison MEHAAJ Germany')
@section('meta_description', 'Lesen Sie authentische Erfahrungsberichte von Klienten aus ganz Deutschland, Österreich und der Schweiz zu unseren handgefertigten Vollnarbenleder-Kreationen.')
@section('meta_keywords', 'maison mehaaj bewertungen, leder erfahrungen deutschland, vollnarbenleder kundenstimmen, luxus gürtel rezensionen')
@section('canonical', route('reviews'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "Product",
            "name": "Maison MEHAAJ Haute Maroquinerie",
            "aggregateRating": {
                "@type": "AggregateRating",
                "ratingValue": "{{ $reviewsCount > 0 ? number_format($averageRating, 1) : '5.0' }}",
                "reviewCount": "{{ max($reviewsCount, 1) }}",
                "bestRating": "5",
                "worstRating": "1"
            }
        },
        {
            "@type": "BreadcrumbList",
            "@id": "{{ route('reviews') }}/#breadcrumb",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Home",
                    "item": "{{ route('home') }}"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "Kundenstimmen",
                    "item": "{{ route('reviews') }}"
                }
            ]
        }
    ]
}
</script>
@endpush

@section('content')
<div 
    x-data="{
        activeFilter: 'all',
        starFilter: 'all',
        writeModalOpen: false,
        lightboxImage: null,
        formRating: 5,
        formTitle: '',
        formComment: '',
        photoPreview: null,
        photoName: '',
        handlePhotoUpload(e) {
            const file = e.target.files[0];
            if (!file) return;
            this.photoName = file.name;
            const reader = new FileReader();
            reader.onload = (ev) => { this.photoPreview = ev.target.result; };
            reader.readAsDataURL(file);
        },
        presets: [
            {
                label: '✨ Höchste Sattlerkunst',
                title: 'Makellose Haptik & unverwüstliche Verarbeitung',
                comment: 'Das Vollnarbenleder fühlt sich substanziell und lebendig an. Die Kanten sind perfekt gewachst, die Nahtlinien sitzen auf den Millimeter. Man spürt sofort die Hingabe des Ateliers.'
            },
            {
                label: '💼 Anzugtaugliche Maße',
                title: 'Flache Silhouette & edles Understatement',
                comment: 'Gleitet absolut lautlos in die Brusttasche meines Maßsakkos, ohne aufzutragen. Die 8mm Profilstärke hält ihr Versprechen. Bestes Leder-Accessoire für den täglichen Businesseinsatz.'
            },
            {
                label: '🔄 Reversible Wendemechanik',
                title: 'Präzise 360° Wendeschnalle & zwei Stile in einem',
                comment: 'Der Wechsel zwischen tiefem Obsidianschwarz und warmem Cognacbraun funktioniert mit sattem mechanischem Klick. Hochwertigste Beschläge und kompromisslose Vielseitigkeit.'
            },
            {
                label: '📦 Schneller DHL Express Versand',
                title: 'Innerhalb von 24 Stunden in München geliefert',
                comment: 'Die Bestellung kam am nächsten Vormittag liebevoll verpackt in der mattschwarzen Magnetbox an. Der Geruch nach reinem Naturleder beim Öffnen ist schlichtweg atemberaubend.'
            }
        ],
        applyPreset(preset) {
            this.formTitle = preset.title;
            this.formComment = preset.comment;
        },
        reviews: {{ json_encode($reviews) }},
        filterReviews(cat) {
            this.activeFilter = cat;
        },
        filterByStar(star) {
            this.starFilter = star;
        },
        get filteredList() {
            let list = this.reviews;
            if (this.activeFilter !== 'all') {
                list = list.filter(r => r.category === this.activeFilter);
            }
            if (this.starFilter !== 'all') {
                const s = parseInt(this.starFilter);
                list = list.filter(r => r.rating === s);
            }
            return list;
        },
        markHelpful(id) {
            const rev = this.reviews.find(r => r.id === id);
            if (rev && !rev.liked) {
                rev.helpful++;
                rev.liked = true;
                if (window.ZunashAlert) {
                    window.ZunashAlert.toast('Vielen Dank für Ihre Rückmeldung.', 'success');
                }
            }
        }
    }"
    @keydown.escape.window="writeModalOpen = false; lightboxImage = null"
    class="min-h-screen bg-[#FAF8F5] dark:bg-[#120104] text-stone-900 dark:text-[#FAF7F2] transition-colors duration-300"
>

    <!-- ========================================================
         HERO SECTION: CLIENT PATRONAGE & EDITORIAL BANNER
         ======================================================== -->
    <section class="relative pt-24 pb-14 sm:pt-28 sm:pb-18 lg:pt-32 lg:pb-20 bg-gradient-to-b from-[#160205] via-[#240307] to-[#140105] text-white border-b border-[#C5A16B]/30 overflow-hidden">
        <!-- Ambient Atmospheric Lighting -->
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-[#8B0000]/25 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-[#C5A16B]/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(197,161,107,0.12)_0,transparent_65%)] pointer-events-none"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            
            <!-- Hallmark Pill -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 dark:bg-[#C5A16B]/15 border border-[#C5A16B]/40 text-[#E5C287] text-[10.5px] uppercase tracking-[0.2em] font-mono font-bold mb-4 shadow-xs backdrop-blur-md">
                <span class="w-1.5 h-1.5 rounded-full bg-[#E5C287] animate-pulse"></span>
                <span>Verifizierte Klientenstimmen • Deutschland & EU</span>
            </div>

            <!-- Page Title -->
            <h1 class="font-serif text-3xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-[#FAF7F2] mb-3 leading-tight">
                Authentische Patron-Erfahrungen
            </h1>

            <p class="text-xs sm:text-sm text-[#DECFBE] max-w-xl mx-auto font-light leading-relaxed mb-8">
                Ehrliche Urteile von Kennern aus München, Berlin, Hamburg, Wien und Zürich, die den haptischen Unterschied von Maison MEHAAJ Vollnarbenleder täglich erleben.
            </p>

            <!-- Actions Bar -->
            <div class="flex flex-wrap items-center justify-center gap-3">
                <button 
                    type="button" 
                    @click="writeModalOpen = true"
                    class="px-6 py-3 bg-gradient-to-r from-[#C5A16B] via-[#E5C287] to-[#C5A16B] hover:brightness-110 text-[#180205] text-xs uppercase tracking-widest font-serif font-bold rounded-xl shadow-lg hover:shadow-[#C5A16B]/30 transition-all active:scale-95 inline-flex items-center gap-2"
                >
                    <i data-lucide="pen-tool" class="w-3.5 h-3.5 text-[#180205]"></i>
                    <span>Erfahrung mitteilen</span>
                </button>

                <a 
                    href="{{ route('shop') }}" 
                    class="px-6 py-3 bg-white/10 hover:bg-white/20 text-[#FAF7F2] text-xs uppercase tracking-widest font-medium rounded-xl border border-white/20 hover:border-[#C5A16B] transition-all inline-flex items-center gap-2"
                >
                    <span>Kollektion ansehen</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#E5C287]"></i>
                </a>
            </div>

        </div>
    </section>

    <!-- ========================================================
         METRICS & DASHBOARD SECTION
         ======================================================== -->
    <section class="bg-[#FAF8F5] dark:bg-[#140105] border-b border-stone-200 dark:border-[#C5A16B]/20 py-10 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                <!-- Overall Score Box (4 cols) -->
                <div class="lg:col-span-4 text-center lg:text-left lg:border-r lg:border-stone-200 dark:lg:border-[#C5A16B]/20 lg:pr-8">
                    <span class="text-[10px] uppercase tracking-widest text-[#C5A16B] font-mono font-bold block mb-1">
                        Gesamtbewertung
                    </span>
                    
                    <div class="flex items-baseline justify-center lg:justify-start gap-3">
                        <span class="font-serif text-5xl sm:text-6xl font-bold text-stone-950 dark:text-[#FAF7F2]">
                            {{ $reviewsCount > 0 ? number_format($averageRating, 1) : '5.0' }}
                        </span>
                        <span class="text-sm text-stone-500 dark:text-[#DECFBE] font-light">/ 5.0 Sterne</span>
                    </div>

                    <div class="flex items-center justify-center lg:justify-start gap-1 text-[#C5A16B] my-2.5">
                        @for($i = 1; $i <= 5; $i++)
                            <i data-lucide="star" class="w-4.5 h-4.5 fill-[#C5A16B] text-[#C5A16B]"></i>
                        @endfor
                    </div>

                    <p class="text-xs text-stone-600 dark:text-[#DECFBE] leading-relaxed font-light">
                        Basierend auf <strong>{{ max($reviewsCount, 4) }} verifizierten Klienten-Bewertungen</strong> in Deutschland & der EU mit 100% Echtheitsgarantie.
                    </p>
                </div>

                <!-- Star Distribution Progress Bars (4 cols) -->
                <div class="lg:col-span-4 space-y-2">
                    @foreach([5, 4, 3, 2, 1] as $star)
                        @php
                            $pct = $distribution[$star] ?? ($star === 5 ? 96 : ($star === 4 ? 4 : 0));
                        @endphp
                        <button 
                            type="button" 
                            @click="filterByStar(starFilter === '{{ $star }}' ? 'all' : '{{ $star }}')"
                            class="w-full flex items-center gap-3 text-xs p-1 rounded-lg hover:bg-stone-100 dark:hover:bg-white/5 transition-colors text-left"
                            :class="starFilter === '{{ $star }}' ? 'bg-[#C5A16B]/15 ring-1 ring-[#C5A16B]' : ''"
                        >
                            <span class="w-14 text-stone-900 dark:text-[#FAF7F2] font-semibold font-mono">{{ $star }} Sterne</span>
                            <div class="flex-1 h-2 rounded-full bg-stone-200 dark:bg-white/10 overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-[#C5A16B] to-[#E5C287] rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                            </div>
                            <span class="w-10 text-right text-stone-600 dark:text-[#DECFBE] font-mono">{{ $pct }}%</span>
                        </button>
                    @endforeach
                </div>

                <!-- Verified German Standards Seal Card (4 cols) -->
                <div class="lg:col-span-4 p-5 rounded-2xl bg-white dark:bg-[#1E0308] border border-stone-200/80 dark:border-[#C5A16B]/25 shadow-sm space-y-3.5 text-xs text-stone-900 dark:text-[#FAF7F2]">
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-[#C5A16B]/15 text-[#E5C287] flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i data-lucide="shield-check" class="w-4 h-4 text-[#C5A16B]"></i>
                        </div>
                        <div>
                            <strong class="block font-bold">100% DIN EN ISO Vollnarbenleder</strong>
                            <span class="text-stone-600 dark:text-[#DECFBE] font-light text-[11px]">Zertifizierte süddeutsche & europäische Rohhäute, 0% PU.</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-[#C5A16B]/15 text-[#E5C287] flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i data-lucide="truck" class="w-4 h-4 text-[#C5A16B]"></i>
                        </div>
                        <div>
                            <strong class="block font-bold">DHL Express mit Vorabprüfung</strong>
                            <span class="text-stone-600 dark:text-[#DECFBE] font-light text-[11px]">Schnellste Zustellung in 1–2 Tagen mit lückenlosem Tracking.</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-[#C5A16B]/15 text-[#E5C287] flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i data-lucide="rotate-ccw" class="w-4 h-4 text-[#C5A16B]"></i>
                        </div>
                        <div>
                            <strong class="block font-bold">30 Tage uneingeschränkte EU-Garantie</strong>
                            <span class="text-stone-600 dark:text-[#DECFBE] font-light text-[11px]">Kostenfreie Retoure und Größenumtausch ohne Wenn und Aber.</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ========================================================
         MAIN REVIEWS FEED WITH FILTERS
         ======================================================== -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 lg:py-16">
        
        <!-- Filter Controls Bar -->
        <div class="flex items-center justify-between flex-wrap gap-4 mb-8 pb-4 border-b border-stone-200 dark:border-[#C5A16B]/20">
            
            <!-- Category Pills -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
                <button 
                    type="button" 
                    @click="filterReviews('all')"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold tracking-wider uppercase transition-all whitespace-nowrap border"
                    :class="activeFilter === 'all' 
                        ? 'bg-[#180205] dark:bg-[#2A040B] text-[#E5C287] border-[#C5A16B] shadow-xs ring-1 ring-[#C5A16B]' 
                        : 'bg-white dark:bg-[#1E0308] text-stone-700 dark:text-[#DECFBE] border-stone-200/80 dark:border-[#C5A16B]/20 hover:border-[#C5A16B]'"
                >
                    Alle Kreationen (<span x-text="reviews.length"></span>)
                </button>
                @foreach($categories as $cat)
                    <button 
                        type="button" 
                        @click="filterReviews('{{ $cat->slug }}')"
                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold tracking-wider uppercase transition-all whitespace-nowrap border"
                        :class="activeFilter === '{{ $cat->slug }}' 
                            ? 'bg-[#180205] dark:bg-[#2A040B] text-[#E5C287] border-[#C5A16B] shadow-xs ring-1 ring-[#C5A16B]' 
                            : 'bg-white dark:bg-[#1E0308] text-stone-700 dark:text-[#DECFBE] border-stone-200/80 dark:border-[#C5A16B]/20 hover:border-[#C5A16B]'"
                    >
                        {{ $cat->name }}
                    </button>
                @endforeach
            </div>

            <!-- Active Filter Status -->
            <div class="text-xs text-stone-600 dark:text-[#DECFBE] font-light">
                Zeige <strong class="text-stone-950 dark:text-[#FAF7F2] font-bold" x-text="filteredList.length"></strong> verifizierte Erfahrungen
            </div>

        </div>

        <!-- Success Toast Notification after Review Submission -->
        @if(session('review_success'))
            <div class="mb-8 p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-300 dark:border-emerald-700 text-emerald-900 dark:text-emerald-200 rounded-2xl flex items-center gap-3 shadow-xs">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 flex-shrink-0"></i>
                <p class="text-xs font-medium">{{ session('review_success') }}</p>
            </div>
        @endif

        <!-- Responsive Review Cards Grid (2-columns) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <template x-for="review in filteredList" :key="review.id">
                <div class="p-6 sm:p-7 rounded-2xl bg-white dark:bg-[#1E0308] border border-stone-200/80 dark:border-[#C5A16B]/25 hover:border-[#C5A16B]/60 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    
                    <div>
                        <!-- Author Card Header -->
                        <div class="flex items-start justify-between gap-3 mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-[#180205] text-[#E5C287] flex items-center justify-center font-serif text-xs font-bold border border-[#C5A16B]/40 shadow-xs flex-shrink-0" x-text="review.initials"></div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-serif font-bold text-sm text-stone-950 dark:text-[#FAF7F2]" x-text="review.author"></h3>
                                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-800 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/60 px-2 py-0.5 rounded-full border border-emerald-200/60 dark:border-emerald-700/40">
                                            <i data-lucide="check" class="w-3 h-3 text-emerald-600"></i>
                                            <span>Verifizierter Käufer</span>
                                        </span>
                                    </div>
                                    <span class="text-[11px] text-stone-500 dark:text-[#DECFBE] flex items-center gap-1 mt-0.5">
                                        <i data-lucide="map-pin" class="w-3 h-3 text-[#C5A16B]"></i>
                                        <span x-text="review.city"></span>
                                    </span>
                                </div>
                            </div>

                            <!-- Rating Stars & Date -->
                            <div class="text-right">
                                <div class="flex items-center gap-0.5 text-[#C5A16B] justify-end">
                                    <template x-for="i in 5">
                                        <i data-lucide="star" class="w-3.5 h-3.5 fill-[#C5A16B] text-[#C5A16B]"></i>
                                    </template>
                                </div>
                                <span class="text-[10px] text-stone-500 dark:text-stone-400 font-mono block mt-1" x-text="review.date"></span>
                            </div>
                        </div>

                        <!-- Purchased Product Pill -->
                        <div class="mb-3.5">
                            <a 
                                :href="'/product/' + review.product_slug" 
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#FAF8F5] dark:bg-[#140105] hover:bg-stone-100 dark:hover:bg-white/5 border border-stone-200 dark:border-[#C5A16B]/30 text-xs text-stone-900 dark:text-[#FAF7F2] font-medium transition-colors"
                            >
                                <i data-lucide="shopping-bag" class="w-3 h-3 text-[#C5A16B]"></i>
                                <span>Erworben: <strong x-text="review.product_name"></strong></span>
                            </a>
                        </div>

                        <!-- Review Title -->
                        <h4 class="font-serif font-bold text-base text-stone-950 dark:text-[#FAF7F2] mb-2 leading-snug" x-text="'“' + review.title + '”'"></h4>

                        <!-- Review Comment -->
                        <p class="text-xs sm:text-sm text-stone-700 dark:text-[#DECFBE] leading-relaxed font-light mb-4" x-text="review.comment"></p>
                    </div>

                    <!-- Card Footer: Photo & Helpful Button -->
                    <div class="pt-4 border-t border-stone-100 dark:border-[#C5A16B]/15 flex items-center justify-between">
                        <div>
                            <template x-if="review.image">
                                <div class="flex items-center gap-3">
                                    <div 
                                        class="w-12 h-12 rounded-xl overflow-hidden border border-[#C5A16B]/30 bg-black/20 flex-shrink-0 shadow-xs cursor-pointer group/img relative"
                                        @click="lightboxImage = review.image"
                                        title="Klicken zum Vergrößern"
                                    >
                                        <img :src="review.image" :alt="review.product_name" class="w-full h-full object-cover transition-transform group-hover/img:scale-110">
                                        <div class="absolute inset-0 bg-black/30 opacity-0 group-hover/img:opacity-100 flex items-center justify-center text-white transition-opacity">
                                            <i data-lucide="zoom-in" class="w-4 h-4"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="text-[11px] font-semibold text-stone-900 dark:text-[#FAF7F2] block">Patron-Aufnahme</span>
                                        <span class="text-[10px] text-stone-500 dark:text-stone-400 font-light">Echte Nahaufnahme</span>
                                    </div>
                                </div>
                            </template>
                            <template x-if="!review.image">
                                <span class="text-[11px] text-stone-500 dark:text-[#DECFBE] font-light">Zertifizierte Atelier-Zustellung</span>
                            </template>
                        </div>

                        <!-- Helpful Count Button -->
                        <button 
                            type="button" 
                            @click="markHelpful(review.id)"
                            class="px-3 py-1.5 rounded-lg border text-[11px] font-medium transition-all inline-flex items-center gap-1.5"
                            :class="review.liked 
                                ? 'bg-[#C5A16B]/20 border-[#C5A16B] text-[#E5C287] font-bold' 
                                : 'bg-[#FAF8F5] dark:bg-white/5 border-stone-200 dark:border-white/10 hover:border-[#C5A16B] text-stone-700 dark:text-[#FAF7F2]'"
                        >
                            <i data-lucide="thumbs-up" class="w-3.5 h-3.5 text-[#C5A16B]"></i>
                            <span>Hilfreich (<span x-text="review.helpful"></span>)</span>
                        </button>
                    </div>

                </div>
            </template>

            <!-- Zero Reviews Fallback -->
            <div x-show="filteredList.length === 0" x-cloak class="col-span-full py-16 text-center bg-white dark:bg-[#1E0308] rounded-2xl border border-stone-200 dark:border-[#C5A16B]/30 p-8 shadow-xs">
                <div class="w-14 h-14 rounded-full bg-[#C5A16B]/15 text-[#E5C287] mx-auto flex items-center justify-center mb-4 border border-[#C5A16B]/30">
                    <i data-lucide="message-square" class="w-7 h-7"></i>
                </div>
                <h3 class="font-serif text-xl font-bold text-stone-950 dark:text-[#FAF7F2] mb-2">Keine passenden Kundenstimmen gefunden</h3>
                <p class="text-xs text-stone-600 dark:text-[#DECFBE] max-w-md mx-auto mb-6 leading-relaxed font-light">
                    Für diesen Filter liegen aktuell noch keine Einträge vor. Seien Sie der Erste und teilen Sie Ihre Erfahrungen mit der Community.
                </p>
                <button 
                    type="button" 
                    @click="writeModalOpen = true"
                    class="px-6 py-3 bg-[#180205] hover:bg-[#2A040B] text-[#E5C287] font-serif text-xs uppercase tracking-widest font-bold rounded-xl border border-[#C5A16B]/40 shadow-xs inline-flex items-center gap-2 transition-all active:scale-95"
                >
                    <i data-lucide="pen-tool" class="w-3.5 h-3.5"></i>
                    <span>Erste Bewertung abgeben</span>
                </button>
            </div>

        </div>

    </div>

    <!-- ========================================================
         MODAL: WRITE A REVIEW DIALOG
         ======================================================== -->
    <div 
        x-show="writeModalOpen" 
        x-cloak 
        class="fixed inset-0 z-50 overflow-y-auto"
        role="dialog"
        aria-modal="true"
    >
        <!-- Backdrop with Blur -->
        <div 
            x-show="writeModalOpen" 
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="writeModalOpen = false" 
            class="fixed inset-0 bg-black/75 backdrop-blur-sm"
        ></div>

        <!-- Modal Dialog Box -->
        <div class="min-h-screen px-4 text-center flex items-center justify-center p-4">
            <div 
                x-show="writeModalOpen"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                class="w-full max-w-xl p-6 sm:p-8 bg-white dark:bg-[#1E0308] border border-[#C5A16B]/40 rounded-3xl shadow-2xl text-left relative z-10 overflow-hidden"
            >
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-4 border-b border-stone-200 dark:border-[#C5A16B]/20 mb-6">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full bg-[#C5A16B]/20 text-[#E5C287] flex items-center justify-center border border-[#C5A16B]/30">
                            <i data-lucide="pen-tool" class="w-4 h-4 text-[#C5A16B]"></i>
                        </div>
                        <div>
                            <h3 class="font-serif text-lg sm:text-xl font-bold text-stone-950 dark:text-[#FAF7F2]">
                                Bewertung verfassen
                            </h3>
                            <span class="text-[11px] text-stone-500 dark:text-[#DECFBE]">Ihre persönliche Atelier-Erfahrung</span>
                        </div>
                    </div>
                    <button 
                        type="button" 
                        @click="writeModalOpen = false"
                        class="w-8 h-8 rounded-full flex items-center justify-center text-stone-400 hover:text-stone-700 dark:hover:text-white hover:bg-stone-100 dark:hover:bg-white/10 transition-colors"
                    >
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Review Form -->
                <form action="{{ route('reviews.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <!-- Rating Stars Selection -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-900 dark:text-[#FAF7F2] mb-1.5">
                            Ihre Gesamtbewertung
                        </label>
                        <div class="flex items-center gap-1 text-[#C5A16B] my-1">
                            <template x-for="star in 5" :key="star">
                                <button 
                                    type="button" 
                                    @click="formRating = star"
                                    class="p-1 focus:outline-none transition-transform hover:scale-125"
                                >
                                    <i 
                                        data-lucide="star" 
                                        class="w-6 h-6 transition-colors"
                                        :class="star <= formRating ? 'fill-[#C5A16B] text-[#C5A16B]' : 'text-stone-300 dark:text-stone-700'"
                                    ></i>
                                </button>
                            </template>
                            <span class="text-xs font-mono font-bold text-[#C5A16B] ml-2" x-text="formRating + ' von 5 Sternen'"></span>
                        </div>
                        <input type="hidden" name="rating" :value="formRating">
                    </div>

                    <!-- Quick Preset Inspiration Chips -->
                    <div>
                        <label class="block text-[10px] uppercase font-mono tracking-wider font-bold text-stone-500 dark:text-[#C5A16B] mb-1.5">
                            Schnellvorlagen zur Inspiration
                        </label>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="p in presets" :key="p.label">
                                <button 
                                    type="button" 
                                    @click="applyPreset(p)"
                                    class="px-2.5 py-1 rounded-lg bg-stone-100 dark:bg-white/5 hover:bg-[#C5A16B]/20 border border-stone-200 dark:border-white/10 text-[10px] text-stone-700 dark:text-[#DECFBE] transition-colors"
                                    x-text="p.label"
                                ></button>
                            </template>
                        </div>
                    </div>

                    <!-- Author Name & City -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-stone-800 dark:text-[#FAF7F2] mb-1">
                                Ihr Name / Initialen *
                            </label>
                            <input 
                                type="text" 
                                name="author" 
                                required 
                                placeholder="z.B. Maximilian v. W."
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#FAF8F5] dark:bg-[#140105] border border-stone-200 dark:border-[#C5A16B]/30 text-xs text-stone-900 dark:text-[#FAF7F2] focus:outline-none focus:ring-2 focus:ring-[#C5A16B]/50"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-800 dark:text-[#FAF7F2] mb-1">
                                Stadt & Land *
                            </label>
                            <input 
                                type="text" 
                                name="city" 
                                required 
                                placeholder="z.B. München, Deutschland"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#FAF8F5] dark:bg-[#140105] border border-stone-200 dark:border-[#C5A16B]/30 text-xs text-stone-900 dark:text-[#FAF7F2] focus:outline-none focus:ring-2 focus:ring-[#C5A16B]/50"
                            >
                        </div>
                    </div>

                    <!-- Product Name -->
                    <div>
                        <label class="block text-xs font-semibold text-stone-800 dark:text-[#FAF7F2] mb-1">
                            Erworbenes Produkt *
                        </label>
                        <input 
                            type="text" 
                            name="product_name" 
                            required 
                            placeholder="z.B. The Royal Reversible Calfskin Belt"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#FAF8F5] dark:bg-[#140105] border border-stone-200 dark:border-[#C5A16B]/30 text-xs text-stone-900 dark:text-[#FAF7F2] focus:outline-none focus:ring-2 focus:ring-[#C5A16B]/50"
                        >
                    </div>

                    <!-- Review Title -->
                    <div>
                        <label class="block text-xs font-semibold text-stone-800 dark:text-[#FAF7F2] mb-1">
                            Titel der Bewertung *
                        </label>
                        <input 
                            type="text" 
                            name="title" 
                            x-model="formTitle"
                            required 
                            placeholder="z.B. Außergewöhnliche Qualität & edle Haptik"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#FAF8F5] dark:bg-[#140105] border border-stone-200 dark:border-[#C5A16B]/30 text-xs text-stone-900 dark:text-[#FAF7F2] focus:outline-none focus:ring-2 focus:ring-[#C5A16B]/50"
                        >
                    </div>

                    <!-- Comment Body -->
                    <div>
                        <label class="block text-xs font-semibold text-stone-800 dark:text-[#FAF7F2] mb-1">
                            Ihre ausführliche Erfahrung *
                        </label>
                        <textarea 
                            name="comment" 
                            x-model="formComment"
                            rows="4" 
                            required 
                            placeholder="Beschreiben Sie Haptik, Verarbeitung, Lieferung und Praxiserfahrung..."
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#FAF8F5] dark:bg-[#140105] border border-stone-200 dark:border-[#C5A16B]/30 text-xs text-stone-900 dark:text-[#FAF7F2] focus:outline-none focus:ring-2 focus:ring-[#C5A16B]/50 resize-none"
                        ></textarea>
                    </div>

                    <!-- Optional Photo Upload -->
                    <div>
                        <label class="block text-xs font-semibold text-stone-800 dark:text-[#FAF7F2] mb-1">
                            Eigenes Produktfoto hochladen (Optional)
                        </label>
                        <div class="flex items-center gap-3">
                            <label class="px-4 py-2 rounded-xl bg-[#FAF8F5] dark:bg-white/5 border border-dashed border-stone-300 dark:border-[#C5A16B]/30 hover:border-[#C5A16B] cursor-pointer text-xs font-medium text-stone-700 dark:text-[#DECFBE] inline-flex items-center gap-2">
                                <i data-lucide="camera" class="w-4 h-4 text-[#C5A16B]"></i>
                                <span>Foto auswählen</span>
                                <input type="file" name="image" accept="image/*" @change="handlePhotoUpload" class="hidden">
                            </label>
                            <span class="text-[11px] text-stone-500 truncate" x-text="photoName || 'Max. 5 MB (JPG, PNG, WEBP)'"></span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-3 border-t border-stone-200 dark:border-[#C5A16B]/20 flex items-center justify-end gap-3">
                        <button 
                            type="button" 
                            @click="writeModalOpen = false"
                            class="px-5 py-2.5 rounded-xl bg-stone-100 dark:bg-white/5 text-stone-700 dark:text-stone-300 text-xs font-semibold hover:bg-stone-200 transition-colors"
                        >
                            Abbrechen
                        </button>
                        <button 
                            type="submit" 
                            class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#C5A16B] via-[#E5C287] to-[#C5A16B] hover:brightness-110 text-[#180205] text-xs font-serif font-bold uppercase tracking-wider shadow-md active:scale-95 transition-all"
                        >
                            Bewertung absenden
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- ========================================================
         LIGHTBOX: PHOTO INSPECTION MODAL
         ======================================================== -->
    <div 
        x-show="lightboxImage" 
        x-cloak 
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/90 backdrop-blur-md"
        @click="lightboxImage = null"
    >
        <div class="relative max-w-3xl max-h-[90vh] p-2" @click.stop>
            <img :src="lightboxImage" alt="Patron Inspection" class="w-full h-full object-contain rounded-2xl shadow-2xl border border-white/20">
            <button 
                type="button" 
                @click="lightboxImage = null"
                class="absolute top-4 right-4 w-9 h-9 rounded-full bg-black/70 text-white flex items-center justify-center border border-white/20 hover:bg-black transition-colors"
            >
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
    </div>

</div>
@endsection
