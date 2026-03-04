<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran - Pawarca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { background-color: rgba(0, 0, 0, 0.85); 
            font-family: 'Poppins', sans-serif; 
            height: 100vh; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            margin: 0; 
            overflow: hidden; 
        }
        .popup-card { background-color: #FFFBEF; 
            width: 100%; 
            max-width: 600px; 
            border-radius: 12px; 
            padding: 30px; 
            position: relative; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.3); 
            animation: popIn 0.3s ease-out; 
        }
        @keyframes popIn { 
            0% { transform: scale(0.8); opacity: 0; } 
            100% { transform: scale(1); opacity: 1; } 
        }
        .close-btn { 
            position: absolute; 
            top: 20px; left: 20px; 
            text-decoration: none; 
            color: #333; 
            font-weight: 500; 
            font-size: 14px; 
            display: flex; 
            align-items: center; 
            gap: 5px; 
            cursor: pointer; 
        }
        .close-btn:hover { 
            color: #8B3A3A; 
        }
        .shop-name { 
            font-weight: 800; 
            color: #000; 
            font-size: 1.1rem; 
            margin-bottom: 5px; 
        }
        .shop-address { 
            font-size: 0.9rem; 
            color: #555; 
            margin-bottom: 5px; 
        }
        .booking-id { 
            font-weight: bold; 
            color: #000; 
            font-size: 0.95rem; 
            margin-bottom: 25px; 
        }
        .qris-box { 
            background: #fff; 
            padding: 15px; 
            border-radius: 15px; 
            display: inline-block; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
            margin-bottom: 20px; 
        }
        .qris-img { 
            width: 180px; 
            height: 180px; 
        }
        .btn-pawarca {
             background-color: #5D2E2E; 
             color: white; 
             padding: 10px 20px; 
             border-radius: 8px; 
             border: none; 
             font-weight: 600; 
             font-size: 14px; 
             transition: 0.3s; 
             text-decoration: none; 
             display: inline-block; 
            }
        .btn-pawarca:hover {
             background-color: #703737; 
             color: white; 
            }
        .success-circle { 
            width: 80px; 
            height: 80px; 
            background-color: #2ECC71; 
            border-radius: 50%; 
            color: white; 
            font-size: 40px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0 auto 20px auto; 
        }
    </style>
</head>
<body>

    <div class="popup-card text-center">
        
        <a href="/booking/history" class="close-btn">
            ✕ 
        </a>

        <?php if ($booking['metode_pembayaran'] == 'Cash'): ?>
            <div class="mt-4">
                <div class="success-circle">✔</div>
                <h4 style="font-weight:800; color:#333;">Pesanan Berhasil Disimpan</h4>
                
                <p class="text-muted mt-3" style="font-size: 0.9rem; line-height: 1.6;">
                    
                    <?php if($booking['jenis_layanan'] == 'Pet Shop'): ?>
                        "Terima kasih telah berbelanja. Silakan lakukan pembayaran sebesar <strong>Rp <?= number_format($booking['total_harga']) ?></strong> 
                        di kasir saat pengambilan barang dengan menunjukkan Tiket Pesanan Anda."
                    <?php else: ?>
                        "Mohon datang sesuai jadwal pada jam <strong><?= date('H:i', strtotime($booking['jam_kedatangan'])) ?></strong>. 
                        Pembayaran sebesar <strong>Rp <?= number_format($booking['total_harga']) ?></strong> 
                        dapat dilakukan di kasir saat kedatangan."
                    <?php endif; ?>

                </p>

                <div class="mt-4 d-flex justify-content-center gap-3">
                    <a href="/booking/history" class="btn btn-pawarca">Riwayat Pesanan</a>
                    <a href="/booking/cetak/tiket/<?= $booking['id_booking'] ?>" class="btn btn-pawarca">Cetak Tiket Pesanan</a>
                </div>
            </div>

        <?php else: ?>

            <?php if($booking['status_pembayaran'] == 'Menunggu Konfirmasi'): ?>
                <div class="mt-4">
                    <div class="success-circle">✔</div>
                    <h4 style="font-weight:800; color:#333;">Bukti Pembayaran Diterima!</h4>
                    <p class="text-muted mt-3" style="font-size: 0.9rem;">
                        "Terima kasih! Bukti pembayaran berhasil diupload. Admin kami <br>
                        akan memverifikasi pembayaranmu dalam waktu 1x24 jam."
                    </p>
                    <div class="mt-4">
                        <a href="/booking/history" class="btn btn-pawarca">Riwayat Pesanan</a>
                        <div class="mt-2 text-muted small">Cek status pesananmu di Riwayat Pesanan!</div>
                    </div>
                </div>

            <?php else: ?>
                <div class="mt-3">
                    <div class="shop-name">PAWARCA - CILACAP</div>
                    <div class="shop-address">Jl. Lorem Ipsum No. 1, RT 05 / RW 14</div>
                    <div class="booking-id">ID PESANAN: <?= $booking['id_booking'] ?></div>

                    <div class="qris-box">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=<?= $booking['id_booking'] ?>" class="qris-img" alt="QRIS">
                    </div>

                    <p class="text-muted small mb-3">Scan untuk membayar <strong>Rp <?= number_format($booking['total_harga']) ?></strong></p>

                    <div class="d-flex justify-content-center gap-3 mt-3">
                        <a href="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=<?= $booking['id_booking'] ?>&download=1" class="btn btn-pawarca" download>
                            Unduh QRIS
                        </a>
                        <button type="button" class="btn btn-pawarca" data-bs-toggle="modal" data-bs-target="#uploadModal">
                            Upload Bukti Pembayaran
                        </button>
                    </div>
                </div>
            <?php endif; ?>

        <?php endif; ?>
    </div>

    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color: #FFFBEF; border-radius: 12px;">
          <div class="modal-header border-0">
            <h5 class="modal-title" style="font-weight:bold; color:#5D2E2E;">Upload Bukti Transfer</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form action="/booking/upload" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id_booking" value="<?= $booking['id_booking'] ?>">
                <div class="mb-3">
                    <input class="form-control" type="file" name="bukti_transfer" required accept="image/*">
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-pawarca">Kirim Bukti</button>
                </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>