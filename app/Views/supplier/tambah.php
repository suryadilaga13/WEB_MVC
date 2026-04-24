<div class="container mt-4">
    <h3 class="mb-4">Tambah Supplier</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST">

                <div class="mb-3">
                    <label>Nama Supplier</label>
                    <input type="text" name="nama_supplier" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Kontak</label>
                    <input type="text" name="kontak" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label>Kota</label>
                    <input type="text" name="kota" class="form-control">
                </div>

                <button class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan
                </button>

                <a href="<?= BASEURL . '/supplier'; ?>" class="btn btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </div>
</div>