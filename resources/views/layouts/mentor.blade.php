<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul') - SEC Mojoagung</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @include('partials.pwa')
    @stack('head')
</head>
<body class="tata-letak">
    <aside class="sidebar">
        <div class="identitas">
            <div class="logo">SEC</div>
            <strong>SEC Mojoagung</strong>
        </div>
        <div class="nama-pengguna">Mentor:<br><strong>{{ auth()->user()->nama }}</strong></div>
        <nav>
            <a href="{{ route('mentor.job') }}"
               class="{{ request()->routeIs('mentor.job*') ? 'aktif' : '' }}">Daftar Job</a>
            <a href="{{ route('mentor.absensi') }}"
               class="{{ request()->routeIs('mentor.absensi*') ? 'aktif' : '' }}">Absensi</a>
            <a href="{{ route('mentor.murid') }}"
               class="{{ request()->routeIs('mentor.murid') ? 'aktif' : '' }}">Murid Saya</a>
            <a href="{{ route('mentor.honor') }}"
               class="{{ request()->routeIs('mentor.honor*') ? 'aktif' : '' }}">Status Honor</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="keluar">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </aside>

    <main class="konten">
        @if (session('sukses')) <div class="notif sukses">{{ session('sukses') }}</div> @endif
        @if (session('gagal'))  <div class="notif gagal">{{ session('gagal') }}</div>  @endif
        @if (session('pesan'))  <div class="notif gagal">{{ session('pesan') }}</div>  @endif

        @yield('isi')
    </main>

    @stack('script')
</body>
</html>