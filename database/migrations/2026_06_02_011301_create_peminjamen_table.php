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
            Schema::create('peminjaman', function (Blueprint $table) {
                $table->id();
                // Relasi antar tabel menggunakan foreignId
                $table->foreignId('pengguna_id')->constrained('penggunas')->onDelete('cascade');
                $table->foreignId('peralatan_id')->constrained('peralatan')->onDelete('cascade');
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali')->nullable(); // nullable jika belum dikembalikan
        $table->integer('jumlah_pinjam');
            $table->string('status')->default('pinjam');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
