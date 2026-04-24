<?php

class SupplierModel {
    private $table = 'supplier';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // 🔹 Ambil semua supplier
    public function getAll() {
        $this->db->query("SELECT * FROM {$this->table} ORDER BY id_supplier DESC");
        return $this->db->resultSet();
    }

    // 🔹 Ambil berdasarkan ID
    public function getById($id) {
        $this->db->query("SELECT * FROM {$this->table} WHERE id_supplier = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    // 🔹 Tambah supplier
    public function insert($data) {
        $query = "INSERT INTO {$this->table}
                  (nama_supplier, kontak, email, alamat, kota)
                  VALUES
                  (:nama, :kontak, :email, :alamat, :kota)";

        $this->db->query($query);
        $this->db->bind('nama', $data['nama_supplier']);
        $this->db->bind('kontak', $data['kontak']);
        $this->db->bind('email', $data['email']);
        $this->db->bind('alamat', $data['alamat']);
        $this->db->bind('kota', $data['kota']);
        $this->db->execute();

        return $this->db->rowCount();
    }

    // 🔹 Update supplier
    public function update($data) {
        $query = "UPDATE {$this->table}
                  SET nama_supplier = :nama,
                      kontak = :kontak,
                      email = :email,
                      alamat = :alamat,
                      kota = :kota
                  WHERE id_supplier = :id";

        $this->db->query($query);
        $this->db->bind('id', $data['id_supplier']);
        $this->db->bind('nama', $data['nama_supplier']);
        $this->db->bind('kontak', $data['kontak']);
        $this->db->bind('email', $data['email']);
        $this->db->bind('alamat', $data['alamat']);
        $this->db->bind('kota', $data['kota']);
        $this->db->execute();

        return $this->db->rowCount();
    }

    // 🔹 Hapus supplier
    public function delete($id) {
        $this->db->query("DELETE FROM {$this->table} WHERE id_supplier = :id");
        $this->db->bind('id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }
}