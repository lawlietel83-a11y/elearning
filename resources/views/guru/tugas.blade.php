@extends('layouts.app')

@section('title', 'Tugas')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tugas</h1>
        <p class="page-subtitle">Buat dan kelola penugasan kelas</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="addTugasModal">+ Tambah Tugas</button>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas</th>
                    <th>Deadline</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tugasList as $t)
                    <tr>
                        <td>
                            <div class="cell-main">{{ $t->judul }}</div>
                            <div class="cell-sub">{{ $t->deskripsi }}</div>
                        </td>
                        <td>{{ $t->mapel }}</td>
                        <td>{{ $t->kelas }}</td>
                        <td><span class="badge badge-yellow">{{ $t->deadline }}</span></td>
                        <td>
                            <form action="{{ route('modul.tugas.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus tugas {{ $t->judul }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger-soft">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:#64748B; padding:24px;">Belum ada tugas dibuat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        {{ $tugasList->links() }}
    </div>
</div>

<!-- Modal Tambah Tugas -->
<div class="modal-backdrop" id="addTugasModal">
    <div class="modal-card">
        <div class="modal-title">Tambah Tugas</div>
        <form action="{{ route('modul.tugas.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Judul Tugas</label>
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
                <label class="form-label">Deadline</label>
                <input type="text" name="deadline" class="form-control" placeholder="Contoh: 30 Des 2026" required>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi / Instruksi</label>
                <textarea name="deskripsi" rows="3" class="form-control"></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
