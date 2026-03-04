<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>
<div class="container-booking">
    <div class="pawarca-card">
        <h2 class="title-book">Lets Book!</h2>
        <form action="/booking/checkout" method="post">
            
            <input type="hidden" name="harga_satuan" value="<?= $harga_satuan ?? 0 ?>">
            <input type="hidden" name="detail_layanan" value="<?= $layanan_display ?? '' ?>">
            <input type="text" name="nama_pemilik" class="form-control" placeholder="Nama Pemilik" value="<?= session()->get('username') ?>" required>
            
            <input type="date" name="tanggal_booking" class="form-control" placeholder="Tanggal Booking" required>

            <input type="text" name="ras_kucing" class="form-control" placeholder="Ras Kucing" required>
            <input type="text" name="umur_kucing" class="form-control" placeholder="Umur" required>
            <input type="number" name="jumlah_hewan" class="form-control" placeholder="Jumlah Hewan" required>
            <input type="time" name="jam_kedatangan" class="form-control" placeholder="Jam Kedatangan" required>
            
            <input type="hidden" name="jenis_layanan" value="<?= $jenis_layanan ?? 'Pet Grooming' ?>">
            
            <button type="submit" class="btn btn-pawarca mt-3">Checkout</button>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>