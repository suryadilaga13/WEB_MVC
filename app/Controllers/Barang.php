<?php

class Barang extends Controller
{
    public function __construct() {
        $this->middleware('auth');
         if (!isset($_SESSION['user_id'])) {
            Response::redirect('/auth/login');
        }
    }
    public function index()
    {
       

        $data['judul'] = 'Daftar Barang';

        // Search parameter
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';

        // Pagination settings
        $per_page = 10; // Items per page
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $page = max(1, $page); // Ensure page is at least 1
        $offset = ($page - 1) * $per_page;

        // Get paginated data with search
        $data['barang'] = $this->model('BarangModel')->getBarang($per_page, $offset, $search);

        // Get total count for pagination with search
        $total_items = $this->model('BarangModel')->getTotalBarang($search);
        $total_pages = ceil($total_items / $per_page);

        // Pagination data
        $data['pagination'] = [
            'current_page' => $page,
            'total_pages' => $total_pages,
            'per_page' => $per_page,
            'total_items' => $total_items,
            'has_previous' => $page > 1,
            'has_next' => $page < $total_pages,
            'previous_page' => $page - 1,
            'next_page' => $page + 1,
            'search' => $search
        ];

        $this->view('barang/index', $data);
    }

    public function tambah()
    {
        $data['judul'] = 'Tambah Barang';
        $data['categories'] = $this->model('BarangModel')->getCategories();
        $data['sizes'] = $this->model('BarangModel')->getSizes();
        $data['colors'] = $this->model('BarangModel')->getColors();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $result = $this->model('BarangModel')->tambahBarang($_POST);

                if ($result > 0) {
                    Response::setFlash('success', 'Barang berhasil ditambahkan');
                    Response::redirect('/barang');
                } else {
                    Response::setFlash('error', 'Gagal menambahkan barang');
                    Response::redirect('/barang/tambah');
                }
            } catch (Exception $e) {
                // Handle duplicate entry error
                if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                    Response::setFlash('error', 'Kode produk sudah ada. Silakan gunakan kode yang berbeda.');
                } else {
                    Response::setFlash('error', 'Terjadi kesalahan: ' . $e->getMessage());
                }
                Response::redirect('/barang/tambah');
            }
        }

        $this->view('barang/tambah', $data);
    }

    public function edit($id)
    {
        $data['judul'] = 'Edit Barang';
        $data['barang'] = $this->model('BarangModel')->getBarangById($id);
        $data['categories'] = $this->model('BarangModel')->getCategories();
        $data['sizes'] = $this->model('BarangModel')->getSizes();
        $data['colors'] = $this->model('BarangModel')->getColors();

        if (!$data['barang']) {
            Response::setFlash('error', 'Barang tidak ditemukan');
            Response::redirect('/barang');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST['product_id'] = $id;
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
            $product_id = $_POST['product_id'];
            $quantity   = $_POST['quantity'];
            $notes      = $_POST['notes'];

            // Simpan data dan update stok
            $this->model('BarangModel')->tambahBarangMasuk($product_id, $quantity, $notes);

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
            $product_id = $_POST['product_id'];
            $quantity   = $_POST['quantity'];
            $destination = $_POST['destination'];
            $notes      = $_POST['notes'];

            // Validasi stok
            $barang = $this->model('BarangModel')->getBarangById($product_id);
            if ($barang['stock'] < $quantity) {
                Response::setFlash('error', 'Stok tidak mencukupi');
                Response::redirect('/barang/keluar');
            }

            // Simpan ke tabel dan kurangi stok
            $this->model('BarangModel')->tambahBarangKeluar($product_id, $quantity, $destination, $notes);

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

    // Category Management
    public function categories()
    {
        $data['judul'] = 'Kelola Kategori';
        $data['categories'] = $this->model('BarangModel')->getCategories();
        $this->view('barang/categories', $data);
    }

    public function tambahCategory()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['category_name']);
            if (!empty($name)) {
                $result = $this->model('BarangModel')->addCategory($name);
                if ($result > 0) {
                    Response::setFlash('success', 'Kategori berhasil ditambahkan');
                } else {
                    Response::setFlash('error', 'Gagal menambahkan kategori');
                }
            } else {
                Response::setFlash('error', 'Nama kategori tidak boleh kosong');
            }
        }
        Response::redirect('/barang/categories');
    }

    public function editCategory($id)
    {
        $data['judul'] = 'Edit Kategori';
        $data['category'] = $this->model('BarangModel')->getCategoryById($id);
        if (!$data['category']) {
            Response::setFlash('error', 'Kategori tidak ditemukan');
            Response::redirect('/barang/categories');
        }
        $this->view('barang/edit-category', $data);
    }

    public function updateCategory($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['category_name']);
            if (!empty($name)) {
                $result = $this->model('BarangModel')->updateCategory($id, $name);
                if ($result > 0) {
                    Response::setFlash('success', 'Kategori berhasil diperbarui');
                } else {
                    Response::setFlash('warning', 'Tidak ada perubahan');
                }
            } else {
                Response::setFlash('error', 'Nama kategori tidak boleh kosong');
            }
        }
        Response::redirect('/barang/categories');
    }

    public function hapusCategory($id)
    {
        if ($this->model('BarangModel')->deleteCategory($id) > 0) {
            Response::setFlash('success', 'Kategori berhasil dihapus');
        } else {
            Response::setFlash('error', 'Gagal menghapus kategori');
        }
        Response::redirect('/barang/categories');
    }

    // Size Management
    public function sizes()
    {
        $data['judul'] = 'Kelola Ukuran';
        $data['sizes'] = $this->model('BarangModel')->getSizes();
        $this->view('barang/sizes', $data);
    }

    public function tambahSize()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['size_name']);
            if (!empty($name)) {
                $result = $this->model('BarangModel')->addSize($name);
                if ($result > 0) {
                    Response::setFlash('success', 'Ukuran berhasil ditambahkan');
                } else {
                    Response::setFlash('error', 'Gagal menambahkan ukuran');
                }
            } else {
                Response::setFlash('error', 'Nama ukuran tidak boleh kosong');
            }
        }
        Response::redirect('/barang/sizes');
    }

    public function editSize($id)
    {
        $data['judul'] = 'Edit Ukuran';
        $data['size'] = $this->model('BarangModel')->getSizeById($id);
        if (!$data['size']) {
            Response::setFlash('error', 'Ukuran tidak ditemukan');
            Response::redirect('/barang/sizes');
        }
        $this->view('barang/edit-size', $data);
    }

    public function updateSize($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['size_name']);
            if (!empty($name)) {
                $result = $this->model('BarangModel')->updateSize($id, $name);
                if ($result > 0) {
                    Response::setFlash('success', 'Ukuran berhasil diperbarui');
                } else {
                    Response::setFlash('warning', 'Tidak ada perubahan');
                }
            } else {
                Response::setFlash('error', 'Nama ukuran tidak boleh kosong');
            }
        }
        Response::redirect('/barang/sizes');
    }

    public function hapusSize($id)
    {
        if ($this->model('BarangModel')->deleteSize($id) > 0) {
            Response::setFlash('success', 'Ukuran berhasil dihapus');
        } else {
            Response::setFlash('error', 'Gagal menghapus ukuran');
        }
        Response::redirect('/barang/sizes');
    }

    // Color Management
    public function colors()
    {
        $data['judul'] = 'Kelola Warna';
        $data['colors'] = $this->model('BarangModel')->getColors();
        $this->view('barang/colors', $data);
    }

    public function tambahColor()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['color_name']);
            if (!empty($name)) {
                $result = $this->model('BarangModel')->addColor($name);
                if ($result > 0) {
                    Response::setFlash('success', 'Warna berhasil ditambahkan');
                } else {
                    Response::setFlash('error', 'Gagal menambahkan warna');
                }
            } else {
                Response::setFlash('error', 'Nama warna tidak boleh kosong');
            }
        }
        Response::redirect('/barang/colors');
    }

    public function editColor($id)
    {
        $data['judul'] = 'Edit Warna';
        $data['color'] = $this->model('BarangModel')->getColorById($id);
        if (!$data['color']) {
            Response::setFlash('error', 'Warna tidak ditemukan');
            Response::redirect('/barang/colors');
        }
        $this->view('barang/edit-color', $data);
    }

    public function updateColor($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['color_name']);
            if (!empty($name)) {
                $result = $this->model('BarangModel')->updateColor($id, $name);
                if ($result > 0) {
                    Response::setFlash('success', 'Warna berhasil diperbarui');
                } else {
                    Response::setFlash('warning', 'Tidak ada perubahan');
                }
            } else {
                Response::setFlash('error', 'Nama warna tidak boleh kosong');
            }
        }
        Response::redirect('/barang/colors');
    }

    public function hapusColor($id)
    {
        if ($this->model('BarangModel')->deleteColor($id) > 0) {
            Response::setFlash('success', 'Warna berhasil dihapus');
        } else {
            Response::setFlash('error', 'Gagal menghapus warna');
        }
        Response::redirect('/barang/colors');
    }
}
