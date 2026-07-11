<?php

namespace Database\Seeders;

use App\Models\GolonganDarah;
use Illuminate\Database\Seeder;

class GolonganDarahSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => 'A+', 'nama' => 'A Positif', 'deskripsi' => 'Golongan darah A dengan rhesus positif'],
            ['kode' => 'A-', 'nama' => 'A Negatif', 'deskripsi' => 'Golongan darah A dengan rhesus negatif'],
            ['kode' => 'B+', 'nama' => 'B Positif', 'deskripsi' => 'Golongan darah B dengan rhesus positif'],
            ['kode' => 'B-', 'nama' => 'B Negatif', 'deskripsi' => 'Golongan darah B dengan rhesus negatif'],
            ['kode' => 'AB+', 'nama' => 'AB Positif', 'deskripsi' => 'Golongan darah AB dengan rhesus positif'],
            ['kode' => 'AB-', 'nama' => 'AB Negatif', 'deskripsi' => 'Golongan darah AB dengan rhesus negatif'],
            ['kode' => 'O+', 'nama' => 'O Positif', 'deskripsi' => 'Golongan darah O dengan rhesus positif'],
            ['kode' => 'O-', 'nama' => 'O Negatif', 'deskripsi' => 'Golongan darah O dengan rhesus negatif'],
        ];

        foreach ($data as $item) {
            GolonganDarah::create($item);
        }
    }
}
