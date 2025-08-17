@extends('layouts.guru')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f9fafb;
    }

    .dashboard-header {
        background: linear-gradient(90deg, #3b82f6, #60a5fa);
        color: white;
        padding: 25px 30px;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        margin-bottom: 30px;
    }

    .dashboard-header h2 {
        font-weight: 600;
        margin-bottom: 6px;
    }

    /* CARD STYLES */
    .info-card {
        border: none;
        border-radius: 12px;
        background-color: #ffffff;
        padding: 25px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        transition: 0.3s ease;
        display: flex;
        align-items: center;
    }

    .info-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }

    .info-card h5 {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .info-card p {
        font-size: 28px;
        font-weight: bold;
        margin: 0;
    }

    /* WARNA KHUSUS KARTU */
    .card-blue {
        border-left: 6px solid #3b82f6;
    }
    .card-blue h5, .card-blue p, .card-blue i {
        color: #3b82f6;
    }

    .card-green {
        border-left: 6px solid #10b981;
    }
    .card-green h5, .card-green p, .card-green i {
        color: #10b981;
    }

    .card-yellow {
        border-left: 6px solid #f59e0b;
    }
    .card-yellow h5, .card-yellow p, .card-yellow i {
        color: #f59e0b;
    }

    /* ICON */
    .info-icon {
        font-size: 30px;
        margin-right: 14px;
    }

    /* SECTION TITLE */
    .section-title {
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 15px;
    }

    /* TABLE */
    .table-container {
        background: #ffffff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
    }

    .table thead {
        background-color: #e0f2fe;
        color: #1e3a8a;
    }

    .table th,
    .table td {
        vertical-align: middle;
        text-align: center;
    }
</style>
@endpush

@section('content')
    {{-- Header --}}
    <div class="dashboard-header">
        <h2>👩‍🏫 Selamat Datang, {{ Auth::user()->name }}</h2>
        <p>Kelola ekstrakurikuler dan pantau siswa dengan semangat mendidik.</p>
    </div>

    {{-- Ringkasan --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="info-card card-blue">
                <i class="bi bi-mortarboard-fill info-icon"></i>
                <div>
                    <h5>Jumlah Ekskul yang Dibina</h5>
                    <p>{{ $totalEkskul }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card card-green">
                <i class="bi bi-people-fill info-icon"></i>
                <div>
                    <h5>Siswa Terdaftar</h5>
                    <p>{{ $totalSiswa }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card card-yellow">
                <i class="bi bi-calendar-event-fill info-icon"></i>
                <div>
                    <h5>Kegiatan Minggu Ini</h5>
                    <p>{{ $kegiatanMingguIni }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Ekskul --}}
    <h4 class="section-title">📚 Daftar Ekskul yang Anda Bina</h4>
    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Ekskul</th>
                        <th>Total Siswa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarEkskul as $key => $ekskul)
                        <tr>
                            <td>{{ $key + 1 }}</td>
<td>{{ $ekskul->nama }}</td>
<td>{{ $ekskul->pendaftar_count }}</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-muted">Belum ada ekskul yang dibina.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
