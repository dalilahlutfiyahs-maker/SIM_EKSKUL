<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanKegiatan extends Model
{
    use HasFactory;

    protected $table = 'laporan_kegiatan';

    protected $fillable = [
        'id_ekskul',
        'id_kegiatan',
        'user_id',
        'status', // hadir, izin, alpa
        'dokumentasi',
    ];

    // Relasi ke Ekskul
    public function ekskul()
    {
        return $this->belongsTo(Ekskul::class, 'id_ekskul');
    }

    // Relasi ke Kegiatan
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'id_kegiatan');
    }

    // Relasi ke User (Siswa)
    public function siswa()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
