@auth
    @can('admin')
        <a href="{{ route('pelatihan.index') }}">Kelola jadwal</a>
        <a href="{{ route('pengguna.index') }}">Pengguna</a>
    @endcan
    <a href="{{ route('jadwal-saya') }}">Jadwal saya</a>
    <a href="{{ route('akun') }}">Akun</a>
    <form method="post" action="{{ route('keluar') }}">@csrf<button>Keluar</button></form>
@else
    <a href="{{ route('login') }}">Masuk</a>
    <a href="{{ route('daftar') }}">Daftar</a>
@endauth
