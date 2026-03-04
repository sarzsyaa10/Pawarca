<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Panel' ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body { 
            background-color: #f4f6f9; 
            min-height: 100vh; 
        }
        .sidebar { 
            background-color: #212529; 
            color: #fff; 
            min-height: 100vh; 
            display: flex; 
            flex-direction: column; 
        }
        .sidebar .brand { 
            font-size: 1.25rem; 
            font-weight: bold; 
            padding: 20px; 
            text-align: center; 
            background-color: #000; 
        }
        .sidebar a { 
            color: #adb5bd; 
            text-decoration: none; 
            padding: 12px 20px; 
            display: block; 
            border-bottom: 1px solid #343a40; 
        }
        .sidebar a:hover { 
            background-color: #343a40; 
            color: #fff; 
        }
        .sidebar a.logout { 
            margin-top: auto; 
            border-top: 1px solid #343a40; 
            color: #dc3545; 
        }
        .content-area { 
            padding: 30px; 
            flex-grow: 1; 
        }
        .status-badge { 
            padding: 5px 10px; 
            border-radius: 6px; 
            font-size: 0.8rem; 
            font-weight: 600; 
        }
        .st-menunggu-konfirmasi { background: #ffeeba; color: #856404; }
        .st-menunggu-pembayaran { background: #e2e3e5; color: #383d41; }
        .st-lunas { background: #d4edda; color: #155724; }
        .st-batal { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar">
    <div class="brand">ADMIN PAWARCA</div>

    <a href="<?= base_url('admin/home/edit') ?>">
        <i class="fas fa-edit me-2"></i> Ubah Beranda
    </a>

    <a href="<?= base_url('admin/products') ?>">
        <i class="fas fa-boxes me-2"></i> Kelola Produk
    </a>

    <select onchange="location=this.value" class="form-select">
    <option value="">Kelola Layanan</option>
    <option value="<?= base_url('admin/services/grooming') ?>">Grooming</option>
    <option value="<?= base_url('admin/services/clinic') ?>">Clinic</option>
    </select>


    <a href="<?= base_url('admin') ?>">
        <i class="fas fa-list me-2"></i> Daftar Pesanan
    </a>

    <a href="<?= base_url('/') ?>" target="_blank">
        <i class="fas fa-external-link-alt me-2"></i> Ke Website Utama
    </a>

    <a href="<?= base_url('logout') ?>" class="logout" onclick="return confirm('Apakah Anda yakin ingin logout?');">
        <i class="fas fa-sign-out-alt me-2"></i> Logout
    </a>
</nav>

        <!-- Content -->
        <main class="content-area">
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <!-- Bootstrap JS (optional jika butuh interaktif) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
