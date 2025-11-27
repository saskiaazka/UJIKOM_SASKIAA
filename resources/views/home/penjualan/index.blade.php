@extends('layouts.master')
@section('title', 'Data Penjualan')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
               <div class="d-flex justify-content-between">
                    <h4 class="card-title">Data Penjualan</h4>
                    <a href="{{ route('penjualan.create') }}" class="btn btn-primary"> + Tambah Penjualan</a>
                </div>

                <h6 class="card-subtitle">Berikut adalah daftar Penjualan</h6>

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
                                <th>Tanggal Penjualan</th>
                                <th>Nama Minuman</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Diskon</th>
                                <th>Total Setelah Diskon</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($penjualans as $penjualan)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($penjualan->tanggal_penjualan)->format('d/m/Y') }}</td>
                                    <td>{{ $penjualan->minuman}}</td>
                                    <td>{{ $penjualan->jumlah }}</td>
                                    <td>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                                    <td>{{ $penjualan->diskon }}%</td>
                                    <td>Rp {{ number_format($penjualan->total_setelah_diskon, 0, ',', '.') }}</td>
                                    <td>
                                        @if($penjualan->status == 'Belum Bayar')
                                            <span class="badge badge-warning">{{ $penjualan->status }}</span>
                                        @else
                                            <span class="badge badge-success">{{ $penjualan->status }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($penjualan->status == 'Belum Bayar')
                                        <a href="{{ route('detailpenjualan.index', $penjualan->id) }}"
                                        class="btn btn-sm btn-info" title="Detail Penjualan">
                                            <i class="mdi mdi-eye"></i> Detail
                                        </a>
                                    @else
                                        <a href="{{ route('penjualan.index', $penjualan->id) }}">Detail Penjualan</a>

                                        <a href="{{ route('penjualan.print', $penjualan->id) }}"
                                        class="btn btn-sm btn-success" title="Print" target="_blank">
                                            <i class="mdi mdi-printer"></i> Print
                                        </a>
                                    @endif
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
