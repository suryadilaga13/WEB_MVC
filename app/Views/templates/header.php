<!DOCTYPE html>
<html lang="id">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Aplikasi Pencatatan Stok Baju - Kelola inventaris, barang masuk, dan keluar dengan mudah.">
    <meta name="keywords" content="stok, inventaris, baju, manajemen, gudang">
    <title><?php echo $judul; ?> | Pencatatan Baju</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Sweet Alert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASEURL; ?>/css/style.css">
</head>
<body>
<?php Response::getFlash(); ?>

 
<?php
$url = $_GET['url'] ?? '';
$segment = explode('/', trim($url, '/'))[0] ?? 'home';
?>
<?php if (isset($_SESSION['user_id'])): ?>
<!-- Sidebar -->
<div class="d-flex">
  <nav id="sidebar" class="bg-dark text-white vh-100 position-fixed" style="width: 250px; left: 0; top: 0; z-index: 1000;">
    <div class="p-3">
      <a class="navbar-brand text-white d-block mb-4" href="<?php echo BASEURL?>">
        <i class="fa-solid fa-shirt me-2" style="color: #63E6BE; font-size: 1.2rem;"></i>
        <span style="font-size: 1rem;">Pencatatan Baju</span>
      </a>

      <ul class="nav flex-column">
        <li class="nav-item mb-2">
          <a class="nav-link text-white <?= ($segment === '' || $segment === 'home') ? 'bg-primary rounded' : '' ?>" href="<?php echo BASEURL?>/">
            <i class="fas fa-home me-2"></i>Home
          </a>
        </li>
        <li class="nav-item mb-2">
          <a class="nav-link text-white <?= ($segment === 'barang') ? 'bg-primary rounded' : '' ?>" href="<?php echo BASEURL?>/barang">
            <i class="fas fa-box me-2"></i>Barang
          </a>
        </li>
        <li class="nav-item mb-2">
          <a class="nav-link text-white" href="<?php echo BASEURL?>/barang/tambah">
            <i class="fas fa-plus me-2"></i>Tambah Barang
          </a>
        </li>
        <li class="nav-item mb-2">
          <a class="nav-link text-white" href="<?php echo BASEURL?>/barang/barangMasuk">
            <i class="fas fa-arrow-down me-2"></i>Barang Masuk
          </a>
        </li>
        <li class="nav-item mb-2">
          <a class="nav-link text-white" href="<?php echo BASEURL?>/barang/keluar">
            <i class="fas fa-arrow-up me-2"></i>Barang Keluar
          </a>
        </li>
        <li class="nav-item mb-2">
          <a class="nav-link text-white" href="<?php echo BASEURL?>/barang/daftarMasuk">
            <i class="fas fa-list me-2"></i>Lihat Masuk
          </a>
        </li>
        <li class="nav-item mb-2">
          <a class="nav-link text-white" href="<?php echo BASEURL?>/barang/daftarKeluar">
            <i class="fas fa-clipboard-check me-2"></i>Lihat Keluar
          </a>
        </li>
        <li class="nav-item mb-3">
          <a class="nav-link text-white" href="#" data-bs-toggle="collapse" data-bs-target="#masterDataMenu">
            <i class="fas fa-cogs me-2"></i>Master Data <i class="fas fa-chevron-down float-end"></i>
          </a>
          <div class="collapse" id="masterDataMenu">
            <ul class="nav flex-column ms-3">
              <li class="nav-item">
                <a class="nav-link text-white-50" href="<?php echo BASEURL?>/barang/categories">
                  <i class="fas fa-tag me-2"></i>Kategori
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link text-white-50" href="<?php echo BASEURL?>/barang/sizes">
                  <i class="fas fa-ruler me-2"></i>Ukuran
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link text-white-50" href="<?php echo BASEURL?>/barang/colors">
                  <i class="fas fa-palette me-2"></i>Warna
                </a>
              </li>
            </ul>
          </div>
        </li>
        <li class="nav-item mt-auto">
          <div class="border-top pt-3">
            <div class="d-flex align-items-center mb-2">
              <i class="fas fa-user-circle me-2"></i>
              <span class="small"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
            </div>
            <a class="nav-link text-white-50 p-0" href="<?php echo BASEURL?>/auth/logout">
              <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
          </div>
        </li>
      </ul>
    </div>
  </nav>

  <!-- Main Content Wrapper -->
  <div class="flex-fill" style="margin-left: 250px;">
    <!-- Top Bar -->
    <nav class="navbar navbar-light bg-light border-bottom px-3">
      <button class="btn btn-outline-secondary d-md-none" type="button" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
      </button>
      <span class="navbar-text ms-auto">
        <small class="text-muted">Dashboard Pencatatan Baju</small>
      </span>
    </nav>

    <!-- Page Content -->
    <main class="p-0">
<?php endif; ?>


