<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_darah', function (Blueprint $table) {
            $table->id();
            $table->string('golongan_darah_kode', 3);
            $table->foreign('golongan_darah_kode')->references('kode')->on('golongan_darah');
            $table->foreignId('lokasi_id')->constrained('lokasi_donor');
            $table->integer('jumlah')->default(0);
            $table->timestamps();

            $table->unique(['golongan_darah_kode', 'lokasi_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_darah');
    }
};
