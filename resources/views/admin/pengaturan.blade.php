@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Pengaturan</h1>
        <p class="page-subtitle">Atur profil admin, keamanan, dan notifikasi</p>
    </div>
</div>

<div class="equal-two-col" style="align-items: start;">
    <!-- Form Profil Admin -->
    <div class="card">
        <div class="card-title" style="margin-bottom: 16px;">Profil Admin</div>
        <form action="{{ route('profil.update') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>

    <!-- Keamanan dan Notifikasi -->
    <div class="card">
        <div class="card-title" style="margin-bottom: 10px;">Keamanan dan Notifikasi</div>
        <form action="{{ route('pengaturan.update') }}" method="POST" id="pengaturanToggleForm">
            @csrf
            <div class="info-row">
                <div>
                    <div class="cell-main">Notifikasi email</div>
                    <div class="cell-sub">Ringkasan aktivitas harian</div>
                </div>
                <label class="switch">
                    <input type="checkbox" name="notifikasi_email" value="1" {{ $sekolah->notifikasi_email ? 'checked' : '' }} onchange="this.form.submit()">
                    <span class="slider"></span>
                </label>
            </div>

            <div class="info-row">
                <div>
                    <div class="cell-main">Notifikasi sistem</div>
                    <div class="cell-sub">Pemberitahuan di dashboard</div>
                </div>
                <label class="switch">
                    <input type="checkbox" name="notifikasi_sistem" value="1" {{ $sekolah->notifikasi_sistem ? 'checked' : '' }} onchange="this.form.submit()">
                    <span class="slider"></span>
                </label>
            </div>

            <div class="info-row">
                <div>
                    <div class="cell-main">Mode pemeliharaan</div>
                    <div class="cell-sub">Nonaktifkan akses murid sementara</div>
                </div>
                <label class="switch">
                    <input type="checkbox" name="mode_pemeliharaan" value="1" {{ $sekolah->mode_pemeliharaan ? 'checked' : '' }} onchange="this.form.submit()">
                    <span class="slider"></span>
                </label>
            </div>
        </form>
    </div>
</div>
@endsection
