<?php

class Home extends Controller { 

    public function index() {

        $data['judul'] = 'Daftar Produk';

        // ambil semua produk
        $data['produk'] = $this->model('ProdukModel')->getAll();

        $this->view('home/index', $data);
    }
}