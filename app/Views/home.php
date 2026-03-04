<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
    .review-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 30px;
      margin-top: 20px;
    }
    @media (max-width: 768px) {
      .review-grid { grid-template-columns: 1fr; }
    }
    .review-card {
      background: #fff;
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      border: 1px solid #eee;
      display: flex;
      flex-direction: column;
      height: 100%;
    }
    .review-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 15px;
    }
    .user-info {
      font-size: 16px;
      margin-bottom: 8px;
      color: #8b3a37;
      font-weight: bold;
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .comment-text {
      font-size: 14px;
      color: #555;
      line-height: 1.6;
      margin-bottom: 15px;
      flex-grow: 1;
    }
    .stars {
      color: #f4c150;
      font-size: 18px;
      margin-top: auto;
    }
    .pagination-row {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: 40px;
    }
    .page-btn {
      background: #fff;
      border: 1px solid #ccc;
      padding: 8px 15px;
      margin: 0 5px;
      border-radius: 5px;
      cursor: pointer;
    }
    .active-page {
      background: #8b3a37;
      color: #fff;
      border-color: #8b3a37;
    }

    .user-avatar {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      overflow: hidden;
      background: #f0f0f0;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .user-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
</style>

<section class="hero-static" style="background-image: url('<?= base_url('assets/img/' . ($home['hero_bg'] ?? 'bg.jpg')) ?>');">
  <div class="hero-text fade-in-up">
    <h1><?= $home['hero_title'] ?? 'Selamat Datang di PAWARCA' ?></h1>
    <p><?= $home['hero_desc'] ?? 'Tempat terbaik untuk hewan peliharaanmu bahagia 🐾' ?></p>
  </div>
</section>

<section class="promo-carousel">
  <div class="swiper mySwiper">
    <div class="swiper-wrapper">
      
      <?php for($i = 1; $i <= 6; $i++): ?>
        <?php if(!empty($home["promo_$i"])): ?>
          <div class="swiper-slide">
            <img src="<?= base_url('assets/img/' . $home["promo_$i"]) ?>" alt="Promo <?= $i ?>">
          </div>
        <?php endif; ?>
      <?php endfor; ?>

      <?php if(empty($home['promo_1']) && empty($home['promo_2'])): ?>
         <div class="swiper-slide"><img src="<?= base_url('assets/img/bg.jpg') ?>"></div>
      <?php endif; ?>

    </div>
    <div class="swiper-pagination"></div>
  </div>
</section>

<section id="about" class="about-section">
  <div class="container">
    <h3 class="section-label">Tentang Kami</h3> 
    <div class="about-content">
      <div class="about-text">
        <h1 class="about-title"><?= $home['about_title'] ?? 'PAWARCA!!' ?></h1>
        <p class="about-desc">
          <?= nl2br(esc($home['about_desc'] ?? 'Pawarca adalah tempat terbaik...')) ?>
        </p>
      </div>
      <div class="about-image">
        <img src="<?= base_url('assets/img/' . ($home['about_image'] ?? 'cat1.jpg')) ?>" alt="About Us">
      </div>
    </div>
  </div>
</section>

<section id="services" class="services-section">
  <div class="container">
    <h3 class="section-label">Layanan</h3>
    <div class="services-grid">
      <a href="<?= base_url('shop') ?>" class="service-card">
        <div class="service-box">
          <div class="service-icon"><img src="<?= base_url('assets/img/shop.jpg') ?>"></div>
        </div>
        <h4>Pet Shop</h4>
      </a>

      <a href="<?= base_url('clinic') ?>" class="service-card">
        <div class="service-box">
          <div class="service-icon"><img src="<?= base_url('assets/img/vett.jpg') ?>"></div>
        </div>
        <h4>Pet Clinic</h4>
      </a>

      <a href="<?= base_url('grooming') ?>" class="service-card">
        <div class="service-box">
          <div class="service-icon"><img src="<?= base_url('assets/img/grooming.jpg') ?>"></div>
        </div>
        <h4>Pet Grooming</h4>
      </a>
    </div>
  </div>
</section>

<section id="reviews-section" class="review-section">
  <div class="container">
    <h3 class="section-label">Ulasan</h3>

    <div id="review-container" class="review-grid"></div>

    <div class="pagination-row">
      <div class="pagination-controls">
        <button onclick="showReviewPage(1)" class="page-btn active-page" id="btn-1">1</button>
        <button onclick="showReviewPage(2)" class="page-btn" id="btn-2">2</button>
        <button onclick="showReviewPage(3)" class="page-btn" id="btn-3">3</button>
      </div>

      <a href="<?= base_url('ulasan') ?>" class="btn-all-reviews">
        See More <i class="fa fa-arrow-right"></i>
      </a>
    </div>
  </div>
</section>


<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
  new Swiper(".mySwiper", {
    slidesPerView: "auto",
    centeredSlides: true,
    spaceBetween: 30,
    loop: true,
    autoplay: { delay: 3500 },
    pagination: { el: ".swiper-pagination", clickable: true }
  });
</script>

<script>
  const reviewsData = <?= json_encode($ulasan ?? []) ?>;

  function showReviewPage(page){
    const container = document.getElementById('review-container');
    container.innerHTML = '';

    const start = (page - 1) * 3;
    const data  = reviewsData.slice(start, start + 3);

    if(!data.length){
      container.innerHTML =
        '<p style="grid-column:1/-1;text-align:center">Belum ada ulasan</p>';
      return;
    }

    data.forEach(r => {

      // ===== STAR =====
      let stars = '';
      for(let i = 1; i <= 5; i++){
        stars += i <= r.rating ? '★ ' : '☆ ';
      }

      // ===== FOTO ULASAN =====
      let reviewImg = '';
      if (r.media_path) {
        reviewImg = `<img src="<?= base_url() ?>/${r.media_path}" alt="Foto Ulasan">`;
      }

      // ===== FOTO USER =====
      let avatar = '<i class="fa fa-user"></i>';
      if (r.user_image) {
        avatar = `<img src="<?= base_url('assets/img') ?>/${r.user_image}" alt="User">`;
      }

      container.innerHTML += `
        <div class="review-card">
          ${reviewImg}

          <div class="user-info">
            <div class="user-avatar">
              ${avatar}
            </div>
            ${r.username ?? 'Pelanggan'}
          </div>

          <div class="comment-text">"${r.komentar}"</div>
          <div class="stars">${stars}</div>
        </div>
      `;
    });

    document.querySelectorAll('.page-btn')
      .forEach(btn => btn.classList.remove('active-page'));

    document.getElementById('btn-' + page)?.classList.add('active-page');
  }

  document.addEventListener('DOMContentLoaded', () => showReviewPage(1));
</script>

<?= $this->endSection(); ?>