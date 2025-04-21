<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJurnalTable extends Migration
{
    public function up()
    {
        Schema::create('jurnal', function (Blueprint $table) {
            $table->bigIncrements('id_jurnal'); // primary key
            $table->string('kode_akun');
            $table->string('nama_akun');
            $table->date('tgl_jurnal');
            $table->enum('posisi_d_c', ['Debit', 'Credit']);
            $table->bigInteger('nominal');
            $table->text('transaksi')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jurnal');
    }
}

