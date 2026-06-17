<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap');
        .font-hyundai { font-family: 'Inter', sans-serif; }
        .text-hyundai-blue { color: #002c5f; }
        .bg-hyundai-blue { background-color: #002c5f; }
        
        /* Tambahan untuk smooth scroll */
        html { scroll-behavior: smooth; }
    </style>

    <div class="font-hyundai bg-white">

        {{-- ================================================================== --}}
        {{-- BAGIAN BARU: NAVIGATION BAR (MENU ATAS) --}}
        {{-- ================================================================== --}}
        <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-gray-100 shadow-sm transition-all">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    
                    {{-- Logo Kiri --}}
                    <div class="flex-shrink-0 flex items-center gap-2">
                        <!-- Ikon Mobil Sederhana -->
                        <div class="w-10 h-10 bg-[#002c5f] text-white flex items-center justify-center rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <span class="font-black text-xl tracking-tighter text-slate-900">
                            CAR<span class="text-[#002c5f]">SYSTEM</span>
                        </span>
                    </div>

                    {{-- Menu Tengah (Desktop) --}}
                    <div class="hidden md:flex space-x-8">
                        <a href="#" class="text-sm font-bold text-[#002c5f] border-b-2 border-[#002c5f] pb-1">BERANDA</a>
                        <a href="{{ route('public.catalog') }}" class="text-sm font-bold text-gray-500 hover:text-[#002c5f] transition-colors">KATALOG</a>
                        <a href="#highlights" class="text-sm font-bold text-gray-500 hover:text-[#002c5f] transition-colors">HIGHLIGHTS</a>
                        <a href="#features" class="text-sm font-bold text-gray-500 hover:text-[#002c5f] transition-colors">FITUR</a>
                    </div>

                    {{-- Menu Kanan (Auth Buttons) --}}
                    <div class="flex items-center gap-4">
                        @if (Route::has('login'))
                            @auth
                                {{-- Jika Sudah Login --}}
                                <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 text-xs font-bold text-white bg-[#002c5f] hover:bg-black transition-colors rounded-sm uppercase tracking-wider">
                                    Dashboard
                                </a>
                            @else
                                {{-- Jika Belum Login (Tamu) --}}
                                <a href="{{ route('login') }}" class="text-xs font-bold text-gray-600 hover:text-[#002c5f] uppercase tracking-wider mr-2">
                                    Log in
                                </a>
                                {{-- <a href="{{ route('register') }}" class="px-5 py-2.5 text-xs font-bold text-white bg-[#002c5f] hover:bg-black transition-colors rounded-sm uppercase tracking-wider">
                                    Register
                                </a> --}}
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>
        {{-- ================================================================== --}}


        {{-- SECTION 1: HERO (Meniru Slide 1) --}}
        <div class="relative w-full h-[calc(100vh-80px)] bg-[#87CEFA] overflow-hidden flex flex-col items-center justify-center">
            <!-- Background Gradient Simulation -->
            <div class="absolute inset-0 bg-gradient-to-b from-[#4ca1af] to-[#c4e0e5] opacity-90"></div>
            
            <div class="relative z-10 text-center text-white px-4">
                <h2 class="text-2xl font-bold tracking-[0.2em] uppercase mb-4 drop-shadow-sm">Car Management System</h2>
                <h1 class="text-6xl md:text-9xl font-black mb-6 drop-shadow-2xl">FULL<br>CONTROL.</h1>
                <p class="text-xl md:text-2xl font-medium tracking-wide mb-10">Kelola aset kendaraan tanpa batas.</p>
                
                {{-- Link ke public.catalog --}}
                <a href="{{ route('public.catalog') }}" class="inline-block px-10 py-4 bg-[#002c5f] text-white font-bold text-sm tracking-widest uppercase hover:bg-black transition-all shadow-lg">
                    Buka Katalog Mobil
                </a>
            </div>
            <!-- Decorative Shape -->
            <div class="absolute bottom-0 right-0 w-full md:w-1/2 h-32 bg-[#E4DCD3]" style="clip-path: polygon(10% 0, 100% 0, 100% 100%, 0% 100%);"></div>
        </div>

        {{-- SECTION 2: HIGHLIGHTS (Meniru Slide 2) --}}
        {{-- Tambahkan id="highlights" untuk navigasi --}}
        <div id="highlights" class="bg-black py-24 text-white">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <div class="mb-10">
                    <h2 class="text-3xl font-bold mb-2">System Highlights</h2>
                    <p class="text-gray-400">Tampilan dashboard yang komprehensif.</p>
                </div>
                <!-- Mockup Video Area -->
                <div class="relative aspect-video bg-gray-900 rounded-xl overflow-hidden border border-gray-800 shadow-2xl mx-auto max-w-5xl flex items-center justify-center group cursor-pointer">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-60"></div>
                    <img src="https://images.unsplash.com/photo-1555421689-d68471e189f2?auto=format&fit=crop&q=80&w=1600" class="w-full h-full object-cover opacity-50 group-hover:scale-105 transition duration-700">
                    <div class="absolute z-10 text-center">
                        <div class="w-20 h-20 rounded-full border-2 border-white flex items-center justify-center mb-4 mx-auto hover:bg-white hover:text-black transition">
                            <svg class="w-8 h-8 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold">Tour Dashboard Admin</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 3: FEATURES (Meniru Slide 3) --}}
        {{-- Tambahkan id="features" untuk navigasi --}}
        <div id="features" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-black text-[#002c5f] mb-4">Smart Management.</h2>
                    <p class="max-w-3xl mx-auto text-gray-600">Komitmen sistem kami memberikan kemudahan menyeluruh dari input data hingga pelaporan, memastikan efisiensi di setiap langkahnya.</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Feature 1: Nyaman -->
                    <div class="group">
                        <div class="h-64 bg-gray-100 rounded-2xl mb-6 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1556742049-0cfed4f7a07d?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">01. Input Data Mudah</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Mulai pendataan mobil dengan formulir yang intuitif. Tambahkan spesifikasi, foto, dan status ketersediaan hanya dalam beberapa klik.
                        </p>
                    </div>
                    
                    <!-- Feature 2: Aman -->
                    <div class="group">
                        <div class="h-64 bg-gray-100 rounded-2xl mb-6 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">02. Database Aman</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Data aset tersimpan dengan enkripsi standar industri. Riwayat peminjaman dan status maintenance tercatat rapi tanpa takut hilang.
                        </p>
                    </div>

                    <!-- Feature 3: Tenang -->
                    <div class="group">
                        <div class="h-64 bg-gray-100 rounded-2xl mb-6 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">03. Monitoring Real-time</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Pantau pergerakan aset secara langsung. Ketahui mana unit yang tersedia, sedang disewa, atau dalam perbaikan dengan status update otomatis.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 4: EXTERIOR / VISUAL (Meniru Slide 4) --}}
        <div class="py-20 bg-gray-50 border-t border-gray-200">
            <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-16 items-center">
                <div class="order-2 md:order-1">
                    <img src="https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&q=80&w=1000" class="rounded-lg shadow-2xl w-full">
                </div>
                <div class="order-1 md:order-2">
                    <h2 class="text-4xl font-black text-gray-900 mb-6">Visual Inventory.</h2>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Sistem ini menghadirkan katalog visual yang memadukan kejelasan informasi dan estetika. Fitur galeri HD memungkinkan inspeksi kondisi fisik mobil secara digital sebelum unit dikeluarkan.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center text-sm font-bold text-gray-700"><span class="w-2 h-2 bg-[#002c5f] mr-3"></span> Dukungan Multi-Image</li>
                        <li class="flex items-center text-sm font-bold text-gray-700"><span class="w-2 h-2 bg-[#002c5f] mr-3"></span> Filter Kategori Cerdas</li>
                        <li class="flex items-center text-sm font-bold text-gray-700"><span class="w-2 h-2 bg-[#002c5f] mr-3"></span> Status Ketersediaan Visual</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- SECTION 5: INTERIOR / UX (Meniru Slide 5) --}}
        <div class="relative py-24 bg-white overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 mb-10 relative z-10">
                <h2 class="text-4xl font-black text-gray-900 mb-4">User Experience<br>yang Luar Biasa.</h2>
                <p class="text-gray-600 max-w-xl">
                    Dengan desain antarmuka (UI) yang bersih dan nyaman, dilengkapi fitur canggih agar setiap manajemen administrasi Anda semakin cepat untuk meraih target bisnis.
                </p>
            </div>
            <div class="w-full h-[500px] md:h-[600px] relative">
                <!-- Gambar Dashboard/Laptop di atas meja -->
                <img src="https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&q=80&w=2000" class="absolute inset-0 w-full h-full object-cover object-center">
                <div class="absolute inset-0 bg-gradient-to-r from-white via-white/80 to-transparent w-1/2"></div>
            </div>
        </div>

        {{-- SECTION 6: PERFORMANCE (Meniru Slide 6) --}}
        <div class="py-24 bg-[#002c5f] text-white">
            <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-black mb-6">Performa Sistem<br>Tanpa Batas.</h2>
                    <p class="text-blue-200 mb-10 leading-relaxed">
                        Kecepatan query database New System mengandalkan optimasi Eloquent ORM dengan indexing canggih dan Caching Mode yang dapat menyesuaikan beban trafik data yang Anda inginkan.
                    </p>

                    <div class="grid grid-cols-2 gap-8 border-t border-blue-800 pt-8">
                        <div>
                            <p class="text-3xl font-black text-white">99.9%</p>
                            <p class="text-sm font-bold text-blue-300 uppercase mt-1">Uptime Server</p>
                        </div>
                        <div>
                            <p class="text-3xl font-black text-white">&lt; 0.5s</p>
                            <p class="text-sm font-bold text-blue-300 uppercase mt-1">Load Time</p>
                        </div>
                    </div>
                    
                    <div class="mt-8 text-xs text-blue-400">
                        ! Hanya tersedia pada versi Enterprise.
                    </div>
                </div>
                <div class="relative">
                    <!-- Image visualizing Speed/Tech -->
                    <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&q=80&w=1000" class="rounded-lg shadow-2xl border-4 border-blue-400/30">
                </div>
            </div>
        </div>

        {{-- CTA FOOTER --}}
        <div class="bg-gray-100 py-16 text-center">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Siap Mengelola Armada Anda?</h2>
            {{-- Link ke public.catalog --}}
            <a href="{{ route('public.catalog') }}" class="inline-block px-8 py-3 bg-[#002c5f] text-white font-bold text-sm tracking-widest uppercase hover:bg-black transition-colors">
                Masuk ke Showroom
            </a>
        </div>

    </div>
</x-app-layout>