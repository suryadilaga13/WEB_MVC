<div class="container mt-4">
    <h3 class="mb-4">Tambah Kategori</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="<?= BASEURL . '/kategori/tambah'; ?>" method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan
                </button>

                <a href="<?= BASEURL . '/kategori'; ?>" class="btn btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </div>
</div>