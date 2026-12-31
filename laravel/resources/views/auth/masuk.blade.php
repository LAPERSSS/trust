@extends('layouts.app')
@section('judul', 'Masuk')
@section('isi')
<div class="admin-atas"><h1>Masuk</h1></div>
<form method="post" action="{{ route('login') }}" class="isian sempit">
  @csrf
  <div><label for="username">Username</label>
    <input id="username" name="username" value="{{ old('username') }}" maxlength="50" required autofocus></div>
  <div><label for="sandi">Kata sandi</label>
    <input type="password" id="sandi" name="sandi" required></div>
  <div class="aksi"><button class="tombol utama">Masuk</button></div>
  <p>Belum punya akun? <a href="{{ route('daftar') }}">Daftar</a></p>
</form>
@endsection
