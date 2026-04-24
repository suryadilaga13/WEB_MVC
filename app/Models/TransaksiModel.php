<?php

class TransaksiModel {
    private $table = 'transaksi';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // 🔹 Ambil semua transaksi
    public function getAll() {
        $this->db->query("SELECT * FROM {$this->table} ORDER BY tanggal DESC");
        return $this->db->resultSet();
    }

    // 🔹 Ambil transaksi berdasarkan ID
    public function getById($id) {
        $this->db->query("SELECT * FROM {$this->table} WHERE id_transaksi = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    // 🔹 Tambah transaksi
    public function insert($data) {
        $query = "INSERT INTO {$this->table}
                  (no_transaksi, nama_pelanggan, total_harga, status, catatan)
                  VALUES
                  (:no, :nama, :total, :status, :catatan)";

        $this->db->query($query);
        $this->db->bind('no', $data['no_transaksi']);
        $this->db->bind('nama', $data['nama_pelanggan']);
        $this->db->bind('total', $data['total_harga']);
        $this->db->bind('status', $data['status']);
        $this->db->bind('catatan', $data['catatan']);
        $this->db->execute();

        return $this->db->lastInsertId(); // 🔥 ambil ID terakhir
    }

    // 🔹 Update status transaksi
    public function updateStatus($id, $status) {
        $query = "UPDATE {$this->table}
                  SET status = :status
                  WHERE id_transaksi = :id";

        $this->db->query($query);
        $this->db->bind('status', $status);
        $this->db->bind('id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }

    // 🔹 Update total harga (dipakai nanti untuk detail transaksi)
    public function updateTotal($id, $total) {
        $query = "UPDATE {$this->table}
                  SET total_harga = :total
                  WHERE id_transaksi = :id";

        $this->db->query($query);
        $this->db->bind('total', $total);
        $this->db->bind('id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }

    // 🔹 Hapus transaksi
    public function delete($id) {
        $this->db->query("DELETE FROM {$this->table} WHERE id_transaksi = :id");
        $this->db->bind('id', $id);
        $this->db->execute();

        return $this->db->rowCount();
    }

    // 🔹 Generate nomor transaksi unik
    public function generateNoTransaksi() {
        return 'TRX-' . date('YmdHis');
    }
}