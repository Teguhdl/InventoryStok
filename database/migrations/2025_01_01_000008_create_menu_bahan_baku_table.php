<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_bahan_baku', function (Blueprint $table) {
            $table->increments('id_menu_bahan_baku');
            $table->unsignedInteger('id_menu');
            $table->unsignedInteger('id_bahan_baku');
            $table->decimal('kuantitas_bahan_baku', 10, 2);
            $table->timestamps();

            $table->foreign('id_menu')
                ->references('id_menu')
                ->on('menu')
                ->onDelete('cascade');

            $table->foreign('id_bahan_baku')
                ->references('id_bahan_baku')
                ->on('bahan_baku')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_bahan_baku');
    }
};
