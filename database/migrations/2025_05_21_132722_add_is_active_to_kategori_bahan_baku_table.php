<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsActiveToKategoriBahanBakuTable extends Migration
{
    public function up()
    {
        Schema::table('kategori_bahanbaku', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('nama_kategori_bahan_baku');
        });
    }

    public function down()
    {
        Schema::table('kategori_bahanbaku', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
}

