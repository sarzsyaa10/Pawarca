<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran - Pawarca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
   <style>
    body { 
        background-color: rgba(0, 0, 0, 0.85); 
        font-family: 'Poppins', sans-serif; 
        height: 100vh; 
        display: flex; 
        justify-content: center; 
        align-items: center; 
        margin: 0; 
        overflow-y: auto; 
    }

    .ticket-card { 
        background-color: #FFFBEF; 
        width: 100%; 
        max-width: 450px; 
        border-radius: 20px; 
        padding: 30px; 
        position: relative; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.3); 
        text-align: center; 
    }

    .close-btn { 
        position: absolute; 
        top: 20px; 
        right: 20px; 
        text-decoration: none; 
        color: #333; 
        font-size: 18px; 
        cursor: pointer; 
    }

    .logo-container { 
        width: 90px; 
        height: 90px; 
        background-color: #FAEBD7; 
        border-radius: 50%; 
        margin: 0 auto 15px auto; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        overflow: hidden; 
    }

    .logo-img { 
        width: 60%; 
        height: auto; 
        object-fit: contain; 
        display: block; 
        border-radius: 50%; 
    }

    .brand-name { 
        font-weight: 900; 
        font-size: 24px; 
        color: #000; 
        letter-spacing: 1px; 
        margin-bottom: 5px; 
    }

    .contact-info { 
        font-size: 10px; 
        color: #333; 
        margin-bottom: 20px; 
        display: flex; 
        justify-content: center; 
        gap: 15px; 
    }

    .dashed-line { 
        border-top: 2px dashed #ccc; 
        margin: 15px 0; 
    }

    .detail-row-1 { 
        display: flex; 
        font-size: 12px; 
        margin-bottom: 6px; 
    }

    .label { 
        font-weight: 500; 
        color: #555; 
        min-width: 100px; 
        text-align: left; 
    }

    .value { 
        font-weight: 700; 
        color: #000; 
        text-align: left; 
    }

    .detail-row { 
        display: flex; 
        justify-content: space-between; 
        font-size: 12px; 
        margin-bottom: 5px; 
        text-align: left; 
    }

    .status-value { 
        font-weight: 800; 
        color: #000; 
        text-align: right; 
    }

    .btn-download { 
        background-color: #5D2E2E; 
        color: white; 
        width: 100%; 
        padding: 12px; 
        border-radius: 8px; 
        border: none; 
        font-weight: bold; 
        margin-top: 20px; 
        text-decoration: none; 
        display: block; 
        cursor: pointer;
    }

    .btn-download:hover { 
        background-color: #4a2424; 
        color: #fff; 
    }

    .service-title { 
        font-weight: 800; 
        text-decoration: underline; 
        margin-bottom: 5px; 
        text-align: left; 
        display: block; 
        color: #000; 
        font-size: 14px; 
    }

    .item-list { 
        font-size: 12px; 
        color: #333; 
        text-align: left; 
        margin-bottom: 15px; 
        line-height: 1.4; 
    }
    </style>
</head>
<body>

    <div class="ticket-card">
        <a href="/booking/history" class="close-btn">✕</a>

        <div class="logo-container">
            <img src="<?= base_url('assets/img/pawarcalogo.png') ?>" alt="Logo Pawarca" class="logo-img">
        </div>
        <div class="brand-name">PAWARCA!!</div>

        <div class="contact-info">
            <span><i class="fas fa-phone"></i> 0897678008765</span>
            <span><i class="fas fa-envelope"></i> pawarca.shop@gmail.com</span>
            <span><i class="fab fa-instagram"></i> @pawarca.shop</span>
        </div>

        <div class="dashed-line"></div>

        <div class="text-start">
            <div class="detail-row-1">
                <span class="label">ID Pesanan</span>
                <span class="value">: <?= $booking['id_booking'] ?></span>
            </div>
            
            <div class="detail-row-1">
                <span class="label">ID Pembayaran</span>
                <span class="value">: <?= !empty($booking['id_pembayaran']) ? $booking['id_pembayaran'] : '-' ?></span>
            </div>

            <div class="detail-row-1">
                <span class="label">Tanggal</span>
                <span class="value">: <?= date('d F Y', strtotime($booking['tanggal_booking'])) ?></span>
            </div>

            <?php if ($booking['jenis_layanan'] != 'Pet Shop'): ?>
                <div class="detail-row-1">
                    <span class="label">Jam Kedatangan</span>
                    <span class="value">: <?= date('H:i', strtotime($booking['jam_kedatangan'])) ?></span>
                </div>
            <?php endif; ?>

            <div class="detail-row-1">
                <span class="label">Pesan</span>
                <span class="value">: <?= $booking['pesan_opsional'] ?? '-' ?></span>
            </div>
        </div>

        <div class="dashed-line"></div>

        <div class="text-start mb-3">
            
            <div class="service-title">
            <?= ($booking['jenis_layanan'] == 'Pet Shop') ? 'Items Ordered:' : '1x ' . $booking['jenis_layanan'] ?>
        </div>

        <?php if (!empty($booking['detail_layanan'])): ?>
            <div class="item-detail-list">
                <?= $booking['detail_layanan'] ?>
            </div>
        <?php endif; ?>

            <div class="item-list">
                <?= $booking['detail_layanan'] ?>
            </div>
            
            <div class="detail-row">
                <span class="label">Total Biaya</span>
                <span class="value">Rp <?= number_format($booking['total_harga'], 2, ',', '.') ?></span>
            </div>
            <div class="detail-row">
                <span class="label">Pembayaran</span>
                <span class="value">Rp <?= number_format($booking['total_harga'], 2, ',', '.') ?></span>
            </div>
            <div class="detail-row">
                <span class="label">Kembalian</span>
                <span class="value">Rp 0,-</span>
            </div>
            <div class="detail-row">
                <span class="label">Metode Pembayaran</span>
                <span class="value"><?= $booking['metode_pembayaran'] ?></span>
            </div>
            <div class="detail-row mt-2">
                <span class="label">Status</span>
                <span class="status-value">Lunas</span>
            </div>
        </div>

        <button onclick="window.print()" class="btn-download">
            <i class="fas fa-download me-2"></i> Download
        </button>

    </div>

</body>
</html>