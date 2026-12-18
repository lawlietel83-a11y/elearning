@extends('layouts.app')

@section('title', 'Status Belajar')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Status Belajar</h1>
        <p class="page-subtitle">Pantau perkembangan belajar {{ $user->name }} ({{ $user->kelas ?? 'XII RPL 2' }})</p>
    </div>
</div>

<div class="card" style="margin-bottom: 20px;">
    <div style="font-size: 16px; font-weight: 800; color: var(--text-main);">
        Progress Pembelajaran: {{ $progress }}%
    </div>
    <div class="progress-track">
        <div class="progress-fill" style="width: {{ $progress }}%;"></div>
    </div>
    <div class="cell-sub">Berdasarkan tugas dan kuis yang telah diselesaikan</div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon-box">📚</div>
        <div class="stat-label">Materi Tersedia</div>
        <div class="stat-value">{{ $materiTersedia }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">🏆</div>
        <div class="stat-label">Tugas & Kuis Selesai</div>
        <div class="stat-value">{{ $selesaiCount }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">⏱️</div>
        <div class="stat-label">Belum Selesai</div>
        <div class="stat-value">{{ $belumSelesai }}</div>
        <div class="stat-note">Segera kerjakan</div>
    </div>
</div>

@php
    $maxVal = collect($perkembanganNilai)->max('value') ?: 100;
@endphp

<div class="card">
    <div class="card-title">Perkembangan Nilai</div>

    <div class="bar-chart-wrap" style="padding: 28px 24px 0;">
        @foreach($perkembanganNilai as $bar)
            @php
                $heightPct = max(30, round(($bar['value'] / $maxVal) * 140));
            @endphp
            <div class="bar-col">
                <div class="bar-val">{{ $bar['value'] }}</div>
                <div class="bar-fill {{ $bar['active'] ? 'active' : '' }}" style="height: {{ $heightPct }}px;"></div>
                <div class="bar-label">{{ $bar['label'] }}</div>
            </div>
        @endforeach
    </div>
</div>
@endsection
