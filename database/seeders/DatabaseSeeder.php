<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([RoleSeeder::class]);

        $users = [
            ['name' => 'Pengguna Biasa', 'email' => 'user@test.com', 'role_id' => Role::PENGGUNA],
            ['name' => 'Admin Master', 'email' => 'admin@test.com', 'role_id' => Role::ADMIN_MASTER],
            ['name' => 'Petugas', 'email' => 'petugas@test.com', 'role_id' => Role::PETUGAS],
            ['name' => 'Admin Organization', 'email' => 'admin_org@test.com', 'role_id' => Role::ADMIN_ORGANIZATION],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'role_id' => $user['role_id'],
                    'password' => Hash::make('password'),
                    'remember_token' => Str::random(10),
                ],
            );
        }

        $this->call([
            GolonganDarahSeeder::class,
            LokasiDonorSeeder::class,
            StokDarahSeeder::class,
        ]);
    }
}
