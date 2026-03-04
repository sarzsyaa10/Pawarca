<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<section class="forgot-page">
  <div class="forgot-box">

    <div class="forgot-logo">
      <img src="<?= base_url('assets/img/pawarcalogo.png') ?>" alt="Pawarca">
      <h2>Ubah Password</h2>
      <p>Masukkan password lama dan password baru kamu.</p>
    </div>

    <?= view('App\Views\Auth\_message_block') ?>

    <form class="forgot-form" action="<?= base_url('profile/password') ?>" method="post">
      <?= csrf_field() ?>

      <div class="form-group">
        <input type="password"
               name="current_password"
               placeholder="Password Lama"
               required>
      </div>

      <div class="form-group">
        <input type="password"
               name="password"
               placeholder="Password Baru"
               required>
      </div>

      <div class="form-group">
        <input type="password"
               name="pass_confirm"
               placeholder="Konfirmasi Password Baru"
               required>
      </div>

      <button type="submit" class="btn-forgot">
        Simpan Password
      </button>

      <div class="forgot-links">
        <a href="<?= base_url('profile') ?>">Kembali ke Profile</a>
      </div>
    </form>

  </div>
</section>

<?= $this->endSection(); ?>