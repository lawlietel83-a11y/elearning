@extends('layouts.app')

@section('title', 'Nilai Saya')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Nilai Saya</h1>
        <p class="page-subtitle">Riwayat nilai tugas dan kuis kamu</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon-box">🏆</div>
        <div class="stat-label">Rata-rata Nilai</div>
        <div class="stat-value">{{ $avgNilai }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">📄</div>
        <div class="stat-label">Nilai Tugas</div>
        <div class="stat-value">{{ $countTugas }}</div>
        <div class="stat-note primary">nilai masuk</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">❓</div>
        <div class="stat-label">Nilai Kuis</div>
        <div class="stat-value">{{ $countKuis }}</div>
        <div class="stat-note primary">nilai masuk</div>
    </div>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tugas / Kuis</th>
                    <th>Jenis</th>
                    <th>Nilai</th>
                    <th>Feedback Guru</th>
                </tr>
            </thead>
            <tbody>
                @forelse($published as $item)
                    <tr>
                        <td><div class="cell-main">{{ $item->judul_item }}</div></td>
                        <td>
                            <span class="badge {{ $item->jenis === 'Tugas' ? 'badge-blue' : 'badge-purple' }}">
                                {{ $item->jenis }}
                            </span>
                        </td>
                        <td><strong style="font-size: 16px;">{{ $item->nilai }}</strong></td>
                        <td>{{ $item->feedback ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center; color:#64748B; padding:24px;">Belum ada nilai yang dipublikasikan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
