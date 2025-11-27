@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="card card-body">
            <h4 class="card-title">Tambah Penjualan</h4>
            <h5 class="card-subtitle">Isi data dengan benar</h5>

            <form action="{{ route('detailpenjualan.store') }}" method="POST" class="m-t-30">
                @csrf

                    <div class="form-group">
                    <label>Nama Minuman <span class="text-danger">*</span></label>
                    <select name="admin_id" class="form-control @error('admin_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Minuman --</option>
                        @foreach ($minumans as $minuman)
                            <option value="{{ $minuman->id }}" {{ old('admin_id') == $minuman->id ? 'selected' : '' }}>
                                {{ $minuman->nama}}
                            </option>
                        @endforeach
                    </select>
                    @error('minuman_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga_satuan" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Subtotal</label>
                    <input type="number" name="subtotal" class="form-control" required>
                </div>


                <a href="{{ route('detailpenjualan.index') }}" class="btn btn-warning">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>

            </form>

        </div>
    </div>
</div>

@endsection
