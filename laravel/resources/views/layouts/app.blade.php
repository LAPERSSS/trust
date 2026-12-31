<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('judul') - TRUST</title>
  <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
<header class="admin-kepala">
  <div class="wadah">
    <strong>TRUST (prototipe)</strong>
    <a href="{{ route('jadwal') }}">Lihat jadwal</a>
    <nav class="menu" aria-label="Akun">@include('layouts.menu')</nav>
  </div>
</header>
<main class="wadah admin">
  @if (session('kabar'))
    <p class="kabar" role="status">{{ session('kabar') }}</p>
  @endif
  @if ($errors->any())
    <div class="galat" role="alert"><ul>
      @foreach ($errors->all() as $pesan)<li>{{ $pesan }}</li>@endforeach
    </ul></div>
  @endif
  @yield('isi')
</main>
</body>
</html>
