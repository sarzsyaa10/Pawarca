<?php helper('auth'); ?>
<header class="site-header">
  <div class="container header-inner">

    <a href="<?= base_url('/') ?>" class="logo-wrap">
      <img src="<?= base_url('assets/img/file.png') ?>" alt="Pawarca Logo">
    </a>

    <!-- SEARCH BAR -->
    <form action="<?= base_url('/search') ?>" method="get" class="search-bar">
      <input type="text" name="keyword" placeholder="Cari..." required>
      <button type="submit"><i class="fa fa-search"></i></button>
    </form>

    <nav class="nav">
      <a href="<?= base_url('/') ?>">Beranda</a>
      <a href="<?= base_url('/#about') ?>">Tentang Kami</a>

      <div class="dropdown">
        <a href="<?= base_url('/#services') ?>" class="dropbtn">Layanan <i class="fa fa-caret-down"></i></a>
        <div class="dropdown-content">
          <a href="<?= base_url('shop') ?>">Pet Shop</a>
          <a href="<?= base_url('clinic') ?>">Pet Clinic</a>
          <a href="<?= base_url('grooming') ?>">Pet Grooming</a>
        </div>
      </div>

      <a href="<?= base_url('/#reviews-section') ?>">Ulasan</a>
    </nav>

    <div class="nav-icons">
       <a href="<?= base_url('cart') ?>"><i class="fa-solid fa-cart-shopping"></i></a>


<?php if (logged_in()): ?>

        <?php 
            $currentUser = user();
            $imageName  = $currentUser->user_image ?? 'pawarcalogo.png';
            $imgSource  = base_url('assets/img/' . $imageName);
        ?>

        <div class="profile-dropdown">
          <button class="profile-btn">

            <?php if ($imageName && $imageName !== 'pawarcalogo.png'): ?>
              <img src="<?= $imgSource ?>"
                   alt="Profile"
                   style="width:30px;height:30px;border-radius:50%;object-fit:cover;">
            <?php else: ?>
              <i class="fa-solid fa-user-circle"></i>
            <?php endif; ?>

          </button>

          <div class="profile-menu">
            <a href="<?= base_url('profile') ?>">
              <i class="fa fa-user"></i> Profile
            </a>
            <a href="<?= base_url('logout') ?>">
              <i class="fa fa-sign-out-alt"></i> Logout
            </a>
          </div>
        </div>

      <?php else: ?>

        <a href="<?= base_url('login') ?>">
          <i class="fa-solid fa-user"></i>
        </a>

      <?php endif; ?>

    </div>
  </div>
</header>