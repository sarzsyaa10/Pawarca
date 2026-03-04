<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

  <section class="page-title">
    <h1>Pet Clinic</h1>
  </section>

  <section class="hero-clinic">
    <h1 class="clinic-heading">SCHEDULE YOUR SERVICE</h1>
      <hr class="heading-line">
  </section>

  <section class="layanan-clinic">
    <?php foreach ($clinic as $index => $c): ?>
      <div class="clinic-card <?= $index % 2 == 1 ? 'reverse' : '' ?>">
        <div class="clinic-text">
          <h2><?= esc($c['nama']) ?></h2>
          <p><?= esc($c['deskripsi']) ?></p>
          <p class="harga-clinic">Rp. <?= number_format($c['harga'], 0, ',', '.') ?></p>
          
          <button class="btn-book">
              <a href="<?= base_url('booking/form/clinic/' . $c['id_clinic']) ?>" style="text-decoration:none; color:inherit;">
                Book Now
              </a>
          </button>
          
        </div>
        <div class="clinic-image">
          <img src="<?= base_url('assets/img/' . $c['gambar']) ?>" alt="<?= esc($c['nama']) ?>">
        </div>
      </div>
    <?php endforeach; ?>
  </section>

<?= $this->endSection(); ?>