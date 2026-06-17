<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OTO DATA - Luxury Asset Management</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:300,400,500,600,700,800|playfair-display:600,700" rel="stylesheet" />
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'], // Font untuk kesan mewah
                    },
                    colors: { 
                        brand: { 500: '#ef4444', 600: '#dc2626' },
                    },
                    animation: {
                        'fade-in': 'fadeIn 1.5s ease-out forwards',
                        'slide-up': 'slideUp 1s ease-out forwards',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(40px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #000; }
        ::-webkit-scrollbar-thumb { background: #333; border-radius: 4px; }

        /* Cinematic Background Image */
        .hero-bg {
            /* Menggunakan Foto Unsplash Berkualitas Tinggi (Mercedes Dark) */
            background-image: url('https://images.unsplash.com/photo-1617788138017-80ad40651399?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        /* Gradient Overlay agar teks terbaca jelas */
        .hero-overlay {
            background: linear-gradient(
                to right, 
                rgba(0, 0, 0, 0.95) 0%, 
                rgba(0, 0, 0, 0.8) 40%, 
                rgba(0, 0, 0, 0.2) 100%
            );
            position: absolute;
            inset: 0;
            z-index: 1;
        }

        /* Glass Effect Nav */
        .glass-nav {
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="antialiased font-sans text-white bg-black overflow-x-hidden selection:bg-brand-600 selection:text-white">

    <!-- NAVBAR -->
    <nav class="w-full glass-nav fixed top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between h-24 items-center">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 border border-white/20 bg-white/5 rounded-full flex items-center justify-center text-white backdrop-blur-md">
                        <i data-lucide="gem" class="w-5 h-5"></i>
                    </div>
                    <span class="text-2xl font-serif font-bold tracking-wide text-white">OTO<span class="text-brand-600 font-sans">DATA</span></span>
                </div>

                <!-- Nav Links -->
                <div class="flex items-center gap-8">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-8 py-3 rounded-full bg-white text-black text-sm font-bold hover:bg-gray-200 transition transform hover:scale-105">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-300 hover:text-white transition tracking-widest uppercase text-[11px]">Sign In</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-8 py-3 rounded-full border border-white/30 text-white text-sm font-bold hover:bg-white hover:text-black transition duration-300">
                                    Register
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <main class="relative min-h-screen flex items-center">
        
        <!-- 1. Background Image (Foto Asli, Tidak akan broken) -->
        <div class="hero-bg animate-fade-in"></div>

        <!-- 2. Dark Overlay (Agar teks kontras) -->
        <div class="hero-overlay"></div>

        <!-- 3. Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 w-full pt-10">
            <div class="max-w-3xl animate-slide-up">
                
                <!-- Label -->
                <div class="flex items-center gap-3 mb-8">
                    <span class="h-px w-8 bg-brand-600"></span>
                    <span class="text-brand-600 font-bold uppercase tracking-[0.2em] text-xs">Premium Asset System</span>
                </div>
                
                <!-- Headline -->
                <h1 class="text-6xl md:text-8xl font-serif font-bold text-white leading-[1.1] mb-8">
                    The Art of <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-100 via-gray-400 to-gray-600">Automotive</span>
                    <br>Management.
                </h1>
                
                <p class="text-xl text-gray-400 mb-12 max-w-lg font-light leading-relaxed">
                    Rasakan pengalaman manajemen aset showroom kelas dunia. Kecepatan, keamanan, dan keindahan data dalam satu platform eksklusif.
                </p>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row gap-6">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="group flex items-center justify-center px-10 py-4 bg-brand-600 text-white rounded-full font-bold text-lg hover:bg-brand-500 transition-all duration-300 shadow-[0_0_30px_rgba(220,38,38,0.4)]">
                            <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3"></i>
                            Access Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="group flex items-center justify-center px-10 py-4 bg-brand-600 text-white rounded-full font-bold text-lg hover:bg-brand-500 transition-all duration-300 shadow-[0_0_30px_rgba(220,38,38,0.4)]">
                            Mulai Sekarang
                            <i data-lucide="arrow-right" class="ml-2 w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                        <a href="#features" class="flex items-center justify-center px-10 py-4 border border-white/20 text-white rounded-full font-bold text-lg hover:bg-white/10 transition-all backdrop-blur-sm">
                            Fitur
                        </a>
                    @endauth
                </div>

                <!-- Footer Stats -->
                <div class="mt-20 flex items-center gap-12 pt-8 border-t border-white/10">
                    <div>
                        <p class="text-4xl font-serif text-white">400+</p>
                        <p class="text-xs text-gray-500 mt-2 uppercase tracking-widest">Exclusive Units</p>
                    </div>
                    <div class="w-px h-12 bg-white/10"></div>
                    <div>
                        <p class="text-4xl font-serif text-white">4.2M</p>
                        <p class="text-xs text-gray-500 mt-2 uppercase tracking-widest">Asset Value</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Decorative Glow at bottom right -->
        <div class="absolute bottom-0 right-0 w-[800px] h-[600px] bg-brand-600/10 rounded-full blur-[150px] pointer-events-none z-10"></div>
    </main>

    <!-- FEATURES -->
    <section id="features" class="py-32 bg-black relative border-t border-white/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <!-- Card 1 -->
                <div class="group">
                    <div class="w-14 h-14 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center text-white mb-8 group-hover:bg-brand-600 group-hover:border-brand-500 transition-colors duration-500">
                        <i data-lucide="database" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-2xl font-serif text-white mb-4">Secure Cloud</h3>
                    <p class="text-gray-500 leading-relaxed">Penyimpanan data mobil terenkripsi dengan standar keamanan militer. Akses kapan saja, dimana saja.</p>
                </div>
                
                <!-- Card 2 -->
                <div class="group">
                    <div class="w-14 h-14 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center text-white mb-8 group-hover:bg-brand-600 group-hover:border-brand-500 transition-colors duration-500">
                        <i data-lucide="line-chart" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-2xl font-serif text-white mb-4">Analytics</h3>
                    <p class="text-gray-500 leading-relaxed">Visualisasi data penjualan real-time yang memukau. Bantu Anda mengambil keputusan bisnis yang tepat.</p>
                </div>

                <!-- Card 3 -->
                <div class="group">
                    <div class="w-14 h-14 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center text-white mb-8 group-hover:bg-brand-600 group-hover:border-brand-500 transition-colors duration-500">
                        <i data-lucide="shield-check" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-2xl font-serif text-white mb-4">Protection</h3>
                    <p class="text-gray-500 leading-relaxed">Sistem manajemen user berjenjang (Role-based) memastikan data sensitif hanya dilihat oleh yang berhak.</p>
                </div>
            </div>
            
            <div class="mt-24 text-center border-t border-white/5 pt-12">
                <p class="text-gray-600 text-sm tracking-widest uppercase">&copy; {{ date('Y') }} OTO DATA. Crafted for Excellence.</p>
            </div>
        </div>
    </section>

    <script>lucide.createIcons();</script>
</body>
</html>