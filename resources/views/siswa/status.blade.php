@extends('layouts.siswa')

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

    .custom-table td {
        text-align: center;
        vertical-align: middle;
        background-color: #f9fafb;
    }

    .custom-table tbody tr:hover {
        background-color: #f1f5f9;
        transform: scale(1.005);
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }

    .badge-status {
        padding: 6px 12px;
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 700; /* lebih tebal supaya kontras */
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 100px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); /* efek glow ringan */
        transition: all 0.3s ease;
    }

    .badge-status:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2); /* glow saat hover */
    }

    .badge-menunggu {
        background-color: #facc15; /* kuning cerah */
        color: #78350f;            /* teks coklat gelap */
    }

    .badge-diterima {
        background-color: #22c55e; /* hijau cerah */
        color: #ffffff;            /* teks putih */
    }

    .badge-ditolak {
        background-color: #ef4444; /* merah cerah */
        color: #ffffff;            /* teks putih */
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
            <i class="bi bi-person-lines-fill me-2"></i>Status Pendaftaran Ekskul
        </div>

        <p class="text-muted">Berikut adalah status pendaftaran kamu ke berbagai ekskul yang tersedia.</p>

        <div class="table-responsive mt-4">
            <table class="table custom-table align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Ekskul</th>
                        <th>Pembina</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($statusPendaftaran as $index => $pendaftaran)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $pendaftaran->nama_ekskul }}</td>
                            <td>{{ $pendaftaran->nama_pembina }}</td>
                            <td>
                                @if($pendaftaran->status === 'menunggu')
                                    <span class="badge badge-status badge-menunggu">
                                        <i class="bi bi-hourglass-split me-1"></i>Menunggu
                                    </span>
                                @elseif($pendaftaran->status === 'diterima')
                                    <span class="badge badge-status badge-diterima">
                                        <i class="bi bi-check-circle-fill me-1"></i>Diterima
                                    </span>
                                @elseif($pendaftaran->status === 'ditolak')
                                    <span class="badge badge-status badge-ditolak">
                                        <i class="bi bi-x-octagon-fill me-1"></i>Ditolak
                                    </span>
                                @endif
                            </td>
                            <td class="text-start">
                                @if($pendaftaran->status === 'menunggu')
                                    Pendaftaran sedang diproses oleh guru pembina.
                                @elseif($pendaftaran->status === 'diterima')
                                    Selamat! Kamu sudah terdaftar.
                                @elseif($pendaftaran->status === 'ditolak')
                                    Maaf, pendaftaran kamu ditolak oleh pembina.
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Kamu belum pernah mendaftar ke ekskul manapun.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
