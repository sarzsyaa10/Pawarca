<?php 
    $config = config('Auth'); 
?>

<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<section class="register-page">
    <div class="register-box">

        <h1 class="register-title">SIGN UP</h1>

        <?= view('App\Views\Auth\_message_block') ?>

        <form action="<?= base_url('register') ?>" method="post" class="register-form">
            <?= csrf_field() ?>

            <div class="form-group">
                <input type="text" 
                       name="username" 
                       class="register-input <?php if(session('errors.username')) : ?>is-invalid<?php endif ?>" 
                       placeholder="Username" 
                       value="<?= old('username') ?>">

                <div class="invalid-feedback">
                    <?= session('errors.username') ?>
                </div>
            </div>

            <div class="form-group">
                <input type="email" 
                       name="email" 
                       class="register-input <?php if(session('errors.email')) : ?>is-invalid<?php endif ?>" 
                       placeholder="Email" 
                       value="<?= old('email') ?>">

                <div class="invalid-feedback">
                    <?= session('errors.email') ?>
                </div>
            </div>

            <div class="form-group">
                <input type="text" 
                       name="nohp" 
                       class="register-input <?php if(session('errors.nohp')) : ?>is-invalid<?php endif ?>" 
                       placeholder="No. Handphone"
                       value="<?= old('nohp') ?>">

                <div class="invalid-feedback">
                    <?= session('errors.nohp') ?>
                </div>
            </div>

            <div class="form-group">
                <input type="text" 
                       name="alamat" 
                       class="register-input <?php if(session('errors.alamat')) : ?>is-invalid<?php endif ?>" 
                       placeholder="Alamat"
                       value="<?= old('alamat') ?>">

                <div class="invalid-feedback">
                    <?= session('errors.alamat') ?>
                </div>
            </div>

            <div class="form-group" style="position: relative;">
                <input type="password" 
                       name="password" 
                       id="passwordReg"
                       class="register-input <?php if(session('errors.password')) : ?>is-invalid<?php endif ?>" 
                       placeholder="Password" 
                       autocomplete="off">

                <i class="fa fa-eye-slash toggle-password-reg" onclick="togglePasswordReg()"></i>

                <div class="invalid-feedback">
                    <?= session('errors.password') ?>
                </div>
            </div>

            <div class="form-group" style="position: relative;">
                <input type="password" 
                       name="pass_confirm" 
                       id="passwordRegConfirm"
                       class="register-input <?php if(session('errors.pass_confirm')) : ?>is-invalid<?php endif ?>" 
                       placeholder="Repeat Password" 
                       autocomplete="off">

                <div class="invalid-feedback">
                    <?= session('errors.pass_confirm') ?>
                </div>
            </div>

            <button type="submit" class="btn-register">
                Create Account
            </button>
        </form>

        <div class="register-footer">
            Sudah punya akun? 
            <a href="<?= url_to('login') ?>">Masuk</a>
        </div>

    </div>
</section>

<script>
function togglePasswordReg() {
    const pass = document.getElementById('passwordReg');
    const icon = document.querySelector('.toggle-password-reg');
    
    if (pass.type === 'password') {
        pass.type = 'text';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    } else {
        pass.type = 'password';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    }
}
</script>

<?= $this->endSection(); ?>
