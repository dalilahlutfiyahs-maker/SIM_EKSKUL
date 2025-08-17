<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

    protected $fillable = [
        'id_ekskul',
        'judul_kegiatan',
        'tanggal_kegiatan',
        'dokumentasi',
    ];

    // Relasi ke Ekskul
    public function ekskul()
    {
        return $this->belongsTo(Ekskul::class, 'id_ekskul');
    }

    // Relasi ke LaporanKegiatan
    public function laporan()
    {
        return $this->hasMany(LaporanKegiatan::class, 'id_kegiatan');
    }
}
