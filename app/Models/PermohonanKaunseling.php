<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermohonanKaunseling extends Model
{
    use HasFactory;

    protected $table = 'permohonan_kaunselings';

    protected $fillable = [
        'user_id',
        'nama_pelajar',
        'tajuk',
        'perkara',
        'status',
    ];
}

