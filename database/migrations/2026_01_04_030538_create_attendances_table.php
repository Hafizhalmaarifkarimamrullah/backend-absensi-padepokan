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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            
            // 1. Relasi ke tabel users (Penting!)
            // onDelete('cascade') artinya jika User dihapus, data absennya ikut terhapus
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // 2. Kolom Tanggal & Jam
            $table->date('date');       // Contoh: 2024-01-05
            $table->time('clock_in');   // Contoh: 08:30:00
            
            // 3. Status (Hadir, Izin, Sakit)
            $table->string('status'); 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};