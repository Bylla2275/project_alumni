<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanKaunseling extends Model
{
    protected $table = 'bahan_kaunseling'; // Sesuaikan jika nama jadual berbeza

    protected $fillable = [
        'title',
        'description',
        'file_path',
        'uploaded_by',
    ];

    public function uploader()
    {
        return $this->belongsTo(\App\Models\User::class, 'uploaded_by');
    }
}
