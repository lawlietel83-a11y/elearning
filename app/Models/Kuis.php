<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuis extends Model
{
    protected $table = 'kuis';

    protected $fillable = [
        'judul',
        'mapel',
        'kelas',
        'deskripsi',
        'deadline',
        'durasi_menit',
        'guru_id',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function soals()
    {
        return $this->hasMany(KuisSoal::class, 'kuis_id')->orderBy('nomor');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class, 'kuis_id');
    }
}
