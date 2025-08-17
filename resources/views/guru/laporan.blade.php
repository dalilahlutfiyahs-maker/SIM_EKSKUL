@extends('layouts.guru')

@push('styles')
<style>
    .page-title {
        background: linear-gradient(90deg, #4f46e5, #6366f1);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }

    .table-wrapper {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
    }

    .table th {
        background-color: #4f46e5;
        color: white;
        text-align: center;
    }

    .badge-hadir { background-color: #198754; }
    .badge-izin  { background-color: #ffc107; color: black; }
    .badge-alpa  { background-color: #dc3545; }

    .note-box {
        background: #f8f9fa;
        border-left: 5px solid #6366f1;
        padding: 1rem;
        border-radius: 8px;
    }
</style>
@endpush

@section('content')
    {{-- Judul Halaman --}}
    <div class="page-title">
        <h4 class="mb-0"><i class="bi bi-journal-text me-2"></i>Laporan Kegiatan Ekskul</h4>
        <a href="#" class="btn btn-light fw-semibold text-primary border-primary">
            <i class="bi bi-printer me-1"></i> Cetak PDF
        </a>
    </div>

    {{-- Filter --}}
    <form class="row g-3 align-items-end mb-4">
        <div class="col-md-3">
            <label for="filterTahun" class="form-label">Tahun</label>
            <select class="form-select" id="filterTahun" name="tahun">
                <option selected>2025</option>
                <option>2024</option>
                <option>2023</option>
            </select>
        </div>
        <div class="col-md-3">
            <label for="filterBulan" class="form-label">Bulan</label>
            <select class="form-select" id="filterBulan" name="bulan">
                <option selected>Juni</option>
                <option>Mei</option>
                <option>April</option>
                <option>Maret</option>
            </select>
        </div>
        <div class="col-md-3">
            <label for="filterTanggal" class="form-label">Tanggal</label>
            <input type="date" class="form-control" id="filterTanggal" name="tanggal">
        </div>
        <div class="col-md-3 d-grid">
            <button type="submit" class="btn btn-primary"><i class="bi bi-funnel-fill me-1"></i>Filter</button>
        </div>
    </form>

    {{-- Tabel --}}
    <div class="table-wrapper">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Ekskul</th>
                    <th>Judul Kegiatan</th>
                    <th>Tanggal</th>
                    <th>Terdaftar</th>
                    <th>Hadir</th>
                    <th>Izin</th>
                    <th>Alpa</th>
                    <th>Persentase</th>
                    <th>Dokumentasi</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @forelse($laporan as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->nama_ekskul }}</td>
                        <td>{{ $item->judul_kegiatan }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d M Y') }}</td>
                        <td><span class="badge bg-secondary">{{ $item->total_terdaftar }}</span></td>
                        <td><span class="badge badge-hadir">{{ $item->total_hadir }}</span></td>
                        <td><span class="badge badge-izin">{{ $item->total_izin }}</span></td>
                        <td><span class="badge badge-alpa">{{ $item->total_alpa }}</span></td>
                        <td>
                            @php
                                $persentase = $item->total_terdaftar > 0
                                    ? round(($item->total_hadir / $item->total_terdaftar) * 100)
                                    : 0;
                            @endphp
                            <strong>{{ $persentase }}%</strong>
                        </td>
                        <td>
                            @if($item->dokumentasi)
                                <a href="{{ asset('storage/dokumentasi/'.$item->dokumentasi) }}" class="btn btn-sm btn-outline-secondary" target="_blank">Lihat</a>
                            @else
                                <span class="text-muted fst-italic">Tidak ada</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-muted">Belum ada data laporan kegiatan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Catatan --}}
    <div class="note-box mt-4">
        <h6><strong>Catatan:</strong></h6>
        <ul class="mb-0">
            <li>Gunakan filter untuk melihat laporan kegiatan berdasarkan waktu tertentu.</li>
            <li>Persentase kehadiran = (Hadir ÷ Terdaftar) × 100.</li>
            <li>Kehadiran dibagi menjadi Hadir, Izin, dan Alpa.</li>
            <li>Dokumentasi dapat berupa foto, video, atau file laporan.</li>
        </ul>
    </div>
@endsection
