<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('event_targets', function (Blueprint $table) {
            $table->id('id_event_target');
            $table->unsignedBigInteger('id_event');
            $table->unsignedInteger('id_menu');
            $table->integer('target_qty');
            $table->integer('realisasi_qty')->default(0);
            $table->timestamps();

            $table->foreign('id_event')->references('id_event')->on('events')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_targets');
    }
};
