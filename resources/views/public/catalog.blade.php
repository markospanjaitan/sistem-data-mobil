<x-app-layout>
    {{-- CUSTOM STYLE --}}
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap');
        .font-hyundai { font-family: 'Inter', sans-serif; }
        .text-hyundai-blue { color: #002c5f; }
        .bg-hyundai-blue { background-color: #002c5f; }
    </style>

    <div class="font-hyundai bg-white min-h-screen pb-20">

        {{-- 1. HERO HEADER --}}
        <div class="relative bg-[#002c5f] text-white py-16">
            <div class="absolute inset-0 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&q=80&w=1920" class="w-full h-full object-cover opacity-20" alt="Background">
            </div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <p class="text-blue-300 font-bold tracking-widest uppercase mb-2 text-xs">Inventory</p>
                <h1 class="text-4xl md:text-5xl font-black uppercase tracking-tight mb-4">
                    Katalog Spesifikasi
                </h1>
                <p class="text-gray-300 max-w-2xl mx-auto text-sm md:text-base font-light">
                    Lihat detail teknis dan spesifikasi lengkap dari seluruh armada kendaraan kami.
                </p>
            </div>
        </div>

        {{-- 2. NAVIGATION & FILTER BAR --}}
        <div class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-gray-200 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center py-4 gap-4">
                    
                    {{-- KIRI: Navigasi Balik --}}
                    <div class="flex items-center">
                        <a href="{{ url('/') }}" class="text-xs font-bold text-gray-500 hover:text-[#002c5f] uppercase flex items-center mr-6">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            Beranda
                        </a>
                    </div>

                    {{-- TENGAH: Menu Navigasi --}}
                    <nav class="flex space-x-8 items-center">
                        <a href="{{ route('public.highlights') }}" class="text-sm font-bold text-gray-500 hover:text-[#002c5f] transition-colors uppercase tracking-wide">HIGHLIGHTS</a>
                        <a href="{{ route('public.features') }}" class="text-sm font-bold text-gray-500 hover:text-[#002c5f] transition-colors uppercase tracking-wide">FITUR</a>
                    </nav>

                    {{-- KANAN: Search (SUDAH DIAKTIFKAN) --}}
                    <form action="{{ route('public.catalog') }}" method="GET" class="relative w-full md:w-64">
                        <input 
                            type="text" 
                            name="search" 
                            value="{{ request('search') }}" 
                            placeholder="Cari model mobil..." 
                            class="w-full pl-10 pr-4 py-2 bg-gray-100 border-none rounded-full text-sm focus:ring-2 focus:ring-[#002c5f] transition-all placeholder-gray-400 text-gray-800"
                            autocomplete="off"
                        >
                        {{-- Tombol Submit (Icon Search) --}}
                        <button type="submit" class="absolute left-3 top-2.5 text-gray-400 hover:text-[#002c5f] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </button>
                    </form>

                </div>
            </div>
        </div>

        {{-- 3. GRID KATALOG --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            
            {{-- Info Hasil Pencarian (Muncul jika sedang mencari) --}}
            @if(request('search'))
                <div class="mb-8">
                    <p class="text-gray-500 text-sm">
                        Menampilkan hasil pencarian untuk: <span class="font-bold text-[#002c5f]">"{{ request('search') }}"</span>
                        <a href="{{ route('public.catalog') }}" class="ml-2 text-xs text-red-500 hover:underline hover:text-red-700 font-bold uppercase">(Reset)</a>
                    </p>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">
                
                @forelse($cars as $car)
                    <div class="group flex flex-col bg-white h-full hover:shadow-xl transition-shadow duration-300 rounded-xl overflow-hidden border border-gray-100">
                        
                        {{-- Image Section --}}
                        <div class="relative w-full aspect-[16/10] bg-gray-200 overflow-hidden">
                            @if($car->image)
                                <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->brand }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            @else
                                <div class="flex h-full w-full items-center justify-center flex-col text-gray-400">
                                    <span class="text-[10px] font-bold uppercase tracking-widest">Gambar Tidak Tersedia</span>
                                </div>
                            @endif

                            {{-- Badge Status --}}
                            <div class="absolute top-4 right-4">
                                @if($car->status == 'available')
                                    <span class="bg-white/90 backdrop-blur text-[#002c5f] text-[10px] font-black px-3 py-1 uppercase tracking-wider rounded-sm shadow-sm">
                                        Tersedia
                                    </span>
                                @elseif($car->status == 'rented')
                                    <span class="bg-gray-900/90 backdrop-blur text-white text-[10px] font-black px-3 py-1 uppercase tracking-wider rounded-sm shadow-sm">
                                        Disewa
                                    </span>
                                @else
                                    <span class="bg-red-600/90 backdrop-blur text-white text-[10px] font-black px-3 py-1 uppercase tracking-wider rounded-sm shadow-sm">
                                        Maintenance
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Info Section --}}
                        <div class="p-6 flex flex-col flex-grow">
                            <div class="mb-4">
                                <h3 class="text-2xl font-black text-gray-900 leading-tight group-hover:text-[#002c5f] transition-colors">
                                    {{ $car->model }}
                                </h3>
                                <div class="flex items-center text-xs font-bold text-gray-400 uppercase tracking-widest mt-2 space-x-2">
                                    <span>{{ $car->brand }}</span>
                                    <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                    <span>{{ $car->year }}</span>
                                </div>
                            </div>

                            <p class="text-sm text-gray-600 leading-relaxed line-clamp-2 mb-6">
                                {{ $car->description ?? 'Lihat spesifikasi lengkap untuk mengetahui fitur dan performa mobil ini.' }}
                            </p>

                            {{-- Harga & Tombol Detail --}}
                            <div class="mt-auto pt-6 border-t border-gray-100">
                                <div class="flex items-end justify-between mb-4">
                                    <div>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase">Estimasi Nilai</p>
                                        <div class="flex items-baseline">
                                            <span class="text-sm font-bold text-[#002c5f] mr-1">Rp</span>
                                            <span class="text-2xl font-black text-gray-900">{{ number_format($car->price_per_day, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Tombol Detail --}}
                                <div class="grid grid-cols-1 gap-3">
                                    <a href="{{ route('public.detail', $car->id) }}" class="flex items-center justify-center w-full py-3 bg-white border-2 border-[#002c5f] text-[#002c5f] font-bold text-sm uppercase tracking-wider hover:bg-[#002c5f] hover:text-white transition-all shadow-sm hover:shadow-lg">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        Lihat Spesifikasi
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    {{-- TAMPILAN JIKA DATA KOSONG --}}
                    <div class="col-span-full text-center py-20">
                        <div class="inline-block p-4 rounded-full bg-gray-50 mb-4">
                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">
                            {{ request('search') ? 'Mobil tidak ditemukan.' : 'Belum ada data.' }}
                        </h3>
                        <p class="text-gray-500 mt-2">
                            {{ request('search') ? 'Coba gunakan kata kunci lain (Model, Brand, atau Tahun).' : 'Data kendaraan belum tersedia di katalog.' }}
                        </p>
                        @if(request('search'))
                            <a href="{{ route('public.catalog') }}" class="inline-block mt-4 text-sm font-bold text-[#002c5f] border-b-2 border-[#002c5f] hover:text-black transition">
                                Reset Pencarian
                            </a>
                        @endif
                    </div>
                @endforelse

            </div>
        </div>

        {{-- 4. FOOTER SIMPLE --}}
        <div class="bg-gray-50 border-t border-gray-200 py-12 mt-12">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <p class="text-gray-600 mb-2">Ingin informasi lebih lanjut?</p>
                <a href="#" class="text-sm font-bold text-[#002c5f] border-b border-[#002c5f] pb-1 hover:text-black transition">
                    Hubungi Layanan Pelanggan &rarr;
                </a>
            </div>
        </div>
        
    </div>
</x-app-layout>