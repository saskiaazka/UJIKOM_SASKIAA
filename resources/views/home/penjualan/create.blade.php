@extends('layouts.master')
@section('title', 'Tambah Penjualan')
@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="card card-body">
            <h4 class="card-title">Tambah Penjualan</h4>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('penjualan.store') }}" method="POST" class="m-t-30">
                @csrf
                <div class="form-group">
                    <label>Nama Admin <span class="text-danger">*</span></label>
                    <select name="admin_id" class="form-control @error('admin_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Admin --</option>
                        @foreach ($admins as $admin)
                            <option value="{{ $admin->id }}" {{ old('admin_id') == $admin->id ? 'selected' : '' }}>
                                {{ $admin->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('admin_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-0">
                    <a href="{{ route('penjualan.index') }}" class="btn btn-warning">
                        <i class="mdi mdi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-info">
                        <i class="mdi mdi-content-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
