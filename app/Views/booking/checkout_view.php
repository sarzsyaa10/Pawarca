<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>


    <section class="page-title-shop">
      <div class="left-side">
          <a href="<?= base_url('/shop'); ?>" class="back-btn">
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
            <?php $pickupAddress = "Jl. Dr. Wahidin Sudiro Husodo No.26, Sidakaya Dua, Sidakaya, Kec. Cilacap Sel., Kabupaten Cilacap, Jawa Tengah 53211"; ?>
            <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($pickupAddress) ?>" 
            target="_blank" 
            style="text-decoration: none; color: inherit;">
            <p style="color: #ffff; text-decoration: none;">
                    <?= $pickupAddress ?>
                </p>
            </a>
</div>

    <div class="info-block">
        <div style="display: flex; justify-content: space-between; width: 100%;">
            <h6 style="margin:0;"><i class="fas fa-user"></i> <?= $booking_data['nama_pemilik'] ?></h6>
            <h6 style="margin:0; font-weight:400;"><i class="far fa-calendar-alt"></i> <?= date('d F Y', strtotime($booking_data['tanggal_booking'])) ?></h6>
        </div>
    </div>
 </div>

<div class="checkout-container">
    <form action="/booking/process" method="post">
        
        <?php foreach($booking_data as $key => $val): ?>
            <input type="hidden" name="<?= $key ?>" value="<?= $val ?>">
        <?php endforeach; ?>
        <input type="hidden" name="total_harga" value="<?= $harga_satuan * $booking_data['jumlah_hewan'] ?>">
        <input type="hidden" name="detail_layanan" value="<?= $booking_data['detail_layanan'] ?? 'Pet Service' ?>">

            
            <div class="grid-header">
                <div>Jenis Layanan</div>
                <div>Ras Kucing / Umur</div>
                <div style="text-align: center;">Jumlah</div>
                <div style="text-align: right;">Harga Satuan</div>
                <div style="text-align: right;">Subtotal</div>
            </div>

            <div class="grid-row">
                <div>
                    <span class="service-name">
                        <?php 
                            $parts = explode('-', $booking_data['detail_layanan'] ?? 'Layanan');
                            echo trim(end($parts)); 
                        ?>
                    </span>
                    <span class="service-desc">
                       <?= esc($deskripsi_layanan) ?>
                    </span>
                </div>

                <div>
                    <div class="item-text bold"><?= $booking_data['ras_kucing'] ?></div>
                    <div class="item-text text-muted"><?= $booking_data['umur_kucing'] ?></div>
                </div>

                <div class="item-text" style="text-align: center;">
                    <?= $booking_data['jumlah_hewan'] ?>
                </div>

                <div class="item-text" style="text-align: right;">
                    Rp <?= number_format($harga_satuan, 0, ',', '.') ?>
                </div>

                <div class="item-text bold" style="text-align: right;">
                    Rp <?= number_format($harga_satuan * $booking_data['jumlah_hewan'], 0, ',', '.') ?>
                </div>
            </div>

            <div class="message-total-row">
                <div class="input-pesan-wrapper">
                    <label class="label-pesan">Pesan:</label>
                    <input type="text" name="pesan" class="input-pesan-box" placeholder="Opsional (Tinggalkan Pesan)">
                </div>
                <div class="total-inline-text">
                    Total Pesanan ( 1 Layanan ): &nbsp; <b>Rp <?= number_format($harga_satuan * $booking_data['jumlah_hewan'], 0, ',', '.') ?></b>
                </div>
            </div>
</div>

<div class="content-wrapper">
            <div class="payment-section">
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
                    <span class="val-sum">Rp <?= number_format($harga_satuan * $booking_data['jumlah_hewan'], 2, ',', '.') ?></span>
                </div>
                
                <div class="summary-row">
                    <span class="label-sum" style="font-weight: 700;">Total Pembayaran</span>
                    <span class="val-sum total-final">Rp <?= number_format($harga_satuan * $booking_data['jumlah_hewan'], 2, ',', '.') ?></span>
                </div>

                <button type="submit" class="btn-submit-order">Buat Pesanan</button>
            </div>

        </div> 
</div> 


<?= $this->endSection(); ?>