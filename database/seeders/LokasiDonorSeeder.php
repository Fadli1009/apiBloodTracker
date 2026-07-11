<?php

namespace Database\Seeders;

use App\Models\LokasiDonor;
use Illuminate\Database\Seeder;

class LokasiDonorSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'PMI Pusat Jakarta',
                'alamat' => 'Jalan Gatot Subroto No. 10',
                'kota' => 'Jakarta',
                'latitude' => -6.21462,
                'longitude' => 106.84513,
                'telepon' => '021-12345678',
                'jam_operasional' => '08:00 - 20:00',
            ],
            [
                'nama' => 'RSUD Dr. Soetomo',
                'alamat' => 'Jalan Prof. Dr. Moestopo No. 6',
                'kota' => 'Surabaya',
                'latitude' => -7.27065,
                'longitude' => 112.74688,
                'telepon' => '031-12345678',
                'jam_operasional' => '08:00 - 18:00',
            ],
            [
                'nama' => 'RS Hasan Sadikin',
                'alamat' => 'Jalan Pasteur No. 38',
                'kota' => 'Bandung',
                'latitude' => -6.90389,
                'longitude' => 107.61869,
                'telepon' => '022-12345678',
                'jam_operasional' => '08:00 - 18:00',
            ],
        ];

        foreach ($data as $item) {
            LokasiDonor::create($item);
        }
    }
}
