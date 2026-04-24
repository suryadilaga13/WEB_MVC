<?php

class ProdukModel {
    private $table = 'produk';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // ambil semua produk + join kategori & supplier
    public function getAll() {
        $query = "SELECT p.*, k.nama_kategori, s.nama_supplier
                  FROM produk p
                  JOIN kategori k ON p.id_kategori = k.id_kategori
                  JOIN supplier s ON p.id_supplier = s.id_supplier
                  ORDER BY p.id_produk DESC";
        return $this->db->query($query)->resultSet();
    }

    // ambil berdasarkan id
    public function getById($id) {
        $query = "SELECT * FROM produk WHERE id_produk = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    // tambah produk
    public function insert($data) {
        $query = "INSERT INTO produk 
                  (id_kategori, id_supplier, kode_produk, nama_produk, harga_beli, harga_jual, stok) 
                  VALUES 
                  (:id_kategori, :id_supplier, :kode_produk, :nama_produk, :harga_beli, :harga_jual, :stok)";
        
        $this->db->query($query);
        $this->db->bind('id_kategori', $data['id_kategori']);
        $this->db->bind('id_supplier', $data['id_supplier']);
        $this->db->bind('kode_produk', $data['kode_produk']);
        $this->db->bind('nama_produk', $data['nama_produk']);
        $this->db->bind('harga_beli', $data['harga_beli']);
        $this->db->bind('harga_jual', $data['harga_jual']);
        $this->db->bind('stok', $data['stok']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    // update produk
    public function update($data) {
        $query = "UPDATE produk SET
                    id_kategori = :id_kategori,
                    id_supplier = :id_supplier,
                    kode_produk = :kode_produk,
                    nama_produk = :nama_produk,
                    harga_beli = :harga_beli,
                    harga_jual = :harga_jual,
                    stok = :stok
                  WHERE id_produk = :id";

        $this->db->query($query);
        $this->db->bind('id', $data['id_produk']);
        $this->db->bind('id_kategori', $data['id_kategori']);
        $this->db->bind('id_supplier', $data['id_supplier']);
        $this->db->bind('kode_produk', $data['kode_produk']);
        $this->db->bind('nama_produk', $data['nama_produk']);
        $this->db->bind('harga_beli', $data['harga_beli']);
        $this->db->bind('harga_jual', $data['harga_jual']);
        $this->db->bind('stok', $data['stok']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    // hapus produk
    public function delete($id) {
        $query = "DELETE FROM produk WHERE id_produk = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}