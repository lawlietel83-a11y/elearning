@extends('layouts.app')

@section('title', 'Mata Pelajaran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Mata Pelajaran</h1>
        <p class="page-subtitle">Daftar kode, kelompok, dan guru pengampu mata pelajaran</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="addMapelModal">+ Tambah Mapel</button>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelompok</th>
                    <th>Guru Pengampu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mapels as $mp)
                    <tr>
                        <td><span class="badge badge-blue">{{ $mp->kode }}</span></td>
                        <td><div class="cell-main">{{ $mp->nama_mapel }}</div></td>
                        <td>{{ $mp->kelompok }}</td>
                        <td>{{ $mp->guru_pengampu }}</td>
                        <td>
                            <form action="{{ route('modul.mapel.destroy', $mp->id) }}" method="POST" onsubmit="return confirm('Hapus mata pelajaran {{ $mp->nama_mapel }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger-soft">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:#64748B; padding:24px;">Belum ada mata pelajaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        {{ $mapels->links() }}
    </div>
</div>

<!-- Modal Tambah Mapel -->
<div class="modal-backdrop" id="addMapelModal">
    <div class="modal-card">
        <div class="modal-title">Tambah Mata Pelajaran</div>
        <form action="{{ route('modul.mapel.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Kode Mapel</label>
                <input type="text" name="kode" class="form-control" placeholder="Contoh: RPL-03" required>
            </div>
            <div class="form-group">
                <label class="form-label">Nama Mata Pelajaran</label>
                <input type="text" name="nama_mapel" class="form-control" placeholder="Contoh: Pemrograman Mobile" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kelompok</label>
                <select name="kelompok" class="form-control" required>
                    <option value="Kejuruan">Kejuruan</option>
                    <option value="Umum">Umum</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Guru Pengampu</label>
                <select name="guru_pengampu" class="form-control" required>
                    @foreach($gurus as $g)
                        <option value="{{ $g->name }}">{{ $g->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
