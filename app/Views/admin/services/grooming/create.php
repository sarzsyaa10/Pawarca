<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<h1>Tambah Layanan Grooming</h1>
<a href="<?= base_url('admin/services/grooming') ?>" class="btn btn-secondary">← Kembali</a>

<?php if(session()->getFlashdata('errors')): ?>
<div class="alert alert-danger">
    <ul>
    <?php foreach(session()->getFlashdata('errors') as $err): ?>
        <li><?= $err ?></li>
    <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form action="<?= base_url('admin/services/grooming/store') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label>Nama Layanan</label>
        <input type="text" name="nama" class="form-control" value="<?= old('nama') ?>" required>
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" value="<?= old('harga') ?>" required>
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control"><?= old('deskripsi') ?></textarea>
    </div>
    <div class="mb-3">
        <label>Gambar</label>
        <input type="file" name="gambar" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
</form>

<?= $this->endSection() ?>
