<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<style>
    .search-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }
    .search-header {
        margin-bottom: 30px;
        border-bottom: 2px solid #eee;
        padding-bottom: 15px;
    }
    .search-header h2 {
        color: #5d2e2e;
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        margin: 0;
    }
    .section-label {
        font-size: 1.2rem;
        font-weight: bold;
        color: #333;
        margin: 30px 0 15px 0;
        display: inline-block;
        border-bottom: 3px solid #fbc02d;
        padding-bottom: 5px;
    }

    .search-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); 
        gap: 25px;
    }

    .search-card {
        background: #fff;
        border: 1px solid #f0f0f0;
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        color: inherit;
    }
    
    .search-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        border-color: #fbc02d;
    }

    .card-img-wrapper {
        width: 100%;
        height: 180px; 
        background-color: #f9f9f9;
        position: relative;
    }
    .card-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover; 
        object-position: center;
    }

    .card-body {
        padding: 15px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    .card-title {
        font-size: 1rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 8px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .card-desc {
        font-size: 0.85rem;
        color: #777;
        margin-bottom: 15px;
        flex-grow: 1;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .card-price {
        font-size: 1rem;
        font-weight: 800;
        color: #d32f2f;
        margin-top: auto;
    }

    .empty-state {
        background: #fffbf2;
        padding: 20px;
        border-radius: 8px;
        color: #888;
        text-align: center;
        font-style: italic;
    }
</style>

<div class="search-container">
    
    <div class="search-header">
        <h2>Hasil Pencarian: "<?= esc($keyword) ?>"</h2>
    </div>

    <div class="section-label">Produk</div>
    
    <?php if (!empty($products)): ?>
        <div class="search-grid">
            <?php foreach ($products as $p): ?>
                <a href="<?= base_url('shop/detail/'.$p['slug']) ?>" class="search-card">
                    <div class="card-img-wrapper">
                        <img src="<?= base_url('assets/img/' . ($p['image'] ?: 'default.jpg')) ?>" alt="<?= esc($p['name']) ?>">
                    </div>
                    <div class="card-body">
                        <div class="card-title"><?= esc($p['name']) ?></div>
                        <div class="card-desc"><?= esc($p['description']) ?></div>
                        <div class="card-price">Rp <?= number_format($p['price'], 0, ',', '.') ?></div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fa fa-box-open"></i> Tidak ada produk yang ditemukan untuk kata kunci ini.
        </div>
    <?php endif; ?>


    <div class="section-label" style="margin-top: 50px;">Layanan</div>

    <?php if (!empty($services)): ?>
        <div class="search-grid">
            <?php foreach ($services as $s): ?>
                <div class="search-card">
                    <div class="card-img-wrapper">
                        <img src="<?= base_url('assets/img/' . ($s['gambar'] ?: 'default.jpg')) ?>" alt="<?= esc($s['nama']) ?>">
                    </div>
                    <div class="card-body">
                        <div class="card-title"><?= esc($s['nama']) ?></div>
                        <div class="card-desc"><?= esc($s['deskripsi']) ?></div>
                        <div class="card-price">Rp <?= number_format($s['harga'], 0, ',', '.') ?></div>
                        
                        <a href="<?= base_url('booking/form') ?>" style="margin-top:10px; text-align:center; background:#5d2e2e; color:white; padding:5px; border-radius:4px; text-decoration:none; font-size:0.85em;">
                            Book Now
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fa fa-paw"></i> Tidak ada layanan yang ditemukan.
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>