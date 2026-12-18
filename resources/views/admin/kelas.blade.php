@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Data Kelas</h1>
        <p class="page-subtitle">Daftar rombongan belajar dan wali kelas tahun ajaran 2026/2027</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="addKelasModal">+ Tambah Kelas</button>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Kelas</th>
                    <th>Wali Kelas</th>
                    <th>Kompetensi Keahlian</th>
                    <th>Jumlah Murid</th>
                    <th>Tahun Ajaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelasList as $k)
                    <tr>
                        <td><div class="cell-main">{{ $k->nama_kelas }}</div></td>
                        <td>{{ $k->wali_kelas }}</td>
                        <td>{{ $k->jurusan }}</td>
                        <td>{{ $k->jumlah_murid }} siswa</td>
                        <td><span class="badge badge-blue">{{ $k->tahun_ajaran }}</span></td>
                        <td>
                            <form action="{{ route('modul.kelas.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus kelas {{ $k->nama_kelas }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger-soft">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:#64748B; padding:24px;">Belum ada data kelas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        {{ $kelasList->links() }}
    </div>
</div>

<!-- Modal Tambah Kelas -->
<div class="modal-backdrop" id="addKelasModal">
    <div class="modal-card">
        <div class="modal-title">Tambah Data Kelas</div>
        <form action="{{ route('modul.kelas.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Kelas</label>
                <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: XII RPL 3" required>
            </div>
            <div class="form-group">
                <label class="form-label">Wali Kelas</label>
                <select name="wali_kelas" class="form-control" required>
                    @foreach($gurus as $g)
                        <option value="{{ $g->name }}">{{ $g->name }}</option>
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
            <div class="form-group">
                <label class="form-label">Jumlah Murid</label>
                <input type="number" name="jumlah_murid" class="form-control" value="35" min="1" max="60" required>
            </div>
            <div class="form-group">
                <label class="form-label">Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" class="form-control" value="2026/2027" required>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
