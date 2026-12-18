@extends('layouts.app')

@section('title', $kuis->judul)

@section('content')
<div class="page-header" style="align-items: center;">
    <div>
        <h1 class="page-title">{{ $kuis->judul }}</h1>
        <p class="page-subtitle">{{ $kuis->mapel }} · {{ $kuis->soals->count() }} Soal Pilihan Ganda</p>
    </div>
    <div class="timer-badge">
        <span>⏱️</span>
        <span id="quizTimerDisplay" data-seconds="{{ $kuis->durasi_menit * 60 }}">
            {{ str_pad($kuis->durasi_menit, 2, '0', STR_PAD_LEFT) }}:00
        </span>
    </div>
</div>

<form action="{{ route('kuis.submit', $kuis->id) }}" method="POST" id="quizSubmitForm">
    @csrf

    @foreach($kuis->soals as $soal)
        <div class="soal-card">
            <div class="soal-question">{{ $soal->nomor }}. {{ $soal->pertanyaan }}</div>

            @foreach(['A' => $soal->opsi_a, 'B' => $soal->opsi_b, 'C' => $soal->opsi_c, 'D' => $soal->opsi_d] as $huruf => $teks)
                <label class="option-item">
                    <input type="radio" name="jawaban[{{ $soal->id }}]" value="{{ $huruf }}" required>
                    <span>{{ $huruf }}. {{ $teks }}</span>
                </label>
            @endforeach
        </div>
    @endforeach

    <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 20px;">
        <a href="{{ route('modul.kuis') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary">Selesai dan Kirim Jawaban</button>
    </div>
</form>
@endsection
