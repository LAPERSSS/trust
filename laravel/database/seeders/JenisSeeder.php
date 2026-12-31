<?php

namespace Database\Seeders;

use App\Models\Jenis;
use Illuminate\Database\Seeder;

class JenisSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Kepemimpinan', 'Dasar & fungsional', 'Teknis', 'Rekognisi (RPL)'] as $nama) {
            Jenis::firstOrCreate(['nama' => $nama]);
        }
    }
}