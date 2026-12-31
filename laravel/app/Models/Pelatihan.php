<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelatihan extends Model
{
    public const PENYELENGGARA = ['bpsdmd' => 'BPSDMD', 'kabkota' => 'Kabupaten/Kota'];

    protected $table = 'pelatihan';
    public $timestamps = false;
    protected $fillable = [
        'nama', 'jenis_id', 'penyelenggara', 'mulai',
        'selesai', 'peserta', 'lokasi', 'keterangan',
    ];

    // Data pelatihan beserta nama dan warna jenisnya
    public function scopeLengkap($query)
    {
        return $query->join('jenis', 'jenis.id', '=', 'pelatihan.jenis_id')->select(
            'pelatihan.id', 'pelatihan.nama', 'pelatihan.jenis_id', 'jenis.nama as jenis', 'jenis.warna',
            'pelatihan.penyelenggara', 'pelatihan.mulai', 'pelatihan.selesai',
            'pelatihan.peserta', 'pelatihan.lokasi', 'pelatihan.keterangan'
        );
    }
}
