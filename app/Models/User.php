<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'foto',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * Relasi:
     * 1 User memiliki 1 Siswa
     */
    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'user_id');
    }
}