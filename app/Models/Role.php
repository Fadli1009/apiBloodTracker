<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $table = 'roles';
    public const ADMIN_MASTER = 1;
    public const PENGGUNA = 2;
    public const PETUGAS = 3;
    public const ADMIN_ORGANIZATION = 4;

    protected $fillable = [
        'nama',
        'slug',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
