<x-app-layout>
    {{-- =====================================================================
       LOGIKA SMART PARSING V4 (FINAL & ROBUST)
       ===================================================================== --}}
    @php
        $rawDescription = $car->description ?? '';
        $lines = preg_split('/\\r\\n|\\r|\\n/', $rawDescription);
        
        $descriptionText = '';
        $specs = [];
        $features = [];
        $colors = [];
        
        foreach($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;
            
            // 1. DETEKSI WARNA (Format: [Warna:#HEX] Nama)
            // Regex ini menangkap kode hex (#123456) dan nama warnanya
            if (preg_match('/^\[Warna:(#\w{6})\]\s*(.*)/i', $line, $matches)) {
                 $colors[] = [
                     'hex' => $matches[1],
                     'name' => $matches[2]
                 ];
            }
            // 2. DETEKSI TABEL SPESIFIKASI (Ada titik dua ':')
            // PENTING: Kita tambahkan "!str_starts_with($line, '[')" agar warna tidak dianggap tabel
            elseif (str_contains($line, ':') && !str_starts_with($line, '[')) {
                $parts = explode(':', $line, 2);
                $specs[trim($parts[0])] = trim($parts[1]);
            } 
            // 3. DETEKSI FITUR (Diawali strip '-' atau bintang '*')
            elseif (str_starts_with($line, '-') || str_starts_with($line, '*') || str_starts_with($line, '•')) {
                $features[] = ltrim($line, '-*• ');
            }
            // 4. SISANYA ADALAH DESKRIPSI PARAGRAF
            else {
                $descriptionText .= $line . "\n";
            }
        }
    @endphp

    {{-- Style Tambahan --}}
    <style>
        .bg-subtle-grid {
            background-image: linear-gradient(to right, #f1f5f9 1px, transparent 1px),
                              linear-gradient(to bottom, #f1f5f9 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>

    {{-- HEADER NAVIGASI --}}
    <x-slot name="header">
        <div class="flex items-center justify-between py-3">
            <div class="flex items-center gap-4">
                {{-- Tombol Kembali --}}
                <a href="{{ route('public.catalog') }}" class="flex items-center justify-center w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-blue-600 hover:border-blue-200 hover:shadow-md transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Detail Unit</h1>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-xs text-slate-500 font-medium">Spesifikasi Lengkap</span>
                        <span class="text-slate-300">•</span>
                        <span class="text-xs font-mono text-slate-400">{{ $car->brand }} Series</span>
                    </div>
                </div>
            </div>

            {{-- Tombol Booking --}}
            <div class="flex gap-3">
                <a href="https://wa.me/6281234567890?text=Halo,%20saya%20tertarik%20sewa%20mobil%20{{ $car->brand }}%20{{ $car->model }}%20(Tahun%20{{ $car->year }})" target="_blank" class="flex items-center px-6 py-2 bg-blue-600 rounded-lg text-white text-sm font-bold hover:bg-blue-700 transition shadow-md shadow-blue-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    Sewa Sekarang
                </a>
            </div>
        </div>
    </x-slot>

    {{-- KONTEN UTAMA --}}
    <div class="relative min-h-screen bg-white font-sans pb-24">
        <div class="absolute inset-0 z-0 pointer-events-none bg-subtle-grid"></div>

        <div class="relative z-10 pt-8">
            <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    {{-- KOLOM KIRI: FOTO & IDENTITAS --}}
                    <div class="lg:col-span-1 space-y-6">
                        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200 p-2">
                            <div class="relative aspect-[4/3] w-full overflow-hidden rounded-xl bg-slate-100">
                                @if($car->image)
                                    <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->brand }}" class="h-full w-full object-cover transform hover:scale-105 transition duration-500">
                                @else
                                    <div class="flex h-full w-full items-center justify-center flex-col text-slate-400">
                                        <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <span class="text-sm font-medium">Tidak ada foto</span>
                                    </div>
                                @endif
                                
                                {{-- Badge Status --}}
                                <div class="absolute top-3 right-3">
                                    @php
                                        $statusClass = match($car->status ?? 'available') {
                                            'available' => 'bg-emerald-500 text-white',
                                            'rented' => 'bg-amber-500 text-white',
                                            'maintenance' => 'bg-red-500 text-white',
                                            default => 'bg-slate-500 text-white',
                                        };
                                        $statusLabel = match($car->status ?? 'available') {
                                            'available' => 'Tersedia',
                                            'rented' => 'Sedang Disewa',
                                            'maintenance' => 'Perbaikan',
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
                                    <span class="text-slate-500 text-sm">Kategori</span>
                                    <span class="font-mono font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded">Premium Car</span>
                                </li>
                                <li class="flex justify-between items-center">
                                    <span class="text-slate-500 text-sm">Transmisi</span>
                                    <span class="text-sm text-slate-800 font-bold">Automatic</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- KOLOM KANAN: DETAIL --}}
                    <div class="lg:col-span-2 space-y-6">
                        
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 relative overflow-hidden">
                            <div class="absolute top-0 right-0 p-8 opacity-5">
                                <svg class="w-32 h-32 text-slate-900" fill="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>

                            <div class="relative z-10">
                                <span class="text-blue-600 font-bold tracking-wider text-xs uppercase mb-1 block">{{ $car->brand }}</span>
                                <h2 class="text-4xl font-extrabold text-slate-900 mb-2">{{ $car->model }}</h2>
                                
                                <div class="mt-6 flex items-baseline gap-2">
                                    <span class="text-sm text-slate-500 font-medium uppercase tracking-wide">Estimasi Harga / Hari:</span>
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

                            {{-- 1. DESKRIPSI PARAGRAF --}}
                            @if(!empty($descriptionText))
                                <div class="prose prose-slate max-w-none mb-8">
                                    <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $descriptionText }}</p>
                                </div>
                            @endif

                            {{-- 2. TABEL SPESIFIKASI --}}
                            @if(count($specs) > 0)
                                <div class="mb-8 overflow-hidden border border-slate-200 rounded-lg">
                                    <table class="min-w-full text-sm text-left">
                                        <tbody class="divide-y divide-slate-200">
                                            @foreach($specs as $key => $val)
                                                <tr class="hover:bg-slate-50 transition">
                                                    <td class="px-4 py-3 font-semibold text-slate-700 w-1/3 bg-slate-50/50">{{ $key }}</td>
                                                    <td class="px-4 py-3 text-slate-600">{{ $val }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            {{-- 3. GRID WARNA & FITUR --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                
                                {{-- BAGIAN WARNA (Dinamis dari [Warna:#HEX]) --}}
                                @if(count($colors) > 0)
                                <div>
                                    <h4 class="font-bold text-slate-800 mb-3 flex items-center">
                                        <span class="w-1.5 h-1.5 bg-blue-600 rounded-full mr-2"></span>
                                        Pilihan Warna
                                    </h4>
                                    <ul class="space-y-2 text-sm text-slate-600">
                                        @foreach($colors as $color)
                                            <li class="flex items-center">
                                                {{-- ICON BULAT WARNA (Menggunakan Hex dari database) --}}
                                                <span class="w-4 h-4 rounded-full border border-slate-300 mr-3 shadow-sm" style="background-color: {{ $color['hex'] }};"></span>
                                                {{ $color['name'] }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif

                                {{-- BAGIAN FITUR (Dinamis dari strip -) --}}
                                @if(count($features) > 0)
                                <div>
                                    <h4 class="font-bold text-slate-800 mb-3 flex items-center">
                                        <span class="w-1.5 h-1.5 bg-blue-600 rounded-full mr-2"></span>
                                        Fitur Unggulan
                                    </h4>
                                    <ul class="space-y-2 text-sm text-slate-600">
                                        @foreach($features as $feature)
                                            <li class="flex items-start">
                                                <svg class="w-4 h-4 text-emerald-500 mr-2 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                {{ $feature }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif
                            </div>

                            {{-- PLACEHOLDER JIKA KOSONG --}}
                            @if(empty($descriptionText) && empty($specs) && empty($features) && empty($colors))
                                <div class="text-center py-8 text-slate-400 font-medium italic bg-slate-50 rounded-lg">
                                    Belum ada detail spesifikasi untuk unit ini.
                                </div>
                            @endif

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>