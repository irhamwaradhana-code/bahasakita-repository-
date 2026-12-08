<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'tingkat_kelas',
        'deskripsi',
        'gambar_cover',
        'status',
        'nilai',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getCoverUrlAttribute(): ?string
    {
        if ($this->gambar_cover) {
            $publicFile = public_path('storage/' . $this->gambar_cover);
            $storageFile = storage_path('app/public/' . $this->gambar_cover);

            if (file_exists($publicFile)) {
                return asset('storage/' . $this->gambar_cover) . '?v=' . filemtime($publicFile);
            }

            if (file_exists($storageFile)) {
                @copy($storageFile, $publicFile);
                return asset('storage/' . $this->gambar_cover) . '?v=' . filemtime($storageFile);
            }
        }
        return null;
    }
}
