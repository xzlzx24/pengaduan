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
    Schema::create('tanggapan', function (Blueprint $table) {
        $table->id();
        // Relasi: Menanggapi laporan yang mana?
        $table->foreignId('laporan_id')->constrained('laporan')->onDelete('cascade');
        
        // Relasi: Siapa yang menanggapi? (Harusnya Admin/Petugas)
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        $table->text('isi_tanggapan'); // Contoh: "Akan segera kami perbaiki besok pagi."
        $table->timestamps(); // Kapan ditanggapi
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tanggapan');
    }
};
