@extends('layouts.guru')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .section-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        animation: fadeIn 0.5s ease-in-out;
    }

    .section-title {
        background: linear-gradient(90deg, #4f46e5, #7c3aed);
        color: white;
        padding: 20px 25px;
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
        margin: -30px -30px 30px -30px;
        box-shadow: inset 0 -2px 10px rgba(0, 0, 0, 0.05);
        font-size: 1.3rem;
        font-weight: 600;
    }

    .custom-table thead th {
        background-color: #f8fafc;
        color: #334155;
        font-weight: bold;
        text-align: center;
    }

    .custom-table tbody tr {
        transition: all 0.2s ease-in-out;
    }

    .custom-table tbody tr:hover {
        background-color: #f1f5f9;
        transform: scale(1.005);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
    }

    .badge-status {
        padding: 6px 12px;
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 700; /* lebih tebal agar tidak redup */
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15); /* efek glow ringan */
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .badge-status:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transform: scale(1.05);
    }

    .badge-waiting {
        background-color: #facc15; /* kuning cerah */
        color: #78350f;            /* teks kontras */
    }

    .badge-approved {
        background-color: #22c55e; /* hijau cerah */
        color: #ffffff;            /* teks putih */
    }

    .badge-rejected {
        background-color: #ef4444; /* merah cerah */
        color: #ffffff;            /* teks putih */
    }

    .btn-action {
        border-radius: 8px;
        font-size: 0.9rem;
        padding: 6px 12px;
        transition: all 0.2s ease;
    }

    .btn-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@section('content')
    <div class="section-card">
        <div class="section-title">
            <i class="bi bi-clipboard-check-fill me-2"></i>Verifikasi Pendaftaran Ekskul
        </div>

        <p class="text-muted">Berikut adalah daftar siswa yang mendaftar ke ekskul yang Anda bina. Anda dapat menerima atau menolak permohonan mereka.</p>

        @if(session('success'))
            <div class="alert alert-success mt-3">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive mt-4">
            <table class="table custom-table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Ekskul</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftaran as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->nama_siswa }}</td>
                            <td>{{ $item->nis }}</td>
                            <td>{{ $item->kelas }}</td>
                            <td>{{ $item->nama_ekskul }}</td>
                            <td>
                                @if($item->status == 'menunggu')
                                    <span class="badge badge-status badge-waiting">
                                        <i class="bi bi-hourglass-split me-1"></i>Menunggu
                                    </span>
                                @elseif($item->status == 'diterima')
                                    <span class="badge badge-status badge-approved">
                                        <i class="bi bi-check-circle-fill me-1"></i>Diterima
                                    </span>
                                @elseif($item->status == 'ditolak')
                                    <span class="badge badge-status badge-rejected">
                                        <i class="bi bi-x-octagon-fill me-1"></i>Ditolak
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($item->status == 'menunggu')
                                    <form action="{{ route('guru.pendaftaran.terima', $item->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-action btn-sm">
                                            <i class="bi bi-check-circle me-1"></i>Terima
                                        </button>
                                    </form>
                                    <form action="{{ route('guru.pendaftaran.tolak', $item->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-action btn-sm">
                                            <i class="bi bi-x-circle me-1"></i>Tolak
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary btn-sm btn-action" disabled>
                                        <i class="bi bi-check2-circle me-1"></i>{{ ucfirst($item->status) }}
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Tidak ada pendaftaran siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
