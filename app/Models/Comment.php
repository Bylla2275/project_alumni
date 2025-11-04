<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['statement_id', 'user_id', 'comment'];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function statement()
    {
        return $this->belongsTo(Statement::class);
    }
}
