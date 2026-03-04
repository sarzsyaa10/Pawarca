<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<style>
.product-main-img {
    width: 120px;
    height: auto;
    object-fit: contain;
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 5px;
}

.extra-images {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 15px;
    margin-top: 10px;
}

.extra-images img {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #ddd;
}

.section-title {
    font-weight: 600;
    margin-top: 30px;
    margin-bottom: 10px;
}
</style>

<h1>Edit Produk</h1>
<a href="<?= base_url('admin/products') ?>" class="btn btn-secondary mb-3">← Kembali</a>

<?php if(session()->getFlashdata('errors')): ?>
<div class="alert alert-danger">
    <ul>
        <?php foreach(session()->getFlashdata('errors') as $err): ?>
            <li><?= $err ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form action="<?= base_url('admin/products/update/'.$product['id_products']) ?>"
      method="post"
      enctype="multipart/form-data">

<?= csrf_field() ?>

<!-- DATA PRODUK -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Nama Produk</label>
        <input type="text" name="name" class="form-control"
               value="<?= old('name',$product['name']) ?>" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Harga</label>
        <input type="number" name="price" class="form-control"
               value="<?= old('price',$product['price']) ?>" required>
    </div>
</div>

<div class="mb-3">
    <label>Deskripsi</label>
    <textarea name="description" class="form-control" rows="3"><?= old('description',$product['description']) ?></textarea>
</div>

<!-- GAMBAR UTAMA -->
<div class="section-title">Gambar Utama</div>

<?php if($product['image'] && file_exists(FCPATH.'assets/img/'.$product['image'])): ?>
    <img src="<?= base_url('assets/img/'.$product['image']) ?>"
         class="product-main-img mb-2">
<?php endif; ?>

<input type="file" name="image" class="form-control">
<small class="text-muted">Kosongkan jika tidak ingin mengganti</small>

<!-- GAMBAR TAMBAHAN -->
<div class="section-title">Gambar Tambahan</div>

<div class="extra-images">
<?php foreach ($images as $img): ?>
    <div>
        <img src="<?= base_url('assets/img/'.$img['filename']) ?>">
        <input type="file"
               name="extra_images[<?= $img['id'] ?>]"
               class="form-control form-control-sm mt-2">
    </div>
<?php endforeach; ?>
</div>

<button type="submit" class="btn btn-success mt-4">
    Simpan Perubahan
</button>

</form>

<?= $this->endSection() ?>
