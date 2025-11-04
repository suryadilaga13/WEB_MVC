<?php

class Barang extends Controller
{
    public function index()
    {
        $data['judul'] = 'Daftar Barang';
        $data['barang'] = $this->model('BarangModel')->getBarang();
        $this->view('barang/index', $data);
    }

    public function tambah()
    {
        $data['judul'] = 'Tambah Barang';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->model('BarangModel')->tambahBarang($_POST);

            if ($result > 0) {
                Response::setFlash('success', 'Barang berhasil ditambahkan');
                Response::redirect('/barang');
            } else {
                Response::setFlash('error', 'Gagal menambahkan barang');
                Response::redirect('/barang/tambah');
            }
        }

        $this->view('barang/tambah', $data);
    }

    public function edit($id)
    {
        $data['judul'] = 'Edit Barang';
        $data['barang'] = $this->model('BarangModel')->getBarangById($id);

        if (!$data['barang']) {
            Response::setFlash('error', 'Barang tidak ditemukan');
            Response::redirect('/barang');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST['id_barang'] = $id;
            $result = $this->model('BarangModel')->ubahBarang($_POST);

            if ($result > 0) {
                Response::setFlash('success', 'Barang berhasil diperbarui');
                Response::redirect('/barang');
            } else {
                Response::setFlash('warning', 'Tidak ada perubahan data');
                Response::redirect('/barang/edit/' . $id);
            }
        }

        $this->view('barang/edit', $data);
    }

    public function hapus($id)
    {
        if ($this->model('BarangModel')->hapusBarang($id) > 0) {
            Response::setFlash('success', 'Barang berhasil dihapus');
        } else {
            Response::setFlash('error', 'Gagal menghapus barang');
        }
        Response::redirect('/barang');
    }

    public function barangMasuk()
    {
        $data['judul'] = 'Barang Masuk';
        $data['barang'] = $this->model('BarangModel')->getBarang();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_barang  = $_POST['id_barang'];
            $jumlah     = $_POST['jumlah'];
            $keterangan = $_POST['keterangan'];

            // Simpan data dan update stok
            $this->model('BarangModel')->tambahBarangMasuk($id_barang, $jumlah, $keterangan);
            $this->model('BarangModel')->updateStok($id_barang, $jumlah);

            Response::setFlash('success', 'Barang masuk berhasil disimpan');
            Response::redirect('/barang');
        }

        $this->view('barang/barang-masuk', $data);
    }

    public function daftarMasuk()
    {
        $data['judul'] = 'Daftar Barang Masuk';
        $data['barang_masuk'] = $this->model('BarangModel')->getBarangMasuk();
        $this->view('barang/daftar-masuk', $data);
    }

    public function keluar()
    {
        $data['judul'] = 'Barang Keluar';
        $data['barang'] = $this->model('BarangModel')->getBarang();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_barang  = $_POST['id_barang'];
            $jumlah     = $_POST['jumlah'];
            $tujuan     = $_POST['tujuan'];
            $keterangan = $_POST['keterangan'];

            // Validasi stok
            $barang = $this->model('BarangModel')->getBarangById($id_barang);
            if ($barang['stok'] < $jumlah) {
                Response::setFlash('error', 'Stok tidak mencukupi');
                Response::redirect('/barang/keluar');
            }

            // Simpan ke tabel dan kurangi stok
            $this->model('BarangModel')->tambahBarangKeluar($id_barang, $jumlah, $tujuan, $keterangan);
            $this->model('BarangModel')->updateStok($id_barang, -$jumlah);

            Response::setFlash('success', 'Barang keluar berhasil disimpan');
            Response::redirect('/barang');
        }

        $this->view('barang/barang-keluar', $data);
    }

    public function daftarKeluar()
    {
        $data['judul'] = 'Daftar Barang Keluar';
        $data['barang_keluar'] = $this->model('BarangModel')->getBarangKeluar();
        $this->view('barang/daftar-keluar', $data);
    }

    public function hapusMasuk($id)
    {
        if ($this->model('BarangModel')->hapusBarangMasuk($id) > 0) {
            Response::setFlash('success', 'Data barang masuk berhasil dihapus');
        } else {
            Response::setFlash('error', 'Gagal menghapus data barang masuk');
        }
        Response::redirect('/barang/daftarMasuk');
    }

    public function hapusKeluar($id)
    {
        if ($this->model('BarangModel')->hapusBarangKeluar($id) > 0) {
            Response::setFlash('success', 'Data barang keluar berhasil dihapus');
        } else {
            Response::setFlash('error', 'Gagal menghapus data barang keluar');
        }
        Response::redirect('/barang/daftarKeluar');
    }
}
