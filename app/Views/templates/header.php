<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Toko kopi bawa</title>
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- SweetAlert -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<?php Response::getFlash(); ?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">

    <!-- Brand -->
    <a class="navbar-brand fw-bold" href="<?= BASEURL; ?>">
      <i class="bi bi-rocket-takeoff"></i> E-commerce kopi bawa
    </a>

    <!-- Toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link active" href="<?= BASEURL; ?>">Beranda</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?= BASEURL . '/kategori'; ?>">Kategori</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?= BASEURL . '/produk'; ?>">Produk</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?= BASEURL . '/supplier'; ?>">Supplier</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?= BASEURL . '/transaksi'; ?>">Transaksi</a>
        </li>

      </ul>
    </div>

  </div>
</nav>