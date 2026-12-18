<?php $__env->startSection('title', 'Dashboard Murid'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Halo, <?php echo e($user->name); ?>!</h1>
        <p class="page-subtitle"><?php echo e($user->kelas ?? 'XII RPL 2'); ?> · <?php echo e($user->jurusan ?? 'Rekayasa Perangkat Lunak (RPL)'); ?> — semangat belajar hari ini</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon-box">📚</div>
        <div class="stat-label">Total Materi</div>
        <div class="stat-value"><?php echo e($totalMateri); ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">📄</div>
        <div class="stat-label">Tugas / Kuis Aktif</div>
        <div class="stat-value"><?php echo e($aktifCount); ?></div>
        <div class="stat-note primary">Segera selesaikan</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">🏆</div>
        <div class="stat-label">Sudah Dikerjakan</div>
        <div class="stat-value"><?php echo e($selesaiCount); ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-icon-box">📈</div>
        <div class="stat-label">Nilai Terbaru</div>
        <div class="stat-value"><?php echo e($latestGrade->nilai ?? '-'); ?></div>
        <div class="stat-note"><?php echo e($latestGrade->judul_item ?? 'Belum ada nilai'); ?></div>
    </div>
</div>

<div class="two-col-grid">
    <div class="card">
        <div class="card-title" style="margin-bottom: 12px;">Deadline Terdekat</div>

        <?php $__empty_1 = true; $__currentLoopData = $deadlines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="info-row">
                <div style="display:flex; align-items:center; gap:12px;">
                    <div class="stat-icon-box" style="margin-bottom:0;">
                        <?php echo e($dl['jenis'] === 'Kuis' ? '⏱️' : '📄'); ?>

                    </div>
                    <div>
                        <div class="cell-main"><?php echo e($dl['judul']); ?></div>
                        <div class="cell-sub"><?php echo e($dl['mapel']); ?> · <?php echo e($dl['deadline']); ?></div>
                    </div>
                </div>
                <a href="<?php echo e($dl['url']); ?>" class="btn btn-outline-primary btn-sm">Buka</a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="cell-sub" style="padding: 16px 0;">Tidak ada deadline tugas atau kuis yang tersisa.</p>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-title" style="margin-bottom: 12px;">Pengumuman Sekolah</div>

        <?php $__empty_1 = true; $__currentLoopData = $pengumumans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="info-row">
                <div style="display:flex; align-items:flex-start; gap:12px;">
                    <div class="stat-icon-box" style="margin-bottom:0;">📢</div>
                    <div>
                        <div class="cell-main"><?php echo e($p->judul); ?></div>
                        <div class="cell-sub"><?php echo e($p->isi); ?></div>
                    </div>
                </div>
                <span style="font-size: 12px; color: var(--text-muted); white-space: nowrap;"><?php echo e($p->waktu_label); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="cell-sub">Belum ada pengumuman sekolah.</p>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/murid/dashboard.blade.php ENDPATH**/ ?>