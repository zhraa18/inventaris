<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // pastikan model User sudah sesuai dengan tb_user

class UsersController extends Controller
{
    // List User
    public function index()
    {
        $users = User::all();
        return view('superadmin.users.index', compact('users'));
    }

    // Form Tambah User
    public function create()
    {
        return view('superadmin.users.create');
    }

    // Simpan User Baru
    public function store(Request $request)
    {
        $request->validate([
            'nipp' => 'required|unique:tb_user',
            'nama' => 'required',
            'email' => 'required|email|unique:tb_user',
            'password' => 'required',
            'role' => 'required',
        ]);

        User::create([
            'nipp' => $request->nipp,
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => $request->password, // ⚠️ disimpan biasa (TIDAK bcrypt)
            'role' => $request->role,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    // Form Edit
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('superadmin.users.edit', compact('user'));
    }

    // Update Data
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nipp' => 'required|unique:tb_user,nipp,'.$id,
            'nama' => 'required',
            'email' => 'required|email|unique:tb_user,email,'.$id,
            'role' => 'required',
        ]);

        $user->update([
            'nipp' => $request->nipp,
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => $request->password, // bisa kosong kalau tidak ganti
            'role' => $request->role,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    // Hapus User
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
