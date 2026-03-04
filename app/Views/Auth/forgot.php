<?php 
    $config = config('Auth'); 
?>

<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<section class="forgot-page">
  <div class="forgot-box">

    <div class="forgot-logo">
      <img src="<?= base_url('assets/img/pawarcalogo.png') ?>" alt="Pawarca">
      <h2>Lupa Password?</h2>
      <p>Masukkan alamat email kamu untuk menerima link reset password.</p>
    </div>

    <?= view('App\Views\Auth\_message_block') ?>

    <form class="forgot-form" action="<?= url_to('forgot') ?>" method="post">
      <?= csrf_field() ?>

      <div class="form-group">
          <input type="email" 
                 id="email" 
                 name="email" 
                 placeholder="Alamat email" 
                 value="<?= old('email') ?>"
                 class="<?php if(session('errors.email')) : ?>is-invalid<?php endif ?>" 
                 required>

          <?php if(session('errors.email')) : ?>
          <div class="invalid-feedback">
              <?= session('errors.email') ?>
          </div>
          <?php endif; ?>
      </div>

      <button type="submit" class="btn-forgot">Kirim</button>

      <div class="forgot-links">
        <p>Ingat passwordmu? <a href="<?= base_url('login') ?>">Sign In</a></p>
      </div>

    </form>

  </div>
</section>

<?= $this->endSection(); ?>
