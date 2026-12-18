@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Profil Saya</h1>
        <p class="page-subtitle">Informasi akun {{ $user->role }}</p>
    </div>
</div>

<div class="two-col-grid" style="grid-template-columns: 0.72fr 1.28fr; align-items: start;">
    <div class="card" style="text-align: center; padding: 34px 24px;">
        <div class="avatar-circle" style="width: 84px; height: 84px; font-size: 30px; margin: 0 auto 16px;">
            {{ $user->initials }}
        </div>
        <h2 style="font-size: 18px; font-weight: 800; color: var(--text-main);">{{ $user->name }}</h2>
        <div class="cell-sub" style="margin-top: 4px;">
            @if($user->role === 'Murid')
                Murid · {{ $user->kelas ?? 'XII RPL 2' }}
            @else
                {{ $user->role }} · {{ $user->mapel ?? 'SMKN 2 Mojokerto' }}
            @endif
        </div>
        @if($user->nip_nis)
            <div class="cell-sub" style="margin-top: 4px;">
                {{ $user->role === 'Murid' ? 'NIS' : 'NIP' }}: {{ $user->nip_nis }}
            </div>
        @endif
        @if($user->jurusan)
            <div class="cell-sub" style="margin-top: 4px;">{{ $user->jurusan }}</div>
        @endif
    </div>

    <div class="card">
        <form action="{{ route('profil.update') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
