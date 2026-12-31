@extends('layouts.app')
@section('judul', $pelatihan->exists ? 'Ubah pelatihan' : 'Tambah pelatihan')
@section('isi')
<div class="admin-atas"><h1>{{ $pelatihan->exists ? 'Ubah pelatihan' : 'Tambah pelatihan' }}</h1></div>
<form method="post" class="isian" action="{{ $pelatihan->exists ? route('pelatihan.update', $pelatihan) : route('pelatihan.store') }}">
  @csrf
  @if ($pelatihan->exists) @method('PUT') @endif
  <div>
    <label for="nama">Nama pelatihan</label>
    <input id="nama" name="nama" maxlength="255" value="{{ old('nama', $pelatihan->nama) }}" required>
  </div>
  <div class="separuh">
    <label for="jenis_id">Jenis</label>
    <select id="jenis_id" name="jenis_id" required>
      <option value="">Pilih jenis</option>
      @foreach ($daftarJenis as $jenis)
      <option value="{{ $jenis->id }}" @selected(old('jenis_id', $pelatihan->jenis_id) == $jenis->id)>{{ $jenis->nama }}</option>
      @endforeach
    </select>
  </div>
  <div class="separuh">
    <label for="penyelenggara">Penyelenggara</label>
    <select id="penyelenggara" name="penyelenggara">
      @foreach (\App\Models\Pelatihan::PENYELENGGARA as $kode => $nama)
      <option value="{{ $kode }}" @selected(old('penyelenggara', $pelatihan->penyelenggara) === $kode)>{{ $nama }}</option>
      @endforeach
    </select>
  </div>
  <div class="separuh">
    <label for="mulai">Tanggal mulai</label>
    <input type="date" id="mulai" name="mulai" value="{{ old('mulai', $pelatihan->mulai) }}" required>
  </div>
  <div class="separuh">
    <label for="selesai">Tanggal selesai</label>
    <input type="date" id="selesai" name="selesai" value="{{ old('selesai', $pelatihan->selesai) }}" required>
  </div>
  <div class="separuh">
    <label for="lokasi">Lokasi</label>
    <input id="lokasi" name="lokasi" maxlength="100" list="daftar-lokasi" value="{{ old('lokasi', $pelatihan->lokasi) }}">
    <datalist id="daftar-lokasi">
      @foreach ($daftarLokasi as $lokasi)<option value="{{ $lokasi }}">@endforeach
    </datalist>
  </div>
  <div class="separuh">
    <label for="peserta">Jumlah peserta (opsional)</label>
    <input type="number" id="peserta" name="peserta" min="1" max="65535" value="{{ old('peserta', $pelatihan->peserta) }}">
  </div>
  <div>
    <label for="keterangan">Keterangan (opsional)</label>
    <textarea id="keterangan" name="keterangan" rows="4">{{ old('keterangan', $pelatihan->keterangan) }}</textarea>
  </div>
  <div class="aksi">
    <button class="tombol utama">Simpan</button>
    <a class="tombol" href="{{ route('pelatihan.index') }}">Batal</a>
  </div>
</form>
@if ($pelatihan->exists)
<form method="post" class="hapus" action="{{ route('pelatihan.destroy', $pelatihan) }}"
      onsubmit="return confirm('Hapus pelatihan ini? Tindakan ini tidak bisa dibatalkan.')">
  @csrf
  @method('DELETE')
  <button class="tombol bahaya">Hapus pelatihan</button>
</form>
@endif
@endsection
