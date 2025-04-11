<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('stok_keluar', function (Blueprint $table) {
            $table->id('id_stok_keluar');
            $table->unsignedBigInteger('id_menu');
            $table->date('tanggal');
            $table->integer('jumlah_keluar'); 
            $table->text('keterangan')->nullable();
            $table->timestamps();
        
            $table->foreign('id_menu')->references('id_menu')->on('menu')->onDelete('cascade');
        });
        
    }

    public function down()
    {
        Schema::dropIfExists('stok_keluar');
    }
};
