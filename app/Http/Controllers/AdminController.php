<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Menampilkan semua data admin.
     */
    public function index()
    {
        $admin = Admin::all();
        return view('home.admin.index', compact('admin'));
    }

    /**
     * Menampilkan form tambah admin.
     */
    public function create()
    {
        return view('home.admin.create');
    }

    /**
     * Menyimpan data admin baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'email'     => 'required|email|unique:admins,email',
            'password'  => 'required|min:5',
            'alamat'    => 'required|string',
            'no_telp'   => 'required|string|max:20',
        ]);

        Admin::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
        ]);

       return redirect()->route('admin.index')->with('success', 'Admin berhasil ditambahkan!');

    }

    /**
     * Menampilkan form edit admin.
     */
    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return view('home.admin.edit', compact('admin'));
    }

    /**
     * Update data admin.
     */
    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $request->validate([
            'nama'      => 'required|string|max:255',
            'email'     => 'required|email|unique:admins,email,' . $admin->id,
            'alamat'    => 'required|string',
            'no_telp'   => 'required|string|max:20',
        ]);

        $data = [
            'nama' => $request->nama,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
        ];

        // Jika password diisi, update password
        if ($request->password) {
            $data['password'] = bcrypt($request->password);
        }

        $admin->update($data);

        return redirect()->route('admin.index')->with('success', 'Admin berhasil diupdate!');
    }

    /**
     * Menghapus data admin.
     */
    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();

        return redirect()->route('admin.index')->with('success', 'Admin berhasil dihapus!');
    }

}
