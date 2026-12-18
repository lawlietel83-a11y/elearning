@extends('layouts.app')

@section('title', 'Materi Pembelajaran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Materi Pembelajaran</h1>
        <p class="page-subtitle">Kelola materi untuk murid</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="addMateriModal">+ Tambah Materi</button>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas</th>
                    <th>File</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materis as $m)
                    <tr>
                        <td><div class="cell-main">{{ $m->judul }}</div></td>
                        <td>{{ $m->mapel }}</td>
                        <td>{{ $m->kelas }}</td>
                        <td>
                            @if($m->file_path)
                                <a href="{{ asset($m->file_path) }}" target="_blank" style="color: var(--primary); font-weight: 600;">
                                    {{ $m->file_name }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('modul.materi.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus materi {{ $m->judul }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger-soft">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:#64748B; padding:24px;">Belum ada materi pembelajaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        {{ $materis->links() }}
    </div>
</div>

<!-- Modal Tambah Materi -->
<div class="modal-backdrop" id="addMateriModal">
    <div class="modal-card">
        <div class="modal-title">Tambah Materi</div>
        <form action="{{ route('modul.materi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label">Judul Materi</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Mata Pelajaran</label>
                <select name="mapel" class="form-control" required>
                    @foreach($mapels as $mp)
                        <option value="{{ $mp->nama_mapel }}">{{ $mp->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Kelas</label>
                <select name="kelas" class="form-control" required>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->nama_kelas }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control" placeholder="Ringkasan isi materi..."></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Unggah File (PDF / Gambar)</label>
                <input type="file" name="file_materi" class="form-control" style="padding-top: 9px;">
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
