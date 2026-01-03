<div class="container mt-5">
  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-info">Kelola Warna</h2>
    <div>
      <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#addColorModal">
        + Tambah Warna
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
            <th>Nama Warna</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($colors)): ?>
            <?php $no = 1; ?>
            <?php foreach ($colors as $color): ?>
              <tr>
                <td class="text-center"><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($color['color_name']); ?></td>
                <td class="text-center">
                  <button type="button" class="btn btn-sm btn-outline-primary"
                          onclick="editColor(<?php echo $color['color_id']; ?>, '<?php echo htmlspecialchars($color['color_name']); ?>')">
                    Edit
                  </button>
                  <a href="<?php echo BASEURL ?>/barang/hapusColor/<?php echo $color['color_id']; ?>"
                     class="btn btn-sm btn-outline-danger"
                     onclick="return confirm('Yakin hapus warna ini?')">
                     Hapus
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="3" class="text-center text-muted py-3">
                Belum ada data warna.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah Warna -->
<div class="modal fade" id="addColorModal" tabindex="-1" aria-labelledby="addColorModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addColorModalLabel">Tambah Warna</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo BASEURL ?>/barang/tambahColor" method="POST">
        <?php Csrf::token(); ?>
        <div class="modal-body">
          <div class="mb-3">
            <label for="color_name" class="form-label">Nama Warna</label>
            <input type="text" class="form-control" id="color_name" name="color_name" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-info">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Warna -->
<div class="modal fade" id="editColorModal" tabindex="-1" aria-labelledby="editColorModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editColorModalLabel">Edit Warna</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="" method="POST" id="editColorForm">
        <?php Csrf::token(); ?>
        <div class="modal-body">
          <div class="mb-3">
            <label for="edit_color_name" class="form-label">Nama Warna</label>
            <input type="text" class="form-control" id="edit_color_name" name="color_name" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-info">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function editColor(id, name) {
  document.getElementById('edit_color_name').value = name;
  document.getElementById('editColorForm').action = '<?php echo BASEURL ?>/barang/updateColor/' + id;
  new bootstrap.Modal(document.getElementById('editColorModal')).show();
}
</script>
