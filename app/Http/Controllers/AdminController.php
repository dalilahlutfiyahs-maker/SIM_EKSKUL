<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ekskul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Dashboard Admin
     */
 public function index()
{
    // Hitung total ekskul, guru, siswa
    $totalEkskul = DB::table('ekskuls')->count();
    $totalGuru = DB::table('users')->where('role', 'guru')->count();
    $totalSiswa = DB::table('users')->where('role', 'siswa')->count();

    // Join ekskul dengan user (pembina) dan hitung total siswa
    $daftarEkskul = DB::table('ekskuls')
        ->leftJoin('users', 'ekskuls.user_id', '=', 'users.id') // left join supaya ekskul tanpa pembina tetap muncul
        ->leftJoin('pendaftaran_ekskul', 'ekskuls.id', '=', 'pendaftaran_ekskul.id_ekskul') // left join supaya ekskul tanpa siswa tetap muncul
        ->select(
            'ekskuls.id',
            'ekskuls.nama as nama_ekskul',
            'users.name as nama_pembina',
            DB::raw('COUNT(pendaftaran_ekskul.id) as total_siswa')
        )
        ->groupBy('ekskuls.id', 'ekskuls.nama', 'users.name')
        ->get();

    return view('admin.index', compact('totalEkskul', 'totalGuru', 'totalSiswa', 'daftarEkskul'));
}


    /**
     * Halaman Ekskul
     */
    public function ekskul()
    {
        $ekskuls = Ekskul::with('pembina')->get(); // join user (pembina)
        $pembinas = User::where('role', 'guru')->get();
        return view('admin.ekskul', compact('ekskuls', 'pembinas'));
    }

    /**
     * Simpan Ekskul Baru
     */
    public function storeEkskul(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'jadwal' => 'required|string',
            'user_id' => 'required|exists:users,id',
        ]);

        Ekskul::create($request->all());

        return redirect()->back()->with('success', 'Ekskul berhasil ditambahkan.');
    }

    /**
     * Update Ekskul
     */
    public function updateEkskul(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'jadwal' => 'required|string',
            'user_id' => 'required|exists:users,id',
        ]);

        $ekskul = Ekskul::findOrFail($id);
        $ekskul->update($request->all());

        return redirect()->back()->with('success', 'Ekskul berhasil diperbarui.');
    }

    /**
     * Hapus Ekskul
     */
    public function destroyEkskul($id)
    {
        $ekskul = Ekskul::findOrFail($id);
        $ekskul->delete();

        return redirect()->back()->with('success', 'Ekskul berhasil dihapus.');
    }

    /**
     * Halaman Manajemen User
     */
    public function user()
    {
        $users = User::all();
        return view('admin.user', compact('users'));
    }

    /**
     * Simpan User Baru
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,guru,siswa',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->back()->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Update User
     */
    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,guru,siswa',
        ]);

        $user = User::findOrFail($id);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        // Jika admin ingin mengganti password
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:6|confirmed',
            ]);
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Hapus User
     */
    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }

    /**
     * Halaman Laporan
     */
public function laporan()
{
    $laporan = DB::table('kegiatan')
        ->join('ekskuls', 'kegiatan.id_ekskul', '=', 'ekskuls.id')
        ->leftJoin('kehadiran', 'kegiatan.id', '=', 'kehadiran.id_kegiatan')
        ->select(
            'kegiatan.id',
            'ekskuls.nama as nama_ekskul',
            'kegiatan.judul_kegiatan',
            'kegiatan.tanggal_kegiatan',
            'kegiatan.dokumentasi',
            DB::raw('COUNT(kehadiran.user_id) as total_terdaftar'),
            DB::raw('SUM(CASE WHEN kehadiran.status = "hadir" THEN 1 ELSE 0 END) as total_hadir'),
            DB::raw('SUM(CASE WHEN kehadiran.status = "izin" THEN 1 ELSE 0 END) as total_izin'),
            DB::raw('SUM(CASE WHEN kehadiran.status = "alpa" THEN 1 ELSE 0 END) as total_alpa')
        )
        ->groupBy(
            'kegiatan.id',
            'ekskuls.nama',
            'kegiatan.judul_kegiatan',
            'kegiatan.tanggal_kegiatan',
            'kegiatan.dokumentasi'
        )
        ->orderBy('kegiatan.tanggal_kegiatan', 'desc')
        ->get();

    return view('admin.laporan', compact('laporan'));
}



}
