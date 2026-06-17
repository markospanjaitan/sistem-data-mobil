<x-app-layout>
    {{-- Custom Background: Grid Halus & Clean --}}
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
                {{-- Back Button --}}
                <a href="{{ route('dashboard') }}" class="flex items-center justify-center w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-blue-600 hover:border-blue-200 hover:shadow-md transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Input Data Aset</h1>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-700 uppercase tracking-wide">Admin Mode</span>
                        <span class="text-xs text-slate-500 font-medium">Formulir registrasi inventaris kendaraan</span>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="relative min-h-screen bg-white font-sans pb-24">
        <!-- Background Pattern -->
        <div class="absolute inset-0 z-0 pointer-events-none bg-subtle-grid"></div>

        <div class="relative z-10 pt-8">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
                
                <!-- Card Container -->
                <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200 overflow-hidden">
                    
                    {{-- Form Header --}}
                    <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                        <p class="text-sm text-slate-500 font-medium">Silakan lengkapi data di bawah ini. Tanda <span class="text-red-500">*</span> wajib diisi.</p>
                        <div class="text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                    </div>

                    {{-- Error Notification --}}
                    @if ($errors->any())
                        <div class="mx-8 mt-6 p-4 rounded-xl bg-red-50 border border-red-100 flex items-start gap-4">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-red-800">Terdapat Kesalahan Input</h3>
                                <ul class="mt-1 text-sm text-red-600 list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="p-8 space-y-10">
                            
                            {{-- SECTION 1: Identitas Kendaraan --}}
                            <section>
                                <div class="flex items-center gap-3 mb-6 pb-2 border-b border-slate-100">
                                    <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-blue-600 text-white text-sm font-bold shadow-md shadow-blue-200">1</span>
                                    <h3 class="text-lg font-bold text-slate-800">Spesifikasi Fisik & Detail</h3>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                                    {{-- Brand --}}
                                    <div class="space-y-1">
                                        <label class="block text-sm font-bold text-slate-700">Merek Pabrikan <span class="text-red-500">*</span></label>
                                        <div class="relative">
                                            <input type="text" name="brand" class="block w-full pl-10 pr-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all shadow-sm" placeholder="Contoh: Toyota, Honda" required>
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Model --}}
                                    <div class="space-y-1">
                                        <label class="block text-sm font-bold text-slate-700">Model / Seri <span class="text-red-500">*</span></label>
                                        <div class="relative">
                                            <input type="text" name="model" class="block w-full pl-10 pr-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all shadow-sm" placeholder="Contoh: Fortuner VRZ" required>
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Plat Nomor --}}
                                    <div class="space-y-1">
                                        <label class="block text-sm font-bold text-slate-700">Nomor Polisi (Plat) <span class="text-red-500">*</span></label>
                                        <div class="relative">
                                            <input type="text" name="plate_number" class="block w-full pl-10 pr-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm font-mono font-bold text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all shadow-sm uppercase tracking-wider" placeholder="B 1234 XXX" required>
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Tahun --}}
                                    <div class="space-y-1">
                                        <label class="block text-sm font-bold text-slate-700">Tahun Pembuatan <span class="text-red-500">*</span></label>
                                        <div class="relative">
                                            <input type="number" name="year" class="block w-full pl-10 pr-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all shadow-sm" value="{{ date('Y') }}" required>
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- [BARU] Kolom Deskripsi --}}
                                    <div class="md:col-span-2 space-y-1">
                                        <label class="block text-sm font-bold text-slate-700">Deskripsi & Kondisi Detail</label>
                                        <div class="relative">
                                            <textarea name="description" rows="4" class="block w-full pl-10 pr-4 py-3 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all shadow-sm resize-none" placeholder="Contoh: Warna Hitam Metalik, Interior Kulit Beige, KM 50.000, Pajak Hidup, Service Record Lengkap, Body Mulus, Bebas Banjir..."></textarea>
                                            <div class="absolute top-3 left-0 pl-3 pointer-events-none text-slate-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                                            </div>
                                        </div>
                                        <p class="text-[11px] text-slate-400 mt-1">* Tuliskan detail fitur, kondisi mesin, atau catatan penting lainnya.</p>
                                    </div>
                                </div>
                            </section>

                            {{-- SECTION 2: Valuasi & Status --}}
                            <section>
                                <div class="flex items-center gap-3 mb-6 pb-2 border-b border-slate-100">
                                    <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-600 text-white text-sm font-bold shadow-md shadow-emerald-200">2</span>
                                    <h3 class="text-lg font-bold text-slate-800">Status & Valuasi Aset</h3>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                                    
                                    {{-- Harga Pasaran (Lebar) --}}
                                    <div class="md:col-span-7 space-y-1">
                                        <label class="block text-sm font-bold text-slate-700">Estimasi Harga Pasaran (IDR) <span class="text-red-500">*</span></label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                <span class="text-slate-500 font-extrabold text-base bg-slate-100 px-2 py-0.5 rounded">Rp</span>
                                            </div>
                                            <input type="number" name="price_per_day" class="block w-full pl-16 pr-4 py-3 bg-white border border-slate-300 rounded-lg text-xl font-bold text-slate-900 placeholder-slate-300 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all shadow-sm" placeholder="0" required>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1.5 flex items-center gap-1">
                                            <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Masukkan nilai jual unit saat ini (Valuasi Aset).
                                        </p>
                                    </div>

                                    {{-- Status (Sempit) --}}
                                    <div class="md:col-span-5 space-y-1">
                                        <label class="block text-sm font-bold text-slate-700">Status Inventaris</label>
                                        <div class="relative">
                                            <select name="status" class="block w-full pl-4 pr-10 py-3 bg-white border border-slate-300 rounded-lg text-sm font-semibold text-slate-800 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all shadow-sm">
                                                <option value="available">✅ Ready Stock (Tersedia)</option>
                                                <option value="rented">🤝 Terjual / Out</option>
                                                <option value="maintenance">🔧 Maintenance (Perbaikan)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            {{-- SECTION 3: Dokumentasi --}}
                            <section>
                                <div class="flex items-center gap-3 mb-6 pb-2 border-b border-slate-100">
                                    <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-slate-700 text-white text-sm font-bold shadow-md shadow-slate-300">3</span>
                                    <h3 class="text-lg font-bold text-slate-800">Dokumentasi Visual</h3>
                                </div>

                                <div class="bg-slate-50 border-2 border-dashed border-slate-300 rounded-xl p-6 hover:bg-slate-100 hover:border-blue-400 transition-all group relative overflow-hidden text-center">
                                    <input id="image-upload" type="file" name="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" accept="image/*" onchange="previewImage(event)" />
                                    
                                    {{-- Placeholder State --}}
                                    <div id="upload-placeholder" class="space-y-4 py-4">
                                        <div class="w-16 h-16 bg-white rounded-full shadow-sm flex items-center justify-center mx-auto group-hover:scale-110 transition-transform duration-300">
                                            <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-slate-700 group-hover:text-blue-600 transition-colors">Klik untuk upload foto</p>
                                            <p class="text-xs text-slate-500 mt-1">atau drag and drop file di sini (JPG/PNG Max 2MB)</p>
                                        </div>
                                    </div>

                                    {{-- Preview State --}}
                                    <img id="image-preview" class="hidden absolute inset-0 w-full h-full object-contain bg-slate-900 z-10 rounded-lg" />
                                </div>
                            </section>

                        </div>

                        {{-- Footer Actions --}}
                        <div class="px-8 py-6 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-4">
                            <a href="{{ route('dashboard') }}" class="px-6 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-bold hover:bg-slate-50 transition-colors shadow-sm">
                                Batal
                            </a>
                            <button type="submit" class="px-8 py-2.5 rounded-lg bg-blue-700 text-white text-sm font-bold hover:bg-blue-800 shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                                Simpan Data
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Script JavaScript Preview --}}
    <script>
        function previewImage(event) {
            const reader = new FileReader();
            const imageField = document.getElementById("image-preview");
            const placeholder = document.getElementById("upload-placeholder");

            reader.onload = function(){
                if(reader.readyState == 2){
                    imageField.src = reader.result;
                    imageField.classList.remove("hidden");
                    placeholder.classList.add("hidden"); 
                }
            }
            
            if(event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
</x-app-layout>