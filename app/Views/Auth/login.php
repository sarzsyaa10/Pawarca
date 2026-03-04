<?php 
    $config = config('Auth'); 
?>

<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<div class="login-page">
    <div class="login-box">

        <h1 class="login-title">SIGN IN</h1>

        <?= view('App\Views\Auth\_message_block') ?>

        <form action="<?= url_to('login') ?>" method="post" class="login-form">
            <?= csrf_field() ?>

            <div class="form-group">
                <input type="text" 
                       class="login-input <?php if (session('errors.login')) : ?>is-invalid<?php endif ?>"
                       name="login" 
                       placeholder="No.Handphone/Username/Email"
                       value="<?= old('login') ?>" required>

                <div class="invalid-feedback">
                    <?= session('errors.login') ?>
                </div>
            </div>

            <div class="form-group">
                <input type="password" 
                       name="password" 
                       id="password"
                       class="login-input <?php if (session('errors.password')) : ?>is-invalid<?php endif ?>"
                       placeholder="Password" required>

                <i class="fa fa-eye-slash toggle-password" onclick="togglePassword()"></i>

                <div class="invalid-feedback">
                    <?= session('errors.password') ?>
                </div>
            </div>

            <button type="submit" class="btn-login">SIGN IN</button>

            <?php if ($config->activeResetter): ?>
                <a href="<?= url_to('forgot') ?>" class="forgot-pass">Lupa Password?</a>
            <?php endif; ?>

            <?php if ($config->allowRegistration): ?>
                <div class="register-link">
                    Belum punya akun? <a href="<?= url_to('register') ?>">Daftar</a>
                </div>
            <?php endif; ?>

        </form>

    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.querySelector('.toggle-password');
    
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    }
}
</script>

<?= $this->endSection(); ?>
