<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';
    public $timestamps = false;
    protected $fillable = ['nama', 'username', 'sandi', 'peran'];
    protected $hidden = ['sandi'];
    protected $authPasswordName = 'sandi';

    // Tabel pengguna tidak punya kolom remember_token
    public function getRememberTokenName()
    {
        return '';
    }

    public function simpanan()
    {
        return $this->belongsToMany(Pelatihan::class, 'simpanan', 'pengguna_id', 'pelatihan_id');
    }
}
