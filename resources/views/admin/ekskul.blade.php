@extends('layouts.app')

@push('styles')
<style>
    body {
        background-color: #f4f6fa;
    }

    .section-header {
        background: linear-gradient(to right, #4f46e5, #6366f1);
        color: white;
        padding: 1.2rem 2rem;
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .section-header h4 {
        margin: 0;
        font-weight: 600;
        display: flex;
        align-items: center;
    }

    .section-header h4 i {
        margin-right: 10px;
    }

    .btn-modern {
        border-radius: 0.5rem;
        font-weight: 500;
    }

    .table-wrapper {
        background: #fff;
        padding: 25px;
        border-radius: 15px;
        margin-top: 2rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.07);
    }

    table.custom-table {
        width: 100%;
        border-collapse: collapse;
    }

    .custom-table thead tr {
        background: linear-gradient(to right, #6366f1, #4f46e5);
        color: white;
    }

    .custom-table th,
    .custom-table td {
        padding: 14px 20px;
        text-align: center;
        vertical-align: middle;
    }

    .custom-table tbody tr {
        transition: all 0.3s ease;
    }

    .custom-table tbody tr:nth-child(odd) {
        background-color: #f9fafc;
    }

    .custom-table tbody tr:hover {
        background-color: #eef2ff;
    }

    .custom-table .btn {
        font-size: 0.85rem;
        padding: 4px 10px;
        border-radius: 6px;
    }

    .custom-table .bi {
        vertical-align: middle;
    }

    .modal-title {
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="section-header">
    <h4><i class="bi bi-folder2-open"></i> Kelola Ekskul</h4>
    <button class="btn btn-warning btn-modern" data-bs-toggle="modal" data-bs-target="#modalTambahEkskul">
        <i class="bi bi-plus-circle me-1"></i> Tambah Ekskul
    </button>
</div>

{{-- Tabel Ekskul --}}
<div class="table-wrapper">
    <table class="custom-table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Ekskul</th>
                <th>Deskripsi</th>
                <th>Jadwal</th>
                <th>Pembina</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ekskuls as $index => $ekskul)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $ekskul->nama }}</td>
                <td>{{ $ekskul->deskripsi }}</td>
                <td>{{ $ekskul->jadwal }}</td>
                <td>
    {{ $ekskul->pembina->name ?? 'Pembina belum dipilih' }}
</td>

                <td>
                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditEkskul{{ $ekskul->id }}">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    <form action="{{ route('admin.ekskul.destroy', $ekskul->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger" onclick="return confirm('Yakin hapus ekskul ini?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Tambah Ekskul -->
<div class="modal fade" id="modalTambahEkskul" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" action="{{ route('admin.ekskul.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Ekskul</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" class="form-control mb-3" name="nama" placeholder="Nama Ekskul" required>
                <textarea class="form-control mb-3" name="deskripsi" placeholder="Deskripsi" rows="3"></textarea>
                <input type="text" class="form-control mb-3" name="jadwal" placeholder="Jadwal (contoh: Jumat, 15:00)" required>
                <select class="form-select mb-3" name="user_id" required>
                    <option value="">-- Pilih Pembina --</option>
                    @foreach($pembinas as $pembina)
                        <option value="{{ $pembina->id }}">{{ $pembina->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Ekskul -->
@foreach($ekskuls as $ekskul)
<div class="modal fade" id="modalEditEkskul{{ $ekskul->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" action="{{ route('admin.ekskul.update', $ekskul->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Ekskul - {{ $ekskul->nama }}</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" class="form-control mb-3" name="nama" value="{{ $ekskul->nama }}" required>
                <textarea class="form-control mb-3" name="deskripsi">{{ $ekskul->deskripsi }}</textarea>
                <input type="text" class="form-control mb-3" name="jadwal" value="{{ $ekskul->jadwal }}" required>
                <select class="form-select mb-3" name="user_id" required>
                    @foreach($pembinas as $pembina)
                        <option value="{{ $pembina->id }}" {{ $pembina->id == $ekskul->user_id ? 'selected' : '' }}>
                            {{ $pembina->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection