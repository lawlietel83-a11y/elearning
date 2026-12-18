<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — E-Learning SMK Negeri 2 Kota Mojokerto</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<div class="login-wrapper">
    <!-- Left Panel: School Photo -->
    <div class="login-left" style="background-image: url('<?php echo e(asset('images/gedung-smkn2.jpg')); ?>');">
        <div class="login-left-top">
            <div class="school-tag">SMKN 2 KOTA MOJOKERTO</div>
            <div class="school-motto">DISIPLIN | BERPRESTASI</div>
        </div>

        <div class="login-left-bottom">
            <h1 class="login-headline">Belajar lebih mudah.<br>Berprestasi lebih baik.</h1>
            <p class="login-subtext">
                Satu ruang untuk materi, tugas, dan perkembangan belajar. Terhubung bersama guru, bertumbuh setiap hari.
            </p>
            <div class="login-majors">APHP · DKV · KULINER · LPS · RPL</div>
        </div>
    </div>

    <!-- Right Panel: Login Form -->
    <div class="login-right">
        <div class="login-box">
            <img src="<?php echo e(asset('images/logo-smkn2.png')); ?>" alt="Logo SMKN 2 Mojokerto" class="login-logo">
            <div class="login-app-title">E-Learning</div>
            <div class="login-school-name">SMK Negeri 2 Mojokerto</div>

            <h2 class="login-greeting">Selamat datang kembali</h2>
            <p class="login-greeting-sub">Masuk untuk melanjutkan aktivitas belajarmu.</p>

            <?php if($errors->any()): ?>
                <div class="alert-error"><?php echo e($errors->first()); ?></div>
            <?php endif; ?>

            <form action="<?php echo e(route('login.post')); ?>" method="POST" id="loginForm">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        value="<?php echo e(old('username')); ?>"
                        placeholder="Masukkan username"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required
                        >
                        <button type="button" class="toggle-pass-btn" id="togglePassBtn" title="Tampilkan/Sembunyikan">👁️</button>
                    </div>
                </div>

                <label class="remember-row">
                    <input type="checkbox" name="remember" value="1" checked>
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="btn btn-primary btn-block" id="loginSubmitBtn">
                    Masuk
                </button>
            </form>

            <div class="demo-box">
                <div class="demo-box-title">Atau jelajahi dengan akun demo</div>
                <div class="demo-btns">
                    <button type="button" class="demo-btn" onclick="loginDemo('admin', 'admin123')">Admin</button>
                    <button type="button" class="demo-btn" onclick="loginDemo('guru', 'guru123')">Guru</button>
                    <button type="button" class="demo-btn" onclick="loginDemo('murid', 'murid123')">Murid</button>
                </div>
            </div>

            <div class="demo-creds-note">
                Demo: admin/admin123 · guru/guru123<br>
                murid/murid123
            </div>

            <div class="login-copyright">
                © 2026 SMK Negeri 2 Kota Mojokerto
            </div>
        </div>
    </div>
</div>

<script src="<?php echo e(asset('js/app.js')); ?>"></script>
<script>
    const toggleBtn = document.getElementById('togglePassBtn');
    const passInput = document.getElementById('password');
    if (toggleBtn && passInput) {
        toggleBtn.addEventListener('click', function () {
            passInput.type = passInput.type === 'password' ? 'text' : 'password';
        });
    }
    const loginForm = document.getElementById('loginForm');
    const submitBtn = document.getElementById('loginSubmitBtn');
    if (loginForm && submitBtn) {
        loginForm.addEventListener('submit', function () {
            submitBtn.innerHTML = '<span>⏳ Memproses...</span>';
            submitBtn.disabled = true;
        });
    }
</script>
</body>
</html>
<?php /**PATH C:\laragon\www\elearning-smkn2-mojokerto\resources\views/auth/login.blade.php ENDPATH**/ ?>