<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('validasi_log', function (Blueprint $table) {
            $table->id();
            $table->string('entitas', 30);
            $table->integer('entitas_id');
            $table->string('aksi', 20);
            $table->string('catatan', 255)->nullable();
            $table->foreignId('divalidasi_oleh')->constrained('users');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('validasi_log');
    }
};
