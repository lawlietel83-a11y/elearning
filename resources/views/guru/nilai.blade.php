@extends('layouts.app')

@section('title', 'Penilaian')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Penilaian</h1>
        <p class="page-subtitle">Input, edit, dan publikasikan nilai murid</p>
    </div>
    <form action="{{ route('penilaian.publishAll') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">Publikasikan Semua</button>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Murid</th>
                    <th>Tugas / Kuis</th>
                    <th>Nilai</th>
                    <th>Publikasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penilaians as $p)
                    <tr>
                        <td><div class="cell-main">{{ $p->user->name ?? '-' }}</div></td>
                        <td>{{ $p->judul_item }}</td>
                        <td><strong style="font-size: 15px;">{{ $p->nilai }}</strong></td>
                        <td>
                            @if($p->is_published)
                                <span class="badge badge-green">Dipublikasi</span>
                            @else
                                <span class="badge badge-yellow">Draft</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('penilaian.toggle', $p->id) }}" method="POST">
                                @csrf
                                @if($p->is_published)
                                    <button type="submit" class="btn btn-outline btn-sm">Tarik Publikasi</button>
                                @else
                                    <button type="submit" class="btn btn-primary btn-sm">Publikasikan</button>
                                @endif
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:#64748B; padding:24px;">Belum ada data nilai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        {{ $penilaians->links() }}
    </div>
</div>
@endsection
