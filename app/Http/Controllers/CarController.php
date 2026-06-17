<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Penting untuk hapus/upload gambar

class CarController extends Controller
{
    /**
     * Menampilkan daftar semua mobil (Halaman Admin - Dashboard/Index).
     */
    public function index()
    {
        // Ambil semua data mobil, urutkan dari yang terbaru
        $cars = Car::latest()->get();
        
        // Tampilkan view 'cars.index'
        return view('cars.index', compact('cars'));
    }

    /**
     * Menampilkan katalog publik (Pencarian Aktif).
     */
    public function publicCatalog(Request $request)
    {
        // 1. Mulai Query
        $query = Car::query();

        // 2. Logika Pencarian
        // Jika ada input 'search' dari pengguna
        if ($request->has('search') && $request->search != null) {
            $search = $request->search;

            // Cari berdasarkan Brand ATAU Model ATAU Tahun
            $query->where(function($q) use ($search) {
                $q->where('brand', 'LIKE', "%{$search}%")
                  ->orWhere('model', 'LIKE', "%{$search}%")
                  ->orWhere('year', 'LIKE', "%{$search}%");
            });
        }

        // 3. Ambil data
        // Saya menggunakan latest()->get() agar semua mobil (termasuk yang disewa) tetap tampil.
        // Jika Anda HANYA ingin menampilkan yang statusnya 'available', 
        // ubah baris di bawah menjadi: $cars = $query->where('status', 'available')->latest()->get();
        $cars = $query->latest()->get(); 
        
        // Pastikan nama view ini sesuai dengan file Anda (misal: 'public.catalog' atau 'katalog')
        return view('public.catalog', compact('cars'));
    }

    /**
     * Menampilkan detail spesifikasi mobil untuk pengunjung (Tanpa Login).
     */
    public function publicDetail($id)
    {
        $car = Car::findOrFail($id);
        
        // Pastikan Anda sudah membuat file: resources/views/public/detail.blade.php
        return view('public.detail', compact('car'));
    }

    /**
     * Menampilkan halaman Highlights.
     */
    public function publicHighlights()
    {
        return view('public.highlights');
    }

    /**
     * Menampilkan halaman Fitur.
     */
    public function publicFeatures()
    {
        return view('public.features');
    }

    /**
     * Menampilkan form untuk membuat data mobil baru.
     */
    public function create()
    {
        return view('cars.create');
    }

    /**
     * Menyimpan data mobil baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $validatedData = $request->validate([
            'brand'         => 'required|string|max:255',
            'model'         => 'required|string|max:255',
            'year'          => 'required|integer',
            'plate_number'  => 'required|string|max:20|unique:cars',
            'price_per_day' => 'required|numeric', 
            'status'        => 'required|in:available,rented,maintenance',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
            'description'   => 'nullable|string', 
        ]);

        // 2. Handle Upload Gambar
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('cars', 'public');
            $validatedData['image'] = $imagePath;
        }

        // 3. Simpan ke Database
        Car::create($validatedData);

        // 4. Redirect kembali ke dashboard
        return redirect()->route('dashboard')->with('success', 'Data aset berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail mobil (Versi Admin).
     */
    public function show($id)
    {
        $car = Car::findOrFail($id);
        return view('cars.show', compact('car'));
    }

    /**
     * Menampilkan form edit mobil.
     */
    public function edit($id)
    {
        $car = Car::findOrFail($id);
        return view('cars.edit', compact('car'));
    }

    /**
     * Mengupdate data mobil di database.
     */
    public function update(Request $request, $id)
    {
        $car = Car::findOrFail($id);

        // 1. Validasi
        $rules = [
            'brand'         => 'required|string|max:255',
            'model'         => 'required|string|max:255',
            'year'          => 'required|integer',
            'plate_number'  => 'required|string|max:20|unique:cars,plate_number,'.$car->id,
            'price_per_day' => 'required|numeric',
            'status'        => 'required|in:available,rented,maintenance',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'description'   => 'nullable|string',
        ];

        $validatedData = $request->validate($rules);

        // 2. Handle Ganti Gambar
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($car->image && Storage::disk('public')->exists($car->image)) {
                Storage::disk('public')->delete($car->image);
            }
            // Upload gambar baru
            $imagePath = $request->file('image')->store('cars', 'public');
            $validatedData['image'] = $imagePath;
        }

        // 3. Update Database
        $car->update($validatedData);

        return redirect()->route('dashboard')->with('success', 'Data aset berhasil diperbarui!');
    }

    /**
     * Menghapus data mobil.
     */
    public function destroy($id)
    {
        $car = Car::findOrFail($id);

        if ($car->image && Storage::disk('public')->exists($car->image)) {
            Storage::disk('public')->delete($car->image);
        }

        $car->delete();

        return redirect()->route('dashboard')->with('success', 'Data aset berhasil dihapus!');
    }
}