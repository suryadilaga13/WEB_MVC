<div class="container mt-4">
    <h3 class="mb-4">Data Kategori</h3>

    <a href="<?= BASEURL . '/kategori/tambah'; ?>" class="btn btn-primary mb-3">
        <i class="bi bi-plus"></i> Tambah Kategori
    </a>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-primary">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['kategori'])) : ?>
                        <tr>
                            <td colspan="4" class="text-center">Data kosong</td>
                        </tr>
                    <?php else : ?>
                        <?php $no = 1; foreach ($data['kategori'] as $k) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $k['nama_kategori']; ?></td>
                            <td><?= $k['deskripsi']; ?></td>
                            <td>
                                <a href="<?= BASEURL . '/kategori/edit/' . $k['id_kategori']; ?>" 
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <a href="<?= BASEURL . '/kategori/hapus/' . $k['id_kategori']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus data?')">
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