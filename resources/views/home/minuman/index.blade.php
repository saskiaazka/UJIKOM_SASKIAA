@extends('layouts.master')
@section('title', 'Data Minuman')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <div class="d-flex justify-content-between">
                    <h4 class="card-title">Menu Minuman</h4>
                    <a href="{{ route('minuman.create') }}" class="btn btn-primary"> + Tambah Minuman</a>
                </div>


                <h6 class="card-subtitle">Berikut adalah daftar minuman</h6>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="file_export" class="table table-striped table-bordered display">
                        <thead>
                            <tr>
                                <th width="50">ID</th>
                                <th width="120">Gambar</th>
                                <th>Nama Minuman</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th width="200">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($minuman as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>
                                    @if($item->gambar)
                                        <img src="{{ asset('uploads/minuman/' . $item->gambar) }}"
                                             alt="gambar"
                                             width="80"
                                             class="img-thumbnail">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td>{{ $item->nama }}</td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge badge-{{ $item->stok > 10 ? 'success' : ($item->stok > 0 ? 'warning' : 'danger') }}">
                                        {{ number_format($item->stok, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td>
                                    <!-- Tombol Tambah Stok -->
                                    <button class="btn btn-success btn-sm"
                                            data-toggle="modal"
                                            data-target="#modalTambahStok{{ $item->id }}">
                                        + Stok
                                    </button>

                                    <a href="{{ route('minuman.edit', $item->id) }}"
                                        class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('minuman.destroy', $item->id) }}"
                                          method="POST"
                                          style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"
                                                onclick="return confirm('Hapus minuman ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal Tambah Stok -->
                            <div class="modal fade" id="modalTambahStok{{ $item->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('minuman.tambahstok', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tambah Stok: {{ $item->nama }}</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label>Stok Saat Ini</label>
                                                    <input type="text" class="form-control" value="{{ $item->stok }}" readonly>
                                                </div>
                                                <div class="form-group">
                                                    <label>Jumlah Tambah Stok <span class="text-danger">*</span></label>
                                                    <input type="number"
                                                           name="jumlah"
                                                           class="form-control"
                                                           min="1"
                                                           required
                                                           placeholder="Masukkan jumlah">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-success">Tambah Stok</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data minuman</td>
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
