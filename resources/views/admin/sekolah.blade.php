@extends('layouts.app')

@section('title', 'Data Sekolah')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Data Sekolah</h1>
        <p class="page-subtitle">Identitas dan informasi resmi sekolah</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="editSekolahModal">Ubah Data Sekolah</button>
</div>

<div class="two-col-grid" style="grid-template-columns: 0.72fr 1.28fr; align-items: start;">
    <div class="card" style="text-align: center; padding: 32px 24px;">
        <img src="{{ asset('images/logo-smkn2.png') }}" alt="Logo Sekolah" style="width: 96px; height: 96px; object-fit: contain; margin-bottom: 16px;">
        <h2 style="font-size: 18px; font-weight: 800; color: var(--text-main); line-height: 1.35;">
            {{ $sekolah->nama_sekolah }}
        </h2>
        <p style="font-size: 13px; color: var(--text-muted); margin: 6px 0 14px;">
            {{ $sekolah->motto ?: 'Motto sekolah' }}
        </p>
        <span class="badge badge-green">{{ $sekolah->akreditasi }}</span>
    </div>

    <div class="card">
        <div class="info-row">
            <span class="info-row-label">Nama Sekolah</span>
            <span class="info-row-val">{{ $sekolah->nama_sekolah }}</span>
        </div>
        <div class="info-row">
            <span class="info-row-label">NPSN</span>
            <span class="info-row-val">{{ $sekolah->npsn }}</span>
        </div>
        <div class="info-row">
            <span class="info-row-label">Alamat</span>
            <span class="info-row-val">{{ $sekolah->alamat }}</span>
        </div>
        <div class="info-row">
            <span class="info-row-label">Telepon / Fax</span>
            <span class="info-row-val">{{ $sekolah->telepon }}</span>
        </div>
        <div class="info-row">
            <span class="info-row-label">Email</span>
            <span class="info-row-val">{{ $sekolah->email }}</span>
        </div>
        <div class="info-row">
            <span class="info-row-label">Kepala Sekolah</span>
            <span class="info-row-val">{{ $sekolah->kepala_sekolah }}</span>
        </div>
        <div class="info-row">
            <span class="info-row-label">Kompetensi Keahlian</span>
            <span class="info-row-val">{{ $sekolah->kompetensi_keahlian }}</span>
        </div>
        <div class="info-row">
            <span class="info-row-label">Naungan</span>
            <span class="info-row-val">{{ $sekolah->naungan }}</span>
        </div>
    </div>
</div>

<!-- Modal Ubah Data Sekolah -->
<div class="modal-backdrop" id="editSekolahModal">
    <div class="modal-card">
        <div class="modal-title">Ubah Data Sekolah</div>
        <form action="{{ route('sekolah.update') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Sekolah</label>
                <input type="text" name="nama_sekolah" class="form-control" value="{{ $sekolah->nama_sekolah }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">NPSN</label>
                <input type="text" name="npsn" class="form-control" value="{{ $sekolah->npsn }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control" value="{{ $sekolah->alamat }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Telepon / Fax</label>
                <input type="text" name="telepon" class="form-control" value="{{ $sekolah->telepon }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $sekolah->email }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kepala Sekolah</label>
                <input type="text" name="kepala_sekolah" class="form-control" value="{{ $sekolah->kepala_sekolah }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Motto Sekolah</label>
                <input type="text" name="motto" class="form-control" value="{{ $sekolah->motto }}">
            </div>
            <div class="form-group">
                <label class="form-label">Kompetensi Keahlian</label>
                <input type="text" name="kompetensi_keahlian" class="form-control" value="{{ $sekolah->kompetensi_keahlian }}">
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
