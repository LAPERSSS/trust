<?php
require __DIR__ . '/../inc/fungsi.php';

$pelatihan = kueri(SQL_PELATIHAN . 'WHERE p.id = ?', [(int) dariGet('id')])->fetch();
if (!$pelatihan) {
    http_response_code(404);
    exit('Pelatihan tidak ditemukan.');
}

function teksIcs($teks)
{
    $teks = str_replace("\r\n", "\n", (string) $teks);
    return strtr($teks, ['\\' => '\\\\', "\n" => '\n', ',' => '\,', ';' => '\;']);
}

// Format .ics membatasi 75 byte per baris, sisanya disambung di baris berawalan spasi
function lipatBaris($baris)
{
    $hasil = '';
    while (strlen($baris) > 73) {
        $potongan = mb_strcut($baris, 0, 73, 'UTF-8');
        $hasil .= $potongan . "\r\n ";
        $baris = substr($baris, strlen($potongan));
    }
    return $hasil . $baris;
}

$mulai = date('Ymd', strtotime($pelatihan['mulai']));
$sehariSetelahSelesai = date('Ymd', strtotime($pelatihan['selesai'] . ' +1 day'));

$isi = [
    'BEGIN:VCALENDAR',
    'VERSION:2.0',
    'PRODID:-//TRUST//Jadwal Pelatihan//ID',
    'BEGIN:VEVENT',
    'UID:pelatihan-' . $pelatihan['id'] . '@trust.local',
    'DTSTAMP:' . gmdate('Ymd\THis\Z'),
    'DTSTART;VALUE=DATE:' . $mulai,
    'DTEND;VALUE=DATE:' . $sehariSetelahSelesai,
    'SUMMARY:' . teksIcs($pelatihan['nama']),
    'LOCATION:' . teksIcs($pelatihan['lokasi']),
    'DESCRIPTION:' . teksIcs($pelatihan['keterangan']),
    'END:VEVENT',
    'END:VCALENDAR',
];

header('Content-Type: text/calendar; charset=utf-8');
header('Content-Disposition: attachment; filename="pelatihan-' . $pelatihan['id'] . '.ics"');
foreach ($isi as $baris) {
    echo lipatBaris($baris) . "\r\n";
}
