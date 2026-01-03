<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header bg-success text-white text-center">
      <h4 class="mb-0"><?php echo $judul; ?></h4>
    </div>
    <div class="card-body">
      <form action="<?php echo BASEURL?>/barang/barangMasuk" method="POST">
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

        <!-- Jumlah Masuk -->
        <div class="mb-3">
          <label class="form-label">Jumlah Masuk</label>
          <input type="number" name="quantity" class="form-control" min="1" required>
        </div>

        <!-- Keterangan -->
        <div class="mb-3">
          <label class="form-label">Keterangan</label>
          <textarea name="notes" rows="2" class="form-control" placeholder="Opsional"></textarea>
        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex justify-content-between">
          <a href="<?php echo BASEURL?>/barang" class="btn btn-secondary">Kembali</a>
          <button type="submit" class="btn btn-success">Simpan Barang Masuk</button>
        </div>

      </form>
    </div>
  </div>
</div>

<script>
  // Inisialisasi Select2 pada elemen select
  $(document).ready(function() {
      $('select[name="product_id"]').select2({
          placeholder: "-- Pilih Barang --",
          width: '100%'
      });
  });
</script>
