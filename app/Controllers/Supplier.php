<?php

class Supplier extends Controller
{
    public function __construct() {
        
    }

    // 🔹 Tampilkan semua supplier
    public function index()
    {
        $data['judul'] = 'Data Supplier';
        $data['supplier'] = $this->model('SupplierModel')->getAll();

        $this->view('supplier/index', $data);
    }

    // 🔹 Form tambah supplier
    public function tambah()
    {
        $data['judul'] = 'Tambah Supplier';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // validasi sederhana
            if (empty($_POST['nama_supplier'])) {
                Response::setFlash('error', 'Nama supplier wajib diisi');
                Response::redirect('/supplier/tambah');
            }

            try {
                $result = $this->model('SupplierModel')->insert($_POST);

                if ($result > 0) {
                    Response::setFlash('success', 'Supplier berhasil ditambahkan');
                    Response::redirect('/supplier');
                } else {
                    Response::setFlash('error', 'Gagal menambahkan supplier');
                    Response::redirect('/supplier/tambah');
                }

            } catch (Exception $e) {
                // handle email duplicate
                if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                    Response::setFlash('error', 'Email sudah digunakan');
                } else {
                    Response::setFlash('error', 'Terjadi kesalahan');
                }

                Response::redirect('/supplier/tambah');
            }
        }

        $this->view('supplier/tambah', $data);
    }

    // 🔹 Form edit supplier
    public function edit($id)
    {
        $data['judul'] = 'Edit Supplier';
        $data['supplier'] = $this->model('SupplierModel')->getById($id);

        if (!$data['supplier']) {
            Response::setFlash('error', 'Supplier tidak ditemukan');
            Response::redirect('/supplier');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $_POST['id_supplier'] = $id;

            $result = $this->model('SupplierModel')->update($_POST);

            if ($result > 0) {
                Response::setFlash('success', 'Supplier berhasil diperbarui');
                Response::redirect('/supplier');
            } else {
                Response::setFlash('warning', 'Tidak ada perubahan data');
                Response::redirect('/supplier/edit/' . $id);
            }
        }

        $this->view('supplier/edit', $data);
    }

    // 🔹 Hapus supplier
    public function hapus($id)
    {
        if ($this->model('SupplierModel')->delete($id) > 0) {
            Response::setFlash('success', 'Supplier berhasil dihapus');
        } else {
            Response::setFlash('error', 'Gagal menghapus supplier');
        }

        Response::redirect('/supplier');
    }
}