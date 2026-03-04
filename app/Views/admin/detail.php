<?= $this->extend('admin/layout'); ?>
<?= $this->section('content'); ?>

<a href="<?= base_url('admin') ?>" class="btn btn-outline-secondary mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>

<div class="row">
    <div class="col-md-7">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-bold py-3">Rincian Pesanan</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td class="text-muted" width="140">ID Transaksi</td>
                        <td class="fw-bold"><?= $data['id_booking'] ?? $data['id_order'] ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Nama Pelanggan</td>
                        <td><?= esc($data['nama_pemilik']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal</td>
                        <td><?= date('d M Y', strtotime($data['tanggal_booking'] ?? $data['tanggal_order'])) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Layanan / Item</td>
                        <td>
                            <?php if($type == 'shop'): ?>
                                Pembelian Produk Pet Shop
                            <?php else: ?>
                                <?= esc($data['jenis_layanan']) ?> (<?= $data['jumlah_hewan'] ?> Ekor)
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Catatan</td>
                        <td><?= esc($data['pesan_opsional'] ?? '-') ?></td>
                    </tr>
                    <tr class="border-top mt-2">
                        <td class="fw-bold pt-3">TOTAL BAYAR</td>
                        <td class="fw-bold text-success fs-5 pt-3">Rp <?= number_format($data['total_harga'], 0, ',', '.') ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold py-3">Validasi Pembayaran</div>
            <div class="card-body text-center">
                
                <?php if(!empty($data['bukti_transfer'])): ?>
                    <div class="mb-3 p-2 border rounded bg-light">
                        <p class="mb-2 text-start small fw-bold text-muted">Bukti Transfer User:</p>
                        <img src="<?= base_url('assets/bukti/' . $data['bukti_transfer']) ?>" 
                             class="img-fluid rounded shadow-sm" 
                             style="max-height: 300px; cursor: pointer;"
                             onclick="window.open(this.src, '_blank')">
                        <div class="small text-muted mt-2">Klik gambar untuk zoom</div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning py-4">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>
                        User belum mengupload bukti pembayaran.
                    </div>
                <?php endif; ?>

                <hr>

                <form action="<?= base_url('admin/update-status') ?>" method="post">
                    <input type="hidden" name="id_transaksi" value="<?= $data['id_booking'] ?? $data['id_order'] ?>">

                    <div class="mb-3 text-start">
                        <label class="form-label fw-bold">Ubah Status:</label>
                        <select name="status_pembayaran" class="form-select form-select-lg">
                            <option value="Menunggu Pembayaran" <?= ($data['status_pembayaran'] == 'Menunggu Pembayaran') ? 'selected' : '' ?>>Menunggu Pembayaran</option>
                            <option value="Menunggu Konfirmasi" <?= ($data['status_pembayaran'] == 'Menunggu Konfirmasi') ? 'selected' : '' ?>>Menunggu Konfirmasi</option>
                            <option value="Lunas" <?= ($data['status_pembayaran'] == 'Lunas') ? 'selected' : '' ?> class="fw-bold text-success">✔ Lunas (ACC)</option>
                            <option value="Batal" <?= ($data['status_pembayaran'] == 'Batal') ? 'selected' : '' ?> class="text-danger">✖ Batalkan</option>
                        </select>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Simpan Status</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>