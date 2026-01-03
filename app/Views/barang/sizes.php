<div class="container mt-5">
  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-success">Kelola Ukuran</h2>
    <div>
      <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addSizeModal">
        + Tambah Ukuran
      </button>
      <a href="<?php echo BASEURL ?>/barang" class="btn btn-secondary btn-sm">Kembali ke Daftar Barang</a>
    </div>
  </div>

  <!-- Tabel Data -->
  <div class="card shadow-sm">
    <div class="card-body p-0">
      <table class="table table-bordered table-hover mb-0 align-middle">
        <thead class="table-light text-center">
          <tr>
            <th>No</th>
            <th>Nama Ukuran</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($sizes)): ?>
            <?php $no = 1; ?>
            <?php foreach ($sizes as $size): ?>
              <tr>
                <td class="text-center"><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($size['size_name']); ?></td>
                <td class="text-center">
                  <button type="button" class="btn btn-sm btn-outline-primary"
                          onclick="editSize(<?php echo $size['size_id']; ?>, '<?php echo htmlspecialchars($size['size_name']); ?>')">
                    Edit
                  </button>
                  <a href="<?php echo BASEURL ?>/barang/hapusSize/<?php echo $size['size_id']; ?>"
                     class="btn btn-sm btn-outline-danger"
                     onclick="return confirm('Yakin hapus ukuran ini?')">
                     Hapus
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="3" class="text-center text-muted py-3">
                Belum ada data ukuran.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah Ukuran -->
<div class="modal fade" id="addSizeModal" tabindex="-1" aria-labelledby="addSizeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addSizeModalLabel">Tambah Ukuran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo BASEURL ?>/barang/tambahSize" method="POST">
        <?php Csrf::token(); ?>
        <div class="modal-body">
          <div class="mb-3">
            <label for="size_name" class="form-label">Nama Ukuran</label>
            <input type="text" class="form-control" id="size_name" name="size_name" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Ukuran -->
<div class="modal fade" id="editSizeModal" tabindex="-1" aria-labelledby="editSizeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editSizeModalLabel">Edit Ukuran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="" method="POST" id="editSizeForm">
        <?php Csrf::token(); ?>
        <div class="modal-body">
          <div class="mb-3">
            <label for="edit_size_name" class="form-label">Nama Ukuran</label>
            <input type="text" class="form-control" id="edit_size_name" name="size_name" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function editSize(id, name) {
  document.getElementById('edit_size_name').value = name;
  document.getElementById('editSizeForm').action = '<?php echo BASEURL ?>/barang/updateSize/' + id;
  new bootstrap.Modal(document.getElementById('editSizeModal')).show();
}
</script>
