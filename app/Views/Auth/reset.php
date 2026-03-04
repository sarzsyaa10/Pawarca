<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<section class="forgot-page">
  <div class="forgot-box">

    <div class="forgot-logo">
      <img src="<?= base_url('assets/img/pawarcalogo.png') ?>" alt="Pawarca">
      <h2>Atur Ulang Password</h2>
      <p>Masukkan password baru untuk akun kamu.</p>
    </div>

    <?= view('App\Views\Auth\_message_block') ?>

    <form class="forgot-form" action="<?= url_to('reset-password') ?>" method="post">
      <?= csrf_field() ?>

      <input type="hidden" name="token" value="<?= esc($token) ?>">

      <div class="form-group">
        <input type="password"
               name="password"
               placeholder="Password Baru"
               required>
      </div>

      <div class="form-group">
        <input type="password"
               name="pass_confirm"
               placeholder="Konfirmasi Password"
               required>
      </div>

      <button type="submit" class="btn-forgot">
        Ubah Password
      </button>
      
        </p>
      </div>

    </form>
  </div>
</section>

<?= $this->endSection(); ?>