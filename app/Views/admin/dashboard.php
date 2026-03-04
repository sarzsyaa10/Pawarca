<?= $this->extend('admin/layout'); ?>
<?= $this->section('content'); ?>

<h3 class="mb-4">Daftar Transaksi Masuk</h3>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">ID Transaksi</th>
                    <th>Nama User</th>
                    <th>Tipe</th>
                    <th>Total Harga</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $gabungan = array_merge($bookings, $orders);
                // Sort array berdasarkan tanggal terbaru
                usort($gabungan, function($a, $b) {
                   $tglA = $a['created_at'] ?? $a['tanggal_booking'];
                   $tglB = $b['created_at'] ?? $b['tanggal_order'];
                   return strtotime($tglB) - strtotime($tglA);
                });

                foreach($gabungan as $row): 
                    $id = $row['id_booking'] ?? $row['id_order'];
                    
                    // Class status
                    $st = $row['status_pembayaran'];
                    $cls = 'bg-secondary text-white';
                    if($st == 'Lunas') $cls = 'st-lunas';
                    elseif($st == 'Menunggu Konfirmasi') $cls = 'st-menunggu-konfirmasi';
                    elseif($st == 'Menunggu Pembayaran') $cls = 'st-menunggu-pembayaran';
                    elseif($st == 'Batal') $cls = 'st-batal';
                ?>
                <tr>
                    <td class="ps-4 fw-bold"><?= $id ?></td>
                    <td><?= esc($row['nama_pemilik']) ?></td>
                    <td>
                        <?php if(strpos($id, 'SHOP') === 0): ?>
                            <span class="badge bg-primary">Shop</span>
                        <?php else: ?>
                            <span class="badge bg-info text-dark">Service</span>
                        <?php endif; ?>
                    </td>
                    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    <td><?= $row['metode_pembayaran'] ?></td>
                    <td><span class="status-badge <?= $cls ?>"><?= $st ?></span></td>
                    <td>
                        <a href="<?= base_url('admin/detail/' . $id) ?>" class="btn btn-sm btn-dark">
                            Detail / Validasi
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection(); ?>