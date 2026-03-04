<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

    <section class="page-title-shop">
      <div class="left-side">
          <a href="<?= base_url('/shop'); ?>" class="back-btn">
              <i class="fa fa-arrow-circle-left"></i> Back
          </a>
      </div>
      <div class="right-side">
          <h1>Pet Shop</h1>
      </div>
    </section>

    <div class="shop-judul">
      <h1><?= ucfirst($category) ?></h1>
    </div>
    <section class="shop-section">
        <div class="product-grid">
          <?php foreach ($products as $p): ?>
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
        <div class="pagination-wrapper">
            <?= $pager->links('shop', 'page_shop'); ?>
        </div>
    </section>

<?= $this->endSection(); ?>
