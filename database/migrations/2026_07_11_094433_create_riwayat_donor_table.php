<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_donor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendonor_id')->constrained('users');
            $table->foreignId('lokasi_id')->constrained('lokasi_donor');
            $table->date('tanggal_donor');
            $table->integer('volume_ml')->default(350);
            $table->string('nomor_sertifikat', 50)->unique()->nullable();
            $table->foreignId('dicatat_oleh')->nullable()->constrained('users');
            $table->string('status_validasi', 20)->default('menunggu');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_donor');
    }
};
