<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stok_masuk', function (Blueprint $table) {
            $table->id('id_stok_masuk');
            $table->unsignedInteger('id_pemasok');
            $table->unsignedInteger('id_bahan_baku'); 
            $table->date('tanggal');
            $table->integer('jumlah_masuk');
            $table->integer('harga');
            $table->string('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_pemasok')
                ->references('id_pemasok')
                ->on('pemasok')
                ->onDelete('cascade');

            $table->foreign('id_bahan_baku')
                ->references('id_bahan_baku')
                ->on('bahan_baku')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('stok_masuk');
    }
};
