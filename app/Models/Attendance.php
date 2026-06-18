<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'tanggal',
        'class_name',
        'hadir',
        'izin',
        'sakit',
        'alpa',
        'pct',
        'detail',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'detail' => 'array',
    ];
}
