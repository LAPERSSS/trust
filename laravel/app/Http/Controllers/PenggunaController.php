<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index()
    {
        return view('admin.pengguna', ['daftar' => Pengguna::orderBy('peran')->orderBy('nama')->get()]);
    }

    public function update(Request $request, Pengguna $pengguna)
    {
        if ($pengguna->is($request->user())) {
            return back()->with('kabar', 'Peranmu sendiri hanya bisa diubah admin lain.');
        }
        $pengguna->update($request->validate(['peran' => 'required|in:admin,user']));

        return back()->with('kabar', 'Peran disimpan.');
    }

    public function destroy(Request $request, Pengguna $pengguna)
    {
        if ($pengguna->is($request->user())) {
            return back()->with('kabar', 'Akunmu sendiri tidak bisa dihapus.');
        }
        $pengguna->delete();

        return back()->with('kabar', 'Akun dihapus.');
    }
}
