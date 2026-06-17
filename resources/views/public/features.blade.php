<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap');
        .font-hyundai { font-family: 'Inter', sans-serif; }
    </style>

    <div class="font-hyundai bg-slate-50 min-h-screen">
        
        {{-- Header Fitur --}}
        <div class="bg-[#002c5f] text-white py-20 px-4 text-center">
            <p class="text-blue-300 font-bold tracking-widest uppercase mb-4 text-xs">Car Management System</p>
            <h1 class="text-4xl md:text-6xl font-black mb-6">FITUR UTAMA</h1>
            <p class="max-w-2xl mx-auto text-blue-100 text-lg">
                Jelajahi berbagai fitur canggih yang kami rancang untuk mempermudah operasional bisnis transportasi Anda.
            </p>
        </div>

        {{-- Grid Fitur --}}
        <div class="max-w-7xl mx-auto px-4 py-20">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                {{-- Fitur 1 --}}
                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center mb-6 text-[#002c5f]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Manajemen Inventaris</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Catat merk, model, tahun, plat nomor, hingga status ketersediaan mobil dalam satu dashboard terpusat.
                    </p>
                </div>

                {{-- Fitur 2 --}}
                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center mb-6 text-[#002c5f]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Galeri Visual</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Upload foto mobil berkualitas tinggi untuk memberikan gambaran jelas kondisi fisik kendaraan kepada calon penyewa.
                    </p>
                </div>

                {{-- Fitur 3 --}}
                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center mb-6 text-[#002c5f]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Status Real-time</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Fitur status (Available, Rented, Maintenance) yang dinamis membantu mencegah terjadinya double booking.
                    </p>
                </div>

                {{-- Fitur 4 --}}
                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center mb-6 text-[#002c5f]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Keamanan Data</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Dilindungi dengan autentikasi admin yang ketat, memastikan hanya pihak berwenang yang dapat mengubah data aset.
                    </p>
                </div>

                {{-- Fitur 5 --}}
                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center mb-6 text-[#002c5f]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Valuasi Aset</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Input harga sewa harian untuk menghitung potensi pendapatan dan estimasi nilai aset yang bergerak.
                    </p>
                </div>

                {{-- Fitur 6 --}}
                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center mb-6 text-[#002c5f]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Respon Cepat</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Dibangun dengan Laravel yang ringan dan cepat, memastikan loading halaman katalog instan untuk pengunjung.
                    </p>
                </div>

            </div>
        </div>

        {{-- Footer Nav --}}
        <div class="py-12 text-center border-t border-gray-200">
            <a href="{{ url('/') }}" class="text-gray-500 hover:text-[#002c5f] transition font-bold text-sm uppercase">Kembali ke Beranda</a>
        </div>
    </div>
</x-app-layout>