<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarApiController extends Controller
{
    // GET /api/cars (Ambil semua data)
    public function index()
    {
        $cars = Car::latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar Data Mobil',
            'data'    => $cars
        ], 200);
    }

    // POST /api/cars (Tambah data baru)
    public function store(Request $request)
    {
        // Validasi sederhana (tanpa gambar dulu agar mudah dites)
        $validated = $request->validate([
            'brand'         => 'required',
            'model'         => 'required',
            'year'          => 'required|integer',
            'plate_number'  => 'required|unique:cars',
            'price_per_day' => 'required|numeric',
            'status'        => 'required|in:available,rented,maintenance',
        ]);

        $car = Car::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Mobil Berhasil Ditambahkan',
            'data'    => $car
        ], 201);
    }

    // GET /api/cars/{id} (Ambil 1 data detail)
    public function show($id)
    {
        $car = Car::find($id);

        if (!$car) {
            return response()->json(['success' => false, 'message' => 'Mobil tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail Data Mobil',
            'data'    => $car
        ], 200);
    }

    // PUT /api/cars/{id} (Update data)
    public function update(Request $request, $id)
    {
        $car = Car::find($id);

        if (!$car) {
            return response()->json(['success' => false, 'message' => 'Mobil tidak ditemukan'], 404);
        }

        // Update data
        $car->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Mobil Berhasil Diupdate',
            'data'    => $car
        ], 200);
    }

    // DELETE /api/cars/{id} (Hapus data)
    public function destroy($id)
    {
        $car = Car::find($id);

        if (!$car) {
            return response()->json(['success' => false, 'message' => 'Mobil tidak ditemukan'], 404);
        }

        // Hapus gambar jika ada
        if ($car->image && Storage::disk('public')->exists($car->image)) {
            Storage::disk('public')->delete($car->image);
        }

        $car->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mobil Berhasil Dihapus',
        ], 200);
    }
}