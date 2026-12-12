<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sarana_prasaranas', function (Blueprint $table) {
            $table->id(); // Ini otomatis menjadi ID Sarana
            $table->string('gambar')->nullable();
            $table->string('nama_sarana');
            $table->string('jenis'); // Contoh: Elektronik, Mebel
            $table->string('kondisi'); // Contoh: Baik, Rusak Ringan
            $table->string('lokasi'); // Contoh: Lab Komputer 1
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sarana_prasaranas');
    }
};