<div class="container mt-4">
    <h3 class="mb-4">Daftar Produk</h3>

    <div class="row">
        <?php foreach ($data['produk'] as $p) : ?>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">

                    <h6><?= $p['nama_produk']; ?></h6>

                    <p class="text-muted mb-1">
                        <?= $p['nama_kategori']; ?>
                    </p>

                    <p class="text-success fw-bold">
                        Rp <?= number_format($p['harga_jual'],0,',','.'); ?>
                    </p>

                    <span class="badge bg-<?= $p['stok'] > 0 ? 'success' : 'danger'; ?>">
                        Stok: <?= $p['stok']; ?>
                    </span>

                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>