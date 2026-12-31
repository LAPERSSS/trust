<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use App\Models\Pelatihan;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $hariIni = date('Y-m-d');
        $pengguna = $request->user();
        $berlangsung = Pelatihan::where('mulai', '<=', $hariIni)->where('selesai', '>=', $hariIni)
            ->pluck('penyelenggara')->countBy();

        return view('jadwal', [
            'hariIni' => $hariIni,
            'idTersimpan' => $pengguna ? $pengguna->simpanan()->pluck('pelatihan.id')->all() : [],
            'diBpsdmd' => $berlangsung['bpsdmd'] ?? 0,
            'diKabkota' => $berlangsung['kabkota'] ?? 0,
            'segeraMulai' => Pelatihan::where('mulai', '>', $hariIni)->orderBy('mulai')->orderBy('id')->limit(3)->get(),
            'daftarJenis' => Jenis::orderBy('id')->get(),
        ]);
    }
}
