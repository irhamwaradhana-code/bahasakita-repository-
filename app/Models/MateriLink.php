<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriLink extends Model
{
    protected $fillable = [
        'kelas',
        'bab',
        'judul_bab',
        'google_form_url',
        'deskripsi_tugas',
    ];
}
