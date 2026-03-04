<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<div class="detail-container">
    <a href="<?= base_url('/shop'); ?>" class="close-btn">✕</a>
    <div class="detail-images">
      <div class="main-image">
          <img id="mainImage" src="<?= base_url('assets/img/'.$product['image']) ?>">
      </div>
      <div class="thumb-list">
          <img src="<?= base_url('assets/img/'.$product['image']) ?>"
              class="thumb"
              onclick="document.getElementById('mainImage').src=this.src">
          <?php foreach ($image as $img): ?>
              <img src="<?= base_url('assets/img/'.$img['filename']) ?>"
                  class="thumb"
                  onclick="document.getElementById('mainImage').src=this.src">
          <?php endforeach; ?>
      </div>
    </div>

    <div class="detail-info">
        <h2 class="detail-title"><?= esc($product['name']) ?></h2>
        <span class="stock-badge"><?= $product['stock'] ?> in stock</span>

        <div class="detail-divider"></div>

        <p class="detail-desc">
            <?= esc($product['description']) ?>
        </p>
        <div class="detail-price">
            Rp <?= number_format($product['price'], 0, ',', '.') ?>
        </div>

        <form action="<?= base_url('cart/add') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id_products" value="<?= $product['id_products']; ?>">
            <input type="hidden" name="qty" id="qty_add_cart" value="1">

            <div class="qty-cart-row">

                <div class="qty-box">
                    <input type="number" id="qtyInput" value="1" min="1" max="<?= $product['stock'] ?>" class="qty-input-custom">

                    <div class="qty-arrows">
                        <span class="arrow up" style="user-select: none;">&#x25B2;</span>
                        <span class="arrow down" style="user-select: none;">&#x25BC;</span>
                    </div>
                </div>

                <div class="detail-buttons">
                    <button type="submit" class="add-cart">
                        <i class="fa fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
            </div>
        </form>

        <form action="<?= base_url('checkout/buyNow'); ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= $product['id_products']; ?>">
            <input type="hidden" name="qty" id="qty_buy_now" value="1">

            <div class="detail-buttons">
                <button type="submit" class="buy-now">Buy It Now</button>
            </div>
        </form>
    </div>
</div>

<script>
    const maxStock = <?= (int)$product['stock']; ?>;

    const qtyInput    = document.getElementById('qtyInput');
    const qtyAddCart  = document.getElementById('qty_add_cart');
    const qtyBuyNow   = document.getElementById('qty_buy_now');

    const btnUp   = document.querySelector('.arrow.up');
    const btnDown = document.querySelector('.arrow.down');

    // Fungsi Update Nilai (Input & Hidden Forms)
    function updateVal(val) {
        if (val < 1) val = 1;
        if (val > maxStock) {
            alert("Jumlah melebihi stok tersedia (" + maxStock + ")!");
            val = maxStock;
        }

        qtyInput.value   = val;
        qtyAddCart.value = val;
        qtyBuyNow.value  = val;
    }

    qtyInput.addEventListener('change', function() {
        let val = parseInt(this.value);
        if (isNaN(val)) val = 1;
        updateVal(val);
    });

    btnUp.addEventListener('click', () => {
        let val = parseInt(qtyInput.value) || 1;
        updateVal(val + 1);
    });

    btnDown.addEventListener('click', () => {
        let val = parseInt(qtyInput.value) || 1;
        if (val > 1) {
            updateVal(val - 1);
        }
    });
</script>

<?= $this->endSection(); ?>