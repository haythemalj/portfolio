<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = ['email', 'name', 'source', 'consented_at', 'downloads'];

    protected $casts = [
        'consented_at' => 'datetime',
        'downloads' => 'integer',
    ];
}
