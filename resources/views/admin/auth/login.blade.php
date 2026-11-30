<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atelier Executive Login | Maison Mehaaj Control Center</title>

    <!-- Official Brand Favicons -->
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48x48.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

    <!-- Tailwind Play CDN & Lucide -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maroon: {
                            50: '#FDF2F4',
                            100: '#FCE7EB',
                            200: '#FACFD7',
                            300: '#F5A3B3',
                            400: '#EC6B85',
                            500: '#D42D52',
                            600: '#A81838',
                            700: '#7B1123',
                            800: '#5C0D1A',
                            900: '#3D0811',
                            950: '#140105',
                            DEFAULT: '#4A0E17',
                        },
                        gold: {
                            300: '#DAC694',
                            400: '#C5A16B',
                            500: '#B38D4F',
                        }
                    },
                    fontFamily: {
                        cinzel: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                        serif: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body, button, input, select, textarea {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .font-cinzel {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            letter-spacing: -0.015em;
        }
    </style>
</head>
<body class="bg-[#120104] bg-[radial-gradient(ellipse_80%_80%_at_50%_-20%,rgba(123,17,35,0.45),rgba(18,1,4,1))] text-[#FAF7F2] font-sans min-h-screen flex items-center justify-center p-4 selection:bg-[#C5A16B] selection:text-[#120104] relative overflow-hidden">

    <!-- Atmospheric Atelier Ambient Glows -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-[#7B1123]/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-[#C5A16B]/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md relative z-10">

        <!-- Luxury Velvet Maroon Card Container -->
        <div class="bg-[#1E0308]/95 backdrop-blur-xl rounded-3xl border border-[#4A0E17] shadow-[0_25px_60px_-15px_rgba(0,0,0,0.85),0_0_0_1px_rgba(197,161,107,0.22)] p-8 sm:p-10 relative overflow-hidden">
            
            <!-- Top Gradient Accent Bar (Maison Mehaaj Maroon to Champagne Gold) -->
            <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-[#4A0E17] via-[#C5A16B] to-[#7B1123]"></div>
            
            <!-- Brand Header -->
            <div class="text-center mb-8 relative z-10 flex flex-col items-center">
                <img 
                    src="{{ asset('images/logo-white.png') }}" 
                    alt="Maison Mehaaj" 
                    class="h-12 sm:h-14 w-auto max-w-[230px] object-contain drop-shadow-md mb-2.5 hover:scale-105 transition-transform duration-300"
                >
                <p class="text-[9.5px] font-bold uppercase tracking-[0.25em] text-[#C5A16B] mt-1">
                    Maison Mehaaj • Control Center Access
                </p>
                <div class="h-0.5 w-16 bg-gradient-to-r from-transparent via-[#C5A16B] to-transparent mx-auto mt-3"></div>
            </div>

            <!-- Session Flash Alerts -->
            @if(session('error'))
                <div class="mb-5 p-3.5 rounded-2xl bg-amber-950/40 border border-amber-600/40 text-xs text-amber-200 flex items-start gap-2.5">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-400 shrink-0 mt-0.5"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            <!-- Validation Errors -->
            @if($errors->any())
                <div class="mb-5 p-3.5 rounded-2xl bg-rose-950/40 border border-rose-600/40 text-xs text-rose-200 flex items-start gap-2.5">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-400 shrink-0 mt-0.5"></i>
                    <div>
                        @foreach($errors->all() as $err)
                            <div>{{ $err }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4 relative z-10" autocomplete="off">
                @csrf

                <!-- Email -->
                <div>
                    <label class="block text-xs font-semibold text-[#EFE8DE] mb-1.5" for="admin-email">
                        Executive Atelier Email
                    </label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 text-[#A89C91] absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input 
                            type="email" 
                            id="admin-email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            autofocus
                            autocomplete="username"
                            spellcheck="false"
                            placeholder="concierge@mehaaj.com"
                            class="w-full pl-10 pr-4 py-2.5 text-xs rounded-xl bg-[#140105] border border-[#4A0E17] text-[#FAF7F2] placeholder-[#8F7F78] focus:outline-none focus:border-[#C5A16B] focus:ring-1 focus:ring-[#C5A16B]/40 transition-all"
                        >
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-semibold text-[#EFE8DE]" for="admin-password">
                            Password
                        </label>
                        <span class="text-[10px] text-[#C5A16B] font-medium flex items-center gap-1">
                            <i data-lucide="shield-check" class="w-3 h-3 text-[#C5A16B]"></i>
                            <span>Encrypted TLS</span>
                        </span>
                    </div>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-[#A89C91] absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input 
                            type="password" 
                            id="admin-password" 
                            name="password" 
                            required 
                            autocomplete="current-password"
                            placeholder="Enter secure password"
                            class="w-full pl-10 pr-10 py-2.5 text-xs rounded-xl bg-[#140105] border border-[#4A0E17] text-[#FAF7F2] placeholder-[#8F7F78] focus:outline-none focus:border-[#C5A16B] focus:ring-1 focus:ring-[#C5A16B]/40 transition-all"
                        >
                        <button 
                            type="button" 
                            onclick="togglePasswordVisibility()"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-[#8F7F78] hover:text-[#FAF7F2] focus:outline-none p-1 cursor-pointer"
                            tabindex="-1"
                            aria-label="Toggle password visibility"
                        >
                            <i data-lucide="eye" id="eye-icon" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me Checkbox -->
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-xs text-[#DFD5C4] select-none">
                        <input type="checkbox" name="remember" class="rounded border-[#4A0E17] bg-[#140105] text-[#C5A16B] focus:ring-[#C5A16B]">
                        <span>Keep me authenticated on this device</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-[#5C0D1A] via-[#7B1123] to-[#B07D4E] hover:from-[#7B1123] hover:to-[#C5A16B] text-white font-semibold text-xs tracking-wider uppercase shadow-lg shadow-[#5C0D1A]/40 hover:shadow-[#7B1123]/60 transition-all duration-300 active:scale-98 flex items-center justify-center gap-2 border border-[#C5A16B]/30 cursor-pointer"
                >
                    <span>Authenticate Mehaaj Access</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-white"></i>
                </button>
            </form>

            <!-- Return to Live Storefront -->
            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs text-[#DFD5C4]/70 hover:text-[#C5A16B] transition-colors">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Return to Maison Mehaaj Storefront</span>
                </a>
            </div>

        </div>

    </div>

    <script>
        function togglePasswordVisibility() {
            const input = document.getElementById('admin-password');
            const icon = document.getElementById('eye-icon');
            if (input) {
                const isPass = input.type === 'password';
                input.type = isPass ? 'text' : 'password';
                if (icon) {
                    icon.setAttribute('data-lucide', isPass ? 'eye-off' : 'eye');
                    if (window.lucide) {
                        lucide.createIcons();
                    }
                }
            }
        }
        lucide.createIcons();
    </script>

</body>
</html>
