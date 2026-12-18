@extends('layouts.app')

@section('title', 'Tugas Saya')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tugas Saya</h1>
        <p class="page-subtitle">Daftar tugas kelas {{ $user->kelas ?? 'XII RPL 2' }}</p>
    </div>
</div>

<div class="cards-grid">
    @forelse($tugasList as $t)
        @php
            $sub = $submissions->get($t->id);
        @endphp
        <div class="module-card">
            <div>
                <div class="module-card-top">
                    @if(! $sub)
                        <span class="badge badge-red">Belum dikumpulkan</span>
                    @elseif($sub->status === 'Dinilai' && $sub->is_published)
                        <span class="badge badge-green">Dinilai</span>
                    @else
                        <span class="badge badge-yellow">Menunggu</span>
                    @endif
                    <span style="font-size: 12px; color: var(--text-muted);">{{ $t->deadline }}</span>
                </div>

                <h3 class="module-card-title">{{ $t->judul }}</h3>
                <p class="module-card-desc">
                    <strong>{{ $t->mapel }}</strong> · {{ $t->deskripsi }}
                </p>
            </div>

            @if(! $sub)
                <form action="{{ route('tugas.submit', $t->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="upload-box">
                        <label>Upload File Jawaban</label>
                        <input type="file" name="file_jawaban" required style="font-size: 12.5px; width: 100%;">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Kumpulkan Tugas</button>
                </form>
            @else
                <div class="grade-result-box">
                    <div style="margin-bottom: 4px;">File: <strong>{{ $sub->file_name }}</strong></div>
                    @if($sub->is_published && ! is_null($sub->nilai))
                        <div style="margin-bottom: 4px;">Nilai: <strong style="color: #15803D; font-size: 15px;">{{ $sub->nilai }}</strong></div>
                        @if($sub->feedback)
                            <div class="cell-sub">Feedback: {{ $sub->feedback }}</div>
                        @endif
                    @else
                        <div class="cell-sub">Jawaban sudah dikumpulkan dan sedang menunggu penilaian guru.</div>
                    @endif
                </div>
            @endif
        </div>
    @empty
        <div class="card" style="grid-column: 1 / -1; text-align:center; color:#64748B;">
            Belum ada tugas untuk kelas Anda.
        </div>
    @endforelse
</div>
@endsection
