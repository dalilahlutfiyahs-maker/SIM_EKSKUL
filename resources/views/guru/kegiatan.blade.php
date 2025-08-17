@extends('layouts.guru')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
        background-color: #f4f6fc;
    }

    h4, h5 {
        font-weight: 700;
        color: #4f46e5;
    }

    .form-label {
        font-weight: 600;
        color: #374151;
    }

    .form-control, .form-select {
        border-radius: 10px;
        box-shadow: none;
    }

    .form-control:focus, .form-select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
    }

    .btn {
        border-radius: 8px;
        font-weight: 500;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
    }

    .table-container {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    thead th {
        background: linear-gradient(to right, #6366f1, #4f46e5);
        color: white;
        text-align: center;
        font-weight: 600;
    }

    tbody td {
        background-color: #f9fafb;
        text-align: center;
        vertical-align: middle;
    }

    tbody tr:nth-child(even) td {
        background-color: #eef2ff;
    }

    .rounded-circle {
        width: 36px;
        height: 36px;
        padding: 6px;
    }
</style>
@endpush

@section('content')
    <h4>Input Kegiatan Ekskul</h4>
    <p>Silakan input kegiatan yang telah dilaksanakan bersama ekskul yang Anda bina.</p>

    <form action="{{ route('guru.kegiatan.store') }}" method="POST" enctype="multipart/form-data" class="mt-4">
        @csrf
        <div class="mb-3">
            <label for="id_ekskul" class="form-label">Pilih Ekskul</label>
            <select name="id_ekskul" id="id_ekskul" class="form-select" required>
                <option value="">-- Pilih Ekskul --</option>
                @foreach($ekskuls as $ekskul)
                    <option value="{{ $ekskul->id }}">{{ $ekskul->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="judul_kegiatan" class="form-label">Judul Kegiatan</label>
            <input type="text" name="judul_kegiatan" id="judul_kegiatan" class="form-control" placeholder="Contoh: Latihan Persiapan Lomba" required>
        </div>

        <div class="mb-3">
            <label for="tanggal_kegiatan" class="form-label">Tanggal Kegiatan</label>
            <input type="date" name="tanggal_kegiatan" id="tanggal_kegiatan" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="dokumentasi" class="form-label">Upload Dokumentasi</label>
            <input type="file" name="dokumentasi" id="dokumentasi" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan Kegiatan</button>
    </form>

    <hr class="my-5">

    <div class="table-container">
        <h5 class="mb-3">📋 Riwayat Kegiatan</h5>
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Ekskul</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Dokumentasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kegiatan as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->nama_ekskul }}</td>
                        <td>{{ $item->judul_kegiatan }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d M Y') }}</td>
                        <td>
                            @if($item->dokumentasi)
<a href="{{ asset('storage/dokumentasi/' . $item->dokumentasi) }}" target="_blank">
    <i class="bi bi-eye"></i> Lihat
</a>
                            @else
                                <span class="text-muted fst-italic">Tidak ada</span>
                            @endif
                        </td>
                        <td>
                            <a href="#" class="btn btn-sm btn-outline-primary rounded-circle me-1">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="#" class="btn btn-sm btn-outline-danger rounded-circle me-1" onclick="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-muted text-center">Belum ada kegiatan yang diinput.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
