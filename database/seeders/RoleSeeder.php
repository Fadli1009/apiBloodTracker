<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::insertOrIgnore([
            ['id' => Role::ADMIN_MASTER, 'nama' => 'Admin Master', 'slug' => 'admin_master', 'created_at' => now(), 'updated_at' => now()],
            ['id' => Role::PENGGUNA, 'nama' => 'Pengguna', 'slug' => 'pengguna', 'created_at' => now(), 'updated_at' => now()],
            ['id' => Role::PETUGAS, 'nama' => 'Petugas', 'slug' => 'petugas', 'created_at' => now(), 'updated_at' => now()],
            ['id' => Role::ADMIN_ORGANIZATION, 'nama' => 'Admin Organization', 'slug' => 'admin_organization', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
