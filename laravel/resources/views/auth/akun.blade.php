@extends('layouts.app')
@section('judul', 'Akun')
@section('isi')
<div class="admin-atas"><h1>{{ auth()->user()->nama }}</h1></div>
<p>Username <strong>{{ auth()->user()->username }}</strong>, masuk sebagai {{ auth()->user()->peran }}.</p>
<h2 class="sub">Ganti kata sandi</h2>
<form method="post" action="{{ route('akun') }}" class="isian sempit">
  @csrf
  @method('PUT')
  <div><label for="lama">Kata sandi lama</label>
    <input type="password" id="lama" name="lama" required></div>
  <div><label for="sandi">Kata sandi baru (minimal 10 karakter)</label>
    <input type="password" id="sandi" name="sandi" minlength="10" maxlength="72" required></div>
  <div><label for="ulang">Ulangi kata sandi baru</label>
    <input type="password" id="ulang" name="ulang" required></div>
  <div class="aksi"><button class="tombol utama">Ganti kata sandi</button></div>
</form>
@endsection
