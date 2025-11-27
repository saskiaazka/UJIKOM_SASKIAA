@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="card card-body">
            <h4 class="card-title">Edit Minuman</h4>

            <form action="{{ route('minuman.update', $minuman->id) }}" method="POST" enctype="multipart/form-data" class="m-t-30">
                @csrf
                @method('PUT')

                  <div class="form-group">
                    <label>Gambar Saat Ini</label><br>
                    <img src="{{ asset('uploads/minuman/' . $minuman->gambar) }}"
                         width="120" class="img-thumbnail mb-3">
                </div>

                <div class="form-group">
                    <label>Ganti Gambar</label>
                    <input type="file" name="gambar" class="form-control">
                </div>


                <div class="form-group">
                    <label>Nama Minuman</label>
                    <input type="text" name="nama" value="{{ $minuman->nama }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" value="{{ $minuman->harga }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" value="{{ $minuman->stok }}" class="form-control" required>
                </div>

                <a href="{{ route('minuman.index') }}" class="btn btn-warning">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </form>

        </div>
    </div>
</div>

@endsection
