<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Minuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailPenjualanController extends Controller
{
    public function index()
    {
         $detailpenjualan = DetailPenjualan:: all();
        return view('home.detailpenjualan.index', compact('detailpenjualan'));
    }

     public function create()
    {
        $minumans = Minuman::all();
        return view('home.detailpenjualan.create', compact('minumans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'minuman_id' => 'required|exists:minuman,id',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'required|integer',
            'subtotal' => 'required|integer'
        ]);


        $minuman = Minuman::findOrFail($request->minuman_id);

        // CEK STOK
        if ($minuman->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi! Stok tersedia: ' . $minuman->stok);
        }

        DB::beginTransaction();
        
            // KURANGI STOK
            $minuman->stok -= $request->jumlah;
            $minuman->save();

            // Simpan detail penjualan
            DetailPenjualan::create([
                'penjualan_id' => $penjualan_id,
                'minuman_id' => $request->minuman_id,
                'jumlah' => $request->jumlah,
                'harga' => $minuman->harga,
                'subtotal' => $minuman->harga * $request->jumlah
            ]);

            return redirect()->route('detailpenjualan.index')
            ->with('success', 'Data penjualan berhasil ditambahkan');

    }

    // HAPUS method destroy yang pertama, PAKAI yang ini saja
    public function destroy($penjualan_id, $id)
    {
        $penjualan = Penjualan::findOrFail($penjualan_id);

        // Cek status penjualan
        if ($penjualan->status == 'Sudah Bayar') {
            return redirect()->back()->with('error', 'Penjualan sudah dibayar, tidak bisa dihapus item');
        }

        DB::beginTransaction();
        try {
            $detail = DetailPenjualan::findOrFail($id);

            // Kembalikan stok minuman
            $detail->minuman->increment('stok', $detail->jumlah);

            // Hapus detail
            $detail->delete();

            // Update penjualan (hitung ulang)
            $this->updatePenjualan($penjualan_id);

            DB::commit();
            return redirect()->back()->with('success', 'Item berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function updateDiskon(Request $request, $penjualan_id)
    {
        $request->validate([
            'diskon' => 'required|numeric|min:0|max:99',
        ], [
            'diskon.max' => 'Diskon maksimal 99%'
        ]);

        $penjualan = Penjualan::findOrFail($penjualan_id);

        if ($penjualan->status == 'Sudah Bayar') {
            return redirect()->back()->with('error', 'Penjualan sudah dibayar, tidak bisa diubah diskon');
        }

        // Update diskon
        $penjualan->update(['diskon' => $request->diskon]);

        // Hitung ulang total setelah diskon
        $this->updatePenjualan($penjualan_id);

        return redirect()->back()->with('success', 'Diskon berhasil diupdate');
    }

    public function showPembayaran($penjualan_id)
    {
        $penjualan = Penjualan::with(['admin', 'detailPenjualan.minuman'])->findOrFail($penjualan_id);

        // Cek apakah ada item
        if ($penjualan->detailPenjualan->count() == 1) {
            return redirect()->with('error', 'Tidak ada item untuk dibayar');
        }

        //bayar
        // if ($penjualan->detailpenjualan == 'sudah di isi')
            // return redirect()->route('detailpenjualan.pembayaran');

        // Cek status
        if ($penjualan->status == 'Sudah Bayar') {
            return redirect()->route('penjualan.index')->with('error', 'Penjualan sudah dibayar');
        }

        return view('home.detailpenjualan.pembayaran', compact('penjualan'));
    }

    public function prosesPembayaran(Request $request, $penjualan_id)
    {
        $request->validate([
            'bayar' => 'required|numeric|min:0',
        ], [
            'bayar.required' => 'Jumlah bayar harus diisi',
            'bayar.numeric' => 'Jumlah bayar harus berupa angka',
            'bayar.min' => 'Jumlah bayar tidak valid',
        ]);


        $penjualan = Penjualan::findOrFail($penjualan_id);

        // Validasi pembayaran tidak kurang dari total
        if ($request->bayar < $penjualan->total_setelah_diskon) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Jumlah bayar kurang dari total yang harus dibayar');
        }

        // Update status menjadi Sudah Bayar
        $penjualan->update(['status' => 'Sudah Bayar']);

        return redirect()->route('penjualan.index')
            ->with('success', 'Pembayaran berhasil diproses');
    }

    private function updatePenjualan($penjualan_id)
    {
        $penjualan = Penjualan::with('detailPenjualan')->findOrFail($penjualan_id);

        // Hitung total jumlah item
        $totalJumlah = $penjualan->detailPenjualan->sum('jumlah');

        // Hitung total harga
        $totalHarga = $penjualan->detailPenjualan->sum('subtotal');

        // Hitung total setelah diskon
        $diskon = $penjualan->diskon;
        $totalSetelahDiskon = $totalHarga - ($totalHarga * $diskon / 100);

        // Update gambar dari minuman pertama (jika ada)
        $gambar = $penjualan->detailPenjualan->first()->minuman->gambar ?? null;

        // Update penjualan
        $penjualan->update([
            'jumlah' => $totalJumlah,
            'total_harga' => $totalHarga,
            'total_setelah_diskon' => $totalSetelahDiskon,
            'gambar' => $gambar,
        ]);
    }

    public function show($penjualan_id)
{
    $penjualan = Penjualan::with('detailPenjualan.minuman')->findOrFail($penjualan_id);

    $minumans = Minuman::all();

    return view('home.detailpenjualan.index', compact('penjualan', 'minumans'));
}
}

