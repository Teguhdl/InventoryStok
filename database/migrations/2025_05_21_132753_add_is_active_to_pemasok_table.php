<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsActiveToPemasokTable extends Migration
{
    public function up()
    {
        Schema::table('pemasok', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('no_hp_pemasok');
        });
    }

    public function down()
    {
        Schema::table('pemasok', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
}

