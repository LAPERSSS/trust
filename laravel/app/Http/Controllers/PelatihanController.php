<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use App\Models\Pelatihan;
use Illuminate\Http\Request;

class PelatihanController extends Controller
{
    // READ
    public function index(Request $request)
    {
        $cari = $request->string('q')->trim()->value();
        $daftar = Pelatihan::lengkap()
            ->whereRaw("CONCAT_WS(' ', pelatihan.nama, pelatihan.lokasi) LIKE ?", ['%' . addcslashes($cari, '%_\\') . '%'])
            ->orderByDesc('mulai')->orderByDesc('pelatihan.id')->limit(200)->get();

        return view('admin.index', compact('daftar', 'cari'));
    }

    // CREATE
    public function create()
    {
        return $this->form(new Pelatihan(['penyelenggara' => 'bpsdmd']));
    }

    public function store(Request $request)
    {
        Pelatihan::create($this->validasi($request));

        return redirect()->route('pelatihan.index')->with('kabar', 'Pelatihan disimpan.');
    }

    // UPDATE
    public function edit(Pelatihan $pelatihan)
    {
        return $this->form($pelatihan);
    }

    public function update(Request $request, Pelatihan $pelatihan)
    {
        $pelatihan->update($this->validasi($request));

        return redirect()->route('pelatihan.index')->with('kabar', 'Pelatihan disimpan.');
    }

    // DELETE
    public function destroy(Pelatihan $pelatihan)
    {
        $pelatihan->delete();

        return redirect()->route('pelatihan.index')->with('kabar', 'Pelatihan dihapus.');
    }

    private function form(Pelatihan $pelatihan)
    {
        return view('admin.form', [
            'pelatihan' => $pelatihan,
            'daftarJenis' => Jenis::orderBy('id')->get(),
            'daftarLokasi' => Pelatihan::where('lokasi', '<>', '')->distinct()->orderBy('lokasi')->pluck('lokasi'),
        ]);
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis_id' => 'required|exists:jenis,id',
            'penyelenggara' => 'required|in:bpsdmd,kabkota',
            'mulai' => 'required|date_format:Y-m-d',
            'selesai' => 'required|date_format:Y-m-d|after_or_equal:mulai',
            'peserta' => 'nullable|integer|between:1,65535',
            'lokasi' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string|max:5000',
        ]);
        $data['lokasi'] ??= '';

        return $data;
    }
}
