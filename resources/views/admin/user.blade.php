@extends('layouts.app')

@push('styles')
<style>
    body {
        background-color: #f0f2f5;
    }

    .section-header {
        background: linear-gradient(90deg, #4f46e5, #6366f1);
        color: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .nav-tabs .nav-link.active {
        background-color: #6366f1;
        color: white;
        font-weight: 600;
    }

    .card-table {
        background-color: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
        margin-top: 20px;
    }

    .table {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
    }

    .table thead th {
        background: linear-gradient(to right, #6366f1, #4f46e5) !important;
        color: white !important;
        border-color: #ddd !important;
    }

    .table th, .table td {
        vertical-align: middle;
        text-align: center;
    }

    .table tbody tr:hover {
        background-color: #eef2ff;
        transition: 0.3s ease;
    }

    .btn-sm {
        border-radius: 6px;
        margin-right: 5px;
    }

    .badge-role {
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        color: white;
    }

    .badge-role.guru {
        background-color: #6366f1;
    }

    .badge-role.siswa {
        background-color: #10b981;
    }
</style>
@endpush

@section('content')
<div class="section-header">
    <h2><i class="bi bi-person-lines-fill me-2"></i>Manajemen User</h2>
    <button class="btn btn-light text-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
        <i class="bi bi-plus-circle me-1"></i>Tambah User
    </button>
</div>

<ul class="nav nav-tabs" id="tabUser" role="tablist">
    <li class="nav-item">
        <button class="nav-link active" id="guru-tab" data-bs-toggle="tab" data-bs-target="#guru" type="button" role="tab">Guru</button>
    </li>
    <li class="nav-item">
        <button class="nav-link" id="siswa-tab" data-bs-toggle="tab" data-bs-target="#siswa" type="button" role="tab">Siswa</button>
    </li>
</ul>

<div class="tab-content" id="tabUserContent">
    <!-- Guru -->
    <div class="tab-pane fade show active" id="guru" role="tabpanel">
        <div class="card-table">
            <h5 class="mb-3">Daftar Guru</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $noGuru = 1; @endphp
                    @foreach($users->where('role', 'guru') as $guru)
                    <tr>
                        <td>{{ $noGuru++ }}</td>
                        <td>{{ $guru->name }}</td>
                        <td>{{ $guru->email }}</td>
                        <td><span class="badge-role guru">Guru</span></td>
                        <td>
                            <!-- Edit Button -->
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditUser{{ $guru->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <!-- Delete Form -->
                            <form action="{{ route('admin.user.destroy', $guru->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin hapus user ini?')" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- Modal Edit Guru -->
                    <div class="modal fade" id="modalEditUser{{ $guru->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form class="modal-content" action="{{ route('admin.user.update', $guru->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Guru</h5>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="text" name="name" class="form-control mb-2" value="{{ $guru->name }}" required>
                                    <input type="email" name="email" class="form-control mb-2" value="{{ $guru->email }}" required>
                                    <input type="password" name="password" class="form-control mb-2" placeholder="Password (Kosongkan jika tidak diubah)">
                                    <input type="password" name="password_confirmation" class="form-control mb-2" placeholder="Konfirmasi Password">
                                    <select class="form-select mb-2" name="role" required>
                                        <option value="guru" selected>Guru</option>
                                        <option value="siswa">Siswa</option>
                                        <option value="admin">Admin</option>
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
                </tbody>
            </table>
        </div>
    </div>

    <!-- Siswa -->
    <div class="tab-pane fade" id="siswa" role="tabpanel">
        <div class="card-table">
            <h5 class="mb-3">Daftar Siswa</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $noSiswa = 1; @endphp
                    @foreach($users->where('role', 'siswa') as $siswa)
                    <tr>
                        <td>{{ $noSiswa++ }}</td>
                        <td>{{ $siswa->name }}</td>
                        <td>{{ $siswa->email }}</td>
                        <td><span class="badge-role siswa">Siswa</span></td>
                        <td>
                            <!-- Edit Button -->
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditUser{{ $siswa->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <!-- Delete Form -->
                            <form action="{{ route('admin.user.destroy', $siswa->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin hapus user ini?')" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- Modal Edit Siswa -->
                    <div class="modal fade" id="modalEditUser{{ $siswa->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form class="modal-content" action="{{ route('admin.user.update', $siswa->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Siswa</h5>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="text" name="name" class="form-control mb-2" value="{{ $siswa->name }}" required>
                                    <input type="email" name="email" class="form-control mb-2" value="{{ $siswa->email }}" required>
                                    <input type="password" name="password" class="form-control mb-2" placeholder="Password (Kosongkan jika tidak diubah)">
                                    <input type="password" name="password_confirmation" class="form-control mb-2" placeholder="Konfirmasi Password">
                                    <select class="form-select mb-2" name="role" required>
                                        <option value="siswa" selected>Siswa</option>
                                        <option value="guru">Guru</option>
                                        <option value="admin">Admin</option>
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
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="modalTambahUser" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" action="{{ route('admin.user.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah User</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" name="name" class="form-control mb-2" placeholder="Nama Lengkap" required>
                <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                <select name="role" class="form-select mb-2" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="guru">Guru</option>
                    <option value="siswa">Siswa</option>
                    <option value="admin">Admin</option>
                </select>
                <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                <input type="password" name="password_confirmation" class="form-control mb-2" placeholder="Konfirmasi Password" required>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
