<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'deskripsi',
        'tingkat_kelas',
        'semester',
        'durasi_menit',
        'is_active',
        'kkm',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'durasi_menit' => 'integer',
        'semester' => 'integer',
        'kkm' => 'integer',
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'exam_id')->orderBy('nomor_urut');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(ExamSession::class, 'exam_id');
    }
}
