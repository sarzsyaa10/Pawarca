<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<div class="profile-container-edit">
    <div class="profile-top-header">
        <a href="<?= base_url('profile') ?>" class="back-button">
            <i class="fa fa-arrow-left"></i>
        </a>
        <h2>Edit Profil</h2>
    </div>
    <div class="profile-card">

        <?php 
            $imageName = $user->user_image ?? null; 
            $hasUploadedImage = ($imageName && $imageName !== 'pawarcalogo.png');
            $imgSource = base_url('assets/img/' . $imageName);
        ?>
        
        <div class="profile-photo-wrapper">
            <?php if (!$hasUploadedImage): ?>
                <div id="iconPlaceholder" class="profile-photo" style="display: flex; align-items: center; justify-content: center; background: #eee;">
                     <i class="fa fa-user fa-3x" style="color: #ccc;"></i>
                </div>
                <img id="previewImage" class="profile-photo" style="display: none;">
            <?php else: ?>
                <img id="previewImage" src="<?= $imgSource ?>" class="profile-photo">
            <?php endif; ?>
        </div>

        <?php if (session()->has('errors')) : ?>
            <div class="alert alert-danger" style="color: red; font-size: 14px; margin-bottom: 15px;">
                <ul style="padding-left: 20px; margin: 0;">
                <?php foreach (session('errors') as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>

        <form action="<?= base_url('profile/update') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <label for="user_image" class="change-photo" style="cursor: pointer; color: #5D2E2E; font-weight: bold; display: block; text-align: center; margin-bottom: 20px;">
               Ubah Foto Profil
            </label>
            <input type="file" name="user_image" id="user_image" accept="image/*" style="display: none;">
            
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="username" value="<?= esc($user->username) ?>" placeholder="Nama Lengkap" required>
            </div>
            
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= esc($user->email) ?>" placeholder="Email" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="alamat" value="<?= esc($user->alamat) ?>" placeholder="Alamat">
            </div>

            <div class="form-group">
                <label>Nomor Handphone</label>
                <input type="number" name="nohp" value="<?= esc($user->nohp) ?>" placeholder="Nomor Handphone">
            </div>

            <button type="submit" class="btn-save" style="background-color: #5D2E2E; color: white; width: 100%; padding: 12px; border: none; border-radius: 8px; font-weight: bold; margin-top: 10px; cursor: pointer;">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<script>
    document.getElementById('user_image').onchange = function(evt) {
        const [file] = evt.target.files
        if (file) {
            const iconPlaceholder = document.getElementById('iconPlaceholder');
            const previewImage = document.getElementById('previewImage');
            
            if (iconPlaceholder) {
                iconPlaceholder.style.display = 'none';
            }
            
            previewImage.style.display = 'block';
            previewImage.src = URL.createObjectURL(file);
        }
    }
</script>

<?= $this->endSection() ?>