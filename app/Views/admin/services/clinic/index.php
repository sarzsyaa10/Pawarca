<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<h1 class="mb-4">Kelola Layanan Clinic</h1>

<a href="<?= base_url('admin/services/clinic/create') ?>" class="btn btn-primary mb-3">
    + Tambah Layanan Clinic
</a>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th width="5%">No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th width="15%">Gambar</th>
            <th width="20%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if(empty($services)): ?>
            <tr>
                <td colspan="5" class="text-center">Belum ada layanan clinic</td>
            </tr>
        <?php endif; ?>

        <?php $no=1; foreach($services as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= esc($row['nama']) ?></td>
            <td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
            <td>
                <?php if($row['gambar']): ?>
                    <img src="<?= base_url('assets/img/'.$row['gambar']) ?>" width="80">
                <?php endif; ?>
            </td>
            <td>
                <a href="<?= base_url('admin/services/clinic/edit/'.$row['id_clinic']) ?>"
                   class="btn btn-warning btn-sm">Edit</a>

                <a href="<?= base_url('admin/services/clinic/delete/'.$row['id_clinic']) ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Hapus layanan ini?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection() ?>
