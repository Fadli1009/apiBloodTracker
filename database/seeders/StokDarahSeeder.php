<?php

namespace Database\Seeders;

use App\Models\GolonganDarah;
use App\Models\LokasiDonor;
use App\Models\StokDarah;
use Illuminate\Database\Seeder;

class StokDarahSeeder extends Seeder
{
    public function run(): void
    {
        $golonganDarah = GolonganDarah::pluck('kode');
        $lokasiIds = LokasiDonor::pluck('id');

        foreach ($lokasiIds as $lokasiId) {
            foreach ($golonganDarah as $kode) {
                StokDarah::create([
                    'golongan_darah_kode' => $kode,
                    'lokasi_id' => $lokasiId,
                    'jumlah' => rand(5, 50),
                ]);
            }
        }
    }
}
