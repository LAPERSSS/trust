@extends('layouts.app')
@section('judul', 'Pengguna')
@section('isi')
<div class="admin-atas"><h1>Pengguna</h1></div>
<div class="tabel">
  <table>
    <thead><tr><th>Nama</th><th>Username</th><th>Terdaftar</th><th>Peran</th></tr></thead>
    <tbody>
      @foreach ($daftar as $p)
      <tr>
        <td>{{ $p->nama }}</td>
        <td>{{ $p->username }}</td>
        <td class="tgl">{{ \App\Support\Tanggal::format($p->dibuat) }}</td>
        <td>
          @if ($p->is(auth()->user()))
            {{ $p->peran }} (kamu)
          @else
            <form method="post" class="aksi-baris" action="{{ route('pengguna.update', $p) }}">
              @csrf
              @method('PUT')
              <select name="peran" aria-label="Peran">
                <option @selected($p->peran === 'user')>user</option>
                <option @selected($p->peran === 'admin')>admin</option>
              </select>
              <button class="tombol">Simpan</button>
            </form>
            <form method="post" class="aksi-baris" action="{{ route('pengguna.destroy', $p) }}"
                  onsubmit="return confirm('Hapus akun ini beserta jadwal simpanannya?')">
              @csrf
              @method('DELETE')
              <button class="tombol bahaya">Hapus</button>
            </form>
          @endif
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
