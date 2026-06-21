<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bahan_baku', function (Blueprint $table) {
            $table->increments('id_bahan_baku');
            $table->unsignedInteger('id_kategori_bahan_baku');
            $table->string('nama_bahan_baku', 255);
            $table->integer('stok_bahan_baku');
            $table->string('tipe_bahan_baku', 10);
            $table->timestamps();

            $table->foreign('id_kategori_bahan_baku')
                ->references('id_kategori_bahan_baku')
                ->on('kategori_bahanbaku')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bahan_baku');
    }
};
