<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;
    
    // Properti fillable mengatur kolom mana saja yang boleh diisi via Create/Update
    protected $fillable = [
        'brand',
        'model',
        'year',
        'plate_number',   // <--- Wajib ada (Penyebab error sebelumnya)
        'price_per_day',  // <--- Disesuaikan dengan nama input di form (sebelumnya 'price')
        'status',
        'image',          // <--- Wajib ada agar gambar bisa tersimpan
        'description'
    ];
}