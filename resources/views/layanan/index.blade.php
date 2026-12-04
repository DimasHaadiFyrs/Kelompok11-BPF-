@extends('layouts.admin')

@section('content')
<div class="container-fluid py-3">
    <h4 class="mb-3">Kelola Layanan & Harga (Khusus Owner)</h4>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="row g-3 mb-4">
        {{-- Jenis Cucian --}}
        <div class="col-md-5">
            <div class="card">
                <div class="card-header">Jenis Cucian</div>
                <div class="card-body">
                    <form action="{{ route('layanan.cucian.store') }}" method="POST" class="d-flex gap-2 mb-3">
                        @csrf
                        <input type="text" name="nama" class="form-control form-control-sm" placeholder="Contoh: Bedcover" required>
                        <button class="btn btn-sm btn-primary">Tambah</button>
                    </form>
                    <table class="table table-sm mb-0">
                        @foreach($jenisCucians as $jc)
                        <tr>
                            <td>{{ $jc->nama }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <form action="{{ route('layanan.cucian.toggle', $jc->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $jc->is_active ? 'btn-success' : 'btn-secondary' }}">
                                            {{ $jc->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('layanan.cucian.destroy', $jc->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus jenis cucian {{ $jc->nama }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>

        {{-- Jenis Layanan & Lama Pengerjaan --}}
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">Jenis Layanan & Standar Lama Pengerjaan (Hari)</div>
                <div class="card-body">
                    <form action="{{ route('layanan.layanan.store') }}" method="POST" class="row g-2 mb-3">
                        @csrf
                        <div class="col-6"><input type="text" name="nama" class="form-control form-control-sm" placeholder="Nama Layanan" required></div>
                        <div class="col-3"><input type="number" name="estimasi_hari" class="form-control form-control-sm" placeholder="Hari" min="1" required></div>
                        <div class="col-3"><button class="btn btn-sm btn-primary w-100">Tambah</button></div>
                    </form>
                    <table class="table table-sm mb-0">
                        @foreach($jenisLayanans as $jl)
                        <tr>
                            <td>
                                <input type="text" name="nama" form="update-layanan-{{ $jl->id }}" class="form-control form-control-sm" value="{{ $jl->nama }}" required>
                            </td>
                            <td style="width: 100px;">
                                <input type="number" name="estimasi_hari" form="update-layanan-{{ $jl->id }}" class="form-control form-control-sm" value="{{ $jl->estimasi_hari }}" required>
                            </td>
                            <td style="width: 110px;">
                                <select name="is_active" form="update-layanan-{{ $jl->id }}" class="form-select form-select-sm">
                                    <option value="1" {{ $jl->is_active ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ !$jl->is_active ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <form id="update-layanan-{{ $jl->id }}" action="{{ route('layanan.layanan.update', $jl->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-success">Simpan</button>
                                    </form>

                                    <form action="{{ route('layanan.layanan.destroy', $jl->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus layanan {{ $jl->nama }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Atur Tarif per Kg --}}
    <div class="card">
        <div class="card-header">Pengaturan Tarif per Kilogram</div>
        <div class="card-body">
            <form action="{{ route('layanan.tarif.save') }}" method="POST" class="row g-2 mb-3">
                @csrf
                <div class="col-md-4">
                    <select name="jenis_cucian_id" class="form-select" required>
                        <option value="" disabled selected>-- Pilih Jenis Cucian --</option>
                        @foreach($jenisCucians->where('is_active', true) as $jc)
                            <option value="{{ $jc->id }}">{{ $jc->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="jenis_layanan_id" class="form-select" required>
                        <option value="" disabled selected>-- Pilih Jenis Layanan --</option>
                        @foreach($jenisLayanans->where('is_active', true) as $jl)
                            <option value="{{ $jl->id }}">{{ $jl->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2"><input type="number" name="harga_per_kg" class="form-control" placeholder="Tarif (Rp)" required></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Simpan Tarif</button></div>
            </form>

            <table class="table table-bordered table-sm mb-0">
                <thead>
                    <tr>
                        <th>Jenis Cucian</th>
                        <th>Jenis Layanan</th>
                        <th>Tarif / Kg</th>
                        <th style="width: 90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tarifs as $t)
                    <tr>
                        <td>
                            {{ $t->jenisCucian->nama }}
                            @if(!$t->jenisCucian->is_active) <span class="badge bg-secondary">Nonaktif</span> @endif
                        </td>
                        <td>
                            {{ $t->jenisLayanan->nama }} ({{ $t->jenisLayanan->estimasi_hari }} hari)
                            @if(!$t->jenisLayanan->is_active) <span class="badge bg-secondary">Nonaktif</span> @endif
                        </td>
                        <td>Rp {{ number_format($t->harga_per_kg, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('layanan.tarif.destroy', $t->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus tarif {{ $t->jenisCucian->nama }} - {{ $t->jenisLayanan->nama }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection