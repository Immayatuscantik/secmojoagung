<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SEC Mojoagung</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @include('partials.pwa')
</head>
<body class="halaman-login">
    <div class="login-kiri">
        <div class="identitas">
            <img src="{{ asset('images/logo.png') }}" alt="Logo SEC Mojoagung" class="logo-gambar">
            <strong>SEC Smart Effective Course</strong>
        </div>
        <h1>Sistem Manajemen dan Monitoring Pembelajaran</h1>
        <p>Pantau perkembangan murid, rekam absensi mentor, dan kelola honor mentor dalam satu sistem.</p>
        <small>Mojoagung, Jombang</small>
    </div>

    <div class="login-kanan">
        <form method="POST" action="{{ route('login.proses') }}" class="kartu-login">
            @csrf
            <h2>Masuk</h2>
            <p class="sub">Digunakan oleh owner dan mentor dengan akun yang terdaftar.</p>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com">

            <label for="password">Kata sandi</label>
            <input type="password" id="password" name="password" placeholder="••••••••">

            @if ($errors->any())
                <div class="pesan-error">{{ $errors->first() }}</div>
            @endif

            <button type="submit">Masuk</button>
            <p class="catatan">Lupa kata sandi? Hubungi owner untuk mengatur ulang akun.</p>
        </form>
    </div>
</body>
</html>