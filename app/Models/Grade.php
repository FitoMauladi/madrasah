<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = [
        'student_id',
        'student_name',
        'class_name',
        'tahun_ajaran',
        'bidang_studi',
        'hafalan_surat',
        'rekap',
    ];

    protected $casts = [
    'bidang_studi' => 'array',
    'hafalan_surat' => 'array',
    'rekap' => 'array',
];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
