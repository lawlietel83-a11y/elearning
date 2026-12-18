@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard Guru</h1>
        <p class="page-subtitle">Halo, {{ $user->name }} — ringkasan kegiatan pembelajaran</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon-box">📚</div>
        <div class="stat-label">Total Materi</div>
        <div class="stat-value">{{ $stats['total_materi'] }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">📄</div>
        <div class="stat-label">Total Tugas</div>
        <div class="stat-value">{{ $stats['total_tugas'] }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">❓</div>
        <div class="stat-label">Total Kuis</div>
        <div class="stat-value">{{ $stats['total_kuis'] }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">📥</div>
        <div class="stat-label">Total Pengumpulan</div>
        <div class="stat-value">{{ $stats['total_pengumpulan'] }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">⏱️</div>
        <div class="stat-label">Menunggu Pemeriksaan</div>
        <div class="stat-value">{{ $stats['menunggu_pemeriksaan'] }}</div>
        <div class="stat-note primary">Perlu dinilai</div>
    </div>
</div>

@php
    $maxVal = collect($chartData)->max('value') ?: 1;
@endphp

<div class="two-col-grid">
    <div class="card">
        <div class="card-title">Aktivitas Pembelajaran</div>
        <div class="card-subtitle">Pengumpulan tugas per hari</div>

        <div class="bar-chart-wrap">
            @foreach($chartData as $bar)
                @php
                    $heightPct = max(24, round(($bar['value'] / $maxVal) * 140));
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
        <div class="card-title" style="margin-bottom: 12px;">Perlu Diperiksa</div>

        @forelse($perluDiperiksa as $item)
            <div class="info-row">
                <div>
                    <div class="cell-main">{{ $item->user->name ?? 'Murid' }}</div>
                    <div class="cell-sub">{{ $item->judul_item }}</div>
                </div>
                <a href="{{ route('modul.subs') }}" class="btn btn-outline-primary btn-sm">Periksa</a>
            </div>
        @empty
            <p class="cell-sub" style="padding: 16px 0;">Semua jawaban sudah diperiksa.</p>
        @endforelse
    </div>
</div>
@endsection
