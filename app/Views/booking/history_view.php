<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<style>
    .tab-item { 
        cursor: pointer; 
        padding: 10px 20px; 
        font-weight: 600; 
        color: #777; 
        border-bottom: 2px solid transparent; 
    }
    .tab-item.active { 
        color: #ffff; 
        border-bottom: 2px solid #5D2E2E; 
    }
    .tab-content {
         display: none; 
        }
    .tab-content.active { 
        display: block; 
        animation: fadeIn 0.5s; 
    }
    @keyframes fadeIn { 
        from { opacity: 0; } to { opacity: 1; }
         }
</style>

<section class="page-title-shop">
  <div class="left-side">
      <a href="<?= base_url('/shop'); ?>" class="back-btn">
          <i class="fa fa-arrow-circle-left"></i> Back
      </a>
  </div>
  <div class="right-side">
      <h1>Riwayat Pesanan</h1>
  </div>
</section>

<div class="container mt-4" style="max-width: 900px;">

    <div class="tab-container d-flex justify-content-center mb-4 border-bottom">
        <div class="tab-item active" onclick="openTab('shop', this)">Pet Shop</div>
        <div class="tab-item" onclick="openTab('grooming', this)">Pet Grooming</div>
        <div class="tab-item" onclick="openTab('clinic', this)">Pet Clinic</div>
    </div>

    <div id="shop" class="tab-content active">
        <?php if(empty($shop_history)): ?>
            <div class="text-center py-5 text-muted">
                Belum ada riwayat belanja Pet Shop.
            </div>
        <?php else: ?>
            <?php foreach($shop_history as $row): ?>
                <?php include('history_card_template.php'); ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div id="grooming" class="tab-content">
        <?php if(empty($grooming_history)): ?>
             <div class="text-center py-5 text-muted">Belum ada riwayat Grooming.</div>
        <?php else: ?>
            <?php foreach($grooming_history as $row): ?>
                <?php include('history_card_template.php'); ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div id="clinic" class="tab-content">
        <?php if(empty($clinic_history)): ?>
             <div class="text-center py-5 text-muted">Belum ada riwayat Clinic.</div>
        <?php else: ?>
            <?php foreach($clinic_history as $row): ?>
                <?php include('history_card_template.php'); ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<script>
    function openTab(tabName, element) {
        var contents = document.getElementsByClassName("tab-content");
        for (var i = 0; i < contents.length; i++) {
            contents[i].classList.remove("active");
        }

        var tabs = document.getElementsByClassName("tab-item");
        for (var i = 0; i < tabs.length; i++) {
            tabs[i].classList.remove("active");
        }

        document.getElementById(tabName).classList.add("active");
        element.classList.add("active");
    }
</script>

<?= $this->endSection(); ?>