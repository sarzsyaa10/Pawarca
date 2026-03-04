<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<div class="profile-page">
    <div class="profile-top-header">
        <a href="<?= base_url('/') ?>" class="back-button">
            <i class="fa fa-arrow-left"></i>
        </a>
        <h2>Akun Saya</h2>
    </div>
    <div class="profile-container">
        
        <div class="profile-avatar-box" style="position:relative; overflow:hidden;">
            <?php 
                $imageName = $user->user_image ?? null; 
                $imgSource = base_url('assets/img/' . $imageName);
                $isDefault = (empty($imageName) || $imageName === 'pawarcalogo.png');
            ?>

            <?php if ($isDefault): ?>
                <i class="fa fa-user fa-3x" style="color: #666; line-height: 1; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);"></i>
            <?php else: ?>
                <img src="<?= $imgSource ?>" 
                     alt="Foto Profil"
                     style="width: 100%; height: 100%; object-fit: cover;">
            <?php endif; ?>
        </div>
        <div class="user-greeting">
            Hai, <?= esc($user->username) ?>
        </div>
        <div class="divider-line"></div>
          <div class="profile-info-list">
              <div class="info-row">
                  <span class="info-label">Nama</span>
                  <span class="info-value">
                      <?= esc($user->username) ?> <i class="fa fa-chevron-right"></i>
                  </span>
              </div>
              <div class="info-row">
                  <span class="info-label">Email</span>
                  <span class="info-value">
                      <?= esc($user->email) ?> <i class="fa fa-chevron-right"></i>
                  </span>
            </div>

            <div class="info-row">
                <span class="info-label">Alamat</span>
                <span class="info-value">
                    <?= esc($user->alamat) ?> <i class="fa fa-chevron-right"></i>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Nomor Handphone</span>
                <span class="info-value">
                    <?= esc($user->nohp) ?> <i class="fa fa-chevron-right"></i>
                </span>
            </div>

        </div>
    </div>

    <div class="profile-menu-buttons">
        
        <a href="<?= base_url('profile/edit') ?>" class="menu-btn">
            <span>Ubah Profil</span>
            <i class="fa fa-cog"></i> </a>

        <a href="<?= base_url('profile/password') ?>" class="menu-btn">
            <span>Password</span>
            <i class="fa fa-key"></i> </a>

        <a href="<?= base_url('/booking/history') ?>" class="menu-btn">
            <span>Riwayat Pesanan</span>
            <i class="fa fa-box"></i> </a>

    </div>

</div>

<?= $this->endSection(); ?>