@extends('layouts.app')
@section('judul', 'Kelola jadwal')
@section('isi')
<div class="admin-atas">
  <h1>Kelola jadwal</h1>
  <a class="tombol utama" href="{{ route('pelatihan.create') }}">Tambah pelatihan</a>
</div>
<form class="admin-cari cari">
  <input type="search" name="q" value="{{ $cari }}" placeholder="Cari nama atau lokasi" aria-label="Cari">
  <button class="tombol">Cari</button>
</form>
<div class="tabel">
  <table>
    <thead><tr><th>Pelatihan</th><th>Tanggal</th><th>Lokasi</th><th>Peserta</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse ($daftar as $p)
      <tr>
        <td><span class="tanda" style="background:{{ $p->warna }}"></span>{{ $p->nama }}</td>
        <td class="tgl">{{ \App\Support\Tanggal::rentang($p->mulai, $p->selesai) }}</td>
        <td>{{ $p->lokasi ?: '–' }}</td>
        <td>{{ $p->peserta ?? '–' }}</td>
        <td><a href="{{ route('pelatihan.edit', $p->id) }}">Ubah</a></td>
      </tr>
      @empty
      <tr><td colspan="5">Tidak ada pelatihan yang cocok.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
