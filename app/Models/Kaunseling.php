<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kaunseling extends Model
{
    protected $table = 'kaunseling';
    public $timestamps = false; // jika tiada created_at/updated_at
    protected $fillable = ['user_id', 'nama_pelajar', 'tajuk', 'status', 'butiran', 'perkara']; // tambah field lain ikut DB
}
