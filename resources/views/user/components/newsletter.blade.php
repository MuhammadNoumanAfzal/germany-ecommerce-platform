<div 
    x-data="{ 
        email: '', 
        submitted: false, 
        error: '',
        validateEmail(e) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(e);
        },
        handleSubmit() {
            this.error = '';
            if (!this.email || !this.validateEmail(this.email)) {
                this.error = 'Please enter a valid email address.';
                if (window.ZunashAlert) {
                    window.ZunashAlert.toast('Please enter a valid email address.', 'error');
                }
                return;
            }
            // Trigger SweetAlert2 Luxury Modal
            this.submitted = true;
            if (window.ZunashAlert) {
                window.ZunashAlert.success(
                    'Welcome to The MEHAAJ Circle', 
                    'Thank you for subscribing to The MEHAAJ Journal. You will be the first to receive private release previews and bespoke leather care notes.'
                );
            }
            this.email = '';
        }
    }" 
    class="relative overflow-hidden bg-gradient-to-br from-[#240307] via-[#38060D] to-[#140204] py-9 sm:py-11 lg:py-12 px-6 sm:px-9 lg:px-12 text-ivory rounded-3xl border border-[#6D0D19]/70 shadow-2xl reveal"
>
    <!-- Top Brand Accent Strip -->
    <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-transparent via-[#C8102E] via-50% to-transparent"></div>

    <!-- Ambient Subtle Brand Glows -->
    <div class="absolute -top-32 -right-32 w-80 h-80 bg-gold/15 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -left-32 w-80 h-80 bg-[#8B0000]/25 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 max-w-4xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-center">
            
            <!-- Left Editorial Info -->
            <div class="lg:col-span-7 text-center lg:text-left reveal-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 bg-white/5 border border-gold/40 text-gold-300 text-[10.5px] uppercase tracking-[0.25em] font-semibold rounded-full mb-3 shadow-xs backdrop-blur-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-gold animate-pulse"></span>
                    <span>The MEHAAJ Dispatch • Der Private Zirkel</span>
                </div>

                <h2 class="font-serif text-2xl sm:text-3xl lg:text-[36px] font-bold tracking-tight text-white leading-tight mb-2">
                    Curated Stories, <br class="hidden sm:inline">
                    <span class="italic font-light text-gold-400">Private Previews.</span>
                </h2>

                <p class="text-xs sm:text-sm text-ivory-200/80 font-light leading-relaxed mb-5 max-w-md mx-auto lg:mx-0">
                    Be the first to discover small-batch leather releases, bespoke design notes, and private seasonal invitations in Germany and across Europe.
                </p>

                <!-- Privileges Perks -->
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 text-xs text-ivory/85">
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-gold"></i>
                        <span>Private Drops</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-gold"></i>
                        <span>Atelier Care Notes</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-gold"></i>
                        <span>No Spam</span>
                    </span>
                </div>
            </div>

            <!-- Right Form Container -->
            <div class="lg:col-span-5 reveal-right">
                <!-- Newsletter Form -->
                <div x-show="!submitted">
                    <form @submit.prevent="handleSubmit" class="flex flex-col sm:flex-row items-stretch gap-2 bg-black/40 backdrop-blur-md p-1.5 sm:p-2 rounded-2xl border border-white/15 focus-within:border-gold/50 transition-colors shadow-inner">
                        <div class="relative flex-grow">
                            <input 
                                type="email" 
                                x-model="email" 
                                placeholder="Enter your email address" 
                                aria-label="Email address for atelier newsletter"
                                class="w-full px-4 py-2.5 bg-transparent text-white placeholder-ivory/40 focus:outline-none text-xs sm:text-sm"
                                required
                            >
                        </div>

                        <button 
                            type="submit" 
                            class="px-6 py-2.5 bg-gradient-to-r from-gold via-gold-light to-gold hover:from-gold-light hover:to-gold text-[#1D0306] font-serif font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-md flex items-center justify-center gap-1.5 whitespace-nowrap active:scale-95 group cursor-pointer"
                        >
                            <span>Subscribe</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5"></i>
                        </button>
                    </form>
                    
                    <div x-show="error" x-text="error" class="text-crimson-400 text-xs text-center mt-2"></div>

                    <!-- German DSGVO / GDPR Compliance Note -->
                    <div class="mt-2.5 flex items-center justify-center lg:justify-start gap-1.5 text-[10.5px] text-ivory/60 font-light">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-400 flex-shrink-0"></i>
                        <span>DSGVO / GDPR compliant. Unsubscribe anytime with 1 click.</span>
                    </div>
                </div>

                <!-- Success Confirmation State -->
                <div x-show="submitted" x-cloak class="p-6 bg-white/[0.05] border border-gold/30 rounded-2xl text-center shadow-lg backdrop-blur-sm">
                    <div class="w-10 h-10 mx-auto mb-2.5 rounded-full bg-gold/20 border border-gold/40 flex items-center justify-center text-gold">
                        <i data-lucide="check" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-serif text-base font-bold text-white mb-1">Willkommen im MEHAAJ Zirkel</h3>
                    <p class="text-xs text-ivory-200/80 font-light leading-relaxed">
                        You have been welcomed to The MEHAAJ Circle. Please check your inbox for your private welcome dispatch.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>