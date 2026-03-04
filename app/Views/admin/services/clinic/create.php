<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<h1 class="mb-4">Tambah Layanan Clinic</h1>

<a href="<?= base_url('admin/services/clinic') ?>" class="btn btn-secondary mb-3">
    ← Kembali
</a>

<?php if(session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach(session()->getFlashdata('errors') as $err): ?>
                <li><?= $err ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= base_url('admin/services/clinic/store') ?>"
      method="post" enctype="multipart/form-data">

    <?= csrf_field() ?>

    <div class="mb-3">
        <label>Nama Layanan</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Gambar</label>
        <input type="file" name="gambar" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">
        Simpan
    </button>
</form>

<?= $this->endSection() ?>
