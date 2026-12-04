@extends('layouts.admin')

@section('content')
<div class="container-fluid py-3">
    <h4 class="mb-3">Kelola Karyawan & Hak Akses (Khusus Owner)</h4>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    <form action="{{ route('karyawan.store') }}" method="POST" class="row g-2 mb-4">
        @csrf
        <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required></div>
        <div class="col-md-2"><input type="text" name="username" class="form-control" placeholder="Username" required></div>
        <div class="col-md-3"><input type="password" name="password" class="form-control" placeholder="Password Awal (min 6)" required></div>
        <div class="col-md-2">
            <select name="role" class="form-select">
                <option value="kasir">Kasir</option>
                <option value="operasional">Karyawan Operasional</option>
                <option value="owner">Owner</option>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100">+ Tambah Akun</button></div>
    </form>

    <div class="card table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Nama</th><th>Username</th><th>Peran</th><th>Status</th><th>Simpan Edit</th><th>Reset Password</th></tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <form action="{{ route('karyawan.update', $u->id) }}" method="POST">
                        @csrf @method('PUT')
                        <td><input type="text" name="name" class="form-control form-control-sm" value="{{ $u->name }}"></td>
                        <td><input type="text" name="username" class="form-control form-control-sm" value="{{ $u->username }}"></td>
                        <td>
                            <select name="role" class="form-select form-select-sm">
                                @foreach(['owner', 'kasir', 'operasional'] as $r)
                                    <option value="{{ $r }}" {{ $u->role === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="is_active" class="form-select form-select-sm">
                                <option value="1" {{ $u->is_active ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ !$u->is_active ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </td>
                        <td><button class="btn btn-sm btn-success">Update</button></td>
                    </form>
                    <td>
                        <form action="{{ route('karyawan.reset', $u->id) }}" method="POST" class="d-flex gap-1">
                            @csrf @method('PATCH')
                            <input type="password" name="password" class="form-control form-control-sm" placeholder="Password baru" required>
                            <button class="btn btn-sm btn-warning">Reset</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection