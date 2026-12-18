@extends('layouts.app')

@section('title', 'Data Guru')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Data Guru</h1>
        <p class="page-subtitle">Daftar tenaga pendidik SMK Negeri 2 Kota Mojokerto</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="addGuruModal">+ Tambah Guru</button>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas Diampu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($gurus as $g)
                    <tr>
                        <td>
                            <div class="cell-main">{{ $g->name }}</div>
                            <div class="cell-sub">{{ $g->email }}</div>
                        </td>
                        <td>{{ $g->nip_nis ?? '-' }}</td>
                        <td>{{ $g->mapel ?? '-' }}</td>
                        <td>{{ $g->kelas ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $g->status === 'Aktif' ? 'badge-green' : ($g->status === 'Cuti' ? 'badge-yellow' : 'badge-red') }}">
                                {{ $g->status }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('modul.guru.destroy', $g->id) }}" method="POST" onsubmit="return confirm('Hapus data guru ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger-soft">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:#64748B; padding:24px;">Belum ada data guru.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        {{ $gurus->links() }}
    </div>
</div>

<!-- Modal Tambah Guru -->
<div class="modal-backdrop" id="addGuruModal">
    <div class="modal-card">
        <div class="modal-title">Tambah Data Guru</div>
        <form action="{{ route('modul.guru.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap & Gelar</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Drs. Ahmad Fauzi, M.Pd" required>
            </div>
            <div class="form-group">
                <label class="form-label">NIP</label>
                <input type="text" name="nip_nis" class="form-control" placeholder="198501012010011002" required>
            </div>
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Mata Pelajaran</label>
                <select name="mapel" class="form-control" required>
                    @foreach($mapels as $m)
                        <option value="{{ $m->nama_mapel }}">{{ $m->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Kelas Diampu</label>
                <select name="kelas" class="form-control" required>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->nama_kelas }}">{{ $k->nama_kelas }}</option>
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
