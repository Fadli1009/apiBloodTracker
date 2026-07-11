<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResponDonor extends Model
{
    use HasFactory;

    protected $table = 'respon_donor';

    public $timestamps = false;

    protected $fillable = [
        'permintaan_id',
        'pendonor_id',
        'status',
    ];

    public function permintaanDarurat(): BelongsTo
    {
        return $this->belongsTo(PermintaanDarurat::class, 'permintaan_id');
    }

    public function pendonor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pendonor_id');
    }
}
