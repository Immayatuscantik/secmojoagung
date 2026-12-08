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
        <nav>
            <a href="{{ route('owner.dashboard') }}"
               class="{{ request()->routeIs('owner.dashboard') ? 'aktif' : '' }}">Dashboard</a>
            <a href="{{ route('owner.mentor.index') }}"
               class="{{ request()->routeIs('owner.mentor.*') ? 'aktif' : '' }}">Data Mentor</a>
            <a href="{{ route('owner.murid.index') }}"
               class="{{ request()->routeIs('owner.murid.*') ? 'aktif' : '' }}">Data Murid dan Jadwal</a>
            <a href="{{ route('owner.honor') }}"
               class="{{ request()->routeIs('owner.honor*') ? 'aktif' : '' }}">Pengajuan Honor</a>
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