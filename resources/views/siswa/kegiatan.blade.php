@extends('layouts.siswa')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .section-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
        animation: fadeIn 0.4s ease-in-out;
    }

    .section-title {
        background: linear-gradient(90deg, #4f46e5, #6366f1);
        color: white;
        padding: 20px 25px;
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
        margin: -30px -30px 30px -30px;
        box-shadow: inset 0 -2px 8px rgba(0, 0, 0, 0.05);
        font-size: 1.3rem;
        font-weight: 600;
    }

    .custom-table thead th {
        background-color: #e0f2fe;
        color: #1e3a8a;
        text-align: center;
        vertical-align: middle;
    }

    .custom-table td {
        text-align: center;
        vertical-align: middle;
        background-color: #f9fafb;
    }

    .badge-hadir {
        background-color: #bbf7d0;
        color: #166534;
    }

    .badge-izin {
        background-color: #fef08a;
        color: #92400e;
    }

    .badge-alpa {
        background-color: #fecaca;
        color: #991b1b;
    }

    .btn-doc {
        border: 1px solid #94a3b8;
        color: #475569;
        font-size: 0.85rem;
        padding: 5px 10px;
        border-radius: 8px;
        transition: 0.2s;
    }

    .btn-doc:hover {
        background-color: #e2e8f0;
        color: #1e293b;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .text-start {
        text-align: left !important;
    }
</style>
@endpush

@section('content')
    <div class="section-card">
        <div class="section-title">
            <i class="bi bi-calendar-check-fill me-2"></i> Kegiatan Saya
        </div>

        <p class="text-muted">Berikut ini adalah daftar kegiatan dari ekskul yang kamu ikuti.</p>

        <div class="table-responsive mt-4">
            <table class="table custom-table align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Ekskul</th>
                        <th>Judul Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Dokumentasi</th>
                        <th>Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kegiatanList as $index => $kegiatan)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $kegiatan->nama_ekskul }}</td>
                            <td class="text-start">{{ $kegiatan->judul_kegiatan }}</td>
                            <td>{{ \Carbon\Carbon::parse($kegiatan->tanggal_kegiatan)->format('d F Y') }}</td>
                            <td>
                                @if($kegiatan->dokumentasi)
                                    <a href="{{ asset('storage/dokumentasi/'.$kegiatan->dokumentasi) }}" target="_blank" class="btn-doc">
                                        <i class="bi bi-image me-1"></i>Lihat
                                    </a>
                                @else
                                    <span class="text-muted fst-italic">Tidak Ada</span>
                                @endif
                            </td>
                            <td>
                                @if($kegiatan->status_kehadiran === 'hadir')
                                    <span class="badge badge-hadir">Hadir</span>
                                @elseif($kegiatan->status_kehadiran === 'izin')
                                    <span class="badge badge-izin">Izin</span>
                                @elseif($kegiatan->status_kehadiran === 'alpa')
                                    <span class="badge badge-alpa">Alpa</span>
                                @else
                                    <span class="text-muted fst-italic">Belum Diisi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada kegiatan untuk ekskul yang kamu ikuti.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
