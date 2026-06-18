<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'judul',
        'isi',
        'tgl',
        'target',
    ];

    protected $casts = [
        'tgl' => 'date',
    ];
}
