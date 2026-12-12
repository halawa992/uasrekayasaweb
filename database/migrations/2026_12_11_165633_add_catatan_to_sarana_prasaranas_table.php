<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sarana_prasaranas', function (Blueprint $table) {
            // Menambahkan kolom catatan (boleh kosong)
            $table->text('catatan')->nullable()->after('lokasi');
        });
    }

    public function down(): void
    {
        Schema::table('sarana_prasaranas', function (Blueprint $table) {
            $table->dropColumn('catatan');
        });
    }
};