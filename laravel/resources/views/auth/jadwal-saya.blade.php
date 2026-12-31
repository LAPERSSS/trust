@extends('layouts.app')
@section('judul', 'Jadwal saya')
@section('isi')
<div class="admin-atas">
  <h1>Jadwal saya</h1>
  <a class="tombol" href="{{ route('jadwal') }}">Cari pelatihan</a>
</div>
@if ($semua->isEmpty())
  <p>Belum ada pelatihan yang disimpan.</p>
@endif
@foreach (['Berlangsung dan akan datang' => $akanDatang, 'Sudah selesai' => $sudahSelesai] as $judul => $daftar)
  @if ($daftar->isNotEmpty())
    <h2 class="sub">{{ $judul }} ({{ $daftar->count() }})</h2>
    <div class="daftar">
      @foreach ($daftar as $p)
      <div class="baris-simpan">
        <a class="butir" href="{{ route('jadwal', ['id' => $p->id]) }}">
          <span class="butir-nama">{{ $p->nama }}</span>
          <span class="butir-rinci">{{ \App\Support\Tanggal::rentang($p->mulai, $p->selesai) }} {{ $p->lokasi ? '· ' . $p->lokasi : '' }}</span>
        </a>
        <form method="post" action="{{ route('jadwal-saya.hapus', $p->id) }}">
          @csrf
          @method('DELETE')
          <button class="tombol">Hapus</button>
        </form>
      </div>
      @endforeach
    </div>
  @endif
@endforeach
@endsection
