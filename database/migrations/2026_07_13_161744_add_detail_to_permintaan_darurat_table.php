<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('permintaan_darurat', function (Blueprint $table) {
            $table->string('judul', 255)->nullable()->after('organization_id');
            $table->text('tujuan')->nullable()->after('judul');
            $table->string('kontak', 255)->nullable()->after('tujuan');
            $table->text('deskripsi')->nullable()->after('kontak');
        });
    }

    public function down(): void
    {
        Schema::table('permintaan_darurat', function (Blueprint $table) {
            $table->dropColumn(['judul', 'tujuan', 'kontak', 'deskripsi']);
        });
    }
};
