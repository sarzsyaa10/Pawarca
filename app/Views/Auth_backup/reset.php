
<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<section class="reset-page">
  <div class="reset-box">
    <h2>Atur Ulang Password</h2>

    <form class="reset-form" action="<?= base_url('reset-password') ?>" method="post">
      <input type="hidden" name="token" value="<?= esc($token) ?>">

      <div class="form-group">
        <label for="password">Password Baru</label>
        <input type="password" name="password" id="password" placeholder="Masukkan password baru" required>
      </div>

      <div class="form-group">
        <label for="confirm_password">Konfirmasi Password</label>
        <input type="password" name="confirm_password" id="confirm_password" placeholder="Ulangi password baru" required>
      </div>

      <button type="submit" class="btn-reset">Ubah Password</button>
    </form>
  </div>
</section>

<?= $this->endSection(); ?>