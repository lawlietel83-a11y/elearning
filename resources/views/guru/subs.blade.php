@extends('layouts.app')

@section('title', 'Pengumpulan Murid')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Pengumpulan Murid</h1>
        <p class="page-subtitle">Periksa jawaban dan berikan nilai</p>
    </div>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Murid</th>
                    <th>Tugas / Kuis</th>
                    <th>File</th>
                    <th>Status</th>
                    <th>Nilai & Feedback</th>
                </tr>
            </thead>
            <tbody>
                @forelse($submissions as $sub)
                    <tr>
                        <td>
                            <div class="cell-main">{{ $sub->user->name ?? '-' }}</div>
                            <div class="cell-sub">{{ $sub->user->kelas ?? 'XII RPL 2' }}</div>
                        </td>
                        <td>{{ $sub->judul_item }}</td>
                        <td>
                            @if($sub->file_path && file_exists(public_path($sub->file_path)))
                                <a href="{{ asset($sub->file_path) }}" target="_blank" style="color: var(--primary); font-weight: 600;">
                                    {{ $sub->file_name }}
                                </a>
                            @else
                                {{ $sub->file_name ?? 'Kuis Online' }}
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $sub->status === 'Menunggu' ? 'badge-yellow' : 'badge-green' }}">
                                {{ $sub->status }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('penilaian.store', $sub->id) }}" method="POST" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                                @csrf
                                <input
                                    type="number"
                                    name="nilai"
                                    value="{{ $sub->status === 'Menunggu' && $sub->nilai == 85 ? '' : $sub->nilai }}"
                                    placeholder="0-100"
                                    min="0"
                                    max="100"
                                    required
                                    style="width:74px; height:34px; padding:0 8px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;"
                                >
                                <input
                                    type="text"
                                    name="feedback"
                                    value="{{ $sub->feedback }}"
                                    placeholder="Feedback..."
                                    style="width:170px; height:34px; padding:0 10px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px;"
                                >
                                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:#64748B; padding:24px;">Belum ada pengumpulan tugas atau kuis.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        {{ $submissions->links() }}
    </div>
</div>
@endsection
