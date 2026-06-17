<x-app-layout>
    {{-- CUSTOM CSS: Animasi & Background Premium --}}
    <style>
        /* 1. Animasi Gerakan Background (Aurora Effect) - Diperhalus */
        @keyframes aurora {
            0% { background-position: 0% 50%; opacity: 0.5; }
            50% { background-position: 100% 50%; opacity: 0.8; }
            100% { background-position: 0% 50%; opacity: 0.5; }
        }

        .animate-aurora {
            background-size: 200% 200%;
            animation: aurora 20s ease infinite;
        }

        /* 2. Tekstur Noise (Agar gambar menyatu dengan elemen digital) */
        .bg-noise {
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.05'/%3E%3C/svg%3E");
            opacity: 0.3;
            mix-blend-mode: overlay;
        }

        /* 3. Animasi Float Blob */
        @keyframes float-slow {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-20px) scale(1.05); }
        }
        .animate-float {
            animation: float-slow 8s ease-in-out infinite;
        }
    </style>

    <x-slot name="header">
        {{-- Header dengan background transparan agar menyatu --}}
        <div class="relative z-20 flex flex-col md:flex-row justify-between items-center py-2 gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight tracking-tight flex items-center gap-2">
                    <span class="bg-indigo-600 w-1.5 h-6 rounded-full inline-block shadow-lg shadow-indigo-500/50"></span>
                    {{ __('Admin Dashboard') }}
                </h2>
                <div class="mt-1 text-sm text-slate-600 pl-3.5 font-medium">
                    Kelola data armada dan inventaris mobil Anda.
                </div>
            </div>
            
            {{-- Group Tombol Aksi --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('cars.index') }}" class="inline-flex items-center px-5 py-2.5 bg-white/60 backdrop-blur-md border border-slate-200/50 rounded-xl font-semibold text-xs text-slate-600 uppercase tracking-widest shadow-sm hover:bg-white hover:text-indigo-600 hover:border-indigo-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-300">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Lihat Katalog
                </a>

                <a href="{{ route('cars.create') }}" class="inline-flex items-center px-5 py-2.5 bg-indigo-600 border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 transition ease-in-out duration-300 shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-0.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Mobil
                </a>
            </div>
        </div>
    </x-slot>

    <!-- WRAPPER UTAMA -->
    {{-- PERBAIKAN: bg-slate-50 diganti menjadi bg-transparent agar gambar terlihat --}}
    <div class="relative min-h-screen bg-transparent overflow-hidden font-sans selection:bg-indigo-500 selection:text-white">
        
        <!-- ========================================== -->
        <!-- 1. BACKGROUND IMAGE & EFFECTS              -->
        <!-- ========================================== -->
        <div class="fixed inset-0 -z-10 pointer-events-none">
            
            <!-- A. GAMBAR BACKGROUND ASLI -->
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" 
                 style="background-image: url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?q=80&w=1920&auto=format&fit=crop');">
            </div>

            <!-- B. White Overlay -->
            {{-- PERBAIKAN: opacity diturunkan ke 80 agar gambar lebih kelihatan tapi teks tetap jelas --}}
            <div class="absolute inset-0 bg-slate-50/80 backdrop-blur-[2px]"></div>

            <!-- C. Gradient Aurora Halus -->
            <div class="absolute inset-0 animate-aurora mix-blend-soft-light bg-gradient-to-br from-indigo-100 via-transparent to-blue-100"></div>
            
            <!-- D. Bola Cahaya Besar -->
            <div class="absolute top-[-10%] right-[-5%] w-[600px] h-[600px] bg-indigo-400/20 rounded-full blur-[100px] animate-float"></div>
            <div class="absolute bottom-[-10%] left-[-5%] w-[500px] h-[500px] bg-blue-400/20 rounded-full blur-[100px] animate-float" style="animation-delay: 3s;"></div>

            <!-- E. Tekstur Noise -->
            <div class="absolute inset-0 bg-noise"></div>
            <div class="absolute inset-0" style="background-image: radial-gradient(rgba(99, 102, 241, 0.15) 1px, transparent 1px); background-size: 32px 32px; mask-image: linear-gradient(to bottom, transparent, black 40%, transparent);"></div>
        </div>
        <!-- ========================================== -->

        <!-- 2. KONTEN UTAMA -->
        <div class="relative z-10 py-10">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                
                {{-- STATISTIK DASHBOARD --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <!-- Stat Card: Total -->
                    <div class="relative group bg-white/60 backdrop-blur-xl border border-white/60 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                             <svg class="w-16 h-16 text-indigo-600" fill="currentColor" viewBox="0 0 20 20"><path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"></path></svg>
                        </div>
                        <div class="relative">
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Total Armada</p>
                            <p class="text-3xl font-black text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $cars->count() }}</p>
                            <div class="mt-2 text-xs text-indigo-600 font-medium flex items-center">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 mr-1.5"></span>
                                Unit Terdaftar
                            </div>
                        </div>
                    </div>

                    <!-- Stat Card: Available -->
                    <div class="relative group bg-white/60 backdrop-blur-xl border border-white/60 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                            <svg class="w-16 h-16 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        </div>
                        <div class="relative">
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Tersedia</p>
                            <p class="text-3xl font-black text-slate-800 group-hover:text-emerald-600 transition-colors">{{ $cars->where('status', 'available')->count() }}</p>
                            <div class="mt-2 text-xs text-emerald-600 font-medium flex items-center">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                Siap Sewa
                            </div>
                        </div>
                    </div>

                    <!-- Stat Card: Rented -->
                    <div class="relative group bg-white/60 backdrop-blur-xl border border-white/60 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                            <svg class="w-16 h-16 text-amber-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 001-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path></svg>
                        </div>
                        <div class="relative">
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Disewa</p>
                            <p class="text-3xl font-black text-slate-800 group-hover:text-amber-600 transition-colors">{{ $cars->where('status', 'rented')->count() }}</p>
                            <div class="mt-2 text-xs text-amber-600 font-medium flex items-center">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>
                                Sedang Jalan
                            </div>
                        </div>
                    </div>

                    <!-- Stat Card: Maintenance -->
                    <div class="relative group bg-white/60 backdrop-blur-xl border border-white/60 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                            <svg class="w-16 h-16 text-rose-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"></path></svg>
                        </div>
                        <div class="relative">
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Perbaikan</p>
                            <p class="text-3xl font-black text-slate-800 group-hover:text-rose-600 transition-colors">{{ $cars->where('status', 'maintenance')->count() }}</p>
                            <div class="mt-2 text-xs text-rose-600 font-medium flex items-center">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-1.5"></span>
                                Dalam Servis
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PESAN SUKSES --}}
                @if (session('success'))
                    <div class="flex items-center justify-between p-4 mb-4 text-sm text-emerald-800 rounded-xl bg-emerald-50/90 backdrop-blur-md border border-emerald-100 shadow-sm animate-fade-in-up">
                        <div class="flex items-center gap-3">
                            <div class="p-1.5 bg-emerald-100 rounded-full text-emerald-600">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            </div>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-600 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                @endif

                {{-- TABEL DATABASE (GLASSMORPHISM CARD) --}}
                <div class="bg-white/70 backdrop-blur-xl rounded-3xl shadow-[0_20px_40px_rgba(0,0,0,0.05)] border border-white/60 overflow-hidden relative">
                    <!-- Garis atas dekorasi -->
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 opacity-80"></div>

                    {{-- Header Tabel --}}
                    <div class="px-8 py-6 border-b border-slate-200/60 flex flex-col md:flex-row justify-between items-center gap-4">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl text-white shadow-lg shadow-indigo-500/30">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-xl text-slate-800">Database Armada</h3>
                                <p class="text-sm text-slate-500">Manajemen inventaris kendaraan</p>
                            </div>
                        </div>
                        
                        {{-- Search Bar --}}
                        <div class="relative w-full md:w-72 group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-slate-400 group-hover:text-indigo-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </div>
                            <input type="text" placeholder="Cari merk, plat, atau status..." class="block w-full pl-10 pr-3 py-2.5 bg-slate-50/50 border border-slate-200 rounded-xl leading-5 text-slate-900 placeholder-slate-500 focus:outline-none focus:bg-white focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm shadow-sm" disabled>
                        </div>
                    </div>
                    
                    {{-- Isi Tabel --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead>
                                <tr class="bg-slate-50/80 text-slate-500 text-xs uppercase tracking-wider font-bold">
                                    <th scope="col" class="px-8 py-5 text-left">Info Mobil</th>
                                    <th scope="col" class="px-6 py-5 text-left">Plat Nomor</th>
                                    <th scope="col" class="px-6 py-5 text-left">Harga Sewa</th>
                                    <th scope="col" class="px-6 py-5 text-center">Status</th>
                                    <th scope="col" class="px-6 py-5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100/80 bg-white/30">
                                @forelse($cars as $car)
                                <tr class="hover:bg-white/80 transition-all duration-200 group">
                                    {{-- Kolom 1: Foto & Nama --}}
                                    <td class="px-8 py-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-14 w-20 bg-slate-200 rounded-xl overflow-hidden border border-slate-200 shadow-sm relative group-hover:shadow-md transition-shadow">
                                                @if($car->image)
                                                    <img class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-500" src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->brand }}">
                                                @else
                                                    <div class="flex items-center justify-center h-full">
                                                        <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $car->brand }}</div>
                                                <div class="text-xs text-slate-500 mt-1 flex items-center gap-2">
                                                    <span class="bg-slate-100 px-1.5 py-0.5 rounded text-slate-600 border border-slate-200">{{ $car->year }}</span>
                                                    <span>{{ $car->model }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    {{-- Kolom 2: Plat --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-8 w-1 bg-slate-900 rounded-l-md mr-1"></div>
                                            <span class="px-3 py-1.5 text-xs font-bold rounded-r-md bg-slate-100 text-slate-800 font-mono border border-slate-300 shadow-sm tracking-wide">
                                                {{ $car->plate_number }}
                                            </span>
                                        </div>
                                    </td>
                                    
                                    {{-- Kolom 3: Harga --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-black text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">
                                            Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                                        </div>
                                        <div class="text-[10px] text-slate-400 font-medium uppercase tracking-wide">per hari</div>
                                    </td>
                                    
                                    {{-- Kolom 4: Status --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @php
                                            $statusClasses = [
                                                'available' => 'bg-emerald-100 text-emerald-700 border-emerald-200 ring-emerald-500/30',
                                                'rented' => 'bg-amber-100 text-amber-700 border-amber-200 ring-amber-500/30',
                                                'maintenance' => 'bg-rose-100 text-rose-700 border-rose-200 ring-rose-500/30',
                                            ];
                                            $dots = [
                                                'available' => 'bg-emerald-500 animate-pulse',
                                                'rented' => 'bg-amber-500',
                                                'maintenance' => 'bg-rose-500',
                                            ];
                                            $labels = [
                                                'available' => 'Tersedia',
                                                'rented' => 'Disewa',
                                                'maintenance' => 'Servis',
                                            ];
                                            $currentClass = $statusClasses[$car->status] ?? 'bg-slate-100 text-slate-600';
                                            $currentDot = $dots[$car->status] ?? 'bg-slate-500';
                                        @endphp
                                        <span class="px-3 py-1.5 inline-flex items-center gap-2 text-xs font-bold rounded-full border ring-2 ring-offset-1 ring-offset-white {{ $currentClass }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $currentDot }}"></span>
                                            {{ $labels[$car->status] ?? ucfirst($car->status) }}
                                        </span>
                                    </td>
                                    
                                    {{-- Kolom 5: Aksi --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex justify-center items-center gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                                            <a href="{{ route('cars.show', $car->id) }}" class="p-2 text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-all shadow-sm hover:shadow-md hover:-translate-y-0.5" title="Lihat Detail">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                            </a>
                                            <a href="{{ route('cars.edit', $car->id) }}" class="p-2 text-amber-600 bg-amber-50 hover:bg-amber-100 rounded-lg transition-all shadow-sm hover:shadow-md hover:-translate-y-0.5" title="Edit Data">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                            </a>
                                            <form action="{{ route('cars.destroy', $car->id) }}" method="POST" onsubmit="return confirm('Hapus data mobil {{ $car->brand }}?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition-all shadow-sm hover:shadow-md hover:-translate-y-0.5" title="Hapus Permanen">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="p-4 rounded-full bg-slate-50 mb-4 ring-1 ring-slate-100 shadow-inner">
                                                <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                            </div>
                                            <h3 class="text-lg font-bold text-slate-800">Belum ada data armada</h3>
                                            <p class="text-sm text-slate-500 mt-1 mb-6 max-w-xs mx-auto">Database Anda masih kosong. Mulailah dengan menambahkan kendaraan pertama Anda sekarang.</p>
                                            <a href="{{ route('cars.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-bold rounded-xl hover:from-indigo-700 hover:to-purple-700 transition shadow-lg shadow-indigo-500/30 transform hover:-translate-y-1">
                                                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                                Tambah Mobil Baru
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="text-center text-xs text-slate-400 pb-8 font-medium">
                    &copy; {{ date('Y') }} OTO DATA System. All rights reserved.
                </div>
            </div>
        </div>
    </div>
</x-app-layout>