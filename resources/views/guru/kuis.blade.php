@extends('layouts.app')

@section('title', 'Kuis')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kuis</h1>
        <p class="page-subtitle">Buat dan kelola kuis pilihan ganda berwaktu</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="addKuisModal">+ Tambah Kuis</button>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas</th>
                    <th>Deadline & Durasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kuisList as $k)
                    <tr>
                        <td>
                            <div class="cell-main">{{ $k->judul }}</div>
                            <div class="cell-sub">{{ $k->soals_count }} Soal Pilihan Ganda</div>
                        </td>
                        <td>{{ $k->mapel }}</td>
                        <td>{{ $k->kelas }}</td>
                        <td>
                            <span class="badge badge-yellow">{{ $k->deadline }}</span>
                            <span class="badge badge-primary">{{ $k->durasi_menit }} Menit</span>
                        </td>
                        <td>
                            <form action="{{ route('modul.kuis.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus kuis {{ $k->judul }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger-soft">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:#64748B; padding:24px;">Belum ada kuis dibuat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        {{ $kuisList->links() }}
    </div>
</div>

<!-- Modal Tambah Kuis -->
<div class="modal-backdrop" id="addKuisModal">
    <div class="modal-card">
        <div class="modal-title">Tambah Kuis</div>
        <form action="{{ route('modul.kuis.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Judul Kuis</label>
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
                    @foreach($kelasList as $kl)
                        <option value="{{ $kl->nama_kelas }}">{{ $kl->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Deadline</label>
                <input type="text" name="deadline" class="form-control" placeholder="Contoh: 29 Des 2026" required>
            </div>
            <div class="form-group">
                <label class="form-label">Durasi Pengerjaan (Menit)</label>
                <input type="number" name="durasi_menit" class="form-control" value="10" min="1" max="180" required>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="2" class="form-control"></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
