@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Manajemen Pengguna</h1>
        <p class="page-subtitle">Kelola akun Admin, Guru, dan Murid</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="addUserModal">+ Tambah Users</button>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td>
                            <div class="cell-main">{{ $u->name }}</div>
                            <div class="cell-sub">{{ $u->email }}</div>
                        </td>
                        <td>{{ $u->username }}</td>
                        <td>
                            @php
                                $roleBadge = match($u->role) {
                                    'Admin' => 'badge-blue',
                                    'Guru' => 'badge-green',
                                    default => 'badge-purple',
                                };
                            @endphp
                            <span class="badge {{ $roleBadge }}">{{ $u->role }}</span>
                        </td>
                        <td>
                            @php
                                $statusBadge = match($u->status) {
                                    'Aktif' => 'badge-green',
                                    'Cuti' => 'badge-yellow',
                                    default => 'badge-red',
                                };
                            @endphp
                            <span class="badge {{ $statusBadge }}">{{ $u->status }}</span>
                        </td>
                        <td>
                            <form action="{{ route('modul.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun {{ $u->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger-soft">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:#64748B; padding:24px;">Data pengguna tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        {{ $users->links() }}
    </div>
</div>

<!-- Modal Tambah Users -->
<div class="modal-backdrop" id="addUserModal">
    <div class="modal-card">
        <div class="modal-title">Tambah Users</div>
        <form action="{{ route('modul.users.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" required>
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
                <label class="form-label">Password Awal</label>
                <input type="password" name="password" class="form-control" value="12345678" required>
            </div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <select name="role" class="form-control" required>
                    <option value="Admin">Admin</option>
                    <option value="Guru">Guru</option>
                    <option value="Murid">Murid</option>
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
