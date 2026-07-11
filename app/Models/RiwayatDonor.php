<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatDonor extends Model
{
    use HasFactory;

    protected $table = 'riwayat_donor';

    public $timestamps = false;

    protected $fillable = [
        'pendonor_id',
        'lokasi_id',
        'tanggal_donor',
        'volume_ml',
        'nomor_sertifikat',
        'dicatat_oleh',
        'status_validasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_donor' => 'date',
            'volume_ml' => 'integer',
        ];
    }

    public function pendonor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pendonor_id');
    }

    public function lokasiDonor(): BelongsTo
    {
        return $this->belongsTo(LokasiDonor::class, 'lokasi_id');
    }

    public function dicatatOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}
