<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    public function index()
    {
        $siswaId = Auth::id();

        // Hitung ekskul yang diikuti siswa
        $totalEkskul = DB::table('pendaftaran_ekskul')
            ->where('user_id', $siswaId)
            ->where('status', 'diterima')
            ->count();

        // Hitung total kehadiran
        $totalHadir = DB::table('kehadiran')
            ->where('user_id', $siswaId)
            ->where('status', 'hadir')
            ->count();

        // Ambil kegiatan terdekat yang akan datang
        $kegiatanTerdekat = DB::table('kegiatan')
            ->join('pendaftaran_ekskul', 'kegiatan.id_ekskul', '=', 'pendaftaran_ekskul.id_ekskul')
            ->join('ekskuls', 'kegiatan.id_ekskul', '=', 'ekskuls.id')
            ->where('pendaftaran_ekskul.user_id', $siswaId)
            ->where('pendaftaran_ekskul.status', 'diterima')
            ->where('kegiatan.tanggal_kegiatan', '>=', now())
            ->select('kegiatan.tanggal_kegiatan', 'ekskuls.nama as nama_ekskul')
            ->orderBy('kegiatan.tanggal_kegiatan', 'asc')
            ->first();

        // Ambil daftar ekskul siswa
        $daftarEkskul = DB::table('pendaftaran_ekskul')
            ->join('ekskuls', 'pendaftaran_ekskul.id_ekskul', '=', 'ekskuls.id')
            ->join('users', 'ekskuls.user_id', '=', 'users.id') // guru pembina
            ->select(
                'ekskuls.nama as nama_ekskul',
                'users.name as nama_pembina',
                DB::raw('(SELECT COUNT(*) FROM pendaftaran_ekskul WHERE id_ekskul = ekskuls.id AND status = "diterima") as total_siswa')
            )
            ->where('pendaftaran_ekskul.user_id', $siswaId)
            ->where('pendaftaran_ekskul.status', 'diterima')
            ->get();

        return view('siswa.index', compact(
            'totalEkskul',
            'totalHadir',
            'kegiatanTerdekat',
            'daftarEkskul'
        ));
    }

public function ekskul()
{
    // Ambil semua ekskul beserta pembina dari database
    $ekskulList = DB::table('ekskuls')
        ->join('users', 'ekskuls.user_id', '=', 'users.id') // Join dengan guru pembina
        ->select(
            'ekskuls.id',
            'ekskuls.nama as nama_ekskul',
            'ekskuls.deskripsi',
            'users.name as nama_pembina'
        )
        ->get();

    return view('siswa.ekskul', compact('ekskulList'));
}

public function daftarEkskul(Request $request)
{
    $request->validate([
        'id_ekskul' => 'required|exists:ekskuls,id',
        'nis' => 'required|string|max:20',
        'kelas' => 'required|string|max:50',
    ]);

    DB::table('pendaftaran_ekskul')->insert([
        'user_id' => Auth::id(),
        'id_ekskul' => $request->id_ekskul,
        'nis' => $request->nis,
        'kelas' => $request->kelas,
        'status' => 'menunggu', // default menunggu verifikasi
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->back()->with('success', 'Pendaftaran berhasil dikirim! Menunggu verifikasi pembina.');
}


public function status()
{
    $siswaId = Auth::id();

    // Ambil daftar pendaftaran siswa beserta ekskul dan nama pembina
    $statusPendaftaran = DB::table('pendaftaran_ekskul')
        ->join('ekskuls', 'pendaftaran_ekskul.id_ekskul', '=', 'ekskuls.id')
        ->join('users', 'ekskuls.user_id', '=', 'users.id') // join guru pembina
        ->select(
            'pendaftaran_ekskul.id',
            'ekskuls.nama as nama_ekskul',
            'users.name as nama_pembina',
            'pendaftaran_ekskul.status'
        )
        ->where('pendaftaran_ekskul.user_id', $siswaId)
        ->orderBy('pendaftaran_ekskul.created_at', 'desc')
        ->get();

    return view('siswa.status', compact('statusPendaftaran'));
}


public function kegiatan()
{
    $siswaId = Auth::id();

    // Ambil daftar kegiatan dari ekskul yang diikuti siswa
    $kegiatanList = DB::table('kegiatan')
        ->join('ekskuls', 'kegiatan.id_ekskul', '=', 'ekskuls.id')
        ->join('pendaftaran_ekskul', function ($join) use ($siswaId) {
            $join->on('pendaftaran_ekskul.id_ekskul', '=', 'ekskuls.id')
                ->where('pendaftaran_ekskul.user_id', $siswaId)
                ->where('pendaftaran_ekskul.status', 'diterima'); // hanya ekskul yang sudah diterima
        })
        ->leftJoin('kehadiran', function ($join) use ($siswaId) {
            $join->on('kehadiran.id_kegiatan', '=', 'kegiatan.id')
                ->where('kehadiran.user_id', $siswaId);
        })
        ->select(
            'kegiatan.id',
            'ekskuls.nama as nama_ekskul',
            'kegiatan.judul_kegiatan',
            'kegiatan.tanggal_kegiatan',
            'kegiatan.dokumentasi',
            'kehadiran.status as status_kehadiran'
        )
        ->orderBy('kegiatan.tanggal_kegiatan', 'desc')
        ->get();

    return view('siswa.kegiatan', compact('kegiatanList'));
}


public function kehadiran(Request $request)
{
    $siswaId = Auth::id();

    // Ambil semua ekskul yang diikuti siswa untuk dropdown
    $ekskulList = DB::table('pendaftaran_ekskul')
        ->join('ekskuls', 'pendaftaran_ekskul.id_ekskul', '=', 'ekskuls.id')
        ->where('pendaftaran_ekskul.user_id', $siswaId)
        ->where('pendaftaran_ekskul.status', 'diterima')
        ->select('ekskuls.id', 'ekskuls.nama as nama_ekskul')
        ->get();

    // Ekskul yang dipilih (default: ekskul pertama)
    $selectedEkskul = $request->get('ekskul') ?? ($ekskulList->first()->id ?? null);

    // Ambil riwayat kehadiran untuk ekskul yang dipilih
    $riwayatKehadiran = [];
    $namaEkskul = '';

    if ($selectedEkskul) {
        $riwayatKehadiran = DB::table('kegiatan')
            ->join('kehadiran', function ($join) use ($siswaId) {
                $join->on('kegiatan.id', '=', 'kehadiran.id_kegiatan')
                    ->where('kehadiran.user_id', $siswaId);
            })
            ->where('kegiatan.id_ekskul', $selectedEkskul)
            ->select(
                'kegiatan.judul_kegiatan',
                'kegiatan.tanggal_kegiatan',
                'kehadiran.status as status_kehadiran'
            )
            ->orderBy('kegiatan.tanggal_kegiatan', 'desc')
            ->get();

        $namaEkskul = DB::table('ekskuls')
            ->where('id', $selectedEkskul)
            ->value('nama');
    }

    return view('siswa.kehadiran', compact('ekskulList', 'selectedEkskul', 'riwayatKehadiran', 'namaEkskul'));
}


}
