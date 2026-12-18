<?php $__env->startSection('title', 'Pengaturan'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Pengaturan</h1>
        <p class="page-subtitle">Atur profil admin, keamanan, dan notifikasi</p>
    </div>
</div>

<div class="equal-two-col" style="align-items: start;">
    <!-- Form Profil Admin -->
    <div class="card">
        <div class="card-title" style="margin-bottom: 16px;">Profil Admin</div>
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
                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>

    <!-- Keamanan dan Notifikasi -->
    <div class="card">
        <div class="card-title" style="margin-bottom: 10px;">Keamanan dan Notifikasi</div>
        <form action="<?php echo e(route('pengaturan.update')); ?>" method="POST" id="pengaturanToggleForm">
            <?php echo csrf_field(); ?>
            <div class="info-row">
                <div>
                    <div class="cell-main">Notifikasi email</div>
                    <div class="cell-sub">Ringkasan aktivitas harian</div>
                </div>
                <label class="switch">
                    <input type="checkbox" name="notifikasi_email" value="1" <?php echo e($sekolah->notifikasi_email ? 'checked' : ''); ?> onchange="this.form.submit()">
                    <span class="slider"></span>
                </label>
            </div>

            <div class="info-row">
                <div>
                    <div class="cell-main">Notifikasi sistem</div>
                    <div class="cell-sub">Pemberitahuan di dashboard</div>
                </div>
                <label class="switch">
                    <input type="checkbox" name="notifikasi_sistem" value="1" <?php echo e($sekolah->notifikasi_sistem ? 'checked' : ''); ?> onchange="this.form.submit()">
                    <span class="slider"></span>
                </label>
            </div>

            <div class="info-row">
                <div>
                    <div class="cell-main">Mode pemeliharaan</div>
                    <div class="cell-sub">Nonaktifkan akses murid sementara</div>
                </div>
                <label class="switch">
                    <input type="checkbox" name="mode_pemeliharaan" value="1" <?php echo e($sekolah->mode_pemeliharaan ? 'checked' : ''); ?> onchange="this.form.submit()">
                    <span class="slider"></span>
                </label>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/admin/pengaturan.blade.php ENDPATH**/ ?>