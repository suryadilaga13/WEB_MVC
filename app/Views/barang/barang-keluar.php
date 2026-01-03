
<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header bg-danger text-white text-center">
      <h4 class="mb-0"><?php echo $judul; ?></h4>
    </div>
    <div class="card-body">

      <!-- Pesan Error -->
      <?php if (isset($_GET['error']) && $_GET['error'] == 'stok_tidak_cukup'): ?>
        <div class="alert alert-danger text-center">
          Stok tidak cukup untuk pengeluaran barang ini.
        </div>
      <?php endif; ?>

      <!-- Form Barang Keluar -->
      <form action="<?php echo BASEURL?>/barang/keluar" method="POST">
        <?php Csrf::token(); ?>

        <!-- Pilih Barang -->
        <div class="mb-3">
          <label class="form-label">Pilih Barang</label>
          <select name="product_id" class="form-select" required>
            <option value="">-- Pilih Barang --</option>
            <?php foreach($barang as $b): ?>
              <option value="<?php echo $b['product_id']; ?>">
                <?php echo $b['product_code'] . ' - ' . $b['product_name'] . ' (Stok: ' . $b['stock'] . ')'; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Jumlah Keluar -->
        <div class="mb-3">
          <label class="form-label">Jumlah Keluar</label>
          <input type="number" name="quantity" class="form-control" min="1" required>
        </div>

        <!-- Tujuan -->
        <div class="mb-3">
          <label class="form-label">Tujuan</label>
          <input type="text" name="destination" class="form-control" placeholder="Contoh: Toko A, Customer B" required>
        </div>

        <!-- Keterangan -->
        <div class="mb-3">
          <label class="form-label">Keterangan</label>
          <textarea name="notes" rows="2" class="form-control" placeholder="Opsional"></textarea>
        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex justify-content-between">
          <a href="<?php echo BASEURL?>/barang" class="btn btn-secondary">Kembali</a>
          <button type="submit" class="btn btn-danger">Simpan Barang Keluar</button>
        </div>

      </form>
    </div>
  </div>
</div>