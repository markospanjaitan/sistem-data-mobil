<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap');
        .font-hyundai { font-family: 'Inter', sans-serif; }
    </style>

    <div class="font-hyundai bg-black text-white min-h-screen">
        
        {{-- Hero Highlights --}}
        <div class="relative py-24 px-4 text-center">
            <h1 class="text-5xl md:text-7xl font-black mb-6 tracking-tighter text-white">
                SYSTEM <span class="text-[#002c5f]">EXCELLENCE</span>
            </h1>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                Rekapitulasi performa dan pencapaian teknologi dalam manajemen aset kendaraan kami.
            </p>
        </div>

        {{-- Statistik Grid --}}
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center border-t border-gray-800 pt-12">
                <div class="p-8 hover:bg-gray-900 rounded-2xl transition">
                    <div class="text-6xl font-black text-white mb-2">100+</div>
                    <div class="text-sm font-bold text-[#002c5f] uppercase tracking-widest">Unit Terdaftar</div>
                    <p class="text-gray-500 mt-4 text-sm">Database kami menampung ratusan unit kendaraan dengan detail spesifikasi lengkap.</p>
                </div>
                <div class="p-8 hover:bg-gray-900 rounded-2xl transition">
                    <div class="text-6xl font-black text-white mb-2">99.9%</div>
                    <div class="text-sm font-bold text-[#002c5f] uppercase tracking-widest">Uptime Server</div>
                    <p class="text-gray-500 mt-4 text-sm">Sistem selalu online 24/7 memastikan akses data kapanpun Anda butuhkan.</p>
                </div>
                <div class="p-8 hover:bg-gray-900 rounded-2xl transition">
                    <div class="text-6xl font-black text-white mb-2">0s</div>
                    <div class="text-sm font-bold text-[#002c5f] uppercase tracking-widest">Delay Input</div>
                    <p class="text-gray-500 mt-4 text-sm">Teknologi Real-time update memungkinkan perubahan status instan.</p>
                </div>
            </div>
        </div>

        {{-- Visual Showcase --}}
        <div class="bg-white text-black py-24">
            <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-16 items-center">
                <div>
                    <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&q=80&w=1000" class="rounded-lg shadow-2xl">
                </div>
                <div>
                    <h2 class="text-4xl font-black mb-6">Teknologi Pelacakan<br>Terintegrasi.</h2>
                    <p class="text-gray-600 text-lg leading-relaxed mb-8">
                        Highlight utama dari sistem versi terbaru adalah integrasi data visual. Setiap mobil yang masuk ke dalam sistem tidak hanya tercatat sebagai teks, tetapi sebagai aset visual yang hidup.
                    </p>
                    <a href="{{ route('public.catalog') }}" class="inline-block border-b-2 border-black pb-1 font-bold hover:text-[#002c5f] hover:border-[#002c5f] transition">
                        Lihat Implementasi di Katalog &rarr;
                    </a>
                </div>
            </div>
        </div>

        {{-- Footer Nav --}}
        <div class="py-12 text-center border-t border-gray-800 bg-black">
            <a href="{{ url('/') }}" class="text-gray-500 hover:text-white transition font-bold text-sm uppercase">Kembali ke Beranda</a>
        </div>
    </div>
</x-app-layout>