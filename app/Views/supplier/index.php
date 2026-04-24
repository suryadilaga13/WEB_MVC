<div class="container mt-4">
    <h3 class="mb-4">Data Supplier</h3>

    <a href="<?= BASEURL . '/supplier/tambah'; ?>" class="btn btn-primary mb-3">
        <i class="bi bi-plus"></i> Tambah Supplier
    </a>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kontak</th>
                        <th>Email</th>
                        <th>Kota</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($data['supplier'])) : ?>
                    <tr>
                        <td colspan="6" class="text-center">Data kosong</td>
                    </tr>
                <?php else : ?>
                    <?php $no = 1; foreach ($data['supplier'] as $s) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $s['nama_supplier']; ?></td>
                        <td><?= $s['kontak']; ?></td>
                        <td><?= $s['email']; ?></td>
                        <td><?= $s['kota']; ?></td>
                        <td>
                            <a href="<?= BASEURL . '/supplier/edit/' . $s['id_supplier']; ?>" 
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <a href="<?= BASEURL . '/supplier/hapus/' . $s['id_supplier']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus supplier?')">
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