<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<h1>Daftar Produk</h1>
<a href="<?= base_url('admin/products/create') ?>" class="btn btn-primary">+ Tambah Produk</a>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($products as $p): ?>
        <tr>
            <td><?= $p['id_products'] ?></td>
            <td>
                <?php if($p['image'] && file_exists(FCPATH.'assets/img/'.$p['image'])): ?>
    <img src="<?= base_url('assets/img/'.$p['image']) ?>" width="100">
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td><?= $p['name'] ?></td>
            <td><?= number_format($p['price'], 0, ',', '.') ?></td>
            <td><?= $p['category'] ?></td>
            <td><?= $p['stock'] ?></td>
            <td>
                <a href="<?= base_url('admin/products/edit/'.$p['id_products']) ?>" class="btn btn-sm btn-warning">Edit</a>
                <form action="<?= base_url('admin/products/delete/'.$p['id_products']) ?>" method="post" style="display:inline;" onsubmit="return confirm('Yakin ingin hapus?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection() ?>
