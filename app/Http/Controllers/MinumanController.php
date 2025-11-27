<?php
namespace App\Http\Controllers;

use App\Models\Minuman;
use Illuminate\Http\Request;

class MinumanController extends Controller
{
    public function index()
    {
        $minuman = Minuman::all();
        return view('home.minuman.index', compact('minuman'));
    }

    public function create()
    {
        return view('home.minuman.create');
    }

    public function store(Request $request)
    {
       $request->validate([
    'nama' => 'required',
    'harga' => 'required|integer',
    'stok' => 'required|integer|min:0',
    'gambar' => 'image|mimes:png,jpg,jpeg|max:2048'
]);

        $filename = null;

        if ($request->hasFile('gambar')) {
            $filename = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/minuman'), $filename);
        }

      Minuman::create([
    'nama'   => $request->nama,
    'harga'  => $request->harga,
    'stok'   => $request->stok,
    'gambar' => $filename
]);


        return redirect()->route('minuman.index');
    }

    public function edit($id)
    {
        $minuman = Minuman::findOrFail($id);
        return view('home.minuman.edit', compact('minuman'));
    }

    public function update(Request $request, $id)
    {
        $minuman = Minuman::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'harga' => 'required|integer',
            'gambar' => 'image|mimes:png,jpg,jpeg|max:2048'
        ]);

        $filename = $minuman->gambar;

        if ($request->hasFile('gambar')) {
            if ($minuman->gambar && file_exists(public_path('uploads/minuman/' . $minuman->gambar))) {
                unlink(public_path('uploads/minuman/' . $minuman->gambar));
            }

            $filename = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/minuman'), $filename);
        }

        $minuman->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'gambar' => $filename
        ]);

        return redirect()->route('minuman.index');
    }

    // Tambahkan method baru untuk tambah stok
    public function tambahStok(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        $minuman = Minuman::findOrFail($id);
        $minuman->stok += $request->jumlah;
        $minuman->save();

        return redirect()->route('minuman.index')
            ->with('success', "Stok {$minuman->nama} berhasil ditambah {$request->jumlah}");
    }

    public function destroy($id)
    {
        $minuman = Minuman::findOrFail($id);

        if ($minuman->gambar && file_exists(public_path('uploads/minuman/' . $minuman->gambar))) {
            unlink(public_path('uploads/minuman/' . $minuman->gambar));
        }

        $minuman->delete();

        return redirect()->route('minuman.index');
    }
}
