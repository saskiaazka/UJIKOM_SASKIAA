@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="card card-body">
            <h4 class="card-title">Tambah Minuman</h4>

            <form action="{{ route('minuman.store') }}" method="POST" enctype="multipart/form-data" class="m-t-30">
                @csrf

                <div class="form-group">
                    <label>Gambar Minuman</label>
                    <input type="file" name="gambar" class="form-control">
                </div>

                <div class="form-group">
                    <label>Nama Minuman</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>



                <a href="{{ route('minuman.index') }}" class="btn btn-warning">Kembali</a>
                <button type="submit" class="btn btn-info">Simpan</button>
            </form>

        </div>
    </div>
</div>

@endsection
