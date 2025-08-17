<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    use HasFactory;

    protected $table = 'kehadiran';

    protected $fillable = [
        'id_kegiatan',
        'user_id',
        'status',
    ];

    /**
     * Relasi ke tabel Kegiatan
     */
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'id_kegiatan');
    }

    /**
     * Relasi ke tabel Users (Siswa)
     */
    public function siswa()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke tabel PendaftaranEkskul untuk ambil kelas siswa
     */
    public function pendaftaran()
    {
        return $this->hasOne(PendaftaranEkskul::class, 'user_id', 'user_id');
    }
}
