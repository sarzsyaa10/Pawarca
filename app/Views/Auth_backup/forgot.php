<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>
<section class="forgot-page">
  <div class="forgot-box">
    <div class="forgot-logo">
      <img src="<?= base_url('assets/img/pawarcalogo.png') ?>" alt="Pawarca">
      <h2>Lupa Password?</h2>
      <p></p>
    </div>

    <form class="forgot-form" action="<?= base_url('forgot') ?>" method="post">
    <div class="form-group">
        <input type="email" id="email" name="email" placeholder="Alamat email" required>
    </div>

    <button type="submit" class="btn-forgot">Kirim</button>

    <div class="forgot-links">
        <p>Ingat passwordmu? <a href="<?= base_url('login') ?>">Sign In</a></p>
    </div>
</form>
  </div>
</section>
<?= $this->endSection(); ?>