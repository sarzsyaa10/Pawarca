<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>
<style>
.ulasan-wrapper {
  background: #faf7ed;
  padding: 60px 20px;
}

.ulasan-container {
  max-width: 900px;
  margin: 0 auto;
}

.brand-title {
  font-size: 42px;
  color: #8b3a37;
  font-weight: 800;
}

.brand-dots {
  display: flex;
  align-items: center;
  gap: 6px;
  margin: 10px 0 25px;
}

.brand-dots .dot {
  width: 10px;
  height: 10px;
  background: #d8cfc8;
  border-radius: 50%;
}

.brand-dots .dot.active {
  background: #8b3a37;
}

.brand-subtitle {
  margin-left: 10px;
  font-size: 14px;
  color: #8b3a37;
  text-decoration: underline;
}

.brand-card {
  display: flex;
  gap: 30px;
  padding: 25px;
  border-radius: 18px;
  width: 100%;
}

.brand-card img {
  width: 260px;
  border-radius: 15px;
}

.brand-info h3 {
  margin: 0;
  font-size: 22px;
}

.brand-location {
  font-size: 14px;
  color: #777;
}

.brand-desc {
  font-size: 14px;
  color: #555;
  line-height: 1.6;
}

.section-divider {
  width: 100%;
  margin: 45px 0;
  height: 1px;
  background: #000;
}

.ulasan-form-area {
  display: flex;
  gap: 20px;
  width: 100%;
}

.user-box {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
}

.user-avatar {
  width: 55px;
  height: 55px;
  background: #000;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 22px;
}

.username {
  font-size: 13px;
  font-weight: 600;
  color: #6d2926;
}

.user-avatar {
  overflow: hidden; 
}

.user-avatar .avatar-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.ulasan-form-card {
  background: #fffdf7;
  border-radius: 15px;
  padding: 25px;
  width: 100%;
  border: 1px solid #ccc;
}

.form-label {
  font-size: 14px;
  margin: 15px 0 5px;
  display: block;
}

.input-text,
.input-textarea {
  width: 100%;
  border: 1px solid #ccc;
  border-radius: 6px;
  padding: 10px;
}

.star-rating {
  display: inline-flex;
  flex-direction: row-reverse;
  gap: 4px;
  margin-bottom: 10px;
}

.star-rating input { display: none; }

.star-rating label {
  font-size: 28px;
  color: #ddd;
  cursor: pointer;
  transition: .2s;
}

.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label {
  color: #f4c150;
}


.file-name {
  font-size: 13px;
  color: #777;
}

.media-row {
    display: flex;
    gap: 20px;
    margin: 15px 0;
    font-size: 13px;
    color: #555;
}

.btn-submit {
  width: 100%;
  background: #8b3a37;
  color: #fff;
  border: none;
  padding: 12px;
  border-radius: 20px;
  font-weight: 700;
  cursor: pointer;
}

.btn-submit:hover {
  background: #6d2926;
}

@media (max-width: 768px) {
  .brand-card {
    flex-direction: column;
  }

  .ulasan-form-area {
    flex-direction: column;
  }

  .user-box {
    align-items: flex-start;
  }
}

</style>
<section class="ulasan-wrapper">
  <div class="ulasan-container">
    <div class="ulasan-header">
      <h1 class="brand-title">“PAWARCA”</h1>

      <div class="brand-dots">
        <span class="dot active"></span>
        <span class="dot active"></span>
        <span class="dot active"></span>
        <span class="dot active"></span>
        <span class="dot"></span>
        <span class="brand-subtitle">Ulasan tentang Pawarca</span>
      </div>

      <div class="brand-card">
        <img src="<?= base_url('assets/img/toko.jpg') ?>" alt="Pawarca">

        <div class="brand-info">
          <h3>PAWARCA</h3>
          <p class="brand-location">
            <i class="fa fa-map-marker"></i> Jl. Lorem Ipsum
          </p>
          <p class="brand-desc">
            PAWARCA adalah toko hewan peliharaan yang menyediakan berbagai kebutuhan anabul dalam satu tempat. Mulai dari makanan, perlengkapan, hingga aksesori berkualitas, PAWARCA hadir untuk membantu pemilik hewan memberikan perawatan terbaik bagi hewan kesayangannya.
          </p>
        </div>
      </div>
    </div>

    <div class="section-divider"></div>
    <div class="ulasan-form-area">

  <?php if (logged_in()): ?>

    <?php
        $currentUser = user();
        $imageName  = $currentUser->user_image ?? 'pawarcalogo.png';
        $imgSource  = base_url('assets/img/' . $imageName);
    ?>

    <div class="user-box">
      <div class="user-avatar">

        <?php if (!empty($imageName) && $imageName !== 'pawarcalogo.png'): ?>
          <img src="<?= $imgSource ?>"
              alt="Foto Profil"
              class="avatar-img">
        <?php else: ?>
          <i class="fa fa-user"></i>
        <?php endif; ?>

      </div>

      <div class="username">
        <?= esc($currentUser->username ?? 'User') ?>
      </div>
    </div>

  <?php endif; ?>

  <div class="ulasan-form-card">

        <div class="brand-dots">
          <span class="dot active"></span>
          <span class="dot active"></span>
          <span class="dot active"></span>
          <span class="dot active"></span>
          <span class="dot"></span>
        </div>

        <?php if (!logged_in()): ?>

          <p class="login-warning">Login diperlukan untuk menulis ulasan</p>
          <a href="<?= base_url('login') ?>" class="btn-submit">Login</a>

        <?php else: ?>

          <form action="<?= base_url('ulasan/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <input type="hidden" name="target_type" value="<?= esc($target_type) ?>">
            <input type="hidden" name="target_id" value="<?= esc($target_id) ?>">


            <label class="form-label">Tentang Pelayanan dan Produk</label>
            <input name="komentar" type="text" class="input-text" placeholder="Tinggalkan ulasan">

            <label class="form-label">Rating</label>
            <div class="star-rating">
              <input type="radio" name="rating" id="star5" value="5"><label for="star5">★</label>
              <input type="radio" name="rating" id="star4" value="4"><label for="star4">★</label>
              <input type="radio" name="rating" id="star3" value="3"><label for="star3">★</label>
              <input type="radio" name="rating" id="star2" value="2"><label for="star2">★</label>
              <input type="radio" name="rating" id="star1" value="1"><label for="star1">★</label>
            </div>

            <label class="media-row">
              Tambahkan Foto <i class="fa fa-camera"></i>
              <input type="file" name="media" accept="image/*" hidden
                     onchange="document.getElementById('file-name').textContent = this.files[0]?.name">
            </label>
            <span id="file-name" class="file-name"></span>

            <button type="submit" class="btn-submit">Kirim Ulasan</button>
          </form>

        <?php endif; ?>
      </div>
    </div>

  </div>
</section>

<?= $this->endSection(); ?>