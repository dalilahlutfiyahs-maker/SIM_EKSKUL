<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftaranEkskul extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran_ekskul'; // pastikan nama tabel benar

    protected $fillable = [
        'user_id',
        'id_ekskul',
        'nis',
        'kelas',
        'status', // menunggu, diterima, ditolak
    ];

    // Relasi ke User (Siswa)
    public function siswa()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Ekskul
    public function ekskul()
    {
        return $this->belongsTo(Ekskul::class, 'id_ekskul');
    }
}
