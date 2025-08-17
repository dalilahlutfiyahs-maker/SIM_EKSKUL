@extends('layouts.siswa')

@push('styles')
<style>
    .card-ekskul {
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s ease-in-out;
    }

    .card-ekskul:hover {
        transform: translateY(-4px);
    }

    .card-ekskul .card-title {
        font-size: 1.25rem;
        font-weight: 600;
    }

    .btn-daftar {
        font-weight: 500;
        border-radius: 8px;
    }

    .modal-title {
        font-weight: 600;
    }

    .section-header {
        background: linear-gradient(to right, #4f46e5, #6366f1);
        color: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
    }
</style>
@endpush

@section('content')
    <div class="section-header">
        <h4 class="mb-1">📚 Daftar Ekskul Tersedia</h4>
        <p class="mb-0">Silakan pilih ekskul yang ingin kamu ikuti. Isi data diri kamu saat mendaftar.</p>
    </div>

    <div class="row">
        @forelse($ekskulList as $ekskul)
            <div class="col-md-4 mb-4">
                <div class="card card-ekskul h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $ekskul->nama_ekskul }}</h5>
                        <p class="card-text">{{ $ekskul->deskripsi }}</p>
                        <p class="text-muted"><strong>Pembina:</strong> {{ $ekskul->nama_pembina }}</p>
                        <button class="btn btn-primary btn-daftar w-100" data-bs-toggle="modal" data-bs-target="#modalDaftar{{ $ekskul->id }}">Daftar</button>
                    </div>
                </div>
            </div>

            {{-- Modal Pendaftaran --}}
            <div class="modal fade" id="modalDaftar{{ $ekskul->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $ekskul->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('siswa.daftarEkskul') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id_ekskul" value="{{ $ekskul->id }}">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalLabel{{ $ekskul->id }}">Form Pendaftaran - {{ $ekskul->nama_ekskul }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>Nama Lengkap</label>
                                    <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label>NIS</label>
                                    <input type="text" class="form-control" name="nis" placeholder="Nomor Induk Siswa" required>
                                </div>
                                <div class="mb-3">
                                    <label>Kelas</label>
                                    <input type="text" class="form-control" name="kelas" placeholder="Contoh: X IPA 1" required>
                                </div>
                                <div class="mb-3">
                                    <label>Ekskul</label>
                                    <input type="text" class="form-control" value="{{ $ekskul->nama_ekskul }}" readonly>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Kirim Pendaftaran</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Belum ada ekskul yang tersedia untuk pendaftaran.
                </div>
            </div>
        @endforelse
    </div>
@endsection
