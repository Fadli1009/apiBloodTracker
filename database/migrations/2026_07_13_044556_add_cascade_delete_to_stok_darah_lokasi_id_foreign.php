<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stok_darah', function (Blueprint $table) {
            $table->dropForeign(['lokasi_id']);
            $table->foreign('lokasi_id')->references('id')->on('lokasi_donor')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('stok_darah', function (Blueprint $table) {
            $table->dropForeign(['lokasi_id']);
            $table->foreign('lokasi_id')->references('id')->on('lokasi_donor');
        });
    }
};
