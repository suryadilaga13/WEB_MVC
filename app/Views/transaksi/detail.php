<div class="container mt-4">
    <h3 class="mb-4">Detail Transaksi</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table">
                <tr>
                    <th>No Transaksi</th>
                    <td><?= $data['transaksi']['no_transaksi']; ?></td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td><?= date('d-m-Y H:i', strtotime($data['transaksi']['tanggal'])); ?></td>
                </tr>
                <tr>
                    <th>Pelanggan</th>
                    <td><?= $data['transaksi']['nama_pelanggan']; ?></td>
                </tr>
                <tr>
                    <th>Total</th>
                    <td>Rp <?= number_format($data['transaksi']['total_harga'],0,',','.'); ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td><?= $data['transaksi']['status']; ?></td>
                </tr>
                <tr>
                    <th>Catatan</th>
                    <td><?= $data['transaksi']['catatan']; ?></td>
                </tr>
            </table>

            <a href="<?= BASEURL . '/transaksi'; ?>" class="btn btn-secondary">
                Kembali
            </a>

        </div>
    </div>
</div>