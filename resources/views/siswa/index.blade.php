@extends('layouts.siswa')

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
        font-size: 24px;
        font-weight: bold;
        margin: 0;
    }

    .card-blue {
        border-left: 6px solid #3b82f6;
        color: #3b82f6;
    }

    .card-green {
        border-left: 6px solid #10b981;
        color: #10b981;
    }

    .card-yellow {
        border-left: 6px solid #f59e0b;
        color: #f59e0b;
    }

    .info-icon {
        font-size: 30px;
        margin-right: 14px;
    }

    .section-title {
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 15px;
    }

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
    <div class="dashboard-header">
        <h2>👋 Selamat Datang, {{ auth()->user()->name }}</h2>
        <p>Berikut adalah ringkasan aktivitas ekstrakurikuler kamu di sekolah.</p>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="info-card card-blue">
                <i class="bi bi-mortarboard-fill info-icon"></i>
                <div>
                    <h5>Ekskul Diikuti</h5>
                    <p>{{ $totalEkskul }} Ekskul Aktif</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card card-green">
                <i class="bi bi-check-circle-fill info-icon"></i>
                <div>
                    <h5>Total Kehadiran</h5>
                    <p>{{ $totalHadir }} Hadir</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card card-yellow">
                <i class="bi bi-calendar-event-fill info-icon"></i>
                <div>
                    <h5>Kegiatan Terdekat</h5>
                    <p>
                        @if($kegiatanTerdekat)
                            {{ \Carbon\Carbon::parse($kegiatanTerdekat->tanggal_kegiatan)->format('d M Y') }} - {{ $kegiatanTerdekat->nama_ekskul }}
                        @else
                            Tidak ada kegiatan
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <h4 class="section-title">📋 Daftar Ekskul Kamu</h4>
    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Nama Ekskul</th>
                        <th>Guru Pembina</th>
                        <th>Total Siswa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarEkskul as $ekskul)
                        <tr>
                            <td>{{ $ekskul->nama_ekskul }}</td>
                            <td>{{ $ekskul->nama_pembina }}</td>
                            <td>{{ $ekskul->total_siswa }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-muted">Belum mengikuti ekskul apapun.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
