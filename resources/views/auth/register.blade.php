<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Akun - Sistem Data Mobil</title>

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
                        display: ['Chakra Petch', 'sans-serif'],
                    },
                    colors: {
                        'racing-red': '#D90429',
                        'dark-metal': '#101010',
                    },
                    animation: {
                        'pan-image': 'panImage 40s linear infinite alternate',
                        'slide-up': 'slideUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                    },
                    keyframes: {
                        panImage: {
                            '0%': { transform: 'scale(1.1) translate(0%, 0%)' },
                            '100%': { transform: 'scale(1.25) translate(2%, 2%)' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(40px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-black h-screen w-full flex items-center justify-center overflow-hidden relative text-white">

    <!-- 1. BACKGROUND IMAGE (Tema Mesin/Mobil High Tech) -->
    <div class="absolute inset-0 z-0">
        <img 
            src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?q=80&w=2070&auto=format&fit=crop" 
            alt="High Tech Car Background" 
            class="w-full h-full object-cover animate-pan-image opacity-60"
        >
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-br from-black/90 via-black/70 to-black/80"></div>
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-20"></div>
    </div>

    <!-- 2. REGISTER CONTAINER -->
    <div class="relative z-10 w-full max-w-[500px] px-6 py-4 animate-slide-up h-full overflow-y-auto sm:h-auto flex flex-col justify-center">
        
        <!-- Header -->
        <div class="mb-6 text-center">
            <h1 class="font-display text-3xl font-bold tracking-tight text-white uppercase drop-shadow-md">
                Akses <span class="text-racing-red">Baru</span>
            </h1>
            <p class="text-gray-400 text-xs font-semibold tracking-[0.15em] uppercase mt-1">Daftarkan Personel / Admin</p>
        </div>

        <!-- Card Form -->
        <div class="bg-dark-metal/90 border-t-4 border-racing-red backdrop-blur-md shadow-2xl p-6 sm:p-8 relative overflow-hidden group rounded-sm">
            
            <!-- Lighting Effect -->
            <div class="absolute top-0 right-0 w-20 h-20 bg-racing-red blur-[80px] opacity-20 group-hover:opacity-40 transition duration-700"></div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Name -->
                <div class="relative group/input">
                    <label for="name" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-500 group-focus-within/input:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </div>
                        <input id="name" class="block w-full pl-10 pr-3 py-3 bg-black border border-gray-800 text-white focus:border-racing-red focus:ring-1 focus:ring-racing-red transition-all sm:text-sm" type="text" name="name" :value="old('name')" required autofocus placeholder="John Doe" />
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="mt-1 text-racing-red text-xs font-bold" />
                </div>

                <!-- Email -->
                <div class="relative group/input">
                    <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-500 group-focus-within/input:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        </div>
                        <input id="email" class="block w-full pl-10 pr-3 py-3 bg-black border border-gray-800 text-white focus:border-racing-red focus:ring-1 focus:ring-racing-red transition-all sm:text-sm" type="email" name="email" :value="old('email')" required placeholder="email@kantor.com" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-racing-red text-xs font-bold" />
                </div>

                <!-- Password -->
                <div class="relative group/input">
                    <label for="password" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-500 group-focus-within/input:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        </div>
                        <input id="password" class="block w-full pl-10 pr-3 py-3 bg-black border border-gray-800 text-white focus:border-racing-red focus:ring-1 focus:ring-racing-red transition-all sm:text-sm" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-racing-red text-xs font-bold" />
                </div>

                <!-- Confirm Password -->
                <div class="relative group/input">
                    <label for="password_confirmation" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Konfirmasi Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-500 group-focus-within/input:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <input id="password_confirmation" class="block w-full pl-10 pr-3 py-3 bg-black border border-gray-800 text-white focus:border-racing-red focus:ring-1 focus:ring-racing-red transition-all sm:text-sm" type="password" name="password_confirmation" required placeholder="••••••••" />
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-racing-red text-xs font-bold" />
                </div>

                <!-- Footer Action -->
                <div class="flex items-center justify-between pt-2">
                    <a class="text-xs font-bold text-gray-500 hover:text-white transition-colors uppercase tracking-wide border-b border-transparent hover:border-racing-red pb-0.5" href="{{ route('login') }}">
                        Sudah punya akun?
                    </a>

                    <button type="submit" class="relative overflow-hidden group bg-racing-red py-3 px-6 font-display font-bold uppercase tracking-widest text-white shadow-[0_5px_15px_rgba(217,4,41,0.4)] transition-all hover:shadow-[0_8px_25px_rgba(217,4,41,0.6)] hover:-translate-y-0.5 text-sm">
                        <span class="relative z-10 flex items-center gap-2">
                            Daftar
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" /></svg>
                        </span>
                        <!-- Shine Effect -->
                        <div class="absolute top-0 -left-[100%] w-full h-full bg-gradient-to-r from-transparent via-white/20 to-transparent skew-x-[20deg] group-hover:animate-[shine_0.75s_ease-in-out]"></div>
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Technical Footer -->
        <div class="mt-6 text-center text-[10px] text-gray-600 font-mono uppercase tracking-widest">
            System Data Mobil © {{ date('Y') }} <span class="mx-2">|</span> Secure Registration
        </div>
    </div>

    <!-- Style Animasi -->
    <style>
        @keyframes shine {
            100% { left: 125%; }
        }
    </style>
</body>
</html>