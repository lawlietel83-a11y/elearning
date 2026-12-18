@extends('layouts.app')

@section('title', 'Data Murid')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Data Murid</h1>
        <p class="page-subtitle">Daftar siswa terdaftar SMK Negeri 2 Kota Mojokerto</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="addMuridModal">+ Tambah Murid</button>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Murid</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>Kompetensi Keahlian</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($murids as $m)
                    <tr>
                        <td>
                            <div class="cell-main">{{ $m->name }}</div>
                            <div class="cell-sub">{{ $m->email }}</div>
                        </td>
                        <td>{{ $m->nip_nis ?? '-' }}</td>
                        <td><span class="badge badge-blue">{{ $m->kelas ?? '-' }}</span></td>
                        <td>{{ $m->jurusan ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $m->status === 'Aktif' ? 'badge-green' : 'badge-red' }}">
                                {{ $m->status }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('modul.murid.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus data murid ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger-soft">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:#64748B; padding:24px;">Belum ada data murid.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        {{ $murids->links() }}
    </div>
</div>

<!-- Modal Tambah Murid -->
<div class="modal-backdrop" id="addMuridModal">
    <div class="modal-card">
        <div class="modal-title">Tambah Data Murid</div>
        <form action="{{ route('modul.murid.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">NIS</label>
                <input type="text" name="nip_nis" class="form-control" placeholder="2425.12.010" required>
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
                <label class="form-label">Kelas</label>
                <select name="kelas" class="form-control" required>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->nama_kelas }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Jurusan</label>
                <select name="jurusan" class="form-control" required>
                    <option value="Rekayasa Perangkat Lunak (RPL)">Rekayasa Perangkat Lunak (RPL)</option>
                    <option value="Desain Komunikasi Visual (DKV)">Desain Komunikasi Visual (DKV)</option>
                    <option value="Agribisnis Pengolahan Hasil Pertanian (APHP)">Agribisnis Pengolahan Hasil Pertanian (APHP)</option>
                    <option value="Kuliner">Kuliner</option>
                    <option value="Layanan Perbankan Syariah (LPS)">Layanan Perbankan Syariah (LPS)</option>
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
