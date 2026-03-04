<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Beranda Website</title>

<style>
body {
    font-family: 'Inter', sans-serif;
    background: #f4f6fb;
    margin: 0;
    color: #333;
}
.container {
    max-width: 900px;
    margin: 50px auto;
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 15px 40px rgba(0,0,0,.08);
}
h1 { font-size: 26px; margin-bottom: 5px; }
.subtitle { font-size: 14px; color: #666; margin-bottom: 30px; }

/* Notice Style */
.notice {
    padding: 14px;
    border-radius: 6px;
    font-size: 13px;
    margin-bottom: 20px;
}
.notice-success {
    background: #f1f7ff;
    border-left: 4px solid #3f82ff;
    color: #0c5460;
}
.notice-error {
    background: #fff5f5;
    border-left: 4px solid #dc3545;
    color: #a94442;
}
.notice-info {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    color: #856404;
}

.form-group { margin-bottom: 22px; }
label { font-weight: 600; display: block; margin-bottom: 6px; }
input[type=text], textarea {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ddd;
    box-sizing: border-box; /* Agar padding tidak merusak layout */
}
textarea { min-height: 90px; resize: vertical; }
.preview img {
    max-width: 220px;
    margin-top: 10px;
    border-radius: 10px;
    border: 1px solid #eee;
    padding: 3px;
}
.actions {
    margin-top: 40px;
    display: flex;
    gap: 15px;
}
.btn {
    padding: 12px 22px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
}
.btn-primary { background: #3f82ff; color: white; }
.btn-secondary { background: #e4e7ec; color: #333; text-decoration: none; display: inline-block; text-align: center; }
hr { margin: 40px 0; border: 0; border-top: 1px solid #eee; }
</style>
</head>

<body>
<div class="container">

    <h1>Edit Beranda Website</h1>
    <div class="subtitle">Kelola konten halaman utama Pawarca</div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="notice notice-success">
            ✅ <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="notice notice-error">
            <b>Gagal Menyimpan:</b>
            <ul style="margin: 5px 0 0 15px; padding: 0;">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="notice notice-info">
        ⚠️ Perubahan di halaman ini akan langsung mempengaruhi tampilan website.
    </div>

    <form method="post" action="<?= base_url('admin/home/update') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="form-group">
            <label>Judul Hero</label>
            <input type="text" name="hero_title" value="<?= esc($home['hero_title'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Deskripsi Hero</label>
            <textarea name="hero_desc"><?= esc($home['hero_desc'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Background Hero</label>
            <input type="file" name="hero_bg">
            <div class="preview">
                <?php if (!empty($home['hero_bg'])): ?>
                    <img src="<?= base_url('assets/img/'.$home['hero_bg']) ?>">
                <?php endif; ?>
            </div>
        </div>

        <hr>

        <h3>Promo Carousel</h3>

        <?php for ($i = 1; $i <= 6; $i++): ?>
        <div class="form-group">
            <label>Promo <?= $i ?></label>
            <input type="file" name="promo_<?= $i ?>">
            <div class="preview">
                <?php if (!empty($home["promo_$i"])): ?>
                    <img src="<?= base_url('assets/img/'.$home["promo_$i"]) ?>">
                <?php endif; ?>
            </div>
        </div>
        <?php endfor; ?>

        <hr>

        <div class="form-group">
            <label>Judul Tentang Kami</label>
            <input type="text" name="about_title" value="<?= esc($home['about_title'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Deskripsi Tentang Kami</label>
            <textarea name="about_desc"><?= esc($home['about_desc'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Gambar Tentang Kami</label>
            <input type="file" name="about_img">
            <div class="preview">
                <?php if (!empty($home['about_image'])): ?>
                    <img src="<?= base_url('assets/img/'.$home['about_image']) ?>">
                <?php endif; ?>
            </div>
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="<?= base_url('admin') ?>" class="btn btn-secondary">← Kembali</a>
        </div>

    </form>
</div>
</body>
</html>