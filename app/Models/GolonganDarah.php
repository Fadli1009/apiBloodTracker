<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GolonganDarah extends Model
{
    use HasFactory;

    protected $table = 'golongan_darah';

    protected $primaryKey = 'kode';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
    ];

    public function permintaanDarurat(): HasMany
    {
        return $this->hasMany(PermintaanDarurat::class, 'golongan_darah', 'kode');
    }

    public function stokDarah(): HasMany
    {
        return $this->hasMany(StokDarah::class, 'golongan_darah_kode', 'kode');
    }
}
