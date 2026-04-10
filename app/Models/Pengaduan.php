<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    // 🔴 WAJIB: sesuaikan dengan NAMA TABEL di database
    protected $table = 'pengaduans';

    protected $fillable = [
        'user_id',
        'judul',
        'kategori',
        'lokasi',
        'deskripsi',
        'foto',
        'status',
        'tanggapan_admin'
    ];

    // relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
