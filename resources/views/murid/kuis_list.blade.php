@extends('layouts.app')

@section('title', 'Daftar Kuis')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kuis Online</h1>
        <p class="page-subtitle">Daftar kuis pilihan ganda kelas {{ $user->kelas ?? 'XII RPL 2' }}</p>
    </div>
</div>

<div class="cards-grid">
    @forelse($kuisList as $k)
        @php
            $sub = $submissions->get($k->id);
        @endphp
        <div class="module-card">
            <div>
                <div class="module-card-top">
                    @if($sub)
                        <span class="badge badge-green">Selesai</span>
                    @else
                        <span class="badge badge-yellow">Belum dikerjakan</span>
                    @endif
                    <span style="font-size: 12px; color: var(--text-muted);">{{ $k->deadline }}</span>
                </div>

                <h3 class="module-card-title">{{ $k->judul }}</h3>
                <p class="module-card-desc">
                    <strong>{{ $k->mapel }}</strong> · {{ $k->soals_count }} Soal Pilihan Ganda · Durasi {{ $k->durasi_menit }} Menit
                </p>
            </div>

            @if($sub)
                <div class="grade-result-box" style="display:flex; align-items:center; justify-content:space-between;">
                    <span>Skor Kuis: <strong style="color:#15803D; font-size:15px;">{{ $sub->nilai }}</strong></span>
                    <a href="{{ route('modul.nilai') }}" class="btn btn-outline-primary btn-sm">Lihat Nilai</a>
                </div>
            @else
                <a href="{{ route('kuis.kerjakan', $k->id) }}" class="btn btn-primary btn-block">Mulai Kuis</a>
            @endif
        </div>
    @empty
        <div class="card" style="grid-column: 1 / -1; text-align:center; color:#64748B;">
            Belum ada kuis tersedia untuk kelas Anda.
        </div>
    @endforelse
</div>
@endsection
