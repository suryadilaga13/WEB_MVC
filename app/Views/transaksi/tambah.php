<div class="container mt-4">
    <h3 class="mb-4">Tambah Transaksi</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST">

                <div class="mb-3">
                    <label>No Transaksi</label>
                    <input type="text" name="no_transaksi" 
                           class="form-control"
                           value="<?= $data['no_transaksi']; ?>" readonly>
                </div>

                <div class="mb-3">
                    <label>Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Total Harga</label>
                    <input type="number" name="total_harga" class="form-control" value="0">
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="pending">Pending</option>
                        <option value="diproses">Diproses</option>
                        <option value="selesai">Selesai</option>
                        <option value="dibatalkan">Dibatalkan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Catatan</label>
                    <textarea name="catatan" class="form-control"></textarea>
                </div>

                <button class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan
                </button>

                <a href="<?= BASEURL . '/transaksi'; ?>" class="btn btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </div>
</div>