<?php

class Produk extends Controller
{
    public function __construct() {
       
    }

    // 🔹 Tampilkan semua produk
    public function index()
    {
        $data['judul'] = 'Data Produk';
        $data['produk'] = $this->model('ProdukModel')->getAll();

        $this->view('produk/index', $data);
    }

    // 🔹 Form tambah produk
    public function tambah()
    {
        $data['judul'] = 'Tambah Produk';
        $data['kategori'] = $this->model('KategoriModel')->getAll();
        $data['supplier'] = $this->model('SupplierModel')->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // 🔸 validasi sederhana
            if (empty($_POST['nama_produk']) || empty($_POST['kode_produk'])) {
                Response::setFlash('error', 'Nama dan kode produk wajib diisi');
                Response::redirect('/produk/tambah');
            }

            try {
                $result = $this->model('ProdukModel')->insert($_POST);

                if ($result > 0) {
                    Response::setFlash('success', 'Produk berhasil ditambahkan');
                    Response::redirect('/produk');
                } else {
                    Response::setFlash('error', 'Gagal menambahkan produk');
                    Response::redirect('/produk/tambah');
                }

            } catch (Exception $e) {
                if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                    Response::setFlash('error', 'Kode produk sudah digunakan');
                } else {
                    Response::setFlash('error', 'Terjadi kesalahan');
                }

                Response::redirect('/produk/tambah');
            }
        }

        $this->view('produk/tambah', $data);
    }

    // 🔹 Form edit produk
    public function edit($id)
    {
        $data['judul'] = 'Edit Produk';
        $data['produk'] = $this->model('ProdukModel')->getById($id);
        $data['kategori'] = $this->model('KategoriModel')->getAll();
        $data['supplier'] = $this->model('SupplierModel')->getAll();

        if (!$data['produk']) {
            Response::setFlash('error', 'Produk tidak ditemukan');
            Response::redirect('/produk');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $_POST['id_produk'] = $id;

            $result = $this->model('ProdukModel')->update($_POST);

            if ($result > 0) {
                Response::setFlash('success', 'Produk berhasil diperbarui');
                Response::redirect('/produk');
            } else {
                Response::setFlash('warning', 'Tidak ada perubahan data');
                Response::redirect('/produk/edit/' . $id);
            }
        }

        $this->view('produk/edit', $data);
    }

    // 🔹 Hapus produk
    public function hapus($id)
    {
        if ($this->model('ProdukModel')->delete($id) > 0) {
            Response::setFlash('success', 'Produk berhasil dihapus');
        } else {
            Response::setFlash('error', 'Gagal menghapus produk');
        }

        Response::redirect('/produk');
    }
}