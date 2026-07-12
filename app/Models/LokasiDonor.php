<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LokasiDonor extends Model
{
    use HasFactory;

    protected $table = 'lokasi_donor';

    protected $fillable = [
        'organization_id',
        'nama',
        'alamat',
        'kota',
        'latitude',
        'longitude',
        'telepon',
        'jam_operasional',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function permintaanDarurat(): HasMany
    {
        return $this->hasMany(PermintaanDarurat::class, 'lokasi_id');
    }

    public function riwayatDonor(): HasMany
    {
        return $this->hasMany(RiwayatDonor::class, 'lokasi_id');
    }

    public function stokDarah(): HasMany
    {
        return $this->hasMany(StokDarah::class, 'lokasi_id');
    }
}
