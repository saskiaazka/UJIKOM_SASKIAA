<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Admin;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with('admin')->latest()->get();
        return view('home.penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        $admins = Admin::all();
        return view('home.penjualan.create', compact('admins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'admin_id' => 'required|exists:admins,id',
        ]);

        Penjualan::create([
            'admin_id' => $request->admin_id,
            'tanggal_penjualan' => now(),
            'gambar' => null,
            'jumlah' => 0,
            'total_harga' => 0,
            'diskon' => 0,
            'total_setelah_diskon' => 0,
            'status' => 'Belum Bayar',
        ]);

        return redirect()->route('penjualan.index')
            ->with('success', 'Data penjualan berhasil ditambahkan');
    }

    public function show($id)
    {
        $penjualan = Penjualan::with('detailPenjualan')->findOrFail($id);
        return view('penjualan.show', compact('penjualan'));
    }

    public function print($id)
    {
        $penjualan = Penjualan::with(['admin', 'detailPenjualan'])->findOrFail($id);

        if ($penjualan->status != 'Sudah Bayar') {
            return redirect()->back()->with('error', 'Hanya penjualan yang sudah bayar yang bisa dicetak');
        }

        return view('penjualan.print', compact('penjualan'));
    }
}
