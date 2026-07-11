<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ValidasiLog extends Model
{
    use HasFactory;

    protected $table = 'validasi_log';

    public $timestamps = false;

    protected $fillable = [
        'entitas',
        'entitas_id',
        'aksi',
        'catatan',
        'divalidasi_oleh',
    ];

    public function divalidasiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'divalidasi_oleh');
    }
}
