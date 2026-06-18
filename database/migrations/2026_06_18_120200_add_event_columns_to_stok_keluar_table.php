<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('stok_keluar', function (Blueprint $table) {
            $table->enum('jenis_pemakaian', ['rutin', 'event'])->default('rutin')->after('keterangan');
            $table->unsignedBigInteger('id_event')->nullable()->after('jenis_pemakaian');

            $table->foreign('id_event')->references('id_event')->on('events')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('stok_keluar', function (Blueprint $table) {
            $table->dropForeign(['id_event']);
            $table->dropColumn(['jenis_pemakaian', 'id_event']);
        });
    }
};
