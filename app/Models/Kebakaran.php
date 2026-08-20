<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kebakaran extends Model
{
    protected $table = 'kebakaran';

    protected $fillable = [
        'nama_lokasi',
        'status',
        'is_locked',
        'catatan',
    ];

    protected $casts = [
        'is_locked' => 'boolean',
    ];
}
