<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mode Pemeliharaan — E-Learning SMKN 2 Kota Mojokerto</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body data-role="Murid" style="display:flex; align-items:center; justify-content:center; min-height:100vh; padding:24px;">
    <div class="card" style="max-width: 440px; text-align:center; padding: 36px 28px;">
        <img src="{{ asset('images/logo-smkn2.png') }}" alt="Logo" style="width:68px; height:68px; object-fit:contain; margin-bottom:16px;">
        <h1 class="page-title" style="font-size:20px; margin-bottom:8px;">Sistem Sedang Dalam Pemeliharaan</h1>
        <p class="page-subtitle" style="margin-bottom: 22px;">
            Akses akun Murid dinonaktifkan sementara oleh Admin {{ $sekolah->nama_sekolah ?? 'SMK Negeri 2 Kota Mojokerto' }}. Silakan coba beberapa saat lagi.
        </p>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary">Kembali ke Halaman Login</button>
        </form>
    </div>
</body>
</html>
