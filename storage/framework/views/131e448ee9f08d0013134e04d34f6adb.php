<?php $__env->startSection('title', 'Profil Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Profil Saya</h1>
        <p class="page-subtitle">Informasi akun <?php echo e($user->role); ?></p>
    </div>
</div>

<div class="two-col-grid" style="grid-template-columns: 0.72fr 1.28fr; align-items: start;">
    <div class="card" style="text-align: center; padding: 34px 24px;">
        <div class="avatar-circle" style="width: 84px; height: 84px; font-size: 30px; margin: 0 auto 16px;">
            <?php echo e($user->initials); ?>

        </div>
        <h2 style="font-size: 18px; font-weight: 800; color: var(--text-main);"><?php echo e($user->name); ?></h2>
        <div class="cell-sub" style="margin-top: 4px;">
            <?php if($user->role === 'Murid'): ?>
                Murid · <?php echo e($user->kelas ?? 'XII RPL 2'); ?>

            <?php else: ?>
                <?php echo e($user->role); ?> · <?php echo e($user->mapel ?? 'SMKN 2 Mojokerto'); ?>

            <?php endif; ?>
        </div>
        <?php if($user->nip_nis): ?>
            <div class="cell-sub" style="margin-top: 4px;">
                <?php echo e($user->role === 'Murid' ? 'NIS' : 'NIP'); ?>: <?php echo e($user->nip_nis); ?>

            </div>
        <?php endif; ?>
        <?php if($user->jurusan): ?>
            <div class="cell-sub" style="margin-top: 4px;"><?php echo e($user->jurusan); ?></div>
        <?php endif; ?>
    </div>

    <div class="card">
        <form action="<?php echo e(route('profil.update')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="<?php echo e($user->name); ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo e($user->email); ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/profil/index.blade.php ENDPATH**/ ?>