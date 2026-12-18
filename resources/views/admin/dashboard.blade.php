@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard Admin</h1>
        <p class="page-subtitle">Ringkasan E-Learning {{ $sekolah->nama_sekolah ?? 'SMK Negeri 2 Kota Mojokerto' }}</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon-box">👥</div>
        <div class="stat-label">Total Pengguna</div>
        <div class="stat-value">{{ $stats['total_users'] }}</div>
        <div class="stat-note">Akun terdaftar</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">🎓</div>
        <div class="stat-label">Total Guru</div>
        <div class="stat-value">{{ $stats['total_guru'] }}</div>
        <div class="stat-note">Pengajar aktif</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">🧑‍🎓</div>
        <div class="stat-label">Total Murid</div>
        <div class="stat-value">{{ $stats['total_murid'] }}</div>
        <div class="stat-note">Siswa terdaftar</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">🏫</div>
        <div class="stat-label">Total Kelas</div>
        <div class="stat-value">{{ $stats['total_kelas'] }}</div>
        <div class="stat-note">2026/2027</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">📚</div>
        <div class="stat-label">Mata Pelajaran</div>
        <div class="stat-value">{{ $stats['total_mapel'] }}</div>
        <div class="stat-note">Umum & Kejuruan</div>
    </div>
</div>

@php
    $maxVal = collect($chartData)->max('value') ?: 1;
@endphp

<div class="two-col-grid">
    <div class="card">
        <div class="card-title">Statistik Pengguna Aktif</div>
        <div class="card-subtitle">Jumlah login per bulan</div>

        <div class="bar-chart-wrap">
            @foreach($chartData as $bar)
                @php
                    $heightPct = max(20, round(($bar['value'] / $maxVal) * 140));
                @endphp
                <div class="bar-col">
                    <div class="bar-val">{{ $bar['value'] }}</div>
                    <div class="bar-fill {{ $bar['active'] ? 'active' : '' }}" style="height: {{ $heightPct }}px;"></div>
                    <div class="bar-label">{{ $bar['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card-title" style="margin-bottom: 10px;">Informasi Sistem</div>

        <div class="info-row">
            <span class="info-row-label">Kepala Sekolah</span>
            <span class="info-row-val">{{ $sekolah->kepala_sekolah ?? 'Iswahyudi, S.ST, M.PD' }}</span>
        </div>
        <div class="info-row">
            <span class="info-row-label">Versi</span>
            <span class="info-row-val">v1.0.0 (Laravel 13)</span>
        </div>
        <div class="info-row">
            <span class="info-row-label">Tahun Ajaran</span>
            <span class="info-row-val">{{ $sekolah->tahun_ajaran ?? '2026/2027 Ganjil' }}</span>
        </div>
        <div class="info-row">
            <span class="info-row-label">Status Server</span>
            <span class="badge badge-green">Online</span>
        </div>
    </div>
</div>
@endsection
