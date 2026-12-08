<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rombel extends Model
{
    protected $fillable = [
        'nama_rombel',
        'tingkat_kelas',
        'jurusan',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'rombel_id');
    }
}
