@extends('layouts.master')
@section('title', 'Data Admin')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <div class="d-flex justify-content-between">
                    <h4 class="card-title">Data Admin</h4>
                    <a href="{{ route('admin.create') }}" class="btn btn-primary">+ Tambah Admin</a>
                </div>

                <h6 class="card-subtitle">Berikut adalah daftar admin</h6>

                <div class="table-responsive m-t-20">
                    <table id="file_export" class="table table-striped table-bordered display">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Alamat</th>
                                <th>No Telp</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($admin as $a)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $a->nama }}</td>
                                <td>{{ $a->email }}</td>
                                <td>{{ $a->alamat }}</td>
                                <td>{{ $a->no_telp }}</td>
                                <td>
                                    <a href="{{ route('admin.edit', $a->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('admin.destroy', $a->id) }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin hapus?')"
                                            class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
