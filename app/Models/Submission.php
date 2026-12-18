<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $table = 'submissions';

    protected $fillable = [
        'user_id',
        'jenis',
        'tugas_id',
        'kuis_id',
        'file_path',
        'file_name',
        'status',
        'nilai',
        'feedback',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

    public function kuis()
    {
        return $this->belongsTo(Kuis::class, 'kuis_id');
    }

    public function getJudulItemAttribute(): string
    {
        if ($this->jenis === 'Tugas' && $this->tugas) {
            return $this->tugas->judul;
        }
        if ($this->jenis === 'Kuis' && $this->kuis) {
            return $this->kuis->judul;
        }
        return '-';
    }
}
