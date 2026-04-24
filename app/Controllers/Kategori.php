<?php

class Kategori extends Controller
{
    public function __construct() {
       
    }

    // 🔹 Tampilkan semua kategori
    public function index()
    {
        $data['judul'] = 'Data Kategori';
        $data['kategori'] = $this->model('KategoriModel')->getAll();

        $this->view('kategori/index', $data);
    }

    // 🔹 Form tambah kategori
    public function tambah()
    {
        $data['judul'] = 'Tambah Kategori';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['nama_kategori']);
            $deskripsi = trim($_POST['deskripsi']);

            if (!empty($nama)) {
                $result = $this->model('KategoriModel')->insert([
                    'nama_kategori' => $nama,
                    'deskripsi' => $deskripsi
                ]);

                if ($result > 0) {
                    Response::setFlash('success', 'Kategori berhasil ditambahkan');
                    Response::redirect('/kategori');
                } else {
                    Response::setFlash('error', 'Gagal menambahkan kategori');
                    Response::redirect('/kategori/tambah');
                }
            } else {
                Response::setFlash('error', 'Nama kategori tidak boleh kosong');
                Response::redirect('/kategori/tambah');
            }
        }

        $this->view('kategori/tambah', $data);
    }

    // 🔹 Form edit
    public function edit($id)
    {
        $data['judul'] = 'Edit Kategori';
        $data['kategori'] = $this->model('KategoriModel')->getById($id);

        if (!$data['kategori']) {
            Response::setFlash('error', 'Kategori tidak ditemukan');
            Response::redirect('/kategori');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->model('KategoriModel')->update([
                'id_kategori' => $id,
                'nama_kategori' => $_POST['nama_kategori'],
                'deskripsi' => $_POST['deskripsi']
            ]);

            if ($result > 0) {
                Response::setFlash('success', 'Kategori berhasil diperbarui');
                Response::redirect('/kategori');
            } else {
                Response::setFlash('warning', 'Tidak ada perubahan data');
                Response::redirect('/kategori/edit/' . $id);
            }
        }

        $this->view('kategori/edit', $data);
    }

    // 🔹 Hapus kategori
    public function hapus($id)
    {
        if ($this->model('KategoriModel')->delete($id) > 0) {
            Response::setFlash('success', 'Kategori berhasil dihapus');
        } else {
            Response::setFlash('error', 'Gagal menghapus kategori');
        }

        Response::redirect('/kategori');
    }
}