<?php

namespace App\Http\Controllers;

use App\Models\Pelatihan;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function pelatihan(Request $request)
    {
        if ($request->filled('id')) {
            $data = Pelatihan::lengkap()->where('pelatihan.id', $request->integer('id'))->get();
            abort_if($data->isEmpty(), 404);

            return response()->json(['data' => $data]);
        }

        if ($request->filled('q')) {
            $query = Pelatihan::lengkap();
            $daftarKata = array_slice(preg_split('/\s+/', $request->string('q')->trim()->value()), 0, 8);

            foreach ($daftarKata as $kata) {
                $query->whereRaw("CONCAT_WS(' ', pelatihan.nama, pelatihan.lokasi, jenis.nama) LIKE ?",
                    ['%' . addcslashes($kata, '%_\\') . '%']);
            }

            return response()->json(['data' => $query->orderByDesc('mulai')->orderBy('pelatihan.id')->limit(100)->get()]);
        }

        $rentang = validator($request->query(), [
            'mulai' => 'required|date_format:Y-m-d',
            'selesai' => 'required|date_format:Y-m-d|after_or_equal:mulai',
        ]);
        if ($rentang->fails()) {
            return response()->json(['galat' => 'Rentang tanggal tidak valid.'], 400);
        }

        $data = Pelatihan::lengkap()
            ->where('mulai', '<=', $request->query('selesai'))
            ->where('selesai', '>=', $request->query('mulai'))
            ->orderBy('mulai')->orderBy('selesai')->orderBy('pelatihan.id')->get();

        return response()->json(['data' => $data]);
    }

    public function ringkasan(Request $request)
    {
        $tahun = $request->integer('tahun');
        abort_if($tahun < 2000 || $tahun > 2100, 400);

        $awal = "$tahun-01-01";
        $akhir = "$tahun-12-31";
        $jumlah = array_fill(1, 12, 0);

        foreach (Pelatihan::where('mulai', '<=', $akhir)->where('selesai', '>=', $awal)->get() as $p) {
            $dari = (int) date('n', strtotime(max($p->mulai, $awal)));
            $sampai = (int) date('n', strtotime(min($p->selesai, $akhir)));
            for ($bulan = $dari; $bulan <= $sampai; $bulan++) {
                $jumlah[$bulan]++;
            }
        }

        return response()->json(['data' => array_values($jumlah)]);
    }

    public function ics(Request $request)
    {
        $p = Pelatihan::findOrFail($request->integer('id'));
        $teks = fn ($t) => strtr(str_replace("\r\n", "\n", (string) $t),
            ['\\' => '\\\\', "\n" => '\n', ',' => '\,', ';' => '\;']);

        // Format .ics membatasi 75 byte per baris
        $lipat = function (string $baris) {
            $hasil = '';
            while (strlen($baris) > 73) {
                $potongan = mb_strcut($baris, 0, 73, 'UTF-8');
                $hasil .= $potongan . "\r\n ";
                $baris = substr($baris, strlen($potongan));
            }

            return $hasil . $baris;
        };

        $isi = [
            'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//TRUST//Jadwal Pelatihan//ID', 'BEGIN:VEVENT',
            'UID:pelatihan-' . $p->id . '@trust.local',
            'DTSTAMP:' . gmdate('Ymd\THis\Z'),
            'DTSTART;VALUE=DATE:' . date('Ymd', strtotime($p->mulai)),
            'DTEND;VALUE=DATE:' . date('Ymd', strtotime($p->selesai . ' +1 day')),
            'SUMMARY:' . $teks($p->nama),
            'LOCATION:' . $teks($p->lokasi),
            'DESCRIPTION:' . $teks($p->keterangan),
            'END:VEVENT', 'END:VCALENDAR',
        ];

        return response(implode("\r\n", array_map($lipat, $isi)) . "\r\n", 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="pelatihan-' . $p->id . '.ics"',
        ]);
    }

    public function simpanan(Request $request)
    {
        $pengguna = $request->user();
        if (!$pengguna) {
            return response()->json(['galat' => 'Masuk dulu.'], 401);
        }

        $id = $request->integer('id');
        if ($request->input('simpan') == '1') {
            Pelatihan::findOrFail($id);
            $pengguna->simpanan()->syncWithoutDetaching([$id]);
        } else {
            $pengguna->simpanan()->detach($id);
        }

        return response()->json(['ok' => true]);
    }
}
