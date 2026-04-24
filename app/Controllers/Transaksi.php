<?php

class Transaksi extends Controller
{
    public function __construct() {
        
    }

    // 🔹 Tampilkan semua transaksi
    public function index()
    {
        $data['judul'] = 'Data Transaksi';
        $data['transaksi'] = $this->model('TransaksiModel')->getAll();

        $this->view('transaksi/index', $data);
    }

    // 🔹 Form tambah transaksi
    public function tambah()
    {
        $data['judul'] = 'Tambah Transaksi';

        // generate nomor transaksi otomatis
        $data['no_transaksi'] = 'TRX-' . date('YmdHis');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // validasi sederhana
            if (empty($_POST['nama_pelanggan'])) {
                Response::setFlash('error', 'Nama pelanggan wajib diisi');
                Response::redirect('/transaksi/tambah');
            }

            try {
                $dataInsert = [
                    'no_transaksi'   => $_POST['no_transaksi'],
                    'nama_pelanggan' => $_POST['nama_pelanggan'],
                    'total_harga'    => $_POST['total_harga'] ?? 0,
                    'status'         => $_POST['status'] ?? 'pending',
                    'catatan'        => $_POST['catatan'] ?? ''
                ];

                $result = $this->model('TransaksiModel')->insert($dataInsert);

                if ($result > 0) {
                    Response::setFlash('success', 'Transaksi berhasil ditambahkan');
                    Response::redirect('/transaksi');
                } else {
                    Response::setFlash('error', 'Gagal menambahkan transaksi');
                    Response::redirect('/transaksi/tambah');
                }

            } catch (Exception $e) {
                if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                    Response::setFlash('error', 'Nomor transaksi sudah ada');
                } else {
                    Response::setFlash('error', 'Terjadi kesalahan');
                }

                Response::redirect('/transaksi/tambah');
            }
        }

        $this->view('transaksi/tambah', $data);
    }

    // 🔹 Detail transaksi (basic dulu)
    public function detail($id)
    {
        $data['judul'] = 'Detail Transaksi';

        $data['transaksi'] = $this->model('TransaksiModel')->getById($id);

        if (!$data['transaksi']) {
            Response::setFlash('error', 'Transaksi tidak ditemukan');
            Response::redirect('/transaksi');
        }

        $this->view('transaksi/detail', $data);
    }

    // 🔹 Hapus transaksi
    public function hapus($id)
    {
        if ($this->model('TransaksiModel')->delete($id) > 0) {
            Response::setFlash('success', 'Transaksi berhasil dihapus');
        } else {
            Response::setFlash('error', 'Gagal menghapus transaksi');
        }

        Response::redirect('/transaksi');
    }
}