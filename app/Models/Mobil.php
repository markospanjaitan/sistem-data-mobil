<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    // --- BAGIAN INI SANGAT PENTING ---
    // Daftarkan semua nama kolom yang boleh diisi/diedit lewat formulir
    protected $fillable = [
        'brand',
        'model',
        'year',
        'price',
        'status',
    ];
}