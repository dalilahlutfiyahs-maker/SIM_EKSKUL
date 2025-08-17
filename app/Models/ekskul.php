<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ekskul extends Model
{
    use HasFactory;

    protected $table = 'ekskuls';

    protected $fillable = [
        'nama',
        'deskripsi',
        'jadwal',
        'user_id', // pembina ekskul
    ];

    // Relasi ke User (Pembina Ekskul)
    public function pembina()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Kegiatan
    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class, 'id_ekskul');
    }

    // Relasi ke PendaftaranEkskul
    public function pendaftar()
    {
        return $this->hasMany(PendaftaranEkskul::class, 'id_ekskul');
    }
}
