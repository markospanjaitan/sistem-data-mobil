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
                <a href="{{ route('cars.show', $car->id) }}" class="flex items-center justify-center w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-blue-600 hover:border-blue-200 hover:shadow-md transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Edit Data Aset</h1>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-700 uppercase tracking-wide">Mode Edit</span>
                        <span class="text-xs text-slate-500 font-medium">Memperbarui data: {{ $car->brand }} {{ $car->model }}</span>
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
                        <p class="text-sm text-slate-500 font-medium">Perbarui informasi yang diperlukan. Kolom foto boleh dikosongkan jika tidak ingin diganti.</p>
                    </div>

                    {{-- Error Notification --}}
                    @if ($errors->any())
                        <div class="mx-8 mt-6 p-4 rounded-xl bg-red-50 border border-red-100 flex items-start gap-4">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-red-800">Gagal Memperbarui</h3>
                                <ul class="mt-1 text-sm text-red-600 list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('cars.update', $car->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') {{-- PENTING: Method PUT untuk Update --}}

                        <div class="p-8 space-y-10">
                            
                            {{-- SECTION 1: Identitas Kendaraan --}}
                            <section>
                                <div class="flex items-center gap-3 mb-6 pb-2 border-b border-slate-100">
                                    <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-blue-600 text-white text-sm font-bold shadow-md shadow-blue-200">1</span>
                                    <h3 class="text-lg font-bold text-slate-800">Spesifikasi Fisik</h3>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                                    {{-- Brand --}}
                                    <div class="space-y-1">
                                        <label class="block text-sm font-bold text-slate-700">Merek Pabrikan</label>
                                        <input type="text" name="brand" class="block w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-sm" value="{{ old('brand', $car->brand) }}" required>
                                    </div>

                                    {{-- Model --}}
                                    <div class="space-y-1">
                                        <label class="block text-sm font-bold text-slate-700">Model / Seri</label>
                                        <input type="text" name="model" class="block w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-sm" value="{{ old('model', $car->model) }}" required>
                                    </div>

                                    {{-- Plat Nomor --}}
                                    <div class="space-y-1">
                                        <label class="block text-sm font-bold text-slate-700">Nomor Polisi (Plat)</label>
                                        <input type="text" name="plate_number" class="block w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm font-mono font-bold text-slate-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-sm uppercase" value="{{ old('plate_number', $car->plate_number) }}" required>
                                    </div>

                                    {{-- Tahun --}}
                                    <div class="space-y-1">
                                        <label class="block text-sm font-bold text-slate-700">Tahun Pembuatan</label>
                                        <input type="number" name="year" class="block w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-sm" value="{{ old('year', $car->year) }}" required>
                                    </div>

                                    {{-- Deskripsi --}}
                                    <div class="md:col-span-2 space-y-1">
                                        <label class="block text-sm font-bold text-slate-700">Deskripsi Detail</label>
                                        <textarea name="description" rows="4" class="block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-sm resize-none">{{ old('description', $car->description) }}</textarea>
                                    </div>
                                </div>
                            </section>

                            {{-- SECTION 2: Valuasi & Status --}}
                            <section>
                                <div class="flex items-center gap-3 mb-6 pb-2 border-b border-slate-100">
                                    <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-600 text-white text-sm font-bold shadow-md shadow-emerald-200">2</span>
                                    <h3 class="text-lg font-bold text-slate-800">Status & Valuasi</h3>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                                    {{-- Harga --}}
                                    <div class="md:col-span-7 space-y-1">
                                        <label class="block text-sm font-bold text-slate-700">Estimasi Harga Pasaran (IDR)</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                <span class="text-slate-500 font-extrabold text-base bg-slate-100 px-2 py-0.5 rounded">Rp</span>
                                            </div>
                                            <input type="number" name="price_per_day" class="block w-full pl-16 pr-4 py-3 bg-white border border-slate-300 rounded-lg text-xl font-bold text-slate-900 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 shadow-sm" value="{{ old('price_per_day', $car->price_per_day) }}" required>
                                        </div>
                                    </div>

                                    {{-- Status --}}
                                    <div class="md:col-span-5 space-y-1">
                                        <label class="block text-sm font-bold text-slate-700">Status Inventaris</label>
                                        <select name="status" class="block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg text-sm font-semibold text-slate-800 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-sm">
                                            <option value="available" {{ $car->status == 'available' ? 'selected' : '' }}>✅ Ready Stock</option>
                                            <option value="rented" {{ $car->status == 'rented' ? 'selected' : '' }}>🤝 Terjual / Out</option>
                                            <option value="maintenance" {{ $car->status == 'maintenance' ? 'selected' : '' }}>🔧 Maintenance</option>
                                        </select>
                                    </div>
                                </div>
                            </section>

                            {{-- SECTION 3: Dokumentasi (Edit Gambar) --}}
                            <section>
                                <div class="flex items-center gap-3 mb-6 pb-2 border-b border-slate-100">
                                    <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-slate-700 text-white text-sm font-bold shadow-md shadow-slate-300">3</span>
                                    <h3 class="text-lg font-bold text-slate-800">Update Foto</h3>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    {{-- Current Image Preview --}}
                                    <div class="md:col-span-1">
                                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Foto Saat Ini</p>
                                        <div class="relative aspect-video w-full rounded-lg overflow-hidden border border-slate-200 bg-slate-50">
                                            @if($car->image)
                                                <img src="{{ asset('storage/' . $car->image) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="flex items-center justify-center h-full text-slate-400 text-xs">Tidak ada foto</div>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Upload New Image --}}
                                    <div class="md:col-span-2">
                                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Ganti Foto (Opsional)</p>
                                        <div class="bg-slate-50 border-2 border-dashed border-slate-300 rounded-xl p-6 hover:bg-slate-100 hover:border-blue-400 transition-all group relative overflow-hidden text-center h-full flex flex-col justify-center">
                                            <input id="image-upload" type="file" name="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" accept="image/*" onchange="previewImage(event)" />
                                            
                                            <div id="upload-placeholder" class="space-y-2">
                                                <div class="w-12 h-12 bg-white rounded-full shadow-sm flex items-center justify-center mx-auto group-hover:scale-110 transition-transform">
                                                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </div>
                                                <p class="text-sm font-bold text-slate-700">Klik untuk ganti foto</p>
                                            </div>

                                            <img id="image-preview" class="hidden absolute inset-0 w-full h-full object-contain bg-slate-900 z-10 rounded-lg" />
                                        </div>
                                    </div>
                                </div>
                            </section>

                        </div>

                        {{-- Footer Actions --}}
                        <div class="px-8 py-6 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-4">
                            <a href="{{ route('dashboard') }}" class="px-6 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-bold hover:bg-slate-50 transition-colors shadow-sm">
                                Batal
                            </a>
                            <button type="submit" class="px-8 py-2.5 rounded-lg bg-blue-700 text-white text-sm font-bold hover:bg-blue-800 shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                Perbarui Data
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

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