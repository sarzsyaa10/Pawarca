<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

  <section class="page-title">
    <h1>Pet Grooming</h1>
  </section>
 
  <section class="hero">
    <h1>Your pet deserves<br>to be pampered!</h1>
    <hr class="heading-line">
    <p>Bath or Shower  Hands-On Pet Assessment Safe Drying</p>
  </section>

  <section class="layanan">
    <?php foreach ($services as $service): ?>
      <div class="layanan-card">
        <div class="layanan-text">
          <h2><?= esc($service['nama']) ?></h2>
          <p><?= esc($service['deskripsi']) ?></p>
          <p class="harga">Rp. <?= number_format($service['harga'], 0, ',', '.') ?></p>

          <button class="btn-book">
              <a href="<?= base_url('booking/form/grooming/' . $service['id_grooming']) ?>" style="text-decoration:none; color:inherit;">
                Book Now
              </a>
          </button>
       </div>

        <div class="layanan-image">
          <img src="<?= base_url('assets/img/' . $service['gambar']) ?>" alt="<?= esc($service['nama']) ?>">
        </div>
      </div>
    <?php endforeach; ?>
  </section>
<?= $this->endSection(); ?>
