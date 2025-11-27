@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="card card-body">
            <h4 class="card-title">Edit Data Admin</h4>
            <h5 class="card-subtitle">Perbarui data admin di bawah ini</h5>

            <form action="{{ route('admin.update', $admin->id) }}" method="POST" class="m-t-30">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" value="{{ $admin->nama }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Email <span class="help">contoh: admin@gmail.com</span></label>
                    <input type="email" name="email" value="{{ $admin->email }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Password (Isi jika ingin mengganti)</label>
                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ganti">
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required>{{ $admin->alamat }}</textarea>
                </div>

                <div class="form-group">
                    <label>No Telp</label>
                    <input type="text" name="no_telp" value="{{ $admin->no_telp }}" class="form-control" required>
                </div>

                <a href="{{ route('admin.index') }}" class="btn btn-warning">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>

            </form>

        </div>
    </div>
</div>

@endsection
