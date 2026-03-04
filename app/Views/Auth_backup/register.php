<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<section class="register-page">
    <div class="register-box">

        <h1 class="register-title">SIGN UP</h1>

        <?= view('Myth\Auth\Views\_message_block') ?>

        <form action="<?= url_to('register') ?>" method="post" class="register-form">
            <?= csrf_field() ?>

            <div class="form-group">
                <input type="text" 
                       name="username" 
                       class="register-input <?php if(session('errors.username')) : ?>is-invalid<?php endif ?>" 
                       placeholder="Username" 
                       value="<?= old('username') ?>">
            </div>

            <div class="form-group">
                <input type="email" 
                       name="email" 
                       class="register-input <?php if(session('errors.email')) : ?>is-invalid<?php endif ?>" 
                       placeholder="Email" 
                       value="<?= old('email') ?>">
            </div>

            <div class="form-group">
                <input type="text" 
                       name="nohp" 
                       class="register-input <?php if(session('errors.nohp')) : ?>is-invalid<?php endif ?>" 
                       placeholder="No. handphone" 
                       required>
            </div>

            <div class="form-group">
                <input type="text" 
                       name="alamat" 
                       class="register-input <?php if(session('errors.alamat')) : ?>is-invalid<?php endif ?>" 
                       placeholder="Alamat">
            </div>

            <div class="form-group">
                <div style="position: relative;">
                    <input type="password" 
                           name="password" 
                           id="passwordReg"
                           class="register-input <?php if(session('errors.password')) : ?>is-invalid<?php endif ?>" 
                           placeholder="Password" 
                           autocomplete="off">
                    
                    <i class="fa fa-eye-slash toggle-password-reg" onclick="togglePasswordReg()"></i>
                </div>
            </div>

            <button type="submit" class="btn-register">
                Create Account
            </button>
        </form>

        <div class="register-footer">
            Sudah Punya Akun? 
            <a href="<?= route_to('login') ?>">Masuk</a>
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