<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Ekskul;
use App\Models\PendaftaranEkskul;
use App\Models\Kegiatan;
use App\Models\Kehadiran;

class GuruController extends Controller
{
    public function index()
    {
        // Ambil ID guru yang login
        $guruId = Auth::id();

        // Hitung jumlah ekskul yang dibina oleh guru
        $totalEkskul = Ekskul::where('user_id', $guruId)->count();

        // Hitung total siswa yang mendaftar ke ekskul yang dibina
        $totalSiswa = PendaftaranEkskul::whereHas('ekskul', function ($query) use ($guruId) {
            $query->where('user_id', $guruId);
        })->count();

        // Hitung jumlah kegiatan minggu ini
        $kegiatanMingguIni = Kegiatan::whereHas('ekskul', function ($query) use ($guruId) {
            $query->where('user_id', $guruId);
        })->whereBetween('tanggal_kegiatan', [
            now()->startOfWeek(), now()->endOfWeek()
        ])->count();

        // Ambil daftar ekskul yang dibina dan hitung total siswa per ekskul
        $daftarEkskul = Ekskul::withCount('pendaftar')
            ->where('user_id', $guruId)
            ->get();

        return view('guru.index', compact(
            'totalEkskul',
            'totalSiswa',
            'kegiatanMingguIni',
            'daftarEkskul'
        ));
    }

    public function pendaftaran()
    {
        $guruId = Auth::id();

        // Ambil daftar pendaftaran siswa untuk ekskul yang dibina guru
        $pendaftaran = PendaftaranEkskul::with(['siswa', 'ekskul'])
            ->whereHas('ekskul', function ($query) use ($guruId) {
                $query->where('user_id', $guruId);
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('guru.pendaftaran', compact('pendaftaran'));
    }

    public function kegiatan()
    {
        $guruId = Auth::id();

        // Ambil semua ekskul yang dibina guru
        $ekskuls = Ekskul::where('user_id', $guruId)->get();

        // Ambil semua kegiatan untuk ekskul yang dibina guru
        $kegiatan = Kegiatan::with('ekskul')
            ->whereHas('ekskul', function ($query) use ($guruId) {
                $query->where('user_id', $guruId);
            })
            ->orderBy('tanggal_kegiatan', 'desc')
            ->get();

        return view('guru.kegiatan', compact('ekskuls', 'kegiatan'));
    }

    public function storeKegiatan(Request $request)
    {
        $request->validate([
            'id_ekskul' => 'required|exists:ekskuls,id',
            'judul_kegiatan' => 'required|string|max:255',
            'tanggal_kegiatan' => 'required|date',
            'dokumentasi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $fileName = null;

        // Simpan file dokumentasi jika ada
        if ($request->hasFile('dokumentasi')) {
            $file = $request->file('dokumentasi');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/dokumentasi', $fileName);
        }

        Kegiatan::create([
            'id_ekskul' => $request->id_ekskul,
            'judul_kegiatan' => $request->judul_kegiatan,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
            'dokumentasi' => $fileName,
        ]);

        return redirect()->back()->with('success', 'Kegiatan berhasil ditambahkan!');
    }

public function absensi(Request $request)
{
    $guruId = Auth::id();

    // Ambil semua kegiatan dari ekskul yang dibina guru
    $kegiatanList = DB::table('kegiatan')
        ->join('ekskuls', 'kegiatan.id_ekskul', '=', 'ekskuls.id')
        ->where('ekskuls.user_id', $guruId)
        ->orderBy('kegiatan.tanggal_kegiatan', 'desc')
        ->select('kegiatan.*', 'ekskuls.nama as nama_ekskul')
        ->get();

    // Ambil daftar siswa (jika ada kegiatan dipilih)
    $siswaList = [];
    if ($request->has('id_kegiatan') && $request->id_kegiatan) {
        $kegiatan = DB::table('kegiatan')->where('id', $request->id_kegiatan)->first();
        if ($kegiatan) {
            $siswaList = DB::table('pendaftaran_ekskul')
                ->join('users', 'pendaftaran_ekskul.user_id', '=', 'users.id')
                ->where('pendaftaran_ekskul.id_ekskul', $kegiatan->id_ekskul)
                ->where('pendaftaran_ekskul.status', 'diterima')
                ->select('users.id as user_id', 'users.name', 'pendaftaran_ekskul.kelas')
                ->get();
        }
    }

    // Ambil riwayat absensi
    $riwayatAbsensi = DB::table('kegiatan')
        ->join('ekskuls', 'kegiatan.id_ekskul', '=', 'ekskuls.id')
        ->leftJoin('kehadiran', 'kegiatan.id', '=', 'kehadiran.id_kegiatan')
        ->where('ekskuls.user_id', $guruId)
        ->select(
            'kegiatan.id',
            'ekskuls.nama as nama_ekskul',
            'kegiatan.judul_kegiatan',
            'kegiatan.tanggal_kegiatan',
            DB::raw('SUM(CASE WHEN kehadiran.status = "hadir" THEN 1 ELSE 0 END) as total_hadir'),
            DB::raw('SUM(CASE WHEN kehadiran.status = "izin" THEN 1 ELSE 0 END) as total_izin'),
            DB::raw('SUM(CASE WHEN kehadiran.status = "alpa" THEN 1 ELSE 0 END) as total_alpa')
        )
        ->groupBy('kegiatan.id', 'ekskuls.nama', 'kegiatan.judul_kegiatan', 'kegiatan.tanggal_kegiatan')
        ->orderBy('kegiatan.tanggal_kegiatan', 'desc')
        ->get();

    return view('guru.absensi', compact('kegiatanList', 'siswaList', 'riwayatAbsensi'));
}



    public function storeAbsensi(Request $request)
    {
        $request->validate([
            'id_kegiatan' => 'required|exists:kegiatan,id',
            'kehadiran' => 'required|array',
        ]);

        foreach ($request->kehadiran as $userId => $status) {
            Kehadiran::updateOrCreate(
                ['id_kegiatan' => $request->id_kegiatan, 'user_id' => $userId],
                ['status' => $status]
            );
        }

        return redirect()->back()->with('success', 'Absensi berhasil disimpan.');
    }

    public function laporan()
{
    $guruId = Auth::id();

    // Ambil semua laporan kegiatan dari ekskul yang dibina guru
    $laporan = DB::table('kegiatan')
        ->join('ekskuls', 'kegiatan.id_ekskul', '=', 'ekskuls.id')
        ->leftJoin('kehadiran', 'kegiatan.id', '=', 'kehadiran.id_kegiatan')
        ->select(
            'kegiatan.id',
            'ekskuls.nama as nama_ekskul',
            'kegiatan.judul_kegiatan',
            'kegiatan.tanggal_kegiatan',
            'kegiatan.dokumentasi',
            DB::raw('COUNT(kehadiran.id) as total_terdaftar'),
            DB::raw('SUM(CASE WHEN kehadiran.status = "hadir" THEN 1 ELSE 0 END) as total_hadir'),
            DB::raw('SUM(CASE WHEN kehadiran.status = "izin" THEN 1 ELSE 0 END) as total_izin'),
            DB::raw('SUM(CASE WHEN kehadiran.status = "alpa" THEN 1 ELSE 0 END) as total_alpa')
        )
        ->where('ekskuls.user_id', $guruId)
        ->groupBy(
            'kegiatan.id',
            'ekskuls.nama',
            'kegiatan.judul_kegiatan',
            'kegiatan.tanggal_kegiatan',
            'kegiatan.dokumentasi'
        )
        ->orderBy('kegiatan.tanggal_kegiatan', 'desc')
        ->get();

    return view('guru.laporan', compact('laporan'));
}

    public function terimaPendaftaran($id)
    {
        $pendaftaran = PendaftaranEkskul::findOrFail($id);
        $pendaftaran->status = 'diterima';
        $pendaftaran->save();

        return back()->with('success', 'Pendaftaran siswa berhasil diterima.');
    }

    public function tolakPendaftaran($id)
    {
        $pendaftaran = PendaftaranEkskul::findOrFail($id);
        $pendaftaran->status = 'ditolak';
        $pendaftaran->save();

        return back()->with('success', 'Pendaftaran siswa berhasil ditolak.');
    }
}
