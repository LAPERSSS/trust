<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Pelatihan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4" style="max-width:640px">
    <h1 class="h3">Tambah Pelatihan</h1>

    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif
    @foreach ($errors->all() as $error)
        <div class="alert alert-danger">{{ $error }}</div>
    @endforeach

    <form method="POST" action="{{ route('pelatihan.store') }}">
        @csrf
        <label>Nama pelatihan</label>
        <input name="nama" class="form-control mb-3" value="{{ old('nama') }}" required>

        <label>Jenis</label>
        <select name="jenis_id" class="form-control mb-3" required>
            <option value="">Pilih jenis</option>
            @foreach ($daftarJenis as $jenis)
                <option value="{{ $jenis->id }}" @selected(old('jenis_id') == $jenis->id)>{{ $jenis->nama }}</option>
            @endforeach
        </select>

        <label>Penyelenggara</label>
        <select name="penyelenggara" class="form-control mb-3">
            <option value="bpsdmd" @selected(old('penyelenggara') === 'bpsdmd')>BPSDMD</option>
            <option value="kabkota" @selected(old('penyelenggara') === 'kabkota')>Kabupaten/Kota</option>
        </select>

        <label>Tanggal mulai</label>
        <input type="date" name="mulai" class="form-control mb-3" value="{{ old('mulai') }}" required>

        <label>Tanggal selesai</label>
        <input type="date" name="selesai" class="form-control mb-3" value="{{ old('selesai') }}" required>

        <label>Lokasi</label>
        <input name="lokasi" class="form-control mb-3" value="{{ old('lokasi') }}">

        <label>Jumlah peserta</label>
        <input type="number" name="peserta" min="1" class="form-control mb-3" value="{{ old('peserta') }}">

        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control mb-3">{{ old('keterangan') }}</textarea>

        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
</body>
</html>