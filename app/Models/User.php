<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'status',
        'nip_nis',
        'kelas',
        'jurusan',
        'mapel',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function getInitialsAttribute(): string
    {
        if (strtoupper($this->name) === 'ODYANTORO') {
            return 'O';
        }
        $clean = preg_replace('/,.*$/', '', $this->name);
        $parts = preg_split('/\s+/', trim($clean));
        if (count($parts) >= 2) {
            return strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1));
        }
        return strtoupper(mb_substr($clean, 0, 2));
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}
