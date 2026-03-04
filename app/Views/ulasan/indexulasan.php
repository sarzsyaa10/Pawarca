<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<style>
.btn-tulis {
    background-color: #8b3a37;
    color: white;
    padding: 15px 30px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 5px 15px rgba(139, 58, 55, 0.3);
    white-space: nowrap;
}

.btn-tulis:hover {
    background-color: #6d2926;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(139, 58, 55, 0.4);
    color: #fff;
}

body {
    background-color: #faf7ed;
}

.page-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
}

.header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 2px solid rgba(139, 58, 55, 0.1);
    flex-wrap: wrap;
    gap: 20px;
}

.header-title h1 {
    font-size: 42px;
    color: #8b3a37;
    font-weight: 800;
    margin: 0;
}

.header-title p {
    color: #555;
    margin: 0;
    font-size: 18px;
}

.alert-box {
    background-color: #d4edda;
    color: #155724;
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 30px;
    border-left: 5px solid #28a745;
}

.reviews-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 25px;
}

.review-card {
    background: #fff;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    position: relative;
    transition: 0.3s;
    border-top: 4px solid transparent;
}

.review-card:hover {
    transform: translateY(-5px);
    border-top: 4px solid #8b3a37;
}

.card-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
}

.user-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    overflow: hidden;
    background: #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #bbb;
    position: relative;
}

.user-avatar img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.user-info h4 {
    margin: 0;
    font-size: 16px;
    color: #333;
    font-weight: 700;
}

.user-info span {
    font-size: 12px;
    color: #999;
    display: block;
}

.star-display {
    color: #e0e0e0;
    font-size: 18px;
    margin-bottom: 10px;
}

.star-display .filled {
    color: #ffc107;
}

.card-body p {
    color: #555;
    line-height: 1.6;
    font-size: 15px;
    font-style: italic;
    margin: 0;
}

/* MEDIA */
.media-wrapper img {
    width: 100%;
    height: 200px;
    border-radius: 10px;
    margin-bottom: 10px;
    object-fit: cover;
}
</style>

<div class="page-container">

    <div class="header-section">
        <div class="header-title">
            <h1>Apa Kata Mereka?</h1>
            <p>Cerita jujur dari para pecinta anabul di Pawarca.</p>
        </div>

        <a href="<?= base_url('/ulasan/create') ?>" class="btn-tulis">
            <i class="fa fa-pencil"></i> Tulis Pengalamanmu
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert-box">
            <?= session()->getFlashdata('success'); ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert-box" style="background:#f8d7da;color:#721c24;border-left-color:#f5c6cb;">
            <?= session()->getFlashdata('error'); ?>
        </div>
    <?php endif; ?>

    <div class="reviews-grid">
        <?php if (empty($ulasan)): ?>
            <div class="empty-state" style="text-align:center;grid-column:1/-1;">
                <i class="fa fa-comments-o"></i>
                <p>Belum ada ulasan saat ini.<br>Jadilah yang pertama membagikan pengalaman Anda!</p>
            </div>
        <?php else: ?>
            <?php foreach ($ulasan as $u): ?>
                <div class="review-card">
                    <div class="card-header">
                        <div class="user-avatar">
                            <?php
                                $imageName = $u['user_image'] ?? null;
                                $imgPath   = $imageName ? base_url('assets/img/' . $imageName) : null;
                            ?>

                            <?php if ($imageName && file_exists(FCPATH . 'assets/img/' . $imageName)): ?>
                                <img src="<?= $imgPath ?>" alt="Foto User">
                            <?php else: ?>
                                <i class="fa fa-user"></i>
                            <?php endif; ?>
                        </div>

                        <div class="user-info">
                            <h4><?= esc($u['username'] ?? 'User'); ?></h4>
                        </div>
                    </div>

                    <div class="star-display">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="<?= $i <= $u['rating'] ? 'filled' : '' ?>">★</span>
                        <?php endfor; ?>
                    </div>

                    <?php if (!empty($u['media_path'])): ?>
                        <div class="media-wrapper">
                            <?php
                                $imagePath = $u['media_path'];
                                if (strpos($imagePath, '[') === 0) {
                                    $decoded   = json_decode($imagePath, true);
                                    $imagePath = $decoded[0] ?? null;
                                }
                            ?>

                            <?php if ($imagePath): ?>
                                <img src="<?= base_url($imagePath) ?>" alt="Foto Ulasan">
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="card-body">
                        <p>“<?= esc($u['komentar']); ?>”</p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<?= $this->endSection(); ?>
