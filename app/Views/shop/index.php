<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

    <section class="page-title-shop">
      <div class="left-side">
          <a href="<?= base_url('/home'); ?>" class="back-btn">
              <i class="fa fa-arrow-circle-left"></i> Back
          </a>
      </div>
      <div class="right-side">
          <h1>Pet Shop</h1>
      </div>
    </section>

<h2 class="shop-title">Cat Food</h2>
<section class="shop-section">
  <div class="product-grid">
    <?php foreach ($food as $p): ?>
      <a href="<?= base_url('shop/detail/'.$p['slug']) ?>" class="product-card">
        <img src="<?= base_url('assets/img/' . $p['image']) ?>">
         <p class="product-name"><?= esc($p['name']) ?></p>
         <p class="product-desc"> <?= substr($p['description'], 0, 50) . '...' ?></p>
        <p class="product-price">Rp <?= number_format($p['price'],0,',','.') ?></p>
        <div class="product-line"></div>
        
        <p class="product-rating">
            ★<?= $p['avg_rating'] ?>
            <span>(<?= $p['rating_count'] ?>)</span>
        </p>

      </a>
    <?php endforeach; ?>
  </div>

  <div class="see-more">
    <a href="<?= base_url('shop/category/' . urlencode('cat food')) ?>">See More>></a>
  </div>
</section>

<h2 class="shop-title">Cat Supplies</h2>
  <section class="shop-section">
    <div class="product-grid">
      <?php foreach ($supplies as $p): ?>
      <a href="<?= base_url('shop/detail/'.$p['slug']) ?>" class="product-card">
          <img src="<?= base_url('assets/img/' . $p['image']) ?>">
          <p class="product-name"><?= esc($p['name']) ?></p>
          <p class="product-desc"> <?= substr($p['description'], 0, 50) . '...' ?></p>
          <p class="product-price">Rp <?= number_format($p['price'],0,',','.') ?></p>
          <div class="product-line"></div>
          
          <p class="product-rating">
            ★<?= isset($p['avg_rating']) ? $p['avg_rating'] : '0.0' ?>
            <span>(<?= isset($p['rating_count']) ? $p['rating_count'] : '0' ?>)</span>
          </p>

      </a>
      <?php endforeach; ?>
    </div>
    <div class="see-more">
      <a href="<?= base_url('shop/category/' . urlencode('cat supplies')) ?>">See More>></a>
    </div>
  </section>

<h2 class="shop-title">Cat Accessories</h2>
    <section class="shop-section">
      <div class="product-grid">
        <?php foreach ($accessories as $p): ?>
        <a href="<?= base_url('shop/detail/'.$p['slug']) ?>" class="product-card">
            <img src="<?= base_url('assets/img/' . $p['image']) ?>">
            <p class="product-name"><?= esc($p['name']) ?></p>
            <p class="product-desc"> <?= substr($p['description'], 0, 50) . '...' ?></p>
            <p class="product-price">Rp <?= number_format($p['price'],0,',','.') ?></p>
            <div class="product-line"></div>
            
            <p class="product-rating">
                ★<?= isset($p['avg_rating']) ? $p['avg_rating'] : '0.0' ?>
                <span>(<?= isset($p['rating_count']) ? $p['rating_count'] : '0' ?>)</span>
            </p>

        </a>
        <?php endforeach; ?>
      </div>

      <div class="see-more">
        <a href="<?= base_url('shop/category/' . urlencode('cat accessories')) ?>">See More>></a>
      </div>
    </section>
<?= $this->endSection(); ?>