<div class="card">
  <a href="<?= base_url('product/' . $p['id']) ?>">
    <div class="card-img">
      <img src="<?= base_url('uploads/' . ($p['image'] ?? 'placeholder.jpg')) ?>" alt="<?= esc($p['name']) ?>">
    </div>
    <div class="card-body">
      <h4 class="card-title"><?= esc($p['name']) ?></h4>
      <p class="card-price">Rp <?= number_format($p['price'],0,',','.') ?></p>
      <div class="card-meta">
        <span class="badge"><?= esc($p['category']) ?></span>
        <span class="rating">⭐ 4.5</span>
      </div>
    </div>
  </a>
</div>
