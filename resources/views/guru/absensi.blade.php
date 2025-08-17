@extends('layouts.guru')

@push('styles')
<style>
    /* Reset default warna Bootstrap di table head */
    .table thead,
    .table thead.table-dark,
    .table thead.table-light,
    .table thead.table-secondary {
        background: none !important;
    }

    /* Header tabel dengan gradient */
    .table thead tr th {
        background: linear-gradient(to right, #6366f1, #4f46e5) !important;
        color: white !important;
        text-align: center;
        vertical-align: middle;
        font-weight: 600;
        border: none;
    }

    /* Style tambahan tabel */
    .table-bordered > :not(caption) > * > * {
        border-color: #e2e8f0;
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: #f9fafb;
    }

    .table-striped tbody tr:hover {
        background-color: #eef2ff;
    }

    .badge {
        padding: 6px 12px;
        font-size: 0.9rem;
        font-weight: 600;
        border-radius: 12px;
    }

    .modal-header {
        background: linear-gradient(to right, #6366f1, #4f46e5);
        color: white;
    }

    .modal-title {
        font-weight: 600;
    }

    .btn-close {
        filter: invert(1);
    }
</style>
@endpush

@section('content')
    <h4>Input Absensi Siswa</h4>
    <p>Silakan pilih kegiatan untuk mengisi kehadiran siswa.</p>

    {{-- FORM PILIH KEGIATAN --}}
    <form method="GET" action="{{ route('guru.absensi') }}" class="mb-4">
        <div class="row">
            <div class="col-md-6">
                <label for="id_kegiatan" class="form-label">Pilih Kegiatan</label>
                <select name="id_kegiatan" id="id_kegiatan" class="form-select" onchange="this.form.submit()" required>
                    <option value="">-- Pilih Kegiatan --</option>
                    @foreach($kegiatanList as $kegiatan)
                        <option value="{{ $kegiatan->id }}" {{ request('id_kegiatan') == $kegiatan->id ? 'selected' : '' }}>
                            {{ $kegiatan->nama_ekskul }} - {{ $kegiatan->judul_kegiatan }} ({{ \Carbon\Carbon::parse($kegiatan->tanggal_kegiatan)->format('d M Y') }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>

    {{-- FORM INPUT ABSENSI --}}
    @if(request('id_kegiatan') && isset($siswaList) && count($siswaList) > 0)
        <form action="{{ route('guru.absensi.store') }}" method="POST" class="mb-5">
            @csrf
            <input type="hidden" name="id_kegiatan" value="{{ request('id_kegiatan') }}">
            <h5 class="mt-4">Daftar Kehadiran</h5>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($siswaList as $key => $siswa)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $siswa->name }}</td>
                            <td>{{ $siswa->kelas }}</td>
                            <td>
                                <select name="kehadiran[{{ $siswa->user_id }}]" class="form-select" required>
                                    <option value="hadir">Hadir</option>
                                    <option value="izin">Izin</option>
                                    <option value="alpa">Alpa</option>
                                </select>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <button type="submit" class="btn btn-primary">Simpan Absensi</button>
        </form>
    @elseif(request('id_kegiatan'))
        <div class="alert alert-warning">
            Tidak ada siswa yang terdaftar pada kegiatan ini.
        </div>
    @endif

    <hr>

    {{-- RIWAYAT ABSENSI --}}
    <h5>Riwayat Absensi Kegiatan</h5>
    <table class="table table-bordered">
        <thead class="table-secondary">
            <tr>
                <th>Kegiatan</th>
                <th>Tanggal</th>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Alpa</th>
                <th>Detail</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayatAbsensi as $item)
            <tr>
                <td>{{ $item->nama_ekskul }} - {{ $item->judul_kegiatan }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d M Y') }}</td>
                <td><span class="badge bg-success">{{ $item->total_hadir }}</span></td>
                <td><span class="badge bg-warning text-dark">{{ $item->total_izin }}</span></td>
                <td><span class="badge bg-danger">{{ $item->total_alpa }}</span></td>
                <td>
                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalDetailAbsensi{{ $item->id }}">
                        Lihat
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted">Belum ada data absensi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- MODALS DETAIL ABSENSI --}}
    @foreach($riwayatAbsensi as $item)
    <div class="modal fade" id="modalDetailAbsensi{{ $item->id }}" tabindex="-1" aria-labelledby="modalDetailAbsensiLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetailAbsensiLabel{{ $item->id }}">
                        Detail Kehadiran - {{ $item->nama_ekskul }} ({{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d M Y') }})
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>NIS</th>
                                <th>Kelas</th>
                                <th>Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $detail = \DB::table('kehadiran')
                                    ->join('users', 'kehadiran.user_id', '=', 'users.id')
                                    ->join('kegiatan', 'kehadiran.id_kegiatan', '=', 'kegiatan.id')
                                    ->join('pendaftaran_ekskul', function ($join) {
                                        $join->on('pendaftaran_ekskul.user_id', '=', 'users.id')
                                             ->on('pendaftaran_ekskul.id_ekskul', '=', 'kegiatan.id_ekskul');
                                    })
                                    ->where('kehadiran.id_kegiatan', $item->id)
                                    ->select('users.name', 'pendaftaran_ekskul.nis', 'pendaftaran_ekskul.kelas', 'kehadiran.status')
                                    ->get();
                            @endphp
                            @foreach($detail as $index => $row)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $row->name }}</td>
                                    <td>{{ $row->nis }}</td>
                                    <td>{{ $row->kelas }}</td>
                                    <td>
                                        @if($row->status == 'hadir')
                                            <span class="badge bg-success">Hadir</span>
                                        @elseif($row->status == 'izin')
                                            <span class="badge bg-warning text-dark">Izin</span>
                                        @else
                                            <span class="badge bg-danger">Alpa</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endforeach
@endsection
