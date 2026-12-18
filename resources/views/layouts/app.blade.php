<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-Learning') — {{ $globalSekolah->nama_sekolah ?? 'SMK Negeri 2 Kota Mojokerto' }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body data-role="{{ auth()->user()->role ?? 'Admin' }}">
@php
    $currentUser = auth()->user();
    $role = $currentUser->role;
@endphp

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app-shell">
    <!-- SIDEBAR -->
    <aside class="sidebar" id="appSidebar">
        <div>
            <div class="sidebar-brand">
                <div class="sidebar-logo-circle">
                    <img src="{{ asset('images/logo-smkn2.png') }}" alt="Logo SMKN 2">
                </div>
                <div>
                    <div class="sidebar-brand-title">E-Learning</div>
                    <div class="sidebar-brand-sub">SMKN 2 Mojokerto</div>
                </div>
            </div>

            <div class="sidebar-section-label">MENU {{ strtoupper($role) }}</div>

            <nav class="sidebar-nav">
                @if($role === 'Admin')
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="sidebar-icon">📊</span><span>Dashboard</span>
                    </a>
                    <a href="{{ route('modul.users') }}" class="sidebar-link {{ request()->routeIs('modul.users') ? 'active' : '' }}">
                        <span class="sidebar-icon">👥</span><span>Manajemen Pengguna</span>
                    </a>
                    <a href="{{ route('modul.guru') }}" class="sidebar-link {{ request()->routeIs('modul.guru') ? 'active' : '' }}">
                        <span class="sidebar-icon">🎓</span><span>Data Guru</span>
                    </a>
                    <a href="{{ route('modul.murid') }}" class="sidebar-link {{ request()->routeIs('modul.murid') ? 'active' : '' }}">
                        <span class="sidebar-icon">🧑‍🎓</span><span>Data Murid</span>
                    </a>
                    <a href="{{ route('modul.kelas') }}" class="sidebar-link {{ request()->routeIs('modul.kelas') ? 'active' : '' }}">
                        <span class="sidebar-icon">🏫</span><span>Data Kelas</span>
                    </a>
                    <a href="{{ route('modul.mapel') }}" class="sidebar-link {{ request()->routeIs('modul.mapel') ? 'active' : '' }}">
                        <span class="sidebar-icon">📚</span><span>Mata Pelajaran</span>
                    </a>
                    <a href="{{ route('sekolah') }}" class="sidebar-link {{ request()->routeIs('sekolah') ? 'active' : '' }}">
                        <span class="sidebar-icon">🏛️</span><span>Data Sekolah</span>
                    </a>
                    <a href="{{ route('pengaturan') }}" class="sidebar-link {{ request()->routeIs('pengaturan') ? 'active' : '' }}">
                        <span class="sidebar-icon">⚙️</span><span>Pengaturan</span>
                    </a>
                @elseif($role === 'Guru')
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="sidebar-icon">📊</span><span>Dashboard</span>
                    </a>
                    <a href="{{ route('modul.materi') }}" class="sidebar-link {{ request()->routeIs('modul.materi') ? 'active' : '' }}">
                        <span class="sidebar-icon">📚</span><span>Materi Pembelajaran</span>
                    </a>
                    <a href="{{ route('modul.tugas') }}" class="sidebar-link {{ request()->routeIs('modul.tugas') ? 'active' : '' }}">
                        <span class="sidebar-icon">📄</span><span>Tugas</span>
                    </a>
                    <a href="{{ route('modul.kuis') }}" class="sidebar-link {{ request()->routeIs('modul.kuis') ? 'active' : '' }}">
                        <span class="sidebar-icon">❓</span><span>Kuis</span>
                    </a>
                    <a href="{{ route('modul.subs') }}" class="sidebar-link {{ request()->routeIs('modul.subs') ? 'active' : '' }}">
                        <span class="sidebar-icon">📥</span><span>Pengumpulan Murid</span>
                    </a>
                    <a href="{{ route('modul.nilai') }}" class="sidebar-link {{ request()->routeIs('modul.nilai') ? 'active' : '' }}">
                        <span class="sidebar-icon">🏆</span><span>Penilaian</span>
                    </a>
                    <a href="{{ route('profil') }}" class="sidebar-link {{ request()->routeIs('profil') ? 'active' : '' }}">
                        <span class="sidebar-icon">👤</span><span>Profil</span>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="sidebar-icon">📊</span><span>Dashboard</span>
                    </a>
                    <a href="{{ route('modul.materi') }}" class="sidebar-link {{ request()->routeIs('modul.materi') ? 'active' : '' }}">
                        <span class="sidebar-icon">📚</span><span>Materi Pembelajaran</span>
                    </a>
                    <a href="{{ route('modul.tugas') }}" class="sidebar-link {{ request()->routeIs('modul.tugas') ? 'active' : '' }}">
                        <span class="sidebar-icon">📄</span><span>Tugas Saya</span>
                    </a>
                    <a href="{{ route('modul.kuis') }}" class="sidebar-link {{ request()->routeIs('modul.kuis') || request()->routeIs('kuis.kerjakan') ? 'active' : '' }}">
                        <span class="sidebar-icon">❓</span><span>Kuis</span>
                    </a>
                    <a href="{{ route('modul.nilai') }}" class="sidebar-link {{ request()->routeIs('modul.nilai') ? 'active' : '' }}">
                        <span class="sidebar-icon">🏆</span><span>Nilai Saya</span>
                    </a>
                    <a href="{{ route('status.belajar') }}" class="sidebar-link {{ request()->routeIs('status.belajar') ? 'active' : '' }}">
                        <span class="sidebar-icon">📈</span><span>Status Belajar</span>
                    </a>
                    <a href="{{ route('profil') }}" class="sidebar-link {{ request()->routeIs('profil') ? 'active' : '' }}">
                        <span class="sidebar-icon">👤</span><span>Profil</span>
                    </a>
                @endif
            </nav>
        </div>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <span>🚪</span><span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu">☰</button>
                <form action="{{ url()->current() }}" method="GET" class="topbar-search">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari...">
                </form>
            </div>

            <div class="topbar-right">
                <button type="button" class="notif-btn" data-modal-open="notifModal" title="Notifikasi">
                    🔔
                    <span class="notif-dot"></span>
                </button>

                <a href="{{ $role === 'Admin' ? route('pengaturan') : route('profil') }}" class="user-pill">
                    <div class="avatar-circle">{{ $currentUser->initials }}</div>
                    <div class="user-pill-info">
                        <div class="user-pill-name">{{ $currentUser->name }}</div>
                        <div class="user-pill-role">
                            @if($role === 'Murid')
                                Murid · {{ $currentUser->kelas ?? 'XII RPL 2' }}
                            @else
                                {{ $role }}
                            @endif
                        </div>
                    </div>
                </a>
            </div>
        </header>

        <main class="content-body">
            @if($errors->any())
                <div class="alert-error">
                    <ul style="margin-left: 16px;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<!-- MODAL NOTIFIKASI -->
<div class="modal-backdrop" id="notifModal">
    <div class="modal-card">
        <div class="modal-title">Pengumuman & Notifikasi</div>
        @forelse($globalNotifs as $notif)
            <div class="info-row" style="align-items: flex-start;">
                <div>
                    <div class="cell-main">{{ $notif->judul }}</div>
                    <div class="cell-sub">{{ $notif->isi }}</div>
                </div>
                <span class="badge badge-primary">{{ $notif->waktu_label }}</span>
            </div>
        @empty
            <p class="cell-sub">Belum ada notifikasi baru.</p>
        @endforelse
        <div class="modal-actions">
            <button type="button" class="btn btn-primary btn-sm" data-modal-close>Tutup</button>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="toast success" id="appToast">✅ {{ session('success') }}</div>
@elseif(session('error'))
    <div class="toast error" id="appToast">⚠️ {{ session('error') }}</div>
@endif

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
