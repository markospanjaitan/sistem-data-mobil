<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Data Mobil - Authorized Access</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;600;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Chakra Petch', 'sans-serif'], // Font bergaya teknikal/otomotif
                    },
                    colors: {
                        'racing-red': '#D90429',
                        'dark-metal': '#101010',
                        'carbon': '#1a1a1a',
                    },
                    animation: {
                        'pan-image': 'panImage 30s linear infinite alternate',
                        'slide-up-hard': 'slideUpHard 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                    },
                    keyframes: {
                        panImage: {
                            '0%': { transform: 'scale(1.1) translate(0%, 0%)' },
                            '100%': { transform: 'scale(1.2) translate(-5%, -2%)' },
                        },
                        slideUpHard: {
                            '0%': { transform: 'translateY(50px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-black h-screen w-full flex items-center justify-center overflow-hidden relative text-white">

    <!-- 1. DYNAMIC BACKGROUND (GAGAH) -->
    <div class="absolute inset-0 z-0">
        <!-- Gambar dengan tone gelap dan tajam -->
        <img 
            src="https://images.unsplash.com/photo-1617788138017-80ad40651399?q=80&w=2070&auto=format&fit=crop" 
            alt="Dark Sports Car" 
            class="w-full h-full object-cover animate-pan-image opacity-70"
        >
        <!-- Overlay Mesh Pattern (Opsional, pakai gradient) -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/60 to-black/90"></div>
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-30"></div>
    </div>

    <!-- 2. LOGIN CONTAINER -->
    <div class="relative z-10 w-full max-w-[460px] px-6 animate-slide-up-hard">
        
        <!-- Logo / Brand Area -->
        <div class="mb-8 text-center">
            <div class="inline-flex items-center justify-center border-2 border-racing-red/50 bg-black/50 backdrop-blur-md p-3 rounded-none skew-x-[-10deg] mb-4 shadow-[0_0_15px_rgba(217,4,41,0.4)]">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8 text-racing-red skew-x-[10deg]">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                </svg>
            </div>
            <h1 class="font-display text-4xl font-bold tracking-tight text-white uppercase drop-shadow-lg">
                Sistem<span class="text-racing-red">Data</span>
            </h1>
            <p class="text-gray-400 text-xs font-semibold tracking-[0.2em] uppercase mt-1">Authorized Personnel Only</p>
        </div>

        <!-- Card Form (Solid & Kokoh) -->
        <div class="bg-dark-metal/90 border-t-4 border-racing-red backdrop-blur-sm shadow-2xl p-8 lg:p-10 relative overflow-hidden group">
            
            <!-- Efek Kilatan Cahaya di background card -->
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-racing-red to-transparent opacity-50 group-hover:opacity-100 transition duration-500"></div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Email Input -->
                <div class="relative group/input">
                    <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2 group-focus-within/input:text-racing-red transition-colors">
                        Identitas Akses (Email)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-500 group-focus-within/input:text-white transition-colors" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                            </svg>
                        </div>
                        <input id="email" class="block w-full pl-10 pr-3 py-3.5 bg-black border border-gray-800 text-white placeholder-gray-600 focus:outline-none focus:border-racing-red focus:ring-1 focus:ring-racing-red transition-all duration-300 font-medium sm:text-sm" 
                               type="email" 
                               name="email" 
                               :value="old('email')" 
                               required autofocus 
                               placeholder="admin@sistem.com" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-racing-red text-xs font-bold" />
                </div>

                <!-- Password Input -->
                <div class="relative group/input">
                    <label for="password" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2 group-focus-within/input:text-racing-red transition-colors">
                        Kode Keamanan
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-500 group-focus-within/input:text-white transition-colors" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input id="password" class="block w-full pl-10 pr-3 py-3.5 bg-black border border-gray-800 text-white placeholder-gray-600 focus:outline-none focus:border-racing-red focus:ring-1 focus:ring-racing-red transition-all duration-300 font-medium sm:text-sm"
                               type="password"
                               name="password"
                               required autocomplete="current-password"
                               placeholder="••••••••••" />
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-racing-red text-xs font-bold" />
                </div>

                <!-- Remember & Forgot -->
                <div class="flex items-center justify-between pt-2">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                        <div class="relative">
                            <input id="remember_me" type="checkbox" class="peer sr-only" name="remember">
                            <div class="w-5 h-5 bg-black border border-gray-600 rounded-sm peer-checked:bg-racing-red peer-checked:border-racing-red transition-all"></div>
                            <svg class="absolute w-3 h-3 text-white top-1 left-1 hidden peer-checked:block pointer-events-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <span class="ml-2 text-sm text-gray-400 font-medium">Ingat Perangkat</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm font-bold text-gray-500 hover:text-white transition-colors" href="{{ route('password.request') }}">
                            Lupa Password?
                        </a>
                    @endif
                </div>

                <!-- Submit Button (GAGAH STYLE) -->
                <button type="submit" class="w-full relative overflow-hidden group bg-racing-red py-4 px-4 font-display font-bold uppercase tracking-widest text-white shadow-[0_5px_15px_rgba(217,4,41,0.4)] transition-all hover:shadow-[0_8px_25px_rgba(217,4,41,0.6)] hover:-translate-y-1">
                    <span class="relative z-10 flex items-center justify-center gap-2">
                        Masuk Dashboard
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 transition-transform group-hover:translate-x-1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </span>
                    <!-- Shine Effect on Hover -->
                    <div class="absolute top-0 -left-[100%] w-full h-full bg-gradient-to-r from-transparent via-white/20 to-transparent skew-x-[20deg] group-hover:animate-[shine_0.75s_ease-in-out]"></div>
                </button>
            </form>
        </div>
        
        <!-- Technical Footer -->
        <div class="mt-8 grid grid-cols-2 gap-4 text-[10px] text-gray-600 font-mono uppercase tracking-wider">
            <div>
                System Status: <span class="text-green-500 animate-pulse">● Online</span>
            </div>
            <div class="text-right">
                Encrypted: TLS 1.3
            </div>
        </div>

    </div>

    <!-- Tambahan Style untuk Shine Effect -->
    <style>
        @keyframes shine {
            100% { left: 125%; }
        }
    </style>
</body>
</html>