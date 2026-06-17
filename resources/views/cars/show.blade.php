<x-app-layout>
    {{-- Background Pattern --}}
    <style>
        .bg-subtle-grid {
            background-image: linear-gradient(to right, #f1f5f9 1px, transparent 1px),
                              linear-gradient(to bottom, #f1f5f9 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>

    <x-slot name="header">
        <div class="flex items-center justify-between py-3">
            <div class="flex items-center gap-4">
                {{-- Tombol Kembali --}}
                <a href="{{ route('dashboard') }}" class="flex items-center justify-center w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-blue-600 hover:border-blue-200 hover:shadow-md transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Detail Aset</h1>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-xs text-slate-500 font-medium">Informasi lengkap inventaris</span>
                        <span class="text-slate-300">•</span>
                        <span class="text-xs font-mono text-slate-400">ID: #{{ $car->id }}</span>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-3">
                <a href="{{ route('cars.edit', $car->id) }}" class="flex items-center px-4 py-2 bg-white border border-slate-300 rounded-lg text-slate-700 text-sm font-bold hover:bg-slate-50 transition shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Edit Data
                </a>
                <form action="{{ route('cars.destroy', $car->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus aset ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="flex items-center px-4 py-2 bg-red-600 rounded-lg text-white text-sm font-bold hover:bg-red-700 transition shadow-md">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="relative min-h-screen bg-white font-sans pb-24">
        <div class="absolute inset-0 z-0 pointer-events-none bg-subtle-grid"></div>

        <div class="relative z-10 pt-8">
            <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    {{-- KOLOM KIRI: Foto & Status --}}
                    <div class="lg:col-span-1 space-y-6">
                        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200 p-2">
                            <div class="relative aspect-[4/3] w-full overflow-hidden rounded-xl bg-slate-100">
                                @if($car->image)
                                    <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->brand }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center flex-col text-slate-400">
                                        <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <span class="text-sm font-medium">Tidak ada foto</span>
                                    </div>
                                @endif
                                
                                {{-- Badge Status Overlay --}}
                                <div class="absolute top-3 right-3">
                                    @php
                                        $statusClass = match($car->status) {
                                            'available' => 'bg-emerald-500 text-white',
                                            'rented' => 'bg-amber-500 text-white',
                                            'maintenance' => 'bg-red-500 text-white',
                                            'sold' => 'bg-slate-800 text-white', // Menambahkan opsi sold
                                            default => 'bg-slate-500 text-white',
                                        };
                                        $statusLabel = match($car->status) {
                                            'available' => 'Ready Stock',
                                            'rented' => 'Disewa',
                                            'maintenance' => 'Perbaikan',
                                            'sold' => 'Terjual',
                                            default => 'Unknown',
                                        };
                                    @endphp
                                    <span class="px-3 py-1 text-xs font-bold uppercase tracking-wider rounded-full shadow-sm {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Identitas Unit</h3>
                            <ul class="space-y-4">
                                <li class="flex justify-between items-center">
                                    <span class="text-slate-500 text-sm">Tahun Rakit</span>
                                    <span class="font-bold text-slate-800">{{ $car->year }}</span>
                                </li>
                                <li class="flex justify-between items-center">
                                    <span class="text-slate-500 text-sm">Plat Nomor</span>
                                    <span class="font-mono font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded">{{ $car->plate_number }}</span>
                                </li>
                                <li class="flex justify-between items-center">
                                    <span class="text-slate-500 text-sm">Input Data</span>
                                    <span class="text-sm text-slate-800">{{ $car->created_at->format('d M Y') }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- KOLOM KANAN: Detail Utama --}}
                    <div class="lg:col-span-2 space-y-6">
                        
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 relative overflow-hidden">
                            <div class="absolute top-0 right-0 p-8 opacity-5">
                                <svg class="w-32 h-32 text-slate-900" fill="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>

                            <div class="relative z-10">
                                <span class="text-blue-600 font-bold tracking-wider text-xs uppercase mb-1 block">{{ $car->brand }}</span>
                                <h2 class="text-4xl font-extrabold text-slate-900 mb-2">{{ $car->model }}</h2>
                                
                                <div class="mt-6 flex items-baseline gap-2">
                                    <span class="text-sm text-slate-500 font-medium uppercase tracking-wide">Harga / Nilai:</span>
                                    <h3 class="text-3xl font-extrabold text-slate-900">
                                        Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                                    </h3>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                            <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2 border-b border-slate-100 pb-4">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Spesifikasi & Detail Lengkap
                            </h3>

                            {{-- 1. Deskripsi Paragraf --}}
                            <div class="prose prose-slate max-w-none mb-8">
                                <p class="text-slate-600 leading-relaxed">
                                    {{-- Menggunakan logic: jika ada deskripsi di DB, tampilkan. Jika tidak, tampilkan placeholder --}}
                                    {{ $car->description ?? 'Unit ini merupakan SUV premium yang dirancang untuk kenyamanan dan ketangguhan. Dilengkapi dengan mesin bertenaga dan fitur keselamatan canggih.' }}
                                </p>
                            </div>

                            {{-- 2. Tabel Spesifikasi (Style Baru) --}}
                            <div class="mb-8 overflow-hidden border border-slate-200 rounded-lg">
                                <table class="min-w-full text-sm text-left">
                                    <tbody class="divide-y divide-slate-200">
                                        <tr class="bg-slate-50/50">
                                            <td class="px-4 py-3 font-semibold text-slate-700 w-1/3">Tipe Mesin</td>
                                            <td class="px-4 py-3 text-slate-600">2.4L MIVEC Turbocharged Diesel (4N15)</td>
                                        </tr>
                                        <tr>
                                            <td class="px-4 py-3 font-semibold text-slate-700">Tenaga Maksimum</td>
                                            <td class="px-4 py-3 text-slate-600 font-medium">181 PS @ 3.500 rpm</td>
                                        </tr>
                                        <tr class="bg-slate-50/50">
                                            <td class="px-4 py-3 font-semibold text-slate-700">Torsi Maksimum</td>
                                            <td class="px-4 py-3 text-slate-600">430 Nm @ 2.500 rpm</td>
                                        </tr>
                                        <tr>
                                            <td class="px-4 py-3 font-semibold text-slate-700">Transmisi</td>
                                            <td class="px-4 py-3 text-slate-600">8-Speed Automatic + Paddle Shifters</td>
                                        </tr>
                                        <tr class="bg-slate-50/50">
                                            <td class="px-4 py-3 font-semibold text-slate-700">Sistem Penggerak</td>
                                            <td class="px-4 py-3 text-slate-600">Super Select 4WD-II</td>
                                        </tr>
                                        <tr>
                                            <td class="px-4 py-3 font-semibold text-slate-700">Kapasitas Tangki</td>
                                            <td class="px-4 py-3 text-slate-600">68 Liter</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- 3. Grid Fitur & Warna --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                
                                {{-- Pilihan Warna --}}
                                <div>
                                    <h4 class="font-bold text-slate-800 mb-3 flex items-center">
                                        <span class="w-1.5 h-1.5 bg-blue-600 rounded-full mr-2"></span>
                                        Varian Warna
                                    </h4>
                                    <ul class="space-y-2 text-sm text-slate-600">
                                        <li class="flex items-center"><span class="w-3 h-3 border border-slate-300 rounded-full bg-white mr-2"></span> Quartz White Pearl</li>
                                        <li class="flex items-center"><span class="w-3 h-3 border border-slate-300 rounded-full bg-slate-900 mr-2"></span> Jet Black Mica</li>
                                        <li class="flex items-center"><span class="w-3 h-3 border border-slate-300 rounded-full bg-gray-500 mr-2"></span> Graphite Gray Metallic</li>
                                        <li class="flex items-center"><span class="w-3 h-3 border border-slate-300 rounded-full bg-gray-300 mr-2"></span> Blade Silver Metallic</li>
                                    </ul>
                                </div>

                                {{-- Fitur Unggulan --}}
                                <div>
                                    <h4 class="font-bold text-slate-800 mb-3 flex items-center">
                                        <span class="w-1.5 h-1.5 bg-blue-600 rounded-full mr-2"></span>
                                        Fitur Unggulan
                                    </h4>
                                    <ul class="space-y-2 text-sm text-slate-600">
                                        <li class="flex items-start">
                                            <svg class="w-4 h-4 text-emerald-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Sunroof & Power Tailgate (Kick Sensor)
                                        </li>
                                        <li class="flex items-start">
                                            <svg class="w-4 h-4 text-emerald-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Dual Zone Auto AC with Nanoe X
                                        </li>
                                        <li class="flex items-start">
                                            <svg class="w-4 h-4 text-emerald-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Adaptive Cruise Control (ACC)
                                        </li>
                                        <li class="flex items-start">
                                            <svg class="w-4 h-4 text-emerald-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            7 SRS Airbags & Blind Spot Warning
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>