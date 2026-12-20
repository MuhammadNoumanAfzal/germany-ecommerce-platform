<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Maison MEHAAJ</title>

    <link rel="shortcut icon" href="{{ asset('images/favicon-ma.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-ma.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/favicon-ma.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body, button, input {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .font-serif {
            font-family: 'Playfair Display', Georgia, serif;
        }
    </style>
</head>
<body class="min-h-screen bg-[#FAF7F2] text-[#1A0408] flex items-center justify-center p-4 sm:p-6">

    <div class="w-full max-w-md">
        <!-- Clean Elevated White Luxury Card -->
        <div class="bg-white rounded-2xl border border-[#EAE2D6] shadow-[0_20px_50px_-15px_rgba(26,4,8,0.10)] overflow-hidden">
            
            <!-- Subtle Champagne Gold Top Accent -->
            <div class="h-1 w-full" style="background: linear-gradient(90deg, #C5A16B, #E5C287, #C5A16B);"></div>

            <div class="p-8 sm:p-10">
                <!-- Brand Identity (Gold MA Monogram + MEHAAJ) -->
                <div class="flex flex-col items-center text-center mb-8">
                    <div class="inline-flex items-center gap-3 mb-3">
                        <img
                            src="{{ asset('images/mehaaj-monogram-gold.png') }}"
                            alt="Maison MEHAAJ"
                            class="w-11 h-11 object-contain"
                        >
                        <span class="font-serif text-2xl tracking-[0.22em] font-semibold uppercase text-[#1A0408]">
                            MEHAAJ
                        </span>
                    </div>
                    <p class="text-xs uppercase tracking-[0.2em] text-stone-500 font-medium">
                        Atelier Control Center
                    </p>
                </div>

                @if(session('error'))
                    <div class="mb-5 p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 flex items-start gap-2.5">
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 flex items-start gap-2.5">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0 mt-0.5"></i>
                        <div>
                            @foreach($errors->all() as $err)
                                <div>{{ $err }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5" autocomplete="off">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-stone-700 mb-1.5">
                            Email Address
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                placeholder="admin@mehaaj.de"
                                class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl bg-[#FAF8F5] border border-stone-200 text-stone-900 placeholder-stone-400 focus:bg-white focus:outline-none focus:border-[#C5A16B] focus:ring-2 focus:ring-[#C5A16B]/20 transition-all"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-stone-700 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 pointer-events-none">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                placeholder="Enter your password"
                                class="w-full pl-10 pr-10 py-2.5 text-sm rounded-xl bg-[#FAF8F5] border border-stone-200 text-stone-900 placeholder-stone-400 focus:bg-white focus:outline-none focus:border-[#C5A16B] focus:ring-2 focus:ring-[#C5A16B]/20 transition-all"
                            >
                            <button
                                type="button"
                                onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-stone-700 cursor-pointer"
                                aria-label="Toggle password visibility"
                            >
                                <i id="eyeIcon" data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-0.5">
                        <label class="inline-flex items-center gap-2 text-xs text-stone-600 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 rounded border-stone-300 text-[#26060E] focus:ring-[#C5A16B]"
                            >
                            <span>Keep me signed in</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 px-5 rounded-xl bg-[#26060E] hover:bg-[#3B0A16] text-white text-xs uppercase tracking-[0.18em] font-semibold shadow-md hover:shadow-lg transition-all duration-200 inline-flex items-center justify-center gap-2 cursor-pointer active:scale-[0.99]"
                    >
                        <span>Sign In</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-[#E5C287]"></i>
                    </button>
                </form>

                <div class="mt-7 pt-5 border-t border-stone-100 text-center">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center gap-1.5 text-xs text-stone-500 hover:text-[#26060E] transition-colors font-medium"
                    >
                        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                        <span>Return to Storefront</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        if (window.lucide) lucide.createIcons();
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            if (window.lucide) lucide.createIcons();
        }
    </script>
</body>
</html>
