<div class="container mt-4">
    <h3 class="mb-4">Edit Produk</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST">

                <input type="hidden" name="id_produk" value="<?= $data['produk']['id_produk']; ?>">

                <div class="mb-3">
                    <label>Kode Produk</label>
                    <input type="text" name="kode_produk" 
                           class="form-control"
                           value="<?= $data['produk']['kode_produk']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk" 
                           class="form-control"
                           value="<?= $data['produk']['nama_produk']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="id_kategori" class="form-control" required>
                        <?php foreach ($data['kategori'] as $k) : ?>
                            <option value="<?= $k['id_kategori']; ?>"
                                <?= $k['id_kategori'] == $data['produk']['id_kategori'] ? 'selected' : '' ?>>
                                <?= $k['nama_kategori']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Supplier</label>
                    <select name="id_supplier" class="form-control" required>
                        <?php foreach ($data['supplier'] as $s) : ?>
                            <option value="<?= $s['id_supplier']; ?>"
                                <?= $s['id_supplier'] == $data['produk']['id_supplier'] ? 'selected' : '' ?>>
                                <?= $s['nama_supplier']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Harga Beli</label>
                    <input type="number" name="harga_beli" 
                           class="form-control"
                           value="<?= $data['produk']['harga_beli']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Harga Jual</label>
                    <input type="number" name="harga_jual" 
                           class="form-control"
                           value="<?= $data['produk']['harga_jual']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Stok</label>
                    <input type="number" name="stok" 
                           class="form-control"
                           value="<?= $data['produk']['stok']; ?>" required>
                </div>

                <button class="btn btn-success">
                    <i class="bi bi-save"></i> Update
                </button>

                <a href="<?= BASEURL . '/produk'; ?>" class="btn btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </div>
</div>