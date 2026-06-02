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
   
    Schema::create('peralatan', function (Blueprint $table) { //funtion buat buat tabel peralatan 
    $table->id();
    $table->string('nama_peralatan');
    $table->string('kategori');
    $table->integer('jumlah_stok');
    $table->string('kondisi');
    $table->timestamps();
    
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void //void buat hapus tabel peralatan
    {
        Schema::dropIfExists('peralatan'); //dropifexist buat ngecek kalo tabel peralatan ada baru dihapus
    }
};
