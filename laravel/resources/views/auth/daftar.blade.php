@extends('layouts.app')
@section('judul', $adminPertama ? 'Buat admin pertama' : 'Daftar akun')
@section('isi')
<div class="admin-atas"><h1>{{ $adminPertama ? 'Buat admin pertama' : 'Daftar akun' }}</h1></div>
<form method="post" action="{{ route('daftar') }}" class="isian sempit">
  @csrf
  <div><label for="nama">Nama lengkap</label>
    <input id="nama" name="nama" value="{{ old('nama') }}" maxlength="100" required autofocus></div>
  <div><label for="username">Username</label>
    <input id="username" name="username" value="{{ old('username') }}" maxlength="50" required></div>
  <div><label for="sandi">Kata sandi (minimal 10 karakter)</label>
    <input type="password" id="sandi" name="sandi" minlength="10" maxlength="72" required></div>
  <div><label for="ulang">Ulangi kata sandi</label>
    <input type="password" id="ulang" name="ulang" required></div>
  <div class="aksi"><button class="tombol utama">{{ $adminPertama ? 'Buat admin' : 'Daftar' }}</button></div>
</form>
@endsection
