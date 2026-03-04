<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<section class="page-title-shop">
  <div class="left-side">
      <a href="<?= base_url('/cart'); ?>" class="back-btn">
          <i class="fa fa-arrow-circle-left"></i> Back
      </a>
  </div>
  <div class="right-side">
      <h1>Detail Pesanan</h1>
  </div>
</section>

<div class="header-block"> 
    <div class="info-block">
        <h6><i class="fas fa-map-marker-alt"></i> Alamat Pickup</h6>
        <p>Jl. Lorem Ipsum No. 1, RT 05 / RW 14</p>
    </div>
    
    <div class="info-block">
        <div style="display: flex; justify-content: space-between; width: 100%;">
            <h6 style="margin:0;"><i class="fas fa-user"></i> <?= $booking_data['nama_pemilik'] ?? session()->get('username') ?></h6>
            <h6 style="margin:0; font-weight:400;"><i class="far fa-calendar-alt"></i> <?= date('d F Y') ?></h6>
        </div>
    </div>
</div>

 <form action="/shop/process_order" method="post">
   <div class="checkout-container">

        <div class="grid-header">
            <div>Produk Dipesan</div>
            <div>Deskripsi</div>
            <div style="text-align:right;">Harga</div>
            <div style="text-align:center;">Jumlah</div>
            <div style="text-align:right;">Subtotal</div>
        </div>

        <?php $total = 0; ?>
        <?php foreach ($cartItems as $item):
              $price = (int) ($item['price'] ?? 0);
              $qty   = (int) ($item['qty'] ?? 0);
              $subtotal = $price * $qty;
              $total += $subtotal;
        ?>
          <div class="grid-row">
              <div>
                  <img src="<?= base_url('assets/img/' . ($item['image'] ?? 'default.png')) ?>" 
                       alt="<?= esc($item['name']) ?>" 
                       style="width:50px; height:50px; object-fit:cover; border-radius:4px;">
              </div>

              <div>
                  <span class="service-name" style="font-size:14px;"><?= esc($item['name']) ?></span>
                  <?php if (!empty($item['description'])): ?>
                      <span class="service-desc" style="font-size:11px; color:#666;">
                        <?= substr(esc($item['description']), 0, 50) ?>...
                      </span>
                  <?php endif; ?>
              </div>

              <div class="item-text" style="text-align:right;">
                  Rp <?= number_format($price,0,',','.') ?>
              </div>

              <div class="item-text" style="text-align:center;">
                  <?= $qty ?>
              </div>

              <div class="item-text bold" style="text-align:right;">
                  Rp <?= number_format($subtotal,0,',','.') ?>
              </div>
          </div>
        <?php endforeach; ?>

        <div class="message-total-row">
            <div class="input-pesan-wrapper">
                <label class="label-pesan">Pesan:</label>
                <input type="text" name="pesan" class="input-pesan-box" placeholder="Opsional (Tinggalkan Pesan)">
            </div>
            <div class="total-inline-text">
                Total Pesanan ( <?= count($cartItems) ?> Produk ) : 
                <b>Rp <?= number_format($total,0,',','.') ?></b>
            </div>
        </div>

    </div>

    <div class="content-wrapper"> <div class="payment-section">
            <span class="payment-label">Metode Pembayaran</span>
            <div class="payment-options-group">
                <input type="radio" name="metode_pembayaran" id="cash" value="Cash" checked>
                <label for="cash" class="btn-payment">Cash</label>

                <input type="radio" name="metode_pembayaran" id="qris" value="QRIS">
                <label for="qris" class="btn-payment">QRIS</label>
            </div>
        </div>

        <div class="summary-wrapper">
            <div class="summary-row border-sum">
                <span class="label-sum">Subtotal Pesanan</span>
                <span class="val-sum">Rp <?= number_format($total,0,',','.') ?></span>
            </div>

            <div class="summary-row">
                <span class="label-sum" style="font-weight:700;">Total Pembayaran</span>
                <span class="val-sum total-final">Rp <?= number_format($total,0,',','.') ?></span>
            </div>

            <button type="submit" class="btn-submit-order">Buat Pesanan</button>
        </div>
    </div>

</form> 
<?= $this->endSection(); ?>