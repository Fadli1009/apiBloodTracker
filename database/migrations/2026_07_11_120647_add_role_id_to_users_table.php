<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('role');
        });

        DB::statement('
            UPDATE users SET role_id = (
                CASE role
                    WHEN \'admin_master\' THEN 1
                    WHEN \'pengguna\' THEN 2
                    WHEN \'petugas\' THEN 3
                    WHEN \'admin_organization\' THEN 4
                    ELSE 2
                END
            )
        ');

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('role_id')->references('id')->on('roles')->cascadeOnDelete();
            $table->dropColumn('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->nullable()->default('pengguna');
        });

        DB::statement('
            UPDATE users SET role = (
                SELECT slug FROM roles WHERE roles.id = users.role_id
            )
        ');

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
    }
};
