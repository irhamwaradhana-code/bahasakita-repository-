<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'exam_session_id',
        'user_id',
        'total_skor',
        'status',
        'keterangan',
        'logged_at',
    ];

    protected $casts = [
        'logged_at' => 'datetime',
        'total_skor' => 'decimal:2',
    ];
}
