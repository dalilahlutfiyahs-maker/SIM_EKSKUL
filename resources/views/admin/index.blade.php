@extends('layouts.app')

@section('content')
<style>
    .dashboard-header {
        background: linear-gradient(90deg, #1E3A8A, #4F46E5, #6D28D9);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .card-info {
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transition: transform 0.2s ease;
    }

    .card-info:hover {
        transform: translateY(-4px);
    }

    .card-info .card-body {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .card-info i {
        font-size: 1.7rem;
        opacity: 0.9;
    }

    .section-title {
        font-weight: 600;
        margin-top: 2rem;
    }

    .table th {
        background-color: #f1f5f9;
    }
</style>

<div class="dashboard-header text-center">
    <h2><i class="bi bi-stars me-2"></i>Selamat Datang di Sistem Manajemen Ekstrakurikuler</h2>
    <p class="mb-0">Ini adalah dashboard utama. Anda bisa mengelola ekstrakurikuler, pengguna, dan laporan di sini.</p>
</div>

{{-- Ringkasan --}}
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3 card-info">
            <div class="card-body">
                <i class="bi bi-award-fill"></i>
                <div>
                    <h5 class="card-title mb-1">Total Ekskul</h5>
                    <p class="card-text">{{ $totalEkskul }} Ekskul Terdaftar</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3 card-info">
            <div class="card-body">
                <i class="bi bi-people-fill"></i>
                <div>
                    <h5 class="card-title mb-1">Jumlah Siswa Aktif</h5>
                    <p class="card-text">{{ $totalSiswa }} Siswa Terdaftar</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-dark bg-warning mb-3 card-info">
            <div class="card-body">
                <i class="bi bi-person-video2"></i>
                <div>
                    <h5 class="card-title mb-1">Guru Pembina</h5>
                    <p class="card-text">{{ $totalGuru }} Guru Terdaftar</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Daftar Ekskul --}}
<h4 class="section-title"><i class="bi bi-list-task me-2"></i>Daftar Ekskul</h4>
<div class="table-responsive mt-3">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Ekskul</th>
                <th>Guru Pembina</th>
                <th>Total Siswa</th>
            </tr>
        </thead>
        <tbody>
    @forelse ($daftarEkskul as $index => $ekskul)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $ekskul->nama_ekskul }}</td>
            <td>{{ $ekskul->nama_pembina }}</td>
            <td>{{ $ekskul->total_siswa }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="text-center">Belum ada data ekskul.</td>
        </tr>
    @endforelse
</tbody>

    </table>
</div>
@endsection
