<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stok_keluar_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_stok_keluar');
            $table->unsignedInteger('id_menu');
            $table->integer('jumlah_keluar');
            $table->timestamps();

            $table->foreign('id_stok_keluar')
                  ->references('id_stok_keluar')
                  ->on('stok_keluar')
                  ->onDelete('cascade');

            $table->foreign('id_menu')
                  ->references('id_menu')
                  ->on('menu')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_keluar_detail');
    }
};