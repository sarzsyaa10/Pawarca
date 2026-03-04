<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<h1 class="mb-4">Edit Layanan Clinic</h1>

<a href="<?= base_url('admin/services/clinic') ?>" class="btn btn-secondary mb-3">
    ← Kembali
</a>

<form action="<?= base_url('admin/services/clinic/update/'.$service['id_clinic']) ?>"
      method="post" enctype="multipart/form-data">

    <?= csrf_field() ?>

    <div class="mb-3">
        <label>Nama Layanan</label>
        <input type="text" name="nama"
               class="form-control"
               value="<?= esc($service['nama']) ?>" required>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga"
               class="form-control"
               value="<?= esc($service['harga']) ?>" required>
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi"
                  rows="4"
                  class="form-control"><?= esc($service['deskripsi']) ?></textarea>
    </div>

    <div class="mb-3">
        <label>Gambar Saat Ini</label><br>
        <?php if($service['gambar']): ?>
            <img src="<?= base_url('assets/img/'.$service['gambar']) ?>" width="120">
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label>Ganti Gambar (Opsional)</label>
        <input type="file" name="gambar" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">
        Update
    </button>
</form>

<?= $this->endSection() ?>
