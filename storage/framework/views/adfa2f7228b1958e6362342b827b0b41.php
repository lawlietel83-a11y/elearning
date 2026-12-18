<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'E-Learning'); ?> — <?php echo e($globalSekolah->nama_sekolah ?? 'SMK Negeri 2 Kota Mojokerto'); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body data-role="<?php echo e(auth()->user()->role ?? 'Admin'); ?>">
<?php
    $currentUser = auth()->user();
    $role = $currentUser->role;
?>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app-shell">
    <!-- SIDEBAR -->
    <aside class="sidebar" id="appSidebar">
        <div>
            <div class="sidebar-brand">
                <div class="sidebar-logo-circle">
                    <img src="<?php echo e(asset('images/logo-smkn2.png')); ?>" alt="Logo SMKN 2">
                </div>
                <div>
                    <div class="sidebar-brand-title">E-Learning</div>
                    <div class="sidebar-brand-sub">SMKN 2 Mojokerto</div>
                </div>
            </div>

            <div class="sidebar-section-label">MENU <?php echo e(strtoupper($role)); ?></div>

            <nav class="sidebar-nav">
                <?php if($role === 'Admin'): ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">📊</span><span>Dashboard</span>
                    </a>
                    <a href="<?php echo e(route('modul.users')); ?>" class="sidebar-link <?php echo e(request()->routeIs('modul.users') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">👥</span><span>Manajemen Pengguna</span>
                    </a>
                    <a href="<?php echo e(route('modul.guru')); ?>" class="sidebar-link <?php echo e(request()->routeIs('modul.guru') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">🎓</span><span>Data Guru</span>
                    </a>
                    <a href="<?php echo e(route('modul.murid')); ?>" class="sidebar-link <?php echo e(request()->routeIs('modul.murid') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">🧑‍🎓</span><span>Data Murid</span>
                    </a>
                    <a href="<?php echo e(route('modul.kelas')); ?>" class="sidebar-link <?php echo e(request()->routeIs('modul.kelas') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">🏫</span><span>Data Kelas</span>
                    </a>
                    <a href="<?php echo e(route('modul.mapel')); ?>" class="sidebar-link <?php echo e(request()->routeIs('modul.mapel') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">📚</span><span>Mata Pelajaran</span>
                    </a>
                    <a href="<?php echo e(route('sekolah')); ?>" class="sidebar-link <?php echo e(request()->routeIs('sekolah') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">🏛️</span><span>Data Sekolah</span>
                    </a>
                    <a href="<?php echo e(route('pengaturan')); ?>" class="sidebar-link <?php echo e(request()->routeIs('pengaturan') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">⚙️</span><span>Pengaturan</span>
                    </a>
                <?php elseif($role === 'Guru'): ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">📊</span><span>Dashboard</span>
                    </a>
                    <a href="<?php echo e(route('modul.materi')); ?>" class="sidebar-link <?php echo e(request()->routeIs('modul.materi') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">📚</span><span>Materi Pembelajaran</span>
                    </a>
                    <a href="<?php echo e(route('modul.tugas')); ?>" class="sidebar-link <?php echo e(request()->routeIs('modul.tugas') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">📄</span><span>Tugas</span>
                    </a>
                    <a href="<?php echo e(route('modul.kuis')); ?>" class="sidebar-link <?php echo e(request()->routeIs('modul.kuis') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">❓</span><span>Kuis</span>
                    </a>
                    <a href="<?php echo e(route('modul.subs')); ?>" class="sidebar-link <?php echo e(request()->routeIs('modul.subs') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">📥</span><span>Pengumpulan Murid</span>
                    </a>
                    <a href="<?php echo e(route('modul.nilai')); ?>" class="sidebar-link <?php echo e(request()->routeIs('modul.nilai') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">🏆</span><span>Penilaian</span>
                    </a>
                    <a href="<?php echo e(route('profil')); ?>" class="sidebar-link <?php echo e(request()->routeIs('profil') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">👤</span><span>Profil</span>
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">📊</span><span>Dashboard</span>
                    </a>
                    <a href="<?php echo e(route('modul.materi')); ?>" class="sidebar-link <?php echo e(request()->routeIs('modul.materi') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">📚</span><span>Materi Pembelajaran</span>
                    </a>
                    <a href="<?php echo e(route('modul.tugas')); ?>" class="sidebar-link <?php echo e(request()->routeIs('modul.tugas') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">📄</span><span>Tugas Saya</span>
                    </a>
                    <a href="<?php echo e(route('modul.kuis')); ?>" class="sidebar-link <?php echo e(request()->routeIs('modul.kuis') || request()->routeIs('kuis.kerjakan') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">❓</span><span>Kuis</span>
                    </a>
                    <a href="<?php echo e(route('modul.nilai')); ?>" class="sidebar-link <?php echo e(request()->routeIs('modul.nilai') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">🏆</span><span>Nilai Saya</span>
                    </a>
                    <a href="<?php echo e(route('status.belajar')); ?>" class="sidebar-link <?php echo e(request()->routeIs('status.belajar') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">📈</span><span>Status Belajar</span>
                    </a>
                    <a href="<?php echo e(route('profil')); ?>" class="sidebar-link <?php echo e(request()->routeIs('profil') ? 'active' : ''); ?>">
                        <span class="sidebar-icon">👤</span><span>Profil</span>
                    </a>
                <?php endif; ?>
            </nav>
        </div>

        <div class="sidebar-footer">
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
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
                <form action="<?php echo e(url()->current()); ?>" method="GET" class="topbar-search">
                    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari...">
                </form>
            </div>

            <div class="topbar-right">
                <button type="button" class="notif-btn" data-modal-open="notifModal" title="Notifikasi">
                    🔔
                    <span class="notif-dot"></span>
                </button>

                <a href="<?php echo e($role === 'Admin' ? route('pengaturan') : route('profil')); ?>" class="user-pill">
                    <div class="avatar-circle"><?php echo e($currentUser->initials); ?></div>
                    <div class="user-pill-info">
                        <div class="user-pill-name"><?php echo e($currentUser->name); ?></div>
                        <div class="user-pill-role">
                            <?php if($role === 'Murid'): ?>
                                Murid · <?php echo e($currentUser->kelas ?? 'XII RPL 2'); ?>

                            <?php else: ?>
                                <?php echo e($role); ?>

                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </div>
        </header>

        <main class="content-body">
            <?php if($errors->any()): ?>
                <div class="alert-error">
                    <ul style="margin-left: 16px;">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($err); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>

<!-- MODAL NOTIFIKASI -->
<div class="modal-backdrop" id="notifModal">
    <div class="modal-card">
        <div class="modal-title">Pengumuman & Notifikasi</div>
        <?php $__empty_1 = true; $__currentLoopData = $globalNotifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="info-row" style="align-items: flex-start;">
                <div>
                    <div class="cell-main"><?php echo e($notif->judul); ?></div>
                    <div class="cell-sub"><?php echo e($notif->isi); ?></div>
                </div>
                <span class="badge badge-primary"><?php echo e($notif->waktu_label); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="cell-sub">Belum ada notifikasi baru.</p>
        <?php endif; ?>
        <div class="modal-actions">
            <button type="button" class="btn btn-primary btn-sm" data-modal-close>Tutup</button>
        </div>
    </div>
</div>

<?php if(session('success')): ?>
    <div class="toast success" id="appToast">✅ <?php echo e(session('success')); ?></div>
<?php elseif(session('error')): ?>
    <div class="toast error" id="appToast">⚠️ <?php echo e(session('error')); ?></div>
<?php endif; ?>

<script src="<?php echo e(asset('js/app.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/layouts/app.blade.php ENDPATH**/ ?>