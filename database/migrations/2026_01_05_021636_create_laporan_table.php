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
    Schema::create('laporan', function (Blueprint $table) {
        $table->id();
        // Relasi: Siapa yang lapor? (Hapus user, laporan hilang = Cascade)
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        $table->string('judul'); // Contoh: "Jalan Berlubang di RT 05"
        $table->text('isi'); // Detail keluhan
        $table->string('lokasi'); // Lokasi kejadian
        $table->string('foto')->nullable(); // Path foto bukti (bisa kosong)
        
        // Status Laporan
        $table->enum('status', ['pending', 'proses', 'selesai', 'ditolak'])->default('pending');
        
        $table->timestamps(); // Mencatat kapan lapor (created_at)
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
