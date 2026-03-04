<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<h1>Kelola Layanan Grooming</h1>
<a href="<?= base_url('admin/services/grooming/create') ?>" class="btn btn-primary">+ Tambah Layanan Grooming</a>

<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($services as $s): ?>
        <tr>
            <td><?= $s['id_grooming'] ?></td>
            <td>
                <?php if($s['gambar'] && file_exists(FCPATH.'assets/img/'.$s['gambar'])): ?>
                    <img src="<?= base_url('assets/img/'.$s['gambar']) ?>" width="80">
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td><?= $s['nama'] ?></td>
            <td><?= number_format($s['harga'],0,',','.') ?></td>
            <td><?= $s['deskripsi'] ?></td>
            <td>
                <div style="display:flex; gap:6px; align-items:center;">
                    <a href="<?= base_url('admin/services/grooming/edit/'.$s['id_grooming']) ?>"
                    class="btn btn-sm btn-warning">
                    Edit
                    </a>

                    <form action="<?= base_url('admin/services/grooming/delete/'.$s['id_grooming']) ?>"
                        method="post"
                        onsubmit="return confirm('Yakin ingin hapus?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-danger">
                            Hapus
                        </button>
                    </form>
                </div>
            </td>

        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection() ?>
