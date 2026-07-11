<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StokDarah extends Model
{
    use HasFactory;

    protected $table = 'stok_darah';

    protected $fillable = [
        'golongan_darah_kode',
        'lokasi_id',
        'jumlah',
    ];

    public function golonganDarah(): BelongsTo
    {
        return $this->belongsTo(GolonganDarah::class, 'golongan_darah_kode', 'kode');
    }

    public function lokasiDonor(): BelongsTo
    {
        return $this->belongsTo(LokasiDonor::class, 'lokasi_id');
    }
}
