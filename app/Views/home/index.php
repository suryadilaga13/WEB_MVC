<div class="container py-5">
  <!-- Judul Halaman -->
  <div class="text-center mb-5">
    <h1 class="fw-bold text-primary">
      <i class="fa-solid fa-boxes-stacked me-2"></i><?= $judul; ?>
    </h1>
    <p class="text-muted">Kelola data barang masuk dan keluar dengan mudah.</p>
  </div>

  <!-- Statistics Cards -->
  <div class="row g-4 mb-5">
    <div class="col-md-3">
      <div class="card bg-primary text-white shadow-sm">
        <div class="card-body text-center">
          <i class="fa-solid fa-box fa-2x mb-2"></i>
          <h4 class="card-title mb-1"><?= number_format($stats['total_products']); ?></h4>
          <p class="card-text">Total Produk</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card bg-success text-white shadow-sm">
        <div class="card-body text-center">
          <i class="fa-solid fa-warehouse fa-2x mb-2"></i>
          <h4 class="card-title mb-1"><?= number_format($stats['total_stock']); ?></h4>
          <p class="card-text">Total Stok</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card bg-info text-white shadow-sm">
        <div class="card-body text-center">
          <i class="fa-solid fa-arrow-down-to-box fa-2x mb-2"></i>
          <h4 class="card-title mb-1"><?= number_format($stats['total_in']); ?></h4>
          <p class="card-text">Barang Masuk</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card bg-danger text-white shadow-sm">
        <div class="card-body text-center">
          <i class="fa-solid fa-arrow-up-from-box fa-2x mb-2"></i>
          <h4 class="card-title mb-1"><?= number_format($stats['total_out']); ?></h4>
          <p class="card-text">Barang Keluar</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Charts Row -->
  <div class="row g-4 mb-5">
    <!-- Stock by Category Chart -->
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header bg-light">
          <h6 class="mb-0"><i class="fa-solid fa-chart-pie me-2"></i>Stok per Kategori</h6>
        </div>
        <div class="card-body">
          <canvas id="stockByCategoryChart" width="400" height="300"></canvas>
        </div>
      </div>
    </div>

    <!-- Recent Transactions -->
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header bg-light">
          <h6 class="mb-0"><i class="fa-solid fa-clock-rotate-left me-2"></i>Transaksi Terbaru</h6>
        </div>
        <div class="card-body">
          <?php if (!empty($recent_transactions)): ?>
            <div class="list-group list-group-flush">
              <?php foreach ($recent_transactions as $transaction): ?>
                <div class="list-group-item px-0">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <small class="text-muted">
                        <i class="fa-solid fa-<?= $transaction['transaction_type'] == 'IN' ? 'arrow-down-to-box text-success' : 'arrow-up-from-box text-danger' ?> me-1"></i>
                        <?= htmlspecialchars($transaction['product_code']) ?> - <?= htmlspecialchars($transaction['product_name']) ?>
                      </small>
                      <br>
                      <small class="text-muted">
                        <?= htmlspecialchars($transaction['category_name'] ?? 'N/A') ?> | Qty: <?= $transaction['quantity'] ?>
                      </small>
                    </div>
                    <small class="text-muted">
                      <?= date('d/m/Y H:i', strtotime($transaction['transaction_date'])) ?>
                    </small>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="text-center text-muted mb-0">Belum ada transaksi</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Low Stock Alert -->
  <?php if (!empty($low_stock_products)): ?>
  <div class="row mb-5">
    <div class="col-12">
      <div class="card border-warning shadow-sm">
        <div class="card-header bg-warning text-white">
          <h6 class="mb-0"><i class="fa-solid fa-triangle-exclamation me-2"></i>Stok Rendah (≤10)</h6>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-sm mb-0">
              <thead>
                <tr>
                  <th>Kode</th>
                  <th>Nama Produk</th>
                  <th>Kategori</th>
                  <th>Stok</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($low_stock_products as $product): ?>
                  <tr>
                    <td><code><?= htmlspecialchars($product['product_code']); ?></code></td>
                    <td><?= htmlspecialchars($product['product_name']); ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($product['category_name'] ?? 'N/A'); ?></span></td>
                    <td><span class="badge bg-danger"><?= $product['stock']; ?></span></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Tombol Navigasi -->
  <div class="row g-3 justify-content-center">
    <div class="col-12 col-md-4 col-lg-3">
      <a href="<?= BASEURL ?>/barang" class="btn btn-dark w-100 py-3 shadow-sm">
        <i class="fa-solid fa-box me-2"></i> Daftar Barang
      </a>
    </div>

    <div class="col-12 col-md-4 col-lg-3">
      <a href="<?= BASEURL ?>/barang/tambah" class="btn btn-primary w-100 py-3 shadow-sm">
        <i class="fa-solid fa-circle-plus me-2"></i> Tambah Barang Baru
      </a>
    </div>

    <div class="col-12 col-md-4 col-lg-3">
      <a href="<?= BASEURL ?>/barang/barangMasuk" class="btn btn-success w-100 py-3 shadow-sm">
        <i class="fa-solid fa-arrow-down-to-box me-2"></i> Barang Masuk
      </a>
    </div>

    <div class="col-12 col-md-4 col-lg-3">
      <a href="<?= BASEURL ?>/barang/keluar" class="btn btn-danger w-100 py-3 shadow-sm">
        <i class="fa-solid fa-arrow-up-from-box me-2"></i> Barang Keluar
      </a>
    </div>

    <div class="col-12 col-md-4 col-lg-3">
      <a href="<?= BASEURL ?>/barang/daftarMasuk" class="btn btn-info w-100 py-3 shadow-sm text-white">
        <i class="fa-solid fa-clipboard-list me-2"></i> Lihat Barang Masuk
      </a>
    </div>

    <div class="col-12 col-md-4 col-lg-3">
      <a href="<?= BASEURL ?>/barang/daftarKeluar" class="btn btn-warning w-100 py-3 shadow-sm text-white">
        <i class="fa-solid fa-clipboard-check me-2"></i> Lihat Barang Keluar
      </a>
    </div>
  </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Stock by Category Chart
  const stockData = <?php echo json_encode($stock_by_category); ?>;
  const ctx = document.getElementById('stockByCategoryChart').getContext('2d');

  const labels = stockData.map(item => item.category_name);
  const data = stockData.map(item => item.total_stock);

  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: labels,
      datasets: [{
        data: data,
        backgroundColor: [
          '#FF6384',
          '#36A2EB',
          '#FFCE56',
          '#4BC0C0',
          '#9966FF',
          '#FF9F40'
        ],
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'bottom',
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              return context.label + ': ' + context.parsed + ' unit';
            }
          }
        }
      }
    }
  });
});
</script>
