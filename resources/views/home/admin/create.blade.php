@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="card card-body">
            <h4 class="card-title">Tambah Admin</h4>
            <h5 class="card-subtitle">Isi data admin dengan benar</h5>

            <form action="{{ route('admin.store') }}" method="POST" class="m-t-30">
                @csrf

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Email <span class="help">contoh: admin@gmail.com</span></label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required></textarea>
                </div>

                <div class="form-group">
                    <label>No Telp</label>
                    <input type="text" name="no_telp" class="form-control" required>
                </div>

                <a href="{{ route('admin.index') }}" class="btn btn-warning">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>

            </form>

        </div>
    </div>
</div>

@endsection
