<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<h1>Edit Layanan Grooming</h1>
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

<form action="<?= base_url('admin/services/grooming/update/'.$service['id_grooming']) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label>Nama Layanan</label>
        <input type="text" name="nama" class="form-control" value="<?= old('nama',$service['nama']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" value="<?= old('harga',$service['harga']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control"><?= old('deskripsi',$service['deskripsi']) ?></textarea>
    </div>
    <div class="mb-3">
        <label>Gambar</label><br>
        <?php if($service['gambar'] && file_exists(FCPATH.'assets/img/'.$service['gambar'])): ?>
            <img src="<?= base_url('assets/img/'.$service['gambar']) ?>" width="100"><br>
        <?php endif; ?>
        <input type="file" name="gambar" class="form-control">
        <small>Kosongkan jika tidak ingin mengganti gambar</small>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
</form>

<?= $this->endSection() ?>
