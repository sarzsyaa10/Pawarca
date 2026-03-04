<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<section class="page-title-shop">
  <div class="left-side">
    <a href="<?= base_url('/shop'); ?>" class="back-btn">
      <i class="fa fa-arrow-circle-left"></i> Back
    </a>
  </div>
  <div class="right-side">
    <h1>Keranjang (<?= $totalQty ?? 0 ?>)</h1>
  </div>
</section>

<div class="cart-wrap container">

<?php if (empty($cart)): ?>

  <div class="empty-cart-box">
    <h3>Keranjang Kosong</h3>
    <p>Belum ada produk nih.</p>
    <a href="<?= base_url('/shop') ?>" class="btn-action btn-brown">
      Belanja Dulu
    </a>
  </div>

<?php else: ?>

<form action="<?= base_url('checkout/cart') ?>" method="POST" id="checkoutForm">
  <?= csrf_field() ?>

  <div class="cart-table-header">
    <div class="col-check">
      <input type="checkbox" id="checkAll">
    </div>
    <div class="col-product">Produk</div>
    <div class="col-price1">Harga</div>
    <div class="col-qty1">Kuantitas</div>
    <div class="col-subtotal1">Total Harga</div>
  </div>

  <div class="cart-list">
    <?php foreach ($cart as $item): 
      $id       = $item['id_products'];
      $name     = $item['name'];
      $image    = $item['image'] ?? 'default.png';
      $price    = (int) $item['price'];
      $qty      = (int) $item['qty'];
      $subtotal = $price * $qty;
    ?>
    <div class="cart-row">

      <div class="col-check">
        <input type="checkbox"
               class="selItem"
               name="selected[]"
               value="<?= esc($id) ?>">
      </div>

      <div class="col-product">
        <img src="<?= base_url('assets/img/' . $image) ?>" class="product-thumb">
        <div class="product-title"><?= esc($name) ?></div>
      </div>

      <div class="col-price">
        Rp <?= number_format($price, 0, ',', '.') ?>
      </div>

      <div class="col-qty">
        <a href="<?= base_url('cart/updateQty/' . $id . '/minus') ?>"
           class="qty-btn">−</a>

        <input type="number"
               class="qty-input"
               value="<?= esc($qty) ?>"
               data-id="<?= $id ?>"
               min="0">

        <a href="<?= base_url('cart/updateQty/' . $id . '/plus') ?>"
           class="qty-btn">+</a>
      </div>

      <div class="col-subtotal">
        <div class="subtotal-text">
          Rp <span class="subtotal-val">
            <?= number_format($subtotal, 0, ',', '.') ?>
          </span>
        </div>

        <button type="submit"
                name="selected[]"
                value="<?= esc($id) ?>"
                class="btn-checkout-mini">
          Checkout
        </button>
      </div>

    </div>
    <?php endforeach; ?>
  </div>

  <div class="cart-bottom-bar">
    <div class="total-info">
      Total Pilihan: Rp <span id="grandTotal">0</span>
    </div>
    <button type="submit" class="btn-checkout-main">
      Checkout Pilihan
    </button>
  </div>

</form>
<?php endif; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

  const checkAll = document.getElementById('checkAll');
  const items   = document.querySelectorAll('.selItem');
  const totalEl = document.getElementById('grandTotal');

  function hitungTotal() {
    let total = 0;

    items.forEach(cb => {
      if (cb.checked) {
        const row = cb.closest('.cart-row');
        const val = row
          .querySelector('.subtotal-val')
          .innerText
          .replace(/\./g, '');

        total += parseInt(val) || 0;
      }
    });

    totalEl.innerText = new Intl.NumberFormat('id-ID').format(total);
  }

  if (checkAll) {
    checkAll.addEventListener('change', function () {
      items.forEach(cb => cb.checked = this.checked);
      hitungTotal();
    });
  }

  items.forEach(cb => cb.addEventListener('change', hitungTotal));

  const qtyInputs = document.querySelectorAll('.qty-input');

  qtyInputs.forEach(input => {

    input.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        lakukanUpdate(this);
      }
    });

    input.addEventListener('change', function () {
      lakukanUpdate(this);
    });

  });

  function lakukanUpdate(el) {
    const id  = el.getAttribute('data-id');
    const val = el.value;

    if (val === '') return;

    window.location.href =
      '<?= base_url("cart/updateQty/") ?>' + '/' + id + '/' + val;
  }

});
</script>

<?= $this->endSection(); ?>
