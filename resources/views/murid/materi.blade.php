@extends('layouts.app')

@section('title', 'Materi Pembelajaran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Materi Pembelajaran</h1>
        <p class="page-subtitle">Pelajari materi dari guru kamu</p>
    </div>
</div>

<div class="filter-chips">
    <a href="{{ route('modul.materi', ['filter' => 'Semua']) }}" class="chip {{ ($filter ?? 'Semua') === 'Semua' ? 'active' : '' }}">Semua</a>
    @foreach($mapelList as $mp)
        <a href="{{ route('modul.materi', ['filter' => $mp]) }}" class="chip {{ ($filter ?? 'Semua') === $mp ? 'active' : '' }}">{{ $mp }}</a>
    @endforeach
</div>

<div class="cards-grid">
    @forelse($materis as $m)
        <div class="module-card">
            <div>
                <div style="margin-bottom: 12px;">
                    <span class="badge badge-primary">{{ $m->mapel }}</span>
                </div>
                <h3 class="module-card-title">{{ $m->judul }}</h3>
                <p class="module-card-desc">{{ $m->deskripsi }}</p>
            </div>

            <div class="module-card-actions">
                <a href="{{ $m->file_path ? asset($m->file_path) : '#' }}" target="_blank" class="btn btn-primary btn-sm">
                    Lihat Materi
                </a>
                <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">{{ $m->kelas }}</span>
            </div>
        </div>
    @empty
        <div class="card" style="grid-column: 1 / -1; text-align:center; color:#64748B;">
            Belum ada materi tersedia untuk filter ini.
        </div>
    @endforelse
</div>
@endsection
