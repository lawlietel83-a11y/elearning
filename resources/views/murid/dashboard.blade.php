@extends('layouts.app')

@section('title', 'Dashboard Murid')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Halo, {{ $user->name }}!</h1>
        <p class="page-subtitle">{{ $user->kelas ?? 'XII RPL 2' }} · {{ $user->jurusan ?? 'Rekayasa Perangkat Lunak (RPL)' }} — semangat belajar hari ini</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon-box">📚</div>
        <div class="stat-label">Total Materi</div>
        <div class="stat-value">{{ $totalMateri }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">📄</div>
        <div class="stat-label">Tugas / Kuis Aktif</div>
        <div class="stat-value">{{ $aktifCount }}</div>
        <div class="stat-note primary">Segera selesaikan</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">🏆</div>
        <div class="stat-label">Sudah Dikerjakan</div>
        <div class="stat-value">{{ $selesaiCount }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">📈</div>
        <div class="stat-label">Nilai Terbaru</div>
        <div class="stat-value">{{ $latestGrade->nilai ?? '-' }}</div>
        <div class="stat-note">{{ $latestGrade->judul_item ?? 'Belum ada nilai' }}</div>
    </div>
</div>

<div class="two-col-grid">
    <div class="card">
        <div class="card-title" style="margin-bottom: 12px;">Deadline Terdekat</div>

        @forelse($deadlines as $dl)
            <div class="info-row">
                <div style="display:flex; align-items:center; gap:12px;">
                    <div class="stat-icon-box" style="margin-bottom:0;">
                        {{ $dl['jenis'] === 'Kuis' ? '⏱️' : '📄' }}
                    </div>
                    <div>
                        <div class="cell-main">{{ $dl['judul'] }}</div>
                        <div class="cell-sub">{{ $dl['mapel'] }} · {{ $dl['deadline'] }}</div>
                    </div>
                </div>
                <a href="{{ $dl['url'] }}" class="btn btn-outline-primary btn-sm">Buka</a>
            </div>
        @empty
            <p class="cell-sub" style="padding: 16px 0;">Tidak ada deadline tugas atau kuis yang tersisa.</p>
        @endforelse
    </div>

    <div class="card">
        <div class="card-title" style="margin-bottom: 12px;">Pengumuman Sekolah</div>

        @forelse($pengumumans as $p)
            <div class="info-row">
                <div style="display:flex; align-items:flex-start; gap:12px;">
                    <div class="stat-icon-box" style="margin-bottom:0;">📢</div>
                    <div>
                        <div class="cell-main">{{ $p->judul }}</div>
                        <div class="cell-sub">{{ $p->isi }}</div>
                    </div>
                </div>
                <span style="font-size: 12px; color: var(--text-muted); white-space: nowrap;">{{ $p->waktu_label }}</span>
            </div>
        @empty
            <p class="cell-sub">Belum ada pengumuman sekolah.</p>
        @endforelse
    </div>
</div>
@endsection
