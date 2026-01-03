<div class="container mt-5">
  <div class="card shadow-lg border-0">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">Form Edit Barang</h4>
    </div>
    <div class="card-body">
      <form action="<?php echo BASEURL ?>/barang/edit/<?php echo $data['barang']['product_id']; ?>" method="POST">
        <?php Csrf::token(); ?>

        <div class="mb-3">
          <label class="form-label">Kode Barang</label>
          <input type="text"
                 name="product_code"
                 class="form-control"
                 value="<?php echo htmlspecialchars($data['barang']['product_code']); ?>"
                 required>
        </div>

        <div class="mb-3">
          <label class="form-label">Nama Barang</label>
          <input type="text"
                 name="product_name"
                 class="form-control"
                 value="<?php echo htmlspecialchars($data['barang']['product_name']); ?>"
                 required>
        </div>

        <div class="mb-3">
          <label class="form-label">Kategori</label>
          <select name="category_id" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($data['categories'] as $category): ?>
              <option value="<?php echo $category['category_id']; ?>" <?php if($data['barang']['category_id'] == $category['category_id']) echo 'selected'; ?>><?php echo $category['category_name']; ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Ukuran</label>
          <select name="size_id" class="form-select" required>
            <option value="">-- Pilih Ukuran --</option>
            <?php foreach ($data['sizes'] as $size): ?>
              <option value="<?php echo $size['size_id']; ?>" <?php if($data['barang']['size_id'] == $size['size_id']) echo 'selected'; ?>><?php echo $size['size_name']; ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Warna</label>
          <select name="color_id" class="form-select" required>
            <option value="">-- Pilih Warna --</option>
            <?php foreach ($data['colors'] as $color): ?>
              <option value="<?php echo $color['color_id']; ?>" <?php if($data['barang']['color_id'] == $color['color_id']) echo 'selected'; ?>><?php echo $color['color_name']; ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="d-flex justify-content-between">
          <a href="<?php echo BASEURL ?>/barang" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
          <button type="submit" class="btn btn-success">
            <i class="bi bi-save"></i> Update Barang
          </button>
        </div>

      </form>
    </div>
  </div>
</div>
