<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Kode ini akan membuat tabel cars dari awal dengan struktur lengkap
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('brand'); // Merek
            $table->string('model'); // Model
            $table->integer('year'); // Tahun
            $table->string('plate_number'); // Plat Nomor
            
            // Menggunakan BigInteger agar muat angka Triliunan (Solusi error Numeric Value)
            $table->bigInteger('price_per_day'); 
            
            $table->string('status'); // Status
            $table->string('image')->nullable(); // Foto
            
            // Kolom baru untuk deskripsi (Solusi form baru)
            $table->text('description')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};