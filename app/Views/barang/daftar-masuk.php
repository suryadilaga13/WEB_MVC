
<div class="container mt-5">
  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-success">Daftar Barang Masuk</h2>
    <div>
      <a href="<?php echo BASEURL?>/barang/barangMasuk" class="btn btn-success btn-sm">+ Tambah Barang Masuk</a>
      <a href="<?php echo BASEURL?>/barang" class="btn btn-secondary btn-sm">Kembali ke Daftar Barang</a>
    </div>
  </div>

  <!-- Tabel Data -->
  <div class="card shadow-sm">
    <div class="card-body p-0">
      <table class="table table-bordered table-hover mb-0 align-middle">
        <thead class="table-light text-center">
          <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Jumlah Masuk</th>
            <th>Tanggal Masuk</th>
            <th>Keterangan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if(!empty($barang_masuk)): ?>
            <?php $no = 1; ?>
            <?php foreach($barang_masuk as $bm): ?>
              <tr>
                <td class="text-center"><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($bm['product_code']); ?></td>
                <td><?php echo htmlspecialchars($bm['product_name']); ?></td>
                <td class="text-center"><?php echo htmlspecialchars($bm['quantity']); ?></td>
                <td class="text-center"><?php echo date('d-m-Y H:i', strtotime($bm['transaction_date'])); ?></td>
                <td><?php echo htmlspecialchars($bm['notes']); ?></td>
                <td class="text-center">
                  <a href="<?php echo BASEURL?>/barang/hapusMasuk/<?php echo $bm['transaction_id']; ?>"
                     class="btn btn-sm btn-outline-danger"
                     onclick="return confirm('Yakin hapus record barang masuk ini?')">
                     Hapus
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center text-muted py-3">
                Belum ada data barang masuk.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>