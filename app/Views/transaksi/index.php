<div class="container mt-4">
    <h3 class="mb-4">Data Transaksi</h3>

    <a href="<?= BASEURL . '/transaksi/tambah'; ?>" class="btn btn-primary mb-3">
        <i class="bi bi-plus"></i> Tambah Transaksi
    </a>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>No Transaksi</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($data['transaksi'])) : ?>
                    <tr>
                        <td colspan="7" class="text-center">Data kosong</td>
                    </tr>
                <?php else : ?>
                    <?php $no = 1; foreach ($data['transaksi'] as $t) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $t['no_transaksi']; ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($t['tanggal'])); ?></td>
                        <td><?= $t['nama_pelanggan']; ?></td>
                        <td>Rp <?= number_format($t['total_harga'],0,',','.'); ?></td>
                        <td>
                            <span class="badge bg-<?= 
                                $t['status']=='selesai' ? 'success' : 
                                ($t['status']=='diproses' ? 'warning' : 
                                ($t['status']=='dibatalkan' ? 'danger' : 'secondary')) ?>">
                                <?= $t['status']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= BASEURL . '/transaksi/detail/' . $t['id_transaksi']; ?>" 
                               class="btn btn-info btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="<?= BASEURL . '/transaksi/hapus/' . $t['id_transaksi']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus transaksi?')">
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