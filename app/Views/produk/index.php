<div class="container mt-4">
    <h3 class="mb-4">Data Produk</h3>

    <a href="<?= BASEURL . '/produk/tambah'; ?>" class="btn btn-primary mb-3">
        <i class="bi bi-plus"></i> Tambah Produk
    </a>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($data['produk'])) : ?>
                    <tr>
                        <td colspan="9" class="text-center">Data kosong</td>
                    </tr>
                <?php else : ?>
                    <?php $no = 1; foreach ($data['produk'] as $p) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $p['kode_produk']; ?></td>
                        <td><?= $p['nama_produk']; ?></td>
                        <td><?= $p['nama_kategori']; ?></td>
                        <td><?= $p['nama_supplier']; ?></td>
                        <td>Rp <?= number_format($p['harga_beli'],0,',','.'); ?></td>
                        <td>Rp <?= number_format($p['harga_jual'],0,',','.'); ?></td>
                        <td><?= $p['stok']; ?></td>
                        <td>
                            <a href="<?= BASEURL . '/produk/edit/' . $p['id_produk']; ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= BASEURL . '/produk/hapus/' . $p['id_produk']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus produk?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>