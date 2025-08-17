@extends('layouts.siswa')

@push('styles')
<style>
    .table thead th {
        background: linear-gradient(to right, #6366f1, #4f46e5);
        color: white;
        text-align: center;
        font-weight: 600;
    }

    .table td {
        text-align: center;
        vertical-align: middle;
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
</style>
@endpush

@section('content')
    <h4>📅 Riwayat Kehadiran</h4>
    <p>Pilih ekskul untuk melihat riwayat kehadiran kamu pada kegiatan ekskul tersebut.</p>

    <form action="{{ route('siswa.kehadiran') }}" method="GET" class="mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-auto">
                <label for="ekskul" class="col-form-label">Pilih Ekskul:</label>
            </div>
            <div class="col-auto">
                <select name="ekskul" id="ekskul" class="form-select" onchange="this.form.submit()">
                    @foreach($ekskulList as $ekskul)
                        <option value="{{ $ekskul->id }}" {{ $selectedEkskul == $ekskul->id ? 'selected' : '' }}>
                            {{ $ekskul->nama_ekskul }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>

    @if($selectedEkskul && $riwayatKehadiran->count())
        <h5 class="mt-4">Ekskul: {{ $namaEkskul }}</h5>

        <table class="table table-bordered table-striped mt-2">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Kegiatan</th>
                    <th>Tanggal</th>
                    <th>Status Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riwayatKehadiran as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-start">{{ $data->judul_kegiatan }}</td>
                        <td>{{ \Carbon\Carbon::parse($data->tanggal_kegiatan)->format('d F Y') }}</td>
                        <td>
                            @if($data->status_kehadiran === 'hadir')
                                <span class="badge badge-hadir">Hadir</span>
                            @elseif($data->status_kehadiran === 'izin')
                                <span class="badge badge-izin">Izin</span>
                            @elseif($data->status_kehadiran === 'alpa')
                                <span class="badge badge-alpa">Alpa</span>
                            @else
                                <span class="text-muted fst-italic">Belum Diisi</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info mt-4">
            Tidak ada riwayat kehadiran untuk ekskul ini.
        </div>
    @endif
@endsection
