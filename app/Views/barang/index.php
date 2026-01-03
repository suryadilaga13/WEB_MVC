<div class="container mt-4">
  <!-- Judul Halaman -->
  <div class="text-center mb-4">
    <h1 class="fw-bold"><?php echo $judul; ?></h1>
    <h6 class="text-muted">Manajemen Barang</h6>
  </div>



  <!-- Menu Navigasi -->
<div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
    <a href="<?php echo BASEURL?>/barang/tambah" class="btn btn-primary btn-sm">Tambah Barang Baru</a>
    <a href="<?php echo BASEURL?>/barang/barangMasuk" class="btn btn-success btn-sm">Tambah Barang Masuk</a>
    <a href="<?php echo BASEURL?>/barang/keluar" class="btn btn-danger btn-sm">Tambah Barang Keluar</a>
    <a href="<?php echo BASEURL?>/barang/daftarMasuk" class="btn btn-info btn-sm text-white">Lihat Barang Masuk</a>
    <a href="<?php echo BASEURL?>/barang/daftarKeluar" class="btn btn-warning btn-sm text-white">Lihat Barang Keluar</a>
    <div class="dropdown">
      <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
        Kelola Master Data
      </button>
      <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
        <li><a class="dropdown-item" href="<?php echo BASEURL?>/barang/categories">Kategori</a></li>
        <li><a class="dropdown-item" href="<?php echo BASEURL?>/barang/sizes">Ukuran</a></li>
        <li><a class="dropdown-item" href="<?php echo BASEURL?>/barang/colors">Warna</a></li>
      </ul>
    </div>
  </div>
  <!-- Search Form -->
  <div class="row mb-4">
    <div class="col-md-6">
      <form method="GET" action="<?php echo BASEURL ?>/barang" class="d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari berdasarkan kode, nama, kategori, ukuran, warna..." value="<?php echo htmlspecialchars($pagination['search']); ?>">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        <?php if (!empty($pagination['search'])): ?>
          <a href="<?php echo BASEURL ?>/barang" class="btn btn-outline-secondary ms-2">Reset</a>
        <?php endif; ?>
      </form>
    </div>
  </div>
  <!-- Daftar Stok Barang -->
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <h6 class="mb-0">Daftar Stok Barang</h6>
    </div>
    <div class="card-body p-0">
      <table class="table table-bordered table-hover mb-0 align-middle">
        <thead class="table-light text-center">
          <tr>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Ukuran</th>
            <th>Warna</th>
            <th>Stok</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($barang)): ?>
            <?php foreach ($barang as $b): ?>
              <tr>
                <td><?php echo htmlspecialchars($b['product_code']); ?></td>
                <td><?php echo htmlspecialchars($b['product_name']); ?></td>
                <td><?php echo htmlspecialchars($b['category_name']); ?></td>
                <td><?php echo htmlspecialchars($b['size_name']); ?></td>
                <td><?php echo htmlspecialchars($b['color_name']); ?></td>
                <td class="text-center"><?php echo htmlspecialchars($b['stock']); ?></td>
                <td class="text-center">
                  <a href="<?php echo BASEURL?>/barang/edit/<?php echo $b['product_id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                  <a href="<?php echo BASEURL?>/barang/hapus/<?php echo $b['product_id']; ?>"
                     onclick="return confirm('Yakin hapus barang ini?')"
                     class="btn btn-sm btn-outline-danger">Hapus</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center text-muted py-3">
                Belum ada data barang.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Pagination -->
  <?php if ($pagination['total_pages'] > 1): ?>
    <nav aria-label="Pagination" class="mt-4">
      <ul class="pagination justify-content-center">
        <!-- Previous Button -->
        <?php if ($pagination['has_previous']): ?>
          <li class="page-item">
            <a class="page-link" href="<?php echo BASEURL ?>/barang?page=<?php echo $pagination['previous_page']; ?><?php echo !empty($pagination['search']) ? '&search=' . urlencode($pagination['search']) : ''; ?>" aria-label="Previous">
              <span aria-hidden="true">&laquo;</span>
            </a>
          </li>
        <?php else: ?>
          <li class="page-item disabled">
            <span class="page-link">&laquo;</span>
          </li>
        <?php endif; ?>

        <!-- Page Numbers -->
        <?php
        $start_page = max(1, $pagination['current_page'] - 2);
        $end_page = min($pagination['total_pages'], $pagination['current_page'] + 2);
        for ($i = $start_page; $i <= $end_page; $i++):
        ?>
          <li class="page-item <?php echo ($i == $pagination['current_page']) ? 'active' : ''; ?>">
            <a class="page-link" href="<?php echo BASEURL ?>/barang?page=<?php echo $i; ?><?php echo !empty($pagination['search']) ? '&search=' . urlencode($pagination['search']) : ''; ?>"><?php echo $i; ?></a>
          </li>
        <?php endfor; ?>

        <!-- Next Button -->
        <?php if ($pagination['has_next']): ?>
          <li class="page-item">
            <a class="page-link" href="<?php echo BASEURL ?>/barang?page=<?php echo $pagination['next_page']; ?><?php echo !empty($pagination['search']) ? '&search=' . urlencode($pagination['search']) : ''; ?>" aria-label="Next">
              <span aria-hidden="true">&raquo;</span>
            </a>
          </li>
        <?php else: ?>
          <li class="page-item disabled">
            <span class="page-link">&raquo;</span>
          </li>
        <?php endif; ?>
      </ul>
    </nav>

    <!-- Pagination Info -->
    <div class="text-center text-muted mt-2">
      Showing <?php echo (($pagination['current_page'] - 1) * $pagination['per_page']) + 1; ?> to
      <?php echo min($pagination['current_page'] * $pagination['per_page'], $pagination['total_items']); ?> of
      <?php echo $pagination['total_items']; ?> entries
    </div>
  <?php endif; ?>
</div>
