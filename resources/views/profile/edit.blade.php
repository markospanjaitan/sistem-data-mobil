<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - OTO DATA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <!-- Navbar Sederhana & Bersih -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-4">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center gap-2">
                        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-bold">L</div>
                        <span class="font-bold text-xl tracking-tight text-gray-900">Laravel</span>
                    </div>
                    <!-- Breadcrumb -->
                    <div class="hidden sm:flex items-center text-sm text-gray-500 ml-4 border-l pl-4 border-gray-300 h-6">
                        <a href="{{ url('/dashboard') }}" class="hover:text-indigo-600 transition">Dashboard</a>
                        <span class="mx-2 text-gray-400">/</span>
                        <span class="text-indigo-600 font-medium">Profil</span>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-gray-900 leading-none">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 mt-1">Administrator</p>
                    </div>
                    <img class="h-9 w-9 rounded-full bg-gray-100 object-cover border border-gray-200" 
                         src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=4f46e5&color=fff&size=128" 
                         alt="{{ Auth::user()->name }}">
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header Halaman -->
            <div class="md:flex md:items-center md:justify-between mb-8">
                <div class="min-w-0 flex-1">
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                        Pengaturan Akun
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">Kelola informasi profil pribadi dan keamanan akun Anda.</p>
                </div>
                <div class="mt-4 flex md:ml-4 md:mt-0">
                    <a href="{{ url('/dashboard') }}" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 transition">
                        &larr; Kembali ke Dashboard
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- KARTU KIRI: Overview Profil -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200 sticky top-24">
                        <!-- Banner Gradient -->
                        <div class="h-32 bg-gradient-to-r from-indigo-500 to-purple-600"></div>
                        
                        <div class="px-6 pb-6 text-center relative">
                            <!-- Foto Profil (Overlapping Banner) -->
                            <div class="relative -mt-16 inline-block">
                                <img class="h-32 w-32 rounded-full border-4 border-white shadow-md object-cover bg-white" 
                                     src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=4f46e5&color=fff&size=256" 
                                     alt="">
                                <!-- Status Dot -->
                                <span class="absolute bottom-2 right-2 block h-4 w-4 rounded-full ring-2 ring-white bg-green-400"></span>
                            </div>

                            <h3 class="mt-4 text-xl font-bold text-gray-900">{{ Auth::user()->name }}</h3>
                            <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>

                            <div class="mt-6 border-t border-gray-100 pt-6">
                                <div class="flex justify-between items-center text-sm mb-2">
                                    <span class="text-gray-500">Status Akun</span>
                                    <span class="inline-flex items-center rounded-full bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Aktif</span>
                                </div>
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-500">Bergabung</span>
                                    <span class="font-medium text-gray-900">{{ Auth::user()->created_at->format('d M Y') ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: Form Edit -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Form 1: Informasi Profil -->
                    <div class="bg-white shadow-sm rounded-xl border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 rounded-t-xl">
                            <h3 class="text-base font-semibold leading-6 text-gray-900">Informasi Pribadi</h3>
                            <p class="mt-1 text-sm text-gray-500">Perbarui nama dan alamat email profil Anda.</p>
                        </div>
                        
                        <div class="p-6">
                            <form method="post" action="{{ route('profile.update') }}">
                                @csrf
                                @method('patch')

                                <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                                    <!-- Input Nama -->
                                    <div class="sm:col-span-4">
                                        <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Nama Lengkap</label>
                                        <div class="relative mt-2">
                                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                <!-- Icon User -->
                                                <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                                            </div>
                                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="block w-full rounded-md border-0 py-2.5 pl-10 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                        </div>
                                        @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                                    </div>

                                    <!-- Input Email -->
                                    <div class="sm:col-span-4">
                                        <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Alamat Email</label>
                                        <div class="relative mt-2">
                                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                <!-- Icon Email -->
                                                <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" /><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" /></svg>
                                            </div>
                                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="block w-full rounded-md border-0 py-2.5 pl-10 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                        </div>
                                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div class="mt-6 flex items-center justify-end gap-x-4 border-t border-gray-100 pt-6">
                                    @if (session('status') === 'profile-updated')
                                        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600">Disimpan.</p>
                                    @endif
                                    <button type="submit" class="rounded-md bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Form 2: Ganti Password (Opsional - Tampilan Saja) -->
                    <div class="bg-white shadow-sm rounded-xl border border-gray-200 opacity-75">
                         <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 rounded-t-xl">
                            <h3 class="text-base font-semibold leading-6 text-gray-900">Ganti Password</h3>
                            <p class="mt-1 text-sm text-gray-500">Pastikan akun Anda aman dengan password yang kuat.</p>
                        </div>
                        <div class="p-6">
                            <form>
                                <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
                                    <div class="sm:col-span-4">
                                        <label class="block text-sm font-medium leading-6 text-gray-900">Password Baru</label>
                                        <input type="password" disabled placeholder="••••••••" class="mt-2 block w-full rounded-md border-0 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-200 bg-gray-50 sm:text-sm sm:leading-6 cursor-not-allowed">
                                    </div>
                                </div>
                                <div class="mt-6 flex justify-end">
                                    <button type="button" disabled class="rounded-md bg-gray-300 px-5 py-2.5 text-sm font-semibold text-white cursor-not-allowed">Update Password</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
    
    <!-- Script untuk AlpineJS jika diperlukan untuk notifikasi, opsional -->
    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>