<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Aspirasi;

class Siswa extends Model
{
    use HasFactory;

    /**
     * Nama tabel (opsional, hanya jika bukan plural default)
     */
    protected $table = 'siswas';

    /**
     * Kolom yang bisa diisi (mass assignment)
     */
    protected $fillable = [
        'user_id',
        'nis',
        'kelas',
    ];

    /**
     * Relasi: 1 Siswa milik 1 User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi: 1 Siswa memiliki banyak Aspirasi
     */
    public function aspirasi()
    {
        return $this->hasMany(Aspirasi::class, 'siswa_id');
    }
}