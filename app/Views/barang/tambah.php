
<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white text-center">
      <h4 class="mb-0">Form Tambah Barang</h4>
    </div>
    <div class="card-body">
      <form action="<?php echo BASEURL ?>/barang/tambah" method="POST">
        <?php Csrf::token(); ?>

        <div class="mb-3">
          <label class="form-label">Kode Barang</label>
          <input type="text" name="product_code" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Nama Barang</label>
          <input type="text" name="product_name" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Kategori</label>
          <select name="category_id" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($data['categories'] as $category): ?>
              <option value="<?php echo $category['category_id']; ?>"><?php echo $category['category_name']; ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Ukuran</label>
          <select name="size_id" class="form-select" required>
            <option value="">-- Pilih Ukuran --</option>
            <?php foreach ($data['sizes'] as $size): ?>
              <option value="<?php echo $size['size_id']; ?>"><?php echo $size['size_name']; ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Warna</label>
          <select name="color_id" class="form-select" required>
            <option value="">-- Pilih Warna --</option>
            <?php foreach ($data['colors'] as $color): ?>
              <option value="<?php echo $color['color_id']; ?>"><?php echo $color['color_name']; ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="d-flex justify-content-between">
          <a href="<?php echo BASEURL ?>/barang" class="btn btn-secondary">Kembali</a>
          <button type="submit" class="btn btn-success">Simpan Barang</button>
        </div>

      </form>
    </div>
  </div>
</div>