<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function edit($id)
    {
        // Ambil data user
        $user = \App\Models\User::findOrFail($id);

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request, $id)
{
    $user = \App\Models\User::findOrFail($id);

    $user->update($request->only(['nama', 'nipp', 'alamat', 'email']));

    return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui!');
}


    public function editPassword($id)
    {
        $user = \App\Models\User::findOrFail($id);

        return view('profile.password', compact('user'));
    }

public function updatePassword(Request $request, $id)
{
    $user = \App\Models\User::findOrFail($id);

    $request->validate([
        'password' => 'required|confirmed|min:6',
    ]);

    // Simpan password biasa (plaintext)
    $user->password = $request->password; 
    $user->save();

    return redirect()->route('profile')->with('success', 'Password berhasil diubah!');
}


    public function index()
{
    $users = \App\Models\User::all(); // atau kalau cuma 1 user, ambil Auth::user()
    return view('profile.index', compact('users'));
    
}

public function show()
{
    $user = Auth::user();
    return view('profile.index', compact('user'));
}


}
