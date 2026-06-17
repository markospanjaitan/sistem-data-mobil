<!-- Container Utama (Background yang sama dengan Dashboard) -->
<div class="bg-gray-50 min-h-screen font-sans text-gray-900">
    
    <!-- Navbar (Sama seperti screenshot) -->
    <nav class="bg-white border-b border-gray-200 px-8 py-4 flex justify-between items-center sticky top-0 z-10">
        <div class="flex items-center gap-4">
            <!-- Logo Laravel (Placeholder) -->
            <svg class="w-8 h-8 text-red-500" viewBox="0 0 24 24" fill="currentColor">
                <path d="M11.4 1.2c.8-1.2 2.6-1.2 3.2 0l8.4 13.2c.8 1.2-.2 2.8-1.6 2.8H2.6c-1.4 0-2.4-1.6-1.6-2.8L9.4 1.2h2z" fill="none"/> 
                <!-- (Icon Laravel sederhana sebagai representasi) -->
                <path fill="#F05340" d="M6.6 2.7L2.6 19.3h18.8l-3.3-14H6.6z"/>
            </svg>
            <a href="#" class="text-gray-500 hover:text-indigo-600 font-medium">Dashboard</a>
            <span class="text-gray-300">/</span>
            <span class="text-indigo-600 font-medium border-b-2 border-indigo-600 pb-1">Profil Saya</span>
        </div>
        <div class="flex items-center gap-2 cursor-pointer">
            <span class="font-medium text-gray-700">jos</span>
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </div>
    </nav>

    <!-- Konten Halaman -->
    <main class="max-w-7xl mx-auto px-8 py-10">
        
        <!-- Header Halaman -->
        <div class="mb-8 flex justify-between items-end">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Profil Pengguna</h1>
                <p class="text-gray-500 mt-1">Kelola informasi profil dan keamanan akun Anda.</p>
            </div>
            <!-- Tombol Kembali (Opsional) -->
            <button class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-50 transition shadow-sm">
                Kembali ke Dashboard
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Kolom Kiri: Kartu Profil -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
                    <div class="relative inline-block">
                        <!-- Foto Profil -->
                        <img class="w-32 h-32 rounded-full object-cover border-4 border-indigo-50 mx-auto mb-4" src="https://ui-avatars.com/api/?name=Jos+Admin&background=4f46e5&color=fff" alt="Profile Picture">
                        
                        <!-- Tombol Edit Foto -->
                        <button class="absolute bottom-4 right-0 bg-white border border-gray-200 p-2 rounded-full shadow-md hover:text-indigo-600 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </button>
                    </div>
                    
                    <h2 class="text-xl font-bold text-gray-900">Jos Admin</h2>
                    <p class="text-sm text-gray-500 mb-4">Administrator</p>
                    
                    <div class="flex justify-center gap-2 mb-4">
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Akun Aktif</span>
                    </div>

                    <p class="text-xs text-gray-400">Bergabung sejak Jan 2025</p>
                </div>
            </div>

            <!-- Kolom Kanan: Edit Informasi -->
            <div class="md:col-span-2 space-y-6">
                
                <!-- Card: Informasi Pribadi -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-100">Informasi Pribadi</h3>
                    <form>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Depan</label>
                                <input type="text" value="Jos" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-sm text-gray-900">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Belakang</label>
                                <input type="text" value="Admin" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-sm text-gray-900">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                                <input type="email" value="jos@otodata.com" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-sm text-gray-900">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                                <input type="text" value="+62 812 3456 7890" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-sm text-gray-900">
                            </div>
                        </div>
                        <div class="mt-6 text-right">
                            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg text-sm font-medium shadow-md transition">
                                Simpan Profil
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Card: Ganti Password -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-100">Keamanan</h3>
                    <form>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Password Lama</label>
                                <input type="password" placeholder="••••••••" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-sm">
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                                    <input type="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                                    <input type="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition text-sm">
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 text-right">
                            <button class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-6 py-2 rounded-lg text-sm font-medium transition mr-2">
                                Batal
                            </button>
                            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg text-sm font-medium shadow-md transition">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
        
        <!-- Footer -->
        <div class="mt-12 text-center text-sm text-gray-400">
            © 2025 OTO DATA System.
        </div>
    </main>
</div>