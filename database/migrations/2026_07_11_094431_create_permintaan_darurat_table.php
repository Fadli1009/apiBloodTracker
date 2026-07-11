<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaan_darurat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dibuat_oleh')->constrained('users');
            $table->string('golongan_darah', 3);
            $table->foreign('golongan_darah')->references('kode')->on('golongan_darah');
            $table->foreignId('lokasi_id')->nullable()->constrained('lokasi_donor');
            $table->integer('jumlah_dibutuhkan');
            $table->timestamp('batas_waktu');
            $table->string('status', 20)->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_darurat');
    }
};
