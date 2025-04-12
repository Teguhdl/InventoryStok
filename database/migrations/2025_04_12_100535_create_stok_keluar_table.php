<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stok_keluar', function (Blueprint $table) {
            $table->id('id_stok_keluar');
            $table->date('tanggal');
            $table->text('keterangan')->nullable(); // hanya disini
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_keluar');
    }
};