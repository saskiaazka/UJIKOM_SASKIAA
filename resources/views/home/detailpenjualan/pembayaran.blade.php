@extends('layouts.master')
@section('title', 'Pembayaran')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center mb-4">
                    <i class="mdi mdi-cash-register"></i> Halaman Pembayaran
                </h4>

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <!-- Info Transaksi -->
                <div class="mb-4 p-3 border rounded bg-light">
                    <div class="row">
                        <div class="col-6">
                            <p class="mb-1"><strong>Tanggal:</strong></p>
                            <p>{{ \Carbon\Carbon::parse($penjualan->tanggal_penjualan)->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-6 text-right">
                            <p class="mb-1"><strong>Kasir:</strong></p>
                            <p>{{ $penjualan->admin->nama }}</p>
                        </div>
                    </div>
                </div>

                <!-- Daftar Item -->
                <h5 class="mb-3">Detail Pembelian</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>Nama Minuman</th>
                                <th class="text-center">Harga</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($penjualan->detailPenjualan as $detail)
                            <tr>
                                <td>{{ $detail->minuman->nama }}</td>
                                <td class="text-center">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $detail->jumlah }}</td>
                                <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-light">
                                <td colspan="3" class="text-right"><strong>Total Harga:</strong></td>
                                <td class="text-right"><strong>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</strong></td>
                            </tr>
                            @if($penjualan->diskon > 0)
                            <tr>
                                <td colspan="3" class="text-right">Diskon ({{ $penjualan->diskon }}%):</td>
                                <td class="text-right text-danger">
                                    - Rp {{ number_format($penjualan->total_harga * $penjualan->diskon / 100, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endif
                            <tr class="bg-success text-white">
                                <td colspan="3" class="text-right"><h5 class="mb-0">Total Setelah Diskon:</h5></td>
                                <td class="text-right"><h5 class="mb-0">Rp {{ number_format($penjualan->total_setelah_diskon, 0, ',', '.') }}</h5></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Form Pembayaran -->
                <div class="border rounded p-4 bg-light">
                    <form action="{{ route('detailpenjualan.prosesbayar', $penjualan->id) }}" method="POST" id="formPembayaran">
                        @csrf

                        <div class="form-group">

                                     <div class="form-group">
                            <label class="h5">Diskon</label>
                            <div class="input-group input-group-lg">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">%</span>
                                </div>
                                <input type="number" id="diskon" class="form-control form-control-lg bg-white" readonly value="0">
                            </div>
                        </div>

                            <label class="h5">Bayar <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="text" name="bayar" id="bayar"
                                       class="form-control form-control-lg @error('bayar') is-invalid @enderror"
                                       placeholder="0"
                                       value="{{ old('bayar') }}"
                                       autocomplete="off"
                                       required>
                                @error('bayar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="form-group">
                            <label class="h5">Kembalian</label>
                            <div class="input-group input-group-lg">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="text" id="kembalian" class="form-control form-control-lg bg-white" readonly value="">
                            </div>
                        </div>

                        <!-- Tombol Nominal Cepat -->
                        <div class="mb-3">
                            <label class="d-block mb-2">Nominal Cepat:</label>
                            <button type="button" class="btn btn-outline-primary btn-nominal" data-nominal="50000">50.000</button>
                            <button type="button" class="btn btn-outline-primary btn-nominal" data-nominal="100000">100.000</button>
                            <button type="button" class="btn btn-outline-primary btn-nominal" data-nominal="150000">150.000</button>
                            <button type="button" class="btn btn-outline-primary btn-nominal" data-nominal="200000">200.000</button>
                            <button type="button" class="btn btn-outline-info btn-nominal" data-nominal="{{ $penjualan->total_setelah_diskon }}">Uang Pas</button>
                        </div>

                        <div class="row mt-4">
                            <div class="col-6">
                                <a href="{{ route('detailpenjualan.index', $penjualan->id) }}" class="btn btn-secondary btn-lg btn-block">
                                    <i class="mdi mdi-arrow-left"></i> Kembali
                                </a>
                            </div>
                            <div class="col-6">
                                <button type="submit" class="btn btn-success btn-lg btn-block" id="btnBayar" disabled>
                                    <i class="mdi mdi-check"></i> Proses Pembayaran
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection



@push('scripts')
<script>
const totalSetelahDiskon = {{ $penjualan->total_setelah_diskon }};
const bayarInput = document.getElementById('bayar');
const kembalianInput = document.getElementById('kembalian');
const btnBayar = document.getElementById('btnBayar');

// Format number to Rupiah
function formatRupiah(angka) {
    return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Remove format from string
function unformatRupiah(angka) {
    return parseInt(angka.replace(/\./g, '')) || 0;
}

// Calculate kembalian
function hitungKembalian() {
    const bayar = unformatRupiah(bayarInput.value);
    const kembalian = bayar - totalSetelahDiskon;

    if (bayar >= totalSetelahDiskon) {
        kembalianInput.value = formatRupiah(kembalian);
        btnBayar.disabled = false;
        btnBayar.classList.remove('btn-secondary');
        btnBayar.classList.add('btn-success');
    } else {
        kembalianInput.value = '0';
        btnBayar.disabled = true;
        btnBayar.classList.remove('btn-success');
        btnBayar.classList.add('btn-secondary');
    }
}

// Format input as user types
bayarInput.addEventListener('input', function(e) {
    let value = unformatRupiah(this.value);
    this.value = formatRupiah(value);
    hitungKembalian();
});

// Tombol nominal cepat
document.querySelectorAll('.btn-nominal').forEach(button => {
    button.addEventListener('click', function() {
        const nominal = this.getAttribute('data-nominal');
        bayarInput.value = formatRupiah(nominal);
        hitungKembalian();
        bayarInput.focus();
    });
});

// Submit form
document.getElementById('formPembayaran').addEventListener('submit', function(e) {
    // Convert formatted value to plain number
    const plainValue = unformatRupiah(bayarInput.value);
    bayarInput.value = plainValue;
});

// Auto focus on load
window.addEventListener('load', function() {
    bayarInput.focus();
});
</script>
@endpush
