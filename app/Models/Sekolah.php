<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    protected $table = 'sekolahs';

    protected $fillable = [
        'nama_sekolah',
        'npsn',
        'alamat',
        'telepon',
        'email',
        'kepala_sekolah',
        'motto',
        'akreditasi',
        'kompetensi_keahlian',
        'naungan',
        'tahun_ajaran',
        'notifikasi_email',
        'notifikasi_sistem',
        'mode_pemeliharaan',
    ];

    protected function casts(): array
    {
        return [
            'notifikasi_email' => 'boolean',
            'notifikasi_sistem' => 'boolean',
            'mode_pemeliharaan' => 'boolean',
        ];
    }
}
