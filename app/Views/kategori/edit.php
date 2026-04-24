<div class="container mt-4">
    <h3 class="mb-4">Edit Kategori</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="<?= BASEURL . '/kategori/edit/' . $data['kategori']['id_kategori']; ?>" method="POST">

                <input type="hidden" name="id_kategori" value="<?= $data['kategori']['id_kategori']; ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" 
                           class="form-control"
                           value="<?= $data['kategori']['nama_kategori']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= $data['kategori']['deskripsi']; ?></textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Update
                </button>

                <a href="<?= BASEURL . '/kategori'; ?>" class="btn btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </div>
</div>