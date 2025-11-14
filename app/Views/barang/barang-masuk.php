<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header bg-success text-white text-center">
      <h4 class="mb-0"><?php echo $judul; ?></h4>
    </div>
    <div class="card-body">
      <form action="<?php echo BASEURL?>/barang/barangMasuk" method="POST">

        <!-- Pilih Barang -->
        <div class="mb-3">
          <label class="form-label">Pilih Barang</label>
          <select name="id_barang" class="form-select" required>
            <option value="">-- Pilih Barang --</option>
            <?php foreach($barang as $b): ?>
              <option value="<?php echo $b['id_barang']; ?>">
                <?php echo $b['kode_barang'] . ' - ' . $b['nama_barang'] . ' (Stok: ' . $b['stok'] . ')'; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Jumlah Masuk -->
        <div class="mb-3">
          <label class="form-label">Jumlah Masuk</label>
          <input type="number" name="jumlah" class="form-control" min="1" required>
        </div>

        <!-- Keterangan -->
        <div class="mb-3">
          <label class="form-label">Keterangan</label>
          <textarea name="keterangan" rows="2" class="form-control" placeholder="Opsional"></textarea>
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
      $('select[name="id_barang"]').select2({
          placeholder: "-- Pilih Barang --",
          width: '100%'
      });
  });
</script>