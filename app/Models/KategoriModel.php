<?php

class KategoriModel {
    private $table = 'kategori';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // 🔹 Ambil semua data
    public function getAll() {
        $this->db->query("SELECT * FROM {$this->table} ORDER BY id_kategori DESC");
        return $this->db->resultSet();
    }

    // 🔹 Ambil berdasarkan ID
    public function getById($id) {
        $this->db->query("SELECT * FROM {$this->table} WHERE id_kategori = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    // 🔹 Tambah data
    public function insert($data) {
        $query = "INSERT INTO {$this->table} (nama_kategori, deskripsi) 
                  VALUES (:nama, :deskripsi)";

        $this->db->query($query);
        $this->db->bind('nama', $data['nama_kategori']);
        $this->db->bind('deskripsi', $data['deskripsi']);
        $this->db->execute();

        return $this->db->rowCount();
    }

    // 🔹 Update data
    public function update($data) {
        $query = "UPDATE {$this->table} 
                  SET nama_kategori = :nama,
                      deskripsi = :deskripsi
                  WHERE id_kategori = :id";

        $this->db->query($query);
        $this->db->bind('id', $data['id_kategori']);
        $this->db->bind('nama', $data['nama_kategori']);
        $this->db->bind('deskripsi', $data['deskripsi']);
        $this->db->execute();

        return $this->db->rowCount();
    }

    // 🔹 Hapus data
    public function delete($id) {
        $this->db->query("DELETE FROM {$this->table} WHERE id_kategori = :id");
        $this->db->bind('id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }
}