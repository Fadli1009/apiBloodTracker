<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'jenis',
        'alamat',
        'telepon',
        'email',
        'status',
        'approved_at',
        'approved_by',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function lokasiDonor(): HasMany
    {
        return $this->hasMany(LokasiDonor::class);
    }

    public function stokDarah(): HasMany
    {
        return $this->hasMany(StokDarah::class);
    }

    public function permintaanDarurat(): HasMany
    {
        return $this->hasMany(PermintaanDarurat::class);
    }
}
