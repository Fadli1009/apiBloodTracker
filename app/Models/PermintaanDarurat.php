<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermintaanDarurat extends Model
{
    use HasFactory;

    protected $table = 'permintaan_darurat';

    protected $fillable = [
        'organization_id',
        'dibuat_oleh',
        'golongan_darah',
        'lokasi_id',
        'jumlah_dibutuhkan',
        'batas_waktu',
        'status',
        'judul',
        'tujuan',
        'kontak',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'batas_waktu' => 'datetime',
            'jumlah_dibutuhkan' => 'integer',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function dibuatOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function golonganDarah(): BelongsTo
    {
        return $this->belongsTo(GolonganDarah::class, 'golongan_darah', 'kode');
    }

    public function lokasiDonor(): BelongsTo
    {
        return $this->belongsTo(LokasiDonor::class, 'lokasi_id');
    }

    public function responDonor(): HasMany
    {
        return $this->hasMany(ResponDonor::class, 'permintaan_id');
    }
}
