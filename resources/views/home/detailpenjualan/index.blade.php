@extends('layouts.master')
@section('title', 'Data Detail Penjualan')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
               <div class="d-flex justify-content-between">
                    <h4 class="card-title">Data Detail Penjualan</h4>
                    <a href="{{ route('detailpenjualan.create') }}" class="btn btn-primary"> + Tambah Produk</a>
                </div>

                <h6 class="card-subtitle">Berikut adalah daftar Detail Penjualan</h6>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="file_export" class="table table-striped table-bordered display">
                        <thead>
                            <tr>
                                <th>Nama Minuman</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($detailpenjualan as $penjualan)
                                <tr>
                                    <td>{{ $penjualan->minuman}}</td>
                                    <td>{{ $penjualan->jumlah }}</td>
                                    <td>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($penjualan->subtotal, 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('detailpenjualan.destroy', $penjualan->id) }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin hapus?')"
                                            class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
