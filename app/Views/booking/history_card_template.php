<?php 
    $rawStatus = $row['status_pembayaran'];
    $statusDisplay = $rawStatus;
    
    if($rawStatus == 'Lunas') $statusDisplay = 'Selesai';
    if($rawStatus == 'Batal') $statusDisplay = 'Dibatalkan';

    $imageFile = !empty($row['gambar']) ? $row['gambar'] : 'default.jpg';
    $imgSrc = base_url('assets/img/' . $imageFile);
    
    $isShop = ($row['jenis_layanan'] == 'Pet Shop');

    $hargaFormat = number_format($row['total_harga'], 0, ',', '.');
    
    $subtitle = "Total Pesanan ( " . esc($row['jumlah_hewan']) . " " . ($isShop ? 'Produk' : 'Layanan') . " )";


    $reviewUrl = '#';
    if ($isShop && $rawStatus == 'Lunas' && !empty($row['items'])) {
        $firstItem = $row['items'][0];
        if (isset($firstItem['id_products'])) {
            $reviewUrl = base_url('ulasan/create?type=produk&id=' . $firstItem['id_products']);
        } elseif (isset($firstItem['id_supplies'])) {
            $reviewUrl = base_url('ulasan/create?type=supplies&id=' . $firstItem['id_supplies']);
        } elseif (isset($firstItem['id_accessories'])) {
            $reviewUrl = base_url('ulasan/create?type=accessories&id=' . $firstItem['id_accessories']);
        } else {
            $idFallback = $firstItem['id_item'] ?? $firstItem['id'] ?? 0;
            $reviewUrl = base_url('ulasan/create?type=produk&id=' . $idFallback);
        }
    }
?>

<style>
    .history-card-item {
        background-color: #fffbf2; 
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        position: relative;
        display: flex;
        align-items: center; 
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .card-thumb {
        width: 100px;
        height: 100px;
        border-radius: 10px;
        object-fit: cover;
        margin-right: 20px;
        background-color: #eee;
    }

    .card-details {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .card-title {
        font-family: sans-serif;
        font-weight: 700;
        font-size: 1.1rem;
        color: #000;
        margin-bottom: 5px;
        text-transform: uppercase; 
    }

    .card-subtitle {
        font-size: 0.9rem;
        color: #555;
        margin-bottom: 5px;
    }

    .card-price {
        font-weight: 700;
        font-size: 1rem;
        color: #000;
    }

    .card-status-top {
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 0.85rem;
        color: #444;
    }

    .card-actions-area {
        position: absolute;
        bottom: 20px;
        right: 20px;
        display: flex;
        gap: 10px;
    }

    .btn-brown-custom {
        background-color: #5d2e2e; 
        color: #fff;
        padding: 8px 20px;
        border-radius: 5px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        border: none;
        display: inline-block;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-brown-custom:hover { background-color: #4a2424; color: #fff; }
    
    @media (max-width: 768px) {
        .history-card-item { flex-direction: column; align-items: flex-start; }
        .card-status-top { top: 10px; right: 10px; }
        .card-actions-area { position: relative; bottom: auto; right: auto; margin-top: 15px; align-self: flex-end; }
        .card-thumb { width: 80px; height: 80px; margin-bottom: 10px; }
    }
</style>

<div class="history-card-item">
    <div class="card-status-top">
        <?= $statusDisplay ?>
    </div>

    <img src="<?= $imgSrc ?>" alt="Img" class="card-thumb">

    <div class="card-details">
        <div class="card-title">
            <?= esc($row['detail_layanan'] ?? $row['jenis_layanan']) ?>
        </div>
        <div class="card-subtitle">
            <?= $subtitle ?>
        </div>
        <div class="card-price">
            Rp <?= $hargaFormat ?>
        </div>
    </div>

    <div class="card-actions-area">
        
        <?php if ($isShop): ?>
            <a href="<?= base_url('/shop') ?>" class="btn-brown-custom">Beli Lagi</a>
        <?php else: ?>
            <a href="<?= base_url('booking/form') ?>" class="btn-brown-custom">Book Lagi</a>
        <?php endif; ?>

        <?php if ($rawStatus == 'Lunas'): ?>
            <a href="<?= base_url('booking/cetak/struk/' . $row['id_booking']) ?>" class="btn-brown-custom">Cetak Struk</a>
            
            <?php if ($isShop && !empty($row['items'])): ?>
                <a href="<?= $reviewUrl ?>" class="btn-brown-custom">Ulasan</a>
            <?php endif; ?>

        <?php elseif ($rawStatus == 'Menunggu Konfirmasi'): ?>
            <button class="btn-brown-custom" style="opacity: 0.8; cursor: default;">Sedang Proses</button>

        <?php elseif ($rawStatus == 'Menunggu Pembayaran'): ?>
             <?php if ($row['metode_pembayaran'] == 'QRIS'): ?>
                <a href="<?= base_url('booking/success/' . $row['id_booking']) ?>" class="btn-brown-custom">Upload Bukti</a>
             <?php endif; ?>
        <?php endif; ?>

    </div>
</div>