<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropForeign(['id_user']);
            $table->renameColumn('id_user', 'user_id');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();

            $table->string('jenis', 100)->nullable()->after('nama');
            $table->string('status', 50)->default('pending')->after('alamat');
            $table->timestamp('approved_at')->nullable()->after('status');
            $table->foreignId('approved_by')->nullable()->after('approved_at')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropColumn(['jenis', 'status', 'approved_at', 'approved_by']);

            $table->dropForeign(['user_id']);
            $table->renameColumn('user_id', 'id_user');
            $table->foreign('id_user')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
