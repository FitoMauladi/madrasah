<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['kode' => 'QRI', 'name' => "Alqur'an / Iqro",          'kelompok' => 'Agama'],
            ['kode' => 'TJW', 'name' => 'Tajwid',                    'kelompok' => 'Agama'],
            ['kode' => 'FQH', 'name' => 'Fiqih',                     'kelompok' => 'Agama'],
            ['kode' => 'TAU', 'name' => 'Tauhid',                    'kelompok' => 'Agama'],
            ['kode' => 'AKH', 'name' => 'Aqidah Akhlak',             'kelompok' => 'Agama'],
            ['kode' => 'TAR', 'name' => 'Tarikh Islam / Sejarah',    'kelompok' => 'Agama'],
            ['kode' => 'HSB', 'name' => 'Hisab',                     'kelompok' => 'Umum'],
            ['kode' => 'HFS', 'name' => 'Hafalan Surat Pendek',      'kelompok' => 'Agama'],
            ['kode' => 'HDT', 'name' => "Hadits / Menulis",          'kelompok' => 'Agama'],
            ['kode' => 'BAR', 'name' => 'Bahasa Arab',               'kelompok' => 'Bahasa'],
            ['kode' => 'GMB', 'name' => 'Gambar',                    'kelompok' => 'Umum'],
            ['kode' => 'HDO', 'name' => "Hafalan Do'a",              'kelompok' => 'Agama'],
            ['kode' => 'IML', 'name' => 'Imla',                      'kelompok' => 'Bahasa'],
            ['kode' => 'KHT', 'name' => 'Khot',                      'kelompok' => 'Umum'],
            ['kode' => 'BRH', 'name' => 'Berhitung',                 'kelompok' => 'Umum'],
            ['kode' => 'KRT', 'name' => 'Kreatif',                   'kelompok' => 'Umum'],
        ];

        foreach ($subjects as $subject) {
            Subject::firstOrCreate(['kode' => $subject['kode']], $subject);
        }
    }
}
