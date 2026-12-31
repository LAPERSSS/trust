<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AkunController extends Controller
{
    public function index()
    {
        return view('auth.akun');
    }

    public function gantiSandi(Request $request)
    {
        $data = $request->validate([
            'lama' => 'required|current_password',
            'sandi' => 'required|string|min:10|max:72|same:ulang',
        ]);
        $request->user()->update(['sandi' => Hash::make($data['sandi'])]);

        return back()->with('kabar', 'Kata sandi diganti. Perangkat lain otomatis keluar.');
    }

    public function jadwalSaya(Request $request)
    {
        $semua = $request->user()->simpanan()->orderBy('mulai')->get();
        [$sudahSelesai, $akanDatang] = $semua->partition(fn ($p) => $p->selesai < date('Y-m-d'));

        return view('auth.jadwal-saya', compact('semua', 'akanDatang', 'sudahSelesai'));
    }

    public function hapusSimpanan(Request $request, int $id)
    {
        $request->user()->simpanan()->detach($id);

        return back()->with('kabar', 'Pelatihan dihapus dari jadwalmu.');
    }
}
